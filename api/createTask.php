<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$stmt = $conn->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
$stmt->bind_param("ss", $data->title, $data->description);

if ($stmt->execute()) {
    echo json_encode(["message" => "Task creato"]);
} else {
    echo json_encode(["error" => "Errore"]);
}
?>