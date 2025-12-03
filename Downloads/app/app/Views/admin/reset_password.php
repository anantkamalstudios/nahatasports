<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="<?= base_url() ?>assets/images/nahatafav.jpg" type="image/x-icon" />
    <title>Reset Password</title>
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
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card shadow p-4" style="width:400px;">
        <h3 class="text-center mb-3">Reset Password</h3>

        <div id="responseMsg"></div>

        <form id="resetForm">

            <input type="hidden" id="email" value="<?= $_GET['email'] ?? '' ?>">

            <div class="mb-3">
                <label>New Password</label>
                <input type="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </form>
    </div>
</div>

<script>
document.getElementById('resetForm').addEventListener('submit', function(e){
    e.preventDefault();

    let email = document.getElementById("email").value;
    let newPass = document.getElementById("password").value;

    fetch("<?= base_url('/reset-password') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: email, new_password: newPass })
    })
    .then(res => res.json())
    .then(res => {

        let msg = document.getElementById("responseMsg");

        if(res.status){
            msg.innerHTML = `<div class='alert alert-success'>${res.message}</div>`;
            setTimeout(() => { window.location.href = "<?= base_url('/login') ?>" }, 2000);
        } else {
            msg.innerHTML = `<div class='alert alert-danger'>${res.message}</div>`;
        }
    });
});
</script>

</body>
</html>
