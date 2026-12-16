# Panduan Perangkat Keras IoT & Firmware ESP32 Gearsense
**Sistem Deteksi Kerusakan Roda Gigi Konveyor Berbasis AI & IoT**  
*Program Studi Teknik Informatika, Fakultas Teknologi Informasi, Universitas YARSI*

---

## 1. Daftar Komponen Kebutuhan (Bill of Materials)

| No | Komponen | Spesifikasi / Model | Fungsi Utama |
|---|---|---|---|
| 1 | **Mikrokontroler** | ESP32 DevKit V1 (30 atau 38 pin) | Mengambil sinyal getaran, ekstraksi fitur statistik, dan komunikasi WiFi ke server web |
| 2 | **Sensor Getaran** | ADXL345 Digital Accelerometer (SPI 4-Wire) | Membaca getaran (`FULL_RES` $\pm 2\text{ g}$, $50\text{ Hz}$, skala $0.038246\text{ m/s}^2\text{/count}$) |
| 3 | **Driver Motor** | Modul L298N / MOSFET IRF520 / Relay 5V | Mengatur saklar putar dan kecepatan (PWM) motor DC konveyor |
| 4 | **Motor Penggerak** | Motor DC Gearbox 12V / 24V | Penggerak transmisi sabuk konveyor dan roda gigi uji |
| 5 | **Catu Daya** | Adaptor 12V (untuk motor) & Micro-USB 5V (ESP32) | Sumber tegangan operasional perangkat keras |
| 6 | **Kabel & Breadboard**| Jumper Wire (Male-to-Female, Male-to-Male) | Penghubung sirkuit antar modul |

---

## 2. Skema Pengkabelan & Pinout Lengkap

### A. Pengkabelan Sensor ADXL345 ke ESP32 (Komunikasi SPI 4-Wire)

> [!IMPORTANT]
> Gunakan **SPI 4-wire** (`SPI_MODE3`, clock `5 MHz`). Pastikan modul ADXL345 diberi catu daya **3.3V** dan *common ground* yang sama dengan ESP32.

| Pin ADXL345 | Pin ESP32 DevKit | Keterangan |
|---|---|---|
| **VCC** | **3V3** | Tegangan logika sensor 3.3V (stabil) |
| **GND** | **GND** | Ground bersama (*common ground*) |
| **CS** | **GPIO 5** | Chip Select (SS) bus SPI |
| **SDO** | **GPIO 19 (MISO)** | Master In Slave Out (*Data Out* ADXL345) |
| **SDA / SDI** | **GPIO 23 (MOSI)** | Master Out Slave In (*Data In* ADXL345) |
| **SCL** | **GPIO 18 (SCK)** | Serial Clock bus SPI |

---

### B. Pengkabelan Driver Motor L298N ke ESP32 & Motor DC

| Pin Modul L298N | Terhubung Ke | Keterangan |
|---|---|---|
| **ENA (Jumper dicabut)**| **GPIO 25 (ESP32)** | Sinyal PWM kecepatan motor (0 - 255) |
| **IN1** | **GPIO 26 (ESP32)** | Kontrol arah putar / saklar ON-OFF motor |
| **IN2** | **GND (ESP32)** | Polaritas arah putar konveyor |
| **GND L298N** | **GND (ESP32) & GND Adaptor 12V** | **Wajib Common Ground** antar catu daya |
| **+12V Power** | **Kutub (+) Adaptor 12V** | Sumber daya motor konveyor |
| **OUT1 & OUT2** | **Terminal Motor DC** | Output daya ke motor penggerak konveyor |

---

## 3. Diagram Arsitektur Sirkuit

```mermaid
graph TD
    subgraph SENSOR_UNIT["Unit Akuisisi Getaran"]
        ADXL["Sensor ADXL345<br/>(SPI 4-Wire: Mode 3 @ 5 MHz)"]
    end

    subgraph MCU_UNIT["Unit Pengendali Utama"]
        ESP32["ESP32 DevKit V1<br/>- Dual Core 240MHz<br/>- WiFi 2.4GHz"]
    end

    subgraph ACTUATOR_UNIT["Unit Aktuasi Mesin"]
        L298N["Driver Motor L298N<br/>(PWM & Direction)"]
        MOTOR["Motor DC Gearbox<br/>Konveyor & Roda Gigi"]
        ADAPTOR["Catu Daya Eksternal<br/>Adaptor 12V"]
    end

    subgraph SERVER_UNIT["Server Gearsense (Laptop / Cloud)"]
        BACKEND["Laravel Backend API<br/>(http://IP_LAPTOP:8000)"]
        DASHBOARD["Dashboard Web<br/>Live Monitoring & Kontrol"]
    end

    ADXL -- "SPI SCK(18), MISO(19)<br/>MOSI(23), CS(5)" --> ESP32
    ESP32 -- "PWM Speed (GPIO 25)<br/>Run/Stop Dir (GPIO 26)" --> L298N
    ADAPTOR --> L298N
    L298N --> MOTOR

    ESP32 -- "HTTP POST /api/telemetry<br/>(WL_z, P2P_z, WL_y [m/s^2] & RF)" --> BACKEND
    BACKEND -- "JSON Response:<br/>device_command (Run/Stop, PWM)" --> ESP32
    BACKEND <--> DASHBOARD
```

