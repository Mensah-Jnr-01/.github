<?php

class Message {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function send($sender_id, $receiver_id, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        return $stmt->execute([$sender_id, $receiver_id, $message]);
    }

    public function getConversation($user1, $user2) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM messages
            WHERE (sender_id = ? AND receiver_id = ?)
               OR (sender_id = ? AND receiver_id = ?)
            ORDER BY created_at ASC
        ");
        $stmt->execute([$user1, $user2, $user2, $user1]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInbox($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT u.id AS user_id, u.username
            FROM users u
            WHERE u.id IN (
                SELECT DISTINCT receiver_id FROM messages WHERE sender_id = ?
                UNION
                SELECT DISTINCT sender_id FROM messages WHERE receiver_id = ?
            )
        ");
        $stmt->execute([$user_id, $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsDelivered($receiver_id, $sender_id) {
        $stmt = $this->pdo->prepare("
            UPDATE messages
            SET delivered = 1
            WHERE receiver_id = ? AND sender_id = ? AND delivered = 0
        ");
        $stmt->execute([$receiver_id, $sender_id]);
    }

    public function markAsSeen($receiver_id, $sender_id) {
        $stmt = $this->pdo->prepare("
            UPDATE messages
            SET seen = 1
            WHERE receiver_id = ? AND sender_id = ? AND seen = 0
        ");
        $stmt->execute([$receiver_id, $sender_id]);
    }
}
