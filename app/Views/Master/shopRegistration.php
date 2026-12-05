<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="compForm">
                <div class="modal-header">
                    <h5 class="modal-title">Manage Shop / Warehouse
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="px-4">
                    <div id="yarnDataSelected">
                        <div class="row">
                            <div class="input-field col-lg-8 col-sm-12">
                                <label for="compName">Name of Facility</label>
                                <input class="comInput form-control" type="text" name="compName" id="compName" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="shopShortCode">Short Code</label>
                                <input class="comInput form-control" type="text" name="shopShortCode" id="shopShortCode" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compAuthPer">Authorized Person </label>
                                <input class="comInput form-control" type="text" name="compAuthPer" id="compAuthPer" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compDesignation">Designation</label>
                                <input class="comInput form-control" type="text" name="compDesignation" id="compDesignation" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compContact">Contact No</label>
                                <input class="comInput form-control" type="text" name="compContact" id="compContact">
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compEmail">Email</label>
                                <input class="comInput form-control" type="text" name="compEmail" id="compEmail">
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compGst">GSTIN No</label>
                                <input class="comInput form-control" type="text" name="compGst" id="compGst" required>
                            </div>
                            <div class="input-field col l8 s12 ">
                                <label for="compAdd">Address</label>
                                <input class="comInput form-control" type="text" name="compAdd" id="compAdd" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compTown">City</label>
                                <input class="comInput form-control" type="text" name="compTown" id="compTown" required>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compState">State</label>
                                <select class="comInput form-control" name="compState" id="compState" required>
                                    <?php if (!empty($stateData)) {
                                        foreach ($stateData as $data) {
                                            echo '<option value="' . $data->state_code . '"> ' . $data->state_name . '</option>';
                                        }
                                    } ?>
                                </select>
                            </div>
                            <div class="input-field col-lg-4 col-sm-12">
                                <label for="compPin">PIN</label>
                                <input class="comInput form-control" type="text" name="compPin" id="compPin" required>
                            </div>

                            <div class="input-field col-lg-4 col-sm-12">
                                <label class=" from-label  active" for="compType">Facility Type</label>
                                <div class="select-wrapper">
                                    <select class="form-control" name="compType" id="compType" required>
                                        <option value="">Please Select</option>
                                        <?php
                                        foreach (compType as $key => $value) { ?>
                                            <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                                        <?php }
                                        ?>
                                    </select>
                                </div>
                            </div>


                            <div class="input-field col-lg-4 col-sm-12">
                                <label class="from-label  active" for="compGrp">Company</label>
                                <div class="select-wrapper">
                                    <select class="form-control" name="compGrp" id="compGrp">
                                        <option data-key="<?php echo $companyData->compid; ?>" value="<?php echo $companyData->compid; ?>"><?php echo $companyData->comp_name; ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="input-field col l12 s12">
                    <div class="modal-footer">
                        <span id="btnPostion"></span>

                        <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><input type="button" class="btn btn-primary btn-sm addComp modal-trigger" data-bs-toggle="modal" data-bs-target="#myModal" value="+"></c>
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col s12 dataTables_wrapper no-footer table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Shop / Warehouse</th>
                                    <th>Address</th>
                                    <th>Contact Details</th>
                                    <th>GST No</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="appendTable">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js/common_fun_js/shop_registration_page.js"></script>