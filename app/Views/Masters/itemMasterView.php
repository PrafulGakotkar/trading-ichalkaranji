<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    #addItemBtn {
        position: fixed;
        z-index: 3;
        bottom: 60px;
        right: 10px;
    }
    .item-list-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        background: #f8f9fa;
        display: inline-block;
        vertical-align: middle;
    }
    .item-list-thumb-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 4px;
        border: 1px dashed #ced4da;
        color: #adb5bd;
        font-size: 12px;
        background: #f8f9fa;
    }
    .item-thumb-link:hover .item-list-thumb {
        outline: 2px solid #0d6efd;
        outline-offset: 1px;
    }
    .item-master-actions .btn {
        margin-left: 4px;
    }
    .item-view-toggle .btn.active {
        pointer-events: none;
    }
    .item-article-board {
        text-align: left;
    }
    .item-article-card {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px 14px;
        margin-bottom: 12px;
        background: #fff;
    }
    .item-article-card-head {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: flex-start;
        justify-content: space-between;
    }
    .item-article-meta {
        display: flex;
        gap: 12px;
        align-items: center;
        min-width: 0;
        flex: 1;
    }
    .item-article-title {
        font-weight: 600;
        font-size: 1rem;
        margin: 0;
        word-break: break-word;
    }
    .item-article-sub {
        color: #6c757d;
        font-size: 0.875rem;
        margin: 2px 0 0;
    }
    .item-shade-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #f1f3f5;
    }
    .item-shade-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 6px 8px;
        background: #f8f9fa;
        max-width: 100%;
    }
    .item-shade-chip .item-list-thumb,
    .item-shade-chip .item-list-thumb-empty {
        width: 36px;
        height: 36px;
    }
    .item-shade-chip-label {
        font-size: 0.875rem;
        font-weight: 500;
        min-width: 3rem;
    }
    .item-shade-empty {
        color: #adb5bd;
        font-size: 0.875rem;
        font-style: italic;
    }
    .item-board-filter-wrap {
        max-width: 320px;
    }
</style>

<div class="page-wrapper">
    <div class="page-content">
        <button type="button" class="btn btn-primary btn-lg rounded-3" data-bs-toggle="modal" data-bs-target="#itemAddModal" id="addItemBtn" title="Add Article"><i class='bx bx-plus'></i></button>

        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title mb-0"><?php echo $userData->menuRemark; ?></h5>
                <div class="item-master-actions d-flex flex-wrap align-items-center gap-2">
                    <div class="btn-group item-view-toggle" role="group" aria-label="Item list view" id="itemViewModeToggle">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-view="flat" id="itemViewFlatBtn">Flat list</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-view="article" id="itemViewArticleBtn">By Article</button>
                    </div>
                    <div class="item-board-filter-wrap d-none" id="itemBoardFilterWrap">
                        <input type="search" class="form-control form-control-sm" id="itemBoardFilter" placeholder="Filter article / shade / color" autocomplete="off">
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="addShadeBtn" title="Add shade under an existing article">Add Shade</button>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#bulkUploadModal" id="pageBulkUploadBtn" title="Import items from file">Bulk Upload</button>
                    <button type="button" class="btn btn-primary btn-sm" id="download" title="Download list"><i class="bx bx-cloud-download"></i></button>
                </div>
            </div>
            <div class="card-body text-center table-responsive itemTableDiv"></div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="pages_js/common/add_item.js"></script>
<script src="pages_js/common/add_category.js"></script>
<script src="pages_js/common/add_keyword.js"></script>
<script src="pages_js/common/add_hsn.js"></script>
<script src="pages_js/masters/addBluckItem.js"></script>
