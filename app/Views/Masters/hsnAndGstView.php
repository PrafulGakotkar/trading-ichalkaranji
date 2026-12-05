<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addGst'); ?>
<?php echo view('commComponents/addHsn'); ?>

<div id="main">
    <div class="row">
        <div class="col s12">
            <div class="container">
                <div class="section">
                    <div class="row">
                        <div class="col s12">
                            <div class="card">
                                <div class="row">
                                    <div class="col s12">
                                        <ul class="tabs">
                                            <li class="tab col m3"><a class="active" href="#profile">GST</a></li>
                                            <li class="tab col m3"><a href="#session">HSN</a></li>
                                        </ul>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <div id="profile" class="col s12">
                                                <div class="card-header mb-3">
                                                    <h5 class="card-title mb-0">GST Details<c style="float: right;"><input type="button" class="btn btn-small grey addNewGst modal-trigger" href="#gstModal" value="+"></c>
                                                    </h5>
                                                </div>
                                                <div class="col l6">
                                                    <div class="mb-3  table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr. No.</th>
                                                                    <th>GST</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="gstTableView">

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="session" class="col s12">
                                            <div class="row">
                                                <div class="card-header mb-3">
                                                    <h5 class="card-title mb-0">HSN details<c style="float: right;"><input type="button" class="btn btn-small grey addNewHsn modal-trigger" href="#hsnModal" value="+"></c>
                                                    </h5>
                                                </div>

                                                <div class="col l6">
                                                    <div class="mb-3  table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr. No.</th>
                                                                    <th>HSN</th>
                                                                    <th>Remark</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="hsnTableView">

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
                </div>
            </div>
        </div>
    </div>
</div>


<!-- end main content-->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/dropify/dropify.js"></script>
<script src="/app-assets/js_pages/common/add_gst.js"></script>
<script src="/app-assets/js_pages/common/add_hsn.js"></script>
<script src="/app-assets/js_pages/masters/hsnAndGst_master.js"></script>