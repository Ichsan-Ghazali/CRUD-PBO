<?php
include_once "controllers/RestoranController.php";
$controller = new RestoranController();

if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
}

include_once "views/list.php";
?>