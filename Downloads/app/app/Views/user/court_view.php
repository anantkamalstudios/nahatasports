<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<section class="multi-center-section py-5">
    <div class="container">
        <h1 class="text-center fw-bold" style="color: #302D77;">Our Multi-Center Overview</h1>
        <h3 class="text-center mb-5 fw-bold" style="color: #302D77;">Discover and Book Top Sports Complexes</h3>

        <div class="row justify-content-center g-4">

            <!-- Center 1 -->
            <div class="col-md-5">
                <a href="<?= base_url('court_sport_list/' . urlencode('Sinhgad Rd')) ?>" class="text-decoration-none text-dark d-block h-100">
                    <div class="center-card left-accent mb-4">
                        <div class="mb-4">
                            <div class="ratio ratio-16x9">
                                <img src="<?= base_url('assets/theme/images/Packages.jpeg.jpg') ?>" class="d-block w-100" alt="Nahata Sports Complex Sinhagad Road Pune center">
                            </div>
                            <h2 class="center-title mt-3">Nahata Sports Complex</h2>
                            <h5>Sinhgad Rd</h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Center 2 -->
            <div class="col-md-5">
                <a href="<?= base_url('court_sport_list/' . urlencode('Gangadham Chowk')) ?>" class="text-decoration-none text-dark d-block h-100">
                    <div class="center-card left-accent mb-4">
                        <div class="mb-4">
                            <div class="ratio ratio-16x9">
                                <img src="<?= base_url('assets/theme/images/img(2).webp') ?>" class="d-block w-100" alt="Nahata Sports Complex Gangadham Chowk Pune center">
                            </div>
                            <h2 class="center-title mt-3">Nahata Sports Complex</h2>
                            <h5>Gangadham Chowk</h5>
                        </div>
                    </div>
                </a>
            </div>

        
            <!-- ======= Center Card 2 ======= -->
            <!--<div class="col-md-5">-->
            <!--    <a href="<= base_url() ?>court_sport_list" class="text-decoration-none text-dark d-block h-100">-->
            <!--        <div class="center-card left-accent mb-4">-->
            <!--            <div class="mb-4">-->
            <!--                <div class="ratio ratio-16x9">-->
            <!--                    <img src="<=base_url()?>assets/theme/images/Packages.jpeg.jpg" class="d-block w-100"-->
            <!--                        alt="Nahata Sports Complex Sinhagad Road Pune center">-->
            <!--                </div>-->
            <!--                <h2 class="center-title mt-3">Nahata Sports Complex</h2>-->
            <!--                <h5>Sinhgad Rd</h5>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </a>-->
            <!--</div>-->
            <!-- ======= Center Card 1 ======= -->
            <!--<div class="col-md-5">-->
            <!--    <a href="<= base_url() ?>court_sport_list" class="text-decoration-none text-dark d-block h-100">-->
            <!--        <div class="center-card left-accent mb-4">-->
            <!--            <div class="mb-4">-->
            <!--                <div class="ratio ratio-16x9">-->
            <!--                    <img src="<=base_url()?>assets/theme/images/img(2).webp" class="d-block w-100"-->
            <!--                        alt="Nahata Sports Complex Gangadham Chowk Pune center">-->
            <!--                </div>-->
            <!--                <h2 class="center-title mt-3">Nahata Sports Complex</h2>-->
            <!--                <h5>Gangadham Chowk</h5>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </a>-->
            <!--</div>-->
        </div>
    </div>
</section>


<?= $this->endSection() ?>