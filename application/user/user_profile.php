<?php
require_once '../connect/connect.php';
require_once '../../components/forms/form_request.php';
require_once '../processing_form/requests/process_create_request.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - DEKKO</title>
    <link rel="stylesheet" href="../../styles/styles.css">
</head>
<body>
    <header>
        <h1>DEKKO: Личный кабинет пользователя</h1>
    </header>

    <nav>
        <?php include '../../components/navigation/navigation.php'; ?>
    </nav>

    <main>
        <h2 style='text-align: center'>
            Добро пожаловать, 
            <?php echo htmlentities($_COOKIE['login']) . '!'; ?>
        </h2>
        
        <?php
            // Выводим форму для создания заявки
            form_request();
            
            // Выводим сообщения об ошибках/успехе
            if (isset($error_request)) {
                echo $error_request;
            }
            if (isset($success_request)) {
                echo $success_request;
            }
            
            // Выводим таблицу заявок пользователя
            include 'my_requests.php';
        ?>
    </main>

    <footer>
        <p>&copy; 2025 DEKKO</p>
    </footer>
</body>
</html>