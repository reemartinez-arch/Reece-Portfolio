<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_check_csrf()) {
        admin_flash('Your form session expired. Please refresh and try again.', 'error');
        header('Location: manage_messages.php');
        exit;
    }

    $action = (string)($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        admin_flash('The message could not be found.', 'error');
        header('Location: manage_messages.php');
        exit;
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
        $stmt->execute(['id' => $id]);
        admin_flash($stmt->rowCount() ? 'Message deleted.' : 'The message could not be found.', $stmt->rowCount() ? 'success' : 'error');
    } elseif ($action === 'mark_read') {
        $stmt = $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = :id AND is_read = 0');
        $stmt->execute(['id' => $id]);
        admin_flash($stmt->rowCount() ? 'Message marked as read.' : 'Message is already read or no longer exists.', $stmt->rowCount() ? 'success' : 'error');
    } else {
        admin_flash('The requested message action is invalid.', 'error');
    }

    header('Location: manage_messages.php');
    exit;
}

$messages = $pdo->query('SELECT id, sender_name, sender_email, subject, message, is_read, created_at FROM messages ORDER BY created_at DESC, id DESC')->fetchAll();
$unreadCount = 0;
foreach ($messages as $message) {
    if (!(bool)$message['is_read']) {
        $unreadCount++;
    }
}

admin_header('Messages', 'manage_messages.php');
?>
<div class="page-heading">
    <div><p class="eyebrow">PORTFOLIO INBOX / CONTACT</p><h1>Messages</h1><p class="page-subtitle"><?= count($messages) ?> total · <?= $unreadCount ?> unread</p></div>
    <a class="button button-muted" href="dashboard.php">← Dashboard</a>
</div>
<?php if (!$messages): ?>
    <section class="panel table-empty">Your inbox is empty. New contact messages will appear here.</section>
<?php else: ?>
    <div class="message-list">
        <?php foreach ($messages as $message): ?>
            <article class="panel message-card<?= !(bool)$message['is_read'] ? ' message-unread' : '' ?>">
                <div class="message-heading">
                    <div class="message-sender">
                        <div class="message-sender-line"><h2><?= admin_h($message['sender_name']) ?></h2><?php if (!(bool)$message['is_read']): ?><span class="message-status">Unread</span><?php endif; ?></div>
                        <a href="mailto:<?= admin_h($message['sender_email']) ?>"><?= admin_h($message['sender_email']) ?></a>
                    </div>
                    <time datetime="<?= admin_h($message['created_at']) ?>"><?= admin_h($message['created_at']) ?></time>
                </div>
                <h3 class="message-subject"><?= admin_h($message['subject']) ?></h3>
                <p class="message-copy"><?= nl2br(admin_h($message['message'])) ?></p>
                <div class="message-actions">
                    <?php if (!(bool)$message['is_read']): ?>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
                            <input type="hidden" name="action" value="mark_read">
                            <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                            <button class="button button-muted" type="submit">Mark as read</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" onsubmit="return confirm('Delete this message? This cannot be undone.');">
                        <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                        <button class="button button-danger" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php admin_footer(); ?>
