// =========================================================================================
// GEARSENSE IoT: ADXL345 SPI (4-Wire) + RANDOM FOREST (300 TREES) + LARAVEL TELEMETRY
// Board : ESP32 Dev Module (DOIT ESP32 DEVKIT V1)
// Sensor: ADXL345 via SPI (CS=5, MISO=19, MOSI=23, SCK=18)
// =========================================================================================

#include <Arduino.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include <SPI.h>
#include <ArduinoJson.h>
#include <math.h>
#include <stdint.h>

#include "secrets.h"
#include "TA_GEAR_RF_Model.h"

/* =========================================================================================
 * 1. PENGATURAN KONEKSI WIFI & ALAMAT SERVER WEB LARAVEL
 * ========================================================================================= */
// Kredensial dibaca dari file lokal "secrets.h" (salin dari "secrets.example.h", tidak di-commit ke Git)
const char* WIFI_SSID       = GEARSENSE_WIFI_SSID;
const char* WIFI_PASSWORD   = GEARSENSE_WIFI_PASSWORD;
const char* SERVER_BASE_URL = GEARSENSE_SERVER_BASE_URL;
const char* NODE_CODE       = GEARSENSE_NODE_CODE;
const char* IOT_API_KEY     = GEARSENSE_IOT_API_KEY;

/* =========================================================================================
 * 2. KONFIGURASI PIN SPI & SENSOR ADXL345
 * ========================================================================================= */
static constexpr int PIN_ADXL_SCK      = 18; // SCL pada modul ADXL345
static constexpr int PIN_ADXL_MISO     = 19; // SDO pada modul ADXL345
static constexpr int PIN_ADXL_MOSI     = 23; // SDA / SDI pada modul ADXL345
static constexpr int PIN_ADXL_CS       = 5;  // CS pada modul ADXL345
static constexpr int LED_INDICATOR_PIN = 2;  // Onboard LED ESP32 (berkedip saat kirim sukses)

// ADXL345 mendukung SPI Mode 3, clock dijaga pada 5 MHz
static SPISettings ADXL_SPI_SETTINGS(5000000, MSBFIRST, SPI_MODE3);

// Register ADXL345
static constexpr uint8_t REG_DEVID       = 0x00;
static constexpr uint8_t REG_BW_RATE     = 0x2C;
static constexpr uint8_t REG_POWER_CTL   = 0x2D;
static constexpr uint8_t REG_INT_ENABLE  = 0x2E;
static constexpr uint8_t REG_INT_MAP     = 0x2F;
static constexpr uint8_t REG_INT_SOURCE  = 0x30;
static constexpr uint8_t REG_DATA_FORMAT = 0x31;
static constexpr uint8_t REG_DATAX0      = 0x32;

static constexpr uint8_t ADXL345_DEVICE_ID = 0xE5;
static constexpr uint8_t INT_DATA_READY    = 0x80;

/* =========================================================================================
 * 3. PARAMETER PIPELINE DATA & RANDOM FOREST (SESUAI TRAINING PYTHON)
 * ========================================================================================= */
static constexpr uint16_t WINDOW_SIZE           = 50;      // 50 sampel non-overlapping (1 detik @ 50 Hz)
static constexpr uint32_t MAX_CONTINUITY_GAP_US = 30000UL; // 1.5 x 20 ms
static constexpr uint32_t DATA_READY_TIMEOUT_US = 50000UL;

// Faktor skala hasil kalibrasi dataset: 0.038246 m/s^2 per count, pembulatan 4 angka desimal
static constexpr double M_S2_PER_COUNT       = 0.038246;
static constexpr double SIGNAL_DECIMAL_SCALE = 10000.0;

// FULL_RES (bit 3) + RANGE ±2g (00) + 4-wire SPI => 0x08; ODR 50 Hz => 0x09
static constexpr uint8_t ADXL_DATA_FORMAT_FULL_RES_2G = 0x08;
static constexpr uint8_t ADXL_BW_RATE_50_HZ           = 0x09;

// Buffer window non-overlapping
static double windowY[WINDOW_SIZE];
static double windowZ[WINDOW_SIZE];
static uint16_t windowCount = 0;
static bool havePreviousSampleTime = false;
static uint32_t previousSampleTimeUs = 0;
static uint32_t totalWindows = 0;
static uint32_t discardedPartialWindows = 0;
static bool saturationWarningShown = false;
static bool adxlReady = false;

