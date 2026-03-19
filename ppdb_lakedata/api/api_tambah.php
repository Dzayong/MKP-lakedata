<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
include_once '../config/koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nisn) && !empty($data->nama_lengkap) && !empty($data->asal_sekolah)) {
    $nisn = $data->nisn;
    $nama_lengkap = $data->nama_lengkap;
    $asal_sekolah = $data->asal_sekolah;
    $jenis_kelamin = $data->jenis_kelamin;

    $sql = "INSERT INTO calon_siswa (nisn, nama_lengkap, asal_sekolah, jenis_kelamin, status) 
            VALUES ('$nisn', '$nama_lengkap', '$asal_sekolah', '$jenis_kelamin', 'Pending')";

    if ($koneksi->query($sql) === TRUE) {
        http_response_code(201);
        echo json_encode(["message" => "Berhasil ditambah."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal: " . $koneksi->error]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap."]);
}
?>