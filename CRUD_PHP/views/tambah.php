<?php
include_once "../controllers/RestoranController.php";
$controller = new RestoranController();

if(isset($_POST['simpan'])) {
    $controller->model->create($_POST['nama'], $_POST['lokasi']);
    header("Location: ../index.php");
}
?>

<h2>Tambah Data Restoran</h2>
<form method="POST">
    Nama Restoran:
    <input type="text" name="nama" required>
    <br><br>
    Lokasi:
    <input type="text" name="lokasi" required>
    <br><br>
    <button type="submit" name="simpan">Simpan</button>
</form>