<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require('../connexion.php');
header('Content-Type: application/json');

// Define base directory (relative path)
$baseDirectory = __DIR__ . "/Patients_Folders/";

// Get POST data
$id_patient = $_POST['id_patient'] ?? null;

if (!$id_patient) {
    echo json_encode(["status" => "error", "message" => "Patient ID is required"]);
    exit;
}

// Create patient folder if it doesn't exist
$patientFolder = "Patient_" . $id_patient;
$targetDirectory = $baseDirectory . $patientFolder . "/";

if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

// Handle file upload
if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $targetPath = $targetDirectory . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Update database with folder path (relative path)
        $relativePath = "Patients_Folders/" . $patientFolder . "/";
        $stmt = $con->prepare("UPDATE patients SET PathFolder = ? WHERE id = ?");
        $stmt->bind_param("si", $relativePath, $id_patient);
        $stmt->execute();
        
        echo json_encode(["status" => "success", "message" => "Updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload file"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No file uploaded"]);
}
?>
