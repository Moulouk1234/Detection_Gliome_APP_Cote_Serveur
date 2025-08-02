<?php
require('../connexion.php'); 

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get POST data safely
    $user_id = $_POST['user_id'] ?? null;
    $full_name = $_POST['full_name'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $age = $_POST['age'] ?? null;
    $governorate = $_POST['governorate'] ?? null;

    // Validate required fields
    if (!$user_id || !$full_name || !$gender || !$age || !$governorate) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    // Check if the patient already exists for the given user_id
    $checkStmt = $con->prepare("SELECT id FROM patients WHERE user_id = ? AND full_name = ?");
    $checkStmt->bind_param("is", $user_id, $full_name);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Patient already exists"]);
    } else {
        // Insert the patient
        $stmt = $con->prepare("INSERT INTO patients (user_id, full_name, gender, age, governorate) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issis", $user_id, $full_name, $gender, $age, $governorate);

        if ($stmt->execute()) {
            // Get the inserted patient ID
            $patient_id = $stmt->insert_id;
            
            // Fetch the newly added patient
            $resultStmt = $con->prepare("SELECT * FROM patients WHERE id = ?");
            $resultStmt->bind_param("i", $patient_id);
            $resultStmt->execute();
            $result = $resultStmt->get_result();
            $patient = $result->fetch_assoc();
            
            echo json_encode(["success" => true, "message" => "Patient added successfully", "patient" => $patient]);
            
            $resultStmt->close();
        } else {
            echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
        }
        
        $stmt->close();
    }

    $checkStmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}
?>
