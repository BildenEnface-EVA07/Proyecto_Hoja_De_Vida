<?php
header('Content-Type: application/json');
include '../config/db.php';

$sql = "SELECT * FROM usuario LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc(), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["error" => "No se encontró usuario"]);
}
