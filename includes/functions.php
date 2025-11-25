<?php
require_once 'config.php';

// ===== دوال المستخدمين =====

function getUserById($id) {
    global $conn;
    $id = intval($id);
    $result = $conn->query("SELECT * FROM users WHERE id = $id");
    return $result->fetch_assoc();
}

function getUserByUsername($username) {
    global $conn;
    $username = $conn->real_escape_string($username);
    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
    return $result->fetch_assoc();
}

function getUserByEmail($email) {
    global $conn;
    $email = $conn->real_escape_string($email);
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    return $result->fetch_assoc();
}

function registerUser($username, $email, $password, $full_name, $role = 'student', $phone = '', $department = '') {
    global $conn;
    
    if (getUserByUsername($username) || getUserByEmail($email)) {
        return false;
    }
    
    $username = $conn->real_escape_string(sanitize($username));
    $email = $conn->real_escape_string(sanitize($email));
    $full_name = $conn->real_escape_string(sanitize($full_name));
    $phone = $conn->real_escape_string(sanitize($phone));
    $department = $conn->real_escape_string(sanitize($department));
    $hashed_password = password_hash($password, PASSWORD_HASH_ALGO, PASSWORD_HASH_OPTIONS);
    
    $query = "INSERT INTO users (username, email, password, full_name, role, phone, department) 
              VALUES ('$username', '$email', '$hashed_password', '$full_name', '$role', '$phone', '$department')";
    
    if ($conn->query($query)) {
        logActivity('REGISTER', "تسجيل مستخدم جديد: $username");
        return $conn->insert_id;
    }
    return false;
}

function loginUser($username, $password) {
    $user = getUserByUsername($username);
    
    if ($user && password_verify($password, $user['password']) && $user['is_active']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        
        logActivity('LOGIN', "تسجيل دخول: $username");
        return true;
    }
    return false;
}

function logoutUser() {
    logActivity('LOGOUT', "تسجيل خروج");
    session_destroy();
}

function updateUserProfile($user_id, $full_name, $phone, $department, $bio) {
    global $conn;
    
    $user_id = intval($user_id);
    $full_name = $conn->real_escape_string(sanitize($full_name));
    $phone = $conn->real_escape_string(sanitize($phone));
    $department = $conn->real_escape_string(sanitize($department));
    $bio = $conn->real_escape_string(sanitize($bio));
    
    $query = "UPDATE users SET full_name = '$full_name', phone = '$phone', department = '$department', bio = '$bio' 
              WHERE id = $user_id";
    
    if ($conn->query($query)) {
        logActivity('UPDATE_PROFILE', "تحديث الملف الشخصي", 'users', $user_id);
        return true;
    }
    return false;
}

function changePassword($user_id, $old_password, $new_password) {
    $user = getUserById($user_id);
    
    if (!$user || !password_verify($old_password, $user['password'])) {
        return false;
    }
    
    global $conn;
    $user_id = intval($user_id);
    $hashed_password = password_hash($new_password, PASSWORD_HASH_ALGO, PASSWORD_HASH_OPTIONS);
    
    $query = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
    
    if ($conn->query($query)) {
        logActivity('CHANGE_PASSWORD', "تغيير كلمة المرور", 'users', $user_id);
        return true;
    }
    return false;
}

// ===== دوال المقررات =====

