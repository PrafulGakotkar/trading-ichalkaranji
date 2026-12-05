2<?php echo view('commFile/header'); ?>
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

    .location-input {
        display: flex;
        align-items: center;
        justify-content: space-evenly;
        border-bottom: 1px solid gray;
        padding-bottom: 2px;
    }

    .btn {

        vertical-align: unset;
    }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0">Opening Stock</h5>
                    <div class="float-end" style="display: flex;justify-content: space-evenly;align-items: center; ">
                    <input class="form-control digits" type="text" name="daterange">
                        <button type="submit" id="stockListBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get Stock</button>
                        <button type="button" class="btn btn-primary btn-sm  modal-trigger m-1" data-bs-toggle="modal" href="#addStocKModal"> Add Roll/Stock</button>
                    </div>

                </div>
            </div>
            <div class="card-body text-center">

                <div id="StockDataTable">

                </div>
            </div>
        </div>

    </div>
</div>
</div>
<div class="modal fade show" id="BulkUploadModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addStockModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Roll/Stock
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id='bulkUploadHead'>
                <p class="p-1"><span style="color: red;"># Very Important! While uploading any item through bulk upload facility make sure the no of row are correct and all data are filled as per required. Since you can modify the entry but cant remove from system.</span>
                </p>
                <div class="d-flex">
                    <input class="form-control w-25" type="file" id="csvFileTpUpload">
                    <input class="btn btn-sm btn-primary m-1" type="button" id="viewfile" value="Import" onclick="loadCsvDetails()">
                </div>
            </div>
            <hr>
            <form id="addStockForm">
                <div class="px-4" id="filedContainer">

                </div>
                <div id="addBtnsCon">
                    <button id="subBtn" type="button" style="width: fit-content; float:right;" class="btn btn-danger py-0">-</button>
                    <button id="addBtn" type="button" style="width: fit-content; float:right;" class="btn btn-primary py-0 mx-1">+</button>
                </div>
                <div class="input-field col l12 s12">
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-primary mx-1">Save</button>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="app-assets/js/datepicker/daterange-picker/moment.min.js"></script>
<script src="app-assets/js/datepicker/daterange-picker/daterangepicker.js"></script>
<script>
    // show roll data          
     var  accessType = $('#user_mapped_excess').val();

