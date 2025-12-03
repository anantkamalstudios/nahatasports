<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5 bg-light">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77; ">Contact Us</h1>
        <div class="row g-4 align-items-start">
            <!-- Image Section -->
            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                <div class="position-relative overflow-hidden rounded-3 shadow-lg" style="min-height: 300px;">
                    <img src="public/uploads/sports-tools.jpg" class="img-fluid w-100 h-100 object-fit-cover"
                        style="transition: transform 0.5s ease;">
                    <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                        style="background: rgba(48, 45, 119, 0.4); transition: opacity 0.3s ease;">
                        <h3 class="text-white fw-bold" style="opacity: 0; transition: opacity 0.3s ease;">Get in Touch
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow p-4 rounded-3 bg-white">
                    <form action="<?= base_url('save_contact') ?>" method="POST" id="contactForm">
                        <?= csrf_field() ?>
                        <div class="mb-3 row">
                            <label for="name" class="col-sm-3 col-form-label fw-semibold text-start"
                                style="color: #302D77;">Full Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter your name" required style="border-color: #302D77;">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="email" class="col-sm-3 col-form-label fw-semibold text-start"
                                style="color: #302D77;">Email Address</label>
                            <div class="col-sm-9">
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" required style="border-color: #302D77;">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="subject" class="col-sm-3 col-form-label fw-semibold text-start"
                                style="color: #302D77;">Subject</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="subject" name="subject"
                                    placeholder="Subject of your message" required style="border-color: #302D77;">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="message" class="col-sm-3 col-form-label fw-semibold text-start"
                                style="color: #302D77;">Message</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" id="message" name="message" rows="5"
                                    placeholder="Write your message here" required
                                    style="border-color: #302D77;"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 fw-bold text-white"
                            style="background-color: #302D77; transition: background-color 0.3s ease, transform 0.2s ease;"
                            onmouseover="this.style.backgroundColor='#4b458b'; this.style.transform='scale(1.05)'"
                            onmouseout="this.style.backgroundColor='#302D77'; this.style.transform='scale(1)'">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom CSS for animations and hover effects -->
<style>
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.position-relative:hover img {
    transform: scale(1.1);
}

.position-relative:hover .overlay {
    background: rgba(48, 45, 119, 0.6);
}

.position-relative:hover .overlay h3 {
    opacity: 1;
}

.form-control:focus {
    border-color: #4b458b !important;
    box-shadow: 0 0 0 0.25rem rgba(48, 45, 119, 0.25) !important;
}

@media (max-width: 576px) {
    .position-relative {
        min-height: 300px;
    }
}
</style>

<?= $this->endSection() ?>