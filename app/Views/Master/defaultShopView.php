<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h5 class="mb-0">Select Location To Work default</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 scrolldiv table-responsive">
                        <table id="dwonloadTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Shop Name</th>
                                    <th>Address</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="appednTable">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="pages_js/common_fun_js/default_shop_page.js"></script>