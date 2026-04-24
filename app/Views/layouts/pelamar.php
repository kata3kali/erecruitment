<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pelamar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
          rel="stylesheet">

    <style>

        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* LAYOUT FLEX */

        .wrapper {
            display: flex;
        }

        /* SIDEBAR */

        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #0d6efd;
            color: white;
            padding-top: 20px;

            transition: all 0.3s;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
        }

        /* Saat Sidebar Ditutup */

        .sidebar.hide {
            margin-left: -220px;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            transition: all 0.3s;
        }

        /* TOPBAR */

        .topbar {
            background-color: white;
            padding: 15px;
            border-bottom: 1px solid #ddd;

            display: flex;
            align-items: center;
        }

        .content {
            padding: 20px;
        }

        .btn-primary {
            border-radius: 30px;
            padding: 8px 18px;
        }

        .table-hover tbody tr:hover {
            background-color: #f2f6ff;
        }

        /* Tombol Toggle */

        #toggleSidebar {
            margin-right: 10px;
        }

    </style>

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">

        <h4 class="text-center mb-4">
            Pelamar
        </h4>

        <a href="<?= base_url('pelamar/dashboard') ?>">
            Dashboard
        </a>

        <a href="<?= base_url('lowongan') ?>">
            Lowongan
        </a>

        <a href="<?= base_url('lamaran/status') ?>">
            Lamaran Saya
        </a>

        <a href="<?= base_url('pelamar/profil') ?>">
            Profil
        </a>

        <a href="<?= base_url('logout') ?>">
            Logout
        </a>

    </div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <!-- Tombol Toggle -->
            <button class="btn btn-primary btn-sm" id="toggleSidebar">
                ☰
            </button>

            <h5 class="mb-0">
                Dashboard Pelamar
            </h5>

        </div>

        <!-- CONTENT -->
        <div class="content">

            <?= $this->renderSection('content') ?>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

document
.getElementById("toggleSidebar")
.addEventListener("click", function () {

    document
    .getElementById("sidebar")
    .classList.toggle("hide");

});

</script>

</body>
</html>