---

## 4. Panduan Menjalankan Firmware di Arduino IDE

### Langkah 1: Instalasi Board ESP32 di Arduino IDE
1. Buka Arduino IDE $\rightarrow$ **File** $\rightarrow$ **Preferences**.
2. Pada kolom *Additional Boards Manager URLs*, tempelkan URL:
   ```
   https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json
   ```
3. Buka **Tools** $\rightarrow$ **Board** $\rightarrow$ **Boards Manager**, cari `esp32` oleh *Espressif Systems*, lalu klik **Install**.

### Langkah 2: Instalasi Pustaka (Libraries) yang Diperlukan
Buka **Sketch** $\rightarrow$ **Include Library** $\rightarrow$ **Manage Libraries...**, lalu pastikan pustaka berikut terinstal:
1. **`ArduinoJson`** (oleh Benoit Blanchon - versi 6 atau 7)

*(Komunikasi SPI ADXL345 diakses langsung melalui register SPI bawaan ESP32 `SPI.h` tanpa memerlukan library ADXL345 eksternal, sedangkan model `TA_GEAR_RF_Model.h` sudah dibundel satu folder dengan `gearsense_firmware.ino`.)*

### Langkah 3: Konfigurasi Parameter WiFi, IP Server & API Key
Salin file template `firmware/gearsense_firmware/secrets.example.h` menjadi `firmware/gearsense_firmware/secrets.h` (file `secrets.h` sudah masuk `.gitignore` agar kredensial tidak ter-push ke repositori), lalu isi nilainya:
```cpp
#define GEARSENSE_WIFI_SSID       "NAMA_WIFI_HOTSPOT_ANDA"
#define GEARSENSE_WIFI_PASSWORD   "PASSWORD_WIFI_ANDA"

// Cek IP Laptop Anda di Terminal Windows dengan perintah 'ipconfig'
#define GEARSENSE_SERVER_BASE_URL "http://192.168.1.100:8000"
#define GEARSENSE_NODE_CODE       "ESP32-GEARSENSE-01"

// Harus sama persis dengan GEARSENSE_IOT_API_KEY di file .env server
#define GEARSENSE_IOT_API_KEY     "API_KEY_IOT_DARI_ENV"
```

### Langkah 4: Upload Firmware ke ESP32
1. Hubungkan ESP32 ke port USB laptop menggunakan kabel data Micro-USB.
2. Di Arduino IDE, pilih board: **Tools** $\rightarrow$ **Board** $\rightarrow$ **ESP32 Arduino** $\rightarrow$ **DOIT ESP32 DEVKIT V1** (atau **ESP32 Dev Module**).
3. Atur skema partisi flash agar model Random Forest (300 trees) muat: **Tools** $\rightarrow$ **Partition Scheme** $\rightarrow$ **`Huge APP (3MB No OTA/1MB SPIFFS)`**.
4. Pilih port COM yang terdeteksi di **Tools** $\rightarrow$ **Port** (misal `COM3` / `COM4`).
5. Klik tombol **Upload** (tanda panah kanan).
6. Buka **Tools** $\rightarrow$ **Serial Monitor** pada kecepatan baud **115200**.

---

## 5. Cara Uji Coba Hardware Awal (Tanpa Mesin Konveyor)

Anda **TIDAK PERLU** menunggu mesin konveyor tiba untuk membuktikan hardware berfungsi:
1. Rangkai **ESP32 + ADXL345** di atas breadboard via kabel SPI (`3V3`, `GND`, `CS=5`, `SDO=19`, `SDA/SDI=23`, `SCL=18`).
2. Nyalakan server Laravel di laptop:
   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   *(Catatan: flag `--host=0.0.0.0` wajib agar server bisa diakses oleh ESP32 dari jaringan WiFi lokal).*
3. Pasang daya ESP32 $\rightarrow$ Perhatikan di Serial Monitor hingga muncul tulisan:
   ```text
   [ADXL345 SPI] DEVID: 0xE5 (BERHASIL!)
   [WiFi] Berhasil Terhubung!
   [KIRIM SUKSES] WL_z: 5.7750 m/s^2 | P2P_z: 0.4589 m/s^2 | WL_y: 6.3877 m/s^2 | RF: NORMAL (96.33%) | 1450 us
   ```
4. Buka browser di laptop ke halaman **Live Monitoring**:
   * Goyangkan sensor ADXL345 perlahan dengan tangan $\rightarrow$ Nilai getaran akan naik sebanding dengan getaran tangan Anda.
   * Ketukkan sensor perlahan ke meja $\rightarrow$ Sumbu Z akan mendeteksi lonjakan impak (*shock pulse*) dan status di web akan berubah menjadi deteksi anomali.
