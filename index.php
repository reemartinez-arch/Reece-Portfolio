<?php
session_start();
require __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'contact') {
    header('Content-Type: application/json; charset=utf-8');
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['contact_csrf'] ?? '';
    if (!is_string($submittedToken) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Your form session expired. Refresh the page and try again.']);
        exit;
    }

    $senderName = is_string($_POST['sender_name'] ?? null) ? trim($_POST['sender_name']) : '';
    $senderEmail = is_string($_POST['sender_email'] ?? null) ? trim($_POST['sender_email']) : '';
    $subject = is_string($_POST['subject'] ?? null) ? trim($_POST['subject']) : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';
    $length = static function ($value) {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    };
    $errors = [];
    if ($senderName === '' || $length($senderName) > 100) {
        $errors['sender_name'] = 'Enter your name (up to 100 characters).';
    }
    if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL) || $length($senderEmail) > 100) {
        $errors['sender_email'] = 'Enter a valid email address (up to 100 characters).';
    }
    if ($subject === '' || $length($subject) > 150) {
        $errors['subject'] = 'Enter a subject (up to 150 characters).';
    }
    if ($message === '' || $length($message) > 5000) {
        $errors['message'] = 'Enter a message (up to 5,000 characters).';
    }
    if ($errors) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Please check the form fields and try again.', 'errors' => $errors], JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO messages (sender_name, sender_email, subject, message) VALUES (:sender_name, :sender_email, :subject, :message)');
        $stmt->execute([
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'subject' => $subject,
            'message' => $message,
        ]);
    } catch (PDOException $error) {
        error_log('Unable to save a portfolio contact message: ' . $error->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Your message could not be sent right now. Please try again later.']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Message sent. Thanks for reaching out!']);
    exit;
}

