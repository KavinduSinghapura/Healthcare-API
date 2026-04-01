<?PHP

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");
include "../../config/connection.php";
include "../../validation.php";

$name = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$password = $_POST["password"];

$hashPassword = password_hash($password, PASSWORD_DEFAULT);

if (empty($name) || empty($email) || empty($phone) || empty($password)) {

    echo json_encode([
        "status" => "error",
        "message" => "All fields required"
    ]);

    exit();
}

if (!validateEmail($email)) {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid email"
    ]);

    exit();
}

if (!validatePhone($phone)) {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid phone number"
    ]);

    exit();
}

if (!validatePassword($password)) {

    echo json_encode([
        "status" => "error",
        "message" => "Password must be 6 characters"
    ]);

    exit();
}

$check = $conn->prepare("SELECT `id` FROM `users` WHERE `email` =?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email Already Registered"
    ]);
    exit();
}

$date = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO `users` (`name`,`email`,`phone`,`password`,`create_at`) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $name, $email, $phone, $hashPassword, $date);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Registration Successful"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Registration Failed"
    ]);
}
