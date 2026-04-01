<?PHP

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$id = $_POST["id"];
$name = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];

if(empty($name)){
     echo json_encode(["status" => "error", "message" => "Name Not Found"]);
}else if(empty($email)){
     echo json_encode(["status" => "error", "message" => "Email Not Found"]);
}else if(empty($phone)){
     echo json_encode(["status" => "error", "message" => "Phone Not Found"]);
}if(empty($id)){
    echo json_encode(["status" => "error", "message" => "ID Not Found"]);
} else{

$stmt = $conn->prepare("UPDATE `users` SET `name` = '".$name."', `email` = '".$email."', `phone` = '".$phone."'");
$stmt->execute();

echo json_encode(["status" => "success", "message" => "Update Successfuly"]);

}


?>