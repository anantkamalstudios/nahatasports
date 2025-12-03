<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="<?= base_url() ?>assets/images/nahatafav.jpg" type="image/x-icon" />
    <title>Nahata Sports Complex Pune | Cricket, Basketball, Badminton & Fitness.</title>
    <!--<title>Login Form</title>-->
    <!-- SEO Meta Tags -->
    <meta name="description" content="Join Nahata Sports Complex in Pune for cricket, basketball, badminton, skating & more. World-class coaching, court bookings & fitness programs for all ages." />
    <meta name="keywords" content="Nahata Sports Complex, sports facilities, cricket ground, football, basketball, indoor games, fitness center, sports club" />
    <meta name="author" content="Nahata Sport" />

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Nahata Sports Complex" />
    <meta property="og:description" content="Discover premium sports facilities at Nahata Sports Complex — from cricket grounds to indoor arenas, we have it all!" />
    <meta property="og:image" content="<?= base_url() ?>assets/images/nahatafav.jpg" />
    <meta property="og:url" content="<?= current_url() ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Nahata Sport" />

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Nahata Sports Complex" />
    <meta name="twitter:description" content="Premium sports facilities including cricket, football, basketball, and more at Nahata Sports Complex." />
    <meta name="twitter:image" content="<?= base_url() ?>assets/images/nahatafav.jpg" />
    

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-form {
            max-width: 400px;
            width: 100%;
            padding: 20px;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .forgot-link {
            margin-top: 12px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="login-form">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center">Login</h3>
            </div>

            <div class="card-body">

                <?php if (session()->getFlashdata('error')): ?>
                    <p style="color:red"><?= session()->getFlashdata('error') ?></p>
                <?php endif; ?>

                <form action="<?= base_url('login/check') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label">Email</label>
                        <input type="email"
                               class="form-control"
                               id="username"
                               name="email"
                               placeholder="Enter email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Enter password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <div class="text-end mt-2">
                    <a href="<?= base_url('forgot-password') ?>">Forgot Password?</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
