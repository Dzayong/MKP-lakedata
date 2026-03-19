<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
include_once '../config/koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->nisn)) {
    $id = $data->id;
    $nisn = $data->nisn;
    $nama_lengkap = $data->nama_lengkap;
    $asal_sekolah = $data->asal_sekolah;
    $jenis_kelamin = $data->jenis_kelamin;
    $status = $data->status;

    $sql = "UPDATE calon_siswa SET 
            nisn = '$nisn', nama_lengkap = '$nama_lengkap', 
            asal_sekolah = '$asal_sekolah', jenis_kelamin = '$jenis_kelamin', status = '$status'
            WHERE id = '$id'";

    if ($koneksi->query($sql) === TRUE) {
        http_response_code(200);
        echo json_encode(["message" => "Berhasil diupdate."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal diupdate."]);
    }
}
?>