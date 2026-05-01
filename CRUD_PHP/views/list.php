<?php
include_once "controllers/RestoranController.php";
$controller = new RestoranController();
$data = $controller->model->getAll();
?>

<h2>Data Restoran</h2>
<a href="views/tambah.php">Tambah Data</a>
<br><br>
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Restoran</th>
        <th>Lokasi</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while($row = $data->fetch_assoc()) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['lokasi']; ?></td>
        <td>
            <a href="views/edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="index.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>