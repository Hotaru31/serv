<?php
function deleteContact($pdo) {
    $message = '';//результат

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id']; //запись которая будет удалена
        $stmt = $pdo->prepare("SELECT lastname FROM contacts WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            try {
                $stmt = $pdo->prepare("DELETE FROM contacts WHERE id=?");//удаление
                $stmt->execute([$id]);
                $message = "<p style='color:green;'>Запись с фамилией {$row['lastname']} удалена</p>";//вывод результата
            } catch (PDOException $e) {
                $message = "<p style='color:red;'>Ошибка: запись не удалена</p>";
            }
        } else {
            $message = "<p style='color:red;'>Контакт не найден</p>";
        }
    }

    $stmt = $pdo->query("SELECT id, lastname, firstname, middlename FROM contacts ORDER BY lastname, firstname");//список контактов
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <?= $message; ?>
    <?php if (!$contacts): ?>
        <p>Контактов нет для удаления.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($contacts as $c):
            $initials = mb_substr($c['firstname'],0,1) . '.' . (isset($c['middlename'][0]) ? mb_substr($c['middlename'],0,1) . '.' : '');
        ?>
            <li><a href="index.php?action=delete&id=<?= $c['id']; ?>"><?= $c['lastname'] ?> <?= $initials ?></a></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php
}
?>
