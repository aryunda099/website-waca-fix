<?php
session_start();
error_reporting(0);

require_once "config.php";
$db = new Database();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tnama = trim($_POST['tnama'] ?? '');
    $temail = trim($_POST['temail'] ?? '');
    $tpass = $_POST['tpass'] ?? '';
    $tpass2 = $_POST['tpass2'] ?? '';

    if (empty($tnama) || empty($temail) ||
        empty($tpass) || empty($tpass2)) {

        $pesan = "Semua kolom wajib diisi!";

    } elseif (!filter_var($temail, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";

    } elseif (strlen($tpass) < 8) {

        $pesan = "Password minimal 8 karakter!";

    } elseif ($tpass != $tpass2) {

        $pesan = "Konfirmasi password tidak sama!";

    } else {

        $ada = $db->countWhere("users", [
            'email' => $temail
        ]);

        if ($ada > 0) {

            $pesan = "Email sudah terdaftar!";

        } else {

            $tpass = md5($tpass);

            $simpanUser = $db->insert("users", [
                'nama' => $tnama,
                'email' => $temail,
                'password' => $tpass,
                'role' => 'user'
            ]);

            if ($simpanUser > 0) {

                $dataUser = $db->get("users", [
                    'email' => $temail
                ]);

                $id_user = $dataUser['id_user'];

                $simpanPenulis = $db->insert("penulis", [
                    'id_user' => $id_user,
                    'nama_pena' => null,
                    'foto_profil' => null,
                    'bio' => null
                ]);

                if ($simpanPenulis > 0) {

                    echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location.assign('index.php');
                    </script>";
                    exit;

                } else {

                    $pesan = "Akun berhasil dibuat, tetapi data penulis gagal disimpan.";

                }

            } else {

                $pesan = "Registrasi gagal! Silakan coba kembali.";

            }
        }
    }

    if (!empty($pesan)) {
        echo "<script>alert(" . json_encode($pesan) . ");</script>";
    }
}
?>



<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Daftar akun Waca</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Daftar akun Waca" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <link rel="stylesheet" href="./assets/css/register.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="register-page bg-body-secondary">
    <main class="register-box">
      <!-- /.register-logo -->
      <div class="card card-outline card-primary">
        <div class="card-header">
          <a
            href="beranda.php"
            class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover"
          >
            <h1 class="mb-0"><b>WACA</b></h1>
          </a>
        </div>

        <div class="card-body register-card-body">
          <!-- <p class="register-box-msg">Register a new membership</p> -->
          
          <form action="#" method="post">
            <div class="input-group mb-1">
              <div class="form-floating">
                
                <input id="registerFullName" 
                  type="text" 
                  name="tnama" 
                  class="form-control" 
                  placeholder="Nama Lengkap"
                  Required/>
                  <label for="registerFullName">Nama Lengkap</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-person"></span>
              </div>
            </div>
            
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="registerEmail"
       type="email"
       name="temail"
       class="form-control"
       placeholder=""
       required/>
                <label for="registerEmail">Email</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
            </div>
            <div class="input-group mb-1">
              <div class="form-floating">
               <input id="registerPassword"
       type="password"
       name="tpass"
       class="form-control"
       placeholder=""
       minlength="8"
       required/>
                <label for="registerPassword">Password</label>
              </div>
            <button type="button" class="input-group-text"
            onclick="lihatPassword('registerPassword', 'ikonPassword')">
            <span class="bi bi-eye" id="ikonPassword"></span>
          </button>
              
            </div>
            <div class="input-group mb-1">
              <div class="form-floating">
               <input id="registerPasswordConfirm"
       type="password"
       name="tpass2"
       class="form-control"
       placeholder=""
       minlength="8"
       required/>
                <label for="registerPasswordConfirm">Ulangi Password</label>
              </div>
               <button type="button" class="input-group-text"
            onclick="lihatPassword('registerPasswordConfirm', 'ikonPasswordConfirm')">
            <span class="bi bi-eye" id="ikonPasswordConfirm"></span>
          </button>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8 d-inline-flex align-items-center">
                <!-- <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <!-- <label class="form-check-label" for="flexCheckDefault">
                    I agree to the <a href="#">terms</a>
                  </label> 
                </div> -->
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>

          
            
          <!-- /.social-auth-links -->

           <p class="mb-0">
            Sudah punya akun?<a href="login.php" class="text-center"> Masuk di sini</a>
          </p>
        </div>
        <!-- /.register-card-body -->
      </div>
    </main>
    <!-- /.register-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->


    <script>
    function lihatPassword(idPassword, idIkon) {
        var password = document.getElementById(idPassword);
        var ikon = document.getElementById(idIkon);

        if (password.type === "password") {
            password.type = "text";
            ikon.classList.remove("bi-eye");
            ikon.classList.add("bi-eye-slash");
        } else {
            password.type = "password";
            ikon.classList.remove("bi-eye-slash");
            ikon.classList.add("bi-eye");
        }
    }
    </script>
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
