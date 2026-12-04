<?php
$conn = new mysqli("localhost", "root", "", "pokemondatabase");

if ($conn->connect_error) {
    die(json_encode(["error" => "Database verbinding mislukt: " . $conn->connect_error]));
}

