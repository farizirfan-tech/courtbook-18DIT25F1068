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

$title = 'Troli';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $removeIndex = filter_input(INPUT_POST, 'removeIndex', FILTER_VALIDATE_INT);
    if ($removeIndex !== false && $removeIndex !== null && isset($_SESSION['cart'][$removeIndex])) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$totalFee = 0.0;

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Troli Tempahan</h1>

<?php if ($cart === []): ?>
    <div class="alert alert-info">Troli kosong.</div>
<?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Gelanggang</th>
                <th>Tarikh</th>
                <th>Masa</th>
                <th>Jam</th>
                <th>Yuran (RM)</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $index => $booking): ?>
                <?php $totalFee += $booking['fee']; ?>
                <tr>
                    <td><?= htmlspecialchars($booking['courtName'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($booking['startTime'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $booking['hours'] ?></td>
                    <td><?= number_format($booking['fee'], 2) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="removeIndex" value="<?= (int) $index ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Buang</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Jumlah</th>
                <th colspan="2">RM<?= number_format($totalFee, 2) ?></th>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<a href="booking_form.php" class="btn btn-primary">Tambah Tempahan</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>