<?php

$idUser = $_SESSION['id_user'];

$penulis = $db->get("penulis", [
    'id_user' => $idUser
]);

$idPenulis = $penulis['id_penulis'];

$data = $db->sql("
    SELECT * FROM karya
    WHERE id_penulis = '$idPenulis'
    ORDER BY id_karya DESC
    
");

?>

<div class="container-fluid"><br>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Karya Saya</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Karya</th>
                            <th>Kategori</th>
                            <th>Tanggal Kirim</th>
                            <th>Status</th>
                            <th>Alasan Penolakan</th>

                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        if (!empty($data)) {
                            foreach ($data as $d) {
                        ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['judul_karya']; ?></td>
                            <?php
                            $kategori = $db->get("kategori_karya", [
                                'id_kategori' => $d['id_kategori']
                            ]);
                            ?>
                            <td><?= $kategori['nama_kategori']; ?></td>
                            <td><?= $d['tanggal_kirim']; ?></td>
                            <td>
                                <?php if ($d['status'] == 'menunggu') { ?>
                                    <span class="badge bg-warning">Menunggu</span>
                                <?php } elseif ($d['status'] == 'terbit') { ?>
                                    <span class="badge bg-success">Terbit</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php
                                if ($d['status'] == 'ditolak') {
                                    echo !empty($d['alasan_penolakan'])
                                        ? $d['alasan_penolakan']
                                        : '-';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                        </tr>

                        <?php
                            }
                        } else {
                        ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada karya yang dikirim.
                            </td>
                        </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
