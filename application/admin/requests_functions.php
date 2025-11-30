<?php
// Функции управления заявками (код как в finishWork)

// Принять заявку
if (isset($_GET['request_approve'])) {
    $dbh = $conn->prepare("UPDATE requests SET status = 2 WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_approve'])]);
}

// Отклонить заявку
if (isset($_GET['request_reject'])) {
    $dbh = $conn->prepare("UPDATE requests SET status = 3 WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_reject'])]);
}

// Удалить заявку
if (isset($_GET['request_delete'])) {
    $dbh = $conn->prepare("DELETE FROM requests WHERE id = :id");
    $dbh->execute(['id' => htmlentities($_GET['request_delete'])]);
}