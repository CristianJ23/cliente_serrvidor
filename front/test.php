<?php
$url = "https://c64c5a7da371.ngrok-free.app/services/3";

$context = stream_context_create([
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false
    ]
]);

$response = @file_get_contents($url, false, $context);

var_dump($response);
