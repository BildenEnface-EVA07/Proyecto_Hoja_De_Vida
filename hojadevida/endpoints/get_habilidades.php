<?php
header('Content-Type: application/json');
include '../config/db.php';

$sql = "SELECT * FROM habilidades";
$result = $conn->query($sql);

$habilidades = [];
while ($row = $result->fetch_assoc()) {
    $habilidades[] = $row;
}

echo json_encode($habilidades, JSON_UNESCAPED_UNICODE);
