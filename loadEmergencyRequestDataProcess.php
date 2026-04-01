<?PHP

include "config/connection.php";
session_start();

if(isset($_SESSION["admin"])){

$query = $conn->query("SELECT * FROM `emergency_details`");
    $erequest = array();

    while ($row = $query->fetch_assoc()) {
        $erequest[] = $row;
    }

    echo json_encode([
        "request" => $erequest,
    ]);

}else {
?>
    <script>
        window.location = "index.php";
    </script>
<?PHP
}


?>