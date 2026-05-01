<?php
include_once "../controllers/RestoranController.php";
$controller = new RestoranController();
$id = $_GET['id'];
$data = $controller->model->getById($id);
$row = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update(
        $id,
        $_POST['nama'],
        $_POST['lokasi']
    );
    header("Location: ../index.php");
}
?>

<h2>Edit Data Restoran</h2>
<form method="POST">
    Nama Restoran:
    <input type="text" name="nama" value="<?= $row['nama']; ?>">
    <br><br>
    Lokasi:
    <input type="text" name="lokasi" value="<?= $row['lokasi']; ?>">
    <br><br>
    <button type="submit" name="update">Update</button>
</form>