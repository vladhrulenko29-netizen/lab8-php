<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Лабораторна робота №8', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav class="container">
        <a href="index.php">Анкета</a>
        <a href="jokes.php">Жарти</a>
        <a href="characters.php">Персонажі</a>
        <a href="api.php">REST API (ЛР8)</a>
        <a href="json.php" target="_blank">JSON анкет</a>
        <a href="preview.php">Preview анкет</a>
        <a href="admin.php">Адмін</a>
    </nav>
</header>