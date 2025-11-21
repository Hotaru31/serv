<?php
function viewContacts($pdo) {
    $limit = 10;//лимит
    $page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;//текущая страница
    $offset = ($page-1)*$limit;

    $sort = $_GET['sort'] ?? 'id';
    $allowedSort = ['id','lastname','birthdate'];//сортировка
    if (!in_array($sort,$allowedSort)) $sort='id';

    $stmt = $pdo->query("SELECT COUNT(*) FROM contacts");//подсчет общего кол-во записей
    $total = $stmt->fetchColumn();
    $pages = ceil($total/$limit);

    $stmt = $pdo->prepare("SELECT * FROM contacts ORDER BY $sort ASC LIMIT :limit OFFSET :offset");//данные из базы
    $stmt->bindValue(':limit',$limit,PDO::PARAM_INT);
    $stmt->bindValue(':offset',$offset,PDO::PARAM_INT);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <h2>Записная книжка</h2>
    <?php if (!$contacts): ?>
        <p>Контактов нет.</p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th><a href="index.php?sort=lastname">Фамилия</a></th>
                <th>Имя</th>
                <th>Отчество</th>
                <th>Пол</th>
                <th><a href="index.php?sort=birthdate">Дата рождения</a></th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Email</th>
                <th>Комментарий</th>
            </tr>
            <?php foreach ($contacts as $c): //вывод строк таблицы?>
                <tr>
                    <td><?= htmlspecialchars($c['lastname']); ?></td>
                    <td><?= htmlspecialchars($c['firstname']); ?></td>
                    <td><?= htmlspecialchars($c['middlename']); ?></td>
                    <td><?= htmlspecialchars($c['gender']); ?></td>
                    <td><?= $c['birthdate']; ?></td>
                    <td><?= htmlspecialchars($c['phone']); ?></td>
                    <td><?= htmlspecialchars($c['address']); ?></td>
                    <td><?= htmlspecialchars($c['email']); ?></td>
                    <td><?= htmlspecialchars($c['comment']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php if ($pages>1): //страницы?>
            <div style="margin-top:10px;">
                <?php for($i=1;$i<=$pages;$i++): ?>
                    <a href="index.php?page=<?= $i ?>&sort=<?= $sort ?>" style="display:inline-block;padding:5px 10px;margin-right:5px;text-decoration:none;border:1px solid #ccc;"
                       onmouseover="this.style.border='2px solid black'" onmouseout="this.style.border='1px solid #ccc'"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php
}
?>
