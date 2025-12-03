<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .hero-slide {
        min-height: 70vh; 
        background-size: contain;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        padding: 3rem 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5));
        z-index: 1; 
    }

    /*.hero-slide::before {*/
    /*    content: "";*/
    /*    position: absolute;*/
    /*    top: 0;*/
    /*    left: 0;*/
    /*    height: 100%;*/
    /*    width: 100%;*/
    /*    background: rgba(0, 0, 0, 0.5); */
    /*    z-index: -1;*/
    /*}*/

    .btndesign {
        display: inline-block;
        vertical-align: middle;
        background: #322d77;
        border-radius: 50px;
        padding: 10px 28px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(50, 45, 119, 0.3);
        transition: all 0.3s ease;
        margin-left: -0.5rem;
            --bs-nav-link-hover-color: rgb(255 255 255);
    }

    .hero-content {
        max-width: 90%;
        margin: 0 auto;
    }
    
    .hero-content h1 {
        font-size: 2.5rem;
        line-height: 1.2;
    }
    
    .hero-content p {
        font-size: 1.1rem;
        line-height: 1.4;
    }
    
    .carousel-indicators {
        bottom: 10px;
    }
    
    .carousel-indicators button {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin: 0 5px;
        margin-bottom: 0.5rem !important;
    }
    
    .btn {
        font-size: 1rem;
        padding: 0.5rem 1.5rem;
    }
    .card img {
        width: 380px;
        height: 200px;
        object-fit: cover;
        margin-top: 1rem;
        border-radius: 5%;
    }
/* Tablet & Mobile adjustments */
@media (max-width: 768px) {
    .hero-slide {
        min-height: auto; 
        background-size: contain;
        background-position: top center;
        padding: 1rem 1rem 2rem;
        flex-direction: column;
        justify-content: flex-end;
    }

    .hero-content {
        background: rgba(0,0,0,0.4);
        padding: 1rem;
        border-radius: 10px;
        max-width: 95%;
        margin-top: -10px;

    }

    .hero-content h1 {
        font-size: 1.8rem;
    }

    .hero-content p {
        font-size: 0.9rem;
        margin-top: -25px;
    }

    .btn {
        font-size: 0.9rem;
        padding: 0.4rem 1rem;
    }

    .btn.ms-2 {
        margin-left: 0.5rem !important;
    }

    .carousel-indicators {
        bottom: -25px;
    }

   
}

@media (max-width: 576px) {
    .hero-slide {
        min-height: auto !important; 
        padding: 1rem 1rem 1rem;
    }

    .hero-content h1 {
        font-size: 0.8rem;
        margin-top: -15px;
    }
    .py-5 {
    padding-top: 1rem!important;
    padding-bottom: 3rem!important;
}
    p.mt-1 {
        margin: 10px !important;
    }
    a.btn {
        padding-top: .1rem !important;
        padding-bottom: .1rem !important;
    }
    .hero-content p {
        font-size: 0.5rem;
        height: auto;
        /*margin-top: -25px;*/
    }

    .btn {
        font-size: 0.5rem;
        padding: 0.3rem 0.5rem;
    }
    .btndesign {
        display: inline-block;
        vertical-align: middle;
        background: #322d77;
        border-radius: 50px;
        padding: 10px 28px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(50, 45, 119, 0.3);
        transition: all 0.3s ease;
        margin-left: -0.5rem;
    }

}
</style>
<div class="container text-center">
    <h1 class="fw-bold mb-4 text-primary">Nahata Sports Complex – Sports Coaching & Facilities in Pune</h1>
