<?php
/*
Full Name: [Nama Penuh]
Student Reg. Number: [No. Pendaftaran]
Class: [Kelas]
Track & Group: [Track & Group]
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

const MAX_ATTEMPTS = 3;
const LOCK_SECONDS = 300; // 5 minit

$title = 'Log Masuk';
$error = '';
$info = '';
$remaining = 0;

if (isset($_SESSION['lockUntil']) && time() < $_SESSION['lockUntil']) {
    $remaining = $_SESSION['lockUntil'] - time();
} elseif (isset($_SESSION['lockUntil'])) {
    unset($_SESSION['lockUntil'], $_SESSION['failedAttempts']);
}

if (filter_input(INPUT_GET, 'status') === 'timeout') {
    $info = 'Sesi tamat kerana tidak aktif. Sila log masuk semula.';
} elseif (filter_input(INPUT_GET, 'status') === 'login') {
    $info = 'Sila log masuk dahulu.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $remaining === 0) {
    $email = (string) filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = (string) filter_input(INPUT_POST, 'password');
    $users = require __DIR__ . '/data/users.php';
    $user = $users[$email] ?? null;

    if ($user !== null && password_verify($password, $user['hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['failedAttempts'], $_SESSION['lockUntil']);
        $_SESSION['authenticated'] = true;
        $_SESSION['name'] = $user['name'];
        $_SESSION['lastActivity'] = time();
        header('Location: index.php');
        exit;
    }

    $_SESSION['failedAttempts'] = ($_SESSION['failedAttempts'] ?? 0) + 1;
    if ($_SESSION['failedAttempts'] >= MAX_ATTEMPTS) {
        $_SESSION['lockUntil'] = time() + LOCK_SECONDS;
        $remaining = LOCK_SECONDS;
    } else {
        $error = 'E-mel atau kata laluan salah.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Log Masuk</h1>

<?php if ($info !== ''): ?>
    <div class="alert alert-warning"><?= htmlspecialchars($info, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($remaining > 0): ?>
    <div class="alert alert-danger">
        Terlalu banyak percubaan gagal. Sila cuba lagi dalam
        <strong><?= intdiv($remaining, 60) ?> minit <?= $remaining % 60 ?> saat</strong>.
    </div>
<?php else: ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="email" class="form-label">E-mel</label>
        <input type="text" id="email" name="email" class="form-control mb-3">
        <label for="password" class="form-label">Kata laluan</label>
        <input type="password" id="password" name="password" class="form-control mb-3">
        <button type="submit" class="btn btn-primary w-100">Log Masuk</button>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>