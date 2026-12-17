$(document).ready(function ($) {
    // Event handler for opening the modal
    $('.invoice-modal').on('click', function (e) {
        e.preventDefault();
        var payment_id = $(this).data('id');
        var treatmentName = $(this).data('treatement-name');
        var treatmentFee = $(this).data('treatment-fee');
        var registrationFee = $(this).data('registration-fee');
        var quantity = $(this).data('quantity');
        var total_treatment_fee = calculateTotalTreatmentFee(treatmentFee, quantity);
        var total = total_treatment_fee + registrationFee;

        // Set values to modal body elements
        $('#invoiceModal .treatment_name').text(treatmentName);
        $('#invoiceModal .registration_fee').text(registrationFee);
        $('#invoiceModal .treatment_fee').text(treatmentFee);
        $('#invoiceModal .total_treatment_fee').text(total_treatment_fee);
        $('#invoiceModal .quantity').text(quantity);
        $('#invoiceModal .invoice-id').text(payment_id);
        $('#invoiceModal .total').text(total);
    });

    // Event handler for opening the modal
    $('.payment-modal').on('click', function (e) {
        e.preventDefault();

        // Get data attributes from the clicked button
        var payment_id = $(this).data('id');
        var treatmentName = $(this).data('treatement-name');
        var treatmentFeePaid = $(this).data('treatment-fee-paid');
        var registrationFeePaid = $(this).data('registration-fee-paid');
        var treatmentFee = $(this).data('treatment-fee');
        var registrationFee = $(this).data('registration-fee');
        var quantity = $(this).data('quantity');
        var total_treatment_fee = calculateTotalTreatmentFee(treatmentFee, quantity);

        if (treatmentFeePaid) {
            $('#treatment_fee_paid_check').prop('checked', true);
        } else {
            $('#treatment_fee_paid_check').prop('checked', false);
        }

        // Set values to modal body elements
        $('#treatment_name').val(treatmentName);
        $('#quantity').val(quantity);
        $('#payment_id').val(payment_id);
        $('.registration_fee').val(registrationFee);
        $('.treatment_fee').val(treatmentFee);
        $('.total_treatment_fee').val(total_treatment_fee);

        // Set values for fees
        updateFees(registrationFee, registrationFeePaid, treatmentFee, treatmentFeePaid, total_treatment_fee);
    });

    // Function to calculate total treatment fee
    function calculateTotalTreatmentFee(treatmentFee, quantity) {
        return parseFloat(treatmentFee) * parseFloat(quantity);
    }

    // Function to update fees based on payment status
    function updateFees(registrationFee, registrationFeePaid, treatmentFee, treatmentFeePaid, totalFee) {

        // Update registration fee badge
        updateBadgeStatus('registration_fee_paid_status', registrationFeePaid);

        // Update treatment fee badge
        updateBadgeStatus('treatment_fee_paid_status', treatmentFeePaid);

        var feesContainer = $('#fees');
        feesContainer.find('.registration_fee').text(registrationFee);
        feesContainer.find('.total_treatment_fee').text(totalFee);
        feesContainer.find('.total_fee').text((parseFloat(registrationFee) + parseFloat(totalFee)).toFixed(2));
    }

    // Event handler for treatment dropdown change
    $('#quantity').on('input', function () {
        // Update total treatment fee based on quantity and treatment fee
        var quantity = $(this).val();
        var treatmentFee = $('.treatment_fee').val();
        var totalTreatmentFee = calculateTotalTreatmentFee(treatmentFee, quantity);
        $('.total_treatment_fee').val(totalTreatmentFee);

        // Update total fee
        updateTotalFee(totalTreatmentFee);
    });

    // Function to update total fee
    function updateTotalFee(totalTreatmentFee) {
        var registrationFee = $('.registration_fee').val();
        var totalFee = (parseFloat(totalTreatmentFee) + parseFloat(registrationFee)).toFixed(2);

        // Update total fee in the fees container
        var feesContainer = $('#fees');
        feesContainer.find('.total_fee').text(totalFee);
    }

    // Function to update badge status
    function updateBadgeStatus(badgeId, isPaid) {
        var badge = $('#' + badgeId);
        badge.text(isPaid == 1 ? 'Paid' : 'Pending');

        // Dynamically set background color and text color based on payment status
        if (isPaid == 1) {
            badge.removeClass('bg-label-warning').addClass('bg-label-success');
        } else {
            badge.removeClass('bg-label-success').addClass('bg-label-warning');
        }
    }

    // Event handler for the checkbox
    $('#treatment_fee_paid_check').on('change', function () {
        // If the checkbox is checked, set the value to the hidden field
        if ($(this).prop('checked')) {
            $('#treatment_fee_paid').val(1);
        } else {
            $('#treatment_fee_paid').val(0);
        }
    });

    // Handle modal button click
    $('#payment-save').on('click', function () {

        // Get the form element
        var form = $('#payment-form')[0];
        $('#payment-form')[0].reportValidity();

        // Check form validity
        if (form.checkValidity()) {

            // Serialize the form data
            var formData = $('#payment-form').serialize();
            var formAction = $('#payment-form').attr('action');

            // Perform AJAX request
            $.ajax({
                url: formAction,
                type: 'POST',
                data: formData, // Form data
                dataType: 'json',
                success: function (response) {
                    showAlert(response.message, response.success ? 'primary' : 'danger');
                    $('.payment-modal').modal('hide');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                },
                error: function (error) {
                    // Handle the error
                    console.error('Error submitting the form:', error);
                },
                complete: function (response) {
                    // This will be executed regardless of success or error
                    console.log('Request complete:', response);
                }
            });
        } else {
            var message = ('Form is not valid. Please check your inputs.');
            showAlert(message, 'danger');
        }
    });


});

