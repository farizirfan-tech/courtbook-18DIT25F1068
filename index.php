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

use App\Booking\FeeCalculator;

$courts = require __DIR__ . '/data/courts.php';
$title = 'CourtBook';

// Contoh yuran: 3 jam dari 16:00 (merentas waktu puncak dan ada diskaun)
$sampleFee = 0.0;
$errorMessage = '';

try {
    $sampleFee = FeeCalculator::calculateBookingFee('C01', '16:00', 3);
} catch (InvalidArgumentException $exception) {
    error_log(
        '[' . date('Y-m-d H:i:s') . '] ' . $exception->getMessage() . PHP_EOL,
        3,
        LOG_FILE
    );
    $errorMessage = 'Maaf, yuran tidak dapat dikira. Sila semak tempahan anda.';
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Senarai Gelanggang</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Kadar Biasa (RM/jam)</th>
            <th>Kadar Puncak (RM/jam)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courts as $court): ?>
            <tr>
                <td><?= htmlspecialchars($court['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($court['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($court['type'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format($court['normalRate'], 2) ?></td>
                <td><?= number_format($court['peakRate'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($errorMessage !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
<?php else: ?>
    <div class="alert alert-info">
        Contoh yuran: Badminton A, 16:00 selama 3 jam =
        <strong>RM<?= number_format($sampleFee, 2) ?></strong>
        (termasuk jam puncak dan diskaun 10%)
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>