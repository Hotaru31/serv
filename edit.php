<?php
function editContact($pdo) {
    $message = '';//результат
    $button = 'Сохранить';

    $stmt = $pdo->query("SELECT id, lastname, firstname FROM contacts ORDER BY lastname, firstname");//список все контактов
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$contacts) return '<p>Контактов нет для редактирования.</p>';

    $current_id = isset($_GET['id']) ? (int)$_GET['id'] : $contacts[0]['id'];//текущая запись

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { // форма отправки изменений
        $id = (int)$_POST['id'];
        try {
            $stmt = $pdo->prepare("UPDATE contacts SET
                lastname=?, firstname=?, middlename=?, gender=?, birthdate=?, phone=?, address=?, email=?, comment=?
                WHERE id=?");
            $stmt->execute([
                $_POST['surname'] ?? '',
                $_POST['name'] ?? '',
                $_POST['lastname'] ?? '',
                $_POST['gender'] ?? '',
                $_POST['date'] ?? null,
                $_POST['phone'] ?? '',
                $_POST['location'] ?? '',
                $_POST['email'] ?? '',
                $_POST['comment'] ?? '',
                $id
            ]);
            $message = '<p style="color:green;">Запись обновлена</p>';
        } catch (PDOException $e) {
            $message = '<p style="color:red;">Ошибка: запись не обновлена</p>';
        }
        $current_id = $id;
    }

    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id=?");//вывод информации контанка
    $stmt->execute([$current_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) return '<p>Контакт не найден.</p>';
    ?>
    <h2>Редактирование записи</h2>
    <?= $message; ?>
    <div style="margin-bottom:15px;">
        <?php foreach ($contacts as $c):
            $style = ($c['id'] == $current_id) ? 'font-weight:bold; color:blue;' : '';
        ?>
            <a href="index.php?action=edit&id=<?= $c['id']; ?>" style="<?= $style; ?>">
                <?= $c['lastname'] ?> <?= $c['firstname'] ?>
            </a>
        <?php endforeach; ?>
    </div>
    <form name="form_add" method="post">
        <div class="column">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <div class="add">
                <label>Фамилия</label>
                <input type="text" name="surname" value="<?= $row['lastname']; ?>">
            </div>
            <div class="add">
                <label>Имя</label>
                <input type="text" name="name" value="<?= $row['firstname']; ?>">
            </div>
            <div class="add">
                <label>Отчество</label>
                <input type="text" name="lastname" value="<?= $row['middlename']; ?>">
            </div>
            <div class="add">
                <label>Пол</label>
                <select name="gender">
                    <option value='<?= $row['gender']; ?>'><?= $row['gender']; ?></option>
                    <option value="мужской">мужской</option>
                    <option value="женский">женский</option>
                </select>
            </div>
            <div class="add">
                <label>Дата рождения</label>
                <input type="date" name="date" value="<?= $row['birthdate']; ?>">
            </div>
            <div class="add">
                <label>Телефон</label>
                <input type="text" name="phone" value="<?= $row['phone']; ?>">
            </div>
            <div class="add">
                <label>Адрес</label>
                <input type="text" name="location" value="<?= $row['address']; ?>">
            </div>
            <div class="add">
                <label>Email</label>
                <input type="email" name="email" value="<?= $row['email']; ?>">
            </div>
            <div class="add">
                <label>Комментарий</label>
                <textarea name="comment"><?= $row['comment']; ?></textarea>
            </div>
            <button type="submit" name="button" class="form-btn"><?= $button; ?></button>
        </div>
    </form>
<?php
}
?>
