<?php
$tcari = $_POST['tcari'];
if (!empty($tcari)) {
    $data = $db->sql("SELECT * FROM karya WHERE judul_karya LIKE '%$tcari%'");
} else {
    $data = $db->show("karya");
}
?>


<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Kelola Karya</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Data Karya</h3>

                <div class="card-tools">
                    <a href="./?page=form-karya" class="btn btn-primary btn-sm">
                        Tambah Karya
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
                               placeholder="Cari judul karya..."
                               value="<?php echo $tcari; ?>">

                        <button type="submit"
                                name="ccari"
                                class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="./?page=kelola_karya"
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
                                <th>Judul Karya</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal Kirim</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            $no = 0;

                            foreach ($data as $row) {

                                $no++;

                                // Mengambil nama penulis
                                $penulis = $db->get("penulis", [
                                    "id_penulis" => $row['id_penulis']
                                ]);

                                // Mengambil nama kategori
                                $kategori = $db->get("kategori_karya", [
                                    "id_kategori" => $row['id_kategori']
                                ]);

                                echo "<tr>

                                    <td>$no</td>

                                    <td>$row[judul_karya]</td>

                                    <td>";
                                        echo $penulis['nama_pena'] ?? '-';
                                echo "</td>

                                    <td>";
                                        echo $kategori['nama_kategori'] ?? '-';
                                    echo "</td>
                                

                                    <td>";

                                        if ($row['status'] == 'menunggu') {
                                            echo "<span class='badge bg-warning'>Menunggu</span>";
                                        } elseif ($row['status'] == 'terbit') {
                                            echo "<span class='badge bg-success'>Terbit</span>";
                                        } elseif ($row['status'] == 'ditolak') {
                                            echo "<span class='badge bg-danger'>Ditolak</span>";
                                        }

                                echo "</td>

                                    <td>$row[tanggal_kirim]</td>

                                    <td>
                                        <a href='./?page=detail-karya&id=$row[id_karya]'
                                            class='btn btn-info btn sm'>
                                            Detail
                                            </a>
                                    
                                        <a href='./?page=form-karya&id=$row[id_karya]'
                                           class='btn btn-warning btn-sm'>
                                            Edit
                                        </a>

                                        <a href='./?page=hapus-karya&id=$row[id_karya]'
                                           class='btn btn-danger btn-sm'
                                           onclick=\"return confirm('Yakin ingin menghapus karya ini?')\">
                                            Hapus
                                        </a>
                                        
                                    </td>

                                </tr>";
                            }

                            if ($no == 0) {
                                echo "<tr>
                                    <td colspan='7' class='text-center'>
                                        Data karya tidak ditemukan.
                                    </td>
                                </tr>";
                            } else {
                                if (!empty($tcari)) {
                                    echo "<tr>
                                        <td colspan='7' class='text-center'>
                                            Ditemukan $no data sesuai kata kunci
                                            <b>$tcari</b>
                                        </td>
                                    </tr>";
                                } else {
                                    echo "<tr>
                                        <td colspan='7' class='text-center'>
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
