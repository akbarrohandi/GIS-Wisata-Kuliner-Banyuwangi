<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <!-- Font Google -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap">

    <!-- Font Awesome (opsional untuk icon) -->
    <link rel="stylesheet" href="/assets/plugins/fontawesome-free/css/all.min.css">

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="/assets/dist/css/adminlte.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Source Sans Pro', sans-serif;
        }

        body.login-page {
            background-color: #003f88;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .card {
            background-color: #f0f4f8;
            border-radius: 15px;
            border: none;
            padding: 30px 25px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            border-bottom: none;
            margin-bottom: 20px;
            text-align: center;
        }

        .card-header h1 {
            color: #003f88;
            font-weight: 700;
            font-size: 22px;
            margin: 0;
            text-transform: uppercase;
        }

        .form-control {
            border: 2px solid #000;
            border-radius: 6px;
            height: 45px;
            font-size: 14px;
        }

        .input-group-text {
            background-color: transparent;
            border: 2px solid #000;
            border-left: none;
        }

        .btn-primary {
            background-color: #003f88;
            border-color: #003f88;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 16px;
            color: #ffffff;
            padding: 10px;
            border-radius: 6px;
        }

        .btn-primary:hover {
            background-color: #002b60;
            border-color: #002b60;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .login-options label {
            margin: 0;
        }

        .login-box-msg {
            text-align: center;
            font-weight: 600;
            color: #003f88;
            margin-bottom: 20px;
        }

        a {
            color: #003f88;
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="login-page">

    <div class="login-box">
        <div class="card">
            <div class="card-header">
                <h1>WELCOME ADMIN</h1>
            </div>
            <div class="card-body">
                <form action="/login" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="form-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="login-options mb-3">
                        <div class="form-check">
                            <input type="checkbox" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Remember me</label>
                        </div>
                        <div>
                            <a href="#">Forgot Password?</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script src="/assets/plugins/jquery/jquery.min.js"></script>
    <script src="/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/dist/js/adminlte.min.js"></script>

    <script>
        // Validasi form
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>

</html>
