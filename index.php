<?php
require_once 'parkir.php';
session_start();

if (!isset($_SESSION['parkir'])) {
    $_SESSION['parkir'] = new parkir();
}
$parkir = $_SESSION['parkir'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['masuk'])) {
    $pesan = $parkir->tambahKendaraan($_POST['plat'], $_POST['jenis'], $_POST['jam']);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' &&isset($_POST['keluar'])) {
	$pesan = $parkir->keluarKendaraan($_POST['plat'], $_POST['jam_keluar']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Sistem Pengelolaan Parkir Mobil</h2>
    <p>Sisa slot: <b><?= $parkir->getSisaSlot() ?></b></p>

    <?php if ($pesan != '') { ?>
        <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>

    <form method="post" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="plat" class="form-control" placeholder="Plat nomor">
        </div>
        <div class="col-md-3">
            <select name="jenis" class="form-select">
                <option>Sedan</option>
                <option>SUV</option>
                <option>Pickup</option>
                <option>minibus</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="jam" class="form-control" placeholder="Jam masuk (0-23)">
        </div>
        <div class="col-md-2">
            <button type="submit" name="masuk" class="btn btn-primary w-100">Parkir</button>
        </div>
    </form>

    <table class="table table-bordered bg-white">
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Jam Masuk</th>
            <th>Keluar</th>
        </tr>
        <?php $no = 1; foreach ($parkir->getDaftar() as $k) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($k->getPlat()) ?></td>
            <td><?= htmlspecialchars($k->getJenis()) ?></td>
            <td><?= $k->getJamMasuk() ?>.00</td>
            <td>
            	<form method="post" class="d-flex gap-2">
            		<input type="hidden" name="plat" value="<?= htmlspecialchars($k->getPlat()) ?>">
                    <input type="number" name="jam_keluar" class="form-control" placeholder="Jam keluar">
                    <button type="submit" name="keluar" class="btn btn-danger">Keluar</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>