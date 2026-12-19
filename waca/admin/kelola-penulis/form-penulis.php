<?php

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (!empty($id)) {
    $dataPenulis = $db->sql("SELECT * FROM penulis WHERE id_penulis='$id'");
    $dataPenulis = $dataPenulis[0];

      // Mengambil akun pengguna milik penulis
    $idUser = $dataPenulis['id_user'];
    $dataUser = $db->sql("SELECT * FROM users WHERE id_user='$idUser'");
    $dataUser = $dataUser[0];
}

$pesan = "";

if (isset($_POST['csimpan'])) {

    $tnama = $_POST['tnama'];
    $tbio = $_POST['tbio'];

        $tfoto = "";
        $fotoBaru = false;

        if (!empty($_FILES['tfoto']['name'])) {

            $namaFile = $_FILES['tfoto']['name'];
            $tmpFile = $_FILES['tfoto']['tmp_name'];
            $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            if (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {

                $namaBaru = time() . "_" . basename($namaFile);
                $folder = __DIR__ . "/../../uploads/penulis/";

                if (move_uploaded_file($tmpFile, $folder . $namaBaru)) {
                    $tfoto = "uploads/penulis/" . $namaBaru;
                    $fotoBaru = true;
                } else {
                    $pesan = "Foto gagal diunggah!";
                }

            } else {
                $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP!";
            }
        }

    if (empty($id) && empty($pesan)) {

        $temail = $_POST['temail'];
        $tpass = md5($_POST['tpass']);

        // Mengecek email
        $cekEmail = $db->sql("SELECT * FROM users WHERE email='$temail'");

        if (count($cekEmail) > 0) {

            $pesan = "Email sudah digunakan!";

        } else {

            $simpanUser = $db->insert("users", [
            'nama' => $tnama,
            'email' => $temail,
            'password' => $tpass,
            'role' => 'user'
        ]);

            if ($simpanUser == 1) {

                $dataUser = $db->sql("SELECT * FROM users WHERE email='$temail'");
                $idUser = $dataUser[0]['id_user'];

                $simpanPenulis = $db->insert("penulis", [
                    'id_user' => $idUser,
                    'nama_pena' => $tnama,
                    'foto_profil' => $tfoto,
                    'bio' => $tbio
                ]);

                if ($simpanPenulis == 1) {
                    echo "<script>
                        window.location.assign('./?page=kelola_penulis');
                    </script>";
                    exit;
                } else {
                    $pesan = "Data penulis gagal disimpan!";
                }

            } else {
                $pesan = "Akun pengguna gagal dibuat!";
            }
        }

    } 
    elseif (!empty($id) && empty($pesan)) {

        $temail = $_POST['temail'];
        $tpass = $_POST['tpass'];

        $cekEmail = $db->sql("SELECT * FROM users 
            WHERE email='$temail' AND id_user!='$idUser'");

        if (count($cekEmail) > 0) {

            $pesan = "Email sudah digunakan!";

        } else {

            $dataAkun = [
                'nama' => $tnama,
                'email' => $temail
            ];

            if (!empty($tpass)) {
                $dataAkun['password'] = md5($tpass);
            }

            $db->save("users", $dataAkun, [
                'id_user' => $idUser
            ]);

        // Jika foto tidak diganti, gunakan foto lama
        if (empty($tfoto)) {
            $tfoto = $dataPenulis['foto_profil'];
        }

        $simpanPenulis = $db->save("penulis", [
            'nama_pena' => $tnama,
            'foto_profil' => $tfoto,
            'bio' => $tbio
        ], ['id_penulis' => $id]);

        if ($fotoBaru == true && !empty($dataPenulis['foto_profil'])) {

            $fotoLama = __DIR__ . "/../../" . $dataPenulis['foto_profil'];

            if (file_exists($fotoLama)) {
                unlink($fotoLama);
            }
        }

        echo "<script>
            window.location.assign('./?page=kelola_penulis');
        </script>";
        exit;
    }
}
}
?>


<div class="app-content-header">
    <div class="container-fluid">
        <h3>
            <?php
            if (empty($id)) {
                echo "Tambah Penulis";
            } else {
                echo "Edit Penulis";
            }
            ?>
        </h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Form Data Penulis</h3>
            </div>

            <div class="card-body">

                <?php if (!empty($pesan)) { ?>
                    <div class="alert alert-danger">
                        <?php echo $pesan; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data" >

                <div class="mb-3">
                    <label class="form-label">Nama Pena</label>
                    <input type="text"
                        name="tnama"
                        class="form-control"
                        value="<?php echo !empty($id) ? $dataPenulis['nama_pena'] : ''; ?>"
                        placeholder="Masukkan nama pena"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Akun</label>
                    <input type="email"
                        name="temail"
                        class="form-control"
                        value="<?php echo !empty($id) ? $dataUser['email'] : ''; ?>"
                        placeholder="Masukkan email akun"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Akun</label>

                    <div class="input-group">
                        <input type="password"
                            name="tpass"
                            id="tpass"
                            class="form-control"
                            placeholder="<?php echo !empty($id) ? 'Masukkan password baru jika ingin mengganti' : 'Masukkan password'; ?>"
                            <?php echo empty($id) ? 'required' : ''; ?>>

                            <button type="button" class="btn btn-secondary"
                                    onclick="lihatPassword()">
                                <i class="fas fa-eye" id="ikonPassword"></i>
                            </button>
                    </div>

                    <?php if (!empty($id)) { ?>
                        <small class="text-muted">
                            Password lama tersimpan. Isi hanya jika ingin menggantinya.
                        </small>
                    <?php } ?>
                </div>

                    <div class="mb-3">
                    <label class="form-label">Foto Profil</label>

                        <input type="file"
                            name="tfoto"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <?php if (!empty($id) && !empty($dataPenulis['foto_profil'])) { ?>

                            <div class="mt-3">
                                <label>Foto Profil Saat Ini</label><br>

                                <img src="../<?php echo $dataPenulis['foto_profil']; ?>"
                                        width="120"
                                    height="120"
                                    style="object-fit: cover; border-radius: 8px;">
                            </div>

                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bio</label>

                        <textarea name="tbio"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Masukkan bio penulis"><?php echo !empty($id) ? $dataPenulis['bio'] : ''; ?></textarea>
                    </div>

                    <button type="submit" name="csimpan" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="./?page=kelola_penulis" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

<script>
function lihatPassword() {
    var password = document.getElementById("tpass");
    var ikon = document.getElementById("ikonPassword");

    if (password.type === "password") {
        password.type = "text";
        ikon.classList.remove("fa-eye");
        ikon.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        ikon.classList.remove("fa-eye-slash");
        ikon.classList.add("fa-eye");
    }
}
</script>