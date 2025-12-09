function iframeLoaded() {
    $("#printLabelsOverlay").fadeOut("fast", function() {
        $("#printLoading").css("display", "none");

        $("#overlay").css("display", "none");

        $("#ifrViewer2").remove();
        $("#printLabels").data('submitted', 0);
    });
}
$(document).ready(function() {
    var id = $("#orderId").val();
    //var reportType = $("#reportType").val();
    var reportType = 2;
    var userId = $("#userId").val();
    var y = $("#y").val();
    var z = $("#z").val();

    if (id === '') {
        $("#frameContainer").html("Your test sample is currently being processed by the lab. Please check back at a later date.");
    } else {
        var ifrHeight = $(window).height() - 155;
        $(function(){
            var url = "/outreach/viewer.html?url=/results/indexb.php&action=1&orderId=" + id + "&reportType=" + reportType + "&userId=" + userId + "&spinnerType=2&y=" + y + "&z=" + z + "#zoom=auto";

            console.log(url);

            var ifr=$('<iframe/>', {
                id:'ifrViewer',
                src: url,
                style:'width: 100%; height: ' + ifrHeight + 'px; z-index:1; position:relative;'
            });
            var elemFrameContainer = $('#frameContainer');
            elemFrameContainer.append(ifr);
        });
    }

    $("#logout").click(function() {
        $.ajax({
            type: "POST",
            url: "indexb.php",
            data: {action: 2},
            cache: false,
            success: function(html) {
                if (html === '1') {
                    location.replace("/login/");
                }
            }
        });
    });

});