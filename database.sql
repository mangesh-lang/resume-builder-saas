CREATE DATABASE IF NOT EXISTS resume_builder_free;
USE resume_builder_free;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS resumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    template_slug VARCHAR(100) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    job_title VARCHAR(150),
    email VARCHAR(150),
    phone VARCHAR(30),
    address TEXT,
    website VARCHAR(150),
    linkedin VARCHAR(150),
    summary TEXT,
    skills TEXT,
    education TEXT,
    experience TEXT,
    projects TEXT,
    certifications TEXT,
    languages TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin_users(username,password)
VALUES('admin','admin123');


-- Upgrade columns for new features
ALTER TABLE resumes ADD COLUMN IF NOT EXISTS profile_photo VARCHAR(255) NULL;
ALTER TABLE resumes ADD COLUMN IF NOT EXISTS theme_color VARCHAR(20) DEFAULT '#2563eb';
ALTER TABLE resumes ADD COLUMN IF NOT EXISTS section_order TEXT NULL;
ALTER TABLE resumes ADD COLUMN IF NOT EXISTS share_token VARCHAR(100) NULL;
