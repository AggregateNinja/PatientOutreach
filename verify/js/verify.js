$(document).ready(function() {
    $("button[name='btnSubmit']").click(function() {

        var verificationCode = $("#verificationCode").val();
        var verificationCode2 = $("#hiddenVerificationCode").val();
        var arNo = $("#arNo").val();
        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 1, verificationCode: verificationCode, verificationCode2: verificationCode2, arNo: arNo},
            cache: false,
            dataType: 'text',
            success: function(html) {
                if (html !== null && html !== '') {
                    if (html.trim() === '1') {
                        $("#main").html("<main id='main' role='main'>" +
                            "<h4 class='h4 mb-3 font-weight-normal'>Congratulations, your account has been verified</h4>" +
                            "<h5 class='h5 mb-3 font-weight-normal'>You can now use your account to access your laboratory test results</h5>" +
                            "<h5 class='h5 mb-3 font-weight-normal'><a href='/patients/login/'>Click here to login and begin viewing your results</a></h5>" +
                            "</main>");
                    } else if (html.trim() === '4') {
                        $("#exampleModalLabel").html("Invalid Verification Code");
                        $(".modal-body").html("The verification code you entered does not match the code sent to the email address you entered when registering for this service.");
                        $("#exampleModal").modal('show');
                    }


                }
            }
        });
        event.preventDefault();
        return false;
    });
});