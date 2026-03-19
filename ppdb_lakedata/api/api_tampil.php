<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include_once '../config/koneksi.php';

$sql = "SELECT * FROM calon_siswa ORDER BY id DESC";
$result = $koneksi->query($sql);

$data_siswa = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        array_push($data_siswa, $row);
    }
}
http_response_code(200);
echo json_encode($data_siswa);
?>