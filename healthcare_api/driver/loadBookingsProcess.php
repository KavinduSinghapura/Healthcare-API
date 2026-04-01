<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$driver_id = $_POST["id"];
$lat = $_POST["lat"];
$lng = $_POST["lng"];

if($lat != "" && $lng != ""){
    $conn->query("UPDATE drivers SET lat = '" . $lat . "', lng = '" . $lng . "' WHERE id = '" . $driver_id . "'");
}else{
    echo json_encode(["message" => "Latitude and Longitude are required."]);
}

$result = $conn->query("SELECT ambulance_bookings.*, users.name, users.phone FROM ambulance_bookings INNER JOIN users ON users.id = ambulance_bookings.users_id WHERE drivers_id = '" . $driver_id . "' AND ambulance_bookings.status != '2'");

$data = [];


while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>