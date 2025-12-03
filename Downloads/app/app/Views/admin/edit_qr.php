<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold" style="color:#302D77;">Edit QR</h2>

    <form action="<?= base_url("qr/update/$id") ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Details</label>
            <textarea name="details" class="form-control" rows="3"><?= esc($details) ?></textarea>
        </div>

        <div id="links-wrapper">
            <?php foreach($links as $index => $link): ?>
            <div class="row mb-2">
                <div class="col-md-5">
                    <input type="text" name="links[<?= $index ?>][detail]" class="form-control" placeholder="Detail" value="<?= esc($link['detail'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <input type="url" name="links[<?= $index ?>][url]" class="form-control" placeholder="URL" value="<?= esc($link['url'] ?? '') ?>">
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addLink()">+ Add More</button>
        <br>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>

    <?php if($qr): ?>
    <div class="mt-4 text-center">
        <h5>QR Preview (Unchanged)</h5>
        <img src="<?= esc($qr) ?>" alt="QR Code">
    </div>
    <?php endif; ?>
</div>

<script>
let linkCount = <?= count($links) ?>;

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
