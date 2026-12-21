<?php
// includes/header.php
// Подключается из index.php после обработки запроса и загрузки данных
// $pageTitle, $metaDescription, $ogTitle, $ogDescription, $ogImage, $ogUrl, $ogType
// могут быть заданы в подключаемой странице (pages/*.php)
// Если не заданы — используются значения по умолчанию.

$siteName = 'Дентал Плюс';
$defaultTitle = 'Стоматологическая клиника «Дентал Плюс» в Москве';
$defaultDescription = 'Современная стоматология полного цикла: терапия, хирургия, имплантация, ортодонтия и эстетика. Онлайн-запись 24/7, прозрачные цены, гарантия.';

$ogTitleFinal = $ogTitle ?? $pageTitle ?? $defaultTitle;
$ogDescriptionFinal = $ogDescription ?? $metaDescription ?? $defaultDescription;
$ogImageFinal = $ogImage ?? 'http://localhost/clinic/og-preview.jpg';
$ogUrlFinal = $ogUrl ?? 'http://localhost/clinic/index.php';
$ogTypeFinal = $ogType ?? 'website';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle ?? $defaultTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription ?? $defaultDescription); ?>">

    <!-- Open Graph разметка -->
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitleFinal); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescriptionFinal); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImageFinal); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?php echo htmlspecialchars($ogUrlFinal); ?>">
    <meta property="og:type" content="<?php echo htmlspecialchars($ogTypeFinal); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">

    <!-- Twitter Card разметка -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitleFinal); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescriptionFinal); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImageFinal); ?>">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ВЕРХНЯЯ ПОЛОСА -->
<div class="top-bar">
    <div class="container">
        <div class="top-contacts">
            <span>Москва, ул. Примерная, 10</span>
            <a href="tel:+74951234567">+7 (495) 123-45-67</a>
            <a href="mailto:info@dental-plus.ru">info@dental-plus.ru</a>
            <span>Ежедневно 09:00–21:00</span>
        </div>
        <div>
            <a href="index.php?page=login">Личный кабинет</a>
        </div>
    </div>
</div>

<!-- ШАПКА -->
<header>
    <div class="container header-main">
        <a href="index.php" class="logo">Дентал <span>Плюс</span></a>

        <nav class="main-nav" aria-label="Основная навигация">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="index.php?page=services">Услуги</a></li>
                <li><a href="index.php?page=prices">Цены</a></li>
                <li><a href="index.php?page=doctors">Врачи</a></li>
                <li><a href="index.php?page=about">О клинике</a></li>
                <li><a href="index.php?page=article-implant">Статья</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="index.php?page=booking" class="btn btn-cta">Записаться онлайн</a>
        </div>
    </div>
</header>