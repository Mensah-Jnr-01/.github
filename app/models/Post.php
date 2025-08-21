<?php

class Post {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($user_id, $content, $image = null, $original_post_id = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO posts (user_id, content, image, original_post_id) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$user_id, $content, $image, $original_post_id]);
    }

    public function getAllWithExtras() {
        $stmt = $this->pdo->query("
            SELECT posts.*, users.username, users.profile_pic 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            ORDER BY posts.created_at DESC
        ");
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post_id = $post['id'];

            // Likes
            $likeStmt = $this->pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
            $likeStmt->execute([$post_id]);
            $post['like_count'] = $likeStmt->fetchColumn();

            // Comments
            $commentStmt = $this->pdo->prepare("
                SELECT comments.*, users.username FROM comments
                JOIN users ON comments.user_id = users.id
                WHERE post_id = ?
                ORDER BY comments.created_at ASC
            ");
            $commentStmt->execute([$post_id]);
            $post['comments'] = $commentStmt->fetchAll(PDO::FETCH_ASSOC);

            // Liked by user
            $post['liked_by_user'] = false;
            if (isset($_SESSION['user_id'])) {
                $check = $this->pdo->prepare("SELECT 1 FROM likes WHERE user_id = ? AND post_id = ?");
                $check->execute([$_SESSION['user_id'], $post_id]);
                $post['liked_by_user'] = $check->fetchColumn() ? true : false;
            }

            // Shared from another post
            if (!empty($post['original_post_id'])) {
                $orig = $this->pdo->prepare("
                    SELECT posts.id, users.username AS original_username 
                    FROM posts 
                    JOIN users ON posts.user_id = users.id
                    WHERE posts.id = ?
                ");
                $orig->execute([$post['original_post_id']]);
                $post['shared_from'] = $orig->fetch(PDO::FETCH_ASSOC);
            } else {
                $post['shared_from'] = null;
            }
        }

        return $posts;
    }

    public function addLike($user_id, $post_id) {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO likes (user_id, post_id) VALUES (?, ?)");
        return $stmt->execute([$user_id, $post_id]);
    }

    public function removeLike($user_id, $post_id) {
        $stmt = $this->pdo->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
        return $stmt->execute([$user_id, $post_id]);
    }

    public function hasLiked($user_id, $post_id) {
        $stmt = $this->pdo->prepare("SELECT 1 FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $post_id]);
        return $stmt->fetchColumn() ? true : false;
    }

    public function addComment($user_id, $post_id, $content) {
        $stmt = $this->pdo->prepare("INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $post_id, $content]);
    }

    public function share($user_id, $original_post_id) {
        $stmt = $this->pdo->prepare("SELECT content, image FROM posts WHERE id = ?");
        $stmt->execute([$original_post_id]);
        $original = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$original) return false;

        $content = $original['content'];
        $image = $original['image'];

        $insert = $this->pdo->prepare("
            INSERT INTO posts (user_id, content, image, original_post_id)
            VALUES (?, ?, ?, ?)
        ");
        return $insert->execute([$user_id, $content, $image, $original_post_id]);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $content) {
        $stmt = $this->pdo->prepare("UPDATE posts SET content = ? WHERE id = ?");
        return $stmt->execute([$content, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }

}
