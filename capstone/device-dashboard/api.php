<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $serial = $_POST["serial"] ?? "";
    $status = $_POST["status"] ?? "";

    if ($serial === "") {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Serial is required"
        ]);

        exit;
    }

    echo json_encode([
        "success" => true,
        "serial" => $serial,
        "status" => $status
    ]);
}