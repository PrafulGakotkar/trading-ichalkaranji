<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>

<div id="main">
    <div class="row">
        <div class="col s12">
            <div class="container">
                <div class="section">
                    <!-- Form with placeholder -->
                    <!-- Page Length Options -->
                    <div class="row">
                        <div class="col s12">
                            <div class="card">
                                <div class="card-content">
                                    <h4 class="card-title"><?php echo  $userData->menuRemark; ?> <c style="float: right;"><input type="button" class="btn btn-small grey addNewCustomer modal-trigger" href="#customerModal" value="+"></c>
                                        <div style="width:16rem;display:inline-block">
                                            <select class="select browser-default" id="ledgerTypeSort">
                                                <option value="all">All</option>
                                                <option value="2">Customer</option>
                                                <option value="3">Supplier</option>
                                                <option value="4">Customer & Supplier</option>
                                            </select>
                                        </div>
                                    </h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col s12 dataTables_wrapper no-footer scrolldiv">
                                            <table class="display  dataTables">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No.</th>
                                                        <th>Customer Name</th>
                                                        <th>Email</th>
                                                        <th>Contact Person</th>
                                                        <th>Phone</th>
                                                        <th>Address</th>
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
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div><!-- START RIGHT SIDEBAR NAV -->

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="/app-assets/js_pages/common/add_customer.js"></script>
<script src="/app-assets/js_pages/masters/customer_master.js"></script>