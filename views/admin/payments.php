<?php
$requireOperator = true; // Only operators can open this page
require_once('layouts/header.php');
require_once BASE_PATH . '/models/Payment.php';

$paymentModel = new Payment();
$payments = $paymentModel->getAllWithTreatmentAndAppointment();

?>

<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Payments </h4>
    <div class="card">

        <!-- /.card-header -->
        <div class="card-body p-0 table-responsive">

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="">Appointment ID</th>
                        <th class="">Treatment</th>
                        <th class=""> Total</th>
                        <th class="text-center" style="width: 200px">Options</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($payments as $c) {
                        $total = $c['registration_fee'] + (($c['treatment_fee'] ?? 1) * ($c['quantity'] ?? 1));
                    ?>
                        <tr>
                            <td> <?= e('#' . ($c['appointment_id'] ?? "") . '-' . ($c['appointment_no'] ?? "")) ?> </td>
                            <td> <?= e($c['treatment_name'] ?? "") ?> </td>
                            <td>
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <strong>Registration Fee:</strong>
                                    <span class="text-end">
                                        <?= $c['registration_fee_paid'] ? '<span class="badge bg-label-success me-1">Paid</span>' : '<span class="badge bg-label-warning me-1">Pending</span>'; ?>
                                        LKR <?= e(number_format((float) ($c['registration_fee'] ?? 0), 2)) ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <strong>Treatment Fee:</strong>
                                    <span class="text-end">
                                        <?= $c['treatment_fee_paid'] ? '<span class="badge bg-label-success me-1">Paid</span>' : '<span class="badge bg-label-warning me-1">Pending</span>'; ?>
                                        LKR <?= e(number_format((float) ($c['treatment_fee'] ?? 0), 2)) ?>
                                        x <?= e($c['quantity'] ?? 1) ?>
                                        = LKR <?= e(number_format((float) ($c['treatment_fee'] ?? 0) * ($c['quantity'] ?? 1), 2)) ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <strong>Total:</strong>
                                    <strong class="text-primary text-end">LKR <?= e(number_format((float) ($total ?? 0), 2)) ?></strong>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <button type="button" class="btn btn-sm btn-info m-2 active payment-modal" data-treatement-name="<?= e($c['treatment_name']) ?>" data-id="<?= e($c['id']) ?>" data-treatment-fee-paid="<?= $c['treatment_fee_paid'] == 1 ? 1 : 0; ?>" data-registration-fee-paid="<?= $c['registration_fee_paid'] == 1 ? 1 : 0; ?>" data-treatment-fee="<?= e($c['treatment_fee'] ?? 0) ?>" data-registration-fee="<?= e($c['registration_fee'] ?? 0) ?>" data-quantity="<?= e($c['quantity'] ?? 0) ?>" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                        Pay
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary m-2 active invoice-modal" data-treatement-name="<?= e($c['treatment_name']) ?>" data-id="<?= e($c['id']) ?>" data-treatment-fee-paid="<?= $c['treatment_fee_paid'] == 1 ? 1 : 0; ?>" data-registration-fee-paid="<?= $c['registration_fee_paid'] == 1 ? 1 : 0; ?>" data-treatment-fee="<?= e($c['treatment_fee'] ?? 0) ?>" data-registration-fee="<?= e($c['registration_fee'] ?? 0) ?>" data-quantity="<?= e($c['quantity'] ?? 0) ?>" data-bs-toggle="modal" data-bs-target="#invoiceModal">
                                        Invoice
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
</div>


<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Appointment Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="payment-form" action="<?= url('services/appointment/ajax_fn.php') ?>">
                    <div class="row g-1">
                        <div class="col mb-4 form-group">
                            <label for="treatment_name">Treatment</label>
                            <input type="text" class="form-control" id="treatment_name" value="" disabled>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col mb-4 form-group">
                            <label for="registration_fee">Registration Fee</label>
                            <input type="text" class="form-control registration_fee" disabled>
                        </div>
                        <div class="col mb-4 form-group">
                            <label for="registration_fee_paid_status"></label>
                            <div><span class="badge bg-label-success me-1 m-2 ml-3 text-right" id="registration_fee_paid_status">Paid</span></div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-5 mb-4 form-group">
                            <label for="treatment_fee">Treatment Fee</label>
                            <input type="text" class="form-control treatment_fee" disabled>
                        </div>
                        <div class="col-md-2 mb-4 form-group">
                            <label for="treatment_fee_paid_status"></label>
                            <div class="d-block">
                                <span class="badge bg-label-warning me-1 m-2 ml-3 text-right" id="treatment_fee_paid_status">Pending</span>
                            </div>
                        </div>
                        <div class="col-md-5 mb-4 form-group">
                            <label for="quantity">Per Tooth Or Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" value="1" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col mb-4 form-group">
                            <label for="total_treatment_fee">Total Treatment fee </label>
                            <input type="text" class=" form-control total_treatment_fee" disabled>
                        </div>
                    </div>
                    <div class="form-check ml-3 mb-3">
                        <input class="form-check-input" type="checkbox" value="" id="treatment_fee_paid_check">
                        <label class="form-check-label" for="treatment_fee_paid_check"> Paid Treatment Fee </label>
                    </div>
                    <div class="row g-1">
                        <div class="col mb-4 form-group text-right">
                            <div id="fees" class="fees card p-3">
                                <span class='d-block'><i class='text-muted '>Registration Fee:</i>
                                    LKR <span class="registration_fee">0</span>
                                </span>
                                <span class='d-block'><i class='text-muted '>Total Treatment Fee:</i>
                                    LKR <span class="total_treatment_fee">0</span>
                                </span>
                                <span class='d-block'><i class='text-muted '><b>Total:</i>
                                    LKR <span class="total_fee">0</b></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="payment_id" name="payment_id">
                    <input type="hidden" id="treatment_fee_paid" name="treatment_fee_paid">
                    <input type="hidden" name="action" value="payment-save">

                    <div class="mb-3 mt-3">
                        <div id="alert-container"></div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" id="payment-save" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="invoiceModalLabel">Invoice #<span class="invoice-id"></span></h5>
                
            </div>
            <div class="modal-body">
                <!-- Invoice Content -->
                <div class="row">
                    <div class="col-md-6">
                        <h6>From:</h6>
                        <p>Tooth Care</p>
                        <p>123 Main Street</p>
                        <p>Puttalam, North West, 61300</p>
                    </div>
                </div>

                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th class="text-center">Quantity</th>
                            <th scope="col">Price</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Registration Fee </td>
                            <td class="text-center"><span class="quantity">1</span></td>
                            <td>LKR <span class="registration_fee">0.00</span></td>
                            <td>LKR <span class="registration_fee">0.00</span></td>
                        </tr>
                        <tr>
                            <td>Treatment Fee (<span class="treatment_name"></span>)</td>
                            <td class="text-center"><span class="quantity">2</span></td>
                            <td>LKR <span class="treatment_fee">0.00</span></td>
                            <td>LKR <span class="total_treatment_fee">0.00</span></td>
                        </tr>
                    </tbody>
                </table>

                <div class="text-right" style="text-align: right;margin-right: 60px;">
                    <p><strong>Total: LKR <span class="total">0.00</span></strong></p>
                </div>
                <!-- End Invoice Content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-outline-primary" id="printBtn">Print</button>
                <button type="button" class="btn btn-primary" id="downloadBtn">Download PDF</button>
            </div>
        </div>
    </div>
</div>
<!-- End Invoice Modal -->

<?php require_once('layouts/footer.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
<script src="<?= asset('assets/forms-js/payments.js') ?>"></script>