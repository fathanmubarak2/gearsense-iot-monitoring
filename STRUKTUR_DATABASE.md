# 🗄️ DOKUMENTASI DAN KAMUS STRUKTUR DATABASE GEARSENSE
**Sistem Monitoring & Klasifikasi Kerusakan Roda Gigi Berbasis IoT dan AI**

---

## 📌 1. Pendahuluan & Filosofi Arsitektur Data

Sistem **GearSense** dirancang dengan arsitektur data time-series terstruktur untuk memantau kondisi roda gigi konveyor secara *real-time*. 

### 🔄 Aliran Data dari Sensor ke Database (Edge Computing & Windowing):
```
[ Sensor ADXL345 ]
       │  Membaca getaran 50 kali dalam 1 detik (Frekuensi Sampling: 50 Hz)
       ▼
[ Buffer Internal RAM ESP32 ]
       │  Edge Feature Extraction: Menghitung 8 Fitur Statistik Getaran
       │  (RMS, Peak-to-Peak Z/X/Y, Willison Amplitude, Kurtosis, Skewness, dll.)
       ▼
[ Paket JSON REST API ]  ──► (POST /api/telemetry per 1.0 detik)
       │
       ▼
[ Database MySQL GearSense ]  ──► Disimpan 1 Baris Rekaman per Detik!
```

> **💡 Mengapa 50 Hz menghasilkan 1 baris per detik di database?**
> Sensor ADXL345 mengambil 50 gelombang getaran per detik. Di ESP32, ke-50 titik ini dihitung menjadi parameter statistik (RMS, Kurtosis, P2P). Server kemudian menyimpan **1 paket hasil perhitungan tersebut per detik**. Dengan cara ini:
> 1. Database tidak cepat penuh / *bloated* (jika 50 baris per detik mentah disimpan, 1 jam = 180.000 baris!).
> 2. Kueri web dashboard, grafik 24 jam, dan ekspor CSV tetap ringan dan responsif.
> 3. Integritas data sinyal getaran tetap akurat sesuai standar industri **ISO 10816-3**.

---

