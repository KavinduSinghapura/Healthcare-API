<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

include "../../config/connection.php";


if (!isset($_POST["district"]) || empty($_POST["district"])) {
    echo json_encode([
        "status" => "Failed",
        "message" => "District not provided"
    ]);
    exit;
}

$district = $_POST["district"];


$check = $conn->prepare("SELECT id FROM district WHERE name = ?");
$check->bind_param("s", $district);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $district_data = $result->fetch_assoc();
    $district_id = $district_data["id"];


    $district_id = intval($district_id);

    $query = "SELECT today_drivers.*, drivers.name, drivers.phone 
          FROM today_drivers 
          INNER JOIN drivers ON drivers.id = today_drivers.drivers_id
          WHERE today_drivers.district_id = ? 
          AND today_drivers.status = 1";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $district_id);
    $stmt->execute();

    $drivers_result = $stmt->get_result();

    if($drivers_result->num_rows == 0){
        echo json_encode([
            "status" => "Failed",
            "message" => "No Drivers Available in this District Right Now"
        ]);
        exit;
    }

    $drivers = array();
    while ($row = $drivers_result->fetch_assoc()) {
        $drivers[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "drivers" => $drivers
    ]);
} else {
    echo json_encode([
        "status" => "Failed",
        "message" => "Can't Provide Service In this Location"
    ]);
}
