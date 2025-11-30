<?php
require_once '../connect/connect.php';
require_once '../../components/forms/form_authorization.php';
require_once '../processing_form/auth/process_auth.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация - DEKKO</title>
    <link rel="stylesheet" href="../../styles/styles.css">
</head>
<body>
    <header>
        <h1>DEKKO: Авторизация</h1>
    </header>

    <nav>
        <?php include '../../components/navigation/navigation.php'; ?>
    </nav>

    <main>
        <?php
            // Выводим форму авторизации
            form_authorization();
            // Выводим ошибку если есть
            if (isset($error_auth)) {
                echo $error_auth;
            }
        ?>
    </main>

    <footer>
        <p>&copy; 2025 DEKKO</p>
    </footer>
</body>
</html>