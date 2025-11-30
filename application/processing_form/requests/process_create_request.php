<?php
// Обработка создания заявки (код как в finishWork)
if (isset($_POST['phone']) && isset($_POST['address']) && isset($_POST['furniture_type']) && isset($_POST['material'])) {
    $dbh = $conn->prepare("SELECT * FROM requests WHERE address = :address");

    $dbh->execute([
        'address' => htmlentities($_POST['address'])
    ]);

    if ($dbh->rowCount() > 0) {
        $error_request = "<p align='center' style='color: red;'>Заявка на этот адрес уже существует!</p>";
    } else {
        $name = htmlentities($_COOKIE['login']);

        $dbh = $conn->prepare("INSERT INTO requests (phone, address, furniture_type, material, status, comment, name)
                               VALUES (:phone, :address, :furniture_type, :material, :status, :comment, :name)");

        $dbh->execute([
            'phone'          => htmlentities($_POST['phone']),
            'address'        => htmlentities($_POST['address']),
            'furniture_type' => htmlentities($_POST['furniture_type']),
            'material'       => htmlentities($_POST['material']),
            'status'         => 1,
            'comment'        => htmlentities($_POST['comment']),
            'name'           => $name,
        ]);

        $success_request = "<p align='center' style='color: green;'>Заявка успешно создана!</p>";
    }
}

echo "<link rel='stylesheet' href='../../../styles/styles.css'>";