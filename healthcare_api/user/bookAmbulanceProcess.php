<?php

header("Content-Type: application/json");
include "../../config/connection.php";

$user_id = $_POST["user_id"] ?? "";
$lat = $_POST["lat"] ?? "";
$lng = $_POST["lng"] ?? "";
$dmobile = $_POST["dmobile"] ?? "";

if (empty($user_id) || empty($lat) || empty($lng) || empty($dmobile)) {
    echo json_encode([
        "status" => "failed",
        "message" => "All fields are required"
    ]);
    exit();
}


$stmt = $conn->prepare("SELECT id, token FROM drivers WHERE phone=?");
$stmt->bind_param("s", $dmobile);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "failed",
        "message" => "Driver Not Found"
    ]);
    exit();
}

$driver = $result->fetch_assoc();
$driver_id = $driver["id"];
$token = $driver["token"];

if (empty($token)) {
    echo json_encode([
        "status" => "failed",
        "message" => "Token not found"
    ]);
    exit();
}


$update = $conn->prepare("UPDATE today_drivers SET status='0' WHERE drivers_id=?");
$update->bind_param("s", $driver_id);
$update->execute();

$insert = $conn->prepare("
    INSERT INTO ambulance_bookings (users_id, drivers_id, lat, lng, status)
    VALUES (?, ?, ?, ?, '0')
");
$insert->bind_param("ssss", $user_id, $driver_id, $lat, $lng);

if (!$insert->execute()) {
    echo json_encode([
        "status" => "failed",
        "message" => "DB Insert Failed"
    ]);
    exit();
}


function base64UrlEncode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function getAccessToken()
{

    $jsonKey = json_decode(file_get_contents("../../service-account.json"), true);

    $header = base64UrlEncode(json_encode([
        "alg" => "RS256",
        "typ" => "JWT"
    ]));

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

    return $response['access_token'] ?? null;
}


$accessToken = getAccessToken();

if ($accessToken != null) {

    $projectId = "healthcare-d2cda";

    $fcmData = [
        "message" => [
            "token" => $token,
            "notification" => [
                "title" => "Emergency Booking",
                "body" => "New ambulance request received"
            ],
            "android" => [
                "priority" => "HIGH"
            ]
        ]
    ];

    $ch = curl_init("https://fcm.googleapis.com/v1/projects/$projectId/messages:send");

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $accessToken,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmData));

    $fcmResponse = curl_exec($ch);

    if ($fcmResponse === false) {
        error_log("FCM ERROR: " . curl_error($ch));
    }

    curl_close($ch);
}



echo json_encode([
    "status" => "success",
    "message" => "Ambulance booked & notification sent"
]);