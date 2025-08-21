<?php require_once __DIR__ . '/../partials/header.php'; ?>

<h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>

<!-- ✅ Post creation form -->
<form action="<?= BASE_URL ?>/post/create" method="POST" enctype="multipart/form-data">
    <textarea name="content" placeholder="What's on your mind?" required></textarea><br>
    <input type="file" name="image"><br>
    <button type="submit">Post</button>
</form>

<hr>

<!-- ✅ All posts -->
<?php if (!empty($posts)): ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <!-- 👤 Username (clickable) -->
            <p>
                <strong>
                    <a href="<?= BASE_URL ?>/profile/view/<?= $post['user_id'] ?>">
                        <?= htmlspecialchars($post['username']) ?>
                    </a>
                </strong>
            </p>

            <!-- 🖼️ Post image -->
            <?php if (!empty($post['image'])): ?>
                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" width="300"><br>
            <?php endif; ?>

            <!-- 📝 Post content -->
            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

            <!-- 🔁 Shared from -->
            <?php if (!empty($post['shared_from'])): ?>
                <small>🔁 Shared from 
                    <a href="<?= BASE_URL ?>/profile/view/<?= $post['shared_from']['original_user_id'] ?>">
                        <?= htmlspecialchars($post['shared_from']['original_username']) ?>
                    </a>
                </small><br>
            <?php endif; ?>

            <!-- ❤️ Like/Unlike -->
            <form action="<?= BASE_URL ?>/like/toggle" method="POST" style="display:inline;">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <button type="submit"><?= $post['liked_by_user'] ? '💔 Unlike' : '❤️ Like' ?></button>
                (<?= $post['like_count'] ?>)
            </form>

            <!-- 💬 Comment count -->
            <span>💬 <?= count($post['comments']) ?> comments</span>

            <!-- 🔁 Share -->
            <form action="<?= BASE_URL ?>/post/share" method="POST" style="display:inline;">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <button type="submit">🔁 Share</button>
            </form>

            <!-- ✏️🗑️ Edit/Delete (owner only) -->
            <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                <a href="<?= BASE_URL ?>/post/edit/<?= $post['id'] ?>" title="Edit">✏️</a>
                <a href="<?= BASE_URL ?>/post/delete/<?= $post['id'] ?>" onclick="return confirm('Are you sure?')" title="Delete">🗑️</a>
            <?php endif; ?>

            <!-- 💬 Comments -->
            <div class="comments">
                <?php foreach ($post['comments'] as $comment): ?>
                    <p>
                        <strong>
                            <a href="<?= BASE_URL ?>/profile/view/<?= $comment['user_id'] ?>">
                                <?= htmlspecialchars($comment['username']) ?>
                            </a>:
                        </strong>
                        <?= htmlspecialchars($comment['content']) ?>
                    </p>
                <?php endforeach; ?>

                <!-- ➕ Add a comment -->
                <form action="<?= BASE_URL ?>/comment/add" method="POST">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <input type="text" name="content" placeholder="Add a comment..." required>
                    <button type="submit">Comment</button>
                </form>
            </div>
        </div>
        <hr>
    <?php endforeach; ?>
<?php else: ?>
    <p>No posts yet.</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
