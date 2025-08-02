<?php
require('../connexion.php'); 

$id_patient = $_POST['id_patient'];
$model_result = $_POST['grade'];
$sql = "UPDATE patients SET grade = ? WHERE id = ?";

$stmt = $con->prepare($sql);
$stmt->bind_param("si", $model_result, $id_patient);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Success"]);

} else {
    echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);

}

$stmt->close();

?>
