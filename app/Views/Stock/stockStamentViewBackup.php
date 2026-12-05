2<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>

<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header ">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0">Stock Statement</h5>


                </div>
            </div>
            <div class="card-body text-center">
                <div class="row">
                    <div class="col col-lg-4">
                        <input type="hidden" class="form-control date-range flatpickr-input" placeholder="Date" required>
                    </div>
                    <div class="col col-lg-4">
                        <select class="form-select select2" id="selectShop" required>
                            <?php 
                            if($userData->userRole <=2){
                               echo ' <option selected value="All">All</option>';
                                if(!empty($shopData)){
                                    foreach($shopData as $shop){
                                        echo '<option value="'.$shop->compId.'">'.$shop->compName.'</option>';
                                    }
                                }
                            }else{
                                echo '<option value="'.$userData->defaultShopId.'">'.$userData->compName.'</option>';
                            } ?>
                           
                          
                        </select>
                    </div>
                    <div class="col col-lg-4">
                        <button type="submit" id="getStatementBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get Statement</button>
                        <button type="button" class="btn btn-primary btn-sm" id="downloadReport">Download</button>
                    </div>
                </div>
                <div id="StockStatementTable">

                </div>
            </div>
        </div>

    </div>
</div>
</div>

<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    let startDate, endDate, rollLimit;


    $(".date-range").flatpickr({
        mode: "range",
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length === 2) {
                startDate = formatDateString(selectedDates[0]);
                endDate = formatDateString(selectedDates[1]);
            }
        }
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

    $(document).on('click', "#getStatementBtn", function(e) {
        $('#getStatementBtn').html(spinner).prop('disabled', true);

        e.preventDefault()
        let shopId = $('#selectShop').val();
        $.ajax({
            type: "post",
            url: "getStockStatement",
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
                $('#getStatementBtn').html('Get List').prop('disabled', false);
                stockDataJson = data;
                loadStockStatement(data)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#getStatementBtn').html('Get List').prop('disabled', false);

            }
        });

    })


    function loadStockStatement(data) {
        $('#StockStatementTable').empty();
        var output = '';

        output += `
         <div class=" table-responsive">
                    <table class="table table-bordered" id="stockTblDownload">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Item Code</th>
                    <th>Unit</th>
                    <th>Opening Stock</th>
                    <th>Inward Stock</th>
                    <th>Cutting Stock</th>
                    <th>Outward Stock</th>
                    <th>Issued Stock</th>
                    <th>Closing Stock</th>
                    <th>Hold Stock</th>
                    <th>Tentative Stock</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
        `;
        $.each(data, function(ind, val) {
            let closingStock = (parseFloat(val.openingStock ) + parseFloat(val.stockReceived) + parseFloat(val.stockCutting)) - (parseFloat(val.stockIssued) + parseFloat(val.stockOutward));
            let totalStock = closingStock - parseFloat(val.stockOnHold);
          let amount = closingStock * val.roll_rate
           
            output += ` <tr>
                <td>${ind+1}</td>
                <td> ${addLeadingZero(val.item_id)} - ${val.item_name}</td>
                <td>${val.uni_name}</td>
                <td>${val.openingStock}</td>
                <td>${val.stockReceived}</td>
                <td>${val.stockCutting}</td>
                <td>${val.stockOutward}</td>
                <td>${val.stockIssued}</td>
                <td>${closingStock}</td>
                <td>${val.stockOnHold}</td>
                <td>${totalStock}</td>
                <td>${val.roll_rate}</td>
                <td>${amount.toFixed(2)}</td>
            </tr>`
        })
        output += `
                    </tbody>
                </table>
               </div>`;
        if (!data || data.length === 0) {
            output = ` <div class="col-12 mt-2">
                    <p> Data Not Found </p>
               </div>`;
        }
        $('#StockStatementTable').append(output);


$(document).on('click','#downloadReport',function(){
    downloadReport('stockTblDownload','Stock Statement')
})
        function downloadReport(tableId,reportName) {
         var tab_text = "<table border='2px'><tr><th colspan='7'>"+reportName+"</th></tr>";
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
             sa = txtArea1.document.execCommand("SaveAs", true, reportName+".xls");

             document.open("txt/html", "replace");
             document.write(tab_text);
             document.close();
             sa = document.execCommand("SaveAs", true, reportName+".xls");
         } else { // For other browsers
             var a = document.createElement('a');
             var data_type = 'data:application/vnd.ms-excel';
             var table_html = tab_text.replace(/ /g, '%20'); // Replace spaces with URL encoding
             a.href = data_type + ', ' + table_html;
             a.download = reportName + ".xls"; // Set the file name
             a.click(); // Trigger the download
         }
     }

    }
</script>