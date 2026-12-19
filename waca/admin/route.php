
<?php

switch ($page) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'kelola_karya':
        require_once 'kelola-karya/kelola_karya.php';
        break;

    case 'form-karya':
        require_once 'kelola-karya/form-karya.php';
        break;

    case 'hapus-karya':
        require_once 'kelola-karya/del-karya.php';
        break;
    case 'detail-karya':
        require_once 'kelola-karya/detail-karya.php';
        break;

    

          /* utk kategori */
    case 'kelola_kategori':
        require_once 'kelola-kategori/kelola_kategori.php';
        break;

    case 'form-kategori':
        require_once 'kelola-kategori/form-kategori.php';
        break;

    case 'hapus-kategori':
        require_once 'kelola-kategori/del-kategori.php';
        break;
        
        /*utk penulis*/

    case 'kelola_penulis':
        require_once 'kelola-penulis/kelola_penulis.php';
        break;

    case 'form-penulis':
        require_once 'kelola-penulis/form-penulis.php';
        break;

    case 'hapus-penulis':
        require_once 'kelola-penulis/del-penulis.php';
        break;
        
      

    default:
        echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>";
        break;
}
?>
