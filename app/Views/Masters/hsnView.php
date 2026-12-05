<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addHsn'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#hsnModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="hsnTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>HSN</th>
                                <th>Remark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="hsnTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- end main content-->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="pages_js\common\add_hsn.js"></script>
<script src="pages_js\masters\hsn_master.js"></script>
<!-- <script src="assets/dropify/dropify.js"></script>
<script src="/app-assets/js_pages/common/add_gst.js"></script>
<script src="/app-assets/js_pages/common/add_hsn.js"></script>
<script src="/app-assets/js_pages/masters/hsnAndGst_master.js"></script> -->