    <?php echo view('commFile/header'); ?>
    <?php echo view('commFile/navbar'); ?>
    <link rel="stylesheet" type="text/css" href="app-assets/css/daterange-picker.css">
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

        #itemAvailableRollTable>:not(caption)>*>* {
            padding: 0.25rem;

        }
    </style>
    <div class="page-wrapper">
        <div class="page-content">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <div class=" d-flex align-baseline justify-content-between">
                        <h5 class="mb-0">Roll Cutting</h5>
                        <div>
                            <button type="button" class="btn btn-primary btn-sm listPos modal-trigger float-end mx-1" data-bs-toggle="modal" href="#cuttingRollList"> <i class="fadeIn animated bx bx-list-ul"></i> List Cut Roll</button>
                            <button type="button" class="btn btn-primary btn-sm listPos modal-trigger float-end" data-bs-toggle="modal" href="#itemAvailableRoll"> <i class="fadeIn animated bx bx-list-ul"></i> Roll list</button>
                        </div>
                    </div>
                </div>
                <div class="card-body  py-1 px-3">
                    <div class="d-flex flex-row  justify-content-between gx-lg-2 mb-2">
                        <h6>Search To Roll</h6>
                        <input type="text" class="form-control d-inline-block w-50" id='rollToCut' required>
                        <button
                            id="searchBtn"
                            class="btn btn-primary btn-sm   d-inline-block "
                            type="button">Get Roll</button>
                    </div>
                    <hr style="margin: 7px -16px;">

                    <div class="row" id='rollDetails'>
                        <div class="modal-content p-0 m-0">

                            <form id="addNewRolls" class="px-4">
                                <div class="row">
                                    <h6 style="background-color: #e8f0fe;" class="modal-title">Roll Details For <c id="rollName"></c>
                                        <c id="sampleStatus"></c>
                                    </h6>
                                    <div class="px-1 col-lg-3 col-md-6 col-sm-6">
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
                                    <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                                        <label for="init_qty" class="form-label my-0">Qty *</label>
                                        <input type="number" class="form-control" id="init_qty" name="init_qty" readonly placeholder="Quantity">
                                    </div>
                                    <div class="px-1 col-lg-1 col-md-6 col-sm-6">
                                        <label for="init_fold_len" class="form-label my-0">Fold Length</label>
                                        <input type="number" class="form-control" id="init_fold_len" name="init_fold_len" readonly placeholder="Fold Length">
                                    </div>
                                    <div class="px-1 col-lg-1 col-sm-6 col-md-6">
                                        <label for="init_hsn" class="form-label my-0">HSN *</label>
                                        <select class="form-control init_hsn" name="init_hsn" id="init_hsn" disabled required="">
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-1 col-sm-6 col-md-6">
                                        <label for="init_unit" class="form-label my-0">Unit *</label>
                                        <select class="form-control init_unit" name="init_unit" id="init_unit" disabled required="">
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                                        <label for="init_remark" class="form-label my-0">Remark</label>
                                        <input type="text" class="form-control" id="init_remark" name="init_remark" readonly>
                                    </div>
                                    <hr style="margin: 7px -16px;">
                                    <div class="form-check form-check-success d-inline">
                                        <input class="form-check-input" type="checkbox" value="" checked id="rollDataCheckBox">
                                        <label class="form-check-label" for="rollDataCheckBox">
                                            Unchecked for Change
                                        </label>
                                    </div>

                                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                        <label for="init_no_pcs" class="form-label my-0">Roll to cut</label>
                                        <input type="number" min='2' class="form-control" id="init_no_pcs" name="init_no_pcs" placeholder="No Of Pcs" required>
                                    </div>
                                    <div class="px-1 col-lg-2 col-sm-6 col-md-6">
                                        <label for="rollChecked_hsn" class="form-label my-0">HSN </label>
                                        <select class="form-control init_hsn" name="rollChecked_hsn" id="rollChecked_hsn" disabled required="">
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-2 col-sm-6 col-md-6">
                                        <label for="init_unit" class="form-label my-0">Unit </label>
                                        <select class="form-control init_unit" name="rollChecked_unit" id="rollChecked_unit" disabled required="">
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                        <label for="init_stock_type" class="form-label my-0">Stock Type </label>
                                        <select class="form-control select2" name="rollChecked_stock_type" id="rollChecked_stock_type" disabled required>
                                            <option value="f">Fresh Stock</option>
                                            <option value="s">Stocked Stock</option>
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                        <label for="init_stock_type" class="form-label my-0">Packing Type </label>
                                        <select class="form-control select2" name="rollChecked_roll_type" id="rollChecked_roll_type" disabled required>
                                            <option value="l">Lump</option>
                                            <option value="r">Roll</option>
                                        </select>
                                    </div>
                                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                                        <label for="init_qty_com" class="form-label my-0">Common Qty(Opt)</label>
                                        <input type="number" step="0.001" class="form-control" id="init_qty_com" name="init_qty_com" placeholder="Common Qty">
                                    </div>
                                </div>
                                <hr style="margin: 7px -16px;">
                                <div class="row" id="rollContainer">

                                </div>
                                <div class="modal-footer">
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
                <div class="modal-body  py-1 px-3">
                    <form id="cuttingRollListForm">
                        <div class="row g-3">
                            <div class="mb-3 col-md-6 col-lg-6">
                                <label class="form-label">Date Range</label>
                                <input class="form-control digits" type="text" name="daterange">
                            </div>
                            <div class="col-md-3 col-lg-3">
                                <label class="form-label" for="rollLimitForList">No of rolls</label>
                                <select class="form-select select2" id="rollLimitForList" required>
                                    <option selected value="20">20</option>
                                    <option value="40">40</option>
                                    <option value="80">80</option>
                                    <option value="100">100</option>
                                    <option value="150">150</option>
                                    <option value="200">200</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-lg-3">
                                <button type="submit" id="getRollCuttingListBtn" class="btn btn-primary mt-4">Get List</button>
                            </div>
                        </div>
                    </form>
                    <div class="text-center">
                        <div class=" table-responsive">
                            <table class="table table-bordered mb-0" id="tnxTable">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Roll Type</th>
                                        <th>No Of pieces Of Rolls</th>
                                        <th>Transaction Type</th>
                                        <th>Added By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cuttingRollListTableBody">
                                    <tr>
                                        <th colspan="6">Click on Get List Button</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
    <!-- Plugins JS start-->
    <script src="app-assets/js/datepicker/daterange-picker/moment.min.js"></script>
    <script src="app-assets/js/datepicker/daterange-picker/daterangepicker.js"></script>
    <script>
        let rollLimit, hsnListJson;
        let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
        let cutRollAlphaStart = 'A';
        const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // Manage Date Rang
        var d = new Date();
        var month = d.getMonth() + 1;
        var day = d.getDate();
        var output = d.getFullYear() + '/' +
            (('' + month).length < 2 ? '0' : '') + month + '/' +
            (('' + day).length < 2 ? '0' : '') + day;

        let startDate = output;
        let endDate = output;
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

            e.preventDefault()
            let limit = $('#rollLimitForList').val();
            $.ajax({
                type: "post",
                url: "getListOfCutPieceTransactionAjax",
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

                let btn = `<button type="button" class="btn btn-sm btn-outline-primary rollForCut" data-id="${val.roll_no}"><i class='bx bx-cut'></i></button >`;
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

        function loadRollListTable(filterData) {
            // const tnxData = currentYearTranx()
            const data = filterData === undefined ? rollDataList : filterData;
            $('#cuttingRollListTableBody').empty();
            var output = '';
            $.each(data, function(index, val) {
                let {
                    parentNo,
                    roll_id,
                    pcsCutCount,
                    tcbt_by,
                    tcbt_date_time,
                    tcbt_id,
                    tcbt_pack_type,
                    tcbt_stock_type,
                    tcbt_type,
                    tcbt_unit,
                    unitName,
                    userName,
                    roll_utilize,

                } = val;

                let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateCuttingRoll" data-id="${roll_id}"><i class='bx bx-pencil' ></i></button >`;
                let cantUseBtn = `<button type="button" class="btn btn-sm btn-outline-secondary cantEdit" title="The Pisces Of Roll Are In use You Can't Edit " ><i class='bx bx-pencil' ></i></button >`;
                // let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${tcbt_id}"><i class='bx bx-check-circle' ></i></button >`;
                // let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${tcbt_id}"><i class='bx bx-x'></i></button >`;
                // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${tnx_id}"><i class='bx bx-printer'></i></button >`;
                let showBtns = roll_utilize != '0' ? cantUseBtn : editBtn;
                let actBtn = accessType >= '1' ? showBtns : '';
                let rollType = tcbt_pack_type = 'r' ? 'Roll' : 'Lump';
                // let access = index + 1
                // let actionBtn = getActionButtons(accessType, editBtn, actBtn);
                output += `<tr>
                            <td>${index+1}</td>
                                <td>${parentNo}</td>
                                <td>${pcsCutCount}</td>
                                <td>${rollType}</td>
                                <td>${userName}</td>
                                <td>${actBtn}</td>
                            </tr>`;
            })

            if (!data || data.length === 0) {
                output = `<tr><td colspan="6">No Data</td></tr>`;
            }
            $('#cuttingRollListTableBody').append(output);
        }
        let pcCount = 1;
        let rollData = {}; // Temporary storage for roll data
        $(document).on('click', ".cantEdit", function() {
            var errorMessage = "The Pisces Of Roll Are In Use You Can't Edit";
            showNotification(errorMessage, 'danger')
        })
        $(document).on('click', ".updateCuttingRoll", function() {
            $('#rollDetails').hide();
            $('#rollContainer').empty();
            $('#cuttingRollList').modal('hide')
            $('.itemSubmitBtn').html('Update')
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
                    loadBtn()
                    noOfRolls = $('#init_no_pcs').val(data['getRollCutting'].length).attr('disabled', true);
                    // rollData = data['getRollCutting']
                    showRollDetails(data['getRoll'])
                    showPicsDetail(data['getRollCutting'])
                    $('.itemSubmitBtn').html('Update').attr('data-submit', 'update')
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(errorMessage, 'danger')
                    $('.itemSubmitBtn').html('Save').attr('data-submit', 'save')

                }
            })

        })

        $('#rollDetails').hide();

        let itemListJson, unitListJson, rollId;

        $('#searchBtn').on('click', function() {
            $('#searchBtn').html(spinner).prop('disabled', true);
            getRollToCut()


        });
        // $('#cuttingRollList').on('click', function() {
        //     $('#cuttingRollListTableBody').empty();
        // });
        $('#rollDataCheckBox').change(function() {
            if (!$(this).is(':checked')) {
                $('#rollChecked_roll_type, #rollChecked_stock_type,#rollChecked_hsn, #rollChecked_unit').prop('disabled', false);
            } else {
                $('#rollChecked_roll_type, #rollChecked_stock_type,#rollChecked_hsn,#rollChecked_unit').prop('disabled', true);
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
                    hsnListJson = data.hsnListArray;
                    loadUnitListToSelect()
                    loadMaterialListToSelect()
                    loadItemListToSelect()
                    loadHSNListToSelect()
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(errorMessage, 'danger')
                }
            })
        }
        let locationListArray;
        loadLocationData();

        function loadLocationData() {
            var labId = $('#labId').val(); // Get Limit of entry to render
            return $.ajax({
                url: '/getLocationDataAjax',
                method: 'post',
                data: {
                    labId: labId,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(data) {
                    locationListArray = data.locationList;
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(errorMessage, 'danger')
                }
            })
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
            matches.forEach((match, index) => {
                const suggestionItem = $(`<div class="suggestion-item" data-index="${index}">${match.loc_name}</div>`);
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
                inputField.parent().css("position", "relative"); // Ensure parent has relative positioning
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
        // --------------------------------------------------------------------------
        function loadMaterialListToSelect() {
            var $select = $('#init_mat_id');
            $select.html('');
            $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
            $.each(itemListJson, function(index, value) {
                $select.append($("<option></option>").attr("value", value.item_id).text(`${addLeadingZero(value.item_id)}- ${value.item_name}`));
            });
            $select.select2({
                dropdownParent: $('#addNewRolls'),
            })
        }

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

        function loadUnitListToSelect() {
            var $select = $('#init_unit,#rollChecked_unit');
            $select.html('');
            console.log(unitListJson);
            $.each(unitListJson, function(index, value) {
                $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
            });
        }

        function loadHSNListToSelect() {
            var $select = $('#init_hsn,#rollChecked_hsn');
            $select.html('');
            $.each(hsnListJson, function(index, value) {
                $select.append($("<option></option>").attr("value", value.thl_hsn_id).text(value.thl_hsn));
            });
        }

        function getRollToCut() {
            $('#rollContainer').empty();
            $('#rollDetails').hide();
            let roll = $('#rollToCut').val();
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
                    $('#init_no_pcs').attr('disabled', false);
                    $('#searchBtn').html("Get Roll").prop('disabled', false);
                    cutRollAlphaStart = data?.alpha ? data?.alpha : '';
                    showRoll(data.roll)
                    $('.itemSubmitBtn').html('Save').prop('disabled', false).attr('data-submit', 'save');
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
            } else {
                if (data?.roll_shop === loggedShopId) {
                    console.log(data.roll_status);
                    if (data.roll_status == 1) {
                        // cutRollAlphaStart = data.alpha ? data.alpha : 'a';
                        $('#init_no_pcs').val(0)
                        $('#init_qty_com').val(0)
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


        }

        function showRollDetails(data) {
            $('#rollDetails').show();
            if (data) {
                const fields = {
                    init_unit: 'roll_unit',
                    rollChecked_unit: 'roll_unit',
                    rollChecked_hsn: 'roll_hsn',
                    rollId: 'roll_id',
                    init_mat_id: 'roll_mat_id',
                    init_qty: 'roll_qty',
                    init_fold_len: 'roll_fold_len',
                    init_remark: 'roll_remark',
                    init_stock_type: 'roll_stock_type',
                    rollChecked_stock_type: 'roll_stock_type',
                    roll_pack_type: 'roll_pack_type',
                };

                $.each(fields, function(key, val) {
                    $(`#${key}`).val(data[val]);
                    if (val === "roll_mat_id" || val === "roll_unit" || val === "roll_hsn") {
                        $(`#${key}`).change();
                    }
                });

                rollId = data.roll_id
                $('#rollName').html(data.roll_no)
                $('#rollToCut').val(data.roll_no)
                if (data.roll_sample == 1) {
                    $('#sampleStatus').html('<span class="badge bg-primary">s</span>')
                } else {
                    $('#sampleStatus').html('')
                }

            }
        }
        // Manage Rolls
        function processString(input) {
            // Step 1: Take string as a parameter
            var str = input;

            // Step 2: Create a new substring from '-' in string
            var parts = str.split('-');
            var mainPart = parts[0];
            var subPart = parts[1] || '';

            // Step 3: Remove alphabets from substring
            var cleanedSubPart = subPart.replace(/[a-zA-Z]/g, '');

            // Step 4: Join string and substring
            var result = mainPart + '-' + cleanedSubPart;

            // Step 5: Return joined string
            return result;
        }





        // Listen for changes in the #init_no_pcs field
        $(document).on('blur change', '#init_no_pcs', function() {
            let noOfRolls = $('#init_no_pcs').val();
            let rollNo = $('#rollName').html();

            rollNo = processString(rollNo)
            pcCount = 1;
            // let rollNoToIncRef = 0; // Start with 0 for 'a'

            console.log(cutRollAlphaStart);
            //  cutRollAlphaStart = 'e'.toUpperCase(); // Convert to uppercase
            let rollNoToIncRef = cutRollAlphaStart ? alphabet.indexOf(cutRollAlphaStart) + 1 : 0 // Start with 0 for 'a'
            console.log(rollNoToIncRef);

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
                console.log('before', rollNo);

                let pcNo = rollNo + getLetterCombination(rollNoToIncRef); // Retrieve saved or empty value
                console.log('after', rollNo);

                let pcQty = rollData[i] ? rollData[i].pcQty : ''; // Retrieve saved or empty value
                let pcSupRollNo = rollData[i] ? rollData[i].pcSupRollNo : ''; // Retrieve saved or empty value
                let roll_ramark = rollData[i] ? rollData[i].roll_ramark : ''; // Retrieve saved or empty value
                let roll_location = rollData[i] ? rollData[i].roll_location : ''; // Retrieve saved or empty value
                let roll_fold_len = rollData[i] ? rollData[i].roll_fold_len : ''; // Retrieve saved or empty value

                // Append the new roll field row
                pcSupRollNo = '';
                $('#rollContainer').append(addRollNoField(pcCount, pcNo, pcQty, pcSupRollNo, roll_ramark, roll_location, '', roll_fold_len));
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
                    roll_id,
                    roll_status,
                    roll_location,
                    roll_sample,
                    roll_fold_len
                } = ele;

                $('#rollContainer').append(addRollNoField(i + 1, roll_no, roll_qty, '', roll_remark, roll_location, roll_status, roll_sample, roll_id, roll_fold_len));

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
                let roll_location = $(`#roll_location${index + 1}`).val();
                let roll_fold_len = $(`#roll_fold_len${index + 1}`).val();

                // Store the data in rollData object with current index as the key
                rollData[index + 1] = {
                    pcNo,
                    pcQty,
                    pcSupRollNo,
                    roll_ramark,
                    roll_fold_len,
                    roll_location
                };
            });
        }

        // Function to create the HTML for roll fields

        function addRollNoField(pcCount, pcNo = '', pcQty = '', pcSupRollNo = '', roll_ramark = '', roll_location = '', roll_status = '', roll_sample = '', roll_ids = '', roll_fold_len = '') {
            let isForUpdate = roll_status > 1 ? 'disabled' : '';
            let isChecked = roll_sample == 1 ? 'checked' : '';
            let border = roll_status > 1 ? 'border-danger' : '';
            return `
        <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3" style="display: flex;align-items: center;">
           ${pcCount})  <input class="form-check-input roll_sample" type="checkbox" ${isChecked}  id="roll_sample${pcCount}">
                        <input type="text" class="form-control ${border}" value="${pcNo}" name="roll_no[]" id="roll_no${pcCount}" placeholder="Roll No" readonly>
                        <input type="hidden" value="${roll_ids}" name="roll_ids[]">
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-3 col-md-3">
            <input type="number" class="form-control roll_qty ${border}" step="0.001" value="${pcQty}" name="roll_qty[]" id="roll_qty${pcCount}" ${isForUpdate} placeholder="Qty" required>
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-3 col-md-3">
            <input type="text" class="form-control roll_fold_len ${border}" value="${roll_fold_len}" name="roll_fold_len[]" id="roll_fold_len${pcCount}" ${isForUpdate} placeholder="Fold Length" required>
        </div>
        <div class="px-0 col-2 col-lg-2 col-sm-3 col-md-3">
            <input type="text" class="form-control ${border}" value="${roll_ramark}" name="roll_ramark[]" id="roll_ramark${pcCount}" ${isForUpdate} placeholder="Remark">
        </div>
         <div class="px-0 col-3 col-lg-3 col-sm-3 col-md-3">
            <input type="text" class="form-control roll_location ${border}" value="${roll_location}" name="roll_location[]" id="roll_location${pcCount}" ${isForUpdate} placeholder="Location" autocomplete="off" required>
        </div>
    `;
            // manageStepsOfQtyFiledAll(); 
        }


        $("form#addNewRolls").submit(function(e) {
            e.preventDefault(); // Prevent default form submission
            var formData = new FormData(this);
            let totalQty = 0;
            let noOfPice = $('#init_no_pcs').val();
            if (noOfPice > 1) {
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
                    let msg = `Total Quantity of Roll${itmQty} and Summed Quantity of Cuttingrolls ${totalQty} does not match. Click Ok to Continue or Cancel `;
                    showNotification(msg, 'danger')
                    if (confirm(msg)) {
                        submitRollData(formData);
                    }
                }
            } else {
                let msg = 'Please enter no of pieces to cut or shall be more than 2. '
                showNotification(msg, 'danger')
            }

        })
        // Function to check the state of .roll_sample checkboxes and form data

        function getRollSampleData() {
            let rollSampleData = [];
            $('.roll_sample').each(function() {
                let isChecked = $(this).is(':checked') ? 1 : 0;
                rollSampleData.push(isChecked); // Just add the value (1 or 0)
            });
            return rollSampleData;
        }


        function submitRollData(formData) {
            let subType = $('.itemSubmitBtn').attr('data-submit');
            $('.itemSubmitBtn').html(spinner).prop('disabled', true);
            var loggedUserId = $('#user_id').val();
            var opt = $('.itemSubmitBtn').attr('data-id');
            var isNewEntry = subType == 'save';
            var btnText = isNewEntry ? 'Save' : 'Update';
            var url;
            var formData;


            // Add roll sample data to formData
            let rollSampleData = getRollSampleData();
            formData = $('#addNewRolls').serialize() + '&rollId=' + rollId + '&loggedUserId=' + loggedUserId + '&loggedShopId=' + loggedShopId + '&today=' + today;
            // Append roll_sample[] values
            rollSampleData.forEach(value => {
                formData += `&roll_sample[]=${value}`;
            });
            if (subType == 'save') {
                // Add New Rolls
                url = '/saveCuttingRollsAjax';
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
                        $('#addNewRolls')[0].reset();
                        $('#addNewRolls select').prop('selectedIndex', 0);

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