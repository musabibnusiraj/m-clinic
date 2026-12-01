<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <!-- Footer content container -->
    <div class="container-xxl">
        <!-- Copyright and attribution -->
        <div
            class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
            <div class="mb-2 mb-md-0 w-100 d-flex flex-md-column flex-row align-items-center justify-content-center">
                &#169;
                <script>
                    document.write(new Date().getFullYear());
                </script>
                , made with ❤️ by M-Clinic
            </div>
        </div>
    </div>
</footer>
<!-- / Footer -->

<!-- Page backdrop -->
<div class="content-backdrop fade"></div>
</div>
<!-- Content wrapper -->
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->

<!-- Core JS -->

<!-- jQuery library -->
<script src="<?= asset('assets/vendor/libs/jquery/jquery.js'); ?>"></script>

<!-- Popper.js library -->
<script src="<?= asset('assets/vendor/libs/popper/popper.js'); ?>"></script>
<!-- Bootstrap JavaScript -->
<script src="<?= asset('assets/vendor/js/bootstrap.js'); ?>"></script>

<!-- Custom scrollbar library -->
<script src="<?= asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js'); ?>"></script>

<!-- Navigation menu script -->
<script src="<?= asset('assets/vendor/js/menu.js'); ?>"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<!-- ApexCharts library -->
<script src="<?= asset('assets/vendor/libs/apex-charts/apexcharts.js'); ?>"></script>

<!-- Main JS -->

<!-- Application-wide JavaScript -->
<script src="<?= asset('assets/js/main.js'); ?>"></script>

<!-- Page JS -->
<!-- Dashboard analytics JavaScript -->
<script src="<?= asset('assets/js/dashboards-analytics.js'); ?>"></script>

<script>
    // Display a Bootstrap alert in the requested container.
    function showAlert(message, alertType, id = "alert-container") {
        // Find the target alert container.
        var alertContainer = $('#' + id);
        // Build the dismissible alert element.
        var alert = $('<div class="alert alert-' + alertType + ' alert-dismissible fade show" role="alert">' + message +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        // Replace any existing alert with the new alert.
        alertContainer.html(alert);
    }

    // Display a temporary Bootstrap toast notification.
    function showToast(message, type = 'success') {
        // Reuse the existing toast container when available.
        var $container = $('#toast-container');
        if (!$container.length) {
            // Create the toast container if it does not exist.
            $container = $('<div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:2000"></div>').appendTo('body');
        }
        // Create the toast markup.
        var $toast = $(
            '<div class="bs-toast toast fade bg-' + type + '" role="alert" aria-live="assertive" aria-atomic="true">' +
            '<div class="toast-body text-white d-flex justify-content-between align-items-center">' +
            '<span></span><button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close"></button>' +
            '</div></div>'
        );
        // Set the message as text to prevent HTML injection.
        $toast.find('span').text(message);
        // Add the toast to the container.
        $container.append($toast);
        // Initialize the Bootstrap toast with a 3-second delay.
        var toast = new bootstrap.Toast($toast[0], {
            delay: 3000
        });
        // Remove the toast from the DOM after it is hidden.
        $toast.on('hidden.bs.toast', function() {
            $toast.remove();
        });
        // Show the toast notification.
        toast.show();
    }
</script>
</body>

</html>