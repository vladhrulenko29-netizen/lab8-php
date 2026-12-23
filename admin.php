<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Адмін-панель';
$activePage = 'admin';
$authError = null;

if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if (($_POST['login'] ?? '') === ADMIN_LOGIN && ($_POST['password'] ?? '') === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $authError = 'Невірний логін або пароль.';
}
$isLoggedIn = !empty($_SESSION['is_admin']);
if ($isLoggedIn && isset($_GET['export'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="all_surveys_export.json"');
    echo json_encode(getAllSurveys(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_file'])) {
    deleteSurvey($_POST['delete_file']);
    header('Location: admin.php');
    exit;
}
include __DIR__ . '/templates/header.php';
?>
<?php if (!$isLoggedIn): ?>
    <div class="card">
        <h2>Вхід (admin / 12345)</h2>
        <?php if ($authError): ?><div class="alert alert-error"><?= htmlspecialchars($authError) ?></div><?php endif; ?>
        <form method="POST" action="admin.php">
            <div class="form-group"><label>Логін</label><input type="text" name="login" required></div>
            <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
            <button type="submit" class="btn">Увійти</button>
        </form>
    </div>
<?php else: ?>
    <?php $surveys = getAllSurveys(); ?>
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h2>Анкети (<?= count($surveys) ?>)</h2>
            <div>
                <a href="admin.php?export=1" class="btn btn-secondary">Експорт JSON</a>
                <a href="admin.php?logout=1" class="btn btn-danger">Вийти</a>
            </div>
        </div>
        <?php foreach ($surveys as $s): ?>
            <div class="survey-item">
                <div class="survey-meta">
                    <span><strong><?= htmlspecialchars($s['name']) ?></strong> (<?= htmlspecialchars($s['email']) ?>)</span>
                    <span><?= htmlspecialchars($s['submitted_at']) ?></span>
                </div>
                <p>Мова: <?= htmlspecialchars($s['answers']['language'] ?? '') ?> | Досвід: <?= htmlspecialchars($s['answers']['experience'] ?? '') ?></p>
                <p>Напрямок: <?= htmlspecialchars($s['answers']['framework'] ?? '') ?> | Мета: <?= htmlspecialchars($s['answers']['goal'] ?? '') ?></p>
                <form method="POST" action="admin.php" style="margin-top:8px;">
                    <input type="hidden" name="delete_file" value="<?= htmlspecialchars($s['filename']) ?>">
                    <button type="submit" class="btn btn-danger">Видалити</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
