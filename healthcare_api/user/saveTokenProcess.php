<?php
include "../../config/connection.php";

$token = $_POST["token"];


$query = "SELECT * FROM token WHERE token='$token'";
$result = mysqli_query($conn, $query);
$id;
if (mysqli_num_rows($result) == 0) {
    mysqli_query($conn, "INSERT INTO token (token) VALUES ('$token')");
    $id = mysqli_insert_id($conn);

    echo json_encode([
        "status" => "success",
        "id" => $id
    ]);
}else{
     echo json_encode(["status" => "error", "message" => "Token Already Exists"]);
}
