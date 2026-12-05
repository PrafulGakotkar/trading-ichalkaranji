<?php echo view('commFile/header'); ?>
<link rel="stylesheet" href="assets/featured/dropify/css/dropify.min.css" />
<?php echo view('commFile/navbar'); ?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h5 class="mb-0"><?php echo  $userData->menuRemark; ?></h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tabs" data-bs-toggle="tab" href="#session" role="tab" aria-controls="session" aria-selected="false">Sessions</a></li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <form id="edit" class="row pt-3" enctype="multipart/form-data">
                            <input type="text" id="userId" name="userId" value="<?php echo $user->userId; ?>" hidden>
                            <input type="text" id="ledg_ref_id" name="ledg_ref_id" value="<?php echo $userData->ledg_ref_id; ?>" hidden>
                            <div class="col-s-12 col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="userFirstName">Name</label>
                                    <input type="text" class="form-control kycInput" id="userFirstName" name="userFirstName" value="<?php echo $user->userFirstName; ?>" placeholder="Name">
                                </div>
                            </div>
                            <div class="col-s-12 col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="userEmail">Email Id</label>
                                    <input type="text" class="form-control kycInput" id="userEmail" name="userEmail" value="<?php echo $user->userEmail; ?>" placeholder="Email Id " disabled>
                                </div>
                            </div>

                            <div class="col-sm-12 col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="userMobile">Mobile</label>
                                    <input type="text" class="form-control kycInput" id="userMobile" name="userMobile" value="<?php echo $user->userMobile; ?>" placeholder="Mobile">
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="userDOB">Date Of Birth</label>
                                    <input type="date" class="form-control kycInput" id="userDOB" name="userDOB" value="<?php echo $user->userDOB; ?>" placeholder="Date Of Birth">
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="tlc_address">Address</label>
                                    <input type="text" class="form-control" id="tlc_address" name="tlc_address" value="<?php echo $user->tlc_address; ?>" placeholder="Address">
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-4 m4">
                                <div>
                                    <label for="tlc_city" class="form-label">City</label>
                                    <input class="form-control" name="tlc_city" id="tlc_city" value="<?php echo $user->tlc_city; ?>" placeholder="City Name" />
                                </div>
                            </div><!--end col-->
                            <div class="col-sm-12 col-lg-4 m4">
                                <div>
                                    <label for="tlc_state" class="form-label">State</label>
                                    <input class="form-control" name="tlc_state" id="tlc_state" value="<?php echo $user->tlc_state; ?>" placeholder="State Name" />
                                </div>
                            </div><!--end col-->
                            <div class="col-sm-12 col-lg-4 m4">
                                <div>
                                    <label for="tlc_pin" class="form-label">PIN</label>
                                    <input class="form-control" name="tlc_pin" id="tlc_pin" value="<?php echo $user->tlc_pin; ?>" placeholder="PIN Code" />
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="userProfilePhoto">Profile Photo</label>
                                    <input type="hidden" id="userProfilePhoto_id" value="<?php echo $userData->userProfilePhoto; ?>">
                                    <input type="file" class="dropify" name="userProfilePhoto" id="userProfilePhoto" data-allowed-file-extensions="jpg jpeg png gif svg" data-max-file-size-preview="1M" />
                                </div>
                            </div>
                            <div class="col-lg-12 pt-3">
                                <!-- <input type="submit" class="btn btn-primary" id="submitBtn" value="Submit"> -->
                                <button style="float: left;" type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="session" role="tabpanel" aria-labelledby="session-tab">
                        <div class="row">
                            <div class="col-lg-9 mt-3">
                                <h5>Previous Login Session</h5>
                                <p class="fs-6">Last 15 Session</p>
                            </div>
                            <div class="col-lg-3 mt-3 text-center">
                                <button type="button" class="btn btn-info  btn-label rounded-pill ms-2 " id="logoutAll" data-id="<?php echo $user->userId; ?>">Exit All Sessions</button>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3  table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Start of Session</th>
                                                <th>End of Session</th>
                                                <th>IP Address</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableView">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-lg-6 main-header">
                    <h2>User<span>Profile </span></h2>
                </div>
                <div class="col-lg-6 breadcrumb-right">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/dashboard"><i class="pe-7s-home"></i></a></li>
                        <li class="breadcrumb-item"></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 xl-100">
                <div class="card">

                </div>
            </div>
        </div>
    </div>
</div>

<!-- end main content-->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/featured/dropify/js/dropify.min.js"></script>
<script src="pages_js/common_fun_js/profile_page.js"></script>