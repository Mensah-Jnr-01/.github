<?php require_once '../app/config/config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, darkblue, red, gold, yellow);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .auth-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            width: 320px;
        }
        .auth-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: darkblue;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(to right, darkblue, gold);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: linear-gradient(to right, red, yellow);
        }
        p {
            text-align: center;
            margin-top: 10px;
        }
        .error {
            color: red;
            font-size: 0.9em;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>📝 Register</h2>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/auth/register">
        <input name="username" placeholder="👤 Username" required>
        <input name="email" type="email" placeholder="📧 Email" required>
        <input name="password" type="password" placeholder="🔒 Password" required>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="<?= BASE_URL ?>/auth/login">Login</a></p>
</div>

</body>
</html>
