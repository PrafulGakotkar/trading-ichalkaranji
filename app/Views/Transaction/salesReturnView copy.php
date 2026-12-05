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

    .location-input {
        display: flex;
        justify-content: space-between;
        position: relative;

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
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> List Sales Return</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="sri_tnx_type" name="sri_tnx_type">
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
                            <label for="sri_no" class="form-label my-0">Sales Return No *</label>
                            <input type="text" class="form-control" id="sri_no" name="sri_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="sri_date" class="form-label my-0">Sales Return Date *</label>
                            <input type="date" class="form-control" id="sri_date" value="<?php echo date('Y-m-d'); ?>" name="sri_date" required="">
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6">
                            <label for="sri_customer" class="form-label my-0">Customer *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="sri_customer" name="sri_customer">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="sri_pr_no" class="form-label my-0 ">Invoice No</label>
                            <select class="form-control select2" id="sri_pr_no" name="sri_pr_no">
                            </select>
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="sri_trans_on" class="form-label my-0">Transportation On *</label>
                            <select class="form-control" id="sri_trans_on" name="sri_trans_on">
                                <option value="1">On Party</option>
                                <option value="2">On Us</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="sri_trans_by" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="sri_trans_by" name="sri_trans_by" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="sri_trans_mode" class="form-label my-0">MODE OF TRANSPORT *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="sri_trans_mode" name="sri_trans_mode" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                    <option value="1">ROAD</option>
                                    <option value="2">TRAIN</option>
                                    <option value="3">SEA</option>
                                    <option value="4">AIR</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="sri_return_at_shop" class="form-label my-0">Return Shop *</label>
                            <select class="form-select" id="sri_return_at_shop" name="sri_return_at_shop" required>
                                return
                                <?php
                                    if (!empty($shopData)) {
                                        echo ' <option selected value="">Please Select Shop</option>';
                                        foreach ($shopData as $shop) {
                                            echo '<option value="' . $shop->compId . '">' . $shop->compName . '</option>';
                                        }
                                    }
                               ?>

                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="sri_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="sri_remark" name="sri_remark" placeholder="Remark">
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
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_item_total" id="sri_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99" name="sri_discount_per" id="sri_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_discount_amt" id="sri_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_net_total" id="sri_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_frieght" id="sri_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_additional" id="sri_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="sri_gst_per" name="sri_gst_per" readonly>
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_gst_amt" id="sri_gst_amt" placeholder="GST  Amt" readonly>
                        </div>

                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sri_round_status" checked>
                                <label class="form-check-label" for="sri_round_status"><input class="form-control" type="number" min="0" step="0.01" name="sri_round_amt" id="sri_round_amt" placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="sri_total" id="sri_total" placeholder="Total Invoice Amount">
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div class="modal-footer">
                        <div id="submitBtnpostion"></div>
                        <div class="">
                            <button type="button" class="btn btn-sm btn-srimary ms-1 btn-refresh">Reset</button>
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
    // variable for the item count
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;

    $("#submitBtnpostion").empty().append(saveBtns);
    $(document).on('click', '.btn-refresh', function() {
        refreshManageRollForm();
    });

    getInvoiceNo();
    $(document).on('change', '#sri_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#sri_tnx_type').val();
        $.ajax({
            url: '/getSalesReturnNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#sri_no').val(data.sriNo);

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    let customerAndSupplierJsonData;

    function loadCustomer() {
        $.ajax({
            url: '/getCustomerAndSupplierAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                customerAndSupplierJsonData = data.customerList;
                let custOption = 'Please select customers';
                custOption += customerJsonData.map(customer => {
                    return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
                }).join();

                $('#sri_customer').append(custOption);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    //  Manage Customer-------------------------------

    function customerTableLoad() {
        let customerId = $('#sri_customer').val();
        loadCustomer()
        $('#sri_customer').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (customerId != '') {
            $('#sri_customer').val(customerId).change();
        }
    }

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#sri_customer').val();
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
        let tansId = $('#sri_trans_by').val();
        loadSelectTransport('sri_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#sri_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#sri_trans_by').val(tansId).change();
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
        let transId = $('#sri_trans_by').val();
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
        $('#sri_pr_no').append('<option>Please Select Customer.</option>');
        $("#submitBtnpostion").empty().append(saveBtns);

    }

    $(document).on('change', '#sri_customer', function() {
        var itemIdSelected = $('#sri_customer').val();
        if (itemIdSelected) {
            getStockOfSelectedItem(itemIdSelected);

        }

    })

    $(document).on('change', '#sri_trans_on', function() {
        if ($(this).val() == '1') {
            $('#sri_trans_by').prop('required', true);
        } else {
            $('#sri_trans_by').prop('required', false);
        }

    })



    let invoiceCalListData, gstListJson, locationListArray;

    function getStockOfSelectedItem(itemIdSelected) {
        $('#rollContainerAdded').html(spinner + " - Checking Data");
        $('#rollContainerStocked').html(spinner + " - Getting Stock Details");
        $.ajax({
            url: 'getCustomerRollDataAjax', // Use determined URL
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
                locationListArray = data.locationList;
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
        var $select = $('#sri_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }

    function loadInvoiceNoList(data) {
        var $select = $("#sri_pr_no")
        $select.empty();
        $.each(data, function(index, item) {
            $select.append(
                $("<option></option>").attr("value", item.profo_id).text(item.profo_no + ' - ' + item.dci_challan_no +'-'+ item.compName)
            );
        });
    }

    $(document).on('change', "#sri_pr_no", function() {
        let invoiceId = $(this).find("option:selected").text();
        let profoId = $(this).val();

        
        if (invoiceId && updateStatus == 0) {
            getItemsOnProfoNo(invoiceId)
        }
        // filterByInvoiceNo(invoiceId);
        setCalAccordingInvoice(profoId)
    })

    function filterByInvoiceNo(invoiceId) {
        itemInStock = itemJsonData.filter(stockItem => stockItem.profo_no == invoiceId);
        checkAlreadyAddedPCsToAddedStockArray()
    }

    function checkAlreadyAddedPCsToAddedStockArray() {
        itemAddedToChallan.forEach(addedItem => {
            itemInStock = itemInStock.filter(stockItem => stockItem.roll_id !== addedItem.roll_id);
        });
        appendItemDataToModal();
    }
    let itemTotal = 0;

    function setCalAccordingInvoice(profoId) {
        const calObj = invoiceCalListData.filter(cal => cal.profo_id === profoId);

        if (calObj.length > 0) {
            appendCalValue({
                profo_discount_per: calObj[0].profo_discount_per,
                profo_discount_amt: calObj[0].profo_discount_amt,
                profo_gst_per: calObj[0].profo_gst_per,
                profo_frieght: calObj[0].profo_frieght,
                profo_additional: calObj[0].profo_additional
            });
            console.table(calObj[0]);
        }
    }

    function appendCalValue({
        profo_discount_per,
        profo_discount_amt,
        profo_gst_per,
        profo_frieght,
        profo_additional
    }) {
        console.log(profo_discount_per);

        $('#sri_gst_per').val(profo_gst_per).change();
        $('#sri_additional').val(profo_additional);
        $('#sri_discount_per').val(profo_discount_per);
        $('#sri_discount_amt').val(profo_discount_amt);
        $('#sri_frieght').val(profo_frieght);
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
                    <td> <input type="text" class="form-control roll_fold_len roll_fold_len${1}" name="roll_fold_len[]" id="roll_fold_len${item.roll_id}" placeholder="Fold Length"   value="${item.roll_fold_len}"></td>
                    <td> ${item.roll_hsn}</td>
                    <td> <div class="col-12 location-input"> <input type="text" class="form-control roll_location roll_loc_com${1}" name="roll_location[]" id="roll_location${item.roll_id}" value="${item.roll_location}" placeholder="Rack Location" required> </div></td>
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
                <th><a href="#" class="sort" data-sort="roll_fold_len" data-table="added">Fold Length</a></th>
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
        restoreInputValues()
        calculateInvoiceData()

    }


    $(document).on('click', '.addRollToItem', function(e) {
        e.preventDefault();
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button

        storeInputValues();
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


    function calculateInvoiceData() {
        // Get all .itemAmt values and sum them as #profo_item_total
        itemTotal = itemAddedToChallan.reduce((acc, item) => acc + parseFloat(item.roll_qty) * parseFloat(item.roll_rate), 0);
        let itemAmtTotal = parseFloat(itemTotal);
        $('#sri_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #sri_discount_amt
        const discountAmt = parseFloat($('#sri_discount_amt').val()) || 0;
        const sri_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        $('#sri_net_total').val(sri_net_total.toFixed(2));

        // Get the freight #sri_frieght and additional amount #sri_additional
        const freightAmt = parseFloat($('#sri_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#sri_additional').val()) || 0;

        let net_total = sri_net_total + freightAmt + additionalAmt

        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#sri_gst_per').val()) || 0;
        const gstAmt = ((sri_net_total) * gstPercentage * 0.01);
        $('#sri_gst_amt').val(gstAmt.toFixed(2));

        // Calculate the net amount
        const netAmt = (sri_net_total) + gstAmt + freightAmt + additionalAmt;
        $('#sri_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#sri_round_status)
        const isRoundChecked = $('#sri_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #sri_round_amt and the final total #sri_total
        $('#sri_round_amt').val(roundAmt.toFixed(2));
        $('#sri_total').val(finalTotal.toFixed(2));
        console.log(finalTotal);
    }

    $(document).on('change blur keyup keydown', '.poit_item,#sri_item_total,#sri_gst_per,#sri_frieght,#sri_additional,#sri_round_status,#sri_total', function() {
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
            // Add New Roll to SalesReturn Invoice
            url = '/returnSalesRollsAjax'; // Adjust the URL as needed
            formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
        } else {
            var sriId = $('.itemSubmitBtn').attr('data-sriId');
            url = '/updateSalesReturnDataAjax';
            formData = $('#invoiceForm').serialize() + '&sriId=' + sriId + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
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


    /// Sales return List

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
            url: 'getListOfSalesReturnRollAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                salesReturnList = response.salesReturnList;
                loadListOfSalesReturnEntry();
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
        loadListOfSalesReturnEntry();
    })

    function loadListOfSalesReturnEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? salesReturnList : salesReturnList.filter(el => el.sri_tnx_no.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnSalesReturn = `<button type="button" data-sriId="${value.sri_id}" id="delete${value.sri_id}" class="btn btn-sm btn-danger deleteBtnSalesReturn" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnSalesReturn = `<button type="button" data-sriId="${value.sri_id}" id="edit${value.sri_id}" class="btn btn-sm btn-srimary editBtnSalesReturn" data-id="1"><i class="bx bx-pencil"></i></i></button>`;
            // let editBtnSalesReturn = '';
            let printBtnSalesReturn = `<button type="button" data-sriId="${value.sri_id}" id="print${value.sri_id}" class="btn btn-sm btn-primary printBtnSalesReturn" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.til_status == 0 ? editBtnSalesReturn + deleteBtnSalesReturn : value.til_status == 1 ? editBtnSalesReturn + deleteBtnSalesReturn : printBtnSalesReturn;
            var actBtnPo =
                accessType >= 4 ? `${editBtnSalesReturn} ${deleteBtnSalesReturn} ${printBtnSalesReturn}` :
                accessType >= 3 ? `${editBtnSalesReturn} ${deleteBtnSalesReturn}` : `${printBtnSalesReturn}` ?
                accessType >= 2 ? `${editBtnSalesReturn} ${deleteBtnSalesReturn}` : `${printBtnSalesReturn}` :
                accessType >= 1 ? `${printBtnSalesReturn}` : "-";

            // var tranferStaus = value.til_status == 1 ? 'Accepted' : 'In Transit';


            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.sri_no}</td>
                                <td>${value.sri_date}</td>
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
    $(document).on('click', '.deleteBtnSalesReturn', function() {
        let sriId = $(this).attr('data-sriId');
        if (confirm('Are you sure do you want to delete Sales Return ?')) {
            deleteSalesReturn(sriId)
        }
    })

    function deleteSalesReturn(sriId) {
        $('#delete' + sriId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteReturnSalesAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                sriId: sriId,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + sriId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                salesReturnList = response.salesReturnList;
                if (response.status == 200) {
                    loadListOfSalesReturnEntry();
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#delete' + sriId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('click', '.editBtnSalesReturn', function() {
        let sriId = $(this).attr('data-sriId');
        refreshManageRollForm();
        getSalesReturnDataToEdit(sriId);
        var updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-sriId="${sriId}" data-submit="update">Update</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);
    })

    $(document).on('click', '.printBtnSalesReturn', function() {
        let sriId = $(this).attr('data-sriId');
        $('#print' + sriId).html(spinner);
        printInvoice(sriId);
    })

    function printInvoice(Id) {
        $.ajax({
            url: '/salesReturnPrint', // Use determined URL
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                ID: Id,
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
            images[i].onload = function () {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
            images[i].onerror = function () {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
        }
    }

    function getSalesReturnDataToEdit(sriId) {
        $('#edit' + sriId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getSalesReturnRollsDetailsAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                sriId: sriId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                $('#edit' + sriId).html('<i class="bx bx-pencil"></i>');
                loadInvoiceData(data.invoiceList[0])

                itemAddedToChallan = data.rollList;
                invoiceCalListData = data.invoiceCalList
                checkAlreadyAddedPCsToAddedStockArray();
                console.log(invoiceCalListData);

                if (data.invoiceCalList) {
                    appendCalValue({
                        profo_discount_per: invoiceCalListData.sri_discount_per,
                        profo_discount_amt: invoiceCalListData.sri_discount_amt,
                        profo_gst_per: invoiceCalListData.sri_gst_per,
                        profo_frieght: invoiceCalListData.sri_frieght,
                        profo_additional: invoiceCalListData.sri_additional
                    });
                }
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + sriId).html(spinner).prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    loadInvoiceData = (data = '') => {
        $('#sri_no').val(data.sri_no || '');
        $('#sri_date').val(data.sri_date || '');
        $('#sri_customer').val(data.sri_customer || '').change();
        $('#sri_trans_by').val(data.sri_trans_by || '').change();
        $('#sri_trans_mode').val(data.sri_trans_mode || '').change();
        $('#sri_trans_on').val(data.sri_trans_on || '').change();
        $('#sri_pr_no').val(data.sri_pr_no || '');
        $('#sri_remark').val(data.sri_remark || '');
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
            });

            suggestionsContainer.append(suggestionItem);
        });
    });

    // Handle blur to validate the input
    $(document).on("blur", ".roll_location_comm, .roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        setTimeout(() => suggestionsContainer.empty(), 200); // Delay to allow click events

        // Check if the entered value is valid
        const isValid = locationListArray.some((loc) => loc.loc_name === inputValue);
        if (!isValid && inputValue !== "") {
            showNotification("Invalid location entered! Please select a valid location from the suggestions.", "danger");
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
//  SALE UPDATE LAIKE GRN -----------------------------------------------------------------------------------------

    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data
    let changeStatus = 0;

    // Listen for changes in the #psi_no_pcs field


    function processInwardRolls(noOfRolls) {
        storeInputValues()
        pcCount = 1;
        if (!rollNoToInc) {
            rollNoToInc = parseInt(rollIncNo);
        }
        let rollNoToIncRef = parseInt(rollNoToInc);
        // Save current data from the fields
        saveCurrentRollData();
        // storeInputValues()
        // Clear the container before updating
        $('#rollContainer').empty();
        $('#rollContainer').append(`
        <table id="rollTable">
    <thead class="text-center">
        <tr>
            <th>Sr.No</th>
            <th>Roll No</th>
            <th>Old Roll No</th>
            <th>Design No</th>
            <th>Batch</th>
            <th>Receiving Qty </th>
            <th>Unit</th>
            <th>Rate</th>
            <th>Net Weight</th>
            <th>Gross Weight</th>
            <th>Fold Length</th>
            <th>Amount</th>
            <th>Rack Location</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody = id="rollTableBody">
   
`)
        changeStatus = 1;
        // Append the new fields based on the current input value
        for (let i = 1; i <= noOfRolls; i++) {
            let pcNo = rollData[i] ? rollData[i].pcNo : rollSuffix + rollNoToIncRef; // Retrieve saved or empty value
            let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
            let processRollNo = rollData[i] ? rollData[i].processRollNo : ''; // Retrieve saved or empty value
            let bachNo = rollData[i] ? rollData[i].bachNo : ''; // Retrieve saved or empty value
            let itemId = rollData[i] ? rollData[i].itemId : ''; // Retrieve saved or empty value
            let rollAmount = rollData[i] ? rollData[i].rollAmount : ''; // Retrieve saved or empty value
            let old_qty = rollData[i] ? rollData[i].old_roll_qty : ''; // Retrieve saved or empty value
            let roll_remark = rollData[i] ? rollData[i].roll_remark : ''; // Retrieve saved or empty value
            let roll_id = rollData[i] ? rollData[i].roll_id : ''; // Retrieve saved or empty value
            let roll_location = rollData[i] ? rollData[i].roll_location : ''; // Retrieve saved or empty value
            let netWeight = rollData[i] ? rollData[i].roll_net_wt : ''; // Retrieve saved or empty value
            let grossWeight = rollData[i] ? rollData[i].roll_gross_wt : ''; // Retrieve saved or empty value
            let roll_fold_len = rollData[i] ? rollData[i].roll_fold_len : ''; // Retrieve saved or empty value
            let jobRate = rollData[i] ? rollData[i].roll_rate : ''; // Retrieve saved or empty value
            let unit = rollData[i] ? rollData[i].roll_unit : ''; // Retrieve saved or empty value
            let asQty = rollData[i] ? rollData[i].as_qty : ''; // Retrieve saved or empty value
            // Append the new roll field row
            $('#rollTableBody').append(addRollNoField(pcCount, pcNo, old_qty, pcQty, processRollNo, roll_remark, roll_id, roll_location, bachNo, rollAmount, itemId, netWeight, grossWeight, jobRate, unit, asQty, roll_fold_len));

            loadOldRollNo('#processRollNo' + pcCount);
            loadUnit('#roll_unit' + pcCount);
            loadMaterialListToSelect('#itemId' + pcCount)
            console.log('log2');
            $('#processRollNo' + pcCount).val(processRollNo).change();
            $('#itemId' + pcCount).val(itemId).change();
            $('#roll_unit' + pcCount).val(unit).change();

            pcCount++;
            rollNoToIncRef++;
            restoreInputValues()
        }


        $('#rollContainer').append(`</tbody></table>`);
        $('#rollTableBody').append(`<tr>
                <td colspan="14" class='text-end'><button type="button" id="addPcs" class="btn btn-sm btn-primary btn-sm "><i class="bx bx-plus"></i></button></td>
                </tr>`);
        // sumPcsQtyTOItem();
        changeStatus = 0
    };

    // Function to save current roll data
    function saveCurrentRollData() {
        rollData = {}; // Clear previous data

        $('[name="roll_no[]"]').each(function(index) {
            console.log(index);
            let pcNo = $(this).val();
            let processRollNo = $(`#processRollNo${index + 1}`).val();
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
            let as_qty = $(`#as_roll_qty${index + 1}`).val();

            // Store the data in rollData object with current index as the key
            rollData[index + 1] = {
                pcNo,
                processRollNo,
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
                as_qty,
            };
        });
    }

    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', old_qty = "", pcQty = '', processRollNo = '', roll_remark = '', roll_id =
        '', roll_location = '', bachNo = '', rollAmount = '', itemId = '', netWeight = '', grossWeight = '', jobRate = '',
        unit = '', as_qty = '', roll_fold_len = '') {

        let rollRow = `
    <tr data-id="${pcCount}" > 
        <td>${pcCount}</td>
        <td><input type="text" class="form-control" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly></td>
        <td><select class="form-control processRollNo"value="${processRollNo}" name="processRollNo[]" id="processRollNo${pcCount}" placeholder="Old Roll No"> </select></td>
        <td><select class=" itemId"  value="${itemId}" name="itemId[]" id="itemId${pcCount}" placeholder="Design No" > </select></td>
        <td><input type="text" class="form-control bachNo" value="${bachNo}" name="bachNo[]" id="bachNo${pcCount}" placeholder="Batch">
        <input type="hidden" class="old_roll_qty" value="${old_qty}" name="old_roll_qty[]" id="old_roll_qty${pcCount}">
        <input type="hidden" class="as_roll_qty" value="${as_qty}" name="as_roll_qty[]" id="as_roll_qty${pcCount}"></td>
        <td><input type="number" class="form-control roll_qty" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" placeholder="Actual Qty" required></td>
        <td><select class="form-control unit" value="${unit}" name="roll_unit[]" id="roll_unit${pcCount}" placeholder="Unit" required> </select></td>
        <td><input type="number" class="form-control roll_rate" value="${jobRate}" name="roll_rate[]" id="roll_rate${pcCount}" placeholder="Rate" required></td>
        <td><input type="text" class="form-control roll_net_wt" value="${netWeight}" name="roll_net_wt[]" id="roll_net_wt${pcCount}" placeholder="Net Weight"></td>
        <td><input type="text" class="form-control roll_gross_wt" value="${grossWeight}" name="roll_gross_wt[]" id="roll_gross_wt${pcCount}" placeholder="Gross Weight"></td>
        <td><input type="text" class="form-control roll_fold_len" value="${roll_fold_len}" name="roll_fold_len[]" id="roll_fold_len${pcCount}" placeholder="Fold Length"></td>
        <td><input type="number" class="form-control rollAmount" value="${rollAmount}" name="rollAmount[]" id="rollAmount${pcCount}" placeholder="Amount"  readonly></td>
        <td><input type="text" style="position: relative;" class="form-control roll_location roll_loc_com${roll_id}" name="roll_location[]" id="roll_location${roll_id}" value="${roll_location}" placeholder="Rack Location" required></td>
        <td><input type="text" class="form-control" value="${roll_remark}" name="roll_remark[]" id="roll_remark${pcCount}" placeholder="Remark">
        <input type="hidden" name="roll_id[]" id="roll_id${pcCount}" value="${roll_id}" >
        </td>
        <td><button type="button" class="btn btn-sm btn-danger btn-sm removePcs"><i class="bx bx-x"></i></button></td>
        </tr>`;
        return rollRow;
    }


    $(document).on('change', '.processRollNo', function() {
        let selectedRollNo = $(this).val();
        let matchedItem = itemInStock.find(item => item.roll_id === selectedRollNo);

        if (matchedItem && updateStatus == 0) {
            console.log('log3');

            let tr = $(this).closest('tr');
            tr.find('.itemId').val(matchedItem.roll_mat_id)
            tr.find('.bachNo').val(matchedItem.batch_no);
            tr.find('.old_roll_qty').val(matchedItem.roll_qty);
            tr.find('.roll_qty').val(matchedItem.qty);
            tr.find('.unit').val(matchedItem.roll_unit)
            let qty = parseFloat(tr.find('.roll_qty').val()) || 0;
            let rate = parseFloat(tr.find('.roll_rate').val()) || 0;
            let amount = qty * rate;
            tr.find('.rollAmount').val(amount.toFixed(2));
            tr.find('.roll_net_wt').val(matchedItem.roll_net_wt);
            tr.find('.roll_gross_wt').val(matchedItem.gross_weight);
            tr.find('.roll_fold_len').val(matchedItem.roll_fold_len);
            tr.find('.roll_rate').val(matchedItem.roll_rate);
        }
    });
    $(document).on('change', 'as_roll_qty', function() {

        let totalQty = 0;
        $('.as_roll_qty').each(function() {
            totalQty += parseFloat($(this).val()) || 0;
        });
        let selectedRollNo = $(this).val();
        let tr = $(this).closest('tr');
        selectedRollNo = tr.find('.processRollNo').val();
        let matchedItem = itemInStock.find(item => item.roll_id === selectedRollNo);
        if (matchedItem) {
            let oldQty = parseFloat(matchedItem.roll_qty);
            let recQty = parseFloat(matchedItem.asQty) || 0;
            if (totalQty > (oldQty - recQty)) {
                showNotification("The quantity entered exceeds the available quantity for this roll.", "danger");
                $(this).val(oldQty - recQty); // Reset to the maximum available quantity
            }
        }

    });

    function loadMaterialListToSelect(loadItem) {
        var $select = $(loadItem);
        $select.html('');
        $select.append(`<option selected value="">Please select Items </option>`)
        $.each(itemListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(addLeadingZero(value.item_id) + '-' + value.item_name));
        });
        $select.select2({
            dropdownParent: $('#rollContainer'),
        })
    }
    $(document).on('change', '.roll_qty,.roll_rate', function() {
        let tr = $(this).closest('tr');
        let qty = parseFloat(tr.find('.roll_qty').val()) || 0;
        let rate = parseFloat(tr.find('.roll_rate').val()) || 0;
        let amount = qty * rate;
        tr.find('.rollAmount').val(amount.toFixed(2));
        calculateInvoiceData()
    });



    function loadOldRollNo(processNo) {
        let oldRollNo = '';
        oldRollNo = itemInStock.map(value => `<option value="${value.roll_id}">${value.roll_no}</option>`).join('');
        $(processNo).html(oldRollNo).prepend(`<option selected value="">Please select Roll </option>`);

    }

    function loadUnit(loadUnit) {
        let unit = '';
        unit = itemInStock.map(value => `<option value="${value.munId}">${value.uni_code}</option>`).join('');
        $(loadUnit).html(unit).prepend(`<option selected value="">Please select unit </option>`);
    }

























</script>