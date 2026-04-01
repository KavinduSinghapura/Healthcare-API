<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

include "../../config/connection.php";


$id = $_POST["id"];

if (empty($id)) {
    echo json_encode(["status" => "error", "message" => "ID Not Found"]);
    exit();
}

$check = $conn->prepare("SELECT ambulance_bookings.*, drivers.token FROM `ambulance_bookings` INNER JOIN `drivers` ON `ambulance_bookings`.`drivers_id` = `drivers`.`id` WHERE `ambulance_bookings`.`id` = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Order Not Found"]);
    exit();
}

$data = $result->fetch_assoc();
$token = $data["token"];
$driver_id = $data['drivers_id'];


$conn->prepare("UPDATE `today_drivers` SET `status` = '1' WHERE `drivers_id` = '$driver_id'")->execute();


$conn->prepare("DELETE FROM `ambulance_bookings` WHERE `id` = '$id'")->execute();

function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function getAccessToken() {
    $jsonKey = json_decode(file_get_contents(__DIR__ . "/../../service-account.json"), true);

    $header = base64UrlEncode(json_encode(["alg" => "RS256", "typ" => "JWT"]));
    $now = time();
    $claim = base64UrlEncode(json_encode([
        "iss" => $jsonKey['client_email'],
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud" => "https://oauth2.googleapis.com/token",
        "iat" => $now,
        "exp" => $now + 3600
    ]));

    $jwt = $header . "." . $claim;
    openssl_sign($jwt, $signature, $jsonKey['private_key'], "SHA256");
    $jwt .= "." . base64UrlEncode($signature);

    $ch = curl_init("https://oauth2.googleapis.com/token");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
        "assertion" => $jwt
    ]));
    $response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    return $response['access_token'];
}

$accessToken = getAccessToken();
$projectId = "healthcare-d2cda"; 

$fcmData = [
    "message" => [
        "token" => $token,
        "notification" => [
            "title" => "Booking Cancelled",
            "body" => "The ambulance booking has been cancelled by the user"
        ],
        "android" => [
            "priority" => "HIGH"
        ]
    ]
];

$ch = curl_init("https://fcm.googleapis.com/v1/projects/$projectId/messages:send");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmData));

$response = curl_exec($ch);
curl_close($ch);

echo json_encode(["status" => "success", "message" => "Order Cancelled & notification sent"]);

?>