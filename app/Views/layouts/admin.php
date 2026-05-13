<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

        <title><?= $title ?? 'RecruitFlow' ?></title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- ICON -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
          rel="stylesheet">

    <style>

        body{
            font-family:'Inter',sans-serif;
            background:#fff8f2;
        }

        .material-symbols-outlined{
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24;
        }

    </style>

</head>

<body class="bg-[#fff8f2] text-[#201b11]">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="hidden md:flex flex-col
                  w-64
                  bg-[#201b11]
                  text-white
                  p-4">

        <!-- LOGO -->
        <div class="mb-10">

            <h2 class="text-2xl font-bold">
                RecruitFlow
            </h2>

            <p class="text-sm text-gray-300">
                Admin Portal
            </p>

        </div>

        <!-- MENU -->
        <nav class="flex flex-col gap-2">

            <!-- <a href="<?= base_url('dashboard') ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-yellow-400 text-black font-semibold">

                <span class="material-symbols-outlined">
                    dashboard
                </span>

                Dashboard

            </a> -->

            <a href="<?= base_url('dashboard') ?>"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                <?= (($menu ?? '') == 'dashboard')
                        ? 'bg-yellow-400 text-black font-semibold'
                        : 'hover:bg-gray-700'
                ?>">

                    <span class="material-symbols-outlined">
                        dashboard
                    </span>

                    Dashboard

            </a>

            <a href="<?= base_url('admin/lowongan') ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                <?= (($menu ?? '') == 'lowongan') 
                    ? 'bg-yellow-400 text-black font-semibold'
                    : 'hover:bg-gray-700'
                ?>">

                <span class="material-symbols-outlined">
                    work
                </span>

                Manage Jobs

            </a>

            <a href="<?= base_url('perhitungan') ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                <?= (($menu ?? '') == 'ranking') 
                    ? 'bg-yellow-400 text-black font-semibold'
                    : 'hover:bg-gray-700'
                ?>">

                <span class="material-symbols-outlined">
                    leaderboard
                </span>

                Ranking SAW

            </a>

            <a href="<?= base_url('pelamar') ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                <?= (($menu ?? '') == 'pelamar') 
                    ? 'bg-yellow-400 text-black font-semibold'
                    : 'hover:bg-gray-700'
                ?>">

                <span class="material-symbols-outlined">
                    groups
                </span>

                Manage Applicants

            </a>

            

        </nav>

        <!-- PROFILE -->
        <div class="mt-auto border-t border-gray-700 pt-4">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full
                            bg-yellow-400
                            flex items-center justify-center
                            font-bold text-black">

                    <?= strtoupper(substr(session()->get('nama'),0,1)) ?>

                </div>

                <div>

                    <h4 class="font-semibold">
                        <?= session()->get('nama') ?>
                    </h4>

                    <p class="text-sm text-gray-300">
                        Admin
                    </p>

                </div>

            </div>

            <a href="<?= base_url('logout') ?>"
               class="mt-4 inline-block text-sm text-red-300 hover:text-red-400">

                Logout

            </a>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1">

        <!-- TOPBAR -->
        <!-- <header class="bg-white border-b px-8 py-4">

            <div class="flex justify-between items-center">

                <div>

                    <h1 class="text-2xl font-bold">
                        <?= $title ?? 'Dashboard Admin' ?>
                    </h1>

                    <p class="text-gray-500 text-sm">
                        Sistem Rekrutmen Karyawan
                    </p>

                </div>

            </div>

        </header> -->

        <!-- CONTENT -->
        <div class="p-8">

            <?= $this->renderSection('content') ?>

        </div>

    </main>

</div>

</body>
</html>