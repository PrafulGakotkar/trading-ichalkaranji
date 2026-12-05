<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    .btn-icon {
        border: none;
        border-radius: 4px;
        font-size: larger;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h5 class="mb-0"><?php echo  $userData->menuRemark; ?>
                    <c style="float: right;"><input type="button" class="btn btn-small btn-primary newUser" data-bs-toggle="modal" data-bs-target="#userModal" value="+ User"></c>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12">
                        <div class="mb-3">
                            <input class="form-control" type="text" name="searchUser" id="searchUser" placeholder="Search By User Name.....">
                        </div>
                        <div class="mb-3  table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>User Name</th>
                                        <th>Contact</th>
                                        <th>DOB</th>
                                        <th>Gender</th>
                                        <th>User Role</th>
                                        <th>Assigned Menu</th>
                                        <th>Assigned Shops</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="userListView">
                                    <tr>
                                        <td colspan='8'><i class='bx bx-loader-alt bx-spin'></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end main content-->
<!-- JAVASCRIPT -->
<div class="modal fade " id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="saveUserForm">
                <div class="modal-header">
                    <h5 class="modal-title">Manage User Details
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="px-4">
                    <div class="row g-3">
                        <div class="col-sm-12 col-md-8 col-lg-8">
                            <div>
                                <label for="userFirstName">User Name</label>
                                <input type="text" class="form-control" id="userFirstName" name="userFirstName" placeholder="User Name" required>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-4 col-lg-4">

                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="userMobile">User Phone</label>
                                <input type="text" class="form-control" id="userMobile" name="userMobile" placeholder="User Phone" pattern="\d{10}" title="Please enter a valid 10-digit phone number" required>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="userEmail">User Email</label>
                                <input type="text" class="form-control" id="userEmail" name="userEmail" placeholder="User Email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" title="Please enter a valid email address" required>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="userDOB">Date of Birth</label>
                                <input type="Date" class="form-control" id="userDOB" name="userDOB" placeholder="User DOB" required>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="userGender">User Gender</label>
                                <select class=" browser-default form-control " name="userGender" id="userGender">
                                    <option value="m">Male</option>
                                    <option value="f">Female</option>
                                    <option value="t">Transgender</option>
                                </select>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-8 col-lg-8">
                            <div>
                                <label for="tlc_address">User Address</label>
                                <input class="form-control" name="tlc_address" id="tlc_address" cols="3" rows="2" placeholder="User Address" />
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-4 col-lg-4">
                            <div>
                                <label for="tlc_city">City</label>
                                <input class="form-control" name="tlc_city" id="tlc_city" cols="3" rows="2" placeholder="City Name" />
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="tlc_state">State</label>
                                <input class="form-control" name="tlc_state" id="tlc_state" cols="3" rows="2" placeholder="State Name" />
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="tlc_pin">PIN</label>
                                <input class="form-control" name="tlc_pin" id="tlc_pin" cols="3" rows="2" placeholder="PIN Code" />
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div>
                                <label for="userRole">User Role</label>
                                <select class="select2 browser-default userRoleToUpdate form-control w-100" style="width: 100%!important;" name="userRole" id="userRole" required>
                                    <option value="">Please Select Role</option>
                                    <?php
                                    $roleArray = roleArray;
                                    unset($roleArray['1']);
                                    if ($userData->userRole != 1) {
                                        unset($roleArray['2']);
                                    }
                                    foreach ($roleArray as $key => $value) { ?>
                                        <option value="<?php echo $key; ?>">
                                            <?php echo $value; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div><!--end col-->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div id="TLforEmp">

                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light modal-action modal-close" data-bs-dismiss="modal">Close</button>
                    <span id="fromBtnSpan">
                        <button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="pages_js/common_fun_js/erp_user_registration_page.js"></script>