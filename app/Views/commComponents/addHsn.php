
<div class="modal fade" id="hsnModal" tabindex="-1" aria-labelledby="hsnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="hsnModalLabel">Add HSN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="hsnModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 ">
                            <label class="form-label" for="hsnInp">HSN *</label>
                            <input class="form-control" type="text" name="thl_hsn" id="hsnInp" required>
                        </div>
                        <div class="col-md-6 ">
                            <label class="form-label" for="hsnRemarkInp">Remark *</label>
                            <input class="form-control" type="text" name="thl_hsn_remark" id="hsnRemarkInp" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div id="hsnModalSubmitBtn">
                        <button type="submit" data-id="save" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>
