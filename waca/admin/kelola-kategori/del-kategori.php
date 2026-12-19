
<?php

$id = $_GET['id'];

if (!empty($id)) {

    $db->del("kategori_karya", ['id_kategori' => $id]);

    echo "<script>
        window.location.assign('./?page=kelola_kategori');
    </script>";
}
?>
