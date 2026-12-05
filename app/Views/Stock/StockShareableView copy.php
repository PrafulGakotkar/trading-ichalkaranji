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

    .select2 {
        height: 40px !important;
        width: 100% !important;
        margin: auto;
    }
</style>

<div class="page-wrapper">
    <div class="page-content pt-0">
        <form action="" id="reportForm">
            <div class="row">
                <h5 class="mb-0"><?php echo  $userData->menuRemark; ?></h5>

                <div class="col col-lg-3">
                    <input class="form-control digits" type="text" placeholder="Date Range" id="dateRange">
                </div>
                <div class="col col-lg-2">
                    <select class="form-select" id="selectShop" name="shopId" required>
                        <?php
                        if ($userData->userRole <= 2) {
                            if (!empty($shopData)) {
                                echo ' <option selected value="All">All</option>';
                                foreach ($shopData as $shop) {
                                    echo '<option value="' . $shop->compId . '">' . $shop->compName . '</option>';
                                }
                            }
                        } else {
                            echo '<option value="' . $userData->defaultShopId . '">' . $userData->compName . '</option>';
                        } ?>


                    </select>
                </div>
                <div class="col col-lg-2">
                </div>
                <div class="col col-lg-2">
                    <button type="submit" id="getStatementBtn" class="btn btn-primary btn-sm m-1">Get <?php echo  $userData->menuRemark; ?></button>
                </div>
                <div class="col col-lg-3" id="reportOptions">
                </div>
            </div>



        </form>
        <hr>
        <div class="row">
            <div class="col col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                                <div class="col col col-lg-12  col-sm-12">
                                    <h5 class="text-center">Filters</h5>
                                </div>
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemType">ITEM TYPE</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemForm">ITEM FORM</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemCategory">CATEGORY</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemFinishedForm">FINISHED FORM</label> -->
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


                                <div class="col col-md-2 col-lg-6">
                                    <!-- <label class="form-label" for="itemKeywords">KEYWORDS</label> -->
                                    <select class="form-select select2" name="keyword_name" id="itemKeywords">
                                        <?php
                                        $uniqueKeywords = array_unique(array_column($keywords, 'keyword_name'));
                                        if (!empty($uniqueKeywords)) {
                                            echo '<option selected value="">Select Keywords</option>';
                                            foreach ($uniqueKeywords as $keyword) {
                                                echo '<option value="' . $keyword . '">' . $keyword . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col col-md-2 col-lg-6">
                                    <!-- <label class="form-label" for="itemColor">COLOR</label> -->
                                    <select class="form-select select2" name="item_name" id="itemName">
                                        <?php
                                        $uniqueNames = array_unique(array_column($itemList, 'item_name'));
                                        if (!empty($uniqueNames)) {
                                            echo '<option selected value="">Select Name</option>';
                                            foreach ($uniqueNames as $name) {
                                                echo '<option value="' . $name . '">' . $name . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col col-md-2 col-sm-12 col-lg-12">
                                    <button id='resetRow1' type="button" class="btn btn-primary btn-sm w-100">Reset</button>
                                </div>
                            </div>
                            </hr>
                            <div class="row mt-4">

                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemColor">COLOR</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemPattern">PATTERN</label> -->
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
                                <div class="roll col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemCount">COUNT</label> -->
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
                                <div class="roll col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemConstruction">CONST</label> -->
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
                                <div class="roll col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemWidth">WIDTH</label> -->
                                    <select class="form-select select2" name="item_width" id="itemWidth">
                                        <?php
                                        $uniqueWidths = array_unique(array_column($itemList, 'item_width'));
                                        if (!empty($uniqueWidths)) {
                                            echo '<option selected value="">Select Width</option>';
                                            foreach ($uniqueWidths as $width) {
                                                echo '<option value="' . $width . '">' . $width . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemYarn">BLEND</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-6">
                                    <!-- <label class="form-label" for="itemGsm">GSM</label> -->
                                    <select class="form-select select2" name="item_gsm" id="itemGsm">
                                        <?php
                                        $uniqueGsms = array_unique(array_column($itemList, 'item_weight'));
                                        if (!empty($uniqueGsms)) {
                                            echo '<option selected value="">Select GSM</option>';
                                            foreach ($uniqueGsms as $gsm) {
                                                echo '<option value="' . $gsm . '">' . $gsm . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col col-md-2 col-sm-12 col-lg-6 ">
                                    <!-- <label class="form-label" for="itemWaving">WEAVING PATTERN</label> -->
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
                                <div class="col col-md-2 col-sm-12 col-lg-12">
                                    <button id='resetRow2' type="button" class="btn btn-primary btn-sm w-100">Reset</button>
                                </div>
                            </div>
                         
                        </div>
                    </div>
                </div>






            </div>
            <div class="col col-lg-9 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive mt-3">
                            <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5">
                                </table>
                            </div>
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

    // $('#filterSelects').hide();
    // $('#showFilterBtn').on('click', function() {
    //     $('#filterSelects').toggle();
    // });

    $('.select2').select2();

    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    let startDate = output;
    let endDate = output;
    $(function() {
        $('input#dateRange').daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            "alwaysShowCalendars": true,
            opens: 'left'
        }, function(start, end, label) {
            startDate = start.format('YYYY-MM-DD');
            endDate = end.format('YYYY-MM-DD');
            //  console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        });
    });



    $('#reportForm').on('submit', function(e) {
        e.preventDefault();
        $('#getStatementBtn').html(spinner).prop('disabled', true);
        let formData = $(this).serializeArray();
        formData.push({
            name: 'startDate',
            value: startDate
        });
        formData.push({
            name: 'endDate',
            value: endDate
        });
        $.ajax({
            type: "post",
            url: "getStockShareReport",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: formData,
            dataType: "json",
            success: function(data) {
                $('#getStatementBtn').html('<?php echo  $userData->menuRemark; ?>').prop('disabled', false);
                stockDataJson = data;
                loadStockStatement(data);
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger');
                $('#getStatementBtn').html('<?php echo  $userData->menuRemark; ?>').prop('disabled', false);
            }
        });
    });
    $(document).on('click', '#resetRow1', function() {
        $(this).closest('div .row') // Locate the closest row to the clicked button
            .find('select') // Find all select inputs within that row
            .val('') // Reset their values to an empty string
            .change(); // Trigger the change event
    });
    $(document).on('click', '#resetRow2', function() {
        $(this).closest('div .row') // Locate the closest row to the clicked button
            .find('select') // Find all select inputs within that row
            .val('') // Reset their values to an empty string
            .change(); // Trigger the change event
    });


    $(document).on('change', '.select2', function() {
        let selectedValue = $(this).val();
        let selectedName = $(this).attr('name');

        if (selectedValue == '') {
            return;
        }
        let filterData = stockDataJson.filter(function(item) {
            return item[selectedName] == selectedValue;

        });
        loadStockStatement(filterData);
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
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Item Code: activate to sort column descending" >Item Code</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">No Of Roll: activate to sort column ascending" >No Of Roll</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="> Stock Qty: activate to sort column ascending" > Stock Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Unit: activate to sort column ascending" >Unit</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=" Rate: activate to sort column ascending" > Rate</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Amount: activate to sort column ascending" >Amount</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Image: activate to sort column ascending" >Image</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;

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
                    ${addLeadingZero(val.item_id)} - ${val.item_name} - ${val.item_short_code}
                   
                </td>
                <td>${val.totalRolls}</td>
                <td>${val.stockQty}</td>
                <td>${val.uni_name}</td>
                <td>${val.roll_rate}</td>
                <td>${val.stockQty * val.roll_rate}</td>
                <td><img class="fullscreen-preview" src="app-assets/uploads/itemImgs/${val.item_img}" alt="Item Image" style="width: 50px; height: 50px;"></td>
            </tr>`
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

        var table = $('#example').DataTable({
            lengthChange: true,
            buttons: ['copy', 'excel', 'pdf', 'print']
        });
        $('#reportOptions').empty();
        table.buttons().container()
            .appendTo('#reportOptions');

    }
</script>