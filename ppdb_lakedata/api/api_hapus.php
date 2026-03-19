<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
include_once '../config/koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $id = $data->id;
    $sql = "DELETE FROM calon_siswa WHERE id = '$id'";

    if ($koneksi->query($sql) === TRUE) {
        http_response_code(200);
        echo json_encode(["message" => "Berhasil dihapus."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal dihapus."]);
    }
}
?>