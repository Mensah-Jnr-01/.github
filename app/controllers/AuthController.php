<?php

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if ($username !== '' && $email !== '' && $password !== '') {
                if ($this->userModel->emailExists($email)) {
                    $error = "⚠️ Email already registered. Try another.";
                } elseif ($this->userModel->usernameExists($username)) {
                    $error = "⚠️ Username already taken.";
                } elseif ($this->userModel->register($username, $email, $password)) {
                    header('Location: ' . BASE_URL . '/auth/login');
                    exit;
                } else {
                    $error = "⚠️ Registration failed. Try again.";
                }
            } else {
                $error = "⚠️ Please fill in all fields.";
            }

            // Return to view with error
            $this->view('auth/register', ['error' => $error]);

        } else {
            $this->view('auth/register');
        }
}


    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (empty($email) || empty($password)) {
                $this->view('auth/login', ['error' => '⚠️ Please enter both email and password.']);
                return;
            }

            $user = $this->userModel->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location: ' . BASE_URL . '/home/index');
                exit;
            } else {
                $this->view('auth/login', ['error' => '⚠️ Invalid email or password.']);
                return;
            }

        } else {
            $this->view('auth/login');
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}
