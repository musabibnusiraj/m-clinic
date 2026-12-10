<?php
require_once('layouts/header.php');
require_once __DIR__ . '/../../models/Appointment.php';

// Operators see every appointment, doctors only see their own
$appointmentModel = new Appointment();
$isOperator = Auth::isOperator();
$appointments = [];

if ($isOperator) {
    $appointments = $appointmentModel->getAllWithDoctorAndTreatment();
} else {
    // $appointments = $appointmentModel->getAllWithDoctorAndTreatmentByUserId($userId);
}

$hasAppointments = !empty($appointments);
?>

<link rel="stylesheet" href="<?= asset('assets/css/admin-appointments.css'); ?>" />

<main class="container-xxl flex-grow-1 container-p-y appointments-page">
    <header class="appointments-heading">
        <div>
            <h1 class="h4 fw-bold mb-1"><span class="text-muted fw-light">Dashboard /</span> Appointments</h1>
            <p class="text-body-secondary mb-0">Review appointment details and find a booking by number or date.</p>
        </div>
    </header>

    <section class="card appointments-panel" aria-label="Appointments">
        <div class="appointments-toolbar">
            <div class="appointments-search">
                <label class="form-label" for="searchInput">Search appointments</label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bx bx-search"></i></span>
                    <input
                        type="search"
                        id="searchInput"
                        class="form-control"
                        placeholder="Appointment number or patient"
                        aria-label="Search appointments by appointment number or details" />
                </div>
            </div>
            <div class="appointments-date">
                <label class="form-label" for="datePicker">Appointment date</label>
                <input type="date" id="datePicker" class="form-control" />
            </div>
            <div class="appointments-clear">
                <button class="btn btn-outline-secondary" type="button" id="clear">Clear filters</button>
            </div>
        </div>

        <?php if ($hasAppointments) : ?>
            <div class="appointments-table-wrap">
                <div class="table-responsive">
                    <table class="table table-hover align-middle appointments-table mb-0">
                        <caption class="visually-hidden">Appointment records and patient contact details</caption>
                        <thead>
                            <tr>
                                <?php if ($isOperator) : ?><th scope="col" class="appointments-action-heading"></th><?php endif; ?>
                                <th scope="col" class="text-nowrap">Appointment Date</th>
                                <th scope="col" class="text-nowrap">Treatment</th>
                                <?php if ($isOperator) : ?><th scope="col" class="text-nowrap">Doctor</th><?php endif; ?>
                                <th scope="col" class="text-nowrap">Patient Name</th>
                                <th scope="col" class="text-nowrap">Time Slot</th>
                                <th scope="col">Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $c) :
                                $timeSlotFrom = (new DateTime($c['time_slot_from']))->format('h:i A');
                                $timeSlotTo = (new DateTime($c['time_slot_to']))->format('h:i A');
                            ?>
                                <tr class="appointment-record" data-appointment-date="<?= e($c['appointment_date'] ?? '') ?>">
                                    <?php if ($isOperator) : ?>
                                        <td>
                                            <a
                                                class="btn btn-sm btn-primary appointments-edit"
                                                href="<?= e(url('views/admin/appointment_edit.php?id=' . rawurlencode((string)($c['id'] ?? '')))) ?>"
                                                aria-label="Edit appointment #<?= e($c['id'] ?? '') ?>">
                                                <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                                <span class="visually-hidden">Edit</span>
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-nowrap appointment_date">
                                        <?= e($c['appointment_date'] ?? '') ?>
                                        <strong class="d-block">No: #<?= e($c['id'] ?? '') ?> - <?= e($c['appointment_no'] ?? '') ?></strong>
                                    </td>
                                    <td><?= e($c['treatment_name'] ?? '') ?></td>
                                    <?php if ($isOperator) : ?><td><?= e($c['doctor_name'] ?? '') ?></td><?php endif; ?>
                                    <td><?= e($c['patient_name'] ?? '') ?></td>
                                    <td class="text-nowrap"><?= e($timeSlotFrom) ?> To <?= e($timeSlotTo) ?></td>
                                    <td class="appointments-breakable">
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <?= e($c['address'] ?? '') ?> <br>
                                                <?= e($c['telephone'] ?? '') ?>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <?= e($c['email'] ?? '') ?> <br>
                                                <?= e($c['nic'] ?? '') ?>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="appointments-mobile-list" aria-label="Appointment records">
                <?php foreach ($appointments as $c) :
                    $timeSlotFrom = (new DateTime($c['time_slot_from']))->format('h:i A');
                    $timeSlotTo = (new DateTime($c['time_slot_to']))->format('h:i A');
                ?>
                    <article class="appointment-card appointment-record" data-appointment-date="<?= e($c['appointment_date'] ?? '') ?>">
                        <div class="appointment-card-heading">
                            <div class="appointment-card-identity">
                                <span class="appointment-card-number">#<?= e($c['id'] ?? '') ?> - <?= e($c['appointment_no'] ?? '') ?></span>
                                <h2 class="appointment-card-patient"><?= e($c['patient_name'] ?? '') ?></h2>
                            </div>
                            <?php if ($isOperator) : ?>
                                <a
                                    class="btn btn-sm btn-info appointments-edit"
                                    href="<?= e(url('views/admin/appointment_edit.php?id=' . rawurlencode((string)($c['id'] ?? '')))) ?>"
                                    aria-label="Edit appointment #<?= e($c['id'] ?? '') ?>">
                                    <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="appointment-card-summary">
                            <div>
                                <span class="appointment-card-label">Date &amp; time</span>
                                <strong><?= e($c['appointment_date'] ?? '') ?></strong>
                                <span><?= e($timeSlotFrom) ?>–<?= e($timeSlotTo) ?></span>
                            </div>
                            <div>
                                <span class="appointment-card-label">Treatment</span>
                                <strong class="appointment-card-wrap"><?= e($c['treatment_name'] ?? '') ?></strong>
                            </div>
                            <?php if ($isOperator) : ?>
                                <div>
                                    <span class="appointment-card-label">Doctor</span>
                                    <strong class="appointment-card-wrap"><?= e($c['doctor_name'] ?? '') ?></strong>
                                </div>
                            <?php endif; ?>
                        </div>

                        <dl class="appointment-card-contact">
                            <div>
                                <dt>Telephone</dt>
                                <dd><?= e($c['telephone'] ?? '') ?></dd>
                            </div>
                            <div>
                                <dt>Email</dt>
                                <dd><?= e($c['email'] ?? '') ?></dd>
                            </div>
                            <div>
                                <dt>NIC</dt>
                                <dd><?= e($c['nic'] ?? '') ?></dd>
                            </div>
                            <div class="appointment-card-address">
                                <dt>Address</dt>
                                <dd><?= e($c['address'] ?? '') ?></dd>
                            </div>
                        </dl>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="appointments-empty appointments-no-results" role="status" hidden>
                <i class="bx bx-search-alt appointments-empty-icon" aria-hidden="true"></i>
                <h2 class="h6 mb-1">No appointments match those filters</h2>
                <p class="text-body-secondary mb-0">Try another appointment number or choose a different date.</p>
            </div>
        <?php else : ?>
            <div class="appointments-empty" role="status">
                <i class="bx bx-calendar-x appointments-empty-icon" aria-hidden="true"></i>
                <h2 class="h6 mb-1">No appointments to display</h2>
                <p class="text-body-secondary mb-0">Appointments will appear here when they are available.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once('layouts/footer.php'); ?>
<script src="<?= asset('assets/forms-js/appointment.js') ?>"></script>