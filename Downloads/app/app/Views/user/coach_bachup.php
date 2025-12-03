<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(50, 45, 119, 0.2) !important;
}

.btn:hover {
    background-color: #2a265f !important;
    transition: background-color 0.3s ease;
}

.ground-btn.active,
.sport-btn.active,
.batch-btn.active {
    background-color: #322d77;
    color: white;
    border-color: #322d77;
}

.sport-btn:hover,
.batch-btn:hover {
    background-color: #322d77;
    color: white;
    cursor: pointer;
}
</style>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #322d77;">Nahata Sports Complex</h1>
        <div class="row">

            <!-- LEFT: Grounds, Sports & Batches -->
            <div class="col-md-4 mb-4">
                <h4 class="fw-bold mb-4" style="color: #322d77;">Select a Ground</h4>

                <?php
                // Group sports by ground for initial display
                $groupedSports = [];
                foreach ($sports as $sport) {
                    $groupedSports[$sport['ground']][] = $sport;
                }
                ?>

                <?php foreach ($groupedSports as $ground => $sportsInGround): ?>
                <div class="mb-3">
                    <button class="btn btn-primary ground-btn w-100 mb-2" data-ground="<?= esc($ground) ?>">
                        <?= esc($ground) ?>
                    </button>

                    <div class="sports-list mt-2" data-ground-sports="<?= esc($ground) ?>" style="display:none;"></div>
                    <div class="batches-list mt-2" data-ground-batches="<?= esc($ground) ?>" style="display:none;">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- RIGHT: Coaches -->
            <div class="col-md-8">
                <h4 class="fw-bold mb-4 text-center" style="color: #322d77;">Available Coaches</h4>
                <div id="coaches-list" class="row g-4">
                    <p class="text-muted">Please select a batch to see available coaches.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
const groupedSports = <?= json_encode($groupedSports, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const allBatches = <?= json_encode($batches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const allCoaches = <?= json_encode($coaches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

document.addEventListener('DOMContentLoaded', () => {
    const groundButtons = document.querySelectorAll('.ground-btn');

    groundButtons.forEach(groundBtn => {
        groundBtn.addEventListener('click', () => {
            const ground = groundBtn.getAttribute('data-ground');

            // Hide all sports & batches lists & clear coaches list
            document.querySelectorAll('.sports-list').forEach(div => {
                div.style.display = 'none';
                div.innerHTML = '';
            });
            document.querySelectorAll('.batches-list').forEach(div => {
                div.style.display = 'none';
                div.innerHTML = '';
            });
            document.getElementById('coaches-list').innerHTML =
                '<p class="text-muted">Please select a batch to see available coaches.</p>';

            // Show sports list for selected ground
            const sportsDiv = document.querySelector(
                `.sports-list[data-ground-sports="${ground}"]`);
            groupedSports[ground].forEach(sport => {
                const btn = document.createElement('button');
                btn.className = 'btn btn-outline-primary me-2 mb-2 sport-btn';
                btn.textContent = sport.sport_name;
                btn.dataset.sportId = sport.id;
                btn.dataset.ground =
                    ground; // pass ground to help batch filtering later
                sportsDiv.appendChild(btn);
            });
            sportsDiv.style.display = 'block';

            // Highlight selected ground
            groundButtons.forEach(btn => btn.classList.remove('active'));
            groundBtn.classList.add('active');
        });
    });

    document.addEventListener('click', e => {
        // Sport button clicked
        if (e.target.classList.contains('sport-btn')) {
            const sportId = e.target.dataset.sportId;
            const ground = e.target.dataset.ground;

            // Clear previous batches & coaches
            document.querySelectorAll('.batches-list').forEach(div => {
                div.style.display = 'none';
                div.innerHTML = '';
            });
            document.getElementById('coaches-list').innerHTML =
                '<p class="text-muted">Please select a batch to see available coaches.</p>';

            // Show batches only for selected sport AND ground
            // (batches linked to sport, ground is indirect but we can filter batches for sport_id)
            const batchesDiv = document.querySelector(`.batches-list[data-ground-batches="${ground}"]`);

            // Filter batches for this sport
            const filteredBatches = allBatches.filter(b => String(b.sport_id) === sportId);

            if (filteredBatches.length) {
                filteredBatches.forEach(batch => {
                    const btn = document.createElement('button');
                    btn.className = 'btn btn-outline-success me-2 mb-2 batch-btn';
                    btn.textContent = `${batch.name} | ${batch.age_group} | ${batch.days}`;
                    btn.dataset.batchId = batch.id;
                    btn.dataset.sportId = sportId;
                    batchesDiv.appendChild(btn);
                });
                batchesDiv.style.display = 'block';
            } else {
                batchesDiv.innerHTML = '<p class="text-muted">No batches found for this sport.</p>';
                batchesDiv.style.display = 'block';
            }

            // Highlight selected sport
            document.querySelectorAll('.sport-btn').forEach(btn => btn.classList.remove('active'));
            e.target.classList.add('active');
        }

        // Batch button clicked
        if (e.target.classList.contains('batch-btn')) {
            const batchId = e.target.dataset.batchId;
            const coachesList = document.getElementById('coaches-list');

            coachesList.innerHTML = '';

            // Find the selected batch
            const selectedBatch = allBatches.find(b => String(b.id) === batchId);

            if (!selectedBatch) {
                coachesList.innerHTML = '<p class="text-muted">Batch not found.</p>';
                return;
            }

            // Find coaches assigned to this batch (usually batch.coach_id)
            const filteredCoaches = allCoaches.filter(c => String(c.id) === String(selectedBatch
                .coach_id));

            if (filteredCoaches.length) {
                filteredCoaches.forEach(coach => {
                    const div = document.createElement('div');
                    div.className = 'col-12 col-sm-6 col-md-4 mb-4';
                    div.innerHTML = `
                        <div class="card shadow-lg border-0 h-100" style="border-radius: 15px; background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
                            <div class="card-body p-4 d-flex flex-column" style="color: #322d77;">
                                <h5 class="fw-bold mb-3">${coach.name}</h5>
                                <p class="mb-2 text-dark">Price: ₹${coach.price}</p>
                                <p class="mb-2 text-dark">Availability: ${coach.availability}</p>
                                <button class="btn mt-auto" style="background-color: #322d77; color: white; border-radius: 8px;">
                                    Book Now
                                </button>
                            </div>
                        </div>`;
                    coachesList.appendChild(div);
                });
            } else {
                coachesList.innerHTML =
                    '<p class="text-muted text-center py-5">No coaches found for this batch.</p>';
            }

            // Highlight selected batch
            document.querySelectorAll('.batch-btn').forEach(btn => btn.classList.remove('active'));
            e.target.classList.add('active');
        }
    });
});
</script>

<?= $this->endSection() ?>