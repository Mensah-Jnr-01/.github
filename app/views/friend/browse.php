<?php require_once __DIR__ . '/../partials/header.php'; ?>

<h2 style="margin-bottom: 20px;">➕ Browse Users</h2>

<?php if (!empty($users)): ?>
    <ul style="list-style: none; padding: 0;">
        <?php foreach ($users as $user): ?>
            <?php
                if ($user['id'] == $_SESSION['user_id']) continue;

                $pic = !empty($user['profile_pic']) 
                    ? 'public/' . htmlspecialchars($user['profile_pic']) 
                    : 'public/uploads/profile/default.png';
            ?>
            <li style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px; background: #f9f9f9; padding: 15px; border-radius: 10px; border: 1px solid #ddd;">
                <img src="<?= BASE_URL . '/' . $pic ?>" width="45" height="45" style="border-radius: 50%; border: 2px solid #ddd;">

                <div style="flex-grow: 1;">
                    <strong>
                        <a href="<?= BASE_URL ?>/profile/view/<?= $user['id'] ?>" style="text-decoration: none; color: #333;">
                            <?= htmlspecialchars($user['username']) ?>
                        </a>
                    </strong><br>
                    <span style="font-size: 12px;">ID: <?= $user['id'] ?></span>
                </div>

                <?php if ($user['friend_status'] === 'pending'): ?>
                    <button disabled style="padding: 6px 14px; background: #ffc107; color: #333; border: none; border-radius: 20px;">⏳ Pending</button>

                <?php elseif ($user['friend_status'] === 'accepted'): ?>
                    <button disabled style="padding: 6px 14px; background: #28a745; color: white; border: none; border-radius: 20px;">✅ Friends</button>

                <?php else: ?>
                    <form action="<?= BASE_URL ?>/friend/sendRequest" method="POST" style="margin: 0;">
                        <input type="hidden" name="receiver_id" value="<?= $user['id'] ?>">
                        <button type="submit" style="padding: 6px 14px; background: linear-gradient(to right, darkblue, red, gold); color: white; border: none; border-radius: 20px;">Send ➕</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No other users found.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
