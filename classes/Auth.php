<?php
/**
 * Authentication Class
 * Handles user authentication and session management
 */

class Auth {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        $sql = "SELECT * FROM users WHERE username = :username AND is_active = 1";
        $user = $this->db->fetchOne($sql, ['username' => $username]);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['last_activity'] = time();
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Logout user
     */
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            // Check session timeout
            if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
                $this->logout();
                return false;
            }
            $_SESSION['last_activity'] = time();
            return true;
        }
        return false;
    }
    
    /**
     * Get current user ID
     */
    public function getUserId() {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }
    
    /**
     * Get current user data
     */
    public function getUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'full_name' => $_SESSION['full_name'],
                'role' => $_SESSION['role'],
                'email' => $_SESSION['email']
            ];
        }
        return null;
    }
    
    /**
     * Check if user has specific role
     */
    public function hasRole($role) {
        if ($this->isLoggedIn()) {
            if (is_array($role)) {
                return in_array($_SESSION['role'], $role);
            }
            return $_SESSION['role'] === $role;
        }
        return false;
    }
    
    /**
     * Require login - redirect if not logged in
     */
    public function requireLogin($redirect = 'login.php') {
        if (!$this->isLoggedIn()) {
            header("Location: " . $redirect);
            exit();
        }
    }
    
    /**
     * Require specific role
     */
    public function requireRole($role, $redirect = 'index.php') {
        if (!$this->hasRole($role)) {
            header("Location: " . $redirect);
            exit();
        }
    }
    
    /**
     * Register new user
     */
    public function register($data) {
        // Check if username exists
        $check = $this->db->fetchOne(
            "SELECT id FROM users WHERE username = :username OR email = :email",
            ['username' => $data['username'], 'email' => $data['email']]
        );
        
        if ($check) {
            return false;
        }
        
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Insert user
        return $this->db->insert('users', $data);
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $oldPassword, $newPassword) {
        $user = $this->db->fetchOne("SELECT password FROM users WHERE id = :id", ['id' => $userId]);
        
        if ($user && password_verify($oldPassword, $user['password'])) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            return $this->db->update(
                'users',
                ['password' => $hashedPassword],
                'id = :id',
                ['id' => $userId]
            );
        }
        
        return false;
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $data) {
        // Remove password if present
        unset($data['password']);
        
        return $this->db->update('users', $data, 'id = :id', ['id' => $userId]);
    }
}
?>
