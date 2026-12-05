<?php echo view('commComponents/addItem'); ?>
<?php echo view('commComponents/addCategory'); ?>
<?php echo view('commComponents/addKeyword'); ?>
<?php echo view('commComponents/addHsn'); ?>
<style>
    #bulkUploadModal .form-control {
        padding: 0px;
    }
    #registionfiled {
        padding: 0px;
    }
</style>
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="modal-title" id="bulkUploadModalLabel" title="Fill every required column. Rows can be edited later but not removed.">Import Bulk Item List</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <small class="text-danger">Fill all required columns. Entries can be edited later, not removed.</small>
                </div>
            </div>
            <div class="modal-body">
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-md-8">
                        <input class="form-control" type="file" id="csvFile" title="Select CSV / import file" />
                    </div>
                    <div class="col-md-4">
                        <input class="btn btn-sm btn-primary w-100" type="button" id="viewfile" onclick="loadCsvDetails()" value="Import" title="Load file rows" />
                    </div>
                </div>
                <form id="saveBulkRegistration">
                    <div id="registionfiled"></div>
                    <div class="col-12 text-end">
                        <button type="button" id="addBtn" class="btn btn-primary btn-sm py-0 mx-1" title="Add row">+</button>
                        <button type="button" id="subBtn" class="btn btn-danger btn-sm py-0" title="Remove row">-</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-primary" id="saveBulkData" title="Save imported rows">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="itemModalLabel">Item Master</h5>
                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bulkUploadModal" id="bulkUploadBtn" title="Import items from file">Bulk Upload</button>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#itemAddModal" title="Add article"><i class='bx bx-plus'></i></button>
                    <button type="button" class="btn btn-primary btn-sm" id="download" title="Download list"><i class="bx bx-cloud-download"></i></button>
                    <button type="button" class="btn-close ms-1" id="closeItemModal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="table-responsive itemTableDiv text-center" id="itemTableDiv"></div>
            </div>
        </div>
    </div>
</div>
