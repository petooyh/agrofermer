<?php
// admin/requests.php
// Список заявок из БД, доступен только авторизованным сотрудникам.

session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth_check.php';

$pdo = getPDO();

// помечаем заявку прочитанной
if (isset($_GET['mark_read']) && ctype_digit($_GET['mark_read'])) {
    $stmt = $pdo->prepare('UPDATE requests SET is_read = 1 WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['mark_read']]);
    header('Location: requests.php');
    exit;
}

// удаление заявки (с проверкой CSRF-токена, чтобы ссылку нельзя было дёрнуть со стороннего сайта)
if (isset($_GET['delete']) && ctype_digit($_GET['delete']) && csrf_check($_GET['token'] ?? '')) {
    $stmt = $pdo->prepare('DELETE FROM requests WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['delete']]);
    header('Location: requests.php');
    exit;
}

// постраничная навигация, чтобы не выводить сразу всю таблицу
$perPage = 20;
$page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$total = (int)$pdo->query('SELECT COUNT(*) FROM requests')->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare('SELECT * FROM requests ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$requests = $stmt->fetchAll();

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Заявки — админ-панель Агрофермер</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="container admin-header-inner">
        <span>Агрофермер · панель заявок</span>
        <div class="admin-header-right">
            <span>Вы вошли как: <strong><?php echo safe($_SESSION['admin_login']); ?></strong></span>
            <a href="logout.php" class="admin-logout">Выйти</a>
        </div>
    </div>
</header>

<main class="container admin-content">
    <h1>Заявки с сайта (<?php echo (int)$total; ?>)</h1>

    <?php if (empty($requests)): ?>
        <p>Пока нет заявок.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Имя</th>
                    <th>Телефон</th>
                    <th>E-mail</th>
                    <th>Сообщение</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $row): ?>
                    <tr class="<?php echo $row['is_read'] ? '' : 'row-unread'; ?>">
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo safe($row['name']); ?></td>
                        <td><a href="tel:<?php echo safe($row['phone']); ?>"><?php echo safe($row['phone']); ?></a></td>
                        <td><?php echo $row['email'] ? safe($row['email']) : '—'; ?></td>
                        <td class="msg-cell"><?php echo $row['message'] ? nl2br(safe($row['message'])) : '—'; ?></td>
                        <td><?php echo safe(date('d.m.Y H:i', strtotime($row['created_at']))); ?></td>
                        <td class="actions-cell">
                            <?php if (!$row['is_read']): ?>
                                <a href="?mark_read=<?php echo (int)$row['id']; ?>">Прочитано</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo (int)$row['id']; ?>&amp;token=<?php echo safe($csrfToken); ?>"
                               onclick="return confirm('Удалить заявку?');" class="admin-delete-link">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <nav class="admin-pagination" aria-label="Страницы">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo $i === $page ? 'current' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</main>

</body>
</html>
