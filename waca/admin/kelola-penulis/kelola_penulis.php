<?php

$tcari = $_POST['tcari'];

if (!empty($tcari)) {
    $data = $db->sql("SELECT * FROM penulis WHERE nama_pena LIKE '%$tcari%'");
} else {
    $data = $db->show("penulis");
}

?>


<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Kelola Penulis</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Data Penulis</h3>

                <div class="card-tools">
                    <a href="./?page=form-penulis" class="btn btn-primary btn-sm">
                        Tambah Penulis
                    </a>
                </div>
            </div>

            <div class="card-body">

                <!-- Form Pencarian -->
                <form method="POST" class="mb-3">
                    <div class="input-group">

                        <input type="text"
                               name="tcari"
                               class="form-control"
                               placeholder="Cari nama pena..."
                               value="<?php echo $tcari; ?>">

                        <button type="submit"
                                name="ccari"
                                class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="./?page=kelola_penulis"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>
                </form>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pena</th>
                                <th>Email Pengguna</th>
                                <th>Foto Profil</th>
                                <th>Bio</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php

                            $no = 0;

                            foreach ($data as $row) {

                                $no++;

                                // Mengambil data pengguna
                                $pengguna = $db->sql("SELECT * FROM users WHERE id_user='$row[id_user]'");

                            ?>

                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $row['nama_pena']; ?></td>
                                <td><?php echo $pengguna[0]['email'] ?? '-'; ?></td>
                                <td>
                                    <?php if (!empty($row['foto_profil'])) { ?>

                                        <img src="../<?php echo $row['foto_profil']; ?>"
                                            width="60"
                                            height="60"
                                            style="object-fit: cover; border-radius: 8px;">

                                    <?php } else { ?>

                                        Belum ada foto

                                    <?php } ?>
                                </td>
                                <td><?php echo $row['bio'] ?? '-'; ?></td>
                                <td>
                                    <a href="./?page=form-penulis&id=<?php echo $row['id_penulis']; ?>"
                                    class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="./?page=hapus-penulis&id=<?php echo $row['id_penulis']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus penulis ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php
                            }

                            if ($no == 0) {
                                echo "<tr>
                                    <td colspan='6' class='text-center'>
                                        Data penulis tidak ditemukan.
                                    </td>
                                </tr>";
                            } else {

                                if (!empty($tcari)) {
                                    echo "<tr>
                                        <td colspan='6' class='text-center'>
                                            Ditemukan $no data sesuai kata kunci
                                            <b>$tcari</b>
                                        </td>
                                    </tr>";
                                } else {
                                    echo "<tr>
                                        <td colspan='6' class='text-center'>
                                            Ditampilkan $no data.
                                        </td>
                                    </tr>";
                                }
                            }

                            ?>
                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
</div>
