<?php
include "../../config/connection.php";


$name = $_POST["name"];
$age = $_POST["age"];
$blood = $_POST["blood_group"];
$condition = $_POST["condition_text"];
$tid = $_POST["tid"];


if(empty($name)){
    echo json_encode(["status"=>"error","message"=>"Patient Name Required"]);
    exit();
}
if(empty($age)){
    echo json_encode(["status"=>"error","message"=>"Patient Age Required"]);
    exit();
}
if(empty($condition)){
    echo json_encode(["status"=>"error","message"=>"Condition Text Required"]);
    exit();
}
if(empty($tid)){
    echo json_encode(["status"=>"error","message"=>"Token ID Required"]);
    exit();
}
$imagePath = "";


$uploadDir = __DIR__ . "/uploads/";


if(!file_exists($uploadDir)){
    mkdir($uploadDir, 0777, true);
}


if(isset($_POST["image"]) && !empty($_POST["image"])){

    $image = $_POST["image"];


    $image = str_replace(' ', '+', $image);

    $imageData = base64_decode($image);

    if($imageData === false){
        echo json_encode(["status"=>"error","message"=>"Invalid Image Data"]);
        exit();
    }

    $fileName = time() . ".jpg";
    $filePath = $uploadDir . $fileName;

   
    if(file_put_contents($filePath, $imageData)){
        $imagePath = $fileName;
    } else {
        echo json_encode(["status"=>"error","message"=>"Image Upload Failed"]);
        exit();
    }
}


$query = "INSERT INTO `emergency_details`
(`name`, `age`, `blood_group`, `condition`, `image_url`,`token_id`) 
VALUES ('".$name."', '".$age."', '".$blood."', '".$condition."', '".$imagePath."','".$tid."')";

if(mysqli_query($conn, $query)){
    echo json_encode([
        "status" => "success",
        "message" => "Data Saved"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database Error"
    ]);
}
?>