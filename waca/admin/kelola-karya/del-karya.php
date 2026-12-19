<?php

$id = $_GET['id'];

if (!empty($id)) {

    $db->del("karya", ['id_karya' => $id]);

    echo "<script>
        window.location.assign('./?page=kelola_karya');
    </script>";

}

?>