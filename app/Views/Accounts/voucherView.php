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
                                            <td colspan='5'>
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search Voucher No">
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
                                            <th>Voucher No</th>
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
                            <label for="av_no" class="form-label my-0">Voucher *</label>
                            <input type="text" class="form-control" id="av_no" name="av_no" required="" readonly>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="date" class="form-label my-0">Date *</label>
                            <input type="date" class="form-control" name="date" id="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <label for="acc_tnx_narration" class="form-label my-0">Narration</label>
                            <input type="text" class="form-control" name="acc_tnx_narration" id="acc_tnx_narration" placeholder="Narration">
                            <input type="hidden" name="av_id" id="av_id">
                        </div>
                        <!-- from company -->
                        <hr style="margin: 7px -16px;">
                        <div class="col col-lg-3 col-md-6">
                            <input type="text" class="form-control" placeholder="Debit From" readonly>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <select class="form-control select2" name="acc_tnx_from" id="acc_tnx_from" required>
                                <?php
                                if (!empty($accountsLedgerList)) {
                                    echo '<option selected value=""> Please Select </option>';
                                    foreach ($accountsLedgerList as $accountsLedger) {
                                        echo '<option value="' . $accountsLedger->leg_id . '" data-amount="' . $accountsLedger->total_balance . '">' . $accountsLedger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <input type="number" class="form-control" name="acc_tnx_amount" step="0.01" id="acc_tnx_amount" value="0" placeholder="Amount" required>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <input type="number" class="form-control" id="balAmount" step="0.01" value="0" placeholder="Balance Amount" readonly>
                        </div>
                        <!-- from supplier -->
                        <hr style="margin: 7px -16px;">
                        <div class="col col-lg-3 col-md-6">
                            <input type="text" class="form-control" placeholder="credits To" readonly>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <select class="form-control select2" name="acc_tnx_to" id="acc_tnx_to" required>
                                <?php
                                if (!empty($ledgerListData)) {
                                    echo '<option selected value=""> Please Select </option>';
                                    foreach ($ledgerListData as $ledger) {
                                        echo '<option value="' . $ledger->leg_id . '" data-amount="' . $ledger->total_balance . '" >'  . $ledger->leg_id .'-' . $ledger->tlc_short_code .'-'. $ledger->leg_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <input type="number" class="form-control" step="0.01" id="supplierAmount" value="0" placeholder="Amount" readonly>
                        </div>
                        <div class="col col-lg-3 col-md-6">
                            <input type="number" step="0.01" class="form-control" id="supplierBalAmount" value="0" placeholder="Balance Amount" readonly>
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
        getInvoiceNoProcessOutward();
        $('#ledgerList').val('').trigger('change');
        $('#invoiceList').empty().append('<option selected value="">Please select Invoice </option>').trigger('change');
        $('#noteType').val('').trigger('change');
    }

    $(document).on('click', '.btn-refresh', function() {
        resetForm();
    });

    getInvoiceNoProcessOutward();
    $(document).on('change', '#tnxType', function() {
        if (updateStatus == 0) {
            getInvoiceNoProcessOutward();
        }
    })

    $('#acc_tnx_from').select2({
        dropdownParent: $('.page-wrapper'),
        width: '100%',

    });
    $('#acc_tnx_to').select2({
        dropdownParent: $('.page-wrapper'),
        width: '100%',

    });

    function getInvoiceNoProcessOutward() {
        let tnxType = $('#tnxType').val();
        $.ajax({
            url: '/voucherNoAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tnxType: tnxType,
            },
            dataType: 'json',
            success: function(data) {
                $('#av_no').val(data.vouNo);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }
    let compBalAmount, supplierBalAmount;

    $(document).on('change', '#acc_tnx_from', function() {
        let selectedOption = $('#acc_tnx_from option:selected');
        let amount = selectedOption.attr('data-amount');
        $('#balAmount').val(amount);
        compBalAmount = amount;
        calAmount()

    });


    $(document).on('change', '#acc_tnx_to', function() {
        let selectedOption = $('#acc_tnx_to option:selected');
        let amount = selectedOption.attr('data-amount');
        $('#supplierBalAmount').val(amount);
        supplierBalAmount = amount
        calAmount()
    });

    $(document).on('input change', '#acc_tnx_amount', function() {
        calAmount()
    });

    function calAmount() {
        let compAmount = $('#acc_tnx_amount').val()||0; /// input amt

        let balAmount = parseFloat(compBalAmount) - parseFloat(compAmount); //compBal - input amt
        $('#balAmount').val(balAmount);

        $('#supplierAmount').val(compAmount);

        let supplierRenamingAmount = parseFloat(supplierBalAmount) + parseFloat(compAmount);
        $('#supplierBalAmount').val(supplierRenamingAmount);

    }

 
    $('#invoiceForm').submit(function(e) {
        e.preventDefault();
        let formData = $(this).serialize() + '&UserId=' + loggedUserId + '&ShopId=' + loggedShopId;
        let submitUrl = updateStatus ? '/updateVoucherAjax' : '/saveVoucherAjax';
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
            url: 'getListOfVoucherAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: loggedShopId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                voucherListJson = response.voucherList;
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
    // av_id "1"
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
        // Filter data based on search criteria
        result = searchText == '' ? voucherListJson : voucherListJson.filter(el => el.av_no.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let deleteBtnProforma = `<button type="button" data-inwId="${value.av_id}" id="delete${value.av_id}" class="btn btn-sm btn-danger deleteBtnProforma" data-id="1"><i class="bx bx-trash"></i></button>`;
            let editBtnProforma = `<button type="button" data-inwId="${value.av_id}" id="edit${value.av_id}" class="btn btn-sm btn-primary editBtnProforma" data-id="1"><i class="bx bx-pencil"></i></button>`;
            let printBtnProforma = `<button type="button" data-inwId="${value.av_id}" id="print${value.av_id}" class="btn btn-sm btn-primary printBtnProforma" data-id="1"><i class="bx bx-printer"></i></button>`;
            // let printBtnProforma = ''
            // var actBtnPo = value.til_status == 0 ? editBtnProforma + deleteBtnProforma : value.til_status == 1 ? editBtnProforma + deleteBtnProforma : printBtnProforma;
            var actBtnPo =
                (accessType >= 4 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 3 ? `${editBtnProforma} ${deleteBtnProforma} ${printBtnProforma}` :
                    accessType >= 1 ? printBtnProforma : "-");

            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.av_no}</td>
                                <td>${value.tnx_date}</td>
\                               <td>${value.clientName}</td>
                                <td>${value.tnx_amount}</td>
                                <td>${value.userName}</td>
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
        if (confirm('Are you sure do you want to delete This Voucher ?')) {
            deleteProforma(inwId)
        }
    })

    function deleteProforma(av_id) {
        $('#delete' + av_id).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Lab Id

        $.ajax({
            url: 'deleteVoucher', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                av_id: av_id,
                labId: labId,
                listLimit: listLimit,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + av_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);;
                voucherListJson = response.voucherList;
                if (response.status == 200) {
                    loadListOfProformaEntry()
                    showNotification(response.msg, "success");
                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                $('#edit' + av_id).html(spinner);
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

    function getProformaDataToEdit(av_id) {
        $('#edit' + av_id).html(spinner).prop('disabled', true);
        updateStatus = 1;
        let voucherList = voucherListJson.find(x => x.av_id == av_id);
        $('#tnxType').val(voucherList.av_tnx_type).trigger('change');
        $('#av_no').val(voucherList.av_no);
        $('#date').val(voucherList.tnx_date);
        $('#acc_tnx_narration').val(voucherList.av_narration);
        $('#av_id').val(voucherList.av_id);
        $('#acc_tnx_from').val(voucherList.tnx_against_leg).trigger('change');
        $('#acc_tnx_to').val(voucherList.tnx_party).trigger('change');
        $('#acc_tnx_amount').val(voucherList.tnx_amount);
        calAmount();
        $('#edit' + av_id).html('<i class="bx bx-pencil"></i>').prop('disabled', false);
        let updateBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="update">Update</button>`;
        $("#submitBtnpostion").empty().append(updateBtns);

    }
</script>