<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addTransport'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <h5 class="card-title"><?php echo  $userData->menuRemark; ?>
                </h5>
                <button type="button" class="btn btn-primary btn-sm flex-end" data-bs-toggle="modal" href="#transportModal"><i class='bx bx-plus'></i></button>
            </div>
            <div class="card-body text-center">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="transTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Transporter Name</th>
                                <th>Contact Name</th>
                                <th>Mobile No</th>
                                <th>TDS</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="transTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js\common\add_transport.js"></script>
<script src="pages_js\masters\transport_master.js"></script>