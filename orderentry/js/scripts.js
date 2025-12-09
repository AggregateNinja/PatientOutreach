function selectCommonTest(chkCommonTest) {
    var aryTest = chkCommonTest.val().split("::");
    var testId = aryTest[0];
    var testType = aryTest[1];

    var num = chkCommonTest.parent().prev().prev().children().first().html();
    var name = chkCommonTest.parent().prev().children().first().html();

    var isPOC = 0;

    chkCommonTest.attr("title", "Click to remove this test from order."); // change the hover text

    $("#selectedCommonTestsContainer").append("<input type='hidden' name='selectedCommonTests[]' class='selectedCommonTests' id='" + testId + "' value='" + testId + ":" + testType + "' />");

    var style = "";
    var toggleTest = "";
    var baseTestClass = "";
    if (testType === "0") {
        style = "style='font-weight: bold;'";
        toggleTest = "<a href='javascript:void(0)' class='togglePanelTests' level='1' id='" + testId + "'><img src=\"../images/svg/folder2.svg\" alt=\"Bootstrap\" width=\"16\" height=\"16\" class=\"folder-close\"></a>";
        baseTestClass = " baseTest";
    } else {
        toggleTest = "<img src=\"../images/svg/file-earmark.svg\" alt=\"Bootstrap\" width=\"16\" height=\"16\">";
    }

    $("#selectedTestsSection").append(
        "<div class='form-row selectedTestRow'>" +
        "<div class='col'" + style + ">" +
        "<div class='form-row" + baseTestClass + "'>" +
        "<div class='col pad-left'>" + toggleTest + "</div>" +
        "<div class='col'>" + num +
        "<input type='hidden' name='selectedTests[]' id='" + testId + "' class='selectedTests' value='" + testId + "::" + isPOC + "::" + testType + "::" + num + "::" + name + "' />" +
        "</div>" +
        "<div class='col-7 text-left'>" + name + "</div>" +
        "</div>" +
        "</div>" +
        "</div>"
    );
}

$(document).ready(function() {

    var errCode = $("#errCode").val();
    var errMsg = $("#errMsg").val();
    if (errCode !== '' && errMsg !== '') {

        $("#exampleModalLabel").html("Error with Payment");
        $(".modal-body").html("Your payment was declined. Please check your payment information and try again.");
        $("#exampleModal").modal('show');
    }

    $("#logout").click(function() {

        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 2},
            cache: false,
            success: function(html) {
                if (html.trim() === '1') {
                    location.replace("/patients/login/");
                }
            }
        });
    });


    $("input[name='other']").click(function() {
        if ($(this).val() === '1') {
            $("#inputOtherSymptoms").prop("disabled", false);
        } else {
            $("#inputOtherSymptoms").val("");
            $("#inputOtherSymptoms").prop("disabled", true);
        }
    });

    $(".commonTests").click(function() {

        var chkCommonTest = $(this);

        var aryTest = $(this).val().split("::");
        var testId = aryTest[0];
        var testType = aryTest[1];


        if ($(this).prop("checked") == true) {
            var selectedTestsElems = $(".selectedTests");

            if (selectedTestsElems.length > 0) {
                var arySelectedTestIds = new Array();

                // build array of selected test ids
                var i = 0;
                selectedTestsElems.each(function() {
                    var aryTmpSelectedTests = $(this).val().split("::");
                    arySelectedTestIds[i] = aryTmpSelectedTests[0];
                    i++;
                });

                selectCommonTest(chkCommonTest);


            } else {
                selectCommonTest(chkCommonTest);
            }

        } else {
            $("#" + testId + ".selectedCommonTests").remove();
            $(this).attr("title", "Click to add this test to order."); // change the hover text

            // if ($("#selectedTestsSection").children().length === 2) {
            //     $("#selectedTestRowHeader").fadeOut(function() {
            //         $(this).remove();
            //     });
            // }
            $("#" + testId + ".selectedTests").parent().parent().parent().parent().fadeOut(function() {
                $(this).remove();
            });

        }
    });

    $(document).on('click', '.togglePanelTests', function() { // ------------------ Show/Hide the tests in a panel
        var id = $(this).attr("id");
        var level = 1;
        var rowElem = $(this).parent().parent().parent().parent();
        var toggleIcon = $(this).children().first();
        if ($(this).attr('level') !== undefined) {
            level = $(this).attr('level');
            rowElem = $(this).parent().parent().parent();
        }

        $.ajax({
            type: "POST",
            url: "liveSearch.php",
            data: {id: id, searchType: 1, level: level},
            cache: false,
            dataType: 'html',
            success: function(html) {
                if (toggleIcon.attr('class') === "folder-open") {
                    if (toggleIcon.parent().attr("level") === '2') {
                        toggleIcon.parent().parent().parent().parent().children().each(function() {
                            if ($(this).attr('class') !== "row panelTestRow baseTest") {
                                $(this).remove();
                            }
                        });

                    } else {

                        toggleIcon.parent().parent().parent().parent().children().each(function() {
                            //alert($(this).toString());
                            if ($(this).attr('class') !== "form-row baseTest") {
                                $(this).remove();
                            }
                        });
                    }

                    toggleIcon.attr('class', 'folder-close');
                    toggleIcon.attr('src', '../images/svg/folder2.svg');
                } else {

                    rowElem.append(html);
                    toggleIcon.attr('class', 'folder-open');
                    toggleIcon.attr('src', '../images/svg/folder2-open.svg');

                    // $(document).find(".panelTestRow").each(function() {
                    //     $(this).css('color', fontColor);
                    // })

                }
            }
        });
    });


});