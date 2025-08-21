<?php

class CommentController extends Controller {
    private $postModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $this->postModel = $this->model('Post');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $post_id = $_POST['post_id'];
            $content = trim($_POST['content']);

            if (!empty($content)) {
                $this->postModel->addComment($user_id, $post_id, $content);
            }

            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }
    }
}
