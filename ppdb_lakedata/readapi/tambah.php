<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pendaftar</title>
    <link rel="stylesheet" href="layout/CSS/style.css">
</head>
<body>
    <h2>Tambah Data Pendaftar</h2>
    <a href="tampil.php" class="btn" style="background-color: #6c757d;">Kembali</a>
    <div class="container">
        <?php
        if (isset($_POST['submit'])) {
            $url_api = "http://localhost/ppdb_lakedata/api/api_tambah.php";
            $data = [
                "nisn" => $_POST['nisn'],
                "nama_lengkap" => $_POST['nama_lengkap'],
                "asal_sekolah" => $_POST['asal_sekolah'],
                "jenis_kelamin" => $_POST['jenis_kelamin']
            ];

            $ch = curl_init($url_api);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            
            $result = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpcode == 201) {
                echo "<p style='color: green; font-weight:bold;'>Berhasil! Data masuk ke database.</p>";
            } else {
                echo "<div style='background-color: #ffe6e6; border: 1px solid red; padding: 10px; margin-bottom: 15px;'>";
                echo "<strong style='color: red;'>GAGAL MENYIMPAN!</strong><br>";
                echo "Kode Error: <b>" . $httpcode . "</b><br>";
                echo "Respon Server: <i>" . $result . "</i>";
                echo "</div>";
            }
        }
        ?>
        <form action="" method="POST">
            <div class="form-group"><label>NISN:</label><input type="text" name="nisn" required></div>
            <div class="form-group"><label>Nama Lengkap:</label><input type="text" name="nama_lengkap" required></div>
            <div class="form-group"><label>Asal Sekolah:</label><input type="text" name="asal_sekolah" required></div>
            <div class="form-group">
                <label>Jenis Kelamin:</label>
                <select name="jenis_kelamin" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <button type="submit" name="submit" class="btn btn-tambah">Simpan Pendaftar</button>
        </form>
    </div>
</body>
</html>