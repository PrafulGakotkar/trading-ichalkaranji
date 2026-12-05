<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addTransport'); ?>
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
</style>
<div class="modal fade" id="poListModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">List <?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search Invoice No">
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
                                            <th>Supplier</th>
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

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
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
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> List Purchase Return</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="pri_tnx_type">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="pri_tnx_type" name="pri_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="pri_no">
                            <label for="pri_no" class="form-label my-0">Purchase Return No *</label>
                            <input type="text" class="form-control" id="pri_no" name="pri_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="pri_date">
                            <label for="pri_date" class="form-label my-0">Purchase Return Date *</label>
                            <input type="date" class="form-control" id="pri_date" value="<?php echo date('Y-m-d'); ?>" name="pri_date" required="">
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6" data-wf-field="pri_supplier">
                            <label for="pri_supplier" class="form-label my-0">Supplier *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="pri_supplier" name="pri_supplier">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pri_pr_no" class="form-label my-0 ">Invoice No</label>
                            <select class="form-control select2" id="pri_pr_no" name="pri_pr_no">
                            </select>
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="pri_trans_on" class="form-label my-0">Transportation On *</label>
                            <select class="form-control" id="pri_trans_on" name="pri_trans_on">
                                <option value="1">On Party</option>
                                <option value="2">On Us</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="pri_trans_by">
                            <label for="pri_trans_by" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="pri_trans_by" name="pri_trans_by" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-7 col-md-6 col-sm-6" data-wf-field="pri_remark">
                            <label for="pri_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="pri_remark" name="pri_remark" placeholder="Remark">
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row">
                        <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                            <div class="border-roll">
                                <div class="border-bottom">
                                    <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px;">Rolls Added To Return</h5>
                                </div>
                                <div id="rollContainerAdded">1</div>
                            </div>
                        </div>
                        <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                            <div class="border-roll">
                                <div class="border-bottom">
                                    <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px;">Rolls In Stock</h5>
                                </div>
                                <div id="rollContainerStocked">1</div>
                            </div>
                        </div>
                    </div>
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
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_item_total" id="pri_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99" name="pri_discount_per" id="pri_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_discount_amt" id="pri_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_net_total" id="pri_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_frieght" id="pri_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_additional" id="pri_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="pri_gst_per" name="pri_gst_per" readonly>
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_gst_amt" id="pri_gst_amt" placeholder="GST  Amt" readonly>
                        </div>

                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="pri_round_status" checked>
                                <label class="form-check-label" for="pri_round_status"><input class="form-control" type="number" min="0" step="0.01" name="pri_round_amt" id="pri_round_amt" placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="pri_total" id="pri_total" placeholder="Total Invoice Amount">
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div class="row">
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <label for="gst_option" class="form-label my-0">Debit Amount Base On </label>
                            <div>
                                <input type="radio" id="with_gst" name="gst_option" value="with_gst" checked>
                                <label for="with_gst">With GST</label>
                                <input type="radio" id="without_gst" name="gst_option" value="without_gst">
                                <label for="without_gst">Without GST</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="crDrAmt" class="form-label my-0">Debit Amount</label>
                            <input class="form-control" type="number" min="0" step="0.01" name="crDrAmt" id="crDrAmt"
                                placeholder="Debit Amount">
                        </div>
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <label for="narration" class="form-label my-0">Narration</label>
                            <input class="form-control" type="text" name="narration" id="narration"
                                placeholder="Narration">
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div class="modal-footer">
                        <div id="submitBtnpostion"></div>
                        <div class="">
                            <button type="button" class="btn btn-sm btn-primary ms-1 btn-refresh">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_customer.js"></script>
