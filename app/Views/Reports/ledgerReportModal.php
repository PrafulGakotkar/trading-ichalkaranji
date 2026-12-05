<div class="modal fade" id="ledgerReportModal" tabindex="-1" aria-labelledby="ledgerReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <?php echo view('Reports/ledgerReportDivView'); ?>
        </div>
    </div>
</div>
<script>
    var d = new Date();
    var month = d.getMonth() + 1;
    var day = d.getDate();
    var output = d.getFullYear() + '/' +
        (('' + month).length < 2 ? '0' : '') + month + '/' +
        (('' + day).length < 2 ? '0' : '') + day;

    let startDateLeg = output;
    let endDateLeg = output;
    $(function() {
        $('#dateRangeLedgerReport').daterangepicker({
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
            startDateLeg = start.format('YYYY-MM-DD');
            endDateLeg = end.format('YYYY-MM-DD');
            //  console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        });
    });

    $('#ledgerListForLedger').select2({
        dropdownParent: $('#ledgerReportCard'),
        width: '100%',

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
    let ledgerListJson,ledgerShopData
    $.ajax({
        type: "post",
        url: "getLedgerForLedgerReportAjax",
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        dataType: "json",
        success: function(data) {


            ledgerShopData = data.ledgerShopData
            let outHtml = `<option selected value="All">All</option>`;
            $.each(ledgerShopData, function(ind, val) {
                outHtml += `<option value="${val.compId}">${val.compName}</option>`;
            })

            $('#ledgerReportCard #selectShop').empty().append(outHtml);

            ledgerListJson = data.ledgerListData
            let output = `<option  value="">Select Supplier/Customer </option>`;
            $.each(ledgerListJson, function(ind, val) {
                output += `<option value="${val.leg_id}">${val.leg_id} ${val.tlc_short_code}-${val.leg_name}</option>`;
            })
            $('#ledgerListForLedger').empty().append(output);

        },
        error: function(xhr) {
            var errorMessage = "Something is wrong, Error Code: " + xhr.status;
            showNotification(errorMessage, 'danger')
            $('#getLegerReportBtn').html('Get Ledger Report').prop('disabled', false);

        }
    })

    // get statement
    $(document).on('click', "#getLegerReportBtn", function(e) {
        // $('#getLegerReportBtn').html(spinner).prop('disabled', true);
        e.preventDefault()
        let shopId = $('#selectShop').val();
        let ledgerId = $('#ledgerListForLedger').val();
        if (ledgerId == '') {
            showNotification('Please Select Ledger Name', 'danger')
            $('#getLegerReportBtn').html('Get <?php echo  $userData->menuRemark; ?>').prop('disabled', false);
            return;
        }
        $.ajax({
            type: "post",
            url: "getLedgerReportAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: shopId,
                startDate: startDateLeg,
                endDate: endDateLeg,
                ledgerId: ledgerId
            },
            dataType: "json",
            success: function(data) {
                // $('#getLegerReportBtn').html('Get Ledger Report').prop('disabled', false);
                // StatusArr = data.inwardStatus;
                loadReportLeg(data.reportData)
                // addStatusFilter(StatusArr);

            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#getLegerReportBtn').html('Get Ledger Report').prop('disabled', false);

            }
        });

    })









    function loadReportLeg(data) {
        var output = '';
        let ledgerId = $('#ledgerListForLedger').val();

        let reportRow = ` <tr style="background-color: #f0f0f0;">
                <th>Ledger Name</th>
                <th>${ledgerListJson.find(leg=>leg.leg_id == ledgerId).leg_name}</th>
                <th></th>
                <th></th>
                <th></th>
                <th>Start Date</th>
                <th>${startDateLeg}</th>
                <th>End Date</th>
                <th>${endDateLeg}</th>
             
            </tr>`;


        output = `
                           <table id="legReportTable" class="table  table-bordered dataTable" style="width: 100%;" role="grid" aria-describedby="example_info">
                               <thead>
                            ${reportRow}
                               <tr>
                                 <th>Sr No</th>
                                    <th>Invoice Date</th>
                                    <th>Shop</th>
                                    <th>Type</th>
                                    <th>Invoice No</th>
                                    <th>Ref No</th>
                                    <th>Particular</th>
                                    <th>Debit</th>
                                    <th>Credit</th>
                                   </tr>
                               </thead>
                               <tbody>
     `;
        openingBalance = parseFloat(data.openingBalance);

        output += ` <tr style="background-color: #f0f0f0;">
                <td>1</td>
                <td></td>
                <td></td>
                <td>Opening Balance</td>
                <td></td>
                <td></td>
                <td></td>
                <td>${openingBalance <= 0 ? Math.abs(openingBalance):''}</td>
                <td>${openingBalance > 0 ? openingBalance : ''}</td>
            </tr>`;

        let closingAmt = openingBalance
        let cnt = 2;
        $.each(data.tnxData, function(ind, val) {
            let shopName = ledgerShopData ? ledgerShopData[val.shopId - 1].compName : '';
            let dcNo = val.dci_no ? `(${val.dci_no})` : '';
            output += ` <tr>
                            <td>${cnt++}</td>
                            <td>${val.transaction_date ? val.transaction_date : ''}</td>
                            <td>${shopName}</td>
                            <td>${val.type ? val.type : ''}</td>
                            <td>${val.invoice_no ? val.invoice_no : ''} ${dcNo} </td>
                           <td>${val.referenceDocNo ? val.referenceDocNo : ''}</td>
                            <td>${val.ledgerBy ? val.ledgerBy : ''}</td>
                            <td>${val.debit != null ? val.debit : ''}</td>
                            <td>${val.credit != null? val.credit :  ''}</td>
                        </tr>`;
            closing = (parseFloat(val.credit) || 0) - (parseFloat(val.debit) || 0);
            closingAmt += closing;
        })

        output += `
                    </tbody>
          `;
        if (!data || data.length === 0) {
            output = `  <tfoot>
                            <tr>
                                <th colspan="8">No Data Found</th>
                            </tr>
                        </tfoot>
                        </table>`;
        } else {
            output += `
            <tfoot>
                <tr>
                    <th colspan="7"></th>
                    <th>Closing Amount</th>
                    <th>${parseFloat(closingAmt).toFixed(2)}</th>
                </tr>
            </tfoot>
            </table>`;
        }
        $('#legReportWrapper').empty().append(output);

        var table = $('#legReportTable').DataTable({
            lengthChange: true,
            buttons: [{
                    extend: 'copy',
                    title: 'Ledger Report',
                    // messageTop: `<div style="display: flex; justify-content: space-between;">
                    //                 <span>Ledger Name: ${ledgerListJson.find(leg => leg.leg_id == $('#ledgerListForLedger').val()).leg_name}</span>
                    //                 <span>Start Date: ${startDate}, End Date: ${endDate}</span>
                    //              </div>`
                    footer: true // Include the footer in print, excel, and pdf

                },
                {
                    extend: 'excel',
                    title: 'Ledger Report',
                    // messageTop: `Ledger Name: ${ledgerListJson.find(leg => leg.leg_id == $('#ledgerListForLedger').val()).leg_name}, Start Date: ${startDate}, End Date: ${endDate}`
                    footer: true // Include the footer in print, excel, and pdf

                },
                {
                    extend: 'pdf',
                    title: 'Ledger Report',
                    // messageTop: `Ledger Name: ${ledgerListJson.find(leg => leg.leg_id == $('#ledgerListForLedger').val()).leg_name}, Start Date: ${startDate}, End Date: ${endDate}`
                    footer: true // Include the footer in print, excel, and pdf

                },
                {
                    extend: 'print',
                    title: 'Ledger Report',
                    // messageTop: `<h3>Ledger Name: ${ledgerListJson.find(leg => leg.leg_id == $('#ledgerListForLedger').val()).leg_name}</h3><p>Start Date: ${startDate}, End Date: ${endDate}</p>`
                    footer: true // Include the footer in print, excel, and pdf

                }
            ]
        });
        $('#ledgerReportOption').empty();
        table.buttons().container()
            .appendTo('#ledgerReportOption');

    }
    $(document).on('keydown', function(event) {
        if (event.altKey && event.key === 'c') {
            console.log('modal open');
            $('#ledgerReportModal').modal('show'); // Use Bootstrap's modal method
        }
    });



  
</script>