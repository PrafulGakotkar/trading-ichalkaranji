2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    #imageOverlay {
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(128, 128, 128, 0.8);
        /* Light grey with transparency */
        justify-content: center;
        align-items: center;
    }

    #imageOverlay img {
        max-width: 90%;
        max-height: 90%;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
    }

    #closeOverlay {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 2rem;
        color: white;
        background: rgba(0, 0, 0, 0.5);
        border: none;
        border-radius: 5px;
        cursor: pointer;
        padding: 5px 10px;
    }

    /* .select2 {
        height: 40px !important;
        width: 100% !important;
        margin: auto;
    } */
</style>




<!-- Modal -->
<div class="modal fade show" id="sharingModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title">Share settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="sharingForm">

                    <!-- Expiry Date -->
                    <div class="mb-3">
                        <label class="form-label">Expiry date</label>
                        <div class="text-muted small mb-1">Default expiration for share links - 1 days</div>
                        <input type="date" class="form-control" name="exp_date" id="exp_date" placeholder="Select an expiration date">
                    </div>

                    <!-- Show quantity toggle -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" value="1" name="show_qty" id="showQuantity" checked>
                        <label class="form-check-label" for="showQuantity">Show quantity</label>
                        <div class="text-muted small">Show the quantity of each item.</div>
                    </div>

                    <!-- Show branding toggle -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" value="1" name="show_brand" id="showBranding" checked>
                        <label class="form-check-label" for="showBranding">Show branding</label>
                        <div class="text-muted small">Show the vendor details and branding.</div>
                    </div>



                    <!-- Hidden attributes -->
                    <div class="mb-3">
                        <label class="form-label bold">Hidden attributes</label>
                        <div class="text-muted small mb-1">Private attributes are always hidden from public view</div>
                        <select class="form-select">
                            <option selected>Select hidden attributes</option>
                        </select>
                    </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="submit" class="btn btn-primary w-100">Share</button>
            </div>
            </form>

        </div>
    </div>
</div>


