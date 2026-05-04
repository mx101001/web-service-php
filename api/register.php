<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$pass = password_hash($data->password, PASSWORD_DEFAULT);

$stmt->bind_param("ss", $data->username, $pass);

if ($stmt->execute()) {
    echo json_encode(["message" => "Registrazione OK"]);
} else {
    echo json_encode(["error" => "Errore registrazione"]);
}
?>