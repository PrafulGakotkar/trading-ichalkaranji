2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="modal fade" id="preViewModal" style="z-index: 99999;" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header ">
                <h5 class="modal-title poilHeader">
                </h5>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3  table-responsive" id="preViewSend">

                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3  table-responsive" id="preViewReceived">

                        </div>
                    </div>
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                        aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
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
                        <button type="submit" id="getReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get <?php echo  $userData->menuRemark; ?></button>
                    </div>
                    <div class="col col-lg-4" id="reportOptions">
                    </div>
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



    // get statement
    let StatusArr;
    $(document).on('click', "#getReportBtn", function(e) {
        $('#getReportBtn').html(spinner).prop('disabled', true);

        e.preventDefault()
        let shopId = $('#selectShop').val();
        $.ajax({
            type: "post",
            url: "getGrnAgainstProcessReportAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: shopId,
                startDate: startDate,
                endDate: endDate,
            },
            dataType: "json",
            success: function(data) {
                $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);
                StatusArr = data.inwardStatus;
                loadReport(data.reportData)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);

            }
        });

    })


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
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Process: activate to sort column ascending" ">Process</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Supplier: activate to sort column ascending" ">Supplier</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Send Qty: activate to sort column ascending" >Send Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Received Qty: activate to sort column ascending" >Received Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Balance Qty: activate to sort column ascending" >Balance Qty</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label=">Added By: activate to sort column ascending" >Added By</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending">Status</th>
                                       <th class="sorting" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-label="Preview: activate to sort column ascending">Preview</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;

        $.each(data, function(ind, value) {
            var tranferStaus = value.poil_status == 1 ? 'Accepted' : 'In Transit';
            let send = parseFloat(value.qtySend) || 0
            let received = parseFloat(value.qtyReceived) || 0
            const balQty = send - received;
            const shortPercentage = ((balQty / value.qtySend) * 100);
            let preViewBtn = `<button type="button" data-pgId="${value.poil_id}" id="close${value.poil_id}" class="btn  btn-sm preViewBtn" data-pgNo="${value.poil_tnx_no}" data-id="1"><i class='bx bx-expand' ></i></button>`;

            output += `<tr> 
                    <td>${ind+1}</td>
                    <td>${value.poil_tnx_no}</td>
                    <td>${value.poil_date}</td>
                    <td>${value.process_name}</td>
                    <td>${value.leg_name}</td>
                    <td>${value.qtySend || 0}</td>
                    <td>${value.qtyReceived || 0}</td>
                    <td>${balQty || 0}</td>
                    <td>${value.userFirstName}</td>
                    <td>${tranferStaus}</td>
                    <td>${preViewBtn}</td>
                </tr>`; //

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

    $(document).on('click', '.preViewBtn', function() {
        let pgId = $(this).attr('data-pgId');
        let pgNo = $(this).attr('data-pgNo');
        // $('.poilHeader').empty().html(pgNo);
        let shopId = $('#selectShop').val();

        $.ajax({
            url: 'getItemsOnProcessNoReportAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                processNo: pgId,
                shopId: shopId,
                startDate: startDate,
                endDate: endDate,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType: 'json',
            success: function(data) {
                $('#preViewReceived').empty().append(rollDataHTML(data.itemReceived, 'receive'));
                $('#preViewSend').empty().append(rollDataHTML(data.itemSend, 'send'));
                $(`#preViewModal`).modal('show')
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
        // $(`#forcedCloseModal`).modal('hide')

    })

    function rollDataHTML(itemInStock, status) {
        let stockHtml = '';
        // Render items in stock
        let parentLabel = status == 'receive' ? '<th><a href="#" class="sort" data-sort="thl_hsn" data-table="stock">Parent Roll</a>' : ''
        let receivedLabels = status == 'receive' ? '' : ' <th><a href="#" class="sort" data-sort="thl_rec_qty" data-table="stock">Received Qty</a></th><th><a href="#" class="sort" data-sort="thl_bal" data-table="stock">Bal Qty</a></th>';
        if (itemInStock && itemInStock.length > 0) {
            let cnt = 1;
            itemInStock.forEach(item => {
                let bal = parseFloat(item.roll_qty) - item.qtyReceived || 0;
                parentRoll = status == 'receive' ? `<td> ${item.parent_roll}</td>` : '';
                receivedRoll = status == 'receive' ? '' : `<td> ${item.qtyReceived || 0} </td><td> ${bal} </td>`;
                stockHtml += `<tr>
                    <td> ${cnt}) ${item.roll_no}</td>
                    <td> ${addLeadingZero(item.roll_mat_id)} </td>
                    ${parentRoll}
                    <td> ${item.roll_qty || 0} ${item.uni_code || 'N/A'}</td>
                    ${receivedRoll}
                </tr>`;
                cnt++;
            });
        } else {
            stockHtml = 'No stock available.';
        }
        tableTitle = `<tr>
                <td colspan="4">Roll Send</td>
                <td><button type="button" class="btn  btn-sm" id="downloadReportBtnSend"><i class='bx bxs-download'></i></button></td>
            </tr>`;
        if (status == 'receive') {
            tableTitle = `<tr>
                <td colspan="3">Roll Received</td>
                 <td><button type="button" class="btn  btn-sm" id="downloadReportBtnReceived"><i class='bx bxs-download'></i></button></td>

            </tr>`;
        }
        let tableWithTitleStock = `
        <table class="table table-bordered" id="${status}Table" >
            <thead>
            <tr>
            ${tableTitle}
            </tr>
            <tr>
                <th><a href="#" class="sort" data-sort="roll_no" data-table="stock">Roll No</a></th>
                <th><a href="#" class="sort" data-sort="roll_mat_id" data-table="stock">Roll Martial</a></th>
                ${parentLabel}
                <th><a href="#" class="sort" data-sort="roll_qty" data-table="stock"> Roll Qty</a></th>
                 ${receivedLabels}
            </tr>
            </thead>
            <tbody class="stockRollsTable">
            ${stockHtml}
            </tbody>
        </table>`;
        return tableWithTitleStock;

    }

    $(document).on('click', '#downloadReportBtnReceived', function() {
        downloadReport('sendTable', 'Send Rolls')
    })
    $(document).on('click', '#downloadReportBtnSend', function() {
        downloadReport('receiveTable', 'Received Roll')
    })

    function downloadReport(tableId, reportName) {
        var tab_text = "<table border='2px'><tr><th colspan='7'>" + reportName + "</th></tr>";
        var tab_inner = "";
        var tab = document.getElementById(tableId); // id of table

        for (var j = 0; j < tab.rows.length; j++) {
            tab_inner += "<tr>";
            for (var k = 0; k < tab.rows[j].cells.length; k++) {
                var cell = tab.rows[j].cells[k];
                var cellContent = cell.innerHTML.trim(); // Get cell content
                var colspan = cell.getAttribute('colspan'); // Get colspan attribute, if any

                if (colspan) {
                    tab_inner += `<td colspan='${colspan}'>${cellContent}</td>`;
                } else {
                    tab_inner += `<td>${cellContent}</td>`;
                }
            }
            tab_inner += "</tr>";
        }

        tab_text += tab_inner + "</table>";

        // Remove unnecessary tags or elements
        tab_text = tab_text.replace(/<A[^>]*>|<\/A>/gi, ""); // Remove links
        tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // Remove images
        tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // Remove input fields

        var ua = window.navigator.userAgent;
        var msie = ua.indexOf("MSIE ");
        if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) { // For Internet Explorer
            txtArea1.document.open("txt/html", "replace");
            txtArea1.document.write(tab_text);
            txtArea1.document.close();
            txtArea1.focus();
            sa = txtArea1.document.execCommand("SaveAs", true, reportName + ".xls");

            document.open("txt/html", "replace");
            document.write(tab_text);
            document.close();
            sa = document.execCommand("SaveAs", true, reportName + ".xls");
        } else { // For other browsers
            var a = document.createElement('a');
            var data_type = 'data:application/vnd.ms-excel';
            var table_html = tab_text.replace(/ /g, '%20'); // Replace spaces with URL encoding
            a.href = data_type + ', ' + table_html;
            a.download = reportName + ".xls"; // Set the file name
            a.click(); // Trigger the download
        }
    }

</script>