<?php

$id = $_GET['id'];

if (!empty($id)) {

    $data = $db->get("penulis", ['id_penulis' => $id]);

    if ($data) {

        $idUser = $data['id_user'];

        $db->del("karya", ['id_penulis' => $id]);

        $db->del("penulis", ['id_penulis' => $id]);

        $db->del("users", ['id_user' => $idUser]);
    }

    echo "<script>
        window.location.assign('./?page=kelola_penulis');
    </script>";
    exit;
}

?>