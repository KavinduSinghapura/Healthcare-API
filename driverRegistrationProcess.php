<?PHP

include "config/connection.php";
include "validation.php";

$name = $_POST["n"];
$phone = $_POST["ph"];
$password = $_POST["pw"];
$location =  $_POST["l"];

if (empty($name)) {
    echo ("Please Enter Driver's Name");
} else if (empty($phone)) {
    echo ("Please Enter Driver's Mobile Number");
} else if (empty($password)) {
    echo ("Please Enter Driver's Name");
} else if (!validatePhone($phone)) {
    echo ("Please Enter a Valid Mobile Number");
} else if (validatePassword($password)) {
    echo ("Allow only maximum 5 characters in password");
} else if($location == 0){
     echo ("Please Select Location");
} else {

    $check = $conn->prepare("SELECT * FROM `drivers` WHERE `phone` =?");
    $check->bind_param("s", $phone);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "Mobile Already Registered";
        exit();
    }
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $date = date("Y-m-d H:i:s");

    $stmt = $conn->prepare("INSERT INTO `drivers` (`name`,`phone`,`password`,`district_id`,`create_at`) VALUES ('" . $name . "','" . $phone . "','" . $hashPassword . "','".$location."','".$date."')");
    if ($stmt->execute()) {
        echo ("success");
    } else {
        echo ("Registration Failed");
    }
}
