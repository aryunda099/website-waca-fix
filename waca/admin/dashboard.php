<div class="app-content-header">
    <div class="container-fluid">
        <h1 class="fs-3">Dashboard</h1>
        <p class="text-secondary mb-0">
            Selamat datang di panel pengelolaan website WACA.
        </p>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="row">

            <!-- Total Karya -->
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?php echo $totalKarya; ?></h3>
                        <p>Total Karya</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?php echo $totalPenulis; ?></h3>
                        <p>Total Penulis</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?php echo $totalPengguna; ?></h3>
                        <p>Total Pengguna</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3><?php echo $totalPengajuan; ?></h3>
                        <p>Pengajuan Menunggu</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5>Selamat Datang, Administrator!</h5>
                        <p class="mb-0">
                            Kelola karya sastra, penulis, kategori,
                            dan publikasi melalui dashboard WACA.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
