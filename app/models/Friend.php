<?php

class Friend {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllUsersExcept($user_id) {
        $stmt = $this->pdo->prepare("SELECT id, username FROM users WHERE id != ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendRequest($sender_id, $receiver_id) {
        $stmt = $this->pdo->prepare("
            INSERT INTO friend_requests (sender_id, receiver_id) 
            VALUES (?, ?)
        ");
        return $stmt->execute([$sender_id, $receiver_id]);
    }

    public function getRequestsFor($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT friend_requests.id, users.username, sender_id
            FROM friend_requests
            JOIN users ON users.id = friend_requests.sender_id
            WHERE receiver_id = ? AND status = 'pending'
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function respondToRequest($id, $action) {
        $stmt = $this->pdo->prepare("UPDATE friend_requests SET status = ? WHERE id = ?");
        return $stmt->execute([$action, $id]);
    }

    public function areFriends($user1, $user2) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM friend_requests
            WHERE ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?))
            AND status = 'accepted'
        ");
        $stmt->execute([$user1, $user2, $user2, $user1]);
        return $stmt->fetch();
    }
    public function getFriendRequestStatus($user1, $user2) {
        $stmt = $this->pdo->prepare("
            SELECT status FROM friend_requests
            WHERE (sender_id = ? AND receiver_id = ?)
            OR (sender_id = ? AND receiver_id = ?)
            LIMIT 1
        ");
        $stmt->execute([$user1, $user2, $user2, $user1]);
        return $stmt->fetchColumn(); // returns status or false
    }

}