if (accessType >= 1) {
    $('#stockListBtn').show()
    } else {
    $('#stockListBtn').hide()
    }

    let locationListArray;
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let startDate, endDate, rollLimit;

    const now = new Date();
    const date = now.toISOString().split("T")[0];
    const time = now.toTimeString().split(" ")[0];
    var today = `${date} ${time}` // Outputs: 2024-11-09 12:44:26 (or the current date and time)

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
    $("#stockListBtn").click(function(e) {
        $('#stockListBtn').html(spinner).prop('disabled', true);
        e.preventDefault()
        $.ajax({
            type: "post",
            url: "getStockDetails",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
                startDate: startDate,
                endDate: endDate
            },
            dataType: "json",
            success: function(data) {
                $('#stockListBtn').html('Get Stock').prop('disabled', false);
                rollDataList = data.rollsListData;
                showRollsDetails(data.rollsListData)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#reallocateRollListBtn').html('Get List').prop('disabled', false);

            }
        });

    })




    function showRollsDetails(data) {
        let poHtml = '';
        $('#StockDataTable').html(poHtml);

        poHtml += `
         <div class=" table-responsive">

                    <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Roll No</th>
                    <th>Stock Type</th> 
                    <th>Pack Type</th> 
                    <th>Material ID</th> 
                    <th>Quantity</th>
                    <th>Unit</th> 
                    <th>Rate</th> 
                    <th>Remark</th> 
                    <th>In Date</th> 
                    <th>Supplier</th> 
                    <th>Added By</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
        `;

        $.each(data, function(ind, val) {
            // roll_location
            // let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary editStock" data-id="${val.roll_no}"><i class='bx bx-pencil'></i></button >`;
            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary editStock" data-id="${val.roll_no}">Edit</button>`;
            let actBtn = accessType >= '2' ? editBtn : '';
            let stock = val.roll_stock_type == 'f' ? 'Fresh' : 'Stock';
            let pack = val.roll_pack_type == 'r' ? 'Roll' : 'Lump';

            poHtml += ` <tr>
                <td>${ind+1}</td>
                <td>${val.roll_no}</td> 
                <td>${stock}</td> 
                <td>${pack}</td> 
                <td>${addLeadingZero(val.item_id)} ${val.item_name}</td> 
                <td>${val.roll_qty}</td> 
                <td>${val.unit}</td> 
                <td>${val.roll_rate}</td> 
                <td>${val.roll_remark}</td> 
                <td>${convertDateFormat(val.roll_in_date)}</td> 
                <td>${val.supplier}</td> 
                <td>${val.userName}</td>
                <td>${val.roll_location}</td> 
                <td style="align-content: center;">${actBtn}</td> 
                </tr>`

        })

        poHtml += `
                    </tbody>
                </table>
               </div>`;
        if (!data || data.length === 0) {
            poHtml = ` <div class="col-12 mt-2">
                    <p> Data Not Found </p>
               </div>`;
        }

        $('#StockDataTable').html(poHtml);

    }

    $(document).on('click', '.editStock', function() {
        let rollId = $(this).attr('data-id');
        let rollData = rollDataList.find((roll) => roll.roll_no == rollId);
        cnt = 1
        $('#addStockModal').modal('show')
        $('#addBtnsCon').hide()
        $('#bulkUploadHead').hide()
        $('#filedContainer').empty()
        $('#addStockForm').find('button[type="submit"]').text('Update');
        $('#filedContainer').append(formFields(cnt));
        loadSelects(cnt)
        assignsVal(cnt, rollData)

    });

    function assignsVal(cnt, data) {
        console.log(data);

        $(`select[name="roll_unit[]"][data-id="${cnt}"]`).val(data.roll_unit).change();
        $(`select[name="roll_stock_type[]"][data-id="${cnt}"]`).val(data.roll_stock_type).change();
        $(`select[name="roll_pack_type[]"][data-id="${cnt}"]`).val(data.roll_pack_type).change();
        $(`select[name="roll_mat_id[]"][data-id="${cnt}"]`).val(data.roll_mat_id).change();
        $(`select[name="roll_supplier[]"][data-id="${cnt}"]`).val(data.roll_supplier).change();
        $(`input[name="roll_no[]"][data-id="${cnt}"]`).val(data.roll_no);
        $(`input[name="roll_qty[]"][data-id="${cnt}"]`).val(data.roll_qty);
        $(`input[name="roll_rate[]"][data-id="${cnt}"]`).val(data.roll_rate);
        $(`input[name="roll_location[]"][data-id="${cnt}"]`).val(data.roll_location);
        $(`input[name="roll_remark[]"][data-id="${cnt}"]`).val(data.roll_remark);
        $(`input[name="roll_fold_len[]"][data-id="${cnt}"]`).val(data.roll_fold_len);
        $(`input[name="roll_id[]"][data-id="${cnt}"]`).val(data.roll_id);

    }

    // ______________________________________________________________________

    function formFields(cnt) {
        return formTemplate = `
        <div class="d-flex align-center" id="stockFormGroup${cnt}">
            <div>
             <input type="hidden"  data-id="${cnt}" name="roll_id[]" >
                <label class="form-label" for="roll_no" >Roll No</label>
                <input type="text" class="form-control" data-id="${cnt}" name="roll_no[]" required>
            </div>
            <div>
                <label class="form-label" for="roll_stock_type">Stock </label>
                <select class="form-control" data-id="${cnt}" name="roll_stock_type[]" required>
                    <option selected value="">Please Select</option>
                    <option value="s">Stock</option>
                    <option value="f">Fresh</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="roll_pack_type">Pack</label>
                <select type="text" class="form-control" data-id="${cnt}" name="roll_pack_type[]" required>
                    <option selected value="">Please Select</option>
                    <option value="r">Roll</option>
                    <option value="l">Lump</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="roll_mat_id">Material</label>
                <select class="form-control" data-id="${cnt}" name="roll_mat_id[]" required></select>
            </div>
            <div>
                <label class="form-label" for="roll_qty">Quantity</label>
                <input type="number" step="0.001" data-id="${cnt}" class="form-control" name="roll_qty[]" required>
            </div>
            <div>
                <label class="form-label" for="roll_unit">Unit</label>
                <select class="form-control"  data-id="${cnt}" name="roll_unit[]" required></select>
            </div>
            <div>
                <label class="form-label" for="roll_rate">Rate</label>
                <input type="number" class="form-control" data-id="${cnt}" name="roll_rate[]" required>
            </div>
            <div>
                <label class="form-label" for="roll_supplier">Supplier</label>
                <select type="text" class="form-control" data-id="${cnt}" name="roll_supplier[]" required></select>
            </div>
            <div>
                <label class="form-label"  for="roll_location">Location</label>
                <input type="text" class="form-control roll_location" data-id="${cnt}" name="roll_location[]" required>
            </div>
            <div>
                <label class="form-label"  for="roll_remark">Remark</label>
                <input type="text" class="form-control" data-id="${cnt}" name="roll_remark[]" required>
            </div>
            <div>
                <label class="form-label"  for="roll_fold_len">Fold Length</label>
                <input type="text" class="form-control" data-id="${cnt}" name="roll_fold_len[]" required>
            </div>
        </div>
    `;
    }
    let itemJson, unitJson, supplierJson;

    let cnt = 1;
    $('#filedContainer').empty()
    $('#filedContainer').append(formFields(cnt));
    loadSelects(cnt)
    cnt++

    $(document).on('click','#addBtn', function() {
        console.log(cnt);
        $('#filedContainer').append(formFields(cnt));
        loadSelects(cnt)
        cnt++

    });
   
    $('#addStockModal').on('hidden.bs.modal', function() {
        cnt = 1;
        $('#filedContainer').empty()
        $('#addBtnsCon').show()
        $('#bulkUploadHead').show()
        $('#filedContainer').append(formFields(cnt));
        $('#addStockForm').find('button[type="submit"]').text('Save');
        loadSelects(cnt)
        cnt++
    });


    $( document).on('click','#subBtn', function() {
        cnt--
        $(`#stockFormGroup${cnt}`).remove();
    });

    function loadSelects(cnt) {
        loadMaterialListToSelect(cnt)
        loadUnitListToSelect(cnt)
        loadSupplierListToSelect(cnt)
    }

    function loadMaterialListToSelect(cnt) {
        var $select = $(`select[name="roll_mat_id[]"][data-id="${cnt}"]`);
        $select.html('');
        console.log($select.data('id'));
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.item_id).text(`${addLeadingZero(value.item_id)}(${value.item_name})`));
        });
        $select.select2({
            dropdownParent: $('#filedContainer'),
        })
    }

    function loadUnitListToSelect(cnt) {
        var $select = $(`select[name="roll_unit[]"][data-id="${cnt}"]`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Unit'));
        $.each(unitJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }

    function loadSupplierListToSelect(cnt) {
        var $select = $(`select[name="roll_supplier[]"][data-id="${cnt}"]`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Supplier'));
        $.each(supplierJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.leg_id).text(value.leg_name));
        });
    }


    // get item unit suplier loc 
    getSelectEle()

    function getSelectEle(params) {
        $.ajax({
            type: "post",
            url: "getStockSelects",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
            },
            dataType: "json",
            success: function(data) {
                itemJson = data.itemData
                unitJson = data.unitData
                supplierJson = data.customerList
                locationListArray = data.locationList

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')

            }
        });
    }

    // ===================== form submission==================
    $("form#addStockForm").submit(function(e) {
        e.preventDefault()
        var formData = $(this).serialize();
        formData += `&loggedUserId=${loggedUserId},&loggedShopId=${loggedShopId},&today=${today}`

        $.ajax({
            type: "post",
            url: "saveOpeningStock",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: formData,
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    showNotification(response.msg, "success");
                    $('#addStockModal').modal('hide')

                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    })

    // loction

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
    $(document).on("input", ".roll_location", function() {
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

    // Synchronize the common rack location
    $(document).on("blur", ".roll_location", function() {
        let itemId = $(this).attr("data-id");

        let loc = $(this).val();
        // Update only if `loc` is not empty

        if ($.trim(loc) !== "") {
            $(".roll_location" + itemId).val(loc);
            $('.suggestion-item').hide();

        }
    });

    // =================bluk update=============

    function matchStrings(input1, input2) { // Convert inputs to strings, trim whitespace, and convert to lowercase
        let str1 = String(input1).trim().toLowerCase();
        let str2 = String(input2).trim().toLowerCase();
        // Check if the strings match and return the result 
        return str1 === str2;
    }

    function loadCsvData(cnt, data) {

        // let data = ["RN110", "f", "r", "L000016", "30", "KILOGRAM", "12", "Ramsons Garments", "F1-A", "na"];
        let Fitem = itemJson.find((item) => addLeadingZero(item.item_id) == data[3]);
        let Funit = unitJson.find((unit) => {

            let similarity = matchStrings(unit.uni_name, data[5]);
            console.log(unit.uni_name, data[5], similarity);
            return unit;
        });

        let Fsupplier = supplierJson.find((supplier) => {
            let similarity = matchStrings(supplier.leg_name, data[7]);
            return supplier;
        });

        let objectData = {
            roll_no: data[0],
            roll_stock_type: data[1],
            roll_pack_type: data[2],
            roll_mat_id: Fitem.item_id,
            roll_qty: data[4],
            roll_unit: Funit.munId,
            roll_rate: data[6],
            roll_supplier: Fsupplier.leg_id,
            roll_location: data[8],
            roll_remark: data[9],
            roll_fold_len: data[10]
        };

        $('#filedContainer').append(formFields(cnt));
        loadSelects(cnt)
        assignsVal(cnt, objectData)

    }


    // $(document).on('click', '#viewfile', function() {
    function loadCsvDetails() {
        let itemcntnew = 1;

        $('#addStockModal').modal('show')
        $('#filedContainer').empty()
        // Get the selected file
        var fileInput = $('#csvFileTpUpload')[0];
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            alert("Please select a file.");
            return;
        }
        var file = fileInput.files[0];
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+\.csv$/;
        // Log the file name
        console.log(file.name.toLowerCase());
        // Check if the file is a valid CSV file
        if (!regex.test(file.name.toLowerCase())) {
            alert("Please upload a valid CSV file!");
            return;
        }

        // Check if the browser supports HTML5 File API
        if (typeof FileReader === "undefined") {
            alert("Sorry! Your browser does not support HTML5!");
            return;
        }

        let itemCnt = 1
        // Read the CSV file
        let reader = new FileReader();
        reader.onload = function(e) {
            try {
                // Split the file content into rows
                let csvrows = e.target.result.split("\n");

                for (let i = 0; i < csvrows.length; i++) {
                    let row = csvrows[i].trim(); // Trim to remove extra spaces
                    if (row) {
                        if (i === 0) {
                            console.log("Header row:", row); // Optional: Log header row
                        } else {
                            let csvcols = row.split(",");
                            loadCsvData(itemCnt, csvcols); // Call function to handle row data
                            itemCnt++;
                        }
                    }
                }

                // Uncomment the line below if you want to trigger additional functionality
                // checkBulkFormBtn(); 
            } catch (error) {
                console.error("Error reading the CSV file:", error);
                alert("There was an error processing the file.");
            }
        };

        reader.onerror = function() {
            alert("Error reading the file. Please try again.");
        };

        reader.readAsText(file);
    }
</script>