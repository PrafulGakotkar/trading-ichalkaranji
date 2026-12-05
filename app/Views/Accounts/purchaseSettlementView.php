<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<link rel="stylesheet" href="assets/css/form.scss" />
<link rel="stylesheet" type="text/css" href="assets/css/custom-admin.css">
<style>
    @media (min-width: 576px) {
        .modal-dialog {
            max-width: 95%;
        }
    }
</style>
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModal" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="purchasePayForm">
                <div class="modal-header">
                    <h5 class="modal-title">Purchase Payment
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="row px-3">
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="amap_tnx_tbl_id" class="form-label my-0">Invoice No</label>
                        <input type="hidden" id="amap_tnx_tbl_id" name="amap_tnx_tbl_id" readonly>
                        <input type="hidden" id="supplier" name="supplier" readonly>
                        <input type="text" class="form-control border-none" id="invoice_no" readonly>
                    </div>
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="invoice_date" class="form-label my-0">Invoice Date</label>
                        <input type="date" class="form-control" id="invoice_date" readonly>
                    </div>
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="invoice_amount" class="form-label my-0">Invoice Amount </label>
                        <input type="number" class="form-control" step="1" id="invoice_amount" readonly>
                    </div>
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="amap_tnx_amount" class="form-label my-0">Paid Amount </label>
                        <input type="number" class="form-control" id="amap_tnx_amount" name="amap_tnx_amount" readonly>
                    </div>
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <label for="invoice_balance" class="form-label my-0">Balance Amount </label>
                        <input type="number" class="form-control" id="invoice_balance" name="invoice_balance" readonly>
                    </div>
                    <hr style="margin: 7px -16px;">
                    <div id='transContainer'>

                    </div>
                </div>

                <div class="modal-footer">
                    <div id="submitBtnpostion"></div>
                    <div class="">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                            aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="bulkPaymentModal" tabindex="-1" aria-labelledby="bulkPaymentModal" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <form id="bulkForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Payment
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="px-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='2'>
                                                <select name='acc_tnx_to' class="form-control" id="tnx_suppler">
                                            </td>
                                            <td colspan='2'>
                                                <input class="form-control" type="number"
                                                    id="amtToPay" placeholder="Amount To Pay">
                                            </td>
                                            <td>
                                                <button type="button" id="selectAllCheckbox" class="btn btn-sm btn-success "><i class="bx bx-check"></i>Check All</button>
                                            </td>
                                            <td>
                                                <input type="date" class="form-control" name="acc_tnx_date" value="<?php echo date('Y-m-d'); ?>" required>
                                            </td>

                                            <td>
                                                <select class="form-control transFrom" name="acc_tnx_from" id="acc_tnx_from" placeholder="Mode of payment" required>

                                                </select>

                                            </td>
                                            <td colspan='2'>
                                                <input type="text" class="form-control" id="acc_tnx_narration${numCount}" name="acc_tnx_narration" placeholder="Narration">
                                            </td>
                                        </tr>
                                        <tr id="bulkPayHead">
                                            <th>Select</th>
                                            <th>Sr.No</th>
                                            <th>Purchase No</th>
                                            <th>Date</th>
                                            <th>Invoice/Challan No</th>
                                            <th>Invoice/Challan Date</th>
                                            <th>Supplier</th>
                                            <th>Invoice Amount</th>
                                            <th>Old Paid</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bulkPayView">
                                        <tr>
                                            <!-- <td colspan='9'><i class='bx bx-loader-alt bx-spin'></i></td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="input-field col l12 s12">
                    <div class="modal-footer">
                        <span id="btnPostion1"></span>

                        <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"
                            aria-label="Close">Close</button>
                    </div>
                </div>
        </form>
    </div>
