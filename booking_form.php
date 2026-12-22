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

require_once __DIR__ . '/includes/auth.php';
requireLogin();

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$title = 'Tempahan';
$errors = [];
$courtId = '';
$date = '';
$startTime = '';
$hours = '';

$preferredCourt = (string) filter_input(INPUT_COOKIE, 'preferred_court');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($courts[$preferredCourt])) {
    $courtId = $preferredCourt;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courtId = (string) filter_input(INPUT_POST, 'courtId');
    $date = (string) filter_input(INPUT_POST, 'date');
    $startTime = (string) filter_input(INPUT_POST, 'startTime');
    $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4],
    ]);

    if (!isset($courts[$courtId])) {
        $errors[] = 'Sila pilih gelanggang yang sah.';
    }

    $dateObject = DateTime::createFromFormat('Y-m-d', $date);
    if ($dateObject === false || $dateObject->format('Y-m-d') !== $date) {
        $errors[] = 'Tarikh tidak sah.';
    } elseif ($date < date('Y-m-d')) {
        $errors[] = 'Tarikh tidak boleh pada masa lalu.';
    }

    if (!preg_match('/^(0[8-9]|1\d|2[0-1]):00$/', $startTime)) {
        $errors[] = 'Masa mula mesti jam penuh antara 08:00 hingga 21:00.';
    }

    if ($hours === false || $hours === null) {
        $errors[] = 'Bilangan jam mesti 1 hingga 4.';
    }

    if ($errors === []) {
        try {
            $fee = FeeCalculator::calculateBookingFee($courtId, $startTime, (int) $hours);
                       $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'date' => $date,
                'startTime' => $startTime,
                'hours' => (int) $hours,
                'fee' => $fee,
            ];
            setcookie('preferred_court', $courtId, [
                'expires' => time() + 60 * 60 * 24 * 30,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            header('Location: cart.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            error_log('[' . date('Y-m-d H:i:s') . '] ' . $exception->getMessage() . PHP_EOL, 3, LOG_FILE);
            $errors[] = 'Tempahan tidak sah. Tempahan mesti tamat sebelum 22:00.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Tempah Gelanggang</h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endforeach; ?>

<form method="post">
    <label for="courtId" class="form-label">Gelanggang</label>
    <select id="courtId" name="courtId" class="form-select mb-3">
        <option value="">-- Pilih --</option>
        <?php foreach ($courts as $court): ?>
            <option value="<?= htmlspecialchars($court['id'], ENT_QUOTES, 'UTF-8') ?>"
                <?= $courtId === $court['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($court['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="date" class="form-label">Tarikh</label>
    <input type="date" id="date" name="date"
       class="form-control mb-3"
       value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">

    <label for="startTime" class="form-label">Masa mula (cth. 16:00)</label>
    <input type="text" id="startTime" name="startTime" class="form-control mb-3"
           value="<?= htmlspecialchars($startTime, ENT_QUOTES, 'UTF-8') ?>">

       <label for="hours" class="form-label">Bilangan jam (1 hingga 4)</label>
    <input type="text" id="hours" name="hours" class="form-control mb-3"
           value="<?= htmlspecialchars((string) filter_input(INPUT_POST, 'hours'), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit" class="btn btn-primary w-100">Tambah Tempahan</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>