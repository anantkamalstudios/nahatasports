<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Edit Coach</h3>
            <a href="<?= base_url('admin_coach') ?>" class="btn btn-outline-dark">Back</a>
        </div>
        <div class="card-body">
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
            <form action="<?= base_url('update_coach/' . $coach['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Coach Name</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($coach['name']) ?>" >
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Coach Price</label>
                        <input type="number" name="price" class="form-control" value="<?= esc($coach['price']) ?>" >
                    </div>
                </div>
               <div class="row">
                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($user['phone'] ?? '') ?>" >
                    </div>
                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <!-- Sport -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Select Sport</label>
                        <select name="sport_id" class="form-select" >
                            <option value="">-- Select Sport --</option>
                            <?php foreach ($sports as $sport): ?>
                                <option value="<?= esc($sport['id']) ?>" <?= ($coach['sport_id'] == $sport['id']) ? 'selected' : '' ?>>
                                    <?= esc($sport['sport_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Ground -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Select Ground</label>
                        <select name="ground" class="form-select" >
                            <?php
                                $grounds = ['Sinhgad Rd', 'Gangadham Chowk'];
                                foreach ($grounds as $ground): ?>
                                <option value="<?= esc($ground) ?>" <?= ($coach['ground'] == $ground) ? 'selected' : '' ?>>
                                    <?= esc($ground) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Availability -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Availability</label><br>
                    <?php
                        $availArray = explode(',', $coach['availability']);
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($days as $day): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="availability[]" value="<?= esc($day) ?>" <?= in_array($day, $availArray) ? 'checked' : '' ?>>
                            <label class="form-check-label"><?= esc($day) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Certification Text -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Certification (Text)</label>
                    <textarea name="certification_text" class="form-control summernote"><?= esc($coach['certification_text']) ?></textarea>
                </div>

                <!-- Certification File -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Certification (Upload PDF or Image)</label>
                    <input type="file" name="certification_file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                    <?php if ($coach['certification_file']): ?>
                        <small class="d-block mt-1">Current file: <a href="<?= base_url('uploads/certifications/' . $coach['certification_file']) ?>" target="_blank"><?= esc($coach['certification_file']) ?></a></small>
                    <?php endif; ?>
                </div>

                <!-- Awards -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Awards</label>
                    <textarea name="awards" class="form-control summernote"><?= esc($coach['awards']) ?></textarea>
                </div>

                <!-- Coach Bio (New Section) -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Bio</label>
                    <textarea name="coachbio" class="form-control summernote"><?= esc($coach['coachbio'] ?? '') ?></textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Coach Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($coach['image']): ?>
                        <img src="<?= base_url('public/uploads/coaches/' . $coach['image']) ?>" alt="Coach Image" style="height: 80px; margin-top: 10px;">
                    <?php endif; ?>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Update Coach</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Summernote Styles & Scripts -->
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
