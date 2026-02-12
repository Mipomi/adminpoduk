<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>

    <!-- Bootstrap & SB Admin 2 -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
            min-height: 100vh;
        }
        .login-card {
            border: none;
            border-radius: 12px;
        }
        .login-title {
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">

        <div class="col-xl-4 col-lg-5 col-md-6">

            <div class="card login-card shadow-lg">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <h4 class="login-title text-gray-900">
                            Login
                        </h4>
                        <small class="text-muted">
                            Silakan masuk untuk mengelola dashboard
                        </small>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger text-center">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group mb-3">
                            <input type="text"
                                   name="username"
                                   class="form-control form-control-user"
                                   placeholder="Username"
                                   required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-user"
                                   placeholder="Password"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-user btn-block w-100">
                            Login
                        </button>
                    </form>

                    <hr>

                    <!-- FOOTER -->
                    <div class="text-center">
                        <small class="text-muted">
                            © <?= date('Y') ?> restu
                        </small>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
