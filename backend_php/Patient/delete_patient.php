<?php
require('../connexion.php');

header("Content-Type: application/json");

if (!isset($_POST['user_id'])) {
    echo json_encode(["success" => false, "message" => "User ID is required."]);
    exit;
}

$id_user = intval($_POST['user_id']);

$stmt = $con->prepare("DELETE FROM patients WHERE id = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["success" => true, "message" => "Patient deleted successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "No record deleted. Check if user_id exists."]);
}

$stmt->close();
?>
