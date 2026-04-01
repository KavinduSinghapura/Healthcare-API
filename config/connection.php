<?php

$host="localhost";
$user="root";
$password="Kavindu@1972";
$db="healthcare";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){

echo json_encode([
"status"=>"error",
"message"=>"Database connection failed"
]);

exit();

}

?>