<?PHP
session_start();

if (isset($_SESSION["admin"])) {

    include "config/connection.php";

    $page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;

    $limit = 10;
    $offset = ($page - 1) * $limit;

    $total = $conn->query("SELECT COUNT(*) as total FROM admin");
    $total_Row = $total->fetch_assoc();
    $total_records = $total_Row["total"];

    $totalPages = ceil($total_records / $limit);

    $query = $conn->query("
        SELECT admin.*, district.name AS district_name
        FROM admin
        INNER JOIN district 
        ON district.id = admin.district_id
        LIMIT $limit OFFSET $offset
    ");

    $data = array();

    while ($row = $query->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        "admin" => $data,
        "totalPages" => $totalPages,
        "currentPage" => $page
    ]);
} else {

    echo "User Not Found";
}
