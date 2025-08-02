<?php
require('../connexion.php');

header('Content-Type: application/json');

// Check if the request method is POST
    // Collect data from the POST request
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $password = md5($_POST['password']); // Remember MD5 is not secure for password hashing
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
    $specialty = mysqli_real_escape_string($con, $_POST['specialty']);
    $profile_description = mysqli_real_escape_string($con, $_POST['profile_description']);
    $start_year = mysqli_real_escape_string($con, $_POST['start_year']);
    $workplace = mysqli_real_escape_string($con, $_POST['workplace']);

    // Check if profile image is provided
    $filePath = null; // Default to null in case no profile image is provided
    if (isset($_POST['profile_image'])) {
        $profile_image = $_POST['profile_image'];

        // Decode the base64 image and save it to the server
        $imageData = base64_decode($profile_image);
        $imageName = "profile_" . uniqid() . ".jpg"; // Create a unique filename
        $filePath = "uploads/" . $imageName;

        // Save the image to the server
        if (!file_put_contents($filePath, $imageData)) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save profile image']);
            exit;
        }
    }

    // Check if the user already exists
    $checkUser = "SELECT * FROM user WHERE email='$email'";
    $checkQuery = mysqli_query($con, $checkUser);

    if (mysqli_num_rows($checkQuery) > 0) {
        // User already exists
        echo json_encode(['status' => 'error', 'message' => 'User exists']);
    } else {
        // Insert data into the database
        $insertQuery = "INSERT INTO user (full_name, email, password, mobile, specialty, profile_description, start_year, workplace, profile_image) 
                        VALUES ('$full_name', '$email', '$password', '$mobile', '$specialty', '$profile_description', '$start_year', '$workplace', '$filePath')";

        if (mysqli_query($con, $insertQuery)) {
            // Successfully registered
            echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
        } else {
            // Failed to insert into the database
            echo json_encode(['status' => 'error', 'message' => 'Registration failed', 'error_details' => mysqli_error($con)]);
        }
    }

?>
