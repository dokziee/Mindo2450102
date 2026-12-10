<?php
// Usage: set $page (home|about|learning|projects|contact) and $title before including.
$page  = $page  ?? 'home';
$title = $title ?? 'Abdulrahim B. Mindo';
$nav = [
    'home'     => ['index.php',    'home'],
    'about'    => ['about.php',    'about'],
    'learning' => ['learning.php', 'learning'],
    'projects' => ['projects.php', 'projects'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | Abdulrahim B. Mindo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shell">
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Home">
        <span class="brand-mark">A</span>
        <span class="brand-name">mindo<span class="dot">.</span></span>
    </a>
    <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
    <nav class="site-nav" id="site-nav">
        <?php foreach ($nav as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="<?= $page === $key ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
        <a href="contact.php" class="btn btn-primary nav-cta <?= $page === 'contact' ? 'is-current' : '' ?>">contact</a>
    </nav>
</header>
<main>
