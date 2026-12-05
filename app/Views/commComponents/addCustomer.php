
<div class="modal fade show" id="customerModal" style="z-index: 9999;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="customerModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-9 ">
                            <label class="form-label" for="customerName">Name *</label>
                            <input class="form-control" type="text" name="customerName" id="customerName" required>
                        </div>
                        <div class="col-md-3 ">
                            <label class="form-label" for="shortCode">Short Code </label>
                            <input class="form-control" type="text" name="shortCode" id="shortCode" >
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="customerEmail">Email *</label>
                            <input class="form-control" type="email" name="customerEmail" id="customerEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="customerPhone">Contact *</label>
                            <input class="form-control" type="tel" name="customerPhone" id="customerPhone" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="customerAddress">Address *</label>
                            <input class="form-control" type="text" name="customerAddress" id="customerAddress" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="customerPerson">Contact Person *</label>
                            <input class="form-control" type="text" name="customerPerson" id="customerPerson" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="customerTown">City *</label>
                            <input class="form-control" type="text" name="customerTown" id="customerTown" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="customerPin">Pin *</label>
                            <input class="form-control" type="text" name="customerPin" id="customerPin" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="customerPan">Pan NO *</label>
                            <input class="form-control" type="text" name="customerPan" id="customerPan" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="customerGST">Gst No </label>
                            <input class="form-control" type="text" name="customerGST" id="customerGST" >
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="customerState">State *</label>
                            <select class="form-select" name="customerState" id="customerState" required></select>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="ledgerType">Ledger Type *</label>
                            <select class="form-select" name="ledgerType" id="ledgerType" required>
                                <option value="2">Customer</option>
                                <option value="3">Supplier</option>
                                <option value="4">Customer & Supplier</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div id="customerModalSubmitBtn">
                        <button type="submit" data-id="save" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>

                </div>
            </form>
        </div>
    </div>
</div>
