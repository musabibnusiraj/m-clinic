$(document).ready(function () {
    $(".bookNowBtn").on("click", function () {
        var doctorId = $(this).data('doctor-id');
        var selectedWeek = $("#week_date_" + doctorId).val();
   
        // Check if the selected week is not null
        if (selectedWeek !== null && selectedWeek !== "") {
            // Validate if the selected week is not in the past
            if (validateSelectedWeek(selectedWeek)) {
                // Redirect with the selected week as a parameter
                window.location.href = "available_channeling.php?week=" + selectedWeek + "&doctor_id=" + doctorId;
            } else {
                // Show an error message or take appropriate action for invalid selection
                showToast("Invalid selection. Please choose the current or a future week.",'danger');
            }
        } else {
            // Show an error message for null or empty selection
            showToast("Please select a week before booking.",'danger');
        }
    });

    function validateSelectedWeek(selectedWeek) {
        // The week input uses the ISO week-year format, for example 2026-W50.
        var match = selectedWeek.match(/^(\d{4})-W(\d{2})$/);
        if (!match) {
            return false; // Invalid format
        }

        var year = parseInt(match[1]);
        var week = parseInt(match[2]);

        // ISO week 1 is the week containing January 4; move back to its Monday.
        var firstWeekStart = new Date(year, 0, 4);
        firstWeekStart.setDate(firstWeekStart.getDate() - ((firstWeekStart.getDay() + 6) % 7));

        var selectedWeekStart = new Date(firstWeekStart);
        selectedWeekStart.setDate(selectedWeekStart.getDate() + (week - 1) * 7);

        // Reject week 00 and week 53 when that ISO year only has 52 weeks.
        var nextYearWeekStart = new Date(year + 1, 0, 4);
        nextYearWeekStart.setDate(nextYearWeekStart.getDate() - ((nextYearWeekStart.getDay() + 6) % 7));
        if (week < 1 || selectedWeekStart >= nextYearWeekStart) {
            return false;
        }

        // Compare week starts so the current week is valid even after Monday begins.
        var currentWeekStart = new Date();
        currentWeekStart.setHours(0, 0, 0, 0);
        currentWeekStart.setDate(currentWeekStart.getDate() - ((currentWeekStart.getDay() + 6) % 7));

        return selectedWeekStart >= currentWeekStart;
    }
});