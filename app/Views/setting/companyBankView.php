<?php echo view('commFile/header.php'); ?>
<!--datatable css-->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<link href="assets/dropify/dropify.css" rel="stylesheet" type="text/css">
<input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">

<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Start Page Content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Manage Bank Accounts
                        <button type="button" class="btn btn-info btn-sm btn-label rounded-pill newUser" data-bs-toggle="modal" data-bs-target="#bankModal" style="float:right;"><i class=" ri-add-circle-line label-icon align-middle rounded-pill fs-lg me-2"></i>Add Bank Account</button>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="border border-dashed my-2"></div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <input class="form-control" type="text" name="searchUser" id="searchUser" placeholder="Search By Bank Name.....">
                            </div>
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Bank Name</th>
                                            <th>Account No</th>
                                            <th>IFSC Code</th>
                                            <th>ICMR</th>
                                            <th>Swift Code</th>
                                            <th>Address</th>
                                            <th>Bank Type</th>
                                            <th>UPI</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bankListView">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end col-->
    </div><!--end row-->
    <!-- End Page-content -->

</div>
<!-- end main content-->
<!-- JAVASCRIPT -->
<div class="modal fade" id="bankModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalgridLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Manage Company Bank Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveBankForm">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_name" class="form-label">Bank Name</label>
                                <input type="text" class="form-control" id="bnk_name" name="bnk_name" placeholder="Bank Name" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_acc_no" class="form-label">Account No</label>
                                <input type="text" class="form-control" id="bnk_acc_no" name="bnk_acc_no" placeholder="Account No" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_ifsc" class="form-label">IFSC Code</label>
                                <input type="text" class="form-control" id="bnk_ifsc" name="bnk_ifsc" placeholder="IFSC Code" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="bnk_address" name="bnk_address" placeholder="Bank Address" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_icmr" class="form-label">ICMR</label>
                                <input type="text" class="form-control" id="bnk_icmr" name="bnk_icmr" placeholder="ICMR No">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_swift" class="form-label">Swift</label>
                                <input type="text" class="form-control" id="bnk_swift" name="bnk_swift" placeholder="Swift Id">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_upi_id" class="form-label">UPI</label>
                                <input type="text" class="form-control" id="bnk_upi_id" name="bnk_upi_id" placeholder="UPI Id">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div>
                                <label for="bnk_acc_type" class="form-label">Bank Account Type</label>
                                <select class="form-control" name="bnk_acc_type" id="bnk_acc_type" required>
                                    <option value="2">Current Account</option>
                                    <option value="1">Saving Account</option>
                                </select>
                            </div>
                        </div><!--end col-->

                        <div class="col-lg-12">
                            <div class="stack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <span id="fromBtnSpan">
                                    <button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>
                                </span>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </form>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    $(document).ready(function() {
        var accessType = $('#user_mapped_excess').val();
        var bankTypeJson = <?php echo json_encode(bankAccType); ?>;
        const processing = 'Processing...'
        var spinnerRow = "<tr><td colspan='10'><i class='bx bx-loader-alt bx-spin' ></i></td></tr>";
        var spinner = "<i class='bx bx-loader-alt bx-spin' ></i>";
        menuSaveBtn = `<button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>`;
        $(document).on('click', '.newUser', function() {
            refreshUserForm();
        })

        function refreshUserForm() {
            $("form#saveBankForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $("#TLforEmp").html('');
        }
        var bankListData;
        var genderData;
        var statusTypeArray;
        $('form#saveBankForm').submit(function(e) {
            e.preventDefault();
            $('.overlay').removeClass("noneGroup");
            $('.userSubmitBtn').html(spinner).prop('disable', true);
            var formValues = $(this).serialize();
            var subType = $('.userSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveCompanyBankDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 200) {
                            //get the list of saved data
                            bankListData = data.bankList;
                            loadBankList()
                            refreshUserForm();
                            $('#bankModal').modal('hide');

                        } else {
                            $('.userSubmitBtn').html('Save');

                        }
                        Toastify({
                            text: data.msg,
                            duration: 3000
                        }).showToast();
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        Toastify({
                            text: "Something is wrong, Error Code: " + xhr.status + " ",
                            duration: 3000,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            },
                        }).showToast();
                        $('.userSubmitBtn').html('Save');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            } else {
                var bnk_id = $('.userSubmitBtn').attr('data-bnk_id');
                $.ajax({
                    type: 'POST',
                    url: 'updateCompanyBankDataAjax',
                    data: formValues + '&bnk_id=' + bnk_id,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        bankListData = data.bankList;
                        loadBankList()
                        refreshUserForm();
                        $('#bankModal').modal('hide');
                        Toastify({
                            text: "Bank Updated",
                            duration: 3000
                        }).showToast();
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        Toastify({
                            text: "Something is wrong, Error Code: " + xhr.status + " ",
                            duration: 3000,
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            },
                        }).showToast();
                        $('.userSubmitBtn').html('Update');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            }
        })
        getListOfBankAjax()

        function getListOfBankAjax() {
            var csrfToken = $('#csrf_token').val();
            $('#bankListView').html(spinnerRow);
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListOfBankListAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    bankListData = data.bankList;
                    genderData = data.genderListData;
                    userRoleData = data.userRole;
                    statusTypeArray = data.statusType;
                    loadBankList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    Toastify({
                        text: "Something is wrong, Error Code: " + xhr.status + " ",
                        duration: 3000,
                        style: {
                            background: "linear-gradient(to right, #00b09b, #96c93d)",
                        },
                    }).showToast();
                }
            });
        }
        $(document).on('keyup', '#searchUser', function() {
            loadBankList();
        })

        function loadBankList() {
            $('#bankListView').html('');
            var output = '';
            var cnt = 1;
            var userName = $('#searchUser').val();
            if (userName == '') {
                result = bankListData;
            } else {
                result = $.grep(bankListData, function(el) {
                    return el.bnk_name.toLowerCase().indexOf(userName) > -1;
                });
            }
            //accessType
            $.each(result, function(index, val) {

                var editBtn = '<button type="button" class="btn btn-primary btn-sm updateBank" data-id="' + val.bnk_id + '"><i class="bx bxs-edit" aria-hidden="true"></i></button>';
                var enBtn = '<button  type="button" class="btn-menu disable" data-id="' + val.bnk_id + '" data-user="' + val.bnk_name + '" value="Dis"><i class="bx bx-check-circle" aria-hidden="true"></i></button>';
                var dsBtn = '<button type="button" class="btn-menu enable" data-id="' + val.bnk_id + '" data-user="' + val.bnk_name + '" value="Ena" style="color:red;"><i class="bx bx-x-circle" aria-hidden="true"></i></button>';
                var actBtn = val.bnk_status == '1' ? enBtn : dsBtn;
                var actEditBtn = accessType >= '3' ? editBtn : ''
                var statusBtn = accessType == '4' ? actBtn : ''
                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.bnk_name}</td>
                                <td>${val.bnk_acc_no} </td>
                                <td>${val.bnk_ifsc} </td>
                                <td>${val.bnk_icmr} </td>
                                <td>${val.bnk_swift} </td>
                                <td>${val.bnk_address} </td>
                                <td>${bankTypeJson[val.bnk_acc_type]}</td>
                                <td>${val.bnk_upi_id}</td>
                                <td>${actEditBtn} ${statusBtn}</td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="9">No Data</td> </tr>`;
            }
            $('#bankListView').append(output);
        }

        // Upon click Edit Bank btn
        $(document).on('click', '.updateBank', function() {
            var bnk_id = $(this).attr('data-id');
            const foundUserData = bankListData.find(userDa => userDa.bnk_id == bnk_id);
            $('#bnk_name').val(foundUserData.bnk_name);
            $('#bnk_acc_no').val(foundUserData.bnk_acc_no);
            $('#bnk_ifsc').val(foundUserData.bnk_ifsc);
            $('#bnk_address').val(foundUserData.bnk_address);
            $('#bnk_icmr').val(foundUserData.bnk_icmr);
            $('#bnk_swift').val(foundUserData.bnk_swift);
            $('#bnk_upi_id').val(foundUserData.bnk_upi_id);
            $('#bnk_acc_type').val(foundUserData.bnk_acc_type).change();
            updateBtn = `<button type="submit" data-value="update" class="userSubmitBtn btn btn-primary"  data-bnk_id ="${foundUserData.bnk_id}">Update</button>`;
            $('#fromBtnSpan').html(updateBtn);
            $('#bankModal').modal('show');
        })


        $(document).on('click', '.disable', function() {
            var bnk_id = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 0;
            if (confirm('Do you wan to disable the access to ' + user + ' ?')) {
                changeStatus(bnk_id, updatedStatus);
            }
        })
        $(document).on('click', '.enable', function() {
            var bnk_id = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the access to ' + user + ' ??')) {
                changeStatus(bnk_id, updatedStatus);
            }
        })

        function changeStatus(bnk_id, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/changeCompanyBankStatus",
                method: "POST",
                data: {
                    bnk_id: bnk_id,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    bankListData = data.bankList;
                    loadBankList()
                    refreshUserForm();
                    Toastify({
                        text: "Client Status Updated",
                        duration: 3000
                    }).showToast();
                },
                error: function(xhr) {
                    Toastify({
                        text: "Something is wrong, Error Code: " + xhr.status + " ",
                        duration: 3000,
                        style: {
                            background: "linear-gradient(to right, #00b09b, #96c93d)",
                        },
                    }).showToast();
                }
            })
        } //end of changeStatus function
    })
</script>