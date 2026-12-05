<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    .btn-info {
        background-color: #06b5dd !important;
        border-color: #06b5dd !important;
    }

    .btn-light {
        background-color: #f8f5fd !important;
        border-color: #f8f5fd !important;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h5 class="mb-0"><?php echo  $userData->menuRemark; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 xl-100">
                        <!-- <div class="card"> -->
                        <!-- <div class="p-10"> -->
                        <div class="row">
                            <div class="col-lg-4 padding-none" style="border: 1px solid lightgrey;border-radius: 8px;">
                                <h5 style="border-bottom: 1px dashed lightgrey;padding: 18px 18px 0px 14px;">State List
                                    <?php if ($userData->mapped_excess >= 2) { ?>
                                        <i class="bx bx-plus-circle newEntry" data-load-modal="state" style="float: right;"></i>
                                    <?php } ?>
                                </h5>
                                <div id="stateListView">

                                </div>
                            </div>
                            <div class="col-lg-4 padding-none" style="border: 1px solid lightgrey;border-radius: 8px;">
                                <h5 style="border-bottom: 1px dashed lightgrey;padding: 18px 18px 0px 14px;">District List
                                    <?php if ($userData->mapped_excess >= 2) { ?><i class="bx bx-plus-circle newEntry" data-load-modal="district" style="float: right;"></i>
                                    <?php } ?>
                                </h5>
                                <div id="districtListView">

                                </div>
                            </div>
                            <div class="col-lg-4 padding-none" style="border: 1px solid lightgrey;border-radius: 8px;">
                                <h5 style="border-bottom: 1px dashed lightgrey;padding: 18px 18px 0px 14px;">Tahasil List
                                    <?php if ($userData->mapped_excess >= 2) { ?><i class="bx bx-plus-circle newEntry newEntryTahsil" data-load-modal="tahasil" style="float: right;"></i>
                                    <?php } ?>
                                </h5>
                                <div id="tahasilListView">

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
<div id="stateModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="stateForm">
                <div class="modal-header pt-2">
                    <h5 class="modal-title">Manage State
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="yarnDataSelected">
                        <div class="row">
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class="form-label" for="state_name">State Name *</label>
                                <input class="form-control " type="text" name="state_name" id="state_name" placeholder="State Name" required>
                            </div>
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class=" form-label" for="state_code">State Code *</label>
                                <input class="form-control" type="number" name="state_code" id="state_code" placeholder="State Code" required>
                            </div>
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class=" form-label" for="state_alpha">State Code Alphabetic</label>
                                <input class="form-control" type="text" name="state_alpha" id="state_alpha" placeholder="State Code Alphabetic">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="form-group col-lg-12 col-sm-12">
                        <span id="stateSubmitBtnDiv"></span>
                        <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="districtModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="districtForm">
                <div class="modal-header pt-2">
                    <h5 class="modal-title">Manage District
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="yarnDataSelected">
                        <div class="row">
                            <div class="form-group col-lg-8 col-sm-12">
                                <label class="form-label" for="district_name">District Name *</label>
                                <input class="form-control " type="text" name="district_name" id="district_name" placeholder="District Name" required>
                            </div>
                            <div class="form-group col-lg-8 col-sm-12">
                                <label class="form-label" for="district_code">District Code</label>
                                <input class="form-control " type="text" name="district_code" id="district_code" placeholder="District Code">
                            </div>
                            <div class="form-group col-lg-8 col-sm-12">
                                <label class=" form-label" for="report_description">State</label>
                                <select class="form-control" name="district_state" id="district_state" required></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="form-group col-lg-12 col-sm-12">
                        <span id="districtSubmitBtnDiv"></span>
                        <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Add Table to Sheet -->
<div id="tahasilModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="tahasilForm">
                <div class="modal-header pt-2">
                    <h5 class="modal-title">Manage Tahasil
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-lg-8 col-sm-12">
                            <label class="form-label" for="tahasil_name">Tahasil Name</label>
                            <input class="form-control" type="text" name="tahasil_name" id="tahasil_name" placeholder="Tahasil Name" required>
                        </div>
                        <div class="form-group col-lg-8 col-sm-12">
                            <label class=" form-label" for="district_state_tahasil">State</label>
                            <select class="form-control" name="tahasil_state" id="district_state_tahasil" required></select>
                        </div>

                        <div class="form-group col-lg-8 col-sm-12">
                            <label class=" form-label" for="tahasil_district">District</label>
                            <select class="form-control" name="tahasil_district" id="tahasil_district" required></select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="form-group col-lg-12 col-sm-12">
                        <span id="tahasilSubmitBtnDiv"></span>

                        <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js/common_fun_js/state_district_master_page.js"></script>