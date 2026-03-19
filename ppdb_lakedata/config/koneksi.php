<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbrest_baru"; 

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Koneksi database gagal: " . $koneksi->connect_error]);
    exit();
}
?>