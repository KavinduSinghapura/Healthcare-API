<?PHP

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";

$email = $_POST["email"];
$password = $_POST["password"];
$token = $_POST["token"];

if (empty($email) || empty($password)) {

    echo json_encode([
        "status" => "error",
        "message" => "All fields required"
    ]);

    exit();
}

$stmt = $conn->prepare("SELECT * FROM `users` WHERE `email` =?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt -> get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();
if(password_verify($password,$user["password"])){

$conn->query("UPDATE `users` SET `token` = '$token' WHERE `id` = '".$user["id"]."'");

    echo json_encode([
        "status"=>"success",
        "id"=>$user["id"],
        "name"=>$user["name"],
        "email"=>$user["email"],
        "phone"=>$user["phone"]
    ]);
}else{
    echo json_encode(["status" => "error", "message" => "Wrong Password"]);
}

}else{
    echo json_encode(["status" => "error", "message" => "User Not Found"]);
}

?>