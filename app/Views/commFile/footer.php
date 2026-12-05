</div>
<!--end switcher-->
<link rel="stylesheet" href="assets/css/dark-theme-overrides.css" />
<!-- Bootstrap JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="assets/plugins/chartjs/js/chart.js"></script>

<script src="pages_js/common_js/commonMastarFun.js"></script>
<?php echo view('commFile/workflowSettingsScript'); ?>
<!-- <script src="assets/js/index.js"></script> -->

<!-- Notification -->
<script src="assets/plugins/notifications/js/lobibox.min.js"></script>
<!-- <script src="assets/js/index.js"></script> -->
<script src="app-assets/js/datepicker/daterange-picker/moment.min.js"></script>
<script src="app-assets/js/datepicker/daterange-picker/daterangepicker.js"></script>
<!-- Select 2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!--app JS-->
<script src="assets/js/app.js"></script>
<!-- flatpicker -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<!-- Cropper.js (Item Master image crop / rotate / resize) -->
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
    // addLeadingZero / itemCodeDisplay live in commonMastarFun.js — do not wrap
    // them here (that caused itemCodeDisplay ↔ addLeadingZero infinite recursion).
    $(document)
        .ajaxStart(function() {
            $('.overlay').removeClass('noneGroup');
        })
        .ajaxStop(function() {
            $('.overlay').addClass("noneGroup");
        })
        .ajaxError(function() {
            showNotification("Opps! Something Went Wrong! Ajax Failed! Try Again", "error");
            $('.overlay').addClass("noneGroup");
        });

    function showNotification(message, type) {
        if (type == 'danger') {
            type = 'error';
        }
        Lobibox.notify(type, {
            size: 'mini',
            rounded: true,
            sound: false, // Disable sound for this example
            delay: 4000, // 2 seconds delay
            msg: message,
            position: 'top right',
        });
    }

    $(function() {
        $(".modal").modal(), $("#modal3").modal("open"), $("#modal3").modal("close")
    });

    // $(document).ready(function() {
    //     const thead = document.querySelector('thead.sticky');
    //     const tableParent = thead.parentElement.parentElement;
    //     thead.style.position = 'sticky';
    //     thead.style.top = '60px';
    //     thead.style.left = '0px';
    //     thead.style.zIndex = '10';
    //     thead.style.backgroundColor = 'white';
    //     tableParent.style.overflow = 'visible';
    //     const data = {
    //         theadPosition: window.getComputedStyle(thead).position,
    //         theadTop: window.getComputedStyle(thead).top,
    //         theadLeft: window.getComputedStyle(thead).left,
    //         theadZIndex: window.getComputedStyle(thead).zIndex,
    //         theadBackgroundColor: window.getComputedStyle(thead).backgroundColor,
    //         tableParentOverflow: window.getComputedStyle(tableParent).overflow
    //     };
    // })
