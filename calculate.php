<?php

header('Content-Type: application/json; charset=utf-8');

if (!isset($_POST['speed']) || !isset($_POST['acceleration'])) {
    echo json_encode(["error" => "Не переданы необходимые параметры"]);
    exit;
}

$speed = (float)$_POST['speed'];
$acceleration = (float)$_POST['acceleration'];

if ($speed < 0 || $acceleration <= 0) {
    echo json_encode(["error" => "Некорректные значения"]);
    exit;
}

$distance = ($speed * $speed) / (2 * $acceleration);

echo json_encode(["distance" => round($distance, 3)]);

?>
