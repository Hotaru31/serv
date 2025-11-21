<?php
function getMenu() {
    return '
    <nav>
        <ul>
            <li><a href="index.php?action=view">Просмотр</a></li>
            <li><a href="index.php?action=add">Добавление записи</a></li>
            <li><a href="index.php?action=edit">Редактирование записи</a></li>
            <li><a href="index.php?action=delete">Удаление записи</a></li>
        </ul>
    </nav>
    ';
}
?>
