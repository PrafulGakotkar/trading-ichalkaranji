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
</style>
<div class="modal fade" id="rejectionModal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true" style="z-index: 1056;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header  pt-2">
                <h5 class="modal-title">Reason for PO Rejection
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
                <h5 class="modal-title">PO Preview
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-lg-10 col-md-10 col-12" id="poPreviewDiv">
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <input type="hidden" name="poi_id" id="poi_id">
                        <button type="button" class="btn btn-sm btn-success approvePo">Approve</button>
                        <button type="button" class="btn btn-sm btn-info approvePoAndMail">Approve and Mail</button>
                        <button type="button" class="btn btn-sm btn-warning rejectPo">Reject</button>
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
                                            <td colspan='5'>
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search PO No/ Client Name from Loaded List.....">
                                            </td>
                                            <td colspan='2'>
                                                <select class="form-control" name="poStatusType" id="poStatusType">
                                                    <option value="0,1">Pending & Amended</option>
                                                    <option value="0">Pending</option>
                                                    <option value="1">Amended</option>
                                                    <option value="2">Rejected</option>
                                                    <option value="3">Approved Unclosed</option>
                                                </select>
                                            </td>
                                            <td colspan='2'>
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
                                            <th>PO No</th>
                                            <th>Date</th>
                                            <th>Client</th>
                                            <th>Agent</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Added By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="poListView">
                                        <tr>
                                            <td colspan='9'><i class='bx bx-loader-alt bx-spin'></i></td>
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
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // ----------------------------- PO List to view
    let poListJson, poStatusArray;
    getListOfPos();
    $(document).on('change', '#listLimit,#poStatusType', function() {
        getListOfPos();
    })

    function getListOfPos() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var poStatusType = $('#poStatusType').val();
        $.ajax({
            url: 'getListOfPoForApprovalAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                poStatusType: poStatusType,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                poListJson = response.poList;
                poStatusArray = response.poStatus;
                loadListOfPo();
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
        loadListOfPo();
    })

    function loadListOfPo() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? poListJson : poListJson.filter(el => el.poi_po_no.toLowerCase().includes(searchText.toLowerCase()) || el.clientName.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnPo = `<button type="button" data-poId="${value.poi_id}" id="delete${value.poi_id}" class="btn btn-sm btn-danger deleteBtnPo" data-id="1"><i class="bx bx-trash"></i></button>`;
            let viewPoBtn = `<button type="button" data-poId="${value.poi_id}" id="edit${value.poi_id}" class="btn btn-sm btn-primary viewPoBtn" data-id="1"><i class="fadeIn animated bx bx-expand"></i></button>`;
            let printBtnPo = `<button type="button" data-poId="${value.poi_id}" id="print${value.poi_id}" class="btn btn-sm btn-primary printBtnPo" data-id="1"><i class="bx bx-printer"></i></button>`;
            var actBtnPo =
                (accessType >= 4 ? ` ${viewPoBtn} ${deleteBtnPo} ${printBtnPo}` : accessType >= 3 ? ` ${viewPoBtn} ${printBtnPo}` :
                    accessType >= 1 ? printBtnPo : "-");



            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.poi_po_no}</td>
                                <td>${convertDateFormat(value.poi_date)}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName : 'NULL'}</td>
                                <td>${poStatusArray[value.poi_status]}</td>
                                <td> ₹ ${value.poi_total}  </td>
                                <td>${value.addedName}</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPoList += `<tr><td colspan="9">No Data</td> </tr>`;
        }
        $('#poListView').append(outputPoList);
    }
    // --------------------------------------Action Btn
    $(document).on('click', '.deleteBtnPo', function() {
        let poId = $(this).attr('data-poId');
        if (confirm('Are you sure ! Do you want to delete this PO?')) {
            deletePo(poId)
        }
    })

    function deletePo(poId) {
        $('#delete' + poId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $.ajax({
            url: 'deletePOAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poId: poId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + poId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                poListJson = response.poList;
                if (response.status == 200) {
                    getListOfPos();
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + poId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('click', '.viewPoBtn', function() {
        let poId = $(this).attr('data-poId');
        getPoDataToPreview(poId);
    })

    $(document).on('click', '.printBtnPo', function() {
        let poId = $(this).attr('data-poId');
        $('#print' + poId).html(spinner).prop('disabled', true);
        printInvoice(poId)
    })
    // Function to handle printing
    function printInvoice(invoiceId) {
        $.ajax({
            url: '/poPrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + invoiceId).html('<i class="bx bx-printer"></i>').prop('disabled', false);

            }
        });
    }

    // function to print invoice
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

    function getPoDataToPreview(poId) {
        $('#edit' + poId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getPODetailToPreviewAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poId: poId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + poId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                loadPoDataToEdit(response);
                $("#poPreviewModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + poId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    let itemForm = <?php echo json_encode(itemForm); ?>;
    let itemType = <?php echo json_encode(itemType); ?>;

    function loadPoDataToEdit(response) {

        let poHtml = '';
        // load Item Data
        idForItem = 1;
        poHtml += `<div class="row">
                        <div class="col-3">Tnx Name : ${response.poInvoiceData.tnx_format_name}</div>
                        <div class="col-3">PO No : ${response.poInvoiceData.poi_po_no}</div>
                        <div class="col-3">PO Date : ${convertDateFormat(response.poInvoiceData.poi_date)}</div>
                        <div class="col-3">Shop : ${response.poInvoiceData.compName}</div>
                        <div class="col-2">Ref Doc : ${response.poInvoiceData.poi_ref_doc}</div>
                        <div class="col-2">Ref Doc Date : ${convertDateFormat(response.poInvoiceData.poi_ref_date)}</div>
                        <div class="col-8">Supplier : ${response.poInvoiceData.suppName}</div>
                        <div class="col-8">Agent : ${response.poInvoiceData.agentName}</div>
                        <div class="col-4">Pay Term : ${response.poInvoiceData.poi_pay_term ==1 ? 'Cash':'Credit '+response.poInvoiceData.poi_term_days+'days'}</div>
                        <div class="col-4">Delivery Date : ${convertDateFormat(response.poInvoiceData.poi_del_date)}</div>
                        <div class="col-4">Transport on : ${response.poInvoiceData.poi_trans_on ==1 ? 'On Party ':'On Us'}</div>
                        <div class="col-4">Transport : ${response.poInvoiceData.trans_comp_name}</div>
                        <div class="col-12">Remark : ${response.poInvoiceData.poi_remark}</div>
                   </div>
                   <hr style="margin: 4px 0px;">
                   <div class="row">`;
        let itCnt = 1;
        $.each(response.poItemData, function(ind, val) {
            let totalAmount = parseFloat(val.poit_qty) * parseFloat(val.poit_rate);
            poHtml += `
                        <div class="col-12">
                            ${itCnt}) Item: ${addLeadingZero(val.item_id)} - ${val.item_name} ${val.item_short_code}
                            ${itemForm[val.item_form] || ''} - ${itemType[val.item_type] || ''} 
                            - Qty: ${val.poit_qty} ${val.uni_code} 
                            - Rate: ₹${val.poit_rate} 
                            = Total Amount: ₹${totalAmount.toFixed(2)} 
                            ${val.poit_remark || ''}
                        </div>`;
            itCnt++;
        })
        poHtml += `</div>
                   <hr style="margin: 4px 0px;">`;

        poHtml += `<div class="row">
                        <div class="col-9" style="border: none !important;"></div>
                        <div class="col-3 row" style="border: none !important; padding: 0px;">
                            <div class="col-12">Item Total: ₹ ${response.poInvoiceData.poi_item_total}</div>
                            <div class="col-12">Discount: ₹ ${response.poInvoiceData.poi_discount_amt} (${response.poInvoiceData.poi_discount_per} %)</div>
                            <div class="col-12">Net Amount: ₹ ${response.poInvoiceData.poi_net_total}</div>
                            <div class="col-12">GST : ${response.poInvoiceData.poi_gst_per}% - ₹ ${response.poInvoiceData.poi_gst_amt}</div>
                            <div class="col-12">Fright: ₹ ${response.poInvoiceData.poi_frieght}</div>
                            <div class="col-12">Additional: ₹ ${response.poInvoiceData.poi_additional}</div>
                            <div class="col-12">Total: ₹ ${response.poInvoiceData.poi_total} (${response.poInvoiceData.poi_round_amt})</div>
                       </div>
                   </div>`;

        $('#poPreviewDiv').html(poHtml);
        let rejectRemarkHtml = '';
        let remCnt = 1;
        $.each(response.poRejectedData, function(index, value) {
            rejectRemarkHtml += `<div>${remCnt}) <b>Remark </b>: ${value.prac_rejected_remark}</div>`;
            remCnt++;
        });
        $('#rejectionDiv').html(rejectRemarkHtml);
        $('#poi_id').val(response.poInvoiceData.poi_id);
        $("#poPreviewModal").modal("show");
    }
    // Approve PO-----------------------------
    $(document).on('click', '.approvePo', function() {
        var poiIdToGet = $('#poi_id').val();
        if (confirm('Do you want to approve the selected PO ?')) {
            $('.approvePo').html(spinner);
            approveRejectPo(poiIdToGet, 3);
        }
    })

    $(document).on('click', '.approvePoAndMail', function() {
        var poiIdToGet = $('#poi_id').val();
        if (confirm('Do you want to approve the selected PO ?')) {
            $('.approvePoAndMail').html(spinner);
            approveRejectPo(poiIdToGet, 3);
            mailInvoice(poiIdToGet)
        }
    });

    function mailInvoice(poiId) {
        $.ajax({
            url: '/poMail',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                poId: poiId,
                date: today,
                userId: loggedUserId
            },
            success: function(response) {
                showNotification("Invoice mailed successfully!", "success");
                $('.approvePoAndMail').html('Approve and Mail');
            },
            error: function(xhr) {
                showNotification("Failed to mail invoice, Error Code: " + xhr.status, "danger");
                $('.approvePoAndMail').html('Approve and Mail');
            }
        });
    }
    var poiIdToReject;
    $(document).on('click', '.rejectPo', function() {
        poiIdToReject = $('#poi_id').val();
        $('#rejectionModal').modal('show');

    })
    $(document).on('click', '#rejectionBtnWithRemark', function() {
        var rejectionReason = $('#rejectionReason').val();
        if (!rejectionReason) {
            showNotification("Please mention reason for rejection! ", 'danger');
        } else {
            if (confirm('Do you want to reject the current PO ?')) {
                $('#rejectionBtnWithRemark').html(spinner);
                approveRejectPo(poiIdToReject, 2);
            }
        }

    })

    function approveRejectPo(poiIdToGet, status) {
        var listLimit = $('#listLimit').val();
        var rejectionReason = $('#rejectionReason').val();
        var user_id = $('#user_id').val();
        var poStatusType = $('#poStatusType').val();

        $('#invoiceList').html(spinner);
        $.ajax({
            url: '/approvalRejectionPoAjax',
            data: {
                listLimit: listLimit,
                poiIdToGet: poiIdToGet,
                poStatusType: poStatusType,
                status: status,
                rejectionReason: rejectionReason,
                user_id: user_id,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            method: 'post',
            dataType: 'json',
            success: function(data) {
                poListJson = data.poList;
                loadListOfPo();
                $('.approvePo').html('Approve');
                $('.approvePoAndMail').html('Approve And Mail');
                $('.rejectPo').html('Reject');
                $('#poPreviewModal').modal('hide');
                $('#rejectionModal').modal('hide');
                $('#rejectionBtnWithRemark').html('Submit');
                $('#rejectionReason').val('');
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.approvePo').html('Approve');
                $('.approvePoAndMail').html('Approve And Mail');
                $('.rejectPo').html('Reject');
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