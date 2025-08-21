<?php require_once __DIR__ . '/../partials/header.php'; ?>

<h2>Edit Post</h2>

<form method="POST" action="<?= BASE_URL ?>/post/edit/<?= $post['id'] ?>">
    <textarea name="content" rows="5" cols="60"><?= htmlspecialchars($post['content']) ?></textarea><br>
    <button type="submit">Update Post</button>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
