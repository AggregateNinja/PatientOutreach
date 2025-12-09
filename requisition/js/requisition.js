function iframeLoaded() {

}

$(document).ready(function() {
    var orderId = $("#orderId").val();
    var userId = $("#userId").val();
    var ifrHeight = $(window).height() - 155;

    var urlReq = "/outreach/viewer.html?url=/requisition/indexb.php&action=4&orderId=" + orderId + "&id=" + userId + "&type=1&isReceipted=0&spinnerType=2&version=1#zoom=auto";
    var ifrReq = $('<iframe/>', {
        id: 'ifrViewerReq',
        name: 'ifrViewerReq',
        style: 'width: 100%; height: ' + ifrHeight + 'px; position:relative; display: inline; z-index: 1;',
        src: urlReq
    });
    var elemFrameContainerReq = $('#frameContainerReq');
    elemFrameContainerReq.append(ifrReq);

    var labelLoaded = false;
    var urlLabel = "/outreach/viewer.html?url=/requisition/indexb.php&action=1&orderId=" + orderId + "&spinnerType=2&numLabels=1#zoom=Fit";
    var ifrLabel = $('<iframe/>', {
        id:'ifrViewerLabel',
        name:'ifrViewerLabel',
        src: urlLabel,
        style:'width: 100%; height: ' + ifrHeight + 'px; z-index:1; position:relative;'
    });
    var elemFrameContainerLabel = $('#frameContainerLabel');
    elemFrameContainerLabel.append(ifrLabel);

    $('#ifrViewerLabel').load(function(){
        document.getElementById('ifrViewerLabel').contentWindow.document.addEventListener('pagerendered', function (evt) {
            setTimeout(function(){
                if (!labelLoaded) {
                    window.frames['ifrViewerLabel'].focus();
                    window.frames['ifrViewerLabel'].print();
                    labelLoaded = true;
                }
            }.bind(this), 1000);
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
                    location.replace("/register/");
                }
            }
        });
    });

    $("#results").click(function() {
        location.replace("/search/");
    });

});