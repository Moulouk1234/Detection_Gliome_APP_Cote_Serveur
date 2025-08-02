<?php
require('../connexion.php'); // Database connection

header('Content-Type: application/json');

// Check if the email is provided in the request (via GET or POST)
if (isset($_GET['email'])) {
    $email = $_GET['email']; // Retrieve email from query parameters

    // Use a prepared statement to avoid SQL injection
    $stmt = $con->prepare("SELECT id, full_name, email, mobile, specialty, profile_description, start_year, workplace, profile_image FROM user WHERE email = ?");
    $stmt->bind_param("s", $email); // Bind the email to the query (s = string)

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Fetch the user data
            $user = $result->fetch_assoc();
            
            // Return the user data as JSON
            echo json_encode([
                'status' => 'success',
                'message' => 'User data retrieved successfully',
                'data' => $user
            ]);
        } else {
            // If no user is found with the given email
            echo json_encode([
                'status' => 'error',
                'message' => 'No user found with that email'
            ]);
        }
    } else {
        // If there is a database error
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error'
        ]);
    }

    $stmt->close();
} else {
    // If no email is provided in the request
    echo json_encode([
        'status' => 'error',
        'message' => 'No email provided'
    ]);
}
?>