## 📊 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    DEVICE_NODES ||--o{ VIBRATION_TELEMETRIES : "mengirimkan (node_code)"
    DEVICE_NODES ||--o{ INCIDENT_LOGS : "mencatat anomali (node_code)"
    USERS ||--o{ SECURITY_AUDIT_LOGS : "mencatat aksi (user_id)"
    TELEGRAM_CONFIGS ||--o{ TELEGRAM_RECIPIENTS : "mengirim notifikasi"

    DEVICE_NODES {
        bigint id PK
        varchar node_code UK "Kode Node ESP32"
        varchar node_name "Nama Unit Konveyor"
        varchar ip_address "IP Address WiFi"
        varchar mac_address "MAC Address ESP32"
        enum connection_status "ONLINE, STANDBY, OFFLINE"
        varchar sensor_model "ADXL345"
        varchar i2c_address "0x53"
        varchar firmware_version "v1.4.2-esp32"
        double battery_level "Persentase Daya"
        double temperature_c "Suhu Sensor"
        enum motor_state "RUNNING, STOPPED, EMERGENCY_STOP"
        int motor_speed_rpm "Kecepatan Motor (RPM)"
        int motor_speed_pwm "Sinyal PWM (0-255)"
        timestamp last_heartbeat_at "Heartbeat Terakhir"
    }

    VIBRATION_TELEMETRIES {
        bigint id PK
        varchar node_code FK "ESP32-GEARSENSE-01"
        double raw_z "Percepatan Z Radial (g)"
        double raw_x "Percepatan X Aksial (g)"
        double raw_y "Percepatan Y Tangensial (g)"
        double p2p_z "Peak-to-Peak Z (g)"
        double p2p_x "Peak-to-Peak X (g)"
        double p2p_y "Peak-to-Peak Y (g)"
        double wamp_z "Willison Amplitude Z"
        double wamp_y "Willison Amplitude Y"
        double rms_z "Root Mean Square Z (g)"
        double kurtosis_z "Kurtosis Z"
        double skewness_z "Skewness Z"
        enum condition "NORMAL, SCORING, DAMAGED"
        double confidence_score "Akurasi Prediksi (%)"
        double fis_score "Skor FIS Mamdani"
        int sampling_rate_hz "50 Hz"
        timestamp recorded_at "Waktu Sensor (WIB)"
    }

    INCIDENT_LOGS {
        bigint id PK
        varchar incident_code UK "INC-2026-xxx"
        varchar node_code FK "Node Terkait"
        enum severity "INFO, WARNING, CRITICAL"
        enum condition_detected "NORMAL, SCORING, DAMAGED"
        double peak_acceleration_g "Puncak Getaran (g)"
        double dominant_frequency_hz "Frekuensi Dominan"
        text prescriptive_action "SOP Penanganan"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        timestamp started_at "Waktu Mulai"
        timestamp resolved_at "Waktu Selesai"
        boolean telegram_notified "Status Kirim Telegram"
    }

    USERS {
        bigint id PK
        varchar user_code "USR-YRS-xxx"
        varchar name "Nama Lengkap"
        varchar username UK "Username Login"
        varchar password "Bcrypt Hash"
        enum role "ADMINISTRATOR, OPERATOR"
        varchar phone "Nomor Telepon"
        enum status "AKTIF, NONAKTIF"
        timestamp last_login_at "Waktu Login Terakhir"
        varchar last_login_ip "IP Login Terakhir"
    }

    TELEGRAM_CONFIGS {
        bigint id PK
        varchar bot_token "Token BotFather"
        varchar bot_username "@GearsenseAlertBot"
        double alert_threshold_g "Ambang Batas RMS (g)"
        boolean status_monitoring "Saklar Alert Aktif"
        boolean notify_on_scoring "Alert Terkikis"
        boolean notify_on_damaged "Alert Bahaya Rusak"
        boolean notify_on_disconnect "Alert Hardware Putus"
    }

    TELEGRAM_RECIPIENTS {
        bigint id PK
        varchar recipient_name "Nama Kontak / Grup"
        varchar chat_id "ID Chat Telegram"
        enum type "PERSONAL, GROUP, CHANNEL"
        boolean is_active "Status Aktif"
    }

    SECURITY_AUDIT_LOGS {
        bigint id PK
        bigint user_id FK "User Pelaku"
        varchar username "Username"
        varchar event_type "Tipe Aksi"
        enum severity "INFO, WARNING, DANGER"
        text description "Rincian Log"
        varchar ip_address "IP Pelaku"
    }
```

---

## 📖 3. Kamus Data (Data Dictionary) Rinci

### 3.1. Tabel `vibration_telemetries` (Inti Data Pengukuran)
Tabel ini menampung seluruh riwayat pengukuran sinyal getaran roda gigi yang dikirimkan oleh node ESP32 setiap 1 detik.

| Nama Kolom | Tipe Data | Nullable | Default | Keterangan & Makna Teknis |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | NO | Auto-Increment | Primary Key unik tiap rekaman telemetri. |
| `node_code` | `VARCHAR(255)` | NO | `'ESP32-GEARSENSE-01'` | Kode unik node IoT hardware pengirim data. *(Indexed)* |
| `raw_z` | `DOUBLE` | NO | `0.85` | Nilai akselerasi getaran terkini sumbu Z (Arah Radial) dalam satuan $g$. |
| `raw_x` | `DOUBLE` | NO | `0.01` | Nilai akselerasi getaran terkini sumbu X (Arah Aksial) dalam satuan $g$. |
| `raw_y` | `DOUBLE` | NO | `0.02` | Nilai akselerasi getaran terkini sumbu Y (Arah Tangensial) dalam satuan $g$. |
| `p2p_z` | `DOUBLE` | NO | `16.00` | **Peak-to-Peak (Z)**: Selisih amplitudo puncak tertinggi dan terendah getaran radial ($g$). Mengukur beban kejut impuls kontak roda gigi. |
| `p2p_x` | `DOUBLE` | NO | `3.50` | **Peak-to-Peak (X)**: Beban kejut getaran arah aksial ($g$). |
| `p2p_y` | `DOUBLE` | NO | `4.20` | **Peak-to-Peak (Y)**: Beban kejut getaran arah tangensial ($g$). |
| `wamp_z` | `DOUBLE` | NO | `4.00` | **Willison Amplitude (WAMP Z)**: Menghitung frekuensi perubahan amplitudo sinyal yang melampaui ambang batas $0.10g$. Indikator keausan permukaan gigi. |
| `wamp_y` | `DOUBLE` | NO | `6.00` | Willison Amplitude sumbu Y. |
| `rms_z` | `DOUBLE` | NO | `0.85` | **Root Mean Square (RMS Z)**: Nilai energi efektif getaran radial sesuai standar **ISO 10816-3**. Ambang: $<0.06g$ (Normal), $0.06-0.12g$ (Scoring), $\ge 0.12g$ (Damaged). |
| `kurtosis_z` | `DOUBLE` | YES | `3.10` | **Kurtosis (Z)**: Mengukur ketajaman puncak distribusi sinyal. Nilai $>3$ mengindikasikan adanya benturan/kejut tajam akibat pitting/retak gigi. |
| `skewness_z` | `DOUBLE` | YES | `0.12` | **Skewness (Z)**: Derajat asimetri distribusi kontak permukaan gigi. Mengindikasikan kontak gigi tidak merata. |
| `condition` | `ENUM` | NO | `'NORMAL'` | Status klasifikasi kondisi gear: `NORMAL` (Baik), `SCORING` (Terkikis), `DAMAGED` (Rusak/Patah). *(Indexed)* |
| `confidence_score` | `DOUBLE` | NO | `100.00` | Tingkat kepastian / akurasi model klasifikasi dalam persen ($0 - 100\%$). |
| `fis_score` | `DOUBLE` | NO | `18.00` | Nilai defuzzifikasi output dari Fuzzy Inference System (Mamdani FIS). |
| `sampling_rate_hz` | `INT` | NO | `50` | Frekuensi sampling sensor getaran ADXL345 ($50\text{ Hz}$). |
| `recorded_at` | `TIMESTAMP` | NO | `CURRENT_TIMESTAMP` | Waktu riil saat sensor membaca data di lapangan (WIB). *(Indexed)* |
| `created_at` | `TIMESTAMP` | YES | NULL | Waktu sistem saat baris data disimpan ke database. |
| `updated_at` | `TIMESTAMP` | YES | NULL | Waktu pembaruan baris data. |

---

### 3.2. Tabel `device_nodes` (Master Perangkat IoT)
Menyimpan konfigurasi hardware ESP32, sensor ADXL345, aktuator motor konveyor, dan telemetri koneksi.

| Nama Kolom | Tipe Data | Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `node_code` | `VARCHAR(255)` | - | Kode identifikasi unik mikrokontroler ESP32 (`ESP32-GEARSENSE-01`). |
| `node_name` | `VARCHAR(255)` | `'Rig Konveyor...'` | Nama rig pengujian laboratorium. |
| `ip_address` | `VARCHAR(255)` | NULL | Alamat IP ESP32 di jaringan WiFi lokal (misal `192.168.100.94`). |
| `mac_address` | `VARCHAR(255)` | NULL | MAC address fisik kartu WiFi ESP32. |
| `connection_status` | `ENUM` | `'STANDBY'` | Status koneksi real-time: `ONLINE`, `STANDBY`, `OFFLINE`. |
| `sensor_model` | `VARCHAR(255)` | `'ADXL345...'` | Jenis sensor akselerometer 3 sumbu yang terpasang pada dudukan bearing. |
| `i2c_address` | `VARCHAR(255)` | `'0x53'` | Alamat I2C bus sensor ADXL345. |
| `firmware_version`| `VARCHAR(255)` | `'v1.4.2-esp32'` | Versi firmware Arduino C++ yang berjalan di ESP32. |
| `motor_state` | `ENUM` | `'STOPPED'` | Kondisi motor listrik konveyor: `RUNNING`, `STOPPED`, `EMERGENCY_STOP`. |
| `motor_speed_rpm` | `INT` | `1450` | Kecepatan putar motor penggerak konveyor (RPM). |
| `motor_speed_pwm` | `INT` | `0` | Sinyal modulasi lebar pulsa (PWM) kecepatan motor ($0 - 255$). |
| `last_heartbeat_at`| `TIMESTAMP` | NULL | Waktu terakhir kali server menerima sinyal *ping* dari ESP32. |

---

### 3.3. Tabel `incident_logs` (Pencatatan Insiden & Anomali)
Mencatat histori kejadian anomali getaran (keausan terkikis / kerusakan patah gear) untuk keperluan *maintenance prescriptive*.

| Nama Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `incident_code` | `VARCHAR(255)` | Kode tiket insiden otomatis, format: `INC-2026-xxxx`. |
| `severity` | `ENUM` | Tingkat keparahan: `INFO`, `WARNING`, `CRITICAL`. |
| `condition_detected` | `ENUM` | Kondisi yang memicu insiden: `SCORING` atau `DAMAGED`. |
| `peak_acceleration_g` | `DOUBLE` | Puncak percepatan getaran saat insiden terjadi ($g$). |
| `prescriptive_action` | `TEXT` | Rekomendasi teknis SOP perbaikan mekanikal konveyor. |
| `status` | `ENUM` | Status penanganan: `OPEN`, `INVESTIGATING`, `RESOLVED`. |
| `telegram_notified` | `TINYINT(1)` | Penanda apakah notifikasi darurat telah dikirimkan ke Telegram. |

---

### 3.4. Tabel `users` (Manajemen Pengguna & RBAC)
Menampung kredensial login dan pembagian hak akses (*Role-Based Access Control*).

| Username | Password Asli | Peran (Role) | Otoritas & Akses Menu |
| :--- | :--- | :--- | :--- |
| **`admin`** | `admin123` | **`ADMINISTRATOR`** | Akses penuh: Monitoring, Riwayat, Konfigurasi Bot Telegram, Manajemen Pengguna, dan Emergency Stop. |
| **`fathan`** | `password123` | **`OPERATOR`** | Akses operasional: Pemantauan Dashboard, Live Monitoring Sinyal, Analisis AI, dan Ekspor CSV Riwayat. |

---

### 3.5. Tabel `telegram_configs` & `telegram_recipients`
Menyimpan pengaturan integrasi bot Telegram resmi `@GearsenseAlertBot` untuk pengiriman alarm otomatis saat terjadi getaran abnormal.

---

## 🎯 4. Pemetaan Antara Fitur Web vs Kolom Database

| Tampilan pada Web GearSense | Kolom Sumber di Database MySQL |
| :--- | :--- |
| **Kartu RMS GETARAN (Z)** | `vibration_telemetries.rms_z` |
| **Kartu PEAK-TO-PEAK (Z)** | `vibration_telemetries.p2p_z` |
| **Kartu PEAK-TO-PEAK (X)** | `vibration_telemetries.p2p_x` |
| **Kartu PEAK-TO-PEAK (Y)** | `vibration_telemetries.p2p_y` |
| **Kartu WILLISON AMP (Z)** | `vibration_telemetries.wamp_z` |
| **Kartu KURTOSIS (Z)** | `vibration_telemetries.kurtosis_z` |
| **Kartu SKEWNESS (Z)** | `vibration_telemetries.skewness_z` |
| **Status Kondisi Gear (Normal/Scoring/Damaged)** | `vibration_telemetries.condition` |
| **Akurasi Model (%)** | `vibration_telemetries.confidence_score` |
| **Skor FIS Mamdani** | `vibration_telemetries.fis_score` |
| **Status Node (ONLINE / OFFLINE)** | Selisih `vibration_telemetries.recorded_at` terhadap waktu sekarang $\le 2.5\text{s}$ |
| **Daftar Sesi Riwayat & Filter Rentang Tanggal** | `vibration_telemetries.recorded_at` |
| **Grafik Fluktuasi Tren RMS 24 Jam** | `vibration_telemetries.rms_z` dikelompokkan per jam |
| **Total Pengukuran (8,709 Data)** | `COUNT(*) FROM vibration_telemetries` |

---

## 🚀 5. Panduan Restore / Import Database

File cadangan database siap pakai telah disertakan dalam projek:
* Path file: `gearsense_db.sql` (di root projek) atau `database/gearsense_db.sql`.

### Cara 1: Menggunakan phpMyAdmin (XAMPP / Laragon)
1. Buka browser: `http://localhost/phpmyadmin`.
2. Klik tombol **New** di panel kiri, buat database bernama: `gearsense` (atau gunakan database yang diinginkan).
3. Klik tab **Import** di menu atas.
4. Klik **Choose File**, lalu pilih file `gearsense_db.sql`.
5. Klik tombol **Import / Kirim** di bawah.
6. Selesai! Seluruh tabel, data sampel, indeks, dan komentar penjelasan bahasa Indonesia akan terpasang otomatis.

### Cara 2: Menggunakan Terminal / PowerShell
```powershell
# Masuk ke folder projek
cd C:\Users\USER\Downloads\gearsense

# Import file SQL ke MySQL
mysql -u root -p gearsensedb < gearsense_db.sql
```
