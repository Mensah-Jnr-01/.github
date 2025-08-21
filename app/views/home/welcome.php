<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | SocialNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: linear-gradient(to bottom right, darkblue, red, gold, yellow);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .splash-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.08);
            padding: 50px 30px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(15px);
            max-width: 400px;
            width: 90%;
        }

        .splash-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }

        .splash-logo:hover {
            transform: scale(1.05);
        }

        h1 {
            font-size: 2.3rem;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .splash-btn {
            background-color: white;
            color: darkblue;
            border: none;
            padding: 12px 28px;
            font-size: 1rem;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .splash-btn:hover {
            background-color: gold;
            color: darkred;
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }

            p {
                font-size: 1rem;
            }

            .splash-btn {
                padding: 10px 24px;
            }
        }
    </style>
</head>
<body>

<div class="splash-container">
    <img src="<?= BASE_URL ?>/assets/logo.png" alt="Logo" class="splash-logo">
    <h1>Welcome your SocialNetwork</h1>
    <p>Connect, chat, and share your world with the people you care about.</p>
    <a href="<?= BASE_URL ?>/auth/login">
        <button class="splash-btn">Get Started</button>
    </a>
</div>

</body>
</html>
