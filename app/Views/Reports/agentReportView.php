2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>

<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0"> <?php echo  $userData->menuRemark; ?></h5>


                </div>
            </div>
            <div class="card-body">
                <div class="row" id='reportNavbar'>
                    <div class="col col-lg-4">
                        <input class="form-control digits" type="text" placeholder="Date Range" name="daterange">
                    </div>
                    <div class="col col-lg-2">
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
                    <div class="col col-lg-2">
                        <select class="form-control select2" name="ledgerList" id="ledgerList" required>
                            <?php
                            if (!empty($ledgerListData)) {
                                echo '<option  value="">Select Agent </option>';
                                foreach ($ledgerListData as $ledger) {
                                    echo '<option value="' . $ledger->leg_id . '">' . $ledger->leg_id .'-' . $ledger->tlc_short_code .'-'. $ledger->leg_name . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col col-lg-2">
                        <button type="submit" id="getReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get <?php echo  $userData->menuRemark; ?></button>
                    </div>
                    <div class="col col-lg-2" id="reportOptions">
                    </div>
                    <!-- <div class="col col-lg-2" id="filterOptions">
                    </div> -->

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

    // get statement
    let shopData, reportData;
    $(document).on('click', "#getReportBtn", function(e) {
        $('#getReportBtn').html(spinner).prop('disabled', true);

        e.preventDefault()
        let shopId = $('#selectShop').val();
        let ledgerId = $('#ledgerList').val();
        $.ajax({
            type: "post",
            url: "getAgentReportAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: shopId,
                startDate: startDate,
                endDate: endDate,
                ledgerId: ledgerId
            },
            dataType: "json",
            success: function(data) {
                $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);
                shopData = data.shopData;
                reportData = data.reportData;
                loadReport(data.reportData)
                // addStatusFilter(StatusArr);

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);

            }
        });

    })

    function addStatusFilter(StatusArr) {
        let output = '';
        output += `<select class="form-select select2" id="selectStatus">
                    <option value="All">All</option>`;
        $.each(StatusArr, function(ind, val) {
            output += `<option value="${ind}">${val}</option>`;
        })
        output += `</select>`;
        $('#filterOptions').empty().append(output);
    }
    $(document).on('change', '#selectStatus', function() {
        let status = $(this).val();
        if (status == 'All') {
            data = reportData;
        } else {
            data = reportData.filter((val) => val.inw_status == status);
        }
        data.length > 0 ? loadReport(data) : '';


    })

    function loadReport(data) {
        console.log(shopData);

        $('#example_wrapper').empty();
        var output = '';
        output = `
                   
                   <div class="row">
                       <div class="col-sm-12">
                           <table id="example" class="table  table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                               <thead>
                                   <tr role="row">
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=">Sr No: activate to sort column descending" >Sr No </th>
                                    <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Shop: activate to sort column descending">Shop</th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Invoice Date: activate to sort column descending" >Invoice Date</th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Type: activate to sort column descending" >Type</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Invoice No: activate to sort column ascending" >Invoice No</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Particular : activate to sort column ascending" >Particular </th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Percentage: activate to sort column ascending" >Percentage</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Amount: activate to sort column ascending" >Amount</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;

        $.each(data, function(ind, val) {
            // let balance = parseFloat(val.inw_total) - parseFloat(val.totalRecAmount) || 0;
            if (val.shop && val.shop - 1 >= 0 && shopData.length > val.shop - 1) { // check shop is not falsy, shop-1 is positive, and shopData is defined at the index
                shopCompName = shopData[val.shop - 1]['compName'];
            }

                        output += `
                <tr>
                    <td>${ind+1}</td>
                    <td>${shopCompName}</td>
                    <td>${val.transaction_date || ''}</td>
                    <td>${val.type || ''}</td>
                    <td>${val.invoice_no || ''}</td>
                    <td>${val.ledgerBy || ''}</td>
                    <td>${val.agent_per > 0 ? val.agent_per : ''}</td>
                    <td>${val.amount > 0 ? val.amount : ''}</td>
                </tr>`;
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