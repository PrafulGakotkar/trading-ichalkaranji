<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<link rel="stylesheet" type="text/css" href="app-assets/css/daterange-picker.css">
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
<div class="modal fade" id="listOfDcModal" tabindex="-1" aria-labelledby="listOfDcModalLabel" aria-hidden="true" style="z-index: 1056;">
    <div class="modal-dialog modal-xl" style="width: 86% !important;">
        <div class="modal-content">
            <div class="modal-header  pt-2">
                <h5 class="modal-title">List of <?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4 pt-2">
                <div id="yarnDataSelected">
                    <div class="row">
                        <div class="col-sm-12 col-lg-6">
                            <input class="form-control" type="text" name="searchText" id="searchText2" placeholder="Search PO No/ Client Name from Loaded List.....">
                        </div>
                        <div class="col-sm-12 col-lg-4">
                            <input class="form-control digits" type="text" name="daterange">
                        </div>
                        <div class="col-sm-6 col-lg-1">
                            <select class="form-control" name="listLimit" id="listLimit">
                                <option value="20">20</option>
                                <option value="60">60</option>
                                <option value="100">100</option>
                                <option value="250">250</option>
                                <option value="50">500</option>
                                <option value="">All</option>
                            </select>
                        </div>
                        <div class="col-sm-6 col-lg-1">
                            <button type="button" id="getDcBtn" class="btn btn-primary"> <i class="lni lni-search-alt"></i></button>
                        </div>
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>DC No</th>
                                            <th>Inv No</th>
                                            <th>Date</th>
                                            <th>Client</th>
                                            <th>Agent</th>
                                            <th>Amount</th>
                                            <th>Created By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="delChallanListView">
                                        <tr>
                                            <td colspan="9">Please click on search icon</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="proformaPreviewModal" tabindex="-1" aria-labelledby="proformaPreviewModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proforma Entry Preview
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12" id="poPreviewDiv">
                    </div>
                    <div class="col-lg-12 col-md-12 col-12">

                        <input type="hidden" name="profo_id" id="profo_id">
                        <span id="allBtnDiv">

                        </span>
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
                        <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger" id="ListBtnDC" data-bs-toggle="modal" href="#listOfDcModal"><i class="fadeIn animated bx bx-list-ul"></i> List</button></c>
                    </h4>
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
                                            <th>Proforma No</th>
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
                                    <tbody id="proformaListView">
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
<!-- Plugins JS start-->
<script src="app-assets/js/datepicker/daterange-picker/moment.min.js"></script>
<script src="app-assets/js/datepicker/daterange-picker/daterangepicker.js"></script>
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // ----------------------------- PO List to view
    let proformaListJson, inwardStatusArray, tnxDataJson;
    let updateStatus = 0;

    getListOfProforma();

    $(document).on('change', '#listLimit,#inwardStatusType', function() {
        getListOfProforma();
    })

    function getListOfProforma() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Limit of entry to render
        $('#proformaListView').html('<tr><td colspan="11">' + spinner + '</td></tr>');
        $.ajax({
            url: 'getListOfProformaForDeliveryChallanAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                proformaListJson = response.proformaList;
                inwardStatusArray = response.inwardStatus;
                tnxDataJson = response.tnxData;
                loadListOfProforma();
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
        loadListOfProforma();
    })

    function loadListOfProforma() {
        $('#proformaListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? proformaListJson : proformaListJson.filter(el => {
            const profoNo = el.profo_no ?? ''; // Default to an empty string if null or undefined
            const clientName = el.clientName ?? ''; // Default to an empty string if null or undefined
            return profoNo.toLowerCase().includes(searchText.toLowerCase()) || clientName.toLowerCase().includes(searchText.toLowerCase());
        });
        let outputProformaList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let viewProformaBtn = `<button type="button" data-profoId="${value.profo_id}" id="edit${value.profo_id}" class="btn btn-sm btn-primary viewProformaBtn" data-id="1"><i class="fadeIn animated bx bx-expand"></i></button>`;
            let printBtnProforma = `<button type="button" data-profoId="${value.profo_id}" id="print${value.profo_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            let printBtnDCBefore = `<button type="button" data-profoId="${value.profo_id}" id="printDcBefore${value.profo_id}" class="btn btn-sm btn-primary printBtnDcBefore" data-id="1"><i class="bx bx-file"></i></button>`;
            var actBtnPo =
                (accessType >= 4 ? ` ${viewProformaBtn}  ${printBtnProforma} ${printBtnDCBefore}` : accessType >= 3 ? ` ${viewProformaBtn} ${printBtnProforma} ${printBtnDCBefore}` :
                    accessType >= 1 ? printBtnProforma + printBtnDCBefore : "-");



            outputProformaList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.profo_no}</td>
                                <td>${value.profo_date}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ?value.agentName : "NULL" }</td>
                                <td>${inwardStatusArray[value.profo_status]}</td>
                                <td>${value.itemCount}  </td>
                                <td>${value.pcsCount}  </td>
                                <td> ₹ ${value.profo_total}  </td>
                                <td>${value.addedName}</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputProformaList += `<tr><td colspan="11">No Data</td> </tr>`;
        }
        $('#proformaListView').append(outputProformaList);
    }
    // --------------------------------------Action Btn
    $(document).on('click', '.viewProformaBtn', function() {
        let profoId = $(this).attr('data-profoId');
        getProformaDataToPreview(profoId);
    })
    let selectedProformaInvoiceDataJson, selectedProformaItemData, selectedProformaRollData, dciChallanNo;

    function getProformaDataToPreview(profoId) {
        $('#edit' + profoId).html(spinner).prop('disabled', true);
        updateStatus = 0;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var dciTnxType = tnxDataJson[0].tnx_id; // Get CSRF token value
        $.ajax({
            url: 'getDetailsOfProformaEntryForDeliveryChallan', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                profoId: profoId,
                dciTnxType: dciTnxType,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + profoId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                selectedProformaInvoiceDataJson = response.invoiceData;
                selectedProformaItemData = response.itemData;
                selectedProformaRollData = response.rollData;
                dciChallanNo = response.dci_challan_no;
                loadProformaDataToPreview();
                $("#proformaPreviewModal").modal("show");
                $("#dci_challan_no").val(dciChallanNo);
            },
            error: function(xhr, status, error) {
                $('#edit' + profoId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function loadProformaDataToPreview() {
        let poHtml = '';
        // Load Item Data
        let idForItem = 1;
        poHtml += `<div class="row">
                    <div class="col-3" data-wf-field="dci_tnx_type">Tnx Type No : <select class="form-control" name="dci_tnx_type" id="dci_tnx_type"></select></div>
                    <div class="col-3" data-wf-field="dci_challan_no">Challan No :  <input type="text" class="form-control" id="dci_challan_no" name="dci_challan_no" required="" readonly> </div>
                    <div class="col-3" data-wf-field="dci_date">Challan Date : <input type="date" class="form-control" placeholder="Challan Date" name="dci_date" id="dci_date" value="${selectedProformaInvoiceDataJson.profo_ref_date}" /></div>
                    <div class="col-3" data-wf-field="dci_vehicle_no">Vehicle NO : <input type="text" class="form-control" placeholder="Vehicle No" name="dci_vehicle_no" id="dci_vehicle_no" value="${selectedProformaInvoiceDataJson.dci_vehicle_no ||  '' }" /></div>
                    <div class="col-3">Proforma No : ${selectedProformaInvoiceDataJson.profo_no}</div>
                    <div class="col-3">Proforma Date : ${selectedProformaInvoiceDataJson.profo_date}</div>
                    <div class="col-6">Supplier : ${selectedProformaInvoiceDataJson.suppName}</div>
                    <div class="col-3">Agent : ${selectedProformaInvoiceDataJson.agentName ?selectedProformaInvoiceDataJson.agentName : 'NULL' }</div>
                    <div class="col-9">Remark : ${selectedProformaInvoiceDataJson.profo_remark}</div>
               </div>
               <hr style="margin: 4px 0px;">
               <div class="row">`;
        let itCnt = 1;
        let totalPcCnt = 0;
        let totalLength = 0;
        $.each(selectedProformaItemData, function(ind, val) {
            // Roll Location
            let rollCnt = 1;
            var dcItemCode = (typeof itemCodeDisplay === 'function') ? itemCodeDisplay(val) : addLeadingZero(val.item_id);
            var dcShade = val.item_color ? ' / ' + val.item_color : '';
            poHtml += `<div class="col-12">${itCnt}) <b>Item:</b> ${dcItemCode} - ${val.item_name}${dcShade} - <b>Qty:</b> ${val.proit_qty} ${val.uni_code} - <b>No of Pcs:</b> ${val.proit_no_pcs}
        <br> Fabric Details: ${val.item_yarn} - ${val.item_count} - ${val.item_construction} - ${val.item_color || '-'} - ${val.item_width} - ${val.item_waving} - ${val.item_pattern} - ${val.item_type}
        <br><b> Remark:</b> ${val.proit_remark} 
        <div class="row">`;
            totalLength = parseFloat(totalLength) + parseFloat(val.proit_qty);
            $.each(selectedProformaRollData, function(index, value) {
                if (val.proit_item_id == value.pirm_item_id) {
                    poHtml += `<div class="col-12 location-input">
                            <div>${itCnt}.${rollCnt}) ${value.roll_no} -  ${value.roll_qty} ${val.uni_code} ${val.roll_fold_len ? val.roll_fold_len : ''} ${value.dcr_remark ? ' - ' + value.dcr_remark : ''}
                            </div>
                            <input type="hidden" class="roll_id" name="roll_id[]" id="roll_id${value.roll_id}" value="${value.roll_id}">
                            <input type="text" class="form-control dc-bale-input" name="dcr_bale_no[]" id="dcr_bale_no${value.roll_id}" value="${value.dcr_bale_no || value.supplier_bale_no || ''}" style="width: 20%;" placeholder="Bale No" tabindex="0">
                            <input type="text" class="form-control" name="dcr_remark[]" id="dcr_remark${value.roll_id}" value="${value.dcr_remark || ''}" style="width: 40%;" placeholder="Remark">
                          </div>`;
                    rollCnt++;
                    totalPcCnt = parseFloat(totalPcCnt) + 1;
                }
            });
            poHtml += `</div></div>`;
            itCnt++;
        });
        poHtml += `<div class="col-12"><b>Total Pcs:</b> ${totalPcCnt} | <b>Total Qty:</b> ${totalLength}</div>`;
        poHtml += `<div class="col-12 mt-2 p-2 border rounded bg-light dc-bale-strip">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <strong class="me-1">Bale packing strip</strong>
                <input type="text" class="form-control form-control-sm" id="dcBulkBale" placeholder="Fill all empty bale nos" style="max-width:180px">
                <button type="button" class="btn btn-sm btn-outline-primary" id="dcFillEmptyBales">Fill empty</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="dcFillAllBales">Overwrite all</button>
                <small class="text-muted">Tab through bale fields · supplier bale prefilled when available</small>
            </div>
        </div>`;
        poHtml += `</div>`;
        $('#poPreviewDiv').html(poHtml);
        loadTnxSelectOption();
        let btns;
        if (updateStatus == 0) {
            btns = `<button type="button" class="btn btn-sm btn-success createDeliveryChallan">Create Challan</button>
                    <button type="button" class="btn btn-sm btn-danger resendToProforma">Resend To Edit PI</button>`;
        } else {
            btns = `<button type="button" data-dciId=" ${selectedProformaInvoiceDataJson.dci_id}" class="btn btn-sm btn-success updatedDeliveryChallan">Update Challan</button>`;
            restoreInputValues();
        }
        $('#allBtnDiv').html(btns);
        $('#profo_id').val(selectedProformaInvoiceDataJson.profo_id);
        // Restore input values after rendering
    }

    function restoreInputValues() {
        $('#dci_tnx_type').val(selectedProformaInvoiceDataJson.dci_tnx_type);
        $('#dci_challan_no').val(selectedProformaInvoiceDataJson.dci_challan_no);
        $('#dci_date').val(selectedProformaInvoiceDataJson.dci_date);
        $('#dci_vehicle_no').val(selectedProformaInvoiceDataJson.dci_vehicle_no);
        updateStatus = 0;
    }

    $(document).on('click', '#dcFillEmptyBales', function () {
        var v = ($('#dcBulkBale').val() || '').trim();
        if (!v) {
            showNotification('Enter a bale number first', 'warning');
            return;
        }
        $('#poPreviewDiv .dc-bale-input').each(function () {
            if (!$(this).val()) {
                $(this).val(v);
            }
        });
    });
    $(document).on('click', '#dcFillAllBales', function () {
        var v = ($('#dcBulkBale').val() || '').trim();
        if (!v) {
            showNotification('Enter a bale number first', 'warning');
            return;
        }
        $('#poPreviewDiv .dc-bale-input').val(v);
    });

    $(document).on('change', '#dci_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#dci_tnx_type').val();
        $.ajax({
            url: '/getDeliveryChallanInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#dci_challan_no').val(data);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function loadTnxSelectOption() {
        var $select = $('#dci_tnx_type');
        $select.html('');
        $.each(tnxDataJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tnx_id).text(value.tnx_format_name));
        });
    }
    // =========================== Resend To Edit Proforma Invoice
    var proformaIdToResend;
    $(document).on('click', '.resendToProforma', function() {
        proformaIdToResend = $('#profo_id').val();
        if (confirm('Are you do you want to resend to edit Proforma Invoice ?')) {
            $('.resendToProforma').html(spinner);
            createResendToProforma(proformaIdToResend, 2); //'2' => 'Rejected', 
        }

    })
    $(document).on('click', '.createDeliveryChallan', function() {
        let proformaIdToResend = $('#profo_id').val();
        let isValid = true; // To track overall form validity

        // Check all input fields for required values
        $('#poPreviewDiv').find('input').each(function() {
            const input = $(this);

            // Skip optional fields (bale number and remark)
            if (input.attr('name') !== 'dcr_remark[]' && input.attr('name') !== 'dcr_bale_no[]') {
                if (input.val().trim() === '') {
                    isValid = false;
                    input.addClass('is-invalid'); // Add red border for invalid inputs
                } else {
                    input.removeClass('is-invalid'); // Remove red border if valid
                }
            }
        });

        // If validation fails, prevent the process and show an alert
        if (!isValid) {
            showNotification('Please fill all required fields before creating the Delivery Challan.', 'warning');
            return; // Stop further execution
        }

        // Confirm action and proceed if valid
        if (confirm('Are you sure you want to create Delivery Challan?')) {
            $('.createDeliveryChallan').html(spinner);
            createResendToProforma(proformaIdToResend, 3); // '3' => Action type

        }
    });

    // Remove 'is-invalid' class on keyup if the input becomes valid
    $(document).on('keyup', 'input.is-invalid', function() {
        const input = $(this);

        // Check if the input now has a value
        if (input.val().trim() !== '') {
            input.removeClass('is-invalid'); // Remove the red border if valid
        }
    });

    function createResendToProforma(proformaIdToGet, status) {
        var listLimit = $('#listLimit').val();
        var rejectionReason = $('#rejectionReason').val();
        var user_id = $('#user_id').val();
        var labId = $('#labId').val();

        var tnxType = $('#dci_tnx_type').val();
        var dci_date = $('#dci_date').val();
        var dci_vehicle_no = $('#dci_vehicle_no').val();

        // Gather data from inputs within #poPreviewDiv
        const roll_id_data = []; // Array to store roll IDs
        const dcr_bale_no = []; // Array to store Bale No
        const dcr_remark = []; // Array to store Remarks

        $('#poPreviewDiv .location-input').each(function() {
            const rollId = $(this).find('input[name="roll_id[]"]').val(); // Get roll_id
            const dcrBaleNo = $(this).find('input[name="dcr_bale_no[]"]').val(); // Get Bale No
            const dcrRemark = $(this).find('input[name="dcr_remark[]"]').val(); // Get Remark

            // Push data into respective arrays
            roll_id_data.push(rollId);
            dcr_bale_no.push(dcrBaleNo);
            dcr_remark.push(dcrRemark);
        });

        $('#invoiceList').html(spinner);
        $.ajax({
            url: '/createResendProformaToDCAjax',
            data: {
                listLimit: listLimit,
                proformaIdToGet: proformaIdToGet,
                status: status,
                rejectionReason: rejectionReason,
                user_id: user_id,
                labId: labId,
                roll_id_data: roll_id_data, // Serialized roll ID data
                dcr_bale_no: dcr_bale_no, // Serialized Bale data
                dcr_remark: dcr_remark, // Serialized Remark data
                tnxType: tnxType,
                dci_date: dci_date,
                dci_vehicle_no: dci_vehicle_no
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            method: 'post',
            dataType: 'json',
            success: function(data) {
                proformaListJson = data.proformaList;
                loadListOfProforma();
                $('.approveProforma').html('Approve');
                $('.rejectProforma').html('Reject');
                $('#proformaPreviewModal').modal('hide');
                $('#rejectionBtnWithRemark').html('Submit');
                $('#rejectionReason').val('');
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.approveProforma').html('Approve');
                $('.rejectProforma').html('Reject');
                $('#rejectionBtnWithRemark').html('Submit');
            }
        });
    }

    //  List of Delivery Challan --------------------------------------------
    // Manage Date Rang
    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    let startDate = output;
    let endDate = output;
    $(function() {
        $('input[name="daterange"]').daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            "alwaysShowCalendars": true,
            opens: 'left'
        }, function(start, end, label) {
            startDate = start.format('YYYY-MM-DD');
            endDate = end.format('YYYY-MM-DD');
            //  console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        });
    });

    function formatDateString(dateStr) {
        // Create a new Date object from the given date string
        var date = new Date(dateStr);

        // Extract the year, month, and day
        var year = date.getFullYear();
        var month = ("0" + (date.getMonth() + 1)).slice(-2); // Months are zero-based
        var day = ("0" + date.getDate()).slice(-2);

        // Format the date as Y-m-d
        var formattedDate = year + "-" + month + "-" + day;

        return formattedDate;
    }
    let purchaseListJson;
    $(document).on('click', '#ListBtnDC', function() {
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val();
        $('#delChallanListView').html(spinner);
        $.ajax({
            url: 'getListOfDeliveryChallanAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                try {
                    purchaseListJson = response; // Assign response to the global variable
                    loadListOfDeliveryChallan(); // Process and render the list
                } catch (e) {
                    showNotification("Error processing the response: " + e.message, "error");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something went wrong. Error Code: " + xhr.status + ", " + error,
                    "error"
                );
            }
        });
    })
    $(document).on('click', '#getDcBtn', function() {
        getListOfDCs();
    })
    $(document).on('change', '#listLimit', function() {
        getListOfDCs();
    })

    function getListOfDCs() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val();
        $('#delChallanListView').html(spinner);
        $.ajax({
            url: 'getListOfDeliveryChallanAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId,
                startDate: startDate,
                endDate: endDate,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                try {
                    purchaseListJson = response; // Assign response to the global variable
                    loadListOfDeliveryChallan(); // Process and render the list
                } catch (e) {
                    showNotification("Error processing the response: " + e.message, "error");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something went wrong. Error Code: " + xhr.status + ", " + error,
                    "error"
                );
            }
        });
    }
    $(document).on('keyup', '#searchText2', function() {
        loadListOfDeliveryChallan();
    })

    function loadListOfDeliveryChallan() {
        $('#delChallanListView').html('');
        var searchText = $('#searchText2').val();
        // Filter data based on search criteria
        result = searchText == '' ? purchaseListJson : purchaseListJson.filter(el => {
            const profoNo = el.profo_no ?? ''; // Default to an empty string if null or undefined
            const clientName = el.clientName ?? ''; // Default to an empty string if null or undefined
            return profoNo.toLowerCase().includes(searchText.toLowerCase()) || clientName.toLowerCase().includes(searchText.toLowerCase());
        });
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.profo_id}" id="delete${value.profo_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.profo_id}" id="edit${value.profo_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnProforma = `<button type="button" data-inwId="${value.profo_id}" data-challanId="${value.dci_id}" data-profoId="${value.profo_id}" id="print${value.profo_id}" class="btn btn-sm btn-primary printBtnDc" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.profo_status == 0 ? editBtnProforma + deleteBtnProforma : value.profo_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            var actBtnPo =
                (accessType >= 4 && (value.profo_status == 0 || value.profo_status == 2) ? `${editBtnProforma} ${deleteBtnProforma} ` : accessType >= 4 && (value.profo_status == 2) ? `${printBtnProforma}` :
                    accessType >= 3 && (value.profo_status == 0 || value.profo_status == 2) ? `${editBtnProforma} ${deleteBtnProforma}` :
                    accessType >= 3 && (value.profo_status == 1 || value.profo_status >= 3) ? `${printBtnProforma} ` :
                    accessType >= 1 && (value.profo_status == 1 || value.profo_status >= 3) ? printBtnProforma : "-");

            deleteDc = ` <li><a class="dropdown-item deleteChallan" href="javascript:;" data-challanId="${value.dci_id}" data-proId="${value.profo_id}" id="delChallan${value.dci_id}"><i class="fadeIn animated bx bx-trash-alt"></i> Delete</a>
												</li>`

            deleteDcBtn = value.returnNo == null ? deleteDc : ``;
            console.log(value.returnNo);


            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.dci_challan_no}</td>
                                <td>${value.dci_date}</td>
                                <td>${value.profo_no}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName  :"NULL"}</td>
                                <td> ₹ ${value.profo_total}  </td>
                                <td>${value.addedName}</td>
                                <td style="text-align: center;">${actBtnPo} 
                                    <div class="dropdown ms-auto">
										<a class="dropdown-toggle dropdown-toggle-nocaret " href="#" data-bs-toggle="dropdown" aria-expanded="true" id="dot${value.dci_id}"><i class="bx bx-dots-horizontal-rounded font-22 text-option"></i></a>
										<ul class="dropdown-menu " style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate(0px, 31px);" data-popper-placement="bottom-start">
                                                ${deleteDcBtn}
                                                <li><a class="dropdown-item sendMail" href="javascript:;" data-challanId="${value.dci_id}"  data-proId="${value.profo_id}" id="sendMail${value.dci_id}" ><i class='bx bx-envelope'></i> Send Mail</a></li>
											<li><a class="dropdown-item printSlip" href="javascript:;" data-challanId="${value.dci_id}"  data-proId="${value.profo_id}" id="printSlip${value.dci_id}"><i class="fadeIn animated bx bx-printer"></i> Slip</a>
												</li>
											<li><a class="dropdown-item printPackingList" href="javascript:;" data-challanId="${value.dci_id}"  data-proId="${value.profo_id}" id="printPackingList${value.dci_id}"><i class='bx bx-message-dots'></i> Packing List</a>
												</li>
											<li><a class="dropdown-item editChallan" href="javascript:;" data-challanId="${value.dci_id}"  data-proId="${value.profo_id}" id="editChallan${value.dci_id}"><i class="fadeIn animated bx bx-message-square-edit"></i> Edit</a>
												</li>
										</ul>
									</div>
                                </td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPoList += `<tr><td colspan="9">No Data</td> </tr>`;
        }
        $('#delChallanListView').append(outputPoList);
    }
    // Manage Delivery Challan Details-------------------------------------
    let dotIcon = `<i class="bx bx-dots-horizontal-rounded font-22 text-option"></i>`;
    $(document).on('click', '.deleteChallan', function() {
        let challanId = $(this).attr('data-challanId');
        let proId = $(this).attr('data-proId');
        if (confirm('Are you sure! Do you want to delete the Delivery Challan?')) {
            deleteDeliveryChallan(challanId, proId);
        }
    })

    function deleteDeliveryChallan(challanId, proId) {
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val();
        $('#dot' + challanId).html(spinner);
        $('#delChallan' + challanId).html(spinner);
        $.ajax({
            url: 'deleteDeliveryChallanAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                challanId: challanId,
                proId: proId,
                listLimit: listLimit,
                labId: labId,
                startDate: startDate,
                endDate: endDate,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                if (response.status == 200) {
                    showNotification(response.msg, "success");
                    purchaseListJson = response.challanList; // Assign response to the global variable
                    loadListOfDeliveryChallan(); // Process and render the list
                    $('#dot' + challanId).html(dotIcon);
                } else {
                    showNotification(response.msg, "error");
                    $('#dot' + challanId).html(dotIcon);
                }
            },
            error: function(xhr, status, error) {
                showNotification("Something went wrong. Error Code: " + xhr.status + ", " + error, "error");
            }
        });
    }
    $(document).on('click', '.printSlip', function() {
        let challanId = $(this).attr('data-challanId');
        let proId = $(this).attr('data-proId');
        // $('#printSlip' + challanId).html(spinner);
        proId
        // handlePrintSlip(challanId, proId);
        $.ajax({
            url: '/proformaPrintDCSlipAjax',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                profId: challanId,
            },
            success: function(data) {
                PrintElem(data);
                // $('#printSlip' + invoiceId).html(`<i class='bx bx-envelope'></i>`).prop('disabled', false);
            }
        });

    })
    $(document).on('click', '.printPackingList', function() {
        let challanId = $(this).attr('data-challanId');
        let proId = $(this).attr('data-proId');
        // $('#printSlip' + challanId).html(spinner);

        let form = $('<form>', {
            action: 'printPackingList',
            method: 'post',
            target: '_blank'
        }).append($('<input>', {
            type: 'hidden',
            name: 'Id',
            value: challanId
        })).append($('<input>', {
            type: 'hidden',
            name: 'csrfToken',
            value: csrfToken
        }));

        $('body').append(form);
        form.submit();
        form.remove();


    })
    // Function to handle the print slip action

    function handlePrintSlip(challanId, proId) {
        // Implement the logic to handle the print slip action
        // For example, you can open a new window or redirect to a print page
        window.open(`printSlipPage.php?challanId=${challanId}&proId=${proId}`, '_blank');
    }
    $(document).on('click', '.sendMail', function() {
        let challanId = $(this).attr('data-challanId');
        mailInvoice(challanId);
        $('#sendMail' + challanId).html(spinner);
    });
    $(document).on('click', '.editChallan', function() {
        let challanId = $(this).attr('data-challanId');
        let proId = $(this).attr('data-proId');
        getTheChallanDetailToEdit(challanId, proId);
    })

    function getTheChallanDetailToEdit(challanId, proId) {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $('#dot' + challanId).html(spinner);
        $('#editChallan' + challanId).html(spinner);
        $.ajax({
            url: 'getChallanDetailToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                challanId: challanId,
                proId: proId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                if (response.status == 200) {
                    selectedProformaInvoiceDataJson = response.invoiceData;
                    selectedProformaItemData = response.itemData;
                    selectedProformaRollData = response.rollData;
                    updateStatus = 1;
                    loadProformaDataToPreview();
                    $("#listOfDcModal").modal("hide");
                    $("#proformaPreviewModal").modal("show");
                    $('#dot' + challanId).html(dotIcon);
                    $('#editChallan' + challanId).html('<i class="fadeIn animated bx bx-message-square-edit"></i> Edit');
                } else {
                    showNotification(response.msg, "error");
                    $('#dot' + challanId).html(dotIcon);
                    $('#editChallan' + challanId).html('<i class="fadeIn animated bx bx-message-square-edit"></i>');
                }
            },
            error: function(xhr, status, error) {
                showNotification("Something went wrong. Error Code: " + xhr.status + ", " + error, "error");
                $('#dot' + challanId).html(dotIcon);
                $('#editChallan' + challanId).html('<i class="fadeIn animated bx bx-message-square-edit"></i>');
            }
        });
    }

    //On Submission As Edit Write Function to save the data
    $(document).on('click', '.updatedDeliveryChallan', function() {
        let challanIdUpdate = $(this).attr('data-dciId');
        let proformaIdUpdate = $('#profo_id').val();
        let isValid = true; // To track overall form validity

        // Check all input fields for required values
        $('#poPreviewDiv').find('input').each(function() {
            const input = $(this);

            // Skip optional fields (bale number and remark)
            if (input.attr('name') !== 'dcr_remark[]' && input.attr('name') !== 'dcr_bale_no[]') {
                if (input.val().trim() === '') {
                    isValid = false;
                    input.addClass('is-invalid'); // Add red border for invalid inputs
                } else {
                    input.removeClass('is-invalid'); // Remove red border if valid
                }
            }
        });

        // If validation fails, prevent the process and show an alert
        if (!isValid) {
            showNotification('Please fill all required fields before creating the Delivery Challan.', 'warning');
            return; // Stop further execution
        }

        // Confirm action and proceed if valid
        if (confirm('Are you sure you want to Update Delivery Challan?')) {
            $('.updatedDeliveryChallan').html(spinner);
            updateDeliveryChallanProforma(challanIdUpdate, proformaIdUpdate); // '3' => Action type
        }
    });

    function updateDeliveryChallanProforma(challanIdUpdate, proformaIdUpdate) {
        var listLimit = $('#listLimit').val();
        var rejectionReason = $('#rejectionReason').val();
        var user_id = $('#user_id').val();
        var labId = $('#labId').val();

        var tnxType = $('#dci_tnx_type').val();
        var dci_date = $('#dci_date').val();
        var dci_vehicle_no = $('#dci_vehicle_no').val();
        // Gather data from inputs within #poPreviewDiv
        const roll_id_data = []; // Array to store roll IDs
        const dcr_bale_no = []; // Array to store Bale No
        const dcr_remark = []; // Array to store Remarks

        $('#poPreviewDiv .location-input').each(function() {
            const rollId = $(this).find('input[name="roll_id[]"]').val(); // Get roll_id
            const dcrBaleNo = $(this).find('input[name="dcr_bale_no[]"]').val(); // Get Bale No
            const dcrRemark = $(this).find('input[name="dcr_remark[]"]').val(); // Get Remark

            // Push data into respective arrays
            roll_id_data.push(rollId);
            dcr_bale_no.push(dcrBaleNo);
            dcr_remark.push(dcrRemark);
        });

        $('#invoiceList').html(spinner);
        $.ajax({
            url: '/updateDeliveryChallanAjax',
            data: {
                listLimit: listLimit,
                challanIdUpdate: challanIdUpdate,
                proformaIdUpdate: proformaIdUpdate,
                user_id: user_id,
                labId: labId,
                roll_id_data: roll_id_data, // Serialized roll ID data
                dcr_bale_no: dcr_bale_no, // Serialized Bale data
                dcr_remark: dcr_remark, // Serialized Remark data
                tnxType: tnxType,
                dci_date: dci_date,
                dci_vehicle_no: dci_vehicle_no
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            method: 'post',
            dataType: 'json',
            success: function(data) {
                proformaListJson = data.proformaList;
                loadListOfProforma();
                $('#proformaPreviewModal').modal('hide');
                $('#rejectionBtnWithRemark').html('Submit');
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
            }
        });
    }






    $(document).on('click', '.printBtnDcBefore', function() {
        let profoId = $(this).attr('data-profoId');
        printProformaAsDcSlip(profoId)
        $('#printDcBefore' + profoId).html(spinner);
    })

    function printProformaAsDcSlip(profoId) {
        $.ajax({
            url: '/printProformaAsDcSlipPrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                profId: profoId,
            },
            success: function(data) {
                PrintElem(data);
                $('#printDcBefore' + profoId).html('<i class="bx bx-file"></i>').prop('disabled', false);
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
                $('#printDcBefore' + profoId).html('<i class="bx bx-file"></i>').prop('disabled', false);
            }
        });
    }

    $(document).on('click', '.printBtnProforma', function() {
        let profoId = $(this).attr('data-profoId');
        printInvoice(profoId)
        $('#print' + profoId).html(spinner);
    })
    $(document).on('click', '.printBtnDc', function() {
        let challanId = $(this).attr('data-challanId');
        printInvoiceDel(challanId)
        $('#print' + challanId).html(spinner);
    })


    // Function to handle printing
    function printInvoice(invoiceId) {
        $.ajax({
            url: '/proformaPrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                profId: invoiceId,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + invoiceId).html('<i class="bx bx-printer"></i>').prop('disabled', false);
            }
        });
    }

    function printInvoiceDel(invoiceId) {
        $.ajax({
            url: '/deleveryChallanPrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                Id: invoiceId,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + invoiceId).html('<i class="bx bx-printer"></i>').prop('disabled', false);

            }
        });
    }

    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        $.ajax({
            url: '/dcMail',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                dcId: invoiceId,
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
    // edit length functionality -----------------------------
    $(document).on('click', '.editRollLength', function() {
        let rollIdToLength = $(this).attr('data-rollId');
        let rollNoToLength = $(this).attr('data-rollNo');
        let inwIdToLength = $(this).attr('data-profoId');
        $('#roll_qty_verify').val('');
        $('#roll_id_verify').val(rollIdToLength);
        $('#inw_id_verify').val(inwIdToLength);
        $('#roll_no_verify').html(rollNoToLength);
        $('.subEditRollLength').html('<i class="fadeIn animated bx bx-subdirectory-left"></i>').prop('disabled', false);
        $("#editRollLength").modal("show");
    })
    $(document).on('click', '.subEditRollLength', function() {
        let rollId = $('#roll_id_verify').val();
        let rollQty = $('#roll_qty_verify').val();
        let profo_id = $('#inw_id_verify').val();
        if (rollQty > 0) {
            updateRollQuantity(profo_id, rollId, rollQty);
        } else {
            showNotification('Please provide value of measured quantity.', 'error');
        }
    })

    function updateRollQuantity(profo_id, rollId, rollQty) {
        var user_id = $('#user_id').val();
        $('.subEditRollLength').html(spinner).prop('disabled', true);
        $.ajax({
            url: 'updateRollQuantityOnVerificationAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                profo_id: profo_id,
                rollId: rollId,
                rollQty: rollQty,
                user_id: user_id,
                userId: $('#user_id').val(),
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                if (response.status == 200) {
                    selectedProformaInvoiceDataJson = response.invoiceData;
                    selectedProformaItemData = response.itemData;
                    selectedProformaRollData = response.rollData;
                    loadProformaDataToPreview();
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



    // Synchronize the common rack location
    $(document).on("blur", ".roll_location_comm", function() {
        let itemId = $(this).attr("data-itemid");
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_loc_com" + itemId).val(loc);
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



    // Function to get or create the suggestions container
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
            inputField.parent().append(suggestionsContainer);
        }

        // Adjust the position to appear below the input field
        const offset = inputField.position(); // Use position relative to the parent
        suggestionsContainer.css({
            top: offset.top + inputField.outerHeight() + "px",
            left: offset.left + "px",
            width: inputField.outerWidth() + "px",
        });

        return suggestionsContainer;
    }






    // Approve PO-----------------------------
    // $(document).on('click', '.approveProforma', function() {
    //     var proformaIdToGet = $('#profo_id').val();
    //     if (confirm('Are you do you want to approve the selected Proforma Entry  ?')) {
    //         $('.approveProforma').html(spinner);
    //         approveRejectProforma(proformaIdToGet, 4); // '4' => 'Approved',	
    //     }
    // })
    $(document).on('click', '.approveProforma', function() {
        var proformaIdToGet = $('#profo_id').val();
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
        if (confirm('Are you sure you want to approve the selected Proforma Entry?')) {
            $('.approveProforma').html(spinner);
            approveRejectProforma(proformaIdToGet, 4); // '4' => 'Approved'
        }
    });

    $(document).on('click', '.approveShortProforma', function() {
        var proformaIdToGet = $('#profo_id').val();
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
        if (confirm('Are you do you want to approve the selected Proforma Entry with short tag ?')) {
            $('.approveShortProforma').html(spinner);
            approveRejectProforma(proformaIdToGet, 3); // '3' => 'Approved with Shortage'
        }
    })

    function dateFromDateTime(dateTimeString) {
        // Convert the datetime string to a Date object
        let dateObj = new Date(dateTimeString);
        // Extract the date part in YYYY-MM-DD format
        let year = dateObj.getFullYear();
        let month = ('0' + (dateObj.getMonth() + 1)).slice(-2); // Months are zero-based
        let day = ('0' + dateObj.getDate()).slice(-2);
        return dateOnly = `${day}/${month}/${year}`;
    }

    $(function () {
        if (typeof WorkflowForm !== 'undefined') {
            WorkflowForm.applyForm('deliveryChallan', '.page-content');
        }
    });
</script>