/* =========================================================================================
 * 4. FUNGSI LOW-LEVEL SPI ADXL345
 * ========================================================================================= */
static uint8_t adxlReadRegister(uint8_t reg) {
  SPI.beginTransaction(ADXL_SPI_SETTINGS);
  digitalWrite(PIN_ADXL_CS, LOW);
  SPI.transfer(0x80 | (reg & 0x3F)); // READ, single byte
  uint8_t value = SPI.transfer(0x00);
  digitalWrite(PIN_ADXL_CS, HIGH);
  SPI.endTransaction();
  return value;
}

static void adxlWriteRegister(uint8_t reg, uint8_t value) {
  SPI.beginTransaction(ADXL_SPI_SETTINGS);
  digitalWrite(PIN_ADXL_CS, LOW);
  SPI.transfer(reg & 0x3F); // WRITE, single byte
  SPI.transfer(value);
  digitalWrite(PIN_ADXL_CS, HIGH);
  SPI.endTransaction();
}

static bool adxlVerifyRegister(uint8_t reg, uint8_t expected, uint8_t mask, const char* registerName) {
  const uint8_t actual = adxlReadRegister(reg);
  const bool valid = ((actual & mask) == (expected & mask));

  Serial.printf("[ADXL345 SPI] Register %s readback: 0x%02X\n", registerName, actual);

  if (!valid) {
    Serial.printf("[ADXL345 ERROR] %s tidak cocok. Nilai mask yang diharapkan: 0x%02X\n", registerName, expected & mask);
  }

  return valid;
}

static bool adxlReadXYZRaw(int16_t &x, int16_t &y, int16_t &z) {
  uint8_t data[6];

  SPI.beginTransaction(ADXL_SPI_SETTINGS);
  digitalWrite(PIN_ADXL_CS, LOW);
  SPI.transfer(0xC0 | (REG_DATAX0 & 0x3F)); // READ + MULTI-BYTE
  for (uint8_t i = 0; i < 6; ++i) {
    data[i] = SPI.transfer(0x00);
  }
  digitalWrite(PIN_ADXL_CS, HIGH);
  SPI.endTransaction();

  // Register ADXL345 little-endian, signed two's complement
  x = (int16_t)((uint16_t)data[1] << 8 | data[0]);
  y = (int16_t)((uint16_t)data[3] << 8 | data[2]);
  z = (int16_t)((uint16_t)data[5] << 8 | data[4]);
  return true;
}

static bool adxlWaitForDataReady(uint32_t timeoutUs) {
  const uint32_t startUs = micros();
  while ((uint32_t)(micros() - startUs) < timeoutUs) {
    const uint8_t source = adxlReadRegister(REG_INT_SOURCE);
    if (source & INT_DATA_READY) {
      return true;
    }
    delayMicroseconds(200);
  }
  return false;
}

