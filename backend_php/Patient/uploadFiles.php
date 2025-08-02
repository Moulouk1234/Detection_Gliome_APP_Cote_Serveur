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
    echo json_encode(["success" => false, "message" => "Patient ID is required"]);
    exit;
}

// Check if patient folder exists
$patientFolder = "Patient_" . $id_patient;
$targetDirectory = $baseDirectory . $patientFolder . "/";

if (!file_exists($targetDirectory)) {
    echo json_encode(["success" => false, "message" => "Patient folder does not exist"]);
    exit;
}

// Create Grade subfolder if it doesn't exist
$gradeDirectory = $targetDirectory . "Grade/";
if (!file_exists($gradeDirectory)) {
    if (!mkdir($gradeDirectory, 0777, true)) {
        echo json_encode(["success" => false, "message" => "Failed to create Grade folder"]);
        exit;
    }
}

// Handle file upload
if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Generate unique filename to prevent overwrites
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $uniqueFileName = uniqid() . '.' . $fileExtension;
    $targetPath = $gradeDirectory . $uniqueFileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Update database with the new file path (relative path)
        $relativePath = "Patients_Folders/" . $patientFolder . "/Grade/" . $uniqueFileName;
        
        echo json_encode([
            "success" => true, 
            "message" => "File uploaded successfully",
            "file_path" => $relativePath
        ]);          } else {
        echo json_encode([
            "success" => false, 
            "message" => "Failed to upload file",
            "error_details" => error_get_last()
        ]);
    }
} else {
    echo json_encode(["success" => false, "message" => "No file uploaded"]);
}
?>