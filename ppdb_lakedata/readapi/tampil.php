<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data PPDB</title>
    <link rel="stylesheet" href="layout/CSS/style.css">
</head>
<body>
    <?php
    // Proses Hapus Data
    if (isset($_GET['hapus_id'])) {
        $url_hapus = "http://localhost/ppdb_lakedata/api/api_hapus.php";
        $data_hapus = ["id" => $_GET['hapus_id']];
        
        $ch = curl_init($url_hapus);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_hapus));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_exec($ch);
        curl_close($ch);
        
        echo "<script>window.location.href='tampil.php';</script>";
    }
    ?>

    <h2>Data Pendaftar PPDB</h2>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Pendaftar</a>

    <table>
        <thead>
            <tr>
                <th>No</th><th>NISN</th><th>Nama Lengkap</th><th>Asal Sekolah</th><th>L/P</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $url_api = "http://localhost/ppdb_lakedata/api/api_tampil.php";
            $response = @file_get_contents($url_api);
            $data_siswa = json_decode($response, true);

            if (!empty($data_siswa) && !isset($data_siswa['message'])) {
                $no = 1;
                foreach ($data_siswa as $siswa) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . $siswa['nisn'] . "</td>";
                    echo "<td>" . $siswa['nama_lengkap'] . "</td>";
                    echo "<td>" . $siswa['asal_sekolah'] . "</td>";
                    echo "<td>" . $siswa['jenis_kelamin'] . "</td>";
                    echo "<td>" . $siswa['status'] . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $siswa['id'] . "' class='btn btn-edit'>Edit</a> 
                            <a href='tampil.php?hapus_id=" . $siswa['id'] . "' class='btn btn-hapus' onclick='return confirm(\"Yakin hapus data?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>