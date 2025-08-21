<?php

class MessageController extends Controller {
    private $pdo;

    public function __construct() {
        $this->pdo = DB::getConnection();
    }

    // 🔁 Redirect /message to /message/inbox
    public function index() {
        header('Location: ' . BASE_URL . '/message/inbox');
        exit;
    }

    // 📥 Show friends with accepted friend requests
    public function inbox() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $userId = $_SESSION['user_id'];

        $stmt = $this->pdo->prepare("
            SELECT u.* FROM users u
            JOIN friend_requests f ON (
                (f.sender_id = :id AND f.receiver_id = u.id)
                OR (f.receiver_id = :id AND f.sender_id = u.id)
            )
            WHERE f.status = 'accepted'
        ");
        $stmt->execute(['id' => $userId]);
        $friends = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('message/inbox', ['friends' => $friends]);
    }

    // ➕ Browse all users to send request
    public function browse() {
        $userId = $_SESSION['user_id'];

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id != :id");
        $stmt->execute(['id' => $userId]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $req = $this->pdo->prepare("SELECT * FROM friend_requests WHERE sender_id = :id OR receiver_id = :id");
        $req->execute(['id' => $userId]);
        $requests = $req->fetchAll(PDO::FETCH_ASSOC);

        $this->view('message/browse', ['users' => $users, 'requests' => $requests]);
    }

    // 📤 Send friend request
    public function sendRequest() {
        $from = $_SESSION['user_id'];
        $to = $_POST['receiver_id'];

        $check = $this->pdo->prepare("
            SELECT * FROM friend_requests
            WHERE (sender_id = ? AND receiver_id = ?)
               OR (sender_id = ? AND receiver_id = ?)
        ");
        $check->execute([$from, $to, $to, $from]);

        if ($check->fetch()) {
            header('Location: ' . BASE_URL . '/message/browse');
            exit;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO friend_requests (sender_id, receiver_id, status)
            VALUES (?, ?, 'pending')
        ");
        $stmt->execute([$from, $to]);

        header('Location: ' . BASE_URL . '/message/browse');
        exit;
    }

    // ✅ Accept friend request
    public function acceptRequest() {
        $userId = $_SESSION['user_id'];
        $from = $_POST['sender_id'];

        $stmt = $this->pdo->prepare("
            UPDATE friend_requests SET status = 'accepted'
            WHERE sender_id = ? AND receiver_id = ?
        ");
        $stmt->execute([$from, $userId]);

        header('Location: ' . BASE_URL . '/message/inbox');
        exit;
    }

    // ❌ Decline friend request
    public function declineRequest() {
        $userId = $_SESSION['user_id'];
        $from = $_POST['sender_id'];

        $stmt = $this->pdo->prepare("
            DELETE FROM friend_requests
            WHERE sender_id = ? AND receiver_id = ?
        ");
        $stmt->execute([$from, $userId]);

        header('Location: ' . BASE_URL . '/message/inbox');
        exit;
    }

    // 💬 Chat with a friend
    public function chat($friendId) {
        $userId = $_SESSION['user_id'];

        // Check if they're friends
        $check = $this->pdo->prepare("
            SELECT * FROM friend_requests
            WHERE (
                (sender_id = ? AND receiver_id = ?) OR
                (sender_id = ? AND receiver_id = ?)
            ) AND status = 'accepted'
        ");
        $check->execute([$userId, $friendId, $friendId, $userId]);
        if (!$check->fetch()) {
            die("You are not friends.");
        }

        // Get messages
        $stmt = $this->pdo->prepare("
            SELECT m.*, u.username FROM messages m
            JOIN users u ON u.id = m.sender_id
            WHERE (m.sender_id = :me AND m.receiver_id = :other)
               OR (m.sender_id = :other AND m.receiver_id = :me)
            ORDER BY m.created_at ASC
        ");
        $stmt->execute(['me' => $userId, 'other' => $friendId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Friend's info
        $friend = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $friend->execute([$friendId]);
        $friend = $friend->fetch(PDO::FETCH_ASSOC);

        $this->view('message/chat', [
            'messages' => $messages,
            'friend' => $friend,
            'other_user_id' => $friendId
        ]);
    }

    // 📩 Send a new message
    public function send() {
        $from = $_SESSION['user_id'];
        $to = $_POST['receiver_id'];
        $content = trim($_POST['content']);

        if (empty($content)) {
            header('Location: ' . BASE_URL . '/message/chat/' . $to);
            exit;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO messages (sender_id, receiver_id, content, status)
            VALUES (?, ?, ?, 'sent')
        ");
        $stmt->execute([$from, $to, $content]);

        header('Location: ' . BASE_URL . '/message/chat/' . $to);
        exit;
    }
}
