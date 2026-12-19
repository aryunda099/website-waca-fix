<?php

$tcari = isset($_POST['tcari']) ? $_POST['tcari'] : '';

if (!empty($tcari)) {
    $data = $db->sql("SELECT * FROM kategori_karya WHERE nama_kategori LIKE '%$tcari%'");
} else {
    $data = $db->show("kategori_karya");
}
?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Kelola Kategori Karya</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Data Kategori Karya</h3>

                <div class="card-tools">
                    <a href="./?page=form-kategori" class="btn btn-primary btn-sm">
                        Tambah Kategori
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
                               placeholder="Cari nama kategori..."
                               value="<?php echo $tcari; ?>">

                        <button type="submit"
                                name="ccari"
                                class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="./?page=kelola_kategori"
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
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            $no = 0;

                            foreach ($data as $row) {

                                $no++;

                            ?>

                            <tr>
                                <td><?php echo $no; ?></td>

                                <td><?php echo $row['nama_kategori']; ?></td>

                                <td><?php echo $row['deskripsi'] ?? '-'; ?></td>

                                <td>
                                    <a href="./?page=form-kategori&id=<?php echo $row['id_kategori']; ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                        
                                    <a href="./?page=hapus-kategori&id=<?php echo $row['id_kategori']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                            <?php
                            }

                            if ($no == 0) {
                                echo "<tr>
                                    <td colspan='4' class='text-center'>
                                        Data kategori tidak ditemukan.
                                    </td>
                                </tr>";
                            } else {

                                if (!empty($tcari)) {
                                    echo "<tr>
                                        <td colspan='4' class='text-center'>
                                            Ditemukan $no data sesuai kata kunci
                                            <b>$tcari</b>
                                        </td>
                                    </tr>";
                                } else {
                                    echo "<tr>
                                        <td colspan='4' class='text-center'>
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
