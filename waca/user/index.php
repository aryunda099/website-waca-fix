<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['user'])) {
    header("location:../");
    exit;
}

date_default_timezone_set("asia/jakarta");

require_once '../config.php';
$db = new Database();

$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pengguna | WACA</title>

    <!-- Font -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/user.css">

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">


        <nav class="app-header navbar navbar-expand bg-body">

            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link"
                           data-lte-toggle="sidebar"
                           href="#"
                           role="button">

                            <i class="bi bi-list"></i>

                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a href="../index.php" class="nav-link">
                            <i class="bi bi-globe me-1"></i>
                            Lihat Website
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle me-1"></i>
                            Pengguna
                        </span>
                    </li>

                </ul>

            </div>

        </nav>

        <aside class="app-sidebar bg-body-secondary shadow"
               data-bs-theme="dark">

            <div class="sidebar-brand">

                <a href="./?page=dashboard" class="brand-link">

                    <span class="brand-text fw-bold">
                        WACA
                    </span>

                </a>

            </div>


            <div class="sidebar-wrapper">

                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        role="navigation">

                        <li class="nav-header">
                            MENU PENGGUNA
                        </li>

                        <li class="nav-item">

                            <a href="./?page=dashboard"
                               class="nav-link <?= ($page == 'dashboard') ? 'active' : ''; ?>">

                                <i class="nav-icon bi bi-grid-1x2"></i>
                                <p>Dashboard</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="./?page=kirim-karya"
                               class="nav-link <?= ($page == 'kirim-karya') ? 'active' : ''; ?>">

                                <i class="nav-icon bi bi-send"></i>
                                <p>Kirim Karya</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="./?page=karya-saya"
                               class="nav-link <?= ($page == 'karya-saya') ? 'active' : ''; ?>">

                                <i class="nav-icon bi bi-book"></i>
                                <p>Karya Saya</p>

                            </a>

                        </li>
          
                        <li class="nav-item">

                            <a href="./?page=profil"
                               class="nav-link <?= ($page == 'profil') ? 'active' : ''; ?>">

                                <i class="nav-icon bi bi-person"></i>
                                <p>Profil Saya</p>

                            </a>

                        </li>


                        <li class="nav-item">

                            <a href="../index.php" class="nav-link">

                                <i class="nav-icon bi bi-globe"></i>
                                <p>Lihat Website</p>

                            </a>

                        </li>


                        <li class="nav-item">

                            <a href="../logout.php" class="nav-link">

                                <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>Keluar</p>

                            </a>

                        </li>

                    </ul>

                </nav>

            </div>

        </aside>



        <main class="app-main">

            <?php
                require_once 'route.php';
            ?>

        </main>


        <footer class="app-footer">

            <strong>
                Copyright &copy; 2026 WACA.
            </strong>

            All rights reserved.

        </footer>

    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- AdminLTE -->
    <script src="../assets/js/adminlte.js"></script>

</body>
</html>
