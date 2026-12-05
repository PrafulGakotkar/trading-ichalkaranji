<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="categoryModalForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12 ">
                            <label class="form-label" for="category_name">Category *</label>
                            <input class="form-control" type="text" name="category_name" id="category_name" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div id="categoryModalSubmitBtn">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>
