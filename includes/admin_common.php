<?php
function admin_h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function admin_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function admin_check_csrf()
{
    $submitted = $_POST['csrf_token'] ?? $_GET['token'] ?? '';
    return is_string($submitted) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $submitted);
}

function admin_flash($message, $type = 'success')
{
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type === 'error' ? 'error' : 'success';
}

function admin_header($title, $active = '')
{
    $navigation = [
        ['About', 'manage_personal_info.php', '◉'],
        ['Services', 'manage_services.php', '✳'],
        ['Experiences', 'manage_experience.php', '⌁'],
        ['Skills', 'manage_skills.php', '⌘'],
        ['Projects', 'manage_projects.php', '▧'],
        ['Messages', 'manage_messages.php', '✉'],
        ['Certifications', 'manage_certifications.php', '✦'],
        ['Resume', 'manage_resume.php', '↓'],
        ['Dashboard', 'dashboard.php', '▦'],
    ];
    $flashMessage = $_SESSION['flash_message'] ?? '';
    $flashType = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= admin_h($title) ?> | Portfolio Admin</title>
        <link rel="stylesheet" href="admin_style.css">
    </head>
    <body class="admin-body">
        <aside class="sidebar">
            <a class="brand" href="dashboard.php"><span class="brand-mark">&lt;/&gt;</span><span>My Portfolio<small>CONTENT STUDIO</small></span></a>
            <p class="side-label">MANAGE</p>
            <nav class="side-nav" aria-label="Admin navigation">
                <?php foreach ($navigation as $item): ?>
                    <a class="<?= $active === $item[1] ? 'active' : '' ?>" href="<?= admin_h($item[1]) ?>"><span class="nav-icon"><?= admin_h($item[2]) ?></span><?= admin_h($item[0]) ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-bottom"><a class="logout-link" href="logout.php"><span class="nav-icon">↪</span>Log out</a><span class="sidebar-user"><span class="avatar">RM</span><span>Reece Martinez<small>Administrator</small></span></span></div>
        </aside>
        <main class="admin-main">
            <header class="mobile-header"><a class="brand" href="dashboard.php"><span class="brand-mark">&lt;/&gt;</span><span>My Portfolio</span></a><a class="mobile-exit" href="logout.php">Log out ↗</a></header>
            <div class="admin-content">
                <?php if ($flashMessage !== ''): ?>
                    <div class="flash <?= $flashType === 'error' ? 'flash-error' : 'flash-success' ?>" role="status"><?= admin_h($flashMessage) ?></div>
                <?php endif; ?>
    <?php
}

function admin_footer()
{
    ?>
            <script>
                document.querySelectorAll('[data-image-preview-input]').forEach((input) => {
                    const preview = input.closest('.form-field')?.querySelector('[data-image-preview]');
                    if (!preview) return;
                    const image = preview.querySelector('img');
                    const filename = preview.querySelector('[data-preview-name]');
                    let previewUrl = '';
                    input.addEventListener('change', () => {
                        if (previewUrl) URL.revokeObjectURL(previewUrl);
                        const file = input.files?.[0];
                        if (!file) {
                            preview.hidden = true;
                            image.removeAttribute('src');
                            return;
                        }
                        previewUrl = URL.createObjectURL(file);
                        image.src = previewUrl;
                        filename.textContent = file.name;
                        preview.hidden = false;
                    });
                });
            </script>
            </div>
        </main>
    </body>
    </html>
    <?php
}

function admin_crud_process(PDO $pdo, array $config)
{
    $table = $config['table'];
    $fields = $config['fields'];
    $columns = array_keys($fields);

    if (isset($_GET['delete'])) {
        $id = filter_var($_GET['delete'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || !admin_check_csrf()) {
            admin_flash('The delete request could not be verified.', 'error');
            header('Location: ' . $config['self']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        admin_flash($stmt->rowCount() ? 'Item deleted successfully.' : 'No matching item was found.', $stmt->rowCount() ? 'success' : 'error');
        header('Location: ' . $config['self']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return null;
    }
    if (!admin_check_csrf()) {
        admin_flash('Your form session expired. Please try again.', 'error');
        header('Location: ' . $config['self']);
        exit;
    }

    $rawId = trim((string)($_POST['id'] ?? ''));
    $id = $rawId === '' ? false : filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($rawId !== '' && $id === false) {
        admin_flash('The item identifier is invalid.', 'error');
        return $_POST;
    }
    $values = [];
    foreach ($fields as $column => $field) {
        $value = trim((string)($_POST[$column] ?? ''));
        if (!empty($field['required']) && $value === '') {
            admin_flash($field['label'] . ' is required.', 'error');
            return $_POST;
        }
        if ($field['type'] === 'number' && $value !== '') {
            $number = filter_var($value, FILTER_VALIDATE_INT);
            if ($number === false || $number < ($field['min'] ?? 0) || $number > ($field['max'] ?? PHP_INT_MAX)) {
                admin_flash($field['label'] . ' must be a whole number from ' . ($field['min'] ?? 0) . ' to ' . ($field['max'] ?? PHP_INT_MAX) . '.', 'error');
                return $_POST;
            }
            $value = (string)$number;
        }
        $values[$column] = $value;
    }

    if ($table === 'projects') {
        $image = trim((string)($values['image_url'] ?? ''));
        if ($image !== '' && !preg_match('~^https?://~i', $image)) {
            $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            if (!in_array($extension, ['svg', 'png', 'jpg', 'jpeg', 'webp'], true) || basename($image) !== $image) {
                admin_flash('Use an image URL or a filename in assets/images/.', 'error');
                return $_POST;
            }
        }
        if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = $_FILES['image_upload'];
            if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
                admin_flash('The image could not be uploaded. Maximum image size is 5 MB.', 'error');
                return $_POST;
            }
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime])) {
                admin_flash('Upload a JPG, PNG, or WebP image.', 'error');
                return $_POST;
            }
            $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($upload['tmp_name'], __DIR__ . '/../assets/images/' . $filename)) {
                admin_flash('The image could not be saved. Check the assets/images folder permissions.', 'error');
                return $_POST;
            }
            $values['image_url'] = $filename;
        } elseif ($values['image_url'] === '' && $id !== false) {
            $existing = $pdo->prepare('SELECT image_url FROM projects WHERE id = :id');
            $existing->execute(['id' => $id]);
            $values['image_url'] = (string)($existing->fetchColumn() ?: '');
        }
    }

    if ($id !== false) {
        $assignments = implode(', ', array_map(static function ($column) {
            return "{$column} = :{$column}";
        }, $columns));
        $stmt = $pdo->prepare("UPDATE {$table} SET {$assignments} WHERE id = :id");
        $values['id'] = $id;
        $stmt->execute($values);
        admin_flash('Item updated successfully.');
    } else {
        $columnList = implode(', ', $columns);
        $placeholders = implode(', ', array_map(static function ($column) {
            return ':' . $column;
        }, $columns));
        $stmt = $pdo->prepare("INSERT INTO {$table} ({$columnList}) VALUES ({$placeholders})");
        $stmt->execute($values);
        admin_flash('Item added successfully.');
    }
    header('Location: ' . $config['self']);
    exit;
}
