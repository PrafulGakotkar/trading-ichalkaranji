<?php echo view('commFile/header'); ?>
<link rel="stylesheet" href="assets/featured/dropify/css/dropify.min.css" />
<?php echo view('commFile/navbar'); ?>
<?php
$comp_name = '';
$comp_registration_auth = '';
$comp_registration_no = '';
$comp_gstn = '';
$comp_state_code = '';
$comp_pan = '';
$comp_tan = '';
$comp_reg_add = '';
$comp_reg_city = '';
$comp_reg_state = '';
$comp_reg_pin = '';
$comp_corp_add = '';
$comp_corp_city = '';
$comp_corp_state = '';
$comp_corp_pin = '';
$comp_phone = '';
$comp_email = '';
$comp_website = '';
$comp_logo = '';
$compLogoUrlData = '';
if (!empty($companyData)) {
    $comp_name = $companyData->comp_name;
    $comp_registration_auth = $companyData->comp_registration_auth;
    $comp_registration_no = $companyData->comp_registration_no;
    $comp_gstn = $companyData->comp_gstn;
    $comp_state_code = $companyData->comp_state_code;
    $comp_pan = $companyData->comp_pan;
    $comp_tan = $companyData->comp_tan;
    $comp_reg_add = $companyData->comp_reg_add;
    $comp_reg_city = $companyData->comp_reg_city;
    $comp_reg_state = $companyData->comp_reg_state;
    $comp_reg_pin = $companyData->comp_reg_pin;
    $comp_corp_add = $companyData->comp_corp_add;
    $comp_corp_city = $companyData->comp_corp_city;
    $comp_corp_state = $companyData->comp_corp_state;
    $comp_corp_pin = $companyData->comp_corp_pin;
    $comp_phone = $companyData->comp_phone;
    $comp_email = $companyData->comp_email;
    $comp_website = $companyData->comp_website;
    $comp_logo = $companyData->comp_logo;
    if ($comp_logo) {
        $compLogoUrlData = ' data-default-file= "app-assets/images/' . $comp_logo . '"';
    } else {
        $compLogoUrlData = '';
    }
}
?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-sm-12 xl-100">
                <div class="card">
                    <div class="card-content">
                        <div class="card-header">
                            <h4 class="card-title"><?php echo  $userData->menuRemark; ?>
                            </h4>
                        </div>
                        <div class="card-body">
                            <form id="companyForm" class="row">
                                <div class="col-lg-12">
                                    <h6 class="card-title" style="background: grey;padding: 0px 9px;color: white;">Company Info
                                    </h6>
                                </div>
                                <div class="col l8">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_name">Name of Company</label>
                                        <input type="text" class="form-control kycInput" id="comp_name" name="comp_name" value="<?php echo $comp_name; ?>" placeholder="Company Name">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_registration_auth">Company Registration Authority</label>
                                        <input type="text" class="form-control kycInput" id="comp_registration_auth" name="comp_registration_auth" value="<?php echo $comp_registration_auth; ?>" placeholder="Company Registration Authority ,eg. MCA ">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_registration_no">Company Registration No</label>
                                        <input type="text" class="form-control kycInput" id="comp_registration_no" name="comp_registration_no" value="<?php echo $comp_registration_no; ?>" placeholder="Company Registration No">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h6 class="card-title" style="background: grey;padding: 0px 9px;color: white;">Legal Info
                                    </h6>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_gstn">GSTIN No</label>
                                        <input type="text" class="form-control kycInput" id="comp_gstn" name="comp_gstn" value="<?php echo $comp_gstn; ?>" placeholder="GSTIN No">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_state_code">State Code</label>
                                        <input type="text" class="form-control kycInput" id="comp_state_code" name="comp_state_code" value="<?php echo $comp_state_code; ?>" placeholder="State Code e.g. 27 for Maharashtra">
                                    </div>
                                </div>
                                <!-- Bank Details -->
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_pan">PAN No</label>
                                        <input type="text" class="form-control kycInput" id="comp_pan" name="comp_pan" value="<?php echo $comp_pan; ?>" placeholder="PAN No">
                                    </div>
                                </div>
                                <!-- Registered Office Address -->
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_tan">TAN No</label>
                                        <input type="text" class="form-control kycInput" id="comp_tan" name="comp_tan" value="<?php echo $comp_tan; ?>" placeholder="TAN No">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h6 class="card-title" style="background: grey;padding: 0px 9px;color: white;">Contact Info
                                    </h6>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_phone">Contact No</label>
                                        <input type="text" class="form-control kycInput" id="comp_phone" name="comp_phone" value="<?php echo $comp_phone; ?>" placeholder="Contact No">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_email">Email Id</label>
                                        <input type="text" class="form-control kycInput" id="comp_email" name="comp_email" value="<?php echo $comp_email; ?>" placeholder="Email Id">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_website">Website</label>
                                        <input type="text" class="form-control kycInput" id="comp_website" name="comp_website" value="<?php echo $comp_website; ?>" placeholder="Website URL">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_reg_add">
                                            Registered Address
                                        </label>
                                        <input type="text" class="form-control kycInput" id="comp_reg_add" name="comp_reg_add" value="<?php echo $comp_reg_add; ?>" placeholder="Address @ Registered Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_reg_city">Registered Town</label>
                                        <input type="text" class="form-control kycInput" id="comp_reg_city" name="comp_reg_city" value="<?php echo $comp_reg_city; ?>" placeholder="Town @ Registered Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_reg_state">Registered State</label>
                                        <input type="text" class="form-control kycInput" id="comp_reg_state" name="comp_reg_state" value="<?php echo $comp_reg_state; ?>" placeholder="State @ Registered Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_reg_pin">Registered PIN</label>
                                        <input type="text" class="form-control kycInput" id="comp_reg_pin" name="comp_reg_pin" value="<?php echo $comp_reg_pin; ?>" placeholder="PIN @ Registered Office">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_corp_add">Corporate Address</label>
                                        <input type="text" class="form-control kycInput" id="comp_corp_add" name="comp_corp_add" value="<?php echo $comp_corp_add; ?>" placeholder="Address @ Corporate Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_corp_city">Corporate Town</label>
                                        <input type="text" class="form-control kycInput" id="comp_corp_city" name="comp_corp_city" value="<?php echo $comp_corp_city; ?>" placeholder="Town @ Corporate Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_corp_state">Corporate State</label>
                                        <input type="text" class="form-control kycInput" id="comp_corp_state" name="comp_corp_state" value="<?php echo $comp_corp_state; ?>" placeholder="State @ Corporate Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_corp_pin">Corporate PIN</label>
                                        <input type="text" class="form-control kycInput" id="comp_corp_pin" name="comp_corp_pin" value="<?php echo $comp_corp_pin; ?>" placeholder="PIN @ Corporate Office">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="comp_logo">Logo Image</label>
                                        <input type="file" class="dropify" name="comp_logo" id="comp_logo" data-allowed-file-extensions="jpg jpeg png gif svg" <?php echo $compLogoUrlData; ?> data-max-file-size-preview="1M" />
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-primary compSub">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div>
</div>
<!-- end main content-->
<!-- JAVASCRIPT -->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/featured/dropify/js/dropify.min.js"></script>
<script>
    $(document).ready(function() {
        $('.dropify').dropify();
        var spinnerRow = "<tr><td colspan='9'><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span></td></tr>";
        var spinner = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
        $(document).on('submit', 'form#companyForm', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $('.compSub').html(spinner);
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: 'saveCompanyData',
                data: formData,
                method: 'post',
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status == 200) {
                        showNotification("Company Data Updated!", 'success');
                    }
                    $('.compSub').html('Submit');
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    $('.compSub').html('Submit');
                }
            })
        });

        // -==========================Manage Branches
        var branchesListData;

        function getListBranches() {
            var csrfToken = $('#csrf_token').val();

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
                    makeRejectionReasonList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }
        branchSaveBtn = `<button type="submit" data-value="save" class="branchSubmitBtn btn btn-primary">Save</button>`;
        $('form#saveBranchForm').submit(function(e) {
            e.preventDefault();
            $('.branchSubmitBtn').html(spinner).prop('disable', true)

            var formValues = $(this).serialize();
            var subType = $('.branchSubmitBtn').attr('data-value');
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
                        //get the list of saved data
                        branchesListData = data.branchesList;
                        makeRejectionReasonList()
                        refreshBranchForm();
                        showNotification("Branch Added", 'success');
                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            } else {
                var branchId = $('.branchSubmitBtn').attr('data-branchId');
                $.ajax({
                    type: 'POST',
                    url: 'updateBranchDataAjax',
                    data: formValues + '&id=' + branchId,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        branchesListData = data.branchesList;
                        makeRejectionReasonList()
                        refreshBranchForm();
                        showNotification("Updated!", 'success');

                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            }
        })

        function makeRejectionReasonList() {
            var newJsonReasonArray = [];
            var cntReason = 1;
            $.each(branchesListData, function(key, val) {
                var dataItem = [
                    cntReason,
                    val.branchName,
                    val.branchPerson,
                    val.branchContactNo + ' / ' + val.branchEmail,
                    val.branchAddress + ', ' + val.branchTown + ', ' + val.branchState + ', ' + val.branchPin,
                    '<button class="btn btn-sm rounded-pill btn-secondary editBranch" data-branchId="' + val.branchId + '">Edit</button><button class="btn btn-sm rounded-pill btn-secondary deleteBranch" data-branchId="' + val.branchId + '">Delete</button>',
                ];
                cntReason++;
                newJsonReasonArray.push(dataItem);
            })
            if ($.fn.DataTable.isDataTable('#branchTable')) {
                $('#branchTable').DataTable().destroy();
            }
            $('#branchTable').DataTable({
                data: newJsonReasonArray
            });
        }

        function refreshBranchForm() {
            $("form#saveBranchForm")[0].reset();
            $('#rejectFromBtnSpan').html(branchSaveBtn);
        }
        $(document).on('click', '.editBranch', function() {
            var branchId = $(this).attr('data-branchId');
            const branchData = branchesListData.find(brachDa => brachDa.branchId == branchId);
            $('#branchName').val(branchData.branchName);
            $('#branchPerson').val(branchData.branchPerson);
            $('#branchContactNo').val(branchData.branchContactNo);
            $('#branchEmail').val(branchData.branchEmail);
            $('#branchAddress').val(branchData.branchAddress);
            $('#branchTown').val(branchData.branchTown);
            $('#branchState').val(branchData.branchState);
            $('#branchPin').val(branchData.branchPin);
            var rejectionUpdateBtn = `<button type="button" data-value="save" class="refreshRejFormBtn btn btn-secondary">New</button><button type="submit" data-value="update" class="branchSubmitBtn btn btn-primary" data-branchId  ="${branchData.branchId}">Update</button>`;
            $('#rejectFromBtnSpan').html(rejectionUpdateBtn);
        })
        $(document).on('click', '.refreshRejFormBtn', function() {
            refreshBranchForm();
        })
        $(document).on('click', '.deleteBranch', function() {
            var branchId = $(this).attr('data-branchId');
            if (confirm('Are you sure, you want to delete a branch?')) {
                deleteTheBranch(branchId);
            }
        })

        function deleteTheBranch(branchId) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                type: 'POST',
                url: 'deleteBranchDataAjax',
                data: {
                    branchId: branchId
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    branchesListData = data.branchesList;
                    makeRejectionReasonList()
                    showNotification("Deleted!", 'success');
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }
        //-==========================Ends Manage Branches
    })
</script>