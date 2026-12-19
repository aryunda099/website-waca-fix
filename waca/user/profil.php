<?php

$idUser = $_SESSION['id_user'];

$user = $db->get("users", [
    'id_user' => $idUser
]);

$penulis = $db->get("penulis", [
    'id_user' => $idUser
]);

$idPenulis = $penulis['id_penulis'];
$pesan = "";

if (isset($_POST['chapusfoto'])) {

    $fotoLama = $penulis['foto_profil'];

    $hapus = $db->save("penulis", [
        'foto_profil' => null
    ], [
        'id_penulis' => $idPenulis
    ]);

    if ($hapus) {

        if (!empty($fotoLama)) {

            $fileLama = __DIR__ . "/../" . $fotoLama;

            if (file_exists($fileLama)) {
                unlink($fileLama);
            }
        }

        echo "<script>
            alert('Foto profil berhasil dihapus!');
            window.location.assign('./?page=profil');
        </script>";
        exit;

    } else {
        $pesan = "Foto profil gagal dihapus!";
    }
}
if (isset($_POST['csimpan'])) {

    $tnama = $_POST['tnama'];
    $temail = $_POST['temail'];
    $tnamapena = trim($_POST['tnamapena']);
    $tbio = $_POST['tbio'];
if (empty($tnamapena)) {
    $pesan = "Nama pena wajib diisi!";
}

    $foto = $penulis['foto_profil'];
    $fotoBaru = "";

  if (empty($pesan) && !empty($_FILES['tfoto']['name'])) {
        $namaFile = $_FILES['tfoto']['name'];
        $tmpFile = $_FILES['tfoto']['tmp_name'];
        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        $boleh = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ekstensi, $boleh)) {

            $namaBaru = uniqid() . "." . $ekstensi;
            $folder = __DIR__ . "/../uploads/penulis/";

            if (move_uploaded_file($tmpFile, $folder . $namaBaru)) {

                $fotoBaru = "uploads/penulis/" . $namaBaru;
                $foto = $fotoBaru;

            } else {
                $pesan = "Foto gagal diunggah!";
            }

        } else {
            $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP!";
        }
    }

    if (empty($pesan)) {

        $simpanUser = $db->save("users", [
            'nama' => $tnama,
            'email' => $temail
        ], [
            'id_user' => $idUser
        ]);

        $simpanPenulis = $db->save("penulis", [
            'nama_pena' => $tnamapena,
            'bio' => $tbio,
            'foto_profil' => $foto
        ], [
            'id_penulis' => $idPenulis
        ]);

        if ($simpanUser && $simpanPenulis) {

            if (!empty($fotoBaru) && !empty($penulis['foto_profil'])) {

                $fotoLama = __DIR__ . "/../" . $penulis['foto_profil'];

                if (file_exists($fotoLama)) {
                    unlink($fotoLama);
                }
            }

            $pesan = "Profil berhasil diperbarui!";

        } else {

            if (!empty($fotoBaru)) {
                $fileBaru = __DIR__ . "/../" . $fotoBaru;

                if (file_exists($fileBaru)) {
                    unlink($fileBaru);
                }
            }

            $pesan = "Profil gagal diperbarui!";
        }

        $user = $db->get("users", ['id_user' => $idUser]);
        $penulis = $db->get("penulis", ['id_user' => $idUser]);
    }
}


if (isset($_POST['cgantipassword'])) {

    $passwordLama = md5($_POST['tpasswordlama']);
    $passwordBaru = $_POST['tpasswordbaru'];
    $konfirmasi = $_POST['tkonfirmasi'];

    if ($passwordLama != $user['password']) {

        $pesanPassword = "Password lama tidak sesuai!";

    } elseif ($passwordBaru != $konfirmasi) {

        $pesanPassword = "Konfirmasi password baru tidak cocok!";

    } elseif (empty($passwordBaru)) {

        $pesanPassword = "Password baru tidak boleh kosong!";

    } else {

        $passwordBaru = md5($passwordBaru);

        $simpanPassword = $db->save("users", [
            'password' => $passwordBaru
        ], [
            'id_user' => $idUser
        ]);

        if ($simpanPassword) {
            $pesanPassword = "Password berhasil diperbarui!";
            $user = $db->get("users", ['id_user' => $idUser]);
        } else {
            $pesanPassword = "Password gagal diperbarui!";
        }
    }
}


