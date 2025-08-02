<?php
header('Content-Type: application/json');

$hostname='localhost';
$username='root';
$userPass='';
$dbname="backend_pfa";

$con=mysqli_connect($hostname,$username,$userPass,$dbname);
if(!$con)
{
    //echo "connection failed";
    //echo json_encode(['status' => 'error', 'message' => 'connection failed']);

}
{
   // echo "connection success";
    //echo json_encode(['status' => 'success', 'message' => 'connection success']);

}
?>