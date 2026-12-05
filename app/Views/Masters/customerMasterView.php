<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-3 py-2">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                    <c style="float: right;">
                        <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#customerModal"><i class='bx bx-plus'></i></button>
                    </c>
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="row" style="margin-bottom: 13px;">
                    <div class="col-8">
                        <input class="form-control" type="text" name="searchName" id="searchName" placeholder="Search by name">
                    </div>
                    <div class="col-4">
                        <select class="form-control" id="ledgerTypeSort">
                            <option value="all">All</option>
                            <option value="2">Customer</option>
                            <option value="3">Supplier</option>
                            <option value="4">Customer & Supplier</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered  text-start" id="customerTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>GST</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="customerTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_customer.js"></script>
<script src="pages_js\masters\customer_master.js"></script>