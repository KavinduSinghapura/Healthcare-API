<?PHP

session_start();

if (isset($_SESSION["admin"])) {

    include "config/connection.php";

    $page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;

    $limit = 10;
    $offset = ($page - 1) * $limit;

    $total = $conn->query("SELECT COUNT(*) as total FROM `ambulances` WHERE `district_id` = '".$_SESSION["admin"]["district_id"]."'");
    $total_Row = $total->fetch_assoc();
    $total_records = $total_Row["total"];

    $totalPages = ceil($total_records / $limit);

    $query = $conn->query("SELECT * FROM `ambulances` WHERE `district_id` = '".$_SESSION["admin"]["district_id"]."' LIMIT $limit OFFSET $offset");

    $data = array();

    while ($row = $query->fetch_assoc()) {

        $data[] = $row;
    }

    echo json_encode([
        "ambulances" => $data,
        "totalPages" => $totalPages,
        "currentPage" => $page
    ]);
} else {
    echo ("User Not Found");
}
