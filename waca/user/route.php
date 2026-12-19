<?php

switch ($page) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;
    case 'kirim-karya':
        require_once 'kirim-karya.php';
        break;
    case 'karya-saya':
        require_once 'karya-saya.php';
        break;
    case 'profil':
        require_once 'profil.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}

?>