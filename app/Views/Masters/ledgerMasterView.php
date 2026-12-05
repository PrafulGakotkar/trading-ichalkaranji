<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade show" id="ledgerAddModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Ledger</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="ledgerForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12 ">
                            <label class="form-label" for="ledgerName">Name *</label>
                            <input class="form-control" type="text" name="ledgerName" id="ledgerName" required>
                        </div>
                        <div class="col-md-6 col-lg-6">
                            <label class="form-label" for="ledgerType">Ledger Type *</label>
                            <select class="form-select" name="ledgerType" id="ledgerType" required>
                                <option value=6>Direct Expenses</option>
                                <option value=5>Bank Account</option>
                                <option value=7>Indirect Expenses</option>
                                <option value=8>Discounts</option>
                                <option value=9>Taxes</option>
                                <option value=11>Cash A/C</option>
                            </select>
                        </div>

                        <div id="formInp">

                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="ledgerAddModalSubmitBtn">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>

                </div>
            </form>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#ledgerAddModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="ledgerTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Ledger Type</th>
                                <th>Ledger Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="ledgerTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    let ledgerJsonData, ledgerType, bankData, updateStatus = 0;
    let tnxData;

    // const accessType = 4;
    getTnxDataAjax();
    resetForm('#ledgerForm', 'button[href="#ledgerAddModal"]')
    addSubmitBtn('#ledgerAddModalSubmitBtn', saveBtn)
    $('.modal-title').text('Update Ledger');

    $(document).on('change', '#ledgerType', function() {

        populateFormInputs();
    });

    function inputGenerator(data) {
        let output = '';
        data.forEach(e => {
            let ele = e.replace(/ /g, '');

            output += ` <div class="col-md-12 ">
                            <label class="form-label" for="ledger${ele}">${e}*</label>
                            <input class="form-control" type="text" name="ledger${ele}" id="ledger${ele}" >
                        </div>`;
        });
        return output;
    }

    function getTnxDataAjax() {
        $.ajax({
            url: '/getLedgersList',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                ledgerType = data.ledgerType;
                tnxData = data.tnxData;
                ledgerJsonData = data.listData;
                loadledgerTable(data.listData);
                loadLedgerType(ledgerType);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                console.error("Error details:", xhr);
            }
        })
    }

    function loadLedgerType(data) {

        const $selectElement = $('#ledgerType');
        $selectElement.empty();
        const $option = $('<option></option>').val('').text('select Ledger');

        $.each(data, function(ledgerId, ledgerType) {

            const $option = $('<option></option>').val(ledgerId).text(ledgerType);
            $selectElement.append($option);
        });
    }


    function loadledgerTable(data) {
        $('#ledgerTableBody').empty();
        var output = '';
        bankData = data;
        data.sort((a, b) => parseInt(a.leg_type) - parseInt(b.leg_type));
        const ledgerSet = new Set();

        $.each(data, function(index, val) {
            let {
                leg_id,
                leg_name,
                leg_type,
                leg_status,
                leg_added_by,
                leg_timeStamp,
                tlb_name,
                tlb_accNo,
                tlb_bank_ifsc,
                tlb_branch_name,
                tlb_bank_address,
                tlb_bank_name
            } = val;
            if (!ledgerSet.has(ledgerType[leg_type])) {
                output += `<tr>
                                <td></td>
                                <td>${ledgerType[leg_type]}</td>
                                <td></td>
                                <td></td>
                </tr>`;
                ledgerSet.add(ledgerType[leg_type])
            }
            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateLedger" data-id="${leg_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${leg_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${leg_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${leg_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = val.tnx_status == '1' ? dsBtn : enBtn;
            // let access = index + 1
            let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                               <td></td>
                                <td>${leg_name}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#ledgerTableBody').append(output);
    }

    $("form#ledgerForm").submit(function(e) {
        e.preventDefault();
        var opt = $(e.originalEvent.submitter).data("id")
        console.log(opt);
        var url = opt === 'save' ? '/saveLedgerDetails' : '/updateLedgerDetails';
        var formData = $(this).serialize();

        if (opt !== 'save') {
            var ledgerId = $('#updateTnx').attr('data-ledgerId');
            formData += "&ledgerId=" + ledgerId;
        } else {
            formData += '&loggedUserId=' + loggedUserId;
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
                var message = opt === 'save' ? 'Added' : 'Updated';
                showNotification(message, 'success')
                ledgerJsonData = data.listData;
                loadledgerTable(data.listData);
                $('#ledgerAddModal').modal('hide');
                addSubmitBtn('#ledgerAddModalSubmitBtn', saveBtn)
                $('.modal-title').text('Add Ledger');


            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                console.error("Error details:", xhr);
                addSubmitBtn('#ledgerAddModalSubmitBtn', saveBtn)
                $('.modal-title').text('Add Ledger');


            }
        });
    });
    $('.modal-title').text('Add Ledger');


    $(document).on('click', '.updateLedger', function() {
        const ledgerId = $(this).data('id');
        const foundData = bankData.find(ledger => ledger.leg_id == ledgerId);
        if (foundData['leg_type'] == 5) {
            $(`#ledgerType`).val(5).change();
        }

        updateStatus = 1


        if (foundData) {
            const fields = {
                ledgerName: 'leg_name',
                ledgerAccountHolder: 'tlb_name',
                ledgerAccountNumber: 'tlb_accNo',
                ledgerIFSCCode: 'tlb_bank_ifsc',
                ledgerBankAddress: 'tlb_bank_address',
                ledgerBranchName: 'tlb_branch_name',
                ledgerBankName: 'tlb_bank_name',
                ledgerType: 'leg_type'
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(foundData[val]);
                if (val === "leg_type") {
                    $(`#${key}`).change();
                }
            });
        }
        if (foundData['leg_type'] == 12 && updateStatus == 1) {
            $(`#ledgerType`).val(12).change();
            $('#formInp').html('');
            $('#formInp').html(generateTransactionOptions(tnxData));
            const filterData = ledgerJsonData.find(ledger => ledger.leg_id == ledgerId);
            if (filterData && filterData.noteMappingTNXId) {
                $(`#noteTransactionType`).val(filterData.noteMappingTNXId).change();
            } else {
                console.warn('Transaction type mapping not found for the selected ledger.');
            }
        }
        const updateBtn = ` <button type="submit" id="updateTnx"  data-ledgerId="${ledgerId}" class="btn btn-primary">Update</button>`;
        addSubmitBtn('#ledgerAddModalSubmitBtn', updateBtn)

        $('.modal-title').text('Update Ledger');
        $('#ledgerAddModal').modal('show');
        updateStatus = 0

    });

    function populateFormInputs() {
        const selectedVal = $('#ledgerType').val();
        $('#formInp').html('');
        if (updateStatus === 0) {
            if (selectedVal == 12) {
                $('#formInp').html(generateTransactionOptions(tnxData));
            } else if (selectedVal == 5) {
                const bankDetails = ['Account Holder', 'Account Number', 'IFSC Code', 'Bank Name', 'Branch Name', 'Bank Address'];
                $('#formInp').html(inputGenerator(bankDetails));
            }
        }
    }

    $(document).on('click', '.disable, .enable', function() {
        const ledgerIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(ledgerIdForStatus, acceessStatus);
    });

    function changeUsersAccess(ledgerIdForStatus, acceessStatus) {
        return $.ajax({
            url: '/changeLedgerStatus',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                ledgerIdForStatus: ledgerIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Update', 'success')
                ledgerJsonData = data.listData;
                loadledgerTable(data.listData);
                addSubmitBtn('#ledgerAddModalSubmitBtn', saveBtn)
            },
            error: function(xhr) {

                showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
            }
        });
    }
    setupPrintButton('tryBtn', 'ledgerTable');

    function setupPrintButton(buttonId, tableId) {
        $('#' + buttonId).click(function() {
            var printContents = $('#' + tableId).prop('outerHTML');
            var originalContents = $('body').html();
            $('body').html(printContents);
            window.print();
            $('body').html(originalContents);
        });
    }

    // note type 



    function generateTransactionOptions(data) {
        let output = '<div class="col-md-12">';
        output += '<label class="form-label" for="noteTransactionType">Transaction Type *</label>';
        output += '<select class="form-select" name="noteTransactionType" id="noteTransactionType" required>';
        output += '<option value="">Select Transaction Type</option>';
        data.forEach(item => {
            output += `<option value="${item.tnx_id}">${item.tnx_format_name}</option>`;
        });
        output += '</select>';
        output += '</div>';
        return output;
    }
</script>