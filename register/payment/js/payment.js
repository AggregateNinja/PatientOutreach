
$(document).ready(function() {

    paypal.Buttons({
        createOrder: function(data, actions) {
            // This function sets up the details of the transaction, including the amount and line item details.
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '150.00'
                    }
                }],
                application_context: {
                    shipping_preference: 'NO_SHIPPING'
                }
            });
        },
        onApprove: function(data, actions) {
            // This function captures the funds from the transaction.
            return actions.order.capture().then(function(details) {
                // This function shows a transaction success message to your buyer.
                $.ajax({
                    type: "POST",
                    url: "indexb.php",
                    data: {action: 1},
                    cache: false,
                    success: function(html) {
                        if (html.trim() === '1') {
                            $("#exampleModalLabel").html("Transaction Approved");
                            $(".modal-body").html('Transaction completed by ' + details.payer.name.given_name + '<br/>' +
                                'Before logging in, please check your email to confirm your account. ' +
                                'Your test results will become available after the sample has been completed by the lab.'

                            );
                            $("#exampleModal").modal('show');
                            $('#exampleModal').on('hidden.bs.modal', function (e) {
                                location.replace("/patients/requisition/");
                            });
                        } else {
                            $.ajax({
                                type: "POST",
                                url: "indexb.php",
                                data: {action: 2},
                                cache: false,
                                success: function(html) {
                                    location.replace("/patients/login/");
                                }
                            });
                        }


                    }
                });

            });
        },
        onError: function(err) {
            $("#exampleModalLabel").html("Transaction Declined");
            $(".modal-body").html('Transaction declined by ' + details.payer.name.given_name + '<br/>' +
                'Please check the payment information and try again.'
            );
            $("#exampleModal").modal('show');
        }
    }).render('#paypal-button-container'); // display Smart Payment Buttons


    $("#login").click(function() {
        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 2},
            cache: false,
            success: function(html) {
                location.replace("/patients/login/");
            }
        });
    });
});