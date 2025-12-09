var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = window.location.search.substring(1),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
};

$(document).ready(function() {

    var responseCode = getUrlParameter("responseCode");
    if (responseCode != null && responseCode === '0') {
        $("#invalidLoginModalLabel").html("Login Error");
        $(".modal-body").html("Invalid login. Please try again.");
        $("#invalidLoginModal").modal('show');
    }

    $(".form-signin").submit(function(event) {
        var inputId = $("#inputId");
        var inputEmail = $("#inputEmail");
        var inputPassword = $("#inputPassword");
    });
});