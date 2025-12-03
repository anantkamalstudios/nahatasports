<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<?php
$selected_date    = $selected_date   ?? session('booking_summary.date');
$selected_courts  = $selected_courts ?? session('booking_summary.courts');
$selected_slots   = $selected_slots  ?? session('booking_summary.slots');
$slot_prices      = $slot_prices     ?? session('booking_summary.slot_prices');
$slot_meta        = $slot_meta       ?? session('booking_summary.slot_meta');
$convenience_fees = $convenience_fees ?? 0;

$readable_slots = [];
$total_amount   = 0;

if (is_array($selected_slots)) {
    foreach ($selected_slots as $slot_id) {
        $meta  = $slot_meta[$slot_id] ?? [];
        $price = $slot_prices[$slot_id] ?? 0;

        $total_amount += $price;

        $court    = $meta['court']    ?? '';
        $category = $meta['category'] ?? '';
        $day      = $meta['day']      ?? '';
        $time     = $meta['time']     ?? '';

        $readable_slots[] = "$court | $category | $day | $time → ₹$price";
    }
}
?>

<section class="multi-center-section py-5">
    <div class="container">
        <h1 class="text-center fw-bold mb-5">Booking Summary</h1>
        <div class="row justify-content-center g-4">

            <!-- Summary Card -->
            <div class="col-md-5">
                <div class="p-4 rounded-4 shadow-sm border border-primary bg-light">
                    <h5>Date: <span class="float-end"><?= esc($selected_date) ?></span></h5>
                    <h5>Court: <span class="float-end"><?= esc(implode(', ', $selected_courts)) ?></span></h5>
                    <h5>Selected Slots:</h5>
                    <p><?= implode('<br>', array_map('esc', $readable_slots)) ?></p>
                    <h5>Total Slot Price: <span class="float-end">₹ <?= esc($total_amount) ?></span></h5>
                    <h5>Convenience Fees: <span class="float-end">₹ <?= esc($convenience_fees) ?></span></h5>
                    <hr>
                    <h4>Total Amount: <span class="float-end">₹ <?= esc($total_amount + $convenience_fees) ?></span></h4>
                </div>
            </div>

            <!-- Payment Card -->
            <div class="col-md-5">
                <div class="p-4 rounded-4 shadow-sm border border-success bg-light">
                    <h5 class="fw-bold mb-3 text-success">Payment Options</h5>
                    <input type="number" id="enteredAmount" placeholder="Enter Cash Amount" class="form-control mb-3" min="0" max="<?= $total_amount + $convenience_fees ?>">
                    <button id="proceedToPayBtn" class="btn btn-success w-100">Proceed to Pay</button>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('proceedToPayBtn').addEventListener('click', function () {
    const enteredAmount = parseFloat(document.getElementById('enteredAmount').value) || 0;
    const totalAmount = <?= $total_amount + $convenience_fees ?>;

    if (enteredAmount < 0 || enteredAmount > totalAmount) {
        Swal.fire('Error', 'Enter a valid amount', 'error');
        return;
    }

    const onlineAmount = totalAmount - enteredAmount;

    const postData = {
        cash_amount: enteredAmount,
        amount_paid: onlineAmount,
        selected_date: "<?= $selected_date ?>",
        selected_courts: <?= json_encode($selected_courts) ?>,
        selected_slots: <?= json_encode($selected_slots) ?>,
        booked_by: "<?= session('name') ?? 'Unknown' ?>"
    };

    function sendPayment(paymentId = null) {
    postData.razorpay_payment_id = paymentId;
    fetch("<?= base_url('verify-payment') ?>", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: JSON.stringify(postData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Payment Successful',
                text: 'Your booking has been confirmed!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = data.redirect_url || "/";
            });
        } else {
            Swal.fire('Error', data.message || 'Payment failed', 'error');
        }
    });
}


    if (onlineAmount > 0) {
        const options = {
            // key: "rzp_test_YwYUHvAMatnKBY",
            key: "rzp_live_R7b5MMCgg9AlWn",
            amount: onlineAmount * 100,
            currency: "INR",
            name: "Court Booking",
            description: "Partial Online Payment",
            handler: function(response) {
                sendPayment(response.razorpay_payment_id);
            },
            theme: { color: "#302D77" }
        };
        new Razorpay(options).open();
    } else {
        // Full cash payment
        sendPayment(null);
    }
});
</script>

<?= $this->endSection() ?>
