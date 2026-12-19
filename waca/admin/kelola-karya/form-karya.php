
<?php

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (!empty($id)) {
    $dataKarya = $db->get("karya", ['id_karya' => $id]);
}

$penulis = $db->show("penulis");
$kategori = $db->show("kategori_karya");

$pesan = "";

if (isset($_POST['csimpan'])) {

    $tpenulis = $_POST['tpenulis'];
    $tkategori = $_POST['tkategori'];
    $tjudul = $_POST['tjudul'];
    $tdeskripsi = $_POST['tdeskripsi'];
    $tisi = $_POST['tisi'];
    $tstatus = $_POST['tstatus'];
    $talasan = trim($_POST['talasan'] ?? '');

    if ($tstatus == 'ditolak' && empty($talasan)) {
        $pesan = "Alasan penolakan wajib diisi!";
    }

    $tfile = '';

    if (!empty($id)) {
        $tfile = $dataKarya['file_karya'];
    }

    if (empty($pesan) && !empty($_FILES['file_karya']['name'])) {

        $namaFile = $_FILES['file_karya']['name'];
        $tmpFile = $_FILES['file_karya']['tmp_name'];

        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (in_array($ekstensi, ['pdf', 'doc', 'docx'])) {

            $namaBaru = time() . "_" . basename($namaFile);
            $folder = __DIR__ . "/../../uploads/karya/";

            if (move_uploaded_file($tmpFile, $folder . $namaBaru)) {
                $tfile = "uploads/karya/" . $namaBaru;
            } else {
                $pesan = "File gagal diunggah.";
            }

        } else {
            $pesan = "Format file harus PDF, DOC, atau DOCX.";
        }
    }

    if (empty($pesan)) {

        if ($tstatus == 'terbit') {

            if (!empty($id) && $dataKarya['status'] == 'terbit') {
                $tanggalTerbit = $dataKarya['tanggal_terbit'];
            } else {
                $tanggalTerbit = date("Y-m-d H:i:s");
            }

        } else {
            $tanggalTerbit = null;
        }

        if ($tstatus != 'ditolak') {
            $talasan = null;
        }

        if (empty($id)) {

            $db->insert("karya", [
                'id_penulis' => $tpenulis,
                'id_kategori' => $tkategori,
                'judul_karya' => $tjudul,
                'deskripsi' => $tdeskripsi,
                'isi_karya' => $tisi,
                'file_karya' => $tfile,
                'status' => $tstatus,
                'alasan_penolakan' => $talasan,
                'tanggal_kirim' => date("Y-m-d H:i:s"),
                'tanggal_terbit' => $tanggalTerbit
            ]);

       } else {

        $ubah = $db->save("karya", [
            'id_penulis' => $tpenulis,
            'id_kategori' => $tkategori,
            'judul_karya' => $tjudul,
            'deskripsi' => $tdeskripsi,
            'isi_karya' => $tisi,
            'file_karya' => $tfile,
            'status' => $tstatus,
            'alasan_penolakan' => $talasan
        ], ['id_karya' => $id]);

        if ($ubah) {

            if ($tstatus == 'terbit') {
                $db->save("karya", [
                    'tanggal_terbit' => $tanggalTerbit
                ], ['id_karya' => $id]);
            } else {
                $db->sql("UPDATE karya SET tanggal_terbit = NULL WHERE id_karya = '$id'");
            }
    }
}
        echo "<script>
            window.location.assign('./?page=kelola_karya&pesan=sukses');
        </script>";
    }
}

?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3>
            <?php
            if (empty($id)) {
                echo "Tambah Karya";
            } else {
                echo "Edit Karya";
            }
            ?>
        </h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Data Karya</h3>
            </div>

            <div class="card-body">

                <?php if (!empty($pesan)) { ?>
                    <div class="alert alert-danger">
                        <?php echo $pesan; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>

                        <select name="tpenulis" class="form-control" required>

                            <option value="">-- Pilih Penulis --</option>

                            <?php foreach ($penulis as $p) { ?>

                                <option value="<?php echo $p['id_penulis']; ?>"
                                    <?php
                                    if (!empty($id) && $dataKarya['id_penulis'] == $p['id_penulis']) {
                                        echo "selected";
                                    }
                                    ?>>
                                    <?php echo $p['nama_pena']; ?>
                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori Karya</label>

                        <select name="tkategori" class="form-control" required>

                            <option value="">-- Pilih Kategori --</option>

                            <?php foreach ($kategori as $k) { ?>

                                <option value="<?php echo $k['id_kategori']; ?>"
                                    <?php
                                    if (!empty($id) && $dataKarya['id_kategori'] == $k['id_kategori']) {
                                        echo "selected";
                                    }
                                    ?>>
                                    <?php echo $k['nama_kategori']; ?>
                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul Karya</label>

                        <input type="text"
                               name="tjudul"
                               class="form-control"
                               value="<?php echo !empty($id) ? $dataKarya['judul_karya'] : ''; ?>"
                               placeholder="Masukkan judul karya"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>

                        <textarea name="tdeskripsi"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan deskripsi karya"><?php echo !empty($id) ? $dataKarya['deskripsi'] : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi Karya</label>

                        <textarea name="tisi"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Masukkan isi karya"><?php echo !empty($id) ? $dataKarya['isi_karya'] : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File Karya (PDF, DOC, DOCX)</label>

                        <input type="file"
                               name="file_karya"
                               class="form-control"
                               accept=".pdf,.doc,.docx">

                        <?php if (!empty($id) && !empty($dataKarya['file_karya'])) { ?>
                            <small class="text-muted">
                                File saat ini: <?php echo $dataKarya['file_karya']; ?>
                            </small>
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="tstatus" class="form-control" required>

                            <option value="menunggu"
                                <?php
                                if (empty($id) || $dataKarya['status'] == 'menunggu') {
                                    echo "selected";
                                }
                                ?>>
                                Menunggu
                            </option>

                            <option value="terbit"
                                <?php
                                if (!empty($id) && $dataKarya['status'] == 'terbit') {
                                    echo "selected";
                                }
                                ?>>
                                Terbit
                            </option>

                            <option value="ditolak"
                                <?php
                                if (!empty($id) && $dataKarya['status'] == 'ditolak') {
                                    echo "selected";
                                }
                                ?>>
                                Ditolak
                            </option>

                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>

                        <textarea name="talasan"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan alasan jika karya ditolak"><?php echo !empty($id) ? $dataKarya['alasan_penolakan'] : ''; ?></textarea>

                        <small class="text-muted">
                            Wajib diisi jika status karya Ditolak.
                        </small>
                    </div>

                    <button type="submit" name="csimpan" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="./?page=kelola_karya" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>