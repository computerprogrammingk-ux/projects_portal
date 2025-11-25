-- إنشاء قاعدة البيانات
DROP DATABASE IF EXISTS projects_portal;
CREATE DATABASE IF NOT EXISTS projects_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projects_portal;

-- ===== جدول المستخدمين =====
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
  avatar VARCHAR(255),
  bio TEXT,
  phone VARCHAR(20),
  department VARCHAR(100),
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_role (role),
  INDEX idx_email (email)
);

-- ===== جدول المقررات =====
CREATE TABLE courses (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  code VARCHAR(20) UNIQUE NOT NULL,
  description TEXT,
  teacher_id INT NOT NULL,
  semester VARCHAR(50),
  academic_year VARCHAR(20),
  max_students INT DEFAULT 50,
  credits INT,
  status ENUM('active', 'inactive', 'archived') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_teacher (teacher_id),
  INDEX idx_code (code)
);

-- ===== جدول تسجيل الطلاب =====
CREATE TABLE course_enrollments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  course_id INT NOT NULL,
  student_id INT NOT NULL,
  enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active', 'dropped', 'completed') DEFAULT 'active',
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY unique_enrollment (course_id, student_id),
  INDEX idx_course (course_id),
  INDEX idx_student (student_id)
);

-- ===== جدول المشاريع =====
CREATE TABLE projects (
  id INT PRIMARY KEY AUTO_INCREMENT,
  course_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description LONGTEXT,
  instructions LONGTEXT,
  due_date DATETIME NOT NULL,
  max_file_size INT DEFAULT 52428800,
  allowed_extensions VARCHAR(255) DEFAULT 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png',
  status ENUM('draft', 'published', 'closed', 'grading', 'completed') DEFAULT 'draft',
  is_group BOOLEAN DEFAULT FALSE,
  max_group_size INT DEFAULT 1,
  created_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_course (course_id),
  INDEX idx_due_date (due_date),
  INDEX idx_status (status)
);

-- ===== جدول التسليمات =====
CREATE TABLE submissions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  project_id INT NOT NULL,
  student_id INT NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_size INT,
  file_type VARCHAR(50),
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_late BOOLEAN DEFAULT FALSE,
  status ENUM('submitted', 'reviewed', 'graded', 'returned') DEFAULT 'submitted',
  version INT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY unique_submission (project_id, student_id),
  INDEX idx_project (project_id),
  INDEX idx_student (student_id),
  INDEX idx_status (status)
);

-- ===== جدول التقييمات والملاحظات =====
CREATE TABLE feedback (
  id INT PRIMARY KEY AUTO_INCREMENT,
  submission_id INT NOT NULL,
  teacher_id INT NOT NULL,
  grade DECIMAL(5, 2),
  max_grade DECIMAL(5, 2) DEFAULT 100,
  comments LONGTEXT,
  rubric_score JSON,
  is_final BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_submission (submission_id),
  INDEX idx_teacher (teacher_id)
);

-- ===== جدول الملاحظات والتعليقات =====
CREATE TABLE comments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  submission_id INT NOT NULL,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  is_private BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_submission (submission_id),
  INDEX idx_user (user_id)
);

-- ===== جدول الإشعارات =====
CREATE TABLE notifications (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  type ENUM('info', 'warning', 'success', 'error', 'deadline') DEFAULT 'info',
  related_id INT,
  related_type VARCHAR(50),
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user (user_id),
  INDEX idx_read (is_read)
);

-- ===== جدول السجلات =====
CREATE TABLE activity_logs (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  action VARCHAR(100) NOT NULL,
  description TEXT,
  table_name VARCHAR(50),
  record_id INT,
  ip_address VARCHAR(45),
  user_agent VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_user (user_id),
  INDEX idx_action (action),
  INDEX idx_created (created_at)
);

-- ===== جدول الملفات المرفوعة =====
CREATE TABLE file_uploads (
  id INT PRIMARY KEY AUTO_INCREMENT,
  submission_id INT,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  file_size INT,
  file_type VARCHAR(50),
  uploaded_by INT NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (submission_id) REFERENCES submissions(id) ON DELETE CASCADE,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_submission (submission_id)
);

-- ===== جدول الإحصائيات =====
CREATE TABLE statistics (
  id INT PRIMARY KEY AUTO_INCREMENT,
  course_id INT,
  total_students INT DEFAULT 0,
  total_projects INT DEFAULT 0,
  total_submissions INT DEFAULT 0,
  average_grade DECIMAL(5, 2),
  submission_rate DECIMAL(5, 2),
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  UNIQUE KEY unique_course (course_id)
);

-- ===== إدراج بيانات تجريبية =====

-- المستخدمين
INSERT INTO users (username, email, password, full_name, role, department) VALUES
('teacher1', 'teacher1@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'د. أحمد محمد', 'teacher', 'تقنية المعلومات'),
('teacher2', 'teacher2@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'د. فاطمة علي', 'teacher', 'تقنية المعلومات'),
('student1', 'student1@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'محمد علي', 'student', 'تقنية المعلومات'),
('student2', 'student2@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'فاطمة أحمد', 'student', 'تقنية المعلومات'),
('student3', 'student3@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'حسن محمود', 'student', 'تقنية المعلومات'),
('admin', 'admin@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'مسؤول النظام', 'admin', 'الإدارة');

-- المقررات
INSERT INTO courses (name, code, description, teacher_id, semester, academic_year) VALUES
('برمجة الويب المتقدمة', 'CS301', 'مقرر متقدم في تطوير تطبيقات الويب باستخدام PHP و MySQL', 1, 'الفصل الأول', '2024-2025'),
('قواعد البيانات', 'CS201', 'مقرر شامل عن قواعد البيانات العلاقية والاستعلامات', 2, 'الفصل الأول', '2024-2025'),
('هندسة البرمجيات', 'CS401', 'مقرر في تصميم وتطوير البرمجيات بطرق احترافية', 1, 'الفصل الثاني', '2024-2025');

-- تسجيل الطلاب
INSERT INTO course_enrollments (course_id, student_id) VALUES
(1, 3), (1, 4), (1, 5),
(2, 3), (2, 4), (2, 5),
(3, 3), (3, 4);

-- المشاريع
INSERT INTO projects (course_id, title, description, instructions, due_date, created_by, status) VALUES
(1, 'موقع تجارة إلكترونية', 'تطوير موقع تجارة إلكترونية متكامل', 'يجب تطوير موقع يحتوي على سلة التسوق والدفع', DATE_ADD(NOW(), INTERVAL 14 DAY), 1, 'published'),
(1, 'نظام إدارة المحتوى', 'بناء نظام CMS بسيط', 'يجب أن يحتوي على إدارة المستخدمين والمحتوى', DATE_ADD(NOW(), INTERVAL 21 DAY), 1, 'published'),
(2, 'تصميم قاعدة بيانات', 'تصميم قاعدة بيانات لنظام إدارة مدرسة', 'استخدم نموذج البيانات المعطى', DATE_ADD(NOW(), INTERVAL 10 DAY), 2, 'published');

-- كلمة المرور الافتراضية: password
