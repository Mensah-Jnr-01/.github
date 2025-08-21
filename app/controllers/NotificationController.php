<?php

class NotificationController extends Controller {
    private $pdo;

    public function __construct() {
        $this->pdo = DB::getConnection();
    }

    public function fetch() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['error' => 'Not logged in']);
            return;
        }

        $userId = $_SESSION['user_id'];

        // 📨 Count unread messages
        $stmt1 = $this->pdo->prepare("
            SELECT COUNT(*) FROM messages 
            WHERE receiver_id = ? AND status = 'sent'
        ");
        $stmt1->execute([$userId]);
        $unreadMessages = $stmt1->fetchColumn();

        // 🙋 Count pending friend requests
        $stmt2 = $this->pdo->prepare("
            SELECT COUNT(*) FROM friend_requests 
            WHERE receiver_id = ? AND status = 'pending'
        ");
        $stmt2->execute([$userId]);
        $pendingRequests = $stmt2->fetchColumn();

        // Return as JSON
        echo json_encode([
            'messages' => $unreadMessages,
            'friend_requests' => $pendingRequests
        ]);
    }
}
