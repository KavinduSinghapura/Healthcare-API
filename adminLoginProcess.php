<?PHP

include "config/connection.php";
include "validation.php";
session_start();

$email = $_POST["e"];
$password = $_POST["p"];

if (empty($email)) {
    echo ("Please Enter Your Email");
} else if (!validateEmail($email)) {
    echo ("Please Enter Valid Email");
} else if (empty($password)) {
    echo ("Please Enter Your Password");
} else {

    $check = $conn->prepare("SELECT * FROM `admin` WHERE `email` = '" . $email . "'");
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 1) {

    $admin = $result->fetch_assoc();

        if (password_verify($password, $admin["password"])) {

            $_SESSION["admin"] = $admin;
            echo ("success");
        } else {
            echo ("Invalid Password");
        }
    } else {
        echo ("Invalid Email");
    }
}
