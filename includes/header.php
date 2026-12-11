<?php
$pageTitle = $pageTitle ?? 'Books for every reader';
$active = $active ?? '';
$searchValue = $_GET['q'] ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> · Online Book Store</title>
    <meta name="description" content="Hand-picked books delivered to your door. Pay cash on delivery and track your order with your phone number.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=2">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%239a3412'/><path d='M9 23V9.5A1.5 1.5 0 0 1 10.5 8H23v13H11a2 2 0 0 0 0 4h12' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>">
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="Online Book Store home">
            <span class="brand-mark"><?= icon('book') ?></span>
            <span class="brand-name">Online Book Store</span>
        </a>

        <form class="header-search" action="index.php" method="get" role="search">
            <?= icon('search') ?>
            <label class="sr-only" for="header-q">Search books</label>
            <input id="header-q" type="search" name="q" placeholder="Search by title or author" value="<?= h($searchValue) ?>" autocomplete="off">
        </form>

        <nav class="main-nav" aria-label="Main">
            <a href="index.php#shop" <?= $active === 'shop' ? 'aria-current="page"' : '' ?>>Shop</a>
            <a href="index.php#about">About</a>
            <a href="index.php#contact">Contact</a>
            <a class="nav-track" href="track.php" aria-label="Track order"<?= $active === 'track' ? 'aria-current="page"' : '' ?>>
                <?= icon('truck') ?><span>Track order</span>
            </a>
        </nav>
    </div>
</header>
