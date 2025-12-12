-- Create Database
CREATE DATABASE IF NOT EXISTS e_learning_db;
USE e_learning_db;

-- Table 1: Users
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('student', 'instructor', 'admin') DEFAULT 'student',
    date_of_birth DATE,
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table 2: Profiles
CREATE TABLE profiles (
    profile_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    learning_goals TEXT,
    interests TEXT,
    bio TEXT,
    education_level VARCHAR(50),
    occupation VARCHAR(100),
    skills TEXT,
    achievements TEXT,
    social_links JSON,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table 3: Courses
CREATE TABLE courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_title VARCHAR(200) NOT NULL,
    course_description TEXT,
    category VARCHAR(100),
    subcategory VARCHAR(100),
    difficulty_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    prerequisites TEXT,
    duration_hours INT,
    price DECIMAL(10,2) DEFAULT 0.00,
    instructor_id INT,
    thumbnail_url VARCHAR(255),
    is_published BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (instructor_id) REFERENCES users(user_id)
);

-- Table 4: Instructors (Extended from Users)
CREATE TABLE instructors (
    instructor_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    expertise_area VARCHAR(200),
    qualifications TEXT,
    experience_years INT,
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_courses INT DEFAULT 0,
    total_students INT DEFAULT 0,
    bio TEXT,
    cv_url VARCHAR(255),
    is_verified BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table 5: RatingsReviews
CREATE TABLE ratings_reviews (
    rating_id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    student_id INT NOT NULL,
    rating_value DECIMAL(2,1) CHECK (rating_value >= 1 AND rating_value <= 5),
    review_text TEXT,
    helpful_count INT DEFAULT 0,
    is_verified_enrollment BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table 6: Content
CREATE TABLE content (
    content_id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    content_type ENUM('video', 'pdf', 'presentation', 'assignment', 'article') NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    content_url VARCHAR(255) NOT NULL,
    duration_minutes INT,
    file_size_mb DECIMAL(10,2),
    display_order INT DEFAULT 0,
    is_preview_available BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Table 7: Resources
CREATE TABLE resources (
    resource_id INT PRIMARY KEY AUTO_INCREMENT,
    content_id INT NOT NULL,
    resource_name VARCHAR(200) NOT NULL,
    resource_type VARCHAR(50),
    resource_url VARCHAR(255) NOT NULL,
    file_format VARCHAR(20),
    file_size_mb DECIMAL(10,2),
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (content_id) REFERENCES content(content_id) ON DELETE CASCADE
);

-- Table 8: Discussions
CREATE TABLE discussions (
    discussion_id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    user_id INT NOT NULL,
    parent_id INT DEFAULT NULL,
    title VARCHAR(200),
    content TEXT NOT NULL,
    is_question BOOLEAN DEFAULT FALSE,
    is_resolved BOOLEAN DEFAULT FALSE,
    upvotes INT DEFAULT 0,
    downvotes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES discussions(discussion_id) ON DELETE CASCADE
);

-- Table 9: Enrollments
CREATE TABLE enrollments (
    enrollment_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completion_date TIMESTAMP NULL,
    status ENUM('active', 'completed', 'dropped') DEFAULT 'active',
    progress_percentage DECIMAL(5,2) DEFAULT 0.00,
    last_accessed TIMESTAMP NULL,
    UNIQUE KEY unique_enrollment (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Table 10: Progress
CREATE TABLE progress (
    progress_id INT PRIMARY KEY AUTO_INCREMENT,
    enrollment_id INT NOT NULL,
    content_id INT NOT NULL,
    is_completed BOOLEAN DEFAULT FALSE,
    time_spent_minutes INT DEFAULT 0,
    last_position_seconds INT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    notes TEXT,
    UNIQUE KEY unique_progress (enrollment_id, content_id),
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
    FOREIGN KEY (content_id) REFERENCES content(content_id) ON DELETE CASCADE
);

-- Table 11: Certificates
CREATE TABLE certificates (
    certificate_id INT PRIMARY KEY AUTO_INCREMENT,
    enrollment_id INT UNIQUE NOT NULL,
    certificate_number VARCHAR(100) UNIQUE NOT NULL,
    issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expiry_date TIMESTAMP NULL,
    certificate_url VARCHAR(255),
    verification_code VARCHAR(50) UNIQUE,
    is_revoked BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE
);

-- Table 12: Quizzes
CREATE TABLE quizzes (
    quiz_id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    quiz_type ENUM('practice', 'graded', 'final') DEFAULT 'practice',
    total_questions INT NOT NULL,
    total_marks DECIMAL(5,2),
    passing_marks DECIMAL(5,2),
    time_limit_minutes INT,
    is_randomized BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Table 13: Scores
CREATE TABLE scores (
    score_id INT PRIMARY KEY AUTO_INCREMENT,
    quiz_id INT NOT NULL,
    student_id INT NOT NULL,
    attempt_number INT DEFAULT 1,
    score DECIMAL(5,2),
    total_marks DECIMAL(5,2),
    percentage DECIMAL(5,2),
    time_taken_minutes INT,
    started_at TIMESTAMP,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    feedback TEXT,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Table 14: PerformanceReports
CREATE TABLE performance_reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    overall_score DECIMAL(5,2),
    attendance_percentage DECIMAL(5,2),
    engagement_score DECIMAL(5,2),
    strengths TEXT,
    weaknesses TEXT,
    recommendations TEXT,
    generated_by ENUM('ai', 'instructor', 'system') DEFAULT 'system',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Table 15: ActivityLogs
CREATE TABLE activity_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    activity_type VARCHAR(100) NOT NULL,
    activity_description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    resource_id INT,
    metadata JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Table 16: Reports
CREATE TABLE reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    report_type VARCHAR(100) NOT NULL,
    report_name VARCHAR(200) NOT NULL,
    generated_by INT,
    parameters JSON,
    data JSON,
    file_url VARCHAR(255),
    is_ai_generated BOOLEAN DEFAULT FALSE,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Table 17: SystemSettings
CREATE TABLE system_settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json', 'array') DEFAULT 'string',
    category VARCHAR(50),
    description TEXT,
    is_editable BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('platform_name', 'Smart E-Learning', 'Name of the e-learning platform'),
('enable_registration', 'true', 'Allow new user registration'),
('default_user_role', 'student', 'Default role for new users'),
('max_file_size_mb', '100', 'Maximum file upload size in MB'),
('currency', 'USD', 'Default currency for payments'),
('enable_certificates', 'true', 'Enable certificate generation'),
('passing_percentage', '70', 'Minimum percentage to pass a course'),
('session_timeout_minutes', '30', 'User session timeout in minutes');

-- Create Indexes for Performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_courses_instructor ON courses(instructor_id);
CREATE INDEX idx_courses_category ON courses(category);
CREATE INDEX idx_enrollments_student ON enrollments(student_id);
CREATE INDEX idx_enrollments_course ON enrollments(course_id);
CREATE INDEX idx_progress_enrollment ON progress(enrollment_id);
CREATE INDEX idx_ratings_course ON ratings_reviews(course_id);
CREATE INDEX idx_content_course ON content(course_id);
CREATE INDEX idx_activity_user ON activity_logs(user_id);
CREATE INDEX idx_scores_student ON scores(student_id);
CREATE INDEX idx_scores_quiz ON scores(quiz_id);

-- Create Views for Common Queries
CREATE VIEW v_course_details AS
SELECT 
    c.*,
    u.username as instructor_username,
    u.first_name as instructor_first_name,
    u.last_name as instructor_last_name,
    COUNT(DISTINCT e.student_id) as total_students,
    AVG(r.rating_value) as average_rating,
    COUNT(r.rating_id) as total_reviews
FROM courses c
LEFT JOIN users u ON c.instructor_id = u.user_id
LEFT JOIN enrollments e ON c.course_id = e.course_id AND e.status = 'active'
LEFT JOIN ratings_reviews r ON c.course_id = r.course_id
GROUP BY c.course_id;

CREATE VIEW v_student_progress AS
SELECT 
    e.student_id,
    c.course_id,
    c.course_title,
    e.progress_percentage,
    COUNT(DISTINCT p.content_id) as completed_content,
    COUNT(DISTINCT ct.content_id) as total_content,
    e.enrollment_date,
    e.last_accessed
FROM enrollments e
JOIN courses c ON e.course_id = c.course_id
LEFT JOIN progress p ON e.enrollment_id = p.enrollment_id AND p.is_completed = TRUE
LEFT JOIN content ct ON c.course_id = ct.course_id
GROUP BY e.enrollment_id;

-- Create Triggers
DELIMITER //
CREATE TRIGGER update_instructor_stats_after_course
AFTER INSERT ON courses
FOR EACH ROW
BEGIN
    UPDATE instructors 
    SET total_courses = total_courses + 1 
    WHERE user_id = NEW.instructor_id;
END//

CREATE TRIGGER update_enrollment_progress
AFTER INSERT ON progress
FOR EACH ROW
BEGIN
    DECLARE total_content INT;
    DECLARE completed_content INT;
    
    -- Get total content for the course
    SELECT COUNT(*) INTO total_content
    FROM content c
    JOIN enrollments e ON c.course_id = e.course_id
    WHERE e.enrollment_id = NEW.enrollment_id;
    
    -- Get completed content for the enrollment
    SELECT COUNT(*) INTO completed_content
    FROM progress p
    WHERE p.enrollment_id = NEW.enrollment_id AND p.is_completed = TRUE;
    
    -- Update progress percentage
    IF total_content > 0 THEN
        UPDATE enrollments 
        SET progress_percentage = (completed_content / total_content) * 100
        WHERE enrollment_id = NEW.enrollment_id;
        
        -- Mark as completed if 100%
        IF (completed_content / total_content) * 100 >= 100 THEN
            UPDATE enrollments 
            SET status = 'completed', completion_date = NOW()
            WHERE enrollment_id = NEW.enrollment_id;
        END IF;
    END IF;
END//

DELIMITER ;

-- Insert Sample Users
INSERT INTO users (username, email, password_hash, first_name, last_name, role) VALUES
('admin', 'admin@elearning.com', '$2y$10$YourHashedPasswordHere', 'System', 'Administrator', 'admin'),
('john_doe', 'john@example.com', '$2y$10$YourHashedPasswordHere', 'John', 'Doe', 'student'),
('jane_smith', 'jane@example.com', '$2y$10$YourHashedPasswordHere', 'Jane', 'Smith', 'instructor'),
('alice_wong', 'alice@example.com', '$2y$10$YourHashedPasswordHere', 'Alice', 'Wong', 'student');

-- Insert Sample Courses
INSERT INTO courses (course_title, course_description, category, difficulty_level, instructor_id, is_published) VALUES
('Introduction to Programming', 'Learn basic programming concepts with Python', 'Programming', 'beginner', 3, TRUE),
('Web Development Fundamentals', 'HTML, CSS, and JavaScript basics', 'Web Development', 'beginner', 3, TRUE),
('Database Management Systems', 'Learn SQL and database design', 'Database', 'intermediate', 3, TRUE);