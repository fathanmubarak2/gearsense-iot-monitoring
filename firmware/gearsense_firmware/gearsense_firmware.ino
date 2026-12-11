#include <WiFi.h>
#include <HTTPClient.h>
#include <Wire.h>
#include <Adafruit_Sensor.h>
#include <Adafruit_ADXL345_U.h>
#include <ArduinoJson.h>

/* =========================================================================================
 * 1. PENGATURAN KONEKSI WIFI & ALAMAT SERVER WEB LARAVEL
 * ========================================================================================= */
// Ganti dengan Nama (SSID) dan Password Hotspot HP / WiFi Anda
const char* WIFI_SSID     = "DESKTOP-63TMT41 4341";
const char* WIFI_PASSWORD = "R236(k89";

// Masukkan IP Laptop Anda (Cek di PowerShell / CMD dengan mengetik 'ipconfig')
// Contoh: "http://192.168.1.10:8000" (Gunakan port 8000 default Laravel)
const char* SERVER_BASE_URL = "http://192.168.137.1:8000";

// Identitas Node Sensor (Sesuai database Gearsense)
const char* NODE_CODE       = "ESP32-GEARSENSE-01";

/* =========================================================================================
 * 2. KONFIGURASI PIN & SENSOR
 * ========================================================================================= */
#define I2C_SDA_PIN        21   // Pin D21 ESP32 ke Pin SDA ADXL345
#define I2C_SCL_PIN        22   // Pin D22 ESP32 ke Pin SCL ADXL345
#define LED_INDICATOR_PIN   2   // Onboard LED ESP32 (Berkedip saat mengirim data)

// Inisialisasi Sensor ADXL345
Adafruit_ADXL345_Unified accel = Adafruit_ADXL345_Unified(12345);

// Parameter Sampling Getaran (Standar Dokumen TA Bab IV: 50 Hz, Window 1.0 Detik)
const int SAMPLING_WINDOW_SIZE = 50;      // 50 sampel per siklus (1 detik @ 50 Hz)
const int SAMPLING_DELAY_MS    = 20;      // 20 ms interval = 50 Hz frekuensi sampling
const float ADXL345_LSB_TO_G   = 0.0039f; // Faktor skala ADXL345 +-2g (~3.9 mg/LSB)
const float WAMP_THRESHOLD_G   = 0.0312f; // Ambang WAMP 8 LSB (8 * 0.0039 g = 0.0312 g)

// Ambang Keputusan FIS Mamdani Bab IV (Prioritas Leksikografis pada Dataset TA)
const float FIS_T_LOWER        = 73.0f;   // Batas bawah: z_hat < 73  -> NORMAL
const float FIS_T_UPPER        = 123.0f;  // Batas atas : z_hat >= 123 -> DAMAGED (RUSAK)

// Tabel Aturan Mamdani (27 Aturan, Eq. 4.18 Bab IV): [WA_z][P2P_z][WA_y] -> 0:Normal, 1:Terkikis, 2:Rusak
const uint8_t FIS_RULE_TABLE[3][3][3] = {
  { { 0, 0, 0 }, { 0, 1, 1 }, { 1, 1, 2 } },
  { { 1, 1, 1 }, { 1, 1, 1 }, { 1, 2, 2 } },
  { { 1, 1, 2 }, { 1, 1, 2 }, { 2, 2, 2 } }
};

float evalTrapMF(float x, float a, float b, float c, float d) {
  if (x < a || (x >= d && d < 255.0f)) return 0.0f;
  if (d >= 255.0f && x >= c) return 1.0f;
  if (x >= b && x <= c) return 1.0f;
  if (x < b) return (b > a) ? (x - a) / (b - a) : 1.0f;
  return (d > c) ? (d - x) / (d - c) : 1.0f;
}

