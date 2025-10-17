<?php

header("Content-Type: application/json");

$cat_fact_url =  "https://catfact.ninja/fact";

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $cat_fact_url,
    CURLOPT_RETURNTRANSFER => true
]);

$response = curl_exec($ch);
$data =  json_decode($response);

$method = $_SERVER['REQUEST_METHOD'];
if ($method == "GET") {
    echo json_encode([
        "status" => "success",
        "user" => [
            "email" => "jojothomas1515@gmail.com",
            "name" => "Jojo Thomas",
            "stack" => "php"
        ],
        "timestamp" => (new DateTime("now", new DateTimeZone("UTC") ))->format("Y-m-d\TH:i:s.vp"),
        "fact" =>  $data->fact,

    ]);
}
