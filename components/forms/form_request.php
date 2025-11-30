<?php
// Форма создания заявки
function form_request() {
    echo '
<h1 align="center">Форма добавления заявки</h1>
<form style="display:flex; flex-direction:column; align-items:center; gap:10px; margin-top:20px;" method="post">
    <input style="width:63%" type="text" name="phone" required placeholder="Телефон">
    <input style="width:63%" type="text" name="address" required placeholder="Адрес">
    <select name="furniture_type" required>
        <option value="" disabled selected hidden>Тип мебели</option>
        <option value="Кухня">Кухня</option>
        <option value="Спальня">Спальня</option>
        <option value="Гостиная">Гостиная</option>
        <option value="Прихожая">Прихожая</option>
        <option value="Детская">Детская</option>
        <option value="Кабинет">Кабинет</option>
    </select>
    <select name="material" required>
        <option value="" disabled selected hidden>Материал</option>
        <option value="ДСП">ДСП</option>
        <option value="МДФ">МДФ</option>
        <option value="Массив дерева">Массив дерева</option>
        <option value="Шпон">Шпон</option>
    </select>
    <textarea style="width:63%" name="comment" placeholder="Комментарий (необязательно)"></textarea>
    <button type="submit">Отправить заявку</button>
</form>
    ';
}

echo '<link rel="stylesheet" href="../../styles/forms.css">';