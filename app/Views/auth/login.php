<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Monitoring Air</title>

    <link
        rel="stylesheet"
        href="<?= base_url('assets/css/bootstrap.min.css') ?>"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            min-height: 100vh;

            font-family: 'Segoe UI', sans-serif;

            background: #f4f7fb;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

        }

        .login-wrapper {

            width: 100%;

            max-width: 420px;

        }

        .login-card {

            background: #ffffff;

            border-radius: 18px;

            padding: 40px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .08);

        }

        /* LOGO */

        .login-logo {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            border-radius: 18px;

            background: #2563eb;

            color: #ffffff;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 34px;

        }

        .login-title {

            text-align: center;

            margin-bottom: 6px;

            font-size: 26px;

            font-weight: 700;

            color: #1f2937;

        }

        .login-subtitle {

            text-align: center;

            color: #6b7280;

            margin-bottom: 30px;

            font-size: 14px;

        }

        /* FORM */

        .form-label {

            font-weight: 600;

            color: #374151;

        }

        .input-group-text {

            background: #f8fafc;

            border-right: none;

            color: #6b7280;

        }

        .form-control {

            height: 48px;

            border-left: none;

            background: #f8fafc;

        }

        .form-control:focus {

            box-shadow: none;

            border-color: #dee2e6;

            background: #ffffff;

        }

        .input-group:focus-within {

            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);

            border-radius: 8px;

        }

        /* BUTTON */

        .btn-login {

            height: 48px;

            border: none;

            border-radius: 8px;

            background: #2563eb;

            color: #ffffff;

            font-weight: 600;

            transition: .2s;

        }

        .btn-login:hover {

            background: #1d4ed8;

            color: #ffffff;

        }

        /* ERROR */

        .login-error {

            border-radius: 8px;

            font-size: 14px;

        }

        /* FOOTER */

        .login-footer {

            text-align: center;

            margin-top: 25px;

            font-size: 13px;

            color: #9ca3af;

        }

        @media (max-width: 576px) {

            .login-card {

                padding: 30px 24px;

            }

            .login-title {

                font-size: 23px;

            }

        }

    </style>

</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <!-- LOGO -->

        <div class="login-logo">

            <i class="bi bi-droplet-half"></i>

        </div>

        <!-- TITLE -->

        <h1 class="login-title">
            Monitoring Air
        </h1>

        <p class="login-subtitle">
            Admin Panel
        </p>

        <!-- ERROR -->

        <?php if (session()->getFlashdata('error')) : ?>

            <div class="alert alert-danger login-error mb-4">

                <i class="bi bi-exclamation-circle me-2"></i>

                <?= esc(session()->getFlashdata('error')) ?>

            </div>

        <?php endif; ?>

        <!-- LOGIN FORM -->

        <form
            action="<?= base_url('login') ?>"
            method="post"
        >

            <?= csrf_field() ?>

            <!-- USERNAME -->

            <div class="mb-3">

                <label
                    for="username"
                    class="form-label"
                >
                    Username
                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-person"></i>

                    </span>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="mb-4">

                <label
                    for="password"
                    class="form-label"
                >
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-lock"></i>

                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>

            </div>

            <!-- BUTTON -->

            <button
                type="submit"
                class="btn btn-login w-100"
            >

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Login

            </button>

        </form>

        <div class="login-footer">

            Monitoring Air &copy; <?= date('Y') ?>

        </div>

    </div>

</div>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

</body>

</html>