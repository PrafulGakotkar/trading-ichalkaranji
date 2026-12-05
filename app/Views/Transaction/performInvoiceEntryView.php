<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
<?php echo view('commComponents/addTransport'); ?>
<link rel="stylesheet" href="assets/css/form.scss" />
<link rel="stylesheet" type="text/css" href="assets/css/custom-admin.css">
<style>
    #rollManageModal .select2-container {
        width: 100% !important;
        max-width: 100%;
    }
    #rollManageModal .select2-container .select2-selection--single .select2-selection__rendered {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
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

    .border-roll {
        border: 1px solid #8080805e;
        border-radius: 7px;
    }

    .border-bottom {
        border-bottom: 1px solid #8080805e;
    }

    .table>:not(caption)>*>* {
        padding: 0rem 0rem;
    }
</style>
<div class="modal fade" id="poDetailsModal" tabindex="-1" aria-labelledby="poDetailsModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quotation Detail Data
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
        <input type="hidden" name="proId" id="proId" value="<?php echo isset($proId) ? $proId : ''; ?>">
        <form id="invoiceForm" class="needs-validation">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> List Proforma</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="profo_tnx_type">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="profo_tnx_type" name="profo_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="profo_no">
                            <label for="profo_no" class="form-label my-0">Proforma No *</label>
                            <input type="text" class="form-control" id="profo_no" name="profo_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="profo_date">
                            <label for="profo_date" class="form-label my-0">Proforma Date *</label>
                            <input type="date" class="form-control" id="profo_date" value="<?php echo date('Y-m-d'); ?>" name="profo_date" required="">
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="profo_ref_doc" class="form-label my-0">Ref Doc Details</label>
                            <input type="text" class="form-control" id="profo_ref_doc" name="profo_ref_doc" placeholder="Reference Doc No" required="">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="profo_ref_date" class="form-label my-0">Ref Doc Date</label>
                            <input type="date" class="form-control" id="profo_ref_date" name="profo_ref_date" required="">
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="profo_supplier">
                            <label for="profo_supplier" class="form-label my-0">Customer / Bill To *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="profo_supplier" name="profo_supplier">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <div class="input-group modified-select">

                                <label for="profo_delivery " class="form-label my-0">Customer / Deliver To *</label>
                                <select class="form-control select2" id="profo_delivery" name="profo_delivery">
                                    <option value="">Please Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6" data-wf-field="profo_agent">
                            <label for="profo_agent" class="form-label my-0">Agent </label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="profo_agent" name="profo_agent">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-agent"><i class="fadeIn animated bx bx-user-plus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="profo_agent_per" class="form-label my-0">Agent Percentage</label>
                            <input type="number" class="form-control" id="profo_agent_per" name="profo_agent_per" placeholder="%" step="0.01" min="0" max="100">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="profo_agent_amt" class="form-label my-0">Agent Amount</label>
                            <input type="number" class="form-control" id="profo_agent_amt" name="profo_agent_amt" placeholder="Agent Amount" step="0.01" min="0" readonly>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="profo_pay_term">
                            <label for="profo_pay_term" class="form-label my-0">Pay Term *</label>
                            <select class="form-control" id="profo_pay_term" name="profo_pay_term">
                                <option value="1">Cash</option>
                                <option value="2">Credit</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                            <label for="profo_term_days" class="form-label my-0">Term Days</label>
                            <input type="number" class="form-control" id="profo_term_days" placeholder="No Of Days" name="profo_term_days" step="1" min="0" required="" disabled>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="profo_ref_quot" class="form-label my-0">Against Quotation</label>
                            <select class="form-control" id="profo_ref_quot" name="profo_ref_quot">
                            </select>
                        </div>
                        <!-- 3rd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="profo_trans_on" class="form-label my-0">Transportation On *</label>
                            <select class="form-control" id="profo_trans_on" name="profo_trans_on">
                                <option value="1">On Party</option>
                                <option value="2">On Us</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="profo_trans_mode" class="form-label my-0">MODE OF TRANSPORT *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="profo_trans_mode" name="profo_trans_mode" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                    <option value="1">ROAD</option>
                                    <option value="2">TRAIN</option>
                                    <option value="3">SEA</option>
                                    <option value="4">AIR</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="profo_trans_by">
                            <label for="profo_trans_by" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="profo_trans_by" name="profo_trans_by" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-7 col-md-6 col-sm-6" data-wf-field="profo_remark">
                            <label for="profo_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="profo_remark" name="profo_remark" placeholder="Remark">
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row" id="items">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary btn-sm newProformaAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Proforma Entry </button>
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
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_item_total" id="profo_item_total" placeholder="Item Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Discount</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" max="99" name="profo_discount_per" id="profo_discount_per" placeholder="%">
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_discount_amt" id="profo_discount_amt" placeholder="Discount  Amt">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Item Net Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_net_total" id="profo_net_total" placeholder="Net Total Amt" readonly>
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Freight Charges</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_frieght" id="profo_frieght" placeholder="Freight Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Additional Charges</label>
                        </div>

                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_additional" id="profo_additional" placeholder="Additional Charge">
                        </div>
                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">

                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">GST</label>
                        </div>
                        <div class="col-lg-1 col-sm-1 col-md-1 col-1 p-1">
                            <select class="form-control" id="profo_gst_per" name="profo_gst_per">
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-3 col-md-3 col-3 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_gst_amt" id="profo_gst_amt" placeholder="GST  Amt" readonly>
                        </div>

                        <!-- New Row -->
                        <div class="col-lg-6 col-sm-6 col-md-6 col-6 p-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="profo_round_status" checked>
                                <label class="form-check-label" for="profo_round_status"><input class="form-control" type="number" min="0" step="0.01" name="profo_round_amt" id="profo_round_amt" placeholder="Round Off" readonly></label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-2 col-md-2 col-2 p-1">
                            <label for="item_total" class="form-label my-0">Total Amount</label>
                        </div>
                        <div class="col-lg-4 col-sm-4 col-md-4 col-4 p-1">
                            <input class="form-control" type="number" min="0" step="0.01" name="profo_total" id="profo_total" placeholder="Total Invoice Amount">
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
                <h5 class="modal-title">Fabric with Pieces
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="row col-lg-10 col-md-10 col-sm-12">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_article_id" class="form-label my-0">Article *</label>
                            <select class="form-control select2" id="proit_article_id" style="width: 100%;" required></select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_shade_id" class="form-label my-0">Shade / No</label>
                            <select class="form-control select2" id="proit_shade_id" style="width: 100%;"></select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6 d-none">
                            <label for="proit_mat_id" class="form-label my-0">Item /Material *</label>
                            <select class="form-control" name="proit_mat_id" id="proit_mat_id" required></select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_description" class="form-label my-0">Description</label>
                            <input type="text" class="form-control" id="proit_description" name="proit_description" placeholder="Description">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_no_pcs" class="form-label my-0">Pcs Count *</label>
                            <input type="number" class="form-control" id="proit_no_pcs" name="proit_no_pcs" placeholder="No Of Pcs" min="1" step="1" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_qty" class="form-label my-0">Qty *</label>
                            <input type="number" class="form-control" step="0.001" id="proit_qty" name="proit_qty" placeholder="Quantity" required="">
                        </div>
                        <div class="px-1 col-lg-1 col-sm-6 col-md-6">
                            <label for="proit_unit" class="form-label my-0">Unit *</label>
                            <select class="form-control proit_unit" name="proit_unit" id="proit_unit" required="">
                            </select>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="proit_rate" class="form-label my-0">Rate *</label>
                            <input type="number" class="form-control" step="0.01" id="proit_rate" name="proit_rate" placeholder="Rate" required="">
                        </div>
                        <div class="px-1 col-lg-12 col-md-6 col-sm-6">
                            <label for="proit_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="proit_remark" name="proit_remark" placeholder="Remark">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12" id="imgDiv">

                    </div>
                </div>
                <hr style="margin: 7px -16px;">
                <div class="row">
                    <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                        <div class="border-roll">
                            <div class="border-bottom">
                                <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px;">Rolls Added</h5>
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
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPositionProforma"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<!-- Roll Details Section -->
<div class="modal fade" id="cutRollModal" tabindex="-1" aria-labelledby="cutRollModalLabel" aria-modal="true" style="background-color: #0000006b;">
    <div class="modal-dialog modal-lg">
        <form id="cutRollForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cut Roll Details</h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="px-1 col-lg-12 col-md-12 col-sm-12">
                        <label for="roll_name" class="form-label my-0">Roll Details *</label>
                        <input type="hidden" name="roll_id_to_cut" id="roll_id_to_cut">
                        <div id="sampleRollDetailsToCut"></div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="px-1 col-lg-4 col-md-4 col-sm-4">
                        <label for="qty_to_cut" class="form-label my-0">No Of Roll to Cut *</label>
                        <input type="number" step="0.001" class="form-control" id="qty_to_cut" name="qty_to_cut" placeholder="No Of Roll Cut" max="4" required>
                    </div>
                    <div class="px-1 col-lg-4 col-md-4 col-sm-4">
                        <label for="common_qty" class="form-label my-0">Common Quantity</label>
                        <input type="number" step="0.001" class="form-control" id="common_qty" name="common_qty" placeholder="Common Quantity">
                    </div>
                    <div class="px-1 col-lg-4 col-md-4 col-sm-4">
                        <label for="balance_qty" class="form-label my-0">Balance Quantity </label>
                        <input type="number" step="0.001" class="form-control" id="balance_qty" name="balance_qty" placeholder="Balance Quantity" readonly>
                    </div>
                </div>
                <div id="rollRowsContainer">
                    <!-- Roll rows will be appended here -->
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>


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
    let rollSuffix, rollIncNo, rollNoToInc;
    let invoiceJsonData, itemJsonData, rollJsonData, modifiedRollJsonData;
    let proformaId;
    let itemTotal;
    var labId = $('#labId').val();
    let itemAddedToChallan = [];
    let itemInStock = [];

    // ----------------------
    getInvoiceNo();
    $(document).on('change', '#profo_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#profo_tnx_type').val();
        $.ajax({
            url: '/getProformaInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#profo_no').val(data.poNo);
                validateInput();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    //  Cash / Credit Change -------------------------------------------------
    $(document).on('change', '#profo_pay_term', function() {
        let term_val = $(this).val();
        term_val == 1 ? $('#profo_term_days').prop('disabled', true) : $('#profo_term_days').prop('disabled', false).val('');
    })
    // get user data list-----------------------------------------------------
    // const today = new Date().toISOString().split('T')[0];
    let itemListJson, parentArticlesJson = [], hsnListJson, unitListJson, gstListJson, poStatusArray, stockArray, packArray, inwardStatusArray;
    let proformaArticleShadePicker = null;
    loadMasterData();

    $(document).on('itemMaster:listUpdated', function (_e, payload) {
        payload = payload || {};
        itemListJson = payload.itemList || itemListJson;
        parentArticlesJson = payload.parentArticles || parentArticlesJson || [];
        var keepId = payload.itemId || $('#proit_mat_id').val();
        if (typeof loadMaterialListToSelect === 'function') {
            loadMaterialListToSelect();
        }
        if (keepId && proformaArticleShadePicker && typeof proformaArticleShadePicker.setByItemId === 'function') {
            proformaArticleShadePicker.setByItemId(keepId);
        }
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
                hsnListJson = data.hsnListArray;
                gstListJson = data.gstData;
                poStatusArray = data.poStatus;
                inwardStatusArray = data.proformaStatus;
                stockArray = data.stockArray;
                packArray = data.packArray;
                loadGstOptionToSelect();
                loadTheRespsonse();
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
        let customerId = $('#profo_supplier').val();
        // loadSelect('profo_supplier', customerJsonData, 'leg_id', 'leg_name', "Please Select Supplier")

        let custOption = 'Please select customers / Bill to';
        custOption += customerJsonData.map(customer => {
            return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
        }).join();

        $('#profo_supplier').append(custOption);
        $('#profo_delivery').append(custOption);

        $('#profo_supplier').select2({
            dropdownParent: $('.page-wrapper'),
        });
        $('#profo_delivery').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (customerId != '') {
            $('#profo_supplier').val(customerId).change();
        }
    }

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#profo_supplier').val();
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
        let agentId = $('#profo_agent').val();
        loadSelect('profo_agent', agentJsonData, 'leg_id', 'leg_name', 'Please Select Agent')
        $('#profo_agent').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (agentId != '') {
            $('#profo_agent').val(agentId).change();
        }
    }

    $(document).on('click', '#button-agent', function() {
        let agentId = $('#profo_agent').val();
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
        let tansId = $('#profo_trans_by').val();
        loadSelectTransport('profo_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#profo_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#profo_trans_by').val(tansId).change();
        }
    }

    $(document).on('click', '#button-transport', function() {
        let transId = $('#profo_trans_by').val();
        if (transId) {
            loadTransportDataUpdate(transId);
        } else {
            // Add
            resetForm("#transportModalForm", '#button-transport');
            addSubmitBtn("#transportModalSubmitBtn", saveBtn);
            $("#transportModal").modal("show");
        }
    })
    // ================================================== Proforma Entry Functionality 
    function refreshManageRollForm() {
        $("form#addNewRolls")[0].reset();
        $('#proit_mat_id').val('');
        $('#proit_article_id').val('').trigger('change');
        $('#proit_shade_id').val('').trigger('change');
        $('#imgDiv').html('');
        $('#rollContainer').html('');
        $('#rollContainerAdded').html('Please Select Item.');
        $('#rollContainerStocked').html('Please Select Item.');
        modifiedRollJsonData = '';
        proformaArticleShadePicker = null;
    }
    let saveBtnProforma = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
    $(document).on('click', '.newProformaAndRollEntry', function() {

        if (validateInput()) {
            refreshManageRollForm();
            loadMaterialListToSelect();
            loadUnitListToSelect();
            $('#btnPositionProforma').html(saveBtnProforma);
            $('#rollManageModal').modal('show');
        } else {
            showNotification("Please fill in all required fields.", 'danger');
        }
    })

    $(document).on('change', '.select2', function() {
        validateInput()
    })

    function validateInput() {
        const requiredFields = [
            '#profo_tnx_type',
            '#profo_no',
            '#profo_date',
            '#profo_supplier',
            '#profo_pay_term',
            '#profo_trans_by',
            '#inward_subject'
        ];

        let allValid = true;
        requiredFields.forEach(function(field) {
            const $field = $(field);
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
    //  Get List of Open Quotation for selected Client 
    let openQuotListOfClient = [];
    $(document).on('change', '#profo_supplier', function() {
        getListOfOpenQuotOfClient()
    })
    $(document).on('change', '#profo_agent', function() {
        appendOptionListOfQuot()
    })

    function getListOfOpenQuotOfClient() {
        let supplierId = $('#profo_supplier').val();
        if (supplierId != '') {
            $.ajax({
                url: '/getListOfOpenQuotOfClientAjax',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    supplierId: supplierId,
                },
                dataType: 'json',
                success: function(data) {
                    openQuotListOfClient = data;
                    appendOptionListOfQuot()
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(message, 'danger')
                }
            })
        } else {
            openQuotListOfClient = [];
        }
    }

    function appendOptionListOfQuot() {
        let supplierId = $('#profo_supplier').val();
        let agentId = $('#profo_agent').val();
        let filteredQuots = [];
        // Clear existing options in #profo_ref_quot
        $('#profo_ref_quot').empty();
        if (supplierId) {
            // Filter openQuotListOfClient based on supplierId and agentId if needed
            if (openQuotListOfClient.length > 0) {
                filteredQuots = openQuotListOfClient.filter(quot =>
                    quot.qoui_supplier == supplierId && (!agentId || quot.qoui_agent == agentId)
                );
            }

            // Check if filteredQuots is empty
            if (filteredQuots.length == 0) {
                // If no matching POs, add "No Quotation available" option
                $('#profo_ref_quot').append('<option value="">No Quotation available</option>');
            } else {
                // If there are matching POs, append them to #profo_ref_quot
                $('#profo_ref_quot').append('<option value="">Select Quotation</option>');
                filteredQuots.forEach(quot => {
                    $('#profo_ref_quot').append(`<option value="${quot.qoui_id}">${quot.qoui_quot_no}</option>`);
                });
            }

            // Trigger a change event in case you need to handle additional logic
            if (selectedPo > 0) {
                $('#profo_ref_quot').val(selectedPo).change();
            } else {
                $('#profo_ref_quot').change();
            }
        } else {
            $('#profo_ref_quot').append('<option value="">Please Select Supplier</option>');
        }
    }
    // ------------------------- Quotation Base Proforma Functionality ---------------------------------------
    let rollStockQuot, itemDataQuot, rollAddedQuot, invoiceDataQuot;
    $(document).on('change', '#profo_ref_quot', function() {
        const quotId = $(this).val();
        if (updateStatus == 1) {
            return;
        }
        if (proformaId) {
            return;
        }
        if (!quotId) {
            return;
        }
        // Perform AJAX request to fetch Quotation details
        $.ajax({
            url: '/getQuotDetailsForProformaAjax', // Adjust URL to your backend endpoint
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                quotId: quotId
            },
            success: function(response) {
                const invoiceData = response.invoiceData;
                const invoiceTrailData = response.invoiceData;
                invoiceDataQuot = invoiceData;
                itemDataQuot = response.itemData;
                rollStockQuot = response.stockPcs;
                rollAddedQuot = '';
                // Build modal content
                let modalContent = `
                    <div class="quot-modal">
                       <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr><th>Quotation Number</th><td>${invoiceData.qoui_quot_no}</td></tr>
                                    <tr><th>Supplier</th><td>${getSupplierName(invoiceData.qoui_supplier)}</td></tr>
                                    <tr><th>Agent</th><td>${getAgentName(invoiceData.qoui_agent)}</td></tr>
                                    <tr><th>Payment Terms</th><td>${invoiceData.qoui_pay_term} (${invoiceData.qoui_term_days} days)</td></tr>
                                    <tr><th>Delivery Date</th><td>${invoiceData.qoui_del_date}</td></tr>
                                    <tr><th>Remark</th><td>${invoiceData.qoui_remark || "N/A"}</td></tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr><th>-</th><td>Quotation</td><td>Invoice</td></tr>
                                    <tr><th>Items Total</th><td>${invoiceTrailData.qoui_item_total}</td><td id="profQuotItemTotal"></td></tr>
                                    <tr><th>Discount</th><td>${invoiceTrailData.qoui_discount_per}% (${invoiceTrailData.qoui_discount_amt})</td><td id="profQuotDiscount"></td></tr>
                                    <tr><th>Net Total</th><td>${invoiceTrailData.qoui_net_total}</td><td id="profQuotNetTotal"></td></tr>
                                    <tr><th>GST</th><td>${invoiceTrailData.qoui_gst_per}% (${invoiceTrailData.qoui_gst_amt})</td><td id="profQuoGSTTotal"></td></tr>
                                    <tr><th>Total</th><td>${invoiceTrailData.qoui_total}</td><td id="profQuotTotal"></td></tr>
                                </table>
                            </div>
                        </div>`;
                let navTab = '';
                let navBody = '';
                // Example for populating items and unit data
                let cntTab = 1;
                itemDataQuot.forEach(item => {
                    const itemId = item.qouit_item;
                    const unitId = item.qouit_unit; // The unit for this particular item from Quotation data
                    const rate = item.qouit_rate; // The rate for this particular item from Quotation data
                    const unitFoundData = unitListJson.find(unit => unit.munId == unitId)
                    navTab += `
                            <li class="nav-item" role="presentation">
                                <a class="nav-link ${cntTab==1?'active':''}" data-bs-toggle="tab" href="#tab${cntTab}" data-itemId="${itemId}" data-position="${cntTab}" role="tab" aria-selected="true">
                                    <div class="d-flex align-items-center">
                                        <div class="tab-icon">${cntTab}) 
                                        </div>
                                        <div class="tab-title">${addLeadingZero(itemId)}  ${getItemName(itemId)} - ${item.qouit_qty} ${unitFoundData.uni_code} </div>
                                    </div>
                                </a>
                            </li>`;
                    navBody += `
                            <div class="tab-pane fade  ${cntTab==1?'show active':''}" id="tab${cntTab}" role="tabpanel">
                               <div class="row">
                                    <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                                        <div class="border-roll">
                                            <div class="border-bottom">
                                                <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px;">Rolls Added <b>Added Qty:</b> <span id="addQtyQ${itemId}"></span><b>Bal Qty:</b> <span id="balQtyQ${itemId}"></span> <b>Added Rolls:</b> <span id="rollCnt${itemId}"></span> <span></span></h5>
                                            </div>
                                            <div id="rollContainerAdded${cntTab}" class="rollAdded${itemId}">1</div>
                                        </div>

                                    </div>
                                    <div class="px-1 col-lg-6 col-md-6 col-sm-6 ">
                                        <div class="border-roll">
                                            <div class="border-bottom">
                                                <h5 class="px-1" style="font-size: 1rem;margin-bottom: 0px;">Rolls In Stock</h5>
                                            </div>
                                            <div id="rollContainerStocked${cntTab}"  class="rollStock${itemId}">1</div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>`;
                    cntTab++
                });
                modalContent += `<div class="card-body">
                                     <ul class="nav nav-tabs nav-primary" role="tablist">${navTab}</ul>
                                    <div class="tab-content py-3">${navBody}</div>
                                </div>`;
                modalContent += `
                            </tbody>
                        </table>
                    </div>
                 `;

                // Display the modal
                $('#poDetailsModal .px-4').html(modalContent);
                $('#poDetailsModal').modal('show');
                $('#btnPostionFromPo').html('');
                loadQuotBasedStock();


            },
            error: function() {
                showNotification("Error occurred while fetching Quotation details.", "error");
            }
        });
    });
    let totalInvoiceAmount = 0;
    let profQuotItemTotal = 0;
    let profQuotDiscount = 0;
    let profQuotNetTotal = 0;
    let profQuoGSTTotal = 0;
    let profQuotTotal = 0;

    function loadQuotBasedStock() {
        totalInvoiceAmount = 0;
        profQuotItemTotal = 0;
        profQuotDiscount = 0;
        profQuotNetTotal = 0;
        profQuoGSTTotal = 0;
        profQuotTotal = 0;
        itemDataQuot.forEach(item => {
            let addedHtml = '';
            let stockHtml = '';
            let itemAddedQtyVal = 0;
            let itemBalQtyVal = 0;
            let itemRateVal, itemAmtVal;
            let itemId = item.qouit_item;

            let itemReqQtyVal = item.qouit_qty;
            console.log(itemId);
            // Render items added to the challan
            let cntA = 1;
            if (rollAddedQuot && rollAddedQuot.length > 0) {
                rollAddedQuot.forEach(item => {
                    if (itemId == item.roll_mat_id) {
                        const fondUnitData = unitListJson.find(da => da.munId == item.roll_unit);

                        addedHtml += `<tr>
                                <td>
                                    <button class="btn btn-sm btn-danger removeRollFromItemQuot" data-rollid="${item.roll_id}">
                                        <i class="fadeIn animated bx bx-minus-circle"></i>
                                    </button>
                                </td>
                                <td>${cntA}) ${item.roll_no}</td>
                                <td>${item.roll_qty} ${fondUnitData?.uni_code || 'N/A'}</td>
                                <td>${item.roll_location}</td>
                            </tr>`;
                        cntA++;
                        itemAddedQtyVal = parseFloat(itemAddedQtyVal) + parseFloat(item.roll_qty);
                    }
                });
            } else {
                addedHtml = '<tr><td colspan="4">No items added.</td></tr>';
            }

            // Render items in stock
            let cnt = 1;
            let stk_date = '';

            if (rollStockQuot && rollStockQuot.length > 0) {
                let groupedItems = {};

                rollStockQuot.forEach(item => {
                    if (itemId == item.roll_mat_id) {
                        const key = `${item.roll_supplier}-${item.roll_stk_date}`;
                        if (!groupedItems[key]) {
                            groupedItems[key] = {
                                items: [],
                                totalQty: 0
                            };
                        }
                        groupedItems[key].items.push(item);
                        groupedItems[key].totalQty += parseFloat(item.roll_qty) || 0;
                    }
                });

                Object.keys(groupedItems).forEach(key => {
                    const group = groupedItems[key];
                    const firstItem = group.items[0];
                    const totalQty = group.totalQty;

                    stockHtml += `<tr class="text-center">
            <td style="background-color: lightgray;" colspan="4">
                ${firstItem.leg_name} - ${convertDateFormat(firstItem.roll_stk_date)}
                - <span style="text-transform:capitalize">${firstItem.roll_stock_type}</span>
                - ₹ ${firstItem.roll_rate}
                <strong>(Total Qty: ${totalQty})</strong>
            </td>
        </tr>`;

                    group.items.forEach(item => {
                        const fondUnitData = unitListJson.find(da => da.munId == item.roll_unit);
                        const sampleBadge = item.roll_sample == 1 ? `<span class="badge bg-primary text-dark sampleToCut" data-rollid="${item.roll_id}">S</span>` : '';

                        stockHtml += `<tr>
                <td>
                    <button class="btn btn-sm btn-warning addRollToItemQuot" data-rollid="${item.roll_id}">
                        <i class="fadeIn animated bx bx-plus-circle"></i>
                    </button> 
                </td>
                <td>${cnt}) ${item.roll_no} ${sampleBadge}</td>
                <td>${item.roll_qty} ${fondUnitData?.uni_code || 'N/A'}</td>
                <td>${item.roll_location}</td>
            </tr>`;
                        cnt++;
                    });
                });
            } else {
                stockHtml = '<tr><td colspan="4">No stock available.</td></tr>';
            }


            // Update the modal containers
            itemBalQtyVal = parseFloat(itemReqQtyVal) - parseFloat(itemAddedQtyVal);
            //  Item Calculations
            let profQuotItemTotalSingle = parseFloat(itemAddedQtyVal) * parseFloat(item.qouit_rate);
            profQuotItemTotal = parseFloat(profQuotItemTotal) + parseFloat(profQuotItemTotalSingle);


            if (itemBalQtyVal < 0) {
                showNotification('Alert!, Added Quantity Greater Than Quotation Quantity', 'warning');
            }
            $('#addQtyQ' + itemId).html(itemAddedQtyVal.toFixed(3));
            $('#balQtyQ' + itemId).html(itemBalQtyVal.toFixed(3));
            $('#rollCnt' + itemId).html((parseFloat(cntA) - 1));
            $('.rollAdded' + itemId).html(`<table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 7%;"></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_no" data-table="added">Roll No</a></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_qty" data-table="added">Qty</a></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_location" data-table="added">Location</a></th>
                    </tr>
                </thead>
                <tbody>${addedHtml}</tbody>
            </table>`);
            $('.rollStock' + itemId).html(`<table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 7%;"></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_no" data-table="stock">Roll No</a></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_qty" data-table="stock">Qty</a></th>
                        <th><a href="#" class="sortQuotBased" data-sort="roll_location" data-table="stock">Location</a></th>
                    </tr>
                </thead>
                <tbody>${stockHtml}</tbody>
            </table>`);
            if (rollAddedQuot.length > 0) {
                $('#btnPostionFromPo').html(`<button id="createProformaBtn" class="btn btn-primary btn-sm">Create Proforma</button>`);
            }
        })
        $('#profQuotItemTotal').html(profQuotItemTotal.toFixed(3));
        let invDiscount = parseFloat(invoiceDataQuot.qoui_discount_amt);
        // profQuotDiscount = 0;
        $('#profQuotDiscount').html(invDiscount.toFixed(3));

        profQuotNetTotal = parseFloat(profQuotItemTotal) - parseFloat(invDiscount);
        $('#profQuotNetTotal').html(profQuotNetTotal.toFixed(3));

        profQuoGSTTotal = parseFloat(profQuotNetTotal) * parseFloat(invoiceDataQuot.qoui_gst_per) * 0.01;
        $('#profQuoGSTTotal').html(profQuoGSTTotal.toFixed(3));

        profQuotTotal = parseFloat(profQuotNetTotal) + parseFloat(profQuoGSTTotal);
        $('#profQuotTotal').html(profQuotTotal.toFixed(3));
    }

    let currentSortOrder = 'desc'; // Get current order or default to 'asc'
    // Sorting functionality
    $(document).on('click', '.sortQuotBased', function(e) {
        e.preventDefault();
        let sortType = $(this).data('sort');
        let tableType = $(this).data('table');
        currentSortOrder = currentSortOrder == 'asc' ? 'desc' : 'asc'; // Toggle order
        sortArrayQuotBased(tableType, sortType, currentSortOrder);
        loadQuotBasedStock();
    });

    function sortArrayQuotBased(tableType, sortType, order) {
        let arrayToSort = tableType === 'added' ? rollAddedQuot : rollStockQuot;

        arrayToSort.sort(function(a, b) {
            let A = a[sortType];
            let B = b[sortType];
            // Check if the values are numbers
            if (!isNaN(A) && !isNaN(B)) {
                return order === 'asc' ? parseFloat(A) - parseFloat(B) : parseFloat(B) - parseFloat(A);
            }

            // If not numbers, sort as strings
            if (A.toUpperCase() < B.toUpperCase()) {
                return order === 'asc' ? -1 : 1;
            }
            if (A.toUpperCase() > B.toUpperCase()) {
                return order === 'asc' ? 1 : -1;
            }
            return 0;
        });
    }

    $(document).on('click', '.addRollToItemQuot', function() {
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Roll ID:", rollId);

        if (!Array.isArray(rollStockQuot) || !Array.isArray(rollAddedQuot)) {
            console.error("rollStockQuot or rollAddedQuot is not an array. Resetting...");
            rollStockQuot = rollStockQuot || [];
            rollAddedQuot = rollAddedQuot || [];
        }

        // Find the roll in stock
        const selectedRoll = rollStockQuot.find(item => item.roll_id == rollId);

        if (selectedRoll) {
            // Ensure the roll is not already added
            const alreadyAdded = rollAddedQuot.some(item => item.roll_id == rollId);

            if (!alreadyAdded) {
                // Move roll from stock to added
                rollAddedQuot.push(selectedRoll);
                rollStockQuot = rollStockQuot.filter(item => item.roll_id != rollId);
                loadQuotBasedStock(); // Re-render the modal
            } else {
                showNotification("This roll is already added.", "warning");
            }
        } else {
            showNotification("Roll not found in stock!", "error");
        }
    });


    // Remove functionality
    $(document).on('click', '.removeRollFromItemQuot', function() {
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Removing Roll ID:", rollId);

        if (!Array.isArray(rollStockQuot) || !Array.isArray(rollAddedQuot)) {
            console.error("rollStockQuot or rollAddedQuot is not an array. Resetting...");
            rollStockQuot = rollStockQuot || [];
            rollAddedQuot = rollAddedQuot || [];
        }

        // Find the roll in added items
        const selectedRoll = rollAddedQuot.find(item => item.roll_id == rollId);

        if (selectedRoll) {
            // Move roll from added back to stock
            rollStockQuot.push(selectedRoll);
            rollAddedQuot = rollAddedQuot.filter(item => item.roll_id != rollId);
            loadQuotBasedStock(); // Re-render the modal
        } else {
            showNotification("Roll not found in added items!", "error");
        }
    });















    // On click of the button, create the purchase entry via AJAX

    $(document).on('click', '#createProformaBtn', function() {
        if (confirm("Are you sure do you want to create perform Invoice & settle quotation ?")) {
            const quotId = $('#profo_ref_quot').val(); // Get Quotation ID from the input/select
            const profo_tnx_type = $('#profo_tnx_type').val(); // Get Quotation ID from the input/select
            const loggedUserId = $('#user_id').val();
            // If all required fields are filled, proceed with AJAX request
            $('#createProformaBtn').html(spinner + ' Creating Proforma Entry Please Wait!').prop('disabled', true);
            $.ajax({
                url: 'createProformaEntryFromQuotAjax',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    quotId: quotId,
                    profo_tnx_type: profo_tnx_type,
                    loggedUserId: loggedUserId,
                    labId: labId,
                    items: rollAddedQuot, // Pass the selected items data
                    totalInvoiceAmount: totalInvoiceAmount,
                    profQuotItemTotal: profQuotItemTotal,
                    profQuotDiscount: profQuotDiscount,
                    profQuotNetTotal: profQuotNetTotal,
                    profQuoGSTTotal: profQuoGSTTotal,
                    profQuotTotal: profQuotTotal,
                },
                success: function(data) {
                    // Handle success
                    if (data.status == 200) {
                        showNotification(data.msg, 'success');
                        invoiceJsonData = data.invoiceData;
                        itemJsonData = data.itemData;
                        proformaId = data.proformaId;
                        openQuotListOfClient = data.openQuotList;
                        loadProformaDataToEdit();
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
        }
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

    // ------------------------- Quotation Base Proforma Functionality Ends-------------------------------- 
    function loadMaterialListToSelect() {
        var keepId = $('#proit_mat_id').val();
        if (typeof ArticleShadePicker === 'undefined') {
            var $select = $('#proit_mat_id');
            $select.removeClass('d-none').prop('required', true);
            $select.html('');
            $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
            $.each(itemListJson || [], function(index, value) {
                $select.append($("<option></option>").attr("value", value.item_id).text(
                    addLeadingZero(value.item_id) + '- ' + value.item_name + ' - ' + value.stockQty + '(' + value.countQty + ')'
                ));
            });
            $select.select2({
                dropdownParent: $('#rollManageModal'),
            });
            return;
        }
        var $mat = $('#proit_mat_id');
        $mat.html('');
        $mat.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson || [], function (_i, value) {
            $mat.append(
                $("<option></option>")
                    .attr("value", value.item_id)
                    .text(ArticleShadePicker.itemLabel(value))
            );
        });
        proformaArticleShadePicker = ArticleShadePicker.bind({
            articleSelect: '#proit_article_id',
            shadeSelect: '#proit_shade_id',
            itemSelect: '#proit_mat_id',
            itemList: itemListJson || [],
            parentArticles: parentArticlesJson || [],
            dropdownParent: $('#rollManageModal'),
            hideItemSelect: true,
            onItemSelected: function () {}
        });
        if (keepId && proformaArticleShadePicker) {
            proformaArticleShadePicker.setByItemId(keepId);
        }
    }

    function loadUnitListToSelect() {
        var $select = $('#proit_unit');
        $select.html('');
        console.log(unitListJson);
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }
    // Gst Append Functionality 

    function loadGstOptionToSelect() {
        var $select = $('#profo_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }

    // Based on Material Selection or based on unit selection change the step of qty

    $(document).on('change', '#proit_mat_id', function() {
        var itemIdSelected = $('#proit_mat_id').val();
        if (!itemIdSelected) {
            $('#imgDiv').html('');
            $('#rollContainerAdded').html('Please Select Item.');
            $('#rollContainerStocked').html('Please Select Item.');
            return;
        }
        const findItemData = itemListJson.find(da => da.item_id == itemIdSelected);
        if (!findItemData) {
            return;
        }
        $('#proit_unit').val(findItemData.item_unit).change();
        if (findItemData.item_img) {
            const imgHtml = `<img class="fullscreen-preview" src="app-assets/uploads/itemImgs/${findItemData.item_img}" alt="Item Image" class="img-fluid" style="max-width: 100%; height: auto;">`;
            $('#imgDiv').html(imgHtml);
        } else {
            $('#imgDiv').html('<p>No image available</p>');
        }
        getStockOfSelectedItem(itemIdSelected);
    })

    function getStockOfSelectedItem(itemIdSelected) {
        $('#rollContainerAdded').html(spinner + " - Checking Data");
        $('#rollContainerStocked').html(spinner + " - Getting Stock Details");
        $('#proit_no_pcs').val('');
        $('#proit_qty').val('');
        let invItemId = $('.itemSubmitBtn').attr('data-itemid');
        $.ajax({
            url: 'getStockOfSelectedItemDataAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: proformaId,
                itemIdSelected: itemIdSelected,
                shopId: labId,
                invItemId: invItemId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(data) {
                itemInStock = Array.isArray(data.stockPcs) ? data.stockPcs : [];
                itemAddedToChallan = Array.isArray(data.addedPcs) ? data.addedPcs : [];
                appendItemDataToModal();
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function appendItemDataToModal() {
        let addedHtml = '';
        let stockHtml = '';

        // Render items added to the challan
        if (itemAddedToChallan && itemAddedToChallan.length > 0) {
            let cntA = 1;
            itemAddedToChallan.forEach(item => {
                const fondUnitData = unitListJson.find(da => da.munId == item.roll_unit);
                const fondHsnData = hsnListJson.find(da => da.thl_hsn_id == item.roll_hsn);
                addedHtml += `<tr>
                    <td>
                        <button class="btn btn-sm btn-danger removeRollFromItem" data-rollid="${item.roll_id}">
                            <i class="fadeIn animated bx bx-minus-circle"></i>
                        </button>
                    </td>
                    <td> ${cntA}) ${item.roll_no}</td>
                    <td> ${item.roll_qty} ${fondUnitData?.uni_code || 'N/A'}</td>
                    <td> ${item.roll_fold_len || ' '}</td>
                    <td> ${fondHsnData?.thl_hsn || 'N/A'}</td>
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

            // Extract distinct supplier & stock date combinations and group rolls
            let uniqueGroups = [];
            let groupedItems = {};

            itemInStock.forEach(item => {
                let key = `${item.roll_supplier}-${item.roll_stk_date}`;
                if (!groupedItems[key]) {
                    groupedItems[key] = {
                        items: [],
                        totalQty: 0
                    };
                    uniqueGroups.push({
                        supplier: item.roll_supplier,
                        stk_date: item.roll_stk_date,
                        leg_name: item.leg_name,
                        stock_type: item.roll_stock_type,
                        rate: item.roll_rate
                    });
                }
                groupedItems[key].items.push(item);
                groupedItems[key].totalQty += parseFloat(item.roll_qty) || 0; // Sum the quantities
            });

            // Iterate through unique supplier & date combinations
            uniqueGroups.forEach(group => {
                let groupKey = `${group.supplier}-${group.stk_date}`;
                let totalQty = groupedItems[groupKey].totalQty;

                stockHtml += `<tr class="text-center">
                        <td style="background-color: lightgray;" colspan="6">
                            ${group.leg_name} - ${convertDateFormat(group.stk_date)} -<span style="text-transform:capitalize">${group.stock_type}</span> - ₹ ${group.rate}
                            <strong>(Total Qty: ${totalQty})</strong>
                        </td>
                      </tr>`;

                groupedItems[groupKey].items.forEach(item => {
                    const fondUnitData = unitListJson.find(da => da.munId == item.roll_unit);
                    const fondHsnData = hsnListJson.find(da => da.thl_hsn_id == item.roll_hsn);
                    const sampleBadge = item.roll_sample == 1 ? `<span class="badge bg-primary text-dark sampleToCut" data-rollid="${item.roll_id}">S</span>` : '';

                    stockHtml += `<tr>
                <td>
                    <button class="btn btn-sm btn-warning addRollToItem" data-rollid="${item.roll_id}">
                        <i class="fadeIn animated bx bx-plus-circle"></i>
                    </button> 
                </td>
                <td> ${cnt}) ${item.roll_no} ${sampleBadge}</td>
                <td> ${item.roll_qty} ${fondUnitData?.uni_code || 'N/A'}</td>
                <td> ${item.roll_fold_len || ' '}</td>
                <td> ${fondHsnData?.thl_hsn || 'N/A'}</td>
                <td> <u>${item.roll_location}</u></td>
            </tr>`;
                    cnt++;
                });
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
                <th><a href="#" class="sort" data-sort="roll_qty" data-table="stock">Qty</a></th>
                <th><a href="#" class="sort" data-sort="roll_fold_len" data-table="added">Fold Length</a></th>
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
        console.log(tableWithTitleStock);

        // Update the Pcs Count and Qty fields
        updatePcsAndQtyFields();
    }
    let currentOrder = 'desc'; // Get current order or default to 'asc'
    // Sorting functionality
    $(document).on('click', '.sort', function(e) {
        e.preventDefault();
        let sortType = $(this).data('sort');
        let tableType = $(this).data('table');
        currentOrder = currentOrder == 'asc' ? 'desc' : 'asc'; // Toggle order
        sortArray(tableType, sortType, currentOrder);
        appendItemDataToModal();
    });

    function sortArray(tableType, sortType, order) {
        let arrayToSort = tableType === 'added' ? itemAddedToChallan : itemInStock;

        arrayToSort.sort(function(a, b) {
            let A = a[sortType];
            let B = b[sortType];
            // Check if the values are numbers
            if (!isNaN(A) && !isNaN(B)) {
                return order === 'asc' ? parseFloat(A) - parseFloat(B) : parseFloat(B) - parseFloat(A);
            }

            // If not numbers, sort as strings
            if (A.toUpperCase() < B.toUpperCase()) {
                return order === 'asc' ? -1 : 1;
            }
            if (A.toUpperCase() > B.toUpperCase()) {
                return order === 'asc' ? 1 : -1;
            }
            return 0;
        });
    }

    let selectedRollIdToCut, selectedRollLengthToCut;
    $(document).on('click', '.sampleToCut', function() {
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Roll ID:", rollId);
        selectedRollIdToCut = rollId;
        // Find the selected stock item from itemInStock
        const selectedRoll = itemInStock.find(item => item.roll_id == rollId);
        $("form#cutRollForm")[0].reset();
        $('#rollRowsContainer').empty();
        if (selectedRoll) {
            // Get HSN and Unit details
            const foundHsnData = hsnListJson.find(hsn => hsn.thl_hsn_id == selectedRoll.roll_hsn);
            const foundUnitData = unitListJson.find(unit => unit.munId == selectedRoll.roll_unit);
            selectedRollLengthToCut = selectedRoll.roll_qty;
            // Populate the modal with roll details in a table
            $('#sampleRollDetailsToCut').html(`
                <table class="table table-bordered">
                    <tr>
                        <th>Roll No</th>
                        <th>HSN</th>
                        <th>Quantity</th>
                        <th>Location</th>
                        <th>Net Wt</th>
                        <th>Gross Wt</th>
                        <th>Remark</th>
                    </tr>
                    <tr>
                        <td>${selectedRoll.roll_no}</td>
                        <td>${foundHsnData ? foundHsnData.thl_hsn : 'N/A'}</td>
                        <td>${selectedRoll.roll_qty} ${foundUnitData ? foundUnitData.uni_name : 'N/A'}</td>
                        <td>${selectedRoll.roll_location}</td>
                        <td>${selectedRoll.roll_net_wt}</td>
                        <td>${selectedRoll.roll_gross_wt}</td>
                        <td>${selectedRoll.roll_remark}</td>
                    </tr>
                </table>
            `);

            // Open the modal
            $('#balance_qty').val(selectedRoll.roll_qty);
            $('#roll_id_to_cut').val(selectedRoll.roll_id);
            $('#cutRollModal').modal('show');
        } else {
            showNotification("Roll not found in stock!", "error");
        }
    });
    let rollRowCount = 0;

    $('#qty_to_cut').on('blur', function() {
        rollRowCount = parseInt($(this).val()) || 0;
        const rollRowsContainer = $('#rollRowsContainer');
        rollRowsContainer.empty(); // Clear existing rows

        for (let i = 1; i <= rollRowCount; i++) {
            const rollRowHtml = `
                    <div class="row mt-2 roll-row" data-row="${i}">
                        <div class="px-1 col-lg-3 col-md-3 col-sm-3">
                            <input type="number" step="0.001" class="form-control roll-qty" name="roll_qty[]" placeholder="Quantity" required>
                        </div>
                        <div class="px-1 col-lg-3 col-md-3 col-sm-3">
                            <input type="text" class="form-control" name="roll_remark[]" placeholder="Remark">
                        </div>
                        <div class="px-1 col-lg-3 col-md-3 col-sm-3">
                            <input type="number" step="0.001" class="form-control" name="gross_weight[]" placeholder="Gross Weight" >
                        </div>
                        <div class="px-1 col-lg-3 col-md-3 col-sm-3">
                            <input type="number" step="0.001" class="form-control" name="net_weight[]" placeholder="Net Weight" >
                        </div>
                    </div>`;
            rollRowsContainer.append(rollRowHtml);
        }
    });
    $('#cutRollForm').on('keyup', '#common_qty', function() {
        const commonQty = parseFloat($('#common_qty').val()) || 0;
        $('.roll-qty').val(commonQty);
        cutRollCalculation();
    });
    $('#cutRollForm').on('keyup', '.roll-qty', function() {
        cutRollCalculation();
    });

    function cutRollCalculation() {
        let totalQty = 0;
        $('.roll-qty').each(function() {
            totalQty += parseFloat($(this).val()) || 0;
        });
        const balanceQty = parseFloat(selectedRollLengthToCut) - parseFloat(totalQty);
        $('#balance_qty').val(balanceQty.toFixed(2));
    }
    // Form submission for cutRollForm
    $("form#cutRollForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        // Check if balance quantity is zero
        let balanceQty = parseFloat($('#balance_qty').val()) || 0;
        if (balanceQty !== 0) {
            showNotification("Balance quantity must be zero before submitting.", "warning");
            return;
        }
        // If balance quantity is zero, proceed with AJAX submission
        let formData = $(this).serialize() + '&userId=' + $('#user_id').val();
        $.ajax({
            url: '/submitCutRollFormAjax', // Adjust the URL as needed
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: formData,
            success: function(response) {
                if (response.status == 200) {
                    showNotification(response.msg, 'success');
                    itemInStock = response.stockPcs;
                    $('#cutRollModal').modal('hide');
                    checkAlreadyAddedPieces();
                    // Ichalkaranji: auto-map first cut piece (sold meters) into PI pick list
                    if (response.autoMapRoll && response.autoMapRoll.roll_id) {
                        var sold = response.autoMapRoll;
                        var already = (itemAddedToChallan || []).find(function (it) {
                            return String(it.roll_id) === String(sold.roll_id);
                        });
                        if (!already) {
                            if (!Array.isArray(itemAddedToChallan)) {
                                itemAddedToChallan = [];
                            }
                            itemAddedToChallan.push(sold);
                            if (typeof updatePcsAndQtyFields === 'function') {
                                updatePcsAndQtyFields();
                            }
                            if (typeof appendItemDataToModal === 'function') {
                                appendItemDataToModal();
                            }
                            showNotification('Cut piece ' + (sold.roll_no || '') + ' added to PI', 'info');
                        }
                    }
                } else {
                    showNotification(response.msg, 'danger');
                }
            },
            error: function(xhr) {
                showNotification("Something went wrong, Error Code: " + xhr.status, 'danger');
            }
        });
    });

    function checkAlreadyAddedPieces() {
        itemInStock = itemInStock.filter(stockItem => {
            return !itemAddedToChallan.some(addedItem => addedItem.roll_id === stockItem.roll_id);
        });
        appendItemDataToModal();
    }

    function updatePcsAndQtyFields() {
        // Calculate the total pieces and quantity
        let totalPcs = itemAddedToChallan.length; // Count the number of items added
        let totalQty = itemAddedToChallan.reduce((sum, item) => sum + parseFloat(item.roll_qty || 0), 0);

        // Update the input fields
        $('#proit_no_pcs').val(totalPcs);
        $('#proit_qty').val(totalQty.toFixed(3));
    }
    $(document).on('click', '.addRollToItem', function() {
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
                showNotification("This roll is already added.", "warning");
            }
        } else {
            showNotification("Roll not found in stock!", "error");
        }
    });

    // Remove functionality
    $(document).on('click', '.removeRollFromItem', function() {
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Removing Roll ID:", rollId);

        console.log("itemInStock:", itemInStock);
        console.log("itemAddedToChallan:", itemAddedToChallan);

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


    $(document).on('change', '#proit_unit', function() {
        manageStepsOfQtyFiledAll();
    })
    let qtySteps = 0.01;

    function manageStepsOfQtyFiledAll() {
        var unitIdSelected = $('#proit_unit').val();
        // check unit details
        const findUnitData = unitListJson.find(da => da.munId == unitIdSelected);
        if (findUnitData) {
            qtySteps = findUnitData.uni_step;
            $('#proit_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
            $('.roll_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
        }
    }
    // Manage Rolls
    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data

    // Listen for changes in the #proit_no_pcs field
    $(document).on('blur change', '#proit_no_pcs', function() {
        let noOfRolls = $('#proit_no_pcs').val();
        pcCount = 1;
        if (!rollNoToInc) {
            rollNoToInc = parseInt(rollIncNo);
        }
        let rollNoToIncRef = parseInt(rollNoToInc);
        // Save current data from the fields
        saveCurrentRollData();

        // Clear the container before updating
        $('#rollContainer').empty();

        // Append the new fields based on the current input value
        for (let i = 1; i <= noOfRolls; i++) {
            let pcNo = rollData[i] ? rollData[i].pcNo : rollSuffix + rollNoToIncRef; // Retrieve saved or empty value
            let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
            let pcSupRollNo = rollData[i] ? rollData[i].pcSupRollNo : ''; // Retrieve saved or empty value
            let roll_remark = rollData[i] ? rollData[i].roll_remark : ''; // Retrieve saved or empty value
            let roll_id = rollData[i] ? rollData[i].roll_id : ''; // Retrieve saved or empty value
            // Append the new roll field row
            $('#rollContainer').append(addRollNoField(pcCount, pcNo, pcQty, pcSupRollNo, roll_remark, roll_id));
            pcCount++;
            rollNoToIncRef++;
        }
        sumPcsQtyTOItem();

    });

    // Function to save current roll data
    function saveCurrentRollData() {
        rollData = {}; // Clear previous data

        $('[name="roll_no[]"]').each(function(index) {
            let pcNo = $(this).val();
            let pcQty = $(`#roll_qty${index + 1}`).val();
            let pcSupRollNo = $(`#oirm_sup_roll_no${index + 1}`).val();
            let roll_remark = $(`#roll_remark${index + 1}`).val();
            let roll_id = $(`#roll_id${index + 1}`).val();

            // Store the data in rollData object with current index as the key
            rollData[index + 1] = {
                pcNo,
                pcQty,
                pcSupRollNo,
                roll_remark,
                roll_id
            };
        });
    }

    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', pcQty = '', pcSupRollNo = '', roll_remark = '', roll_id = '') {
        let rollRow = `
        <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3" style="display: flex;align-items: center;">
           ${pcCount}) <input type="text" class="form-control" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
        </div>
        <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3">
            <input type="number" step="0.001" class="form-control roll_qty" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" placeholder="Qty" required>
        </div>
        <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3">
            <input type="text" class="form-control" value="${pcSupRollNo}" name="oirm_sup_roll_no[]" id="oirm_sup_roll_no${pcCount}" placeholder="Supplier Roll No">
        </div>
        <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3">
            <input type="text" class="form-control" value="${roll_remark}" name="roll_remark[]" id="roll_remark${pcCount}" placeholder="Remark">
            <span id="hiddenItemIdDiv${pcCount}">
    `;
        rollRow += ` <input type="hidden" name="roll_id[]" value="${roll_id}" id="roll_id${pcCount}">`;
        return rollRow += `</span></div>`;
        manageStepsOfQtyFiledAll();
    }
    $(document).on('keyup', '.roll_qty', function() {
        sumPcsQtyTOItem();
    });

    function sumPcsQtyTOItem() {
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_qty').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });

        // Calculate the number of decimal places based on qtySteps
        // const decimalPlaces = qtySteps.toString().includes('.') ? qtySteps.toString().split('.')[1].length : 0;
        // const decimalPlaces = qtySteps.toString().includes('.') ? qtySteps.toString().split('.')[1].length : 0;
        const decimalPlaces = qtySteps % 1 === 0 ? 0 : qtySteps.toString().split('.')[1].length;

        console.log(qtySteps);
        console.log(decimalPlaces);
        // Update the value of the #proit_qty field with the total quantity, formatted to the correct decimal places
        $('#proit_qty').val(totalQty.toFixed(decimalPlaces));
    }
    $("form#addNewRolls").submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        if (proformaArticleShadePicker && typeof proformaArticleShadePicker.needsShadeSelection === 'function'
            && proformaArticleShadePicker.needsShadeSelection()) {
            showNotification('Select a shade under the primary article before saving.', 'danger');
            return;
        }
        if (!$('#proit_mat_id').val()) {
            showNotification('Select Article and Shade (or a standalone Article).', 'danger');
            return;
        }
        var formData = new FormData(this);
        // Iterate over all fields with the class .roll_qty and sum up the values
        let totalQty = itemAddedToChallan.reduce((sum, item) => sum + parseFloat(item.roll_qty || 0), 0);

        // Get the value of 
        let itmQty = $('#proit_qty').val();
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
        console.log(proformaId)
        if (proformaId) {
            // Proforma ID exists
            if (subType == 'save') {
                // Add New Roll to Proforma Invoice
                url = '/addNewItemToProformaInvoiceAjax';
                formData = $('#addNewRolls').serialize() + '&proformaId=' + proformaId + '&itemRoll=' + encodeURIComponent(JSON.stringify(Array.isArray(itemAddedToChallan) ? itemAddedToChallan : []));
            } else {
                var itemId = $('.itemSubmitBtn').attr('data-itemId');
                // Edit Roll Details
                url = '/editItemToProformaInvoiceAjax';
                formData = $('#addNewRolls').serialize() + '&proformaId=' + proformaId + '&itemId=' + itemId + '&itemRoll=' + encodeURIComponent(JSON.stringify(Array.isArray(itemAddedToChallan) ? itemAddedToChallan : []));
            }
        } else {
            // Proforma ID does not exist
            var profo_round_status = $('#profo_round_status').is(':checked') ? 1 : 0;
            url = '/createProformaAndAddNewItemAjax'; // Adjust the URL as needed
            formData = $('#invoiceForm').serialize() + '&' + $('#addNewRolls').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&profo_round_status=' + profo_round_status + '&itemRoll=' + encodeURIComponent(JSON.stringify(Array.isArray(itemAddedToChallan) ? itemAddedToChallan : []));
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
                    proformaId = data.proformaId;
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
                var matLabel = (typeof ArticleShadePicker !== 'undefined')
                    ? ArticleShadePicker.itemLabel(val)
                    : (addLeadingZero(val.item_id) + ' - ' + val.item_name + (val.item_color ? ' / ' + val.item_color : ''));
                outPutItems += `<div class="col-lg-12 row" style="padding-right: 0px;"> <div class="col-lg-12 item-div">
                                    ${cnt}) <b>Material :${matLabel}</b> - ${val.item_yarn} (${val.item_short_code}) | Count: ${val.item_count} | Construction: ${val.item_construction} | <b>Description: </b>${val.proit_description}
                                    <br>
                                    <b>No Of Pcs: </b>${val.proit_no_pcs} | <b>Qty: </b>${val.proit_qty} ${val.uni_code} | <b>Rate: </b>${val.proit_rate} | <b>Amount: </b> ₹ ${ parseFloat(val.proit_qty) * parseFloat( val.proit_rate)} /-
                                    <br>
                                    <b>Remark:</b> ${val.proit_remark}  
                                    <i class="bx bx-trash deleteFabric float-end px-2" data-itemId="${val.proit_item_id}"></i> 
                                    <i class="bx bx-edit editFabric float-end px-2" data-itemId="${val.proit_item_id}"></i>
                                   </div>
                                   <div class="col-lg-12  item-border" id="roll-view-${val.proit_item_id}"></div>
                                   </div>`;
                cnt++;
                let itemAmount = parseFloat(val.proit_qty) * parseFloat(val.proit_rate);
                itemTotal = parseFloat(itemTotal) + parseFloat(itemAmount);
            })
            cnt--;
            outPutItems += `<div class="col-lg-12 job-border"> 
                                    <button type="button" class="btn btn-primary btn-sm newFabricModal"><i class="fadeIn animated bx bx-add-to-queue"></i> Add Fabric </button>
                                    <button type="button" class="btn btn-primary btn-sm newProforma" ><i class="fadeIn animated bx bx-message-square-x"></i> New/ Cancel</button>
                                    <button type="button" class="btn btn-secondary btn-sm submitApproval" ><i class="fadeIn animated bx bx-check-circle"></i>Submit for Delivery Challan </button>
                                    <button type="button" class="btn btn-primary btn-sm updateProformaInvoiceData" ><i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data </button>
                                </div>`;
            $('#items').html(outPutItems);
            $('#itemCount').val(cnt);
            $('#profo_item_total').val(itemTotal);
        } else {
            if (proformaId) {
                $('#inward-job-space').html('<button type="button" class="btn btn-primary btn-sm newFabricModal" style="float: right;"><i class="fadeIn animated bx bx-add-to-queue"></i> Add Fabric </button>')
                $('#itemCount').val('0');
                $('#profo_item_total').val(0);
            } else {
                $('#inward-job-space').html('<button type="button" class="btn btn-primary btn-sm newProformaAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Proforma Entry </button>')
                $('#itemCount').val('0');
                $('#profo_item_total').val(0);
            }
        }
        calculateInvoiceData();
    }
    $(document).on('click', '.newFabricModal ', function() {
        refreshManageRollForm();
        loadMaterialListToSelect();
        loadUnitListToSelect();
        $('#btnPositionProforma').html(saveBtnProforma);
        $('#rollManageModal').modal('show');
    })
    // Dashboard in item with Edit Btn , Delete Btn 
    // Load Fabric Details to Edit
    $(document).on('click', '.editFabric', function() {
        let itemId = $(this).attr('data-itemId');
        let updateBtnProforma = `<button type="submit" class="btn btn-sm btn-warning itemSubmitBtn" data-submit="update" data-itemId="${itemId}">Update</button>`;
        $('#btnPositionProforma').html(updateBtnProforma);
        loadMaterialListToSelect();
        loadUnitListToSelect();
        // get item detail,
        const foundItemData = itemJsonData.find(da => da.proit_item_id == itemId);
        $.each(foundItemData, function(key, value) {
            if (key === 'proit_mat_id') {
                return; // set via ArticleShadePicker after loop
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
        });
        if (foundItemData && foundItemData.proit_mat_id && proformaArticleShadePicker) {
            proformaArticleShadePicker.setByItemId(foundItemData.proit_mat_id);
        } else if (foundItemData && foundItemData.proit_mat_id) {
            $('#proit_mat_id').val(foundItemData.proit_mat_id).change();
        }
        // getRollDetails
        manipulateRollNoToView();

        //appendData.
        let tempCtnRoll = 1;
        $.each(modifiedRollJsonData, function(ind, val) {
            if (val.oirm_item_id == itemId) {
                $('#roll_no' + tempCtnRoll).val(val.roll_no);
                $('#roll_qty' + tempCtnRoll).val(val.roll_qty);
                $('#oirm_sup_roll_no' + tempCtnRoll).val(val.oirm_sup_roll_no);
                $('#roll_remark' + tempCtnRoll).val(val.roll_remark);
                $('#roll_id' + tempCtnRoll).val(val.roll_id);
                tempCtnRoll++;
            }
        })
        rollNoToInc = parseInt(rollNoToInc) - parseInt(tempCtnRoll) + 1;
        $('#rollManageModal').modal('show');
    })

    function manipulateRollNoToView() {
        if (invoiceJsonData && invoiceJsonData.profo_status == 0) {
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
                url: 'deleteFabricItemProformaDataAjax', // Use determined URL
                type: 'POST', // Set method to POST
                data: {
                    proformaId: proformaId,
                    itemIdToDelete: itemIdToDelete,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                success: function(data) {
                    invoiceJsonData = data.invoiceData;
                    itemJsonData = data.itemData;
                    proformaId = data.proformaId;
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
    $(document).on('click', '.updateProformaInvoiceData', function() {
        calculateInvoiceData();
        $('.updateProformaInvoiceData').html(spinner).prop('disabled', true);
        url = '/updateProformaInvoiceDataAjax'; // Adjust the URL as needed
        var profo_round_status = $('#profo_round_status').is(':checked') ? 1 : 0;
        formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&proformaId=' + proformaId + '&profo_round_status=' + profo_round_status;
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
                $('.updateProformaInvoiceData').html('<i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data').prop('disabled', false);

            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.updateProformaInvoiceData').html('<i class="fadeIn animated bx bx-message-square-edit"></i> Update Invoice Data').prop('disabled', false);
            }
        });
    })
    // Submit for Verification
    $(document).on('click', '.submitApproval', function() {
        calculateInvoiceData();
        if (confirm('Are you sure ? You wont be able to edit the PI until rejected?')) {
            $('.submitApproval').html(spinner).prop('disabled', true);
            url = '/submitApprovalProformaInvoiceDataAjax'; // Adjust the URL as needed
            var profo_round_status = $('#profo_round_status').is(':checked') ? 1 : 0;
            formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId + '&proformaId=' + proformaId + '&profo_round_status=' + profo_round_status;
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
                    data.status == 200 ? refreshProformaForm() : $('.submitApproval').html('<i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification').prop('disabled', false);
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                    $('.submitApproval').html('<i class="fadeIn animated bx bx-check-circle"></i>Submit for Verification').prop('disabled', false);
                }
            });
        }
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
        // Get all .itemAmt values and sum them as #profo_item_total
        let itemAmtTotal = parseFloat(itemTotal);
        $('#profo_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #profo_discount_amt
        const discountAmt = parseFloat($('#profo_discount_amt').val()) || 0;
        const profo_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        $('#profo_net_total').val(profo_net_total.toFixed(2));

        // Get the freight #profo_frieght and additional amount #profo_additional
        const freightAmt = parseFloat($('#profo_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#profo_additional').val()) || 0;

        const netTotal = freightAmt + additionalAmt + profo_net_total;

        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#profo_gst_per').val()) || 0;
        const gstAmt = ((netTotal) * gstPercentage * 0.01);
        $('#profo_gst_amt').val(gstAmt.toFixed(2));

        // Calculate the net amount
        const netAmt = netTotal + gstAmt;
        $('#profo_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#profo_round_status)
        const isRoundChecked = $('#profo_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #profo_round_amt and the final total #profo_total
        $('#profo_round_amt').val(roundAmt.toFixed(2));
        $('#profo_total').val(finalTotal.toFixed(2));
        console.log(finalTotal);
    }

    $(document).on('change blur keyup keydown', '.poit_item,#profo_item_total,#profo_gst_per,#profo_frieght,#profo_additional,#profo_round_status,#profo_total', function() {
        calculateInvoiceData();
    })
    $(document).on('blur keyup', '#profo_discount_amt', function() {
        let itemAmtTotal = parseFloat($('#profo_item_total').val()) || 0;
        let discountAmtCal = parseFloat($('#profo_discount_amt').val()) || 0;

        // Calculate discount percentage based on item amount total and discount amount
        let disc_per = (discountAmtCal / itemAmtTotal) * 100;
        $('#profo_discount_per').val(disc_per.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    $(document).on('blur keyup', '#profo_discount_per', function() {
        let itemAmtTotal = parseFloat($('#profo_item_total').val()) || 0;
        let discountPercentage = parseFloat($('#profo_discount_per').val()) || 0;

        // Calculate the discount amount based on item total and discount percentage
        let discountAmtCal = (discountPercentage / 100) * itemAmtTotal;
        $('#profo_discount_amt').val(discountAmtCal.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });

    $(document).on('blur keyup', '#profo_agent_per', function() {
        let agentPercentage = parseFloat($(this).val()) || 0;
        let itemTotal = parseFloat($('#profo_item_total').val()) || 0;
        let agentAmount = (agentPercentage / 100) * itemTotal;
        $('#profo_agent_amt').val(agentAmount.toFixed(2));
    });

    $(document).on('blur keyup', '#profo_agent_amt', function() {
        let agentAmount = parseFloat($(this).val()) || 0;
        let itemTotal = parseFloat($('#profo_item_total').val()) || 0;
        let agentPercentage = (agentAmount / itemTotal) * 100;
        $('#profo_agent_per').val(agentPercentage.toFixed(2));
    });

    let saveBtnPo = ` <button type="submit"  data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">Save</button>
                    <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                    <button type="submit" data-sub-type="sendMail" class="btn btn-primary btn-sm sendMail submitForm">Save & Send Mail</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    `;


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


    //  function to refresh form 
    function refreshProformaForm() {
        updateStatus = 0;
        getInvoiceNo();
        $("form#invoiceForm")[0].reset();
        itemTotal = 0;
        proformaId = '';
        $("#items").html('<div class="col-12"><button type="button" class="btn btn-primary btn-sm newProformaAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Proforma Entry </button></div>');
        $('#invoiceForm .select2').change();
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $('#profo_gst_per').val(foundData.tgl_gst_per).change();
        calculateInvoiceData();
    }
    $(document).on('click', '.newProforma', function() {
        refreshProformaForm();
    });

    // ----------------------------- Quotation List to view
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
            url: 'getListOfProformaEntryAjax', // Use determined URL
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
                loadListOfProformaEntry();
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
        loadListOfProformaEntry();
    })

    function loadListOfProformaEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText === '' ? purchaseListJson : purchaseListJson.filter(el => {
            const profoNo = el.profo_no;
            const clientName = el.clientName;
            const profoNoLowerCase = typeof profoNo === 'string' ? profoNo.toLowerCase() : '';
            const clientNameLowerCase = typeof clientName === 'string' ? clientName.toLowerCase() : '';
            return profoNoLowerCase.includes(searchText.toLowerCase()) || clientNameLowerCase.includes(searchText.toLowerCase());
        });
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.profo_id}" id="delete${value.profo_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-x"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.profo_id}" id="edit${value.profo_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnProforma = `<button type="button" data-inwId="${value.profo_id}" id="print${value.profo_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.profo_status == 0 ? editBtnProforma + deleteBtnProforma : value.profo_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            var actBtnPo =
                (accessType >= 4 && (value.profo_status == 0 || value.profo_status == 2) ? `${editBtnProforma} ${deleteBtnProforma} ` : accessType >= 4 && (value.profo_status == 2) ? `${printBtnProforma}` :
                    accessType >= 3 && (value.profo_status == 0 || value.profo_status == 2) ? `${editBtnProforma} ${deleteBtnProforma}` :
                    accessType >= 3 && (value.profo_status == 1 || value.profo_status >= 3) ? `${printBtnProforma} ` :
                    accessType >= 1 && (value.profo_status == 1 || value.profo_status >= 3) ? printBtnProforma : "-");



            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.profo_no}</td>
                                <td>${value.profo_date}</td>
                                <td>${value.clientName}</td>
                                <td>${value.agentName ? value.agentName :'NULL' }</td>
                                <td>${inwardStatusArray[value.profo_status]}</td>
                                <td> ₹ ${value.profo_total}  </td>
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
    $(document).on('click', '.deleteBtnProforma', function() {
        let inwId = $(this).attr('data-inwId');
        if (confirm('Are you sure do you want to Cancel Proforma entry?')) {
            deleteProforma(inwId)
        }
    })

    function deleteProforma(profo_id) {
        $('#delete' + profo_id).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'cancelProformaAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                profo_id: profo_id,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + profo_id).html('<i class="bx bx-x"></i>').prop('disabled', false);;
                purchaseListJson = response.proList;
                if (response.status == 200) {
                    loadListOfProformaEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + profo_id).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('click', '.editBtnProforma', function() {
        let inwId = $(this).attr('data-inwId');
        getProformaDataToEdit(inwId);
    })

    $(document).on('click', '.printBtnProforma', function() {
        let inwId = $(this).attr('data-inwId');
        $('#print' + inwId).html(spinner).prop('disabled', true);
        printInvoice(inwId);
    })


    function loadTheRespsonse() {
        let proId = $('#proId').val();
        if (proId) {
            getProformaDataToEdit(proId);
        }
    };

    function getProformaDataToEdit(profo_id) {
        $('#edit' + profo_id).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getProformaDetailToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                profo_id: profo_id
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(data) {
                $('#edit' + profo_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
                invoiceJsonData = data.invoiceData;
                itemJsonData = data.itemData;
                proformaId = data.proformaId;
                openQuotListOfClient = data.openQuotList;
                loadProformaDataToEdit();
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + profo_id).html(spinner).prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    let selectedPo;

    function loadProformaDataToEdit() {
        selectedPo = '';
        // load Item Data
        $.each(invoiceJsonData, function(key, value) {
            if (key == 'profo_round_status') {
                value == 1 ? $("#" + key).prop("checked", true) : $("#" + key).prop("checked", false); // update condition to check the check box if value is 1 or else uncheck 
            }
            if (key == 'profo_ref_quot') {
                selectedPo = value;
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
        });
        appendItemDataToDashboard()
    }

    $(function () {
        if (typeof WorkflowForm !== 'undefined') {
            WorkflowForm.applyForm('proforma', '.page-content');
        }
    });
    //
</script>