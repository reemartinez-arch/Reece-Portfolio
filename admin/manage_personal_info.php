<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/admin_common.php';

$info = $pdo->query('SELECT * FROM personal_info ORDER BY id ASC LIMIT 1')->fetch() ?: [];
$formValues = $info;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = [
        'full_name' => trim((string)($_POST['full_name'] ?? '')),
        'title' => trim((string)($_POST['title'] ?? '')),
        'bio' => trim((string)($_POST['bio'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'github_link' => trim((string)($_POST['github_link'] ?? '')),
        'facebook_link' => trim((string)($_POST['facebook_link'] ?? '')),
        'instagram_link' => trim((string)($_POST['instagram_link'] ?? '')),
    ];
    if (!admin_check_csrf()) {
        $error = 'Your form session expired. Please refresh and try again.';
    } elseif ($formValues['full_name'] === '' || $formValues['title'] === '' || !filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Name and title are required, and please enter a valid email address.';
    } elseif ($formValues['github_link'] !== '' && (!filter_var($formValues['github_link'], FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($formValues['github_link'], PHP_URL_SCHEME)), ['http', 'https'], true))) {
        $error = 'Please enter a valid GitHub URL.';
    } elseif ($formValues['facebook_link'] !== '' && (!filter_var($formValues['facebook_link'], FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($formValues['facebook_link'], PHP_URL_SCHEME)), ['http', 'https'], true))) {
        $error = 'Please enter a valid Facebook URL.';
    } elseif ($formValues['instagram_link'] !== '' && (!filter_var($formValues['instagram_link'], FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($formValues['instagram_link'], PHP_URL_SCHEME)), ['http', 'https'], true))) {
        $error = 'Please enter a valid Instagram URL.';
    } else {
        $profileImage = (string)($info['profile_image'] ?? 'profile.svg');
        if (isset($_FILES['profile_upload']) && $_FILES['profile_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = $_FILES['profile_upload'];
            if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
                $error = 'The profile image could not be uploaded. Maximum image size is 5 MB.';
            } else {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($allowed[$mime])) {
                    $error = 'Upload a JPG, PNG, or WebP profile image.';
                } else {
                    $profileImage = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
                    if (!move_uploaded_file($upload['tmp_name'], __DIR__ . '/../assets/images/' . $profileImage)) {
                        $error = 'The profile image could not be saved. Check the assets/images folder permissions.';
                    }
                }
            }
        }

        if ($error === '') {
            if ($info) {
                $stmt = $pdo->prepare('UPDATE personal_info SET full_name = :full_name, title = :title, bio = :bio, email = :email, github_link = :github_link, facebook_link = :facebook_link, instagram_link = :instagram_link, profile_image = :profile_image WHERE id = :id');
                $stmt->execute([
                    'full_name' => $formValues['full_name'],
                    'title' => $formValues['title'],
                    'bio' => $formValues['bio'],
                    'email' => $formValues['email'],
                    'github_link' => $formValues['github_link'],
                    'facebook_link' => $formValues['facebook_link'],
                    'instagram_link' => $formValues['instagram_link'],
                    'profile_image' => $profileImage,
                    'id' => $info['id'],
                ]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO personal_info (full_name, title, bio, email, github_link, facebook_link, instagram_link, profile_image, resume_file) VALUES (:full_name, :title, :bio, :email, :github_link, :facebook_link, :instagram_link, :profile_image, :resume_file)');
                $stmt->execute([
                    'full_name' => $formValues['full_name'],
                    'title' => $formValues['title'],
                    'bio' => $formValues['bio'],
                    'email' => $formValues['email'],
                    'github_link' => $formValues['github_link'],
                    'facebook_link' => $formValues['facebook_link'],
                    'instagram_link' => $formValues['instagram_link'],
                    'profile_image' => $profileImage,
                    'resume_file' => '',
                ]);
            }
            admin_flash('About information updated successfully.');
            header('Location: manage_personal_info.php');
            exit;
        }
    }
}

admin_header('About', 'manage_personal_info.php');
?>
<div class="page-heading"><div><p class="eyebrow">Portfolio content / About</p><h1>About</h1><p class="page-subtitle">Update the identity, introduction, profile image, and contact links shown throughout your portfolio.</p></div><a class="button button-muted" href="dashboard.php">← Dashboard</a></div>
<section class="panel form-panel">
    <div class="panel-heading"><div><span class="panel-kicker">PROFILE DETAILS</span><h2>Your public introduction</h2></div></div>
    <?php if ($error !== ''): ?><div class="flash flash-error" role="alert"><?= admin_h($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= admin_h(admin_csrf_token()) ?>">
        <div class="form-grid">
            <label class="form-field"><span>Full name *</span><input type="text" name="full_name" maxlength="100" required value="<?= admin_h($formValues['full_name'] ?? '') ?>"></label>
            <label class="form-field"><span>Title *</span><input type="text" name="title" maxlength="150" required value="<?= admin_h($formValues['title'] ?? '') ?>"></label>
            <label class="form-field"><span>Email *</span><input type="email" name="email" maxlength="100" required value="<?= admin_h($formValues['email'] ?? '') ?>"></label>
            <label class="form-field"><span>GitHub URL</span><input type="url" name="github_link" maxlength="255" value="<?= admin_h($formValues['github_link'] ?? '') ?>"></label>
            <label class="form-field"><span>Facebook Link</span><input type="url" name="facebook_link" maxlength="255" value="<?= admin_h($formValues['facebook_link'] ?? '') ?>"></label>
            <label class="form-field"><span>Instagram Link</span><input type="url" name="instagram_link" maxlength="255" value="<?= admin_h($formValues['instagram_link'] ?? '') ?>"></label>
        </div>
        <label class="form-field"><span>Biography</span><textarea name="bio" rows="6"><?= admin_h($formValues['bio'] ?? '') ?></textarea></label>
        <div class="form-grid">
            <label class="form-field"><span>Profile image</span><input type="file" name="profile_upload" accept="image/jpeg,image/png,image/webp" data-image-preview-input><small>JPG, PNG, or WebP, up to 5 MB. Existing image is kept when no file is selected.</small><span class="upload-preview" data-image-preview hidden><img src="" alt="Selected profile image preview"><span data-preview-name></span></span></label>
            <?php if (!empty($info['profile_image'])): ?><div class="form-field"><span>Current profile image</span><div class="resume-current"><img src="../assets/images/<?= admin_h(rawurlencode(basename($info['profile_image']))) ?>" alt="Current profile" width="56" height="56" style="object-fit:cover;border-radius:10px"><strong><?= admin_h($info['profile_image']) ?></strong></div></div><?php endif; ?>
        </div>
        <div class="form-actions"><button class="button button-dark" type="submit">Save about details <span>↗</span></button></div>
    </form>
</section>
<?php admin_footer(); ?>