</div>
<section class="hero-carousel">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" aria-label="Hero Image Carousel">
        <div class="carousel-inner">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <div class="hero-slide d-flex align-items-center justify-content-center"
                         style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= base_url($slide['image']); ?>'); 
                                background-size: cover; 
                                background-position: center; 
                                height: 80vh;">
                        <div class="container hero-content text-white text-center px-3">
                            <h2 class="fw-bold mb-3">
                                <?= nl2br(htmlspecialchars(wordwrap($slide['title'], 40))) ?>
                            </h2>
                            <p class="mb-4">
                                <?= nl2br(htmlspecialchars(wordwrap($slide['description'], 60))) ?>
                            </p>
                            <div>
                                <?php if (!empty($slide['button1_text']) && !empty($slide['button1_url'])): ?>
                                    <a href="<?= esc($slide['button1_url']) ?>" class="btn btn-primary px-4 py-2 me-2">
                                        <?= esc($slide['button1_text']) ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($slide['button2_text']) && !empty($slide['button2_url'])): ?>
                                    <a href="<?= esc($slide['button2_url']) ?>" class="btn btn-outline-light px-4 py-2">
                                        <?= esc($slide['button2_text']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    
        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <?php foreach ($slides as $index => $slide): ?>
                <button type="button"
                        data-bs-target="#heroCarousel"
                        data-bs-slide-to="<?= $index ?>"
                        class="<?= $index === 0 ? 'active' : '' ?>"
                        aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                        aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>

<!--<section class="hero-carousel">-->
<!--    <h1>Nahata Sports Complex – Sports Coaching & Facilities in Pune</h1>-->

<!--    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">-->
<!--        <div class="carousel-inner">-->
<!--            <?php foreach ($slides as $index => $slide): ?>-->
<!--                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">-->
<!--                    <div class="hero-slide"-->
<!--                         style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= base_url($slide['image']); ?>');">-->
<!--                        <div class="container hero-content text-center text-white">-->
<!--                            <h2 class="fw-bold">-->
<!--                                <?php if (strlen($slide['title']) > 40): ?>-->
<!--                                    <?= esc(substr($slide['title'], 0, 35)) ?><br>-->
<!--                                    <?= esc(substr($slide['title'], 35)) ?>-->
<!--                                <?php else: ?>-->
<!--                                    <?= esc($slide['title']) ?>-->
<!--                                <?php endif; ?>-->
<!--                            </h2>-->
<!--                            <p class="mt-1">-->
<!--                                <?php if (strlen($slide['description']) > 50): ?>-->
<!--                                    <?= esc(substr($slide['description'], 0, 50)) ?><br>-->
<!--                                    <?= esc(substr($slide['description'], 50)) ?>-->
<!--                                <?php else: ?>-->
<!--                                    <?= esc($slide['description']) ?>-->
<!--                                <?php endif; ?>-->
<!--                            </p>-->
<!--                            <div class="mt-1">-->
<!--                                <a href="<?= esc($slide['button1_url']) ?>" class="btn btn-primary px-4 py-2">-->
<!--                                    <?= esc($slide['button1_text']) ?>-->
<!--                                </a>-->
<!--                                <a href="<?= esc($slide['button2_url']) ?>" class="btn btn-outline-light px-4 py-2 ms-2">-->
<!--                                    <?= esc($slide['button2_text']) ?>-->
<!--                                </a>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            <?php endforeach; ?>-->
<!--        </div>-->

<!--        <div class="carousel-indicators">-->
<!--            <?php foreach ($slides as $index => $slide): ?>-->
<!--                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $index ?>"-->
<!--                    class="<?= $index === 0 ? 'active' : '' ?>"-->
<!--                    aria-current="<?= $index === 0 ? 'true' : 'false' ?>"-->
<!--                    aria-label="Slide <?= $index + 1 ?>"></button>-->
<!--            <?php endforeach; ?>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!-- with slider end -->
<!-- with slider end -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #302D77;">Coaching Programs Offered at Nahata Sports Complex</h2>

        <?php
        // Map titles to descriptive alt texts
        $altTexts = [
            'Cricket program' => 'Cricket coaching program at Nahata Sports Complex Pune',
            'Basketball program' => 'Basketball coaching program at Nahata Sports Complex Pune',
            'Badminton program' => 'Badminton coaching program at Nahata Sports Complex Pune',
            'Skating program' => 'Skating coaching program at Nahata Sports Complex Pune',
            'Karate program' => 'Karate coaching program at Nahata Sports Complex Pune',
            'Kids fitness program' => 'Kids fitness training at Nahata Sports Complex Pune',
            'Dance/Zumba program' => 'Dance and Zumba fitness classes at Nahata Sports Complex Pune',
        ];
        ?>

        <div class="row g-4">
            <?php if (!empty($programs)): ?>
                <?php foreach ($programs as $program): ?>
                    <?php
                        $title = esc($program['title']);
                        $altText = $altTexts[$title] ?? "$title at Nahata Sports Complex Pune";
                    ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card custom-card h-100 shadow rounded-4 text-center p-3 program-card"
                            data-bs-toggle="modal"
                            data-bs-target="#programModal"
                            data-title="<?= $title ?>"
                            data-location="<?= esc($program['location']) ?>"
                            data-age_group="<?= esc($program['age_group']) ?>"
                            data-timings="<?= esc($program['timings']) ?>"
                            data-description="<?= esc($program['description']) ?>"
                            data-image="<?= base_url($program['image']) ?>">

                            <img src="<?= base_url($program['image']) ?>"
                                 class="card-img-top mx-auto"
                                 alt="<?= esc($altText) ?>"
                                 style="width: 120px; height: 120px; object-fit: contain;">
                             
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= $title ?></h5>
                                <p class="mb-1 text-dark"><?= esc($program['location']) ?></p>
                                <a href="<?= esc($program['booking_url']) ?>" class="btndesign">Book & Play</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No coaching programs found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>



<div class="modal fade" id="programModal" tabindex="-1" aria-labelledby="programModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title" id="programModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex flex-column flex-md-row">
                <img id="modalImage" src="" alt="" class="img-fluid rounded me-md-4 mb-3 mb-md-0" style="width: 150px; height: 150px; object-fit: contain;">
                <div>
                    <p><strong>Location:</strong> <span id="modalLocation"></span></p>
                    <p><strong>Age Group:</strong> <span id="modalAgeGroup"></span></p>
                    <p><strong>Timings:</strong> <span id="modalTimings"></span></p>
                    <p class="mt-3"><strong>Description:</strong></p>
                    <p id="modalDescription" class="text-muted"></p>
                </div>
            </div>
        </div>
    </div>
</div>



<section class="py-5" style="font-family: 'Poppins', sans-serif;">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #302D77;">Book a Court or Ground in Minutes</h2>

        <!-- Dynamic Tabs -->
        <ul class="nav justify-content-center mb-4 flex-wrap gap-2" id="courtTab" role="tablist">
            <?php foreach ($courts as $index => $court): ?>
                <li class="nav-item" role="presentation">
                    <button class="btn-reserve-court ms-lg-3 <?= $index === 0 ? 'active' : '' ?>"
                        id="<?= strtolower($court['name']) ?>-tab" data-bs-toggle="tab"
                        data-bs-target="#<?= strtolower($court['name']) ?>" type="button" role="tab">
                        <?= esc($court['name']) ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Dynamic Tab Content -->
        <div class="tab-content" id="courtTabContent">
            <?php foreach ($courts as $index => $court): ?>
                <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" id="<?= strtolower($court['name']) ?>"
                    role="tabpanel">
                    <!-- <div class="card shadow p-4"> -->
                    <div class="card shadow p-4 mx-auto" style="max-width: 90%;">
                        <div class="row align-items-center">
                            <div class="col-md-7" style="text-align: left;">
                                <h4 class="fw-bold mb-3"><?= esc($court['name']) ?></h4>
                                <p><?= nl2br(esc($court['description'])) ?></p>
                                <a href="<?= esc($court['booking_url']) ?>" class="btn-reserve-court">Book a Slot
                                    Now</a>
                            </div>
                            <div class="col-md-5 text-center">
                                <img src="<?= base_url($court['image']) ?>" alt="<?= esc($court['name']) ?>"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="multi-center-section">

    <h2 class="text-center mb-5 fw-bold" style="color: #302D77;">Our Multi-Center Overview</h2>

    <?php
    // Reorder so Sinhagad Road comes first
    usort($multicenters, function ($a, $b) {
        if ($a['name'] === 'Sinhagad Road') return -1;
        if ($b['name'] === 'Sinhagad Road') return 1;
        return 0;
    });
    ?>

    <?php foreach ($multicenters as $index => $center) : ?>
        <div class="center-card <?= $index % 2 === 0 ? 'left-accent' : 'right-accent' ?>">
            <h2 class="center-title"><?= esc($center['name']) ?></h2>

            <div class="center-content <?= $index % 2 === 1 ? 'reverse' : '' ?>">

                <!-- Address Section -->
                <div class="address-section">
                    <h5>Address</h5>
                    <p><?= nl2br(esc($center['address'])) ?></p>
                    <div class="map-wrapper">
                        <iframe src="<?= esc($center['map_url']) ?>" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Google Map - <?= esc($center['name']) ?>"></iframe>
                    </div>
                </div>

                <!-- Sports Section -->
                <div class="sports-section">
                    <h5>Sports Offered</h5>
                
                    <?php
                    $sports = [];
                
                    if (!empty($center['sports'])) {
                        // Try to decode JSON first
                        $decodedSports = json_decode($center['sports'], true);
                
                        if (is_array($decodedSports)) {
                            // If it's a JSON array, extract the first string inside
                            $sportsString = is_array($decodedSports[0]) ? '' : $decodedSports[0];
                        } else {
                            // If not valid JSON, assume it's a plain string
                            $sportsString = $center['sports'];
                        }
                
                        // Now split by '|', trim spaces, and remove empties
                        $sports = array_filter(array_map('trim', explode('|', $sportsString)));
                    }
                    ?>
                
                    <?= empty($sports)
                        ? '<p>No sports offered currently.</p>'
                        : '<ul class="sports-list ' . ($index % 3 === 0 ? '' : 'success') . '">'
                        . implode('', array_map(
                            fn($sport) => '<li>
                                <span class="icon" style="
                                    background-color: #302D77; 
                                    color: white; 
                                    display: inline-flex; 
                                    align-items: center; 
                                    justify-content: center; 
                                    width: 24px; 
                                    height: 24px; 
                                    border-radius: 50%;">
                                    <i class="bi bi-check-lg"></i>
                                </span>
                                ' . esc($sport) . '
                            </li>',
                            array_slice($sports, 0, 10) // show up to 10 sports
                        ))
                        . '</ul>';
                    ?>
                </div>


                <!-- Carousel Section -->
                <?php
                // Check if there are images and decode them properly
                $images = [];
                if (!empty($center['images'])) {
                    $decodedImages = json_decode($center['images'], true); // Decode JSON to array
                    if (is_array($decodedImages)) {
                        $images = $decodedImages;
                    }
                }
                ?>

                <?php if (!empty($images)) : ?>
                    <div class="carousel-wrapper">
                        <div id="carouselCenter<?= esc($center['id']) ?>" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                            <div class="carousel-inner">
                                <?php
                                // Chunk the images into sets of 2 for the carousel
                                $chunks = array_chunk($images, 2);
                                foreach ($chunks as $key => $chunk) :
                                ?>
                                    <div class="carousel-item <?= $key === 0 ? 'active' : '' ?>">
                                        <div class="row g-3 justify-content-center">
                                            <?php foreach ($chunk as $img) : ?>
                                                <div class="col-6">
                                                    <div class="image-card rounded border shadow-sm p-2">
                                                        <img src="<?= base_url($img) ?>" alt="<?= esc($center['name']) ?> Image" class="img-fluid rounded" style="aspect-ratio: 1 / 1; object-fit: cover;">
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselCenter<?= esc($center['id']) ?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselCenter<?= esc($center['id']) ?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>

</section>


<section style="background: #f9f9f9; padding: 40px 0;">
    <div class="container" style="max-width: 1200px;">
        <div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-white">
            
            <!-- Left Column: Features -->
            <div class="col-md-6" style="background-color: #342C77; color: #fff; padding: 40px;">
                <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 30px;">Student/Parent Features</h2>
                <ul style="list-style: none; padding: 0; font-size: 18px; line-height: 1.8;">
                    <?php foreach ($studentparentfeatures as $feature): ?>
                        <li style="margin-bottom: 12px;">
                            <span style="color: #4CD964; font-weight: bold; margin-right: 10px;">&#10003;</span>
                            <?= esc($feature['feature_text']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="#booking"
                   style="background-color: #fff; color: #342C77; font-weight: 600; padding: 12px 24px; border-radius: 6px; text-decoration: none; display: inline-block; margin-top: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s;">
                    View Details
                </a>
            </div>

            <!-- Right Column: Carousel -->
            <div class="col-md-6 d-flex align-items-center justify-content-center p-4">
                <?php if (!empty($programs)): ?>
                    <div id="programImageSlider" class="carousel slide w-100" data-bs-ride="carousel" style="max-width: 500px;">
                        
                        <!-- Indicators -->
                        <?php if (count($programs) > 1): ?>
                            <div class="carousel-indicators">
                                <?php foreach ($programs as $index => $program): ?>
                                    <button type="button"
                                            data-bs-target="#programImageSlider"
                                            data-bs-slide-to="<?= $index ?>"
                                            class="<?= $index === 0 ? 'active' : '' ?>"
                                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                            aria-label="Slide <?= $index + 1 ?>"></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Slides -->
                        <div class="carousel-inner rounded">
                            <?php foreach ($programs as $index => $program): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <div style="position: relative; width: 100%; padding-top: 66.66%; overflow: hidden;border-radius:10%;">
                                        <img src="<?= base_url($program['image']) ?>"
                                             alt="Student and parent features at Nahata Sports Complex"
                                             class="w-100 h-100 position-absolute top-0 start-0"
                                             style="object-fit: contain; background-color: #fff;">
                                    </div>
                                     <!--alt="<= esc($program['title']) ?>"-->
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Controls -->
                        <?php if (count($programs) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#programImageSlider" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#programImageSlider" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <img src="<?= base_url('assets/theme/images/default.jpg') ?>" alt="No Image Available"
                         style="max-width: 100%; height: auto; border-radius: 8px;">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #342C77;">Upcoming Events & Announcements</h2>

        <div class="row g-4">
            <?php if (!empty($events)) : ?>
                <?php foreach ($events as $event) : ?>
                    <div class="col-md-3">
                        <div class="card custom-card h-100 shadow rounded-4 p-4">
                            <h5 class="fw-bold mb-3" style="color: #342C77;">
                                <?= esc($event['title']) ?>
                            </h5>
                            <p><?= esc($event['description']) ?></p>
                            <?php if (!empty($event['btn_url'])) : ?>
                                <div class="text-center mt-1">
                                    <a href="<?= esc($event['btn_url']) ?>" class="btn-reserve-court ms-lg-3">
                                        <?= esc($event['btn_title']) ?: 'View Details' ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center">
                    <p>No upcoming events at the moment.</p>
                </div>
            <?php endif; ?>
        </div>


        <div class="text-center mt-5">
            <a href="#" class="btn-reserve-court ms-lg-3">View All Announcements</a>
        </div>
    </div>
</section>

<section id="about-us" class="py-5" style="background-color: #f7f7f7;">
    <div class="container">
        <?php foreach($centers as $center): ?>
        <div class="row align-items-center g-4 mb-5">

            <!-- Image -->
            <div class="col-md-6">
                <?php 
                    $aboutImage = $center['image'] && file_exists(FCPATH.$center['image']) 
                        ? base_url($center['image']) 
                        : 'https://nahatasports.com/assets/theme/images/img(2).webp';
                ?>
                <img src="<?= $aboutImage ?>" alt="<?= esc($center['center_name']) ?>" class="img-fluid rounded shadow">
            </div>

            <!-- Content -->
            <div class="col-md-6">
                <h2 class="fw-bold mb-3" style="color: #342C77;"><?= esc($center['center_name']) ?></h2>
                <?php if($center['sub_heading']): ?>
                    <h5 class="mb-3 text-muted"><?= esc($center['sub_heading']) ?></h5>
                <?php endif; ?>
                <p class="mb-3" style="color: #555;"><?= $center['description'] ?></p>
                <a href="<?= base_url($center['button_link']) ?>" class="btn btn-primary mt-3" style="background-color: #342C77; border: none;">
                    <?= esc($center['button_text']) ?>
                </a>
            </div>

        </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
#about-us h2 {
    border-bottom: 3px solid #4B3FA3;
    display: inline-block;
    padding-bottom: 6px;
}

#about-us p {
    font-size: 1rem;
    line-height: 1.7;
}

#about-us .btn:hover {
    background-color: #4B3FA3;
}
</style>

