<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade show" id="tnxAddModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="tnxForm">
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6 col-lg-6">
                            <label class="form-label" for="tnx_fin_year">Financial Year *</label>
                            <select class="form-select" name="tnx_fin_year" id="tnx_fin_year" required>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-6">
                            <label class="form-label" for="tnx_type"> Transaction Type *</label>
                            <select class="form-select" name="tnx_type" id="tnx_type" required>
                            </select>
                        </div>
                        <div class="col-md-4 col-lg-12">
                            <label class="form-label" for="tnx_format_name">Format Name *</label>
                            <input class="form-control" type="text" name="tnx_format_name" id="tnx_format_name" required>
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <label class="form-label" for="tnx_prefix">Prefix *</label>
                            <input class="form-control" type="text" name="tnx_prefix" id="tnx_prefix" required>
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <label class="form-label" for="tnx_num_starter">Number Starter *</label>
                            <input class="form-control" type="number" name="tnx_num_starter" id="tnx_num_starter" required>
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <label class="form-label" for="tnx_suffix">Suffix</label>
                            <input class="form-control" type="text" name="tnx_suffix" id="tnx_suffix">
                        </div>
                        <div class="col-md-4 col-lg-12">
                            <label class="form-label" for="tnx_challan_title">Challan Title *</label>
                            <input class="form-control" type="text" name="tnx_challan_title" id="tnx_challan_title" required>
                        </div>
                        <div class="col-md-4 col-lg-12">
                            <label class="form-label" for="tnx_invoice_title">Invoice Title *</label>
                            <input class="form-control" type="text" name="tnx_invoice_title" id="tnx_invoice_title" required>
                        </div>
                        <div class="roll col-md-4 col-lg-6">
                            <label class="form-label" for="tnx_rollPrefix">Roll Prefix</label>
                            <input class="form-control" type="text" name="tnx_rollPrefix" id="tnx_rollPrefix">
                        </div>
                        <div class="roll col-md-4 col-lg-6">
                            <label class="form-label" for="tnx_rollNum_starter">Roll Number Starter</label>
                            <input class="form-control" type="number" name="tnx_rollNum_starter" id="tnx_rollNum_starter">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="tnxAddModalSubmitBtn">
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
                <select class="form-select  form-select-sm w-25" name="tnx_fin_year" id="fyDd">
                </select>
                <select class="form-select form-select-sm w-25" id="txTy" title="Sort by transaction">
                </select>
                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" id= "addTranxModalBtn" href="#tnxAddModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="tnxTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Format Name</th>
                                <th>Financial Year</th>
                                <th>Transaction Type</th>
                                <th>Preview</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tnxTableBody">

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
    let tranxJsonData, fyList, tnxTypes, filterTypes;

    // const accessType = 4;
    const saveBtnTnx = ` <button type="submit" data-id="save" class="btn btn-primary">Submit</button>`;
    getTnxDataAjax();
    resetForm('#tnxForm', 'button[href="#tnxAddModal"]')
    addSubmitBtn('#tnxAddModalSubmitBtn', saveBtnTnx)
    $(document).on('click', '#addTranxModalBtn', function() {
        addSubmitBtn('#tnxAddModalSubmitBtn', saveBtnTnx)
    })

    function getTnxDataAjax() {
        $.ajax({
            url: '/getListOfTranxJsonAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                tranxJsonData = data.tnxList;
                fyList = data.fyList;
                tnxTypes = Object.entries(data.tnxTypes).map(([key, value]) => {
                    return {
                        id: key,
                        text: value
                    };
                });
                loadSelect('tnx_fin_year', fyList, 'id', 'name', ' Select Financial Year')
                loadSelect('tnx_type', tnxTypes, 'id', 'text', 'Select Transaction Type')
                loadSelect('', fyList, 'id', 'name', 'Sort by year', "fyDd")
                loadSelect('', tnxTypes, 'id', 'text', 'Sort by transaction', 'txTy')
                loadTnxTable(tranxJsonData);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        })
    }

    function loadTnxTable(filterData) {
        const tnxData = currentYearTranx()
        const data = filterData === undefined ? tnxData : filterData;
        $('#tnxTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                tnx_id,
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateTranx" data-id="${tnx_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${tnx_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${tnx_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${tnx_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = val.tnx_status == '1' ? dsBtn : enBtn;
            // let access = index + 1
            let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${val.tnx_format_name}</td>
                                <td>${fyList[val.tnx_fin_year-1].name}</td>
                                <td>${tnxTypes[val.tnx_type-1].text}</td>
                                <td>${val.tnx_prefix}${val.tnx_num_starter}${val.tnx_suffix}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#tnxTableBody').append(output);
    }
    $("form#tnxForm").submit(function(e) {
        e.preventDefault();
        var opt = $(e.originalEvent.submitter).data("id")
        var url = opt === 'save' ? '/saveTranxDataAjax' : '/updateTranxDataAjax';
        var formData = $(this).serialize();

        if (opt !== 'save') {
            var tranxId = $('#updateTnx').attr('data-tranxid');
            formData += "&tnxId=" + tranxId;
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
                tranxJsonData = data.tnxList;
                loadTnxTable(tranxJsonData);
                $('#tnxAddModal').modal('hide');
                addSubmitBtn('#tnxAddModalSubmitBtn', saveBtnTnx)


            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        });
    });

    $(document).on('change', '#tnx_type', function() {
        let type = $(this).val();
        $('.roll').toggle(type == 8 || type == 9 || type == 5 || type == 12 || type == 14);
    });

    $(document).on('change', '#txTy', function() {
        let type = $(this).val();
        let data = filterTypes ?? tranxJsonData;
        console.log('a' + type + 'b');
        if (type) {
            let fdata = data.filter(ele => ele.tnx_type == type);
            loadTnxTable(fdata);
        } else {
            loadTnxTable(data);
        }


    });

    $(document).on('change', '#fyDd', function() {
        let year = $(this).val();
        if (tranxJsonData) {
            filterTypes = tranxJsonData.filter(ele => ele.tnx_fin_year == year);
            loadTnxTable(filterTypes);

        }
    });


    function currentYearTranx() {
    const fyData = fyList.filter(fy => fy.status == 1);

    if (fyData.length === 0) {
        return []; // No financial year with status 1 found
    }

    return tranxJsonData.filter(ele => ele.tnx_fin_year == fyData[0].id);
}

    $(document).on('click', '.updateTranx', function() {
        const tranxId = $(this).data('id');
        const foundData = tranxJsonData.find(tranx => tranx.tnx_id == tranxId);

        if (foundData) {
            const fields = [
                'tnx_renewal', 'tnx_fin_year', 'tnx_type', 'tnx_prefix',
                'tnx_num_starter', 'tnx_suffix', 'tnx_format_name',
                'tnx_challan_title', 'tnx_invoice_title', 'tnx_rollNum_starter',
                'tnx_rollPrefix'
            ];

            fields.forEach(field => {
                $(`#${field}`).val(foundData[field]);
                if (field === 'tnx_fin_year' || field === 'tnx_type') {
                    $(`#${field}`).change();
                }
            });
            const updateBtn = ` <button type="submit" id="updateTnx" data-id=" update" data-tranxid="${tranxId} " class="btn btn-primary">Update</button>`;
            addSubmitBtn('#tnxAddModalSubmitBtn', updateBtn)
        }
        $('#tnxAddModal').modal('show');
    });

    $(document).on('click', '.disable, .enable', function() {
        const tranxIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(tranxIdForStatus, acceessStatus);
    });

    function changeUsersAccess(tranxIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/changeTranxStatusAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                tranxIdForStatus: tranxIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Update', 'success')
                tranxJsonData = data.tnxList;
                loadTnxTable(data.tnxList);
            },
            error: function(xhr) {
                $('.overlay').addClass("noneGroup");
                toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
            }
        });
    }
    setupPrintButton('tryBtn', 'tnxTable');

    function setupPrintButton(buttonId, tableId) {
        $('#' + buttonId).click(function() {
            var printContents = $('#' + tableId).prop('outerHTML');
            var originalContents = $('body').html();
            $('body').html(printContents);
            window.print();
            $('body').html(originalContents);
        });
    }
</script>