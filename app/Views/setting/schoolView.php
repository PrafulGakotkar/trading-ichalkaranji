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
                    <h5 class="card-title mb-0">School Management
                        <button type="button" class="btn btn-info btn-sm btn-label rounded-pill newCity ms-2 " data-bs-toggle="modal" data-bs-target="#cityModal" style="float:right;"><i class=" ri-add-circle-line label-icon align-middle rounded-pill fs-lg ms-2"></i>Add
                            City</button>
                        <button type="button" class="btn btn-info btn-sm btn-label rounded-pill newUser" data-bs-toggle="modal" data-bs-target="#schoolModal" style="float:right;"><i class=" ri-add-circle-line label-icon align-middle rounded-pill fs-lg me-2"></i>Add
                            School</button>

                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="border border-dashed my-2"></div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <input class="form-control" type="text" name="searchSchool" id="searchSchool" placeholder="Search By School Name.....">
                            </div>
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>School Name</th>
                                            <th>Location </th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="schoolListView">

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
<div class="modal fade" id="schoolModal" tabindex="-1" role="dialog" aria-labelledby="schoolModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="schoolModalLabel">Manage School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveSchoolForm">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <div>
                                <label for="school_name" class="form-label">School Name</label>
                                <input type="text" class="form-control" id="school_name" name="school_name" placeholder="School Name" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="location" class="form-label">Location</label>
                                <select class="form-control" name="ms_location" id="location"></select>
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

