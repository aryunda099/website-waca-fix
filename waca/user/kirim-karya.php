<?php

$idUser = $_SESSION['id_user'];

$dataPenulis = $db->sql(
    "SELECT * FROM penulis WHERE id_user='$idUser'"
);

$kategori = $db->show("kategori_karya");

$pesan = "";

if (isset($_POST['csimpan'])) {

    if (!empty($dataPenulis)) {

        $idPenulis = $dataPenulis[0]['id_penulis'];

        $tkategori = $_POST['tkategori'];
        $tjudul = $_POST['tjudul'];
        $tdeskripsi = $_POST['tdeskripsi'];
        $tisi = $_POST['tisi'];

        $dataKategori = $db->get("kategori_karya", [
            'id_kategori' => $tkategori
        ]);

        $namaKategori = strtolower($dataKategori['nama_kategori']);

        if ($namaKategori == 'lukisan') {
            $format = ['jpg', 'jpeg', 'png', 'webp'];
        } else {
            $format = ['pdf', 'doc', 'docx'];
        }

        $namaFile = $_FILES['tfile']['name'];
        $tmpFile = $_FILES['tfile']['tmp_name'];
        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (in_array($ekstensi, $format)) {

            $namaBaru = time() . "_" . uniqid() . "." . $ekstensi;
            $folder = __DIR__ . "/../uploads/karya/";

            if (move_uploaded_file($tmpFile, $folder . $namaBaru)) {

                $fileKarya = "uploads/karya/" . $namaBaru;

                // Menyimpan data karya
                $simpan = $db->insert("karya", [
                    'id_penulis' => $idPenulis,
                    'id_kategori' => $tkategori,
                    'judul_karya' => $tjudul,
                    'deskripsi' => $tdeskripsi,
                    'isi_karya' => $tisi,
                    'file_karya' => $fileKarya,
                    'status' => 'menunggu',
                    'tanggal_kirim' => date("Y-m-d H:i:s")
                ]);

                if ($simpan) {
                    $pesan = "Karya berhasil dikirim!";
                } else {
                    $pesan = "Karya gagal disimpan ke database!";
                }

            } else {
                $pesan = "File gagal diunggah!";
            }

        } else {
            $pesan = "Format file tidak sesuai dengan kategori karya!";
        }

    } else {
        $pesan = "Data penulis tidak ditemukan!";
    }
}

?>

<div class="container-fluid"><br>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kirim Karya</h3>
        </div>

        <div class="card-body">

           <?php if (!empty($pesan)) { ?>
                <div class="alert <?= $simpan ? 'alert-success' : 'alert-danger'; ?>">
                    <?= $pesan; ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Judul Karya</label>
                    <input type="text" name="tjudul"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Kategori Karya</label>
                    <select name="tkategori"
                        class="form-control" required>

                        <option value="">-- Pilih Kategori --</option>

                        <?php foreach ($kategori as $k) { ?>
                            <option value="<?= $k['id_kategori']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Deskripsi Karya</label>
                    <textarea name="tdeskripsi"
                        class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Isi Karya</label>
                    <textarea name="tisi"
                        class="form-control" rows="8" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label>File Karya</label>
                    <input type="file" name="tfile"
                        class="form-control" required>

                    <small class="text-muted">
                        Cerpen, Esai, dan Resensi: PDF, DOC, DOCX.
                        Lukisan: JPG, JPEG, PNG, WEBP.
                    </small>
                </div>

                <button type="submit" name="csimpan"
                    class="btn btn-primary">
                    Kirim Karya
                </button>

            </form>

        </div>
    </div>

</div>