<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-1 pb-2 mb-3 border-bottom">
            <h5 class="mb-0"><?php echo  $userData->menuRemark; ?></h5>
            <button type="button" id="shareStock" href="#sharingModal" data-bs-toggle="modal" class="btn btn-secondary btn-sm m-1 float-end modal-trigger">Share Stock</button>
        </div>

        <div class="row">
            <div class="col-lg-3">
                <div class="card">
                    <form action="" id="filterCard">

                        <div class="card-body">
                            <!-- Total Stock -->
                            <div class="text-center mb-4">
                                <h6 class="text-muted">Total stock</h6>
                                <div class="display-5 fw-bold" id='totalStock'>0</div>
                            </div>

                            <!-- Filter by current stock -->
                            <h6 class="text-muted">Filter by current stock</h6>
                            <div class="input-group mb-3">
                                <span class="input-group-text">≥</span>
                                <input type="number" class="form-control" id="sortMinQty" name="sortMinQty" placeholder="Min">
                                <span class="input-group-text">≤</span>
                                <input type="number" class="form-control" id="sortMaxQty" name="sortMaxQty" placeholder="Max">
                            </div>


                            <!-- Reset Button -->
                            <div class="d-grid mb-4">
                                <button class="btn btn-primary resetBtn">Reset</button>
                            </div>

                            <!-- Filter by item attributes -->
                            <h6 class="text-muted">Filter by Fabric </h6>

                            <!-- Fabric -->
                            <div class="mb-3">
                                <label class="form-label" for="itemColor">Fabric</label>
                                <select class="form-select select2" name="item_name" id="itemName">
                                    <?php
                                    $uniqueNames = array_unique(array_column($itemList, 'item_name'));
                                    if (!empty($uniqueNames)) {
                                        echo '<option selected value="">Select Fabric</option>';
                                        foreach ($uniqueNames as $name) {
                                            echo '<option value="' . $name . '">' . $name . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Width -->
                            <label class="form-label">Width</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">≥</span>
                                <input type="number" class="form-control" id='sortMinWidth' name="sortMinWidth" placeholder="Min Width">
                                <span class="input-group-text">≤</span>
                                <input type="number" class="form-control" id='sortMaxWidth' name="sortMaxWidth" placeholder="Max Width">
                            </div>

                            <!-- GSM -->
                            <label class="form-label">GSM</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">≥</span>
                                <input type="number" class="form-control" id='sortMinGSM' name="sortMinGSM" placeholder="Min GSM">
                                <span class="input-group-text">≤</span>
                                <input type="number" class="form-control" id='sortMaxGSM' name="sortMaxGSM" placeholder="Max GSM">
                            </div>

                            <!-- Printed Toggle -->
                            <label class="form-label">Printed</label>
                            <div class="btn-group d-flex mb-3" role="group">
                                <input type="radio" class="btn-check" name="printed" value="0" data-id='0' id="printedAny" checked>
                                <label class="btn btn-outline-secondary flex-fill" for="printedAny">Any</label>

                                <input type="radio" class="btn-check" name="printed" value="1" data-id='1' id="printedYes">
                                <label class="btn btn-outline-secondary flex-fill" for="printedYes">Yes</label>

                                <input type="radio" class="btn-check" name="printed" value='2' data-id='2' id="printedNo">
                                <label class="btn btn-outline-secondary flex-fill" for="printedNo">No</label>
                            </div>

                            <!-- Dyed Toggle -->
                            <label class="form-label">Dyed</label>
                            <div class="btn-group d-flex mb-4" role="group">
                                <input type="radio" class="btn-check" name="dyed" value="0" data-id='0' id="dyedAny" checked>
                                <label class="btn btn-outline-secondary flex-fill" for="dyedAny">Any</label>

                                <input type="radio" class="btn-check" name="dyed" value="1" data-id='1' id="dyedYes">
                                <label class="btn btn-outline-secondary flex-fill" for="dyedYes">Yes</label>

                                <input type="radio" class="btn-check" name="dyed" value="2" data-id='2' id="dyedNo">
                                <label class="btn btn-outline-secondary flex-fill" for="dyedNo">No</label>
                            </div>


                            <!-- Filter by item type -->
                            <h6 class="text-muted">Filter by item attribute</h6>

                            <div class="mb-3">
                                <label class="form-label" for="itemType">ITEM TYPE</label>
                                <select class="form-select select2" name="item_type" id="itemType">
                                    <?php
                                    if (!empty($itemType)) {
                                        echo '<option selected value="">Select Item Type</option>';
                                        foreach ($itemType as $key => $value) {
                                            echo '<option value="' . $key . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="itemForm">ITEM FORM</label>
                                <select class="form-select select2" name="item_form" id="itemForm">
                                    <?php
                                    if (!empty($itemForm)) {
                                        echo '<option selected value="">Select Item Form</option>';
                                        foreach ($itemForm as $key => $value) {
                                            echo '<option value="' . $key . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="itemCategory">CATEGORY</label>
                                <select class="form-select select2" name="item_category" id="itemCategory">
                                    <?php
                                    if (!empty($categoryList)) {
                                        echo '<option selected value="">Select Category</option>';
                                        foreach ($categoryList as $category) {
                                            echo '<option value="' . $category->category_id . '">' . $category->category_name . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="itemFinishedForm">FINISHED FORM</label>
                                <select class="form-select select2" name="item_finished_form" id="itemFinishedForm">
                                    <?php
                                    if (!empty($itemFinishedForm)) {
                                        echo '<option selected value="">Select Finished Form</option>';
                                        foreach ($itemFinishedForm as $key => $value) {
                                            echo '<option value="' . $key . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>


                            <div class="mb-3">
                                <label class="form-label" for="itemKeywords">KEYWORDS</label>
                                <select class="form-select select2" name="keyword_name" id="itemKeywords" multiple>
                                    <?php
                                    $uniqueKeywords = array_unique(array_column($keywords, 'keyword_name', 'keyword_id'));
                                    if (!empty($uniqueKeywords)) {
                                        echo '<option selected value="" >Select Keywords</option>';
                                        foreach ($uniqueKeywords as $keyword_id => $keyword_name) {
                                            echo '<option value="' . $keyword_id . '">' . $keyword_name . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>



                            <div class="mb-3">
                                <label class="form-label" for="itemColor">COLOR</label>
                                <select class="form-select select2" name="item_color" id="itemColor">
                                    <?php
                                    $uniqueColors = array_unique(array_column($itemList, 'item_color'));
                                    if (!empty($uniqueColors)) {
                                        echo '<option selected value="">Select Color</option>';
                                        foreach ($uniqueColors as $color) {
                                            echo '<option value="' . $color . '">' . $color . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="itemPattern">PATTERN</label>
                                <select class="form-select select2" name="item_pattern" id="itemPattern">
                                    <?php
                                    $uniquePatterns = array_unique(array_column($itemList, 'item_pattern'));
                                    if (!empty($uniquePatterns)) {
                                        echo '<option selected value="">Select Pattern</option>';
                                        foreach ($uniquePatterns as $pattern) {
                                            echo '<option value="' . $pattern . '">' . $pattern . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="roll mb-3">
                                <label class="form-label" for="itemCount">COUNT</label>
                                <select class="form-select select2" name="item_count" id="itemCount">
                                    <?php
                                    $uniqueCounts = array_unique(array_column($itemList, 'item_count'));
                                    if (!empty($uniqueCounts)) {
                                        echo '<option selected value="">Select Count</option>';
                                        foreach ($uniqueCounts as $count) {
                                            echo '<option value="' . $count . '">' . $count . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="roll mb-3">
                                <label class="form-label" for="itemConstruction">CONST</label>
                                <select class="form-select select2" name="item_construction" id="itemConstruction">
                                    <?php
                                    $uniqueConstructions = array_unique(array_column($itemList, 'item_construction'));
                                    if (!empty($uniqueConstructions)) {
                                        echo '<option selected value="">Select Construction</option>';
                                        foreach ($uniqueConstructions as $construction) {
                                            echo '<option value="' . $construction . '">' . $construction . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- <div class="roll mb-3">
                                <label class="form-label" for="itemWidth">WIDTH</label>
                                <select class="form-select select2" name="item_width" id="itemWidth">
                                    <?php
                                    // $uniqueWidths = array_unique(array_column($itemList, 'item_width'));
                                    // if (!empty($uniqueWidths)) {
                                    //     echo '<option selected value="">Select Width</option>';
                                    //     foreach ($uniqueWidths as $width) {
                                    //         echo '<option value="' . $width . '">' . $width . '</option>';
                                    //     }
                                    // }
                                    ?>
                                </select>
                            </div> -->
                            <div class="mb-3">
                                <label class="form-label" for="itemYarn">BLEND</label>
                                <select class="form-select select2" name="item_yarn" id="itemYarn">
                                    <?php
                                    $uniqueYarns = array_unique(array_column($itemList, 'item_yarn'));
                                    if (!empty($uniqueYarns)) {
                                        echo '<option selected value="">Select Blend</option>';
                                        foreach ($uniqueYarns as $yarn) {
                                            echo '<option value="' . $yarn . '">' . $yarn . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <!-- <div class="mb-3">
                                <label class="form-label" for="itemGsm">GSM</label>
                                <select class="form-select select2" name="item_gsm" id="itemGsm">
                                    <?php
                                    // $uniqueGsms = array_unique(array_column($itemList, 'item_weight'));
                                    // if (!empty($uniqueGsms)) {
                                    //     echo '<option selected value="">Select GSM</option>';
                                    //     foreach ($uniqueGsms as $gsm) {
                                    //         echo '<option value="' . $gsm . '">' . $gsm . '</option>';
                                    //     }
                                    // }
                                    ?>
                                </select>
                            </div> -->
                            <div class="mb-3 ">
                                <label class="form-label" for="itemWaving">WEAVING PATTERN</label>
                                <select class="form-select select2" name="item_waving" id="itemWaving">
                                    <?php
                                    $uniqueWavings = array_unique(array_column($itemList, 'item_waving'));
                                    if (!empty($uniqueWavings)) {
                                        echo '<option selected value="">Select Weaving Pattern</option>';
                                        foreach ($uniqueWavings as $waving) {
                                            echo '<option value="' . $waving . '">' . $waving . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="d-grid mb-4">
                                <button class="btn btn-light border resetBtn">Reset</button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
            <div class="col-lg-9">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive mt-3">
                            <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    $('#exp_date').val(today)
    $('#exp_date').attr('min', today);
    getCurrentStock();
  // Apply select2
  $('#filterCard .select2').select2({
            dropdownParent: $('#filterCard'),
            width : '100%'
        });

        let keywordMapData,stockDataJson;
    function getCurrentStock() {
        $.ajax({
            type: "post",
            url: "getStockShareReport",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
            },
            dataType: "json",
            success: function(data) {
                // $('#getStatementBtn').html('<?php echo  $userData->menuRemark; ?>').prop('disabled', false);
                stockDataJson = data.fabricStock;
                keywordMapData = data.keywordsData;
                loadStockStatement(stockDataJson);
                // $('#totalStock').html(data.reduce((acc, item) => acc + parseFloat(item.stockQty), 0).toFixed(2));
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger');
                // $('#getStatementBtn').html('<?php echo  $userData->menuRemark; ?>').prop('disabled', false);
            }
        });
    }

    $(document).on('click', '.resetBtn', function() {
        let siblings = $(this).siblings('input, select');
        siblings.each(function() {
            // console.log($(this).val());
        });
    });


    $(document).on('change keyup', '.select2,#sortMinQty,#sortMaxQty,#sortMinWidth,#sortMaxWidth,#sortMaxGSM,#sortMinGSM,input[name="dyed"],input[name="printed"]', function() {
        let filters = {};
        // Collect all select values and their names except for keywords
        $('#filterCard .select2').not('#itemKeywords').each(function() {
            let propertyName = $(this).attr('name');
            let propertyValue = $(this).val();
            if (propertyValue != null && propertyValue != '') {
            filters[propertyName] = propertyValue;
            }
        });

       

        // Filter the stock data JSON based on all selected properties
        let filteredData = stockDataJson.filter(item => {
            return Object.keys(filters).every(propertyName => {
                return item[propertyName] && item[propertyName] == filters[propertyName];
            });
        });

       // Handle keywords separately as they can have multiple values
    let keywordValues = $('#itemKeywords').val();
    keywordValues = keywordValues.filter(value => value !== ''); // Remove empty values

     // If keywordValues is not null and has values, filter the data based on keywords
 
     if (keywordValues != null && keywordValues.length > 0) {
         let keywordItemIds = keywordValues.map(keywordId => {
          return keywordMapData
              .filter(mapping => mapping.ikm_keyword_id == keywordId)
              .map(mapping => mapping.ikm_item_id);
         });

         // Find items that match all keywords
         let matchingItemIds = keywordItemIds.reduce((acc, ids) => {
          return acc.filter(itemId => ids.includes(itemId));
         }, keywordItemIds[0] || []);

         // Filter stockDataJson by item_id matching all keywords
         filteredData = filteredData.filter(item => matchingItemIds.includes(item.item_id));
     }
    //  console.log(keywordValues ,filteredData );




        // Get the values of sortMinQty and sortMaxQty
        let minQty = $('#sortMinQty').val();
        let maxQty = $('#sortMaxQty').val();

        // If values exist, filter the data for stockQty between min and max
        if (minQty || maxQty) {
            filteredData = filteredData.filter(item => {
                let stockQty = parseFloat(item.stockQty);
                if (minQty && stockQty < parseFloat(minQty)) {
                    return false;
                }
                if (maxQty && stockQty > parseFloat(maxQty)) {
                    return false;
                }
                return true;
            });
        }
        // Get the values of sortMinWidth and sortMaxWidth
        let minWidth = $('#sortMinWidth').val();
        let maxWidth = $('#sortMaxWidth').val();

        // If values exist, filter the data for itemWidth between min and max
        if (minWidth || maxWidth) {
            filteredData = filteredData.filter(item => {
                let itemWidth = parseFloat(item.item_width);
                if (minWidth && itemWidth < parseFloat(minWidth)) {
                    return false;
                }
                if (maxWidth && itemWidth > parseFloat(maxWidth)) {
                    return false;
                }
                return true;
            });
        }
        // Get the values of sortMinGSM and sortMaxGSM
        let minGSM = $('#sortMinGSM').val();
        let maxGSM = $('#sortMaxGSM').val();
        // If values exist, filter the data for itemWeight between min and max
        if (minGSM || maxGSM) {
            filteredData = filteredData.filter(item => {
                let itemWeight = parseFloat(item.item_weight);
                if (minGSM && itemWeight < parseFloat(minGSM)) {
                    return false;
                }
                if (maxGSM && itemWeight > parseFloat(maxGSM)) {
                    return false;
                }
                return true;
            });
        }

        // Get the selected value for "Printed"
        let printedFilter = $('input[name="printed"]:checked').val();
        if (printedFilter == '1') {
            filteredData = filteredData.filter(item => item.item_finished_form == '2');
        }
        // Get the selected value for "Dyed"
        let dyedFilter = $('input[name="dyed"]:checked').val();
        if (dyedFilter == '1') {
            filteredData = filteredData.filter(item => item.item_finished_form == '1');
        }
        // Load the filtered data into the stock statement
        loadStockStatement(filteredData);
    });




    function loadStockStatement(data) {
        $('#example_wrapper').empty();
        var output = '';
        output += `
                   <div class="row">
                       <div class="col-sm-12">
                           <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                               <thead>
                                   <tr role="row">
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=">Sr No: activate to sort column descending" >Sr No </th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=">Sr No: activate to sort column descending" >Select</th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Item Code: activate to sort column descending" >Item Code</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">No Of Roll: activate to sort column ascending" >No Of Roll</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="> Stock Qty: activate to sort column ascending" > Stock Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Unit: activate to sort column ascending" >Unit</th>
                                  
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Available Qty: activate to sort column ascending" >Available Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="On Hold Qty: activate to sort column ascending" >On Hold Qty</th>
                                   
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Image: activate to sort column ascending" >Image</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;
        let stockQty = 0;
        $.each(data, function(ind, val) {
            let closingStock = (parseFloat(val.openingStock) + parseFloat(val.stockReceived) + parseFloat(val.stockCutting)) - (parseFloat(val.stockIssued) + parseFloat(val.stockOutward));
            let totalStock = closingStock - parseFloat(val.stockOnHold);
            let amount = closingStock * val.roll_rate
            //  Count: ${val.item_count || 'N/A'}, Const: ${val.item_construction || 'N/A'}, 
            // Width: ${val.item_width || 'N/A'}, GSM: ${val.item_weight || 'N/A'}, 
            //                     Colour: ${val.item_color || 'N/A'}, Pattern: ${val.item_pattern || 'N/A'}, 
            //                     Type: ${val.item_finished_form || 'Greige'}, 
            //                     Weaving: ${val.item_waving || 'N/A'}, Yarn Dyed: ${val.item_yarn || 'N/A'}
            output += ` <tr>
                 <td>${ind+1}</td>
                <td>
                    <input type="checkbox" class="form-check-input stock-checkbox" checked data-item-id="${val.item_id}">
                </td>
                <td>
                    ${addLeadingZero(val.item_id)} - ${val.item_name} - ${val.item_short_code}
                   
                </td>
                <td>${val.totalRolls}</td>
                <td>${val.stockQty}</td>
                <td>${val.uni_name}</td>
                <td>${val.availableQty}</td>
                <td>${val.onHoldQty}</td>
                <td><img class="fullscreen-preview" src="app-assets/uploads/itemImgs/${val.item_img}" alt="Item Image" style="width: 50px; height: 50px;"></td>
            </tr>`
            stockQty += parseFloat(val.stockQty);
        })

        output += `
                    </tbody>
          `;
        if (!data || data.length === 0) {
            output = ` <div class="col-12 mt-2">
                    <p> Data Not Found </p>
               </div>`;
        }
        $('#example_wrapper').append(output);
        $('#totalStock').html(stockQty.toFixed(3));
        var table = $('#example').DataTable({
            lengthChange: true,
            buttons: ['copy', 'excel', 'pdf', 'print'],
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            pageLength: -1 // Set 'All' as the default
        });
        $('#reportOptions').empty();
        table.buttons().container()
            .appendTo('#reportOptions');

    }


    $(document).on('submit', '#sharingForm', function(e) {
        e.preventDefault();
        // Serialize filterCard data
        let filterData = $('#filterCard').serializeArray();
        let sharingData = $(this).serializeArray();
        // Get all selected checkboxes
        let selectedCheckboxes = $('.stock-checkbox:checked').map(function() {
            return $(this).data('item-id');
        }).get();
        // Add selected checkboxes to sharingData
        sharingData.push({
            name: 'selectedItems',
            value: selectedCheckboxes.join(',')
        });
        // Add filterData to sharingData
        sharingData.push({
            name: 'filterData',
            value: JSON.stringify(filterData)
        });
        // Append filterData to sharingData
        // sharingData = sharingData.concat(filterData);
        // sharingData = sharingData.concat(filterData);


        // Example AJAX request to send data to the server
        $.ajax({
            type: "POST",
            url: "submitSharingForm",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: sharingData,
            dataType: "json",
            success: function(response) {

                if (response.token) {
                    let tokenPopup = `
                       
                                    <div class="alert alert-success mt-3" role="alert" id="tokenAlert">
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="shareToken" value="<?php echo base_url() . 'share/' ?>${response.token}" readonly>
                                            <button class="btn btn-primary rounded-3  mx-1" type="button" id="copyToken"><i class='bx bx-copy my-0' ></i></button>
                                            <button class="btn btn-success rounded-3 btn-sm mx-1" type="button" id="whatsappShare"><i class='bx bxl-whatsapp my-0'></i></button>
                                        </div>
                                    </div>
                    `;
                    $('#tokenAlert').remove();
                    $('#sharingForm').append(tokenPopup);

                    $(document).on('click', '#copyToken', function() {
                        let tokenInput = document.getElementById('shareToken');
                        tokenInput.select();
                        tokenInput.setSelectionRange(0, 99999); // For mobile devices
                        document.execCommand('copy');
                        showNotification('Token copied to clipboard!', 'success');
                    });

                    $(document).on('click', '#whatsappShare', function() {
                        let tokenInput = document.getElementById('shareToken');
                        let tokenValue = tokenInput.value;
                        let whatsappUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(tokenValue)}`;
                        window.open(whatsappUrl, '_blank');
                    });
                }
                showNotification('Sharing settings saved successfully!', 'success');
                // $('#sharingModal').modal('hide');
            },
            error: function(xhr) {
                var errorMessage = "Error: " + xhr.status + " - " + xhr.statusText;
                showNotification(errorMessage, 'danger');
            }
        });
    });
</script>