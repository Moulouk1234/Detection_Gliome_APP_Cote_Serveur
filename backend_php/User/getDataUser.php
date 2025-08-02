<?php
require('../connexion.php'); // Database connection

header('Content-Type: application/json');

// Check if the id is provided in the request (via GET or POST)
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Retrieve id from query parameters

    // Use a prepared statement to avoid SQL injection
    $stmt = $con->prepare("SELECT full_name, email, mobile, specialty, profile_description, start_year, workplace, profile_image FROM user WHERE id = ?");
    $stmt->bind_param("i", $id); // Bind the id to the query (assuming id is an integer)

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
            // If no user is found with the given id
            echo json_encode([
                'status' => 'error',
                'message' => 'No user found with that ID'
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
    // If no id is provided in the request
    echo json_encode([
        'status' => 'error',
        'message' => 'No ID provided'
    ]);
}
?>
