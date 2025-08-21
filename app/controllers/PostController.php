<?php

class PostController extends Controller {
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
            $content = trim($_POST['content']);
            $imageName = null;

            // ✅ Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = 'public/uploads/' . $imageName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    // File uploaded successfully
                } else {
                    $imageName = null; // Prevent saving broken link
                }
            }

            $this->postModel->create($user_id, $content, $imageName);

            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }
    }

    public function share() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user_id'];
            $original_post_id = $_POST['post_id'];
            $this->postModel->share($user_id, $original_post_id);
            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }
    }

    // Edit Post
    public function edit($id) {
        $post = $this->postModel->getById($id);

        // Only post owner can edit
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            die('Unauthorized');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = trim($_POST['content']);
            $this->postModel->update($id, $content);
            header('Location: ' . BASE_URL . '/home/index');
            exit;
        }

        $this->view('post/edit', ['post' => $post]);
    }

    // Delete Post
    public function delete($id) {
        $post = $this->postModel->getById($id);

        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            die('Unauthorized');
        }

        $this->postModel->delete($id);
        header('Location: ' . BASE_URL . '/home/index');
        exit;
    }

}
