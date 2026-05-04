<?php
include("../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $data->username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($data->password, $user['password'])) {
        echo json_encode(["message" => "Login OK"]);
    } else {
        echo json_encode(["error" => "Password errata"]);
    }
} else {
    echo json_encode(["error" => "Utente non trovato"]);
}
?>