<!-- city model  -->
<div class="modal fade" id="cityModal" tabindex="-1" role="dialog" aria-labelledby="cityModalLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cityModalLabel">Manage City</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveCityForm">
                    <div class="row g-3">

                        <div class="col-lg-8">
                            <div>
                                <label for="city_name" class="form-label">City</label>
                                <input type="text" class="form-control" id="city_name" name="city_name" placeholder="City Name " required>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="stack gap-2 justify-content-end mt-2">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <span id="fromBtnSpanCity">
                                    <button type="submit" data-value="save" class="userSubmitBtnCity btn btn-primary">Save</button>
                                </span>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </form>
                <div class="row">
                    <div class="border border-dashed my-2"></div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <input class="form-control" type="text" name="searchCity" id="searchCity" placeholder="Search By City Name.....">
                        </div>
                        <div class="mb-3  table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>City</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cityListView">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    $(document).ready(function() {
        var accessType = $('#user_mapped_excess').val();
        // var bankTypeJson = <?php echo json_encode(bankAccType); ?>;
        var spinnerRow = "<tr><td colspan='9'><i class='bx bx-loader-alt bx-spin' ></i></td></tr>";
        var spinner = "<i class='bx bx-loader-alt bx-spin' ></i>";
        menuSaveBtn = `<button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>`;
        $(document).on('click', '.newUser', function() {
            refreshUserForm();
        })

        function refreshUserForm() {
            $("form#saveSchoolForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $("#TLforEmp").html('');
        }
        var schoolListData;
        $('form#saveSchoolForm').submit(function(e) {
            e.preventDefault();
            $('.overlay').removeClass("noneGroup");
            $('.userSubmitBtn').html(spinner).prop("disable", true);
            var formValues = $(this).serialize();
            var subType = $('.userSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            console.log(subType);
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveSchoolDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 200) {
                            //get the list of saved data
                            schoolListData = data.schoolList;
                            loadSchoolList();
                            refreshUserForm();
                            $('#schoolModal').modal('close');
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
                var school_id = $('.userSubmitBtn').attr('data-id');
                console.log(school_id);
                $.ajax({
                    type: 'POST',
                    url: 'updateSchoolDataAjax',
                    data: formValues + '&school_id=' + school_id,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        schoolListData = data.schoolList;
                        loadSchoolList();
                        refreshUserForm();
                        $('#schoolModal').modal('close');
                        toastr.success(data.msg);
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
        getListOfSchoolAjax()

        function getListOfSchoolAjax() {
            var csrfToken = $('#csrf_token').val();
            $("#schoolListView").html(spinnerRow);
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListSchoolListAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    schoolListData = data.schoolList;
                    loadSchoolList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                }
            });
        }
        $(document).on('keyup', '#searchSchool', function() {
            loadSchoolList();
        })

        function loadSchoolList() {
            $('#schoolListView').html('');
            var output = '';
            var cnt = 1;
            var schoolName = $('#searchSchool').val();
            result = $.grep(schoolListData, function(el) {
                return el.school_name.toLowerCase().indexOf(schoolName) > -1;
            });
            //accessType
            $.each(result, function(index, val) {
                var editBtn = '<button type="button" class="btn btn-primary btn-sm updateSchool" data-id="' + val.school_id + '"><i class="bx bxs-edit"></i></button > ';
                var enBtn = '<button  type="button" class="btn-menu disable" data-id="' + val.school_id + '" data-user="' + val.school_name + '" value="Dis"><i class="bx bx-check-circle" aria-hidden="true"></i></button>';
                var dsBtn = '<button type="button" class="btn-menu enable" data-id="' + val.school_id + '" data-user="' + val.school_name + '" value="Ena" style="color:red;"><i class="bx bx-x-circle" aria-hidden="true"></i></button>';


                var actBtn = val.ms_status == '1' ? enBtn : dsBtn;


                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.school_name}</td>
                                <td>${val.city_name} </td>
                                <td>${editBtn} ${actBtn}</td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="9">No Data</td> </tr>`;
            }
            $('#schoolListView').append(output);
        }

        // Upon click Edit Bank btn
        $(document).on('click', '.updateSchool', function() {
            var school_id = $(this).attr('data-id');
            const foundSchoolData = schoolListData.find(userDa => userDa.school_id == school_id);
            $('#school_name').val(foundSchoolData.school_name);
            $('#location').val(foundSchoolData.ms_location).change();
            updateBtn = `<button type="submit" data-value="update" class="userSubmitBtn btn btn-primary"  data-id ="${foundSchoolData.school_id}">Update</button>`;
            $('#fromBtnSpan').html(updateBtn);
            $('#schoolModal').modal('show');
        })






        $(document).on('click', '.disable', function() {
            var userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 0;
            if (confirm('Do you wan to archive the ' + user + ' ?')) {
                changeStatus(userId, updatedStatus);
            }
        });
        $(document).on('click', '.enable', function() {
            var userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the ' + user + ' ??')) {
                changeStatus(userId, updatedStatus);
            }
        });

        function changeStatus(school_id, updatedStatus) {
            console.log(school_id);
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteSchoolDataAjax",
                method: "POST",
                data: {
                    school_id: school_id,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    schoolListData = data.schoolList;
                    loadSchoolList();
                    refreshUserForm();
                    toster.success(data.msg);
                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            });
        } //end of changeStatus function

        // function for city
        $(document).on('click', '.newCity', function() {
            refreshUserFormC();
        })
        var citySaveBtn = '<button type="submit" data-value="save" class="userSubmitBtnCity btn btn-primary">Save</button>';

        function refreshUserFormC() {
            $("form#saveCityForm")[0].reset();
            $('#fromBtnSpanCity').html(citySaveBtn);
        }
        var cityListData;
        $('form#saveCityForm').submit(function(e) {
            console.log("save function load");
            e.preventDefault();
            $('.overlay').removeClass("noneGroup");
            $('.userSubmitBtnCity').html(spinner).prop('disable', true);
            var formValues = $(this).serialize();
            let sub = $('.userSubmitBtnCity').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            console.log($('.userSubmitBtnCity').html());
            if (sub == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveCityDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 200) {
                            //get the list of saved data
                            cityListData = data.cityList;
                            loadCityList();
                            loadOptionsToSelect();
                            refreshUserFormC();
                            $('#cityModal').modal('close');

                        } else {
                            $('.userSubmitBtnCity').html('Save');
                        }
                        toastr.success(data.msg);
                        $('.overlay').addClass("noneGroup");
                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                        $('.userSubmitBtnCity').html('Save');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            } else {
                var city_id = $('.userSubmitBtnCity').attr('data-id');
                console.log(city_id);
                $.ajax({
                    type: 'POST',
                    url: 'updateCityDataAjax',
                    data: formValues + '&city_id=' + city_id,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data

                        cityListData = data.cityList;
                        loadCityList();
                        loadOptionsToSelect();
                        refreshUserFormC();
                        $('#cityModal').modal('close');
                        toastr.success('City Updated');

                    },
                    error: function(xhr) {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                        $('.userSubmitBtnCity').html('update');
                        $('.overlay').addClass("noneGroup");
                    }
                });
            }
        })
        getListOfCityAjax()

        function getListOfCityAjax() {
            var csrfToken = $('#csrf_token').val();
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListCityListAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    cityListData = data.cityList;
                    loadCityList();
                    loadOptionsToSelect();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            });
        }


        const loadOptionsToSelect = () => {
            $('#location').html('<option value="">Please Select City </option>')
            $.each(cityListData, function(ind, val) {
                $('#location').append('<option value="' + val.city_id + '">' + val.city_name + ' </option>');
            })
        }
        $(document).on('keyup', '#searchCity', function() {
            loadCityList();
        })

        function loadCityList() {
            console.log("city");
            $('#cityListView').html('');
            var output = '';
            var cnt = 1;
            var cityName = $('#searchCity').val();
            result = $.grep(cityListData, function(el) {
                return el.city_name.toLowerCase().indexOf(cityName) > -1;
            });


            console.log(result);

            //accessType
            $.each(result, function(index, val) {

                let editBtn = '<button type="button" class="btn btn-primary btn-sm updateCity" data-id="' + val.city_id + '"><i class="bx bxs-edit"></i></button > ';
                let enBtn = '<button  type="button" class="btn-menu disableCity" data-id="' + val.city_id + '" data-user="' + val.city_name + '" value="Dis"><i class="bx bx-check-circle" aria-hidden="true"></i></button>';
                let dsBtn = '<button type="button" class="btn-menu enableCity" data-id="' + val.city_id + '" data-user="' + val.city_name + '" value="Ena" style="color:red;"><i class="bx bx-x-circle" aria-hidden="true"></i></button>';

                let actBtn = val.city_status == '1' ? enBtn : dsBtn;


                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.city_name}</td>
                                <td>${editBtn} ${actBtn} </td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="9">No Data</td> </tr>`;
            }
            $('#cityListView').append(output);
        };

        // Upon click Edit Bank btn
        $(document).on('click', '.updateCity', function() {
            console.log("button edit click");
            var city_id = $(this).attr('data-id');
            console.log(cityListData);
            const foundCityData = cityListData.find(userDa => userDa.city_id == city_id);
            $('#city_name').val(foundCityData.city_name);
            updateBtn = `<button type="submit" data-value="update" class="userSubmitBtnCity btn btn-primary"  data-id ="${foundCityData.city_id}">Update</button>`;
            $('#fromBtnSpanCity').html(updateBtn);
            $('#cityModal').modal('show');
        });

        $(document).on('click', '.disableCity', function() {
            var userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 0;
            if (confirm('Do you wan to archive the ' + user + ' ?')) {
                changeStatus(userId, updatedStatus);
            }
        });
        $(document).on('click', '.enableCity', function() {
            let userId = $(this).attr('data-id');
            var user = $(this).attr('data-user');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the ' + user + ' ??')) {
                changeStatus(City_id, updatedStatus);
            }
        });

        function changeStatus(city_id, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteSchoolDataAjax",
                method: "POST",
                data: {
                    city_id: city_id,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    cityListData = data.cityList;
                    loadCityList();
                    refreshUserForm();
                    toster.success(data.msg);
                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            });
        }


    })
</script>