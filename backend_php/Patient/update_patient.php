<?php
require('../connexion.php');

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST['user_id'] ?? null;
    $full_name = $_POST['full_name'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $age = $_POST['age'] ?? null;
    $etat = $_POST['etat'] ?? null;
    $governorate = $_POST['governorate'] ?? null;

    $updateStmt = $con->prepare("UPDATE patients SET full_name=?, gender=?, age=?, etat=?, governorate=? WHERE id=?");
    $updateStmt->bind_param("ssissi", $full_name, $gender, $age, $etat, $governorate, $user_id);

    if ($updateStmt->execute()) {
        echo json_encode(["success" => true, "message" => "Patient updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Update failed: " . $updateStmt->error]);
    }

    $updateStmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}
?>
