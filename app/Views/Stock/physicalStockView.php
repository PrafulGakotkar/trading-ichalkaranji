<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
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
<div class="modal fade" id="poDetailsModal" tabindex="-1" aria-labelledby="poDetailsModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">PO Detail Data
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="px-4">

            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostionFromPo"></span>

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
                                            <td colspan='5'>
                                                <input class="form-control" type="text" name="searchText"
                                                    id="searchText"
                                                    placeholder="Search PO No/ Client Name from Loaded List.....">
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
                                            <th>Pcs No</th>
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

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                        aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button"
                            class="btn btn-primary btn-sm listPos modal-trigger"><i
                                class="fadeIn animated bx bx-list-ul"></i> List Physical Stock
                        </button></c>
                </h4>
            </div>
            <div class="card-body">
                <form id="invoiceForm" class="needs-validation">
                    <div class="row">
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="ps_tnx_type" name="ps_tnx_type">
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
                            <label for="ps_no" class="form-label my-0">Physical Stock No *</label>
                            <input type="text" class="form-control" id="ps_no" name="ps_no" required="" readonly>
                        </div>
                        <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                            <label for="ps_date" class="form-label my-0">Physical Stock Date *</label>
                            <input type="date" class="form-control" id="ps_date" value="<?php echo date('Y-m-d'); ?>"
                                name="ps_date" required="">
                        </div>
                        <div class="px-1 col-lg-6 col-md-6 col-sm-6">
                            <label for="ps_remark" class="form-label my-0">Remark</label>
                            <input type="text" class="form-control" id="ps_remark" name="ps_remark"
                                placeholder="Remark">
                        </div>
                    </div>
                </form>
                <!-- Item Level Data Starts -->
                <hr style="margin: 7px -16px;">
                <form id="addNewRolls" class="modal-content">
                    <div class="row">
                        <h6 class="modal-title">Add Physical Stock
                        </h6>
                    </div>
                    <div class="px-4">
                        <div class="row">
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_article_id" class="form-label my-0">Article *</label>
                                <select class="form-control select2" id="psi_article_id" style="width: 100%;" required></select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_shade_id" class="form-label my-0">Shade</label>
                                <select class="form-control select2" id="psi_shade_id" style="width: 100%;"></select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6 d-none">
                                <label for="psi_mat_id" class="form-label my-0">Item /Material *</label>
                                <select class="form-control" name="psi_mat_id" id="psi_mat_id"></select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_stock_type" class="form-label my-0">Stock Type *</label>
                                <select class="form-control select2" name="psi_stock_type" id="psi_stock_type" required>
                                    <option value="f">Fresh Stock</option>
                                    <option value="s">Stocked Stock</option>
                                </select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_roll_lump" class="form-label my-0">Packing *</label>
                                <select class="form-control select2" name="psi_roll_lump" id="psi_roll_lump" required>
                                    <option value="r">Roll</option>
                                    <option value="l">Lump</option>
                                </select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_hsn" class="form-label my-0">HSN *</label>
                                <select type="number" class="form-control psi_hsn" id="psi_hsn" name="psi_hsn"
                                    placeholder="Quantity" required=""></select>
                            </div>
                            <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                                <label for="psi_no_pcs" class="form-label my-0">Pcs Count *</label>
                                <input type="number" class="form-control" id="psi_no_pcs" name="psi_no_pcs"
                                    placeholder="No Of Pcs" min="1" step="1" required="">
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_qty" class="form-label my-0">Qty *</label>
                                <input type="number" class="form-control" id="psi_qty" name="psi_qty"
                                    placeholder="Quantity" required="">
                            </div>
                            <div class="px-1 col-lg-2 col-sm-6 col-md-6">
                                <label for="psi_unit" class="form-label my-0">Unit *</label>
                                <select class="form-control psi_unit" name="psi_unit" id="psi_unit" required="">
                                </select>
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_rate" class="form-label my-0">Rate *</label>
                                <input type="number" min="0" class="form-control" id="psi_rate" name="psi_rate"
                                    placeholder="Rate" required="">
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_net_wt" class="form-label my-0">Net Wt</label>
                                <input type="text" class="form-control" id="psi_net_wt" name="psi_net_wt"
                                    placeholder="Net Weight In Kg">
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_gross_wt" class="form-label my-0">Gross Wet</label>
                                <input type="text" class="form-control" id="psi_gross_wt" name="psi_gross_wt"
                                    placeholder="Gross Weight in Kg">
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="common_location" class="form-label my-0">Common Location</label>
                                <input type="text" class="form-control roll_location_comm" id="common_location" name="common_location" placeholder="Common Rack Location">
                            </div>
                            <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                <label for="psi_remark" class="form-label my-0">Remark</label>
                                <input type="text" class="form-control" id="psi_remark" name="psi_remark"
                                    placeholder="Remark">
                            </div>
                        </div>
                        <hr style="margin: 7px -16px;">
                        <div class="row" id="rollContainer">

                        </div>
                    </div>
                    <div class="input-field col l12 s12">
                        <div class="modal-footer">
                            <span id="btnPositionPurchase"></span>

                            <button type="button" class="btn btn-sm btn-primary  newPurchaseAndRollEntry"
                                data-bs-dismiss="modal" aria-label="Close">Reset</button>
                        </div>
                    </div>
                </form>
                <hr style="margin: 7px -16px;">
                <div id="rejectionDiv"></div>
            </div>
        </div>
    </div>
