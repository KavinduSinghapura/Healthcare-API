<?php

include "config/connection.php";

function getAccessToken()
{
    $jsonKey = json_decode(file_get_contents("service-account.json"), true);

    $client_email = $jsonKey['client_email'];
    $private_key = $jsonKey['private_key'];

    $now = time();

    $header = base64_encode(json_encode(["alg" => "RS256", "typ" => "JWT"]));

    $claim = base64_encode(json_encode([
        "iss" => $client_email,
        "scope" => "https://www.googleapis.com/auth/firebase.messaging",
        "aud" => "https://oauth2.googleapis.com/token",
        "iat" => $now,
        "exp" => $now + 3600
    ]));

    $jwt = $header . "." . $claim;

    openssl_sign($jwt, $signature, $private_key, "SHA256");

    $jwt .= "." . base64_encode($signature);

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://oauth2.googleapis.com/token");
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

$id = $_POST["id"];
$reply = $_POST["reply"];

if (empty($id)) {
    echo json_encode(["status" => "error", "message" => "ID is required"]);
    exit;
}

if (empty($reply)) {
    echo json_encode(["status" => "error", "message" => "Reply is required"]);
    exit;
}

// Get emergency
$stmt = $conn->prepare("SELECT * FROM emergency_details WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $emergency = $result->fetch_assoc();

    // Get token
    $stmt2 = $conn->prepare("SELECT token FROM token WHERE id = ?");
    $stmt2->bind_param("i", $emergency['token_id']);
    $stmt2->execute();
    $result_token = $stmt2->get_result();

    if ($result_token->num_rows == 1) {

        $conn->prepare("DELETE FROM `emergency_details` WHERE `id` = '" . $id . "'")->execute();
        $tokenData = $result_token->fetch_assoc();
        $token = $tokenData['token'];

        if (empty($token)) {
            echo json_encode(["status" => "error", "message" => "Token not found"]);
            exit;
        }

        $accessToken = getAccessToken();

        $projectId = "healthcare-d2cda";

        $data = [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => "Emergency Reply to " . $emergency["name"],
                    "body" => $reply
                ],
                "android" => [
                    "priority" => "HIGH"
                ]
            ]
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/$projectId/messages:send");
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);

        if ($response === FALSE) {
            echo json_encode([
                "status" => "error",
                "message" => "Curl Error: " . curl_error($ch)
            ]);
        } else {
            echo json_encode([
                "status" => "success",
                "response" => json_decode($response)
            ]);
        }

        curl_close($ch);
    } else {
        echo json_encode(["status" => "error", "message" => "Token not found in DB"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Emergency ID"]);
}