?>

<div class="container-fluid"><br>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Profil Saya</h3>
        </div>

        <div class="card-body">

            <?php if (!empty($pesan)) { ?>
                <div class="alert alert-info">
                    <?= $pesan; ?>
                </div>
            <?php } ?>

                <div class="text-center mb-4">

                    <?php if (!empty($penulis['foto_profil'])) { ?>

                        <img src="../<?= $penulis['foto_profil']; ?>"
                            width="120" height="120"
                            style="object-fit: cover; border-radius: 50%;">

                    <?php } else { ?>

                        <div class="mb-2">
                            <img src="../assets/img/default_profile.jpg"
                                width="120"
                                height="120"
                                style="object-fit: cover; border-radius: 50%;">
                        </div>

                    <?php } ?>

                    <h4 class="mt-2">
                        <?= !empty($penulis['nama_pena'])
                            ? $penulis['nama_pena']
                            : 'Nama pena belum diisi'; ?>
                    </h4>

                    <p><?= $user['email']; ?></p>

                </div>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="tnama"
                        class="form-control"
                        value="<?= $user['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Nama Pena</label>
                    <input type="text" name="tnamapena"
                    class="form-control"
                    value="<?= $penulis['nama_pena']; ?>"
                    placeholder="Masukkan nama pena"
                    required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="temail"
                        class="form-control"
                        value="<?= $user['email']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Bio</label>
                    <textarea name="tbio" class="form-control"
                        rows="4"><?= $penulis['bio']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Tambah Foto Profil</label>

                    <input type="file" name="tfoto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                </div>

                <?php if (!empty($penulis['foto_profil'])) { ?>

                    <button type="submit" name="chapusfoto"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus foto profil?')">
                        Hapus Foto Profil
                    </button>

                <?php } ?>

                <button type="submit" name="csimpan"
                    class="btn btn-primary">
                    Simpan Perubahan
                </button>

            </form>

            
            <hr class="my-4">

            <h4 class="mb-3">Ganti Password</h4>

            <?php if (!empty($pesanPassword)) { ?>
                <div class="alert alert-info">
                    <?= $pesanPassword; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Password Lama</label>
                    <div class="input-group">
                        <input type="password" name="tpasswordlama"
                            id="passwordlama" class="form-control" required>

                        <button type="button" class="btn btn-outline-secondary"
                            onclick="lihatPassword('passwordlama', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Password Baru</label>
                    <div class="input-group">
                        <input type="password" name="tpasswordbaru"
                            id="passwordbaru" class="form-control" required>

                        <button type="button" class="btn btn-outline-secondary"
                            onclick="lihatPassword('passwordbaru', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input type="password" name="tkonfirmasi"
                            id="konfirmasi" class="form-control" required>

                        <button type="button" class="btn btn-outline-secondary"
                            onclick="lihatPassword('konfirmasi', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="cgantipassword"
                    class="btn btn-warning">
                    Ganti Password
                </button>

            </form>

            <script>
            function lihatPassword(id, tombol) {
                let input = document.getElementById(id);
                let ikon = tombol.querySelector('i');

                if (input.type === "password") {
                    input.type = "text";
                    ikon.classList.remove("fa-eye");
                    ikon.classList.add("fa-eye-slash");
                } else {
                    input.type = "password";
                    ikon.classList.remove("fa-eye-slash");
                    ikon.classList.add("fa-eye");
                }
            }
            </script>



        </div>
    </div>

</div>
