<?php require_once __DIR__ . '/../partials/header.php'; ?>

<h2><?= htmlspecialchars($friend['username']) ?></h2>

<div id="chat-box" style="height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">
    <?php foreach ($messages as $msg): ?>
        <?php
            $content = htmlspecialchars($msg['content']);
            // Basic emoji conversion
            $content = str_replace(
                [':smile:', ':heart:', ':thumbsup:', ':sad:', ':laugh:'],
                ['😊', '❤️', '👍', '😢', '😂'],
                $content
            );
            $timestamp = date('M j, Y h:i A', strtotime($msg['created_at']));
        ?>
        <div style="margin-bottom: 10px;">
            <?php if ($msg['sender_id'] == $_SESSION['user_id']): ?>
                <div style="text-align:right;">
                    <strong>You:</strong> <?= $content ?><br>
                    <small><?= $timestamp ?></small>
                    <span style="font-size: 0.8em;">
                        <?php if ($msg['status'] == 'seen'): ?>
                            ✅✅
                        <?php elseif ($msg['status'] == 'delivered'): ?>
                            ✔️✔️
                        <?php else: ?>
                            ✔️
                        <?php endif; ?>
                    </span>
                </div>
            <?php else: ?>
                <div style="text-align:left;">
                    <strong><?= htmlspecialchars($msg['username']) ?>:</strong> <?= $content ?><br>
                    <small><?= $timestamp ?></small>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<form method="POST" action="<?= BASE_URL ?>/message/send">
    <input type="hidden" name="receiver_id" value="<?= $other_user_id ?>">
    <textarea name="content" required placeholder="Type a message... 😊" rows="2" cols="40"></textarea><br>
    <button type="submit">Send</button>
</form>

<script>
// Auto-scroll chat to bottom
const chatBox = document.getElementById("chat-box");
chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
