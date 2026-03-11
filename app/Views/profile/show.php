<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>My Profile<?= $this->endSection() ?>

<?= $this->section('page_header') ?>
My Profile
<?= $this->endSection() ?>

<?= $this->section('page_actions') ?>
<a href="<?= base_url('profile/edit') ?>" class="btn btn-primary btn-sm">
    <i class="bi bi-pencil-square me-1"></i>
    Edit Profile
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-4">
        <!-- Profile Image Card -->
        <div class="section-card">
            <div class="text-center mb-4">
                <?php if (! empty($user['profile_image'])): ?>
                    <img 
                        src="<?= base_url('uploads/profiles/' . esc($user['profile_image'])) ?>" 
                        alt="Profile photo" 
                        class="rounded-circle" 
                        style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #e9ecef;"
                    >
                <?php else: ?>
                    <div 
                        class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto" 
                        style="width: 150px; height: 150px; border: 3px solid #e9ecef;"
                    >
                        <i class="bi bi-person-fill" style="font-size: 3rem; color: #6c757d;"></i>
                    </div>
                <?php endif; ?>
            </div>
            <h3 class="h5 mb-1"><?= esc($user['name']) ?></h3>
            <p class="text-muted small mb-3"><?= esc($user['email']) ?></p>
            <hr>
            <p class="small text-muted mb-0">
                <i class="bi bi-calendar-event me-2"></i>
                Joined on <?= date('M j, Y', strtotime((string) $user['created_at'])) ?>
            </p>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Personal Information -->
        <div class="section-card mb-4">
            <h5 class="mb-4">
                <i class="bi bi-person-badge me-2"></i>
                Personal Information
            </h5>
            <dl class="row">
                <dt class="col-sm-4 mb-3"><strong>Full Name</strong></dt>
                <dd class="col-sm-8 mb-3"><?= esc($user['name']) ?></dd>

                <dt class="col-sm-4 mb-3"><strong>Email Address</strong></dt>
                <dd class="col-sm-8 mb-3"><?= esc($user['email']) ?></dd>

                <dt class="col-sm-4 mb-3"><strong>Student ID</strong></dt>
                <dd class="col-sm-8 mb-3">
                    <?php if (! empty($user['student_id'])): ?>
                        <?= esc($user['student_id']) ?>
                    <?php else: ?>
                        <span class="text-muted fw-normal">Not provided</span>
                    <?php endif; ?>
                </dd>

                <dt class="col-sm-4 mb-3"><strong>Phone Number</strong></dt>
                <dd class="col-sm-8 mb-3">
                    <?php if (! empty($user['phone'])): ?>
                        <?= esc($user['phone']) ?>
                    <?php else: ?>
                        <span class="text-muted fw-normal">Not provided</span>
                    <?php endif; ?>
                </dd>
            </dl>
        </div>

        <!-- Academic Information -->
        <div class="section-card mb-4">
            <h5 class="mb-4">
                <i class="bi bi-mortarboard me-2"></i>
                Academic Information
            </h5>
            <dl class="row">
                <dt class="col-sm-4 mb-3"><strong>Course</strong></dt>
                <dd class="col-sm-8 mb-3">
                    <?php if (! empty($user['course'])): ?>
                        <?= esc($user['course']) ?>
                    <?php else: ?>
                        <span class="text-muted fw-normal">Not provided</span>
                    <?php endif; ?>
                </dd>

                <dt class="col-sm-4 mb-3"><strong>Year Level</strong></dt>
                <dd class="col-sm-8 mb-3">
                    <?php if (! empty($user['year_level'])): ?>
                        Year <?= esc((string) $user['year_level']) ?>
                    <?php else: ?>
                        <span class="text-muted fw-normal">Not provided</span>
                    <?php endif; ?>
                </dd>

                <dt class="col-sm-4 mb-3"><strong>Section</strong></dt>
                <dd class="col-sm-8 mb-3">
                    <?php if (! empty($user['section'])): ?>
                        <?= esc($user['section']) ?>
                    <?php else: ?>
                        <span class="text-muted fw-normal">Not provided</span>
                    <?php endif; ?>
                </dd>
            </dl>
        </div>

        <!-- Address Information -->
        <div class="section-card">
            <h5 class="mb-4">
                <i class="bi bi-geo-alt me-2"></i>
                Address
            </h5>
            <?php if (! empty($user['address'])): ?>
                <p class="mb-0"><?= nl2br(esc($user['address'])) ?></p>
            <?php else: ?>
                <p class="mb-0 text-muted fw-normal">Not provided</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
