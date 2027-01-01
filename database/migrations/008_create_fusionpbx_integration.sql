-- 008_create_fusionpbx_integration.sql
-- FusionPBX Integration

-- Extensions
CREATE TABLE IF NOT EXISTS fusionpbx_extensions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  extension VARCHAR(10) NOT NULL,
  password VARCHAR(255) NOT NULL,
  display_name VARCHAR(100) NOT NULL,
  email VARCHAR(255),
  status ENUM('active','inactive','disabled') NOT NULL DEFAULT 'active',
  type ENUM('softphone','hardphone','webphone') NOT NULL DEFAULT 'softphone',
  last_registered TIMESTAMP NULL DEFAULT NULL,
  last_login TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  UNIQUE KEY unique_extension_org (extension, organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Trunks
CREATE TABLE IF NOT EXISTS fusionpbx_trunks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  trunk_type ENUM('sip','pstn','voip') NOT NULL DEFAULT 'sip',
  host VARCHAR(255) NOT NULL,
  port INT UNSIGNED NOT NULL DEFAULT 5060,
  username VARCHAR(100),
  password VARCHAR(255),
  register_flag TINYINT(1) NOT NULL DEFAULT 1,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  call_limit INT UNSIGNED NOT NULL DEFAULT 10,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inbound Routes
CREATE TABLE IF NOT EXISTS fusionpbx_inbound_routes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  dial_pattern VARCHAR(50) NOT NULL,
  destination_type ENUM('extension','trunk','queue','ring_group') NOT NULL DEFAULT 'extension',
  destination_id BIGINT UNSIGNED NOT NULL,
  caller_id VARCHAR(255),
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Outbound Routes
CREATE TABLE IF NOT EXISTS fusionpbx_outbound_routes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  dial_pattern VARCHAR(50) NOT NULL,
  trunk_list TEXT,
  prefix VARCHAR(10),
  call_rate DECIMAL(10,4) NOT NULL DEFAULT 0.0000,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Call Logs
CREATE TABLE IF NOT EXISTS fusionpbx_call_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  call_sid VARCHAR(255),
  caller_id VARCHAR(255),
  callee VARCHAR(255),
  direction ENUM('inbound','outbound') NOT NULL DEFAULT 'inbound',
  duration INT UNSIGNED NOT NULL DEFAULT 0,
  billable_duration INT UNSIGNED NOT NULL DEFAULT 0,
  start_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  end_time TIMESTAMP NULL DEFAULT NULL,
  status ENUM('completed','failed','busy','no-answer') NOT NULL DEFAULT 'completed',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_call_sid (call_sid),
  INDEX idx_organization_start (organization_id, start_time),
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ring Groups
CREATE TABLE IF NOT EXISTS fusionpbx_ring_groups (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  ring_strategy ENUM('ring_all','longest_idle','round_robin') NOT NULL DEFAULT 'ring_all',
  member_count INT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ring Group Members
CREATE TABLE IF NOT EXISTS fusionpbx_ring_group_members (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ring_group_id BIGINT UNSIGNED NOT NULL,
  extension_id BIGINT UNSIGNED NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (ring_group_id) REFERENCES fusionpbx_ring_groups(id) ON DELETE CASCADE,
  FOREIGN KEY (extension_id) REFERENCES fusionpbx_extensions(id) ON DELETE CASCADE,
  UNIQUE KEY unique_member (ring_group_id, extension_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- IVR Menus
CREATE TABLE IF NOT EXISTS fusionpbx_ivr_menus (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  digit char(1) NOT NULL,
  destination_type ENUM('extension','trunk','ivr','ring_group') NOT NULL DEFAULT 'extension',
  destination_id BIGINT UNSIGNED NOT NULL,
  timeout_action ENUM('exit','voicemail','ring_next') NOT NULL DEFAULT 'exit',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Conference Rooms
CREATE TABLE IF NOT EXISTS fusionpbx_conference_rooms (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  pin VARCHAR(10) NOT NULL,
  max_members INT UNSIGNED NOT NULL DEFAULT 20,
  billing_mode ENUM('per_minute','per_call') NOT NULL DEFAULT 'per_minute',
  rate DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;