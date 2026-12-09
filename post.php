<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "POST method required"]);
    exit;
}

try {
    require __DIR__ . "/db.php";

    $data = json_decode(
        file_get_contents("php://input"), true
    );

    $species = trim($data["species_name"] ?? "");
    $site = trim($data["site"] ?? "");
    $date = $data["observation_date"] ?? "";
    $observer = trim($data["observer"] ?? "");

    $count = filter_var(
        $data["bird_count"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $species === "" ||
        $site === "" ||
        $date === "" ||
        $observer === "" ||
        $count === false ||
        $count < 0
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid observation"]);
        exit;
    }

    $sql = "INSERT INTO bird_observations
            (species_name, site, observation_date,
             bird_count, observer)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $species,
        $site,
        $date,
        $count,
        $observer
    ]);

    http_response_code(201);

    echo json_encode([
        "success" => true,
        "message" => "Observation added successfully"
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error"]);
}