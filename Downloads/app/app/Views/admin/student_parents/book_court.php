<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3><i class="fas fa-calendar-check text-success"></i> Book Court & Share Pass</h3>

    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= base_url('student/book_court/submit') ?>" id="bookingForm">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="court" class="form-label">Select Court</label>
                    <select id="court" name="court" class="form-select" required>
                        <option value="">-- Choose Court --</option>
                        <?php foreach ($courts as $court): ?>
                            <option value="<?= esc($court) ?>"><?= esc($court) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Booking Date</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="time" class="form-label">Booking Time</label>
                    <input type="time" id="time" name="time" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Book Now
                </button>
            </form>
        </div>
    </div>

    <div id="bookingResult" class="mt-3"></div>
</div>

<script>
document.getElementById('bookingForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const formData = new FormData(this);
    const resultDiv = document.getElementById('bookingResult');
    resultDiv.innerHTML = '';

    try {
        const res = await fetch(this.action, { method: 'POST', body: formData });
        const data = await res.json();

        if(data.status){
            // Show booking success + QR
            resultDiv.innerHTML = `
                <div class="alert alert-success text-center">
                    <p>${data.message}</p>
                    <img src="${data.pass.qr_code}" width="150" class="mb-2"><br>
                    <strong>Valid Until:</strong> ${data.pass.valid_until} <br>
                    <button id="shareBtn" class="btn btn-primary mt-2">
                        <i class="fas fa-share-alt"></i> Share Booking
                    </button>
                    <div id="socialShare" class="mt-2 d-none">
                        <a href="https://wa.me/?text=${encodeURIComponent('Court: '+formData.get('court')+'\nDate: '+formData.get('date')+'\nTime: '+formData.get('time')+'\nQR: '+data.pass.qr_code)}" target="_blank" class="btn btn-success m-1">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://t.me/share/url?url=${encodeURIComponent(data.pass.qr_code)}&text=${encodeURIComponent('Court: '+formData.get('court')+'\nDate: '+formData.get('date')+'\nTime: '+formData.get('time'))}" target="_blank" class="btn btn-info m-1">
                            <i class="fab fa-telegram"></i> Telegram
                        </a>
                        <a href="mailto:?subject=${encodeURIComponent('My Court Booking')}&body=${encodeURIComponent('Court: '+formData.get('court')+'\nDate: '+formData.get('date')+'\nTime: '+formData.get('time')+'\nQR: '+data.pass.qr_code)}" class="btn btn-secondary m-1">
                            <i class="fas fa-envelope"></i> Email
                        </a>
                    </div>
                </div>
            `;

            const shareBtn = document.getElementById('shareBtn');
            const socialDiv = document.getElementById('socialShare');

            shareBtn.addEventListener('click', async () => {
                // Toggle social buttons
                socialDiv.classList.toggle('d-none');

                try {
                    // Attempt Web Share API with image
                    const response = await fetch(data.pass.qr_code);
                    const blob = await response.blob();
                    const file = new File([blob], 'court_booking.png', { type: blob.type });

                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            title: 'My Court Booking',
                            text: `Court: ${formData.get('court')}\nDate: ${formData.get('date')}\nTime: ${formData.get('time')}`,
                            files: [file]
                        });
                    }
                } catch(err){
                    console.warn('Native share failed, fallback used.', err);
                    // fallback: copy text + QR URL
                    await navigator.clipboard.writeText(`Court: ${formData.get('court')}\nDate: ${formData.get('date')}\nTime: ${formData.get('time')}\nQR: ${data.pass.qr_code}`);
                    alert('Booking details copied to clipboard!');
                }
            });

        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    } catch(err){
        console.error(err);
        resultDiv.innerHTML = `<div class="alert alert-danger">Something went wrong. Please try again.</div>`;
    }
});
</script>

<?= $this->endSection() ?>