</div>
<!-- Fabric Detail with Roll Modal  -->
<div class="modal fade" id="rollManageModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">

    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_hsn.js"></script>
<script src="pages_js\common\add_item.js"></script>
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
    let psId;
    let itemTotal;
    var labId = $('#labId').val();
    getInvoiceNo();

    $(document).on('click', '#closeItemModal', function(event) {
        $('#itemModal').hide();
        itemListJson = itemJsonData
        loadMaterialListToSelect();


    });

    // ----------------------
    $(document).on('change', '#ps_tnx_type', function() {
        if (updateStatus == 0) {
            getInvoiceNo();
        }
    })

    function getInvoiceNo() {
        let tnxType = $('#ps_tnx_type').val();
        $.ajax({
            url: '/getPhysicalStockInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#ps_no').val(data.poNo);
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

    // get user data list-----------------------------------------------------
    // const today = new Date().toISOString().split('T')[0];
    let itemListJson, parentArticlesJson = [], unitListJson, gstListJson, poStatusArray, stockArray, packArray, inwardStatusArray, hsnListJson,
        locationListArray;
    let physicalArticleShadePicker = null;
    loadMasterData();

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
                inwardStatusArray = data.inwardStatus;
                stockArray = data.stockArray;
                packArray = data.packArray;
                hsnListJson = data.hsnListArray;
                lodSelectsOptions()
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    getLocationData()

    function getLocationData() {
        return $.ajax({
            url: '/getLocationDataAjax',
            method: 'post',
            data: {
                labId: loggedShopId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                locationListArray = data.locationList;
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function lodSelectsOptions() {
        loadMaterialListToSelect();
        loadUnitListToSelect();
        loadHSNListToSelect();
    }



    // ================================================== Purchase Entry Functionality 
    function refreshManageRollForm() {
        $("form#addNewRolls")[0].reset();
        $("form#invoiceForm").find("input, select").not("#ps_tnx_type").val('').change();
        $('#rollContainer').html('');
        getInvoiceNo();

        modifiedRollJsonData = '';
    }
    let saveBtnPurchase =
        `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;

    $('#btnPositionPurchase').html(saveBtnPurchase);

    $(document).on('click', '.newPurchaseAndRollEntry', function() {
        refreshManageRollForm();
        $('#btnPositionPurchase').html(saveBtnPurchase);
    })

    $(document).on('change', '.select2', function() {
        validateInput()
    })

    function validateInput() {
        const requiredFields = [
            '#ps_tnx_type',
            '#ps_no',
            '#ps_date',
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
    //  -------------------------------- 
    function loadMaterialListToSelect() {
        var keepId = $('#psi_mat_id').val();
        if (typeof ArticleShadePicker === 'undefined') {
            var $select = $('#psi_mat_id');
            $select.html('');
            $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
            $.each(itemListJson || [], function(index, value) {
                var label = (typeof itemCodeDisplay === 'function')
                    ? itemCodeDisplay(value) + ' - ' + value.item_name
                    : addLeadingZero(value.item_id) + '- ' + value.item_name;
                $select.append($("<option></option>").attr("value", value.item_id).text(label));
            });
            $select.select2({ dropdownParent: $('#addNewRolls') });
            return;
        }
        physicalArticleShadePicker = ArticleShadePicker.bind({
            articleSelect: '#psi_article_id',
            shadeSelect: '#psi_shade_id',
            itemSelect: '#psi_mat_id',
            itemList: itemListJson || [],
            parentArticles: parentArticlesJson || [],
            dropdownParent: $('#addNewRolls'),
            onItemSelected: function () {
                $('#psi_mat_id').trigger('change');
            }
        });
        if (keepId && physicalArticleShadePicker) {
            physicalArticleShadePicker.setByItemId(keepId);
        }
    }

    function loadUnitListToSelect() {
        var $select = $('#psi_unit');
        $select.html('');
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function loadHSNListToSelect() {
        var $select = $('#psi_hsn');
        $select.html('');
        $.each(hsnListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.thl_hsn_id).text(value.thl_hsn));
        });
    }

    // Based on Material Selection or based on unit selection change the step of qty

    $(document).on('change', '#psi_mat_id', function() {
        var itemIdSelected = $('#psi_mat_id').val();
        // check unit 
        const findItemData = itemListJson.find(da => da.item_id == itemIdSelected);
        $('#psi_unit').val(findItemData.item_unit).change();
        $('#psi_hsn').val(findItemData.item_hsn).change();
    })
    $(document).on('change', '#psi_unit', function() {
        manageStepsOfQtyFiledAll();
    })
    let qtySteps = 0.01;

    function manageStepsOfQtyFiledAll() {
        var unitIdSelected = $('#psi_unit').val();
        // check unit details
        const findUnitData = unitListJson.find(da => da.munId == unitIdSelected);
        if (findUnitData) {
            qtySteps = findUnitData.uni_step;
            $('#psi_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
            $('.roll_qty').prop('step', findUnitData.uni_step).prop('min', findUnitData.uni_step);
        }
    }
    // Manage Rolls
    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data

    // Listen for changes in the #psi_no_pcs field
    $(document).on('blur change', '#psi_no_pcs', function() {
        storeInputValues()
        let noOfRolls = $('#psi_no_pcs').val();
        pcCount = 1;
        if (!rollNoToInc) {
            rollNoToInc = parseInt(rollIncNo);
        }
        let rollNoToIncRef = parseInt(rollNoToInc);
        // Save current data from the fields
        saveCurrentRollData();

        // Clear the container before updating
        $('#rollContainer').empty();
        $('#rollContainer').append(` <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2" style="display: flex;align-items: center;">Sr No)Pcs No</div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2 text-center">Qty</div>
        <div class="px-0 col-1 col-lg-2 col-sm-1 col-md-1 text-center">Net Wt</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Gross Wt</div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1 text-center">Fold Length</div>
        <div class="px-0 col-1 col-lg-2 col-sm-1 col-md-1 text-center">Location</div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2 text-center">Remark</div>`)
        // Append the new fields based on the current input value
        for (let i = 1; i <= noOfRolls; i++) {
            let pcNo = rollData[i] ? rollData[i].pcNo : rollSuffix +
                rollNoToIncRef; // Retrieve saved or empty value
            let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
            let pcSupRollNo = rollData[i] ? rollData[i].pcSupRollNo : ''; // Retrieve saved or empty value
            let roll_remark = rollData[i] ? rollData[i].roll_remark : ''; // Retrieve saved or empty value
            let roll_id = rollData[i] ? rollData[i].roll_id : ''; // Retrieve saved or empty value
            let roll_fold_len = rollData[i] ? rollData[i].roll_fold_len : ''; // Retrieve saved or empty value
            let roll_location = rollData[i] ? rollData[i].roll_location : ''; // Retrieve saved or empty value
            // Append the new roll field row
            $('#rollContainer').append(addRollNoField(pcCount, pcNo, pcQty, pcSupRollNo, roll_remark, roll_id,
                roll_location, roll_fold_len));
            pcCount++;
            rollNoToIncRef++;
            restoreInputValues()
        }
        sumPcsQtyTOItem();

    });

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

    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', pcQty = '', pcSupRollNo = '', roll_remark = '', roll_id = '',
        roll_location = '', roll_fold_len = '') {
        let rollRow = `
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2" style="display: flex;align-items: center;">
           ${pcCount}) <input type="text" class="form-control" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2">
            <input type="number" class="form-control roll_qty" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" data-id="${pcCount}" placeholder="Qty" required>
        </div>
        <div class="px-0 col-1 col-lg-2 col-sm-1 col-md-">
        <input type="text" class="form-control roll_net_wt" value="${pcSupRollNo}" name="roll_net_wt[]" id="roll_net_wt${pcCount}" placeholder="Net Weight">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1">
        <input type="text" class="form-control roll_gross_wt" value="${pcSupRollNo}" name="roll_gross_wt[]" id="roll_gross_wt${pcCount}" placeholder="Gross Weight">
        </div>
        <div class="px-0 col-1 col-lg-1 col-sm-1 col-md-1">
        <input type="text" class="form-control roll_fold_len" value="${roll_fold_len}" name="roll_fold_len[]" id="roll_fold_len${pcCount}" placeholder="Fold Length">
        </div>
        <div class="px-0 col-1 col-lg-2 col-sm-1 col-md-1 location-input">
              <input type="text" class="form-control roll_location roll_loc_com${roll_id}" name="roll_location[]" id="roll_location${roll_id}" value="${roll_location}" placeholder="Rack Location" required>    
        </div>  
        <div class="px-0 col-2 col-lg-2 col-sm-2 col-md-2">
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
        const decimalPlaces = qtySteps % 1 === 0 ? 0 : qtySteps.toString().split('.')[1].length;

        console.log(qtySteps);
        console.log(decimalPlaces);
        // Update the value of the #psi_qty field with the total quantity, formatted to the correct decimal places
        $('#psi_qty').val(totalQty.toFixed(decimalPlaces));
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
        // Update the value of the #psi_qty field with the total quantity, formatted to the correct decimal places
        $('#psi_gross_wt').val(totalQty.toFixed(decimalPlaces));
    }
    $(document).on('keyup', '.roll_net_wt', function() {
        sumRollNetWtItem();
    });

    function sumRollNetWtItem() {
        let totalQty = 0;

        // Iterate over all fields with the class .roll_qty and sum up the values
        $('.roll_net_wt').each(function() {
            let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
            totalQty += qty;
        });
        const decimalPlaces = qtySteps % 1 === 0 ? 1 : qtySteps.toString().split('.')[1].length;

        console.log(decimalPlaces);
        // Update the value of the #psi_qty field with the total quantity, formatted to the correct decimal places
        $('#psi_net_wt').val(totalQty.toFixed(decimalPlaces));
    }
    $("form#addNewRolls").submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        if (physicalArticleShadePicker && typeof physicalArticleShadePicker.needsShadeSelection === 'function'
            && physicalArticleShadePicker.needsShadeSelection()) {
            showNotification('Select a shade under the primary article before saving stock.', 'danger');
            return;
        }
        if (!$('#psi_mat_id').val()) {
            showNotification('Select Article and Shade (or a standalone Article).', 'danger');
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
        let itmQty = $('#psi_qty').val();
        if (itmQty == totalQty) {
            if (confirm(
                    'Before Submitting The Data Please Check The Data Once Again After Submission You Will Not Be Able To Change The Data Once Submitted You Only Can Delete The Data'
                )) {

                submitRollData(formData);
            }

        } else {
            if (confirm(
                    'Total Quantity of Rolls and Summed Quantity of Rolls does nto match do you want to continue ? '
                )) {
                submitRollData(formData);
            }
        }
    })





    function submitRollData(formData) {
        let subType = $('.itemSubmitBtn').attr('data-submit');

        $('.itemSubmitBtn').html(spinner).prop('disabled', true);

        var loggedUserId = $('#user_id').val();
        var psId = $('.itemSubmitBtn').attr('data-itemId');
        var btnText = subType == 'save' ? 'Save' : 'Update';
        var url;
        var formData;
        if (subType != 'save') {
            url = '/updatePhysicalStockAjax';
            formData = $('#invoiceForm').serialize() + '&' + $('#addNewRolls').serialize() + '&loggedUserId=' +
                loggedUserId + '&labId=' + labId + '&psId=' + psId;

        } else {
            url = '/addPhysicalStockAjax'; // Adjust the URL as needed
            formData = $('#invoiceForm').serialize() + '&' + $('#addNewRolls').serialize() + '&loggedUserId=' +
                loggedUserId + '&labId=' + labId;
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
                    psId = data.psId;
                    rollNoRef = data.rollNo;
                    rollIncNo = data.rollIncNo;
                    rollSuffix = data.rollPrefix;
                    refreshManageRollForm()
                } else {
                    refreshManageRollForm()
                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.itemSubmitBtn').html(btnText).prop('disabled', false);

            }
        });
    };

    // Load Fabric Details to Edit
    function editFabric(itemId, psId) {

        $('#ps_tnx_type').val(invoiceJsonData.ps_tnx_type)
        $('#ps_no').val(invoiceJsonData.ps_no)
        $('#ps_date').val(invoiceJsonData.ps_date)
        $('#ps_remark').val(invoiceJsonData.ps_remark)


        loadMaterialListToSelect();
        loadUnitListToSelect();
        loadHSNListToSelect();
        // get item detail,
        const foundItemData = itemJsonData.find(da => da.psi_mat_id == itemId);
        $.each(foundItemData, function(key, value) {
            if (key === 'psi_mat_id') return; // set via ArticleShadePicker
            $("#" + key).val(value).change();
        });
        if (foundItemData && foundItemData.psi_mat_id && physicalArticleShadePicker) {
            physicalArticleShadePicker.setByItemId(foundItemData.psi_mat_id);
        } else if (foundItemData && foundItemData.psi_mat_id) {
            $('#psi_mat_id').val(foundItemData.psi_mat_id).change();
        }
        // getRollDetails
        manipulateRollNoToView();
        let updateBtnPurchase =
            `<button type="submit" class="btn btn-sm btn-warning itemSubmitBtn" data-submit="update" data-itemId="${psId}">Update</button>`;
        //appendData.
        let tempCtnRoll = 1;
        console.log(modifiedRollJsonData[0].roll_qty);
        $.each(modifiedRollJsonData, function(ind, val) {

            $('#roll_no' + tempCtnRoll).val(val.roll_no);
            $('#roll_qty' + tempCtnRoll).val(val.roll_qty);
            $('#roll_remark' + tempCtnRoll).val(val.roll_remark);
            $('#roll_id' + tempCtnRoll).val(val.roll_id);
            $('#roll_batch' + tempCtnRoll).val(val.roll_batch);
            $('#roll_gross_wt' + tempCtnRoll).val(val.roll_gross_wt);
            $('#roll_fold_len' + tempCtnRoll).val(val.roll_fold_len);
            $('#roll_net_wt' + tempCtnRoll).val(val.roll_net_wt);
            tempCtnRoll++;
        })
        rollNoToInc = parseInt(rollNoToInc) - parseInt(tempCtnRoll) + 1;
        $('#btnPositionPurchase').html(updateBtnPurchase);
    }

    function manipulateRollNoToView() {
        if (invoiceJsonData) {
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
                    psId: psId,
                    itemIdToDelete: itemIdToDelete,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
                },
                success: function(data) {
                    invoiceJsonData = data.invoiceData;
                    itemJsonData = data.itemData;
                    rollJsonData = data.rollData;
                    psId = data.psId;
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
        $('.saveInvoice').attr("data-sub") === "save" ? "" : formData += '&psId=' + $('.updateInvoice').attr(
            'data-psId');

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
    function printInvoice(Id) {
        $.ajax({
            url: '/physicalStockPrint', // Use determined URL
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
        psId = '';
        $("#items").html(
            '<div class="col-12"><button type="button" class="btn btn-primary btn-sm newPurchaseAndRollEntry" style="width:fit-content;float: inline-end;"> Add Fabric & Create New Purchase Entry </button></div>'
        );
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
            url: 'getListOfPhysicalStockListAjax', // Use determined URL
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
        result = searchText == '' ? purchaseListJson : purchaseListJson.filter(el => el.ps_no.toLowerCase().includes(
            searchText.toLowerCase()) || el.clientName.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnPurchase =
                `<button type="button" data-psId="${value.ps_id}" id="delete${value.ps_id}" class="btn btn-sm btn-danger deleteBtnPurchase" data-id="1"><i class="bx bx-trash"></i></button>`;
            // let editBtnPurchase = `<button type="button" data-psId="${value.ps_id}" id="edit${value.ps_id}" class="btn btn-sm btn-primary editBtnPurchase" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let editBtnPurchase = '';
            let printBtnPurchase =
                `<button type="button" data-psId="${value.ps_id}" id="print${value.ps_id}" class="btn btn-sm btn-primary printBtnPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.inw_status == 0 ? editBtnPurchase + deleteBtnPurchase : value.inw_status == 1 ? editBtnPurchase + deleteBtnPurchase : printBtnPurchase;
            var actBtnPo =
                (accessType >= 4 ? `${editBtnPurchase} ${deleteBtnPurchase} ${printBtnPurchase}` :
                    accessType >= 3 ? `${editBtnPurchase} ${deleteBtnPurchase} ${printBtnPurchase}` :
                    accessType >= 1 ? printBtnPurchase : "-");



            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.ps_no}</td>
                                <td>${value.ps_date}</td>
                                <td>${value.psi_no_pcs}</td>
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
        let psId = $(this).attr('data-psId');
        if (confirm('Are you sure do you want to delete Purchase entry?')) {
            deletePurchase(psId)
        }
    })

    function deletePurchase(psId) {
        $('#delete' + psId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        let tnxType = $('#ps_tnx_type').val();

        $.ajax({
            url: 'deletePhysicalStockAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                psId: psId,
                listLimit: listLimit,
                tnxType: tnxType,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + psId).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                purchaseListJson = response.poList;
                if (response.status == 200) {
                    getListOfPos()
                    refreshManageRollForm()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + psId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('click', '.editBtnPurchase', function() {
        let psId = $(this).attr('data-psId');
        getPurchaseDataToEdit(psId);
    })

    $(document).on('click', '.printBtnPurchase', function() {
        let psId = $(this).attr('data-psId');
        $('#print' + psId).html(spinner);
        printInvoice(psId);
    })

    function getPurchaseDataToEdit(psId) {
        $('#edit' + psId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getPhysicalStockDetailsToEditAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                psId: psId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(data) {
                $('#edit' + psId).html('<i class="bx bx-pencil"></i>');
                invoiceJsonData = data.invoiceData;
                itemJsonData = data.itemData;
                rollJsonData = data.rollData;
                psId = data.psId;
                rollNoRef = data.rollNo;
                rollIncNo = data.rollIncNo;
                rollSuffix = data.rollPrefix;
                editFabric(itemJsonData[0].psi_mat_id, psId);
                $("#poListModal").modal('hide');
            },
            error: function(xhr, status, error) {
                $('#edit' + psId).html(spinner).prop('disabled', false);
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
                value == 1 ? $("#" + key).prop("checked", true) : $("#" + key).prop("checked",
                    false); // update condition to check the check box if value is 1 or else uncheck 
            }
            if (key == 'inw_ref_po') {
                selectedPo = value;
            }
            $("#" + key).val(value).change(); // Set the value of the input field with the id equal to the key
        });
    }

    // Calculate net weight
    $(document).on('change blur keyup', '#psi_qty, #psi_mat_id,.roll_qty', function() {
        calNetWeight();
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
                let selectedItemId = $('#psi_mat_id').val();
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
                            console.log(`Width in Inches: ${widthInInches}, Width in Meters: ${widthInMeters}, Area: ${area}`);
                        }
                    }
                }
            }
        });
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
                suggestionsContainer.empty(); // Clear suggestions on selection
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

    // Handle blur to validate the input
    $(document).on("blur", ".roll_location_comm, .roll_location", function() {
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

    // Synchronize the common rack location
    $(document).on("blur", ".roll_location_comm", function() {
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_location").val(loc);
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
</script>