static bool adxlInitialize() {
  pinMode(PIN_ADXL_CS, OUTPUT);
  digitalWrite(PIN_ADXL_CS, HIGH);

  SPI.begin(PIN_ADXL_SCK, PIN_ADXL_MISO, PIN_ADXL_MOSI, PIN_ADXL_CS);
  delay(10);

  const uint8_t deviceId = adxlReadRegister(REG_DEVID);
  Serial.printf("[ADXL345 SPI] DEVID: 0x%02X ", deviceId);

  if (deviceId != ADXL345_DEVICE_ID) {
    Serial.println("(GAGAL!)");
    Serial.println("[ADXL345 ERROR] Sensor tidak terdeteksi. Periksa kabel 3.3V, GND, CS(5), SCK(18), MISO/SDO(19), MOSI/SDA(23).");
    return false;
  }
  Serial.println("(BERHASIL!)");

  // Standby sebelum mengubah konfigurasi register
  adxlWriteRegister(REG_POWER_CTL, 0x00);
  // FULL_RES ±2g, 4-wire SPI
  adxlWriteRegister(REG_DATA_FORMAT, ADXL_DATA_FORMAT_FULL_RES_2G);
  // Output Data Rate = 50 Hz
  adxlWriteRegister(REG_BW_RATE, ADXL_BW_RATE_50_HZ);
  // Aktifkan flag DATA_READY pada INT_SOURCE (polling via SPI tanpa kabel INT1)
  adxlWriteRegister(REG_INT_MAP, 0x00);
  adxlWriteRegister(REG_INT_ENABLE, INT_DATA_READY);
  // Masuk mode pengukuran
  adxlWriteRegister(REG_POWER_CTL, 0x08);
  delay(100);

  // Verifikasi ulang agar konfigurasi dipastikan sampai ke register sensor
  bool configurationValid = true;
  configurationValid &= adxlVerifyRegister(REG_DATA_FORMAT, ADXL_DATA_FORMAT_FULL_RES_2G, 0x7F, "DATA_FORMAT");
  configurationValid &= adxlVerifyRegister(REG_BW_RATE, ADXL_BW_RATE_50_HZ, 0x1F, "BW_RATE");
  configurationValid &= adxlVerifyRegister(REG_INT_MAP, 0x00, INT_DATA_READY, "INT_MAP");
  configurationValid &= adxlVerifyRegister(REG_INT_ENABLE, INT_DATA_READY, INT_DATA_READY, "INT_ENABLE");
  configurationValid &= adxlVerifyRegister(REG_POWER_CTL, 0x08, 0x08, "POWER_CTL");

  if (!configurationValid) {
    Serial.println("[ADXL345 ERROR] Verifikasi register ADXL345 gagal.");
    return false;
  }

  Serial.println("[ADXL345 SPI] Verifikasi register berhasil.");
  Serial.println("[ADXL345 SPI] Mode 3 @ 5 MHz | ODR: 50 Hz | Range: +-2g FULL_RES | Skala: 0.038246 m/s^2/count");
  return true;
}

/* =========================================================================================
 * 5. KONVERSI SINYAL & EKSTRAKSI 3 FITUR TERPILIH (m/s^2)
 * ========================================================================================= */
static double convertRawToDatasetAcceleration(int16_t rawCount) {
  const double acceleration = (double)rawCount * M_S2_PER_COUNT;
  return round(acceleration * SIGNAL_DECIMAL_SCALE) / SIGNAL_DECIMAL_SCALE;
}

static void calculateSelectedFeatures(float features[3]) {
  double waveformLengthZ = 0.0;
  double waveformLengthY = 0.0;
  double minZ = windowZ[0];
  double maxZ = windowZ[0];

  for (uint16_t i = 1; i < WINDOW_SIZE; ++i) {
    waveformLengthZ += fabs(windowZ[i] - windowZ[i - 1]);
    waveformLengthY += fabs(windowY[i] - windowY[i - 1]);
    if (windowZ[i] < minZ) minZ = windowZ[i];
    if (windowZ[i] > maxZ) maxZ = windowZ[i];
  }

  const double peakToPeakZ = maxZ - minZ;

  // Urutan wajib sesuai model Random Forest di TA_GEAR_RF_Model.h:
  features[0] = (float)waveformLengthZ; // Waveform_Length_Z (m/s^2)
  features[1] = (float)peakToPeakZ;     // Peak_to_Peak_Z (m/s^2)
  features[2] = (float)waveformLengthY; // Waveform_Length_Y (m/s^2)
}

static String mapRfClassToApiCondition(uint8_t prediction) {
  // Kelas TA_GEAR_RF_Model.h: 0 = Normal, 1 = Rusak, 2 = Terkikis
  switch (prediction) {
    case 1:  return "DAMAGED";
    case 2:  return "SCORING";
    default: return "NORMAL";
  }
}

/* =========================================================================================
 * 6. PENGIRIMAN TELEMETRI KE BACKEND LARAVEL
 * ========================================================================================= */
