function readURL(input, type) {
    var previewId = "licenseFrontFilePreview";
    var inpElemId = "licenseFrontUrl";
    var parentElem = "#licenseFrontGroup";
    if (type == 2) {
        previewId = "licenseBackFilePreview";
        inpElemId = "licenseBackUrl";
        parentElem = "#licenseBackGroup";
    } else if (type == 3) {
        previewId = "insuranceFilePreview";
        inpElemId = "insuranceUrl";
        parentElem = "#insuranceGroup";
    }
    if ($("#" + previewId).attr("id") !== undefined) {
        $("#" + previewId).remove();
    }
    if (("#" + inpElemId) !== undefined) {
        $("#" + inpElemId).remove();
    }

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var imageElem = $('<img>').attr({
                id: previewId,
                src: e.target.result,
                alt: 'Image Preview'
            });
            imageElem.css("height", "50px");
            imageElem.prependTo($(parentElem));

            $('<input>').attr({
                type: 'hidden',
                id: inpElemId,
                name: inpElemId,
                value: e.target.result
            }).appendTo($("#frmUpload"));
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$(document).ready(function() {

    $(document).on('click touchend', '.filebutton', function() {
        $(this).next().trigger('click');
    });

    // $(document).on('click', '#licenseFrontFile', function() {
    //     $.ajax({
    //         type: "POST",
    //         url: "indexb.php",
    //         data: {action: 3},
    //         cache: false,
    //         success: function(html) {
    //
    //         }
    //     });
    // });

    // new image is uploaded
    $(document).on('change', '#licenseFrontFileInput, #licenseBackFileInput, #insuranceFileInput', function() {
        var type = 1;
        if ($(this).attr("id") == "licenseBackFileInput") {
            type = 2;
        } else if ($(this).attr("id") == "insuranceFileInput") {
            type = 3;
        }

        // if (this.files[0].size <= 500000) { // Make sure the file size is small enough
        //     readURL(this, type);
        //
        //     if ($(this).attr("id") == "licenseFrontFileInput") {
        //         $("#licenseFrontSizeError.error_message").remove();
        //         $("#licenseFrontFile").removeClass("error_input");
        //     } else if ($(this).attr("id") == "licenseBackFileInput") {
        //         $("#licenseBackFileSizeError.error_message").remove();
        //         $("#licenseBackFile").removeClass("error_input");
        //     } else {
        //         $("#insuranceFileSizeError.error_message").remove();
        //         $("#insuranceFile").removeClass("error_input");
        //     }
        // } else {
        //     // error
        //     if ($(this).attr("id") == "licenseBackFileInput") {
        //         $("#licenseFrontGroup.inputUpload").append("<span class='error_message' id='licenseFrontSizeError' style='text-align: center; display: block;'>Image file size must be 500KB or less</span>");
        //         $("#licenseFrontFile").addClass("error_input");
        //     } else if ($(this).attr("id") == "licenseFrontFileInput") {
        //         $("#licenseBackGroup.inputUpload").append("<span class='error_message' id='licenseBackFileSizeError' style='text-align: center; display: block;'>Image file size must be 500KB or less</span>");
        //         $("#licenseBackFile").addClass("error_input");
        //     } else {
        //         $("#insuranceGroup.inputUpload").append("<span class='error_message' id='insuranceFileSizeError' style='text-align: center; display: block;'>Image file size must be 500KB or less</span>");
        //         $("#insuranceFile").addClass("error_input");
        //     }
        // }
        readURL(this, type);

        if ($(this).attr("id") == "licenseFrontFileInput") {
            $("#licenseFrontSizeError.error_message").remove();
            $("#licenseFrontFile").removeClass("error_input");

        } else if ($(this).attr("id") == "licenseBackFileInput") {
            $("#licenseBackFileSizeError.error_message").remove();
            $("#licenseBackFile").removeClass("error_input");

        } else {
            $("#insuranceFileSizeError.error_message").remove();
            $("#insuranceFile").removeClass("error_input");

        }
    });
});