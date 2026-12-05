<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
<?php echo view('commComponents/addTransport'); ?>
<link rel="stylesheet" href="assets/css/form.scss" />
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
                                            <td colspan='7'>
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search Quotation No/ Client Name from Loaded List.....">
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
                                            <th>Quotation No</th>
                                            <th>Date</th>
                                            <th>Client</th>
                                            <th>Agent</th>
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
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnQuotationstion"></span>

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
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listQuotations modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> List Quotation</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="qoui_tnx_type">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate</label>
                            <select class="form-control" id="qoui_tnx_type" name="qoui_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="qoui_quot_no">
                            <label for="qoui_quot_no" class="form-label my-0">Quotation No *</label>
                            <input type="text" class="form-control" id="qoui_quot_no" name="qoui_quot_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="qoui_date">
                            <label for="qoui_date" class="form-label my-0">Quotation Date *</label>
                            <input type="date" class="form-control" id="qoui_date" value="<?php echo date('Y-m-d'); ?>" name="qoui_date" required="">
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="qoui_ref_doc" class="form-label my-0">Reference Doc No</label>
                            <input type="text" class="form-control" id="qoui_ref_doc" name="qoui_ref_doc" placeholder="Reference Doc No">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_ref_date" class="form-label my-0">Ref Doc Date</label>
                            <input type="date" class="form-control" id="qoui_ref_date" name="qoui_ref_date">
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="qoui_supplier">
                            <label for="qoui_supplier" class="form-label my-0">Client *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="qoui_supplier" name="qoui_supplier" required="">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="qoui_agent">
                            <label for="qoui_agent" class="form-label my-0">Agent</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="qoui_agent" name="qoui_agent">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-agent"><i class="fadeIn animated bx bx-user-plus"></i></button>
                            </div>
                        </div>
                        <!-- <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_agent_per" class="form-label my-0">Agent Percentage</label>
                            <input type="number" class="form-control" id="qoui_agent_per" name="qoui_agent_per" placeholder="Agent Percentage" step="0.01" min="0" max="100">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_agent_amt" class="form-label my-0">Agent Amount</label>
                            <input type="number" class="form-control" id="qoui_agent_amt" name="qoui_agent_amt" placeholder="Agent Amount" step="0.01" min="0" readonly>
                        </div> -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_shop_del" class="form-label my-0">Delivery From *</label>
                            <select class="form-control" id="qoui_shop_del" name="qoui_shop_del" required>
                                <?php
                                if ($shopListData) {
                                    foreach ($shopListData as $shDa) {
                                        echo '<option value="' . $shDa->compId . '">' . $shDa->compName . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="qoui_pay_term">
                            <label for="qoui_pay_term" class="form-label my-0">Pay Term</label>
                            <select class="form-control" id="qoui_pay_term" name="qoui_pay_term">
                                <option value="1">Cash</option>
                                <option value="2">Credit</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="qoui_term_days" class="form-label my-0">Term Days </label>
                            <input type="number" class="form-control" id="qoui_term_days" placeholder="No Of Days" name="qoui_term_days" step="1" min="0" required="" disabled>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_del_date" class="form-label my-0">Delivery Date</label>
                            <input type="date" class="form-control" id="qoui_del_date" name="qoui_del_date">
                        </div>
                        <!-- 3rd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="qoui_trans_on" class="form-label my-0">Transportation On </label>
                            <select class="form-control" id="qoui_trans_on" name="qoui_trans_on">
                                <option value="1">On Party</option>
                                <option value="2">On Us</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="qoui_trans_mode" class="form-label my-0">MODE OF TRANSPORT </label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="qoui_trans_mode" name="qoui_trans_mode" style="height:38px;">
                                    <option value="">Please Select</option>
                                    <option value="1">ROAD</option>
                                    <option value="2">TRAIN</option>
                                    <option value="3">SEA</option>
                                    <option value="4">AIR</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="qoui_trans_by">
                            <label for="qoui_trans_by" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="qoui_trans_by" name="qoui_trans_by" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>

                        <div class="px-1 col-lg-4 col-md-6 col-sm-6" data-wf-field="qoui_remark">
                            <label for="qoui_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="qoui_remark" name="qoui_remark" placeholder="Remark">
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row" id="items" style="margin-right: -35px;">

                    </div>
                    <div class=" float-right  d-flex justify-content-end g-2">
                        <button class="py-0 btn btn-sm btn-primary" type="button" id="rmItem">-</button>
                        <button class="py-0 btn btn-sm btn-primary" type="button" id="addNewItem">+</button>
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
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_item_total" id="qoui_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99" name="qoui_discount_per" id="qoui_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_discount_amt" id="qoui_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_net_total" id="qoui_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_frieght" id="qoui_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_additional" id="qoui_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="qoui_gst_per" name="qoui_gst_per">
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_gst_amt" id="qoui_gst_amt" placeholder="GST  Amt" readonly>
                        </div>

                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="qoui_round_status" checked>
                                <label class="form-check-label" for="qoui_round_status"><input class="form-control" type="number" min="0" step="0.01" name="qoui_round_amt" id="qoui_round_amt" placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="qoui_total" id="qoui_total" placeholder="Total Invoice Amount">
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div id="rejectionDiv"></div>
                    <div id="actionBtn" style="text-align:end;">
                        <button type="submit" data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">Save</button>
                        <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                        <button type="submit" data-sub-type="sendMail" class="btn btn-primary btn-sm sendMail submitForm">Save & Send Mail</button>
                        <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                        <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_customer.js"></script>
<script src="pages_js\common\add_agent.js"></script>
<script src="pages_js\common\add_transport.js"></script>
<script src="pages_js\common\article_shade_item_picker.js"></script>

<script>
    // $(document).ready(function() {
    // Call the function to get the invoice number------------------------------------------
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let updateStatus = 0; // not updated, if 1 then updating
    getInvoiceNo();
    $(document).on('change', '#qoui_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#qoui_tnx_type').val();
        $.ajax({
            url: '/getQuotationInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#qoui_quot_no').val(data);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
            }
        })
    }
    //  Cash / Credit Change -------------------------------------------------
    $(document).on('change', '#qoui_pay_term', function() {
        let term_val = $(this).val();
        term_val == 1 ? $('#qoui_term_days').prop('disabled', true) : $('#qoui_term_days').prop('disabled', false).val('');
    })
    // get user data list-----------------------------------------------------
    const todayDate = new Date().toISOString().split('T')[0];
    let itemListJson, parentArticlesJson = [], unitListJson, gstListJson, poStatusArray;
    let quotArticleShadePickers = {};
    loadMasterData();

    $(document).on('itemMaster:listUpdated', function (_e, payload) {
        payload = payload || {};
        itemListJson = payload.itemList || itemListJson;
        parentArticlesJson = payload.parentArticles || parentArticlesJson || [];
        Object.keys(quotArticleShadePickers).forEach(function (id) {
            var picker = quotArticleShadePickers[id];
            if (!picker || typeof picker.refresh !== 'function') return;
            var keepId = $('#qouit_item' + id).val();
            picker.refresh(itemListJson, parentArticlesJson);
            if (keepId) picker.setByItemId(keepId);
        });
        if (typeof TxnQuickAddItem !== 'undefined') {
            TxnQuickAddItem.applyVisibility();
        }
    });

    function loadMasterData() {
        var labId = $('#labId').val(); // Get Lab Id

        return $.ajax({
            url: '/getMasterDataShopBasedStockAjax',
            method: 'post',
            data: {
                labId: labId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(data) {
                itemListJson = data.itemData;
                parentArticlesJson = data.parentArticles || [];
                unitListJson = data.unitData;
                gstListJson = data.gstData;
                poStatusArray = data.poStatus;
                appendItem();
                loadGstOptionToSelect();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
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




    //  Manage Customer-------------------------------

    function customerTableLoad() {
        let customerId = $('#qoui_supplier').val();

        let custOption = 'Please select Customers';
        custOption += customerJsonData.map(customer => {
            return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
        }).join();

        $('#qoui_supplier').append(custOption);

        $('#qoui_supplier').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (customerId != '') {
            $('#qoui_supplier').val(customerId).change();
        }
    }

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#qoui_supplier').val();
        if (customerId) {
            loadCustomerDataUpdate(customerId);
        } else {
            // Add
            resetForm("#customerModalForm", '#button-customer');
            addSubmitBtn("#customerModalSubmitBtn", saveBtn);
            $("#customerModal").modal("show");
        }
    })
    //  Manage Agent -------------------------------

    function agentTableLoad() {
        let agentId = $('#qoui_agent').val();
        loadSelect('qoui_agent', agentJsonData, 'leg_id', 'leg_name', 'Please Select Agent')
        $('#qoui_agent').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (agentId != '') {
            $('#qoui_agent').val(agentId).change();
        }
    }

    $(document).on('click', '#button-agent', function() {
        let agentId = $('#qoui_agent').val();
        if (agentId) {

            loadAgentDataUpdate(agentId);
        } else {
            // Add
            resetForm("#agentModalForm", '#button-agent');
            addSubmitBtn("#agentModalSubmitBtn", saveBtn);
            $("#agentModal").modal("show");
        }
    })
    //  Manage Transport -------------------------------

    function transTableLoad() {
        let tansId = $('#qoui_trans_by').val();
        loadSelectTransport('qoui_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#qoui_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#qoui_trans_by').val(tansId).change();
        }
    }

    $(document).on('click', '#button-transport', function() {
        let transId = $('#qoui_trans_by').val();
        if (transId) {
            loadTransportDataUpdate(transId);
        } else {
            // Add
            resetForm("#transportModalForm", '#button-transport');
            addSubmitBtn("#transportModalSubmitBtn", saveBtn);
            $("#transportModal").modal("show");
        }
    })
    //  Manage Delivery Location -------------------------------

    function loadSelectDeliveryLocation(selectEle, data, optVal, optText, val, text) {
        var $select = $("select[name='" + selectEle + "']");
        $select.empty();
        $select.append($("<option></option>").attr("value", '0').text('At Shop'));
        if (val != undefined) {
            $select.append($("<option></option>").attr("value", val).text(text));
        }
        $.each(data, function(index, item) {
            $select.append($("<option></option>").attr("value", item[optVal]).text(item[optText]));
        });
    }
    // ******************************************************* add items / remove items *********************************************************************************
    let idForItem = 1;


    function addItems() {
        output = ` <div class="row g-1 align-items-end" id="row${idForItem}">
                        <div class="col-lg-2 col-md-6 col-6 p-1">
                            <label class="form-label mb-0 small d-lg-none">${idForItem}. Article</label>
                            <div class="select-wrapper">
                                <select class="select2 form-control qouit_article" data-id='${idForItem}' id="qouit_article${idForItem}">
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 col-6 p-1">
                            <label class="form-label mb-0 small d-lg-none">Shade / No</label>
                            <div class="select-wrapper">
                                <select class="select2 form-control qouit_shade" data-id='${idForItem}' id="qouit_shade${idForItem}">
                                </select>
                            </div>
                            <select class="form-control qouit_item d-none" data-id='${idForItem}' name="qouit_item[]" id="qouit_item${idForItem}" required="">
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-4 col-4 p-1">
                            <label class="form-label mb-0 small d-lg-none">Qty</label>
                            <input class="form-control qouit_qty" type="number" step="0.01" data-id='${idForItem}' name="qouit_qty[]" id="qouit_qty${idForItem}" placeholder="Quantity" required="">
                        </div>
                        <div class="col-lg-1 col-md-4 col-4 p-1">
                            <label class="form-label mb-0 small d-lg-none">Unit</label>
                            <div class="select-wrapper">
                                <select class="select2 form-control qouit_unit" data-id='${idForItem}' name="qouit_unit[]" id="qouit_unit${idForItem}" required="">
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-4 col-4 p-1">
                            <label class="form-label mb-0 small d-lg-none">Rate</label>
                            <input class="form-control qouit_rate" type="number" step="0.01" data-id='${idForItem}' name="qouit_rate[]" id="qouit_rate${idForItem}" placeholder="Rate" required="">
                        </div>
                        <div class="col-lg-2 col-md-6 col-6 p-1">
                            <label class="form-label mb-0 small d-lg-none">Amount</label>
                            <input class="form-control itemAmt" type="number" step="0.01" data-id='${idForItem}' name="itemAmt[]" id="itemAmt${idForItem}" placeholder="Amount" required="">
                        </div>
                        <div class="col-lg-3 col-md-6 col-6 p-1">
                            <label class="form-label mb-0 small d-lg-none">Remark</label>
                            <input class="form-control qouit_remark" type="text" data-id='${idForItem}' name="qouit_remark[]" id="qouit_remark${idForItem}" placeholder="Remark">
                        </div>
                    </div>`;
        return output;
    }


    $("#addNewItem").click(function() {
        appendItem();
    });

    $("#rmItem").click(function() {
        if (idForItem > 2) {
            idForItem--;
            $("#row" + idForItem).remove();
            calculateInvoiceData();
        }
        let cntTo = idForItem - 1;
        $("#itemCount").html(cntTo);
    });

    function appendItem() {
        $("#items").append(addItems());
        $("#itemCount").html(idForItem);
        loadUnitListToSelect(idForItem)
        loadItemListSelect(idForItem)
        idForItem++;
    }

    function loadUnitListToSelect(id) {
        var $select = $('#qouit_unit' + id);
        $select.html('');
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function loadItemListSelect(id) {
        var $select = $('#qouit_item' + id);
        var keepId = $select.val();
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson || [], function(index, value) {
            var label = (typeof ArticleShadePicker !== 'undefined')
                ? ArticleShadePicker.itemLabel(value)
                : (addLeadingZero(value.item_id) + '- ' + value.item_name + ' - ' + value.stockQty + '(' + value.countQty + ')');
            $select.append($("<option></option>").attr("value", value.item_id).text(label));
        });
        if (typeof ArticleShadePicker === 'undefined') {
            $select.removeClass('d-none');
            $select.select2({ dropdownParent: $('.page-wrapper') });
            return;
        }
        quotArticleShadePickers[id] = ArticleShadePicker.bind({
            articleSelect: '#qouit_article' + id,
            shadeSelect: '#qouit_shade' + id,
            itemSelect: '#qouit_item' + id,
            itemList: itemListJson || [],
            parentArticles: parentArticlesJson || [],
            dropdownParent: $('.page-wrapper'),
            hideItemSelect: true,
            onItemSelected: function () {}
        });
        if (keepId && quotArticleShadePickers[id]) {
            quotArticleShadePickers[id].setByItemId(keepId);
        }
    }

    function loadGstOptionToSelect() {
        var $select = $('#qoui_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }
    $(document).on('change', '.qouit_item', function() {
        const rowId = $(this).data('id'); // Get the row ID of the current dropdown
        const itemIdSelected = $(this).val(); // Get the selected item ID

        // Check if an item is selected
        if (!itemIdSelected) return;

        // Find the item data in itemListJson
        const findItemData = itemListJson.find(da => da.item_id == itemIdSelected);
        if (findItemData) {
            // Set the unit value for the selected item
            $('#qouit_unit' + rowId).val(findItemData.item_unit).change();
        }

        // Check for duplicates in other rows
        let isDuplicate = false;
        $('.qouit_item').each(function() {
            const currentRowId = $(this).data('id'); // Get the row ID of the current dropdown
            const currentItemId = $(this).val(); // Get the selected item ID of the current dropdown

            // Check if another row has the same item ID
            if (currentRowId != rowId && currentItemId == itemIdSelected) {
                isDuplicate = true;
            }
        });

        if (isDuplicate) {
            // Notify the user about the duplicate item
            showNotification(`Item ${addLeadingZero(itemIdSelected)} has already been added.`, "error");
            $(this).val('').trigger('change'); // Reset the duplicate item
        }
    });

    $(document).on('change', '.qouit_unit', function() {
        var rowId = $(this).attr('data-id');
        var unitIdSelected = $('#qouit_unit' + rowId).val();
        console.log(unitIdSelected);
        // check unit details
        const findUnitData = unitListJson.find(da => da.munId == unitIdSelected);
        if (findUnitData) {
            $('#qouit_qty' + rowId).prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
        }
    })
    $(document).on('input', '.qouit_qty', function() {
        const enteredQty = parseFloat($(this).val()); // Get the entered quantity
        const currentRowId = $(this).data('id'); // Get the row ID of the current input
        const selectedItem = $(`#qouit_item${currentRowId}`).val(); // Get the selected item ID

        // Get the available stock for the selected item
        const stockQty = itemListJson.find(item => item.item_id == selectedItem)?.stockQty || 0;

        // Validate the entered quantity against the stock quantity
        if (enteredQty > stockQty) {
            showNotification(`Quantity cannot be greater than available stock (${stockQty}) for item ${addLeadingZero(selectedItem)}.`, "warning");
        }
    });

    // ------------------------------------------------
    $(document).on("input change", 'input[name="qouit_rate[]"],input[name="qouit_qty[]"]', function() {
        let id = $(this).data("id");
        let qty = $("#qouit_qty" + id).val();
        let rate = $("#qouit_rate" + id).val();
        let itemAmt = rate * qty;
        $("#itemAmt" + id).val(itemAmt);
        calculateInvoiceData();
    });

    function calculateInvoiceData() {
        // Get all .itemAmt values and sum them as #qoui_item_total
        let itemAmtTotal = 0;
        $('.itemAmt').each(function() {
            itemAmtTotal += parseFloat($(this).val()) || 0;
        });
        $('#qoui_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #qoui_discount_amt
        const discountAmt = parseFloat($('#qoui_discount_amt').val()) || 0;
        const qoui_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        // Get the freight #qoui_frieght and additional amount #qoui_additional
        const freightAmt = parseFloat($('#qoui_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#qoui_additional').val()) || 0;
        $('#qoui_net_total').val(qoui_net_total.toFixed(2));
        let netTotal = qoui_net_total + freightAmt + additionalAmt;

        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#qoui_gst_per').val()) || 0;
        const gstAmt = ((netTotal) * gstPercentage * 0.01);
        $('#qoui_gst_amt').val(gstAmt.toFixed(2));



        // Calculate the net amount
        const netAmt = (qoui_net_total) + gstAmt + freightAmt + additionalAmt;
        $('#qoui_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#qoui_round_status)
        const isRoundChecked = $('#qoui_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #qoui_round_amt and the final total #qoui_total
        $('#qoui_round_amt').val(roundAmt.toFixed(2));
        $('#qoui_total').val(finalTotal.toFixed(2));
        console.log(finalTotal);
    }

    $(document).on('change blur keyup keydown', '.qouit_item,#qoui_item_total,#qoui_gst_per,#qoui_frieght,#qoui_additional,#qoui_round_status,#qoui_total', function() {
        calculateInvoiceData();
    })
    $(document).on('blur keyup', '#qoui_discount_amt', function() {
        let itemAmtTotal = parseFloat($('#qoui_item_total').val()) || 0;
        let discountAmtCal = parseFloat($('#qoui_discount_amt').val()) || 0;

        // Calculate discount percentage based on item amount total and discount amount
        let disc_per = (discountAmtCal / itemAmtTotal) * 100;
        $('#qoui_discount_per').val(disc_per.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    $(document).on('blur keyup', '#qoui_discount_per', function() {
        let itemAmtTotal = parseFloat($('#qoui_item_total').val()) || 0;
        let discountPercentage = parseFloat($('#qoui_discount_per').val()) || 0;

        // Calculate the discount amount based on item total and discount percentage
        let discountAmtCal = (discountPercentage / 100) * itemAmtTotal;
        $('#qoui_discount_amt').val(discountAmtCal.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });

    // $(document).on('blur keyup', '#qoui_agent_per', function() {
    //     let agentPercentage = parseFloat($(this).val()) || 0;
    //     let itemTotal = parseFloat($('#qoui_item_total').val()) || 0;
    //     let agentAmount = (agentPercentage / 100) * itemTotal;
    //     $('#qoui_agent_amt').val(agentAmount.toFixed(2));
    // });

    // $(document).on('blur keyup', '#qoui_agent_amt', function() {
    //     let agentAmount = parseFloat($(this).val()) || 0;
    //     let itemTotal = parseFloat($('#qoui_item_total').val()) || 0;
    //     let agentPercentage = (agentAmount / itemTotal) * 100;
    //     $('#qoui_agent_per').val(agentPercentage.toFixed(2));
    // });

    let saveBtnQuotation = ` <button type="submit"  data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">Save</button>
                    <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    `;

    // ------------------- Submite Quotation Invoice Form
    $(document).on('click', '.submitForm', function() {
        let subType = $(this).attr('data-sub-type'); // Get the type of action

        // Attach subType to form data-sub-type attribute to access it in submit function
        $("form#invoiceForm").attr("data-sub-type", subType);
    });

    $("form#invoiceForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        var shadeBlocked = false;
        Object.keys(quotArticleShadePickers).forEach(function (id) {
            var picker = quotArticleShadePickers[id];
            if (picker && typeof picker.needsShadeSelection === 'function' && picker.needsShadeSelection()) {
                shadeBlocked = true;
            }
        });
        if (shadeBlocked) {
            showNotification('Select a shade under the primary article for each quotation line.', 'danger');
            return;
        }

        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var formData = $(this).serialize(); // Serialize form data as a query string

        // Get the value of the rounding checkbox (1 if checked, 0 if unchecked)
        var roundOffValue = $('#qoui_round_status').is(':checked') ? 1 : 0;

        var qoui_added_by = $('#user_id').val(); // Get User Id
        var qoui_shop_id_enter = $('#labId').val(); // Get Lab Id

        // Append the roundOff value to the serialized data
        formData += '&qoui_round_status=' + roundOffValue;
        formData += '&qoui_added_by=' + qoui_added_by;
        formData += '&qoui_shop_id=' + qoui_shop_id_enter;

        // Determine the URL based on data-sub attribute
        var url = $('.saveInvoice').attr("data-sub") === "save" ? "saveQuotationDataAjax" : "updateQuotationDataAjax";
        var msg = $('.saveInvoice').attr("data-sub") === "save" ? "Quotation Added" : "Quotation Updated";
        $('.saveInvoice').attr("data-sub") === "save" ? "" : formData += '&poId=' + $('.updateInvoice').attr('data-poId');

        $.ajax({
            url: url, // Use determined URL
            type: 'POST', // Set method to POST
            data: formData, // Use serialized form data with added roundOff
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                // Handle success - extract invoice ID from response if available
                console.log('Form submitted successfully:', response);
                if (response && typeof response === 'object' && response.status == 400) {
                    showNotification(response.msg || 'Unable to save quotation', 'danger');
                    return;
                }
                showNotification(msg, "success");
                // Assuming response contains an invoice ID (response.invoice_id)
                let invoiceId = response;

                // Check the action type and trigger appropriate function
                let actionType = $("form#invoiceForm").attr("data-sub-type");

                if (actionType === "printInvoice") {
                    printInvoice(invoiceId); // Trigger print function
                } else if (actionType === "sendMail") {
                    mailInvoice(invoiceId); // Trigger mail function
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    });


    // Function to handle mailing
    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        // Add your mail logic here
        mailInvoice(invoiceId)
    }

    // Function to handle printing
    function printInvoice(invoiceId) {
        $.ajax({
            url: '/quotationPrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + invoiceId).html("<i class='bx bx-printer'></i>").prop('disabled', false);
            }
        });
    }

    // function to print invoice
    // function PrintElem(data) {
    //     var mywindow = window.open('', 'PRINT', 'height=600,width=900');
    //     mywindow.document.write(data);
    //     mywindow.document.close(); // necessary for IE >= 10
    //     mywindow.focus(); // necessary for IE >= 10*/
    //     mywindow.print();
    //     //  mywindow.close();
    //     return true;
    // }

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

    // Function to handle mailing
    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        $.ajax({
            url: '/quotationMail',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
                date: today,
                userId: loggedUserId
            },
            success: function(data) {
                showNotification(
                    data.message,
                    "success"
                );
                $('#mail' + invoiceId).html("<i class='bx bx-envelope'></i>").prop('disabled', false);

            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }

        })
    }

    //  function to refresh form 
    function refreshQuotationForm() {

        updateStatus = 0;
        getInvoiceNo();
        $("form#invoiceForm")[0].reset();
        idForItem = 1;
        $("#items").html('')
        $('.select2').change();
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $('#qoui_gst_per').val(foundData.tgl_gst_per).change();
        appendItem();
        $('#actionBtn').html(saveBtnQuotation);
        $('#rejectionDiv').html('');

    }
    $(document).on('click', '.newInvoice', function() {
        refreshQuotationForm();
    });

    // ----------------------------- Quotation List to view
    let poListJson;
    $(document).on('click', '.listQuotations', function() {
        getListOfQuotations();
        $("#poListModal").modal('show');
    })
    $(document).on('change', '#listLimit', function() {
        getListOfQuotations();
    })

    function getListOfQuotations() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $.ajax({
            url: 'getListOfQuotationAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                poListJson = response;
                loadListOfQuotation();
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
        loadListOfQuotation();
    })

    function loadListOfQuotation() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? poListJson : poListJson.filter(el => el.qoui_quot_no.toLowerCase().includes(searchText.toLowerCase()) || el.clientName.toLowerCase().includes(searchText.toLowerCase()));
        let outputQuotationList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnQuotation = `<button type="button" data-poId="${value.qoui_id}" id="delete${value.qoui_id}" class="btn btn-sm btn-danger deleteBtnQuotation" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnQuotation = `<button type="button" data-poId="${value.qoui_id}" id="edit${value.qoui_id}" class="btn btn-sm btn-primary editBtnQuotation" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnQuotation = `<button type="button" data-poId="${value.qoui_id}" id="print${value.qoui_id}" class="btn btn-sm btn-primary printBtnQuotation" data-id="1"><i class="bx bx-printer"></i></button>`;
            let mailBtnQuotation = `<button type="button" data-poId="${value.qoui_id}" id="print${value.qoui_id}" class="btn btn-sm btn-primary mailBtnQuotation" data-id="1"><i class="bx bx-envelope"></i></button>`;
            // var actBtnQuotation = value.qoui_status == 0 ? editBtnQuotation + deleteBtnQuotation : value.qoui_status == 1 ? editBtnQuotation + deleteBtnQuotation : printBtnQuotation;
            var actBtnQuotation =
                (accessType >= 4 && (value.qoui_status == 0 || value.qoui_status == 2) ? `${editBtnQuotation} ${deleteBtnQuotation} ` : accessType >= 4 && (value.qoui_status == 2) ? `${printBtnQuotation}` :
                    accessType >= 3 && (value.qoui_status == 0 || value.qoui_status == 2) ? `${editBtnQuotation} ${deleteBtnQuotation}` :
                    accessType >= 3 && (value.qoui_status == 1 || value.qoui_status >= 3) ? `${printBtnQuotation} ${mailBtnQuotation}` :
                    accessType >= 1 && (value.qoui_status == 1 || value.qoui_status >= 3) ? printBtnQuotation : "-");



            outputQuotationList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.qoui_quot_no}</td>
                                <td>${value.qoui_date}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName : 'NULL'}</td>
                                <td> ₹ ${value.qoui_total}  </td>
                                <td>${value.addedName}</td>
                                <td>${actBtnQuotation}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputQuotationList += `<tr><td colspan="8">No Data</td> </tr>`;
        }
        $('#poListView').append(outputQuotationList);
    }
    // --------------------------------------Action Btn
    $(document).on('click', '.deleteBtnQuotation', function() {
        let poId = $(this).attr('data-poId');
        if (confirm('Are you sure do you want to delete Quotation?')) {
            deleteQuotation(poId)
        }
    })

    function deleteQuotation(poId) {
        $('#delete' + poId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $.ajax({
            url: 'deleteQuoteAjax', // Use determined URL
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
                    loadListOfQuotation()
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
    $(document).on('click', '.editBtnQuotation', function() {
        let poId = $(this).attr('data-poId');
        getQuotationDataToEdit(poId);
    })

    $(document).on('click', '.printBtnQuotation', function() {
        let poId = $(this).attr('data-poId');
        printInvoice(poId)
        $('#print' + poId).html(spinner).prop('disabled', true);
    })
    $(document).on('click', '.mailBtnQuotation', function() {
        let poId = $(this).attr('data-poId');
        mailInvoice(poId)
        $('#mail' + poId).html(spinner).prop('disabled', true);
    })

    function getQuotationDataToEdit(poId) {
        $('#edit' + poId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getQuoteDetailToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poId: poId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + poId).html('<i class="bx bx-pencil"></i>');
                loadQuotationDataToEdit(response);
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + poId).html(spinner).prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function loadQuotationDataToEdit(response) {
        // load Item Data
        idForItem = 1;
        $("#items").html('')
        $('#rejectionDiv').html('');
        $.each(response.poItemData, function(ind, val) {
            appendItem();
            var cnt = idForItem - 1;
            if (quotArticleShadePickers[cnt]) {
                quotArticleShadePickers[cnt].setByItemId(val.qouit_item);
            } else {
                $('#qouit_item' + cnt).val(val.qouit_item).change();
            }
            $('#qouit_qty' + cnt).val(val.qouit_qty);
            $('#qouit_unit' + cnt).val(val.qouit_unit).change();
            $('#qouit_rate' + cnt).val(val.qouit_rate).change();
            $('#qouit_remark' + cnt).val(val.qouit_remark);
        })
        // load Invoice Data
        var poId;
        $.each(response.poInvoiceData, function(key, value) {
            if (key == 'qoui_id') {
                poId = value;
            }
            if (key == 'qoui_round_status') {
                value == 1 ? $("#" + key).prop("checked", true) : $("#" + key).prop("checked", false); // update condition to check the check box if value is 1 or else uncheck 
            }

            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
            if (key == 'qoui_agent' && value == 0) {
                $('#qoui_agent').val('');
            }
        });

        // $('#qoui_agent_per').val(response.agentData.agent_per);
        // $('#qoui_agent_amt').val(response.agentData.amount);
        let updateBtnQuotation = ` <button type="submit" data-poId="${poId}"  data-sub="update" data-sub-type="updateInvoice" class="btn btn-warning btn-sm updateInvoice saveInvoice submitForm">Update</button>
                    <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    `;
        $('#actionBtn').html(updateBtnQuotation);
    }








    function reloadForm() {
        $(".select2:not(#tnx_type)").val("").change();
        $(".comInput").val("");
        getInvoiceNo();
        $('.labedActive:not(label[for="poNo"])').remove("active");
        $("#items").empty();
        idForItem = 1;
        appendItem();
    }

    $(document).on("click", "#reloadform", reloadForm);

    function netAmt() {
        let netAmt = 0;
        $('#items input[name="itemAmt[]"]').each(function() {
            netAmt += parseFloat($(this).val());
        });
        return netAmt;
    }




    // });

    $(function () {
        if (typeof WorkflowForm !== 'undefined') {
            WorkflowForm.applyForm('quotation', '.page-content');
        }
    });
</script>