<?php

namespace App\Controllers;

use Core\Controller;

class AuthController extends Controller {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // In a real app, fetch from database:
            // $user = $db->query("SELECT * FROM users WHERE username = ?", [$username])->fetch();
            
            // Mock check (password_hash used for 'admin123')
            $mock_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            
            if ($username === 'admin' && password_verify($password, $mock_hash)) {
                session_start();
                $_SESSION['user_id'] = 1;
                $_SESSION['username'] = 'admin';
                header('Location: /POS-system/dashboard');
                exit;
            } else {
                $error = "Invalid credentials";
            }
        }
        
        // Render login view (omitted for brevity, but follows the same pattern)
        echo "Login Page (POST to this route with username/password)";
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /POS-system/login');
        exit;
    }
}
