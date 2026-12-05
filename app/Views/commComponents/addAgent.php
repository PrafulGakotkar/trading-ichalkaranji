<div class="modal fade show" id="agentModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="agentModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12 ">
                            <label class="form-label" for="agentName">Name *</label>
                            <input class="form-control" type="text" name="agentName" id="agentName" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="agentEmail">Email *</label>
                            <input class="form-control" type="email" name="agentEmail" id="agentEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="agentPhone">Contact *</label>
                            <input class="form-control" type="tel" name="agentPhone" id="agentPhone" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="agentAddress">Address *</label>
                            <input class="form-control" type="text" name="agentAddress" id="agentAddress" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="agentTown">City *</label>
                            <input class="form-control" type="text" name="agentTown" id="agentTown" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="agentPin">Pin *</label>
                            <input class="form-control" type="text" name="agentPin" id="agentPin" required>
                        </div>
                        <div class="col-md-12 ">
                            <label class="form-label" for="agentPan">Pan NO *</label>
                            <input class="form-control" type="text" name="agentPan" id="agentPan" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="agentState">State *</label>
                            <select class="form-select" name="agentState" id="agentState" required></select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="agentModalSubmitBtn">
                        <button type="submit" data-id="save" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>

                </div>
            </form>
        </div>
    </div>
</div>