<?php
use function Dfp40443\e;

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

// Baca kuki lama, kemudian simpan masa baharu (30 hari)
// Read the old cookie, then store the new time (30 days)
$lastVisit = (string) filter_input(INPUT_COOKIE, 'lastVisit');
setcookie('lastVisit', date('d/m/Y H:i'), [
    'expires'  => time() + 60 * 60 * 24 * 30,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$title = 'Papan Pemuka';
require __DIR__ . '/header.php';
?>
<h1 class="h3">Selamat datang, <?= e($_SESSION['name']) ?></h1>
<p>Lawatan terakhir: <?= $lastVisit !== '' ? e($lastVisit) : 'lawatan pertama' ?></p>
<a href="logout.php" class="btn btn-outline-danger">Log Keluar</a>
<?php require __DIR__ . '/footer.php'; ?>