</script>
<script src="assets/qr/html5-qrcode.min.js"></script>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script>
    //---------------Qr Scanner
    var scanerDiv = '<div style="width:100%;max-width:500px;" id="reader"></div>';
    var butDiv = '<input type="button" value="Open QR Scanner" class="qrScanBtn btn btn-primary btn-sm">';
    // Initialize-------------------------------------------------------
    function onScanSuccess(decodedText, decodedResult) {
        if (decodedText != '') {
            html5QrcodeScanner.clear();
            $('#divQrScanner').html(butDiv);
            getAjaxForDetail(decodedText);
        }
    }

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
            fps: 10,
            qrbox: 250
        });

    // Handle scan failure -------------------------------------------------------------------------
    // html5QrcodeScanner.render(onScanSuccess, onScanError);
    $(document).on('click', '.manualSubmition', function() {
        var manualpiecId = $('#pcItemId').val();
        html5QrcodeScanner.clear();
        $('#divQrScanner').html(butDiv);
        getAjaxForDetail(manualpiecId);
    })
    //--------------------------------

    $(document).on('click', '.qrScanBtn', function() {
        $('#divQrScanner').html(scanerDiv);
        $('#pieceResultMaster').html('');

        html5QrcodeScanner.render(onScanSuccess);
    })

    // Open Qr Scanner Screen-------------------
    $(document).on('click', '.qrScanner', function() {
        // add non to all mian div
        $('.commanClassDivMain').addClass('diplaynone');
        // remove non from cusmer div 
        $('#qrScannerDiv').removeClass('diplaynone');
        $('#divQrScanner').html(scanerDiv);
        $('#pieceResultMaster').html('');
        html5QrcodeScanner.render(onScanSuccess);
    })
    $(document).on('click', '.closeqrScanner', function() {
        // add non to all mian div
        $('.commanClassDivMain').addClass('diplaynone');
        // remove non from cusmer div 
        $('#mainDiv').removeClass('diplaynone');
        html5QrcodeScanner.clear();
        $('#divQrScanner').html(butDiv);
    })

    $(document).on('hidden.bs.modal', '.modal', function() {
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear();
            $('#divQrScanner').html(butDiv);
        }
    });

    $(document).on('change', '#flexSwitchCheckDefault1', function() {
        if ($(this).is(':checked')) {
            $('#pcItemId').prop('placeholder', 'Roll No');
        } else {
            $('#pcItemId').prop('placeholder', 'Item code or ST/id');
        }
    });
    if (!$('#flexSwitchCheckDefault1').is(':checked')) {
        $('#pcItemId').prop('placeholder', 'Item code or ST/id');
    }

    function getAjaxForDetail(pcItemId, forceItemMode) {
        var isRoll = forceItemMode ? 0 : ($('#flexSwitchCheckDefault1').is(':checked') ? 1 : 0);
        if (forceItemMode) {
            $('#flexSwitchCheckDefault1').prop('checked', false);
            $('#pcItemId').prop('placeholder', 'Item code or ST/id');
        }
        $('#pcItemId').val(pcItemId);
        $.ajax({
            url: 'getQrBasedItemPcDataAjax',
            type: 'POST',
            data: {
                pcItemId: pcItemId,
                isRoll: isRoll
            },
            success: function(response) {
                $('#scanOutput').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                showNotification("Failed to fetch details. Please try again.", "error");
            }
        });
    }

    // Article → Shade chips inside scanner result
    $(document).on('click', '.qr-shade-chip', function() {
        var code = $(this).data('scan-code') || ('ST/' + $(this).data('item-id'));
        getAjaxForDetail(code, true);
    });
    $(document).on('click', '.showTransactionHistory', function() {
        var button = $(this);
        var itemId = button.data('item');

        if (!itemId) {
            showNotification("Item ID is missing.", "error");
            return;
        }

        // Disable button and show spinner
        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');

        $.ajax({
            url: 'getTransactionHistory', // Replace with your server endpoint
            type: 'POST',
            data: {
                itemId: itemId
            },
            success: function(response) {
                // Handle success response
                $('#transactionHistoryContainer').html(response); // Update the container with the response
                showNotification("Transaction history loaded successfully.", "success");
            },
            error: function(xhr, status, error) {
                // Handle error response
                console.error('Error:', error);
                showNotification("Failed to load transaction history. Please try again.", "error");
            },
            complete: function() {
                // Re-enable button and restore text
                button.prop('disabled', false).html('See History');
            }
        });
    });
    window.openProformaWindow = function(element) {
        var proId = $(element).data('proid');
        if (!proId) {
            showNotification("Proforma ID is missing.", "error");
            return;
        }

        // Create a form dynamically
        var form = $('<form>', {
            action: 'managePerformaInvoice', // Replace with your server endpoint
            method: 'POST',
            target: '_blank' // Open in a new tab
        });

        // Add the proId as a hidden input
        $('<input>', {
            type: 'hidden',
            name: 'proId',
            value: proId
        }).appendTo(form);

        // Append the form to the body and submit it
        form.appendTo('body').submit().remove();
    };
</script>
<script>
    $(document).ready(function() {
        const overlay = $('<div>', {
            id: 'imageOverlay'
        }).html(`
            <button id="closeOverlay">×</button>
            <img src="" alt="Full Preview" style="transform: scale(1);">
        `).appendTo('body');

        const overlayImage = overlay.find('img');
        const closeBtn = $('#closeOverlay');
        let scale = 1;
        let startDistance = 0;

        $(document).on('click', '.fullscreen-preview', function() {
            overlayImage.attr('src', $(this).attr('src'));
            overlay.css('display', 'flex');
            scale = 1; // Reset zoom scale
            overlayImage.css('transform', `scale(${scale})`);
        });

        closeBtn.on('click', function() {
            overlay.css('display', 'none');
            overlayImage.attr('src', ''); // Clear the image source when closing
        });

        // Optional: Close on clicking outside the image
        overlay.on('click', function(e) {
            if (!$(e.target).is(overlayImage) && !$(e.target).is(closeBtn)) {
                overlay.css('display', 'none');
                overlayImage.attr('src', ''); // Clear the image source when closing
            }
        });

        // Zoom in and out functionality for mouse
        overlay.on('wheel', function(e) {
            e.preventDefault();
            if (e.originalEvent.deltaY < 0) {
                // Zoom in
                scale += 0.1;
            } else {
                // Zoom out
                scale = Math.max(0.1, scale - 0.1); // Prevent scaling below 0.1
            }
            overlayImage.css('transform', `scale(${scale})`);
        });

        // Zoom in and out functionality for touch (pinch gesture)
        overlayImage.on('touchstart', function(e) {
            if (e.touches.length === 2) {
                startDistance = getDistance(e.touches[0], e.touches[1]);
            }
        });

        overlayImage.on('touchmove', function(e) {
            if (e.touches.length === 2) {
                e.preventDefault();
                const currentDistance = getDistance(e.touches[0], e.touches[1]);
                if (startDistance) {
                    const zoomFactor = currentDistance / startDistance;
                    scale = Math.max(0.1, scale * zoomFactor); // Prevent scaling below 0.1
                    overlayImage.css('transform', `scale(${scale})`);
                    startDistance = currentDistance; // Update start distance
                }
            }
        });

        function getDistance(touch1, touch2) {
            const dx = touch2.pageX - touch1.pageX;
            const dy = touch2.pageY - touch1.pageY;
            return Math.sqrt(dx * dx + dy * dy);
        }
    });
</script>
<?php
if (strpos($_SERVER['REQUEST_URI'], 'ledgerReport') == false) {
    echo view('Reports/ledgerReportModal');
}
?>
</body>

</html>