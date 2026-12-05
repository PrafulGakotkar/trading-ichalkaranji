<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addGst'); ?>
<?php echo view('commComponents/addHsn'); ?>

<style>
    .hightWidth {
        width: 20px;
        height: 20px;
        line-height: 20px;
        text-align: center;
    }
</style>


<!--  -->
<div class="modal modal-fixed-footer" id="myModal">
    <form id="modalFrom" enctype="multipart/form-data">
        <div class="modal-header">
            <h5 class="modal-title">Add Item
            </h5>
            <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-content">
            <div id="addItem">
                <div class="row">
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_type" id="itemType">
                                <option value="WOVEN">WOVEN</option>
                                <option value="YARN-DYED">YARN DYED</option>
                                <option value="KNITTED">KNITTED</option>
                            </select>
                            <label class=" labedActive active" for="itemType"> ITEM TYPE *</label>
                        </div>
                    </div>
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_form" id="itemForm">
                                <option value="greige">GREIGE</option>
                                <option value="finished">FINISHED</option>
                            </select>
                            <label class=" labedActive active" for="itemForm"> ITEM FORM *</label>
                        </div>
                    </div>
                    <div class="input-field col  l4 s12">
                        <input class="comInput" type="text" name="item_name" id="itemName">
                        <label class="labedActive active" for="itemName">NAME</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_category" id="itemCategory">
                            </select>
                            <!--  -->
                            <label class=" labedActive active" for="itemCategory">CATEGORY *<span>&nbsp;
                                    <a type="button" class="addNewCategory  hightWidth modal-trigger" href="#categoryModal1">+</a></span></label>
                        </div>
                    </div>
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_finished_form" id="itemFinishedForm">
                                <option value="DYED">DYED</option>
                                <option value="PATTERN">PRINT/PATTERN</option>
                            </select>
                            <label class=" labedActive active" for="itemFinishedForm"> FINISHED FORM</label>
                        </div>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_color" id="itemColor" required>
                        <label class=" labedActive active" for="itemColor">COLOUR</label>
                    </div>

                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_pattern" id="itemPattern" required>
                        <label class=" labedActive active" for="itemPattern">PATTERN</label>

                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_count" id="itemCount" required>
                        <label class=" labedActive active" for="itemCount">COUNT *</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_construction" id="itemConstruction" required>
                        <label class=" labedActive active" for="itemConstruction">CONST *</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_width" id="itemWidth" required>
                        <label class=" labedActive active" for="itemWidth">WIDTH</label>
                    </div>
                    <div class="input-field col  l4 s12">
                        <input class="comInput" type="text" name="item_yarn" id="itemYarn" required>
                        <label class=" labedActive active" for="itemYarn">BLEND</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_gsm" id="itemGsm" required>
                        <label class=" labedActive active" for="itemGsm"> GSM *</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_waving" id="itemWaving" required>
                        <label class=" labedActive active" for="itemWaving">WEAVING PATTERN *</label>
                    </div>

                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_unit" id="itemUnit">
                            </select>
                            <label class=" labedActive active" for="itemUnit">UOM *</label>
                        </div>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_remark" id="itemRemark">
                        <label class=" labedActive active" for="itemRemark">REMARK</label>
                    </div>
                    <div class="input-field col  l4 s12">
                        <input class="comInput" type="text" name="item_short_code" id="itemShortCode">
                        <label class="labedActive active" for="itemShortCode">HIDDEN CODE</label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_buying_price" id="itemBuyingPrice" required>
                        <label class=" labedActive active" for="itemBuyingPrice">BUYING PRICE <sup>*</sup></label>
                    </div>
                    <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_selling_price" id="itemSellingPrice" required>
                        <label class=" labedActive active" for="itemSellingPrice">SELLING PRICE<sup>*</sup></label>
                    </div>
                    <!-- <div class="input-field col l4 s12">
                        <input class="comInput" type="text" name="item_print_patten" id="itemPrintPatten">
                        <label class=" labedActive active" for="itemPrintPatten">Print Patten(if Printed)</label>
                    </div> -->
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_keyword[]" id="itemKeyword" multiple>
                            </select>
                            <label class=" labedActive active" for="itemKeyword">KEYWORDS <span>&nbsp;<a type="button" class="hightWidth addNewKeyword modal-trigger" href="#keywordModal1">+</a></span></label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_hsn" id="itemHsn">
                            </select>
                            <label class=" labedActive active" for="itemHsn">HSN <span><a type="button" class="modal-trigger" href="#hsnModal">+</a></span></label>
                        </div>
                    </div>
                    <div class="input-field col l4 s12">
                        <div class="select-wrapper">
                            <select class="select2 browser-default" name="item_gst" id="itemGst">
                            </select>
                            <label class=" labedActive active" for="itemGst">GST <a type="button" class="modal-trigger" href="#gstModal">+</a></label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="input-field col l4 s12">
                        <input type="file" name="items_images[]" id="itemsImages" multiple>
                    </div>
                    <div id="previewContainer"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <span id="btnPostion"></span>
            <button type="button" class="btn btn-small modal-close">Close</button>
        </div>
    </form>
