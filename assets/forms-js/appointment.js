

$(document).ready(function () {
    var $appointmentRecords = $('.appointment-record');
    var dateFilterActive = false;
    var selectedDate = '';

    function getFormattedDate(date) {
        var year = date.getFullYear();
        var month = (date.getMonth() + 1).toString().padStart(2, '0');
        var day = date.getDate().toString().padStart(2, '0');
        return year + '-' + month + '-' + day;
    }

    function filterAppointments() {
        var searchTerm = $('#searchInput').val().toLowerCase().trim();
        var visibleCount = 0;

        $appointmentRecords.each(function () {
            var $record = $(this);

            // Match the text in the appointment record against the search term.
            var matchesSearch = $record.text().toLowerCase().indexOf(searchTerm) > -1;

            // Match the selected date only when the date filter is active.
            var matchesDate = !dateFilterActive || $record.attr('data-appointment-date') === selectedDate;

            // An appointment is visible only when both filters match.
            var isVisible = matchesSearch && matchesDate;

            // Show or hide the table and mobile views for this record.
            $record.toggle(isVisible);
            if (isVisible) {
                visibleCount++;
            }
        });

        // Show the no-results message only when no appointment records match.
        $('.appointments-no-results').prop('hidden', visibleCount > 0);
    }

    // Initialize the date filter with today's date.
    $('#datePicker').val(getFormattedDate(new Date()));

    // Reapply the filters whenever the search text changes.
    $('#searchInput').on('input', filterAppointments);

    // Apply the selected date as an active filter.
    $('#datePicker').on('change', function () {
        selectedDate = $(this).val();
        dateFilterActive = true;
        filterAppointments();
    });

    // Reload the page to reset all filters.
    $('#clear').on('click', function () {
        location.reload();
    });
});