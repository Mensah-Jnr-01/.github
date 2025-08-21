<?php

class HomeController extends Controller {
    private $postModel;

    public function __construct() {
        // Only load Post model if user is logged in
        if (isset($_SESSION['user_id'])) {
            $this->postModel = $this->model('Post');
        }
    }

    // 📥 Default page: Show welcome if not logged in, else show home
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->view('home/welcome');
            return;
        }

        $data = [];
        $data['username'] = $_SESSION['username'];
        $data['posts'] = $this->postModel->getAllWithExtras();

        $this->view('home/index', $data);
    }

    // 🚪 Show welcome screen only if not logged in
    public function welcome() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }

        $this->view('home/welcome');
    }
}
