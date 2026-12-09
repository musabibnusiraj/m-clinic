<?php
$requireOperator = true; // Only operators can open this page

require_once('./layouts/header.php');
require_once BASE_PATH . '/models/Doctor.php';

$doctors = (new Doctor())->getAll(); ?>

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <?php foreach ($doctors as $doctor): ?>
            <div class="col-md-6 col-lg-3 p-4 ">
                <div class="card h-100">
                    <?php if (!empty($doctor['photo'])) : ?>
                        <img src="<?= asset('assets/uploads/' . $doctor['photo']) ?>" alt="user-avatar" class="d-block rounded-circle mx-auto mt-3" width="150" style="object-fit: cover;" id="uploadedAvatar">
                    <?php else : ?>
                        <img src="<?= asset('assets/img/avatars/1.png') ?>" alt="user-avatar" class="d-block rounded-circle mx-auto mt-3" width="150" style="object-fit: cover;" id="uploadedAvatar">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title"><?= $doctor['name'] ?? 'N/A'; ?></h5>
                        <p class="card-text">
                            <?= $doctor['specialization'] ?? 'N/A'; ?>
                        </p>
                        <div class="col-md-12">
                            <input class="form-control" type="week" name="week" id="week_date_<?= e($doctor['id']) ?>" required>
                        </div>
                        <div class="col-md-12 mt-2 text-right">
                            <a href="javascript:void(0)" class="btn btn-primary bookNowBtn" data-doctor-id="<?= e($doctor['id']) ?>">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<!-- / Content -->

<?php require_once('./layouts/footer.php'); ?>
<script src="<?= asset('assets/forms-js/channeling.js') ?>"></script>