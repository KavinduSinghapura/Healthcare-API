<?PHP

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$mobile = $_POST["mobile"];
$password = $_POST["password"];
$token = $_POST["token"];

if (empty($mobile) || empty($password)) {

    echo json_encode([
        "status" => "error",
        "message" => "All fields required"
    ]);

    exit();
}

if(empty($token)){
   echo json_encode([
        "status" => "error",
        "message" => "Failed To Generate Token"
    ]);

    exit();
}

$stmt = $conn->prepare("SELECT * FROM `drivers` WHERE `phone` =?");
$stmt->bind_param("s",$mobile);
$stmt->execute();

$result = $stmt -> get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();
if(password_verify($password,$user["password"])){
    $conn->prepare("UPDATE `drivers` SET `token` = '".$token."' WHERE `id` = '".$user["id"]."'")->execute();
    echo json_encode([
        "status"=>"success",
        "id"=>$user["id"],
        "name"=>$user["name"],
        "phone"=>$user["phone"]
    ]);
}else{
    echo json_encode(["status" => "error", "message" => "Wrong Password"]);
}

}else{
    echo json_encode(["status" => "error", "message" => "User Not Found"]);
}

?>