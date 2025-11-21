<?php
function addContact($pdo) {
    $message = ''; //вывод результат
    $row = [
        'surname' => '',
        'name' => '',
        'lastname' => '',
        'gender' => '',
        'date' => '',
        'phone' => '',
        'location' => '',
        'email' => '',
        'comment' => ''
    ];
    $button = 'Добавить';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { //проверка формы
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts
                (lastname, firstname, middlename, gender, birthdate, phone, address, email, comment)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([ //значения из бд
                $_POST['surname'] ?? '',
                $_POST['name'] ?? '',
                $_POST['lastname'] ?? '',
                $_POST['gender'] ?? '',
                $_POST['date'] ?? null,
                $_POST['phone'] ?? '',
                $_POST['location'] ?? '',
                $_POST['email'] ?? '',
                $_POST['comment'] ?? ''
            ]);
            $message = '<p style="color:green;">Запись добавлена</p>';
        } catch (PDOException $e) {
            $message = '<p style="color:red;">Ошибка: запись не добавлена</p>';
        }

        foreach ($row as $key => $val) {
            $row[$key] = $_POST[$key] ?? '';
        }
    }
    ?>
    <h2>Добавление новой записи</h2>
    <?= $message; ?>
    <form name="form_add" method="post">
        <div class="column">
            <div class="add">
                <label>Фамилия</label>
                <input type="text" name="surname" placeholder="Фамилия" value="<?= $row['surname']; ?>">
            </div>
            <div class="add">
                <label>Имя</label>
                <input type="text" name="name" placeholder="Имя" value="<?= $row['name']; ?>">
            </div>
            <div class="add">
                <label>Отчество</label>
                <input type="text" name="lastname" placeholder="Отчество" value="<?= $row['lastname']; ?>">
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
                <input type="date" name="date" value="<?= $row['date']; ?>">
            </div>
            <div class="add">
                <label>Телефон</label>
                <input type="text" name="phone" placeholder="Телефон" value="<?= $row['phone']; ?>">
            </div>
            <div class="add">
                <label>Адрес</label>
                <input type="text" name="location" placeholder="Адрес" value="<?= $row['location']; ?>">
            </div>
            <div class="add">
                <label>Email</label>
                <input type="email" name="email" placeholder="Email" value="<?= $row['email']; ?>">
            </div>
            <div class="add">
                <label>Комментарий</label>
                <textarea name="comment" placeholder="Краткий комментарий"><?= $row['comment']; ?></textarea>
            </div>
            <button type="submit" value="<?= $button; ?>" name="button" class="form-btn"><?= $button; ?></button>
        </div>
    </form>
<?php
}
?>
