<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Profile<?= $this->endSection() ?>

<?= $this->section('page_header') ?>
Edit Profile
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="section-card">
            <form method="POST" action="<?= base_url('profile/update') ?>" enctype="multipart/form-data" id="profileForm">
                <?= csrf_field() ?>

                <!-- Profile Image Upload Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <h5 class="mb-3">
                        <i class="bi bi-image me-2"></i>
                        Profile Photo
                    </h5>

                    <div class="row g-4">
                        <div class="col-sm-4">
                            <div id="imagePreviewContainer" class="text-center">
                                <?php if (! empty($user['profile_image'])): ?>
                                    <img
                                        id="preview"
                                        src="<?= base_url('uploads/profiles/' . esc($user['profile_image'])) ?>"
                                        alt="Profile preview"
                                        class="rounded-circle"
                                        style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #e9ecef;"
                                    >
                                <?php else: ?>
                                    <div
                                        id="preview"
                                        class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 120px; height: 120px; border: 3px solid #e9ecef;"
                                    >
                                        <i class="bi bi-person-fill" style="font-size: 2rem; color: #6c757d;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-sm-8">
                            <div class="mb-3">
                                <label for="profile_image" class="form-label">Choose Image</label>
                                <input
                                    type="file"
                                    class="form-control <?= isset($errors['profile_image']) ? 'is-invalid' : '' ?>"
                                    id="profile_image"
                                    name="profile_image"
                                    accept="image/*"
                                    onchange="previewImage(event)"
                                >
                                <?php if (isset($errors['profile_image'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <?= esc($errors['profile_image']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="small text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Accepted formats: JPEG, PNG, WebP. Maximum size: 2 MB.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Personal Information Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <h5 class="mb-3">
                        <i class="bi bi-person-badge me-2"></i>
                        Personal Information
                    </h5>

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            id="name"
                            name="name"
                            value="<?= old('name', esc($user['name'])) ?>"
                            required
                        >
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['name']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input
                            type="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            id="email"
                            name="email"
                            value="<?= old('email', esc($user['email'])) ?>"
                            required
                        >
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['email']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['student_id']) ? 'is-invalid' : '' ?>"
                            id="student_id"
                            name="student_id"
                            placeholder="e.g. 2021-00123"
                            value="<?= old('student_id', esc($user['student_id'] ?? '')) ?>"
                        >
                        <?php if (isset($errors['student_id'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['student_id']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input
                            type="tel"
                            class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                            id="phone"
                            name="phone"
                            placeholder="e.g. 09XX-XXX-XXXX"
                            value="<?= old('phone', esc($user['phone'] ?? '')) ?>"
                        >
                        <?php if (isset($errors['phone'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['phone']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Academic Information Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <h5 class="mb-3">
                        <i class="bi bi-mortarboard me-2"></i>
                        Academic Information
                    </h5>

                    <div class="mb-3">
                        <label for="course" class="form-label">Course</label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['course']) ? 'is-invalid' : '' ?>"
                            id="course"
                            name="course"
                            placeholder="e.g. BSIT, BSCS"
                            value="<?= old('course', esc($user['course'] ?? '')) ?>"
                        >
                        <?php if (isset($errors['course'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['course']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="year_level" class="form-label">Year Level</label>
                            <select class="form-select <?= isset($errors['year_level']) ? 'is-invalid' : '' ?>" id="year_level" name="year_level">
                                <option value="">Select year level</option>
                                <option value="1" <?= (old('year_level', $user['year_level'] ?? '') == '1') ? 'selected' : '' ?>>1st Year</option>
                                <option value="2" <?= (old('year_level', $user['year_level'] ?? '') == '2') ? 'selected' : '' ?>>2nd Year</option>
                                <option value="3" <?= (old('year_level', $user['year_level'] ?? '') == '3') ? 'selected' : '' ?>>3rd Year</option>
                                <option value="4" <?= (old('year_level', $user['year_level'] ?? '') == '4') ? 'selected' : '' ?>>4th Year</option>
                                <option value="5" <?= (old('year_level', $user['year_level'] ?? '') == '5') ? 'selected' : '' ?>>5th Year</option>
                            </select>
                            <?php if (isset($errors['year_level'])): ?>
                                <div class="invalid-feedback d-block">
                                    <?= esc($errors['year_level']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-sm-6">
                            <label for="section" class="form-label">Section</label>
                            <input
                                type="text"
                                class="form-control <?= isset($errors['section']) ? 'is-invalid' : '' ?>"
                                id="section"
                                name="section"
                                placeholder="e.g. IT3A"
                                value="<?= old('section', esc($user['section'] ?? '')) ?>"
                            >
                            <?php if (isset($errors['section'])): ?>
                                <div class="invalid-feedback d-block">
                                    <?= esc($errors['section']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Address Section -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="bi bi-geo-alt me-2"></i>
                        Address
                    </h5>

                    <div class="mb-3">
                        <label for="address" class="form-label">Home Address</label>
                        <textarea
                            class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                            id="address"
                            name="address"
                            rows="4"
                            placeholder="Enter your complete home address"
                        ><?= old('address', esc($user['address'] ?? '')) ?></textarea>
                        <?php if (isset($errors['address'])): ?>
                            <div class="invalid-feedback d-block">
                                <?= esc($errors['address']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex gap-2 pt-3 border-top">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Changes
                    </button>
                    <a href="<?= base_url('profile') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    /**
     * Display live preview of selected image before form submission
     */
    function previewImage(event) {
        const file = event.target.files[0];
        
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            // Remove placeholder icon if present
            const previewContainer = document.getElementById('imagePreviewContainer');
            previewContainer.innerHTML = '';
            
            // Create and display image element
            const img = document.createElement('img');
            img.id = 'preview';
            img.src = e.target.result;
            img.alt = 'Profile preview';
            img.className = 'rounded-circle';
            img.style.cssText = 'width: 120px; height: 120px; object-fit: cover; border: 3px solid #e9ecef;';
            
            previewContainer.appendChild(img);
        };
        
        reader.readAsDataURL(file);
    }
</script>
<?= $this->endSection() ?>
