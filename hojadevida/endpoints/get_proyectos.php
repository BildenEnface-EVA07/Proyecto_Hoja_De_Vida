<?php
header('Content-Type: application/json');
include '../config/db.php';

$sql = "SELECT * FROM proyectos";
$result = $conn->query($sql);

$proyectos = [];
while ($row = $result->fetch_assoc()) {
    $proyectos[] = $row;
}

echo json_encode($proyectos, JSON_UNESCAPED_UNICODE);
