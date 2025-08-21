<?php

class FriendController extends Controller {
    private $friendModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $this->friendModel = $this->model('Friend');
    }

    // ➕ Browse all users except the current one
    public function browse() {
        $userId = $_SESSION['user_id'];
        $users = $this->friendModel->getAllUsersExcept($userId);

        foreach ($users as &$user) {
            $status = $this->friendModel->getFriendRequestStatus($userId, $user['id']);
            $user['friend_status'] = $status ?: 'none';
        }

        $this->view('friend/browse', ['users' => $users]);
    }

    // 📤 Send a friend request (POST)
    public function sendRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $senderId = $_SESSION['user_id'];
            $receiverId = (int) $_POST['receiver_id'];

            if ($senderId && $receiverId && $senderId !== $receiverId) {
                $this->friendModel->sendRequest($senderId, $receiverId);
            }

            header('Location: ' . BASE_URL . '/friend/browse');
            exit;
        }
    }

    // 📥 Show all incoming friend requests
    public function requests() {
        $userId = $_SESSION['user_id'];
        $requests = $this->friendModel->getRequestsFor($userId);
        $this->view('friend/requests', ['requests' => $requests]);
    }

    // ✅ Accept or ❌ Decline a friend request
    public function respond() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $requestId = (int) $_POST['request_id'];
            $action = $_POST['action']; // 'accepted' or 'declined'

            if (in_array($action, ['accepted', 'declined'])) {
                $this->friendModel->respondToRequest($requestId, $action);
            }

            header('Location: ' . BASE_URL . '/friend/requests');
            exit;
        }
    }
}
