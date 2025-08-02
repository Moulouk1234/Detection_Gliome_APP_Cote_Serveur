<?php
require('../connexion.php'); // Database connection

header('Content-Type: application/json');

// Check if the email and password are provided via POST request
$email = $_POST['email'];
$password = md5($_POST['password']); // Hashing the password with MD5

// SQL query to check if the user exists in the database
$checkUser = "SELECT * FROM user WHERE email='$email'";

$result = mysqli_query($con, $checkUser);

if (mysqli_num_rows($result) > 0) {

    // SQL query to check if the email and password match
    $checkUserquery = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $resultant = mysqli_query($con, $checkUserquery);

    if (mysqli_num_rows($resultant) > 0) {

        // If login is successful, fetch user data
        while ($row = $resultant->fetch_assoc()) {
            echo json_encode([
                'status' => 'success',
                'user' => $row,
                'message' => 'Login successful'
            ]);
        }

    } else {
        // If the password is incorrect
        echo json_encode([
            'status' => 'error',
            'message' => 'Wrong credentials'
        ]);
    }

} else {
    // If the email doesn't exist in the database
    echo json_encode([
        'status' => 'error',
        'message' => 'User does not exist'
    ]);
}
?>
