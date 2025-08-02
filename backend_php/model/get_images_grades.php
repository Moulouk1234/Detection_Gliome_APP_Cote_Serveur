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

// Base directory where patient folders are stored
$baseDir = $_SERVER['DOCUMENT_ROOT'] . '/backend_php/Patient/Patients_Folders/';
$patientDir = $baseDir . 'Patient_' . $id_patient;
$gradeDir = $patientDir . '/Grade/';  // Grade subdirectory

$response = [
    'success' => false,
    'files' => []  // Changed from 'images' to 'files' to be more generic
];

// Check if the patient's Grade directory exists
if (is_dir($gradeDir)) {
    $files = scandir($gradeDir);
    
    // Filter medical files (both images and NIfTI)
    $medicalFiles = array_filter($files, function($file) {
        // Skip directories and hidden files
        if ($file === '.' || $file === '..' || $file[0] === '.') {
            return false;
        }
        
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'nii', 'nii.gz']);  // Image + NIfTI formats
    });

    // Construct the base URL for accessing the files
    $baseUrl = '/backend_php/Patient/Patients_Folders/Patient_' . $id_patient . '/Grade/';

    // Prepare the response with file URLs and metadata
    $response['success'] = true;
    $response['files'] = array_map(function($file) use ($baseUrl, $gradeDir) {
        $filePath = $gradeDir . '/' . $file;
        $fileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        
        return [
            'url' => $baseUrl . $file,
            'name' => $file,
            'size' => filesize($filePath),
            'last_modified' => filemtime($filePath),
            'type' => $fileType === 'nii' || $fileType === 'gz' ? 'application/nifti' : mime_content_type($filePath),
            'format' => $fileType
        ];
    }, array_values($medicalFiles));
    
    // Sort files by modification time (newest first)
    usort($response['files'], function($a, $b) {
        return $b['last_modified'] <=> $a['last_modified'];
    });
} else {
    $response['message'] = 'No Grade directory found for this patient';
}

// Send the response as a JSON object
echo json_encode($response);
?>