 $(document).ready(function() {

        $('#treatment_id').change(function() {
            $('#fees').hide();

            var selectedPresetId = $(this).val();
            if (selectedPresetId) {
                var presetElement = $('#treatment_id option[value="' + selectedPresetId + '"]');

                var treatmentFees = presetElement.data('treatment-fees');
                var registrationFees = presetElement.data('registration-fees');
                var total = treatmentFees + registrationFees;

                $('#fees').show();
                $('#fees').empty();

                // Set the content of the span elements
                if (registrationFees) $('#fees').append("<span class='d-block'><i class='text-muted '>Registration Fee:</i> LKR " + registrationFees + "</span>");
                if (treatmentFees) $('#fees').append("<span class='d-block'><i class='text-muted '>Treatment Fee:</i> LKR " + treatmentFees + "</span>");
                if (total) $('#fees').append("<span class='d-block'><i class='text-muted '><b>Total</b>:</i> LKR " + total + "</span>");

            } else {
                $('#fees').hide();
            }
        });

        // Function to generate a unique appointment ID
        function generateAppointmentId() {
            var timestamp = Math.floor(Date.now() / 1000); // Current timestamp in seconds
            // var randomNum = Math.floor(Math.random() * 1000); // Random number between 0 and 999
            var appointmentId = timestamp;
            return appointmentId;
        }

        // Handle modal button click
        $('.book-modal').on('click', function(e) {
            e.preventDefault();
            var appointmentId = generateAppointmentId();

            // Get data attributes
            var appointmentDate = $(this).data('date');
            var timeSlotFrom = $(this).data('from');
            var timeSlotTo = $(this).data('to');

            // Set values to hidden input fields in the modal form
            $('#appointmentDate').val(appointmentDate);
            $('#timeSlotFrom').val(timeSlotFrom);
            $('#timeSlotTo').val(timeSlotTo);
            $('.appointmentNo').val(appointmentId);

            // Open the modal
            $('#appointmentModal').modal('show');
        });

        // Handle modal button click
        $('#book-now').on('click', function() {

            // Get the form element
            var form = $('#appointment-book')[0];
            $('#appointment-book')[0].reportValidity();

            // Check form validity
            if (form.checkValidity()) {
                // Serialize the form data
                var formData = $('#appointment-book').serialize();
                var formAction = $('#appointment-book').attr('action');

                // Perform AJAX request
                $.ajax({
                    url: formAction,
                    type: 'POST',
                    data: formData, // Form data
                    dataType: 'json',
                    success: function(response) {
                        showAlert(response.message, response.success ? 'primary' : 'danger');
                        $('.book-modal').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(error) {
                        // Handle the error
                        console.error('Error submitting the form:', error);
                    },
                    complete: function(response) {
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