<div class="modal fade show" id="transportModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Transport</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="transportModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_comp_name">Transporter Name *</label>
                            <input class="form-control" type="text" name="trans_comp_name" id="trans_comp_name" placeholder="Transporter/ Company Name" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="trans_email">Email *</label>
                            <input class="form-control" type="email" name="trans_email" id="trans_email" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_address">Address *</label>
                            <input class="form-control" type="text" name="trans_address" id="trans_address" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="trans_town">City *</label>
                            <input class="form-control" type="text" name="trans_town" id="trans_town" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="trans_pin">Pin *</label>
                            <input class="form-control" type="text" name="trans_pin" id="trans_pin" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_pan">Pan NO *</label>
                            <input class="form-control" type="text" name="trans_pan" id="trans_pan" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_gst">GST *</label>
                            <input class="form-control" type="text" name="trans_gst" id="trans_gst" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_contactPerson">Contact Person *</label>
                            <input class="form-control" type="text" name="trans_contactPerson" id="trans_contactPerson" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="trans_number">Contact Number *</label>
                            <input class="form-control" type="text" name="trans_number" id="trans_number" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="trans_state">State *</label>
                            <select class="form-select" name="trans_state" id="trans_state" required></select>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="trans_tds">Tds *</label>
                            <select class="form-select" name="trans_tds" id="trans_tds" required>
                                <option value="1">Yes</option>
                                <option value="2">No</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="transportModalSubmitBtn">
                        <button type="submit" data-id="save" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>

                </div>
            </form>
        </div>
    </div>
</div>