<?PHP

session_start();

if (isset($_SESSION["admin"])) {

    include "config/connection.php";

    $query1 = $conn->query("SELECT * FROM `ambulances` WHERE `district_id` = '".$_SESSION["admin"]["district_id"]."'");
    $ambulances = array();

    while ($row1 = $query1->fetch_assoc()) {
        $ambulances[] = $row1;
    }

    $query2 = $conn->query("SELECT * FROM `drivers` WHERE `district_id` = '".$_SESSION["admin"]["district_id"]."'");
    $drivers = array();

    while ($row2 = $query2->fetch_assoc()) {
        $drivers[] = $row2;
    }

    $query3 = $conn->query("SELECT * FROM `district`");
    $district = array();

    while ($row3 = $query3->fetch_assoc()) {
        $district[] = $row3;
    }

    $query4 = $conn->query("SELECT * FROM `admin_role`");
    $role = array();

    while ($row4 = $query4->fetch_assoc()) {
        $role[] = $row4;
    }

    echo json_encode([
        "drivers" => $drivers,
        "ambulances" => $ambulances,
        "district" => $district,
        "role" => $role
    ]);
} else {
?>
    <script>
        window.location = "index.php";
    </script>
<?PHP
}

?>