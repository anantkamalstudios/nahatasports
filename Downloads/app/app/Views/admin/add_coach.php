<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>


<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Add New Coach</h3>
            <a href="<?= base_url('admin_coach') ?>" class="btn btn-outline-dark">Back</a>
        </div>
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card-body">
            <form action="<?= base_url('save_coach') ?>" method="post" enctype="multipart/form-data">
                 <?= csrf_field() ?>
                <div class="row">
                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" >
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 9876543210" >
                    </div>
                </div>

                <div class="row">
                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. john@example.com" >
                    </div>

                    <!-- Sport -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Select Sport</label>
                        <select name="sport_id" class="form-select" >
                            <option value="">-- Select Sport --</option>
                            <?php foreach ($sports as $sport) : ?>
                                <option value="<?= esc($sport['id']) ?>">
                                    <?= esc($sport['sport_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Coach Price</label>
                        <input type="number" name="price" class="form-control" placeholder="e.g. 500" >
                    </div>

                    <!-- Ground -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Select Ground</label>
                        <select name="ground" class="form-select" >
                            <option value="">-- Select Ground --</option>
                            <option value="Sinhgad Rd">Sinhgad Rd</option>
                            <option value="Gangadham Chowk">Gangadham Chowk</option>
                            <!-- Add more as needed -->
                        </select>
                    </div>
                </div>

                <!-- Availability -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Availability</label><br>
                    <?php
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($days as $day) : ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="availability[]" value="<?= $day ?>">
                            <label class="form-check-label"><?= $day ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Certification Text -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Certification (Text)</label>
                    <input type="text" name="certification_text" class="form-control summernote" placeholder="e.g. Certified Level 1 Coach">
                </div>

                <!-- Certification File -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Certification (Upload)</label>
                    <input type="file" name="certification_file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                </div>

                <!-- Awards -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Awards</label>
                    <textarea name="awards" class="form-control summernote" placeholder="List any awards here"></textarea>
                </div>

                <!-- Coach Bio (NEW Summernote Section) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Bio</label>
                    <textarea name="coachbio" class="form-control summernote" placeholder="Write detailed bio here"></textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" >
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Summernote JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery must load before Summernote -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 150,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });
</script>

<?= $this->endSection() ?>
