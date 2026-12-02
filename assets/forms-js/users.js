
$(document).ready(function () {
    $('.create-user-btn').on('click', async function () {
        // var form = $('#create-form')[0];
        // form.reset();
        // form.elements.confirm_password.setCustomValidity('');
        $('#createNewUser').modal('show');
    })


    $('#create').on('click', function () {
        console.log('Create new user button clicked');

        var form = $('#create-form')[0] ?? null;
        if (!form) { console.log('Something went wrong..'); return; }

        var url = $('#create-form').attr('action');
        var password = form.elements.password;
        var confirmPassword = form.elements.confirm_password;
        var passwordsMismatch = password.value && confirmPassword.value && password.value !== confirmPassword.value;
        confirmPassword.setCustomValidity(passwordsMismatch ? 'Passwords do not match.' : '');

        if (form.reportValidity()) {
            var formData = new FormData(form);
            console.log('Form data to be sent:', formData);
            // Perform AJAX request
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false, // Don't set content type
                processData: false, // Don't process the data
                dataType: 'json',
                success: function (response) {
                    showAlert(response.message, response.success ? 'success' : 'danger');
                    if (response.success) {
                        setTimeout(function () {
                            $('#createNewUser').modal('hide');
                            location.reload();
                        }, 1000);
                    }
                },
                error: function (error) {
                    // Handle the error
                    console.error('Error submitting the form:', error);
                    showAlert('Something went wrong..!', 'danger');
                },
                complete: function (response) {
                    // This will be executed regardless of success or error
                    console.log('Request complete:', response);

                }
            });
        }
    });

    $('#passwordInput, #confirmPasswordInput').on('input', function () {
        $('#confirmPasswordInput')[0].setCustomValidity('');
    });

    $('#createNewUser').on('hidden.bs.modal', function () {
        $('#create-form')[0].reset();
        $('#role').trigger('change');
        $('#alert-container').empty();
    });

    if ($('#role').val() === 'doctor') {
        $('#role').trigger('change');
    }

    if ($('#edit_permission').val() === 'doctor') {
        $('#edit_permission').trigger('change');
    }

    $('#role').change(function () {
        var role = $(this).val();
        if (role === 'doctor') {
            $('#additional-fields').html(
                '<div class="row mt-2">' +
                '<div class="col-12 mb-3">' +
                '<label for="name" class="form-label">Doctor Name</label>' +
                '<input type="text" id="name" name="doctor_name" class="form-control" placeholder="Enter Name" required />' +
                '</div>' +
                '<div class="col-12 mb-3">' +
                '<label for="about" class="form-label">About Doctor</label>' +
                '<textarea id="about" name="about_doctor" class="form-control" placeholder="Enter About" required></textarea>' +
                '</div>' +
                '<div class="col-12 mb-3">' +
                '<label for="formFile" class="form-label">Doctor Photo</label>' +
                '<input class="form-control" name="image" id="image" type="file" accept="image/*">' +
                '</div>' +
                '</div>'
            );
        } else {
            $('#additional-fields').empty();
        }
    });

    $('.edit-user-btn').on('click', async function () {
        var user_id = $(this).data('id');
        await getUserById(user_id);
    })

    // use bootstrap modal rather than native confirm
    $('.delete-user-btn').on('click', function () {
        var user_id = $(this).data('id');
        var permission = $(this).data('permission');

        // set modal hidden inputs so confirm button can read them
        $('#delete_user_id').val(user_id);
        $('#delete_user_permission').val(permission);

        // clear any previous alerts
        $('#delete-alert-container').empty();

        // show the modal
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    })

    $('#update-user').on('click', function () {
        var form = $('#update-form')[0];
        var password = form.elements.password;
        var confirmPassword = form.elements.confirm_password;
        var passwordMismatch = password.value !== confirmPassword.value;
        confirmPassword.setCustomValidity(
            passwordMismatch && (!password.value || !confirmPassword.value)
                ? 'Enter both password fields to change the password.'
                : passwordMismatch
                    ? 'Passwords do not match.'
                    : ''
        );

        if (!form.reportValidity()) {
            return;
        }

        var url = $('#update-form').attr('action');
        var formData = new FormData(form);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                showAlert(response.message, response.success ? 'primary' : 'danger', 'edit-alert-container');
                if (response.success) {
                    $('#editUserModel').modal('hide');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }
            },
            error: function (error) {
                console.error('Error submitting the form:', error);
                showAlert('Something went wrong..!', 'danger', 'edit-alert-container');
            },
            complete: function (response) {
                console.log('Request complete:', response);
            }
        });
    });

    $('#password, #confirm-password').on('input', function () {
        $('#confirm-password')[0].setCustomValidity('');
    });

    $('#edit_permission').change(function () {
        var role = $(this).val();
        if (role === 'doctor') {
            $('#edit-additional-fields').html(
                '<input type="hidden" id="doctor_id" name="doctor_id">' +
                '<div class="row mt-2">' +
                '<div class="col-12 mb-3">' +
                '<label for="edit-doctor-name" class="form-label">Doctor Name</label>' +
                '<input type="text" id="edit-doctor-name" name="doctor_name" class="form-control" placeholder="Enter Name" required />' +
                '</div>' +
                '<div class="col-12 mb-3">' +
                '<label for="edit-doctor-about" class="form-label">About Doctor</label>' +
                '<textarea id="edit-doctor-about" name="about_doctor" class="form-control" placeholder="Enter About" required></textarea>' +
                '</div>' +
                '</div>'
            );
        } else {
            $('#edit-additional-fields').empty();
        }
    });
});

