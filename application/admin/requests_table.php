<?php
// Таблица всех заявок (код как в finishWork)
include 'requests_functions.php';

$dbh = $conn->prepare("SELECT * FROM requests");
$dbh->execute([]);

if ($dbh->rowCount() > 0) {
    $requests = $dbh->fetchAll(PDO::FETCH_ASSOC);

    echo '<br>';
    echo '<h1 class="flex">Таблица заявок</h1>';
    echo '<div class="flex">';
    echo '<table>';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Тип мебели</th>
                <th>Материал</th>
                <th>Комментарий</th>
                <th>Статус</th>
                <th>Действия</th>
                <th>Удалить</th>
            </tr>
          </thead>';

    foreach ($requests as $req) {
        echo '<tr>';
        echo '<td>' . $req['id'] . '</td>';
        echo '<td>' . $req['name'] . '</td>';
        echo '<td>' . $req['phone'] . '</td>';
        echo '<td>' . $req['address'] . '</td>';
        echo '<td>' . $req['furniture_type'] . '</td>';
        echo '<td>' . $req['material'] . '</td>';
        echo '<td>' . $req['comment'] . '</td>';

        if ($req['status'] == 1) {
            echo '<td style="background:rgb(238, 255, 0)">В процессе</td>';
        } else if ($req['status'] == 2) {
            echo '<td style="background:rgb(78, 248, 90)">Принято</td>';
        } else if ($req['status'] == 3) {
            echo '<td style="background:rgb(252, 120, 120)">Отклонено</td>';
        } else {
            echo '<td>Неизвестно</td>';
        }

        echo '<td>
                <div class="button-container">
                    <a style="text-decoration:none" href="?request_approve=' . $req['id'] . '">
                        <button class="gbutton-container">Принять</button>
                    </a>
                    <a style="text-decoration:none" href="?request_reject=' . $req['id'] . '">
                        <button class="rbutton-container">Отклонить</button>
                    </a>
                </div>
              </td>';

        echo '<td>
                <a style="text-decoration:none" href="?request_delete=' . $req['id'] . '">
                    <button class="dbutton-container">Удалить</button>
                </a>
              </td>';

        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
    echo '<br>';
} else {
    echo '<br>';
    echo '<p style="text-align:center;">Заявки не найдены</p>';
}

echo "<link rel='stylesheet' href='../../styles/styles.css'>";