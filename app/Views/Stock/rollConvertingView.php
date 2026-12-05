<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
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
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0">Stock Conversion ( Roll ⇋ Lump)</h5>
                    <div class="">
                        <button type="button" class="btn btn-primary btn-sm listPos modal-trigger float-end mx-1" data-bs-toggle="modal" href="#cuttingRollList"> <i class="fadeIn animated bx bx-list-ul"></i> List Rolls</button>
                        <button type="button" class="btn btn-primary btn-sm listPos modal-trigger float-end" data-bs-toggle="modal" href="#itemAvailableRoll"> <i class="fadeIn animated bx bx-list-ul"></i> Roll list</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex flex-row  justify-content-between gx-lg-2 mb-2">
                    <h6>Search For Roll</h6>
                    <input type="text" class="form-control d-inline-block w-50" id='rollToCut'>
                    <button
                        id="searchBtn"
                        class="btn btn-primary btn-sm   d-inline-block "
                        type="button">Get Roll </button>
                </div>
                <hr style="margin: 7px -16px;">

                <div class="row" id='rollDetails'>
                    <div class="modal-content m-0">

                        <form id="addNewRolls" class="">
                            <div class="row">
                                <h6 style="background-color: #e8f0fe;" class="modal-title">Roll Details For <c id="rollName"></c>
                                </h6>

                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_roll_sample" class="form-label my-0">Is Sample </label>
                                    <select class="form-control" name="init_roll_sample" id="init_roll_sample" disabled required>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_mat_id" class="form-label my-0">Item /Material *</label>
                                    <select class="form-control select2" name="init_mat_id" id="init_mat_id" style="width: 100%;" disabled required></select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_stock_type" class="form-label my-0">Stock Type *</label>
                                    <select class="form-control select2" name="init_stock_type" id="init_stock_type" disabled required>
                                        <option value="f">Fresh Stock</option>
                                        <option value="s">Stocked Stock</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_roll_type" class="form-label my-0">Packing Type </label>
                                    <select class="form-control select2" name="init_roll_type" id="init_roll_type" disabled required>
                                        <option value="l">Lump</option>
                                        <option value="r">Roll</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                                    <label for="init_qty" class="form-label my-0">Qty *</label>
                                    <input type="number" class="form-control" id="init_qty" name="init_qty" readonly placeholder="Quantity" step="0.001">
                                </div>
                                <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                                    <label for="init_fold_len" class="form-label my-0">Fold Length</label>
                                    <input type="text" class="form-control" id="init_fold_len" name="init_fold_len" readonly placeholder="Fold Length">
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_rate" class="form-label my-0">Rate</label>
                                    <input type="number" class="form-control" id="init_rate" name="init_rate" readonly placeholder="Quantity" step="0.01">
                                </div>
                                <div class="px-1 col-lg-2 col-sm-6 col-md-6">
                                    <label for="init_unit" class="form-label my-0">Unit *</label>
                                    <select class="form-control init_unit" name="init_unit" id="init_unit" disabled required="">
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="init_remark" class="form-label my-0">Remark </label>
                                    <input type="text" class="form-control" id="init_remark" name="init_remark" readonly>
                                </div>
                                <!-- <hr style="margin: 7px -16px;"> -->
                                <h6 style="background-color: #e8f0fe;" class="modal-title">Roll Details For Change <c id="rollName"></c>
                                </h6>

                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_roll_sample" class="form-label my-0">Is Sample </label>
                                    <select class="form-control" name="rollChecked_roll_sample" id="rollChecked_roll_sample" required>
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_item" class="form-label my-0">Item /Material *</label>
                                    <select class="form-control select2" name="rollChecked_item" id="rollChecked_item" style="width: 100%;" required></select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_stock_type" class="form-label my-0">Stock Type *</label>
                                    <select class="form-control select2" name="rollChecked_stock_type" id="rollChecked_stock_type" required>
                                        <option value="f">Fresh Stock</option>
                                        <option value="s">Stocked Stock</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_roll_type" class="form-label my-0">Packing Type </label>
                                    <select class="form-control select2" name="rollChecked_roll_type" id="rollChecked_roll_type" required>
                                        <option value="l">Lump</option>
                                        <option value="r">Roll</option>
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_qty" class="form-label my-0">Qty </label>
                                    <input type="number" class="form-control" id="rollChecked_qty" name="rollChecked_qty" placeholder="Quantity" step="0.001">
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_fold_len" class="form-label my-0">Fold Length </label>
                                    <input type="text" class="form-control" id="rollChecked_fold_len" name="rollChecked_fold_len" placeholder="Fold length">
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_rate" class="form-label my-0">Rate </label>
                                    <input type="number" step="0.01" class="form-control" id="rollChecked_rate" name="rollChecked_rate" placeholder="Quantity">
                                </div>
                                <div class="px-1 col-lg-2 col-sm-6 col-md-6">
                                    <label for="rollChecked_unit" class="form-label my-0">Unit *</label>
                                    <select class="form-control rollChecked_unit" name="rollChecked_unit" id="rollChecked_unit" required="">
                                    </select>
                                </div>
                                <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                    <label for="rollChecked_remark" class="form-label my-0">Remark</label>
                                    <input type="text" class="form-control" id="rollChecked_remark" name="rollChecked_remark">
                                </div>

                            </div>
                            <hr style="margin: 7px -16px;">
                            <div class="row" id="rollContainer">

                            </div>
                            <div class="modal-footer p-0">
                                <hr style="margin: 7px -16px;">
                                <button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade show" id="cuttingRollList">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Roll List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="cuttingRollListForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="mb-3 col-md-6 col-lg-6">
                            <label class="form-label">Date Range</label>
                            <input class="form-control digits" type="text" name="daterange">
                            <!-- <input class="form-control date-range input active" placeholder="" tabindex="0" type="text" readonly="readonly"> -->
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <label class="form-label" for="rollLimitForList">No of rolls</label>
                            <select class="form-control select2" id="rollLimitForList" required>
                                <option value="20">20</option>
                                <option value="40">40</option>
                                <option value="80">80</option>
                                <option value="100">100</option>
                                <option value="150">150</option>
                                <option value="200">200</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                        <div class="col-2 col-md-2 col-lg-2">
                            <button type="submit" id="getRollCuttingListBtn" class="btn btn-primary mt-4">Get List</button>
                        </div>
                    </div>

                </div>
                <!-- <div class="modal-footer">
                    <div id="cuttingRollListSubmitBtn">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>
                </div> -->
            </form>
            <div class="card-body text-center m-3">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="tnxTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Roll No</th>
                                <th>Transaction Type</th>
                                <th>Added By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="cuttingRollListTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade show" id="itemAvailableRoll">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Roll List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <div class="modal-body  py-1 px-3">
                <form id="cuttingRollListForm">
                    <div class="row g-3">
                        <div class="mb-3 col-md-6 col-lg-6">
                            <select class="form-control select2" name="init_item_id" id="init_item_id" style="width: 100%;"></select>

                        </div>
                        <div class="col-md-3 col-lg-3">
                            <button type="submit" id="itemAvailableRollBtn" class="btn btn-primary">Get Available Roll</button>
                        </div>
                    </div>
                </form>
                <div class="text-center">
                    <div class=" table-responsive">
                        <table class="table table-bordered mb-0" id="itemAvailableRollTable">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Roll NO</th>
                                    <th>Roll Qty</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemAvailableRollTableBody">
                                <tr>
                                    <th colspan="6">Click on Get Available Roll Button</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    let startDate, endDate, rollLimit;
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // Manage Date Rang
    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    startDate = output;
    endDate = output;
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
    let rollDataList;
    $("#cuttingRollListForm").submit(function(e) {
        $('#getRollCuttingListBtn').html(spinner).prop('disabled', true);
        $('#rollDetails').hide();
        e.preventDefault()
        let limit = $('#rollLimitForList').val() || 20;
        $.ajax({
            type: "post",
            url: "getListOfUnitConvertedTransactionAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
                startDate: startDate,
                endDate: endDate,
                limit: limit
            },
            dataType: "json",
            success: function(data) {
                $('#getRollCuttingListBtn').html('Get List').prop('disabled', false);

                console.log(data);
                rollDataList = data;
                loadRollListTable(data)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#getRollCuttingListBtn').html('Get List').prop('disabled', false);

            }
        });

    })

    $(document).on('click', "#itemAvailableRollBtn", function() {
        $('#itemAvailableRollBtn').html(spinner).prop('disabled', true);
        let itemName = $('#init_item_id').val();
        $.ajax({
            type: "post",
            url: "getStockOfItemAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shop: loggedShopId,
                item: itemName,
            },
            dataType: "json",
            success: function(data) {
                $('#itemAvailableRollBtn').html('Get Available Roll').prop('disabled', false);
                rollDataList = data.stock;
                showItemRollList(rollDataList)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#itemAvailableRollBtn').html('Get Available Roll').prop('disabled', false);

            }
        });

    })

    function showItemRollList(data) {
        $('#itemAvailableRoll').modal('show')
        var output = '';
        $.each(data, function(index, val) {

            let btn = `<button type="button" class="btn btn-sm btn-outline-primary rollForCut" data-id="${val.roll_no}"><i class='bx bx-repost'></i></i></button >`;
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${val.roll_no}</td>
                                <td>${val.roll_qty}</td>
                                <td>${btn}</td>

                            </tr>`;
        })
        $('#itemAvailableRollTableBody').empty().append(output);
    }

    $(document).on('click', ".rollForCut", function() {
        $('#itemAvailableRoll').modal('hide')
        $('#itemAvailableRollTableBody').empty();
        let rollId = $(this).data('id')
        $('#rollToCut').val(rollId)
        getRollToCut()

    })

    function loadItemListToSelect() {
        var $select = $('#init_item_id');
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(`${addLeadingZero(value.item_id)}- ${value.item_name}`));
        });
        $select.select2({
            dropdownParent: $('#itemAvailableRoll'),
        })
    }

    function loadRollListTable(filterData) {
        // const tnxData = currentYearTranx()
        const data = filterData === undefined ? rollDataList : filterData;
        $('#cuttingRollListTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                tovl_date_time,
                roll_no,
                tovl_by,
                tovl_item,
                tovl_pack_type,
                tovl_qty,
                tovl_rate,
                tovl_remark,
                tovl_roll_id,
                tovl_stock_type,
                tovl_unit,
                unitName,
                userName,

            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateCuttingRoll" data-id="${tovl_roll_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${tovl_roll_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${tovl_roll_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${tnx_id}"><i class='bx bx-printer'></i></button >`;
            // let actBtn = accessType >= '1' ? editBtn : '';
            let actBtn = data.roll_status = '1' ? dsBtn : dsBtn;
            let rollType = tovl_pack_type = 'r' ? 'Roll' : 'Lump';
            // let access = index + 1
            let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr data-id="${tovl_roll_id}" >
                            <td>${index+1}</td>
                                <td>${roll_no}</td>
                                <td>${rollType}</td>
                                <td>${userName}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#cuttingRollListTableBody').append(output);
    }
    let pcCount = 1;
    let rollData = {}; // Temporary storage for roll data
    $(document).on('click', ".updateCuttingRoll", function() {

        $('#cuttingRollList').modal('hide')
        let rollId = $(this).data('id')
        $.ajax({
            url: '/getRollsOfCutting',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                roll: rollId,
            },
            dataType: 'json',
            success: function(data) {
                // loadBtn()
                // noOfRolls = $('#init_no_pcs').val(data['getRollCutting'].length);
                // rollData = data['getRollCutting']
                showRollDetails(data['getRoll'])
                // showPicsDetail(data['getRollCutting'])
                $('.itemSubmitBtn').html('Update')

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('.itemSubmitBtn').html('Save')

            }
        })

    })
    $(document).on('click', ".enable", function() {
        let rollId = $(this).data('id')
        $.ajax({
            url: '/deleteUnitConvertedRollAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                roll: rollId,
            },
            dataType: 'json',
            success: function(data) {
                $(`#cuttingRollListTableBody tr[data-id="${rollId}"]`).hide();
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })

    })

    $('#rollDetails').hide();

    let itemListJson, unitListJson, rollId;

    $('#searchBtn').on('click', function() {
        $('#searchBtn').html(spinner).prop('disabled', true);
        getRollToCut()


    });
    $('#cuttingRollList').on('click', function() {
        $('#cuttingRollListTableBody').empty();
        // $('#cuttingRollListForm')[0].reset();
    });
    $('#rollDataCheckBox').change(function() {
        if (!$(this).is(':checked')) {
            $('#rollChecked_roll_type, #rollChecked_stock_type, #rollChecked_unit').prop('disabled', false);
        } else {
            $('#rollChecked_roll_type, #rollChecked_stock_type, #rollChecked_unit').prop('disabled', true);
        }
    });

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
                unitListJson = data.unitData;
                loadUnitListToSelect()
                loadMaterialListToSelect()
                loadItemListToSelect()

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function loadMaterialListToSelect() {
        var $select = $('#init_mat_id,#rollChecked_item');
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(addLeadingZero(value.item_id) + '-' + value.item_name));
        });
        $select.select2({
            dropdownParent: $('#addNewRolls'),
        })
    }

    function loadUnitListToSelect() {
        var $select = $('#init_unit,#rollChecked_unit');
        $select.html('');
        console.log(unitListJson);
        $.each(unitListJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function getRollToCut() {
        let roll = $('#rollToCut').val();
        $('#rollDetails').hide();
        $('.itemSubmitBtn').html("Save").prop('disabled', false);

        $.ajax({
            url: '/getRoll',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                loggedShopId: loggedShopId,
                roll: roll,
            },
            dataType: 'json',
            success: function(data) {
                $('#searchBtn').html("Get Roll").prop('disabled', false);
                showRoll(data['roll'])
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#searchBtn').html("Get").prop('disabled', false);

            }

        })
        return 1;
    }
    let rollNoRef, rollIncNo;

    function showRoll(data) {
        if (!data) {
            let msg = `The roll you are finding is not available`
            showNotification(msg, 'danger')
        }

        if (data?.roll_shop === loggedShopId) {

            console.log(data.roll_status);
            if (data.roll_status == 1) {

                showRollDetails(data)
            }

            if (data.roll_status == 0) {
                let msg = `This roll is not Verified`
                showNotification(msg, 'danger')
            }
            if (data.roll_status == 2) {
                let msg = `This roll is on hold`
                showNotification(msg, 'danger')
            }
            if (data.roll_status == 3) {
                let msg = `This roll is finished`
                showNotification(msg, 'danger')
            }

        } else {
            let msg = `You are not authorize for this roll`
            showNotification(msg, 'danger')
        }


    }

    function showRollDetails(data) {
        $('#rollDetails').show();

        if (data) {
            const fields = {
                init_unit: 'roll_unit',
                rollChecked_unit: 'roll_unit',
                rollId: 'roll_id',
                init_mat_id: 'roll_mat_id',
                rollChecked_item: 'roll_mat_id',
                init_roll_sample: 'roll_sample',
                rollChecked_roll_sample: 'roll_sample',
                init_qty: 'roll_qty',
                init_fold_len: 'roll_fold_len',
                rollChecked_qty: 'roll_qty',
                rollChecked_roll_len: 'roll_fold_len',
                rollChecked_rate: 'roll_rate',
                init_rate: 'roll_rate',
                init_remark: 'roll_remark',
                rollChecked_remark: 'roll_remark',
                init_stock_type: 'roll_stock_type',
                rollChecked_stock_type: 'roll_stock_type',
                roll_pack_type: 'roll_pack_type',
                init_roll_type: 'roll_pack_type',
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(data[val]);
                if (val === "roll_mat_id" || val === "roll_unit" || val === 'roll_sample') {
                    $(`#${key}`).change();
                }
            });

            rollId = data.roll_id
            $('#rollName').html(data.roll_no)
            $('#rollChecked_name').val(data.roll_no + '-n')

        }
    }
    // Manage Rolls


    // Listen for changes in the #init_no_pcs field
    $(document).on('blur change', '#init_no_pcs', function() {
        let noOfRolls = $('#init_no_pcs').val();
        let rollNo = $('#rollName').html();
        pcCount = 1;
        let rollNoToIncRef = 0; // Start with 0 for 'a'
        const alphabet = 'abcdefghijklmnopqrstuvwxyz';

        // Function to get the letter combination for a given index
        function getLetterCombination(index) {
            let result = '';
            while (index >= 0) {
                result = alphabet[index % 26] + result;
                index = Math.floor(index / 26) - 1;
            }
            return result;
        }

        // Save current data from the fields
        saveCurrentRollData();

        // Clear the container before updating
        $('#rollContainer').empty();

        // Append the new fields based on the current input value
        for (let i = 1; i <= noOfRolls; i++) {
            let pcNo = rollNo + '-' + getLetterCombination(rollNoToIncRef); // Retrieve saved or empty value
            let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
            let pcSupRollNo = rollData[i] ? rollData[i].pcSupRollNo : ''; // Retrieve saved or empty value
            let roll_ramark = rollData[i] ? rollData[i].roll_ramark : ''; // Retrieve saved or empty value
            // Append the new roll field row
            $('#rollContainer').append(addRollNoField(pcCount, pcNo, pcQty, pcSupRollNo, roll_ramark));
            pcCount++;
            rollNoToIncRef++;
        }

        $('#rollContainer').append(
            `<div class="p-2 col-lg-4 col-md-4 col-sm-4">No of Pieces: ${pcCount-1}</div>
            <div class="p-2 col-lg-4 col-md-4 col-sm-4" id="totalQtyOFCuttingRoll"></div>
            <div class="p-2 col-lg-4 col-md-4 col-sm-4" id="balQtyOFCuttingRoll"></div>
            `
        );

    });

    function showPicsDetail(data) {
        saveCurrentRollData();
        $('#rollContainer').empty();
        $.each(data, function(i, ele) {
            let {
                roll_no,
                roll_qty,
                roll_remark,
                pcSupRollNo = ''
            } = ele;
            $('#rollContainer').append(addRollNoField(i + 1, roll_no, roll_qty, pcSupRollNo, roll_remark));
        });

        $('#rollContainer').append(
            `<div class="p-2 col-lg-4 col-md-4 col-sm-4">No of Pieces: ${data.length}</div>
            <div class="p-2 col-lg-4 col-md-4 col-sm-4" id="totalQtyOFCuttingRoll"></div>
            <div class="p-2 col-lg-4 col-md-4 col-sm-4" id="balQtyOFCuttingRoll"></div>
            `
        );
        checkTotalQty()
    }

    $(document).on('input', '.roll_qty', function() {
        checkTotalQty()
    });

    function checkTotalQty() {
        let total = 0;
        let avlQty = $('#init_qty').val();
        $('.roll_qty').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        let balQty = parseFloat(avlQty) - parseFloat(total);
        $('#totalQtyOFCuttingRoll').html('Qty:' + total);
        $('#balQtyOFCuttingRoll').html('Reaming Qty:' + balQty);
        if (balQty < 0) {
            showNotification('Caution! The mentioned quantity is greater than the Original roll Quantity.', 'error');
        }
    }
    // On Change Common Qty For Rolls Then Change Common Qty
    $(document).on('keyup', '#init_qty_com', function() {
        $('.roll_qty').val($(this).val());
        checkTotalQty();
    })
    // Function to save current roll data
    function saveCurrentRollData() {
        rollData = {}; // Clear previous data

        $('[name="roll_no[]"]').each(function(index) {
            let pcNo = $(this).val();
            let pcQty = $(`#roll_qty${index + 1}`).val();
            let pcSupRollNo = $(`#iirm_sup_roll_no${index + 1}`).val();
            let roll_ramark = $(`#roll_ramark${index + 1}`).val();

            // Store the data in rollData object with current index as the key
            rollData[index + 1] = {
                pcNo,
                pcQty,
                pcSupRollNo,
                roll_ramark
            };
        });
    }

    // Function to create the HTML for roll fields
    function addRollNoField(pcCount, pcNo = '', pcQty = '', pcSupRollNo = '', roll_ramark = '') {
        return `
        <div class="px-0 col-4 col-lg-4 col-sm-4 col-md-4" style="display: flex;align-items: center;">
           ${pcCount}) <input type="text" class="form-control" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
        </div>
        <div class="px-0 col-4 col-lg-4 col-sm-4 col-md-4">
            <input type="number" class="form-control roll_qty" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" placeholder="Qty" required>
        </div>
           <div class="px-0 col-4 col-lg-4 col-sm-4 col-md-4">
            <input type="text" class="form-control" value="${roll_ramark}" name="roll_ramark[]" id="roll_ramark${pcCount}" placeholder="Remark">
        </div>
    `;
        // manageStepsOfQtyFiledAll();
    }


    $("form#addNewRolls").submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        var formData = new FormData(this);
        submitRollData(formData);

        // let totalQty = 0;

        // // Iterate over all fields with the class .roll_qty and sum up the values
        // $('.roll_qty').each(function() {
        //     let qty = parseFloat($(this).val()) || 0; // Convert to float, or use 0 if empty
        //     totalQty += qty;
        // });

        // // Get the value of 
        // let itmQty = $('#init_qty').val();
        // if (itmQty == totalQty) {
        // } else {
        //     let msg = `Total Quantity of Roll${itmQty} and Summed Quantity of Cuttingrolls ${totalQty} does not match . `;
        //     showNotification(msg, 'danger')
        //     submitRollData(formData);

        // }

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
        formData = $('#addNewRolls').serialize() + '&rollId=' + rollId + '&loggedUserId=' + loggedUserId + '&loggedShopId=' + loggedShopId + '&today=' + today;
        if (subType == 'save') {
            // Add New Rolls
            url = '/saveUnitConvertAjax';
        } else {
            // Edit Roll Details
            url = '/editCuttingRollsAjax';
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
                    // $('#rollManageModal').modal('hide');
                    $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                    $('#rollDetails').hide();
                    $('#rollContainer').empty();
                    rollJsonData = data.rollData;
                    // reset the page 
                    // $('#addNewRolls')[0].reset();
                    // $('#addNewRolls select').prop('selectedIndex', 0);

                } else {
                    $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                }
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.itemSubmitBtn').html(btnText).prop('disabled', false);
            }
        });

    }
</script>