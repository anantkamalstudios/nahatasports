<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold" style="color:#302D77;">Create QR</h2>

    <!-- Create QR Form -->
    <form action="<?= base_url('qr/generate') ?>" method="post">
         <?= csrf_field() ?> 
        <div class="mb-3">
            <label class="form-label">Details</label>
            <textarea name="details" class="form-control" rows="3" placeholder="Enter details"></textarea>
        </div>

        <div id="links-wrapper">
            <div class="row mb-2">
                <div class="col-md-5">
                    <input type="text" name="links[0][detail]" class="form-control" placeholder="Detail">
                </div>
                <div class="col-md-5">
                    <input type="url" name="links[0][url]" class="form-control" placeholder="URL">
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addLink()">+ Add More</button>
        <br>
        <button type="submit" class="btn btn-primary">Generate QR</button>
    </form>

    <!-- QR List -->
    <hr class="my-5">
    <h3 class="text-center mb-4 fw-bold" style="color:#302D77;">QR List</h3>

    <?php if(empty($qrs)): ?>
        <div class="alert alert-info text-center">No QR codes generated yet.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>QR</th>
                        <th>Details</th>
                        <th>Links</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($qrs as $index => $qr): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <?php if(!empty($qr['qr_url'])): ?>
                                    <img src="<?= esc($qr['qr_url']) ?>" alt="QR" width="100">
                                <?php endif; ?>
                            </td>
                            <td><?= esc($qr['details']) ?></td>
                            <td>
                                <?php
                                    $links = json_decode($qr['links'], true) ?? [];
                                    foreach($links as $link) {
                                        echo "<div><a href='".esc($link['url'])."' target='_blank'>".esc($link['detail'])."</a></div>";
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="<?= base_url('qr/view/'.$qr['id']) ?>" class="btn btn-sm btn-success mb-1">View</a>
                                <a href="<?= base_url('qr/edit/'.$qr['id']) ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
let linkCount = 1;
function addLink() {
    const wrapper = document.getElementById('links-wrapper');
    const html = `
        <div class="row mb-2">
            <div class="col-md-5">
                <input type="text" name="links[${linkCount}][detail]" class="form-control" placeholder="Detail">
            </div>
            <div class="col-md-5">
                <input type="url" name="links[${linkCount}][url]" class="form-control" placeholder="URL">
            </div>
        </div>
    `;
    wrapper.insertAdjacentHTML('beforeend', html);
    linkCount++;
}
</script>

<?= $this->endSection() ?>
