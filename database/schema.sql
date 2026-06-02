CREATE DATABASE IF NOT EXISTS whitegym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE whitegym;

CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'admin',
    avatar_path VARCHAR(255) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    last_login_at DATETIME NULL,
    remember_token VARCHAR(100) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    UNIQUE KEY uq_admins_email (email),
    KEY idx_admins_status (status),
    KEY idx_admins_role (role)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS membership_plans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    description TEXT NULL,
    duration_months INT UNSIGNED NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    signup_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_visits_per_week INT UNSIGNED NULL,
    benefits JSON NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_membership_plans_slug (slug),
    KEY idx_membership_plans_status (status),
    KEY idx_membership_plans_featured (is_featured)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS members (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    membership_plan_id BIGINT UNSIGNED NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NULL,
    date_of_birth DATE NULL,
    gender ENUM('male','female','other') NULL,
    address VARCHAR(255) NULL,
    emergency_contact_name VARCHAR(150) NULL,
    emergency_contact_phone VARCHAR(30) NULL,
    password_hash VARCHAR(255) NOT NULL,
    member_code VARCHAR(40) NOT NULL,
    join_date DATE NOT NULL,
    expiration_date DATE NULL,
    status ENUM('pending','active','suspended','expired') NOT NULL DEFAULT 'pending',
    profile_photo VARCHAR(255) NULL,
    fitness_goal VARCHAR(120) NULL,
    height_cm DECIMAL(5,2) NULL,
    weight_kg DECIMAL(5,2) NULL,
    medical_conditions TEXT NULL,
    medical_declaration TEXT NULL,
    account_verified_at DATETIME NULL,
    verification_token_hash VARCHAR(255) NULL,
    verification_token_expires_at DATETIME NULL,
    verification_email_sent_at DATETIME NULL,
    password_reset_token_hash VARCHAR(255) NULL,
    password_reset_token_expires_at DATETIME NULL,
    last_login_at DATETIME NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    UNIQUE KEY uq_members_email (email),
    UNIQUE KEY uq_members_member_code (member_code),
    KEY idx_members_plan (membership_plan_id),
    KEY idx_members_status (status),
    KEY idx_members_join_date (join_date),
    CONSTRAINT fk_members_plan FOREIGN KEY (membership_plan_id) REFERENCES membership_plans(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trainers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    specialization VARCHAR(150) NULL,
    biography TEXT NULL,
    certification VARCHAR(255) NULL,
    experience_years INT UNSIGNED NOT NULL DEFAULT 0,
    hourly_rate DECIMAL(10,2) NULL,
    profile_photo VARCHAR(255) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    UNIQUE KEY uq_trainers_email (email),
    KEY idx_trainers_status (status),
    KEY idx_trainers_specialization (specialization)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(140) NOT NULL,
    slug VARCHAR(160) NOT NULL,
    summary VARCHAR(255) NULL,
    description TEXT NULL,
    icon VARCHAR(80) NULL,
    price DECIMAL(10,2) NULL,
    duration_minutes INT UNSIGNED NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_services_slug (slug),
    KEY idx_services_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL,
    description VARCHAR(255) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_gallery_categories_slug (slug),
    KEY idx_gallery_categories_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gallery_category_id BIGINT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255) NULL,
    caption TEXT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_gallery_slug (slug),
    KEY idx_gallery_category (gallery_category_id),
    KEY idx_gallery_status (status),
    KEY idx_gallery_sort_order (sort_order),
    CONSTRAINT fk_gallery_category FOREIGN KEY (gallery_category_id) REFERENCES gallery_categories(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS testimonials (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id BIGINT UNSIGNED NULL,
    full_name VARCHAR(150) NOT NULL,
    role_title VARCHAR(120) NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    testimonial TEXT NOT NULL,
    avatar_path VARCHAR(255) NULL,
    status ENUM('pending','published','hidden') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_testimonials_member (member_id),
    KEY idx_testimonials_status (status),
    CONSTRAINT fk_testimonials_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blog_posts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_admin_id BIGINT UNSIGNED NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    excerpt VARCHAR(500) NULL,
    content LONGTEXT NOT NULL,
    featured_image VARCHAR(255) NULL,
    meta_title VARCHAR(200) NULL,
    meta_description VARCHAR(255) NULL,
    published_at DATETIME NULL,
    status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_blog_posts_slug (slug),
    KEY idx_blog_posts_status (status),
    KEY idx_blog_posts_author (author_admin_id),
    KEY idx_blog_posts_published_at (published_at),
    CONSTRAINT fk_blog_posts_author FOREIGN KEY (author_admin_id) REFERENCES admins(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inquiries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    source VARCHAR(80) NULL,
    status ENUM('new','read','replied','closed') NOT NULL DEFAULT 'new',
    admin_notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_inquiries_email (email),
    KEY idx_inquiries_status (status),
    KEY idx_inquiries_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attendance (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id BIGINT UNSIGNED NOT NULL,
    check_in_at DATETIME NOT NULL,
    check_out_at DATETIME NULL,
    method ENUM('manual','qr','nfc','app') NOT NULL DEFAULT 'manual',
    recorded_by_admin_id BIGINT UNSIGNED NULL,
    notes VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_attendance_member (member_id),
    KEY idx_attendance_check_in_at (check_in_at),
    KEY idx_attendance_recorded_by (recorded_by_admin_id),
    CONSTRAINT fk_attendance_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_attendance_admin FOREIGN KEY (recorded_by_admin_id) REFERENCES admins(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fitness_progress (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id BIGINT UNSIGNED NOT NULL,
    trainer_id BIGINT UNSIGNED NULL,
    record_date DATE NOT NULL,
    weight_kg DECIMAL(6,2) NULL,
    body_fat_percentage DECIMAL(5,2) NULL,
    chest_cm DECIMAL(6,2) NULL,
    waist_cm DECIMAL(6,2) NULL,
    hips_cm DECIMAL(6,2) NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_fitness_progress_member (member_id),
    KEY idx_fitness_progress_trainer (trainer_id),
    KEY idx_fitness_progress_record_date (record_date),
    CONSTRAINT fk_fitness_progress_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_fitness_progress_trainer FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipient_type ENUM('admin','member','trainer') NOT NULL,
    recipient_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    link_url VARCHAR(255) NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    read_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_notifications_recipient (recipient_type, recipient_id),
    KEY idx_notifications_is_read (is_read),
    KEY idx_notifications_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id BIGINT UNSIGNED NOT NULL,
    membership_plan_id BIGINT UNSIGNED NULL,
    invoice_number VARCHAR(60) NOT NULL,
    payment_reference VARCHAR(80) NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'EUR',
    payment_method ENUM('cash','card','bank_transfer','online') NOT NULL DEFAULT 'online',
    status ENUM('pending','paid','failed','refunded','cancelled') NOT NULL DEFAULT 'pending',
    paid_at DATETIME NULL,
    due_date DATE NULL,
    receipt_path VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_payments_invoice_number (invoice_number),
    KEY idx_payments_member (member_id),
    KEY idx_payments_plan (membership_plan_id),
    KEY idx_payments_status (status),
    KEY idx_payments_paid_at (paid_at),
    CONSTRAINT fk_payments_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_payments_plan FOREIGN KEY (membership_plan_id) REFERENCES membership_plans(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL,
    setting_value LONGTEXT NULL,
    value_type ENUM('string','number','boolean','json','text') NOT NULL DEFAULT 'string',
    group_name VARCHAR(80) NULL,
    is_public TINYINT(1) NOT NULL DEFAULT 0,
    updated_by_admin_id BIGINT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_settings_key (setting_key),
    KEY idx_settings_group (group_name),
    KEY idx_settings_public (is_public),
    CONSTRAINT fk_settings_admin FOREIGN KEY (updated_by_admin_id) REFERENCES admins(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
