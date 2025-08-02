<?php
require('../connexion.php'); 
header('Content-Type: application/json');


    $user_id = $_POST['user_id'] ?? null;


    if ($user_id > 0) {
        $stmt = $con->prepare("SELECT id,full_name, gender, age, governorate,etat,PathFolder FROM patients WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }

        echo json_encode(["success" => count($patients) > 0, "patients" => $patients]);
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Invalid user ID"]);
    }

?>
