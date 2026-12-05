<?php echo view('commFile/header'); ?>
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
                    <div class=" col-lg-2 col-md-6 col-sm-12">
                        <select id="BaseOn" class="form-select select2">
                            <option value="">Select Base On</option>
                            <option value="roll">Roll</option>
                            <option value="rollDate">Roll & Date </option>
                            <option value="date">Date</option>
                            <option value="invoice">Invoice</option>
                        </select>
                    </div>
                    <div class=" col-lg-2 col-md-6 col-sm-12">
                        <input type="text" id="rollNoFrom" class="form-control" placeholder="Roll No From" disabled>
                    </div>
                    <div class=" col-lg-2 col-md-6 col-sm-12">
                        <input type="text" id="rollNoTo" class="form-control" placeholder="Roll No To" disabled>
                    </div>
                    <div class=" col-lg-2 col-md-6 col-sm-12">
                        <input type="text" name="daterange" class="form-control" placeholder="Select Date Range" disabled>
                    </div>
                    <div class=" col-lg-2 col-md-6 col-sm-12">
                        <select id="invoiceNo" class="form-control" placeholder="Invoice No" disabled>
                            <?php
                            if (!empty($invoiceData)) {
                                echo ' <option selected value="">Select Invoice</option>';
                                foreach ($invoiceData as $invoice) {
                                    echo '<option value="' . $invoice->inw_id . '">' . $invoice->inw_no . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class=" col-lg-1 col-md-6 col-sm-12">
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
                    <div class=" col-lg-1 col-md-6 col-sm-12">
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

    $(document).on('change', '#BaseOn', function() {
        let baseOn = $(this).val();
        if (baseOn === 'roll' || baseOn === 'rollDate') {
            $('#rollNoFrom').prop('disabled', false)
            $('#rollNoTo').prop('disabled', false)
        } else {
            $('#rollNoFrom').prop('disabled', true)
            $('#rollNoTo').prop('disabled', true)
        }

        if (baseOn === 'date' || baseOn === 'rollDate') {
            $('input[name="daterange"]').prop('disabled', false)
        } else {
            $('input[name="daterange"]').prop('disabled', true)
        }

        if (baseOn === 'invoice') {
            $('#invoiceNo').prop('disabled', false)
        } else {
            $('#invoiceNo').prop('disabled', true)

        }
    });
    // get statement
    let StatusArr, reportData;
    $(document).on('click', "#getReportBtn", function(e) {
        e.preventDefault();
        let rollFrom = $('#rollNoFrom').val().trim();
        let rollTo = $('#rollNoTo').val().trim();
        let shopId = $('#selectShop').val();
        let baseOn = $('#BaseOn').val();
        let invoiceNo = $('#invoiceNo').val();

        let form = $('<form>', {
            action: 'printRollSticker',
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
            name: 'rollFrom',
            value: rollFrom
        })).append($('<input>', {
            type: 'hidden',
            name: 'rollTo',
            value: rollTo
        })).append($('<input>', {
            type: 'hidden',
            name: 'baseOn',
            value: baseOn
        })).append($('<input>', {
            type: 'hidden',
            name: 'invoiceNo',
            value: invoiceNo
        })).append($('<input>', {
            type: 'hidden',
            name: 'csrfToken',
            value: csrfToken
        }));

        $('body').append(form);
        form.submit();
        form.remove();
    });
    // $(document).on('click', "#getReportBtn", function(e) {
    //     $('#getReportBtn').html(spinner).prop('disabled', true);
    //     let rollFrom = $('#rollNoFrom').val().trim()
    //     let rollTo = $('#rollNoTo').val().trim()

    //     e.preventDefault()
    //     let shopId = $('#selectShop').val();
    //     $.ajax({
    //         type: "post",
    //         url: "getRollStickerAjax",
    //         headers: {
    //             'X-CSRF-TOKEN': csrfToken
    //         },
    //         data: {
    //             shopId: shopId,
    //             startDate: startDate,
    //             endDate: endDate,
    //             rollFrom: rollFrom,
    //             rollTo: rollTo
    //         },
    //         success: function(data) {
    //             // $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);
    //             // reportData = data.reportData;
    //             // PrintElem(data);
    //             var iframe = `<iframe src="data:application/pdf;base64,${data}" width="100%" height="600px"></iframe>`;
    //             $('#example_wrapper').append(iframe);

    //         },
    //         error: function(xhr) {
    //             var errorMessage = "Something is wrong, Error Code: " + xhr.status;
    //             showNotification(errorMessage, 'danger')
    //             $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);

    //         }
    //     });

    // })


    function loadReport(data) {
        $('#example_wrapper').empty();
        var output = '';
        output += `
                   
                   <div class="row">
                       <div class="col-sm-12">
                           <table id="example" class="table table-striped table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                               <thead>
                                   <tr role="row">
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=">Sr No: activate to sort column descending" >Sr No </th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Invoice No: activate to sort column descending" >Invoice No</th>
                                       <th class="sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Invoice Date: activate to sort column descending" >Invoice Date</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Supplier: activate to sort column ascending" ">Supplier</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">No Of Items: activate to sort column ascending" >No Of Items</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">No Of Pcs: activate to sort column ascending" >No Of Pcs</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Amount: activate to sort column ascending" >Amount</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Amount Paid: activate to sort column ascending" >Amount Paid</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Amount Balance: activate to sort column ascending" >Amount Balance</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Added By: activate to sort column ascending" >Added By</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending">Status</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;

        $.each(data, function(ind, val) {
            let balance = parseFloat(val.inw_total) - parseFloat(val.totalRecAmount) || 0;

            output += ` <tr>
                <td>${ind+1}</td>
                <td>${val.inw_no}</td>
                <td>${val.inw_date}</td>
                <td>${val.clientName}</td>
                <td>${val.noOfItem}</td>
                <td>${val.noOPcs}</td>
                <td>${parseFloat(val.inw_total).toFixed(2)}</td>
                <td>${parseFloat(val?.totalRecAmount || 0).toFixed(2)}</td>
                <td>${balance.toFixed(2) || 0}</td>
                <td>${val.addedName}</td>
                <td>${StatusArr[val.inw_status]}</td>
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


    }


    // function to print invoice
    function PrintElem(data) {
        var mywindow = window.open('', 'PRINT', 'height=600,width=900');
        mywindow.document.write(data);
        mywindow.document.close(); // necessary for IE >= 10
        mywindow.focus(); // necessary for IE >= 10*/

        // Wait for all images in the data to load before printing
        var images = mywindow.document.images;
        var totalImages = images.length;
        var loadedImages = 0;

        if (totalImages === 0) {
            mywindow.print();
            return true;
        }
        for (var i = 0; i < totalImages; i++) {
            images[i].onload = function() {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
            images[i].onerror = function() {
                loadedImages++;
                if (loadedImages === totalImages) {
                    mywindow.print();
                }
            };
        }
    }
</script>