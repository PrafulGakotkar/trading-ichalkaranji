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
                    <h5 class="card-title mb-0">Occupation Management
                        <button type="button" class="btn btn-info btn-sm btn-label rounded-pill newUser" data-bs-toggle="modal" data-bs-target="#occupationModal" style="float:right;"><i class=" ri-add-circle-line label-icon align-middle rounded-pill fs-lg me-2"></i>Add
                            Occupation</button>

                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="border border-dashed my-2"></div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <input class="form-control" type="text" name="searchUser" id="searchUser" placeholder="Search By Occupation Name.....">
                            </div>
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Occupation</th>
                                            <!-- <th>Location </th> -->
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="occupationListView">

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
<div class="modal fade" id="occupationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalgridLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Manage Occupation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveOccupationForm">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div>
                                <label for="occupation" class="form-label">Occupation</label>
                                <input type="text" class="form-control" id="occupation" name="occupation" placeholder="occupation" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 mt-2">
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
        var spinnerRow = "<tr><td colspan='9'><i class='bx bx-loader-alt bx-spin' ></i></td></tr>";
        var spinner = "<i class='bx bx-loader-alt bx-spin' ></i>";
        menuSaveBtn = `<button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>`;
        $(document).on('click', '.newUser', function() {
            refreshUserForm();
        })

        function refreshUserForm() {
            $("form#saveOccupationForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $("#TLforEmp").html('');
        }
        var occupationListData;
        $('form#saveOccupationForm').submit(function(e) {
            e.preventDefault();
            $('.overlay').removeClass("noneGroup");
            $('.userSubmitBtn').html(spinner).prop('disable', true)
            var formValues = $(this).serialize();
            var subType = $('.userSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveOccupationDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 200) {
                            //get the list of saved data
                            occupationListData = data.occupationList;
                            loadOccupationList()
                            refreshUserForm();
                            $('#OccupationModal').modal('hide');

                        } else {
                            $('.userSubmitBtn').html('Save');

                        }
                        toastr.success(data.msg);

                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                        $('.userSubmitBtn').html('Save');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            } else {
                var occupation_id = $('.userSubmitBtn').attr('data-id');
                console.log(occupation_id);
                $.ajax({
                    type: 'POST',
                    url: 'updateOccupationDataAjax',
                    data: formValues + '&occupation_id=' + occupation_id,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        occupationListData = data.occupationList;
                        toastr.success(data.msg)
                        loadOccupationList();
                        refreshUserForm();
                        $('#occupationModal').modal('hide');
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                        $('.userSubmitBtn').html('Update');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            }
        })
        getListOfOccupationAjax()

        function getListOfOccupationAjax() {
            var csrfToken = $('#csrf_token').val();
            $('#occupationListView').html(spinnerRow);

            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListOccupationAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    occupationListData = data.occupationList;
                    loadOccupationList();
                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                }
            });
        }
        $(document).on('keyup', '#searchUser', function() {
            loadOccupationList();
        })

        function loadOccupationList() {
            $('#occupationListView').html('');
            var output = '';
            var cnt = 1;
            var userName = $('#searchUser').val();
            if (!userName) {
                result = occupationListData;
            } else {
                result = $.grep(occupationListData, function(el) {
                    return el.occupation.toLowerCase().indexOf(userName) > -1;
                });
            }
            //accessType
            $.each(result, function(index, val) {
                console.log(val.occupation);
                var editBtn = '<button type="button" class="btn btn-primary btn-sm updateOccupation" data-id="' + val.occupation_id + '"><i class="bx bxs-edit"></i></button>';
                var enBtn = '<button  type="button" class="btn-menu disable" data-id="' + val.occupation_id + '" data-user="' + val.occupation + '" value="Dis"><i class="bx bx-check-circle" aria-hidden="true"></i></button>';
                var dsBtn = '<button type="button" class="btn-menu enable" data-id="' + val.occupation_id + '" data-user="' + val.occupation + '" value="Ena" style="color:red;"><i class="bx bx-x-circle" aria-hidden="true"></i></button>';

                var actBtn = val.ms_status == '1' ? enBtn : dsBtn;


                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.occupation}</td>
                                <td>${editBtn} ${actBtn}</td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="9">No Data</td> </tr>`;
            }
            $('#occupationListView').append(output);
        }

        // Upon click Edit Bank btn
        $(document).on('click', '.updateOccupation', function() {

            var occupation_id = $(this).attr('data-id');
            console.log(occupationListData);
            const foundOccupationData = occupationListData.find(userDa => userDa.occupation_id == occupation_id);
            $('#occupation').val(foundOccupationData.occupation);
            updateBtn = `<button type="submit" data-value="update" class="userSubmitBtn btn btn-primary"  data-id ="${foundOccupationData.occupation_id}">Update</button>`;
            $('#fromBtnSpan').html(updateBtn);
            $('#occupationModal').modal('show');
        })



        $(document).on('click', '.disable', function() {
            var userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 0;
            if (confirm('Do you wan to disable the access to ' + user + ' ?')) {
                changeStatus(userId, updatedStatus);
            }
        })
        $(document).on('click', '.enable', function() {
            var userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the access to ' + user + ' ??')) {
                changeStatus(userId, updatedStatus);
            }
        })

        function changeStatus(occupation_id, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteOccupationDataAjax",
                method: "POST",
                data: {
                    occupation_id: occupation_id,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    occupationListData = data.occupationList;
                    loadOccupationList();
                    refreshUserForm();
                    toster.success(data.msg);
                    $('.overlay').addClass("noneGroup");

                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                }
            })
        } //end of changeStatus function
    })
</script>