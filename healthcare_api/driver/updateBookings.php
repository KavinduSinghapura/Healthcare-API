<?php

header("Content-Type: application/json");
include "../../config/connection.php";

$id = $_POST["id"] ?? "";
$status = $_POST["status"] ?? "";

if (empty($id) || empty($status)) {
    echo json_encode(["message" => "ID and status required"]);
    exit();
}

$check = $conn->prepare("
    SELECT ambulance_bookings.*, users.token AS user_token 
    FROM ambulance_bookings 
    INNER JOIN users ON ambulance_bookings.users_id = users.id 
    WHERE ambulance_bookings.id = ?
");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["message" => "Booking not found"]);
    exit();
}

$row = $result->fetch_assoc();
$user_token = $row["user_token"];


$message = "";

if ($status == "accepted") {

    $stmt = $conn->prepare("UPDATE ambulance_bookings SET status='1' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Your ambulance request has been accepted";

} else if ($status == "rejected") {

    // get driver id
    $driver_id = $row["drivers_id"];

    $stmt2 = $conn->prepare("UPDATE today_drivers SET status=1 WHERE drivers_id=?");
    $stmt2->bind_param("i", $driver_id);
    $stmt2->execute();

    $stmt = $conn->prepare("DELETE FROM ambulance_bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Your ambulance request has been rejected";

} else if ($status == "completed") {

    $driver_id = $row["drivers_id"];

    $stmt2 = $conn->prepare("UPDATE today_drivers SET status=1 WHERE drivers_id=?");
    $stmt2->bind_param("i", $driver_id);
    $stmt2->execute();

    $stmt = $conn->prepare("UPDATE ambulance_bookings SET status='2' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Your trip has been completed successfully";

} else {
    echo json_encode(["message" => "Invalid status"]);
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


if (!empty($user_token)) {

    $accessToken = getAccessToken();
    $projectId = "healthcare-d2cda";

    $fcmData = [
        "message" => [
            "token" => $user_token,
            "notification" => [
                "title" => "Ambulance Update",
                "body" => $message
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
    "message" => $message
]);