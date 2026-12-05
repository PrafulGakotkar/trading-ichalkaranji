<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    #poPreviewDiv [class^="col-"] {
        border: 1px solid gray;
        border-radius: 3px;
        padding: 5px;
        /* Optional: add padding for a better appearance */
        margin-bottom: 1px;
        /* Optional: spacing between elements */
    }

    #poPreviewDiv .row {
        --bs-gutter-x: 0rem;
    }

    .location-input {
        display: flex;
        justify-content: space-between;
    }
</style>
<div class="modal fade" id="editRollLength" tabindex="-1" aria-labelledby="editRollLengthLabel" aria-modal="true" style="z-index: 1064;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background-color: antiquewhite;">
            <div class="row">
                <div class="col-2  py-2 px-3" id="roll_no_verify"></div>
                <div class="col-2 px-0">
                    <input type="number" class="form-control" name="roll_qty_verify" id="roll_qty_verify" placeholder="Measure Length">
                    <input type="hidden" name="roll_id_verify" id="roll_id_verify">
                    <input type="hidden" name="inw_id_verify" id="inw_id_verify">
                </div>
                <div class="col-2 px-0">
                    <input type="text" class="form-control" name="roll_fold_len_verify" id="roll_fold_len_verify" placeholder="fold Length">
                </div>
                <div class="col-2 px-0">
                    <input type="number" class="form-control" name="roll_net_wt_verify" id="roll_net_wt_verify" placeholder="Net Weight">
                </div>
                <div class="col-2 px-0">
                    <input type="number" class="form-control" name="roll_gross_wt_verify" id="roll_gross_wt_verify" placeholder="Gross Weight">
                </div>
                <div class="col-2" style="display: flex;align-items: center;justify-content: space-around;">
                    <div class="form-check form-check-warning">
                        <input class="form-check-input" type="checkbox" value="" id="roll_sample_status" checked="">
                    </div>
                    <button type="button" class="btn btn-primary btn-sm subEditRollLength"><i class="fadeIn animated bx bx-subdirectory-left"></i></button>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="rejectionModal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true" style="z-index: 1056;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header  pt-2">
                <h5 class="modal-title">Reason for Purchase Rejection
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="addCustomer">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <label class="form-label" for="item_group_id">Reason<sup>*</sup></label>
                            <textarea class="form-control" name="rejectionReason" id="rejectionReason" placeholder="Mention Reason for rejection" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="rejectionBtnWithRemark">Submit</button>
                <button type="button" class="btn btn-primary modal-action modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="poPreviewModal" tabindex="-1" aria-labelledby="poPreviewModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Purchase Entry Preview
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12" id="poPreviewDiv">
                    </div>
                    <div class="col-lg-12 col-md-12 col-12">

                        <input type="hidden" name="inw_id" id="inw_id">
                        <button type="button" class="btn btn-sm btn-success approvePurchase">Approve</button>
                        <button type="button" data-sendMail="approveAndMailPurchase" class="btn btn-sm btn-info approvePurchase">Approve and Mail</button>
                        <button type="button" class="btn btn-sm btn-danger rejectPurchase">Reject</button>
                        <span id="shortBtnDiv"></span>
                        <button type="button" class="btn btn-sm btn-outline-dark previewPrintRollStickers" title="Print roll stickers for this purchase">
                            <i class="bx bx-barcode"></i> Print Roll Stickers
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary previewPrintItemStickers" title="Print Item QR stickers for articles on this purchase">
                            <i class="bx bx-qr"></i> Print Item Stickers
                        </button>
                        <hr>
                        <span id="rejectionDiv"></span>
                    </div>
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <form id="invoiceForm">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='9'>
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search PO No/ Client Name from Loaded List.....">
                                            </td>
                                            <td colspan='3'>
                                                <select class="form-control" name="listLimit" id="listLimit">
                                                    <option value="20">20</option>
                                                    <option value="60">60</option>
                                                    <option value="100">100</option>
                                                    <option value="250">250</option>
                                                    <option value="50">500</option>
                                                    <option value="">All</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Purchase No</th>
                                            <th>Entry Date</th>
                                            <th>Supplier</th>
                                            <th>Agent</th>
                                            <th>Status</th>
                                            <th>No of Items</th>
                                            <th>No of Pcs</th>
                                            <th>Amount</th>
                                            <th>Added By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="purchaseListView">
                                        <tr>
                                            <td colspan='11'><i class='bx bx-loader-alt bx-spin'></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                </div>
            </div>
        </form>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<?php echo view('commComponents/purchaseConfirmPrintModal'); ?>
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // ----------------------------- PO List to view
    let purchaseListJson, inwardStatusArray, locationListArray;
    getListOfPurchase();
    $(document).on('change', '#listLimit,#inwardStatusType', function() {
        getListOfPurchase();
    })

    function getListOfPurchase() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Limit of entry to render
        $('#purchaseListView').html('<tr><td colspan="11">' + spinner + '</td></tr>');
        $.ajax({
            url: 'getListOfPurchaseForApprovalAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                purchaseListJson = response.purchaseList;
                inwardStatusArray = response.inwardStatus;
                locationListArray = response.locationList;

                loadListOfPurchase();
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('keyup', '#searchText', function() {
        loadListOfPurchase();
    })

    function loadListOfPurchase() {
        $('#purchaseListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? purchaseListJson : purchaseListJson.filter(el => {
            const inwNo = (typeof el.inw_no === 'string') ? el.inw_no.toLowerCase() : '';
            const clientName = (typeof el.clientName === 'string') ? el.clientName.toLowerCase() : '';
            return inwNo.includes(searchText.toLowerCase()) || clientName.includes(searchText.toLowerCase());
        });
        let outputPurchaseList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let viewPurchaseBtn = `<button type="button" data-inwId="${value.inw_id}" id="edit${value.inw_id}" class="btn btn-sm btn-primary viewPurchaseBtn" data-id="1"><i class="fadeIn animated bx bx-expand"></i></button>`;
            let printBtnPurchase = `<button type="button" data-inwId="${value.inw_id}" id="print${value.inw_id}" class="btn btn-sm btn-primary printBtnPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            var actBtnPo =
                (accessType >= 4 ? ` ${viewPurchaseBtn}  ${printBtnPurchase}` : accessType >= 3 ? ` ${viewPurchaseBtn} ${printBtnPurchase}` :
                    accessType >= 1 ? printBtnPurchase : "-");



            outputPurchaseList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.inw_no}</td>
                                <td>${value.inw_date}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName : 'NULL'}</td>
                                <td>${inwardStatusArray[value.inw_status]}</td>
                                <td>${value.itemCount}  </td>
                                <td>${value.pcsCount}  </td>
                                <td> ₹ ${value.inw_total}  </td>
                                <td>${value.addedName}</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPurchaseList += `<tr><td colspan="11">No Data</td> </tr>`;
        }
        $('#purchaseListView').append(outputPurchaseList);
    }
    // --------------------------------------Action Btn
    $(document).on('click', '.viewPurchaseBtn', function() {
        let inwId = $(this).attr('data-inwId');
        getPurchaseDataToPreview(inwId);
    })

    $(document).on('click', '.printBtnPurchase', function() {
        let inwId = $(this).attr('data-inwId');
        printInvoice(inwId);
        $('#print' + inwId).html(spinner).prop('disabled', true);

    })

    function printInvoice(invoiceId) {
        $.ajax({
            url: '/pePrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + invoiceId).html('<i class="bx bx-printer" ></i>').prop('disabled', false);
            }
        });
    }

    function PrintElem(data) {
        var mywindow = window.open('', 'PRINT', 'height=600,width=900');
        mywindow.document.write(data);
        mywindow.document.close(); // necessary for IE >= 10
        mywindow.focus(); // necessary for IE >= 10*/

        // Wait for all images in the data to load before printing
        var images = mywindow.document.images;
        var totalImages = images.length;
        var loadedImages = 0;

        if (totalImages === 0) {
            mywindow.print();
            return true;
        }
        for (var i = 0; i < totalImages; i++) {
            images[i].onload = function() {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
            images[i].onerror = function() {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
        }
    }

    let selectedPurchaseInvoiceDataJson, selectedPurchaseItemData, selectedPurchaseRollData;

    function getPurchaseDataToPreview(inwId) {
        $('#edit' + inwId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getDetailsOfPurchaseEntryForVerification', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: inwId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + inwId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                selectedPurchaseInvoiceDataJson = response.invoiceData;
                selectedPurchaseItemData = response.itemData;
                selectedPurchaseRollData = response.rollData;
                loadPurchaseDataToPreview();
                $("#poPreviewModal").modal("show");
            },
            error: function(xhr, status, error) {
                $('#edit' + inwId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function loadPurchaseDataToPreview() {
        // Store current input values before rendering
        storeInputValues();
        let poHtml = '';
        // load Item Data
        idForItem = 1;
        poHtml += `<div class="row">
                        <div class="col-3">Purchase No : ${selectedPurchaseInvoiceDataJson.inw_no}</div>
                        <div class="col-3">Purchase Date : ${selectedPurchaseInvoiceDataJson.inw_date}</div>
                        <div class="col-3">Ref Doc : ${selectedPurchaseInvoiceDataJson.inw_ref_doc}</div>
                        <div class="col-3">Ref Doc Date : ${selectedPurchaseInvoiceDataJson.inw_ref_date}</div>
                        <div class="col-6">Supplier : ${selectedPurchaseInvoiceDataJson.suppName}</div>
                        <div class="col-6">Agent : ${selectedPurchaseInvoiceDataJson.agentName}</div>
                        <div class="col-12">Remark : ${selectedPurchaseInvoiceDataJson.inw_remark}</div>
                   </div>
                   <hr style="margin: 4px 0px;">
                   <div class="row">`;
        let itCnt = 1;
        let totalPcCnt = 0;
        let verifiedCnt = 0;
        let originalLength = 0;
        let verifiedLength = 0;
        let totalLength = 0;
        $.each(selectedPurchaseItemData, function(ind, val) {
            // roll_location
            let rollCnt = 1;
            poHtml += `<div class="col-12">${itCnt}) <b>Item:</b> ${addLeadingZero(val.item_id)} - ${val.item_name}  - <b>Qty:</b> ${val.init_qty} ${val.uni_code} - <b>No of Pcs:</b> ${val.init_no_pcs} , <input type="text" class="form-control roll_location_comm" style="float:right;    width: min-content;" placeholder="Common Rack Location" data-itemid="${val.init_item_id}"> 
            <br> Fabric Details: ${val.item_yarn} - ${val.item_count} - ${val.item_construction} - ${val.item_color} - ${val.item_width} - ${val.item_waving} - ${val.item_pattern} - ${val.item_type} 
            <br><b> Remark:</b> ${val.init_remark} <div class="row">`;
            totalLength = parseFloat(totalLength) + parseFloat(val.init_qty);

            $.each(selectedPurchaseRollData, function(index, value) {
                if (val.init_item_id == value.iirm_item_id) {
                    poHtml += `<div class="col-12 location-input"><div>${itCnt}.${rollCnt}) ${value.roll_no} - ${ value.trv_roll_org_lenght && parseFloat(value.trv_roll_org_lenght) != parseFloat(value.roll_qty) ? '<del>'+value.trv_roll_org_lenght+'</del>': ''} ${value.roll_qty} ${val.uni_code} (${value.roll_gross_wt>0 ? value.roll_gross_wt: ''}/${ value.roll_net_wt>0 ? value.roll_net_wt: ''}) ${ value.roll_fold_len }  ${ value.roll_remark ? ' - '+value.roll_remark: ''} ${ value.roll_sample==1 ? ' <span class="badge bg-primary">s</span> ': ''}  </div> <input type="hidden" class="roll_id" name="roll_id[]" id="roll_id${value.roll_id}" value="${value.roll_id}">  <input type="text" class="form-control roll_location roll_loc_com${val.init_item_id}" name="roll_location[]" id="roll_location${value.roll_id}" value="${value.roll_location}" style="width: 20%;" placeholder="Rack Location">  <button type="button" class="btn btn-sm ${value.trv_roll_org_lenght ? 'btn-warning':'btn-primary'} editRollLength" id="editRollBtn${value.roll_id}" style="float:right;" data-rollId="${value.roll_id}"  data-rollNo ="${value.roll_no}" data-inwId="${selectedPurchaseInvoiceDataJson.inw_id}" data-rollSample="${value.roll_sample}"><i class="fadeIn animated bx bx-log-in"></i></button></div>`;
                    rollCnt++;
                    verifiedCnt = value.trv_roll_org_lenght ? verifiedCnt + 1 : verifiedCnt;
                    originalLength = value.trv_roll_org_lenght ? parseFloat(value.trv_roll_org_lenght) + parseFloat(originalLength) : originalLength;
                    verifiedLength = value.trv_roll_org_lenght ? parseFloat(value.roll_qty) + parseFloat(verifiedLength) : verifiedLength;
                    totalPcCnt = parseFloat(totalPcCnt) + 1;
                }
            })
            poHtml += `</div></div>`;
            itCnt++;
        })
        let diffQty = (parseFloat(verifiedLength) - parseFloat(originalLength));
        let perDiffQty = parseFloat(diffQty) / parseFloat(originalLength) * 100;
        poHtml += `<div class="col-12"><b>Total Pcs:</b>${totalPcCnt} | <b>Checked Pcs:</b>${verifiedCnt} | <b>Total Qty:</b>${totalLength} </div> `;
        poHtml += `<div class="col-12"><b>Qty Checked:</b>${originalLength} | <b>Verified Qty:</b>${verifiedLength} | <b>Difference:</b>(${diffQty.toFixed(3)})  | <b>% Diff:</b>(${perDiffQty.toFixed(3)} %)</div> `;
        if (perDiffQty <= -1) {
            $('#shortBtnDiv').html('<button type="button" class="btn btn-sm btn-warning approveShortPurchase">Approve With Short Qty</button>');
        } else {
            $('#shortBtnDiv').html('');
        }
        poHtml += `</div> `;
        $('#poPreviewDiv').html(poHtml);
        $('#inw_id').val(selectedPurchaseInvoiceDataJson.inw_id);
        // Restore input values after rendering
        restoreInputValues();
    }

    function previewMatIdsFromItems() {
        var matIds = [];
        $.each(selectedPurchaseItemData || [], function (_i, row) {
            var mid = parseInt(row.init_mat_id || row.item_id || 0, 10);
            if (mid && matIds.indexOf(mid) === -1) {
                matIds.push(mid);
            }
        });
        return matIds;
    }

    $(document).on('click', '.previewPrintRollStickers', function () {
        var inwId = $('#inw_id').val() || (selectedPurchaseInvoiceDataJson && selectedPurchaseInvoiceDataJson.inw_id);
        if (!inwId) {
            showNotification('Open a purchase preview first.', 'warning');
            return;
        }
        var st = parseInt(
            (selectedPurchaseInvoiceDataJson && selectedPurchaseInvoiceDataJson.inw_status) || 0,
            10
        );
        // Roll PDF needs approved / activated stock; still allow attempt after note
        if (st !== 3 && st !== 4 && typeof showNotification === 'function') {
            showNotification('Roll stickers print best after Approve (stock activated). Trying anyway…', 'warning');
        }
        if (typeof PurchaseConfirmPrint !== 'undefined' && PurchaseConfirmPrint.openRollStickerPrint) {
            PurchaseConfirmPrint.openRollStickerPrint(inwId);
        } else {
            showNotification('Print helper not loaded.', 'danger');
        }
    });

    $(document).on('click', '.previewPrintItemStickers', function () {
        var matIds = previewMatIdsFromItems();
        if (!matIds.length) {
            showNotification('No items found to print stickers.', 'warning');
            return;
        }
        if (typeof PurchaseConfirmPrint !== 'undefined' && PurchaseConfirmPrint.openItemStickerPrint) {
            PurchaseConfirmPrint.openItemStickerPrint(matIds);
        } else {
            showNotification('Print helper not loaded.', 'danger');
        }
    });

    // edit length functionality -----------------------------
    $(document).on('click', '.editRollLength', function() {
        let rollIdToLength = $(this).attr('data-rollId');
        let rollNoToLength = $(this).attr('data-rollNo');
        let inwIdToLength = $(this).attr('data-inwId');
        let rollSample = $(this).attr('data-rollSample');
        if (rollSample == 1) {
            $('#roll_sample_status').prop('checked', true);
        } else {
            $('#roll_sample_status').prop('checked', false);
        }
        $('#roll_qty_verify').val('');
        $('#roll_net_wt_verify').val('');
        $('#roll_fold_len_verify').val('');
        $('#roll_gross_wt_verify').val('');
        $('#roll_id_verify').val(rollIdToLength);
        $('#inw_id_verify').val(inwIdToLength);
        $('#roll_no_verify').html(rollNoToLength);
        $('.subEditRollLength').html('<i class="fadeIn animated bx bx-subdirectory-left"></i>').prop('disabled', false);
        $("#editRollLength").modal("show");
    })
    $(document).on('click', '.subEditRollLength', function() {
        let rollId = $('#roll_id_verify').val();
        let rollQty = $('#roll_qty_verify').val();
        let inw_id = $('#inw_id_verify').val();
        let netWt = $('#roll_net_wt_verify').val();
        let foldLen = $('#roll_fold_len_verify').val();
        let grossWt = $('#roll_gross_wt_verify').val();
        let roll_sample_status = $('#roll_sample_status').is(':checked') ? 1 : 0;
        if (rollQty > 0) {
            updateRollQuantity(inw_id, rollId, rollQty, netWt, grossWt, roll_sample_status, foldLen);
        } else {
            showNotification('Please provide value of measured quantity.', 'error');
        }
    })

    function updateRollQuantity(inw_id, rollId, rollQty, netWt, grossWt, roll_sample_status, foldLen) {
        var user_id = $('#user_id').val();
        $('.subEditRollLength').html(spinner).prop('disabled', true);
        $.ajax({
            url: 'updateRollQuantityOnVerificationAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inw_id: inw_id,
                rollId: rollId,
                rollQty: rollQty,
                user_id: user_id,
                netWt: netWt,
                grossWt: grossWt,
                foldLen: foldLen,
                roll_sample_status: roll_sample_status,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                if (response.status == 200) {
                    selectedPurchaseInvoiceDataJson = response.invoiceData;
                    selectedPurchaseItemData = response.itemData;
                    selectedPurchaseRollData = response.rollData;
                    loadPurchaseDataToPreview();
                    $("#editRollLength").modal("hide");
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                    $('.subEditRollLength').html('<i class="fadeIn animated bx bx-subdirectory-left"></i>').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                $('.subEditRollLength').html('<i class="fadeIn animated bx bx-subdirectory-left"></i>').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }


// Net Weight Calculation for Purchase Approval
$(document).on('click', '.editRollLength', function() {
    calculateNetWeightForApproval();
});
$(document).on('change blur', '.roll_qty_verify, .roll_fold_len_verify', function() {
    calculateNetWeightForApproval();
});

function calculateNetWeightForApproval() {
    const rollQty = parseFloat($('#roll_qty_verify').val()) || 0;
    const rollFoldLength = parseFloat($('#roll_fold_len_verify').val()) || 0;

    if (rollQty > 0 && rollFoldLength > 0) {
        // Assuming a standard weight factor for calculation
        const weightFactor = 0.5; // Example factor, adjust as needed
        const netWeight = rollQty * rollFoldLength * weightFactor;

        $('#roll_net_wt_verify').val(netWeight.toFixed(3));
    } else {
        $('#roll_net_wt_verify').val('');
    }
}

    //  Common Location Functionality
    // Attach input event to the location fields
    $(document).on("input", ".roll_location_comm, .roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val().toLowerCase();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        suggestionsContainer.empty(); // Clear previous suggestions

        if ($.trim(inputValue) === "") return;

        // Filter the locationListArray for matches
        const matches = locationListArray.filter((loc) =>
            loc.loc_name.toLowerCase().includes(inputValue)
        );

        // Append matching suggestions to the suggestions container
        matches.forEach((match, index) => {
            const suggestionItem = $(`<div class="suggestion-item" data-index="${index}">${match.loc_name}</div>`);
            suggestionItem.css({
                cursor: "pointer",
                padding: "5px",
                border: "1px solid #ccc",
                backgroundColor: "#fff",
            });

            // On click, set the input value, clear suggestions
            suggestionItem.on("mousedown", function() {
                inputField.val(match.loc_name);
                suggestionsContainer.empty();
            });

            suggestionsContainer.append(suggestionItem);
        });

        // Add keyboard navigation support
        let selectedIndex = -1;

        inputField.off("keydown").on("keydown", function(e) {
            const suggestionItems = suggestionsContainer.find(".suggestion-item");

            if (e.key === "ArrowDown") {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % suggestionItems.length;
                suggestionItems.removeClass("highlighted");
                $(suggestionItems[selectedIndex]).addClass("highlighted");
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + suggestionItems.length) % suggestionItems.length;
                suggestionItems.removeClass("highlighted");
                $(suggestionItems[selectedIndex]).addClass("highlighted");
            } else if (e.key === "Enter") {
                e.preventDefault();
                if (selectedIndex >= 0) {
                    const selectedItem = $(suggestionItems[selectedIndex]);
                    inputField.val(selectedItem.text());
                    suggestionsContainer.empty();
                }
            }
        });
    });

    // Handle blur to validate the input
    $(document).on("blur", ".roll_location_comm,.roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        setTimeout(() => suggestionsContainer.empty(), 200); // Delay to allow click events

        // Check if the entered value is valid
        const isValid = locationListArray.some((loc) => loc.loc_name === inputValue);
        if (!isValid && inputValue !== "") {
            showNotification("Invalid location entered! Please select a valid location from the suggestions.",
                "danger");
            inputField.val(""); // Clear the invalid input
        }
    });

    // Utility function to create or get the suggestions container
    function getSuggestionsContainer(inputField) {
        let suggestionsContainer = inputField.siblings(".suggestions-container");

        if (suggestionsContainer.length === 0) {
            // Create suggestions container if it doesn't exist
            suggestionsContainer = $("<div class='suggestions-container'></div>");
            suggestionsContainer.css({
                position: "absolute",
                zIndex: "1000",
                backgroundColor: "#fff",
                maxHeight: "150px",
                overflowY: "auto",
            });
            inputField.parent().css("position", "relative"); // Ensure parent has relative positioning
            inputField.parent().append(suggestionsContainer);
        }

        // Adjust the position to appear below the input field
        const offset = inputField.position();
        suggestionsContainer.css({
            top: offset.top + inputField.outerHeight() + "px",
            left: offset.left + "px",
            width: inputField.outerWidth() + "px",
        });

        return suggestionsContainer;
    }

    // Add CSS for highlighted suggestion
    $("<style>")
        .prop("type", "text/css")
        .html(`
            .suggestion-item.highlighted {
                background-color: #007bff;
                color: red;
            }
        `)
        .appendTo("head");

    // Handle blur to validate the input
    $(document).on("blur", ".roll_location_comm,.roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        setTimeout(() => suggestionsContainer.empty(), 200); // Delay to allow click events

        // Check if the entered value is valid
        const isValid = locationListArray.some((loc) => loc.loc_name === inputValue);
        if (!isValid && inputValue !== "") {
            showNotification("Invalid location entered! Please select a valid location from the suggestions.",
                "danger");
            inputField.val(""); // Clear the invalid input
        }
    });

    // Synchronize the common rack location
    $(document).on("blur", ".roll_location_comm", function() {
        let itemId = $(this).attr("data-itemid");
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_loc_com" + itemId).val(loc);
        }
    });

    //  Holder Location -----------------------------
    // Temporary object to store input values
    let rollLocationValues = {};

    // Function to store current input values
    function storeInputValues() {
        $(".roll_location, .roll_location_comm").each(function() {
            const inputField = $(this);
            const id = inputField.attr("id") || inputField.attr("data-itemid"); // Use unique identifier
            if (id) {
                rollLocationValues[id] = inputField.val();
            }
        });
    }

    // Function to restore stored values after DOM re-rendering
    function restoreInputValues() {
        Object.keys(rollLocationValues).forEach((id) => {
            const value = rollLocationValues[id];
            $(`#${id}, [data-itemid='${id}']`).val(value);
        });
    }




    // Approve PO-----------------------------
    // $(document).on('click', '.approvePurchase', function() {
    //     var purchaseIdToGet = $('#inw_id').val();
    //     if (confirm('Are you do you want to approve the selected Purchase Entry  ?')) {
    //         $('.approvePurchase').html(spinner);
    //         approveRejectPurchase(purchaseIdToGet, 4); // '4' => 'Approved',	
    //     }
    // })
    $(document).on('click', '.approvePurchase', function() {
        var purchaseIdToGet = $('#inw_id').val();
        // Check if any `.roll_location` field is empty
        let isValid = true; // Flag to track validation
        let firstEmptyField = null; // To store the first empty field

        $('.roll_location').each(function() {
            if ($.trim($(this).val()) === "") {
                isValid = false;
                $(this).addClass('error'); // Add error class to highlight the empty field
                // Store the first empty field for focus and notification
                if (!firstEmptyField) {
                    firstEmptyField = $(this);
                }
            } else {
                $(this).removeClass('error'); // Remove error class if field is valid
            }
        });

        if (!isValid) {
            // Show notification for the first empty field
            showNotification("Please fill in all the rack location fields.", "danger");
            // Focus on the first empty field
            firstEmptyField.focus();
            return; // Prevent the function from continuing
        }

        // If all fields are valid, proceed with approval
        if (confirm('Are you sure you want to approve the selected Purchase Entry?')) {
            $('.approvePurchase').html(spinner);
            approveRejectPurchase(purchaseIdToGet, 4); // '4' => 'Approved'
            if ($(this).attr('data-sendMail') === 'approveAndMailPurchase') {
                mailInvoice(purchaseIdToGet);
            }
        }
    });

    $(document).on('click', '.approveShortPurchase', function() {
        var purchaseIdToGet = $('#inw_id').val();
        // Check if any `.roll_location` field is empty
        let isValid = true; // Flag to track validation
        let firstEmptyField = null; // To store the first empty field

        $('.roll_location').each(function() {
            if ($.trim($(this).val()) === "") {
                isValid = false;
                $(this).addClass('error'); // Add error class to highlight the empty field
                // Store the first empty field for focus and notification
                if (!firstEmptyField) {
                    firstEmptyField = $(this);
                }
            } else {
                $(this).removeClass('error'); // Remove error class if field is valid
            }
        });

        if (!isValid) {
            // Show notification for the first empty field
            showNotification("Please fill in all the rack location fields.", "danger");
            // Focus on the first empty field
            firstEmptyField.focus();
            return; // Prevent the function from continuing
        }
        if (confirm('Are you do you want to approve the selected Purchase Entry with short tag ?')) {
            $('.approveShortPurchase').html(spinner);
            approveRejectPurchase(purchaseIdToGet, 3); // '3' => 'Approved with Shortage'
            if ($(this).attr('data-sendMail') === 'approveAndMailPurchase') {
                mailInvoice(purchaseIdToGet);
            }
        }
    })
    var poiIdToReject;
    $(document).on('click', '.rejectPurchase', function() {
        poiIdToReject = $('#inw_id').val();
        $('#rejectionModal').modal('show');

    })
    $(document).on('click', '#rejectionBtnWithRemark', function() {
        var rejectionReason = $('#rejectionReason').val();
        if (!rejectionReason) {
            showNotification("Please mention reason for rejection! ", 'danger');
        } else {
            if (confirm('Are you do you want to reject the current Purchase Entry ?')) {
                $('#rejectionBtnWithRemark').html(spinner);
                approveRejectPurchase(poiIdToReject, 2); //'2' => 'Rejected', 
            }
        }

    })

    function mailInvoice(invoiceId) {
        $.ajax({
            url: '/sendApprovalMail',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                invoiceId: invoiceId,
                date: today,
                userId: loggedUserId
            },
            success: function(data) {
                showNotification(
                    data.msg,
                    "success"
                );
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function approveRejectPurchase(purchaseIdToGet, status) {
        var listLimit = $('#listLimit').val();
        var rejectionReason = $('#rejectionReason').val();
        var user_id = $('#user_id').val();
        var labId = $('#labId').val();
        // Gather data from inputs within #poPreviewDiv
        const roll_id_data = []; // Array to store roll IDs
        const roll_location_data = []; // Array to store roll locations

        $('#poPreviewDiv .location-input').each(function() {
            const rollId = $(this).find('input[name="roll_id[]"]').val(); // Get roll_id
            const rollLocation = $(this).find('input[name="roll_location[]"]').val(); // Get roll_location

            // Push data into respective arrays
            roll_id_data.push(rollId);
            roll_location_data.push(rollLocation);
        });

        $('#invoiceList').html(spinner);
        $.ajax({
            url: '/approvalRejectionPurchaseAjax',
            data: {
                listLimit: listLimit,
                purchaseIdToGet: purchaseIdToGet,
                status: status,
                rejectionReason: rejectionReason,
                user_id: user_id,
                labId: labId,
                roll_id_data: roll_id_data, // Serialized roll ID data
                roll_location_data: roll_location_data, // Serialized roll location data
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            method: 'post',
            dataType: 'json',
            success: function(data) {
                purchaseListJson = data.purchaseList;
                loadListOfPurchase();
                $('.approvePurchase').html('Approve');
                $('.approvePurchase[data-sendMail="approveAndMailPurchase"]').html('Approve and Mail');
                $('.rejectPurchase').html('Reject');
                $('.approveShortPurchase').html('Approve With Short Qty');
                $('#poPreviewModal').modal('hide');
                $('#rejectionModal').modal('hide');
                $('#rejectionBtnWithRemark').html('Submit');
                $('#rejectionReason').val('');
                // After approve (3/4): offer Roll / Item sticker print
                if ((status == 3 || status == 4) && typeof PurchaseConfirmPrint !== 'undefined') {
                    PurchaseConfirmPrint.open({
                        inwardId: data.inwardId || purchaseIdToGet,
                        inwStatus: data.inw_status || status,
                        autoApproved: true,
                        matIds: data.matIds || [],
                        message: status == 3
                            ? 'Approved with shortage. Print stickers?'
                            : 'Approved. Print stickers?',
                    });
                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.approvePurchase').html('Approve');
                $('.approvePurchase[data-sendMail="approveAndMailPurchase"]').html('Approve and Mail');
                $('.rejectPurchase').html('Reject');
                $('#rejectionBtnWithRemark').html('Submit');
            }
        });
    }

    function dateFromDateTime(dateTimeString) {
        // Convert the datetime string to a Date object
        let dateObj = new Date(dateTimeString);
        // Extract the date part in YYYY-MM-DD format
        let year = dateObj.getFullYear();
        let month = ('0' + (dateObj.getMonth() + 1)).slice(-2); // Months are zero-based
        let day = ('0' + dateObj.getDate()).slice(-2);
        return dateOnly = `${day}/${month}/${year}`;
    }
</script>