<?php
$requireOperator = true; // Only operators can open this page

require_once('./layouts/header.php');
require_once BASE_PATH . '/models/Doctor.php';

$doctors = (new Doctor())->getAll();

?>

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Hoverable Table rows -->
  <div class="card">
    <h5 class="card-header">Doctors
    </h5>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Doctor Name</th>
            <th>About</th>
            <th>Profile</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          <?php foreach ($doctors as $doctor): ?>
            <tr>
              <td class="fw-bold">
                <i class="icon-base bx bx-check-circle icon-md text-success me-4"></i> <span><?= $doctor['name'] ?? 'N/A'; ?></span>
              </td>
              <td><?= $doctor['about'] ?? 'N/A'; ?></td>
              <td>
                <?php if (!empty($doctor['photo'])) : ?>
                  <img src="<?= asset('assets/uploads/' . $doctor['photo']) ?>" alt="user-avatar" class="d-block rounded m-3" width="80" id="uploadedAvatar">
                <?php else : ?>
                  <img src="<?= asset('assets/img/avatars/1.png') ?>" alt="user-avatar" class="d-block rounded m-3" width="80" id="uploadedAvatar">
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <!--/ Hoverable Table rows -->
</div>
<!-- / Content -->
<?php require_once('./layouts/footer.php'); ?>