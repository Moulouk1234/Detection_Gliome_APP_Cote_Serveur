<?php
require('../connexion.php');

header("Content-Type: application/json");

// Get id_user from request and ensure it's a valid number
$id_user = isset($_POST['id_user']) ? (int) $_POST['id_user'] : null;

if ($id_user === null || $id_user <= 0) {
    echo json_encode(["status" => "error", "message" => "User ID is required and must be a valid positive number"]);
    exit;
}

// Prepare the DELETE query
$stmt = $con->prepare("DELETE FROM user WHERE id = ?");
$stmt->bind_param("i", $id_user);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Account deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete account"]);
}

$stmt->close();
?>
