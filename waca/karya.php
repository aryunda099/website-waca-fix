<?php

require_once 'config.php';
error_reporting(0);

$db = new Database();

$penulis = $db->show("penulis");
$kategori = $db->show("kategori_karya");
$idKategori = 0;

if (isset($_GET['kategori'])) {
    $idKategori = (int) $_GET['kategori'];
}

if ($idKategori > 0) {

    $dataKarya = $db->sql("
        SELECT * FROM karya
        WHERE status = 'terbit'
        AND id_kategori = '$idKategori'
        ORDER BY tanggal_terbit DESC
    ");

} else {

    $dataKarya = $db->sql("
        SELECT * FROM karya
        WHERE status = 'terbit'
        ORDER BY tanggal_terbit DESC
    ");

}

$warnaCover = ['pink', 'yellow', 'green', 'blue', 'purple', 'orange'];

foreach ($dataKarya as $key => $karya) {

    $dataKarya[$key]['nama_penulis'] = 'Penulis WACA';
    $dataKarya[$key]['nama_kategori'] = 'Umum';

    foreach ($penulis as $p) {

        if ($p['id_penulis'] == $karya['id_penulis']) {
            $dataKarya[$key]['nama_penulis'] = $p['nama_pena'];
            break;
        }

    }

    foreach ($kategori as $k) {

        if ($k['id_kategori'] == $karya['id_kategori']) {
            $dataKarya[$key]['nama_kategori'] = $k['nama_kategori'];
            break;
        }

    }

    $dataKarya[$key]['inisial'] = $karya['judul_karya'][0];

    $dataKarya[$key]['warna'] = $warnaCover[$key % count($warnaCover)];

    $coverFile = '';

    if (!empty($karya['gambar_cover'])) {
        $coverFile = $karya['gambar_cover'];
    } elseif (!empty($karya['cover'])) {
        $coverFile = $karya['cover'];
    }

    if (!empty($coverFile) && file_exists('uploads/karya/' . $coverFile)) {
        $dataKarya[$key]['cover_url'] = 'uploads/karya/' . $coverFile;
    } else {
        $dataKarya[$key]['cover_url'] = '';
    }

}

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Karya Sastra - WACA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/beranda.css">
</head>

<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white waca-navbar">
        <div class="container">

            <a href="index.php" class="navbar-brand waca-brand">
                <span class="brand-mark">
                    <img src="assets/img/waca_logo.png" alt="Logo WACA">
                </span>
                <span>WACA</span>
                <small>Wadah Karya dan Baca</small>
            </a>

            <button class="navbar-toggler order-1" type="button"
                    data-toggle="collapse" data-target="#wacaNavbar"
                    aria-controls="wacaNavbar" aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse order-3" id="wacaNavbar">
                <ul class="navbar-nav ml-auto align-items-md-center">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a href="karya.php" class="nav-link active">Karya</a>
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

                    <li class="nav-item nav-auth">
                        <a href="login.php" class="nav-link">Masuk</a>
                    </li>

                    <li class="nav-item ml-md-2">
                        <a href="register.php" class="btn btn-waca-dark">Daftar</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="content-wrapper">

        <section class="waca-hero">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <span class="hero-label">
                            <i class="fas fa-book-open mr-2"></i>
                            RUANG APRESIASI KARYA
                        </span>

                        <h1>
                            Jelajahi Cerita,<br>
                            Temukan Inspirasi.
                        </h1>

                        <p class="hero-description">
                            Temukan beragam karya sastra dari para penulis
                            WACA. Setiap tulisan memiliki cerita, gagasan,
                            dan makna yang layak untuk dibaca.
                        </p>

                        <div class="hero-actions">
                            <a href="#daftar-karya" class="btn btn-waca-primary">
                                <i class="fas fa-book-reader mr-2"></i>
                                Mulai Membaca
                            </a>
                        </div>

                    </div>

                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="hero-art">
                            <div class="art-circle circle-one"></div>
                            <div class="art-circle circle-two"></div>

                            <div class="book-illustration">
                                <i class="fas fa-book-open"></i>
                                <span>Ruang<br>Literasi</span>
                            </div>

                            <div class="floating-note note-top">
                                <i class="fas fa-feather-alt"></i>
                                <span>Setiap kata bermakna.</span>
                            </div>

                            <div class="floating-note note-bottom">
                                <i class="fas fa-heart"></i>
                                <span>Baca dan apresiasi!</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
        <section class="section-waca" id="daftar-karya">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">KOLEKSI WACA</span>
                        <h2>Jelajahi Karya</h2>
                        <p>
                            Bacalah berbagai karya yang telah diterbitkan
                            oleh para penulis.
                        </p>
                    </div>
                </div>

                <div class="row">

                    <?php if (!empty($dataKarya)): ?>

                        <?php foreach ($dataKarya as $karya): ?>

                            <div class="col-md-4 d-flex mb-4">

                                <article class="card waca-work-card waca-editorial-card w-100">

                                    <!-- COVER -->
                                    <a href="detail_karya.php?id=<?= $karya['id_karya']; ?>"
                                       class="work-cover work-cover-editorial <?= $karya['warna']; ?>">

                                        <?php if (!empty($karya['cover_url'])): ?>

                                            <img src="<?= $karya['cover_url']; ?>"
                                                 alt="<?= $karya['judul_karya']; ?>">

                                        <?php else: ?>

                                            <span class="cover-initial">
                                                <?= $karya['inisial']; ?>
                                            </span>

                                        <?php endif; ?>

                                        <small class="cover-badge">
                                            <?= $karya['nama_kategori']; ?>
                                        </small>

                                    </a>

                                    <!-- INFORMASI KARYA -->
                                    <div class="card-body d-flex flex-column">

                                        <div class="work-author-row">

                                            <span class="author-avatar">
                                                <?= $karya['nama_penulis'][0]; ?>
                                            </span>

                                            <div class="work-author-meta">
                                                <strong>
                                                    <?= $karya['nama_penulis']; ?>
                                                </strong>

                                                <span>
                                                    <?= $karya['nama_kategori']; ?>
                                                </span>
                                            </div>

                                        </div>

                                        <h3 class="work-title">
                                            <a href="detail_karya.php?id=<?= $karya['id_karya']; ?>">
                                                <?= $karya['judul_karya']; ?>
                                            </a>
                                        </h3>

                                        <p class="work-excerpt">
                                            <?= $karya['deskripsi']; ?>
                                        </p>

                                        <a href="detail_karya.php?id=<?= $karya['id_karya']; ?>"
                                           class="work-read-more mt-auto">

                                            BACA KARYA
                                            <i class="fas fa-arrow-right ml-1"></i>

                                        </a>

                                    </div>

                                    <div class="work-card-footer">

                                        <span>
                                            <?= date('d-m-Y', strtotime($karya['tanggal_terbit'])); ?>
                                        </span>

                                        <span class="footer-dot">&bull;</span>

                                        <span>
                                            <?= $karya['nama_kategori']; ?>
                                        </span>

                                    </div>

                                </article>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-12 text-center py-5">

                            <i class="fas fa-book-open fa-3x mb-3"
                               style="color: #d6a6bd;"></i>

                            <h4>Belum Ada Karya</h4>

                            <p class="text-muted">
                                Saat ini belum ada karya yang diterbitkan.
                                Silakan kunjungi kembali nanti.
                            </p>

                            <a href="index.php" class="btn btn-waca-primary">
                                Kembali ke Beranda
                            </a>

                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </section>

        <section class="join-section">
            <div class="container">

                <div class="join-panel">

                    <div>
                        <span class="section-eyebrow">WAKTUNYA BERKARYA</span>

                        <h2>Punya cerita untuk dibagikan?</h2>

                        <p>
                            Jadikan WACA sebagai ruang untuk
                            memperkenalkan ide dan karyamu.
                        </p>
                    </div>

                    <a href="register.php" class="btn btn-waca-primary">
                        Gabung dengan WACA
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>

                </div>
            </div>
        </section>

    </div>

    <footer class="main-footer waca-footer">
        <div class="container d-md-flex justify-content-between">

            <strong>WACA</strong>

            <span>
                Wadah Karya dan Baca &mdash;
                Ruang untuk membaca, menulis, dan berkarya.
            </span>

            <span>
                &copy; <?= date('Y'); ?> WACA
            </span>

        </div>
    </footer>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>

</body>
</html>
