<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h3 class="mb-4"><i class="fas fa-edit"></i> Edit Notification</h3>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('notification/update/' . $notification['id']) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?= esc($notification['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Body</label>
                <textarea name="body" class="form-control" required><?= esc($notification['body']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Notification Image (optional)</label>
                <input type="file" name="image" accept="image/*" class="form-control">
                <?php if($notification['image']): ?>
                    <img src="<?= esc($notification['image']) ?>" width="120" class="mt-2 img-thumbnail">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Device Token (optional)</label>
                <input type="text" name="token" class="form-control" value="<?= esc($notification['sent_to']) ?>">
            </div>

            <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Update Notification</button>
            <a href="<?= base_url('notification') ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</section>

<?= $this->endSection() ?>