</div>
<div class="modal modal-fixed-footer" id="keywordModal1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Keyword
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button> </button>

                </h6>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="card-header mb-3">
                        <h5 class="card-title mb-0">Keyword Details
                        </h5>
                    </div>
                    <div class="col l8 s12">
                        <div class="mb-3  table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Keyword</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="keywordTableView">

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card col l4 s12">
                        <h5 class="card-title">Add Keyword</h5>
                        <form id="cardFrom">
                            <div class="row">
                                <div class="input-field col l8">
                                    <input class="comInput" type="text" name="keyword_name" id="keywordInp" required>
                                    <label class=" labedActive active" for="keywordInp">Keyword </label>
                                </div>
                                <div class="mt-7 col l4" id="btnPostion3">
                                    <input type="submit" data-id="no" class="btn btn-small " value="Add" id="addKeyword">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>
</div>
<div class="modal modal-fixed-footer" id="categoryModal1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Category
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button> </button>

                </h6>
            </div>
            <div class="modal-body" id="categoryView">
                <div class="row">
                    <div class="card-header mb-3">
                        <h5 class="card-title mb-0">Category details
                        </h5>
                    </div>

                    <div class="col l8 s12">
                        <div class="mb-3  table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="categoryTableView">

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card col l4 s12" id="myModal2">
                        <form id="cardFrom2">
                            <h5 class="card-title">Add category</h5>
                            <div class="row">
                                <div class="input-field col l8">
                                    <input class="comInput" type="text" name="category_name" id="categoryInp" required>
                                    <label class=" labedActive active" for="categoryInp">Category </label>
                                </div>
                                <div id="btnPostion2" class="mt-7 col l4">
                                    <input type="submit" data-id="no" class="btn btn-small" value="Add" id="addCategory">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>
</div>
<div class="modal modal-fixed-footer" id="bulkUploadModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Import Bulk Item List
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <span aria-hidden="true">&times;</span>
                    </button>
                    <br><span style="color: red;"># Very Important! While uploading any item through bulk upload facility make sure the no of row are correct and all data are filled as per required. Since you can modify the entry but cant remove from system.</span>
                </h6>
                <hr>
            </div>
            <div class="modal-body">
                <div class="row">
                    <input type="file" id="csvfile" />
                    <input class="btn btn-small" type="button" id="viewfile" value="Import" />
                    <hr>
                </div>
                <form id="saveBulkRegistration">
                    <div class="row" id="registionfiled">

                    </div>
                    <div class="col s12 l12">
                        <span style="float: right;">
                            <button type="button" class="btn btn-small" id="addRegFiled">+</button>
                            <button type="button" class="btn btn-small" id="removeRegFiled">-</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal-footer"> <input type="submit" class="btn btn-small" id="saveBulkData" value="save">
        </div>
    </div>
</div>
<div id="main">
    <div class="row">
        <div class="col s12">
            <div class="container">
                <div class="section">
                    <!-- Form with placeholder -->
                    <!-- Page Length Options -->
                    <div class="row">
                        <div class="col s12">
                            <div class="card">
                                <div class="card-content">
                                    <h4 class="card-title"><?php echo  $userData->menuRemark; ?> <c style="float:right; margin-right:0.5 rem;"><button class="btn btn-small" data-toggle="modal" href="#bulkUploadModal" id="bulkUploadBtn">Bulk Upload</button>&nbsp;<input type="button" class="btn btn-small grey addNewItem modal-trigger" href="#myModal" value="+"></c> <button style="float:right; margin-right:0.4rem;" class="enqInput btn-small btn btn-primary" id="download"><i class="material-icons">cloud_download</i></button>

                                    </h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col s12 dataTables_wrapper no-footer">
                                            <div class="table-responsive overflow-hidden">
                                            <table class="display  dataTables">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No.</th>
                                                        <th>Item Code</th>
                                                        <th>Name</th>
                                                        <th>Type</th>
                                                        <th>Form</th>
                                                        <th>Finished Form</th>
                                                        <th>Count</th>
                                                        <th>Const</th>
                                                        <th>Width</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="appendTable">

                                                </tbody>
                                            </table>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tableContainer" hidden></div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div><!-- START RIGHT SIDEBAR NAV -->

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="/app-assets/js_pages/masters/item_master.js"></script>
<script src="/app-assets/js_pages/common/add_gst.js"></script>
<script src="/app-assets/js_pages/common/add_hsn.js"></script>