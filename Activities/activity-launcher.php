<?php
$activityBasePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$encodeActivityPath = static function ($path) {
    return implode('/', array_map('rawurlencode', explode('/', trim($path, '/'))));
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?= htmlspecialchars($activityTitle, ENT_QUOTES, 'UTF-8') ?> — Class Activity</title>
    <link rel="stylesheet" href="../../assets/css/activity-launcher.css">
</head>
<body>
    <main class="activity-page">
        <a class="back-link" href="../../index.php#projects">← Back to portfolio</a>
        <p class="eyebrow">ITEC 311 · CLASS ACTIVITY</p>
        <h1><?= htmlspecialchars($activityTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="intro"><?= htmlspecialchars($activityDescription, ENT_QUOTES, 'UTF-8') ?></p>
        <section class="exercise-list" aria-label="Activity exercises">
            <?php foreach ($activityFiles as $index => $activityFile): ?>
                <?php
                $activityPath = trim($activityFile['path'], '/');
                $activityUrl = $activityBasePath . '/' . $encodeActivityPath($activityPath);
                ?>
                <a class="exercise-link" href="<?= htmlspecialchars($activityUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                    <span class="exercise-index"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span><?= htmlspecialchars($activityFile['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="exercise-arrow" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