</div>
</div>
<div class="modal fade" id="poListModal" tabindex="-1" aria-labelledby="userModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Purchase Payment Settled List </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div id="yarnDataSelected">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='3'>
                                                <input class="form-control" type="text" name="searchText"
                                                    id="searchText" placeholder="Search Invoice No / Supplier Name">
                                            </td>
                                            <td colspan='2'>
                                               <input class="form-control digits" type="text" placeholder="Date Range" name="daterange">

                                            </td>
                                            <td colspan='1'>
                                                <select class="form-control" name="listLimit" id="listLimit">
                                                    <option value="20">20</option>
                                                    <option value="60">60</option>
                                                    <option value="100">100</option>
                                                    <option value="250">250</option>
                                                    <option value="50">500</option>
                                                    <option value="">All</option>
                                                </select>
                                            </td>
                                            <td colspan='1'>
                                            <button type="submit" id="getSettleList" class="btn btn-primary btn-sm m-1 searchBtn">Get Settled List</button>
                                            </td>
                                            <!-- <td colspan='1'>
                                            <button type="submit" id="getSettleList" class="btn btn-primary btn-sm m-1 searchBtn">Get Settled List</button>
                                            </td> -->
                                        </tr>
                                        <tr>
                                            <th>Sr.No</th>
                                            <th>Purchase No</th>
                                            <th>Supplier</th>
                                            <th>Amount</th>
                                            <th>Paid</th>
                                            <th>Paid By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="poListView">
                                    
                                    </tbody>
                                </table>
                            </div>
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
    <div class="page-content">
        <form id="invoiceForm" class="needs-validation">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?> <c style="float: right;"><button type="button"
                                class="btn btn-primary btn-sm paymentSettledList modal-trigger"><i
                                    class="fadeIn animated bx bx-list-ul"></i> List</button></c>
                        <c style="float: right;"><button type="button"
                                class="btn btn-primary btn-sm bulkPay modal-trigger mx-1"><i
                                    class="fadeIn animated bx bx-list-ul"></i> Bulk Settled</button></c>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="purchaseListTable">

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    // variable for the item count
    var saveBtns = `<button type="submit" class="btn btn-sm btn-primary itemSubmitBtn" data-submit="save">Save</button>`;
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let updateStatus = 0;
    let isGrouped = false;

    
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

    $("#submitBtnpostion").empty().append(saveBtns);
    /// step 1 get invoice no 
    purchaseListToSettle()
    let purchaseInvoiceList, accountsLedgerList, tnxType = 30,
        tnxNo = '';

    function purchaseListToSettle() {
        $.ajax({
            url: '/purchaseListToSettleAjax',
            method: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                labId: loggedShopId,
            },
            dataType: 'json',
            success: function(data) {
                purchaseInvoiceList = data.purchaseInvoiceList
                accountsLedgerList = data.accountsLedgerList
                loadList(purchaseInvoiceList);


            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
            }
        })
    }

    function loadList(purchaseInvoiceList) {
        $('#purchaseListTable').html('');
        var searchText = $('#searchText').val(); // Filter data based on search criteria
        result = searchText == '' ? purchaseInvoiceList : purchaseInvoiceList.filter(el => el.inw_no.toLowerCase().includes(searchText.toLowerCase()));
        let outputPurchaseList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let makePaymentPurchase = `<button type="button" data-pgId="${value.amap_tnx_tbl_id} "data-id="${value.inw_id}"id="delete${value.inw_id}" class="btn btn-sm btn-success makePaymentPurchase" data-id="1"><i class="bx bx-money" ></i></button>`;
            let PrintPaymentPurchase = `<button type="button" data-id="${value.inw_id}" id="print${value.inw_id}" class="btn btn-sm btn-primary PrintPaymentPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            var actBtnPo = accessType >= 4 ? `${makePaymentPurchase} ${PrintPaymentPurchase}` : accessType >= 3 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` ? accessType >= 2 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` : accessType >= 1 ? `${PrintPaymentPurchase}` : "-";
            if (value.acc_tnx_status != 2) {

            outputPurchaseList += `<tr> 
                                        <td>${cnt}</td>
                                         <td>${value.inw_no}</td> 
                                         <td>${value.inw_date}</td> 
                                         <td>${value.inw_ref_doc}</td> 
                                         <td>${value.inw_ref_date}</td> 
                                         <td>${value.clientName}</td> 
                                         <td>${value.inw_term_days}</td> 
                                         <td>${value.inw_total}</td> 
                                          <td>${value.totalRecAmount || 0}</td> 
                                         <td>${value.inw_total -( value.totalRecAmount || 0)}</td> 
                                         <td>${actBtnPo}</td> 
                                    </tr>`;
            cnt++;
            }

        })
        if (cnt == 1) {
            outputPurchaseList += `<tr><td colspan="7">No Data</td> </tr>`;
        }
        let tablePurchaseList = ` <table class="table table-bordered"> 
                                        <thead> 
                                            <tr> 
                                                <th>Sr.No</th> 
                                                <th>Purchase No</th> 
                                                <th>Date</th> 
                                                <th>Invoice / Challan No</th> 
                                                <th>Invoice / Challan Date</th> 
                                                <th>Supplier</th> 
                                                <th>Credit Days</th> 
                                                <th>Amount</th> 
                                                <th>Paid</th> 
                                                <th>Balance</th> 
                                                <th>Action</th> 
                                                </tr> 
                                        </thead> 
                                        <tbody> 
                                        ${outputPurchaseList} 
                                        </tbody> 
                                    </table>`;
        $('#purchaseListTable').append(tablePurchaseList);
    }

    // paymentModal


    // -------------------------------------- Action Btn
    $(document).on('click', '.makePaymentPurchase', function() {
        let inw_id = $(this).data('id')
        if (inw_id) {
            makePaymentPurchaseNo(inw_id)

        }
    })
    $(document).on('click', '.PrintPaymentPurchase', function() {
        let inw_id = $(this).data('id')
        if (inw_id) {
            $('#print' + inw_id).html(spinner);
            printInvoice(inw_id);
        }
    })
    let pcs = 1;
    let currentData = {}

    function ShowPayment(data) {
        if (data) {
            $('#invoice_amount').val(data.inw_total ? data.inw_total : 0)
            
            $('#amap_tnx_amount').val(data.amap_tnx_amount ? data.amap_tnx_amount : 0);
            let balAmount = parseFloat(data.inw_total) - parseFloat(data.inw_total ? data.inw_total : 0);
            $('#invoice_balance').val(balAmount.toFixed(2));

            $('#amap_tnx_tbl_id').val(data.inw_id);
            $('#invoice_no').val(data.inw_no);
            $('#supplier').val(data.clientId);
            $('#invoice_date').val(data.inw_date);

            $("#paymentModal").modal('show');

        }

    }
    let paymentPaidAgainstInvoiceJson;

    function makePaymentPurchaseNo(pgId) {
        $("#poListModal").modal('hide');
        $('#delete' + pgId).html(spinner).prop('disabled', true);
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'paymentPaidAgainstInvoiceAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                inwId: pgId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#delete' + pgId).html('<i class="bx  bx-money"></i>').prop('disabled', false);;
                paymentPaidAgainstInvoiceJson = response.paymentPaidAgainstInvoice;
                fillPaidPayment(paymentPaidAgainstInvoiceJson, pgId);
            },
            error: function(xhr, status, error) {
                $('#delete' + pgId).html(spinner);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function fillPaidPayment(data, inw_id) {

        if (data.length > 0) {
            console.log('b1');

            let obj = {
                ...data.find(obj => obj.amap_tnx_tbl_id == inw_id),
                ...purchaseInvoiceList.find(obj => obj.inw_id == inw_id)
            };
            ShowPayment(obj)
            currentData = {}
            $('#transContainer').empty()
            let numCount = 1;
            for (let i = 0; i < data.length; i++) {
                let transAmount = data[i] ? data[i].acc_tnx_amount : '';
                let transFrom = data[i] ? data[i].acc_tnx_from : '';
                let transDate = data[i] ? data[i].acc_tnx_date : '';
                let transId = data[i] ? data[i].acc_tnx_id : '';
                let transNarration = data[i] ? data[i].acc_tnx_narration : '';
                $("#transContainer").append(addFields(numCount, transAmount, transDate, transFrom, transNarration, transId))
                loadAccountsLedgerSelect(numCount)
                $('#acc_tnx_from' + numCount).val(data[i].acc_tnx_from).change();
                numCount++

            }
            $('#transContainer').append(`<div>
        <button type="button" class="btn btn-sm btn-danger btn-sm removePcs float-end mx-1"><i class="bx bx-x"></i></button>   
               <button type="button" id="addPcs" class="btn btn-sm btn-primary btn-sm float-end"><i class="bx bx-plus"></i></button>
                </div>`);
            pcs = data.length
            updateAmounts()

        } else {
            let obj = purchaseInvoiceList.find(obj => obj.inw_id == inw_id);
            ShowPayment(obj)
            currentData = {};
            $('#transContainer').empty()
            processInwardRolls(1);
        }

    }


    /// ad

    $(document).on('click', "#addPcs", function() {
        processInwardRolls(++pcs);
    })
    $(document).on('click', ".removePcs", function() {
        processInwardRolls(--pcs);
    })

    function processInwardRolls(noOfRow) {
        saveCurrentData()
        $('#transContainer').empty()
        let numCount = 1;
        for (let i = 1; i <= noOfRow; i++) {
            let transAmount = currentData[i] ? currentData[i].transAmount : '';
            let transFrom = currentData[i] ? currentData[i].transFrom : '';
            let transDate = currentData[i] ? currentData[i].transDate : '';
            let transNarration = currentData[i] ? currentData[i].transNarration : '';
            let transId = currentData[i] ? currentData[i].transId : '';

            $("#transContainer").append(addFields(numCount, transAmount, transDate, transFrom, transNarration, transId))
            loadAccountsLedgerSelect(numCount)
            numCount++
        }
        $('#transContainer').append(`<div>
        <button type="button" class="btn btn-sm btn-danger btn-sm removePcs float-end mx-1"><i class="bx bx-x"></i></button>   
               <button type="button" id="addPcs" class="btn btn-sm btn-primary btn-sm float-end"><i class="bx bx-plus"></i></button>
                </div>`);

    }

    $(document).on('blur change', ".transAmount", function() {
        updateAmounts();

    });

    function updateAmounts() {
        let paidAmount = $(".transAmount").toArray().reduce((sum, element) => sum + parseFloat($(element).val() || 0), 0);
        let invoiceAmount = $('#invoice_amount').val();
        let balAmount = parseFloat(invoiceAmount) - parseFloat(paidAmount);
        $('#amap_tnx_amount').val(parseFloat(paidAmount).toFixed(2));
        $('#invoice_balance').val(balAmount.toFixed(2));
    }

    function saveCurrentData() {
        currentData = {}
        $('[name="acc_tnx_amount[]"]').each(function(index) {
            let transAmount = $(`#acc_tnx_amount${index + 1}`).val();
            let transFrom = $(`#acc_tnx_from${index + 1}`).val();
            let transDate = $(`#acc_tnx_date${index + 1}`).val();
            let transNarration = $(`#acc_tnx_narration${index + 1}`).val();
            let transId = $(`#acc_tnx_id${index + 1}`).val();
            currentData[index + 1] = {
                transAmount,
                transDate,
                transFrom,
                transNarration,
                transId
            };
        })

    }

    function addFields(numCount = '', transAmount = '', transDate = '', transFrom = '', transNarration = '', transId = "") {
        let outputHtml = '';
        return outputHtml = ` <div class="row" data-id="${numCount}" >
                   <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                        <input type="number" class="form-control border-none transAmount " id="acc_tnx_amount${numCount}" name="acc_tnx_amount[]" value="${transAmount}" placeholder="Amount" required>
                    </div>
                    <div class="px-1 col-lg-3 col-md-6 col-sm-6">
                        <input type="date" class="form-control" id="acc_tnx_date${numCount}" name="acc_tnx_date[]" value="${transDate}" required>
                    </div>
                    <div class="px-1 col-lg-2 col-md-6 col-sm-6">
                        <select class="form-control transFrom" value="${transFrom}" name="acc_tnx_from[]" id="acc_tnx_from${numCount}" placeholder="Mode of payment required"> 
                        </select>

                    </div>
                    <div class="px-1 col-lg-4 col-md-6 col-sm-6">
                        <input type="text" class="form-control" id="acc_tnx_narration${numCount}" name="acc_tnx_narration[]"  value="${transNarration}" placeholder="Narration" >
                        <input type="hidden" id="acc_tnx_id${numCount}" name="acc_tnx_id[]"  value="${transId}"  >
                    </div>
                 </div>
                    `
    }
    //    function loadTransFrom(numCount) {
    //         let transForm = '';
    //         transForm = itemInStock.map(value => `<option value="${value.roll_id}">${value.roll_no}</option>`).join('');
    //         $(`acc_tnx_from${numCount}`).html(transForm);
    //     }


    $('#purchasePayForm').submit(function(e) {
        e.preventDefault();
        let balAmount = $('#invoice_balance').val();
        if (balAmount >= 0) {
            let subType = $('.itemSubmitBtn').attr('data-submit');
            $('.itemSubmitBtn').html(spinner).prop('disabled', true);
            var opt = $('.itemSubmitBtn').attr('data-id');
            var btnText = subType ? 'save' : 'Update';
            var url;
            var formData;

            if (subType == 'save') {
                // Add New Roll to SalesReturn Invoice
                url = '/savePurchasePaymentAjax'; // Adjust the URL as needed
                formData = $('#purchasePayForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
            } else {
                var pgId = $('.itemSubmitBtn').attr('data-pgId');
                url = '/updateProcessGrnItemAjax';
                formData = $('#invoiceForm').serialize() + '&pgId=' + pgId + '&loggedUserId=' + loggedUserId + '&labId=' +
                    loggedShopId;
            }
            $.ajax({
                url: url,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                method: 'post',
                dataType: 'json',
                success: function(data) {
                    showNotification(data.msg, data.status == 200 ? 'success' : 'warning');
                    if (data.status == 200) {
                        purchaseInvoiceList = data.purchaseInvoiceList
                        loadList(purchaseInvoiceList);
                        $("#paymentModal").modal('hide');
                        $("#submitBtnpostion").empty().append(saveBtns);
                        updateStatus = 0;
                    }
                },
                error: function(xhr) {
                    updateStatus = 0;
                    showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                    $('.itemSubmitBtn').html(btnText).prop('disabled', false);
                    $("#submitBtnpostion").empty().append(saveBtns);

                }
            });

        } else {
            alert('Paying Amount is Grater Than Invoice Amount');
        }

    });


    /// payment stelld  List

    $(document).on('click', '.paymentSettledList', function() {
        $('#poListView').html('');
        $("#poListModal").modal('show');
    })


    $(document).on('click', '#getSettleList', function() {
        getPaymentSettledList();
    })
    $(document).on('click', '#getAllSettleList', function() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $('#poListView').html(spinner);
        $.ajax({
            url: 'purchasePaymentSettledListAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                purchasePaymentSettledList = response.purchasePaymentSettledList;
                loadPurchasePaymentSettledList();
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    })
   

    let purchasePaymentSettledList;

    function getPaymentSettledList() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        $('#poListView').html(spinner);
        $.ajax({
            url: 'purchasePaymentSettledListAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                startDate: startDate,
                endDate: endDate,
                listLimit: listLimit,
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                purchasePaymentSettledList = response.purchasePaymentSettledList;
                loadPurchasePaymentSettledList();
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    $(document).on('keyup', '#searchText', function() {
        loadPurchasePaymentSettledList();
    })

    function loadPurchasePaymentSettledList() {
        $('#poListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? purchasePaymentSettledList : purchasePaymentSettledList.filter(el => el.inw_no.toLowerCase().includes(searchText.toLowerCase() )|| el.clientName.toLowerCase().includes(searchText.toLowerCase()));
        let outputPoList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let makePaymentPurchase = `<button type="button" data-pgId="${value.amap_tnx_tbl_id} "data-id="${value.inw_id}"id="delete${value.inw_id}" class="btn btn-sm btn-success makePaymentPurchase" data-id="1"><i class="bx bx-money" ></i></button>`;
            let PrintPaymentPurchase = `<button type="button" data-pgId="${value.inw_id}" id="print${value.inw_id}" class="btn btn-sm btn-primary PrintPaymentPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            var actBtnPo = accessType >= 4 ? `${makePaymentPurchase} ${PrintPaymentPurchase}` : accessType >= 3 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` ? accessType >= 2 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` : accessType >= 1 ? `${PrintPaymentPurchase}` : "-";

            outputPoList += `<tr> 
                                <td>${cnt}</td>
                                         <td>${value.inw_no}</td> 
                                         <td>${value.clientName}</td> 
                                         <td>${value.inw_total}</td> 
                                         <td>${value.totalRecAmount}</td> 
                                         <td>${value.userName}</td> 
                                         <td>${actBtnPo}</td> 
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputPoList += `<tr><td colspan="9">No Data</td> </tr>`;
        }
        $('#poListView').append(outputPoList);
    }


    // Function to handle printing
    function printInvoice(invoiceId) {
        $.ajax({
            url: '/pePrint',
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: {
                poId: invoiceId,
            },
            success: function(data) {
                $('#print' + invoiceId).html('<i class="bx bx-printer"></i>').prop('disabled', false);;

                PrintElem(data);
            }
        });
    }

    // function to print invoice // function to print invoice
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

    //// bulk payment


    function loadSupplier() {
        let clients = '';
        // Use a Set to store unique clientId values
        let uniqueClients = new Set();

        // Filter and map unique clients to options
        clients = purchaseInvoiceList.filter(value => {
            if (!uniqueClients.has(value.clientId)) {
                uniqueClients.add(value.clientId);
                return true;
            }
            return false;
        }).map(value => `<option value="${value.clientId}">${value.clientName}</option>`).join('');

        $('#tnx_suppler').empty().html(clients).prepend('<option value="" selected >Select Supplier</option>');
    }

    function loadAccountsLedgerSelect(numCount) {
        legerFrom = accountsLedgerList.map(value => `<option value="${value.leg_id}">${value.leg_name}</option>`).join('');
        if (numCount) {
            $(`#acc_tnx_from${numCount}`).empty().html(legerFrom).prepend('<option value="" selected >Select Ledger</option>');
        }
        $(`#acc_tnx_from`).empty().html(legerFrom).prepend('<option value="" selected >Select Ledger</option>');
    }

    $(document).on('click', '.bulkPay', function() {
        loadSupplier()
        loadAccountsLedgerSelect()
        $("#bulkPaymentModal").modal('show');
        $("#bulkPayHead").hide();
        $("#bulkPayView").hide();
        $("form#bulkForm")[0].reset();

    })
    $(document).on('change', '#tnx_suppler', function() {
        var tnx_suppler = $('#tnx_suppler').val();
        if (tnx_suppler != '') {
            getBulkPaySupplierList(tnx_suppler);
            $("#bulkPayHead").show();
            $("#bulkPayView").show();
            let saveBtn1 = `<button type="submit" class="btn btn-sm btn-primary bulkSubmitBtn" data-submit="save">Save</button>`;
            $("#btnPostion1").empty().append(saveBtn1);

        }
    })
    let bulkPaySupplierList

    function getBulkPaySupplierList(supplier) {
        var csrfToken = $('#csrf_token').val();
        $('#bulkPayView').html(spinner);
        $.ajax({
            url: 'getBulkPaySupplierListAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                tnx_suppler: supplier,
                labId: loggedShopId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                bulkPaySupplierList = response.getBulkPaySupplierList;
                loadBulkPaySupplierList(bulkPaySupplierList);
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }
    // $(document).on('keyup', '#searchText', function() {
    //     loadPurchasePaymentSettledList();
    // })

    let totalAmount = 0;
    let totalPayableAmount = 0;

    function loadBulkPaySupplierList(bulkPaySupplierList) {
        $('#bulkPayView').html('');
        var searchText = $('#searchText').val(); // Filter data based on search criteria
        result = searchText == '' ? bulkPaySupplierList : bulkPaySupplierList.filter(el => el.cl.toLowerCase().includes(searchText.toLowerCase()));
        let outputPurchaseList = '';
        let cnt = 1;
        let totalRec = 0;
        $.each(result, function(index, value) {
            let makePaymentPurchase = `<button type="button" data-pgId="${value.amap_tnx_tbl_id}" data-id="${value.inw_id}" id="delete${value.inw_id}" class="btn btn-sm btn-success makePaymentPurchase" data-id="1"><i class="bx bx-money" ></i></button>`;
            let PrintPaymentPurchase = `<button type="button" data-id="${value.inw_id}" id="print${value.inw_id}" class="btn btn-sm btn-primary PrintPaymentPurchase" data-id="1"><i class="bx bx-printer"></i></button>`;
            var actBtnPo = accessType >= 4 ? `${makePaymentPurchase} ${PrintPaymentPurchase}` : accessType >= 3 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` ? accessType >= 2 ? `${makePaymentPurchase}` : `${PrintPaymentPurchase}` : accessType >= 1 ? `${PrintPaymentPurchase}` : "-";


            let amount = value.inw_total - (value.totalRecAmount || 0)
            // if (amount > 0) {
            totalAmount += value.inw_total - 0;
            totalPayableAmount += amount;
            totalRec += (value.totalRecAmount || 0)
            outputPurchaseList += `<tr> 
                                <td><input type="checkbox" id="itemCheckbox${value.inw_id}" class="itemCheckbox select-order" data-id="${value.inw_id}" data-amount="${amount}"></td>
                                <td>
                                <input type="hidden" name='amap_tnx_tbl_id[]' value="${value.inw_id}">
                                <input type="hidden" name='acc_tnx_id[]' value="${value.acc_tnx_id}">
                                ${cnt}</td>
                                <td>${value.inw_no}</td> 
                                <td>${value.inw_date}</td> 
                                <td>${value.inw_ref_doc|| '-'}</td> 
                                <td>${value.inw_ref_date||'-'}</td> 
                                <td>${value.clientName}</td> 
                                <td><input type="number"id="invoiceAmt${value.inw_id}" class="form-control" value="${value.inw_total}" readonly ></td>
                                <td><input type="number"id="oldPaidAmt${value.inw_id}" class="form-control"  value="${value.totalRecAmount || 0}" readonly ></td>
                                <td><input type="number" id="paidAmt${value.inw_id}"  class="form-control amountToPay" name='acc_tnx_amount[]' value="0" data-id="${value.inw_id}" readonly ></td>
                                <td><input type="number" id="balAmt${value.inw_id}" name='invoice_balance[]' class="form-control" value="${amount}" readonly ></td>
                            </tr>`;
            cnt++;
            // }
        });

        if (cnt == 1) {
            outputPurchaseList += `<tr><td colspan="9">No Data</td> </tr>`;
        } else {
            outputPurchaseList += `<tr>
                           <td colspan="7"></td>
                           <td id="totalAmount">Total :<br>${parseFloat(totalAmount).toFixed(3)}</td>
                           <td> Total Pre Paid :<br>${parseFloat(totalRec).toFixed(3)}</td>
                           <td id="totalPayableAmount">To Pay:<br>${parseFloat(totalPayableAmount).toFixed(3)}</td>
                           <td>Pay Payable Amount :<br>${parseFloat(totalPayableAmount).toFixed(3)} </td>
                       </tr>`;
        }

        $('#bulkPayView').append(outputPurchaseList);
    }
    // new code 

    // new code end

    $(document).on('keyup', '#amtToPay', function() {
        updateAmountToPay();
    });

    function updateAmountToPay() {
        let amtToPay = parseFloat($('#amtToPay').val()) || 0; // 15000.00
        let totalPayableAmount = 0;
        let totalAmountSettled = 0;
        $('.amountToPay').each(function() {
            let itemId = $(this).data('id');
            let invPayableAmt = $(`#invoiceAmt${itemId}`).val(); //10853.00
            let prePaidAmt = $(`#oldPaidAmt${itemId}`).val(); //5040.00
            let amtToPayInv = parseFloat(invPayableAmt) - parseFloat(prePaidAmt); //5813.00
            let checkbox = $(`#itemCheckbox${itemId}`);
            if (checkbox.is(':checked')) {
                $(this).prop('disabled', false);
                if (amtToPay > 0) {
                    let actAmtInvToPay = 0; // this is variable which we will pass to payment
                    if (amtToPay > amtToPayInv) {
                        actAmtInvToPay = amtToPayInv; //5813.00
                    } else {
                        actAmtInvToPay = amtToPay;
                    }
                    amtToPay -= actAmtInvToPay;
                    let balAmt = parseFloat(invPayableAmt) - parseFloat(prePaidAmt) - parseFloat(actAmtInvToPay);
                    $(`#paidAmt${itemId}`).val(actAmtInvToPay.toFixed(2));
                    $(`#balAmt${itemId}`).val(balAmt.toFixed(2));
                } else {
                    $(this).val(0);
                }
                totalPayableAmount += parseFloat($(this).val()) || 0;
                if (amtToPay <= 0) {
                    $('#totalPayableAmount').text(totalPayableAmount.toFixed(3));
                    return false;
                }
            } else {
                $(this).prop('disabled', true);
                let balAmt = parseFloat(invPayableAmt) - parseFloat(prePaidAmt);
                $(`#paidAmt${itemId}`).val(0);
                $(`#balAmt${itemId}`).val(balAmt.toFixed(2));
            }
        });

        $('#totalPayableAmount').text(totalPayableAmount.toFixed(3));
    }


    $(document).on('click', '#selectAllCheckbox', function() {
        let isChecked = $(this).hasClass('checked');
        $('.itemCheckbox').prop('checked', !isChecked);
        $(this).toggleClass('checked');

        if (isChecked) {
            $(this).html('<i class="bx bx-check"></i> Check All');
        } else {
            $(this).html('<i class="bx bx-x"></i> Uncheck All');
        }

        updateAmountToPay();
    });

    $(document).on('change', '.itemCheckbox', function() {
        let itemId = $(this).data('id');
        let isChecked = $(this).is(':checked');
        let amountToPayInput = $(`#amountToPay${itemId}`);

        if (isChecked) {
            amountToPayInput.prop('disabled', false);
        } else {
            amountToPayInput.prop('disabled', true).val(0);
            updateAmountToPay();
        }
    });

    $(document).on('blur', '.amountToPay', function() {
        let itemId = $(this).data('id');
        let amountToPay = parseFloat($(this).val()) || 0;
        let itemAmount = parseFloat($(this).data('amount')) || 0;

        if (amountToPay > itemAmount) {
            alert('Amount to pay cannot be greater than the balance amount.');
            $(this).val(itemAmount);
            amountToPay = itemAmount;
        }

        let invoiceAmt = parseFloat($(`#invoiceAmt${itemId}`).val()) || 0;
        let paidAmt = parseFloat($(`#paidAmt${itemId}`).val()) || 0;
        let balAmt = parseFloat($(`#balAmt${itemId}`).val()) || 0;

        $(`#paidAmt${itemId}`).val(paidAmt + amountToPay);
        $(`#balAmt${itemId}`).val(invoiceAmt - (paidAmt + amountToPay));

        $('#totalPayableAmount').text(totalPayableAmount.toFixed(3));

        // updateAmountToPay();
    });

    function calculateTotalPayableAmount() {
        let totalPayableAmount = 0;
        $('.amountToPay').each(function() {
            totalPayableAmount += parseFloat($(this).val()) || 0;
        });
        $('#totalPayableAmount').text(totalPayableAmount.toFixed(3));
    }

    $(document).on('blur', '.amountToPay', function() {
        calculateTotalPayableAmount();
    });
    $('#bulkForm').submit(function(e) {
        e.preventDefault();
        formData = $('#bulkForm').serialize() + '&loggedUserId=' + loggedUserId + '&labId=' + loggedShopId;
        $.ajax({
            url: 'savePurchaseBulkPaymentAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: formData,
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                purchaseInvoiceList = response.purchaseInvoiceList
                loadList(purchaseInvoiceList);
                $("#bulkPaymentModal").modal('hide');
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    })
</script>