void evalTrimfAreaCentroid(float a, float b, float c, float h, float &areaOut, float &centOut) {
  if (h <= 0.0f) {
    areaOut = 0.0f;
    centOut = 0.0f;
    return;
  }
  if (h > 1.0f) h = 1.0f;
  float x1 = a + h * (b - a);
  float x2 = c - h * (c - b);
  float a1 = 0.5f * (x1 - a) * h;
  float c1 = a + (2.0f / 3.0f) * (x1 - a);
  float a2 = (x2 - x1) * h;
  float c2 = 0.5f * (x1 + x2);
  float a3 = 0.5f * (c - x2) * h;
  float c3 = x2 + (1.0f / 3.0f) * (c - x2);
  areaOut = a1 + a2 + a3;
  centOut = (areaOut > 1e-6f) ? ((a1 * c1 + a2 * c2 + a3 * c3) / areaOut) : 0.0f;
}

float scaleFeatureTo255(float val, float minVal, float maxVal) {
  float scaled = ((val - minVal) / (maxVal - minVal)) * 255.0f;
  if (scaled < 0.0f) return 0.0f;
  if (scaled > 255.0f) return 255.0f;
  return roundf(scaled);
}

float runBab4MamdaniFIS(float waZ, float p2pZ_lsb, float waY) {
  // Normalisasi ke skala diskret 0..255 (Eq. 4.21 Bab IV)
  float xWZ = scaleFeatureTo255(waZ, 0.0f, 34.0f);
  float xPZ = scaleFeatureTo255(p2pZ_lsb, 9.0f, 117.0f);
  float xWY = scaleFeatureTo255(waY, 0.0f, 26.0f);

  // Fuzzifikasi Trapesium (Eq. 4.11 - 4.13 Bab IV)
  float muWZ[3] = {
    evalTrapMF(xWZ, 0, 0, 41, 106),
    evalTrapMF(xWZ, 30, 86, 112, 189),
    evalTrapMF(xWZ, 68, 156, 255, 255)
  };
  float muPZ[3] = {
    evalTrapMF(xPZ, 0, 0, 20, 51),
    evalTrapMF(xPZ, 12, 35, 48, 91),
    evalTrapMF(xPZ, 33, 96, 255, 255)
  };
  float muWY[3] = {
    evalTrapMF(xWY, 0, 0, 69, 148),
    evalTrapMF(xWY, 20, 87, 119, 197),
    evalTrapMF(xWY, 59, 151, 255, 255)
  };

  // Inferensi Max-Min atas 27 aturan
  float hClass[3] = { 0.0f, 0.0f, 0.0f };
  for (int i = 0; i < 3; i++) {
    for (int j = 0; j < 3; j++) {
      for (int k = 0; k < 3; k++) {
        float h = min(muWZ[i], min(muPZ[j], muWY[k]));
        uint8_t outCls = FIS_RULE_TABLE[i][j][k];
        if (h > hClass[outCls]) hClass[outCls] = h;
      }
    }
  }

  // Defuzzifikasi Center-of-Sum pada himpunan segitiga output (Eq. 4.15 - 4.19 Bab IV)
  const float outA[3] = { 3.33f, 24.98f, 61.58f };
  const float outB[3] = { 33.33f, 80.33f, 133.33f };
  const float outC[3] = { 77.00f, 150.35f, 255.00f };

  float num = 0.0f, den = 0.0f;
  for (int c = 0; c < 3; c++) {
    float area, cent;
    evalTrimfAreaCentroid(outA[c], outB[c], outC[c], hClass[c], area, cent);
    num += area * cent;
    den += area;
  }
  return (den > 1e-6f) ? (num / den) : 127.0f;
}

/* =========================================================================================
 * SETUP() - Dijalankan Sekali Saat ESP32 Menyala
 * ========================================================================================= */
