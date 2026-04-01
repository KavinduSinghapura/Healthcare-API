<?PHP

file_put_contents("debug.txt", print_r($_POST, true));
header("Content-Type: application/json");
include "../../config/connection.php";

$id = $_POST["id"] ?? null;
$type = $_POST["type"] ?? null;

if (empty($id) || empty($type)) {
    $inputJSON = file_get_contents("php://input");
    $input = json_decode($inputJSON, true);

    if ($input) {
        $id = $input["id"] ?? null;
        $type = $input["type"] ?? null;
    }
}

$check = $conn->prepare("SELECT * FROM `ambulance_bookings` WHERE `id` = ?");
$check->bind_param("s", $id);
$check->execute();
$result = $check->get_result();
if ($result->num_rows == 0) {
    echo json_encode(array("message" => "No booking found with the provided ID"));
    exit();
}
$check_data = $result->fetch_assoc();

if ($type == "0") {
    $sql = "SELECT * FROM `drivers` WHERE `id` = '$check_data[drivers_id]'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(array(
            "lat" => $row["lat"],
            "lng" => $row["lng"]
        ));
    } else {
        echo json_encode(array("message" => "No live location found"));
    }
} else if ($type == "1") {
    $sql = "SELECT * FROM `ambulance_bookings` WHERE `id` = '$id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(array(
            "lat" => $row["lat"],
            "lng" => $row["lng"]
        ));
    } else {
        echo json_encode(array("message" => "No live location found"));
    }
}
