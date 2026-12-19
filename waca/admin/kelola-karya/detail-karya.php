
<?php

$id = $_GET['id'];

$dataKarya = $db->get("karya", ['id_karya' => $id]);

$penulis = $db->get("penulis", [
    'id_penulis' => $dataKarya['id_penulis']
]);

$kategori = $db->get("kategori_karya", [
    'id_kategori' => $dataKarya['id_kategori']
]);

$file = $dataKarya['file_karya'];
$alamatFile = "../" . $file;

$ekstensi = strtolower(pathinfo($file, PATHINFO_EXTENSION));

?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3>Detail Karya</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Karya</h3>
            </div>

            <div class="card-body">

                <p><b>Judul:</b> <?php echo $dataKarya['judul_karya']; ?></p>

                <p><b>Penulis:</b> <?php echo $penulis['nama_pena']; ?></p>

                <p><b>Kategori:</b> <?php echo $kategori['nama_kategori']; ?></p>

                <p><b>Deskripsi:</b> <?php echo $dataKarya['deskripsi']; ?></p>

                <p><b>Isi Karya:</b></p>
                <div class="border rounded p-3 mb-3">
                    <?php echo nl2br($dataKarya['isi_karya']); ?>
                </div>

                <hr>

                <h5>File Karya</h5>

                <?php if (!empty($file)) { ?>

                    <?php if (in_array($ekstensi, ['pdf'])) { ?>

                        <iframe
                            src="<?php echo $alamatFile; ?>"
                            width="100%"
                            height="600px">
                        </iframe>

                    <?php } elseif (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) { ?>

                        <img src="<?php echo $alamatFile; ?>"
                             class="img-fluid"
                             style="max-height: 600px;">

                    <?php } else { ?>

                        <div class="alert alert-info">
                            File Word belum dapat ditampilkan langsung di browser.
                            Silakan unduh file untuk membacanya.
                        </div>

                    <?php } ?>

                    <a href="<?php echo $alamatFile; ?>"
                       download
                       class="btn btn-success mt-3">
                        Download File
                    </a>

                <?php } else { ?>

                    <p>Belum ada file karya.</p>

                <?php } ?>

                <hr>

                <a href="./?page=kelola_karya"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <a href="./?page=form-karya&id=<?php echo $id; ?>"
                   class="btn btn-warning">
                    Edit Karya
                </a>

            </div>
        </div>

    </div>
</div>
