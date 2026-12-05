2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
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

    .row {
        --bs-gutter-x: 0.5rem;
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
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0">Opening Stock</h5>
                    <div class="float-end " style="display: flex;justify-content: space-evenly;align-items: center; ">
                        <input class="form-control digits" type="text" name="daterange">
                        <button type="submit" id="stockListBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get Stock</button>
                        <button type="button" class="btn btn-primary btn-sm  modal-trigger m-1" data-bs-toggle="modal" href="#addStocKModal"> Add Roll/Stock</button>
                        <button type="button" class="btn btn-primary btn-sm" id="DownloadStockTable">Download</button>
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
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addStockModal" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Roll/Stock
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id='bulkUploadHead' class="px-3">
                <p class="p-1"><span style="color: red;"># Very Important! While uploading any item through bulk upload facility make sure the no of row are correct and all data are filled as per required. Since you can modify the entry but cant remove from system.</span>
                </p>
                <div class="d-flex space-between ">
                    <div>
                        <input class="form-control w-25" style="display: inline-block;" type="file" id="csvFileTpUpload">
                        <button class="btn btn-sm btn-primary m-1" style="display: inline-block;" type="button" id="viewfile" onclick="loadCsvDetails()"> Import </button>
                    </div>
                    <div>
                        <label for="openingDateForm" class="form-label">Opening Stock Date </label>
                        <input class="form-control w-auto" style="display: inline-block;" type="date" id="openingDateForm" required>
                        <button id="downloadCsv" style="display: inline-block;" class="btn btn-sm btn-primary m-1 float-end">Download Excel Format</button>
                    </div>

                </div>
            </div>
            <hr>
            <form id="addStockForm">
                <h6 class="px-2">Common Fields</h6>
                <div class="px-4 row" id="commFlid">
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_stock_type">Stock Type</label>
                        <select class="form-control" id="comm_roll_stock_type">
                            <option selected value="">Please Select Type</option>
                            <option value="s">Stock</option>
                            <option value="f">Fresh</option>
                        </select>
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_pack_type">Pack Type</label>
                        <select type="text" class="form-control" id="comm_roll_pack_type">
                            <option selected value="">Please Select Pack</option>
                            <option value="r">Roll</option>
                            <option value="l">Lump</option>
                        </select>
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_mat_id">Material</label>
                        <select class="form-control select2" id="comm_roll_mat_id"></select>

                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_hsn">HSN</label>
                        <select class="form-control " id="comm_roll_hsn"></select>
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_qty">Quantity</label>
                        <input type="number" step="0.001" id='comm_roll_qty' class="form-control" placeholder="Common Qty">
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_unit">Unit</label>
                        <select class="form-control" id="comm_roll_unit"></select>
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_rate">Rate</label>
                        <input type="number" class="form-control" id="comm_roll_rate" placeholder="Common Rate">
                    </div>

                    <!-- <div class="col col-lg-2 commInp col-sm-12">
                        <label for="comm_roll_net_wt">Net Weight</label>
                        <input type="number" step="0.001" class="form-control" id="comm_roll_net_wt" placeholder="Common Net Weight">
                    </div> -->
                    <div class="col col-lg-2 commInp col-sm-10">
                        <label for="comm_roll_supplier">Supplier</label>

                        <div class="d-flex align-items-center">
                            <select class="form-control select2 me-2" id="comm_roll_supplier"></select>
                            <button class="btn btn-sm p-0" type="button" id="button-customer"><i class='bx bxs-user-plus'></i></button>
                        </div>
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="roll_location_comm">Location</label>
                        <input type="text" class="form-control roll_location_comm" placeholder="Common Location" autocomplete="off">
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="comm_roll_fold_len">Fold Length</label>
                        <input type="text" class="form-control" id="comm_roll_fold_len" placeholder="Common Fold Length">
                    </div>
                    <div class="col col-lg-1 commInp col-sm-12">
                        <label for="noOfRolls">No Of Roll</label>
                        <input type="text" class="form-control" id="noOfRolls" placeholder="No OF Rolls">
                    </div>
                </div>
                <hr>
                <div class="px-4">
                    <table class="table table-bordered" id="stockFormGroup">
                        <thead>
                            <tr>
                                <th style="width:8%;">Roll No</th>
                                <th>Stock</th>
                                <th>Pack</th>
                                <th>Material</th>
                                <th style=" width:8%;">HSN</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Rate</th>
                                <th>Gross Weight (Kg)</th>
                                <th>Net Weight (Kg)</th>
                                <th>Supplier</th>
                                <th>Location</th>
                                <th>Remark</th>
                                <th>Fold Length</th>
                                <th>Image</th>
                            </tr>
                        </thead>
                        <tbody id="filedContainer">
                        </tbody>
                    </table>

                </div>
                <div id="addBtnsCon" class="mx-2">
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
<script src="pages_js\common\add_customer.js"></script>
<script src="app-assets/js/datepicker/daterange-picker/moment.min.js"></script>
<script src="app-assets/js/datepicker/daterange-picker/daterangepicker.js"></script>
<script>
    // show roll data 
    var accessType = $('#user_mapped_excess').val();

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

    $('#openingDateForm').val(date);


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
    let rollNo = 0;
    let cnt = 1;
    let preserveRno;

    getSelectEle()

    function ExitingRollNo() {
        $.ajax({
            type: "post",
            url: "findExistingRollWithOP",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: "json",
            success: function(data) {
                rollNo = data.rollNo;
                preserveRno = data.rollNo;
                loadCommSelects()
                $('#filedContainer').empty()
                $('#filedContainer').append(formFields(cnt, rollNo));
                $('.comm_roll_mat_id ').select2({
                    dropdownParent: $('#addStockModal'),
                    width: '100%'
                });
                $('.comm_roll_supplier  ').select2({
                    dropdownParent: $('#addStockModal'),
                    width: '100%'
                });
                loadSelects(1)
                cnt++

            },

            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')

            }
        })
    };


    function showRollsDetails(data) {
        let poHtml = '';
        $('#StockDataTable').html(poHtml);

        poHtml += `
         <div class=" table-responsive">

                    <table class="table table-bordered" id="opStockTable">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th >Roll No</th>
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
        $('.comm_roll_mat_id ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
        $('.comm_roll_supplier  ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
    });

    function assignsVal(cnt, data) {
        $(`select[name="roll_unit[]"][data-id="${cnt}"]`).val(data.roll_unit).change();
        $(`select[name="roll_stock_type[]"][data-id="${cnt}"]`).val(data.roll_stock_type).change();
        $(`select[name="roll_pack_type[]"][data-id="${cnt}"]`).val(data.roll_pack_type).change();
        $(`select[name="roll_mat_id[]"][data-id="${cnt}"]`).val(data.roll_mat_id).change();
        $(`select[name="roll_hsn[]"][data-id="${cnt}"]`).val(data.roll_hsn).change();
        $(`select[name="roll_supplier[]"][data-id="${cnt}"]`).val(data.roll_supplier).change();
        $(`input[name="roll_no[]"][data-id="${cnt}"]`).val(data.roll_no);
        $(`input[name="roll_qty[]"][data-id="${cnt}"]`).val(data.roll_qty);
        $(`input[name="roll_rate[]"][data-id="${cnt}"]`).val(data.roll_rate);
        $(`input[name="roll_gross_wt[]"][data-id="${cnt}"]`).val(data.roll_gross_wt);
        $(`input[name="roll_net_wt[]"][data-id="${cnt}"]`).val(data.roll_net_wt);
        $(`input[name="roll_location[]"][data-id="${cnt}"]`).val(data.roll_location);
        $(`input[name="roll_remark[]"][data-id="${cnt}"]`).val(data.roll_remark);
        $(`input[name="roll_fold_len[]"][data-id="${cnt}"]`).val(data.roll_fold_len);
        $(`input[name="roll_id[]"][data-id="${cnt}"]`).val(data.roll_id);

        if (data.roll_sample == 1) {
            $(`#roll_sample${cnt}`).prop('checked', true);
        } else {
            $(`#roll_sample${cnt}`).prop('checked', false);
        }

    }



    // Bind Select2 to dynamically added elements
    $('#comm_roll_mat_id').select2({
        dropdownParent: $('#addStockModal'),
        width: '100%'
    });


    // ______________________________________________________________________

    function formFields(cnt, rollNo = 0) {
        return `
    
            <tr id="stockFormGroup${cnt}">
                <td style="display: flex;align-items: center;">
                <input type="hidden" data-id="${cnt}" name="roll_id[]">
                ${cnt})
                <input class="form-check-input roll_sample" type="checkbox" data-id="${cnt}" id="roll_sample${cnt}">
                <input type="text" class="form-control" data-id="${cnt}" name="roll_no[]" value="OP${rollNo}" readonly>
                </td>
                <td>
                <select class="form-control comm_roll_stock_type" data-id="${cnt}" name="roll_stock_type[]" required>
                    <option selected value="">Please Select</option>
                    <option value="s">Stock</option>
                    <option value="f">Fresh</option>
                </select>
                </td>
                <td>
                <select type="text" class="form-control comm_roll_pack_type" data-id="${cnt}" name="roll_pack_type[]" required>
                    <option selected value="">Please Select</option>
                    <option value="r">Roll</option>
                    <option value="l">Lump</option>
                </select>
                </td>
                <td>
                <select class="form-control select2 comm_roll_mat_id" data-id="${cnt}" name="roll_mat_id[]" required></select>
                </td>
                <td>
                <select class="form-control comm_roll_hsn" data-id="${cnt}" name="roll_hsn[]" required></select>
                </td>
                <td>
                <input type="number"  data-id="${cnt}" step="0.001" min="0.001" class="form-control comm_roll_qty" name="roll_qty[]" required>
                </td>
                <td>
                <select class="form-control comm_roll_unit" data-id="${cnt}" name="roll_unit[]" required></select>
                </td>
                <td>
                <input type="number" class="form-control comm_roll_rate" step="0.01" min="0.01" data-id="${cnt}" name="roll_rate[]" required>
                </td>
                <td>
                <input type="number" class="form-control comm_roll_gross_wt"  step="0.001" min="0.001" data-id="${cnt}" name="roll_gross_wt[]" >
                </td>
                <td>
                <input type="number" class="form-control comm_roll_net_wt" step="0.001" min="0.001" data-id="${cnt}" name="roll_net_wt[]" required>
                </td>
                <td>
                <select type="text" class="form-control comm_roll_supplier select2" data-id="${cnt}" name="roll_supplier[]" required></select>
                </td>
                <td>
                <input type="text" class="form-control roll_location" data-id="${cnt}" name="roll_location[]" autocomplete="off" required>
                </td>
                <td>
                <input type="text" class="form-control" data-id="${cnt}" name="roll_remark[]" placeholder="Remark">
                </td>
                <td>
                    <input type="text" class="form-control comm_roll_fold_len" data-id="${cnt}" name="roll_fold_len[]" placeholder="Fold Length">
                </td>
                <td id="imgSpace${cnt}">
                </td>
            </tr>
          `;
    }
    let itemJson, unitJson, supplierJson, hsnJson, tempRno;



    $(document).on('click', '#addBtn', function() {
        console.log(cnt);
        rollNo = rollNo + 1;
        $('#filedContainer').append(formFields(cnt, rollNo));
        loadSelects(cnt)
        selectCommForNew(cnt)
        cnt++
        $('.comm_roll_mat_id ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
        $('.comm_roll_supplier  ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
    });

    $(document).on('change', '#noOfRolls', function() {
        let numberOfRolls = parseInt($(this).val());
        if (isNaN(numberOfRolls) || numberOfRolls <= 0) {
            alert("Please enter a valid number of rolls.");
            return;
        }

        $('#filedContainer').empty(); // Clear existing rows
        cnt = 1;
        rollNo = preserveRno;
        for (let i = 0; i < numberOfRolls; i++) {
            $('#filedContainer').append(formFields(cnt, rollNo));
            loadSelects(cnt);
            selectCommForNew(cnt);
            cnt++;
            rollNo++;
            $('.comm_roll_mat_id ').select2({
                dropdownParent: $('#addStockModal'),
                width: '100%'
            });
            $('.comm_roll_supplier  ').select2({
                dropdownParent: $('#addStockModal'),
                width: '100%'
            });
        }
    });

    $('#addStockModal').on('hidden.bs.modal', function() {
        cnt = 1;
        $('#filedContainer').empty()
        $('#addBtnsCon').show()
        $('#bulkUploadHead').show()
        $('#addStockForm').find('button[type="submit"]').text('Save');
        ExitingRollNo()
        // $('#filedContainer').append(formFields(cnt, rollNo));
        // loadSelects(cnt)
        // cnt++
    });

    function selectCommForNew(cnt) {
        $(`select[name="roll_stock_type[]"][data-id="${cnt}"]`).val($('#comm_roll_stock_type').val()).change();
        $(`select[name="roll_pack_type[]"][data-id="${cnt}"]`).val($('#comm_roll_pack_type').val()).change();
        $(`select[name="roll_mat_id[]"][data-id="${cnt}"]`).val($('#comm_roll_mat_id').val()).change();
        $(`select[name="roll_hsn[]"][data-id="${cnt}"]`).val($('#comm_roll_hsn').val()).change();
        $(`input[name="roll_qty[]"][data-id="${cnt}"]`).val($('#comm_roll_qty').val());
        $(`select[name="roll_unit[]"][data-id="${cnt}"]`).val($('#comm_roll_unit').val()).change();
        $(`input[name="roll_rate[]"][data-id="${cnt}"]`).val($('#comm_roll_rate').val());
        $(`select[name="roll_supplier[]"][data-id="${cnt}"]`).val($('#comm_roll_supplier').val()).change();
        $(`input[name="roll_location[]"][data-id="${cnt}"]`).val($('.roll_location_comm').val());
        $(`input[name="roll_fold_len[]"][data-id="${cnt}"]`).val($('#comm_roll_fold_len').val());

    }
    $(document).on('click', '#subBtn', function() {
        cnt--
        rollNo = rollNo - 1;
        $(`#stockFormGroup${cnt}`).remove();
    });

    function loadSelects(cnt) {
        loadMaterialListToSelect(cnt)
        loadUnitListToSelect(cnt)
        loadHsnToSelect(cnt)
        loadSupplierListToSelect(cnt)
    }
    // calulet net weight 
    $(document).on('change blur', '.comm_roll_qty', function() {
        calNetWeight()

    });
    $(document).on('change blur', '.comm_roll_mat_id', function() {
        calNetWeight()
        appendItemImage()
    });

    function calNetWeight() {
        let rate = 0;
        let grossWt = 0;
        let netWt = 0;
        $('.comm_roll_qty').each(function() {
            let qty = 0;
            if ($(this).val()) {
                qty = parseFloat($(this).val());
                let dataId = $(this).closest('tr').find('.comm_roll_qty').data('id');
                let selectedItemId = $(`select[name="roll_mat_id[]"][data-id="${dataId}"]`).val();
                console.log(`Selected Item ID for Roll ${dataId}: ${selectedItemId}`);
                if (selectedItemId) {
                    let selectedItem = itemJson.find(item => item.item_id == selectedItemId);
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
                            $(`input[name="roll_net_wt[]"][data-id="${dataId}"]`).val(newtWt.toFixed(3));
                            console.log(`Width in Inches: ${widthInInches}, Width in Meters: ${widthInMeters}, Area: ${area}`);
                        }
                    }
                }
            }
        });
    }


    function appendItemImage() {
        $('.comm_roll_mat_id').each(function() {
            let dataId = $(this).closest('tr').find('.comm_roll_mat_id').data('id');
            let imgSpace = $(`#imgSpace${dataId}`);
            if ($(this).val()) {
                let selectedItemId = $(`select[name="roll_mat_id[]"][data-id="${dataId}"]`).val();
                if (selectedItemId) {
                    let selectedItem = itemJson.find(item => item.item_id == selectedItemId);
                    let itemWeight = selectedItem.item_weight || 0;
                    let itemWidth = selectedItem.item_width || 0;
                    // appedn image to filed
                    if (selectedItem && selectedItem.images) {
                        let imageArray = selectedItem.images.split(',');
                        imgSpace.html(`<img class="fullscreen-preview" src="app-assets/uploads/itemImgs/${imageArray[0]}" alt="Item Image" style="width: 50px; height: 50px;">`);
                    } else {
                        imgSpace.html('<span>No Image</span>');
                    }
                } else {
                    imgSpace.html('<span>NA</span>');
                }
            } else {
                imgSpace.html('<span>NA</span>');
            }
        })
    }


    function loadMaterialListToSelect(cnt) {
        var $select = $(`select[name="roll_mat_id[]"][data-id="${cnt}"]`);
        $select.html('');
        console.log($select.data('id'));
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        itemJson.map(value => {
            var code = (typeof itemCodeDisplay === 'function') ? itemCodeDisplay(value) : addLeadingZero(value.item_id);
            var shade = value.item_color ? ' / ' + value.item_color : '';
            $select.append($("<option></option>").attr("value", value.item_id).text(`${code}${shade} (${value.item_name})`));
        });
        $select.select2({
            dropdownParent: $('#filedContainer'),
        });
    }

    function loadHsnToSelect(cnt) {
        var $select = $(`select[name="roll_hsn[]"][data-id="${cnt}"]`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select HSN'));
        hsnJson.map(value => {
            $select.append($("<option></option>").attr("value", value.thl_hsn_id).text(`${value.thl_hsn}`));
        });
        // $select.select2({
        //     dropdownParent: $('#filedContainer'),
        // });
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
            $select.append($("<option></option>").attr("value", value.leg_id).text(`${value.leg_id} ${value.tlc_short_code}-${value.leg_name}`));
        });
        $select.select2({
            dropdownParent: $('#filedContainer'),
        });
    }

    /// lod commn fild
    function loadCommSelects() {
        loadCommMaterialListToSelect()
        loadCommHsnToSelect()
        loadCommUnitListToSelect()
        loadCommSupplierListToSelect()
    }

    // load common select
    $(document).on('change', '#comm_roll_mat_id', function() {
        let itemId = $('#comm_roll_mat_id').val();
        if (itemId) {
            $('.comm_roll_mat_id').val(itemId).select2({
                dropdownParent: $('#addStockModal'),
                width: '100%'
            }).change();
        }
    })
    // load common select
    $(document).on('change', '#comm_roll_hsn', function() {
        let itemId = $('#comm_roll_hsn').val();
        if (itemId) {
            $('.comm_roll_hsn').val(itemId).change();
        }
    })
    $(document).on('change', '#comm_roll_supplier', function() {
        let supp = $('#comm_roll_supplier').val();
        if (supp) {
            $('.comm_roll_supplier').val(supp).select2({
                dropdownParent: $('#addStockModal'),
                width: '100%'
            }).change();
        }
    })
    $(document).on('change', '#comm_roll_unit', function() {
        let unit = $('#comm_roll_unit').val();
        if (unit) {
            $('.comm_roll_unit').val(unit).change();
        }
    })
    $(document).on('change', '#comm_roll_stock_type', function() {
        let stockType = $('#comm_roll_stock_type').val();
        if (stockType) {
            $('.comm_roll_stock_type').val(stockType).change();
        }
    })
    $(document).on('change', '#comm_roll_pack_type', function() {
        let pack = $('#comm_roll_pack_type').val();
        if (pack) {
            $('.comm_roll_pack_type').val(pack).change();
        }
    })

    $(document).on('keyup', "#comm_roll_fold_len", function() {
        let batch = $('#comm_roll_fold_len').val();
        $('.comm_roll_fold_len').val(batch);
    });
    $(document).on('keyup', "#comm_roll_rate", function() {
        let batch = $('#comm_roll_rate').val();
        $('.comm_roll_rate').val(batch);
    });
    $(document).on('keyup', "#comm_roll_gross_wt", function() {
        let batch = $('#comm_roll_gross_wt').val();
        $('.comm_roll_gross_wt').val(batch);
    });
    $(document).on('keyup', "#comm_roll_net_wt", function() {
        let batch = $('#comm_roll_net_wt').val();
        $('.comm_roll_net_wt').val(batch);
    });
    $(document).on('keyup', "#comm_roll_qty", function() {
        let batch = $('#comm_roll_qty').val();
        $('.comm_roll_qty').val(batch);
    });

    //  Manage Customer-------------------------------

    function loadCommSupplierListToSelect() {
        var $select = $(`#comm_roll_supplier`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Supplier'));
        $.each(supplierJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.leg_id).text(`${value.leg_id} ${value.tlc_short_code}-${value.leg_name}`));
        });
        $('#comm_roll_supplier').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        }).change();
    }

    function customerTableLoad() {
        let customerId = $('#comm_roll_supplier').val();
        supplierJson = customerJsonData;
        loadCommSupplierListToSelect()
        if (customerId != '') {
            $('#comm_roll_supplier').val(customerId).change();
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


























    function loadCommMaterialListToSelect() {
        var $select = $(`#comm_roll_mat_id`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Items'));
        $.each(itemJson, function(index, value) {
            var code = (typeof itemCodeDisplay === 'function') ? itemCodeDisplay(value) : addLeadingZero(value.item_id);
            var shade = value.item_color ? ' / ' + value.item_color : '';
            $select.append($("<option></option>").attr("value", value.item_id).text(`${code}${shade} (${value.item_name})`));
        });
        $select.select2({
            dropdownParent: $('#commFlid'),
        })
    }

    function openingMatNeedsShade(matId) {
        if (!matId || !itemJson) return false;
        var item = itemJson.find(function (i) { return String(i.item_id) === String(matId); });
        if (!item) return false;
        var isParent = !item.item_parent_id || String(item.item_parent_id) === '0';
        if (!isParent) return false;
        return itemJson.some(function (i) { return String(i.item_parent_id) === String(matId); });
    }

    function loadCommHsnToSelect() {
        var $select = $(`#comm_roll_hsn`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select HSN'));
        $.each(hsnJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.thl_hsn_id).text(`${value.thl_hsn}`));
        });
        // $select.select2({
        //     dropdownParent: $('#commFlid'),
        // })
    }

    function loadCommUnitListToSelect() {
        var $select = $(`#comm_roll_unit`);
        $select.html('');
        $select.append($("<option></option>").attr("value", '').text('Please Select Unit'));
        $.each(unitJson, function(index, value) {
            $select.append($("<option></option>").attr("value", value.munId).text(value.uni_name));
        });
    }





    // get item unit suplier loc 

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
                hsnJson = data.hsnData
                ExitingRollNo()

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
        var shadeBlocked = false;
        $('select[name="roll_mat_id[]"]').each(function () {
            if (openingMatNeedsShade($(this).val())) {
                shadeBlocked = true;
                return false;
            }
        });
        if (shadeBlocked) {
            showNotification('Select a shade under the primary article for each opening stock line.', 'danger');
            return;
        }
        var formData = $(this).serialize();
        openingDate = $('#openingDateForm').val();
        $('.roll_sample').each(function() {
            let checkValue = $(this).is(':checked') ? 1 : 0
            formData += `&roll_sample_check[]=${checkValue}`;
        });
        formData += `&loggedUserId=${loggedUserId},&loggedShopId=${loggedShopId},&today=${openingDate}`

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

    $(document).on("blur", ".roll_location_comm", function() {
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_location").val(loc);
        }
    });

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


    // =================bluk update=============

    function matchStrings(input1, input2) { // Convert inputs to strings, trim whitespace, and convert to lowercase
        let str1 = String(input1).trim().toLowerCase();
        let str2 = String(input2).trim().toLowerCase();
        // Check if the strings match and return the result 
        return str1 === str2;
    }

    function loadCsvData(cnt, data) {
        let sample = (data[0] === 'y' || data[0] === 'Y') ? 1 : 0; // Check for sample
        let Fitem = itemJson.find((item) => addLeadingZero(item.item_id) == data[4]) || null;

        let Fhsn = hsnJson.find((hsn) => matchStrings(hsn.thl_hsn, data[5])) || null;

        let Funit = unitJson.find((unit) => matchStrings(unit.uni_name, data[7])) || null;

        let Fsupplier = supplierJson.find((supplier) => matchStrings(supplier.leg_name, data[11])) || null;

        let objectData = {
            roll_sample: sample,
            roll_no: 'OP' + rollNo,
            roll_stock_type: data[2],
            roll_pack_type: data[3],
            roll_mat_id: Fitem ? Fitem.item_id : null,
            roll_hsn: Fhsn ? Fhsn.thl_hsn_id : null,
            roll_qty: data[6],
            roll_unit: Funit ? Funit.munId : null,
            roll_rate: data[8],
            roll_net_wt: data[9],
            roll_gross_wt: data[10],
            roll_supplier: Fsupplier ? Fsupplier.leg_id : null,
            roll_location: data[12],
            roll_remark: data[13],
            roll_fold_len: data[14]
        };

        rollNo++;
        $('#filedContainer').append(formFields(cnt));
        loadSelects(cnt);
        assignsVal(cnt, objectData);
        $('.comm_roll_mat_id ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
        $('.comm_roll_supplier  ').select2({
            dropdownParent: $('#addStockModal'),
            width: '100%'
        });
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


    $(document).on('click', '#DownloadStockTable', function() {
        console.log('working');

        let table = document.getElementById('opStockTable');

        if (!table) {
            alert("No table data available to download.");
            return;
        }

        let tableHTML = table.outerHTML.replace(/ /g, '%20');
        let filename = 'table_data.xls';
        let downloadLink = document.createElement('a');
        document.body.appendChild(downloadLink);
        downloadLink.href = 'data:application/vnd.ms-excel,' + tableHTML;
        downloadLink.download = filename;
        downloadLink.click();
        document.body.removeChild(downloadLink);
    });




    // Function to generate CSV data
    function generateCsvData() {
        const headers = [
            'Sample,Roll Name, Stock Type,Pack Type,Martial,HSN Code,Quantity,Unit Name,Rate,Net Weight,Gross Weight,Supplier Name,Location,Remark,Fold Length'
        ]; // Column headers
        const rows = [
            ['Y', 'L0012', 'f', 'r', 'ST/1(reymond)', '5208', '100', 'Kilogram', '50', '95', '100', 'Supplier A', 'f1', 'For Testing', '10'],
            ['N', 'L0023', 's', 'l', 'ST/1(reymond)', '520812', '200', 'Pieces', '25.5', '80', '85', 'Supplier B', 'f2', 'No Remarks', '15']
        ]; // Data rows

        // Combine heading, headers, and rows into CSV content
        let csvContent = headers.join('\n');
        rows.forEach(row => {
            csvContent += '\n' + row.join(',');
        });
        return csvContent;
    }

    // Function to download CSV file
    function downloadCsvFile() {
        const csvData = generateCsvData();
        const blob = new Blob([csvData], {
            type: 'text/csv;charset=utf-8;'
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'OpeningStockFormat.csv'; // File name
        a.style.display = 'none';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    // Add click event listener to the button
    document.getElementById('downloadCsv').addEventListener('click', downloadCsvFile);
</script>
<script>
    $(document).ready(function() {
        const overlay = $('<div>', {
            id: 'imageOverlay'
        }).html(`
            <button id="closeOverlay">×</button>
            <img src="" alt="Full Preview" style="transform: scale(1);">
        `).appendTo('body');

        const overlayImage = overlay.find('img');
        const closeBtn = $('#closeOverlay');
        let scale = 1;
        let startDistance = 0;

        $(document).on('click', '.fullscreen-preview', function() {
            overlayImage.attr('src', $(this).attr('src'));
            overlay.css('display', 'flex');
            scale = 1; // Reset zoom scale
            overlayImage.css('transform', `scale(${scale})`);
        });

        closeBtn.on('click', function() {
            overlay.css('display', 'none');
            overlayImage.attr('src', ''); // Clear the image source when closing
        });

        // Optional: Close on clicking outside the image
        overlay.on('click', function(e) {
            if (!$(e.target).is(overlayImage) && !$(e.target).is(closeBtn)) {
                overlay.css('display', 'none');
                overlayImage.attr('src', ''); // Clear the image source when closing
            }
        });

        // Zoom in and out functionality for mouse
        overlay.on('wheel', function(e) {
            e.preventDefault();
            if (e.originalEvent.deltaY < 0) {
                // Zoom in
                scale += 0.1;
            } else {
                // Zoom out
                scale = Math.max(0.1, scale - 0.1); // Prevent scaling below 0.1
            }
            overlayImage.css('transform', `scale(${scale})`);
        });

        // Zoom in and out functionality for touch (pinch gesture)
        overlayImage.on('touchstart', function(e) {
            if (e.touches.length === 2) {
                startDistance = getDistance(e.touches[0], e.touches[1]);
            }
        });

        overlayImage.on('touchmove', function(e) {
            if (e.touches.length === 2) {
                e.preventDefault();
                const currentDistance = getDistance(e.touches[0], e.touches[1]);
                if (startDistance) {
                    const zoomFactor = currentDistance / startDistance;
                    scale = Math.max(0.1, scale * zoomFactor); // Prevent scaling below 0.1
                    overlayImage.css('transform', `scale(${scale})`);
                    startDistance = currentDistance; // Update start distance
                }
            }
        });

        function getDistance(touch1, touch2) {
            const dx = touch2.pageX - touch1.pageX;
            const dy = touch2.pageY - touch1.pageY;
            return Math.sqrt(dx * dx + dy * dy);
        }
    });
</script>