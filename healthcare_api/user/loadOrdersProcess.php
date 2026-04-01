<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$user_id = $_POST["id"];

$result = $conn->query("SELECT ambulance_bookings.id, ambulance_bookings.status, drivers.name, drivers.phone, drivers.lat, drivers.lng FROM ambulance_bookings INNER JOIN drivers ON drivers.id = ambulance_bookings.drivers_id WHERE users_id = '" . $user_id . "' AND ambulance_bookings.status != '2'");

$data = [];


while($row = $result->fetch_assoc()){

    $data[] = $row;
}

echo json_encode($data);
?>