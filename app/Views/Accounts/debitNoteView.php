<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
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

    .location-input {
        display: flex;
        justify-content: space-between;
        position: relative;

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
                                            <th>Note Type</th>
                                            <th>Against</th>
                                            <th>Invoice No</th>
                                            <th>Date</th>
                                            <th>Suppler/customer</th>
                                            <th>Amount</th>
                                            <th>Credited By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="poListView">
                                        <tr>
                                            <td colspan='7'><i class='bx bx-loader-alt bx-spin'></i></td>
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
    <div class="page-content  ">
        <form id="invoiceForm" class="needs-validation">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button"
                                class="btn btn-primary btn-sm listPos modal-trigger"><i
                                    class="fadeIn animated bx bx-list-ul"></i> List</button></c>

                    </h4>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <div class="col col-lg-3 col-md-6">
                            <label for="noteType" class="form-label my-0">Note Type *</label>
                            <select class="form-control" name="noteType" id="noteType" required>
                                <?php
                                if (!empty($noteType)) {
                                    echo '<option selected value=""> Please Select </option>';
                                    foreach ($noteType as $ledger) {
                                        echo '<option value="' . $ledger->leg_id . '">' . $ledger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                            <label for="bsValidation1" class="form-label my-0">Transaction Formate *</label>
                            <select class="form-control" id="tnxType" name="tnxType">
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
                            <label for="crDr_no" class="form-label my-0">Credit / Debit No *</label>
                            <input type="text" class="form-control" id="crDr_no" name="crDr_no" required="" readonly>
                        </div>

                        <div class="col col-lg-3 col-md-6">
                            <label for="ledgerList" class="form-label my-0">Supplier / Customer *</label>
                            <select class="form-control select2" name="ledgerList" id="ledgerList" required>
                                <?php
                                if (!empty($ledgerListData)) {
                                    echo '<option selected value=""> Please Select </option>';
                                    foreach ($ledgerListData as $ledger) {
                                        echo '<option value="' . $ledger->leg_id . '">'. $ledger->leg_id .'-' . $ledger->tlc_short_code .'-'. $ledger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="noteAgainst" class="form-label my-0">Note Against *</label>
                            <select class="form-control" name="noteAgainst" id="noteAgainst" required>
                                <option selected value="">Please select </option>
                                <option value="1">General </option>
                                <option value="2">Purchase</option>
                                <option value="3">Sales</option>
                                <option value="4">Process</option>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="invoiceList" class="form-label my-0">Invoice No *</label>
                            <select class="form-control" name="invoiceList" id="invoiceList" required>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="date" class="form-label my-0">Date *</label>
                            <input type="date" class="form-control" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="amount" class="form-label my-0">Amount *</label>
                            <input type="text" class="form-control" name="amount" id="amount" value="0" step="0.01" placeholder="Amount" required>
                        </div>

                        <div class="col col-lg-6 col-md-12">
                            <label for="Narration" class="form-label my-0">Narration</label>
                            <input type="text" class="form-control" name="Narration" id="Narration" placeholder="Narration">
                            <input type="hidden" name="cdnt_id" id="cdnt_id">
                        </div>

                    </div>
                    <div class="row mt-2">
                        <div  id="preNots"class="col col-lg-12 col-md-12">
                        </div>

                    </div>

                    <div class="modal-footer m-2">
                        <div id="submitBtnpostion"></div>
                        <div class="mx-1">
                            <button type="button" class="btn btn-sm btn-primary btn-refresh">Reset</button>
                        </div>
                    </div>
                </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    // variable for the item count
    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let updateStatus = 0;
    let isGrouped = false;
    let tnxTypeId = 0;
    let remainAmt = 0
    let invoiceAmount = 0;
    $("#submitBtnpostion").empty().append(saveBtns);
    /// step 1 get invoice no 

    function resetForm() {
        $('#invoiceForm')[0].reset();
        $('#ledgerList').val('').trigger('change');
        $('#invoiceList').empty().append('<option selected value="">Please select Invoice </option>').trigger('change');
        $('#noteType').val('').trigger('change');
    }

    $(document).on('click', '.btn-refresh', function() {
        resetForm();
    });
    $(document).on('change', '#noteType', function() {
        let noteType = $(this).val();
        if (!noteType) {
            return false;
        }
        // if (updateStatus == 0) {
        $.ajax({
            url: '/getNoteTransactionAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                noteType: noteType,
            },
            dataType: 'json',
            success: function(data) {
                // Handle the response data as needed
                loadTransactionFormatData(data.tnxData);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger');
            }
        });
        // }

    });

    function loadTransactionFormatData(tnxData) {
        let options = tnxData.map(tnx => `<option value="${tnx.tnx_id}">${tnx.tnx_format_name}</option>`).join('');
        $('#tnxType').html(options).prepend('<option selected value="">Please select Transaction Format</option>');

        if (updateStatus == 1) {
            $('#tnxType').val(tnxTypeId).trigger('change');

        }
    }

    $(document).on('change', '#tnxType', function() {
        if (updateStatus == 0) {
            getCrDrNo();
        }
    })

    function getCrDrNo() {
        let tnxType = $('#tnxType').val();
        $.ajax({
            url: '/crDrNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#crDr_no').val(data.crDrNo);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    var invoiceNoListJson, ledger, noteType;
    $(document).on('change', '#noteAgainst', function() {
        let ledger = $('#ledgerList').val();
        let noteAgainst = $('#noteAgainst').val();

        if (!ledger) {
            showNotification('Choose Proper Supplier/Customer', 'danger');
            return false;
        }
        if (!noteAgainst) {
            showNotification('Please select a Note Type', 'danger');
            return false;
        }
        if (noteAgainst != 1) {
            $('#invoiceList').closest('.col').show();
            if (updateStatus == 0) invoiceNoList(noteAgainst, ledger);
        } else {
            $('#invoiceList').closest('.col').hide();
        }
    })

    function invoiceNoList(noteAgainstId, ledgerType) {

        $.ajax({
            url: '/purchaseInvoiceNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                ledger: ledgerType,
                shopId: loggedShopId,
                noteAgainst: noteAgainstId,
            },
            dataType: 'json',
            success: function(data) {
                invoiceNoListJson = data.invoiceNoList;
                let noteAgainst = data.noteAgainst;
                invoiceNoListJson.length > 0 ? loadInvoiceList(invoiceNoListJson, noteAgainst) : showNotification('Choose Proper Supplier/Customer', 'danger');
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })

    }

    $('#ledgerList').select2({
        dropdownParent: $('.page-wrapper'),
    });

    function loadInvoiceList(data, noteAgainst) {
        let id = noteAgainst == 2 ? 'inw_id' : noteAgainst == 3 ? 'profo_id' : 'poil_id';
        let no = noteAgainst == 2 ? 'inw_no' : noteAgainst == 3 ? 'profo_no' : 'poil_no';
        let amount = noteAgainst == 2 ? 'inw_total' : noteAgainst == 3 ? 'profo_total' : 'poil_total';
        let invoiceList = data.map(value => `<option value="${value[id]}" data-amount="${value[amount]}">${value[no]}</option>`).join()
        $('#invoiceList').html(invoiceList).prepend(`<option selected value="">Please select Invoice </option>`);
        $('#invoiceList').select2({
            dropdownParent: $('.page-wrapper'),
        });
    }

    function loadNoteType() {
        let noteTypeList = noteType.map(value => `<option value="${value.leg_id}">${value.leg_name}</option>`).join()
        $('#noteType').html(noteTypeList).prepend(`<option selected value="">Please select Note Type </option>`);
        $('#noteType').select2({
            dropdownParent: $('.page-wrapper'),
        });
    }
    $(document).on('change', '#invoiceList', function() {
        let selectedOption = $('#invoiceList option:selected');
        let amount = selectedOption.attr('data-amount')
        console.log(amount);
        $('#amount').val(amount);
        invoiceAmount = amount;
    });
    function checkAmountBeforeSubmit() {
        let amount = $('#amount').val();
        if (parseFloat(amount) > parseFloat(invoiceAmount)) {
           return confirm('The amount is greater than Invoice Amount ,Are you sure you want create note?')
        }
    }

    $('#invoiceForm').submit(function(e) {
        e.preventDefault();

        if (checkAmountBeforeSubmit) {
            let formData = $(this).serialize() + '&UserId=' + loggedUserId + '&ShopId=' + loggedShopId;
            let submitUrl = updateStatus ? '/updateNoteAjax' : '/saveNoteAjax';
            let submitBtnText = updateStatus ? 'Updating...' : 'Saving...';
            $.ajax({
                url: submitUrl,
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    $('.itemSubmitBtn').html(spinner + ' ' + submitBtnText).prop('disabled', true);
                },
                success: function(response) {
                    if (response) {
                        showNotification(response.msg, 'success');
                        resetForm()
                        updateStatus = 0;
                        $("#submitBtnpostion").empty().append(saveBtns);
                    }
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(errorMessage, 'danger');
                },
                complete: function() {
                    $('.itemSubmitBtn').html(updateStatus ? 'Update' : 'Save').prop('disabled', false);
                }
            });
        }
    });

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
            url: 'getListOfNotesAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: loggedShopId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                noteListJson = response.noteList;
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
    //     cdnt_against "2"
    // cdnt_amount "81900.00"
    // cdnt_created_by "1"
    // cdnt_date "2025"
    // cdnt_id "1"
    // cdnt_invoice_id "7"
    // cdnt_ledger "15"
    // cdnt_narration "Narrtion"
    // cdnt_shop "2"
    // cdnt_time_stamp "2025-02-11 13"
    // cdnt_type "90"
    // noteType "Credit Note"
    // supplier "Ramsons Garments "
    // user "Aniket "

    function loadListOfProformaEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        result = searchText == '' ? noteListJson : noteListJson.filter(el => (el.invoiceNo?.toLowerCase() ?? "").includes(searchText.toLowerCase()) || (el.supplier?.toLowerCase() ?? "").includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.cdnt_id}" id="delete${value.cdnt_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.cdnt_id}" id="edit${value.cdnt_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            // let printBtnProforma = `<button type="button" data-inwId="${value.cdnt_id}" id="print${value.cdnt_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            let printBtnProforma = ''
            // var actBtnPo = value.til_status == 0 ? editBtnProforma + deleteBtnProforma : value.til_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            var actBtnPo =
                (accessType >= 4 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 3 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 1 ? printBtnProforma : "-");

                    let tableArr = ['', 'General', 'Purchase', 'Sales', 'Process','Purchase Return', 'Sales Return', 'Voucher'];
                    let invoiceNo = value.cdnt_against == 2 ? value.inw_no : value.cdnt_against == 3 ? value.profo_no : value.cdnt_against == 4 ? value.poil_tnx_no : '';
            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.noteType}</td>
                                <td>${tableArr[value.cdnt_against]}</td>
                                <td>${invoiceNo}</td>
                                <td>${value.cdnt_date}</td>
                                <td>${value.supplier}</td>
                                <td>${value.cdnt_amount}</td>
                                <td>${value.user}</td>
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
        if (confirm('Are you sure do you want to delete This Note?')) {
            deleteProforma(inwId)
        }
    })

    function deleteProforma(cdnt_id) {
        $('#delete' + cdnt_id).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteNoteAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                cdnt_id: cdnt_id,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + cdnt_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                noteListJson = response.noteList;
                if (response.status == 200) {
                    loadListOfProformaEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + cdnt_id).html(spinner);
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
        $("#poListModal").modal('hide');
    })

    $(document).on('click', '.printBtnProforma', function() {
        let inwId = $(this).attr('data-inwId');
        $('#print' + inwId).html(spinner);
        printInvoice(inwId);
    })

    function getProformaDataToEdit(cdnt_id) {
        $('#edit' + cdnt_id).html(spinner).prop('disabled', true);
        updateStatus = 1;
        let noteData = noteListJson.find(x => x.cdnt_id == cdnt_id);
        $('#noteType').val(noteData.cdnt_type).trigger('change');
        $('#ledgerList').val(noteData.cdnt_ledger).trigger('change');
        $('#noteAgainst').val(noteData.cdnt_against).trigger('change');

        let invoiceNo = noteData.cdnt_against == 2 ? noteData.inw_no : noteData.cdnt_against == 3 ? noteData.profo_no : noteData.cdnt_against == 4 ? noteData.poil_no : '';
        $('#invoiceList').empty().append(`<option selected value="${noteData.cdnt_invoice_id}">${invoiceNo}</option>`);
        $('#date').val(noteData.cdnt_date);
        $('#amount').val(noteData.cdnt_amount);
        $('#cdnt_id').val(noteData.cdnt_id);
        $('#crDr_no').val(noteData.cdnt_crdr_no);
        $('#Narration').val(noteData.cdnt_narration);
        $('#edit' + cdnt_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
        let updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="update">Update</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);
        tnxTypeId = noteData.cdnt_tnx_id;

    }



    /// added functionality
    //  on change of invoice no get ajax call  in response show the previous data in account trans using table below the narration

    $(document).on('change', '#invoiceList', function() {
        let invoiceId = $(this).val();
        let noteAgainst = $('#noteAgainst').val();
        let noteType = $('#noteType').val();

        $.ajax({
            url: '/getPreviesnoteAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                invoiceId: invoiceId,
                noteAgainst: noteAgainst,
                noteType: noteType,
            },
            dataType: 'json',
            success: function(data) {
                if (data.data && data.data.length > 0) {
                    renderAccountTransTable(data.data);
                }else{
                    showNotification(data.msg, 'danger');

                }
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger');
            }
        });
    });

    function renderAccountTransTable(transactions) {

        let tableHtml = `
        <table id="accountTransTable" class="table table-bordered mt-3">
            <thead>
                <tr>
                    <td colspan="7" class="text-center">Previous Transaction</td>
                </tr>
                <tr>
                    <th>Credit / Debit No</th>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Create By</th>
                    <th>Status</th>
                    <th>Narration</th>
                </tr>
            </thead>
            <tbody>`;

        transactions.forEach(trans => {

            if (trans.cdnt_status == 1) {
                remainAmt += trans.cdnt_amount;
            }
            tableHtml += `
            <tr>
                <td>${trans.cdnt_crdr_no}</td>
                <td>${trans.inw_no}</td>
                <td>${trans.cdnt_date}</td>
                <td>${trans.cdnt_amount}</td>
                <td>${trans.user}</td>
                <td>${trans.cdnt_status == 1 ? 'Unsettled' : 'Settled'}</td>
                <td>${trans.cdnt_narration}</td>
            </tr>`;
        });

        tableHtml += `</tbody>
        </table>`;

        $('#preNots').empty().append(tableHtml); // Append the table below the Narration input
        $('#amount').val(remainAmt);
    }
</script>