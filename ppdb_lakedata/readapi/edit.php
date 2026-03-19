<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pendaftar</title>
    <link rel="stylesheet" href="layout/CSS/style.css">
</head>
<body>
    <h2>Edit Data Pendaftar</h2>
    <a href="tampil.php" class="btn" style="background-color: #6c757d;">Kembali</a>
    <div class="container">
        <?php
        $id = isset($_GET['id']) ? $_GET['id'] : '';

        // Proses Update
        if (isset($_POST['submit'])) {
            $url_update = "http://localhost/ppdb_lakedata/api/api_ubah.php";
            $data_update = [
                "id" => $id,
                "nisn" => $_POST['nisn'],
                "nama_lengkap" => $_POST['nama_lengkap'],
                "asal_sekolah" => $_POST['asal_sekolah'],
                "jenis_kelamin" => $_POST['jenis_kelamin'],
                "status" => $_POST['status']
            ];

            $ch = curl_init($url_update);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_update));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $result = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpcode == 200) {
                echo "<p style='color: green; font-weight:bold;'>Data berhasil diperbarui!</p>";
            } else {
                echo "<p style='color: red;'>Gagal Update. Kode Error: $httpcode</p>";
            }
        }

        // Ambil Data Lama
        $url_get = "http://localhost/ppdb_lakedata/api/api_edit.php?id=" . $id;
        $response = @file_get_contents($url_get);
        $siswa = json_decode($response, true);
        ?>

        <?php if($siswa && !isset($siswa['message'])): ?>
        <form action="" method="POST">
            <div class="form-group"><label>NISN:</label><input type="text" name="nisn" value="<?= $siswa['nisn'] ?>" required></div>
            <div class="form-group"><label>Nama Lengkap:</label><input type="text" name="nama_lengkap" value="<?= $siswa['nama_lengkap'] ?>" required></div>
            <div class="form-group"><label>Asal Sekolah:</label><input type="text" name="asal_sekolah" value="<?= $siswa['asal_sekolah'] ?>" required></div>
            <div class="form-group">
                <label>Jenis Kelamin:</label>
                <select name="jenis_kelamin" required>
                    <option value="L" <?= ($siswa['jenis_kelamin'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= ($siswa['jenis_kelamin'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status:</label>
                <select name="status" required>
                    <option value="Pending" <?= ($siswa['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                    <option value="Diterima" <?= ($siswa['status'] == 'Diterima') ? 'selected' : '' ?>>Diterima</option>
                    <option value="Ditolak" <?= ($siswa['status'] == 'Ditolak') ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            <button type="submit" name="submit" class="btn btn-edit">Update Pendaftar</button>
        </form>
        <?php else: echo "<p>Data tidak ditemukan.</p>"; endif; ?>
    </div>
</body>
</html>