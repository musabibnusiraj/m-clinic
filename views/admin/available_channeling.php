<?php
// Get and validate input parameters BEFORE any output
$weekInputValue = isset($_GET['week']) ? htmlspecialchars($_GET['week']) : '';
$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

// Redirect if required parameters are missing (must be before header.php)
if (empty($doctorId) || empty($weekInputValue)) {
    header("Location: booking.php");
    exit;
}

// Now safe to include header and load dependencies
$requireOperator = true; // Only operators can open this page
require_once('layouts/header.php');
?>
<link rel="stylesheet" href="<?= asset('assets/css/available-channeling.css'); ?>" />
<?php
require_once BASE_PATH . '/helpers/AppointmentScheduler.php';

// Initialize the scheduler with minimal dependencies
// All data fetching is now handled inside the AppointmentScheduler class
$scheduler = new AppointmentScheduler($doctorId, $weekInputValue);

// Display the schedule
$scheduler->displaySchedule();

// Get doctor and treatment data for the modal
$doctor = $scheduler->getDoctor();
$treatments = $scheduler->getTreatments();
?>

<!-- Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Book Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="appointment-book" action="<?= url('services/appointment/ajax_fn.php') ?>">
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="doctorId">Doctor</label>
                            <input type="text" class="form-control" id="doctorId" value="<?= e($doctor['name'] ?? "") ?>" disabled>
                        </div>
                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="appointmentNo">Appointment Number</label>
                            <input type="text" class="form-control appointmentNo" id="appointmentNo" name="appointment_no" readonly>
                        </div>
                    </div>
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 mb-3 form-group">
                            <label for="patientName">Patient Name</label>
                            <input type="text" class="form-control" id="patientName" name="patient_name" required>
                        </div>
                    </div>
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address" required>
                        </div>

                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="telephone">Telephone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone" required>
                        </div>
                    </div>
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="col-12 col-sm-6 mb-3 form-group">
                            <label for="nic">NIC</label>
                            <input type="text" class="form-control" id="nic" name="nic" required>
                        </div>
                    </div>
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 mb-3 form-group">
                            <label for="treatmentId">Book Treatment</label>
                            <select class="form-select" id="treatment_id" aria-label="treatmentId" name="treatment_id" required>
                                <option selected="">Select Treatment</option>
                                <?php
                                foreach ($treatments as $treatment) {
                                    echo '<option value="' . e($treatment['id'] ?? '') . '"'
                                        . ' data-treatment-fees="' . e($treatment['treatment_fee'] ?? 0) . '"'
                                        . ' data-registration-fees="' . e($treatment['registration_fee'] ?? 0) . '">'
                                        . e($treatment['name'] ?? '') . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 booking-form-row">
                        <div class="col-12 mb-3 form-group text-right">
                            <div id="fees" class="fees card p-3" style="display:none">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="action" value="book_appointment">
                    <input type="hidden" id="doctor_id" name="doctor_id" value="<?= e($doctorId) ?>">

                    <input type="hidden" id="timeSlotFrom" name="time_slot_from">
                    <input type="hidden" id="timeSlotTo" name="time_slot_to">
                    <input type="hidden" id="appointmentDate" name="appointment_date">

                    <input type="hidden" id="treatment_fee" name="treatment_fee">
                    <input type="hidden" id="registration_fee" name="registration_fee">
                    <input type="hidden" id="registration_fee_paid" name="registration_fee_paid" value="1">

                    <div class="mb-3 mt-3">
                        <div id="alert-container"></div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" id="book-now" class="btn btn-primary">Book Now</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php require_once('layouts/footer.php'); ?>
<script src="<?= asset('assets/forms-js/booking.js') ?>"></script>
