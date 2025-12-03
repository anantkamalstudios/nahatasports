<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Edit Events</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_tournament/' . $tournament['id']) ?>" method="post"
                  enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <?php if (!empty($tournament['image'])): ?>
                        <div class="mb-2">
                            <img src="<?= base_url(esc($tournament['image'])) ?>" 
                                 alt="<?= esc($tournament['title']) ?>" width="120">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <small class="text-muted">Leave blank to keep current image.</small>
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                           value="<?= esc($tournament['title']) ?>" required>
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label for="content" class="form-label">Pass Description <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" class="form-control summernote"><?= esc($tournament['content']) ?></textarea>
                </div>

                <!-- Allowed Members -->
                <!--<div class="mb-3">-->
                <!--    <label for="allowed_members" class="form-label">Allowed Members</label>-->
                <!--    <input type="number" name="allowed_members" id="allowed_members" -->
                <!--           class="form-control" -->
                <!--           value="<= old('allowed_members', $tournament['allowed_members']) ?>" required>-->
                <!--</div>-->

                <!-- Slots -->
                <div class="mb-3">
                    <label class="form-label">Events Slots & Time</label>
                    <table class="table table-bordered" id="slotsTable">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Price</th>
                                <th>Pass Type</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>
                                    <button type="button" class="btn btn-sm btn-primary" id="addSlot">+</button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($slots)): ?>
                                <?php foreach ($slots as $i => $slot): ?>
                                    <tr>
                                        <td>
                                            <input type="text" name="slots[<?= $i ?>][name]" class="form-control"
                                                   value="<?= esc($slot['slot_name']) ?>" required>
                                        </td>
                                        <td>
                                            <input type="date" name="slots[<?= $i ?>][pass_date]" class="form-control"
                                                   value="<?= esc($slot['pass_date']) ?>" required>
                                        </td>
                                        <td>
                                            <input type="number" name="slots[<?= $i ?>][pass_price]" class="form-control"
                                                   value="<?= esc($slot['pass_price']) ?>" required>
                                        </td>
                                        <td>
                                            <input type="text" name="slots[<?= $i ?>][pass_type]" class="form-control"
                                                   value="<?= esc($slot['pass_type']) ?>" required>
                                        </td>
                                        <td>
                                            <input type="time" name="slots[<?= $i ?>][start_time]" class="form-control"
                                                   value="<?= esc($slot['start_time']) ?>" required>
                                        </td>
                                        <td>
                                            <input type="time" name="slots[<?= $i ?>][end_time]" class="form-control"
                                                   value="<?= esc($slot['end_time']) ?>" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger removeSlot">X</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- fallback if no slots exist -->
                                <tr>
                                    <td><input type="text" name="slots[0][name]" class="form-control" required></td>
                                    <td><input type="date" name="slots[0][pass_date]" class="form-control" required></td>
                                    <td><input type="number" name="slots[0][pass_price]" class="form-control" required></td>
                                    <td><input type="text" name="slots[0][pass_type]" class="form-control" required></td>
                                    <td><input type="time" name="slots[0][start_time]" class="form-control" required></td>
                                    <td><input type="time" name="slots[0][end_time]" class="form-control" required></td>
                                    <td><button type="button" class="btn btn-sm btn-danger removeSlot">X</button></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('tournament') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</section>

<!-- Summernote & Slots Scripts -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['codeview', 'help']]
        ]
    });

    let slotIndex = <?= !empty($slots) ? count($slots) : 1 ?>;
    $('#addSlot').click(function() {
        $('#slotsTable tbody').append(`
            <tr>
                <td><input type="text" name="slots[${slotIndex}][name]" class="form-control" required></td>
                <td><input type="date" name="slots[${slotIndex}][pass_date]" class="form-control" required></td>
                <td><input type="number" name="slots[${slotIndex}][pass_price]" class="form-control" required></td>
                <td><input type="text" name="slots[${slotIndex}][pass_type]" class="form-control" required></td>
                <td><input type="time" name="slots[${slotIndex}][start_time]" class="form-control" required></td>
                <td><input type="time" name="slots[${slotIndex}][end_time]" class="form-control" required></td>
                <td><button type="button" class="btn btn-sm btn-danger removeSlot">X</button></td>
            </tr>
        `);
        slotIndex++;
    });

    $(document).on('click', '.removeSlot', function() {
        $(this).closest('tr').remove();
    });
});
</script>

<?= $this->endSection() ?>
