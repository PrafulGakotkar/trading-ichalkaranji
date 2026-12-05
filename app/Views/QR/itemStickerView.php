<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>

<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0"> <?php echo  $userData->menuRemark; ?></h5>
                    <small>
                        <em>
                            Here you can print roll sticker for the selected item, based on date and shop specific as per selection.
                        </em>
                    </small>

                </div>
            </div>
            <div class="card-body">
                <div class="row" id='reportNavbar'>
                    <div class="col col-lg-3 col-sm-12">
                        <select id="itemNo" class="form-control" placeholder="Item No">
                            <?php
                            if (!empty($itemData)) {
                                echo itemArticleOptgroupHtml($itemData);
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col col-lg-3 col-sm-12">
                        <input type="text" name="daterange" class="form-control" placeholder="Select Date Range">
                    </div>
                    <div class="col col-lg-3 col-sm-12">
                        <select class="form-select select2" id="selectShop" required>
                            <?php
                            if ($userData->userRole <= 2) {
                                echo ' <option selected value="All">All</option>';
                                if (!empty($shopData)) {
                                    foreach ($shopData as $shop) {
                                        echo '<option value="' . $shop->compId . '">' . $shop->compName . '</option>';
                                    }
                                }
                            } else {
                                echo '<option value="' . $userData->defaultShopId . '">' . $userData->compName . '</option>';
                            } ?>


                        </select>
                    </div>
                    <div class="col col-lg-3 col-sm-12">
                        <?php
                        if ($userData->mapped_excess >= 2) {
                            echo '<button type="submit" id="getReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">Print ' . $userData->menuRemark . '</button>';
                        }
                        ?>
                    </div>

                    <hr style=" border-top: 1px solid #000000;">

                    <div class="table-responsive">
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


    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    let startDate = output;
    let endDate = output;
    $(function() {
        $('input[name="daterange"]').daterangepicker({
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

    function formatDateString(dateStr) {
        // Create a new Date object from the given date string
        var date = new Date(dateStr);

        // Extract the year, month, and day
        var year = date.getFullYear();
        var month = ("0" + (date.getMonth() + 1)).slice(-2); // Months are zero-based
        var day = ("0" + date.getDate()).slice(-2);

        // Format the date as Y-m-d
        var formattedDate = year + "-" + month + "-" + day;

        return formattedDate;
    }
    $('#itemNo').select2({
        dropdownParent: $('#reportNavbar'),
    });
    // get statement
    let StatusArr, reportData;
    $(document).on('click', "#getReportBtn", function(e) {
        e.preventDefault();
        let shopId = $('#selectShop').val();
        let itemNo = $('#itemNo').val();

        let form = $('<form>', {
            action: 'printItemSticker',
            method: 'post',
            target: '_blank'
        }).append($('<input>', {
            type: 'hidden',
            name: 'shopId',
            value: shopId
        })).append($('<input>', {
            type: 'hidden',
            name: 'startDate',
            value: startDate
        })).append($('<input>', {
            type: 'hidden',
            name: 'endDate',
            value: endDate
        })).append($('<input>', {
            type: 'hidden',
            name: 'itemNo',
            value: itemNo
        })).append($('<input>', {
            type: 'hidden',
            name: 'csrfToken',
            value: csrfToken
        }));

        $('body').append(form);
        form.submit();
        form.remove();
    });
</script>