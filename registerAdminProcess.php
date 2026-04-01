<?PHP

include "config/connection.php";
include "validation.php";

$name = $_POST["n"];
$email = $_POST["e"];
$role = $_POST["r"];
$password = $_POST["p"];
$city = $_POST["c"];

if (empty($name)) {
    echo ("Please Enter Admin Name");
} else if (empty($email)) {
    echo ("Please Enter Admin Email");
} else if ($role == 0) {
    echo ("Please Select Admin Role");
} else if (empty($password)) {
    echo ("Please Enter Password");
} else if (validatePassword($password)) {
    echo ("Maximun Allow 5 Characters In Password");
} else if (!validateEmail($email)) {
    echo ("Please Enter Valid Email");
} else if(empty($city)){
    echo ("Please Select City");
} else {


    $check = $conn->prepare("SELECT * FROM `admin` WHERE `email` = '" . $email . "'");
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo ("Email Alredy Used");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO `admin` (`name`,`email`,`status`,`admin_role_id`,`password`,`district_id`) VALUES ('" . $name . "','" . $email . "','1','" . $role . "','".$hashed_password."','".$city."')");

    if ($stmt->execute()) {
        echo ("success");
    } else {
        echo ("Process Failed");
    }
}
