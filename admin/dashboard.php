<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$sections = [
    ['title' => 'About', 'description' => 'Update your introduction, contact details, and profile photo.', 'table' => 'personal_info', 'page' => 'manage_personal_info.php', 'icon' => '◉', 'tone' => 'purple'],
    ['title' => 'Services', 'description' => 'Show visitors the services and capabilities you offer.', 'table' => 'services', 'page' => 'manage_services.php', 'icon' => '✳', 'tone' => 'blue'],
    ['title' => 'Experiences', 'description' => 'Manage your education and professional experience timeline.', 'table' => 'experience', 'page' => 'manage_experience.php', 'icon' => '⌁', 'tone' => 'green'],
    ['title' => 'Skills', 'description' => 'Keep your skills and proficiency levels up to date.', 'table' => 'skills', 'page' => 'manage_skills.php', 'icon' => '⌘', 'tone' => 'orange'],
    ['title' => 'Projects', 'description' => 'Add, edit, and curate your featured work.', 'table' => 'projects', 'page' => 'manage_projects.php', 'icon' => '▧', 'tone' => 'pink'],
    ['title' => 'Messages', 'description' => 'Review and manage contact messages sent from your portfolio.', 'table' => 'messages', 'page' => 'manage_messages.php', 'icon' => '✉', 'tone' => 'cyan'],
    ['title' => 'Certifications', 'description' => 'Manage your credentials and learning milestones.', 'table' => 'certifications', 'page' => 'manage_certifications.php', 'icon' => '✦', 'tone' => 'yellow'],
    ['title' => 'Resume', 'description' => 'Upload or replace the PDF linked from your public portfolio.', 'table' => 'personal_info', 'page' => 'manage_resume.php', 'icon' => '↓', 'tone' => 'cyan'],
    ['title' => 'Portfolio preview', 'description' => 'Visit the public-facing portfolio website.', 'table' => null, 'page' => '../index.php', 'icon' => '↗', 'tone' => 'gray'],
];

foreach ($sections as &$section) {
    if ($section['table'] !== null) {
        $countStmt = $pdo->query('SELECT COUNT(*) FROM ' . $section['table']);
        $section['count'] = (int)$countStmt->fetchColumn();
    } else {
        $section['count'] = 'LIVE';
    }
}
unset($section);
$messageStats = $pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END), 0) AS unread FROM messages')->fetch();
$unreadMessages = (int)($messageStats['unread'] ?? 0);

admin_header('Dashboard', 'dashboard.php');
?>
<div class="page-heading">
    <div><p class="eyebrow">YOUR CONTENT / OVERVIEW</p><h1>Dashboard</h1><p class="page-subtitle">Manage all your portfolio content from here. You can add, edit, and delete sections including About, Projects, Skills, Certifications, and Resume.</p></div>
</div>
<div class="dashboard-grid">
    <?php foreach ($sections as $section): ?>
        <article class="dashboard-card">
            <div class="card-top"><span class="card-icon icon-<?= admin_h($section['tone']) ?>"><?= admin_h($section['icon']) ?></span><?php if ($section['title'] === 'Messages'): ?><span class="item-count<?= $unreadMessages > 0 ? ' has-unread' : '' ?>"><?= $unreadMessages ?> unread / <?= (int)$section['count'] ?> total</span><?php else: ?><span class="item-count<?= is_int($section['count']) ? '' : ' is-live' ?>"><?= admin_h((string)$section['count']) ?> <?= is_int($section['count']) && $section['count'] === 1 ? 'ITEM' : (is_int($section['count']) ? 'ITEMS' : '') ?></span><?php endif; ?></div>
            <h2><?= admin_h($section['title']) ?></h2><p><?= admin_h($section['description']) ?></p>
            <div class="card-action"><a class="go-button" href="<?= admin_h($section['page']) ?>">Go <span>↗</span></a></div>
        </article>
    <?php endforeach; ?>
</div>
<?php admin_footer(); ?>
