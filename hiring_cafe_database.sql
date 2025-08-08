-- =====================================================
-- Hiring.Cafe Database Setup
-- Complete SQL file for job portal database
-- =====================================================

-- Create database (uncomment if you need to create the database)
-- CREATE DATABASE IF NOT EXISTS hiring_cafe_db;
-- USE hiring_cafe_db;

-- =====================================================
-- TABLE CREATION
-- =====================================================

-- Create users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('candidate', 'employer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create jobs table for job postings
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    company VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('Full-Time', 'Part-Time', 'Remote') DEFAULT 'Full-Time',
    employer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create candidates table for candidate profiles
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    resume VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create applications table for job applications
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    resume VARCHAR(500),
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (user_id, job_id)
);

-- =====================================================
-- INDEXES FOR BETTER PERFORMANCE
-- =====================================================

-- Add indexes for better query performance
CREATE INDEX idx_jobs_employer ON jobs(employer_id);
CREATE INDEX idx_jobs_type ON jobs(type);
CREATE INDEX idx_applications_user ON applications(user_id);
CREATE INDEX idx_applications_job ON applications(job_id);
CREATE INDEX idx_candidates_user ON candidates(user_id);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);

-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Insert sample employer users
INSERT INTO users (email, password, role) VALUES 
('employer@techcorp.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer'),
('hr@startup.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer'),
('jobs@bigcompany.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer');

-- Insert sample candidate users
INSERT INTO users (email, password, role) VALUES 
('john.doe@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate'),
('sarah.smith@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate'),
('mike.wilson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'candidate');

-- Insert sample jobs
INSERT INTO jobs (title, company, description, type, employer_id) VALUES 
('Senior Software Developer', 'Tech Corp', 'We are looking for an experienced software developer with 5+ years of experience in PHP, MySQL, and JavaScript. The ideal candidate should have strong problem-solving skills and experience with modern web development frameworks.', 'Full-Time', 1),
('Frontend Developer', 'Startup Inc', 'Join our fast-growing startup as a Frontend Developer. We need someone passionate about creating beautiful user interfaces using React, Vue.js, and modern CSS frameworks.', 'Full-Time', 2),
('Remote Data Analyst', 'Big Company', 'We are seeking a remote Data Analyst to help us analyze customer data and create insightful reports. Experience with SQL, Python, and data visualization tools required.', 'Remote', 3),
('Part-Time Marketing Assistant', 'Tech Corp', 'Looking for a part-time marketing assistant to help with social media management, content creation, and email marketing campaigns.', 'Part-Time', 1),
('Full Stack Developer', 'Startup Inc', 'We need a full-stack developer who can work on both frontend and backend development. Experience with Node.js, React, and MongoDB preferred.', 'Full-Time', 2);

-- Insert sample candidate profiles
INSERT INTO candidates (user_id, resume) VALUES 
(4, 'resumes/1745074091_john_doe_resume.pdf'),
(5, 'resumes/1745074092_sarah_smith_resume.pdf'),
(6, 'resumes/1745074093_mike_wilson_resume.pdf');

-- Insert sample applications
INSERT INTO applications (user_id, job_id, resume, status) VALUES 
(4, 1, 'resumes/1745074091_john_doe_resume.pdf', 'pending'),
(5, 2, 'resumes/1745074092_sarah_smith_resume.pdf', 'reviewed'),
(6, 3, 'resumes/1745074093_mike_wilson_resume.pdf', 'pending'),
(4, 4, 'resumes/1745074091_john_doe_resume.pdf', 'accepted'),
(5, 5, 'resumes/1745074092_sarah_smith_resume.pdf', 'pending');

-- =====================================================
-- USEFUL QUERIES FOR TESTING
-- =====================================================

-- View all users
-- SELECT * FROM users;

-- View all jobs
-- SELECT j.*, u.email as employer_email FROM jobs j JOIN users u ON j.employer_id = u.id;

-- View all applications with user and job details
-- SELECT a.*, u.email as candidate_email, j.title as job_title, j.company 
-- FROM applications a 
-- JOIN users u ON a.user_id = u.id 
-- JOIN jobs j ON a.job_id = j.id;

-- View jobs by type
-- SELECT * FROM jobs WHERE type = 'Remote';

-- View applications for a specific job
-- SELECT a.*, u.email as candidate_email 
-- FROM applications a 
-- JOIN users u ON a.user_id = u.id 
-- WHERE a.job_id = 1;

-- =====================================================
-- DATABASE CLEANUP (if needed)
-- =====================================================

-- To drop all tables (uncomment if needed):
-- DROP TABLE IF EXISTS applications;
-- DROP TABLE IF EXISTS candidates;
-- DROP TABLE IF EXISTS jobs;
-- DROP TABLE IF EXISTS users;
