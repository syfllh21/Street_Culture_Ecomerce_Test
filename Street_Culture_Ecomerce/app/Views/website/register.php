<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Street Culture</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #1a1a1a;
        }

        .register-section {
            min-height: 100vh;
            /* Pastikan path gambar benar */
            background: url("<?= base_url('assets/img/bg-login.png') ?>") no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 150px;
            /* Sesuaikan jarak atas agar tidak terlalu jauh */
            position: relative;
        }

        .register-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.0);
        }

        .register-box {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 500px;
            background: #000;
            border: 2px solid #fff;
            padding: 50px 60px;
            color: #fff;
            animation: fadeSlideUp 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .corner {
            position: absolute;
            font-size: 20px;
            font-weight: bold;
        }

        .tl {
            top: 12px;
            left: 18px;
        }

        .tr {
            top: 12px;
            right: 18px;
        }

        .bl {
            bottom: 12px;
            left: 18px;
        }

        .br {
            bottom: 12px;
            right: 18px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .register-label {
            font-style: italic;
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .register-input {
            width: 100%;
            height: 38px;
            background: #ddd;
            border: none;
            border-radius: 20px;
            padding: 0 20px;
            font-size: 14px;
            color: #000;
            outline: none;
        }

        .register-btn {
            display: block;
            margin: 30px auto 10px;
            padding: 10px 45px;
            border-radius: 25px;
            border: none;
            font-weight: bold;
            font-style: italic;
            background: #e5e5e5;
            transition: 0.3s;
            cursor: pointer;
        }

        .register-btn:hover {
            background: #fff;
            transform: scale(1.05);
        }

        .login-link {
            text-align: center;
            display: block;
            color: #bbb;
            text-decoration: none;
            font-size: 12px;
            margin-top: 15px;
        }

        .login-link:hover {
            color: #fff;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <section class="register-section">
        <div class="register-box">
            <div class="corner tl">+</div>
            <div class="corner tr">+</div>
            <div class="corner bl">+</div>
            <div class="corner br">+</div>

            <h4 class="text-center mb-4 fw-bold italic">JOIN THE CULTURE</h4>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 small text-center">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('register') ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="register-label">FULL NAME</label>
                    <input type="text" name="name" class="register-input" required placeholder="Your Name">
                </div>

                <div class="form-group">
                    <label class="register-label">EMAIL</label>
                    <input type="email" name="email" class="register-input" required placeholder="email@example.com">
                </div>

                <div class="form-group">
                    <label class="register-label">PASSWORD</label>
                    <input type="password" name="password" class="register-input" required placeholder="******">
                </div>

                <button type="submit" class="register-btn">REGISTER</button>

                <a href="<?= base_url('login') ?>" class="login-link">ALREADY HAVE AN ACCOUNT? LOGIN</a>
            </form>
        </div>
    </section>

</body>

</html>