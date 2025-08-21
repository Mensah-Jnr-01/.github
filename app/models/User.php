<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function emailExists($email) {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ? true : false;
    }

    public function usernameExists($username) {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() ? true : false;
    }

    public function register($username, $email, $password) {
        if ($this->emailExists($email) || $this->usernameExists($username)) {
            return false;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $hashed]);
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateProfile($id, $bio, $profile_pic = null) {
        if ($profile_pic) {
            $stmt = $this->pdo->prepare("UPDATE users SET bio = ?, profile_pic = ? WHERE id = ?");
            return $stmt->execute([$bio, $profile_pic, $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET bio = ? WHERE id = ?");
            return $stmt->execute([$bio, $id]);
        }
    }
    public function deleteAccount($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateProfileFull($id, $username, $email, $bio, $profile_pic = null, $password_hash = null) {
        $sql = "UPDATE users SET username = ?, email = ?, bio = ?";
        $params = [$username, $email, $bio];

        if ($profile_pic) {
            $sql .= ", profile_pic = ?";
            $params[] = $profile_pic;
        }

        if ($password_hash) {
            $sql .= ", password = ?";
            $params[] = $password_hash;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


}