<!--<section class="py-5" style="background-color: #fff;">-->
<!--    <div class="container">-->
<!--        <h2 class="text-center mb-5 fw-bold" style="color: #342C77;">Testimonials & Reviews</h2>-->

<!--        <div id="multiCardCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000"-->
<!--            data-bs-pause="false">-->
<!--            <div class="carousel-inner">-->
<!--                <php-->
                <!--// Break testimonials into chunks of 4 for each carousel-item-->
                <!--$chunks = array_chunk($testimonials, 2);-->
                <!--foreach ($chunks as $index => $chunk):-->
<!--                ?>-->
<!--                    <div class="carousel-item <= ($index === 0) ? 'active' : '' ?>">-->
<!--                        <div class="row">-->
<!--                            <php foreach ($chunk as $testimonial): ?>-->
<!--                                <div class="col-md-6">-->
<!--                                    <div class="card h-100 shadow rounded-4 p-4 text-center" style="color: #342C77;">-->
<!--                                        <img src="<= $testimonial['image'] ? base_url('uploads/testimonials/' . $testimonial['image']) : base_url('assets/theme/images/testimonials.jpg') ?>"-->
<!--                                            alt="<= esc($testimonial['name']) ?>" class="rounded-circle mb-3 mx-auto d-block"-->
<!--                                            style="width:100px; height:100px; object-fit:cover;">-->
<!--                                        <h5 class="fw-bold mb-3"><= esc($testimonial['name']) ?></h5>-->
<!--                                        <p class="fst-italic">"<= esc($testimonial['message']) ?>"</p>-->
<!--                                        <small><= esc($testimonial['role']) ?></small>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            <php endforeach; ?>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                <php endforeach; ?>-->

