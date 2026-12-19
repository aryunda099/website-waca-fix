
<?php

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (!empty($id)) {
    $data = $db->sql("SELECT * FROM kategori_karya WHERE id_kategori='$id'");
    $data = $data[0];
}

if (isset($_POST['csimpan'])) {

    $tnama = $_POST['tnama'];
    $tdeskripsi = $_POST['tdeskripsi'];

    if (empty($id)) {

        $db->insert("kategori_karya", [
            'nama_kategori' => $tnama,
            'deskripsi' => $tdeskripsi
        ]);

    } else {

        $db->save("kategori_karya", [
            'nama_kategori' => $tnama,
            'deskripsi' => $tdeskripsi
        ], [
            'id_kategori' => $id
        ]);
    }

    echo "<script>
        window.location.assign('./?page=kelola_kategori');
    </script>";
}

?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">
            <?php echo empty($id) ? 'Tambah Kategori' : 'Edit Kategori'; ?>
        </h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Kategori Karya</h3>
            </div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text"
                               name="tnama"
                               class="form-control"
                               placeholder="Masukkan nama kategori"
                               value="<?php echo $data['nama_kategori'] ?? ''; ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="tdeskripsi"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Masukkan deskripsi kategori"><?php echo $data['deskripsi'] ?? ''; ?></textarea>
                    </div>

                    <button type="submit"
                            name="csimpan"
                            class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="./?page=kelola_kategori"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>
