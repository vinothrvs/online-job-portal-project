<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ini_set('display_errors', 0);
error_reporting(E_ALL);

class Action {
    private $db;

    public function __construct() {
        ob_start();
        include 'db_connect.php';
        $this->db = $conn;
    }

    public function __destruct() {
        $this->db->close();
        ob_end_flush();
    }

    private function validate_csrf($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function login() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $username = trim($this->db->real_escape_string($username));
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password']) && in_array($user['type'], [1, 2])) {
                foreach ($user as $key => $value) {
                    if ($key != 'password' && !is_numeric($key)) {
                        $_SESSION['login_' . $key] = $value;
                    }
                }
                session_regenerate_id(true);
                error_log("Admin login successful: username=$username");
                return json_encode(['status' => 1, 'msg' => 'Login successful']);
            }
        }
        error_log("Admin login failed: username=$username");
        return json_encode(['status' => 0, 'msg' => 'Invalid username or password']);
    }

    public function login2() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $email = trim($this->db->real_escape_string($email));
        $stmt = $this->db->prepare("SELECT * FROM jobseeker WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                foreach ($user as $key => $value) {
                    if ($key != 'password' && !is_numeric($key)) {
                        $_SESSION['login_' . $key] = $value;
                    }
                }
                $_SESSION['login_type'] = 3;
                session_regenerate_id(true);
                error_log("Jobseeker login successful: email=$email");
                return json_encode(['status' => 1, 'msg' => 'Login successful']);
            }
        }
        error_log("Jobseeker login failed: email=$email");
        return json_encode(['status' => 0, 'msg' => 'Invalid email or password']);
    }

    public function logout() {
        session_destroy();
        session_start();
        session_regenerate_id(true);
        return json_encode(['status' => 1, 'msg' => 'Logout successful']);
    }

    public function logout2() {
        session_destroy();
        session_start();
        session_regenerate_id(true);
        return json_encode(['status' => 1, 'msg' => 'Logout successful']);
    }

    public function save_user() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $data = '';
        $name = trim($this->db->real_escape_string($name));
        $username = trim($this->db->real_escape_string($username));
        $type = intval($type);
        if (!empty($password)) {
            $password = password_hash($password, PASSWORD_BCRYPT);
            $data .= "password = '$password', ";
        }
        $data .= "name = '$name', username = '$username', type = '$type'";
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return json_encode(['status' => 2, 'msg' => 'Username already exists']);
        }
        if (empty($id)) {
            $stmt = $this->db->prepare("INSERT INTO users SET $data");
        } else {
            $stmt = $this->db->prepare("UPDATE users SET $data WHERE id = ?");
            $stmt->bind_param("i", $id);
        }
        $save = $stmt->execute();
        return json_encode($save ? ['status' => 1, 'msg' => 'User saved'] : ['status' => 0, 'msg' => 'Failed to save user']);
    }

    public function delete_user() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $delete = $stmt->execute();
        return json_encode($delete ? ['status' => 1, 'msg' => 'User deleted'] : ['status' => 0, 'msg' => 'Failed to delete user']);
    }

    public function signup() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $name = trim($this->db->real_escape_string($name));
        $lastname = trim($this->db->real_escape_string($lastname));
        $email = trim($this->db->real_escape_string($email));
        $contact = trim($this->db->real_escape_string($contact));
        $password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("SELECT * FROM jobseeker WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return json_encode(['status' => 2, 'msg' => 'Email already exists']);
        }
        $stmt = $this->db->prepare("INSERT INTO jobseeker (name, lastname, email, password, contact) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $lastname, $email, $password, $contact);
        $save = $stmt->execute();
        return json_encode($save ? ['status' => 1, 'msg' => 'Registration successful'] : ['status' => 0, 'msg' => 'Failed to register']);
    }

    public function save_settings() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $data = '';
        foreach ($_POST as $key => $value) {
            if ($key != 'id' && $key != 'csrf_token') {
                $value = $this->db->real_escape_string($value);
                $data .= "$key = '$value', ";
            }
        }
        $data = rtrim($data, ', ');
        if (empty($id)) {
            $stmt = $this->db->prepare("INSERT INTO system_settings SET $data");
        } else {
            $stmt = $this->db->prepare("UPDATE system_settings SET $data WHERE id = ?");
            $stmt->bind_param("i", $id);
        }
        $save = $stmt->execute();
        if ($save) {
            foreach ($_POST as $key => $value) {
                if ($key != 'id' && $key != 'csrf_token') {
                    $_SESSION['setting_' . $key] = $value;
                }
            }
        }
        return json_encode($save ? ['status' => 1, 'msg' => 'Settings saved'] : ['status' => 0, 'msg' => 'Failed to save settings']);
    }

    public function save_vacancy() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $position = $this->db->real_escape_string($position);
        $availability = intval($availability);
        $description = $this->db->real_escape_string(htmlentities($description));
        $status = isset($status) ? intval($status) : 1;
        if (empty($id)) {
            $stmt = $this->db->prepare("INSERT INTO vacancy (position, availability, description, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sisi", $position, $availability, $description, $status);
        } else {
            $stmt = $this->db->prepare("UPDATE vacancy SET position = ?, availability = ?, description = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sisii", $position, $availability, $description, $status, $id);
        }
        $save = $stmt->execute();
        return json_encode($save ? ['status' => 1, 'msg' => 'Vacancy saved'] : ['status' => 0, 'msg' => 'Failed to save vacancy']);
    }

    public function delete_vacancy() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        $stmt = $this->db->prepare("DELETE FROM vacancy WHERE id = ?");
        $stmt->bind_param("i", $id);
        $delete = $stmt->execute();
        return json_encode($delete ? ['status' => 1, 'msg' => 'Vacancy deleted'] : ['status' => 0, 'msg' => 'Failed to delete vacancy']);
    }

    public function save_application() {
        extract($_POST);
        if (!$this->validate_csrf($csrf_token)) {
            return json_encode(['status' => 0, 'msg' => 'Invalid CSRF token']);
        }
        if (!isset($_SESSION['login_id']) || $_SESSION['login_type'] != 3) {
            return json_encode(['status' => 0, 'msg' => 'Unauthorized access']);
        }
        $position_id = intval($position_id);
        $firstname = trim($this->db->real_escape_string($firstname));
        $lastname = trim($this->db->real_escape_string($lastname));
        $middlename = trim($this->db->real_escape_string($middlename ?? ''));
        $address = trim($this->db->real_escape_string($address));
        $contact = trim($this->db->real_escape_string($contact));
        $email = trim($this->db->real_escape_string($email));
        $gender = trim($this->db->real_escape_string($gender));
        $cover_letter = trim($this->db->real_escape_string($cover_letter));
        $user_id = intval($_SESSION['login_id']);
        $resume_path = '';

        if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
            $upload_dir = '../assets/resume/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $ext = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
            if (strtolower($ext) !== 'pdf') {
                return json_encode(['status' => 0, 'msg' => 'Only PDF files are allowed']);
            }
            $resume_filename = 'resume_' . $user_id . '_' . time() . '.' . $ext;
            $resume_path = $upload_dir . $resume_filename;
            if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path)) {
                error_log("Failed to upload resume for user_id=$user_id");
                return json_encode(['status' => 0, 'msg' => 'Failed to upload resume']);
            }
            $resume_path = 'assets/resume/' . $resume_filename;
        }

        $stmt = $this->db->prepare("INSERT INTO application (position_id, user_id, firstname, lastname, middlename, address, contact, email, gender, cover_letter, resume_path, status, date_created) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())");
        $stmt->bind_param("iisssssssss", $position_id, $user_id, $firstname, $lastname, $middlename, $address, $contact, $email, $gender, $cover_letter, $resume_path);
        $save = $stmt->execute();
        if ($save) {
            error_log("Application saved: user_id=$user_id, position_id=$position_id");
            return json_encode(['status' => 1, 'msg' => 'Application submitted successfully']);
        } else {
            error_log("Failed to save application: user_id=$user_id, position_id=$position_id");
            return json_encode(['status' => 0, 'msg' => 'Failed to submit application']);
        }
    }
}
?>