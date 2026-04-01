<?PHP

session_start();
if (isset($_SESSION["admin"])) {

    include "config/connection.php";

    $page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;

    $limit = 10;
    $offset = ($page - 1) * $limit;

    $total = $conn->query("SELECT COUNT(*) as total FROM `today_drivers` WHERE `district_id` = '" . $_SESSION["admin"]["district_id"] . "'");
    $total_Row = $total->fetch_assoc();
    $total_records = $total_Row["total"];

    $totalPages = ceil($total_records / $limit);

    $district_id = intval($_SESSION["admin"]["district_id"]);

    $query = $conn->query("
SELECT 
    today_drivers.*, 
    drivers.name, 
    drivers.phone, 
    ambulances.v_number 
FROM today_drivers
INNER JOIN drivers 
    ON drivers.id = today_drivers.drivers_id
INNER JOIN ambulances 
    ON ambulances.id = today_drivers.ambulances_id
WHERE today_drivers.district_id = $district_id
LIMIT $limit OFFSET $offset
");
    $data = array();

    while ($row = $query->fetch_assoc()) {

        $data[] = $row;
    }

    echo json_encode([
        "today_drivers" => $data,
        "totalPages" => $totalPages,
        "currentPage" => $page
    ]);
} else {
    echo ("User Not Found");
}
