<?php
$conn = new mysqli("localhost", "root", "", "taskdb");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connessione fallita"]));
}

header("Content-Type: application/json");
?>