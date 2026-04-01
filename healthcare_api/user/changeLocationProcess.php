<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$lat = $_POST["lat"];
$lng = $_POST["lng"];
$id = $_POST["id"];
$user_id = $_POST["user_id"];

if (empty($lat) || empty($lng) || empty($id)) {
    echo json_encode(["status" => "error", "msg" => "missing data"]);
    exit();
}

if ($id == 1) {
    $query = "UPDATE `drivers` SET `lat`='$lat', `lng`='$lng' WHERE `id`='$user_id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}else if($id == 2){

    $query = "UPDATE `ambulance_bookings` SET `lat`='$lat', `lng`='$lng' WHERE `users_id`='$user_id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}

