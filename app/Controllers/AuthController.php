<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function register()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/');
        }
        $this->view('auth/register');
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Backend Validation
        if (empty($name) || empty($email) || empty($password)) {
            // In a real app, flash errors to session
            $this->view('auth/register', ['error' => 'All fields are required']);
            return;
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Email already exists']);
            return;
        }

        if ($userModel->create($name, $email, $password)) {
            $this->redirect('/login');
        } else {
            $this->view('auth/register', ['error' => 'Registration failed']);
        }
    }

    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/');
        }
        $this->view('auth/login');
    }

    public function authenticate()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $this->redirect('/');
        } else {
            $this->view('auth/login', ['error' => 'Invalid credentials']);
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }
}
