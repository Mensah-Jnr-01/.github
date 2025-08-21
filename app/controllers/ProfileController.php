<?php

class ProfileController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    // 👤 View your own profile
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $this->view('profile/index', ['user' => $user]);
    }

    // 📝 Update profile
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $bio = trim($_POST['bio']);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            $profile_pic = null;
            if (!empty($_FILES['profile_pic']['name'])) {
                $target_dir = 'uploads/profile/';
                $filename = basename($_FILES['profile_pic']['name']);
                $target_file = $target_dir . time() . '_' . $filename;

                if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'public/' . $target_file)) {
                    $profile_pic = $target_file;
                }
            }

            if (!empty($password) && $password === $confirm) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
            } else {
                $password_hash = null;
            }

            $this->userModel->updateProfileFull($id, $username, $email, $bio, $profile_pic, $password_hash);
            header('Location: ' . BASE_URL . '/profile/index');
            exit;
        }
    }

    // ❌ Delete account
    public function delete() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $this->userModel->deleteAccount($_SESSION['user_id']);
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }

    // 🔍 View another user's public profile
    public function publicProfile($userId) {
        $user = $this->userModel->getById($userId);
        if (!$user) {
            die("User not found.");
        }

        $this->view('profile/view', ['user' => $user]);
    }
}
