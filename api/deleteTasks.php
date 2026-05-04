<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
$stmt->bind_param("i", $data->id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Eliminato"]);
} else {
    echo json_encode(["error" => "Errore"]);
}
?>