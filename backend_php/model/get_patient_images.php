<?php 
require('../connexion.php');

header('Content-Type: application/json');

// Get patient ID from the URL query parameters
$id_patient = $_GET['id_patient'] ?? null;

// Check if the patient ID is provided
if (!$id_patient) {
    echo json_encode([
        'success' => false,
        'message' => 'Patient ID is required'
    ]);
    exit;
}

// Base directory where patient folders are stored (this should be relative to the document root)
$baseDir = $_SERVER['DOCUMENT_ROOT'] . '/backend_php/Patient/Patients_Folders/';
$patientDir = $baseDir . 'Patient_' . $id_patient;

$response = [
    'success' => false,
    'images' => []
];

// Check if the patient folder exists
if (is_dir($patientDir)) {
    $files = scandir($patientDir);
    $imageFiles = array_filter($files, function($file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);  // Only image files
    });

    // Construct the base URL for accessing the images
    $baseUrl = '/backend_php/Patient/Patients_Folders/Patient_' . $id_patient . '/';

    // Prepare the response with image URLs
    $response['success'] = true;
    $response['images'] = array_map(function($file) use ($baseUrl) {
        return $baseUrl . $file;  // Return the full image URL
    }, array_values($imageFiles));
} else {
    $response['message'] = 'Patient folder not found';
}

// Send the response as a JSON object
echo json_encode($response);
?>
