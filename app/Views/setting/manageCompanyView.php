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
                    <h5 class="card-title mb-0"><?php echo $title; ?>
                        <button type="button" class="btn btn-info btn-sm btn-label rounded-pill newUser" data-bs-toggle="modal" data-bs-target="#bankModal" style="float:right;"><i class=" ri-add-circle-line label-icon align-middle rounded-pill fs-lg me-2"></i>Add New Company</button>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="border border-dashed my-2"></div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <input class="form-control" type="text" name="searchData" id="searchData" placeholder="Search By Compony Name.....">
                            </div>
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Company Name</th>
                                            <th>Address </th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>PIN</th>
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
                <h5 class="modal-title" id="exampleModalgridLabel">Manage Company Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveCompanyForm">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div>
                                <label for="mci_name" class="form-label">Company Name*</label>
                                <input type="text" class="form-control" id="mci_name" name="mci_name" placeholder="Company Name" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="mci_city" class="form-label">Town /City</label>
                                <input type="text" class="form-control" id="mci_city" name="mci_city" placeholder="City Name">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div>
                                <label for="mci_address" class="form-label">Address*</label>
                                <input type="text" class="form-control" id="mci_address" name="mci_address" placeholder="Address" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="mci_phone" class="form-label">Phone*</label>
                                <input type="text" class="form-control" id="mci_phone" name="mci_phone" placeholder="Phone" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="mci_email" class="form-label">Email*</label>
                                <input type="text" class="form-control" id="mci_email" name="mci_email" placeholder="Company Email" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div>
                                <label for="mci_state" class="form-label">State</label>
                                <input type="text" class="form-control" id="mci_state" name="mci_state" placeholder="State Name">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="mci_pin" class="form-label">PIN</label>
                                <input type="text" class="form-control" id="mci_pin" name="mci_pin" placeholder="PIN Code">
                            </div>
                        </div>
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
        var spinnerRow = "<tr><td colspan='9'><i class='bx bx-loader-alt bx-spin' ></i></td></tr>";
        var spinner = "<i class='bx bx-loader-alt bx-spin' ></i>";
        menuSaveBtn = `<button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>`;
        $(document).on('click', '.newUser', function() {
            refreshUserForm();
        })

        function refreshUserForm() {
            $("form#saveCompanyForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $("#TLforEmp").html('');
        }
        var branchesListData;
        $('form#saveCompanyForm').submit(function(e) {
            e.preventDefault();
            $('.overlay').removeClass("noneGroup");
            $('.userSubmitBtn').html(spinner).prop('disable', true);
            var formValues = $(this).serialize();
            var subType = $('.userSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveBranchDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 200) {
                            //get the list of saved data
                            branchesListData = data.branchesList;
                            loadCompanyList()
                            refreshUserForm();
                            $('#bankModal').modal('hide');
                        } else {
                            $('.userSubmitBtn').html('Save').prop('disable', false);
                        }
                        toastr.info("Added");
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                        $('.userSubmitBtn').html('Save').prop('disable', false);
                        $('.overlay').addClass("noneGroup");
                    }
                });
            } else {
                var mci_id = $('.userSubmitBtn').attr('data-mci_id');
                $.ajax({
                    type: 'POST',
                    url: 'updateBranchDataAjax',
                    data: formValues + '&mci_id=' + mci_id,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        branchesListData = data.branchesList;
                        loadCompanyList()
                        refreshUserForm();
                        $('#bankModal').modal('hide');
                        toastr.info("Updated");
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                        $('.userSubmitBtn').html('Update').prop('disable', false);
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
                url: 'getLisOfBranchesData',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    branchesListData = data.branchesList;
                    loadCompanyList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            });
        }
        $(document).on('keyup', '#searchData', function() {
            loadCompanyList();
        })

        function loadCompanyList() {
            $('#bankListView').html('');
            var output = '';
            var cnt = 1;
            var searchData = $('#searchData').val();
            if (searchData == '') {
                result = branchesListData;
            } else {
                result = $.grep(branchesListData, function(el) {
                    return el.mci_name.toLowerCase().indexOf(searchData) > -1;
                });
            }
            //accessType
            $.each(result, function(index, val) {

                var editBtn = '<button type="button" class="btn btn-primary btn-sm updateBank" data-id="' + val.mci_id + '"><i class="bx bxs-edit"></i></button>';
                var enBtn = '<button  type="button" class="btn-menu disable" data-id="' + val.mci_id + '" data-user="' + val.mci_name + '" value="Dis"><i class="bx bx-check-circle" aria-hidden="true"></i></button>';
                var dsBtn = '<button type="button" class="btn-menu enable" data-id="' + val.mci_id + '" data-user="' + val.mci_name + '" value="Ena" style="color:red;"><i class="bx bx-x-circle" aria-hidden="true"></i></button>';
                var actBtn = val.mci_status == '1' ? enBtn : dsBtn;
                var actEditBtn = accessType >= '3' ? editBtn : ''
                var statusBtn = accessType == '4' ? actBtn : ''
                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.mci_name}</td>
                                <td>${val.mci_address} </td>
                                <td>${val.mci_phone} </td>
                                <td>${val.mci_email} </td>
                                <td>${val.mci_city} </td>
                                <td>${val.mci_state} </td>
                                <td>${val.mci_pin}</td>
                                <td>${actEditBtn} ${statusBtn}</td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="9">No Data</td> </tr>`;
            }
            $('#bankListView').append(output);
        }

        // Upon click Edit Company btn
        $(document).on('click', '.updateBank', function() {
            var mci_id = $(this).attr('data-id');
            const foundUserData = branchesListData.find(userDa => userDa.mci_id == mci_id);
            $('#mci_name').val(foundUserData.mci_name);
            $('#mci_address').val(foundUserData.mci_address);
            $('#mci_phone').val(foundUserData.mci_phone);
            $('#mci_email').val(foundUserData.mci_email);
            $('#mci_city').val(foundUserData.mci_city);
            $('#mci_state').val(foundUserData.mci_state);
            $('#mci_pin').val(foundUserData.mci_pin);
            updateBtn = `<button type="submit" data-value="update" class="userSubmitBtn btn btn-primary"  data-mci_id ="${foundUserData.mci_id}">Update</button>`;
            $('#fromBtnSpan').html(updateBtn);
            $('#bankModal').modal('show');
        })


        $(document).on('click', '.disable', function() {
            var mci_id = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 0;
            if (confirm('Do you wan to disable the compony name as " ' + user + '" ?')) {
                changeStatus(mci_id, updatedStatus);
            }
        })
        $(document).on('click', '.enable', function() {
            var mci_id = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the compony name as "' + user + '" ?')) {
                changeStatus(mci_id, updatedStatus);
            }
        })

        function changeStatus(mci_id, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteBranchDataAjax",
                method: "POST",
                data: {
                    mci_id: mci_id,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    branchesListData = data.branchesList;
                    loadCompanyList()
                    toastr.info("Updated");
                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            })
        } //end of changeStatus function
    })
</script>