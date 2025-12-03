<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="aboutus-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Contact Us</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($contacts)) : ?>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Sr No</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Inquery Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $count => $contact) : ?>
                    <tr>
                        <td><?= $count + 1 ?></td>
                        <td><?= esc($contact['name']) ?></td>
                        <td><?= esc($contact['email']) ?></td>
                        <td><?= esc($contact['subject']) ?></td>
                        <td><?= esc($contact['message']) ?></td>
                        <td><?= esc($contact['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else : ?>
            <p>No contact submissions found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>