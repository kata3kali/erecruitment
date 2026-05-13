<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Register - Sistem Rekrutmen
    </title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Google Font -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{

            margin:0;
            padding:0;

            background:#f7f3ec;

        }

        /* ================= */
        /* WRAPPER */
        /* ================= */

        .register-wrapper{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            padding:30px;

        }

        /* ================= */
        /* CARD */
        /* ================= */

        .register-card{

            width:100%;
            max-width:580px;

            background:#ffffff;

            border-radius:22px;

            padding:45px;

            border:1px solid #e7d6b5;

            box-shadow:
                0 10px 35px rgba(0,0,0,0.08);

        }

        /* ================= */
        /* TITLE */
        /* ================= */

        .register-title{

            text-align:center;

            font-size:38px;

            font-weight:700;

            color:#111;

            margin-bottom:10px;

        }

        .register-subtitle{

            text-align:center;

            color:#666;

            margin-bottom:35px;

        }

        /* ================= */
        /* FORM */
        /* ================= */

        .form-label{

            font-weight:600;

            margin-bottom:8px;

            color:#222;

        }

        .form-control{

            height:56px;

            border-radius:14px;

            border:1px solid #d9c7a3;

            padding-left:18px;

        }

        .form-control:focus{

            box-shadow:none;

            border-color:#ffc107;

        }

        /* ================= */
        /* BUTTON */
        /* ================= */

        .btn-register{

            height:56px;

            border:none;

            border-radius:14px;

            background:#ffc107;

            font-size:17px;

            font-weight:700;

            color:#222;

            transition:0.3s;

        }

        .btn-register:hover{

            background:#e0a800;

        }

        /* ================= */
        /* LOGIN LINK */
        /* ================= */

        .login-link{

            text-align:center;

            margin-top:28px;

            color:#666;

        }

        .login-link a{

            text-decoration:none;

            color:#b07d00;

            font-weight:700;

        }

        /* ================= */
        /* MOBILE */
        /* ================= */

        @media(max-width:576px){

            .register-card{

                padding:35px 25px;

            }

            .register-title{

                font-size:30px;

            }

        }

    </style>

</head>

<body>

<div class="register-wrapper">

    <div class="register-card">

        <!-- TITLE -->

        <h1 class="register-title">
            Create Account
        </h1>

        <p class="register-subtitle">
            Register to apply for job vacancies
        </p>

        <!-- FORM -->

        <form
            action="<?= base_url('register/proses') ?>"
            method="post"
        >

            <!-- NAMA -->

            <div class="mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Enter full name"
                    required
                >

            </div>

            <!-- EMAIL -->

            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter email address"
                    required
                >

            </div>

            <!-- PASSWORD -->

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required
                >

            </div>

            <!-- BUTTON -->

            <button
                type="submit"
                class="btn btn-register w-100"
            >

                Register

            </button>

        </form>

        <!-- LOGIN -->

        <div class="login-link">

            Already have an account?

            <a href="<?= base_url('login') ?>">

                Login

            </a>

        </div>

    </div>

</div>

</body>

</html>