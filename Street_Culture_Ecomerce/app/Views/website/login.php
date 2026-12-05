<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Street Culture</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #000;
        }

        .login-section {
            min-height: 100vh;
            background: url("<?= base_url('assets/img/bg-login.png') ?>") no-repeat center center;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        .login-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.0);
        }

        .login-box {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 600px;
            background: #000;
            border: 2px solid #fff;
            padding: 50px 60px;
            color: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* corner + */
        .corner {
            position: absolute;
            font-size: 20px;
            font-weight: bold;
            color: #fff;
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

        .login-label {
            font-style: italic;
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
            letter-spacing: 1px;
        }

        .login-input {
            width: 100%;
            height: 40px;
            background: #ddd;
            border: none;
            border-radius: 25px;
            padding: 0 20px;
            font-size: 14px;
            outline: none;
        }

        .login-input:focus {
            background: #fff;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        /* Wrapper Tombol */
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 35px;
        }

        .login-btn,
        .register-btn {
            padding: 10px 35px;
            border-radius: 25px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border: 2px solid transparent;
        }

        .login-btn {
            background: #fff;
            color: #000;
            border-color: #fff;
        }

        .register-btn {
            background: transparent;
            color: #fff;
            border-color: #fff;
        }

        .login-btn:hover {
            background: #e5e5e5;
            transform: translateY(-3px);
        }

        .register-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
        }

        @media(max-width:768px) {
            .login-box {
                padding: 40px 25px;
            }

            .btn-container {
                flex-direction: column;
                /* Tombol tumpuk di layar kecil */
            }

            .register-btn {
                margin-left: 0;
            }
        }

        /* ANIMATION */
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

        .login-box {
            animation: fadeSlideUp 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>

<body>

    <section class="login-section">

        <div class="login-box">
            <div class="corner tl">+</div>
            <div class="corner tr">+</div>
            <div class="corner bl">+</div>
            <div class="corner br">+</div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger text-center py-2" style="border-radius: 20px; font-size: 14px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('login') ?>">

                <div class="form-group">
                    <label class="login-label">EMAIL</label>
                    <input type="email" name="email" class="login-input" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label class="login-label">PASSWORD</label>
                    <input type="password" name="password" class="login-input" placeholder="********" required>
                </div>

                <div class="btn-container">
                    <button type="submit" class="login-btn">LOGIN</button>
                    <a href="<?= base_url('register') ?>" class="register-btn">REGISTER</a>
                </div>

            </form>

        </div>

    </section>

</body>

</html>