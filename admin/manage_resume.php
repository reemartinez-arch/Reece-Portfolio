<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$info = $pdo->query('SELECT * FROM personal_info ORDER BY id ASC LIMIT 1')->fetch() ?: null;
$error = '';
$currentFile = (string)($info['resume_file'] ?? '');

if (isset($_GET['delete'])) {
    $deleteId = filter_var($_GET['delete'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($deleteId !== false && admin_check_csrf() && $info && (int)$info['id'] === $deleteId) {
        $stmt = $pdo->prepare('UPDATE personal_info SET resume_file = :resume_file WHERE id = :id');
        $stmt->execute(['resume_file' => '', 'id' => $deleteId]);
        if ($currentFile !== '') {
            $path = __DIR__ . '/../uploads/' . basename($currentFile);
            if (is_file($path)) {
                unlink($path);
            }
        }
        admin_flash('Resume removed successfully.');
    } else {
        admin_flash('The resume delete request could not be verified.', 'error');
    }
    header('Location: manage_resume.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_check_csrf()) {
        $error = 'Your form session expired. Please refresh and try again.';
    } elseif (!$info) {
        $error = 'Add your About information before uploading a resume.';
    } elseif (!isset($_FILES['resume_pdf']) || $_FILES['resume_pdf']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'Choose a PDF file to upload.';
    } else {
        $upload = $_FILES['resume_pdf'];
        if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 10 * 1024 * 1024) {
            $error = 'The PDF could not be uploaded. Maximum file size is 10 MB.';
        } elseif (strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION)) !== 'pdf' || (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']) !== 'application/pdf') {
            $error = 'Please select a valid PDF file.';
        } else {
            $filename = 'resume-' . bin2hex(random_bytes(12)) . '.pdf';
            if (!move_uploaded_file($upload['tmp_name'], __DIR__ . '/../uploads/' . $filename)) {
                $error = 'The resume could not be saved. Check the uploads folder permissions.';
            } else {
                $stmt = $pdo->prepare('UPDATE personal_info SET resume_file = :resume_file WHERE id = :id');
                $stmt->execute(['resume_file' => $filename, 'id' => $info['id']]);
                if ($currentFile !== '') {
                    $oldPath = __DIR__ . '/../uploads/' . basename($currentFile);
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
                admin_flash('Resume uploaded and updated successfully.');
                header('Location: manage_resume.php');
                exit;
            }
        }
    }
}

admin_header('Resume', 'manage_resume.php');
?>
<div class="page-heading"><div><p class="eyebrow">Portfolio content / Resume</p><h1>Resume</h1><p class="page-subtitle">Upload a PDF resume for visitors to download from your portfolio.</p></div><a class="button button-muted" href="dashboard.php">← Dashboard</a></div>
<section class="panel form-panel">
    <div class="panel-heading"><div><span class="panel-kicker">RESUME FILE</span><h2>Manage your PDF</h2></div></div>
    <?php if ($error !== ''): ?><div class="flash flash-error" role="alert"><?= admin_h($error) ?></div><?php endif; ?>
    <?php if ($currentFile !== ''): ?>
        <div class="resume-current"><span class="card-icon icon-cyan">PDF</span><span>Current file<br><strong><?= admin_h($currentFile) ?></strong></span><a class="action-link" href="../uploads/<?= admin_h(rawurlencode(basename($currentFile))) ?>" target="_blank" rel="noopener noreferrer">Open preview ↗</a></div>
        <iframe class="resume-preview" src="../uploads/<?= admin_h(rawurlencode(basename($currentFile))) ?>" title="Current resume PDF"></iframe>
        <p><a class="action-link danger" href="manage_resume.php?delete=<?= (int)$info['id'] ?>&amp;token=<?= admin_h(admin_csrf_token()) ?>" onclick="return confirm('Are you sure?')">Delete current resume</a></p>
    <?php else: ?>
        <p class="page-subtitle">No resume has been uploaded yet.</p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="admin-form" style="max-width:560px;margin-top:22px">
        <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
        <label class="form-field"><span>Choose PDF resume</span><input type="file" name="resume_pdf" accept="application/pdf,.pdf" required><small>PDF only, maximum 10 MB. Uploading a replacement removes the previous file.</small></label>
        <div class="form-actions"><button class="button button-dark" type="submit">Upload / Replace PDF <span>↑</span></button></div>
    </form>
</section>
<?php admin_footer(); ?>
