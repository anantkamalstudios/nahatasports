<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<style>
.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    margin-top: 0rem;
    border-radius: 0%;
} 
</style>

<section class="py-5 bg-light">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Events</h1>

        <div class="row g-4">
            <?php if (!empty($tournaments)): ?>
                <?php foreach ($tournaments as $tournament): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm rounded-4 overflow-hidden border-0">
                            
                            <!-- Tournament Image -->
                            <div class="position-relative">
                                <?php if (!empty($tournament['image'])): ?>
                                    <img src="<?= base_url(esc($tournament['image'])) ?>" 
                                         alt="<?= esc($tournament['title']) ?>"
                                         class="card-img-top">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/no-image.jpg') ?>" 
                                         alt="No Image"
                                         class="card-img-top" 
                                         style="height: 220px; object-fit: cover;">
                                <?php endif; ?>
                            </div>

                            <!-- Tournament Details -->
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold" style="color: #302D77;"><?= esc($tournament['title']) ?></h5>
                                <p class="card-text text-muted mb-2" style="font-size: 0.9rem;">
                                    <?= character_limiter(strip_tags($tournament['content']), 200) ?>
                                    <a href="#" class="text-primary" data-bs-toggle="modal" 
                                       data-bs-target="#detailsModal<?= $tournament['id'] ?>">Read More</a>
                                </p>

                                <button class="btn btn-primary btn-sm rounded-pill px-4" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#bookModal<?= $tournament['id'] ?>">
                                    Book Now
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Details Modal -->
                    <div class="modal fade" id="detailsModal<?= $tournament['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content rounded-4 shadow-lg border-0">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title"><?= esc($tournament['title']) ?> Details</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" style="text-align: justify;">
                                    <h6 class="fw-bold">Description</h6>
                                    <p><?= $tournament['content'] ?></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Modal -->
                    <div class="modal fade" id="bookModal<?= $tournament['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow-lg border-0">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title"><b>Book Event Passes :</b> <?= esc($tournament['title']) ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                    
                                <form id="bookingForm<?= $tournament['id'] ?>" action="<?= base_url('tournaments/book/'.$tournament['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Your Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Email</label>
                                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Select Pass</label>
                                            <select name="slot_id" class="form-select slotSelect" data-tid="<?= $tournament['id'] ?>" required>
                                                <option value="">-- Choose a Date --</option>
                                                <?php foreach ($tournament['slots'] as $slot): ?>
                                                    <option value="<?= esc($slot['id']) ?>"
                                                        data-price="<?= esc($slot['pass_price']) ?>"
                                                        data-start="<?= esc(date('g:i A', strtotime($slot['start_time']))) ?>"
                                                        data-end="<?= esc(date('g:i A', strtotime($slot['end_time']))) ?>">
                                                        <!--<= esc($slot['pass_date']) ?> (<= esc($slot['slot_name']) ?>) (<= esc($slot['pass_type']) ?>)-->
                                                        <?= esc($slot['pass_date']) ?> (<?= esc($slot['pass_type']) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <!-- Slot Info -->
                                        <div id="slotInfo<?= $tournament['id'] ?>" class="border rounded p-2 bg-light d-none">
                                            <p><strong>Price:</strong> ₹ <span class="slotPrice"></span></p>
                                            <p><strong>Time:</strong> <span class="slotStart"></span> - <span class="slotEnd"></span></p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Number of Passes</label>
                                            <input type="number" name="members_count" min="1" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success rounded-pill px-4">Proceed to Payment</button>
                                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-muted">No events available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Listen for slot change
    document.querySelectorAll('.slotSelect').forEach(select => {
        select.addEventListener('change', function () {
            const tid = this.dataset.tid;
            const selected = this.options[this.selectedIndex];

            if (this.value) {
                const price = selected.getAttribute('data-price');
                const start = selected.getAttribute('data-start');
                const end   = selected.getAttribute('data-end');

                const infoBox = document.getElementById('slotInfo' + tid);
                infoBox.classList.remove('d-none');
                infoBox.querySelector('.slotPrice').textContent = price;
                infoBox.querySelector('.slotStart').textContent = start;
                infoBox.querySelector('.slotEnd').textContent   = end;
            } else {
                document.getElementById('slotInfo' + tid).classList.add('d-none');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