async function getUserById(id) {
    var url = $('#update-form').attr('action');
    $('#edit-alert-container').empty();

    $.ajax({
        url: url,
        type: 'GET',
        data: {
            user_id: id,
            action: 'get_user'
        }, // Form data
        dataType: 'json',
        success: function (response) {
            if (!response.success) {
                showToast(response.message, 'danger');
                return;
            }

            var user = response.data;
            $('#user_id').val(user.id);
            $('#user-name').val(user.username);
            $('#edit-email').val(user.email);
            $('#password, #confirm-password').val('');
            $('#is_active').val(user.is_active);
            $('#edit_permission').val(user.role).trigger('change');

            if (user.role === 'doctor') {
                $('#doctor_id').val(user.doctor_id);
                $('#edit-doctor-name').val(user.name);
                $('#edit-doctor-about').val(user.about);
            }

            $('#editUserModel').modal('show');
        },
        error: function (error) {
            console.error('Error submitting the form:', error);
            showToast('Something went wrong..!', 'danger');
        }
    });
}


async function deleteById(id, permission) {
    var url = $('#create-form').attr('action');

    // Perform AJAX request
    return $.ajax({
        url: url,
        type: 'POST',
        data: {
            user_id: id,
            action: 'delete_user',
            permission: permission
        }, // Form data
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                setTimeout(function () {
                    location.reload();
                }, 1000);
            } else {
                showAlert(response.message, response.success ? 'primary' : 'danger', 'delete-alert-container');
            }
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
}

// handle confirm delete button in modal
$('#confirmDeleteBtn').on('click', async function () {
    var userId = $('#delete_user_id').val();
    var permission = $('#delete_user_permission').val();
    if (!userId) {
        showAlert('Invalid user id.', 'danger', 'delete-alert-container');
        return;
    }

    // disable button to prevent duplicate clicks
    var $btn = $(this);
    $btn.prop('disabled', true).text('Deleting...');

    // deleteById() method, which now returns the jqXHR promise
    var ajax = deleteById(userId, permission);
    ajax.done(function (response) {
        // modal will stay open if operation failed; otherwise page reload happens from deleteById
        if (!response.success) {
            // show the alert (deleteById already does this); re-enable button to let user retry
            $btn.prop('disabled', false).text('Delete');
        }
    }).fail(function (jqXHR) {
        showAlert('Something went wrong..!', 'danger', 'delete-alert-container');
        $btn.prop('disabled', false).text('Delete');
    });
});
