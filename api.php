<?php
header("Content-Type: application/json");

$data = [
  "status" => "success",
  "message" => "API berjalan",
  "data" => [
    "nama" => "Contoh User",
    "email" => "user@email.com"
  ]
];

echo json_encode($data);