void setup() {
  Serial.begin(115200);
  delay(1000);

  Serial.println("\n============================================================");
  Serial.println("  GEARSENSE IoT: Node Pemantau Getaran Roda Gigi (ESP32)   ");
  Serial.println("  Fakultas Teknologi Informasi - Universitas YARSI          ");
  Serial.println("============================================================");

  pinMode(LED_INDICATOR_PIN, OUTPUT);
  digitalWrite(LED_INDICATOR_PIN, LOW);

  // 1. Inisialisasi Komunikasi I2C dan Sensor ADXL345
  Wire.begin(I2C_SDA_PIN, I2C_SCL_PIN);
  Wire.setClock(400000); // 400 kHz Fast I2C Bus

  Serial.print("[ADXL345] Menghubungkan ke sensor getaran ADXL345 (0x53)... ");
  if (!accel.begin()) {
    Serial.println("GAGAL!");
    Serial.println("[ADXL345] PERINGATAN: Sensor tidak terdeteksi. Periksa kembali kabel SDA (21) dan SCL (22).");
  } else {
    Serial.println("BERHASIL!");
    accel.setRange(ADXL345_RANGE_2_G);        // Range +-2G (Standar TA Bab IV: presisi ~3.9 mg/LSB)
    accel.setDataRate(ADXL345_DATARATE_50_HZ); // Kecepatan sampling 50 Hz (Nyquist >= 41.66 Hz)
    Serial.println("[ADXL345] Konfigurasi: Range +-2G | Data Rate: 50 Hz.");
  }

  // 2. Menghubungkan ke Jaringan WiFi
  Serial.printf("\n[WiFi] Menghubungkan ke: %s ", WIFI_SSID);
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 25) {
    delay(500);
    Serial.print(".");
    attempts++;
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n[WiFi] Berhasil Terhubung!");
    Serial.printf("[WiFi] IP Address ESP32 : %s\n", WiFi.localIP().toString().c_str());
    Serial.printf("[WiFi] Kekuatan Sinyal  : %d dBm\n", WiFi.RSSI());
  } else {
    Serial.println("\n[WiFi] Belum terhubung. Pastikan SSID dan Password sesuai!");
  }

  Serial.println("\n[GEARSENSE] Inisialisasi Selesai. Memulai pembacaan getaran...\n");
}

/* =========================================================================================
 * LOOP() - Pengambilan Sinyal Getaran, Ekstraksi Fitur & Pengiriman Data
 * ========================================================================================= */
