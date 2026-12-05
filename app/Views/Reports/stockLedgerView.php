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
                    <div class="col col-lg-2 col-sm-12">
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
                    <div class="col col-lg-2 col-sm-12">
                        <?php
                        if ($userData->mapped_excess >= 2) {
                            echo '<button type="submit" id="getReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">GET ' . $userData->menuRemark . '</button>';
                        }
                        ?>
                    </div>
                    <div class="col col-lg-2 col-sm-12" id='reportOptions'>
                        <button type="button" class="btn btn-primary btn-sm m-1" onclick="downloadTable('print')">Download Excel</button>
                        <!-- <button type="button" class="btn btn-primary btn-sm m-1" onclick="downloadTable('pdf')">Download PDF</button> -->

                    </div>
                    <hr style=" border-top: 1px solid #000000;">

                    <div class="table-responsive">
                        <div id="simpleTable" class="dataTables_wrapper dt-bootstrap5">


                            </table>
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
<script src="js/jspdf.umd.min.js"></script> <!-- Include jsPDF library here -->


<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;


    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    let startDate = "2024-01-01";

    let endDate = output;
    $(function() {
        $('input[name="daterange"]').daterangepicker({
            startDate: moment(startDate),
            endDate: moment(endDate),
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            },
            "alwaysShowCalendars": true,
            locale: {
                format: 'DD/MM/YYYY'
            },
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

    // Initialize Select2 for itemNo dropdown
    $('#itemNo').select2({
        placeholder: "Select Item",
        allowClear: true,
        width: '100%'
    });
    // get statement
    let companyData, reportData, itemData,imgData;
    $(document).on('click', "#getReportBtn", function(e) {
        $('#getReportBtn').html(spinner).prop('disabled', true);

        e.preventDefault()
        let shopId = $('#selectShop').val();
        let itemNo = $('#itemNo').val();
        $.ajax({
            type: "post",
            url: "getStockLedgerReportAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: shopId,
                startDate: startDate,
                endDate: endDate,
                itemNo: itemNo
            },
            dataType: "json",
            success: function(data) {
                $('#getReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);
                // StatusArr = data.inwardStatus;
                companyData = data.compDetails
                itemData = data.itemData
                imgData = data.imgData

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
        $('#simpleTable').empty();
        console.log(companyData);

        var output = '';
        output = `
                   
                   <div class="row">
                          
                         <div class="col-sm-12">
                           <table id="exampleX" class="table  table-bordered" style="width: 100%;" role="grid" aria-describedby="example_info">
                           
                               <thead>
                                <tr>
                                    <th colspan="9" class="text-center">
                                        <div class="company-details ">
                                            <h4 class="text-center"> Stock Ledger </h4>
                                            
                                    </th>
                                
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <strong>Item No:</strong> ${addLeadingZero(itemData.item_id)} - ${itemData.item_name } - ${itemData.item_short_code}
                                    </td>
                                    <td colspan="4" class="text-end">
                                        <strong> From:  </strong> ${formatDateString(startDate)}  <strong>To: </strong> ${formatDateString(endDate)}
                                    </td>
                                    <td >
                                    <img src="app-assets/uploads/itemImgs/${imgData[0].item_img}" alt="Item Image" style="width:80px; height:80px; margin:2px;">
                                    </td>   
                                </tr>
                                   <tr role="row">
                                       <th>Sr No</th>
                                       <th>Invoice Date</th>
                                       <th>Type</th>
                                       <th>Invoice No</th>
                                       <th>Particular</th>
                                       <th>No Of Rolls</th>
                                       <th>Qty IN</th>
                                       <th>Qty Out</th>
                                       <th>Bal Qty</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;
        let openingStock = (data && data.length > 0) ? data[0].tnxQty : 0;
        $.each(data, function(ind, val) {

            if (val.inOutType == 0 && val.tnxType != 'Opening Stock') {
                openingStock = parseFloat(openingStock) + parseFloat(val.tnxQty) || 0;
            }
            if (val.inOutType == 1) {
                openingStock = parseFloat(openingStock) - parseFloat(val.tnxQty) || 0;
            }

            output += ` <tr>
                    <td>${ind+1}</td>
                    <td>${val.tnxDate ? val.tnxDate : ''}</td>
                    <td>${val.tnxType ? val.tnxType : ''}</td>
                    <td>${val.tnxNo ? val.tnxNo : ''}</td>
                    <td>${val.particulars ? val.particulars : ''}</td>
                    <td>${val.no_of_rolls ? val.no_of_rolls : ''}</td>
                    <td>${val.inOutType == 0 ? val.tnxQty : ''}</td>
                    <td>${val.inOutType == 1 ? val.tnxQty : ''}</td>
                    <td>${openingStock  ? openingStock : ''}</td>
                </tr>`;

        })

        output += `
                    </tbody>
          `;
        if (!data || data.length === 0) {
            output = ` <div class="col-12 mt-2">
                    <p> Data Not Found </p>
               </div>`;
        } else {
            output += `
                    <tfoot>
                        <tr>
                            <td colspan="8" class="text-end"><strong>Closing Stock</strong></td>
                            <td>${openingStock}</td>
                        </tr>
                    </tfoot>`;
        }
        $('#simpleTable').append(output);

        var table = $('#example').DataTable({
            lengthChange: true,
            buttons: ['copy', 'excel', 'pdf', 'print']
        });
        // $('#reportOptions').empty();
        // table.buttons().container()
        //     .appendTo('#reportOptions');

        // let imgSpace = $('#imageDiv');
        //     if (imgData[0].item_img) {
        //         imgSpace.html('');
        //         imgSpace.html(``);
        //     } else {
        //         imgSpace.html('<span>No Image</span>');
        //     }
      

    }

    function downloadTable(format) {
        let table = document.getElementById('exampleX');
        if (!table) {
            alert('Table not found!');
            return;
        }

        if (format === 'excel') {
            let tableHTML = table.outerHTML.replace(/ /g, '%20');
            let filename = 'table_data.xls';
            let downloadLink = document.createElement('a');
            document.body.appendChild(downloadLink);
            downloadLink.href = 'data:application/vnd.ms-excel,' + tableHTML;
            downloadLink.download = filename;
            downloadLink.click();
            document.body.removeChild(downloadLink);
        } else if (format === 'print') {
            let printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Print Table</title>');
            let styles = document.querySelectorAll('link[rel="stylesheet"], style');
            styles.forEach(style => {
                printWindow.document.write(style.outerHTML);
            });
            printWindow.document.write('</head><body>');
            printWindow.document.write(table.outerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.onload = function() {
                printWindow.print();
            };
        } else if (format === 'pdf') {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('l', 'pt', 'a4');
            doc.autoTable({
                html: '#exampleX'
            });
            doc.save('table_data.pdf');
        } else {
            alert('Invalid format selected!');
        }
    }
</script>