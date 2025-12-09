$(document).ready(function() {

    if ($("#inputErrorMessages").html() !== undefined) {
        $("#exampleModalLabel").html("Form is invalid");
        $(".modal-body").html($("#inputErrorMessages").html());
        $("#exampleModal").modal('show');
    }

    $(".datepicker-here").not(":disabled").each(function() {
        var myDatePicker = $(this).data('datepicker');
        if ($(this).val() !== '') {
            var currDate = new Date($(this).val());
            myDatePicker.selectDate(new Date(
                currDate.getFullYear(),
                currDate.getMonth(),
                currDate.getDate(),
                currDate.getHours(),
                currDate.getMinutes()
            ));
        }
        $(this).datepicker({
            autoClose: true,
            onSelect: function(formattedDate, date, inst) {

            }
        });
    });

    $("#logout").click(function() {

        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 2},
            cache: false,
            success: function(html) {
                if (html.trim() === '1') {
                    location.replace("/login/");
                }
            }
        });
    });


});