<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RefineDatabaseSchemaAndComments extends Migration
{
    /**
     * Jalankan pembaruan presisi tipe data dan penambahan komentar kamus data.
     */
    public function up()
    {
        // 1. TABEL: vibration_telemetries
        if (Schema::hasTable('vibration_telemetries')) {
            DB::statement("ALTER TABLE `vibration_telemetries` COMMENT = 'Tabel Data Telemetri Getaran Triaksial & Hasil Klasifikasi AI Roda Gigi'");
            
            DB::statement("ALTER TABLE `vibration_telemetries` 
                MODIFY COLUMN `node_code` varchar(255) NOT NULL DEFAULT 'ESP32-GEARSENSE-01' COMMENT 'Kode Unik Node ESP32 Pengirim Telemetri',
                MODIFY COLUMN `raw_z` DOUBLE NOT NULL DEFAULT 0.85 COMMENT 'Percepatan Getaran Sumbu Z Radial Terkini (g)',
                MODIFY COLUMN `raw_x` DOUBLE NOT NULL DEFAULT 0.01 COMMENT 'Percepatan Getaran Sumbu X Aksial Terkini (g)',
                MODIFY COLUMN `raw_y` DOUBLE NOT NULL DEFAULT 0.02 COMMENT 'Percepatan Getaran Sumbu Y Tangensial Terkini (g)',
                MODIFY COLUMN `p2p_z` DOUBLE NOT NULL DEFAULT 16.0 COMMENT 'Peak-to-Peak Sumbu Z Radial (g) - Beban Kejut Kontak',
                MODIFY COLUMN `p2p_x` DOUBLE NOT NULL DEFAULT 3.5 COMMENT 'Peak-to-Peak Sumbu X Aksial (g)',
                MODIFY COLUMN `p2p_y` DOUBLE NOT NULL DEFAULT 4.2 COMMENT 'Peak-to-Peak Sumbu Y Tangensial (g)',
                MODIFY COLUMN `wamp_z` DOUBLE NOT NULL DEFAULT 4.0 COMMENT 'Willison Amplitude Sumbu Z - Kerapatan Pulsa Kejut Getaran',
                MODIFY COLUMN `wamp_y` DOUBLE NOT NULL DEFAULT 6.0 COMMENT 'Willison Amplitude Sumbu Y',
                MODIFY COLUMN `rms_z` DOUBLE NOT NULL DEFAULT 0.85 COMMENT 'Root Mean Square Sumbu Z Radial (g) - Energi Getaran Utama ISO 10816-3',
                MODIFY COLUMN `kurtosis_z` DOUBLE NULL DEFAULT 3.1 COMMENT 'Kurtosis Sumbu Z - Ketajaman Puncak Distribusi Sinyal Getaran',
                MODIFY COLUMN `skewness_z` DOUBLE NULL DEFAULT 0.12 COMMENT 'Skewness Sumbu Z - Derajat Asimetri Kontak Permukaan Gigi',
                MODIFY COLUMN `condition` ENUM('NORMAL', 'SCORING', 'DAMAGED') NOT NULL DEFAULT 'NORMAL' COMMENT 'Hasil Klasifikasi AI Kondisi Roda Gigi: NORMAL, SCORING, DAMAGED',
                MODIFY COLUMN `confidence_score` DOUBLE NOT NULL DEFAULT 100.0 COMMENT 'Tingkat Keyakinan / Akurasi Model Klasifikasi (%)',
                MODIFY COLUMN `fis_score` DOUBLE NOT NULL DEFAULT 18.0 COMMENT 'Skor Defuzzifikasi Fuzzy Inference System (0 - 100)',
                MODIFY COLUMN `sampling_rate_hz` int(11) NOT NULL DEFAULT 50 COMMENT 'Frekuensi Sampling Sensor ADXL345 (Default: 50 Hz)',
                MODIFY COLUMN `recorded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu Timestamp Riil Pengambilan Data oleh ESP32 (WIB)'
            ");
        }

        // 2. TABEL: device_nodes
        if (Schema::hasTable('device_nodes')) {
            DB::statement("ALTER TABLE `device_nodes` COMMENT = 'Tabel Master Perangkat IoT (Node ESP32, Sensor ADXL345 & Aktuator Konveyor)'");

            DB::statement("ALTER TABLE `device_nodes`
                MODIFY COLUMN `node_code` varchar(255) NOT NULL COMMENT 'Kode Unik Hardware Node ESP32',
                MODIFY COLUMN `node_name` varchar(255) NOT NULL DEFAULT 'Rig Konveyor Transmisi Roda Gigi' COMMENT 'Nama Deskriptif Unit Konveyor / Mesin Uji',
                MODIFY COLUMN `ip_address` varchar(255) NULL COMMENT 'Alamat IP Lokal Node ESP32 di Jaringan WiFi',
                MODIFY COLUMN `mac_address` varchar(255) NULL COMMENT 'Alamat Fisik MAC Address ESP32',
                MODIFY COLUMN `connection_status` ENUM('ONLINE', 'STANDBY', 'OFFLINE') NOT NULL DEFAULT 'STANDBY' COMMENT 'Status Konektivitas Hardware IoT',
                MODIFY COLUMN `sensor_model` varchar(255) NOT NULL DEFAULT 'ADXL345 Tri-Axis Digital Accelerometer' COMMENT 'Tipe Sensor Akselerometer Getaran',
                MODIFY COLUMN `i2c_address` varchar(255) NOT NULL DEFAULT '0x53' COMMENT 'Alamat Komunikasi Bus I2C Sensor',
                MODIFY COLUMN `firmware_version` varchar(255) NOT NULL DEFAULT 'v1.4.2-esp32' COMMENT 'Versi Kode Firmware Arduino pada ESP32',
                MODIFY COLUMN `battery_level` DOUBLE NOT NULL DEFAULT 100.0 COMMENT 'Persentase Kapasitas Daya / Tegangan Catu Daya (%)',
                MODIFY COLUMN `temperature_c` DOUBLE NULL DEFAULT 38.0 COMMENT 'Suhu Operasional Sensor / Node (°C)',
                MODIFY COLUMN `motor_state` ENUM('RUNNING', 'STOPPED', 'EMERGENCY_STOP') NOT NULL DEFAULT 'STOPPED' COMMENT 'Status Operasional Motor Penggerak Gearbox',
                MODIFY COLUMN `motor_speed_rpm` int(11) NOT NULL DEFAULT 1450 COMMENT 'Kecepatan Rotasi Motor dalam RPM',
                MODIFY COLUMN `motor_speed_pwm` int(11) NOT NULL DEFAULT 0 COMMENT 'Sinyal Kontrol Kecepatan PWM Motor (0 - 255)',
                MODIFY COLUMN `last_heartbeat_at` timestamp NULL COMMENT 'Waktu Terakhir Ping / Heartbeat Diterima dari ESP32'
            ");
        }

        // 3. TABEL: incident_logs
        if (Schema::hasTable('incident_logs')) {
            DB::statement("ALTER TABLE `incident_logs` COMMENT = 'Tabel Log Peringatan & Insiden Anomali Kerusakan Roda Gigi'");

            DB::statement("ALTER TABLE `incident_logs`
                MODIFY COLUMN `incident_code` varchar(255) NOT NULL COMMENT 'Nomor Tiket Insiden Unik (contoh: INC-2026-001)',
                MODIFY COLUMN `node_code` varchar(255) NOT NULL DEFAULT 'ESP32-GEARSENSE-01' COMMENT 'Kode Node Asal Deteksi Anomali',
                MODIFY COLUMN `severity` ENUM('INFO', 'WARNING', 'CRITICAL') NOT NULL DEFAULT 'WARNING' COMMENT 'Tingkat Keparahan Anomali',
                MODIFY COLUMN `condition_detected` ENUM('NORMAL', 'SCORING', 'DAMAGED') NOT NULL COMMENT 'Kondisi Anomali yang Terdeteksi',
                MODIFY COLUMN `peak_acceleration_g` DOUBLE NOT NULL COMMENT 'Puncak Percepatan Getaran saat Insiden Terjadi (g)',
                MODIFY COLUMN `dominant_frequency_hz` DOUBLE NULL COMMENT 'Frekuensi Dominan Sinyal Getaran (Hz)',
                MODIFY COLUMN `prescriptive_action` text NOT NULL COMMENT 'Rekomendasi Tindakan Korektif & Solusi Perbaikan',
                MODIFY COLUMN `started_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu Awal Terjadinya Anomali',
                MODIFY COLUMN `resolved_at` timestamp NULL COMMENT 'Waktu Insiden Selesai Ditangani',
                MODIFY COLUMN `duration_seconds` int(11) NULL COMMENT 'Durasi Berlangsungnya Anomali dalam Detik',
                MODIFY COLUMN `status` ENUM('OPEN', 'INVESTIGATING', 'RESOLVED') NOT NULL DEFAULT 'OPEN' COMMENT 'Status Penanganan Insiden',
                MODIFY COLUMN `resolved_by` varchar(255) NULL COMMENT 'Nama Teknisi / Operator yang Menangani Insiden',
                MODIFY COLUMN `telegram_notified` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Flag Apakah Notifikasi Sudah Terkirim ke Telegram (1=Ya, 0=Belum)'
            ");
        }

        // 4. TABEL: users
        if (Schema::hasTable('users')) {
            DB::statement("ALTER TABLE `users` COMMENT = 'Tabel Akun Pengguna & Hak Akses Sistem (RBAC: Administrator & Operator)'");

            DB::statement("ALTER TABLE `users`
                MODIFY COLUMN `user_code` varchar(255) NULL COMMENT 'Kode Identitas Karyawan / Peneliti (contoh: USR-YRS-001)',
                MODIFY COLUMN `name` varchar(255) NOT NULL COMMENT 'Nama Lengkap Pengguna',
                MODIFY COLUMN `username` varchar(255) NOT NULL COMMENT 'Username Unik untuk Autentikasi Login',
                MODIFY COLUMN `password` varchar(255) NOT NULL COMMENT 'Kata Sandi Terenkripsi Bcrypt Hash',
                MODIFY COLUMN `role` ENUM('ADMINISTRATOR', 'OPERATOR') NOT NULL DEFAULT 'OPERATOR' COMMENT 'Peran Otoritas Hak Akses (RBAC)',
                MODIFY COLUMN `phone` varchar(255) NULL COMMENT 'Nomor Kontak WhatsApp / Telepon Pengguna',
                MODIFY COLUMN `status` ENUM('AKTIF', 'NONAKTIF') NOT NULL DEFAULT 'AKTIF' COMMENT 'Status Keaktifan Akun Pengguna',
                MODIFY COLUMN `last_login_at` timestamp NULL COMMENT 'Waktu Sesi Login Terakhir Pengguna',
                MODIFY COLUMN `last_login_ip` varchar(255) NULL COMMENT 'Alamat IP Pengguna saat Login Terakhir'
            ");
        }

        // 5. TABEL: telegram_configs
        if (Schema::hasTable('telegram_configs')) {
            DB::statement("ALTER TABLE `telegram_configs` COMMENT = 'Tabel Konfigurasi Integrasi Bot Telegram & Ambang Batas Peringatan'");

            DB::statement("ALTER TABLE `telegram_configs`
                MODIFY COLUMN `bot_token` varchar(255) NULL COMMENT 'Token Rahasia API Bot Telegram (dari @BotFather)',
                MODIFY COLUMN `bot_username` varchar(255) NOT NULL DEFAULT '@GearsenseAlertBot' COMMENT 'Username Resmi Bot Telegram Pengirim Alert',
                MODIFY COLUMN `alert_threshold_g` DOUBLE NOT NULL DEFAULT 0.85 COMMENT 'Ambang Batas Getaran RMS Pemicu Notifikasi Darurat (g)',
                MODIFY COLUMN `status_monitoring` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status Master Notifikasi (1=Aktif, 0=Mute/Nonaktif)',
                MODIFY COLUMN `notify_on_scoring` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Kirim Peringatan saat Terdeteksi Terkikis / Scoring',
                MODIFY COLUMN `notify_on_damaged` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Kirim Alarm Bahaya Kritis saat Terdeteksi Rusak / Damaged',
                MODIFY COLUMN `notify_on_disconnect` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Kirim Notifikasi saat Perangkat ESP32 Terputus / Offline'
            ");
        }

        // 6. TABEL: telegram_recipients
        if (Schema::hasTable('telegram_recipients')) {
            DB::statement("ALTER TABLE `telegram_recipients` COMMENT = 'Tabel Daftar Penerima Peringatan Darurat Bot Telegram'");

            DB::statement("ALTER TABLE `telegram_recipients`
                MODIFY COLUMN `recipient_name` varchar(255) NOT NULL COMMENT 'Nama Kontak / Grup / Channel Penerima Alert',
                MODIFY COLUMN `chat_id` varchar(255) NOT NULL COMMENT 'ID Unik Obrolan Telegram (Personal ID atau Group ID)',
                MODIFY COLUMN `type` ENUM('PERSONAL', 'GROUP', 'CHANNEL') NOT NULL DEFAULT 'PERSONAL' COMMENT 'Tipe Obrolan Telegram',
                MODIFY COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status Keaktifan Pengiriman ke Penerima Ini (1=Aktif, 0=Nonaktif)',
                MODIFY COLUMN `last_sent_at` timestamp NULL COMMENT 'Waktu Terakhir Peringatan Berhasil Dikirimkan'
            ");
        }

        // 7. TABEL: security_audit_logs
        if (Schema::hasTable('security_audit_logs')) {
            DB::statement("ALTER TABLE `security_audit_logs` COMMENT = 'Tabel Log Jejak Audit Keamanan Sistem & Aktivitas Pengguna'");

            DB::statement("ALTER TABLE `security_audit_logs`
                MODIFY COLUMN `user_id` bigint(20) unsigned NULL COMMENT 'Relasi ID Pengguna Pelaku Aksi (users.id)',
                MODIFY COLUMN `username` varchar(255) NULL COMMENT 'Username Pelaku Aksi',
                MODIFY COLUMN `event_type` varchar(255) NOT NULL COMMENT 'Tipe Kejadian (contoh: LOGIN_SUCCESS, DATA_DELETE, UPDATE_PROFILE)',
                MODIFY COLUMN `severity` ENUM('INFO', 'WARNING', 'DANGER') NOT NULL DEFAULT 'INFO' COMMENT 'Tingkat Sensitivitas Aktivitas',
                MODIFY COLUMN `description` text NOT NULL COMMENT 'Rincian Narasi Kejadian yang Dilakukan Pengguna',
                MODIFY COLUMN `ip_address` varchar(255) NOT NULL DEFAULT '127.0.0.1' COMMENT 'Alamat IP Pengguna saat Melakukan Aksi',
                MODIFY COLUMN `user_agent` varchar(255) NULL COMMENT 'Peramban / Browser & Perangkat yang Digunakan'
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Reversible jika diperlukan
    }
}
