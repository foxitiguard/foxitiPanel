CREATE TABLE IF NOT EXISTS domain_registrars (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    api_endpoint VARCHAR(255) NOT NULL,
    api_key VARCHAR(255) DEFAULT NULL,
    api_secret VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    timeout_seconds INT UNSIGNED DEFAULT 30,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY `uk_domain_registrars_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS domain_registrations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    domain_name VARCHAR(191) NOT NULL,
    registrar_id BIGINT UNSIGNED NOT NULL,
    status ENUM('pending', 'active', 'expired', 'cancelled') DEFAULT 'pending',
    registration_date TIMESTAMP NULL DEFAULT NULL,
    expiration_date TIMESTAMP NULL DEFAULT NULL,
    renewal_auto ENUM('yes', 'no') DEFAULT 'no',
    price DECIMAL(10, 2) DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    KEY `fk_domain_registrations_organization` (`organization_id`),
    KEY `fk_domain_registrations_registrar` (`registrar_id`),
    CONSTRAINT `fk_domain_registrations_organization` FOREIGN KEY (`organization_id`) REFERENCES organizations (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_domain_registrations_registrar` FOREIGN KEY (`registrar_id`) REFERENCES domain_registrars (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS domain_dns_records (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    registration_id BIGINT UNSIGNED NOT NULL,
    record_type VARCHAR(32) NOT NULL,
    record_name VARCHAR(191) NOT NULL,
    record_value VARCHAR(255) NOT NULL,
    ttl INT UNSIGNED DEFAULT 300,
    priority INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    KEY `fk_domain_dns_records_registration` (`registration_id`),
    CONSTRAINT `fk_domain_dns_records_registration` FOREIGN KEY (`registration_id`) REFERENCES domain_registrations (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS domain_orders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    domain_registration_id BIGINT UNSIGNED NOT NULL,
    registrar_transaction_id VARCHAR(191) DEFAULT NULL,
    status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    total_price DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(16) DEFAULT 'USD',
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    KEY `fk_domain_orders_organization` (`organization_id`),
    KEY `fk_domain_orders_registration` (`domain_registration_id`),
    CONSTRAINT `fk_domain_orders_organization` FOREIGN KEY (`organization_id`) REFERENCES organizations (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_domain_orders_registration` FOREIGN KEY (`domain_registration_id`) REFERENCES domain_registrations (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;