function getCourseById($id) {
    global $conn;
    $id = intval($id);
    $result = $conn->query("SELECT c.*, u.full_name as teacher_name 
                           FROM courses c 
                           LEFT JOIN users u ON c.teacher_id = u.id 
                           WHERE c.id = $id");
    return $result->fetch_assoc();
}

function getCoursesByTeacher($teacher_id) {
    global $conn;
    $teacher_id = intval($teacher_id);
    $result = $conn->query("SELECT * FROM courses WHERE teacher_id = $teacher_id ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getStudentCourses($student_id) {
    global $conn;
    $student_id = intval($student_id);
    $result = $conn->query("SELECT c.*, u.full_name as teacher_name 
                           FROM courses c 
                           JOIN course_enrollments ce ON c.id = ce.course_id 
                           LEFT JOIN users u ON c.teacher_id = u.id 
                           WHERE ce.student_id = $student_id AND c.status = 'active'
                           ORDER BY c.created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function createCourse($name, $code, $description, $teacher_id, $semester = '', $academic_year = '') {
    global $conn;
    
    $name = $conn->real_escape_string(sanitize($name));
    $code = $conn->real_escape_string(sanitize($code));
    $description = $conn->real_escape_string(sanitize($description));
    $teacher_id = intval($teacher_id);
    $semester = $conn->real_escape_string(sanitize($semester));
    $academic_year = $conn->real_escape_string(sanitize($academic_year));
    
    $query = "INSERT INTO courses (name, code, description, teacher_id, semester, academic_year) 
              VALUES ('$name', '$code', '$description', $teacher_id, '$semester', '$academic_year')";
    
    if ($conn->query($query)) {
        logActivity('CREATE_COURSE', "إنشاء مقرر: $name", 'courses', $conn->insert_id);
        return $conn->insert_id;
    }
    return false;
}

function enrollStudent($course_id, $student_id) {
    global $conn;
    
    $course_id = intval($course_id);
    $student_id = intval($student_id);
    
    // التحقق من عدم وجود تسجيل مسبق
    $check_query = "SELECT id FROM course_enrollments WHERE course_id = $course_id AND student_id = $student_id";
    $result = $conn->query($check_query);
    if ($result && $result->num_rows > 0) {
        return false; // الطالب مسجل بالفعل
    }
    
    $query = "INSERT INTO course_enrollments (course_id, student_id) 
              VALUES ($course_id, $student_id)";
    
    if ($conn->query($query)) {
        logActivity('ENROLL', "تسجيل طالب في مقرر", 'course_enrollments', $conn->insert_id);
        createNotification($student_id, 'تسجيل جديد', 'تم تسجيلك في مقرر جديد', 'success', $course_id, 'course');
        return true;
    }
    return false;
}

function getCourseStudents($course_id) {
    global $conn;
    $course_id = intval($course_id);
    $result = $conn->query("SELECT u.* FROM users u 
                           JOIN course_enrollments ce ON u.id = ce.student_id 
                           WHERE ce.course_id = $course_id AND ce.status = 'active'
                           ORDER BY u.full_name");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ===== دوال المشاريع =====

function getProjectById($id) {
    global $conn;
    $id = intval($id);
    // نُحضِر teacher_id من جدول courses لأن المشاريع مرتبطة بالمقررات
    $result = $conn->query("SELECT p.*, u.full_name as creator_name, c.name as course_name, c.teacher_id
                           FROM projects p 
                           LEFT JOIN users u ON p.created_by = u.id 
                           LEFT JOIN courses c ON p.course_id = c.id
                           WHERE p.id = $id");
    return $result->fetch_assoc();
}

function getCourseProjects($course_id) {
    global $conn;
    $course_id = intval($course_id);
    $result = $conn->query("SELECT * FROM projects WHERE course_id = $course_id AND status != 'draft' ORDER BY due_date ASC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function createProject($course_id, $title, $description, $instructions, $due_date, $created_by, $is_group = false, $max_group_size = 1) {
    global $conn;
    
    $course_id = intval($course_id);
    $title = $conn->real_escape_string(sanitize($title));
    $description = $conn->real_escape_string(sanitize($description));
    $instructions = $conn->real_escape_string(sanitize($instructions));
    $created_by = intval($created_by);
    $is_group = $is_group ? 1 : 0;
    $max_group_size = intval($max_group_size);
    
    $query = "INSERT INTO projects (course_id, title, description, instructions, due_date, created_by, is_group, max_group_size, status) 
              VALUES ($course_id, '$title', '$description', '$instructions', '$due_date', $created_by, $is_group, $max_group_size, 'published')";
    
    if ($conn->query($query)) {
        $project_id = $conn->insert_id;
        logActivity('CREATE_PROJECT', "إنشاء مشروع: $title", 'projects', $project_id);
        return $project_id;
    }
    return false;
}

function updateProject($project_id, $title, $description, $instructions, $due_date, $status) {
    global $conn;
    
    $project_id = intval($project_id);
    $title = $conn->real_escape_string(sanitize($title));
    $description = $conn->real_escape_string(sanitize($description));
    $instructions = $conn->real_escape_string(sanitize($instructions));
    $status = $conn->real_escape_string(sanitize($status));
    
    $query = "UPDATE projects SET title = '$title', description = '$description', 
              instructions = '$instructions', due_date = '$due_date', status = '$status' 
              WHERE id = $project_id";
    
    if ($conn->query($query)) {
        logActivity('UPDATE_PROJECT', "تحديث مشروع", 'projects', $project_id);
        return true;
    }
    return false;
}

// ===== دوال التسليمات =====

function getSubmissionById($id) {
    global $conn;
    $id = intval($id);
    // أضفنا c.teacher_id كي تكون صلاحيات التحميل ممكنة من بيانات الاستعلام إذا احتجنا
    $result = $conn->query("SELECT s.*, u.full_name as student_name, p.title as project_title, c.name as course_name, c.teacher_id
                           FROM submissions s 
                           JOIN users u ON s.student_id = u.id 
                           JOIN projects p ON s.project_id = p.id 
                           JOIN courses c ON p.course_id = c.id
                           WHERE s.id = $id");
    return $result->fetch_assoc();
}

function getProjectSubmissions($project_id) {
    global $conn;
    $project_id = intval($project_id);
    $result = $conn->query("SELECT s.*, u.full_name as student_name, f.grade, f.is_final
                           FROM submissions s 
                           JOIN users u ON s.student_id = u.id 
                           LEFT JOIN feedback f ON s.id = f.submission_id
                           WHERE s.project_id = $project_id 
                           ORDER BY s.submission_date DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getStudentSubmission($project_id, $student_id) {
    global $conn;
    $project_id = intval($project_id);
    $student_id = intval($student_id);
    $result = $conn->query("SELECT * FROM submissions WHERE project_id = $project_id AND student_id = $student_id");
    return $result->fetch_assoc();
}

function submitProject($project_id, $student_id, $file_name, $file_path, $file_size) {
    global $conn;
    
    $project_id = intval($project_id);
    $student_id = intval($student_id);
    $file_name = $conn->real_escape_string($file_name);
    $file_path = $conn->real_escape_string($file_path);
    $file_size = intval($file_size);
    
    // التحقق من التأخر
    $project = getProjectById($project_id);
    $is_late = strtotime(date('Y-m-d H:i:s')) > strtotime($project['due_date']) ? 1 : 0;
    
    // التحقق من وجود تسليم سابق
    $existing = getStudentSubmission($project_id, $student_id);
    
    if ($existing) {
        // تحديث التسليم السابق
        $new_version = $existing['version'] + 1;
        $query = "UPDATE submissions SET file_name = '$file_name', file_path = '$file_path', 
                  file_size = $file_size, submission_date = NOW(), status = 'submitted', 
                  is_late = $is_late, version = $new_version
                  WHERE project_id = $project_id AND student_id = $student_id";
        
        if ($conn->query($query)) {
            logActivity('UPDATE_SUBMISSION', "تحديث تسليم", 'submissions', $existing['id']);
            return $existing['id'];
        }
    } else {
        // إنشاء تسليم جديد
        $query = "INSERT INTO submissions (project_id, student_id, file_name, file_path, file_size, is_late) 
                  VALUES ($project_id, $student_id, '$file_name', '$file_path', $file_size, $is_late)";
        
        if ($conn->query($query)) {
            $submission_id = $conn->insert_id;
            logActivity('SUBMIT_PROJECT', "تسليم مشروع", 'submissions', $submission_id);
            return $submission_id;
        }
    }
    return false;
}

// ===== دوال التقييمات =====

function getFeedback($submission_id) {
    global $conn;
    $submission_id = intval($submission_id);
    $result = $conn->query("SELECT f.*, u.full_name as teacher_name 
                           FROM feedback f 
                           LEFT JOIN users u ON f.teacher_id = u.id 
                           WHERE f.submission_id = $submission_id");
    return $result->fetch_assoc();
}

function addFeedback($submission_id, $teacher_id, $grade, $comments, $is_final = false) {
    global $conn;
    
    $submission_id = intval($submission_id);
    $teacher_id = intval($teacher_id);
    $grade = floatval($grade);
    $comments = $conn->real_escape_string(sanitize($comments));
    $is_final = $is_final ? 1 : 0;
    
    // التحقق من وجود ملاحظة سابقة
    $existing = getFeedback($submission_id);
    
    if ($existing) {
        $query = "UPDATE feedback SET grade = $grade, comments = '$comments', is_final = $is_final, updated_at = NOW() 
                  WHERE submission_id = $submission_id";
    } else {
        $query = "INSERT INTO feedback (submission_id, teacher_id, grade, comments, is_final) 
                  VALUES ($submission_id, $teacher_id, $grade, '$comments', $is_final)";
    }
    
    if ($conn->query($query)) {
        // تحديث حالة التسليم
        $new_status = $is_final ? 'graded' : 'reviewed';
        $conn->query("UPDATE submissions SET status = '$new_status' WHERE id = $submission_id");
        logActivity('ADD_FEEDBACK', "إضافة ملاحظة وتقييم", 'feedback');
        return true;
    }
    return false;
}

// ===== دوال الإشعارات =====

function getUnreadNotifications($user_id, $limit = 10) {
    global $conn;
    $user_id = intval($user_id);
    $limit = intval($limit);
    $result = $conn->query("SELECT * FROM notifications WHERE user_id = $user_id AND is_read = FALSE 
                           ORDER BY created_at DESC LIMIT $limit");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllNotifications($user_id, $limit = 20) {
    global $conn;
    $user_id = intval($user_id);
    $limit = intval($limit);
    $result = $conn->query("SELECT * FROM notifications WHERE user_id = $user_id 
                           ORDER BY created_at DESC LIMIT $limit");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function markNotificationAsRead($notification_id) {
    global $conn;
    $notification_id = intval($notification_id);
    return $conn->query("UPDATE notifications SET is_read = TRUE WHERE id = $notification_id");
}

function markAllNotificationsAsRead($user_id) {
    global $conn;
    $user_id = intval($user_id);
    return $conn->query("UPDATE notifications SET is_read = TRUE WHERE user_id = $user_id AND is_read = FALSE");
}

function getUnreadCount($user_id) {
    global $conn;
    $user_id = intval($user_id);
    $result = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = $user_id AND is_read = FALSE");
    $row = $result->fetch_assoc();
    return $row['count'];
}

// ===== دوال الإحصائيات =====

function getStudentStats($student_id) {
    global $conn;
    $student_id = intval($student_id);
    
    $courses = $conn->query("SELECT COUNT(*) as count FROM course_enrollments WHERE student_id = $student_id AND status = 'active'")->fetch_assoc();
    $submissions = $conn->query("SELECT COUNT(*) as count FROM submissions WHERE student_id = $student_id")->fetch_assoc();
    $graded = $conn->query("SELECT COUNT(*) as count FROM submissions s 
                           JOIN feedback f ON s.id = f.submission_id 
                           WHERE s.student_id = $student_id AND f.is_final = TRUE")->fetch_assoc();
    $avg_grade = $conn->query("SELECT AVG(f.grade) as avg FROM submissions s 
                              JOIN feedback f ON s.id = f.submission_id 
                              WHERE s.student_id = $student_id AND f.is_final = TRUE")->fetch_assoc();
    
    return [
        'courses' => $courses['count'],
        'submissions' => $submissions['count'],
        'graded' => $graded['count'],
        'avg_grade' => $avg_grade['avg'] ? round($avg_grade['avg'], 2) : 0
    ];
}

function getCourseStats($course_id) {
    global $conn;
    $course_id = intval($course_id);
    
    $students = $conn->query("SELECT COUNT(*) as count FROM course_enrollments WHERE course_id = $course_id AND status = 'active'")->fetch_assoc();
    $projects = $conn->query("SELECT COUNT(*) as count FROM projects WHERE course_id = $course_id AND status != 'draft'")->fetch_assoc();
    $submissions = $conn->query("SELECT COUNT(*) as count FROM submissions s 
                                JOIN projects p ON s.project_id = p.id 
                                WHERE p.course_id = $course_id")->fetch_assoc();
    
    return [
        'students' => $students['count'],
        'projects' => $projects['count'],
        'submissions' => $submissions['count']
    ];
}

function getProjectStats($project_id) {
    global $conn;
    $project_id = intval($project_id);
    
    $submissions = $conn->query("SELECT COUNT(*) as count FROM submissions WHERE project_id = $project_id")->fetch_assoc();
    $graded = $conn->query("SELECT COUNT(*) as count FROM submissions s 
                           JOIN feedback f ON s.id = f.submission_id 
                           WHERE s.project_id = $project_id AND f.is_final = TRUE")->fetch_assoc();
    $avg_grade = $conn->query("SELECT AVG(f.grade) as avg FROM submissions s 
                              JOIN feedback f ON s.id = f.submission_id 
                              WHERE s.project_id = $project_id AND f.is_final = TRUE")->fetch_assoc();
    
    return [
        'submissions' => $submissions['count'],
        'graded' => $graded['count'],
        'avg_grade' => $avg_grade['avg'] ? round($avg_grade['avg'], 2) : 0
    ];
}

// ===== دوال إضافية مهمة =====

function removeStudentFromCourse($course_id, $student_id) {
    global $conn;
    
    $course_id = intval($course_id);
    $student_id = intval($student_id);
    
    $query = "UPDATE course_enrollments SET status = 'dropped' WHERE course_id = $course_id AND student_id = $student_id";
    
    if ($conn->query($query)) {
        logActivity('REMOVE_STUDENT', "إزالة طالب من مقرر", 'course_enrollments');
        return true;
    }
    return false;
}

function getStudentGrades($student_id) {
    global $conn;
    $student_id = intval($student_id);
    
    $result = $conn->query("SELECT p.title, p.due_date, f.grade, f.max_grade, f.comments, s.submission_date, s.is_late
                           FROM submissions s
                           JOIN projects p ON s.project_id = p.id
                           LEFT JOIN feedback f ON s.id = f.submission_id
                           WHERE s.student_id = $student_id
                           ORDER BY p.due_date DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getProjectByIdFull($id) {
    global $conn;
    $id = intval($id);
    // أيضاً نُعيد teacher_id هنا
    $result = $conn->query("SELECT p.*, u.full_name as creator_name, c.name as course_name, c.id as course_id, c.teacher_id
                           FROM projects p 
                           LEFT JOIN users u ON p.created_by = u.id 
                           LEFT JOIN courses c ON p.course_id = c.id
                           WHERE p.id = $id");
    return $result->fetch_assoc();
}

function downloadFile($file_path) {
    if (file_exists($file_path)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        flush();
        readfile($file_path);
        exit;
    }
    return false;
}

function getAllUsers($role = null) {
    global $conn;
    
    if ($role) {
        $role = $conn->real_escape_string($role);
        $result = $conn->query("SELECT * FROM users WHERE role = '$role' AND is_active = TRUE ORDER BY full_name");
    } else {
        $result = $conn->query("SELECT * FROM users WHERE is_active = TRUE ORDER BY full_name");
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function searchUsers($search_term) {
    global $conn;
    $search_term = $conn->real_escape_string('%' . $search_term . '%');
    
    $result = $conn->query("SELECT * FROM users WHERE (full_name LIKE '$search_term' OR email LIKE '$search_term' OR username LIKE '$search_term') AND is_active = TRUE");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function updateCourseStatus($course_id, $status) {
    global $conn;
    
    $course_id = intval($course_id);
    $status = $conn->real_escape_string($status);
    
    $query = "UPDATE courses SET status = '$status' WHERE id = $course_id";
    
    if ($conn->query($query)) {
        logActivity('UPDATE_COURSE_STATUS', "تحديث حالة المقرر إلى $status", 'courses', $course_id);
        return true;
    }
    return false;
}

function getSubmissionWithFeedback($submission_id) {
    global $conn;
    $submission_id = intval($submission_id);
    
    $result = $conn->query("SELECT s.*, u.full_name as student_name, p.title as project_title, 
                           f.grade, f.max_grade, f.comments, f.is_final, t.full_name as teacher_name
                           FROM submissions s 
                           JOIN users u ON s.student_id = u.id 
                           JOIN projects p ON s.project_id = p.id 
                           LEFT JOIN feedback f ON s.id = f.submission_id
                           LEFT JOIN users t ON f.teacher_id = t.id
                           WHERE s.id = $submission_id");
    return $result->fetch_assoc();
}

function getStudentSubmissions($student_id) {
    global $conn;
    $student_id = intval($student_id);
    
    $result = $conn->query("SELECT s.*, p.title as project_title, p.due_date, c.name as course_name, f.grade, f.is_final
                           FROM submissions s
                           JOIN projects p ON s.project_id = p.id
                           JOIN courses c ON p.course_id = c.id
                           LEFT JOIN feedback f ON s.id = f.submission_id
                           WHERE s.student_id = $student_id
                           ORDER BY s.submission_date DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>