static void sendTelemetryToServer(float wlZ, float p2pZ, float wlY, const String &condition, float confidencePct, uint32_t inferenceTimeUs) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.printf("[OFFLINE] WL_z: %.4f m/s^2 | P2P_z: %.4f m/s^2 | WL_y: %.4f m/s^2 | RF: %s (%.2f%%) | %lu us\n",
                  wlZ, p2pZ, wlY, condition.c_str(), confidencePct, (unsigned long)inferenceTimeUs);
    return;
  }

  HTTPClient http;
  WiFiClientSecure secureClient;
  String endpoint = String(SERVER_BASE_URL) + "/api/telemetry";

  if (endpoint.startsWith("https://")) {
    secureClient.setInsecure(); // Mengizinkan koneksi HTTPS hosting tanpa pin CA manual
    http.begin(secureClient, endpoint);
  } else {
    http.begin(endpoint);
  }

  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept", "application/json");
  http.addHeader("X-API-KEY", IOT_API_KEY);
  http.setTimeout(3000);

  StaticJsonDocument<512> doc;
  float wlZRounded  = roundf(wlZ * 10000.0f) / 10000.0f;
  float p2pZRounded = roundf(p2pZ * 10000.0f) / 10000.0f;
  float wlYRounded  = roundf(wlY * 10000.0f) / 10000.0f;
  float confRounded = roundf(confidencePct * 10.0f) / 10.0f;

  doc["node_code"]        = NODE_CODE;
  doc["wl_z"]             = wlZRounded;
  doc["wamp_z"]           = wlZRounded;  // Kompatibilitas kolom database existing
  doc["p2p_z"]            = p2pZRounded;
  doc["wl_y"]             = wlYRounded;
  doc["wamp_y"]           = wlYRounded;  // Kompatibilitas kolom database existing
  doc["condition"]        = condition;
  doc["confidence_score"] = confRounded;
  doc["rf_score"]         = confRounded;
  doc["fis_score"]        = confRounded; // Kompatibilitas kolom skor existing
  doc["sampling_rate_hz"] = 50;

  String jsonPayload;
  serializeJson(doc, jsonPayload);

  int httpCode = http.POST(jsonPayload);

  if (httpCode == 200 || httpCode == 201) {
    digitalWrite(LED_INDICATOR_PIN, HIGH);
    Serial.printf("[KIRIM SUKSES] WL_z: %.4f m/s^2 | P2P_z: %.4f m/s^2 | WL_y: %.4f m/s^2 | RF: %s (%.2f%%) | %lu us\n",
                  wlZRounded, p2pZRounded, wlYRounded, condition.c_str(), confidencePct, (unsigned long)inferenceTimeUs);
    digitalWrite(LED_INDICATOR_PIN, LOW);
  } else {
    Serial.printf("[HTTP ERROR %d] Gagal kirim ke %s. Pesan: %s\n",
                  httpCode, endpoint.c_str(), http.errorToString(httpCode).c_str());
  }

  http.end();
}

static void runRandomForestAndSend() {
  float features[TAGEAR_RF_N_FEATURES] = {0.0f, 0.0f, 0.0f};
  float probabilities[TAGEAR_RF_N_CLASSES] = {0.0f, 0.0f, 0.0f};

  calculateSelectedFeatures(features);

  const uint32_t inferenceStartUs = micros();
  const uint8_t prediction = tagear_rf_predict(features, probabilities);
  const uint32_t inferenceTimeUs = (uint32_t)(micros() - inferenceStartUs);

  ++totalWindows;

  if (prediction == 255) {
    Serial.println("[RF ERROR] Traversal Random Forest mengembalikan prediksi tidak valid (255).");
    return;
  }

  const String condition = mapRfClassToApiCondition(prediction);
  const float confidencePct = probabilities[prediction] * 100.0f;

  Serial.printf("\n[WINDOW #%lu] %s (Normal=%.1f%%, Rusak=%.1f%%, Terkikis=%.1f%%)\n",
                (unsigned long)totalWindows,
                tagear_rf_class_name(prediction),
                probabilities[0] * 100.0f,
                probabilities[1] * 100.0f,
                probabilities[2] * 100.0f);

  sendTelemetryToServer(features[0], features[1], features[2], condition, confidencePct, inferenceTimeUs);

  // Reset stempel waktu setelah HTTP POST agar jeda jaringan tidak dianggap sampling gap oleh window berikutnya
  havePreviousSampleTime = false;
}

/* =========================================================================================
 * SETUP() - Dijalankan Sekali Saat ESP32 Menyala
 * ========================================================================================= */
