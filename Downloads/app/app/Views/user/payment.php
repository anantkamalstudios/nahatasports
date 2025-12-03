<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="text-center mb-4" style="color: #302D77;">Confirm Payment</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow rounded-4 p-4 text-center">
                <h4 class="fw-bold mb-3"><?= esc($booking['name']) ?></h4>
                <p><strong>Email:</strong> <?= esc($booking['email']) ?></p>
                <p><strong>Number of Passes:</strong> <?= esc($booking['members_count']) ?></p>
                <p><strong>Total Amount:</strong> ₹ <?= esc($booking['total_amount']) ?></p>
                <button id="rzp-button" class="btn btn-success rounded-pill px-4 mt-3">
                    Pay Now
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const csrfName = <?= json_encode(csrf_token()) ?>;
    const csrfHash = <?= json_encode(csrf_hash()) ?>;

    const options = {
        "key": "rzp_live_R7b5MMCgg9AlWn",  // Use your actual Razorpay key here
        "amount": <?= (int)$booking['total_amount'] * 100 ?>,
        "currency": "INR",
        "name": "Event Booking",
        "description": "Payment for <?= esc($booking['members_count']) ?> member(s)",
        "handler": function (response) {
            if (!response.razorpay_payment_id) {
                alert('Payment failed or invalid payment ID.');
                return;
            }

            // Send payment ID + CSRF token to backend for verification & booking creation
            fetch("<?= base_url('tournaments/verify-payment') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    [csrfName]: csrfHash
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message || 'Payment verification failed.');
                }
            })
            .catch(err => {
                alert('An error occurred during payment verification.');
                console.error(err);
            });
        },
        "prefill": {
            "name": "<?= esc($booking['name']) ?>",
            "email": "<?= esc($booking['email']) ?>"
        },
        "theme": { "color": "#302D77" }
    };

    document.getElementById('rzp-button').onclick = function(e){
        const rzp = new Razorpay(options);
        rzp.open();
        e.preventDefault();
    }
</script>

<?= $this->endSection() ?>
