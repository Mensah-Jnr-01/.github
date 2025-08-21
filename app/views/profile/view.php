<?php require_once __DIR__ . '/../partials/header.php'; ?>

<h2><?= htmlspecialchars($user['username']) ?>'s Profile</h2>

<p>Email: <?= htmlspecialchars($user['email']) ?></p>

<p>
    Profile Picture:<br>
    <?php if (!empty($user['profile_pic'])): ?>
        <img src="<?= BASE_URL ?>/uploads/<?= $user['profile_pic'] ?>" width="100">
    <?php else: ?>
        No profile picture
    <?php endif; ?>
</p>

<p>Bio:<br>
    <?= nl2br(htmlspecialchars($user['bio'])) ?>
</p>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
