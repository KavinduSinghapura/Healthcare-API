<?PHP

include "config/connection.php";

$v_no = $_POST["v"];
$location = $_POST["l"];

if(empty($v_no)){
    echo("Please Enter Vehicle Number");
    exit();
}if($location == 0){
    echo("Please Select Location");
    exit();
}

$check = $conn->prepare("SELECT * FROM `ambulances` WHERE `v_number` = '".$v_no."'");
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){
    echo("Vehicle Already registered");
    exit();
}

$stmt = $conn->prepare("INSERT INTO `ambulances` (`v_number`,`district_id`) VALUES ('".$v_no."','".$location."')");
if($stmt->execute()){
    echo("success");
}else{
    echo("Something Went Wrong");
}

?>