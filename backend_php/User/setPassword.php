<?php
require('../connexion.php');

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Check if email exists
    $checkQuery = "SELECT id FROM user WHERE email = '$email'";
    $result = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        // Hash the password
        $hashedPassword = md5($password);

        // Update password
        $updateQuery = "UPDATE user SET password = '$hashedPassword' WHERE email = '$email'";
        if (mysqli_query($con, $updateQuery)) {
            echo json_encode(["status" => "success", "message" => "Password updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update password"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Email not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
