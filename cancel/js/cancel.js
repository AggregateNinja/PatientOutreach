$(document).ready(function() {
    $("button[name='btnSubmit']").click(function() {

        if ($("#chkCancel").prop("checked")) {
            var verificationCode = $("#hiddenVerificationCode").val();
            var arNo = $("#arNo").val();
            $.ajax({
                type: "POST",
                url: "indexb.php",
                data: {action: 1, verificationCode: verificationCode, arNo: arNo},
                cache: false,
                dataType: 'text',
                success: function(html) {

                    if (html === null || html.trim() === '' || html.trim() === '2' || html.trim() === '3' || html.trim() === '4') {
                        $("#errorModalLabel").html("Error");
                        $(".modal-body").html("There was an error cancelling this account.");
                        $("#errorModal").modal('show');
                    } else {
                        $("#accountDeletedModalLabel").html("Account Cancelled");
                        $(".modal-body").html("Account for " + html + " has been cancelled.");
                        $("#accountDeletedModal").modal('show');
                    }
                }
            });

        } else {
            $("#errorModalLabel").html("Confirm cancellation");
            $(".modal-body").html("Please check the box to confirm your account cancellation.");
            $("#errorModal").modal('show');
        }

        event.preventDefault();
        return false;
    });

    $('#accountDeletedModal').on('hidden.bs.modal', function (e) {
        location.replace("/patients");
    })
});