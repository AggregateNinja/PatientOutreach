function requestOrder() {
    $("#overlay, .spinner-border").css("display", "block");
    $("#chkConfirmRequest").prop("checked", false);
    $.ajax({
        type: "POST",
        url: "indexb.php",
        data: {action: 4},
        cache: false,
        success: function(html) {
            if (html.trim() === '1') {
                location.replace("/patients/requisition/");
            } else if (html.trim() === '2') {
                $("#overlay, .spinner-border").css("display", "none");
                $("#exampleModalLabel").html("Error requesting lab test");
                $("#exampleModal .modal-body").html("There was an error requesting a lab test.");
                $("#exampleModal").modal('show');
            } else if (html.trim() === '3') {
                $("#overlay, .spinner-border").css("display", "none");
                $("#exampleModalLabel").html("Lab Test Request Denied");
                $("#exampleModal .modal-body").html("It has been less than 24 hours since your last lab test request. " +
                    "Please try again later.");
                $("#exampleModal").modal('show');
            }
        }
    });
}

$(document).ready(function() {
    $(".view-report").click(function() {
        var id = $(this).data('id');
        var type = $(this).data('type');

        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 1, orderId: id, reportType: type},
            cache: false,
            dataType: 'text',
            success: function(html) {
                if (html.trim() === '1') {
                    location.replace("/patients/results/");
                }
            }
        });
    });


    $("#requisition").click(function() {

        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 3},
            cache: false,
            success: function(html) {
                if (html.trim() === '1') {
                    location.replace("/requisition/");
                } else if (html.trim() === '2') {
                    $("#exampleModalLabel").html("No Pending Lab Test Requests");
                    $(".modal-body").html("You currently don't have any pending lab test requests.");
                    $("#exampleModal").modal('show');

                }
            }
        });
    });

    /*$("#requestOrder").click(function() {
        $("#requestConfirmModal").modal({
            'show': true,
            'backdrop': 'static'
        });
    });*/

    $("#btnSubmitRequest").click(function() {
        if (document.getElementById("chkConfirmRequest").checked == true) {
            $("#requestConfirmModal").modal('hide');
            requestOrder();
        } else {
            $("label[for='chkConfirmRequest']").addClass('text-animation');
            setTimeout(function() {
                $("label[for='chkConfirmRequest']").addClass('text-animation').removeClass('text-animation');
            }, 500);
        }
    });

    $("#btnCancelRequest").click(function() {
        $("#chkConfirmRequest").prop("checked", false);
    });

});