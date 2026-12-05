<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
<?php echo view('commComponents/addTransport'); ?>
<?php /* addItem/Category/Keyword/HSN already loaded via navbar → itemMasterModal */ ?>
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

    /* Quick-add + at end of select (same as Agent addon) */
    .txn-quick-add-select {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }
    .txn-quick-add-select .select2-container {
        flex: 1 1 0;
        width: auto !important;
        max-width: calc(100% - 34px) !important;
        min-width: 0 !important;
    }
    .txn-quick-add-select .select2-container .select2-selection--single,
    .txn-quick-add-select .select2-container .select2-selection__rendered {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        height: 38px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 100%;
    }
    .txn-quick-add-select .select2-container .select2-selection__rendered {
        height: auto !important;
        line-height: 35px !important;
    }
    .txn-quick-add-item {
        flex: 0 0 34px;
        width: 34px;
        height: 38px;
        padding: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        font-size: 1.05rem;
        line-height: 1;
    }
    .txn-quick-add-select.no-quick-add .select2-container {
        max-width: 100% !important;
    }
    .txn-quick-add-switch {
        font-size: .75rem;
        color: #6c757d;
        white-space: nowrap;
    }
    .txn-quick-add-switch .form-check-input {
        width: 1.6em;
        height: .9em;
        margin-top: .2em;
    }
    html.dark-theme .txn-quick-add-switch {
        color: #adb5bd;
    }

    @media (min-width: 1200px) {
        .modal-xl {
            --bs-modal-width: 95%;
        }
    }
</style>
<style>
    #imageOverlay {
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(128, 128, 128, 0.8);
        /* Light grey with transparency */
        justify-content: center;
        align-items: center;
    }

    #imageOverlay img {
        max-width: 90%;
        max-height: 90%;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
    }

    #closeOverlay {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 2rem;
        color: white;
        background: rgba(0, 0, 0, 0.5);
        border: none;
        border-radius: 5px;
        cursor: pointer;
        padding: 5px 10px;
    }
</style>

<div class="modal fade" id="poDetailsModal" tabindex="-1" aria-labelledby="poDetailsModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">PO Detail Data
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">

            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostionFromPo"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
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
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search PO No/ Client Name from Loaded List.....">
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
                                            <th>Inv No</th>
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
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> List Purchase</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_tnx_type">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="inw_tnx_type" name="inw_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="inw_no">
                            <label for="inw_no" class="form-label my-0">Purchase No *</label>
                            <input type="text" class="form-control" id="inw_no" name="inw_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_date">
                            <label for="inw_date" class="form-label my-0">Purchase Date *</label>
                            <input type="date" class="form-control" id="inw_date" value="<?php echo date('Y-m-d'); ?>" name="inw_date" required="">
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="inw_ref_doc">
                            <label for="inw_ref_doc" class="form-label my-0">Invoice /Challan No</label>
                            <input type="text" class="form-control" id="inw_ref_doc" name="inw_ref_doc" placeholder="Reference Doc No" required="">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_ref_date">
                            <label for="inw_ref_date" class="form-label my-0">Invoice /Challan Date</label>
                            <input type="date" class="form-control" id="inw_ref_date" name="inw_ref_date" required="">
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6" data-wf-field="inw_supplier">
                            <label for="inw_supplier" class="form-label my-0">Supplier *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="inw_supplier" name="inw_supplier">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6" data-wf-field="inw_agent">
                            <label for="inw_agent" class="form-label my-0">Agent </label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="inw_agent" name="inw_agent">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-agent"><i class="fadeIn animated bx bx-user-plus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="inw_agent_per">
                            <label for="inw_agent_per" class="form-label my-0">Agent %</label>
                            <input type="number" class="form-control" id="inw_agent_per" name="inw_agent_per" placeholder="%" step="0.01" min="0" max="100">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_agent_amt">
                            <label for="inw_agent_amt" class="form-label my-0">Agent Amount</label>
                            <input type="number" class="form-control" id="inw_agent_amt" name="inw_agent_amt" placeholder="Agent Amount" step="0.01" min="0">
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="inw_pay_term">
                            <label for="inw_pay_term" class="form-label my-0">Pay Term *</label>
                            <select class="form-control" id="inw_pay_term" name="inw_pay_term">
                                <option value="1">Cash</option>
                                <option value="2">Credit</option>
                            </select>
                        </div>
                        <!-- 3rd Line -->
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="inw_term_days">
                            <label for="inw_term_days" class="form-label my-0">Term Days</label>
                            <input type="number" class="form-control" id="inw_term_days" placeholder="No Of Days" name="inw_term_days" step="1" min="0" required="" disabled>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_ref_po">
                            <label for="inw_ref_po" class="form-label my-0">Against PO</label>
                            <select class="form-control" id="inw_ref_po" name="inw_ref_po">
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_trans_on">
                            <label for="inw_trans_on" class="form-label my-0">Transportation On *</label>
                            <select class="form-control" id="inw_trans_on" name="inw_trans_on">
                                <option value="1">On Party</option>
                                <option value="2">On Us</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_trans_by">
                            <label for="inw_trans_by" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="inw_trans_by" name="inw_trans_by" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="inw_trans_mode">
                            <label for="inw_trans_by" class="form-label my-0">MODE OF TRANSPORT </label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="inw_trans_mode" name="inw_trans_mode" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                    <option value="1">ROAD</option>
                                    <option value="2">TRAIN</option>
                                    <option value="3">SEA</option>
                                    <option value="4">AIR</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="inw_remark">
                            <label for="inw_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="inw_remark" name="inw_remark" placeholder="Remark">
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row" id="items">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary btn-sm newPurchaseAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Purchase Entry </button>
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
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_item_total" id="inw_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99" name="inw_discount_per" id="inw_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_discount_amt" id="inw_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_net_total" id="inw_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_frieght" id="inw_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_additional" id="inw_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="inw_gst_per" name="inw_gst_per">
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_gst_amt" id="inw_gst_amt" placeholder="GST  Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="inw_round_status" checked>
                                <label class="form-check-label" for="inw_round_status"><input class="form-control" type="number" min="0" step="0.01" name="inw_round_amt" id="inw_round_amt" placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="inw_total" id="inw_total" placeholder="Total Invoice Amount">
                        </div>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div id="rejectionDiv"></div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Fabric Detail with Roll Modal  -->
<div class="modal fade" id="rollManageModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <form id="addNewRolls" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Fabric with Pieces</h5>
                <div class="form-check form-switch mb-0 me-2 txn-quick-add-switch">
                    <input class="form-check-input txn-quick-add-item-toggle" type="checkbox" id="purchaseQuickAddItemToggle" checked>
                    <label class="form-check-label txn-quick-add-item-toggle-label" for="purchaseQuickAddItemToggle" title="Show or hide Add Item (+) on Article / Shade">Quick add</label>
                </div>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="row col-lg-11 col-md-11">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="init_article_id">
                            <label for="init_article_id" class="form-label my-0">Article *</label>
                            <div class="input-group txn-quick-add-select">
                                <select class="form-control select2" id="init_article_id" style="width: 100%;" required></select>
                                <button type="button" class="btn btn-outline-secondary txn-quick-add-item" data-screen="purchase" data-mode="article" title="Add article"><i class="bx bx-plus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="init_shade_id">
                            <label for="init_shade_id" class="form-label my-0">Shade</label>
                            <div class="input-group txn-quick-add-select">
                                <select class="form-control select2" id="init_shade_id" style="width: 100%;"></select>
                                <button type="button" class="btn btn-outline-secondary txn-quick-add-item" data-screen="purchase" data-mode="shade" title="Add shade under selected article"><i class="bx bx-plus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6 d-none">
                            <label for="init_mat_id" class="form-label my-0">Item /Material</label>
                            <select class="form-control" name="init_mat_id" id="init_mat_id"></select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_stock_type" class="form-label my-0"> Type *</label>
                            <select class="form-control select2" name="init_stock_type" id="init_stock_type" required>
                                <option value="f">Fresh </option>
                                <option value="s">Stock </option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="init_roll_lump" class="form-label my-0">Packing *</label>
                            <select class="form-control select2" name="init_roll_lump" id="init_roll_lump" required>
                                <option value="r">Roll</option>
                                <option value="l">Lump</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_sup_dsg" class="form-label my-0">Supplier Dsg No</label>
                            <input type="text" class="form-control" id="init_sup_dsg" name="init_sup_dsg" placeholder="Design Of Supplier">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_bale_no" class="form-label my-0">Bale No</label>
                            <input type="text" class="form-control" id="init_bale_no" name="init_bale_no" placeholder="Bale No">
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="init_hsn" class="form-label my-0">HSN *</label>
                            <select type="number" class="form-control init_hsn" step="0.001" id="init_hsn" name="init_hsn" placeholder="Quantity" required=""></select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="init_no_pcs" class="form-label my-0">Pcs Count *</label>
                            <input type="number" class="form-control" id="init_no_pcs" name="init_no_pcs" placeholder="No Of Pcs" min="1" step="1" required="">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="init_qty">
                            <label for="init_qty" class="form-label my-0">Qty *</label>
                            <input type="number" class="form-control" step="0.001" id="init_qty" name="init_qty" placeholder="Quantity" required="">
                        </div>
                        <div class="px-1 col-lg-1 col-sm-6 col-md-6">
                            <label for="init_unit" class="form-label my-0">Unit *</label>
                            <select class="form-control init_unit" name="init_unit" id="init_unit" required="">
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="init_rate">
                            <label for="init_rate" class="form-label my-0">Rate *</label>
                            <input type="number" min="0" class="form-control" step="0.01" id="init_rate" name="init_rate" placeholder="Rate" required="">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_net_wt" class="form-label my-0">Net Wt</label>
                            <input type="text" class="form-control" id="init_net_wt" name="init_net_wt" placeholder="Net Weight In Kg">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_gross_wt" class="form-label my-0">Gross Wet</label>
                            <input type="text" class="form-control" id="init_gross_wt" name="init_gross_wt" placeholder="Gross Weight in Kg">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_fold_len" class="form-label my-0">Fold Length</label>
                            <input type="text" class="form-control" id="init_fold_len" name="init_fold_len" placeholder="Fold Length">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="init_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="init_remark" name="init_remark" placeholder="Remark">
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1" id="imageDiv">

                    </div>
                </div>
                <hr style="margin: 7px -16px;">
                <div class="row" id="rollContainer">

                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPositionPurchase"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </form>
