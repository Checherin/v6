<?php
require_once '../connect/connect.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - DEKKO</title>
    <link rel="stylesheet" href="../../styles/styles.css">
</head>
<body>
    <header>
        <h1>DEKKO: Личный кабинет администратора</h1>
    </header>

    <nav>
        <?php include '../../components/navigation/navigation.php'; ?>
    </nav>

    <main>
        <h2 style='text-align: center'>
            Добро пожаловать, <?php echo htmlentities($_COOKIE['login']) . '!'; ?>
        </h2>
        <p style='text-align: center'>Здесь админка.</p>
        
        <?php
            // Выводим таблицу всех заявок
            include 'requests_table.php';
        ?>
    </main>

    <footer>
        <p>&copy; 2025 DEKKO</p>
    </footer>
</body>
</html>