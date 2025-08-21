<?php require_once __DIR__ . '/../partials/header.php'; ?>

<style>
    .inbox-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .inbox-title {
        text-align: center;
        font-size: 2.2rem;
        font-weight: bold;
        margin-bottom: 20px;
        background: linear-gradient(to right, darkblue, red, gold, yellow);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .find-friends {
        text-align: center;
        margin-bottom: 25px;
    }

    .find-friends a {
        text-decoration: none;
        font-weight: bold;
        font-size: 18px;
        color: darkblue;
        border: 2px solid darkblue;
        padding: 8px 15px;
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .find-friends a:hover {
        background-color: darkblue;
        color: white;
    }

    .friend-list {
        list-style: none;
        padding: 0;
    }

    .friend-item {
        display: flex;
        align-items: center;
        background: #fff;
        border: 2px solid transparent;
        border-image: linear-gradient(to right, darkblue, red, gold, yellow) 1;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease;
    }

    .friend-item:hover {
        transform: scale(1.02);
        background-color: #f7f7f7;
    }

    .friend-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
        border: 2px solid gold;
    }

    .friend-info {
        flex-grow: 1;
    }

    .friend-info a {
        text-decoration: none;
        color: #333;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .view-profile {
        font-size: 0.9rem;
        color: gray;
        text-decoration: none;
    }

    .view-profile:hover {
        text-decoration: underline;
    }
</style>

<div class="inbox-container">
    <h2 class="inbox-title">📨 Your Messages</h2>

    <div class="find-friends">
        <a href="<?= BASE_URL ?>/friend/browse">➕ Find Friends</a>
    </div>

    <?php if (empty($friends)): ?>
        <p style="text-align: center;">You have no friends to chat with yet. Go add some!</p>
    <?php else: ?>
        <ul class="friend-list">
            <?php foreach ($friends as $friend): ?>
                <li class="friend-item">
                    <?php
                        $pic = !empty($friend['profile_pic']) 
                            ? 'public/' . htmlspecialchars($friend['profile_pic']) 
                            : 'public/uploads/profile/default.png';
                    ?>
                    <img src="<?= BASE_URL ?>/<?= $pic ?>" class="friend-avatar" alt="Profile">


                    <div class="friend-info">
                        <a href="<?= BASE_URL ?>/message/chat/<?= $friend['id'] ?>">
                            <?= htmlspecialchars($friend['username']) ?>
                        </a>
                        <br>
                        <a class="view-profile" href="<?= BASE_URL ?>/profile/publicProfile/<?= $friend['id'] ?>">View Profile</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
