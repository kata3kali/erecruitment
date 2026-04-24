<!DOCTYPE html>
<html>

<head>
    <title>Login - Sistem Rekrutmen</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <style>
        /* BODY */
        body {
            background-color: #f5f6f8;
        }

        /* HEADER */
        .header-login {
            background-color: #ffc107;
            padding: 15px 25px;
            font-weight: bold;
            font-size: 18px;
        }

        /* LOGIN AREA */
        .login-container {
            height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* CARD */
        .login-card {
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        /* TITLE */
        .login-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 25px;
            color: #212529;
        }

        /* BUTTON */
        .btn-login {
            background-color: #ffc107;
            border: none;
            font-weight: bold;
        }

        .btn-login:hover {
            background-color: #e0a800;
        }

        /* ERROR MESSAGE */
        .alert-custom {
            font-size: 14px;
        }

        /* FOOTER */
        .footer-login {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header-login text-dark">
        SISTEM E-RECRUITMENT<br>
        PT Indonesia Prima Equipment
    </div>

    <!-- LOGIN CARD -->
    <div class="login-container">
        <div class="login-card">

            <h4 class="login-title">
                LOGIN AKUN
            </h4>

            <!-- ERROR -->
            <?php if (session()->getFlashdata('error')): ?>

                <div class="alert alert-danger alert-custom">
                    <?= session()->getFlashdata('error') ?>
                </div>

            <?php endif; ?>

            <form
                action="<?= base_url('login/proses') ?>"
                method="post"
            >

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-login w-100"
                >
                    Login
                </button>

            </form>

            <div class="footer-login">
                © <?= date('Y') ?> Sistem Rekrutmen
            </div>

        </div>
    </div>

</body>

</html>