</div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<?php echo view('commComponents/purchaseConfirmPrintModal'); ?>
<script src="pages_js\common\add_customer.js"></script>
<script src="pages_js\common\add_agent.js"></script>
<script src="pages_js\common\add_transport.js"></script>
<script src="pages_js\common\add_category.js"></script>
<script src="pages_js\common\add_keyword.js"></script>
<script src="pages_js\common\add_hsn.js"></script>
<script src="pages_js\common\add_item.js"></script>
<script src="pages_js\common\txn_quick_add_item.js"></script>
<script src="pages_js\common\article_shade_item_picker.js"></script>
<script>
    $(document).on('keydown', function(event) {
        if (event.altKey && event.key === 'i') {
            console.log('modal open');

            $('#itemModal').show(); // Show the modal 


        }
    });
    // $(document).ready(function() {
    // Call the function to get the invoice number------------------------------------------
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let updateStatus = 0; // not updated, if 1 then updating
    let rollNoRef, rollSuffix, rollIncNo, rollNoToInc;
    let invoiceJsonData, rollJsonData, modifiedRollJsonData;
    let inwardId;
    let itemTotal;
    var labId = $('#labId').val();
    getInvoiceNo();

    $(document).on('click', '#closeItemModal', function(event) {
        $('#itemModal').hide();
        itemListJson = itemJsonData;
        if (typeof parentArticlesData !== 'undefined' && parentArticlesData) {
            parentArticlesJson = parentArticlesData;
        } else {
            parentArticlesJson = (itemListJson || []).filter(function (it) {
                return !it.item_parent_id || it.item_parent_id === '0' || it.item_parent_id === 0;
            });
        }
        if (typeof parentArticlesData !== 'undefined') {
            parentArticlesData = parentArticlesJson;
        }
        loadMaterialListToSelect();
    });

    // ----------------------
    $(document).on('change', '#inw_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#inw_tnx_type').val();
        $.ajax({
            url: '/getInwardInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#inw_no').val(data.poNo);
                rollNoRef = data.rollNo;
                rollSuffix = data.rollPrefix;
                rollIncNo = data.rollIncNo;
                validateInput();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    //  Cash / Credit Change -------------------------------------------------
    $(document).on('change', '#inw_pay_term', function() {
        let term_val = $(this).val();
        term_val == 1 ? $('#inw_term_days').prop('disabled', true) : $('#inw_term_days').prop('disabled', false).val('');
    })
    // get user data list-----------------------------------------------------
    // const today = new Date().toISOString().split('T')[0];
    let itemListJson, parentArticlesJson = [], unitListJson, gstListJson, poStatusArray, stockArray, packArray, inwardStatusArray, hsnListJson;
    let purchaseArticleShadePicker = null;
    loadMasterData();

    // After Add Item from this screen: refresh Article→Shade and select new item
    $(document).on('itemMaster:listUpdated', function (_e, payload) {
        payload = payload || {};
        itemListJson = payload.itemList || itemJsonData || itemListJson;
        parentArticlesJson = payload.parentArticles || parentArticlesData || parentArticlesJson || [];
        // Keep Add Item / Shade+ prefill in sync with PE lists
        if (typeof parentArticlesData !== 'undefined') {
            parentArticlesData = parentArticlesJson;
        }
        if (typeof itemJsonData !== 'undefined' && payload.itemList) {
            itemJsonData = payload.itemList;
        }
        var keepId = payload.itemId || $('#init_mat_id').val();
        if (typeof loadMaterialListToSelect === 'function') {
            loadMaterialListToSelect();
        }
        if (keepId && purchaseArticleShadePicker && typeof purchaseArticleShadePicker.setByItemId === 'function') {
            purchaseArticleShadePicker.setByItemId(keepId);
        }
        if (typeof TxnQuickAddItem !== 'undefined') {
            TxnQuickAddItem.applyVisibility();
        }
    });

    function loadMasterData() {
        return $.ajax({
            url: '/getMasterDataAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(data) {
                itemListJson = data.itemData;
                parentArticlesJson = data.parentArticles || [];
                if (typeof parentArticlesData !== 'undefined') {
                    parentArticlesData = parentArticlesJson;
                }
                if (typeof itemJsonData !== 'undefined' && data.itemData) {
                    itemJsonData = data.itemData;
                }
                unitListJson = data.unitData;
                gstListJson = data.gstData;
                poStatusArray = data.poStatus;
                inwardStatusArray = data.inwardStatus;
                stockArray = data.stockArray;
                packArray = data.packArray;
                hsnListJson = data.hsnListArray;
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
        let customerId = $('#inw_supplier').val();

        let custOption = 'Please select Supplier';
        custOption += customerJsonData.map(customer => {
            return `<option data-id ="${customer.leg_id}" value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
        }).join();

        $('#inw_supplier').append(custOption);

        $('#inw_supplier').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (customerId != '') {
            $('#inw_supplier').val(customerId).change();
        }
    }

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#inw_supplier').val();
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
        let agentId = $('#inw_agent').val();
        loadSelect('inw_agent', agentJsonData, 'leg_id', 'leg_name', 'Please Select Agent')
        $('#inw_agent').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (agentId != '') {
            $('#inw_agent').val(agentId).change();
        }
    }

    $(document).on('click', '#button-agent', function() {
        let agentId = $('#inw_agent').val();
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
        let tansId = $('#inw_trans_by').val();
        loadSelectTransport('inw_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#inw_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#inw_trans_by').val(tansId).change();
        }
    }

    $(document).on('click', '#button-transport', function() {
        let transId = $('#inw_trans_by').val();
        if (transId) {
            loadTransportDataUpdate(transId);
        } else {
            // Add
            resetForm("#transportModalForm", '#button-transport');
            addSubmitBtn("#transportModalSubmitBtn", saveBtn);
            $("#transportModal").modal("show");
        }
    })
    // ================================================== Purchase Entry Functionality 
    function refreshManageRollForm() {
        $("form#addNewRolls")[0].reset();
        $('#rollContainer').html('');
        modifiedRollJsonData = '';
    }
    let saveBtnPurchase = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
    $(document).on('click', '.newPurchaseAndRollEntry', function() {

        if (validateInput()) {
            refreshManageRollForm();
            loadMaterialListToSelect();
            loadUnitListToSelect();
            loadHSNListToSelect();
            $('#btnPositionPurchase').html(saveBtnPurchase);
            $('#rollManageModal').modal('show');
        } else {
            showNotification("Please fill in all required fields.", 'danger');
        }
    })

    $(document).on('change', '.select2', function() {
        validateInput()
    })

    function validateInput() {
        var requiredFields = (typeof window.__wfPurchaseRequired === 'object' && window.__wfPurchaseRequired.length)
            ? window.__wfPurchaseRequired
            : [
                '#inw_tnx_type',
                '#inw_no',
                '#inw_date',
                '#inw_supplier',
                '#inw_pay_term',
                '#inw_trans_by'
            ];

        let allValid = true;
        requiredFields.forEach(function(field) {
            const $field = $(field);
            if (!$field.length || $field.closest('.d-none').length) {
                return;
            }
            const value = $field.val();

            // Check if the field is invalid (empty string or null for selects)
            const isInvalid = (value === '' || value === null);

            if (isInvalid) {
                allValid = false;
                $field.addClass('is-invalid');

                // Add 'is-invalid' to Select2 elements specifically
                if ($field.hasClass("select2-hidden-accessible")) {
                    $field.next('.select2').find('.select2-selection').addClass('is-invalid');
                }
            } else {
                $field.removeClass('is-invalid');

                // Remove 'is-invalid' class from Select2 elements
                if ($field.hasClass("select2-hidden-accessible")) {
                    $field.next('.select2').find('.select2-selection').removeClass('is-invalid');
                }
            }
        });

        return allValid;
    }
    //  Get List of Open PO for selected Client 
    let openPOListOfClient;
    $(document).on('change', '#inw_supplier', function() {
        getListOfOpenPoOfClient()
    })
    $(document).on('change', '#inw_agent', function() {
        appendOptionListOfPO()
    })

    function getListOfOpenPoOfClient() {
        let supplierId = $('#inw_supplier').val();
        if (supplierId != '') {
            $.ajax({
                url: '/getListOfOpenPoOfClientAjax',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    supplierId: supplierId,
                },
                dataType: 'json',
                success: function(data) {
                    openPOListOfClient = data;
                    appendOptionListOfPO()
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(message, 'danger')
                }
            })
        } else {
            openPOListOfClient = {};
        }
    }

    function appendOptionListOfPO() {
        let supplierId = $('#inw_supplier').val();
        let agentId = $('#inw_agent').val();
        let filteredPOs = [];
        // Clear existing options in #inw_ref_po
        $('#inw_ref_po').empty();
        if (supplierId) {
            // Filter openPOListOfClient based on supplierId and agentId if needed
            if (openPOListOfClient.length > 0) {
                filteredPOs = openPOListOfClient.filter(po =>
                    po.poi_supplier == supplierId && (!agentId || po.poi_agent == agentId)
                );
            }

            // Check if filteredPOs is empty
            if (filteredPOs.length === 0) {
                // If no matching POs, add "No PO available" option
                $('#inw_ref_po').append('<option value="">No PO available</option>');
            } else {
                // If there are matching POs, append them to #inw_ref_po
                $('#inw_ref_po').append('<option value="">Select PO</option>');
                filteredPOs.forEach(po => {
                    $('#inw_ref_po').append(`<option value="${po.poi_id}">${po.poi_po_no}</option>`);
                });
            }

            // Trigger a change event in case you need to handle additional logic
            if (selectedPo > 0) {
                $('#inw_ref_po').val(selectedPo).change();
            } else {
                $('#inw_ref_po').change();
            }
        } else {
            $('#inw_ref_po').append('<option value="">Please Select Supplier</option>');
        }
    }
    // Function to add 30 days to the current date and display the result
    function addDaysToDate(daysToAdd) {
        const currentDate = new Date(); // Get the current date
        currentDate.setDate(currentDate.getDate() + daysToAdd); // Add the specified number of days
        return convertDateFormatF(currentDate); // Convert and return the new date
    }

    function convertDateFormatF(date) {
        const day = String(date.getDate()).padStart(2, '0'); // Format day as 2 digits
        const month = String(date.getMonth() + 1).padStart(2, '0'); // Format month as 2 digits
        const year = date.getFullYear(); // Get the full year
        return `${day}-${month}-${year}`; // Return the date in DDMMYYYY format
    }

    // Example usage





    // ------------------------- PO Base Purchase Functionality 
    $(document).on('change', '#inw_ref_po', function() {
        const poId = $(this).val();
        if (updateStatus == 1) {
            return;
        }
        if (inwardId) {
            return;
        }
        if (!poId) {
            return;
        }
        // Perform AJAX request to fetch PO details
        $.ajax({
            url: '/getPODetailsForPurchaseAjax', // Adjust URL to your backend endpoint
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                poId: poId
            },
            success: function(response) {
                if (response.success) {
                    const poData = response.data;
                    const invoiceData = poData.po_invoice_level;
                    const invoiceTrailData = poData.po_invoice_level_trail;
                    const itemData = poData.po_item_level;
                    const payTerm = ['', 'Cash', 'Credit'];
                    // Build modal content
                    let modalContent = `
                    <div class="po-modal">
                       <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr><th>PO Number</th><td>${invoiceData.poi_po_no}</td></tr>
                                    <tr><th>Supplier</th><td>${getSupplierName(invoiceData.poi_supplier)}</td></tr>
                                    <tr><th>Agent</th><td>${getAgentName(invoiceData.poi_agent)}</td></tr>
                                    <tr><th>Payment Terms</th><td>${payTerm[invoiceData.poi_pay_term || 0]} ${addDaysToDate(invoiceData.poi_term_days)} </td></tr>
                                    <tr><th>Delivery Date</th><td>${invoiceData.poi_del_date}</td></tr>
                                    <tr><th>Remark</th><td>${invoiceData.poi_remark || "N/A"}</td></tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr><th>Total Amount</th><td>${invoiceTrailData.poi_item_total}</td></tr>
                                    <tr><th>Discount</th><td>${invoiceTrailData.poi_discount_per}% (${invoiceTrailData.poi_discount_amt})</td></tr>
                                    <tr><th>Net Total</th><td>${invoiceTrailData.poi_net_total}</td></tr>
                                    <tr><th>GST</th><td>${invoiceTrailData.poi_gst_per}% (${invoiceTrailData.poi_gst_amt})</td></tr>
                                    <tr><th>Total</th><td>${invoiceTrailData.poi_total}</td></tr>
                                </table>
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>No Pcs</th>
                                    <th>Stock Type</th>
                                    <th>Packing Type</th>
                                    <th>Unit</th>
                                    <th>Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                    // Example for populating items and unit data
                    itemData.forEach(item => {
                        const itemId = item.poit_item;
                        const unitId = item.poit_unit; // The unit for this particular item from PO data
                        const rate = item.poit_rate; // The rate for this particular item from PO data

                        modalContent += `
                            <tr>
                                <td><input type="checkbox" class="item-select" data-item-id="${itemId}"></td>
                                <td>${getItemName(itemId)}</td>
                                <td><input type="number" step="0.001" class="form-control item-qty" data-item-id="${itemId}" disabled></td>
                                <td><input type="number" min="1" step="1" class="form-control item-pcs" data-item-id="${itemId}" disabled></td>
                                <td>
                                    <select class="form-control item-stock-type" data-item-id="${itemId}" disabled>
                                        ${Object.entries(stockArray).map(([key, value]) => `<option value="${key}">${value}</option>`).join('')}
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control item-packing-type" data-item-id="${itemId}" disabled>
                                        ${Object.entries(packArray).map(([key, value]) => `<option value="${key}">${value}</option>`).join('')}
                                    </select>
                                </td>
                                <td>
                                    <select class="form-control item-unit" data-item-id="${itemId}" disabled>
                                        ${unitListJson.map(unit => 
                                            `<option value="${unit.munId}" ${unit.munId == unitId ? 'selected' : ''}>${unit.uni_name} (${unit.uni_code})</option>`
                                        ).join('')}
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" class="form-control item-rate" data-item-id="${itemId}" value="${rate}" disabled></td>
                            </tr>
                        `;
                    });

                    modalContent += `
                            </tbody>
                        </table>
                    </div>
                `;

                    // Display the modal
                    $('#poDetailsModal .px-4').html(modalContent);
                    $('#poDetailsModal').modal('show');
                    $('#btnPostionFromPo').html('');
                } else {
                    showNotification(response.message || "Failed to fetch PO details.", "error");
                }
            },
            error: function() {
                showNotification("Error occurred while fetching PO details.", "error");
            }
        });
    });

    // Enable or disable fields based on checkbox selection
    $(document).on('change', '.item-select', function() {
        const itemId = $(this).data('item-id');
        const row = $(this).closest('tr');
        const selectedItems = [];

        // Collect the selected items
        if ($(this).prop('checked')) {
            row.find('.item-qty, .item-pcs, .item-stock-type, .item-packing-type, .item-unit, .item-rate').prop('disabled', false);
        } else {
            row.find('.item-qty, .item-pcs, .item-stock-type, .item-packing-type, .item-unit, .item-rate').prop('disabled', true);
        }

        // Check if at least one item is selected
        $('.item-select:checked').each(function() {
            const itemRow = $(this).closest('tr');
            const selectedItem = {
                itemId: $(this).data('item-id'),
            };
            selectedItems.push(selectedItem);
        });

        // If at least one item is selected, append the "Create Purchase" button
        if (selectedItems.length > 0) {
            $('#btnPostionFromPo').html(`
            <button id="createPurchaseBtn" class="btn btn-primary btn-sm">Create Purchase</button>
        `);


        } else {
            // If no item is selected, remove the "Create Purchase" button
            $('#btnPostionFromPo').html('');
        }
    });
    // On click of the button, create the purchase entry via AJAX

    $(document).on('click', '#createPurchaseBtn', function() {
        const poId = $('#inw_ref_po').val(); // Get PO ID from the input/select
        const inw_tnx_type = $('#inw_tnx_type').val(); // Get PO ID from the input/select
        const loggedUserId = $('#user_id').val();
        const selectedItems = [];
        let allFieldsFilled = true; // Flag to track if all fields are filled

        // Check if at least one item is selected
        $('.item-select:checked').each(function() {
            const itemRow = $(this).closest('tr');
            const itemId = $(this).data('item-id');

            // Get values of required fields
            const qty = itemRow.find('.item-qty').val();
            const pcs = itemRow.find('.item-pcs').val();
            const stockType = itemRow.find('.item-stock-type').val();
            const packingType = itemRow.find('.item-packing-type').val();
            const unit = itemRow.find('.item-unit').val();
            const rate = itemRow.find('.item-rate').val();

            // Reset previous invalid state
            itemRow.find('.item-qty, .item-pcs, .item-stock-type, .item-packing-type, .item-unit, .item-rate').removeClass('is-invalid');

            // Check if any required field is missing
            let missingFields = false;
            if (!qty || !pcs || !stockType || !packingType || !unit || !rate) {
                missingFields = true; // Mark the row as having missing fields
                allFieldsFilled = false;
                // Add 'invalid' class to empty fields
                if (!qty) itemRow.find('.item-qty').addClass('is-invalid');
                if (!pcs) itemRow.find('.item-pcs').addClass('is-invalid');
                if (!stockType) itemRow.find('.item-stock-type').addClass('is-invalid');
                if (!packingType) itemRow.find('.item-packing-type').addClass('is-invalid');
                if (!unit) itemRow.find('.item-unit').addClass('is-invalid');
                if (!rate) itemRow.find('.item-rate').addClass('is-invalid');
            }

            // If no missing fields, add the item data to the selectedItems array
            if (!missingFields) {
                selectedItems.push({
                    itemId: itemId,
                    qty: qty,
                    pcs: pcs,
                    stockType: stockType,
                    packingType: packingType,
                    unit: unit,
                    rate: rate
                });
            }
        });

        // If not all fields are filled, show an alert and stop the AJAX call
        if (!allFieldsFilled) {
            showNotification("Please fill all required fields for the selected items!", "warning");
            return; // Stop the submission if fields are missing
        }

        // If all required fields are filled, proceed with AJAX request
        $('#createPurchaseBtn').html(spinner + ' Creating Purchase Entry Please Wait!').prop('disabled', true);
        $.ajax({
            url: 'createPurchaseEntryFromPOAjax',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                poId: poId,
                inw_tnx_type: inw_tnx_type,
                loggedUserId: loggedUserId,
                labId: labId,
                items: selectedItems // Pass the selected items data
            },
            success: function(data) {
                // Handle success
                if (data.status == 200) {
                    showNotification(data.msg, 'success');
                    invoiceJsonData = data.invoiceData;
                    itemJsonData = data.itemData;
                    rollJsonData = data.rollData;
                    inwardId = data.inwardId;
                    rollNoRef = data.rollNo;
                    rollIncNo = data.rollIncNo;
                    rollSuffix = data.rollPrefix;
                    openPOListOfClient = data.openPoList;
                    loadPurchaseDataToEdit();
                    $("#poDetailsModal").modal('hide');
                } else {
                    showNotification('Error creating purchase entry', 'error');
                }
            },
            error: function(xhr, status, error) {
                // Handle error
                console.error('AJAX Error:', error);
                showNotification('There was an error processing your request.', 'error');
            }
        });
    });


    // Helper functions
    function getSupplierName(supplierId) {
        const supplier = customerJsonData.find(cust => cust.leg_id == supplierId);
        return supplier ? supplier.leg_name : "Unknown Supplier";
    }

    function getAgentName(agentId) {
        const agent = agentJsonData.find(agt => agt.leg_id == agentId);
        return agent ? agent.leg_name : "Unknown Agent";
    }

    function getItemName(itemId) {
        const item = itemListJson.find(itm => itm.item_id == itemId);
        if (!item) {
            return "Unknown Item";
        }
        return (typeof ArticleShadePicker !== 'undefined'
            ? ArticleShadePicker.itemLabel(item)
            : ((typeof itemCodeDisplay === 'function' ? itemCodeDisplay(item) : addLeadingZero(item.item_id)) + ' - ' + item.item_name));
    }

    // ------------------------- PO Base Purchase Functionality Ends-------------------------------- 
    function loadMaterialListToSelect() {
        var keepId = $('#init_mat_id').val();
        var keepArticleId = $('#init_article_id').val();
        if (typeof ArticleShadePicker === 'undefined') {
            var $select = $('#init_mat_id');
            $select.html('');
            $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
            $.each(itemListJson, function(index, value) {
                $select.append($("<option></option>").attr("value", value.item_id).text(
                    (typeof itemCodeDisplay === 'function' ? itemCodeDisplay(value) : addLeadingZero(value.item_id)) + '- ' + value.item_name
                ));
            });
            return;
        }
        // Ensure hidden item select has all options for form validation / edit restore
        var $mat = $('#init_mat_id');
        $mat.html('');
        $mat.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson || [], function (_i, value) {
            $mat.append(
                $("<option></option>")
                    .attr("value", value.item_id)
                    .text(ArticleShadePicker.itemLabel(value))
            );
        });
        // Restore mat value before bind so picker can re-emit via priorItem
        if (keepId) {
            $mat.val(String(keepId));
        }
        if (keepArticleId) {
            $('#init_article_id').val(String(keepArticleId));
        }
        purchaseArticleShadePicker = ArticleShadePicker.bind({
            articleSelect: '#init_article_id',
            shadeSelect: '#init_shade_id',
            itemSelect: '#init_mat_id',
            itemList: itemListJson || [],
            parentArticles: parentArticlesJson || [],
            dropdownParent: $('#rollManageModal'),
            hideItemSelect: true,
            onItemSelected: function () {
                // #init_mat_id change handler fills unit/hsn/image
            }
        });
        if (keepId && purchaseArticleShadePicker) {
            purchaseArticleShadePicker.setByItemId(keepId);
        } else if (keepArticleId && purchaseArticleShadePicker) {
            // 0-shade articles: emit primary; with shades: require shade pick
            purchaseArticleShadePicker.setByItemId(keepArticleId);
        }
    }

    function loadUnitListToSelect() {
        var $select = $('#init_unit');
        $select.html('');
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function loadHSNListToSelect() {
        var $select = $('#init_hsn');
        $select.html('');
        $.each(hsnListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.thl_hsn_id).text(value.thl_hsn));
        });
    }
    // Gst Append Functionality 

    function loadGstOptionToSelect() {
        var $select = $('#inw_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }

    // Based on Material Selection or based on unit selection change the step of qty

    $(document).on('change', '#init_mat_id', function() {
        var itemIdSelected = $('#init_mat_id').val();
        const findItemData = (itemListJson || []).find(da => da.item_id == itemIdSelected);
        let imgSpace = $('#imageDiv');
        if (itemIdSelected && findItemData) {
            $('#init_unit').val(findItemData.item_unit).change();
            $('#init_hsn').val(findItemData.item_hsn).change();
            if (findItemData.images) {
                let imageArray = findItemData.images.split(',');
                imgSpace.html(`<img class="fullscreen-preview" src="app-assets/uploads/itemImgs/${imageArray[0]}" alt="Item Image" style="width: 100%;margin:2px;">`);
            } else {
                imgSpace.html('<span>No Image</span>');
            }
        } else {
            imgSpace.html('<span>NA</span>');
        }
        calNetWeight();
    })
    $(document).on('change', '#init_unit', function() {
        manageStepsOfQtyFiledAll();
    })
    let qtySteps = 0.01;

    function manageStepsOfQtyFiledAll() {
        var unitIdSelected = $('#init_unit').val();
        // check unit details
        const findUnitData = unitListJson.find(da => da.munId == unitIdSelected);
        if (findUnitData) {
            qtySteps = findUnitData.uni_step;
            $('#init_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
            $('.roll_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
        }
    }
    // Manage Rolls
    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data

    // Listen for changes in the #init_no_pcs field
    $(document).on('blur change', '#init_no_pcs', function() {
        let noOfRolls = $('#init_no_pcs').val();
        pcCount = 1;
        if (!rollNoToInc) {
            rollNoToInc = parseInt(rollIncNo);
        }
        let rollNoToIncRef = parseInt(rollNoToInc);
        // Save current data from the fields
        saveCurrentRollData();

        // Clear the container before updating
        $('#rollContainer').empty();
        $('#rollContainer').append(` <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2" style="display: flex;align-items: center;">Sr No) Temporary Pcs No</div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2 text-center">Qty</div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2 text-center">Supplier Roll No</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center"> Bale No</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Batch No</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Net Wt</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Gross Wt</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Fold length</div>
        <div class="px-0 col-2 col-lg-1 col-sm-1 col-md-2 text-center">Remark</div>`)
        // Append the new fields based on the current input value
        for (let i = 1; i <= noOfRolls; i++) {
            let pcNo = rollData[i] ? rollData[i].pcNo : rollSuffix + rollNoToIncRef; // Retrieve saved or empty value
            let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
            let pcSupRollNo = rollData[i] ? rollData[i].pcSupRollNo : ''; // Retrieve saved or empty value
            let roll_remark = rollData[i] ? rollData[i].roll_remark : ''; // Retrieve saved or empty value
            let roll_fold_len = rollData[i] ? rollData[i].roll_fold_len : ''; // Retrieve saved or empty value
            let roll_id = rollData[i] ? rollData[i].roll_id : ''; // Retrieve saved or empty value
            // Append the new roll field row
            $('#rollContainer').append(addRollNoField(pcCount, pcNo, pcQty, pcSupRollNo, roll_remark, roll_id, roll_fold_len));
            pcCount++;
            rollNoToIncRef++;
        }
        $('#rollContainer').append(`
        <div class="px-0 col-2 col-lg-12 col-sm-2 col-md-2 text-center">
        <button type="button" class="btn btn-sm btn-danger btn-sm removePcs float-end mx-1"><i class="bx bx-x"></i></button>   
        <button type="button" id="addPcs" class="btn btn-sm btn-primary btn-sm float-end"><i class="bx bx-plus"></i></button>
        </div>`)

        sumPcsQtyTOItem();

    });

    $(document).on('click', "#addPcs", function() {
        let pcs = $('#init_no_pcs').val();
        $('#init_no_pcs').val(1 + parseInt(pcs)).change()

    })
    $(document).on('click', ".removePcs", function() {
        let pcs = $('#init_no_pcs').val();
        $('#init_no_pcs').val(parseInt(pcs) - 1).change()
    })

    // Function to save current roll data
    function saveCurrentRollData() {
        rollData = {}; // Clear previous data

        $('[name="roll_no[]"]').each(function(index) {
            let pcNo = $(this).val();
            let pcQty = $(`#roll_qty${index + 1}`).val();
            let pcSupRollNo = $(`#iirm_sup_roll_no${index + 1}`).val();
            let roll_remark = $(`#roll_remark${index + 1}`).val();
            let roll_id = $(`#roll_id${index + 1}`).val();
            let sup_bale_no = $(`#iirm_sup_bale_no${index + 1}`).val();
            let roll_batch = $(`#roll_batch${index + 1}`).val();
            let roll_gross_wt = $(`#roll_gross_wt${index + 1}`).val();
            let roll_fold_len = $(`#roll_fold_len${index + 1}`).val();
            let roll_net_wt = $(`#roll_net_wt${index + 1}`).val();

            // Store the data in rollData object with current index as the key
            rollData[index + 1] = {
                pcNo,
                pcQty,
                pcSupRollNo,
                roll_remark,
                roll_id,
                sup_bale_no,
                roll_batch,
                roll_gross_wt,
                roll_fold_len,
                roll_net_wt,
            };
        });
    }
    $(document).on('keyup', '#init_bale_no', function() {
        let baleNo = $(this).val();
        $('input[name="iirm_sup_bale_no[]"]').each(function() {
            $(this).val(baleNo);
        });
    });
    $(document).on('keyup', '#init_fold_len', function() {
        let baleNo = $(this).val();
        $('input[name="roll_fold_len[]"]').each(function() {
            $(this).val(baleNo);
        });
    });
    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', pcQty = '', pcSupRollNo = '', roll_remark = '', roll_id = '', roll_fold_len = '') {
        let rollRow = `
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2" style="display: flex;align-items: center;">
           ${pcCount}) <input type="text" class="form-control" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2">
            <input type="number" step="0.001" class="form-control roll_qty" data-id="${pcCount}" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" placeholder="Qty" required>
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2">
            <input type="text" class="form-control" value="${pcSupRollNo}" name="iirm_sup_roll_no[]" id="iirm_sup_roll_no${pcCount}" placeholder="Supplier Roll No">
        </div>
         <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-">
            <input type="text" class="form-control" value="${pcSupRollNo}" name="iirm_sup_bale_no[]" id="iirm_sup_bale_no${pcCount}" placeholder="Supplier Bale No">
        </div>
       <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1">
            <input type="text" class="form-control" value="${pcSupRollNo}" name="roll_batch[]" id="roll_batch${pcCount}" placeholder="Batch No">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-">
           <input type="text" class="form-control roll_net_wt" step="0.001" min="0.001" data-id="${pcCount}" value="${pcSupRollNo}" name="roll_net_wt[]" id="roll_net_wt${pcCount}" placeholder="Net Weight">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1">
            <input type="text" class="form-control roll_gross_wt" step="0.001" min="0.001" value="${pcSupRollNo}" name="roll_gross_wt[]" id="roll_gross_wt${pcCount}" placeholder="Gross Weight">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1">
            <input type="text" class="form-control roll_fold_len" value="${roll_fold_len}" name="roll_fold_len[]" id="roll_fold_len${pcCount}" placeholder="Fold Length">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-2">
            <input type="text" class="form-control" value="${roll_remark}" name="roll_remark[]" id="roll_remark${pcCount}" placeholder="Remark">
            <span id="hiddenItemIdDiv${pcCount}">
    `;
        rollRow += ` <input type="hidden" name="roll_id[]" value="${roll_id}" id="roll_id${pcCount}">`;
        return rollRow += `</span></div>`;
        manageStepsOfQtyFiledAll();
    }
    $(document).on('keyup', '.roll_qty', function() {
        sumPcsQtyTOItem();
        calNetWeight();
    });

    function sumPcsQtyTOItem() {
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_qty').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });
        const decimalPlaces = qtySteps % 1 === 0 ? 0 : qtySteps.toString().split('.')[1].length;

        console.log(qtySteps);
        console.log(decimalPlaces);
        // Update the value of the #init_qty field with the total quantity, formatted to the correct decimal places
        $('#init_qty').val(totalQty.toFixed(decimalPlaces));
    }
    $(document).on('keyup', '.roll_gross_wt', function() {
        sumRollGrossWtItem();
    });

    function sumRollGrossWtItem() {
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_gross_wt').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });
        const decimalPlaces = qtySteps % 1 === 0 ? 1 : qtySteps.toString().split('.')[1].length;

        console.log(decimalPlaces);
        // Update the value of the #init_qty field with the total quantity, formatted to the correct decimal places
        $('#init_gross_wt').val(totalQty.toFixed(decimalPlaces));
    }
    $(document).on('keyup change', '.roll_net_wt', function() {
        sumRollNetWtItem();
    });

    function calNetWeight() {
        let rate = 0;
        let grossWt = 0;
        let netWt = 0;
        $('.roll_qty').each(function() {
            let qty = 0;
            if ($(this).val()) {
                qty = parseFloat($(this).val());
                let dataId = $(this).closest('div').find('.roll_qty').data('id');
                let selectedItemId = $(`#init_mat_id`).val();
                console.log(`Selected Item ID for Roll ${dataId}: ${selectedItemId}`);
                if (selectedItemId) {
                    let selectedItem = itemListJson.find(item => item.item_id == selectedItemId);
                    let itemWeight = selectedItem.item_weight || 0;
                    let itemWidth = selectedItem.item_width || 0;
                    if (itemWidth) {
                        // Remove any non-numeric characters except '.' or ','
                        itemWidth = itemWidth.replace(/[^0-9.]/g, '');
                        // Convert width to inches if it exists
                        let widthInInches = parseFloat(itemWidth);

                        if (!isNaN(widthInInches)) {
                            // Convert width from inches to meters (1 inch = 0.0254 meters)
                            let widthInMeters = widthInInches * 0.0254;

                            // Calculate area by multiplying width in meters with quantity
                            let area = parseFloat(widthInMeters) * parseFloat(qty);
                            let newtWt = (parseFloat(area) * parseFloat(itemWeight)) / 1000;
                            $(`#roll_net_wt${dataId}`).val(newtWt.toFixed(3));
                            console.log(`#roll_net_wt${dataId}`, newtWt.toFixed(3));
                            console.log(`Width in Inches: ${widthInInches}, Width in Meters: ${widthInMeters}, Area: ${area}`);
                        }
                    }
                }
            }
        });
    }

    function sumRollNetWtItem() {
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_net_wt').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });
        const decimalPlaces = qtySteps % 1 === 0 ? 1 : qtySteps.toString().split('.')[1].length;

        console.log(decimalPlaces);
        // Update the value of the #init_qty field with the total quantity, formatted to the correct decimal places
        $('#init_net_wt').val(totalQty.toFixed(decimalPlaces));
    }
    $("form#addNewRolls").submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        if (purchaseArticleShadePicker && typeof purchaseArticleShadePicker.needsShadeSelection === 'function'
            && purchaseArticleShadePicker.needsShadeSelection()) {
            showNotification('Select a shade under the primary article before saving stock.', 'danger');
            return;
        }
        if (!$('#init_mat_id').val()) {
            showNotification('Select Article and Shade (or a standalone Article).', 'danger');
            return;
        }
        // Client guard: if article has shades, mat id must not be the primary itself
        var articleId = $('#init_article_id').val();
        var matId = $('#init_mat_id').val();
        if (articleId && matId && String(articleId) === String(matId)
            && typeof ArticleShadePicker !== 'undefined'
            && ArticleShadePicker.childrenOf(itemListJson || [], articleId).length) {
            showNotification('Select a shade under the primary article before saving stock.', 'danger');
            return;
        }
        var formData = new FormData(this);
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_qty').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });

        // Get the value of 
        let itmQty = $('#init_qty').val();
        if (itmQty == totalQty) {
            submitRollData(formData);
        } else {
            if (confirm('Total Quantity of Rolls and Summed Quantity of Rolls does nto match do you want to continue ? ')) {
                submitRollData(formData);
            }
        }

    })


    function submitRollData(formData) {
        let subType = $('.itemSubmitBtn').attr('data-submit');

        $('.itemSubmitBtn').html(spinner).prop('disabled', true);

        var loggedUserId = $('#user_id').val();
        var opt = $('.itemSubmitBtn').attr('data-id');
        var isNewEntry = subType == 'save';
        var btnText = isNewEntry ? 'Save' : 'Update';
        var url;
        var formData;
        console.log(inwardId)
        if (inwardId) {
            // Inward ID exists
            if (subType == 'save') {
                // Add New Roll to Inward Invoice
                url = '/addNewItemToInwardInvoiceAjax';
                formData = $('#addNewRolls').serialize() + '&inwardId=' + inwardId;
            } else {
                var itemId = $('.itemSubmitBtn').attr('data-itemId');
                // Edit Roll Details
                url = '/editItemToInwardInvoiceAjax';
                formData = $('#addNewRolls').serialize() + '&inwardId=' + inwardId + '&itemId=' + itemId;
            }
        } else {
            // Inward ID does not exist
            var inw_round_status = $('#inw_round_status').is(':checked') ? 1 : 0;
            url = '/createInwardAndAddNewItemAjax'; // Adjust the URL as needed
            formData = $('#invoiceForm').serialize() + '&' + $('#addNewRolls').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&inw_round_status=' + inw_round_status;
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
                    $('#rollManageModal').modal('hide');
                    invoiceJsonData = data.invoiceData;
                    itemJsonData = data.itemData;
                    rollJsonData = data.rollData;
                    inwardId = data.inwardId;
                    rollNoRef = data.rollNo;
                    rollIncNo = data.rollIncNo;
                    rollSuffix = data.rollPrefix;
                    appendItemDataToDashboard();
                    refreshManageRollForm()
                } else {
                    $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.itemSubmitBtn').html(btnText).prop('disabled', false);
            }
        });
    };
    // Load Dashboard data with button to add new item 
    function appendItemDataToDashboard() {
        console.log(itemJsonData);
        if (itemJsonData) {
            itemTotal = 0;
            var cnt = 1;
            var outPutItems = '';
            $.each(itemJsonData, function(ind, val) {
                outPutItems += `<div class="col-lg-12 row" style="padding-right: 0px;"> <div class="col-lg-12 item-div">
                                    ${cnt}) <b>Material :${(typeof itemCodeDisplay === 'function' ? itemCodeDisplay(val) : addLeadingZero(val.item_id))} - ${val.item_name}${val.item_color ? ' (' + val.item_color + ')' : ''}</b> - ${val.item_yarn} (${val.item_short_code}) | Count: ${val.item_count} | Construction: ${val.item_construction} |  <i> ${stockArray[val.init_stock_type]}</i> ${packArray[val.init_roll_lump]} | <b> Supplier Dsg No:</b> ${val.init_sup_dsg} | <b>Bale No: </b>${val.init_bale_no}
                                    <br>
                                    <b>No Of Pcs: </b>${val.init_no_pcs} | <b>Qty: </b>${val.init_qty} ${val.uni_code} | <b>Rate: </b>${val.init_rate} | <b>Amount: </b> ₹ ${ parseFloat(val.init_qty) * parseFloat( val.init_rate)} /-
                                    <br>
                                    <b>Fold Length:</b> ${val.init_fold_len}  
                                    <br>
                                    <b>Remark:</b> ${val.init_remark}  
                                    <i class="bx bx-trash deleteFabric float-end px-2" data-itemId="${val.init_item_id}"></i> 
                                    <i class="bx bx-edit editFabric float-end px-2" data-itemId="${val.init_item_id}"></i>
                                   </div>
                                   <div class="col-lg-12  item-border" id="roll-view-${val.init_item_id}"></div>
                                   </div>`;
                cnt++;
                let itemAmount = parseFloat(val.init_qty) * parseFloat(val.init_rate);
                itemTotal = parseFloat(itemTotal) + parseFloat(itemAmount);
            })
            cnt--;
            outPutItems += `<div class="col-lg-12 job-border"> 
                                    <button type="button" class="btn btn-primary btn-sm newFabricModal"><i class="fadeIn animated bx bx-add-to-queue"></i> Add Fabric </button>
                                    <button type="button" class="btn btn-primary btn-sm newInward" ><i class="fadeIn animated bx bx-message-square-x"></i> New/ Cancel</button>
                                    <button type="button" class="btn btn-secondary btn-sm submitApproval" ><i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification </button>
                                    <button type="button" class="btn btn-primary btn-sm updateInwardInvoiceData" ><i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data </button>
                                </div>`;
            $('#items').html(outPutItems);
            $('#itemCount').val(cnt);
            $('#inw_item_total').val(itemTotal);
        } else {
            if (inwardId) {
                $('#inward-job-space').html('<button type="button" class="btn btn-primary btn-sm newFabricModal" style="float: right;"><i class="fadeIn animated bx bx-add-to-queue"></i> Add Fabric </button>')
                $('#itemCount').val('0');
                $('#inw_item_total').val(0);
            } else {
                $('#inward-job-space').html('<button type="button" class="btn btn-primary btn-sm newPurchaseAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Purchase Entry </button>')
                $('#itemCount').val('0');
                $('#inw_item_total').val(0);
            }
        }
        calculateInvoiceData();
    }
    $(document).on('click', '.newFabricModal ', function() {
        refreshManageRollForm();
        loadMaterialListToSelect();
        loadUnitListToSelect();
        loadHSNListToSelect();
        $('#btnPositionPurchase').html(saveBtnPurchase);
        $('#rollManageModal').modal('show');
    })
    // Dashboard in item with Edit Btn , Delete Btn 
    // Load Fabric Details to Edit
    $(document).on('click', '.editFabric', function() {
        let itemId = $(this).attr('data-itemId');
        loadMaterialListToSelect();
        loadUnitListToSelect();
        loadHSNListToSelect();
        // get item detail,
        const foundItemData = itemJsonData.find(da => da.init_item_id == itemId);
        $.each(foundItemData, function(key, value) {
            if (key === 'init_mat_id') {
                return; // set via ArticleShadePicker after loop
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
        });
        if (foundItemData && foundItemData.init_mat_id && purchaseArticleShadePicker) {
            purchaseArticleShadePicker.setByItemId(foundItemData.init_mat_id);
        } else if (foundItemData && foundItemData.init_mat_id) {
            $('#init_mat_id').val(foundItemData.init_mat_id).change();
        }
        // getRollDetails
        manipulateRollNoToView();
        let updateBtnPurchase = `<button type="submit" class="btn btn-sm btn-warning itemSubmitBtn" data-submit="update" data-itemId="${itemId}">Update</button>`;
        //appendData.
        let tempCtnRoll = 1;
        $.each(modifiedRollJsonData, function(ind, val) {
            if (val.iirm_item_id == itemId) {
                $('#roll_no' + tempCtnRoll).val(val.roll_no);
                $('#roll_qty' + tempCtnRoll).val(val.roll_qty);
                $('#iirm_sup_roll_no' + tempCtnRoll).val(val.iirm_sup_roll_no);
                $('#roll_remark' + tempCtnRoll).val(val.roll_remark);
                $('#roll_id' + tempCtnRoll).val(val.roll_id);
                $('#iirm_sup_bale_no' + tempCtnRoll).val(val.iirm_sup_bale_no);
                $('#roll_batch' + tempCtnRoll).val(val.roll_batch);
                $('#roll_gross_wt' + tempCtnRoll).val(val.roll_gross_wt);
                $('#roll_net_wt' + tempCtnRoll).val(val.roll_net_wt);
                tempCtnRoll++;
            }
        })
        rollNoToInc = parseInt(rollNoToInc) - parseInt(tempCtnRoll) + 1;
        $('#btnPositionPurchase').html(updateBtnPurchase);
        $('#rollManageModal').modal('show');
    })

    function manipulateRollNoToView() {
        if (invoiceJsonData && invoiceJsonData.inw_status == 0) {
            rollNoToInc = rollIncNo;
            // by foreach on rollJsonData update the roll_no, like roll_no = rollSuffix+rollIncNo and do increment on rollIncNo++, thus each roll number will be unique
            modifiedRollJsonData = $.map(rollJsonData, function(item) {
                // Clone the original item to avoid modifying it
                let newItem = $.extend({}, item);
                // Update roll_no in the cloned object
                newItem.roll_no = rollSuffix + rollNoToInc;
                rollNoToInc++;
                return newItem;
            });
        } else {
            modifiedRollJsonData = rollJsonData;
        }
    }
    //Delete Fabric Entry 
    $(document).on('click', '.deleteFabric', function() {
        let itemIdToDelete = $(this).attr('data-itemId');
        if (confirm('Are you sure ? Do you want to delete the Fabric Details with Roll No?')) {
            // delete the item data
            $.ajax({
                url: 'deleteFabricItemDataAjax', // Use determined URL
                type: 'POST', // Set method to POST
                data: {
                    inwId: inwardId,
                    itemIdToDelete: itemIdToDelete,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                success: function(data) {
                    invoiceJsonData = data.invoiceData;
                    itemJsonData = data.itemData;
                    rollJsonData = data.rollData;
                    inwardId = data.inwardId;
                    rollNoRef = data.rollNo;
                    rollIncNo = data.rollIncNo;
                    rollSuffix = data.rollPrefix;
                    openPOListOfClient = data.openPoList;
                    appendItemDataToDashboard();
                },
                error: function(xhr, status, error) {
                    showNotification(
                        "Something is wrong, Error Code: " + xhr.status + " ",
                        "error"
                    );
                }
            });
        }
    })
    // Update invoice level data of purchase entry 
    $(document).on('click', '.updateInwardInvoiceData', function() {
        calculateInvoiceData();
        $('.updateInwardInvoiceData').html(spinner).prop('disabled', true);
        url = '/updateInwardInvoiceDataAjax'; // Adjust the URL as needed
        var inw_round_status = $('#inw_round_status').is(':checked') ? 1 : 0;
        formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&inwardId=' + inwardId + '&inw_round_status=' + inw_round_status;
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
                $('.updateInwardInvoiceData').html('<i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data').prop('disabled', false);

            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.updateInwardInvoiceData').html('<i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data').prop('disabled', false);
            }
        });
    })
    // Submit for Verification
    $(document).on('click', '.submitApproval', function() {
        calculateInvoiceData();
        $('.submitApproval').html(spinner).prop('disabled', true);
        url = '/submitApprovalInwardInvoiceDataAjax'; // Adjust the URL as needed
        var inw_round_status = $('#inw_round_status').is(':checked') ? 1 : 0;
        formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&inwardId=' + inwardId + '&inw_round_status=' + inw_round_status;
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
                    var printInwId = data.inwardId || inwardId;
                    var matIds = data.matIds || [];
                    if ((!matIds || !matIds.length) && typeof itemJsonData !== 'undefined' && itemJsonData) {
                        matIds = [];
                        $.each(itemJsonData, function (_i, row) {
                            var mid = parseInt(row.init_mat_id || row.item_id || 0, 10);
                            if (mid && matIds.indexOf(mid) === -1) {
                                matIds.push(mid);
                            }
                        });
                    }
                    if (typeof PurchaseConfirmPrint !== 'undefined') {
                        PurchaseConfirmPrint.open({
                            inwardId: printInwId,
                            inwStatus: data.inw_status,
                            autoApproved: !!data.autoApproved,
                            matIds: matIds,
                            message: data.msg || 'Purchase submitted successfully.',
                            onDone: function () {
                                refreshPurchaseForm();
                                $('.submitApproval').html('<i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification').prop('disabled', false);
                            }
                        });
                    } else {
                        refreshPurchaseForm();
                    }
                } else {
                    $('.submitApproval').html('<i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification').prop('disabled', false);
                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.submitApproval').html('<i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification').prop('disabled', false);
            }
        });
    })



































    // ******************************************************* add items / remove items *********************************************************************************





    // ------------------------------------------------
    $(document).on("input change", 'input[name="poit_rate[]"],input[name="poit_qty[]"]', function() {
        let id = $(this).data("id");
        let qty = $("#poit_qty" + id).val();
        let rate = $("#poit_rate" + id).val();
        let itemAmt = rate * qty;
        $("#itemAmt" + id).val(itemAmt);
        calculateInvoiceData();
    });

    function calculateInvoiceData() {
        agentAmount()
        agentAmount()
        // Get all .itemAmt values and sum them as #inw_item_total
        let itemAmtTotal = parseFloat(itemTotal) || 0;
        $('#inw_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #inw_discount_amt
        const discountAmt = parseFloat($('#inw_discount_amt').val()) || 0;
        const inw_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        $('#inw_net_total').val(inw_net_total.toFixed(2));
        const freightAmt = parseFloat($('#inw_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#inw_additional').val()) || 0;
        const netTotal = freightAmt + additionalAmt + inw_net_total;

        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#inw_gst_per').val()) || 0;
        const gstAmt = (netTotal * gstPercentage * 0.01);
        $('#inw_gst_amt').val(gstAmt.toFixed(2));

        // Get the freight #inw_frieght and additional amount #inw_additional

        // Calculate the net amount
        const netAmt = netTotal + gstAmt;
        $('#inw_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#inw_round_status)
        const isRoundChecked = $('#inw_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #inw_round_amt and the final total #inw_total
        $('#inw_round_amt').val(roundAmt.toFixed(2));
        $('#inw_total').val(finalTotal.toFixed(2));
        console.log(finalTotal);
    }

    $(document).on('change blur keyup keydown', '.poit_item,#inw_item_total,#inw_gst_per,#inw_frieght,#inw_additional,#inw_round_status,#inw_total', function() {
        calculateInvoiceData();
    })
    $(document).on('blur keyup', '#inw_discount_amt', function() {
        let itemAmtTotal = parseFloat($('#inw_item_total').val()) || 0;
        let discountAmtCal = parseFloat($('#inw_discount_amt').val()) || 0;

        // Calculate discount percentage based on item amount total and discount amount
        let disc_per = (discountAmtCal / itemAmtTotal) * 100;
        $('#inw_discount_per').val(disc_per.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    $(document).on('blur keyup', '#inw_discount_per', function() {
        let itemAmtTotal = parseFloat($('#inw_item_total').val()) || 0;
        let discountPercentage = parseFloat($('#inw_discount_per').val()) || 0;

        // Calculate the discount amount based on item total and discount percentage
        let discountAmtCal = (discountPercentage / 100) * itemAmtTotal;
        $('#inw_discount_amt').val(discountAmtCal.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });

    function agentPer() {
        let agentPer = parseFloat($('#inw_agent_per').val()) || 0;
        let itemTotal = parseFloat($('#inw_item_total').val()) || 0;
        let agentAmt = (agentPer / 100) * itemTotal;
        $('#inw_agent_amt').val(agentAmt.toFixed(2));
    }
    $(document).on('blur keyup change', '#inw_agent_per,#inw_item_total', function() {
        agentPer()
    });

    function agentAmount() {
        let agentAmt = parseFloat($('#inw_agent_amt').val()) || 0;
        let itemTotal = parseFloat($('#inw_item_total').val()) || 0;
        let agentPer = (agentAmt / itemTotal) * 100;
        console.log(agentAmt, agentPer, itemTotal);
        $('#inw_agent_per').val(agentPer.toFixed(2));
    }
    $(document).on('blur keyup', '#inw_agent_amt,#inw_item_total', function() {
        agentAmount()
    });

    let saveBtnPo = ` <button type="submit"  data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">Save</button>
                    <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                    <button type="submit" data-sub-type="sendMail" class="btn btn-primary btn-sm sendMail submitForm">Save & Send Mail</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    `;

    // ------------------- Submite Po Invoice Form
    $(document).on('click', '.submitForm', function() {
        let subType = $(this).attr('data-sub-type'); // Get the type of action

        // Attach subType to form data-sub-type attribute to access it in submit function
        $("form#invoiceForm").attr("data-sub-type", subType);
    });

    $("form#invoiceForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var formData = $(this).serialize(); // Serialize form data as a query string

        // Get the value of the rounding checkbox (1 if checked, 0 if unchecked)
        var roundOffValue = $('#inw_round_status').is(':checked') ? 1 : 0;

        var inw_added_by = $('#user_id').val(); // Get CSRF token value
        var inw_shop_id_enter = $('#labId').val(); // Get CSRF token value

        // Append the roundOff value to the serialized data
        formData += '&inw_round_status=' + roundOffValue;
        formData += '&inw_added_by=' + inw_added_by;
        formData += '&inw_shop_id=' + inw_shop_id_enter;

        // Determine the URL based on data-sub attribute
        var url = $('.saveInvoice').attr("data-sub") === "save" ? "savePoDataAjax" : "updatePoDataAjax";
        var msg = $('.saveInvoice').attr("data-sub") === "save" ? "PO Added" : "PO Updated";
        $('.saveInvoice').attr("data-sub") === "save" ? "" : formData += '&inwId=' + $('.updateInvoice').attr('data-inwId');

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
                showNotification(msg, "success");
                // Assuming response contains an invoice ID (response.invoice_id)
                let invoiceId = response.invoice_id;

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

    // Function to handle printing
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
    // Function to handle mailing
    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        // Add your mail logic here
    }

    //  function to refresh form 
    function refreshPurchaseForm() {
        updateStatus = 0;
        getInvoiceNo();
        $("form#invoiceForm")[0].reset();
        itemTotal = 0;
        inwardId = '';
        $("#items").html('<div class="col-12"><button type="button" class="btn btn-primary btn-sm newPurchaseAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Purchase Entry </button></div>');
        $('#invoiceForm .select2').change();
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $('#inw_gst_per').val(foundData.tgl_gst_per).change();
        calculateInvoiceData();
    }
    $(document).on('click', '.newInward', function() {
        refreshPurchaseForm();
    });

    // ----------------------------- PO List to view
    let purchaseListJson;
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
            url: 'getListOfPurchaseEntryAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                purchaseListJson = response;
                loadListOfPurchaseEntry();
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
        loadListOfPurchaseEntry();
    })

    function loadListOfPurchaseEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        const result = searchText === '' ?
            purchaseListJson :
            purchaseListJson.filter(el => {
                const inwNo = el.inw_no;
                const clientName = el.clientName;
                const inwNoMatch = inwNo && typeof inwNo === 'string' ? inwNo.toLowerCase().includes(searchText.toLowerCase()) : false;
                const clientNameMatch = clientName && typeof clientName === 'string' ? clientName.toLowerCase().includes(searchText.toLowerCase()) : false;
                return inwNoMatch || clientNameMatch;
            });
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnPurchase = `<button type="button" data-inwId="${value.inw_id}" id="delete${value.inw_id}" class="btn btn-sm btn-danger deleteBtnPurchase" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnPurchase = `<button type="button" data-inwId="${value.inw_id}" id="edit${value.inw_id}" class="btn btn-sm btn-primary editBtnPurchase" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnPurchase = `<button type="button" data-inwId="${value.inw_id}" id="print${value.inw_id}" class="btn btn-sm btn-primary printBtnPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            let qrPrintBtn = `<button type="button" data-inwId="${value.inw_id}" id="qr${value.inw_id}" class="btn btn-sm btn-primary qrPrintBtn" data-id="1"><i class='bx bx-shape-square' ></i></button>`
            // var actBtnPo = value.inw_status == 0 ? editBtnPurchase + deleteBtnPurchase : value.inw_status == 1 ? editBtnPurchase + deleteBtnPurchase : printBtnPurchase;
            var actBtnPo =
                (accessType >= 4 && (value.inw_status == 0 || value.inw_status == 2) ? `${editBtnPurchase} ${deleteBtnPurchase} ` : accessType >= 4 && (value.inw_status == 2) ? `${printBtnPurchase} ` :
                    accessType >= 3 && (value.inw_status == 0 || value.inw_status == 2) ? `${editBtnPurchase} ${deleteBtnPurchase} ` :
                    accessType >= 3 && (value.inw_status == 1 || value.inw_status >= 3) ? `${printBtnPurchase} ${qrPrintBtn} ` :
                    accessType >= 1 && (value.inw_status == 1 || value.inw_status >= 3) ? `${printBtnPurchase}  ${qrPrintBtn}` : "-");



            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.inw_no}</td>
                                <td>${value.inw_date}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName : 'NULL'}</td>      
                                <td>${inwardStatusArray[value.inw_status]}</td>
                                <td> ₹ ${value.inw_total}  </td>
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
    $(document).on('click', '.deleteBtnPurchase', function() {
        let inwId = $(this).attr('data-inwId');
        if (confirm('Are you sure do you want to delete Purchase entry?')) {
            deletePurchase(inwId)
        }
    })

    function deletePurchase(inwId) {
        $('#delete' + inwId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $.ajax({
            url: 'deletePurchaseAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: inwId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + inwId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                purchaseListJson = response.purchaseList;
                if (response.status == 200) {
                    loadListOfPurchaseEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + inwId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('click', '.editBtnPurchase', function() {
        let inwId = $(this).attr('data-inwId');
        getPurchaseDataToEdit(inwId);
    })

    $(document).on('click', '.printBtnPurchase', function() {
        let inwId = $(this).attr('data-inwId');
        $('#print' + inwId).html(spinner).prop('disabled', true);
        printInvoice(inwId);
    })
    $(document).on('click', '.qrPrintBtn', function(e) {
        let inwId = $(this).attr('data-inwId');
        e.preventDefault();
        if (typeof PurchaseConfirmPrint !== 'undefined' && PurchaseConfirmPrint.openRollStickerPrint) {
            PurchaseConfirmPrint.openRollStickerPrint(inwId);
        } else {
            let form = $('<form>', {
                action: 'getRollStickerPrinted',
                method: 'post',
                target: '_blank'
            }).append($('<input>', {
                type: 'hidden',
                name: 'inwId',
                value: inwId
            })).append($('<input>', {
                type: 'hidden',
                name: 'csrfToken',
                value: csrfToken
            }));
            $('body').append(form);
            form.submit();
            form.remove();
        }
    })



    function getPurchaseDataToEdit(inwId) {
        $('#edit' + inwId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getPurchaseDetailToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: inwId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(data) {
                $('#edit' + inwId).html('<i class="bx bx-pencil"></i>');
                invoiceJsonData = data.invoiceData;
                itemJsonData = data.itemData;
                rollJsonData = data.rollData;
                inwardId = data.inwardId;
                rollNoRef = data.rollNo;
                rollIncNo = data.rollIncNo;
                rollSuffix = data.rollPrefix;
                openPOListOfClient = data.openPoList;
                loadPurchaseDataToEdit();
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + inwId).html(spinner).prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    let selectedPo;

    function loadPurchaseDataToEdit() {
        selectedPo = '';
        // load Item Data
        $.each(invoiceJsonData, function(key, value) {
            if (key == 'inw_round_status') {
                value == 1 ? $("#" + key).prop("checked", true) : $("#" + key).prop("checked", false); // update condition to check the check box if value is 1 or else uncheck 
            }
            if (key == 'inw_ref_po') {
                selectedPo = value;
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
        });


        appendItemDataToDashboard();
    }

    $(function () {
        if (typeof WorkflowForm !== 'undefined') {
            window.__wfPurchaseRequired = WorkflowForm.applyForm('purchase', '.page-content');
            // Fabric modal groups too
            WorkflowForm.applyForm('purchase', '#rollManageModal');
        }
    });
</script>