<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["error" => "GET method required"]);
    exit;
}

try {
    require __DIR__ . "/db.php";

    $species = trim($_GET["species"] ?? "");

    if ($species !== "") {
        $sql = "SELECT * FROM bird_observations
                WHERE species_name = ?
                ORDER BY observation_date DESC,
                         observation_id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$species]);

    } else {
        $sql = "SELECT * FROM bird_observations
                ORDER BY observation_date DESC,
                         observation_id DESC";

        $stmt = $pdo->query($sql);
    }

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($records);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error"]);
}