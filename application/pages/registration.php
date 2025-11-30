<?php
require_once '../connect/connect.php';
require_once '../../components/forms/form_registration.php';
require_once '../processing_form/reg/process_reg.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - DEKKO</title>
    <link rel="stylesheet" href="../../styles/styles.css">
</head>
<body>
    <header>
        <h1>DEKKO: Регистрация</h1>
    </header>

    <nav>
        <?php include '../../components/navigation/navigation.php'; ?>
    </nav>

    <main>
        <?php
            // Выводим форму регистрации
            form_registration();
            // Выводим ошибку если есть
            if (isset($error_reg)) {
                echo $error_reg;
            }
        ?>
    </main>

    <footer>
        <p>&copy; 2025 DEKKO</p>
    </footer>
</body>
</html>