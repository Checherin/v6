<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея - DEKKO</title>
    <link rel="stylesheet" href="../../styles/styles.css">
</head>
<body>
    <header>
        <h1>Галерея наших работ</h1>
    </header>

    <nav>
        <?php include '../../components/navigation/navigation.php'; ?>
    </nav>

    <main>
        <h2>Наши работы</h2>
        <p>
            Добро пожаловать в нашу галерею, где каждое изображение рассказывает свою уникальную историю. 
            Мы с гордостью представляем вам лучшие работы, выполненные нашей командой DEKKO.
        </p>

        <h3>Примеры наших работ:</h3>
        <ul>
            <li>Современная кухня в стиле минимализм</li>
            <li>Уютная спальня с встроенным шкафом</li>
            <li>Детская комната с функциональной мебелью</li>
            <li>Кабинет с эргономичным столом</li>
            <li>Гостиная в классическом стиле</li>
            <li>Прихожая с вместительными шкафами</li>
        </ul>

        <p style="color: #666;">
            Изображения загружаются из папки application/photo/gallery/
        </p>
    </main>

    <footer>
        <p>&copy; 2025 DEKKO. Мебель на заказ.</p>
    </footer>
</body>
</html>