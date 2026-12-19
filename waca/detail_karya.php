<?php

require_once 'config.php';
error_reporting(0);

$db = new Database();

$id = '';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$data = $db->sql("SELECT * FROM karya WHERE id_karya='$id' AND status='terbit'");

$penulis = $db->show("penulis");
$kategori = $db->show("kategori_karya");

$namaPenulis = "Penulis";
$namaKategori = "Tanpa Kategori";
$gambar = "";
$fileKarya = "";

if (!empty($data)) {

    $karya = $data[0];

    foreach ($penulis as $p) {

        if ($p['id_penulis'] == $karya['id_penulis']) {
            $namaPenulis = $p['nama_pena'];
            break;
        }

    }

    foreach ($kategori as $k) {

        if ($k['id_kategori'] == $karya['id_kategori']) {
            $namaKategori = $k['nama_kategori'];
            break;
        }

    }

    if (!empty($karya['file_karya'])) {
        $fileKarya = $karya['file_karya'];
    }

    if (!empty($karya['gambar_cover'])) {
        $gambar = $karya['gambar_cover'];
    } elseif (!empty($karya['cover'])) {
        $gambar = $karya['cover'];
    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Karya - WACA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/beranda.css">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

</head>

<body class="hold-transition layout-top-nav">

<div class="wrapper">

    <nav class="main-header navbar navbar-expand-md navbar-light waca-navbar">

        <div class="container">

            <a href="index.php" class="navbar-brand waca-brand">

                <span class="brand-mark">
                    <img src="assets/img/waca_logo.png" alt="WACA">
                </span>

                <span>
                    WACA
                    <small>Wadah Karya dan Baca</small>
                </span>

            </a>

            <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarWaca">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse order-3" id="navbarWaca">

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a href="karya.php" class="nav-link">Karya</a>
                    </li>

                    <li class="nav-item dropdown">

                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            Kategori
                        </a>

                        <div class="dropdown-menu">

                            <a href="karya.php" class="dropdown-item">
                                Semua Karya
                            </a>

                            <?php
                            foreach ($kategori as $k) {
                            ?>

                                <a href="karya.php?kategori=<?php echo $k['id_kategori']; ?>" class="dropdown-item">
                                    <?php echo $k['nama_kategori']; ?>
                                </a>

                            <?php
                            }
                            ?>

                        </div>

                    </li>

                    <li class="nav-item">
                        <a href="tentang.php" class="nav-link">Tentang</a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <div class="content-wrapper">

        <section class="content">

            <div class="container">

                <?php
                if (!empty($data)) {
                ?>

                    <div class="kotak-baca">

                        <a href="karya.php" class="btn btn-waca-outline mb-4">
                            <i class="fas fa-arrow-left"></i> Kembali ke Karya
                        </a>

                        <div class="text-center mb-4">

                            <span class="work-category">
                                <?php echo $namaKategori; ?>
                            </span>

                            <h2>
                                <?php echo $karya['judul_karya']; ?>
                            </h2>

                            <p>

                                <i class="fas fa-user"></i>
                                <?php echo $namaPenulis; ?>

                                &nbsp; | &nbsp;

                                <i class="fas fa-calendar-alt"></i>

                                <?php
                                if (!empty($karya['tanggal_terbit'])) {
                                    echo date('d-m-Y', strtotime($karya['tanggal_terbit']));
                                } else {
                                    echo "-";
                                }
                                ?>

                            </p>

                        </div>

                                                
                        <div class="mt-4">

                            <h5 class="font-weight-bold mb-3">
                                <i class="fas fa-book-open"></i> Isi Karya
                            </h5>

                            <?php

                            if (!empty($fileKarya) && file_exists($fileKarya)) {

                                $jenisFile = strtolower(pathinfo($fileKarya, PATHINFO_EXTENSION));

                                if ($jenisFile == 'jpg' || $jenisFile == 'jpeg' || $jenisFile == 'png' || $jenisFile == 'gif') {

                            ?>

                                    <div class="kotak-gambar">
                                        <img src="<?php echo $fileKarya; ?>" alt="Gambar Karya">
                                    </div>

                            <?php

                                } elseif ($jenisFile == 'pdf') {

                            ?>

                                    <iframe src="<?php echo $fileKarya; ?>" class="frame-pdf"></iframe>

                            <?php

                                } else {

                            ?>

                                    <p>File karya berupa dokumen dan tidak dapat ditampilkan langsung.</p>

                                    <a href="<?php echo $fileKarya; ?>" target="_blank" class="btn btn-waca-primary">
                                        <i class="fas fa-download"></i> Unduh File Karya
                                    </a>

                            <?php

                                }

                            } else {

                            ?>

                                <div class="kotak-teks">
                                    <?php
                                    echo $karya['isi_karya'];
                                    ?>
                                </div>

                            <?php

                            }

                            ?>

                        </div>


                        <div class="kotak-deskripsi">

                            <h5>Deskripsi Karya</h5>

                            <p>
                                <?php echo $karya['deskripsi']; ?>
                            </p>

                        </div>



                    </div>

                <?php
                } else {
                ?>

                    <div class="kotak-baca text-center">

                        <h4>Karya Tidak Ditemukan</h4>

                        <p>Karya mungkin sudah tidak tersedia atau belum diterbitkan.</p>

                        <a href="karya.php" class="btn btn-waca-primary">
                            Kembali ke Halaman Karya
                        </a>

                    </div>

                <?php
                }
                ?>

            </div>

        </section>

    </div>

    <footer class="main-footer waca-footer">

        <div class="container text-center">

            <strong>© 2026 WACA.</strong> Wadah Karya dan Baca.

        </div>

    </footer>

</div>

<!-- Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>

</html>
