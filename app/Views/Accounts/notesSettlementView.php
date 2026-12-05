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
                                            <th>Invoice NO</th>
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
                        <div class="col col-lg-3 col-md-6">
                            <label for="ledgerList" class="form-label my-0">Supplier / Customer *</label>
                            <select class="form-control select2" name="ledgerList" id="ledgerList" required>
                                <?php
                                if (!empty($ledgerListData)) {
                                    echo '<option selected value=""> Please Select </option>';
                                    foreach ($ledgerListData as $ledger) {
                                        echo '<option value="' . $ledger->leg_id . '">' . $ledger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col col-lg-3 col-md-6">
                            <label for="noteList" class="form-label my-0">Note List *</label>
                            <select class="form-control" name="noteList" id="noteList" required>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="date" class="form-label my-0">Date *</label>
                            <input type="date" class="form-control" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="amount" class="form-label my-0">Amount *</label>
                            <input type="text" class="form-control" name="amount" id="amount" value="0" placeholder="Amount" required>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="settleAgainst" class="form-label my-0">Settle Against *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="settleAgainst" id="voucher" value="voucher" required>
                                <label class="form-check-label" for="voucher">Voucher</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="settleAgainst" id="note" value="note" required>
                                <label class="form-check-label" for="note">Invoice</label>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="againstList" class="form-label my-0">Settle against List *</label>
                            <select class="form-control" name="againstList" id="againstList" required>
                            </select>
                        </div>
                        <div class="col col-lg-6 col-md-12">
                            <label for="Narration" class="form-label my-0">Narration</label>
                            <input type="text" class="form-control" name="Narration" id="Narration" placeholder="Narration">
                            <input type='hidden' id='against' name='against' value="against">
                            <input type='hidden' id='invoiceId' name='invoiceId' value="invoiceId">
                            <input type='hidden' id='cdsm_id' name='cdsm_id'>

                        </div>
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

    $("#submitBtnpostion").empty().append(saveBtns);
    /// step 1 get invoice no 

    function resetForm() {
        $('#invoiceForm')[0].reset();
        $('#ledgerList').val('').trigger('change');
        $('#noteList').empty().append('<option selected value="">Please select Invoice </option>').trigger('change');
        $('#noteType').val('').trigger('change');
    }

    $(document).on('click', '.btn-refresh', function() {
        resetForm();
    });
    var noteListJson, ledger, noteType, voucherListJson;
    $(document).on('change', '#ledgerList', function() {
        let noteType = $('#noteType').val();
        let ledger = $('#ledgerList').val();
        if (updateStatus === 0 && $(this).val() != '') {
            crDrNoteList(noteType, ledger)
        }

    })

    function checkInput() {
        let noteType = $('#noteType').val();
        let ledger = $('#ledgerList').val();
        if (noteType == '' || ledger == '') {
            showNotification('Please select Note Type and Ledger', 'danger');
            return false;
        }
        return true;
    }
let invoiceDataList
    function crDrNoteList(note, ledgerType) {
        isChecked = checkInput();
        if (isChecked) {
            $.ajax({
                url: '/crDrNoteListAjax',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    ledger: ledgerType,
                    shopId: loggedShopId,
                    noteType: note,
                },
                dataType: 'json',
                success: function(data) {
                    noteListJson = data.noteList;
                    invoiceDataList  = data.invoiceData
                    voucherListJson = data.voucherList;
                    noteListJson.length > 0 ? loadInvoiceList(noteListJson) : showNotification('Invoice not found', 'danger');
                },
                error: function(xhr) {
                    var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                    showNotification(errorMessage, 'danger')
                }
            })
        }
    }

    $('#ledgerList').select2({
        dropdownParent: $('.page-wrapper'),
    });

    function loadInvoiceList(data) {
        let noteList = data.map(value =>

            {
                let invoiceNo = value.cdnt_against == 2 ? value.inw_no : value.cdnt_against == 3 ? value.profo_no : value.cdnt_against == 4 ? value.poil_tnx_no : '';
                return `<option value="${value.cdnt_id}" data-invoiceId="${value.cdnt_invoice_id}" data-against="${value.cdnt_against}" data-noteAmount="${value.cdnt_amount}" >${value.cdnt_crdr_no}- ${value.cdnt_amount}-${invoiceNo}</option>`
            }
        ).join()

        $('#noteList').html(noteList).prepend(`<option selected value="">Please select Note </option>`);
        $('#noteList').select2({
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
    $(document).on('change', '#againstList', function() {
        let selectedOption = $('#againstList option:selected');
        let against = selectedOption.attr('data-against')
        let invoiceId = selectedOption.attr('data-invoiceId')
        let noteAmount = selectedOption.attr('data-noteAmount')
        // if (updateStatus == 0) $('#amount').val(noteAmount);
        $('#invoiceId').val(invoiceId);
        $('#against').val(against);
    });
    $(document).on('change', '#noteList', function() {
        let selectedOption = $('#noteList option:selected');
        let noteAmount = selectedOption.attr('data-noteAmount')
        if (updateStatus == 0) $('#amount').val(noteAmount);
    });

    $('#invoiceForm').submit(function(e) {
        e.preventDefault();
        let amount = $('#amount').val();
        let selectedOption = $('#noteList option:selected');
        let noteAmount = selectedOption.attr('data-noteAmount')
        console.log(noteAmount, amount);
        let isSettled = parseFloat(amount) == parseFloat(noteAmount) ? true : false;
        let submitType = $('.itemSubmitBtn').data('submit');
        let url = submitType === 'save' ? '/saveNoteSettlementAjax' : '/updateNoteSettlementAjax';

        let formData = $(this).serialize() + '&UserId=' + loggedUserId + '&isSettled=' + isSettled + '&labId=' + loggedShopId ;
        $.ajax({
            url: url,
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                $('.itemSubmitBtn').html(spinner + ' Saving...').prop('disabled', true);
            },
            success: function(response) {
                if (response) {
                    showNotification(response.msg, 'success');
                    resetForm()
                    if (submitType === 'update') {
                        let saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
                        $("#submitBtnpostion").empty().append(saveBtns);
                        updateStatus = 0;
                    }
                }
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger');
            },
            complete: function() {
                $('.itemSubmitBtn').html(submitType === 'save' ? 'Save' : 'Update').prop('disabled', false);
            }
        });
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
            url: 'getListOfSettledNotesAjax', // Use determined URL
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


    function loadListOfProformaEntry() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        // `cr_dr_settelment_mapping`(`cdsm_id`, `cdnote_id`,
        //  `reftbl`, `refinvId`, `amount`, `date`, `selteld_by`) 
        result = searchText == '' ? noteListJson : noteListJson.filter(el => el.til_tnx_no.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.cdsm_id}" id="delete${value.cdsm_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.cdsm_id}" id="edit${value.cdsm_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnProforma = `<button type="button" data-inwId="${value.cdsm_id}" id="print${value.cdsm_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            // var actBtnPo = value.til_status == 0 ? editBtnProforma + deleteBtnProforma : value.til_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            let invoiceNo = value.reftbl ? {
                2: value.inw_no,
                3: value.profo_no,
                4: value.poil_tnx_no,
                5: value.pri_no,
                6: value.sri_no,
                7: value.av_no
                } [value.reftbl] : '';

            let invoiceNos = value.cdnt_against ? {
                2: value.inw_no_s,
                3: value.profo_no_s,
                4: value.poil_tnx_no_s,
                5: value.pri_no_s,
                6: value.sri_no_s,
                7: value.av_no_s
            } [value.cdnt_against] : '';
            let tableArr = ['', 'General', 'Purchase', 'Sales', 'Process', 'Purchase Return', 'Sales Return', 'Voucher'];

            var actBtnPo =
                (accessType >= 4 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 3 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 1 ? printBtnProforma : "-");
            if (value.cdnt_status == 0) {
                actBtnPo = '';
            }
            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.noteType}</td>
                                <td>${tableArr[value.cdnt_against]}</td>
                                <td>${invoiceNos}</td>
                                <td>${value.cdnt_date}</td>
                                <td>${value.amount}</td>
                                <td>${value.user}</td>
                                <td>${value.supplier}</td>
                                <td>${tableArr[value.reftbl]}</td>
                                <td>${invoiceNo}</td>
                                <td>${value.cdnt_date}</td>
                                <td>${value.amount}</td>
                                <td>${value.settalby}</td>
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
        if (confirm('Are you sure do you want to delete Transfer entry?')) {
            deleteProforma(inwId)
        }
    })

    function deleteProforma(cdsm_id) {
        $('#delete' + cdsm_id).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteSettlementAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                cdsm_id: cdsm_id,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + cdsm_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                noteListJson = response.transferList;
                if (response.status == 200) {
                    loadListOfProformaEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + cdsm_id).html(spinner);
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

    function getProformaDataToEdit(cdsm_id) {
        $('#edit' + cdsm_id).html(spinner).prop('disabled', true);
        updateStatus = 1;

        let data = noteListJson.find(el => el.cdsm_id == cdsm_id);
        console.log(noteListJson, data, cdsm_id);
        $('#noteType').val(data.cdnt_type).trigger('change');
        $('#ledgerList').val(data.cdnt_ledger).trigger('change');
        let invoiceNo = data.cdnt_against == 2 ? data.inw_no : data.cdnt_against == 3 ? data.profo_no : data.cdnt_against == 4 ? data.poil_tnx_no : '';
        $('#noteList').empty().append(`<option selected value="${data.cdnt_id}" data-invoiceId="${data.cdnt_invoice_id}" data-against="${data.cdnt_against}" data-noteAmount="${data.cdnt_amount}" >${data.cdnt_amount}-${invoiceNo}</option>`);
        $('#date').val(data.cdnt_date);
        $('#amount').val(data.amount);
        $('#Narration').val(data.cdnt_narration);
        $('#invoiceId').val(data.cdnt_invoice_id);
        $('#against').val(data.cdnt_against);
        $('#cdsm_id').val(data.cdsm_id);
        $('#edit' + cdsm_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
        let updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="update">Update</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);
    }

    $(document).on('change keyup', 'input[name="settleAgainst"]', function() {
        let selectedValue = $(this).val();
        if (selectedValue === 'note') {
            loadInvoiceAgainstList(invoiceDataList);
        } else if (selectedValue === 'voucher') {
            loadVoucherData(voucherListJson);
        }
    });

    function loadInvoiceAgainstList(data) {
        let noteList = data.map(value =>

            {
                let invoiceNo = value.againstTable == 2 ? value.inw_no : value.againstTable == 3 ? value.profo_no : value.againstTable == 4 ? value.poil_tnx_no : '';
                let invoiceAmt = value.againstTable == 2 ? value.inw_total : value.againstTable == 3 ? value.profo_total : value.againstTable == 4 ? value.poil_total : '';
                let invoiceId = value.againstTable == 2 ? value.inw_id : value.againstTable == 3 ? value.profo_id : value.againstTable == 4 ? value.poil_id : '';
                return `<option value="${invoiceId}" data-invoiceId="${invoiceId}" data-against="${value.againstTable}" data-noteAmount="${invoiceAmt}" >${invoiceAmt}-${invoiceNo}</option>`
            }
        ).join()

        $('#againstList').empty().html(noteList).prepend(`<option selected value="">Please select Invoice </option>`);
        $('#againstList').select2({
            dropdownParent: $('.page-wrapper'),
        });
    }

    function loadVoucherData(data) {
        console.log('worknig');

        let noteList = data.map(value =>

            {
                return `<option value="${value.av_id}" data-invoiceId="${value.av_id}" data-against="7" data-noteAmount="${value.acc_tnx_amount}"  >${value.acc_tnx_amount}-${value.av_no}</option>`
            }
        ).join()

        $('#againstList').empty().html(noteList).prepend(`<option selected value="">Please Voucher </option>`);
        $('#againstList').select2({
            dropdownParent: $('.page-wrapper'),
        });
    }
</script>