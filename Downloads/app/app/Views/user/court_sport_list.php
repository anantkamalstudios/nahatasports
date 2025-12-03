<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<style>
    .sport-card.border-primary {
    border-width: 2px !important;
}
@media (max-width: 576px) {
    .d-flex {
        flex-direction: unset;
        gap: 10px !important;
    }
}
</style>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Nahata Sports Complex</h1>
        <a href="javascript:void(0)" class="text-decoration-none">
            <?php
                $altTexts = [
                    'Cricket' => 'Cricket nets with bowling machine at Nahata Sports Complex Pune',
                    'Basketball' => 'Basketball court available for booking at Nahata Sports Complex Pune',
                    'Badminton' => 'Badminton courts available for booking at Nahata Sports Complex Pune',
                    'Pickleball' => 'Pickleball courts at Nahata Sports Complex Pune',
                ];
                ?>

            <div class="row g-4">
                <?php if (!empty($sports) && is_array($sports)): ?>
                <?php foreach ($sports as $sport): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card custom-card h-100 shadow rounded-4 text-center p-3 sport-card" style="cursor: pointer;">
                    <!--<div class="card custom-card h-100 shadow rounded-4 text-center p-3">-->
                        <!--<img src="<= base_url('public/uploads/sports/' . $sport['image']); ?>"-->
                        <!--    class="card-img-top mx-auto" alt=""-->
                        <!--    style="width: 120px; height: 120px; object-fit: contain;">-->
                            <img src="<?= base_url('public/uploads/sports/' . $sport['image']); ?>"
                                 class="card-img-top mx-auto"
                                 alt="<?= $altTexts[$sport['sport_name']] ?? $sport['sport_name'] . ' at Nahata Sports Complex Pune'; ?>"
                                 style="width: 120px; height: 120px; object-fit: contain;">

                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= $sport['sport_name']; ?></h5>
                            <p class="mb-1 text-dark"><?= $sport['ground']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <?php endif; ?>
            </div>
        </a>
    </div>
    <div class="text-center w-50 mx-auto rounded-4 mt-5 text-white fw-bold py-2" id="proceedBtn"
        style="background-color: #2f2a7e; cursor: pointer;">
        SELECT A SPORTS TO PROCEED
    </div>
</section>


<section class="bg-light">
    <div class="container">
        <h1 class="text-left mb-3 fw-bold" style="color: #302D77;">Amenities</h1>
        <?php if (!empty($amenity_list) && is_array($amenity_list)): ?>
        <ul class="amenity-list list-unstyled">
            <?php foreach ($amenity_list as $amenity): ?>
            <li class="d-flex align-items-center mb-2">
                <span class="me-2" style="color: #302D77;">&#8226;</span>
                <span><?= esc($amenity['amenity_name']); ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No amenities available.</p>
        <?php endif; ?>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <h1 class="text-left mb-3 fw-bold" style="color: #302D77;">Venue Rules</h1>

        <ul class="list-unstyled">
            <li class="d-flex align-items-start mb-2">
                <span class="me-2" style="color: #302D77;">&#8226;</span>
                Nahata Sports Complex on Sinhagad Road stands as the flagship center of Nahata Sports...
            </li>
            <li class="d-flex align-items-start mb-2">
                <span class="me-2" style="color: #302D77;">&#8226;</span>
                Spanning a comprehensive array of sports and activities...
            </li>
            <li class="d-flex align-items-start mb-2">
                <span class="me-2" style="color: #302D77;">&#8226;</span>
                For the younger members of the community, Nahata Sports Complex provides specialized
                programs...
            </li>
            <li class="d-flex align-items-start mb-2">
                <span class="me-2" style="color: #302D77;">&#8226;</span>
                Beyond sports, the center embraces cultural and artistic pursuits with offerings like
                Zumba, Bollywood Dance, Kathak, and drawing classes...
            </li>
        </ul>
    </div>
</section>


<!-- footer -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cards = document.querySelectorAll(".sport-card");
        const proceedBtn = document.getElementById("proceedBtn");

        cards.forEach(card => {
            card.addEventListener("click", () => {
                // Optional: add a highlight effect to the selected card
                cards.forEach(c => c.classList.remove("border-primary", "border", "shadow-lg"));
                card.classList.add("border-primary", "border", "shadow-lg");

                // Scroll smoothly to the "proceed" button
                proceedBtn.scrollIntoView({ behavior: "smooth", block: "center" });
            });
        });
    });
</script>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll(".custom-card");
    const proceedBtn = document.getElementById("proceedBtn");
    let selectedCard = null;

    cards.forEach(card => {
        card.addEventListener("click", function() {
            // Remove active class from all cards
            cards.forEach(c => c.classList.remove("active", "selected-card"));

            // Add active class to clicked card
            this.classList.add("active", "selected-card");
            selectedCard = this;

            // Get the sport title from h5.card-title
            const sportTitle = this.querySelector(".card-title").innerText;

            // Update proceed button text
            proceedBtn.innerText = `BOOK ${sportTitle.toUpperCase()} SLOT`;

            // Add clickable style to proceed button (optional)
            proceedBtn.classList.add("active");
        });
    });

    proceedBtn.addEventListener("click", function() {
        if (!selectedCard) {
            alert("Please select a sport first.");
            return;
        }

        window.location.href = "<?= base_url('court_sport') ?>";
    });
});
</script>

<?= $this->endSection() ?>