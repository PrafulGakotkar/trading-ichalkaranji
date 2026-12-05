<style>
    .select2-container {
        display: block !important;
    }
    #itemAddModal .nested-modal-open {
        font-weight: 600;
        text-decoration: none;
        margin-left: 4px;
    }
    #itemAddModal .form-label {
        margin-bottom: 0.25rem;
    }
    /* Keep Add Item above page Select2 / sticky chrome */
    #itemAddModal {
        z-index: 1065;
    }
    /* Form wraps header/body/footer — only modal-body scrolls */
    #itemAddModal.modal {
        overflow: hidden !important;
    }
    /* Select2 results opened inside this modal stay above modal content */
    #itemAddModal .select2-container--open,
    #itemAddModal .select2-dropdown {
        z-index: 1070;
    }
    #itemAddModal .modal-dialog-scrollable {
        height: calc(100% - 1rem);
        max-height: calc(100vh - 1rem);
        margin: 0.5rem auto;
    }
    #itemAddModal .modal-dialog-scrollable .modal-content {
        max-height: 100%;
        overflow: hidden;
    }
    #itemAddModalForm {
        display: flex;
        flex-direction: column;
        max-height: 100%;
        min-height: 0;
        overflow: hidden;
        flex: 1 1 auto;
        height: 100%;
    }
    #itemAddModal .modal-dialog-scrollable #itemAddModalForm .modal-body {
        overflow-y: auto;
        overflow-x: hidden;
        flex: 1 1 auto;
        min-height: 0;
    }
    #itemAddModal .modal-header,
    #itemAddModal .modal-footer {
        flex-shrink: 0;
    }
</style>
<div class="modal fade" id="itemAddModal" tabindex="-1" aria-labelledby="itemAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form id="itemAddModalForm">
            <div class="modal-header">
                <h5 class="modal-title" id="itemAddModalLabel">Add Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div class="row g-3 mb-1">
                        <div class="col-md-4">
                            <label class="form-label" for="itemEntryMode">Entry Type *</label>
                            <select class="form-select" id="itemEntryMode" name="item_entry_mode" title="Parent article or shade under an article">
                                <option value="article">Parent Article</option>
                                <option value="shade">Shade under Article</option>
                            </select>
                        </div>
                        <div class="col-md-4 item-parent-wrap d-none">
                            <label class="form-label" for="itemParentId">Parent Article *</label>
                            <select class="form-select" name="item_parent_id" id="itemParentId" title="Select parent article for this shade">
                                <option value="">Select Article</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemCode" id="itemCodeLabel" title="Article / item code. Auto suggests next code; shade copies parent.">Article / Item Code *</label>
                            <div class="input-group">
                                <input class="form-control" type="text" name="item_code" id="itemCode" required title="Required. Auto suggests next code (default ST/n). Shade copies parent.">
                                <button type="button" class="btn btn-outline-secondary" id="suggestArticleCodeBtn" title="Generate next article code">Gen</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemManufacturer">Manufacturer</label>
                            <input class="form-control" type="text" name="item_manufacturer" id="itemManufacturer">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" title="Default used when generating article codes">Article code default</label>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <select class="form-select form-select-sm" style="max-width:140px" id="articleCodeMode" title="Auto generate or enter manually">
                                    <option value="auto">Auto generate</option>
                                    <option value="manual">Manual only</option>
                                </select>
                                <input class="form-control form-control-sm" style="max-width:100px" type="text" id="articleCodePrefix" value="ST/" placeholder="Prefix" title="Code prefix, e.g. ST/">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="saveArticleSettingsBtn" title="Save article code default">Save default</button>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="itemType">Item Type *</label>
                            <select class="form-select" name="item_type" id="itemType" required></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemForm">Item Form *</label>
                            <select class="form-select" name="item_form" id="itemForm" required></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemName">Name *</label>
                            <input class="form-control" type="text" name="item_name" id="itemName" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemCategory">Category
                                <a type="button" class="nested-modal-open" data-bs-target="#categoryModal" href="javascript:void(0)" title="Add category">+</a>
                            </label>
                            <select class="form-select" name="item_category" id="itemCategory"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemFinishedForm">Finished Form</label>
                            <select class="form-select" name="item_finished_form" id="itemFinishedForm"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemColor" id="itemColorLabel">Color (optional)</label>
                            <input class="form-control" type="text" name="item_color" id="itemColor" title="Optional on Parent Article — if set, becomes the first shade. Required for Shade rows.">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemPattern">Pattern *</label>
                            <input class="form-control" type="text" name="item_pattern" id="itemPattern" required>
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemCount">Count</label>
                            <input class="form-control" type="text" name="item_count" id="itemCount">
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemConstruction">Const</label>
                            <input class="form-control" type="text" name="item_construction" id="itemConstruction">
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemWidth">Width *</label>
                            <input class="form-control" type="text" name="item_width" id="itemWidth" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemYarn">Blend *</label>
                            <input class="form-control" type="text" name="item_yarn" id="itemYarn" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemGsm">GSM *</label>
                            <input class="form-control" type="text" name="item_gsm" id="itemGsm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemWaving">Weaving Pattern *</label>
                            <input class="form-control" type="text" name="item_waving" id="itemWaving" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemUnit">UOM *</label>
                            <select class="form-select" name="item_unit" id="itemUnit" required></select>
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemRemark">Remark</label>
                            <input class="form-control" type="text" name="item_remark" id="itemRemark">
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemShortCode">Hidden Code</label>
                            <input class="form-control" type="text" name="item_short_code" id="itemShortCode">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemKeyword">Keywords
                                <a type="button" class="nested-modal-open" data-bs-target="#keywordModal" href="javascript:void(0)" title="Add keyword">+</a>
                            </label>
                            <select class="select2 form-control min-width-important" style="width: 100% !important;" name="item_keyword[]" id="itemKeyword" multiple></select>
                        </div>
                        <div class="roll col-md-4">
                            <label class="form-label" for="itemHsn">HSN
                                <a type="button" class="nested-modal-open" data-bs-target="#hsnModal" href="javascript:void(0)" title="Add HSN">+</a>
                            </label>
                            <select class="form-select" name="item_hsn" id="itemHsn"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemGst">GST</label>
                            <select class="form-select" name="item_gst" id="itemGst"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="itemsImages">Images *</label>
                            <input class="form-control" type="file" name="items_images[]" id="itemsImages" accept="image/*" multiple title="At least one image required for new items. You can crop, rotate, and resize before saving.">
                            <div class="form-text">Crop, rotate, or resize each image before save.</div>
                        </div>
                        <div class="col-md-8" id="previewContainer"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div id="itemAddModalSubmitBtn">
                        <button type="submit" data-id="save" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light" id="itemAddModalResetBtn">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Nested: Item image crop / rotate / resize (Cropper.js) -->
