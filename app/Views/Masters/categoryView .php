<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCategory'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                </h5>

                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#categoryModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="categoryTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_category.js"></script>

<script>
    function categoryTableLoad(filterData) {
        const data = filterData === undefined ? categoryJsonData : filterData;
        $('#categoryTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                category_id,
                category_name,
                category_status
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary categoryUpdate" data-id="${category_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${category_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${category_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${category_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = dsBtn;
            let access = 4
            let actionBtn = getActionButtons(access, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${category_name}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#categoryTableBody').append(output);
    }




    $(document).on('click', '.categoryUpdate', function() {
        const categoryid = $(this).data('id');
        const foundData = categoryJsonData.find(category => category.category_id == categoryid);

        if (foundData) {
            const fields = {
                category_name: 'category_name',
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(foundData[val]);
            });
        }

        const updateBtn = ` <button type="submit" id="updateFy"  data-categoryid="${categoryid} " class="btn btn-primary">Update</button>`;
        addSubmitBtn('#categoryModalSubmitBtn', updateBtn)
        $('#categoryModal').modal('show');

    });

    $(document).on('click', '.disable, .enable', function() {
        const categoryIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(categoryIdForStatus, acceessStatus);
    });

    function changeUsersAccess(categoryIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/deleteCategoryAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                userId: categoryIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Upadte', 'success')
                categoryJsonData = data.categoryList;
                categoryTableLoad();
            },
            error: function(xhr) {
                $('.overlay').addClass("noneGroup");
                toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
            }
        });
    }
    setupPrintButton('tryBtn', 'categoryTable');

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