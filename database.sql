CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('super_admin','admin','doctor','receptionist') NOT NULL DEFAULT 'doctor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    speciality VARCHAR(150) NOT NULL,
    bio TEXT NOT NULL,
    email VARCHAR(190) DEFAULT NULL,
    phone VARCHAR(60) DEFAULT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pages (
    slug VARCHAR(50) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_settings (
    `key` VARCHAR(100) PRIMARY KEY,
    value TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password_hash, role) VALUES
('Super Admin', 'superadmin@hospital.test', '$2y$10$6Sz4C9y1UmZRDrt.fIv6O.W1leChX2NDSSSXqoQZnIcXtNCmieYw2', 'super_admin')
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO site_settings (`key`, value) VALUES
('site_name', 'GreenLife Hospital'),
('primary_color', '#1a7f4d'),
('hero_title', 'Compassionate Care, Advanced Medicine'),
('hero_subtitle', 'Experience world-class healthcare in a calming, patient-centered environment.'),
('hero_cta', 'Book an Appointment'),
('hero_cta_link', '#contact'),
('contact_email', 'info@greenlifehospital.com'),
('contact_phone', '+1 (800) 555-2048'),
('contact_address', '123 Healing Way, Wellness City')
ON DUPLICATE KEY UPDATE value = VALUES(value);

INSERT INTO pages (slug, title, content) VALUES
('about', 'About GreenLife Hospital', 'GreenLife Hospital blends advanced medical technology with a holistic approach to healing. Our multidisciplinary teams deliver compassionate care, personalized treatment plans, and preventive programs that empower healthier communities.'),
('contact', 'Connect With Our Team', 'Reach out to schedule appointments, inquire about specialist services, or coordinate patient admissions. Our receptionists are ready to support you 24/7.')
ON DUPLICATE KEY UPDATE title = VALUES(title), content = VALUES(content);
