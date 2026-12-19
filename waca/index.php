
<?php
require_once 'config.php';
error_reporting(0);

$db = new Database();

$karyaTerbaru = $db->sql("
    SELECT * FROM karya
    WHERE status = 'terbit'
    ORDER BY tanggal_terbit DESC
    LIMIT 3
");

$penulis = $db->show("penulis");
$kategori = $db->show("kategori_karya");

$warnaCover = ['pink', 'yellow', 'green'];

foreach ($karyaTerbaru as $key => $karya) {

    $karyaTerbaru[$key]['nama_penulis'] = 'Penulis WACA';
    $karyaTerbaru[$key]['nama_kategori'] = 'Umum';

    foreach ($penulis as $p) {
        if ($p['id_penulis'] == $karya['id_penulis']) {
            $karyaTerbaru[$key]['nama_penulis'] = $p['nama_pena'];
            break;
        }
    }

    foreach ($kategori as $k) {
        if ($k['id_kategori'] == $karya['id_kategori']) {
            $karyaTerbaru[$key]['nama_kategori'] = $k['nama_kategori'];
            break;
        }
    }

    $karyaTerbaru[$key]['warna'] = $warnaCover[$key];

    $karyaTerbaru[$key]['inisial'] = 'W';

    if (!empty($karya['judul_karya'])) {
        $karyaTerbaru[$key]['inisial'] = $karya['judul_karya'][0];
    }

    $karyaTerbaru[$key]['tanggal_label'] = 'Baru saja';

    if (!empty($karya['tanggal_terbit'])) {
        $karyaTerbaru[$key]['tanggal_label'] =
            date('d-m-Y', strtotime($karya['tanggal_terbit']));
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WACA - Wadah Karya dan Baca</title>

    <!-- AdminLTE 3.2.0: CSS inti template -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <!-- Font Awesome untuk ikon AdminLTE -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Font website -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- CSS khusus identitas WACA -->
    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/beranda.css">
</head>

<!-- layout-top-nav adalah opsi layout resmi AdminLTE 3 -->
<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <!-- NAVBAR: struktur main-header dan navbar dari AdminLTE -->
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white waca-navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand waca-brand">
                <span class="brand-mark"><img src="assets/img/waca_logo.png" alt="Logo WACA"></span>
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
                        <a href="index.php" class="nav-link active">Beranda</a>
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

    <!-- CONTENT WRAPPER: bagian konten utama AdminLTE -->
    <div class="content-wrapper">

        <!-- HERO -->
        <section class="waca-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <span class="hero-label">
                            <i class="fas fa-feather-alt mr-2"></i>
                            RUANG BERTUMBUH BAGI KARYA
                        </span>

                        <h1>Setiap Kata Punya Cerita,<br>
                            Setiap Karya Punya Makna.</h1>

                        <p class="hero-description">
                            Wadah untuk membaca, menulis, dan membagikan karya.
                            Mari tumbuhkan budaya literasi melalui ide dan kreativitas.
                        </p>

                        <div class="hero-actions">
                            <a href="register.php" class="btn btn-waca-primary">
                                <i class="fas fa-pen-nib mr-2"></i> Kirim Karya
                            </a>
                            <a href="#karya" class="btn btn-waca-outline">
                                Jelajahi Karya <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="hero-art">
                            <div class="art-circle circle-one"></div>
                            <div class="art-circle circle-two"></div>
                            <div class="book-illustration">
                                <i class="fas fa-book-open"></i>
                                <span>Ruang<br>Inspirasi</span>
                            </div>
                            <div class="floating-note note-top">
                                <i class="fas fa-quote-left"></i>
                                <span>Mulai dari satu kata.</span>
                            </div>
                            <div class="floating-note note-bottom">
                                <i class="fas fa-pen-fancy"></i>
                                <span>Bagikan karyamu!</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- KARYA TERBARU -->
        <section class="section-waca" id="karya">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">TEMUKAN INSPIRASI</span>
                        <h2>Karya Terbaru</h2>
                        <p>Jelajahi ide dan cerita yang dibagikan oleh para penulis.</p>
                    </div>
                    <a href="karya.php" class="link-waca">
                        Lihat semua karya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                
<div class="row">

    <?php if (!empty($karyaTerbaru)): ?>

        <?php foreach ($karyaTerbaru as $karya): ?>

            <div class="col-md-4 d-flex mb-4">

                <article class="card waca-work-card waca-editorial-card w-100">

                    <a href="detail_karya.php?id=<?php echo $karya['id_karya']; ?>"
                       class="work-cover work-cover-editorial <?php echo $karya['warna']; ?>">

                        <span class="cover-initial">
                            <?php echo $karya['inisial']; ?>
                        </span>

                        <small class="cover-badge">
                            <?php echo $karya['nama_kategori']; ?>
                        </small>

                    </a>

                    <div class="card-body d-flex flex-column">

                        <div class="work-author-row">

                            <span class="author-avatar">
                                <?php
                                if (!empty($karya['nama_penulis'])) {
                                    echo $karya['nama_penulis'][0];
                                } else {
                                    echo 'P';
                                }
                                ?>
                            </span>

                            <div class="work-author-meta">
                                <strong>
                                    <?php echo $karya['nama_penulis']; ?>
                                </strong>

                                <span>
                                    <?php echo $karya['nama_kategori']; ?>
                                </span>
                            </div>

                        </div>

                        <h3 class="work-title">
                            <a href="detail_karya.php?id=<?php echo $karya['id_karya']; ?>">
                                <?php echo $karya['judul_karya']; ?>
                            </a>
                        </h3>

                        <p class="work-excerpt">
                            <?php
                            $deskripsi = $karya['deskripsi'];

                            if (strlen($deskripsi) > 115) {
                                echo substr($deskripsi, 0, 115) . '...';
                            } else {
                                echo $deskripsi;
                            }
                            ?>
                        </p>

                        <a href="detail_karya.php?id=<?php echo $karya['id_karya']; ?>"
                           class="work-read-more mt-auto">

                            BACA KARYA
                            <i class="fas fa-arrow-right ml-1"></i>

                        </a>

                    </div>

                    <div class="work-card-footer">

                        <span>
                            <?php echo $karya['tanggal_label']; ?>
                        </span>

                        <span class="footer-dot">&bull;</span>

                        <span>
                            <?php echo $karya['nama_kategori']; ?>
                        </span>

                    </div>

                </article>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-12 text-center py-5">

            <i class="fas fa-book-open fa-3x mb-3"
               style="color: #d6a6bd;"></i>

            <h4>Belum Ada Karya Terbaru</h4>

            <p class="text-muted">
                Belum ada karya yang diterbitkan.
            </p>

        </div>

    <?php endif; ?>

</div>

            </div>
        </section>

        <section class="join-section" id="tentang">
            <div class="container">
                <div class="join-panel">
                    <div>
                        <span class="section-eyebrow">WAKTUNYA BERKARYA</span>
                        <h2>Punya cerita untuk dibagikan?</h2>
                        <p>Jadikan WACA sebagai ruang untuk memperkenalkan ide dan karyamu.</p>
                    </div>
                    <a href="register.php" class="btn btn-waca-primary">
                        Gabung dengan WACA <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>
    </div>

    <!-- FOOTER: AdminLTE -->
    <footer class="main-footer waca-footer">
        <div class="container d-md-flex justify-content-between">
            <strong>WACA</strong>
            <span>Wadah Karya dan Baca &mdash; Ruang untuk membaca, menulis, dan berkarya.</span>
            <span>&copy; <?= date('Y'); ?> WACA</span>
        </div>
    </footer>
</div>

<!-- JavaScript dependencies AdminLTE 3 / Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
</body>
</html>