void setup() {
  Serial.begin(115200);
  delay(1200);

  Serial.println("\n============================================================");
  Serial.println("  GEARSENSE IoT: ADXL345 SPI + RANDOM FOREST (300 TREES)    ");
  Serial.println("============================================================");
  Serial.printf("Model RF : %u trees | %lu nodes | %u fitur (WL_z, P2P_z, WL_y)\n",
                TAGEAR_RF_N_TREES, (unsigned long)TAGEAR_RF_N_NODES, TAGEAR_RF_N_FEATURES);

  pinMode(LED_INDICATOR_PIN, OUTPUT);
  digitalWrite(LED_INDICATOR_PIN, LOW);

  // 1. Inisialisasi SPI & Sensor ADXL345
  adxlReady = adxlInitialize();

  // 2. Menghubungkan ke Jaringan WiFi
  Serial.printf("\n[WiFi] Menghubungkan ke: %s ", WIFI_SSID);
  WiFi.mode(WIFI_STA);
  WiFi.persistent(false);
  WiFi.setAutoReconnect(true);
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
    Serial.println("\n[WiFi] Belum terhubung. Cek SSID/Password dan pastikan hotspot 2.4 GHz.");
  }

  Serial.println("\n[GEARSENSE] Sistem siap. Mengakuisisi 50 sampel @ 50 Hz per window...\n");
}

/* =========================================================================================
 * LOOP() - Akuisisi SPI 50 Hz, Ekstraksi Fitur m/s^2, Random Forest & Kirim HTTP
 * ========================================================================================= */
void loop() {
  // Cek koneksi WiFi otomatis dengan jeda 15 detik agar tidak spam WiFi.begin()
  static unsigned long lastWifiRetryMs = 0;
  if (WiFi.status() != WL_CONNECTED) {
    unsigned long nowMs = millis();
    if (nowMs - lastWifiRetryMs >= 15000UL) {
      lastWifiRetryMs = nowMs;
      Serial.printf("[WiFi] Status=%d, menyambung ulang ke %s...\n", (int)WiFi.status(), WIFI_SSID);
      WiFi.disconnect(false);
      WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    }
  }

  // Pastikan ADXL345 terhubung di bus SPI
  if (!adxlReady) {
    adxlReady = adxlInitialize();
    if (!adxlReady) {
      delay(2000);
      return;
    }
  }

  if (!adxlWaitForDataReady(DATA_READY_TIMEOUT_US)) {
    if (windowCount > 0) {
      ++discardedPartialWindows;
      windowCount = 0;
      Serial.println("[ADXL345 WARNING] Data-ready timeout. Window parsial dibuang.");
    } else {
      Serial.println("[ADXL345 WARNING] Menunggu data-ready ADXL345. Cek kabel SPI.");
      if (adxlReadRegister(REG_DEVID) != ADXL345_DEVICE_ID) {
        adxlReady = false;
      }
    }
    havePreviousSampleTime = false;
    delay(5);
    return;
  }

  int16_t rawX = 0, rawY = 0, rawZ = 0;
  if (!adxlReadXYZRaw(rawX, rawY, rawZ)) {
    return;
  }

  const uint32_t sampleTimeUs = micros();

  // Aturan kontinuitas training pipeline: jika jeda > 30 ms, buang window parsial
  if (havePreviousSampleTime) {
    const uint32_t intervalUs = (uint32_t)(sampleTimeUs - previousSampleTimeUs);
    if (intervalUs > MAX_CONTINUITY_GAP_US) {
      if (windowCount > 0) {
        ++discardedPartialWindows;
        Serial.printf("[ADXL345 WARNING] Sampling gap %lu us (>30 ms). Window parsial dibuang.\n",
                      (unsigned long)intervalUs);
      }
      windowCount = 0;
    }
  }

  previousSampleTimeUs = sampleTimeUs;
  havePreviousSampleTime = true;

  // Konversi ke m/s^2 sesuai skala dataset (0.038246) & pembulatan 4 desimal
  const double accelX = convertRawToDatasetAcceleration(rawX);
  const double accelY = convertRawToDatasetAcceleration(rawY);
  const double accelZ = convertRawToDatasetAcceleration(rawZ);
  (void)accelX; // Diakuisisi untuk kelengkapan XYZ; 3 fitur RF memakai sumbu Y dan Z

  if (!saturationWarningShown && (abs(rawX) >= 500 || abs(rawY) >= 500 || abs(rawZ) >= 500)) {
    Serial.println("[ADXL345 WARNING] Pembacaan mendekati batas range +-2g. Periksa potensi clipping.");
    saturationWarningShown = true;
  }

  windowY[windowCount] = accelY;
  windowZ[windowCount] = accelZ;
  ++windowCount;

  if (windowCount >= WINDOW_SIZE) {
    runRandomForestAndSend();
    windowCount = 0;
  }
}