$(document).ready(function () {
    var getInvoiceId = function () {
        return $('#invoiceModal .invoice-id').text().trim() || 'unknown';
    };

    // Event handler for the "Print" button
    $('#printBtn').on('click', function () {
        var invoiceId = getInvoiceId();
        var modalHeader = $('#invoiceModal .modal-header')[0].cloneNode(true);
        var modalBody = $('#invoiceModal .modal-body')[0].cloneNode(true);
        var printFrame = document.createElement('iframe');

        printFrame.style.position = 'fixed';
        printFrame.style.width = '0';
        printFrame.style.height = '0';
        printFrame.style.border = '0';
        document.body.appendChild(printFrame);

        var printDocument = printFrame.contentWindow.document;
        printDocument.open();
        printDocument.write(
            '<html><head><title>invoice-' + invoiceId + '</title>' +
            '<style>' +
            '@page { size: A4; margin: 10mm; }' +
            'body { margin: 0; font-family: Arial, sans-serif; color: #000; }' +
            '.modal-header { border-bottom: 1px solid #ddd; padding: 12px 0; }' +
            '.modal-title { margin: 0; font-size: 20px; }' +
            '.modal-body { padding: 12px 0; }' +
            '.row { display: flex; width: 100%; }' +
            '.col-md-6 { width: 50%; }' +
            'table { width: 100%; border-collapse: collapse; }' +
            'th, td { border: 1px solid #ddd; padding: 8px; }' +
            'p { margin: 4px 0; }' +
            '.mt-3 { margin-top: 12px; }' +
            '.text-center { text-align: center; }' +
            '.text-right { text-align: right; }' +
            '</style></head><body></body></html>'
        );
        printDocument.close();

        printDocument.body.appendChild(modalHeader);
        printDocument.body.appendChild(modalBody);

        printFrame.contentWindow.addEventListener('afterprint', function () {
            document.body.removeChild(printFrame);
        });
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
    });

    // Event handler for the "Download PDF" button
    $('#downloadBtn').on('click', function () {
        // Get the modal content
        var modalHeader = $('#invoiceModal .modal-header')[0].cloneNode(true);
        var modalBody = $('#invoiceModal .modal-body')[0].cloneNode(true);
        var invoiceId = getInvoiceId();

        // Create a container div for both header and body
        var container = document.createElement('div');
        container.appendChild(modalHeader);
        container.appendChild(modalBody);

        // Create a configuration object for html2pdf
        var pdfOptions = {
            margin: 10,
            filename: 'invoice-' + (invoiceId || 'unknown') + '.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        // Generate PDF
        html2pdf(container, pdfOptions);
    });
});