<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents\addCategory'); ?>
<div class="modal fade show" style="z-index: 9999;" id="unitModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="unitModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 ">
                            <label class="form-label" for="uni_name">Old Stock Unit *</label>
                            <input class="form-control" type="text" name="uni_name" id="uni_name" readonly>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="uni_name">Old Stock Quantity *</label>
                            <input class="form-control" type="text" name="uni_name" id="uni_name" readonly>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="uni_name">New Stock Unit *</label>
                            <input class="form-control" type="text" name="uni_name" id="uni_name" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="uni_name">New Stock Quantity  *</label>
                            <input class="form-control" type="text" name="uni_name" id="uni_name" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="uni_code"> Converted By *</label>
                            <input class="form-control" type="text" name="uni_code" id="uni_code" required>
                        </div>
                        
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="unitModalSubmitBtn">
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

                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#unitModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="unitTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Roll No </th>
                                <th>Old Stock Quantity</th>
                                <th>Old Unit</th>
                                <th>New Stock Quantity</th>
                                <th>New Unit</th>
                                <th>Converted By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="unitTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<!-- <script src="pages_js\common\add_unit.js"></script> -->

<script>
    let unitJsonData;
    getStockUnitDataAjax();
    resetForm("#unitModalForm", 'button[href="#unitModal"]');


    $("form#unitModalForm").submit(function(e) {
        e.preventDefault();
        var opt = $(e.originalEvent.submitter).data("id");
        console.log(opt);
        var url = opt === "save" ? "/saveUnitDetails" : "/updateUnitsDetails";
        var formData = $(this).serialize();

        if (opt !== "save") {
            var unitid = $("#unitUpdate").attr("data-unitid");
            formData += "&uid=" + unitid;
        }

        $.ajax({
            url: url,
            data: formData,
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            method: "post",
            dataType: "json",
            success: function(data) {
                var message = opt === "save" ? "Added" : "Updated";
                showNotification(message, "success");
                unitJsonData = data.unitListJson;
                unitTableLoad();
                $("#unitModal").modal("hide");
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, "danger");
                console.error("Error details:", xhr);
            },
        });

    });

    $(document).on("click", "#tryBtn", function() {
        console.log("btn click");

        $("#unitModal").modal("close");
    });

    function getStockUnitDataAjax() {
        $.ajax({
            url: "/getStockUnitsList",
            method: "post",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
            dataType: "json",
            success: function(data) {
                unitJsonData = data.stockUnitListJson;
                unitTableLoad(unitJsonData);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, "danger");
                console.error("Error details:", xhr);
            },
        });
    }

    function unitTableLoad(filterData) {
        const data = filterData === undefined ? unitJsonData : filterData;
        $('#unitTableBody').empty();
        var output = '';
        console.log(data, "Stock Unit Data");
        $.each(data, function(index, val) {
            let {
                id,
                roll_no,
                old_unit,
                old_stock_qty,
                new_unit,
                new_stock_qty,
                converted_by
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary unitUpdate" data-id="${id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${munId}"><i class='bx bx-printer'></i></button >`;
            // let actBtn = uni_status == '0' ? dsBtn : enBtn;
            // let actBtn = uni_status == '0' ? dsBtn : enBtn;
            let actionBtn = getActionButtons(accessType, editBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${roll_no}</td>
                                <td>${old_stock_qty}</td>
                                <td>${old_unit}</td>
                                <td>${new_stock_qty}</td>
                                <td>${new_unit}</td>
                                <td>${converted_by}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#unitTableBody').append(output);
    }




    $(document).on('click', '.unitUpdate', function() {
        const unitId = $(this).data('id');
        const foundData = unitJsonData.find(unit => unit.munId== unitId);

        if (foundData) {
            const fields = {
                uni_name: 'uni_name',
                uni_code: "uni_code",
                uni_step: 'uni_step',
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(foundData[val]);
            });
        }

        const updateBtn = ` <button type="submit" id="unitUpdate"  data-unitid="${unitId} " class="btn btn-primary">Update</button>`;
        addSubmitBtn('#unitModalSubmitBtn', updateBtn)
        $('#unitModal').modal('show');

    });

    $(document).on('click', '.disable, .enable', function() {
        const unitIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 0 : 1;
        changeUsersAccess(unitIdForStatus, acceessStatus);
    });

    function changeUsersAccess(unitIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/changeUnitStatus',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                userId: unitIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Update', 'success')
                unitJsonData = data.unitListJson;
                unitTableLoad();
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status , 'danger')
            }
        });
    }
    
</script>