if (!isset($_SESSION['contact_csrf']) || !is_string($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$contactCsrfToken = $_SESSION['contact_csrf'];

$info = $pdo->query('SELECT * FROM personal_info ORDER BY id ASC LIMIT 1')->fetch() ?: [];
$services = $pdo->query('SELECT * FROM services ORDER BY id ASC')->fetchAll();
$skills = $pdo->query('SELECT * FROM skills ORDER BY id ASC')->fetchAll();
$experience = $pdo->query('SELECT * FROM experience ORDER BY id ASC')->fetchAll();
$projects = $pdo->query('SELECT * FROM projects ORDER BY id ASC')->fetchAll();
$certifications = $pdo->query('SELECT * FROM certifications ORDER BY id ASC')->fetchAll();

function h($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function safe_link($value, $fallback = '#')
{
    $value = trim((string)($value ?? ''));
    if ($value === '') {
        return $fallback;
    }
    $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https', 'mailto'], true) ? $value : $fallback;
}

function safe_social_link($value)
{
    $value = safe_link($value, '');
    $scheme = strtolower((string)parse_url($value, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return '';
    }

    $host = strtolower((string)parse_url($value, PHP_URL_HOST));
    $path = trim((string)parse_url($value, PHP_URL_PATH), '/');
    $profileHosts = ['facebook.com', 'www.facebook.com', 'instagram.com', 'www.instagram.com', 'github.com', 'www.github.com'];
    return in_array($host, $profileHosts, true) && $path === '' ? '' : $value;
}

function text_excerpt($value, $limit = 180)
{
    $text = trim((string)($value ?? ''));
    $length = function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    if ($length <= $limit) {
        return $text;
    }

    $sentences = preg_split('/(?<=[.!?])\s+/u', $text, 2);
    $firstSentence = trim($sentences[0] ?? '');
    $firstSentenceLength = function_exists('mb_strlen') ? mb_strlen($firstSentence, 'UTF-8') : strlen($firstSentence);
    if ($firstSentence !== '' && $firstSentenceLength <= $limit) {
        return $firstSentence;
    }

    $excerpt = function_exists('mb_substr')
        ? mb_substr($text, 0, $limit, 'UTF-8')
        : substr($text, 0, $limit);
    $lastSpace = function_exists('mb_strrpos')
        ? mb_strrpos($excerpt, ' ', 0, 'UTF-8')
        : strrpos($excerpt, ' ');
    if ($lastSpace !== false) {
        $excerpt = function_exists('mb_substr')
            ? mb_substr($excerpt, 0, $lastSpace, 'UTF-8')
            : substr($excerpt, 0, $lastSpace);
    }
    return rtrim($excerpt) . '…';
}

function activity_project_link($value)
{
    $link = trim((string)$value);
    $segment = '[A-Za-z0-9][A-Za-z0-9 .,()_-]*';
    if ($link === '' || strlen($link) > 255 || !preg_match('~\AActivities/' . $segment . '(?:/' . $segment . ')*\/?\z~D', $link)) {
        return '';
    }

    foreach (explode('/', trim($link, '/')) as $part) {
        if ($part === '.' || $part === '..') {
            return '';
        }
    }
    return $link;
}

function project_filter_categories($techStack, $projectLink = '')
{
    if (activity_project_link($projectLink) !== '') {
        return ['activities'];
    }

    $terms = array_map('strtolower', array_filter(array_map('trim', explode('·', (string)$techStack))));
    if (array_intersect(['php', 'mysql'], $terms)) {
        return ['systems'];
    }
    if (array_intersect(['html5', 'css3', 'javascript', 'bootstrap', 'tailwind css', 'figma'], $terms)) {
        return ['frontend'];
    }
    return [];
}

function usable_project_link($value)
{
    $activityLink = activity_project_link($value);
    if ($activityLink !== '') {
        return $activityLink;
    }

    $link = safe_link($value, '');
    $scheme = strtolower((string)parse_url($link, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return '';
    }

    $host = strtolower((string)parse_url($link, PHP_URL_HOST));
    $path = trim((string)parse_url($link, PHP_URL_PATH), '/');
    return $host === 'github.com' && $path === '' ? '' : $link;
}

function image_path($value, $fallback)
{
    $value = trim((string)($value ?? ''));
    if ($value === '') {
        return $fallback;
    }
    if (preg_match('~^https?://~i', $value)) {
        return $value;
    }
    return 'assets/images/' . rawurlencode(basename($value));
}

function is_education_entry($entry)
{
    $role = strtolower((string)($entry['role_or_degree'] ?? ''));
    $institution = strtolower((string)($entry['company_or_school'] ?? ''));
    return preg_match('/\b(student|bachelor|degree|education|bsit|school)\b/', $role) === 1
        || preg_match('/\b(college|university|school|academy)\b/', $institution) === 1;
}

$educationEntries = array_values(array_filter($experience, 'is_education_entry'));
$experienceEntries = array_values(array_filter($experience, static function ($entry) {
    return !is_education_entry($entry);
}));
$resumeFile = trim((string)($info['resume_file'] ?? ''));
$resumeHref = $resumeFile !== '' ? 'uploads/' . rawurlencode(basename($resumeFile)) : '';
$facebookHref = safe_social_link($info['facebook_link'] ?? '');
$instagramHref = safe_social_link($info['instagram_link'] ?? '');
$githubHref = safe_social_link($info['github_link'] ?? '');
$iconMap = ['code' => '</>', 'spark' => '✳', 'database' => '◈'];
$featuredSkillsByCategory = [];
foreach ($skills as $skill) {
    $category = strtolower(trim((string)($skill['category'] ?? '')));
    if ($category !== '' && !isset($featuredSkillsByCategory[$category])) {
        $featuredSkillsByCategory[$category] = $skill['skill_name'] ?? '';
    }
}
$featuredSkills = array_slice(array_values($featuredSkillsByCategory), 0, 4);
$skillsByCategory = [];
foreach ($skills as $skill) {
    $category = trim((string)($skill['category'] ?? ''));
    $skillsByCategory[$category !== '' ? $category : 'Other'][] = $skill;
}
$heroBio = text_excerpt($info['bio'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Explore the portfolio, projects, skills, and background of <?= h($info['full_name'] ?? 'Reece Henri A. Martinez') ?> — <?= h($info['title'] ?? 'Full-Stack Web Developer') ?>">
    <meta name="theme-color" content="#0f172a">
    <title><?= h($info['full_name'] ?? 'Reece Henri A. Martinez') ?> — Portfolio</title>
    <script>
        try {
            if (localStorage.getItem('portfolio-sky-theme') === 'day') document.documentElement.dataset.skyTheme = 'day';
        } catch (error) {
            console.warn('The saved sky theme could not be loaded.', error);
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= h((string)filemtime(__DIR__ . '/assets/css/style.css')) ?>">
</head>
<body>
    <div class="starfield" aria-hidden="true">
        <div class="night-sky">
            <span class="night-sky__milky-way"></span>
            <div class="starfield-stars starfield-stars--one"></div>
            <div class="starfield-stars starfield-stars--two"></div>
            <div class="starfield-stars starfield-stars--three"></div>
            <span class="shooting-star shooting-star--one"></span>
            <span class="shooting-star shooting-star--two"></span>
            <span class="shooting-star shooting-star--three"></span>
            <span class="shooting-star shooting-star--four"></span>
            <svg class="night-sky__moon" viewBox="0 0 176 176" focusable="false" aria-hidden="true">
                <defs>
                    <radialGradient id="moon-surface" cx="34%" cy="28%" r="82%">
                        <stop stop-color="#fff" offset="0"/>
                        <stop stop-color="#e0f2fe" offset=".48"/>
                        <stop stop-color="#a8b8ce" offset="1"/>
                    </radialGradient>
                    <clipPath id="moon-disc"><circle cx="87" cy="88" r="59"/></clipPath>
                </defs>
                <circle class="night-sky__moon-halo" cx="87" cy="88" r="75"/>
                <g clip-path="url(#moon-disc)">
                    <circle cx="87" cy="88" r="59" fill="url(#moon-surface)"/>
                    <g fill="#64748b" opacity=".17">
                        <circle cx="48" cy="67" r="7"/>
                        <circle cx="57" cy="118" r="10"/>
                        <circle cx="75" cy="43" r="4"/>
                    </g>
                    <g fill="none" stroke="#fff" stroke-opacity=".22" stroke-width="1.5">
                        <circle cx="48" cy="67" r="7"/>
                        <circle cx="57" cy="118" r="10"/>
                    </g>
                    <circle cx="125" cy="79" r="61" fill="#080d1a" opacity=".96"/>
                </g>
            </svg>
        </div>
        <div class="day-sky" aria-hidden="true">
            <span class="day-sky__beams"></span>
            <span class="day-sky__sun"></span>
            <span class="day-cloud day-cloud--one">
                <svg viewBox="0 0 360 150" focusable="false">
                    <defs><linearGradient id="cloud-far" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".52" stop-color="#f8fcff"/><stop offset="1" stop-color="#bae6fd" stop-opacity=".8"/></linearGradient></defs>
                    <path fill="url(#cloud-far)" d="M35 128C15 128 1 115 1 98c0-17 15-31 34-31 4-29 26-49 55-49 25 0 46 15 54 37 8-8 19-13 31-13 23 0 41 18 42 41 23 1 41 16 41 35 0 20-20 36-45 36H35Z"/>
                    <path fill="#fff" fill-opacity=".52" d="M37 91c5-25 26-43 53-43 23 0 43 13 52 33 8-7 18-11 29-11 16 0 30 9 37 23-10-8-22-12-36-12-12 0-22 4-31 11-13-19-33-29-56-29-20 0-37 10-48 28Z"/>
                </svg>
            </span>
            <span class="day-cloud day-cloud--two">
                <svg viewBox="0 0 390 165" focusable="false">
                    <defs><linearGradient id="cloud-mid" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".48" stop-color="#f8fcff"/><stop offset="1" stop-color="#bae6fd" stop-opacity=".78"/></linearGradient></defs>
                    <path fill="url(#cloud-mid)" d="M38 141C16 141 0 126 0 107s17-35 39-35c4-30 29-52 60-52 27 0 51 18 59 44 9-10 22-16 36-16 25 0 45 20 46 46 27 1 48 18 48 40 0 23-23 42-51 42H38Z"/>
                    <path fill="#fff" fill-opacity=".55" d="M39 99c6-25 29-43 59-43 25 0 47 15 57 37 9-9 22-14 36-14 19 0 36 12 43 29-12-10-27-15-44-15-14 0-27 5-37 14-14-21-35-32-60-32-22 0-41 9-54 24Z"/>
                </svg>
            </span>
            <span class="day-cloud day-cloud--three">
                <svg viewBox="0 0 430 180" focusable="false">
                    <defs><linearGradient id="cloud-near" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".48" stop-color="#f8fcff"/><stop offset="1" stop-color="#bae6fd" stop-opacity=".76"/></linearGradient></defs>
                    <path fill="url(#cloud-near)" d="M43 153C18 153 0 136 0 114s20-41 45-41c5-35 33-60 68-60 31 0 58 20 68 51 10-12 25-19 41-19 29 0 52 23 53 53 30 1 54 20 54 45 0 26-26 47-57 47H43Z"/>
                    <path fill="#fff" fill-opacity=".56" d="M45 106c7-30 33-51 67-51 29 0 54 18 65 43 11-11 25-17 41-17 22 0 41 14 49 34-14-12-31-18-51-18-16 0-31 6-43 17-15-24-40-37-68-37-25 0-47 10-60 29Z"/>
                </svg>
            </span>
            <div class="day-birds">
                <span class="day-bird day-bird--one"><svg viewBox="0 0 28 14"><path class="bird-wing bird-wing--left" d="M14 9C10 5 7 3 2 4"/><path class="bird-wing bird-wing--right" d="M14 9c4-4 7-6 12-5"/></svg></span>
                <span class="day-bird day-bird--two"><svg viewBox="0 0 28 14"><path class="bird-wing bird-wing--left" d="M14 9C10 5 7 3 2 4"/><path class="bird-wing bird-wing--right" d="M14 9c4-4 7-6 12-5"/></svg></span>
                <span class="day-bird day-bird--three"><svg viewBox="0 0 28 14"><path class="bird-wing bird-wing--left" d="M14 9C10 5 7 3 2 4"/><path class="bird-wing bird-wing--right" d="M14 9c4-4 7-6 12-5"/></svg></span>
            </div>
        </div>
    </div>
    <header class="site-header site-shell">
        <a class="site-brand" href="#home" aria-label="<?= h($info['full_name'] ?? 'Reece Henri A. Martinez') ?> home">
            <span class="site-brand__mark">RM</span>
            <span><strong>Portfolio</strong><small>STUDENT DEVELOPER</small></span>
        </a>
        <nav class="site-nav" id="primaryNav" aria-label="Main navigation">
            <a data-page-link class="active" href="#home" aria-current="location">Home</a>
            <a data-page-link href="#about">About</a>
            <a data-page-link href="#projects">Projects</a>
            <a data-page-link href="#contact">Contact</a>
        </nav>
        <div class="site-header__actions">
            <div class="floating-controls">
                <button class="sky-toggle" id="skyToggle" type="button" aria-label="Switch to Morning Sky">
                    <svg class="sky-toggle__moon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.2 15.1A8.4 8.4 0 0 1 8.9 3.8 8.7 8.7 0 1 0 20.2 15.1Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <svg class="sky-toggle__sun" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    <span id="skyToggleLabel">Night Sky</span>
                </button>
                <button class="sound-toggle" id="soundToggle" type="button" aria-label="Enable sound effects" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 10v4h3l4 3V7l-4 3H4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M15 9.5a4 4 0 0 1 0 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path class="sound-muted-mark" d="m16 8 5 8m0-8-5 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <span id="soundToggleLabel">Sound OFF</span>
                </button>
            </div>
            <button class="menu-toggle" id="menuToggle" type="button" aria-controls="primaryNav" aria-expanded="false" aria-label="Open navigation menu">
                <span></span><span></span>
            </button>
        </div>
    </header>
    <div class="cursor-aura" id="cursorAura" aria-hidden="true">
        <span class="cursor-aura__ring cursor-aura__ring--outer"></span>
        <span class="cursor-aura__ring cursor-aura__ring--inner"></span>
        <span class="cursor-aura__glow"></span>
    </div>

    <main>
        <section class="hero site-shell" id="home">
            <div class="hero-copy" data-reveal>
                <p class="eyebrow">Full-Stack Web Developer</p>
                <p class="availability-badge" role="status"><span class="availability-dot"></span>Available for Internship / Projects</p>
                <h1><span>Turning practical ideas</span><span class="hero-emphasis">into useful web systems.</span></h1>
                <p class="hero-bio"><?= h($heroBio) ?></p>
                <?php if ($featuredSkills): ?>
                    <div class="hero-skill-list" aria-label="Core technologies">
                        <span class="hero-skill-list__label">CORE TOOLKIT</span>
                        <?php foreach ($featuredSkills as $skillName): ?>
                            <span class="hero-skill-chip"><?= h($skillName) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="hero-actions">
                    <a class="button primary" href="#projects" data-page-link>Explore Portfolio <span aria-hidden="true">↗</span></a>
                    <a class="button" href="#about" data-page-link>About Me <span aria-hidden="true">↓</span></a>
                    <?php if ($resumeHref !== ''): ?>
                        <a class="button" href="<?= h($resumeHref) ?>" download>Download Resume <span aria-hidden="true">↓</span></a>
                    <?php endif; ?>
                    <button class="button" type="button" data-open-contact>Message Me <span aria-hidden="true">↗</span></button>
                </div>
            </div>
            <figure class="hero-portrait" data-reveal>
                <img class="hero-portrait__image" src="assets/images/reece-cutout.png" alt="Portrait of <?= h($info['full_name'] ?? 'Reece Henri A. Martinez') ?>" decoding="async">
            </figure>
            <a class="hero-scroll" href="#about" aria-label="Scroll to About section">
                <span>SCROLL TO EXPLORE</span><span aria-hidden="true">↓</span>
            </a>
        </section>

        <section class="section site-shell layout-section" id="about" aria-labelledby="about-title">
            <div class="section__grid">
                <header class="section-rail" data-reveal>
                    <p class="section-kicker">01 / PROFILE</p>
                    <h2 id="about-title">About</h2>
                    <p>Who I am, where I study, and how I’m growing as a developer.</p>
                </header>
                <div class="section__body">
                    <div class="about-overview">
                        <div class="about-overview-grid">
                            <article class="about-story" data-reveal>
                                <p class="section-kicker">THE PERSON BEHIND THE WORK</p>
                                <h3><?= h($info['full_name'] ?? 'Reece Henri A. Martinez') ?></h3>
                                <p class="about-role"><?= h($info['title'] ?? '3rd Year BSIT Student | Full-Stack Web Developer') ?></p>
                                <p class="about-bio"><?= h($info['bio'] ?? '') ?></p>
                                <div class="hero-actions">
                                    <button class="button primary" type="button" data-open-contact>Let’s connect <span aria-hidden="true">↗</span></button>
                                    <?php if ($resumeHref !== ''): ?>
                                        <a class="button" href="<?= h($resumeHref) ?>" download>Download Resume <span aria-hidden="true">↓</span></a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                        <div class="about-stats" aria-label="Portfolio overview">
                            <div><strong><?= count($projects) ?></strong><span>Selected projects</span></div>
                            <div><strong><?= count($skills) ?></strong><span>Tools & skills</span></div>
                            <div><strong><?= count($certifications) ?></strong><span>Learning milestones</span></div>
                        </div>
                    </div>
                    <section class="about-journey" id="journey" aria-labelledby="journey-title">
                        <div class="subsection-head" data-reveal>
                            <div><p class="section-kicker">MY JOURNEY</p><h3 id="journey-title">Growing through every step.</h3></div>
                            <p>My academic path and hands-on milestones, side by side.</p>
                        </div>
                        <div class="journey-grid">
                            <section class="journey-panel" id="education" aria-labelledby="education-title" data-reveal>
                                <div class="journey-panel__heading">
                                    <span class="journey-panel__index" aria-hidden="true">01</span>
                                    <div><p class="section-kicker">ACADEMIC PATH</p><h4 id="education-title">Education</h4></div>
                                </div>
                                <div class="timeline">
                                    <?php foreach ($educationEntries as $row): ?>
                                        <article class="timeline-item">
                                            <span class="timeline-date"><?= h($row['date_range'] ?? '') ?></span>
                                            <h5><?= h($row['role_or_degree'] ?? '') ?></h5>
                                            <p class="timeline-place"><?= h($row['company_or_school'] ?? '') ?></p>
                                            <p><?= h($row['description'] ?? '') ?></p>
                                        </article>
                                    <?php endforeach; ?>
                                    <?php if (!$educationEntries): ?><p class="empty-state">Education details are coming soon.</p><?php endif; ?>
                                </div>
                            </section>
                            <section class="journey-panel" id="experience" aria-labelledby="experience-title" data-reveal>
                                <div class="journey-panel__heading">
                                    <span class="journey-panel__index" aria-hidden="true">02</span>
                                    <div><p class="section-kicker">WORK &amp; MILESTONES</p><h4 id="experience-title">Experience</h4></div>
                                </div>
                                <div class="timeline">
                                    <?php foreach ($experienceEntries as $row): ?>
                                        <article class="timeline-item">
                                            <span class="timeline-date"><?= h($row['date_range'] ?? '') ?></span>
                                            <h5><?= h($row['role_or_degree'] ?? '') ?></h5>
                                            <p class="timeline-place"><?= h($row['company_or_school'] ?? '') ?></p>
                                            <?php if (trim((string)($row['description'] ?? '')) !== ''): ?>
                                                <p><?= h($row['description']) ?></p>
                                            <?php endif; ?>
                                        </article>
                                    <?php endforeach; ?>
                                    <?php if (!$experienceEntries): ?><p class="empty-state">Experience and milestones are coming soon.</p><?php endif; ?>
                                </div>
                            </section>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <section class="section site-shell layout-section" id="projects" aria-labelledby="projects-title">
            <div class="section__grid">
                <header class="section-rail" data-reveal>
                    <p class="section-kicker">02 / PORTFOLIO</p>
                    <h2 id="projects-title">Selected work</h2>
                    <p><?= count($projects) ?> academic and independent projects, plus the tools and learning behind them.</p>
                </header>
                <div class="section__body">
                    <div class="project-tools">
                <div class="project-filters" role="group" aria-label="Filter projects">
                    <button class="project-filter" type="button" data-project-filter="activities" aria-pressed="false">Class Activities</button>
                </div>
                <p class="project-filter-status" id="projectFilterStatus" role="status" aria-live="polite">Showing all <?= count($projects) ?> projects</p>
            </div>
                    <div class="project-grid">
                <?php foreach ($projects as $row): ?>
                    <?php
                    $projectImage = image_path($row['image_url'] ?? '', 'assets/images/project1.svg');
                    $projectLink = usable_project_link($row['project_link'] ?? '');
                    $isClassActivity = activity_project_link($projectLink) !== '';
                    $projectCategories = project_filter_categories($row['tech_stack'] ?? '', $projectLink);
                    $projectType = $isClassActivity ? 'Class activity' : (in_array('systems', $projectCategories, true) ? 'Web system' : (in_array('frontend', $projectCategories, true) ? 'Frontend build' : 'Selected project'));
                    ?>
                    <article class="project-card" data-reveal data-project-categories="<?= h(implode(' ', $projectCategories)) ?>">
                        <img class="project-image" src="<?= h($projectImage) ?>" alt="<?= h($row['project_title'] ?? 'Project') ?> preview" loading="lazy">
                        <div class="project-body">
                            <div class="project-title-row">
                                <h3><?= h($row['project_title'] ?? '') ?></h3>
                                <?php if ($projectLink !== ''): ?>
                                    <a class="project-link" href="<?= h($projectLink) ?>" target="_blank" rel="noopener noreferrer" aria-label="Open <?= h($row['project_title'] ?? 'project') ?>">↗</a>
                                <?php endif; ?>
                            </div>
                            <div class="tech-pills">
                                <?php foreach (array_filter(array_map('trim', explode('·', (string)($row['tech_stack'] ?? '')))) as $tech): ?>
                                    <span class="tech-pill"><?= h($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <p class="project-copy"><?= h($row['description'] ?? '') ?></p>
                            <div class="project-footer">
                                <span class="project-type-pill"><?= h($projectType) ?></span>
                                <div class="project-actions">
                                    <?php if ($isClassActivity): ?>
                                        <a class="text-button project-open-link" href="<?= h($projectLink) ?>" target="_blank" rel="noopener noreferrer">Open Project / Live Demo ↗</a>
                                    <?php endif; ?>
                                    <button class="text-button quick-view" type="button" data-title="<?= h($row['project_title'] ?? '') ?>" data-image="<?= h($projectImage) ?>" data-description="<?= h($row['description'] ?? '') ?>" data-stack="<?= h($row['tech_stack'] ?? '') ?>" data-link="<?= h($projectLink) ?>">Quick View ↗</button>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (!$projects): ?><p class="empty-state">Projects will appear here soon.</p><?php endif; ?>
                <p class="empty-state" id="projectFilterEmpty" role="status" aria-live="polite" hidden>No projects match this filter yet.</p>
            </div>

            <section class="portfolio-subsection" id="activities" aria-labelledby="activities-title">
                <div class="subsection-head">
                    <div><p class="section-kicker">ACTIVITIES</p><h3 id="activities-title">Beyond the code.</h3></div>
                    <p>Browse the Class Activities filter above to explore runnable coursework.</p>
                </div>
                <p class="activity-placeholder">Each activity opens in a new tab so you can try the original exercise directly.</p>
            </section>

            <section class="portfolio-subsection" id="certifications" aria-labelledby="certifications-title">
                <div class="subsection-head">
                    <div><p class="section-kicker">CONTINUED LEARNING</p><h3 id="certifications-title">Certificates.</h3></div>
                    <p>Courses and credentials supporting the skills I practice in my projects.</p>
                </div>
                <div class="cert-grid">
                    <?php foreach ($certifications as $row): ?>
                        <?php $credential = safe_link($row['credential_url'] ?? ''); ?>
                        <article class="cert-card spotlight" data-reveal>
                            <span class="cert-mark" aria-hidden="true">✳</span>
                            <h4><?= h($row['cert_title'] ?? '') ?></h4>
                            <p><?= h($row['issuer'] ?? '') ?> · <?= h($row['date_issued'] ?? '') ?></p>
                            <a href="<?= h($credential) ?>" target="_blank" rel="noopener noreferrer">Verify credential ↗</a>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$certifications): ?><p class="empty-state">Certifications will appear here soon.</p><?php endif; ?>
                </div>
            </section>

            <section class="portfolio-subsection" id="skills" aria-labelledby="skills-title">
                <div class="subsection-head">
                    <div><p class="section-kicker">TECH STACK</p><h3 id="skills-title">Tools I work with.</h3></div>
                    <p>A growing toolkit across frontend, backend, databases, and development tools.</p>
                </div>
                <div class="skill-groups">
                    <?php foreach ($skillsByCategory as $category => $categorySkills): ?>
                        <div class="skill-group">
                            <h4><?= h($category) ?></h4>
                            <ul>
                                <?php foreach ($categorySkills as $row): ?>
                                    <?php $proficiency = max(0, min(100, (int)($row['proficiency'] ?? 0))); ?>
                                    <li><span><?= h($row['skill_name'] ?? '') ?></span><span class="skill-level"><?= $proficiency ?>%</span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$skills): ?><p class="empty-state">Skills are being updated.</p><?php endif; ?>
                </div>
            </section>

            <section class="portfolio-subsection" id="services" aria-labelledby="services-title">
                <div class="subsection-head">
                    <div><p class="section-kicker">SERVICES</p><h3 id="services-title">What I can help with.</h3></div>
                    <p>Practical web work focused on useful interfaces and maintainable systems.</p>
                </div>
                <div class="services-grid">
                    <?php foreach ($services as $row): ?>
                        <article class="service-card" data-reveal>
                            <span class="service-icon"><?= h($iconMap[$row['icon_name'] ?? ''] ?? '✦') ?></span>
                            <h4><?= h($row['service_title'] ?? '') ?></h4>
                            <p><?= h($row['description'] ?? '') ?></p>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$services): ?><p class="empty-state">Services are being updated. Check back soon.</p><?php endif; ?>
                </div>
            </section>
                </div>
            </div>
        </section>

        <section class="section site-shell layout-section section--last" id="contact" aria-labelledby="contact-title">
            <div class="section__grid">
                <header class="section-rail" data-reveal>
                    <p class="section-kicker">03 / CONTACT</p>
                    <h2 id="contact-title">Let’s connect.</h2>
                    <p>Open to learning, internship, and project opportunities.</p>
                </header>
                <div class="contact-grid">
                <div class="contact-form-panel spotlight" data-reveal>
                    <p class="section-kicker">SEND A MESSAGE</p>
                    <h3>Let's make it meaningful.</h3>
                    <p class="contact-intro">Open to learning, collaboration, and thoughtful conversations.</p>
                    <form class="contact-form" id="contactInlineForm" action="index.php?action=contact" method="post">
                        <input type="hidden" name="csrf_token" value="<?= h($contactCsrfToken) ?>">
                        <div class="contact-form-grid">
                            <label class="contact-field"><span>Name</span><input type="text" name="sender_name" maxlength="100" autocomplete="name" required></label>
                            <label class="contact-field"><span>Email</span><input type="email" name="sender_email" maxlength="100" autocomplete="email" required></label>
                        </div>
                        <label class="contact-field"><span>Subject</span><input type="text" name="subject" maxlength="150" required></label>
                        <label class="contact-field"><span>Message</span><textarea name="message" rows="4" maxlength="5000" required></textarea></label>
                        <p class="contact-feedback" role="status" aria-live="polite"></p>
                        <button class="button primary contact-submit" type="submit">Send message <span aria-hidden="true">↗</span></button>
                    </form>
                </div>
                <aside class="contact-details spotlight" data-reveal>
                    <p class="section-kicker">CONNECT ELSEWHERE</p>
                    <h3>Say hello.</h3>
                    <p class="contact-location">Based in the Philippines · Open to internship and project opportunities.</p>
                    <?php if (!empty($info['email'])): ?>
                        <a class="contact-email" href="mailto:<?= h($info['email']) ?>"><?= h($info['email']) ?><span aria-hidden="true">↗</span></a>
                    <?php endif; ?>
                    <div class="contact-profile-links">
                        <?php if ($facebookHref !== ''): ?><a href="<?= h($facebookHref) ?>" target="_blank" rel="noopener noreferrer">Facebook ↗</a><?php endif; ?>
                        <?php if ($instagramHref !== ''): ?><a href="<?= h($instagramHref) ?>" target="_blank" rel="noopener noreferrer">Instagram ↗</a><?php endif; ?>
                        <?php if ($githubHref !== ''): ?><a href="<?= h($githubHref) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif; ?>
                    </div>
                </aside>
            </div>
            </div>
        </section>
    </main>

    <footer class="site-shell">
        <nav class="footer-social-bar" aria-label="Social and contact links">
            <a class="footer-social-link" href="mailto:<?= h($info['email'] ?? '') ?>">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="2.5" stroke="currentColor" stroke-width="1.5"/><path d="m5 7 7 5.5L19 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Email</span>
            </a>
            <button class="footer-social-copy" type="button" data-copy-email data-email="<?= h($info['email'] ?? '') ?>" aria-label="Copy email address">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="8" y="8" width="11" height="12" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span>Copy Email</span>
            </button>
            <button class="footer-social-copy footer-message-button" type="button" data-open-contact aria-label="Open the contact form">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5.5h16v13H4z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Message Me</span>
            </button>
            <?php if ($facebookHref !== ''): ?>
                <a class="footer-social-link" href="<?= h($facebookHref) ?>" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.45 21v-8.2h2.76l.42-3.2h-3.18V7.55c0-.93.26-1.56 1.59-1.56h1.7V3.13c-.3-.04-1.35-.13-2.57-.13-2.55 0-4.3 1.56-4.3 4.42v2.18H7v3.2h2.87V21h3.58Z"/></svg>
                    <span>Facebook</span>
                </a>
            <?php endif; ?>
            <?php if ($instagramHref !== ''): ?>
                <a class="footer-social-link" href="<?= h($instagramHref) ?>" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="17.5" cy="6.8" r="1" fill="currentColor"/></svg>
                    <span>Instagram</span>
                </a>
            <?php endif; ?>
            <?php if ($githubHref !== ''): ?>
                <a class="footer-social-link" href="<?= h($githubHref) ?>" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.56.1.76-.24.76-.54v-2.08c-3.1.67-3.76-1.31-3.76-1.31-.5-1.28-1.24-1.62-1.24-1.62-1.01-.69.08-.68.08-.68 1.12.08 1.71 1.15 1.71 1.15 1 .1.75 2.15 3.06 1.63.1-.72.39-1.2.7-1.48-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.95 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.56 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.53.23 2.67.11 2.95.72.78 1.15 1.78 1.15 3 0 4.29-2.61 5.24-5.1 5.52.4.35.75 1.02.75 2.06v3.06c0 .3.2.65.77.54A11.1 11.1 0 0 0 12 .9Z"/></svg>
                    <span>GitHub</span>
                </a>
            <?php endif; ?>
        </nav>
        <div class="footer-row">
            <span>© <?= date('Y') ?> · Made with intention.</span>
            <div class="footer-links"><a href="admin/login.php">Admin Portal</a></div>
        </div>
    </footer>

    <?php require __DIR__ . '/includes/public_contact_modal.php'; ?>
    <div class="toast" id="toast" role="status" aria-live="polite"></div>
    <div class="modal" id="projectModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-card">
            <button class="modal-close" type="button" aria-label="Close project details">×</button>
            <div class="project-preview-frame">
                <div class="preview-browser-bar">
                    <span class="preview-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <div class="preview-url-bar"><span class="preview-lock" aria-hidden="true">⌑</span><span id="modalAddress">Project preview</span></div>
                </div>
                <img src="" alt="" id="modalImage">
            </div>
            <h2 id="modalTitle"></h2>
            <div class="tech-pills" id="modalStack"></div>
            <p id="modalDescription"></p>
            <a class="button" href="#" id="modalLink" target="_blank" rel="noopener noreferrer">Open Project / Live Demo ↗</a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    <script src="assets/js/app.js?v=<?= h((string)filemtime(__DIR__ . '/assets/js/app.js')) ?>" defer></script>
</body>
</html>
