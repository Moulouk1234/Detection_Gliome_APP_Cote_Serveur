<?php
require('../connexion.php');

$query = "SELECT COUNT(*) AS total FROM patients";
$result = $con->query($query);
$row = $result->fetch_assoc();

echo "Total patients: " . $row['total'];
?>
