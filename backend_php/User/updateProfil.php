<?php
require('../connexion.php');

header('Content-Type: application/json');

$id = mysqli_real_escape_string($con, $_POST['user_id']);
$full_name = mysqli_real_escape_string($con, $_POST['full_name']);
$password = isset($_POST['password']) ? $_POST['password'] : '';
$email = mysqli_real_escape_string($con, $_POST['email']);
$mobile = mysqli_real_escape_string($con, $_POST['mobile']);
$specialty = mysqli_real_escape_string($con, $_POST['specialty']);
$profile_description = mysqli_real_escape_string($con, $_POST['profile_description']);
$start_year = mysqli_real_escape_string($con, $_POST['start_year']);
$workplace = mysqli_real_escape_string($con, $_POST['workplace']);

$filePath = null;
if (isset($_POST['profile_image']) && !empty($_POST['profile_image'])) {
    $profile_image = $_POST['profile_image'];
    $imageData = base64_decode($profile_image);
    $imageName = "profile_" . uniqid() . ".jpg";  // Generate a unique filename
    $filePath = "uploads/" . $imageName;
    file_put_contents($filePath, $imageData);
}

// Check if user exists
$checkQuery = "SELECT * FROM user WHERE id = $id";
$result = mysqli_query($con, $checkQuery);

if (mysqli_num_rows($result) > 0) {
    // Prepare the SQL update query
    $updateQuery = "UPDATE user SET 
        full_name = '$full_name',
        email = '$email',
        mobile = '$mobile',
        specialty = '$specialty',
        profile_description = '$profile_description',
        start_year = '$start_year',
        workplace = '$workplace'";

    // Encrypt password if it's not empty
    if (!empty($password)) {
        $hashedPassword = md5($password, PASSWORD_BCRYPT);
        $updateQuery .= ", password = '$hashedPassword'";
    }

    if ($filePath) {
        $updateQuery .= ", profile_image = '$filePath'";
    }

    $updateQuery .= " WHERE id = $id";

    if (mysqli_query($con, $updateQuery)) {
        echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update profile"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}

?>
