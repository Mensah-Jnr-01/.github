<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Social Network</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            margin: 0;
            background-color: #fff;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 15px 30px;
            margin-bottom: 30px;
            background: white;
            border: 3px solid transparent;
            border-image: linear-gradient(to right, darkblue, red, gold, yellow) 1;
            border-radius: 25px;
            width: 95%;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo-container img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .logo-container span {
            font-size: 1.5em;
            font-weight: bold;
            color: rgb(195, 211, 199);
        }

        .nav-links {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            position: relative;
            font-weight: bold;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .notification-badge {
            background: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            position: absolute;
            top: -8px;
            right: -10px;
        }

        .post {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }

        .comments {
            margin-top: 10px;
            padding-left: 20px;
        }
    </style>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<nav>
    <!-- 🔵 Logo Area -->
    <div class="logo-container">
        <img src="<?= BASE_URL ?>/assets/logo.png" alt="Logo">
        <span>SocialNet</span>
    </div>

    <!-- 🔗 Navigation Links -->
    <div class="nav-links">
        <a href="<?= BASE_URL ?>/home/index">🏠 Home</a>
        <a href="<?= BASE_URL ?>/message/inbox" id="msg-link">
            📩 Messages <span id="msg-badge" class="notification-badge" style="display:none;">0</span>
        </a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= BASE_URL ?>/friend/browse">➕ Find Friends</a>
            <a href="<?= BASE_URL ?>/friend/requests" id="req-link">
                📥 Requests <span id="req-badge" class="notification-badge" style="display:none;">0</span>
            </a>
            <a href="<?= BASE_URL ?>/profile/index">🤵‍♂️ Profile</a>
            <a href="<?= BASE_URL ?>/auth/logout">🚪 Logout</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/login">🔐 Login</a>
            <a href="<?= BASE_URL ?>/auth/register">📝 Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- 🔔 Notification Polling Script -->
<script>
<?php if (isset($_SESSION['user_id'])): ?>
setInterval(() => {
    fetch("<?= BASE_URL ?>/notification/fetch")
        .then(res => res.json())
        .then(data => {
            const msgBadge = document.getElementById("msg-badge");
            msgBadge.innerText = data.unread_messages || '';
            msgBadge.style.display = data.unread_messages > 0 ? "inline-block" : "none";

            const reqBadge = document.getElementById("req-badge");
            reqBadge.innerText = data.pending_requests || '';
            reqBadge.style.display = data.pending_requests > 0 ? "inline-block" : "none";
        });
}, 5000);
<?php endif; ?>
</script>
