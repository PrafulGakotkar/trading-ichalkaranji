<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade show" id="fyAddModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Financial Year</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="fyAddModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12 ">
                            <label class="form-label" for="fyName">Name of Financial Year *</label>
                            <input class="form-control" type="text" name="fyName" id="fyName" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="fyStartDate">Start Date *</label>
                            <input class="form-control" type="date" name="fyStartDate" id="fyStartDate" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fyEndDate">End Date *</label>
                            <input class="form-control" type="date" name="fyEndDate" id="fyEndDate" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="fyAddModalSubmitBtn">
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

                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#fyAddModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="fyTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Financial Year</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="fyTableBody">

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
    var fyJsonData;

    // const accessType = 4;
    var saveBtnH = `<button type="submit" data-id="save" class="btn btn-primary">Submit</button>`;
    getFyDataAjax();
    resetForm('#fyAddModalForm', 'button[href="#fyAddModal"]')
    addSubmitBtn('#fyAddModalSubmitBtn', saveBtnH)
    $(document).on('click', '#tryBtn', function() {
        console.log('btn click');

        $('#fyAddModal').modal('close');
    })

    function getFyDataAjax() {
        $.ajax({
            url: '/getListOfFYJsonAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                fyJsonData = data.fyList;
                fyTableLoad(fyJsonData);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        })
    }

    function fyTableLoad(filterData) {
        const data = filterData === undefined ? fyJsonData : filterData;
        $('#fyTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                id,
                start_date,
                name,
                end_date,
                status
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary fyUpdate" data-id="${id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = status == '1' ? dsBtn : enBtn;
            let access = 4
            let actionBtn = getActionButtons(access, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${name}</td>
                                <td>${convertDateFormat(start_date)}</td>
                                <td>${convertDateFormat(end_date)}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#fyTableBody').append(output);
    }
    $("form#fyAddModalForm").submit(function(e) {
        e.preventDefault();
        var opt = $(e.originalEvent.submitter).data("id")
        console.log(opt);
        var url = opt === 'save' ? '/saveFYDataAjax' : '/updateFYDataAjax';
        var formData = $(this).serialize();

        if (opt !== 'save') {
            var fyid = $('#updateFy').attr('data-fyid');
            formData += "&fyId=" + fyid;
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
                fyJsonData = data.fyList;
                fyTableLoad();
                $('#fyAddModal').modal('hide');
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        });
    });



    $(document).on('click', '.fyUpdate', function() {
        const fyid = $(this).data('id');
        const foundData = fyJsonData.find(fy => fy.id == fyid);

        if (foundData) {
            const fields = {
                fyName: 'name',
                fyStartDate: 'start_date',
                fyEndDate: 'end_date'
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(foundData[val]);
            });
        }

        const updateBtn = ` <button type="submit" id="updateFy"  data-fyid="${fyid} " class="btn btn-primary">Update</button>`;
        addSubmitBtn('#fyAddModalSubmitBtn', updateBtn)
        $('#fyAddModal').modal('show');

    });

    $(document).on('click', '.disable, .enable', function() {
        const fyIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(fyIdForStatus, acceessStatus);
    });

    function changeUsersAccess(fyIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/changeFYStatusAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                fyIdForStatus: fyIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Upadte', 'success')
                fyJsonData = data.fyList;
                fyTableLoad();
            },
            error: function(xhr) {
                $('.overlay').addClass("noneGroup");
                toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
            }
        });
    }
    setupPrintButton('tryBtn', 'fyTable');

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