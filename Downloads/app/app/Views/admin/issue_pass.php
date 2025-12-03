<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h2 class="mb-4">Issue Event Pass</h2>

    <!-- Create Pass Form -->
    <form method="post" action="<?= base_url('issue_pass/create') ?>" class="mb-4">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-3">
                <label>Event</label>
                <select name="tournament_id" id="tournament" class="form-control" required>
                    <option value="">Select Event</option>
                    <?php foreach ($tournaments as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= $t['title'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Slot</label>
                <select name="slot_id" id="slot" class="form-control" required>
                    <option value="">Select Slot</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Name</label>
                <input type="text" name="name" class="form-control" >
            </div>
            <div class="col-md-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control" >
            </div>
            <div class="col-md-2">
                <label>Number of Passes</label>
                <input type="number" name="members_count" class="form-control" min="1" value="1" required>
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-id-card"></i> Issue Pass
                </button>
            </div>
        </div>
    </form>

    <!-- Issued Passes Table -->
    <table class="table table-bordered">
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>Event</th>
            <th>Slot</th>
            <th>Name</th>
            <th>Email</th>
            <th>Number of Passes</th>
            <th>QR</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $i = 1;
    foreach ($bookings as $b): 
        $slotModel          = new \App\Models\TournamentSlotModel();
        $slot = $slotModel->find($b['slot_id']);
        $qr_text = "Event: {$b['event_name']}\n"
                 . "Slot: {$b['slot_name']}\n"
                 . "Name: {$b['name']}\n"
                 . "Email: {$b['email']}\n"
                 . "Number of Passes: {$b['members_count']}\n"
                 . "Pass Type: {$slot['pass_type']}\n"
                 . "Valid Till: {$slot['start_time']} - {$slot['end_time']}";
    ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $b['event_name'] ?></td>
            <td><?= $b['slot_name'] ?></td>
            <td><?= $b['name'] ?></td>
            <td><?= $b['email'] ?></td>
            <td><?= $b['members_count'] ?></td>
            <td><img src="<?= $b['qr_code'] ?>" width="80" alt="QR Code"></td>
            <td>
                <button 
                    class="btn btn-success btn-sm share-btn"
                    data-qrtext="<?= htmlspecialchars($qr_text) ?>"
                    data-qr="<?= $b['qr_code'] ?>">
                    <i class="fas fa-share-alt"></i> Share
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

</table>

</div>

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <h5 class="mb-3">Share Event Pass</h5>
      <div id="sharePreview" class="mb-3 text-center"></div>
      <div class="d-flex gap-2 flex-wrap">
        <a id="whatsappShare" target="_blank" class="btn btn-success btn-sm">
            <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
        <a id="telegramShare" target="_blank" class="btn btn-primary btn-sm">
            <i class="fab fa-telegram"></i> Telegram
        </a>
        <a id="facebookShare" target="_blank" class="btn btn-info btn-sm">
            <i class="fab fa-facebook"></i> Facebook
        </a>
        <a id="emailShare" target="_blank" class="btn btn-dark btn-sm">
            <i class="fas fa-envelope"></i> Email
        </a>
      </div>
    </div>
  </div>
</div>

<script>
// document.addEventListener("DOMContentLoaded", function () {
//     // Load slots dynamically
//     document.getElementById('tournament').addEventListener('change', function() {
//         let tid = this.value;
//         let slotSelect = document.getElementById('slot');
//         slotSelect.innerHTML = '<option>Loading...</option>';
//         fetch("<?= base_url('issue_pass/slots/') ?>" + tid)
//             .then(res => res.json())
//             .then(data => {
//                 slotSelect.innerHTML = '<option value="">Select Slot</option>';
//                 data.forEach(slot => {
//                     slotSelect.innerHTML += `<option value="${slot.id}">${slot.slot_name} (${slot.pass_type} ${slot.start_time} - ${slot.end_time})</option>`;
//                 });
//             });
//     });
//     // Handle Share button
//     document.querySelectorAll('.share-btn').forEach(btn => {
//         btn.addEventListener('click', function() {
//             let event   = this.getAttribute('data-event');
//             let slot    = this.getAttribute('data-slot');
//             let name    = this.getAttribute('data-name');
//             let email   = this.getAttribute('data-email');
//             let members = this.getAttribute('data-members');
//             let qr      = this.getAttribute('data-qr');

//             let message = `Event Pass\n\nEvent: ${event}\nSlot: ${slot}\nName: ${name}\nEmail: ${email}\nNumber of Passes: ${members}`;

//             // Show preview with QR image
//             document.getElementById('sharePreview').innerHTML = `
//                 <p>${message.replace(/\n/g, '<br>')}</p>
//                 <img src="${qr}" alt="QR Code" class="img-fluid mt-2" style="max-width:150px;">
//             `;

//             // Update share links (send image URL instead of plain text QR)
//             document.getElementById('whatsappShare').href = "https://wa.me/?text=" + encodeURIComponent(message + "\n\nQR Pass: " + qr);
//             document.getElementById('telegramShare').href = "https://t.me/share/url?url=" + encodeURIComponent(qr) + "&text=" + encodeURIComponent(message);
//             document.getElementById('facebookShare').href = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(qr);
//             document.getElementById('emailShare').href = "mailto:?subject=Event Pass&body=" + encodeURIComponent(message + "\n\nQR: " + qr);

//             // Open modal
//             let modal = new bootstrap.Modal(document.getElementById('shareModal'));
//             modal.show();
//         });
//     });
// });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Dynamic slot loading
    document.getElementById('tournament').addEventListener('change', function() {
        let tid = this.value;
        let slotSelect = document.getElementById('slot');
        slotSelect.innerHTML = '<option>Loading...</option>';
        fetch("<?= base_url('issue_pass/slots/') ?>" + tid)
            .then(res => res.json())
            .then(data => {
                slotSelect.innerHTML = '<option value="">Select Slot</option>';
                data.forEach(slot => {
                    slotSelect.innerHTML += `<option value="${slot.id}">${slot.slot_name} (${slot.pass_type} ${slot.start_time} - ${slot.end_time})</option>`;
                });
            });
    });

    // Share modal logic
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            let qrText = this.getAttribute('data-qrtext');
            let qrImg  = this.getAttribute('data-qr');
            let message = ` *Event Pass*\n\n${qrText}`;

            // Update preview in modal
            document.getElementById('sharePreview').innerHTML = `
                <p style="white-space: pre-line;">${message.replace(/\n/g, '<br>')}</p>
                <img src="${qrImg}" alt="QR Code" class="img-fluid mt-2" style="max-width:150px;">
            `;

            // Share URLs
            document.getElementById('whatsappShare').href = "https://wa.me/?text=" + encodeURIComponent(message + "\n\nQR: " + qrImg);
            document.getElementById('telegramShare').href = "https://t.me/share/url?url=" + encodeURIComponent(qrImg) + "&text=" + encodeURIComponent(message);
            document.getElementById('facebookShare').href = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(qrImg);
            document.getElementById('emailShare').href = "mailto:?subject=Your Event Pass&body=" + encodeURIComponent(message + "\n\nQR: " + qrImg);

            new bootstrap.Modal(document.getElementById('shareModal')).show();
        });
    });
});
</script>


<?= $this->endSection() ?>
