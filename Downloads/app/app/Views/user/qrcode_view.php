<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center fw-bold" style="color: #302D77;">Make Payment</h1>
        <!-- old -->

        <section class="py-5" style="font-family: 'Poppins', sans-serif;">
            <div class="container d-flex flex-column align-items-center justify-content-center text-center gap-3">
                <img src="<?= base_url() ?>assets/images/images.png" alt="QR Code" class="img-fluid"
                    style="max-width: 200px;">

                <p class="upi-id mb-1">UPI ID: rnahata79@okhdfcbank</p>
                <p class="instruction mb-1">Scan this code to pay me</p>
                <p class="bold-note mb-1 fw-bold">Please scan the QR code and make the payment of
                    Rs.<?= esc($booking_data['total_amount']) ?></p>
                <p class="balance-info mb-4">Your remaining balance amount: Rs.
                    -<?= esc($booking_data['total_amount']) ?></p>

                <h3>Enter Your Transaction ID:</h3>
                <form method="post" action="<?= base_url('book_res') ?>">
                    <?= csrf_field() ?>
                    <input type="text" class="form-control mb-3" name="transaction_id"
                        placeholder="Enter Transaction ID" required>
                    <button type="submit" class="btnsports">Submit</button>

                    <!-- Hidden fields to pass court, slots, amount -->
                    <input type="hidden" name="selected_date" value="<?= esc($booking_data['selected_date']) ?>">
                    <input type="hidden" name="selected_court" value="<?= esc($booking_data['selected_court']) ?>">
                    <?php if (!empty($booking_data['selected_slots']) && is_array($booking_data['selected_slots'])): ?>
                        <?php foreach ($booking_data['selected_slots'] as $slot): ?>
                            <input type="hidden" name="selected_slots[]" value="<?= esc($slot) ?>">
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <input type="hidden" name="total_amount" value="<?= esc($booking_data['total_amount']) ?>">

                </form>

            </div>
        </section>

    </div>

</section>
<?= $this->endSection() ?>