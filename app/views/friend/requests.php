<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="requests-container" style="max-width: 700px; margin: 30px auto; padding: 20px;">
    <h2>Friend Requests</h2>

    <?php if (!empty($requests)): ?>
        <ul style="list-style: none; padding: 0;">
            <?php foreach ($requests as $request): ?>
                <li style="margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 15px;">
                    <!-- Profile Picture -->
                    <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($request['profile_pic'] ?? 'uploads/profile/default.png') ?>" width="50" height="50" style="border-radius: 50%;">

                    <!-- Username -->
                    <div style="flex: 1;">
                        <strong><?= htmlspecialchars($request['username'] ?? 'Unknown User') ?></strong><br>
                        <small><?= htmlspecialchars($request['email'] ?? '') ?></small>
                    </div>

                    <!-- Accept / Decline Buttons -->
                    <form action="<?= BASE_URL ?>/friend/respond" method="POST" style="display: flex; gap: 8px;">
                        <input type="hidden" name="request_id" value="<?= htmlspecialchars($request['id']) ?>">
                        <button name="action" value="accepted" style="background: green; color: white; padding: 5px 10px; border: none; border-radius: 5px;">Accept</button>
                        <button name="action" value="declined" style="background: crimson; color: white; padding: 5px 10px; border: none; border-radius: 5px;">Decline</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>You have no pending requests.</p>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
