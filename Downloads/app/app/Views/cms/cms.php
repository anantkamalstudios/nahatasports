<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">CMS</h3>
        </div>

        <style>
        .button-group {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px;
        }

        .button-group a {
            background: linear-gradient(135deg, #343a40, #030303ff);
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
        }

        .button-group a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            background: linear-gradient(135deg, #0056b3, #004099);
        }
        </style>

        <div class="button-group">
            <a href="<?= base_url() ?>hero">Hero</a>
            <a href="<?= base_url() ?>program">Program</a>
            <a href="<?= base_url() ?>courtorground">Court or Ground</a>
            <a href="<?= base_url() ?>multicenter">Multi Center</a>
            <a href="<?= base_url() ?>studentparents">Student Parents</a>
            <a href="<?= base_url() ?>events">Events</a>
            <a href="<?= base_url() ?>testimonials">Testimonials</a>
            <a href="<?= base_url() ?>faq">Faq</a>
            <a href="<?= base_url() ?>privacy_policy">Privacy</a>
            <a href="<?= base_url() ?>cancelation_policy">Cancelation Policy</a>
            <a href="<?= base_url() ?>disclaimer">Disclaimer</a>
            <a href="<?= base_url() ?>terms">Terms & Conditions</a>
            <a href="<?= base_url() ?>holidays">Holidays</a>
            <a href="<?= base_url() ?>equipment">Equipment Rentel</a>
            <a href="<?= base_url() ?>tournament">Events</a>
            <a href="<?= base_url() ?>aboutus">About Us</a>
            <a href="<?= base_url() ?>about-us">About Us on Index</a>
            <a href="<?= base_url() ?>locations">Locations</a>

        </div>

    </div>
</section>

<?= $this->endSection() ?>