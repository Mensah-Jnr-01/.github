<?php

class LikeController extends Controller {
    private $postModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $this->postModel = $this->model('Post');
    }

    public function toggle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $post_id = $_POST['post_id'];

            // Check if user already liked the post
            $liked = $this->postModel->hasLiked($user_id, $post_id);

            if ($liked) {
                $this->postModel->removeLike($user_id, $post_id);
            } else {
                $this->postModel->addLike($user_id, $post_id);
            }

            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }
    }
}
