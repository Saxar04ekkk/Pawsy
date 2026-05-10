<?php

$pdo = new PDO(
    "mysql:host=127.0.1.27;port=3306;dbname=Pawsy;charset=utf8mb4",
    "Pawsy",
    "Pawsy242625Aa!",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$title = $title ?? "Pawsy";
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title?></title>
    <link rel="icon" href="/src/img/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body <?php if (!empty($contact_success)) echo 'class="contact-success"'; ?>>
    <header class="nav">
        <div class="content">
            <div class="logo-section">
                <a href="index.php">
                    <img class="logo" src="src/img/logo.svg" alt="Pawsy logo">
                    <h1 class="company-name">Pawsy</h1>
                </a>
            </div>

            <img src="src/img/mobmenu.svg" alt="" class="menu-icon">

            <nav class="links">
                <img src="src/img/plus.svg" alt="" class="close-icon">
                <a href="index.php">Главная</a>
                <a href="services.php">Услуги</a>
                <a href="gallery.php">Галерея</a>
                <a class="active" href="form.php">Записаться</a>
            </nav>
        </div>
    </header>
