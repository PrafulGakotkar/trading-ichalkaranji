<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<link rel="stylesheet" href="assets/css/form.scss" />
<link rel="stylesheet" type="text/css" href="assets/css/custom-admin.css">
<style>
    .modified-select .select2-container .select2-selection--single {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        font-size: 1rem;
        font-weight: 400;
    }

    .select-wrapper {
        width: 99%;
    }

    .modified-select .select2-container {
        width: 86% !important;
    }

    .item-border {
        border-bottom: dashed 1px gray;
    }

    .is-invalid {
        border-color: red;
    }

    .location-input {
        display: flex;
        justify-content: space-between;
        position: relative;

    }

    #preViewModal .modal-body {
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }
</style>
<div class="modal fade" id="preViewModal" style="z-index: 99999;" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title poilHeader">
                </h5>
            </div>
            <div class="modal-body px-4">
                <div id="">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive" id="preView">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                        aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="forcedCloseModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">List <?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div id="yarnDataSelected">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='4'>
                                                <input class="form-control" type="text" name="searchText"
                                                    id="searchText2" placeholder="Search Invoice No">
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
                                            <td colspan='4'>
                                                <select class="form-control select2" id="inw_supplier" name="inw_supplier">
                                                    <option value="">Please Select</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Invoice No</th>
                                            <th>Date</th>
                                            <th>Supplier</th>
                                            <th>No. of GRN</th>
                                            <th>Send Qty</th>
                                            <th>Received Qty</th>
                                            <th>Balance</th>
                                            <th>Short percentage</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="forcedCloseModalView">
                                        <tr>
                                            <td colspan='10'><i class='bx bx-loader-alt bx-spin'></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                        aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="poListModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">List <?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div id="yarnDataSelected">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='4'>
                                                <input class="form-control" type="text" name="searchText"
                                                    id="searchText" placeholder="Search Invoice No">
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
                                            <th>Invoice No</th>
                                            <th>Date</th>
                                            <th>Customer</th>
                                            <th>Entry By</th>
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
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                        aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <form id="invoiceForm" class="needs-validation">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button"
                                class="btn btn-primary btn-sm listGrn modal-trigger mx-1"><i
                                    class="fadeIn animated bx bx-list-ul"></i> List Process GRN</button></c>
                        <c style="float: right;"><button type="button"
                                class="btn btn-primary btn-sm forceClosedList modal-trigger"><i
                                    class="fadeIn animated bx bx-list-ul"></i> List Forced Close</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="pg_tnx_type" name="pg_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_no" class="form-label my-0">Process Grn No *</label>
                            <input type="text" class="form-control" id="pg_no" name="pg_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_date" class="form-label my-0">Process Grn Date *</label>
                            <input type="date" class="form-control" id="pg_date" value="<?php echo date('Y-m-d'); ?>"
                                name="pg_date" required="">
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6">
                            <label for="pg_customer" class="form-label my-0">Supplier *</label>
                            <select class="form-control select2" id="pg_customer" name="pg_customer" required>
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_pr_no" class="form-label my-0 ">Invoice / Challan No</label>
                            <select class="form-control select2" id="pg_pr_no" name="pg_pr_no" required>
                            </select>
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="pg_pr_pc_no" class="form-label my-0">No of PCs</label>
                            <input type="number" class="form-control" step="1" id="pg_pr_pc_no"
                                name="pg_pr_pc_no" placeholder="No Of PCs" required>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="sendDesign" class="form-label my-0">Item Code / Design Sent</label>
                            <select class="form-control select2" id="sendDesign" name="sendDesign" required>
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="pg_hsn" class="form-label my-0">HSN</label>
                            <select class="form-control" id="pg_hsn" name="pg_hsn" required>
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="pg_job_rate" class="form-label my-0">Job Rate</label>
                            <input type="number" class="form-control" step="0.001" min="0" id="pg_job_rate"
                                name="pg_job_rate" placeholder="Job Rate">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_ref_doc" class="form-label my-0">Ref Challan No</label>
                            <input type="text" class="form-control" id="pg_ref_doc" name="pg_ref_doc"
                                placeholder="Ref Document No">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_ref_doc_date" class="form-label my-0">Ref Challan Date</label>
                            <input type="date" class="form-control" id="pg_ref_doc_date" name="pg_ref_doc_date"
                                placeholder="Ref Doc Date">
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="pg_stock_type" class="form-label my-0"> Type *</label>
                            <select class="form-control select2" name="pg_stock_type" id="pg_stock_type" required="">
                                <option value="f">Fresh </option>
                                <option value="s">Stock </option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="pg_roll_lump" class="form-label my-0">Packing *</label>
                            <select class="form-control select2" name="pg_roll_lump" id="pg_roll_lump" required="">
                                <option value="r">Roll</option>
                                <option value="l">Lump</option>
                            </select>
                        </div>
                        <!-- 3rd Line -->
                        <div class="px-1 col-lg-12 col-md-6 col-sm-6">
                            <label for="pg_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="pg_remark" name="pg_remark"
                                placeholder="Remark">
                        </div>
                        <!-- 4th Line -->
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6">
                            <label for="recDesign" class="form-label my-0">Receiving Item Code / Design </label>
                            <select class="form-control select2" id="recDesign" name="recDesign">
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_batch_no" class="form-label my-0">Batch No</label>
                            <input type="text" class="form-control" id="pg_batch_no" name="pg_batch_no"
                                placeholder="Batch No">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_unit_comm" class="form-label my-0">Unit</label>
                            <select class="form-control select2" id="pg_unit_comm" name="pg_unit_comm">
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_fold_len" class="form-label my-0">Fold Length</label>
                            <input type="text" class="form-control" id="pg_fold_len" name="pg_fold_len"
                                placeholder="Fold Length">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pg_fold_len" class="form-label my-0">Rack Location</label>
                            <input type="text" class="form-control roll_location_comm" id="roll_location_comm" name="roll_location_comm"
                                placeholder="Roll Location">
                        </div>

                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row">
                        <div class="row mx-1 table-responsive" id="rollContainer">

                        </div>
                        <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                            <div class="border-roll">
                                <div class="border-bottom">
                                    <h5 class="px-1 " style="font-size: 1rem;margin-bottom: 0px; color:red;">Rolls Send For Process</h5>
                                </div>
                                <div id="rollContainerSent"></div>
                            </div>
                        </div>
                        <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                            <div class="border-roll">
                                <div class="border-bottom">
                                    <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px; color:green; ">Roll Received From Process</h5>
                                </div>
                                <div id="rollContainerReceived"></div>
                            </div>
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <hr style="margin: 7px -16px;">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <label for="item_total" class="form-label my-0">Item Count
                                <span id="itemCount"></span>
                            </label>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Total</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_item_total"
                                id="pg_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99"
                                name="pg_discount_per" id="pg_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_discount_amt"
                                id="pg_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_net_total"
                                id="pg_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_frieght"
                                id="pg_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_additional"
                                id="pg_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="pg_gst_per" name="pg_gst_per" readonly>
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_gst_amt"
                                id="pg_gst_amt" placeholder="GST  Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="pg_round_status" checked>
                                <label class="form-check-label" for="pg_round_status"><input class="form-control"
                                        type="number" min="0" step="0.01" name="pg_round_amt" id="pg_round_amt"
                                        placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pg_total" id="pg_total"
                                placeholder="Total Invoice Amount">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div id="submitBtnpostion"></div>
                        <div class="">
                            <button type="button" class="btn btn-sm btn-pgmary ms-1 btn-refresh">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    // variable for the item count
    $('#rollContainerReceived').html('Please Select Item.');
    $('#rollContainerSent').html('Please Select Item.');
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
    let isNotForEdit = true;
    let updateStatus = 0;
    let stillUpdateStatus = 0;
    $("#submitBtnpostion").empty().append(saveBtns);
    $(document).on('click', '.btn-refresh', function() {
        refreshManageRollForm();
    });
    // Defined all variable scoped within given function
    let rollNoRef, rollSuffix, rollIncNo, rollNoToInc;
    let supplierJsonData, itemListJson, locationListArray;
    let invoiceCalListData, gstListJson, hsnListJson, unitListJson;
    let itemListWithRateJson, rollSentListJson, rollReceivedListJson;
    // step 1 get invoice no 
    getInvoiceNo();
    getMasterData();
    $(document).on('change', '#pg_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#pg_tnx_type').val();
        $.ajax({
            url: '/processGrnInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#pg_no').val(data.pgNo);
                rollNoRef = data.rollNo;
                rollSuffix = data.rollPrefix;
                rollIncNo = data.rollIncNo;
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function getMasterData() {
        $.ajax({
            url: '/getMasterDataForProcessGrn',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: $('#labId').val(),
            },
            dataType: 'json',
            success: function(data) {
                supplierJsonData = data.customerList;
                itemListJson = data.itemData;
                locationListArray = data.locationList;
                gstListJson = data.gstData;
                hsnListJson = data.hsnData;
                unitListJson = data.unitList;
                loadMasterData();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function loadMasterData() {
        // Load Customer List to Select
        let custOption = 'Please Customer Supplier';
        custOption += supplierJsonData.map(customer => {
            return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
        }).join();

        $('#pg_customer').append(custOption).select2();
        // Load Design list to fc common design selection option
        let recDesignOption = 'Select Common Receiving Design';
        recDesignOption += itemListJson.map(item => {
            return `<option value="${item.item_id}">${(typeof itemCodeDisplay==='function'?itemCodeDisplay(item):('ST/'+item.item_id))} - ${item.item_name}</option>`;
        }).join();
        $('#recDesign').append(recDesignOption).select2();
        // Load Gst Data
        var $select = $('#pg_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1); // Select Default Selected Value
        $select.val(foundData.tgl_gst_per).change();
        // Load HNS Data
        var $pg_hsn = $('#pg_hsn');
        $pg_hsn.html('');
        hsnListJson.forEach(function(item) {
            $pg_hsn.append($("<option></option>").attr("value", item.thl_hsn_id).text(item.thl_hsn));
        });
        // Load Unit Data
        var $unitSelect = $('#pg_unit_comm');
        $unitSelect.html('');
        unitListJson.forEach(function(unit) {
            $unitSelect.append($("<option></option>").attr("value", unit.munId).text(unit.uni_code));
        });
    }
    // 
    $(document).on('change', '#pg_customer', function() {
        var supplierSelected = $('#pg_customer').val();
        if (supplierSelected && updateStatus == 0) {
            getInvoiceListOfSelectedSupplier(supplierSelected);
        } else {
            // # Reset All Data 
        }
    })

    function getInvoiceListOfSelectedSupplier(supplierSelected) {
        $('#rollContainerReceived').html(spinner + " - Checking Data");
        $('#rollContainerSent').html(spinner + " - Getting Stock Details");
        $.ajax({
            url: 'getSupplierBasedOpenProcessChallanList',
            type: 'POST',
            data: {
                supplierSelected: supplierSelected,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                invoiceNoListData = data.invoiceList
                loadIProcessChallanOpenListForSelection(invoiceNoListData);
                if (invoiceNoListData.length == 0) {
                    showNotification(
                        "Opps! No record found for process challan send to selected supplier.",
                        "warning"
                    );
                    $('#rollContainerReceived').html("No Challan Found For Selected Supplier");
                    $('#rollContainerSent').html("No Challan Found For Selected Supplier");
                } else {
                    $('#rollContainerReceived').html("Please Select Process Challan");
                    $('#rollContainerSent').html("Please Select Process Challan");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
                $('#rollContainerReceived').html("Something went wrong");
                $('#rollContainerSent').html("Something went wrong");
            }
        });
    }
    // Load List of Challan Send for Process and Not Closed Yet
    function loadIProcessChallanOpenListForSelection(data) {
        var $select = $("#pg_pr_no")
        $select.empty();
        $select.append(`<option value=''>Please Select </option>`);
        $.each(data, function(index, item) {
            $select.append(
                $("<option></option>").attr("value", item.poil_id).text(item.poil_tnx_no + '-' + item
                    .poil_date + ' (' + item.compName + ' )')
            );
        });
    }
    //--------------------------On challan selection
    $(document).on('change', "#pg_pr_no", function() {
        let challanId = $(this).val();
        if (challanId && updateStatus == 0) {
            getItemsOnProcessNo(challanId)
        }
    })

    function getItemsOnProcessNo(processChallanId) {
        $('#rollContainerReceived').html(spinner + " - Checking Data");
        $('#rollContainerSent').html(spinner + " - Getting Stock Details");
        $.ajax({
            url: 'getProcessChallanBasedDetailsAjax',
            type: 'POST',
            data: {
                processChallanId: processChallanId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                itemListWithRateJson = data.itemListWithRate;
                rollSentListJson = data.rollSentList;
                rollReceivedListJson = data.rollReceivedList;
                renderTheSelectedDataToCreateGRN();
                if ($('#rollTable').length === 0) {
                    pcs = 1;
                    $('#pg_pr_pc_no').val(pcs);
                    processInwardRolls(pcs);
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function renderTheSelectedDataToCreateGRN() {
        // Append Item Id to Select Item for Sent Item Code Based on itemListWithRateJson
        $('#sendDesign').html('');
        let sendDesignOption = 'Select Common Sending Design';
        sendDesignOption += itemListWithRateJson.map(item => {
            var code = (typeof itemCodeDisplay === 'function') ? itemCodeDisplay(item) : ('ST/' + item.roll_mat_id);
            return `<option value="${item.roll_mat_id}">${code} - ${item.item_name}</option>`;
        }).join();
        $('#sendDesign').append(sendDesignOption).select2();
        // Append Item Id to Select Item for Received Item Code Based on rollSentListJson
        appendSentRollsHtml();
        // Append Roll Received List
        appendReceivedRollsHtml();
    }

    function appendSentRollsHtml() {
        let rollSentHtml = '';
        if (rollSentListJson && rollSentListJson.length > 0) {
            let cnt = 1;
            rollSentHtml += `<table class="table table-bordered">
                <thead>
                    <tr>
                        <th><a href="#" class="sort" data-sort="sr_no" data-table="sent">Sr. No.</a></th>
                        <th><a href="#" class="sort" data-sort="roll_no" data-table="sent">Roll No</a></th>
                        <th><a href="#" class="sort" data-sort="roll_mat_id" data-table="sent">Material ID</a></th>
                        <th><a href="#" class="sort" data-sort="hsn" data-table="sent">HSN</a></th>
                        <th><a href="#" class="sort" data-sort="quantity" data-table="sent">Quantity</a></th>
                    </tr>
                </thead>
                <tbody>`;
            rollSentListJson.forEach(item => {
                rollSentHtml += `<tr>
                    <td>${cnt}</td>
                    <td>${item.roll_no}</td>
                    <td>${(typeof itemCodeDisplay === 'function' ? itemCodeDisplay(item) : ('ST/' + item.roll_mat_id))} - ${item.item_name}</td>
                    <td>${item.roll_hsn || '-'}</td>
                    <td>${item.roll_qty || 0} ${item.uni_code || 'N/A'}</td>
                </tr>`;
                cnt++;
            });
            rollSentHtml += `</tbody></table>`;
        } else {
            rollSentHtml = `<div>No Data Found</div>`;
        }
        $('#rollContainerSent').html(rollSentHtml);
    }

    function appendReceivedRollsHtml() {
        let rollReceivedHtml = '';
        if (rollReceivedListJson && rollReceivedListJson.length > 0) {
            let cnt = 1;
            rollReceivedHtml += `<table class="table table-bordered">
                <thead>
                    <tr>
                        <th><a href="#" class="sort" data-sort="sr_no" data-table="received">Sr. No.</a></th>
                        <th><a href="#" class="sort" data-sort="roll_no" data-table="received">Roll No</a></th>
                        <th><a href="#" class="sort" data-sort="roll_mat_id" data-table="received">Material ID</a></th>
                        <th><a href="#" class="sort" data-sort="hsn" data-table="received">HSN</a></th>
                        <th><a href="#" class="sort" data-sort="quantity" data-table="received">Quantity</a></th>
                        <th><a href="#" class="sort" data-sort="grn_no" data-table="received">GRN No</a></th>
                        <th><a href="#" class="sort" data-sort="shop_name" data-table="received">Shop Name</a></th>
                        <th><a href="#" class="sort" data-sort="grn_date" data-table="received">GRN Date</a></th>
                    </tr>
                </thead>
                <tbody>`;
            rollReceivedListJson.forEach(item => {
                rollReceivedHtml += `<tr>
                    <td>${cnt}</td>
                    <td>${item.roll_no}</td>
                    <td>${(typeof itemCodeDisplay === 'function' ? itemCodeDisplay(item) : ('ST/' + item.roll_mat_id))} - ${item.item_name}</td>
                    <td>${item.roll_hsn || '-'}</td>
                    <td>${item.roll_qty || 0} ${item.uni_code || 'N/A'}</td>
                    <td>${item.pg_no || '-'}</td>
                    <td>${item.shop_name || '-'}</td>
                    <td>${item.pg_date ? new Date(item.pg_date).toLocaleDateString() : '-'}</td>
                </tr>`;
                cnt++;
            });
            rollReceivedHtml += `</tbody></table>`;
        } else {
            rollReceivedHtml = `<div>No Data Found</div>`;
        }
        $('#rollContainerReceived').html(rollReceivedHtml);
    }
    // Append Roll ---------------------
    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data
    let changeStatus = 0;

    /**
     * Processes the inward rolls and dynamically generates a table to display roll details.
     *
     * @param int $noOfRolls The number of rolls to process.
     *
     * This function performs the following tasks:
     * - Stores input values temporarily.
     * - Initializes roll number increment and counter variables.
     * - Saves current roll data.
     * - Dynamically generates a table structure with headers for roll details.
     * - Iterates through the number of rolls and populates the table with roll data.
     * - Loads additional data such as old roll numbers, units, and material lists into the table fields.
     * - Appends a button to add more rolls to the table.
     * - Restores previously stored input values.
     */
    function processInwardRolls(noOfRolls) {
        storeInputValues();
        pcCount = 1;
        rollNoToInc = rollNoToInc || parseInt(rollIncNo);
        let rollNoToIncRef = parseInt(rollNoToInc);

        saveCurrentRollData();
        $('#rollContainer').empty().append(`
            <table id="rollTable">
                <thead class="text-center">
                    <tr>
                        <th>Roll No</th>
                        <th>Design No</th>
                        <th>Batch</th>
                        <th>Rec. Qty</th>
                        <th>Unit</th>
                        <th>Rate</th>
                        <th>Net Wt</th>
                        <th>Gross Wt</th>
                        <th>Fold</th>
                        <th>Amount</th>
                        <th>Rack </th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody id="rollTableBody"></tbody>
            </table>
        `);

        for (let i = 1; i <= noOfRolls; i++) {
            const roll = rollData[i] || {};
            const pcNo = roll.pcNo || rollSuffix + rollNoToIncRef;
            $('#rollTableBody').append(addRollNoField(
                pcCount, pcNo, roll.old_roll_qty || '', roll.pcQty || '', roll.roll_remark || '', roll.roll_id || '',
                roll.roll_location || '', roll.bachNo || '', roll.rollAmount || '', roll.itemId || '', roll.roll_net_wt || '',
                roll.roll_gross_wt || '', roll.roll_rate || '', roll.roll_unit || '', roll.roll_fold_len || ''
            ));
            loadUnit(`#roll_unit${pcCount}`);
            loadMaterialListToSelect(`#itemId${pcCount}`);
            $(`#itemId${pcCount}`).val(roll.itemId || '').change();
            $(`#roll_unit${pcCount}`).val(roll.unit || '').change();
            selectedTheSelectedCommonFunctions(pcCount);

            pcCount++;
            rollNoToIncRef++;
        }

        $('#rollTableBody').append(`
            <tr>
                <td colspan="14" class="text-end">
                    <button type="button" id="addPcs" class="btn btn-sm btn-primary"><i class="bx bx-plus"></i></button>
                </td>
            </tr>
            <tr style="border-width: 1px;">
                <th colspan="3" class="text-end">Total:</th>
                <td id="totalQty" class="text-center"></td>
                <td></td>
                <td></td>
                <td id="totalNetWt" class="text-center"></td>
                <td id="totalGrossWt" class="text-center"></td>
                <td></td>
                <td id="totalAmount" class="text-center"></td>
                <td></td>
                <td></td>
            </tr>
            <tr style="border-width: 1px;">
                <th colspan="2">GRN Summary</th>
                <th class="text-end">Sent:</th>
                <td id="totalQtySent" class="text-center"></td>
                <th class="text-end">Received:</th>
                <td id="totalPrevReceived" class="text-center"></td>
                <th class="text-end">Current: </th>
                <td id="totalCurrentReceived" class="text-center"></td>
                <th class="text-end">Balance: </th>
                <td id="totalBalanceToReceive" class="text-center"></td>
                <th class="text-end">Percentage:</th>
                <td id="shortPercentage" class="text-center"></td>
            </tr>
        `);

        restoreInputValues();
    }
    //  Holder Location -----------------------------
    // Temporary object to store input values
    let rollLocationValues = {};
    // Function to store current input values for corresponding rows
    function storeInputValues() {
        if (stillUpdateStatus == 0) {
            rollLocationValues = {}; // Clear previous data
        }
        $("#rollTableBody tr").each(function() {
            const row = $(this);
            const rowId = row.attr("data-id");
            rollLocationValues[rowId] = {};

            row.find("input, select, textarea").each(function() {
                const inputField = $(this);
                const name = inputField.attr("name");
                if (name) {
                    if (inputField.is(':checkbox')) {
                        rollLocationValues[rowId][name] = inputField.is(':checked'); // Store checkbox state
                    } else {
                        rollLocationValues[rowId][name] = inputField.val();
                    }
                }
            });
        });
    }

    // Function to restore stored values for corresponding rows after DOM re-rendering
    function restoreInputValues() {
        Object.keys(rollLocationValues).forEach((rowId) => {
            const rowData = rollLocationValues[rowId];
            const row = $(`#rollTableBody tr[data-id='${rowId}']`);

            Object.keys(rowData).forEach((name) => {
                const value = rowData[name];
                const inputField = row.find(`[name='${name}']`);
                if (inputField.is(':checkbox')) {
                    inputField.prop('checked', value); // Restore checkbox state
                } else if (inputField.is('select')) {
                    inputField.val(value).trigger('change'); // Trigger change for select elements
                } else {
                    inputField.val(value);
                }
            });
        });
    }
    // Function to save current roll data
    function saveCurrentRollData() {
        rollData = {}; // Clear previous data

        $('[name="roll_no[]"]').each(function(index) {
            let pcNo = $(this).val();
            let itemId = $(`#itemId${index + 1}`).val();
            let bachNo = $(`#bachNo${index + 1}`).val();
            let old_roll_qty = $(`#old_roll_qty${index + 1}`).val();
            let pcQty = $(`#roll_qty${index + 1}`).val();
            let roll_unit = $(`#roll_unit${index + 1}`).val();
            let roll_rate = $(`#roll_rate${index + 1}`).val();
            let rollAmount = $(`#rollAmount${index + 1}`).val();
            let roll_net_wt = $(`#roll_net_wt${index + 1}`).val();
            let roll_gross_wt = $(`#roll_gross_wt${index + 1}`).val();
            let roll_fold_len = $(`#roll_fold_len${index + 1}`).val();
            let roll_location = $(`#roll_location${index + 1}`).val();
            let roll_remark = $(`#roll_remark${index + 1}`).val();
            let roll_id = $(`#roll_id${index + 1}`).val();

            // Store the data in rollData object with current index as the key
            rollData[index + 1] = {
                pcNo,
                itemId,
                bachNo,
                old_roll_qty,
                pcQty,
                roll_unit,
                roll_rate,
                rollAmount,
                roll_net_wt,
                roll_gross_wt,
                roll_fold_len,
                roll_location,
                roll_remark,
                roll_id,
            };
        });
    }

    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', old_qty = "", pcQty = '', roll_remark = '', roll_id = '',
        roll_location = '', bachNo = '', rollAmount = '', itemId = '', netWeight = '', grossWeight = '', jobRate = '',
        unit = '', roll_fold_len = '') {

        return `
        <tr data-id="${pcCount}">
            <td style="display: flex;align-items: center;">
                ${pcCount}) 
                <input class="form-check-input roll_sample" type="checkbox" name="roll_sample_check[]" id="roll_sample${pcCount}">
                <input type="text" class="form-control roll_no_pc" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
            </td>
            <td>
                <select class="itemId" value="${itemId}" name="itemId[]" id="itemId${pcCount}" placeholder="Design No" required></select>
            </td>
            <td>
                <input type="text" class="form-control bachNo" value="${bachNo}" name="bachNo[]" id="bachNo${pcCount}" placeholder="Batch">
            </td>
            <td>
                <input type="number" class="form-control roll_qty" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" placeholder="Actual Qty" required>
            </td>
            <td>
                <select class="form-control unit" value="${unit}" name="roll_unit[]" id="roll_unit${pcCount}" placeholder="Unit" required></select>
            </td>
            <td>
                <input type="number" class="form-control roll_rate" value="${jobRate}" name="roll_rate[]" step="0.01" min="0.01" id="roll_rate${pcCount}" placeholder="Rate" required>
            </td>
            <td>
                <input type="text" class="form-control roll_net_wt" value="${netWeight}" name="roll_net_wt[]" step="0.01" min="0.01" id="roll_net_wt${pcCount}" placeholder="Net Weight">
            </td>
            <td>
                <input type="text" class="form-control roll_gross_wt" value="${grossWeight}" name="roll_gross_wt[]" step="0.01" min="0.01" id="roll_gross_wt${pcCount}" placeholder="Gross Weight">
            </td>
            <td>
                <input type="text" class="form-control roll_fold_len" value="${roll_fold_len}" name="roll_fold_len[]" id="roll_fold_len${pcCount}" placeholder="Fold Length">
            </td>
            <td>
                <input type="number" class="form-control rollAmount" value="${rollAmount}" name="rollAmount[]"  id="rollAmount${pcCount}" placeholder="Amount" readonly>
            </td>
            <td>
                <input type="text" style="position: relative;" class="form-control roll_location roll_loc_com${pcCount}" name="roll_location[]" id="roll_location${pcCount}" value="${roll_location}" placeholder="Rack Location" required>
            </td>
            <td>
                <input type="text" class="form-control" value="${roll_remark}" name="roll_remark[]" id="roll_remark${pcCount}" placeholder="Remark">
                <input type="hidden" name="roll_id[]" id="roll_id${pcCount}">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger removePcs"><i class="bx bx-x"></i></button>
            </td>
        </tr>`;
    }

    function selectedTheSelectedCommonFunctions(pcCount) {
        let commDsg = $('#recDesign').val();
        let commBatch = $('#pg_batch_no').val();
        let commUnit = $('#pg_unit_comm').val();
        let commFoldLength = $('#pg_fold_len').val();
        let jobRate = $('#pg_job_rate').val() || 0;
        let roll_location_comm = $('#roll_location_comm').val();
        let sentDesign = $('#sendDesign').val();
        const fountSentItemData = sentDesign ? itemListWithRateJson.find(item => item.roll_mat_id == sentDesign) : '';
        console.log(roll_location_comm);
        if (commDsg) {
            $(`#itemId${pcCount}`).val(commDsg).select2().change();
        }
        if (commBatch) {
            $(`#bachNo${pcCount}`).val(commBatch);
        }
        if (commUnit) {
            $(`#roll_unit${pcCount}`).val(commUnit).change();
        }
        if (commFoldLength) {
            $(`#roll_fold_len${pcCount}`).val(commFoldLength);
        }
        if (fountSentItemData) {
            let pcRate = fountSentItemData.max_roll_rate;
            let pcJobRate = parseFloat(pcRate) + parseFloat(jobRate);
            $(`#roll_rate${pcCount}`).val(pcJobRate);
        } else {
            $(`#roll_rate${pcCount}`).val(jobRate);
        }
        if (roll_location_comm) {
            $(`#roll_location${pcCount}`).val(roll_location_comm);
        }
    }

    function loadUnit(loadUnit) {
        let $unitSelect = $(loadUnit);
        $unitSelect.html('');
        unitListJson.forEach(function(unit) {
            $unitSelect.append($("<option></option>").attr("value", unit.munId).text(unit.uni_code));
        });
    }

    function loadMaterialListToSelect(loadItem) {
        var $select = $(loadItem);
        $select.html('');
        $select.append(`<option selected value="">Please select Items </option>`)
        $.each(itemListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(addLeadingZero(value) + '-' + value.item_name));
        });
        $select.select2({
            dropdownParent: $('#rollContainer'),
        })
    }
    // on change common value----------------------
    let prvJobRate = 0;
    $(document).on('keyup change', "#pg_job_rate,#sendDesign", function() {
        let jobRate = $('#pg_job_rate').val() || 0;
        let sentDesign = $('#sendDesign').val();
        const fountSentItemData = sentDesign ? itemListWithRateJson.find(item => item.roll_mat_id == sentDesign) : '';
        $(".roll_rate").each(function() {
            let newRate = fountSentItemData ? parseFloat(fountSentItemData.max_roll_rate) + parseFloat(jobRate) : parseFloat(jobRate);
            $(this).val(newRate.toFixed(2));
        });
        prvJobRate = jobRate;
        doCalculation();
    });
    $(document).on('keyup', "#pg_batch_no", function() {
        let batch = $(this).val();
        $('.bachNo').val(batch);
    });
    $(document).on('keyup', "#pg_fold_len", function() {
        let foldLength = $(this).val();
        $('.roll_fold_len').val(foldLength);
    });
    $(document).on('keyup', "#roll_location_comm", function() {
        let location = $(this).val();
        $('.roll_location').val(location);
    });

    $(document).on('keyup', "#roll_location_comm", function() {
        let location = $(this).val();
        $('.roll_location').val(location);
    });
    $(document).on('change', "#recDesign", function() {
        let recDesign = $('#recDesign').val();
        if (recDesign) {
            $('.itemId').val(recDesign).select2().change();
        }
    });

    $(document).on('change', "#pg_unit_comm", function() {
        let unit = $('#pg_unit_comm').val();
        if (unit) {
            $('.unit').val(unit).change();
        }
    });
    // # TODO : write a doCalculation for such that a calculation fo all invoice shall get done

    function doCalculation() {
        // Calculate the total item amount
        let itemTotal = 0;
        $(".roll_qty").each(function() {
            let tr = $(this).closest('tr');
            let rollQty = parseFloat($(this).val()) || 0;
            let rollRate = parseFloat(tr.find('.roll_rate').val()) || 0;
            let rollAmount = rollQty * rollRate;
            tr.find('.rollAmount').val(rollAmount.toFixed(2));
            itemTotal += rollAmount;
        });
        $('#pg_item_total').val(itemTotal.toFixed(2));

        // Calculate the discount amount
        const discountAmt = parseFloat($('#pg_discount_amt').val()) || 0;
        const netItemTotal = itemTotal - discountAmt;
        $('#pg_net_total').val(netItemTotal.toFixed(2));

        // Add freight and additional charges
        const freightAmt = parseFloat($('#pg_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#pg_additional').val()) || 0;
        const totalBeforeGST = netItemTotal + freightAmt + additionalAmt;

        // Calculate GST
        const gstPercentage = parseFloat($('#pg_gst_per').val()) || 0;
        const gstAmt = (totalBeforeGST * gstPercentage) / 100;
        $('#pg_gst_amt').val(gstAmt.toFixed(2));

        // Calculate the final total amount
        const finalTotal = totalBeforeGST + gstAmt;
        $('#pg_total').val(finalTotal.toFixed(2));

        // Handle rounding if enabled
        const isRoundChecked = $('#pg_round_status').is(':checked');
        let roundedTotal = finalTotal;
        let roundAmt = 0;

        if (isRoundChecked) {
            roundedTotal = Math.round(finalTotal);
            roundAmt = roundedTotal - finalTotal;
        }

        $('#pg_round_amt').val(roundAmt.toFixed(2));
        $('#pg_total').val(roundedTotal.toFixed(2));
        // Calculate totals for Quantity, Net Weight, Gross Weight, and Amount
        let totalQty = 0;
        let totalNetWt = 0;
        let totalGrossWt = 0;
        let totalAmount = 0;

        $(".roll_qty").each(function() {
            totalQty += parseFloat($(this).val()) || 0;
        });

        $(".roll_net_wt").each(function() {
            totalNetWt += parseFloat($(this).val()) || 0;
        });

        $(".roll_gross_wt").each(function() {
            totalGrossWt += parseFloat($(this).val()) || 0;
        });

        $(".rollAmount").each(function() {
            totalAmount += parseFloat($(this).val()) || 0;
        });

        // Append calculated totals to the respective fields
        $("#totalQty").text(totalQty.toFixed(2));
        $("#totalNetWt").text(totalNetWt.toFixed(2));
        $("#totalGrossWt").text(totalGrossWt.toFixed(2));
        $("#totalAmount").text(totalAmount.toFixed(2));
        // Calculate GRN Summary
        let totalQtySent = 0;
        let totalPrevReceived = 0;
        let totalCurrentReceived = 0;

        // Ensure arrays are initialized to avoid errors
        const rollSentList = Array.isArray(rollSentListJson) ? rollSentListJson : [];
        const rollReceivedList = Array.isArray(rollReceivedListJson) ? rollReceivedListJson : [];

        // Calculate total quantity sent
        rollSentList.forEach(item => {
            totalQtySent += parseFloat(item.roll_qty) || 0;
        });

        // Calculate total previously received quantity
        rollReceivedList.forEach(item => {
            totalPrevReceived += parseFloat(item.roll_qty) || 0;
        });

        // Calculate total currently received quantity
        $(".roll_qty").each(function() {
            totalCurrentReceived += parseFloat($(this).val()) || 0;
        });

        // Calculate balance to receive and short percentage
        const totalBalanceToReceive = totalQtySent - (totalPrevReceived + totalCurrentReceived);
        const shortPercentage = totalQtySent > 0 ? (totalBalanceToReceive / totalQtySent) * 100 : 0;

        // Update the GRN Summary fields
        $("#totalQtySent").text(totalQtySent.toFixed(2));
        $("#totalPrevReceived").text(totalPrevReceived.toFixed(2));
        $("#totalCurrentReceived").text(totalCurrentReceived.toFixed(2));
        $("#totalBalanceToReceive").text(totalBalanceToReceive.toFixed(2));
        $("#shortPercentage").text(shortPercentage.toFixed(2) + "%");
    }
    // On key on the form recalculate the total 
    $(document).on('change blur keyup keydown', '.poit_item, #pg_item_total, #pg_gst_per, #pg_frieght,#pg_additional, #pg_round_status, #pg_total,.roll_qty,.roll_rate,.roll_net_wt,.roll_gross_wt', function() {
        doCalculation();
    })

    $(document).on('change', '.unit', function() {
        const selectedUnitId = $(this).val();
        const row = $(this).closest('tr');
        const qtyInput = row.find('.roll_qty');

        // Find the unit details from unitListJson
        const selectedUnit = unitListJson.find(unit => unit.munId == selectedUnitId);

        if (selectedUnit) {
            // Set the step and min attributes for the quantity input
            qtyInput.attr('step', selectedUnit.uni_step);
            qtyInput.attr('min', 0); // Assuming minimum value is always 0
        }
    });
    // Listen for changes in the #psi_no_pcs field
    let pcs = $('#pg_pr_pc_no').val();
    $(document).on('change', "#pg_pr_pc_no", function() {
        pcs = $(this).val();
        processInwardRolls(pcs);
    })
    $(document).on('click', "#addPcs", function() {
        processInwardRolls(++pcs);
        doCalculation()
        $('#pg_pr_pc_no').val(pcs);

    })

    $(document).on('click', ".removePcs", function() {
        var tr = $(this).closest('tr');
        tr.remove();
        newPcCount = pcs - 1;
        processInwardRolls(--pcs);
        doCalculation();
        reassignRollNoOnDeleteRow();
        $('#pg_pr_pc_no').val(newPcCount);
    })

    function reassignRollNoOnDeleteRow() {
        if (stillUpdateStatus == 0) {
            rollNoToInc = rollNoToInc || parseInt(rollIncNo);
            let rollNoToIncRef = parseInt(rollNoToInc);
            $(".roll_no_pc").each(function() {
                $(this).val(rollSuffix + rollNoToIncRef);
                rollNoToIncRef++;
            });
            pcCount = $(".roll_no_pc").length + 1;
        }
    }

    $(document).on('keyup change', '#pg_discount_per', function() {
        const discountPercentage = parseFloat($(this).val()) || 0;
        const itemTotal = parseFloat($('#pg_item_total').val()) || 0;

        if (discountPercentage > 99) {
            showNotification("Discount percentage cannot exceed 99%", "warning");
            $(this).val(99);
            return;
        }

        const discountAmount = (itemTotal * discountPercentage) / 100;
        $('#pg_discount_amt').val(discountAmount.toFixed(2));
        doCalculation();
    });

    $(document).on('keyup change', '#pg_discount_amt', function() {
        const discountAmount = parseFloat($(this).val()) || 0;
        const itemTotal = parseFloat($('#pg_item_total').val()) || 0;

        if (discountAmount > itemTotal) {
            showNotification("Discount amount cannot exceed item total", "warning");
            $(this).val(itemTotal.toFixed(2));
            return;
        }

        const discountPercentage = (discountAmount / itemTotal) * 100;
        $('#pg_discount_per').val(discountPercentage.toFixed(2));
        doCalculation();
    });
    //  form sublimation------------------------------------------------------
    $("form#invoiceForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        submitRollData()
    })

    function submitRollData() {
        let subType = $('.itemSubmitBtn').attr('data-submit');
        $('.itemSubmitBtn').html(spinner).prop('disabled', true);
        var loggedUserId = $('#user_id').val();
        var opt = $('.itemSubmitBtn').attr('data-id');
        var btnText = subType ? 'save' : 'Update';
        var url;
        var formData = new FormData($('#invoiceForm')[0]);
        $(".roll_sample").each(function(index) {
            let isChecked = $(this).is(":checked");
            let sampleValue = isChecked ? 1 : 0;
            formData.append(`roll_sample[${index}]`, sampleValue); // Append roll_sample data
        });
        if (subType == 'save') {
            // Add New Roll to SalesReturn Invoice
            url = '/addProcessGrnItemAjax'; // Adjust the URL as needed
            formData.append('loggedUserId', loggedUserId);
            formData.append('labId', loggedShopId);
        } else {
            var pgId = $('.itemSubmitBtn').attr('data-pgId');
            url = '/updateProcessGrnItemAjax';
            formData.append('pgId', pgId);
            formData.append('loggedUserId', loggedUserId);
            formData.append('labId', loggedShopId);
        }
        $.ajax({
            url: url,
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            processData: false,
            contentType: false,
            method: 'post',
            dataType: 'json',
            success: function(data) {
                showNotification(data.msg, data.status == 200 ? 'success' : 'warning');
                if (data.status == 200) {
                    invoiceJsonData = data.invoiceData;
                    rollJsonData = data.rollData;
                    refreshManageRollForm()
                    $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                    $("#submitBtnpostion").empty().append(saveBtns);
                    updateStatus = 0;
                    stillUpdateStatus = 0;
                }
            },
            error: function(xhr) {
                updateStatus = 0;
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.itemSubmitBtn').html(btnText).prop('disabled', false);
            }
        });
    }
    // Refresh the form -------------------------------

    function refreshManageRollForm() {
        $("form#invoiceForm")[0].reset();
        updateStatus = 0;
        stillUpdateStatus = 0;
        $('#rollContainerReceived').html('Please Select Item.');
        $('#rollContainerSent').html('Please Select Item.');
        $('#rollContainer').empty();
        getInvoiceNo();
        $('#pg_pr_no').empty().append('<option>Please Select Customer.</option>');
        $("#submitBtnpostion").empty().append(saveBtns);
    }
    // Manage GRN List & Closed GRN Management---------------------------
    $(document).on('click', '.listGrn', function() {
        $("#poListModal").modal('show');
        getListOGrns();
    })
    $(document).on('click', '.forceClosedList', function() {
        $("#forcedCloseModal").modal('show');
        getListClosed();
    })

    $(document).on('change', '#listLimit', function() {
        getListClosed();
    })
    $(document).on('change', '#listLimit2', function() {
        getListOGrns();
    })

    function getListOGrns() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $('#poListView').html(spinner);
        $.ajax({
            url: 'getListOfProcessGrnRollAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                ProcessGrnList = response.ProcessGrnList;
                loadListOfSGrnEntry();
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function getListClosed() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $('#poListView').html(spinner);
        $.ajax({
            url: 'getListOfProcessForceClosedGrnRollAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                ProcessGrnForceCloseList = response.ProcessGrnList;
                loadListForcedClosed(ProcessGrnForceCloseList);
                loadSupplierList(ProcessGrnForceCloseList)
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function loadSupplierList(data) {
        let uniqueSuppliers = [];
        let supplierOptions = '<option value="">Please select Supplier</option>';

        data.forEach(supplier => {
            if (!uniqueSuppliers.some(unique => unique.leg_id === supplier.leg_id)) {
                uniqueSuppliers.push(supplier);
                supplierOptions += `<option value="${supplier.leg_id}">${supplier.leg_id} ${supplier.tlc_short_code}-${supplier.leg_name}</option>`;
            }
        });

        $('#inw_supplier').html(supplierOptions).select2({
            dropdownParent: $('#forcedCloseModal'),
        });
    }
    // Function to handle supplier filtering in the forced close modal
    $(document).on('change', '#inw_supplier', function() {
        const supplierId = $(this).val();
        const searchText = $('#searchText2').val();

        // Filter data based on supplier and search criteria
        const filteredData = ProcessGrnForceCloseList.filter(el => {
            const matchesSupplier = supplierId === '' || el.leg_id === supplierId;
            const matchesSearch = searchText === '' || (el.pg_tnx_no && el.pg_tnx_no.toLowerCase().includes(searchText.toLowerCase()));
            return matchesSupplier && matchesSearch;
        });

        // Render the filtered data
        loadListForcedClosed(filteredData);
    });

    $(document).on('keyup', '#searchText', function() {
        loadListOfSGrnEntry();
    })
    $(document).on('keyup', '#searchText2', function() {
        loadListForcedClosed(ProcessGrnForceCloseList);
    })

    function loadListForcedClosed(data) {
        $('#forcedCloseModalView').html('');
        var searchText = $('#searchText2').val();
        // Filter data based on search criteria
        result = searchText == '' ? data : data.filter(el => {
            if (el.poil_tnx_no) {
                return el.poil_tnx_no.toLowerCase().includes(searchText.toLowerCase());
            }
        });
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProcessGrn =
                `<button type="button" data-pgId="${value.poil_id}" data-id="${value.poil_status}" id="open${value.poil_id}" class="btn btn-sm btn-primary  forcesClosedBtn" data-id="0"><i class='bx bx-lock-open-alt' ></i></button>`;
            let editBtnGrn =
                `<button type="button" data-pgId="${value.poil_id}" data-id="${value.poil_status}" id="close${value.poil_id}" class="btn btn-sm btn-danger  forcesClosedBtn" data-id="1"><i class='bx bx-lock-alt' ></i></button>`;
            // let editBtnGrn = '';
            let preViewBtn = `<button type="button" data-pgId="${value.poil_id}" id="close${value.poil_id}" class="btn btn-sm btn-primary preViewBtn" data-pgNo="${value.poil_tnx_no}" data-id="1"><i class='bx bx-expand' ></i></button>`;

            var actBtn = value.poil_status == 0 ? deleteBtnProcessGrn : editBtnGrn;
            var actBtnPo =
                accessType >= 4 ? `${actBtn} ${preViewBtn}` :
                accessType >= 3 ? `${actBtn}` : `${preViewBtn}` ?
                accessType >= 2 ? `${actBtn}` : `${preViewBtn}` : "-";

            let send = parseFloat(value.qtySend) || 0
            let received = parseFloat(value.qtyReceived) || 0
            let grnCount = parseInt(value.grnCount, 10) || 0
            let grnDetailBtn = grnCount > 0 ?
                `<button type="button" class="btn btn-sm btn-outline-primary grnDetailBtn" data-poil-id="${value.poil_id}" data-poil-no="${value.poil_tnx_no}">${grnCount}</button>` :
                `<span class="badge bg-secondary">0</span>`;
            const balQty = send - received;
            const shortPercentage = send > 0 ? ((balQty / send) * 100) : 0;
            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.poil_tnx_no}</td>
                                <td>${value.poil_date}</td>
                                <td>${value.leg_name}</td>
                                <td>${grnDetailBtn}</td>
                                <td>${send}</td>
                                <td>${received}</td>
                                <td>${balQty || 0}</td>
                                <td>${(shortPercentage || 0).toFixed(2)}%</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPoList += `<tr><td colspan="10">No Data</td> </tr>`;
        }
        $('#forcedCloseModalView').append(outputPoList);
    }

    function buildProcessDetailTable(data, tableType) {
        if (!data || data.length === 0) {
            return `<div class="text-muted">No Data Found</div>`;
        }

        let rows = '';
        data.forEach((item, index) => {
            const invoiceInfo = tableType === 'received' ? `<td>${item.pg_no || '-'}</td><td>${item.shop_name || '-'}</td><td>${formatProcessDate(item.pg_date)}</td>` : '';
            rows += `<tr>
                <td>${index + 1}</td>
                <td>${item.roll_no || '-'}</td>
                <td>${(typeof itemCodeDisplay === 'function' ? itemCodeDisplay(item) : ('ST/' + (item.roll_mat_id || '-')))} - ${item.item_name || '-'}</td>
                <td>${item.roll_hsn || '-'}</td>
                <td>${formatProcessQty(item.roll_qty)} ${item.uni_code || ''}</td>
                ${invoiceInfo}
            </tr>`;
        });

        const extraHeader = tableType === 'received' ? '<th>GRN No</th><th>Shop Name</th><th>GRN Date</th>' : '';
        return `<table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Roll No</th>
                    <th>Material</th>
                    <th>HSN</th>
                    <th>Qty</th>
                    ${extraHeader}
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>`;
    }

    function buildReceivedGrnSections(receivedRolls) {
        if (!receivedRolls || receivedRolls.length === 0) {
            return `<div class="text-muted">No GRN received yet for this process challan.</div>`;
        }

        const groupedData = {};
        receivedRolls.forEach(item => {
            const grnNo = item.pg_no || 'Unknown GRN';
            if (!groupedData[grnNo]) {
                groupedData[grnNo] = [];
            }
            groupedData[grnNo].push(item);
        });

        return Object.keys(groupedData).map(grnNo => {
            const groupRows = groupedData[grnNo];
            const totalQty = groupRows.reduce((sum, item) => sum + (parseFloat(item.roll_qty) || 0), 0);
            const firstRow = groupRows[0];
            return `<div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><strong>${grnNo}</strong> | ${formatProcessDate(firstRow.pg_date)} | ${firstRow.shop_name || '-'}</span>
                    <span>Total Qty: ${formatProcessQty(totalQty)}</span>
                </div>
                <div class="card-body p-0">
                    ${buildProcessDetailTable(groupRows, 'received')}
                </div>
            </div>`;
        }).join('');
    }

    function formatProcessQty(value) {
        return (parseFloat(value) || 0).toFixed(2);
    }

    function formatProcessDate(value) {
        if (!value) {
            return '-';
        }

        const dateValue = new Date(value);
        return Number.isNaN(dateValue.getTime()) ? value : dateValue.toLocaleDateString();
    }

    function renderProcessGrnDetail(data, poilNo) {
        const sentRolls = data.rollSentList || [];
        const receivedRolls = data.rollReceivedList || [];
        const sentQty = sentRolls.reduce((sum, item) => sum + (parseFloat(item.roll_qty) || 0), 0);
        const receivedQty = receivedRolls.reduce((sum, item) => sum + (parseFloat(item.roll_qty) || 0), 0);
        const balanceQty = sentQty - receivedQty;

        return `<div class="mb-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-4"><div class="border rounded p-3"><strong>Process Challan</strong><br>${poilNo}</div></div>
                    <div class="col-md-2"><div class="border rounded p-3"><strong>Send Qty</strong><br>${formatProcessQty(sentQty)}</div></div>
                    <div class="col-md-2"><div class="border rounded p-3"><strong>Received Qty</strong><br>${formatProcessQty(receivedQty)}</div></div>
                    <div class="col-md-2"><div class="border rounded p-3"><strong>Balance</strong><br>${formatProcessQty(balanceQty)}</div></div>
                    <div class="col-md-2"><div class="border rounded p-3"><strong>No. of GRN</strong><br>${receivedRolls.length > 0 ? new Set(receivedRolls.map(item => item.pg_no || '')).size : 0}</div></div>
                </div>
                <div class="mb-4">
                    <h6>Sent Roll Details</h6>
                    ${buildProcessDetailTable(sentRolls, 'sent')}
                </div>
                <div>
                    <h6>Received GRN Details</h6>
                    ${buildReceivedGrnSections(receivedRolls)}
                </div>
            </div>`;
    }

    function loadListOfSGrnEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? ProcessGrnList : ProcessGrnList.filter(el => el.pg_tnx_no && el.pg_tnx_no.toLowerCase().includes(
            searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProcessGrn =
                `<button type="button" data-pgId="${value.pg_id}" id="delete${value.pg_id}" class="btn btn-sm btn-danger deleteBtnProcessGrn" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnGrn =
                `<button type="button" data-pgId="${value.pg_id}" id="edit${value.pg_id}" class="btn btn-sm btn-primary editBtnGrn" data-id="1"><i class="bx bx-pencil"></i></i></button>`;
            // let editBtnGrn = '';
            let printBtnSalesReturn =
                `<button type="button" data-pgId="${value.pg_id}" id="print${value.pg_id}" class="btn btn-sm btn-primary printBtnSalesReturn" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.til_status == 0 ? editBtnGrn + deleteBtnProcessGrn : value.til_status == 1 ? editBtnGrn + deleteBtnProcessGrn : printBtnSalesReturn;
            var actBtnPo =
                accessType >= 4 ? `${editBtnGrn} ${deleteBtnProcessGrn} ${printBtnSalesReturn}` :
                accessType >= 3 ? `${editBtnGrn} ${deleteBtnProcessGrn}` : `${printBtnSalesReturn}` ?
                accessType >= 2 ? `${editBtnGrn} ${deleteBtnProcessGrn}` : `${printBtnSalesReturn}` :
                accessType >= 1 ? `${printBtnSalesReturn}` : "-";
            // var tranferStaus = value.til_status == 1 ? 'Accepted' : 'In Transit';
            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.pg_no}</td>
                                <td>${value.pg_date}</td>
                                <td>${value.leg_name}</td>
                                <td>${value.userFirstName}</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPoList += `<tr><td colspan="9">No Data</td> </tr>`;
        }
        $('#poListView').append(outputPoList);
    }
    //-------------------------------------- Edit Functionality For GRN--------------------------------

    $(document).on('click', '.editBtnGrn', function() {
        let pgId = $(this).attr('data-pgId');
        getGrnDataToEdit(pgId);
        isNotForEdit = true;
        var updateBtns =
            `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-pgId="${pgId}" data-submit="update">Update</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);
    })

    function getGrnDataToEdit(pgId) {
        $('#edit' + pgId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getProcessGrnDetailsAjax', // Adjust the URL as needed
            type: 'POST',
            data: {
                pgId: pgId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                $('#edit' + pgId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
                if (data.status === 200) {
                    // Populate form fields with the data
                    $("#pg_pr_no").html(`<option value='${data.grnData.pg_poil_id}'>${data.grnData.poil_tnx_no} - ${data.grnData.poil_date} </option>`);
                    $('#pg_no').val(data.grnData.pg_no);
                    $('#pg_date').val(data.grnData.pg_date);
                    $('#pg_customer').val(data.grnData.poil_supplier).change();
                    $('#pg_pr_no').val(data.grnData.pg_poil_id).change();
                    $('#pg_remark').val(data.grnData.pg_remark);
                    $('#pg_batch_no').val(data.grnData.pg_batch_no);
                    $('#pg_fold_len').val(data.grnData.pg_fold_len);
                    $('#pg_job_rate').val(data.grnData.pg_job_rate);
                    $('#pg_unit_comm').val(data.grnData.pg_unit_comm).change();
                    $('#pg_gst_per').val(data.grnData.pg_gst_per).change();
                    $('#pg_hsn').val(data.grnData.pg_hsn).change();
                    $('#pg_discount_per').val(data.grnData.pg_discount_per);
                    $('#pg_discount_amt').val(data.grnData.pg_discount_amt);
                    $('#pg_frieght').val(data.grnData.pg_frieght);
                    $('#pg_additional').val(data.grnData.pg_additional);
                    $('#pg_total').val(data.grnData.pg_total);
                    $('#pg_net_total').val(data.grnData.pg_net_total);
                    $('#pg_ref_doc').val(data.grnData.pg_ref_doc);
                    $('#pg_ref_doc_date').val(data.grnData.pg_ref_doc_date);
                    $('#pg_stock_type').val(data.grnData.pg_stock_type);
                    $('#pg_roll_lump').val(data.grnData.pg_roll_lump);

                    // Load Invoice Level Ite Related Data
                    itemListWithRateJson = data.itemListWithRate;
                    rollSentListJson = data.rollSentList;
                    rollReceivedListJson = data.rollReceivedList;
                    renderTheSelectedDataToCreateGRN();
                    // Load roll data into the table
                    pcs = data.rollData.length;
                    $('#pg_pr_pc_no').val(pcs);
                    processInwardRolls(pcs);
                    data.rollData.forEach((roll, index) => {
                        const rowIndex = index + 1;
                        if (index == 0) {
                            $(`#pg_unit_comm`).val(roll.roll_unit).change();
                        }
                        if (roll.roll_sample == 1) {
                            $(`#roll_sample${rowIndex}`).prop('checked', true);
                        } else {
                            $(`#roll_sample${rowIndex}`).prop('checked', false);
                        }
                        $(`#roll_no${rowIndex}`).val(roll.roll_no);
                        $(`#itemId${rowIndex}`).val(roll.roll_mat_id).change();
                        $(`#bachNo${rowIndex}`).val(roll.roll_batch);
                        $(`#roll_qty${rowIndex}`).val(roll.roll_qty);
                        $(`#roll_unit${rowIndex}`).val(roll.roll_unit).change();
                        $(`#roll_rate${rowIndex}`).val(roll.roll_rate);
                        $(`#roll_net_wt${rowIndex}`).val(roll.roll_net_wt);
                        $(`#roll_gross_wt${rowIndex}`).val(roll.roll_gross_wt);
                        $(`#roll_fold_len${rowIndex}`).val(roll.roll_fold_len);
                        $(`#rollAmount${rowIndex}`).val((roll.roll_qty * roll.roll_rate).toFixed(2));
                        $(`#roll_location${rowIndex}`).val(roll.roll_location);
                        $(`#roll_remark${rowIndex}`).val(roll.roll_remark);
                        $(`#roll_id${rowIndex}`).val(roll.roll_id);
                    });

                    doCalculation(); // Recalculate totals
                    updateStatus = 0;
                    $('#poListModal').modal('hide');
                    storeInputValues();
                } else {
                    showNotification(data.msg, 'warning');
                }
            },
            error: function(xhr) {
                $('#edit' + pgId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
            }
        });
    }





    // Net Weight Calculation
    $(document).on('change blur', '.roll_qty, .itemId', function() {
        calculateNetWeight();
    });

    function calculateNetWeight() {
        $('.roll_qty').each(function() {
            const row = $(this).closest('tr');
            const qty = parseFloat($(this).val()) || 0;
            const dataId = row.data('id');
            const selectedItemId = $(`#itemId${dataId}`).val();

            if (selectedItemId) {
                const selectedItem = itemListJson.find(item => item.item_id == selectedItemId);
                if (selectedItem) {
                    const itemWeight = parseFloat(selectedItem.item_weight) || 0;

                    // Calculate net weight based on quantity and item weight
                    const netWeight = qty * itemWeight;

                    $(`#roll_net_wt${dataId}`).val(netWeight.toFixed(3));
                }
            }
        });
    }

    // -------------------------------------- Action Btn
    $(document).on('click', '.deleteBtnProcessGrn', function() {
        let pgId = $(this).attr('data-pgId');
        if (confirm('Are you sure do you want to delete Process GRN ?')) {
            deleteSalesReturn(pgId)
        }
    })
    $(document).on('click', '.forcesClosedBtn', function() {
        let Id = $(this).attr('data-id');
        let pgId = $(this).attr('data-pgId');
        let word = Id == 0 ? 'Close' : 'Open';
        if (confirm(`Are you sure do you want to ${word} Process Challan ?`)) {
            closedProcess(pgId, Id)
        }
    })
    $(document).on('click', '.preViewBtn', function() {
        let pgId = $(this).attr('data-pgId');
        let pgNo = $(this).attr('data-pgNo');
        $('.poilHeader').empty().html(`Process Details - ${pgNo}`);
        $('#preView').html(`<div class="text-center py-3">${spinner} Loading process details...</div>`);
        $('#preViewModal').modal('show');
        $.ajax({
            url: 'getProcessChallanBasedDetailsAjax',
            type: 'POST', // Set method to POST
            data: {
                processChallanId: pgId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                $('#preView').empty().append(renderProcessGrnDetail(data, pgNo));
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
                $('#preView').html('<div class="text-danger">Unable to load process details.</div>');
            }
        });
    })

    $(document).on('click', '.grnDetailBtn', function() {
        let processChallanId = $(this).data('poil-id');
        let poilNo = $(this).data('poil-no');

        $('.poilHeader').empty().html(`GRN Details - ${poilNo}`);
        $('#preView').html(`<div class="text-center py-3">${spinner} Loading GRN details...</div>`);
        $('#preViewModal').modal('show');

        $.ajax({
            url: 'getProcessChallanBasedDetailsAjax',
            type: 'POST',
            data: {
                processChallanId: processChallanId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                $('#preView').empty().append(renderProcessGrnDetail(data, poilNo));
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
                $('#preView').html('<div class="text-danger">Unable to load GRN details.</div>');
            }
        });
    })

    function loadSendRollDes(data) {
        let uniqueDesigns = new Set();
        data.forEach(item => {
            if (item.roll_mat_id) {
                uniqueDesigns.add(item.roll_mat_id);
            }
        });
        var $select = $('#sendDesign');
        $select.html('');
        $select.append(`<option selected value="">Please select Items </option>`)
        uniqueDesigns.forEach(design => {
            const matchedItem = itemListJson.find(item => item.item_id == design);
            if (matchedItem && matchedItem.item_id === design) {
                $select.append($("<option></option>").attr("value", matchedItem.item_id).text(addLeadingZero(matchedItem) + '-' + matchedItem.item_name));
            }
        });
        $select.select2({
            dropdownParent: $('#invoiceForm'),
        })
        console.log('workingSend');

    }


    function recDesignSelect() {
        console.log('workingRec');

        // Append options to the receiving design select elements
        var $recDesignSelect = $('#recDesign');
        $recDesignSelect.html('');
        $recDesignSelect.append(`<option selected value="">Please select Receiving Design </option>`);
        $.each(itemListJson, function(index, value) {
            $recDesignSelect.append($("<option></option>").attr("value", value.item_id).text(addLeadingZero(value) + '-' + value.item_name));
        });
        $recDesignSelect.select2({
            dropdownParent: $('#invoiceForm'),
        });
    }

    function closedProcess(pgId, Id) {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id
        let status = Id == 0 ? 1 : 0;

        $.ajax({
            url: 'closedProcessGrnAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                Id: status,
                pgId: pgId,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                ProcessGrnForceCloseList = response.ProcessGrnList;
                if (response.status == 200) {
                    loadListForcedClosed(ProcessGrnForceCloseList);
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function deleteSalesReturn(pgId) {
        $('#delete' + pgId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteProcessGrnAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                pgId: pgId,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + pgId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                ProcessGrnList = response.ProcessGrnList;
                if (response.status == 200) {
                    loadListOfSGrnEntry();
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#delete' + pgId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }


    $(document).on('click', '.printBtnSalesReturn', function() {
        let pgId = $(this).attr('data-pgId');
        $('#print' + pgId).html(spinner);
        printInvoice(pgId);
    })

    function printInvoice(ID) {
        $.ajax({
            url: '/processGRNPrint', // Use determined URL
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                Id: ID,
            },
            success: function(data) {
                PrintElem(data);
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



    $(document).on("blur", ".roll_location_comm", function() {
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_location").val(loc);
        }
    });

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
        matches.forEach((match) => {
            const suggestionItem = $(`<div class="suggestion-item">${match.loc_name}</div>`);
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
</script>