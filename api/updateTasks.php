<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, completed=? WHERE id=?");
$stmt->bind_param("ssii", $data->title, $data->description, $data->completed, $data->id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Aggiornato"]);
} else {
    echo json_encode(["error" => "Errore"]);
}
?>