<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveCommentsFromDatabaseTables extends Migration
{
    /**
     * Menghapus seluruh komentar tabel dan kolom agar struktur database kembali bersih seperti semula.
     */
    public function up()
    {
        // 1. TABEL: vibration_telemetries
        if (Schema::hasTable('vibration_telemetries')) {
            DB::statement("ALTER TABLE `vibration_telemetries` COMMENT = ''");

            DB::statement("ALTER TABLE `vibration_telemetries`
                MODIFY COLUMN `node_code` varchar(255) NOT NULL DEFAULT 'ESP32-GEARSENSE-01',
                MODIFY COLUMN `raw_z` DOUBLE NOT NULL DEFAULT 0.85,
                MODIFY COLUMN `raw_x` DOUBLE NOT NULL DEFAULT 0.01,
                MODIFY COLUMN `raw_y` DOUBLE NOT NULL DEFAULT 0.02,
                MODIFY COLUMN `p2p_z` DOUBLE NOT NULL DEFAULT 16.0,
                MODIFY COLUMN `p2p_x` DOUBLE NOT NULL DEFAULT 3.5,
                MODIFY COLUMN `p2p_y` DOUBLE NOT NULL DEFAULT 4.2,
                MODIFY COLUMN `wamp_z` DOUBLE NOT NULL DEFAULT 4.0,
                MODIFY COLUMN `wamp_y` DOUBLE NOT NULL DEFAULT 6.0,
                MODIFY COLUMN `rms_z` DOUBLE NOT NULL DEFAULT 0.85,
                MODIFY COLUMN `kurtosis_z` DOUBLE NULL DEFAULT 3.1,
                MODIFY COLUMN `skewness_z` DOUBLE NULL DEFAULT 0.12,
                MODIFY COLUMN `condition` ENUM('NORMAL', 'SCORING', 'DAMAGED') NOT NULL DEFAULT 'NORMAL',
                MODIFY COLUMN `confidence_score` DOUBLE NOT NULL DEFAULT 100.0,
                MODIFY COLUMN `fis_score` DOUBLE NOT NULL DEFAULT 18.0,
                MODIFY COLUMN `sampling_rate_hz` int(11) NOT NULL DEFAULT 50,
                MODIFY COLUMN `recorded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
            ");
        }

        // 2. TABEL: device_nodes
        if (Schema::hasTable('device_nodes')) {
            DB::statement("ALTER TABLE `device_nodes` COMMENT = ''");

            DB::statement("ALTER TABLE `device_nodes`
                MODIFY COLUMN `node_code` varchar(255) NOT NULL,
                MODIFY COLUMN `node_name` varchar(255) NOT NULL DEFAULT 'Rig Konveyor Transmisi Roda Gigi',
                MODIFY COLUMN `ip_address` varchar(255) NULL,
                MODIFY COLUMN `mac_address` varchar(255) NULL,
                MODIFY COLUMN `connection_status` ENUM('ONLINE', 'STANDBY', 'OFFLINE') NOT NULL DEFAULT 'STANDBY',
                MODIFY COLUMN `sensor_model` varchar(255) NOT NULL DEFAULT 'ADXL345 Tri-Axis Digital Accelerometer',
                MODIFY COLUMN `i2c_address` varchar(255) NOT NULL DEFAULT '0x53',
                MODIFY COLUMN `firmware_version` varchar(255) NOT NULL DEFAULT 'v1.4.2-esp32',
                MODIFY COLUMN `battery_level` DOUBLE NOT NULL DEFAULT 100.0,
                MODIFY COLUMN `temperature_c` DOUBLE NULL DEFAULT 38.0,
                MODIFY COLUMN `motor_state` ENUM('RUNNING', 'STOPPED', 'EMERGENCY_STOP') NOT NULL DEFAULT 'STOPPED',
                MODIFY COLUMN `motor_speed_rpm` int(11) NOT NULL DEFAULT 1450,
                MODIFY COLUMN `motor_speed_pwm` int(11) NOT NULL DEFAULT 0,
                MODIFY COLUMN `last_heartbeat_at` timestamp NULL
            ");
        }

        // 3. TABEL: incident_logs
        if (Schema::hasTable('incident_logs')) {
            DB::statement("ALTER TABLE `incident_logs` COMMENT = ''");

            DB::statement("ALTER TABLE `incident_logs`
                MODIFY COLUMN `incident_code` varchar(255) NOT NULL,
                MODIFY COLUMN `node_code` varchar(255) NOT NULL DEFAULT 'ESP32-GEARSENSE-01',
                MODIFY COLUMN `severity` ENUM('INFO', 'WARNING', 'CRITICAL') NOT NULL DEFAULT 'WARNING',
                MODIFY COLUMN `condition_detected` ENUM('NORMAL', 'SCORING', 'DAMAGED') NOT NULL,
                MODIFY COLUMN `peak_acceleration_g` DOUBLE NOT NULL,
                MODIFY COLUMN `dominant_frequency_hz` DOUBLE NULL,
                MODIFY COLUMN `prescriptive_action` text NOT NULL,
                MODIFY COLUMN `started_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                MODIFY COLUMN `resolved_at` timestamp NULL,
                MODIFY COLUMN `duration_seconds` int(11) NULL,
                MODIFY COLUMN `status` ENUM('OPEN', 'INVESTIGATING', 'RESOLVED') NOT NULL DEFAULT 'OPEN',
                MODIFY COLUMN `resolved_by` varchar(255) NULL,
                MODIFY COLUMN `telegram_notified` tinyint(1) NOT NULL DEFAULT 0
            ");
        }

        // 4. TABEL: users
        if (Schema::hasTable('users')) {
            DB::statement("ALTER TABLE `users` COMMENT = ''");

            DB::statement("ALTER TABLE `users`
                MODIFY COLUMN `user_code` varchar(255) NULL,
                MODIFY COLUMN `name` varchar(255) NOT NULL,
                MODIFY COLUMN `username` varchar(255) NOT NULL,
                MODIFY COLUMN `password` varchar(255) NOT NULL,
                MODIFY COLUMN `role` ENUM('ADMINISTRATOR', 'OPERATOR') NOT NULL DEFAULT 'OPERATOR',
                MODIFY COLUMN `phone` varchar(255) NULL,
                MODIFY COLUMN `status` ENUM('AKTIF', 'NONAKTIF') NOT NULL DEFAULT 'AKTIF',
                MODIFY COLUMN `last_login_at` timestamp NULL,
                MODIFY COLUMN `last_login_ip` varchar(255) NULL
            ");
        }

        // 5. TABEL: telegram_configs
        if (Schema::hasTable('telegram_configs')) {
            DB::statement("ALTER TABLE `telegram_configs` COMMENT = ''");

            DB::statement("ALTER TABLE `telegram_configs`
                MODIFY COLUMN `bot_token` varchar(255) NULL,
                MODIFY COLUMN `bot_username` varchar(255) NOT NULL DEFAULT '@GearsenseAlertBot',
                MODIFY COLUMN `alert_threshold_g` DOUBLE NOT NULL DEFAULT 0.85,
                MODIFY COLUMN `status_monitoring` tinyint(1) NOT NULL DEFAULT 1,
                MODIFY COLUMN `notify_on_scoring` tinyint(1) NOT NULL DEFAULT 1,
                MODIFY COLUMN `notify_on_damaged` tinyint(1) NOT NULL DEFAULT 1,
                MODIFY COLUMN `notify_on_disconnect` tinyint(1) NOT NULL DEFAULT 1
            ");
        }

        // 6. TABEL: telegram_recipients
        if (Schema::hasTable('telegram_recipients')) {
            DB::statement("ALTER TABLE `telegram_recipients` COMMENT = ''");

            DB::statement("ALTER TABLE `telegram_recipients`
                MODIFY COLUMN `recipient_name` varchar(255) NOT NULL,
                MODIFY COLUMN `chat_id` varchar(255) NOT NULL,
                MODIFY COLUMN `type` ENUM('PERSONAL', 'GROUP', 'CHANNEL') NOT NULL DEFAULT 'PERSONAL',
                MODIFY COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1,
                MODIFY COLUMN `last_sent_at` timestamp NULL
            ");
        }

        // 7. TABEL: security_audit_logs
        if (Schema::hasTable('security_audit_logs')) {
            DB::statement("ALTER TABLE `security_audit_logs` COMMENT = ''");

            DB::statement("ALTER TABLE `security_audit_logs`
                MODIFY COLUMN `user_id` bigint(20) unsigned NULL,
                MODIFY COLUMN `username` varchar(255) NULL,
                MODIFY COLUMN `event_type` varchar(255) NOT NULL,
                MODIFY COLUMN `severity` ENUM('INFO', 'WARNING', 'DANGER') NOT NULL DEFAULT 'INFO',
                MODIFY COLUMN `description` text NOT NULL,
                MODIFY COLUMN `ip_address` varchar(255) NOT NULL DEFAULT '127.0.0.1',
                MODIFY COLUMN `user_agent` varchar(255) NULL
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Tidak menambahkan kembali komentar
    }
}
