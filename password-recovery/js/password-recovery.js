$(document).ready(function() {
    if ($("#inputErrorMessages").html() !== undefined) {
        $("#exampleModalLabel").html("Form is invalid");
        $(".modal-body").html($("#inputErrorMessages").html());
        $("#exampleModal").modal('show');
    }
});