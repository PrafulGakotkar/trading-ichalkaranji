<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade show" id="processAddModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="processForm">
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4 col-lg-12">
                            <label class="form-label" for="process_name">Process Name *</label>
                            <input class="form-control" type="text" name="process_name" id="process_name" required>
                        </div>
                        <div class="col-md-4 col-lg-6">
                            <label class="form-label" for="process_gst">GST  *</label>
                            <select class="form-select" name="process_gst" id="process_gst" required>
                            </select>
                        </div>
                        <div class="col-md-4 col-lg-6">
                            <label class="form-label" for="process_hsn"> HSN  *</label>
                            <select class="form-select" name="process_hsn" id="process_hsn" required>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="processAddModalSubmitBtn">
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
                <input class="form-control w-25 float-end mx-1" id="sort"  title="Sort by Process Name" placeholder="Sort by Process Name">
                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" id="addProcessBtn" href="#processAddModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="processTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Process Name</th>
                                <th>GST </th>
                                <th>HSN</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="processTableBody">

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
    let processJsonData, gstJsonData, hsnJsonData;

    // const accessType = 4;
    const saveBtnTnx = ` <button type="submit" data-id="save" class="btn btn-primary">Submit</button>`;
    getTnxDataAjax();
    resetForm('#processForm', 'button[href="#processAddModal"]')
    addSubmitBtn('#processAddModalSubmitBtn', saveBtnTnx)
    $(document).on('click', '#addProcessBtn', function() {
        addSubmitBtn('#processAddModalSubmitBtn', saveBtnTnx)
    })

    function getTnxDataAjax() {
        $.ajax({
            url: '/getListOfProcessJsonAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            dataType: 'json',
            success: function(data) {
                processJsonData = data.processList;
                gstJsonData = data.gstList;
                hsnJsonData = data.hsnList;
                loadSelect('process_gst', gstJsonData, 'tgl_id', 'tgl_gst_per', ' Select GST')
                loadSelect('process_hsn', hsnJsonData, 'thl_id', 'thl_hsn', 'Select HSN')
                loadTnxTable(processJsonData);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        })
    }

    function loadTnxTable(filterData) {
        const data = filterData === undefined ? processData : filterData;
        $('#processTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                process_id,
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateProcess" data-id="${process_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${process_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${process_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${process_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = val.process_status == '1' ? dsBtn : enBtn;
            // let access = index + 1
            let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${val.process_name}</td>
                                <td>${val.tgl_gst_per}</td>
                                <td>${val.process_hsn}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#processTableBody').append(output);
    }
    $("form#processForm").submit(function(e) {
        e.preventDefault();
        var opt = $(e.originalEvent.submitter).data("id")
        var url = opt === 'save' ? '/saveProcessDataAjax' : '/updateProcessDataAjax';
        var formData = $(this).serialize();

        if (opt !== 'save') {
            var processId = $('#updateTnx').attr('data-processId');
            formData += "&processId=" + processId;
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
                processJsonData = data.processList;
                loadTnxTable(data.processList);
                $('#processAddModal').modal('hide');
                addSubmitBtn('#processAddModalSubmitBtn', saveBtnTnx)

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(message, 'danger')
                console.error("Error details:", xhr);
            }
        });
    });

 
    

    $(document).on('input blur', '#sort', function() {
        let name = $(this).val().toLowerCase();
        if (processJsonData) {
            let filterTypes = processJsonData.filter(ele => ele.process_name.toLowerCase().includes(name));
            loadTnxTable(filterTypes);
        }
    });


    $(document).on('click', '.updateProcess', function() {
        const processId = $(this).data('id');
        const foundData = processJsonData.find(tranx => tranx.process_id == processId);

        if (foundData) {
            const fields = [
                'process_name', 'process_gst', 'process_hsn',
          
            ];

            fields.forEach(field => {
                $(`#${field}`).val(foundData[field]);
                if (field === 'process_gst' || field === 'process_hsn') {
                    $(`#${field}`).change();
                }
            });
            const updateBtn = ` <button type="submit" id="updateTnx" data-id=" update" data-processId="${processId} " class="btn btn-primary">Update</button>`;
            addSubmitBtn('#processAddModalSubmitBtn', updateBtn)
        }
        $('#processAddModal').modal('show');
    });

    $(document).on('click', '.disable, .enable', function() {
        const processIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(processIdForStatus, acceessStatus);
    });

    function changeUsersAccess(processIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/changeProcessStatusAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                processIdForStatus: processIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Upadte', 'success')
                processJsonData = data.processList;
                loadTnxTable(data.processList);
            },
            error: function(xhr) {
                $('.overlay').addClass("noneGroup");
                toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
            }
        });
    }
    setupPrintButton('tryBtn', 'processTable');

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