void loop() {
  // Cek koneksi WiFi otomatis
  if (WiFi.status() != WL_CONNECTED) {
    Serial.print("[WiFi] Menyambung ulang... ");
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  }

  // 1. Verifikasi Keberadaan Sensor ADXL345 di Bus I2C (Alamat 0x53)
  Wire.beginTransmission(0x53);
  byte i2cStatus = Wire.endTransmission();

  if (i2cStatus != 0) {
    // Sensor dicabut / kabel lepas!
    Serial.printf("[ADXL345 ERROR] Sensor terputus atau kabel lepas (I2C Code: %d)! Menunggu sensor dipasang kembali...\n", i2cStatus);
    digitalWrite(LED_INDICATOR_PIN, LOW); // Matikan lampu LED

    // Coba inisialisasi ulang jika baru saja dicolokkan kembali
    accel.begin();
    delay(1000);
    return; // Hentikan transmisi data palsu ke web saat sensor dicabut
  }

  // Buffer data mentah HANYA disimpan lokal di ESP32 (tidak dikirim ke server web)
  float samplesY[SAMPLING_WINDOW_SIZE];
  float samplesZ[SAMPLING_WINDOW_SIZE];

  float minZ = 999.0f, maxZ = -999.0f;
  int wampCountZ = 0, wampCountY = 0;

  // 1. Pengambilan 50 Sampel Getaran Berurutan @ 50 Hz (Window 1.0 Detik)
  for (int i = 0; i < SAMPLING_WINDOW_SIZE; i++) {
    sensors_event_t event;
    accel.getEvent(&event);

    // Konversi percepatan sumbu Y dan Z dari m/s^2 ke satuan g (1 g = 9.80665 m/s^2)
    float ay = event.acceleration.y / 9.80665f;
    float az = event.acceleration.z / 9.80665f;

    samplesY[i] = ay;
    samplesZ[i] = az;

    if (az < minZ) minZ = az;
    if (az > maxZ) maxZ = az;

    // Willison Amplitude (WAMP): menghitung perubahan antar-sampel >= 8 LSB (~0.0312 g)
    if (i > 0) {
      if (fabsf(samplesZ[i] - samplesZ[i - 1]) >= WAMP_THRESHOLD_G) wampCountZ++;
      if (fabsf(samplesY[i] - samplesY[i - 1]) >= WAMP_THRESHOLD_G) wampCountY++;
    }

    delay(SAMPLING_DELAY_MS);
  }

  // 2. Ekstraksi 3 Fitur Terpilih Domain Waktu (Sesuai Bab IV TA: WA_z, P2P_z, WA_y)
  float p2pZ     = maxZ - minZ;                 // Peak-to-Peak Z (g)
  float p2pZ_lsb = p2pZ / ADXL345_LSB_TO_G;     // Konversi ke LSB untuk input FIS Bab IV
  float wampZ    = (float)wampCountZ;           // WA_z (jumlah pulsa 0..49)
  float wampY    = (float)wampCountY;           // WA_y (jumlah pulsa 0..49)

  // 3. Klasifikasi Kondisi Roda Gigi dengan FIS Mamdani Terkuantisasi (Bab IV)
  float fisScore = runBab4MamdaniFIS(wampZ, p2pZ_lsb, wampY);
  String condition = "NORMAL";
  float confidenceScore = 98.5f;

  if (fisScore >= FIS_T_UPPER) {
    condition = "DAMAGED";
    confidenceScore = min(99.5f, 92.0f + ((fisScore - FIS_T_UPPER) / 30.0f) * 7.5f);
  } else if (fisScore >= FIS_T_LOWER) {
    condition = "SCORING";
    confidenceScore = 91.5f;
  } else {
    condition = "NORMAL";
    confidenceScore = min(99.2f, 94.0f + ((FIS_T_LOWER - fisScore) / 35.0f) * 5.2f);
  }

  // 4. Kirim HANYA 3 Fitur Terpilih & Hasil Klasifikasi ke Web (Data mentah tetap di ESP32)
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    String endpoint = String(SERVER_BASE_URL) + "/api/telemetry";

    http.begin(endpoint);
    http.addHeader("Content-Type", "application/json");
    http.addHeader("Accept", "application/json");
    http.setTimeout(3000);

    StaticJsonDocument<512> doc;
    doc["node_code"]        = NODE_CODE;
    doc["wamp_z"]           = (int)wampCountZ;
    doc["p2p_z"]            = roundf(p2pZ * 10000.0f) / 10000.0f;
    doc["wamp_y"]           = (int)wampCountY;
    doc["condition"]        = condition;
    doc["confidence_score"] = roundf(confidenceScore * 10.0f) / 10.0f;
    doc["fis_score"]        = roundf(fisScore * 100.0f) / 100.0f;
    doc["sampling_rate_hz"] = 50;

    String jsonPayload;
    serializeJson(doc, jsonPayload);

    int httpCode = http.POST(jsonPayload);

    if (httpCode == 200 || httpCode == 201) {
      digitalWrite(LED_INDICATOR_PIN, HIGH);
      Serial.printf("[KIRIM SUKSES] WA_z: %d | P2P_z: %.4f g | WA_y: %d | FIS(z): %.2f | Kondisi: %s (Raw lokal ESP32 terakhir Y=%.3fg Z=%.3fg)\n",
                    wampCountZ, p2pZ, wampCountY, fisScore, condition.c_str(), samplesY[SAMPLING_WINDOW_SIZE - 1], samplesZ[SAMPLING_WINDOW_SIZE - 1]);
      digitalWrite(LED_INDICATOR_PIN, LOW);
    } else {
      Serial.printf("[HTTP ERROR %d] Gagal kirim ke %s. Pesan: %s\n",
                    httpCode, endpoint.c_str(), http.errorToString(httpCode).c_str());
    }
    http.end();
  } else {
    // Tampilkan di serial monitor jika mode offline
    Serial.printf("[OFFLINE] WA_z: %d | P2P_z: %.4f g | WA_y: %d | FIS(z): %.2f | Kondisi: %s\n",
                  wampCountZ, p2pZ, wampCountY, fisScore, condition.c_str());
  }

  delay(5); // Jeda singkat watchdog; 50 sampel x 20 ms = 1 detik per window
}
