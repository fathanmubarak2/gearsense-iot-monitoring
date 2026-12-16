# ⚙️ GEARSENSE: IoT & Edge-AI Gear Vibration Monitoring System

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![ESP32](https://img.shields.io/badge/Hardware-ESP32-E7352C?style=for-the-badge&logo=espressif&logoColor=white)](https://www.espressif.com/)
[![Sensor](https://img.shields.io/badge/Sensor-ADXL345-0071C5?style=for-the-badge)](https://www.analog.com/)
[![Telegram](https://img.shields.io/badge/Alerts-Telegram_Bot-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://telegram.org)
[![Standard](https://img.shields.io/badge/Model-Random_Forest-059669?style=for-the-badge)](#standar-klasifikasi-random-forest)

**GEARSENSE** adalah sistem pemantauan kondisi getaran roda gigi (*Condition-Based Monitoring & Predictive Maintenance*) pada transmisi konveyor berbasis **Internet of Things (IoT)** dan **Edge Computing**. Sistem ini memanfaatkan mikrokontroler **ESP32** dan sensor akselerometer tri-aksial **ADXL345** via **SPI 4-wire** (`FULL_RES` $\pm 2\text{ g}$, $50\text{ Hz}$) untuk mengekstraksi **3 fitur terpilih domain waktu** dalam satuan $\text{m/s}^2$ (`WL_z`, `P2P_z`, `WL_y`), mengklasifikasikan kondisi roda gigi secara lokal (*edge*) menggunakan **Random Forest (300 Trees)**, serta mengirimkan peringatan dini anomali melalui **Bot Telegram**.

---

## 🌟 Fitur Utama Sistem

1. **Edge Feature Extraction pada Mikrokontroler ESP32 (50 Hz):**
   - Akuisisi sinyal mentah dilakukan secara lokal di ESP32 (`50 Hz`, jendela non-overlapping `50` sampel / `1.0` detik, faktor skala $0.038246\text{ m/s}^2\text{/count}$) — **data mentah tetap berada di ESP32** dan tidak dikirim ke web.
   - Mengekstraksi **3 fitur terpilih** sesuai model training Python: **Waveform Length Sumbu Z (`WL_z`)**, **Peak-to-Peak Sumbu Z (`P2P_z`)**, dan **Waveform Length Sumbu Y (`WL_y`)** dalam satuan $\text{m/s}^2$.
2. **Klasifikasi Kondisi Berbasis Random Forest (300 Trees):**
   - Menggunakan 300 pohon keputusan (`TA_GEAR_RF_Model.h`) dengan probabilitas rata-rata antar pohon untuk mengelompokkan kondisi roda gigi menjadi 3 kelas:
     - 🟢 **NORMAL (`Normal`):** Kondisi transmisi optimal, pola gelombang getaran stabil dan bebas keausan.
     - 🟡 **SCORING (`Terkikis`):** Peringatan dini erosi *addendum* / keausan permukaan gigi transmisi.
     - 🔴 **DAMAGED (`Rusak`):** Kerusakan retak / patah gigi transmisi; konveyor harus segera dihentikan.
3. **Dashboard Web Telemetri Real-Time:**
   - **Dashboard Utama:** Ringkasan status kondisi roda gigi, metrik 3 fitur terpilih (`WL_z`, `P2P_z`, `WL_y` dalam $\text{m/s}^2$), timer pengujian sensor, distribusi kelas, dan log aktivitas insiden (`OPEN` $\rightarrow$ `RESOLVED`).
   - **Live Monitoring:** Pemantauan *streaming* `50 Hz` untuk 3 fitur terpilih, probabilitas kelas Random Forest, aliran klasifikasi *real-time*, serta panduan kategori kondisi.
   - **Riwayat Pengukuran:** Grafik tren historis `P2P_z` 24 jam & *real-time* 25 sampel, filter per node, pencarian & paginasi seluruh database, hapus data per rentang tanggal WIB / semua tanggal, serta ekspor CSV 3 fitur.
   - **Manajemen ESP32 & Konfigurasi Telegram:** Dukungan multi-node ESP32, pengelolaan pengguna (*Administrator* & *Operator*), serta pengaturan filter notifikasi Telegram (`Scoring` / `Damaged`).
4. **Early Warning System (EWS) Bot Telegram:**
   - Otomasi pengiriman pesan peringatan instan ke penerima aktif saat kondisi `SCORING` atau `DAMAGED` terdeteksi (mengikuti pengaturan checkbox aktif di web) dengan label klasifikasi pada baris teratas notifikasi.
   - Dilengkapi sistem *debounce cooldown* (30 detik) guna mencegah *spamming* dan *rate-limit* Telegram API.

---

## 🏗️ Arsitektur Sistem

```text
  ┌─────────────────────────────────────────────────────────────┐
  │                 TRANSMISI RODA GIGI KONVEYOR                │
  └──────────────────────────────┬──────────────────────────────┘
                                 │ Getaran Mekanis
                                 ▼
                     ┌───────────────────────┐
                     │ Sensor ADXL345 (SPI)  │
                     └───────────┬───────────┘
                                 │ 50 Hz (50 Sampel / 1 Detik)
                                 ▼
                     ┌───────────────────────┐
                     │ Node ESP32 (Edge AI)  │
                     │ • Data Mentah Lokal   │
                     │ • WL_z, P2P_z, WL_y   │
                     │ • Random Forest (300) │
                     └───────────┬───────────┘
                                 │ HTTP POST JSON (WiFi)
                                 ▼
                ┌───────────────────────────────────┐
                │       SERVER WEB GEARSENSE        │
                │  • Laravel 10 Backend & REST API  │
                │  • Database MySQL / Telemetri     │
                │  • Dashboard Real-Time (Chart.js) │
                └─────────┬───────────────┬─────────┘
                          │               │
        Alert Notifikasi  │               │ Visualisasi Data
                          ▼               ▼
                ┌──────────────────┐    ┌──────────────────┐
                │   BOT TELEGRAM   │    │  BROWSER CLIENT  │
                │ (@Gearsensebot)  │    │ (PC / Smartphone)│
                └──────────────────┘    └──────────────────┘
```

---

## 🔌 Skema Wiring Hardware (ESP32 ke ADXL345)

Komunikasi antara ESP32 dan ADXL345 menggunakan protokol **SPI 4-Wire (`SPI_MODE3`, `5 MHz`)**:

| Pin ADXL345 | Pin ESP32 (DOIT V1) | Keterangan |
| :--- | :--- | :--- |
| **VCC** | **3.3V** | Tegangan operasi modul ADXL345 (Gunakan 3.3V) |
| **GND** | **GND** | Ground bersama |
| **CS** | **GPIO 5** | Chip Select (SS) bus SPI |
| **SDO** | **GPIO 19 (MISO)** | Jalur Data Keluar ADXL345 ke ESP32 |
| **SDA / SDI** | **GPIO 23 (MOSI)** | Jalur Data Masuk ESP32 ke ADXL345 |
| **SCL** | **GPIO 18 (SCK)** | Jalur Clock Serial SPI |

> Panduan fisik wiring selengkapnya tersedia di: [`firmware/PANDUAN_HARDWARE_IOT.md`](firmware/PANDUAN_HARDWARE_IOT.md).

---

## 💻 Panduan Instalasi & Menjalankan Web

### 1. Prasyarat Sistem
* PHP >= 8.1 dengan ekstensi `pdo_mysql`, `curl`, `mbstring`, `openssl`
* Composer 2.x
* Database Server (MySQL / MariaDB via XAMPP / Laragon)

### 2. Kloning Repositori
```bash
git clone https://github.com/fathanmubarak2/gearsense-iot-monitoring.git
cd gearsense-iot-monitoring
```

### 3. Instal Dependensi
```bash
composer install
```

### 4. Konfigurasi Lingkungan (`.env`)
Salin file template `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database dan timezone pada file `.env`:
```env
APP_NAME=GearSense
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gearsensedb
DB_USERNAME=root
DB_PASSWORD=

GEARSENSE_IOT_API_KEY=ganti_dengan_api_key_iot_rahasia
```

### 5. Generate Application Key & Migrasi Database
```bash
php artisan key:generate
php artisan migrate --seed
```

### 6. Jalankan Server Web
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Buka browser pada: `http://localhost:8000` (atau IP laptop Anda pada jaringan lokal).

---

## 🚀 Panduan Pengunggahan Firmware ESP32

1. Buka aplikasi **Arduino IDE**.
2. Buka berkas: [`firmware/gearsense_firmware/gearsense_firmware.ino`](firmware/gearsense_firmware/gearsense_firmware.ino).
3. Pastikan *library* berikut telah terinstal pada Library Manager:
   * `Adafruit ADXL345` (oleh Adafruit)
   * `Adafruit Unified Sensor` (oleh Adafruit)
   * `ArduinoJson` (oleh Benoit Blanchon, v6.x)
4. Sesuaikan konstanta koneksi pada bagian atas kode:
   ```cpp
   const char* WIFI_SSID     = "NAMA_WIFI_ATAU_HOTSPOT_ANDA";
   const char* WIFI_PASSWORD = "PASSWORD_WIFI_ANDA";
   const char* SERVER_BASE_URL = "http://192.168.1.XXX:8000"; // IP Laptop Anda
   const char* IOT_API_KEY   = "SAMA_DENGAN_GEARSENSE_IOT_API_KEY_DI_ENV";
   ```
5. Pilih Board: **ESP32 Dev Module** dan Port COM yang sesuai.
6. Klik **Upload**. Pantau proses melalui Serial Monitor (Baud Rate: `115200`).

---

## 📡 Dokumentasi Endpoint Telemetri Sensor

* **Endpoint:** `POST /api/telemetry`
* **Header Wajib:** `Content-Type: application/json`, `X-API-KEY: <GEARSENSE_IOT_API_KEY>`
* **Format:** `application/json`
* **Contoh Payload:**
```json
{
  "node_code": "ESP32-GEARSENSE-01",
  "wamp_z": 4,
  "p2p_z": 0.0624,
  "wamp_y": 5,
  "condition": "NORMAL",
  "confidence_score": 98.5,
  "fis_score": 45.20,
  "sampling_rate_hz": 50
}
```
