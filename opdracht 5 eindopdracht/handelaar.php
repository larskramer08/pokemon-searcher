<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

require 'database.php';

if ($conn->connect_error) {
    die(json_encode(["error" => "Database verbinding mislukt: " . $conn->connect_error]));
}

$name = strtolower($_GET["name"] ?? '');

if (!$name) {
    echo json_encode(["error" => "Geen Pokémon-naam ingevoerd!"]);
    exit;
}

$sql = "SELECT * FROM data WHERE LOWER(`naam`) = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die(json_encode(["error" => "SQL-fout: " . $conn->error]));
}

$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();
$pokemon = $result->fetch_assoc();

if ($pokemon) {
    echo json_encode([
        "name"    => ucfirst($pokemon["naam"]),
        "type"    => ucfirst($pokemon["type"]),
        "hp"      => $pokemon["hp"],
        "attack"  => $pokemon["attack"],
        "defense" => $pokemon["defense"],
        "source"  => "Database"
    ]);
} else {
    $api_url = "https://pokeapi.co/api/v2/pokemon/" . $name;
    $api_response = @file_get_contents($api_url);

    if ($api_response) {
        $api_data = json_decode($api_response, true);

        if ($api_data) {
            $type = $api_data["types"][0]["type"]["name"];
            $hp = $api_data["stats"][0]["base_stat"];
            $attack = $api_data["stats"][1]["base_stat"];
            $defense = $api_data["stats"][2]["base_stat"];

            echo json_encode([
                "name"    => ucfirst($name),
                "type"    => ucfirst($type),
                "hp"      => $hp,
                "attack"  => $attack,
                "defense" => $defense,
                "source"  => "PokéAPI"
            ]);
        } else {
            echo json_encode(["error" => "Ongeldig antwoord!."]);
        }
    } else {
        echo json_encode(["error" => "Pokémon niet gevonden in de database of API!"]);
    }
}

$conn->close();
?>
