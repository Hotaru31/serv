<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
//загрузка файлов
require_once 'menu.php';
require_once 'viewer.php';
require_once 'add.php';
require_once 'edit.php';
require_once 'delete.php';
//подключение
$host = 'localhost';
$dbname = 'contacts_db';
$user = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<p style='color:red;'>Ошибка подключения к базе данных: " . $e->getMessage() . "</p>");
}

echo getMenu();//вывод меню

$action = $_GET['action'] ?? 'view'; //вызываемые объекты

switch ($action) {
    case 'view':
        viewContacts($pdo);
        break;
    case 'add':
        addContact($pdo);
        break;
    case 'edit':
        editContact($pdo);
        break;
    case 'delete':
        deleteContact($pdo);
        break;
    default:
        echo "<p>Выберите действие в меню.</p>";
}
?>

</body>
</html>