<!--                <php if (empty($testimonials)): ?>-->
<!--                    <div class="carousel-item active">-->
<!--                        <div class="row">-->
<!--                            <div class="col-12 text-center">-->
<!--                                <p>No testimonials available at the moment.</p>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                <php endif; ?>-->
<!--            </div>-->

            <!-- Controls -->
<!--            <button class="carousel-control-prev" type="button" data-bs-target="#multiCardCarousel"-->
<!--                data-bs-slide="prev">-->
<!--                <span class="carousel-control-prev-icon" aria-hidden="true"></span>-->
<!--                <span class="visually-hidden">Previous</span>-->
<!--            </button>-->
<!--            <button class="carousel-control-next" type="button" data-bs-target="#multiCardCarousel"-->
<!--                data-bs-slide="next">-->
<!--                <span class="carousel-control-next-icon" aria-hidden="true"></span>-->
<!--                <span class="visually-hidden">Next</span>-->
<!--            </button>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->


<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #342C77;">Frequently Asked Questions</h2>
        <div class="accordion" id="accordionFAQ">

            <?php if (!empty($faqs)) : ?>
                <?php foreach ($faqs as $index => $faq) : ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $index ?>">
                            <button class="accordion-button <?= $index != 0 ? 'collapsed' : '' ?>" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>"
                                aria-expanded="<?= $index == 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $index ?>"
                                style="background-color: transparent; color: black;">
                                <?= esc($faq['question']) ?>
                            </button>
                        </h2>
                        <div id="collapse<?= $index ?>" class="accordion-collapse collapse <?= $index == 0 ? 'show' : '' ?>"
                            aria-labelledby="heading<?= $index ?>" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                <?= esc($faq['answer']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No FAQs found.</p>
            <?php endif; ?>

        </div>
    </div>
</section>

<!-- call to actgion -->
<!-- upcoming events -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color: #342C77;">
            Join Nahata Sports Complex Today!
        </h2>

        <div class="row justify-content-center g-4">
            <div class="col-md-3">
                <div style="border-left: 6px solid #342C77;"
                    class="card custom-card h-100 shadow rounded-4 p-4 d-flex flex-column justify-content-center align-items-center text-center hover-shadow"
                    style="transition: box-shadow 0.3s ease;">
                    <h5 class="fw-bold mb-4" style="color: #342C77;">View Coaching Programs</h5>
                    <a href="https://nahatasports.com/coach" class="btndesign">
                        View Details
                    </a>
                </div>
            </div>

            <div class="col-md-3">
                <div style="border-left: 6px solid #342C77;"
                    class="card custom-card h-100 shadow rounded-4 p-4 d-flex flex-column justify-content-center align-items-center text-center hover-shadow"
                    style="transition: box-shadow 0.3s ease;">
                    <h5 class="fw-bold mb-4" style="color: #342C77;">Book Facility</h5>
                    <a href="https://nahatasports.com/court" class="btndesign">
                        View Details
                    </a>
                </div>
            </div>

            <div class="col-md-3">
                <div style="border-left: 6px solid #342C77;"
                    class="card custom-card h-100 shadow rounded-4 p-4 d-flex flex-column justify-content-center align-items-center text-center hover-shadow"
                    style="transition: box-shadow 0.3s ease;">
                    <h5 class="fw-bold mb-4" style="color: #342C77;">Contact Us</h5>
                    <a href="https://nahatasports.com/contact" class="btndesign">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const modal = new bootstrap.Modal(document.getElementById('programModal'));
        const programCards = document.querySelectorAll(".program-card");

        programCards.forEach(card => {
            card.addEventListener("click", () => {
                document.getElementById('programModalLabel').textContent = card.getAttribute('data-title');
                document.getElementById('modalImage').src = card.getAttribute('data-image');
                document.getElementById('modalLocation').textContent = card.getAttribute('data-location');
                document.getElementById('modalAgeGroup').textContent = card.getAttribute('data-age_group');
                document.getElementById('modalTimings').textContent = card.getAttribute('data-timings');
                document.getElementById('modalDescription').innerHTML = card.getAttribute('data-description');
            });
        });
    });
</script>

<?= $this->endSection() ?>