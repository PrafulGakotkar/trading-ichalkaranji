<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
<?php echo view('commComponents/addTransport'); ?>
<?php /* addItem/Category/Keyword/HSN already loaded via navbar → itemMasterModal */ ?>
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

    /* Quick-add + sits at end of select (same as Agent / Supplier addon) */
    .txn-quick-add-select {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }
    .txn-quick-add-select .select2-container {
        flex: 1 1 auto;
        width: auto !important;
        max-width: calc(100% - 34px);
    }
    .txn-quick-add-select .select2-container .select2-selection--single {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        height: 38px !important;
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
        padding-top: 2px;
    }
    .txn-quick-add-switch .form-check-input {
        width: 1.6em;
        height: .9em;
        margin-top: .2em;
    }
    html.dark-theme .txn-quick-add-switch {
        color: #adb5bd;
    }
    .txn-po-item-tools {
        gap: .4rem !important;
    }
    .txn-po-item-tools .btn {
        min-width: 32px;
    }
    /* Item grid — stay inside card; no negative margins */
    .txn-po-items-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }
    .txn-po-item-head {
        font-size: .7rem;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .02em;
        padding: 0 2px 4px;
        margin: 0;
    }
    html.dark-theme .txn-po-item-head {
        color: #adb5bd;
    }
    #items {
        margin: 0;
        width: 100%;
        max-width: 100%;
    }
    #items .txn-po-line {
        --bs-gutter-x: .5rem;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100%;
        max-width: 100%;
        align-items: flex-end;
        padding: 6px 0;
        border-bottom: 1px dashed rgba(0,0,0,.08);
        box-sizing: border-box;
    }
    html.dark-theme #items .txn-po-line {
        border-bottom-color: rgba(255,255,255,.1);
    }
    #items .txn-po-line > [class*="col-"] {
        min-width: 0;
        box-sizing: border-box;
    }
    #items .txn-po-sr {
        display: none;
    }
    #items .txn-quick-add-select,
    #items .select-wrapper {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
    }
    /* Select2 must not spill into the next column (long labels + + button) */
    #items .select2-container {
        max-width: 100% !important;
        min-width: 0 !important;
    }
    #items .txn-quick-add-select .select2-container {
        flex: 1 1 0 !important;
        width: auto !important;
        max-width: calc(100% - 34px) !important;
        min-width: 0 !important;
    }
    #items .txn-quick-add-select.no-quick-add .select2-container {
        max-width: 100% !important;
    }
    #items .select2-container .select2-selection--single,
    #items .select2-container .select2-selection__rendered {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 100%;
    }
    #items .form-control {
        max-width: 100%;
        min-width: 0;
    }
    /* Tablet: keep Article/Shade half; stack money fields neatly */
    @media (max-width: 991.98px) {
        .txn-po-item-head { display: none !important; }
        #items .txn-po-line {
            background: #f8f9fa;
            border: 1px solid #e4e4e4;
            border-radius: .5rem;
            padding: 8px 8px 4px;
            margin-bottom: 8px;
            border-bottom: 1px solid #e4e4e4;
        }
        html.dark-theme #items .txn-po-line {
            background: #151c1e;
            border-color: rgba(255,255,255,.12);
        }
        #items .txn-po-sr {
            display: none;
        }
        #items .txn-po-line-no {
            display: inline;
            font-weight: 600;
            color: #6c757d;
            margin-right: 4px;
        }
    }
    @media (min-width: 992px) {
        #items .txn-po-line {
            align-items: center;
            border-bottom: none;
            padding: 2px 0;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1.15fr) minmax(4.5rem, .55fr) minmax(4.5rem, .55fr) minmax(4.5rem, .55fr) minmax(0, .9fr) minmax(0, .9fr);
            gap: .35rem;
            --bs-gutter-x: 0;
        }
        #items .txn-po-line > [class*="col-"] {
            width: auto !important;
            max-width: none !important;
            flex: none !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        #items .txn-po-line-no {
            display: inline;
            font-weight: 600;
            color: #6c757d;
            margin-right: 4px;
            font-size: .75rem;
        }
        /* keep compact labels visible on desktop for clarity with grid */
        #items .txn-po-line .form-label.d-lg-none {
            display: none !important;
        }
        .txn-po-item-head {
            display: grid !important;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1.15fr) minmax(4.5rem, .55fr) minmax(4.5rem, .55fr) minmax(4.5rem, .55fr) minmax(0, .9fr) minmax(0, .9fr);
            gap: .35rem;
        }
        .txn-po-item-head > div {
            width: auto !important;
            max-width: none !important;
            flex: none !important;
            padding: 0 !important;
        }
    }
    @media (max-width: 575.98px) {
        .txn-quick-add-item {
            flex: 0 0 32px;
            width: 32px;
            height: 36px;
        }
        .txn-quick-add-select .select2-container {
            max-width: calc(100% - 32px);
        }
        .txn-quick-add-select .select2-container .select2-selection--single {
            height: 36px !important;
        }
        #items .txn-po-line {
            padding: 8px 6px 4px;
        }
        .card-body {
            padding-left: .75rem !important;
            padding-right: .75rem !important;
        }
    }

    /* Invoice totals footer — stays inside card on tablet/mobile */
    .txn-po-hr {
        margin: 10px 0;
        border-color: #e4e4e4;
    }
    html.dark-theme .txn-po-hr {
        border-color: rgba(255,255,255,.12);
    }
    .txn-po-totals {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-wrap: wrap;
        gap: 12px 16px;
        align-items: flex-start;
        justify-content: space-between;
    }
    .txn-po-totals-meta {
        display: flex;
        align-items: baseline;
        gap: 8px;
        min-width: 120px;
        padding-top: 4px;
    }
    .txn-po-meta-label {
        font-size: .8rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
    }
    .txn-po-meta-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #008cff;
    }
    .txn-po-totals-grid {
        flex: 1 1 280px;
        max-width: 420px;
        margin-left: auto;
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
        width: 100%;
    }
    .txn-po-tot-row {
        display: grid;
        grid-template-columns: minmax(7.5rem, 38%) minmax(0, 1fr);
        gap: 8px;
        align-items: center;
    }
    .txn-po-tot-row > .form-label {
        font-size: .8rem;
        font-weight: 600;
        color: #495057;
        margin: 0;
    }
    html.dark-theme .txn-po-tot-row > .form-label {
        color: #adb5bd;
    }
    .txn-po-tot-inputs {
        display: grid;
        grid-template-columns: minmax(4rem, .4fr) minmax(0, 1fr);
        gap: 6px;
        min-width: 0;
    }
    .txn-po-tot-round {
        grid-template-columns: minmax(7.5rem, 38%) minmax(0, 1fr);
    }
    .txn-po-tot-round .form-check {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 0;
        min-height: 38px;
    }
    .txn-po-tot-grand {
        margin-top: 4px;
        padding-top: 8px;
        border-top: 1px dashed #ced4da;
    }
    html.dark-theme .txn-po-tot-grand {
        border-top-color: rgba(255,255,255,.15);
    }
    .txn-po-tot-grand .form-label {
        color: #008cff !important;
        font-weight: 700;
    }
    .txn-po-tot-grand .form-control {
        font-weight: 700;
        border-color: rgba(0,140,255,.35);
    }
    .txn-po-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 6px;
        width: 100%;
    }
    .txn-po-actions .btn {
        min-height: 36px;
        font-weight: 600;
    }
    @media (max-width: 991.98px) {
        .txn-po-totals {
            flex-direction: column;
            gap: 10px;
        }
        .txn-po-totals-grid {
            max-width: none;
            margin-left: 0;
            background: #f8f9fa;
            border: 1px solid #e4e4e4;
            border-radius: .5rem;
            padding: 10px;
        }
        html.dark-theme .txn-po-totals-grid {
            background: #151c1e;
            border-color: rgba(255,255,255,.12);
        }
        .txn-po-tot-row {
            grid-template-columns: minmax(6.5rem, 34%) minmax(0, 1fr);
        }
        .txn-po-actions {
            justify-content: stretch;
        }
        .txn-po-actions .btn {
            flex: 1 1 calc(50% - 6px);
            min-width: 0;
        }
    }
    @media (max-width: 575.98px) {
        .txn-po-tot-row {
            grid-template-columns: 1fr;
            gap: 2px;
        }
        .txn-po-tot-round {
            grid-template-columns: 1fr;
        }
        .txn-po-actions .btn {
            flex: 1 1 100%;
        }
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
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i> LIST PO</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="poi_tnx_type">
                            <label for="bsValidation1" class="form-label my-0">TRANSACTION FORMATE</label>
                            <select class="form-control" id="poi_tnx_type" name="poi_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="poi_po_no">
                            <label for="poi_po_no" class="form-label my-0">PO NO</label>
                            <input type="text" class="form-control" id="poi_po_no" name="poi_po_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="poi_date">
                            <label for="poi_date" class="form-label my-0">PO DATE</label>
                            <input type="date" class="form-control" id="poi_date" value="<?php echo date('Y-m-d'); ?>" name="poi_date" required="">
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poi_ref_doc" class="form-label my-0">REFERENCE DOC NO</label>
                            <input type="text" class="form-control" id="poi_ref_doc" name="poi_ref_doc" placeholder="REFERENCE DOC NO">
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="poi_ref_date" class="form-label my-0">REF DOC DATE</label>
                            <input type="date" class="form-control" id="poi_ref_date" name="poi_ref_date">
                        </div>
                        <!-- 2nd Line -->
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="poi_supplier">
                            <label for="poi_supplier" class="form-label my-0">SUPPLIER</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="poi_supplier" name="poi_supplier">
                                    <option value="">PLEASE SELECT</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-customer"><i class="fadeIn animated bx bx-buildings"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="poi_agent">
                            <label for="poi_agent" class="form-label my-0">AGENT</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="poi_agent" name="poi_agent">
                                    <option value="">PLEASE SELECT</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-agent"><i class="fadeIn animated bx bx-user-plus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="poi_shop_del" class="form-label my-0">BILLING (SHOP)</label>
                            <select class="form-control" id="poi_shop_del" name="poi_shop_del" required>
                                <?php
                                if ($shopListData) {
                                    foreach ($shopListData as $shDa) {
                                        echo '<option value="' . $shDa->compId . '">' . $shDa->compName . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="poi_pay_term">
                            <label for="poi_pay_term" class="form-label my-0">PAY TERM</label>
                            <select class="form-control" id="poi_pay_term" name="poi_pay_term">
                                <option value="1">CASH</option>
                                <option value="2">CREDIT</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-1 col-md-6 col-sm-6" data-wf-field="poi_term_days">
                            <label for="poi_term_days" class="form-label my-0">TERM DAYS</label>
                            <input type="number" class="form-control" id="poi_term_days" placeholder="NO OF DAYS" name="poi_term_days" step="1" min="0" required="" disabled>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="poi_del_date" class="form-label my-0">DELIVERY DATE</label>
                            <input type="date" class="form-control" id="poi_del_date" name="poi_del_date">
                        </div>
                        <!-- 3rd Line -->
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="poi_trans_on">
                            <label for="poi_trans_on" class="form-label my-0">TRANSPORTATION ON</label>
                            <select class="form-control" id="poi_trans_on" name="poi_trans_on">
                                <option value="1">ON PARTY</option>
                                <option value="2">ON US</option>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="poi_trans_by">
                            <label for="poi_trans_by" class="form-label my-0">TRANSPORTER</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="poi_trans_by" name="poi_trans_by" style="height:38px;" required>
                                    <option value="">PLEASE SELECT</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6" data-wf-field="poi_trans_mode">
                            <label for="poi_trans_mode" class="form-label my-0">MODE OF TRANSPORT</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="poi_trans_mode" name="poi_trans_mode" style="height:38px;" required>
                                    <option value="">PLEASE SELECT</option>
                                    <option value="1">ROAD</option>
                                    <option value="2">TRAIN</option>
                                    <option value="3">SEA</option>
                                    <option value="4">AIR</option>
                                </select>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="poi_del_at" class="form-label my-0">DELIVERY LOCATION</label>
                            <select class="form-control select2" id="poi_del_at" name="poi_del_at">
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6" data-wf-field="poi_remark">
                            <label for="poi_remark" class="form-label my-0">REMARK</label>
                            <input type="text" class="form-control" id="poi_remark" name="poi_remark" placeholder="REMARK">
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px 0;">
                    <div class="txn-po-items-wrap">
                    <div class="txn-po-item-head d-none d-lg-grid">
                        <div>Article</div>
                        <div>Shade / Item</div>
                        <div>Qty</div>
                        <div>Unit</div>
                        <div>Rate</div>
                        <div>Amount</div>
                        <div>Remark</div>
                    </div>
                    <div id="items">

                    </div>
                    </div>
                    <div class="float-right d-flex justify-content-end align-items-center txn-po-item-tools flex-wrap">
                        <div class="form-check form-switch mb-0 txn-quick-add-switch" title="Show / hide Add Item on Article & Shade">
                            <input class="form-check-input txn-quick-add-item-toggle" type="checkbox" id="poQuickAddItemToggle" checked>
                            <label class="form-check-label txn-quick-add-item-toggle-label" for="poQuickAddItemToggle">Quick add</label>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" type="button" id="rmItem" title="Remove last line"><i class="bx bx-minus"></i></button>
                        <button class="btn btn-sm btn-primary" type="button" id="addNewItem" title="Add PO line"><i class="bx bx-plus"></i></button>
                    </div>
                    <hr class="txn-po-hr">
                    <div class="txn-po-totals">
                        <div class="txn-po-totals-meta">
                            <span class="txn-po-meta-label">Item count</span>
                            <span class="txn-po-meta-value" id="itemCount">0</span>
                        </div>
                        <div class="txn-po-totals-grid">
                            <div class="txn-po-tot-row">
                                <label class="form-label my-0" for="poi_item_total">Item total</label>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_item_total" id="poi_item_total" placeholder="0.00" readonly>
                            </div>
                            <div class="txn-po-tot-row txn-po-tot-split">
                                <label class="form-label my-0" for="poi_discount_per">Discount</label>
                                <div class="txn-po-tot-inputs">
                                    <input class="form-control" type="number" min="0" step="0.01" max="99" name="poi_discount_per" id="poi_discount_per" placeholder="%">
                                    <input class="form-control" type="number" min="0" step="0.01" name="poi_discount_amt" id="poi_discount_amt" placeholder="Amt">
                                </div>
                            </div>
                            <div class="txn-po-tot-row">
                                <label class="form-label my-0" for="poi_net_total">Item net amount</label>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_net_total" id="poi_net_total" placeholder="0.00" readonly>
                            </div>
                            <div class="txn-po-tot-row">
                                <label class="form-label my-0" for="poi_frieght">Freight charges</label>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_frieght" id="poi_frieght" placeholder="0.00">
                            </div>
                            <div class="txn-po-tot-row">
                                <label class="form-label my-0" for="poi_additional">Additional charges</label>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_additional" id="poi_additional" placeholder="0.00">
                            </div>
                            <div class="txn-po-tot-row txn-po-tot-split">
                                <label class="form-label my-0" for="poi_gst_per">GST</label>
                                <div class="txn-po-tot-inputs">
                                    <select class="form-control" id="poi_gst_per" name="poi_gst_per"></select>
                                    <input class="form-control" type="number" min="0" step="0.01" name="poi_gst_amt" id="poi_gst_amt" placeholder="GST Amt" readonly>
                                </div>
                            </div>
                            <div class="txn-po-tot-row txn-po-tot-round">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="poi_round_status" checked>
                                    <label class="form-check-label" for="poi_round_status">Round off</label>
                                </div>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_round_amt" id="poi_round_amt" placeholder="0.00" readonly>
                            </div>
                            <div class="txn-po-tot-row txn-po-tot-grand">
                                <label class="form-label my-0" for="poi_total">Total amount</label>
                                <input class="form-control" type="number" min="0" step="0.01" name="poi_total" id="poi_total" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    <hr class="txn-po-hr">
                    <div id="rejectionDiv"></div>
                    <div id="actionBtn" class="txn-po-actions">
                        <button type="submit" data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">SAVE</button>
                        <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">SAVE & PRINT</button>
                        <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">NEW</button>
                        <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">CLOSE</button>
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
    getInvoiceNo();
    $(document).on('change', '#poi_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#poi_tnx_type').val();
        $.ajax({
            url: '/getPoInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#poi_po_no').val(data);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
            }
        })
    }
    //  Cash / Credit Change -------------------------------------------------
    $(document).on('change', '#poi_pay_term', function() {
        let term_val = $(this).val();
        term_val == 1 ? $('#poi_term_days').prop('disabled', true) : $('#poi_term_days').prop('disabled', false).val('');
    })
    // get user data list-----------------------------------------------------
    const todayDate = new Date().toISOString().split('T')[0];
    let itemListJson, unitListJson, gstListJson, poStatusArray;
    let parentArticlesJson = [];
    let poArticleShadePickers = {};
    loadMasterData();

    $(document).on('click', '#closeItemModal', function(event) {
        itemListJson = itemJsonData;
        if (typeof parentArticlesData !== 'undefined' && parentArticlesData) {
            parentArticlesJson = parentArticlesData;
        } else {
            parentArticlesJson = (itemListJson || []).filter(function (it) {
                return !it.item_parent_id || it.item_parent_id === '0' || it.item_parent_id === 0;
            });
        }
        appendUpdatedDataToSelectOnUpdate();
        $('#itemModal').hide();
    });

    function appendUpdatedDataToSelectOnUpdate(preferItemId) {
        var ctx = window.__txnQuickAddItemContext || {};
        var lastId = null;
        $('.poit_item').each(function () { lastId = $(this).attr('data-id'); });

        $('.poit_item').each(function() {
            var $select = $(this);
            var idForItem = $select.attr('data-id');
            var selectedValue = $select.val();
            if (preferItemId) {
                if (ctx.rowId) {
                    if (String(ctx.rowId) === String(idForItem)) {
                        selectedValue = preferItemId;
                    }
                } else if (String(idForItem) === String(lastId)) {
                    selectedValue = preferItemId;
                }
            }
            loadItemListSelect(idForItem);
            if (selectedValue && poArticleShadePickers[idForItem]) {
                poArticleShadePickers[idForItem].setByItemId(selectedValue);
            } else if (selectedValue) {
                $select.val(selectedValue);
            }
        });
        if (typeof TxnQuickAddItem !== 'undefined') {
            TxnQuickAddItem.applyVisibility();
        }
    }

    $(document).on('itemMaster:listUpdated', function (_e, payload) {
        payload = payload || {};
        itemListJson = payload.itemList || itemJsonData || itemListJson;
        parentArticlesJson = payload.parentArticles || parentArticlesData || parentArticlesJson || [];
        appendUpdatedDataToSelectOnUpdate(payload.itemId || null);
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
        let customerId = $('#poi_supplier').val();


        let custOption = 'Please select Supplier';
        custOption += customerJsonData.map(customer => {
            return `<option value="${customer.leg_id}">${customer.leg_id} ${customer.tlc_short_code}-${customer.leg_name}</option>`
        }).join();
        $('#poi_supplier').append(custOption);

        $('#poi_supplier').select2({
            dropdownParent: $('.page-wrapper'),
        });


        loadSelectDeliveryLocation('poi_del_at', customerJsonData, 'leg_id', 'leg_name');


        if (customerId != '') {
            $('#poi_supplier').val(customerId).change();
        }
    }
    

    $(document).on('click', '#button-customer', function() {
        let customerId = $('#poi_supplier').val();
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
        let agentId = $('#poi_agent').val();
        loadSelect('poi_agent', agentJsonData, 'leg_id', 'leg_name', 'Please Select Agent')
        $('#poi_agent').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (agentId != '') {
            $('#poi_agent').val(agentId).change();
        }
    }

    $(document).on('click', '#button-agent', function() {
        let agentId = $('#poi_agent').val();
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
        let tansId = $('#poi_trans_by').val();
        loadSelectTransport('poi_trans_by', transJsonData, 'trans_id', 'trans_comp_name')
        $('#poi_trans_by').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#poi_trans_by').val(tansId).change();
        }
    }

    $(document).on('click', '#button-transport', function() {
        let transId = $('#poi_trans_by').val();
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
    loadSelectDeliveryLocation('poi_del_at', customerJsonData, 'leg_id', 'leg_name');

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
        $('#poi_del_at').select2({
            dropdownParent: $('.page-wrapper'),
        });
    }
    // ******************************************************* add items / remove items *********************************************************************************
    let idForItem = 1;


    function addItems() {
        output = ` <div class="row txn-po-line g-1" id="row${idForItem}">
                        <div class="col-lg-2 col-md-6 col-6">
                            <label class="form-label mb-0 small d-lg-none"><span class="txn-po-line-no">${idForItem}.</span>Article</label>
                            <div class="input-group txn-quick-add-select">
                                <select class="select2 form-control poit_article" data-id='${idForItem}' id="poit_article${idForItem}">
                                </select>
                                <button type="button" class="btn btn-outline-secondary txn-quick-add-item" data-screen="po" data-mode="article" data-row="${idForItem}" title="Add article"><i class="bx bx-plus"></i></button>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 col-6">
                            <label class="form-label mb-0 small d-lg-none">Shade / Item</label>
                            <div class="input-group txn-quick-add-select">
                                <select class="select2 form-control poit_shade" data-id='${idForItem}' id="poit_shade${idForItem}">
                                </select>
                                <button type="button" class="btn btn-outline-secondary txn-quick-add-item" data-screen="po" data-mode="shade" data-row="${idForItem}" title="Add shade under selected article"><i class="bx bx-plus"></i></button>
                            </div>
                            <select class="form-control poit_item d-none" data-id='${idForItem}' name="poit_item[]" id="poit_item${idForItem}" required="">
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-4 col-4">
                            <label class="form-label mb-0 small d-lg-none">Qty</label>
                            <input class="form-control poit_qty" type="number" step="0.001" data-id='${idForItem}' name="poit_qty[]" id="poit_qty${idForItem}" placeholder="Qty" required="">
                        </div>
                        <div class="col-lg-1 col-md-4 col-4">
                            <label class="form-label mb-0 small d-lg-none">Unit</label>
                            <div class="select-wrapper">
                                <select class="select2 form-control poit_unit" data-id='${idForItem}' name="poit_unit[]" id="poit_unit${idForItem}" required="">
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-4 col-4">
                            <label class="form-label mb-0 small d-lg-none">Rate</label>
                            <input class="form-control poit_rate" type="number" step="0.01" data-id='${idForItem}' name="poit_rate[]" id="poit_rate${idForItem}" placeholder="Rate" required="">
                        </div>
                        <div class="col-lg-2 col-md-6 col-6">
                            <label class="form-label mb-0 small d-lg-none">Amount</label>
                            <input class="form-control itemAmt" type="number" step="0.01" data-id='${idForItem}' name="itemAmt[]" id="itemAmt${idForItem}" placeholder="Amount" required="">
                        </div>
                        <div class="col-lg-2 col-md-6 col-6">
                            <label class="form-label mb-0 small d-lg-none">Remark</label>
                            <input class="form-control poit_remark" type="text" data-id='${idForItem}' name="poit_remark[]" id="poit_remark${idForItem}" placeholder="Remark">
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
        if (typeof TxnQuickAddItem !== 'undefined') {
            TxnQuickAddItem.applyVisibility();
        }
        idForItem++;
    }

    function loadUnitListToSelect(id) {
        var $select = $('#poit_unit' + id);
        $select.html('');
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function loadItemListSelect(id) {
        var $select = $('#poit_item' + id);
        var keepId = $select.val();
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson || [], function(index, value) {
            var label = (typeof ArticleShadePicker !== 'undefined')
                ? ArticleShadePicker.itemLabel(value)
                : ((typeof itemCodeDisplay === 'function' ? itemCodeDisplay(value) : addLeadingZero(value.item_id)) + '- ' + value.item_name);
            $select.append($("<option></option>").attr("value", value.item_id).text(label));
        });
        if (typeof ArticleShadePicker === 'undefined') {
            $select.removeClass('d-none');
            $select.select2({ dropdownParent: $('.page-wrapper') });
            return;
        }
        poArticleShadePickers[id] = ArticleShadePicker.bind({
            articleSelect: '#poit_article' + id,
            shadeSelect: '#poit_shade' + id,
            itemSelect: '#poit_item' + id,
            itemList: itemListJson || [],
            parentArticles: parentArticlesJson || [],
            dropdownParent: $('.page-wrapper'),
            hideItemSelect: true,
            onItemSelected: function () {}
        });
        if (keepId && poArticleShadePickers[id]) {
            poArticleShadePickers[id].setByItemId(keepId);
        }
    }

    function loadGstOptionToSelect() {
        var $select = $('#poi_gst_per');
        $select.html('');
        $.each(gstListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.tgl_gst_per).text(value.tgl_gst_per));
        });
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $select.val(foundData.tgl_gst_per).change();
    }
    $(document).on('change', '.poit_item', function() {
        var rowId = $(this).attr('data-id');
        var itemIdSelected = $('#poit_item' + rowId).val();
        const findItemData = (itemListJson || []).find(da => da.item_id == itemIdSelected);
        if (findItemData) {
            $('#poit_unit' + rowId).val(findItemData.item_unit).change();
        }
    })
    $(document).on('change', '.poit_unit', function() {
        var rowId = $(this).attr('data-id');
        var unitIdSelected = $('#poit_unit' + rowId).val();
        console.log(unitIdSelected);
        // check unit details
        const findUnitData = unitListJson.find(da => da.munId == unitIdSelected);
        if (findUnitData) {
            $('#poit_qty' + rowId).prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
        }
    })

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
        // Get all .itemAmt values and sum them as #poi_item_total
        let itemAmtTotal = 0;
        $('.itemAmt').each(function() {
            itemAmtTotal += parseFloat($(this).val()) || 0;
        });
        $('#poi_item_total').val(itemAmtTotal.toFixed(2));

        // Get the discount amount #poi_discount_amt
        const discountAmt = parseFloat($('#poi_discount_amt').val()) || 0;
        const poi_net_total = parseFloat(itemAmtTotal) - parseFloat(discountAmt);
        $('#poi_net_total').val(poi_net_total.toFixed(2));

         // Get the freight #poi_frieght and additional amount #poi_additional
         const freightAmt = parseFloat($('#poi_frieght').val()) || 0;
        const additionalAmt = parseFloat($('#poi_additional').val()) || 0;
        const net_total = poi_net_total + freightAmt + additionalAmt;

        // Calculate the GST amount based on (itemAmtTotal - discountAmt)
        const gstPercentage = parseFloat($('#poi_gst_per').val()) || 0;
        const gstAmt = ((net_total ) * gstPercentage * 0.01);
        $('#poi_gst_amt').val(gstAmt.toFixed(2));

       

        // Calculate the net amount
        const netAmt = (net_total) + gstAmt;
        $('#poi_net_amt').val(netAmt.toFixed(2));

        // Check if the rounding checkbox is checked (#poi_round_status)
        const isRoundChecked = $('#poi_round_status').is(':checked');

        let finalTotal = netAmt;
        let roundAmt = 0;

        if (isRoundChecked) {
            finalTotal = Math.round(netAmt);
            roundAmt = finalTotal - netAmt; // Calculate the difference for rounding adjustment
        }

        // Set the round amount #poi_round_amt and the final total #poi_total
        $('#poi_round_amt').val(roundAmt.toFixed(2));
        $('#poi_total').val(finalTotal.toFixed(2));
        console.log(finalTotal);
    }

    $(document).on('change blur keyup keydown', '.poit_item,#poi_item_total,#poi_gst_per,#poi_frieght,#poi_additional,#poi_round_status,#poi_total', function() {
        calculateInvoiceData();
    })
    $(document).on('blur keyup', '#poi_discount_amt', function() {
        let itemAmtTotal = parseFloat($('#poi_item_total').val()) || 0;
        let discountAmtCal = parseFloat($('#poi_discount_amt').val()) || 0;

        // Calculate discount percentage based on item amount total and discount amount
        let disc_per = (discountAmtCal / itemAmtTotal) * 100;
        $('#poi_discount_per').val(disc_per.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    $(document).on('blur keyup', '#poi_discount_per', function() {
        let itemAmtTotal = parseFloat($('#poi_item_total').val()) || 0;
        let discountPercentage = parseFloat($('#poi_discount_per').val()) || 0;

        // Calculate the discount amount based on item total and discount percentage
        let discountAmtCal = (discountPercentage / 100) * itemAmtTotal;
        $('#poi_discount_amt').val(discountAmtCal.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    //                     <button type="submit" data-sub-type="sendMail" class="btn btn-primary btn-sm sendMail submitForm">Save & Send Mail</button>
    $(document).on('blur keyup', '#agent_discount_amt', function() {
        let itemAmtTotal = parseFloat($('#poi_item_total').val()) || 0;
        let discountAmtCal = parseFloat($('#agent_discount_amt').val()) || 0;

        // Calculate discount percentage based on item amount total and discount amount
        let disc_per = (discountAmtCal / itemAmtTotal) * 100;
        $('#agent_discount_per').val(disc_per.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });
    $(document).on('blur keyup', '#agent_discount_per', function() {
        let itemAmtTotal = parseFloat($('#poi_item_total').val()) || 0;
        let discountPercentage = parseFloat($('#agent_discount_per').val()) || 0;

        // Calculate the discount amount based on item total and discount percentage
        let discountAmtCal = (discountPercentage / 100) * itemAmtTotal;
        $('#agent_discount_amt').val(discountAmtCal.toFixed(2));

        // Call the calculateInvoiceData function to update values
        calculateInvoiceData();
    });

    let saveBtnPo = ` <button type="submit"  data-sub="save" data-sub-type="saveInvoice" class="btn btn-primary btn-sm saveInvoice submitForm">SAVE</button>
                     <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">SAVE & PRINT</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">NEW</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">CLOSE</button>
                    `;

    // ------------------- Submite Po Invoice Form
    $(document).on('click', '.submitForm', function() {
        let subType = $(this).attr('data-sub-type'); // Get the type of action

        // Attach subType to form data-sub-type attribute to access it in submit function
        $("form#invoiceForm").attr("data-sub-type", subType);
    });

    $("form#invoiceForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        // Primary with shades must not be posted as the PO line item
        var shadeBlocked = false;
        $('.poit_item').each(function () {
            var rowId = $(this).attr('data-id');
            var picker = poArticleShadePickers[rowId];
            if (picker && typeof picker.needsShadeSelection === 'function' && picker.needsShadeSelection()) {
                shadeBlocked = true;
                return false;
            }
        });
        if (shadeBlocked) {
            showNotification('Select a shade under the primary article for each PO line.', 'danger');
            return;
        }

        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var formData = $(this).serialize(); // Serialize form data as a query string

        // Get the value of the rounding checkbox (1 if checked, 0 if unchecked)
        var roundOffValue = $('#poi_round_status').is(':checked') ? 1 : 0;

        var poi_added_by = $('#user_id').val(); // Get CSRF token value
        var poi_shop_id_enter = $('#labId').val(); // Get CSRF token value

        // Append the roundOff value to the serialized data
        formData += '&poi_round_status=' + roundOffValue;
        formData += '&poi_added_by=' + poi_added_by;
        formData += '&poi_shop_id=' + poi_shop_id_enter;

        // Determine the URL based on data-sub attribute
        var url = $('.saveInvoice').attr("data-sub") === "save" ? "savePoDataAjax" : "updatePoDataAjax";
        var msg = $('.saveInvoice').attr("data-sub") === "save" ? "PO Added" : "PO Updated";
        $('.saveInvoice').attr("data-sub") === "save" ? "" : formData += '&poId=' + $('.updateInvoice').attr('data-poId');

        // Add spinner to save button and disable it
        $('.saveInvoice').html(spinner).prop('disabled', true);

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
                    showNotification(response.msg || 'Unable to save PO', 'danger');
                    $('.saveInvoice').html(msg.indexOf('Updated') >= 0 || $('.saveInvoice').attr('data-sub') === 'update' ? 'Update' : 'SAVE').prop('disabled', false);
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
                }
                refreshPoForm();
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
                $('#print' + invoiceId).html('<i class="bx bx-printer"></i>').prop('disabled',false);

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

    // Function to handle mailing
    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        $.ajax({
            url: '/poMail',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
                date : today,
                userId : loggedUserId
            },
            success: function(data) {
                showNotification(
                    data.msg,
                    "success"
                );
                $('#mail' + poId).html("<i class='bx bx-envelope'></i>").prop('disabled',true);

            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    //  function to refresh form 
    function refreshPoForm() {

        updateStatus = 0;
        getInvoiceNo();
        $("form#invoiceForm")[0].reset();
        idForItem = 1;
        $("#items").html('')
        $('.select2').change();
        const foundData = gstListJson.find(da => da.tgl_default == 1);
        $('#poi_gst_per').val(foundData.tgl_gst_per).change();
        appendItem();
        $('#actionBtn').html(saveBtnPo);
        $('#rejectionDiv').html('');

    }
    $(document).on('click', '.newInvoice', function() {
        refreshPoForm();
    });

    // ----------------------------- PO List to view
    let poListJson;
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
        $.ajax({
            url: 'getListOfPoAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                poListJson = response;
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
            let editBtnPo = `<button type="button" data-poId="${value.poi_id}" id="edit${value.poi_id}" class="btn btn-sm btn-primary editBtnPo" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnPo = `<button type="button" data-poId="${value.poi_id}" id="print${value.poi_id}" class="btn btn-sm btn-primary printBtnPo" data-id="1"><i class="bx bx-printer"></i></button>`;
            let mailBtnPo = `<button type="button" data-poId="${value.poi_id}" id="mail${value.poi_id}" class="btn btn-sm btn-primary mailBtnPo" data-id="1"><i class='bx bx-envelope'></i></button>`;
            // let mailBtnPo = '';
            // var actBtnPo = value.poi_status == 0 ? editBtnPo + deleteBtnPo : value.poi_status == 1 ? editBtnPo + deleteBtnPo : printBtnPo;
            var actBtnPo =
                (accessType >= 4 && (value.poi_status == 0 || value.poi_status == 2) ? `${editBtnPo} ${deleteBtnPo} ` : accessType >= 4 && (value.poi_status == 2) ? `${printBtnPo}` :
                    accessType >= 3 && (value.poi_status == 0 || value.poi_status == 2) ? `${editBtnPo} ${deleteBtnPo}` :
                    accessType >= 3 && (value.poi_status == 1 || value.poi_status >= 3) ? `${printBtnPo} ${mailBtnPo}` :
                    accessType >= 1 && (value.poi_status == 1 || value.poi_status >= 3) ? printBtnPo : "-");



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
        if (confirm('Are you sure do you want to delete PO?')) {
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
                    loadListOfPo()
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
    $(document).on('click', '.editBtnPo', function() {
        let poId = $(this).attr('data-poId');
        getPoDataToEdit(poId);
    })

    $(document).on('click', '.printBtnPo', function() {
        let poId = $(this).attr('data-poId');
        $('#print' + poId).html(spinner).prop('disabled',true);
        printInvoice(poId)

    })

    $(document).on('click', '.mailBtnPo', function() {
        let poId = $(this).attr('data-poId');
        $('#mail' + poId).html(spinner).prop('disabled',true);
        mailInvoice(poId); // Trigger mail function

    })

    function getPoDataToEdit(poId) {
        $('#edit' + poId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getPODetailToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poId: poId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + poId).html('<i class="bx bx-pencil"></i>');
                loadPoDataToEdit(response);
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

    function loadPoDataToEdit(response) {
        // load Item Data
        idForItem = 1;
        $("#items").html('')
        $('#rejectionDiv').html('');
        $.each(response.poItemData, function(ind, val) {
            appendItem();
            var cnt = idForItem - 1;
            if (poArticleShadePickers[cnt]) {
                poArticleShadePickers[cnt].setByItemId(val.poit_item);
            } else {
                $('#poit_item' + cnt).val(val.poit_item).change();
            }
            $('#poit_qty' + cnt).val(val.poit_qty);
            $('#poit_unit' + cnt).val(val.poit_unit).change();
            $('#poit_rate' + cnt).val(val.poit_rate).change();
            $('#poit_remark' + cnt).val(val.poit_remark);
        })
        // load Invoice Data
        var poId;
        $.each(response.poInvoiceData, function(key, value) {
            if (key == 'poi_id') {
                poId = value;
            }
            if (key == 'poi_round_status') {
                value == 1 ? $("#" + key).prop("checked", true) : $("#" + key).prop("checked", false); // update condition to check the check box if value is 1 or else uncheck 
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
            if (key == 'poi_agent' && value == 0) {
                $('#poi_agent').val('');
            }

        });
        // $('#agent_discount_per').val(response.agentData.agent_per);
        // $('#agent_discount_amt').val(response.agentData.amount);
        // <button type="submit" data-sub-type="sendMail" class="btn btn-primary btn-sm sendMail submitForm">Save & Send Mail</button>

        let updateBtnPo = ` <button type="submit" data-poId="${poId}"  data-sub="update" data-sub-type="updateInvoice" class="btn btn-warning btn-sm updateInvoice saveInvoice submitForm">Update</button>
                    <button type="submit" data-sub-type="printInvoice" class="btn btn-primary btn-sm printInvoice submitForm">Save & Print</button>
                    <button type="button" data-sub-type="newInvoice" class="btn btn-primary btn-sm newInvoice">New</button>
                    <button type="button" data-sub-type="close" class="btn btn-primary btn-sm close">Close</button>
                    `;
        $('#actionBtn').html(updateBtnPo);
        let remCnt = 1;
        let rejectRemarkHtml = '';
        $.each(response.poRejectedData, function(index, value) {
            rejectRemarkHtml += `${remCnt}) <b>Remark </b>: ${value.prac_rejected_remark}`;
            remCnt++;
        });
        $('#rejectionDiv').html(rejectRemarkHtml);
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
            WorkflowForm.applyForm('po', '.page-content');
        }
    });
</script>