<script src="pages_js\common\add_transport.js"></script>
<script>
    let updateStatus = 0;
    // variable for the item count
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;

    $("#submitBtnpostion").empty().append(saveBtns);
    $(document).on('click', '.btn-refresh', function() {
        refreshManageRollForm();
    });

    getInvoiceNo();
    $(document).on('change', '#pri_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#pri_tnx_type').val();
        $.ajax({
            url: '/getPurchaseReturnNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#pri_no').val(data.priNo);

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    let supplierJsonData;

    function loadCustomer() {
        $.ajax({
            url: '/getSupplierAndCustomerAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                supplierJsonData = data.supplierList;

                let custOption = 'Please select Supplier';
                custOption += customerJsonData.map(customer => {
                    return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
                }).join();

                $('#pri_supplier').append(custOption);


            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    //  Manage Customer-------------------------------

    function customerTableLoad() {
        let customerId = $('#pri_supplier').val();
        loadCustomer()
        $('#pri_supplier').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (customerId != '') {
            $('#pri_supplier').val(customerId).change();
        }
    }

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#pri_supplier').val();
        if (customerId) {
            loadCustomerDataUpdate(customerId);
        } else {
            // Add
            resetForm("#customerModalForm", '#button-customer');
            addSubmitBtn("#customerModalSubmitBtn", saveBtn);
            $("#customerModal").modal("show");
        }
    })
    //  Manage Transport -------------------------------

    function transTableLoad() {
        let tansId = $('#pri_trans_by').val();
        loadSelectTransport('pri_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#pri_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#pri_trans_by').val(tansId).change();
        }
    }

    function loadSelectTransport(selectEle, data, optVal, optText, val, text) {
        var $select = $("select[name='" + selectEle + "']");
        $select.empty();
        $select.append($("<option></option>").attr("value", '').text('Please select'));
        if (val != undefined) {
            $select.append($("<option></option>").attr("value", val).text(text));
        }
        $.each(data, function(index, item) {
            $select.append($("<option></option>").attr("value", item[optVal]).text(item[optText]));
        });
    }
    $(document).on('click', '#button-transport', function() {
        let transId = $('#pri_trans_by').val();
        if (transId) {
            loadTransportDataUpdate(transId);
        } else {
            // Add
            resetForm("#transportModalForm", '#button-transport');
            addSubmitBtn("#transportModalSubmitBtn", saveBtn);
            $("#transportModal").modal("show");
        }
    })

    //  roll return -------------------------------

    $('#rollContainerAdded').html('Please Select Item.');
    $('#rollContainerStocked').html('Please Select Item.');
    var itemAddedToChallan = [];
    var itemInStock = [];
    let itemJsonData

    function refreshManageRollForm() {
        $("form#invoiceForm")[0].reset();
        itemJsonData = []
        $('#rollContainerAdded').html('Please Select Item.');
        $('#rollContainerStocked').html('Please Select Item.');
        loadInvoiceData();
        getInvoiceNo();
        $('#pri_pr_no').append('<option>Please Select Supplier.</option>');
        $("#submitBtnpostion").empty().append(saveBtns);

    }

    $(document).on('change', '#pri_supplier', function() {
        var itemIdSelected = $('#pri_supplier').val();
        if (itemIdSelected) {
            getStockOfSelectedItem(itemIdSelected);

        }

    })


    let invoiceCalListData, gstListJson;

    function getStockOfSelectedItem(itemIdSelected) {
        $('#rollContainerAdded').html(spinner + " - Checking Data");
        $('#rollContainerStocked').html(spinner + " - Getting Stock Details");
        $.ajax({
            url: 'getSupplierRollDataAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                itemIdSelected: itemIdSelected,
                shopId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                itemInStock = data.rollList;
                itemJsonData = data.rollList;
                invoiceNoListData = data.invoiceList
                invoiceCalListData = data.invoiceCalList
                gstListJson = data.gstData;
                if (invoiceNoListData <= 0) {
                    showNotification("No Invoice Found", 'warning')
                }
                loadInvoiceNoList(invoiceNoListData);
                loadGstOptionToSelect();
                checkAlreadyAddedPCsToAddedStockArray();

            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    // Gst Append Functionality 

    function loadGstOptionToSelect() {
        var $select = $('#pri_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }

    function loadInvoiceNoList(data) {
        var $select = $("#pri_pr_no")
        $select.empty();
        $select.append(
            '<option selected value="">Please Select Invoice</option>'
        );
        $.each(data, function(index, item) {
            $select.append(
                $("<option></option>").attr("value", item.inw_id).text(item.inw_no)
            );
        });
    }

    $(document).on('change', "#pri_pr_no", function() {
        let invoiceId = $(this).find("option:selected").text();
        let inwId = $(this).val();
        filterByInvoiceNo(invoiceId);
        setCalAccordingInvoice(inwId)
    })

    function filterByInvoiceNo(invoiceId) {

        if (invoiceId == 'Please Select Invoice') {
            itemInStock = itemJsonData;
            checkAlreadyAddedPCsToAddedStockArray()
        } else {
            itemInStock = itemJsonData.filter(stockItem => stockItem.inw_no == invoiceId);
            checkAlreadyAddedPCsToAddedStockArray()
        }

    }

    function checkAlreadyAddedPCsToAddedStockArray() {
        itemAddedToChallan.forEach(addedItem => {
            itemInStock = itemInStock.filter(stockItem => stockItem.roll_id !== addedItem.roll_id);
        });
        appendItemDataToModal();
    }
    let itemTotal = 0;

    function setCalAccordingInvoice(inwId) {
        const calObj = invoiceCalListData.filter(cal => cal.inw_id === inwId);

        if (calObj.length > 0) {
            appendCalValue({
                inw_discount_per: calObj[0].inw_discount_per,
                inw_discount_amt: calObj[0].inw_discount_amt,
                inw_gst_per: calObj[0].inw_gst_per,
                inw_frieght: calObj[0].inw_frieght,
                inw_additional: calObj[0].inw_additional
            });
            console.table(calObj[0]);
        }
    }

    function appendCalValue({
        inw_discount_per,
        inw_discount_amt,
        inw_gst_per,
        inw_frieght,
        inw_additional
    }) {
        console.log(inw_discount_per);

        $('#pri_gst_per').val(inw_gst_per).change();
        $('#pri_additional').val(inw_additional);
        $('#pri_discount_per').val(inw_discount_per);
        $('#pri_discount_amt').val(inw_discount_amt);
        $('#pri_frieght').val(inw_frieght);
    }

    function appendItemDataToModal() { //2
        let addedHtml = '';
        let stockHtml = '';

        // Render items added to the challan
        if (itemAddedToChallan && itemAddedToChallan.length > 0) {
            let cntA = 1;
            itemAddedToChallan.forEach(item => {

                addedHtml += `<tr>
                    <td>
                    <input type="hidden" name="roll_id[]" value="${item.roll_id}">
                    <input type="hidden" name="roll_no[]" value="${item.roll_no}">
                        <button type="button" class="btn btn-sm btn-danger removeRollFromItem" data-rollid="${item.roll_id}">
                            <i class="fadeIn animated bx bx-minus-circle"></i>
                        </button>
                    </td>
                    <td> ${cntA}) ${item.roll_no}</td>
                    <td> ${addLeadingZero(item.roll_mat_id)} </td>
                    <td> ${item.roll_qty} ${item.uni_name || 'N/A'}</td>
                     <td> ${item.roll_fold_len}</td>

                     <td> ${item.init_sup_dsg}</td>
                    <td> ${item.iirm_sup_bale_no}</td>
                    <td> ${item.iirm_sup_roll_no}</td>
                    <td> ${item.roll_hsn}</td>
                    <td> <u>${item.roll_location}</u></td>
                </tr>`;
                cntA++;
            });
        } else {
            addedHtml = 'No items added.';
        }

        // Render items in stock
        if (itemInStock && itemInStock.length > 0) {
            let cnt = 1;
            itemInStock.forEach(item => {

                const sampleBadge = item.roll_sample == 1 ? `<span class="badge bg-primary text-dark sampleToCut" data-rollid="${item.roll_id}">S</span>` : '';
                stockHtml += `<tr>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning addRollToItem" data-rollid="${item.roll_id}">
                            <i class="fadeIn animated bx bx-plus-circle"></i>
                        </button> 
                    </td>
                    <td> ${cnt}) ${item.roll_no}</td>
                    <td> ${addLeadingZero(item.roll_mat_id)} </td>
                    <td> ${item.roll_qty} ${item.uni_name || 'N/A'}</td>
                    <td> ${item.roll_fold_len}</td>
                    <td> ${item.init_sup_dsg}</td>
                    <td> ${item.iirm_sup_bale_no}</td>
                    <td> ${item.iirm_sup_roll_no}</td>
                    <td> ${item.roll_hsn}</td>
                    <td> <u>${item.roll_location}</u></td>
                </tr>`;
                cnt++;
            });
        } else {
            stockHtml = 'No stock available.';
        }

        let tableWithTitleAdded = `
        <table class="table table-bordered">
            <thead>
            <tr>
                <th style="width: 7%;"></th>
                <th><a href="#" class="sort" data-sort="roll_no" data-table="added">Roll No</a></th>
                <th><a href="#" class="sort" data-sort="roll_mat_id" data-table="added">Roll Martial</a></th>
                <th><a href="#" class="sort" data-sort="roll_qty" data-table="added">Qty</a></th>
                <th><a href="#" class="sort" data-sort="roll_fold_len" data-table="stock">Fold Length</a></th>

                <th><a href="#" class="sort" data-sort="init_sup_dsg" data-table="added">Supplier Design</a></th>
                <th><a href="#" class="sort" data-sort="iirm_sup_bale_no" data-table="added">Supplier Bale No</a></th>
                <th><a href="#" class="sort" data-sort="iirm_sup_roll_no" data-table="added">Supplier Roll No</a></th>
                <th><a href="#" class="sort" data-sort="thl_hsn" data-table="added">HSN</a></th>
                <th><a href="#" class="sort" data-sort="roll_location" data-table="added">Location</a></th>
            </tr>
            </thead>
            <tbody id="addedRollsTable">
            ${addedHtml}
            </tbody>
        </table>`;

        let tableWithTitleStock = `
        <table class="table table-bordered">
            <thead>
            <tr>
                <th style="width: 7%;"></th>
                <th><a href="#" class="sort" data-sort="roll_no" data-table="stock">Roll No</a></th>
                <th><a href="#" class="sort" data-sort="roll_mat_id" data-table="stock">Roll Martial</a></th>
                <th><a href="#" class="sort" data-sort="roll_qty" data-table="stock">Qty</a></th>
                <th><a href="#" class="sort" data-sort="roll_fold_len" data-table="stock">Fold Length</a></th>
                <th><a href="#" class="sort" data-sort="init_sup_dsg" data-table="added">Supplier Design</a></th>
                <th><a href="#" class="sort" data-sort="iirm_sup_bale_no" data-table="added">Supplier Bale No</a></th>
                <th><a href="#" class="sort" data-sort="iirm_sup_roll_no" data-table="added">Supplier Roll No</a></th>
                <th><a href="#" class="sort" data-sort="thl_hsn" data-table="stock">HSN</a></th>
                <th><a href="#" class="sort" data-sort="roll_location" data-table="stock">Location</a></th>
            </tr>
            </thead>
            <tbody id="stockRollsTable">
            ${stockHtml}
            </tbody>
        </table>`;
        // Update the modal containers
        $('#rollContainerAdded').html(tableWithTitleAdded);
        $('#rollContainerStocked').html(tableWithTitleStock);

        calculateInvoiceData()

    }


    $(document).on('click', '.addRollToItem', function(e) {
        e.preventDefault();
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Roll ID:", rollId);

        console.log("itemInStock:", itemInStock);
        console.log("itemAddedToChallan:", itemAddedToChallan);

        if (!Array.isArray(itemAddedToChallan)) {
            console.error("itemAddedToChallan is not an array. Resetting...");
            itemAddedToChallan = []; // Reinitialize as an empty array
        }

        // Find the selected stock item from itemInStock
        const selectedRoll = itemInStock.find(item => item.roll_id == rollId);

        if (selectedRoll) {
            // Check if the roll is already added using .find()
            const alreadyAdded = itemAddedToChallan.find(item => item.roll_id == rollId);

            if (!alreadyAdded) {
                // Add the selected roll to itemAddedToChallan
                itemAddedToChallan.push(selectedRoll);

                // Remove the roll from itemInStock
                itemInStock = itemInStock.filter(item => item.roll_id != rollId);

                // Re-render the UI
                appendItemDataToModal();
            } else {
                e.preventDefault();
                showNotification("This roll is already added.", "warning");
            }
        } else {
            showNotification("Roll not found in stock!", "error");
        }
    });

    $(document).on('click', '.removeRollFromItem', function() {
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Removing Roll ID:", rollId);


        if (!Array.isArray(itemAddedToChallan)) {
            console.error("itemAddedToChallan is not an array. Resetting...");
            showNotification("Error: Item list was corrupted. Resetting.", "error");
            itemAddedToChallan = []; // Reinitialize as an empty array
        }

        // Find the selected stock item from itemAddedToChallan
        const selectedRoll = itemAddedToChallan.find(item => item.roll_id == rollId);

        if (selectedRoll) {
            // Remove the roll from itemAddedToChallan
            itemAddedToChallan = itemAddedToChallan.filter(item => item.roll_id != rollId);

            // Add the roll back to itemInStock
            itemInStock.push(selectedRoll);

            // Re-render the UI
            appendItemDataToModal();
        } else {
            showNotification("Roll not found in added items!", "error");
        }
    });

    $(document).on('change keyup', "#pri_total,#pri_no,#pri_date,#crDrAmt", setNarration);

    function setNarration() {
        if (updateStatus == 0) {
            const crDrAmt = $('#crDrAmt').val(); // Get the current Credit Amount
            const invoiceNo = $('#pri_no').val(); // Get the current Invoice Number
            const currentDate = $('#pri_date').val(); // Get the current date
            $('#narration').val(`Purchase Return Transaction on ${convertDateFormat(currentDate)} for Invoice No: ${invoiceNo} with Debit Amount: ${crDrAmt}`);
        }
    }

    function calculateInvoiceData() {
        // Get all .itemAmt values and sum them as #inw_item_total
        itemTotal = itemAddedToChallan.reduce((acc, item) => acc + parseFloat(item.roll_qty) * parseFloat(item.roll_rate), 0);
        let itemAmtTotal = parseFloat(itemTotal);
        $('#pri_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #pri_discount_amt
        const discountAmt = parseFloat($('#pri_discount_amt').val()) || 0;
        const pri_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        $('#pri_net_total').val(pri_net_total.toFixed(2));
        // Get the freight #pri_frieght and additional amount #pri_additional
        const freightAmt = parseFloat($('#pri_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#pri_additional').val()) || 0;
        let netTotal = pri_net_total + freightAmt + additionalAmt;
        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#pri_gst_per').val()) || 0;
        const gstAmt = ((netTotal) * gstPercentage * 0.01);
        $('#pri_gst_amt').val(gstAmt.toFixed(2));



        // Calculate the net amount
        const netAmt = netTotal + gstAmt;
        $('#pri_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#pri_round_status)
        const isRoundChecked = $('#pri_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #pri_round_amt and the final total #pri_total
        $('#pri_round_amt').val(roundAmt.toFixed(2));
        $('#pri_total').val(finalTotal.toFixed(2));


        const gstOption = $('input[name="gst_option"]:checked').val();
        if (gstOption === 'with_gst') {
            if (updateStatus == 0) {
                $('#crDrAmt').val(finalTotal.toFixed(2));
                setNarration();
            }
        } else if (gstOption === 'without_gst') {
            if (updateStatus == 0) {
                $('#crDrAmt').val(netTotal.toFixed(2));
                setNarration();
            }
        }


        }

        $(document).on('change blur keyup keydown', '.poit_item,#pri_item_total,#pri_gst_per,#pri_frieght,#pri_additional,#pri_round_status,#pri_total,input[name="gst_option"]', function() {
            calculateInvoiceData();
        })

        //  form sublimation------------------------------------------------------
        $("form#invoiceForm").submit(function(e) {
            e.preventDefault(); // Prevent default form submission
            var formData = new FormData(this);
            submitRollData(formData)

        })

        function submitRollData(formData) {
            let subType = $('.itemSubmitBtn').attr('data-submit');
            $('.itemSubmitBtn').html(spinner).prop('disabled', true);
            var loggedUserId = $('#user_id').val();
            var opt = $('.itemSubmitBtn').attr('data-id');
            var btnText = subType ? 'save' : 'Update';
            var url;
            var formData;

            if (subType == 'save') {
                // Add New Roll to PurchaseReturn Invoice
                url = '/returnPurchaseRollsAjax'; // Adjust the URL as needed
                formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
            } else {
                var priId = $('.itemSubmitBtn').attr('data-priId');
                url = '/updatePurchaseReturnDataAjax';
                formData = $('#invoiceForm').serialize() + '&priId=' + priId + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
            }
            $.ajax({
                url: url,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                method: 'post',
                dataType: 'json',
                success: function(data) {
                    showNotification(data.msg, data.status == 200 ? 'success' : 'warning');
                    if (data.status == 200) {
                        invoiceJsonData = data.invoiceData;
                        itemJsonData = data.itemData;
                        rollJsonData = data.rollData;
                        refreshManageRollForm()
                        itemAddedToChallan = [];
                        // $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                        $("#submitBtnpostion").empty().append(saveBtns);

                    }
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                    // $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                    // $("#submitBtnpostion").empty().append(saveBtns);

                }
            });
        }


        /// Purchase return List

        $(document).on('click', '.listPos', function() {
            getListOfPos();
            $("#poListModal").modal('show');
        })
        $(document).on('change', '#listLimit', function() {
            getListOfPos();
        })

        function getListOfPos() {
            var csrfToken = $('#csrf_token').val(); // Get CSRF token value
            var listLimit = $('#listLimit').val(); // Get Limit of entry to render
            $('#poListView').html(spinner);
            $.ajax({
                url: 'getListOfReturnRollAjax', // Use determined URL
                type: 'POST', // Set method to POST
                data: {
                    listLimit: listLimit,
                    labId: loggedShopId,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                success: function(response) {
                    purchaseReturnList = response.purchaseReturnList;
                    loadListOfPurchaseReturnEntry();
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
            loadListOfPurchaseReturnEntry();
        })

        function loadListOfPurchaseReturnEntry() {
            $('#poListView').html('');
            var searchText = $('#searchText').val().toLowerCase();
            // Filter data based on search criteria
            result = searchText === '' ? purchaseReturnList : purchaseReturnList.filter(el => el.pri_no.toLowerCase().includes(searchText) || el.leg_name.toLowerCase().includes(searchText));
            let outputPoList = '';
            let cnt = 1;
            $.each(result, function(index, value) {
                let deleteBtnPurchaseReturn = `<button type="button" data-priId="${value.pri_id}" id="delete${value.pri_id}" class="btn btn-sm btn-danger deleteBtnPurchaseReturn" data-id="1"><i class="bx bx-trash"></i></button>`;
                let editBtnPurchaseReturn = `<button type="button" data-priId="${value.pri_id}" id="edit${value.pri_id}" class="btn btn-sm btn-primary editBtnPurchaseReturn" data-id="1"><i class="bx bx-pencil"></i></i></button>`;
                // let editBtnPurchaseReturn = '';
                let printBtnPurchaseReturn = `<button type="button" data-priId="${value.pri_id}" id="print${value.pri_id}" class="btn btn-sm btn-primary printBtnPurchaseReturn" data-id="1"><i class="bx bx-printer"></i></button>`;
                // var actBtnPo = value.til_status == 0 ? editBtnPurchaseReturn + deleteBtnPurchaseReturn : value.til_status == 1 ? editBtnPurchaseReturn + deleteBtnPurchaseReturn : printBtnPurchaseReturn;
                var actBtnPo =
                    accessType >= 4 ? `${editBtnPurchaseReturn} ${deleteBtnPurchaseReturn} ${printBtnPurchaseReturn}` :
                    accessType >= 3 ? `${editBtnPurchaseReturn} ${deleteBtnPurchaseReturn}` : `${printBtnPurchaseReturn}` ?
                    accessType >= 2 ? `${editBtnPurchaseReturn} ${deleteBtnPurchaseReturn}` : `${printBtnPurchaseReturn}` :
                    accessType >= 1 ? `${printBtnPurchaseReturn}` : "-";

                // var tranferStaus = value.til_status == 1 ? 'Accepted' : 'In Transit';


                outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.pri_no}</td>
                                <td>${value.pri_date}</td>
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

        // -------------------------------------- Action Btn
        $(document).on('click', '.deleteBtnPurchaseReturn', function() {
            let priId = $(this).attr('data-priId');
            if (confirm('Are you sure do you want to delete Purchase Return ?')) {
                deletePurchaseReturn(priId)
            }
        })

        function deletePurchaseReturn(priId) {
            $('#delete' + priId).html(spinner).prop('disabled', true);
            var csrfToken = $('#csrf_token').val(); // Get CSRF token value
            var listLimit = $('#listLimit').val(); // Get Limit of entry to render
            var labId = $('#labId').val(); // Get Lab Id

            $.ajax({
                url: 'deleteReturnPurchaseAjax', // Use determined URL
                type: 'POST', // Set method to POST
                data: {
                    priId: priId,
                    labId: labId,
                    listLimit: listLimit,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                success: function(response) {
                    $('#delete' + priId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                    purchaseReturnList = response.purchaseReturnList;
                    if (response.status == 200) {
                        loadListOfPurchaseReturnEntry();
                        showNotification(response.msg, "success");
                    } else {
                        showNotification(response.msg, "error");
                    }
                },
                error: function(xhr, status, error) {
                    $('#delete' + priId).html(spinner);
                    showNotification(
                        "Something is wrong, Error Code: " + xhr.status + " ",
                        "error"
                    );
                }
            });
        }
        $(document).on('click', '.editBtnPurchaseReturn', function() {
            let priId = $(this).attr('data-priId');
            refreshManageRollForm();
            getPurchaseReturnDataToEdit(priId);
            var updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-priId="${priId}" data-submit="update">Update</button>`;
            $("#submitBtnpostion").empty().append(updateBtns);
        })

        $(document).on('click', '.printBtnPurchaseReturn', function() {
            let priId = $(this).attr('data-priId');
            $('#print' + priId).html(spinner).prop('disabled', true);
            printInvoice(priId);
        })

        function printInvoice(Id) {
            $.ajax({
                url: '/purchaseReturnPrint', // Use determined URL
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                data: {
                    ID: Id,
                },
                success: function(data) {
                    PrintElem(data);
                    $('#print' + Id).html('<i class="bx bx-printer"></i>').prop('disabled', false);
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

        function getPurchaseReturnDataToEdit(priId) {
            $('#edit' + priId).html(spinner).prop('disabled', true);
            updateStatus = 1;
            var csrfToken = $('#csrf_token').val(); // Get CSRF token value
            $.ajax({
                url: 'getPurchaseReturnRollsDetailsAjax', // Use determined URL
                type: 'POST', // Set method to POST
                data: {
                    priId: priId
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                dataType: 'json',
                success: function(data) {
                    $('#edit' + priId).html('<i class="bx bx-pencil"></i>');
                    loadInvoiceData(data.invoiceList[0])

                    itemAddedToChallan = data.rollList;
                    invoiceCalListData = data.invoiceCalList
                    checkAlreadyAddedPCsToAddedStockArray();
                    if (data.invoiceCalList) {
                        appendCalValue({
                            pri_discount_per: invoiceCalListData.pri_discount_per,
                            pri_discount_amt: invoiceCalListData.pri_discount_amt,
                            pri_gst_per: invoiceCalListData.pri_gst_per,
                            pri_frieght: invoiceCalListData.pri_frieght,
                            pri_additional: invoiceCalListData.pri_additional
                        });
                    }
                    $("#poListModal").modal('hide');

                    $('#crDrAmt').val(data.crdrData.cdnt_amount);
                    $('#narration').val(data.crdrData.cdnt_narration);
                },
                error: function(xhr, status, error) {
                    $('#edit' + priId).html(spinner).prop('disabled', false);
                    showNotification(
                        "Something is wrong, Error Code: " + xhr.status + " ",
                        "error"
                    );
                }
            });
        }
        loadInvoiceData = (data = '') => {
            $('#pri_no').val(data.pri_no || '');
            $('#pri_date').val(data.pri_date || '');
            $('#pri_supplier').val(data.pri_supplier || '').change();
            $('#pri_trans_by').val(data.pri_trans_by || '').change();
            $('#pri_trans_on').val(data.pri_trans_on || '').change();
            $('#pri_pr_no').val(data.pri_pr_no || '');
            $('#pri_remark').val(data.pri_remark || '');

        }

    $(function () {
        if (typeof WorkflowForm !== 'undefined') {
            WorkflowForm.applyForm('purchaseReturn', '.page-content');
        }
    });
</script>