<div class="modal fade" id="itemImageEditModal" tabindex="-1" aria-labelledby="itemImageEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="itemImageEditModalLabel">Adjust image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="item-image-edit-stage border rounded bg-dark bg-opacity-10 mb-3" id="itemImageEditStage" style="max-height: 420px; overflow: hidden;">
                    <img id="itemImageEditTarget" src="" alt="Edit" style="max-width: 100%; display: block;">
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-end">
                    <div>
                        <label class="form-label small mb-1" for="itemImageAspect">Aspect</label>
                        <select class="form-select form-select-sm" id="itemImageAspect">
                            <option value="NaN" selected>Free</option>
                            <option value="1">1 : 1</option>
                            <option value="1.3333">4 : 3</option>
                            <option value="1.7778">16 : 9</option>
                            <option value="0.75">3 : 4</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small mb-1" for="itemImageMaxEdge">Max size (px)</label>
                        <select class="form-select form-select-sm" id="itemImageMaxEdge">
                            <option value="0">Original crop</option>
                            <option value="800">800</option>
                            <option value="1200" selected>1200</option>
                            <option value="1600">1600</option>
                            <option value="2000">2000</option>
                        </select>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Rotate">
                        <button type="button" class="btn btn-outline-secondary" id="itemImageRotateLeft" title="Rotate left"><i class="bx bx-rotate-left"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="itemImageRotateRight" title="Rotate right"><i class="bx bx-rotate-right"></i></button>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Zoom">
                        <button type="button" class="btn btn-outline-secondary" id="itemImageZoomOut" title="Zoom out"><i class="bx bx-zoom-out"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="itemImageZoomIn" title="Zoom in"><i class="bx bx-zoom-in"></i></button>
                        <button type="button" class="btn btn-outline-secondary" id="itemImageReset" title="Reset">Reset</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="itemImageEditApply">Apply</button>
            </div>
        </div>
    </div>
</div>

<style>
    .item-pending-thumb {
        position: relative;
        display: inline-block;
        margin: 4px 6px 4px 0;
        vertical-align: top;
    }
    .item-pending-thumb img {
        width: 96px;
        height: 96px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        background: #f8f9fa;
    }
    .item-pending-thumb .item-img-actions {
        display: flex;
        gap: 4px;
        margin-top: 4px;
        justify-content: center;
    }
    .item-pending-thumb .item-img-actions .btn {
        padding: 0.1rem 0.35rem;
        font-size: 0.7rem;
    }
    #itemImageEditModal .cropper-container {
        max-height: 420px;
    }
</style>
