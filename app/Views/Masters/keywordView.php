<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents\addKeyword'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                </h5>

                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#keywordModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="keywordTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Keyword</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="keywordTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_keyword.js"></script>
<script>


    function keywordTableLoad(filterData) {
        const data = filterData === undefined ? keywordJsonData : filterData;
        $('#keywordTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                keyword_id,
                keyword_name,
                Keyword_status
            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary keywordUpdate" data-id="${keyword_id}"><i class='bx bx-pencil' ></i></button >`;
            let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${keyword_id}"><i class='bx bx-check-circle' ></i></button >`;
            let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${keyword_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${keyword_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn =  dsBtn ;
            let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${keyword_name}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#keywordTableBody').append(output);
    }



    $(document).on('click', '.keywordUpdate', function() {
        const keywordid = $(this).data('id');
        const foundData = keywordJsonData.find(keyword => keyword.keyword_id == keywordid);

        if (foundData) {
            const fields = {
                keyword_name: 'keyword_name',
            };

            $.each(fields, function(key, val) {
                $(`#${key}`).val(foundData[val]);
            });
        }

        const updateBtn = ` <button type="submit" id="updateKeyword"  data-keywordid="${keywordid} " class="btn btn-primary">Update</button>`;
        addSubmitBtn('#keywordModalSubmitBtn', updateBtn)
        $('#keywordModal').modal('show');

    });

    $(document).on('click', '.disable, .enable', function() {
        const keywordIdForStatus = $(this).data('id');
        const acceessStatus = $(this).hasClass('disable') ? 1 : 0;
        changeUsersAccess(keywordIdForStatus, acceessStatus);
    });

    function changeUsersAccess(keywordIdForStatus, acceessStatus) {
        const csrfToken = $('#csrf_token').val();
        return $.ajax({
            url: '/deleteKeywordAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                userId: keywordIdForStatus,
                acceessStatus: acceessStatus,
            },
            dataType: 'json',
            success: function(data) {
                showNotification('Status Upadte', 'success')
                keywordJsonData = data.keywordList;
                keywordTableLoad();
            },
            error: function(xhr) {
                $('.overlay').addClass("noneGroup");
                toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
            }
        });
    }
    setupPrintButton('tryBtn', 'keywordTable');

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