2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>

<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0"> <?php echo  $userData->menuRemark; ?></h5>


                </div>
            </div>
            <div class="card-body">
                <div class="row" id='reportNavbar'>
                    <div class="col col-lg-2">
                        <div id="qrScannerDiv" class="commanClassDivMain diplaynone">
                            <div style="width:100%;">
                                <button style="float:right;" type="button" class="closeqrScanner btn-floating btn-small" data-dismiss="modal">&times;</button>
                                <h6 class="modal-title">Scan for quality check</h6>
                            </div>
                            <div id="divQrScanner">
                                <div style="width:100%;max-width:500px;" id="   "></div>
                                <div class="py-2">
                                    <input type="text" id="piecId" class="py-2" placeholder="Piece No">
                                    <input type="button" value="Submit" class="py-2 btn btn-primary manualSubmition">
                                </div>
                            </div>
                            <form id="qcApprovalStiching">
                                <div id="pieceResultMaster"></div>
                                <input type="submit" id="submitQcFormBtnForQrForm" style="display:none;">
                            </form>
                            <!-- </div> -->
                        </div>
                    </div>
                    <div class="col col-lg-2">
                    </div>
                    <div class="col col-lg-1">
                        <?php
                        if ($userData->mapped_excess >= 2) {
                            echo '<button type="submit" id="getReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">Print ' . $userData->menuRemark . '</button>';
                        }
                        ?>
                    </div>

                    <div class="table-responsive">
                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">


                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
</div>

<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="/app-assets/js/qr/html5-qrcode.min.js"></script>


<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    //---------------Qr Scanner
    // QR Scanner Initialization


    $(document).on('click', '.closeqrScanner', closeQrScanner);
    var scanerDiv = '<div style="width:100%;max-width:500px;" id="reader"></div>';
    var butDiv = '<input type="button" value="Open QR Scanner" class="qrScanBtn">';
    var manInput = '<div class="py-2"><input type="number" id="piecId" class="py-2" placeholder="Piece No"><input type="button" value="Submit" class="py-2 btn btn-primary manualSubmition"></div>';
    // Initialize-------------------------------------------------------
    function onScanSuccess(decodedText, decodedResult) {
        // Handle on success condition with the decoded text or result.
        //  console.log(`Scan result: ${decodedText}`, decodedResult);
        if (decodedText != '') {
            html5QrcodeScanner.clear();
            $('#divQrScanner').html(butDiv);
            getCurrentJobApprovalPendigDraftTrail(decodedText);
        }
        //Stop scanning after the code is scanned-----------------------------------------------
        // html5QrcodeScanner.clear();
        // ^ this will stop the scanner (video feed) and clear the scan area.
    }

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", {
            fps: 10,
            qrbox: 250
        });
    //  html5QrcodeScanner.render(onScanSuccess);
    // Handle scan failure -------------------------------------------------------------------------
    // html5QrcodeScanner.render(onScanSuccess, onScanError);
    // Manual User Regsitration 
    $(document).on('click', '.manualSubmition', function() {
        var manualpiecId = $('#piecId').val();
        html5QrcodeScanner.clear();
        $('#divQrScanner').html(butDiv);
        getCurrentJobApprovalPendigDraftTrail(manualpiecId);
    })
    //--------------------------------

    $(document).on('click', '.qrScanBtn', function() {
        $('#divQrScanner').html(scanerDiv);
        $('#divQrScanner').append(manInput);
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
        $('#divQrScanner').append(manInput);
        $('#pieceResultMaster').html('');
        html5QrcodeScanner.render(onScanSuccess);
    })
    $(document).on('click', '.closeqrScanner', function() {
        // add non to all mian div
        $('.commanClassDivMain').addClass('diplaynone');
        // remove non from cusmer div 
        $('#mainDiv').removeClass('diplaynone');
        $('#sendConfirmBtn').removeClass('diplaynone');
        html5QrcodeScanner.clear();
        $('#divQrScanner').html(butDiv);
    })
</script>