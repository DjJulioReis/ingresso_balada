<?php
session_start();
include('db/config.php');

if (!isset($_SESSION['email'])) {
    die(json_encode([]));
}

$email = $_SESSION['email'];
$sql = "SELECT * FROM clientes WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die(json_encode([]));
}

$infoCliente = mysqli_fetch_assoc($result);

$sql = "SELECT id, status_order FROM historico_compras WHERE id_cliente = {$infoCliente['id']}";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die(json_encode([]));
}

$statusUpdates = mysqli_fetch_all($result, MYSQLI_ASSOC);
echo json_encode($statusUpdates);
?>
