<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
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
                                            <th>Process</th>
                                            <th>Company</th>
                                            <th>Transporter</th>
                                            <th>Vehicle No</th>
                                            <th>Entry By</th>
                                            <th>Status</th>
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
<!-- process_outward_item_leval`(`po_poil_id`, `po_poil_roll_id`, `po_poil_remark -->
<!-- `process_outward_invoice_level`(`poil_id`, `poil_shop_id`, `poil_tnx_type`, `poil_tnx_inc_no`, `poil_tnx_no`, `poil_date`, `poil_supplier`, `poil_process`, `poil_by`, `poil_remark`, `poil_status`, `poil_time_stamp`, `poil_rec_by`, `poil_rec_date`, `poil_rec_remark`, `poil_rec_time_stamp`, `poil_transporter`, `poil_vehicle_no`) -->
<div class="page-wrapper">
    <div class="page-content">
        <form id="invoiceForm" class="needs-validation">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button" class="btn btn-primary btn-sm listPos modal-trigger"><i class="fadeIn animated bx bx-list-ul"></i>ProcessOutward List</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="poil_tnx_type" name="poil_tnx_type">
                                <?php
                                if (!empty($tnxData)) {
                                    foreach ($tnxData as $tnxDa) {
                                        echo '<option value="' . $tnxDa->tnx_id . '">' . $tnxDa->tnx_format_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poil_tnx_no" class="form-label my-0">Process Outward No *</label>
                            <input type="text" class="form-control" id="poil_tnx_no" name="poil_tnx_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poil_date" class="form-label my-0">Process Outward Date *</label>
                            <input type="date" class="form-control" id="poil_date" value="<?php echo date('Y-m-d'); ?>" name="poil_date" required="">
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poil_process" class="form-label my-0">Process Type *</label>
                            <select class="form-control" id="poil_process" name="poil_process" required="">
                                <?php
                                if (!empty($processListData)) {
                                    foreach ($processListData as $process) {
                                        echo '<option value="' . $process->process_id . '">' . $process->process_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poil_supplier" class="form-label my-0">Process Outward Company *</label>
                            <select class="form-control" id="poil_supplier" name="poil_supplier" required="">
                                <?php
                                if (!empty($ledgerListData)) {
                                    foreach ($ledgerListData as $ledger) {
                                        echo '<option value="' . $ledger->leg_id . '">' . $ledger->leg_id .'-' . $ledger->tlc_short_code .'-'. $ledger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="poil_transporter" class="form-label my-0">Transporter *</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="poil_transporter" name="poil_transporter" style="height:38px;" required>
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-secondary" style="padding: 5px !important;" type="button" id="button-transport"><i class="fadeIn animated bx bx-bus"></i></button>
                            </div>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="vehicle_no" class="form-label my-0">Vehicle No</label>
                            <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" placeholder="Vehicle No">
                        </div>
                        <div class="px-1 col-lg-4 col-md-6 col-sm-6">
                            <label for="poil_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="poil_remark" name="poil_remark" placeholder="Remark">
                        </div>


                    </div>
                    <!-- Item Level Data Starts -->
                    <hr style="margin: 7px -16px;">
                    <div class="row" style="    justify-content: flex-end;" id="items">
                        <div class="col-3">
                            <select class="form-control select2" name="mat_id" id="mat_id" style="width: 100%;"></select>
                            <!-- </div> -->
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
<!-- Roll Details Section -->

<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_transport.js"></script>
<script>
    // $(document).ready(function() {
    // Call the function to get the invoice number------------------------------------------
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let updateStatus = 0; // not updated, if 1 then updating
    let rollSuffix, rollIncNo, rollNoToInc;
    let invoiceJsonData, itemJsonData, rollJsonData, modifiedRollJsonData;
    let poilID;
    let itemTotal;
    var labId = $('#labId').val();

    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>
   <button type="submit" class="btn btn-sm btn-primary submitAndPrint" data-submit="save">Save And Print</button>`;

    $("#submitBtnpostion").empty().append(saveBtns);

  
    // ----------------------
    getInvoiceNoProcessOutward();
    $(document).on('change', '#poil_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNoProcessOutward();
        }
    })

    function getInvoiceNoProcessOutward() {
        let tnxType = $('#poil_tnx_type').val();
        $.ajax({
            url: '/processOutwardInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#poil_tnx_no').val(data.poNo);
                validateInput();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    // get user data list-----------------------------------------------------
    // const today = new Date().toISOString().split('T')[0];
    let itemListJson, hsnListJson, unitListJson, gstListJson, poStatusArray, stockArray, packArray, inwardStatusArray;
    loadMasterData();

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
                loadMaterialListToSelect();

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

    //  Manage Transport -------------------------------

    function transTableLoad() {
        let tansId = $('#poil_transporter').val();
        loadSelectTransport('poil_transporter', transJsonData, 'trans_id', 'trans_comp_name')
        $('#poil_transporter').select2({
            dropdownParent: $('.page-wrapper'),
        });
        if (tansId != '') {
            $('#poil_transporter').val(tansId).change();
        }
    }

    $(document).on('click', '#button-transport', function() {
        let transId = $('#poil_transporter').val();
        if (transId) {
            loadTransportDataUpdate(transId);
        } else {
            // Add
            resetForm("#transportModalForm", '#button-transport');
            addSubmitBtn("#transportModalSubmitBtn", saveBtn);
            $("#transportModal").modal("show");
        }
    })

    // ================================================== ProcessOutward Entry
    $('#rollContainerAdded').html('Please Select Item.');
    $('#rollContainerStocked').html('Please Select Item.');

    function refreshManageRollForm() {
        $("form#invoiceForm")[0].reset();
        getInvoiceNoProcessOutward();
        $('#poil_transporter').val('').change();
        $('#rollContainerAdded').html('Please Select Item.');
        $('#rollContainerStocked').html('Please Select Item.');
        $("#submitBtnpostion").empty().append(saveBtns);

    }


    $(document).on('change', '.select2', function() {
        validateInput()
    })

    function validateInput() {
        const requiredFields = [
            '#poil_tnx_type',
            '#poil_tnx_no',
            '#poil_date',
            '#poil_transporter',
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


    function loadMaterialListToSelect() {
        var $select = $('#mat_id');
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(addLeadingZero(value.item_id) + '- ' + value.item_name + ' - ' + value.stockQty + '(' + value.countQty + ')'));
        });
        $select.select2({
            dropdownParent: $('#invoiceForm'),
        })
    }


    $(document).on('change', '#poil_supplier', function() {
        var shopId = $('#poil_supplier').val();
        if (shopId == labId) {
            showNotification("Please select different shop", 'warning');
            $('#poil_supplier').val('').change();
            return false;
        }

    })
    $('#poil_supplier').select2({
            dropdownParent: $('#invoiceForm'),
        })

    $(document).on('change', '#mat_id', function() {
        var itemIdSelected = $('#mat_id').val();
        // check unit 
        const findItemData = itemListJson.find(da => da.item_id == itemIdSelected);
        getStockOfSelectedItem(itemIdSelected);
    })
    var itemAddedToChallan = [];
    var itemInStock = [];

    function getStockOfSelectedItem(itemIdSelected) {
        $('#rollContainerAdded').html(spinner + " - Checking Data");
        $('#rollContainerStocked').html(spinner + " - Getting Stock Details");
        $.ajax({
            url: 'getStockOfSelectedItemDataAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: poilID,
                itemIdSelected: itemIdSelected,
                shopId: labId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(data) {
                itemInStock = data.stockPcs;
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

    $(document).on('click', '.btn-refresh', function() {
        refreshManageRollForm();
    });

    function checkAlreadyAddedPCsToAddedStockArray() {
        itemAddedToChallan.forEach(addedItem => {
            itemInStock = itemInStock.filter(stockItem => stockItem.roll_id !== addedItem.roll_id);
        });
        appendItemDataToModal();
    }

    // Temporary object to store input values
    let rollLocationValues = {};

    function storeInputValues() {

        $(".roll_remark").each(function() {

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
            console.log('Storing value for ID:', id, value);
            $(`#${id}, [data-itemid='${id}']`).val(value);
        });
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
                        <button type="button" class="btn btn-sm btn-danger removeRollFromItem" data-rollid="${item.roll_id}">
                            <i class="fadeIn animated bx bx-minus-circle"></i>
                        </button>
                    </td>
                    <td> ${cntA}) ${item.roll_no}</td>
                    <td> ${addLeadingZero(item.roll_mat_id)} </td>
                    <td> ${item.roll_qty} ${item.uni_name || 'N/A'}</td>
                    <td> ${item.roll_hsn}</td>
                    <td> <u>${item.roll_location}</u></td>
                    <td> <input type="text" class="form-control roll_remark" data-itemid="${item.roll_id}"  id="${item.roll_id}" name="po_poil_remark[]" value="${item.po_poil_remark || '' }" placeholder="Remark"></td>
</u></td>
                </tr>`;
                cntA++;
            });
        } else {
            addedHtml = 'No items added.';
        }


        // Render items in stock
        if (itemInStock && itemInStock.length > 0) {
            let cnt = 1;
            let stk_date = '';
            itemInStock.forEach(item => {

                const sampleBadge = item.roll_sample == 1 ? `<span class="badge bg-primary text-dark sampleToCut" data-rollid="${item.roll_id}">S</span>` : '';
                if (stk_date != item.roll_stk_date) {
                    stockHtml += `<tr class="text-center" >
                                    <td style="background-color: lightgray;" colspan="6">${item.leg_name} - ${convertDateFormat(item.roll_stk_date)}</td>
                                </tr>`

                    stk_date = item.roll_stk_date
                }
                stockHtml += `<tr>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning addRollToItem" data-rollid="${item.roll_id}">
                            <i class="fadeIn animated bx bx-plus-circle"></i>
                        </button> 
                    </td>
                    <td> ${cnt}) ${item.roll_no}</td>
                    <td> ${addLeadingZero(item.roll_mat_id)} </td>
                    <td> ${item.roll_qty} ${item.uni_name || 'N/A'}</td>
                    <td> ${item.roll_fold_len || ''}</td>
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
                <th><a href="#" class="sort" data-sort="thl_hsn" data-table="added">HSN</a></th>
                <th><a href="#" class="sort" data-sort="roll_location" data-table="added">Location</a></th>
                <th><a href="#" class="sort" data-sort="po_poil_remark" data-table="added">Roll Remark</a></th>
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
        restoreInputValues();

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



    $(document).on('click', '.addRollToItem', function(e) {
        e.preventDefault();
        let rollId = $(this).attr('data-rollid'); // Fetch the roll ID from the clicked button
        console.log("Roll add:", rollId);
        storeInputValues()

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

    function loadProcessOutwardDataToEdit(invoiceJsonData, itemJsonData) {

        let updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-poilID = "${invoiceJsonData.poil_id} "data-submit="Update">Update</button>
   <button type="submit" class="btn btn-sm btn-primary submitAndPrint" data-submit="save" >Update And Print</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);


        $('#poil_tnx_no').val(invoiceJsonData.poil_tnx_no);
        $('#poil_date').val(invoiceJsonData.poil_date);
        $('#poil_remark').val(invoiceJsonData.poil_remark);
        $('#vehicle_no').val(invoiceJsonData.poil_vehicle_no);
        $('#poil_supplier').val(invoiceJsonData.poil_supplier).change();
        $('#poil_process').val(invoiceJsonData.poil_process).change();
        $('#poil_tnx_type').val(invoiceJsonData.poil_tnx_type).change();
        $('#poil_transporter').val(invoiceJsonData.poil_transporter).change();

        itemAddedToChallan = itemJsonData || [];
        itemInStock = [];
        appendItemDataToModal()
    }

    // Remove functionality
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
            // itemInStock.push(selectedRoll);

            // Re-render the UI
            appendItemDataToModal();
        } else {
            showNotification("Roll not found in added items!", "error");
        }
    });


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
            // Add New Roll to Proforma Invoice
            url = '/processOutwardRollsAjax'; // Adjust the URL as needed
            formData = $('#invoiceForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + labId;
        } else {
            var poilID = $('.itemSubmitBtn').attr('data-poilID');
            url = '/updateProcessOutwardRollsAjax';
            formData = $('#invoiceForm').serialize() + '&poilID=' + poilID + '&loggedUserId=' + loggedUserId + '&labId=' + labId;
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
                    poilID = data.poilID;
                    refreshManageRollForm()
                    itemAddedToChallan = [];
                    // $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                    $("#submitBtnpostion").empty().append(saveBtns);

                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                // $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                $("#submitBtnpostion").empty().append(saveBtns);

            }
        });
    }

    // Function to handle printing
    function printInvoice(Id) {
        $.ajax({
            url: '/processOutPrint', // Use determined URL
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                ID: Id,
            },
            success: function(data) {
                PrintElem(data);
                $('#print' + Id).html('<i class="bx bx-printer"></i>');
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
    // Function to handle mailing
    function mailInvoice(invoiceId) {
        console.log("Mailing invoice:", invoiceId);
        // Add your mail logic here
    }

    //  function to refresh form 
    function refreshProformaForm() {
        getInvoiceNoProcessOutward();
        $("form#invoiceForm")[0].reset();
        $('#invoiceForm .select2').not('#poil_tnx_type').val('').change();

    }
    // $(document).on('click', '.itemSubmitBtn', function() {
    //     refreshProformaForm();
    // });

    // ----------------------------- Quotation List to view
    $(document).on('click', '.listPos', function() {
        console.log("working");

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
            url: 'getListProcessOutwardRollsAjax', // Use determined URL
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
        result = searchText == '' ? purchaseListJson : purchaseListJson.filter(el => el.poil_tnx_no.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.poil_id}" id="delete${value.poil_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.poil_id}" id="edit${value.poil_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnProforma = `<button type="button" data-inwId="${value.poil_id}" id="print${value.poil_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.poil_status == 0 ? editBtnProforma + deleteBtnProforma : value.poil_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            var actBtnPo =
                (accessType >= 4 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 3 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 1 ? printBtnProforma : "-");

            var tranferStaus = value.poil_status == 1 ? 'Accepted' : 'In Transit';


            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.poil_tnx_no}</td>
                                <td>${value.poil_date}</td>
                                <td>${value.process_name}</td>
                                <td>${value.leg_name}</td>
                                <td>${value.trans_comp_name}</td>
                                <td>${value.poil_vehicle_no}</td>
                                <td>${value.userFirstName}</td>
                                <td>${tranferStaus}</td>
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
        if (confirm('Are you sure do you want to delete ProcessOutward entry?')) {
            deleteProforma(inwId)
        }
    })

    function deleteProforma(poil_id) {
        $('#delete' + poil_id).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteProcessOutwardAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poil_id: poil_id,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + poil_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                purchaseListJson = response.transferList;
                if (response.status == 200) {
                    loadListOfProformaEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + poil_id).html(spinner);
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

    function getProformaDataToEdit(poil_id) {
        $('#edit' + poil_id).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getProcessOutwardRollsDetailsToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                poil_id: poil_id
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                $('#edit' + poil_id).html('<i class="bx bx-pencil"></i>');
                invoiceJsonData = data.invoiceData;
                itemJsonData = data.itemData;
                loadProcessOutwardDataToEdit(invoiceJsonData, itemJsonData)
                // loadProformaDataToEdit();
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + poil_id).html(spinner).prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
</script>