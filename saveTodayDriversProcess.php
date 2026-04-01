<?PHP
session_start();
if (isset($_SESSION["admin"])) {

    include "config/connection.php";

    $ambulance = $_POST["a"];
    $drivers = $_POST["d"];

    if ($drivers == 0) {
        echo ("Please Select Driver");
    } else if ($ambulance == 0) {
        echo ("Please Select Ambulance");
    } else {

        $check = $conn->prepare("SELECT * FROM `today_drivers` WHERE `ambulances_id` = '" . $ambulance . "' OR `drivers_id` = '" . $drivers . "'");
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo ("This Driver Or Ambulance Alrady Taken");
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO `today_drivers` (`ambulances_id`,`drivers_id`,`district_id`,`status`) VALUES ('" . $ambulance . "','" . $drivers . "','" . $_SESSION["admin"]["district_id"] . "','1')");
        if ($stmt->execute()) {
            echo ("success");
        } else {
            echo ("Something Went Wrong");
        }
    }
} else {
    echo ("User Not Found");
}
