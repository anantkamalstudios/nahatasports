<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="https://nahatasports.com/assets/images/nahatafav.jpg" type="image/x-icon" />
    <title>Nahata Sport - Sports Complex</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- SEO Meta Tags -->
    <meta name="description" content="Experience world-class sports facilities at Nahata Sports Complex — the hub for cricket, football, basketball, and more, promoting fitness and community spirit." />
    <meta name="keywords" content="Nahata Sports Complex, sports facilities, cricket ground, football, basketball, indoor games, fitness center, sports club" />
    <meta name="author" content="Nahata Sport" />

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Nahata Sports Complex" />
    <meta property="og:description" content="Discover premium sports facilities at Nahata Sports Complex — from cricket grounds to indoor arenas, we have it all!" />
    <meta property="og:image" content="https://nahatasports.com/assets/images/nahatafav.jpg" />
    <meta property="og:url" content="https://nahatasports.com/court_sport" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Nahata Sport" />

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Nahata Sports Complex" />
    <meta name="twitter:description" content="Premium sports facilities including cricket, football, basketball, and more at Nahata Sports Complex." />
    <meta name="twitter:image" content="https://nahatasports.com/assets/images/nahatafav.jpg" />
  <style>
      body {
          background: #f8f9fa;
          display: flex;
          flex-direction: column;
          min-height: 100vh;
      }
      .page-header {
          color: #302D77;
          font-weight: 700;
          margin-bottom: 20px;
      }
      .card {
          border: none;
          border-radius: 12px;
          transition: transform 0.2s ease-in-out;
      }
      .card:hover {
          transform: translateY(-5px);
          box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      }
      .btn-primary {
          background-color: #302D77;
          border: none;
          border-radius: 8px;
      }
      .btn-primary:hover {
          background-color: #221f5e;
      }
      footer {
          background: #302D77;
          color: #fff;
          text-align: center;
          padding: 15px 10px;
          margin-top: auto;
          border-radius: 8px 8px 0 0;
      }
      .logo {
          max-width: 160px;
      }
  </style>
</head>
<body>
  <div class="container py-4">
      <!-- Logo -->
      <div class="text-center mb-4">
          <img src="/assets/theme/images/nahata_logo.png" alt="Nahata Sports Logo" class="logo">
      </div>

      <h2 class="text-center page-header">🔗 QR Links</h2>

      <?php if(!empty($details)): ?>
          <div class="alert alert-info text-center">
              <?= esc($details) ?>
          </div>
      <?php endif; ?>

      <?php if(!empty($links)): ?>
          <div class="row justify-content-center">
              <?php foreach($links as $link): ?>
                  <div class="col-md-6 mb-3">
                      <div class="card shadow-sm">
                          <div class="card-body text-center">
                              <h5 class="card-title"><?= esc($link['detail']) ?></h5>
                              <a href="<?= esc($link['url']) ?>" target="_blank" class="btn btn-primary w-100">
                                  Open Link
                              </a>
                          </div>
                      </div>
                  </div>
              <?php endforeach; ?>
          </div>
      <?php else: ?>
          <p class="text-center text-muted">⚠ No links available for this QR.</p>
      <?php endif; ?>
  </div>

  <!-- Footer -->
  <footer>
      <p class="mb-0">📞 Nahata Sports Support : <strong>7098777797</strong></p>
  </footer>
</body>
</html>
