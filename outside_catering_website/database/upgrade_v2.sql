USE outside_catering;

CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NULL,
    status ENUM('Active','Inactive','Invited') DEFAULT 'Active',
    password_setup_token VARCHAR(128) NULL UNIQUE,
    token_expires_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE quote_requests ADD COLUMN IF NOT EXISTS customer_id INT UNSIGNED NULL AFTER id;

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quote_request_id INT UNSIGNED NULL UNIQUE,
    customer_id INT UNSIGNED NOT NULL,
    booking_reference VARCHAR(30) NOT NULL UNIQUE,
    event_type VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    event_location VARCHAR(200) NOT NULL,
    guest_count INT UNSIGNED NOT NULL,
    package_name VARCHAR(120) NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,
    payment_due_date DATE NULL,
    status ENUM('Pending','Confirmed','Preparing','Completed','Cancelled') DEFAULT 'Confirmed',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    reference_no VARCHAR(40) NOT NULL UNIQUE,
    payment_method ENUM('M-Pesa','M-Pesa Manual','Cash','Bank Transfer','Card') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    phone VARCHAR(30) NULL,
    status ENUM('Pending','Completed','Failed','Cancelled') DEFAULT 'Pending',
    merchant_request_id VARCHAR(100) NULL,
    checkout_request_id VARCHAR(100) NULL UNIQUE,
    mpesa_receipt VARCHAR(50) NULL,
    transaction_date VARCHAR(20) NULL,
    result_code INT NULL,
    response_description VARCHAR(500) NULL,
    raw_callback LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(80) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NULL,
    daily_rate DECIMAL(10,2) NOT NULL DEFAULT 0,
    employment_status ENUM('Active','Inactive') DEFAULT 'Active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    staff_id INT UNSIGNED NOT NULL,
    assignment_role VARCHAR(100) NOT NULL,
    reporting_time DATETIME NOT NULL,
    notes VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_booking_staff (booking_id,staff_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inventory_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    sku VARCHAR(80) NOT NULL UNIQUE,
    category ENUM('Ingredient','Drink','Disposable','Equipment','Decoration','Other') NOT NULL,
    unit VARCHAR(40) NOT NULL,
    current_quantity DECIMAL(12,2) NOT NULL DEFAULT 0,
    reorder_level DECIMAL(12,2) NOT NULL DEFAULT 0,
    unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inventory_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inventory_item_id INT UNSIGNED NOT NULL,
    booking_id INT UNSIGNED NULL,
    transaction_type ENUM('Stock In','Stock Out','Adjustment') NOT NULL,
    quantity_change DECIMAL(12,2) NOT NULL,
    balance_after DECIMAL(12,2) NOT NULL,
    reference_note VARCHAR(255) NULL,
    created_by_admin_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NULL,
    customer_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity VARCHAR(80) NOT NULL,
    entity_id INT UNSIGNED NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
