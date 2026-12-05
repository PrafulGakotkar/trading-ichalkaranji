<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    #poPreviewDiv [class^="col-"] {
        border: 1px solid gray;
        border-radius: 3px;
        padding: 5px;
        /* Optional: add padding for a better appearance */
        margin-bottom: 1px;
        /* Optional: spacing between elements */
    }

    #poPreviewDiv .row {
        --bs-gutter-x: 0rem;
    }

    .location-input {
        display: flex;
        justify-content: space-between;

    }
</style>
<div class="modal fade" id="trnasferPreviewModal" tabindex="-1" aria-labelledby="poPreviewModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transfer Entry Preview
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12" id="poPreviewDiv">
                    </div>
                    <div class="col-lg-12 col-md-12 col-12">

                        <input type="hidden" name="til_id" id="til_id">
                        <button type="button" class="btn btn-sm btn-success approveTransfer">Confirm And Accept</button>
                        <span id="shortBtnDiv"></span>
                        <hr>
                        <span id="rejectionDiv"></span>
                    </div>
                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <span id="btnPostion"></span>

                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-wrapper">
    <div class="page-content">
        <form id="invoiceForm">
            <div class="card">
                <div class="card-header px-4 py-3">
                    <h4><?php echo  $userData->menuRemark; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3  table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <td colspan='6'>
                                                <input class="form-control" type="text" name="searchText" id="searchText" placeholder="Search PO No/ Client Name from Loaded List.....">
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
                                        </tr>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Transfer No</th>
                                            <th>Entry Date</th>
                                            <th>No of Pcs</th>
                                            <th>Status</th>
                                            <th>Added By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="transferListView">
                                        <tr>
                                            <td colspan='11'><i class='bx bx-loader-alt bx-spin'></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Item Level Data Starts -->
                </div>
            </div>
        </form>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // ----------------------------- PO List to view
    let transferListJson, inwardStatusArray, locationListArray;
    getListOfTransfer();
    $(document).on('change', '#listLimit', function() {
        getListOfTransfer();
    })

    function getListOfTransfer() {
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        var listLimit = $('#listLimit').val(); // Get Limit of entry to render
        var labId = $('#labId').val(); // Get Limit of entry to render
        $('#transferListView').html('<tr><td colspan="11">' + spinner + '</td></tr>');
        $.ajax({
            url: 'getListOfTransferForApprovalAjax', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                listLimit: listLimit,
                labId: labId,
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                transferListJson = response.transferList;
                locationListArray = response.locationList;

                loadListOfTransferIn();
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
        loadListOfTransferIn();
    })

    function loadListOfTransferIn() {
        $('#transferListView').html('');
        var searchText = $('#searchText').val();
        // Filter data based on search criteria
        result = searchText == '' ? transferListJson : transferListJson.filter(el => el.til_tnx_no.toLowerCase().includes(searchText.toLowerCase()) || el.clientName.toLowerCase().includes(searchText.toLowerCase()));
        let outputTransferList = '';
        let cnt = 1;
        $.each(result, function(index, value) {
            let viewTransferInBtn = `<button type="button" data-tilId="${value.til_id}" id="edit${value.til_id}" class="btn btn-sm btn-primary viewTransferInBtn" data-id="1"><i class="fadeIn animated bx bx-expand"></i></button>`;
            let printTransferInBtn = `<button type="button" data-tilId="${value.til_id}" id="print${value.til_id}" class="btn btn-sm btn-primary printTransferInBtn" data-id="1"><i class="bx bx-printer"></i></button>`;
            let transferStatus = value.til_status == 0? 'Pending' : value.til_status == 1  ? 'Accepted' : 'Rejected';
            var actBtnPo =
                (accessType >= 4 ? ` ${viewTransferInBtn}  ${printTransferInBtn}` : accessType >= 3 ? ` ${viewTransferInBtn} ${printTransferInBtn}` :
                    accessType >= 1 ? printTransferInBtn : "-");


            outputTransferList += `<tr> 
                                <td>${cnt}</td>
                                <td>${value.til_tnx_no}</td>
                                <td>${value.til_date}</td>
                                <td>${value.noOfRolls}  </td>
                                <td>${transferStatus}  </td>
                                <td>${value.userFirstName}</td>
                                <td>${actBtnPo}</td>
                            </tr>`;
            cnt++;
        })
        if (cnt == 1) {
            outputTransferList += `<tr><td colspan="11">No Data</td> </tr>`;
        }
        $('#transferListView').append(outputTransferList);
    }
    // --------------------------------------Action Btn
    $(document).on('click', '.viewTransferInBtn', function() {
        let tilId = $(this).attr('data-tilId');
        getTransferInDataToPreview(tilId);
    })

    $(document).on('click', '.printTransferInBtn', function() {
        let tilId = $(this).attr('data-tilId');
        $('#print' + tilId).html(spinner);
    })
    let selectedTransferInvoiceDataJson, selectedPurchaseItemData, selectedTransferRollDataDataJson;

    function getTransferInDataToPreview(tilId) {
        $('#edit' + tilId).html(spinner).prop('disabled', true);
        updateStatus = 1;
        var csrfToken = $('#csrf_token').val(); // Get CSRF token value
        $.ajax({
            url: 'getDetailsOfTransferEntryForVerification', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                tilId: tilId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                $('#edit' + tilId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                selectedTransferInvoiceDataJson = response.invoiceData;
                selectedTransferRollDataDataJson = response.itemData;
                loadPurchaseDataToPreview();
                $("#trnasferPreviewModal").modal("show");
            },
            error: function(xhr, status, error) {
                $('#edit' + tilId).html('<i class="fadeIn animated bx bx-expand"></i>').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }

    function loadPurchaseDataToPreview() {
        // Store current input values before rendering
        storeInputValues();
        let poHtml = '';
        // load Item Data
        idForItem = 1;
        poHtml += `<div class="row">
                        <div class="col-3">Transfer No : ${selectedTransferInvoiceDataJson.til_tnx_no}</div>
                        <div class="col-3">Transfer Date : ${selectedTransferInvoiceDataJson.til_date}</div>
                        <div class="col-3">Transfer Shop : ${selectedTransferInvoiceDataJson.compName}</div>
                        <div class="col-3">Transporter : ${selectedTransferInvoiceDataJson.trans_comp_name}</div>
                        <div class="col-3">Transporter Vehicle No : ${selectedTransferInvoiceDataJson.til_vehicle_no}</div>
                        <div class="col-3">Transfer By  : ${selectedTransferInvoiceDataJson.userFirstName}</div>
                        <div class="col-6">Remark : ${selectedTransferInvoiceDataJson.til_remark}</div>
                   </div>
                   <hr style="margin: 4px 0px;">
                   <div class="row">`;
        let rollCnt = 1;
        let totalPcCnt = 0;
        let locRoomCost = 1;
        let totalLength = 0;
        poHtml += `<div class="col-12">  <input type="text" class="form-control roll_location_comm"     width: min-content;" placeholder="Common Rack Location" data-itemid="${locRoomCost}"> 
<div class="row">`;

        $.each(selectedTransferRollDataDataJson, function(index, value) {
            poHtml += `<div class="col-12 location-input"><div>${rollCnt}) ${value.roll_no}  ${addLeadingZero(value.roll_mat_id)}  -  ${value.roll_qty} ${value.uni_name}</div> <input type="hidden" class="roll_id" name="roll_id[]" id="roll_id${value.roll_id}" value="${value.roll_id}">  <input type="text" class="form-control roll_location roll_loc_com${locRoomCost}" name="roll_location[]" id="roll_location${value.roll_id}" value="${value.roll_location}" style="width: 20%;" placeholder="Rack Location"> </div>`;
            rollCnt++;
            totalPcCnt = parseFloat(totalPcCnt) + 1;
            totalLength = parseFloat(totalLength) + parseFloat(value.roll_qty);
        })
        poHtml += `</div></div>`;
        poHtml += `<div class="col-12"><b>Total Pcs:</b>${totalPcCnt} |  <b>Total Qty:</b>${totalLength} </div> `;
        poHtml += `<div class="col-3"><input type="date" class="form-control" value="${selectedTransferInvoiceDataJson.til_rec_date ||''}" id="tilRecDate"> </div> `;
        poHtml += `<div class="col-9"><input type="text"  class="form-control" id="tilRecRemark" value="${selectedTransferInvoiceDataJson.til_rec_remark || ''} "placeholder="Remark"> </div> `;
       

        poHtml += `</div> `;
        $('#poPreviewDiv').html(poHtml);
        $('#til_id').val(selectedTransferInvoiceDataJson.til_id);
        // Restore input values after rendering
        restoreInputValues();
    }

    //  Common Location Functionality
    // Attach input event to the location fields
    $(document).on("input", ".roll_location_comm, .roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val().toLowerCase();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        suggestionsContainer.empty(); // Clear previous suggestions

        if ($.trim(inputValue) === "") return;

        // Filter the locationListArray for matches
        const matches = locationListArray.filter((loc) =>
            loc.loc_name.toLowerCase().includes(inputValue)
        );

        // Append matching suggestions to the suggestions container
        matches.forEach((match) => {
            const suggestionItem = $(`<div class="suggestion-item">${match.loc_name}</div>`);
            suggestionItem.css({
                cursor: "pointer",
                padding: "5px",
                border: "1px solid #ccc",
                backgroundColor: "#fff",
            });

            // On click, set the input value, clear suggestions
            suggestionItem.on("mousedown", function() {
                inputField.val(match.loc_name);
                suggestionsContainer.empty(); // Clear suggestions on selection
            });

            suggestionsContainer.append(suggestionItem);
        });

        // Add keyboard navigation support
        let selectedIndex = -1;

        inputField.off("keydown").on("keydown", function(e) {
            const suggestionItems = suggestionsContainer.find(".suggestion-item");

            if (e.key === "ArrowDown") {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % suggestionItems.length;
                suggestionItems.removeClass("highlighted");
                $(suggestionItems[selectedIndex]).addClass("highlighted");
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + suggestionItems.length) % suggestionItems.length;
                suggestionItems.removeClass("highlighted");
                $(suggestionItems[selectedIndex]).addClass("highlighted");
            } else if (e.key === "Enter") {
                e.preventDefault();
                if (selectedIndex >= 0) {
                    const selectedItem = $(suggestionItems[selectedIndex]);
                    inputField.val(selectedItem.text());
                    suggestionsContainer.empty();
                }
            }
        });
    });

     // Add CSS for highlighted suggestion
     $("<style>")
        .prop("type", "text/css")
        .html(`
            .suggestion-item.highlighted {
                background-color: #007bff;
                color: red;
            }
        `)
        .appendTo("head");
    // Handle blur to validate the input
    $(document).on("blur", ".roll_location_comm, .roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        setTimeout(() => suggestionsContainer.empty(), 200); // Delay to allow click events

        // Check if the entered value is valid
        const isValid = locationListArray.some((loc) => loc.loc_name === inputValue);
        if (!isValid && inputValue !== "") {
            showNotification("Invalid location entered! Please select a valid location from the suggestions.", "danger");
            inputField.val(""); // Clear the invalid input
        }
    });

    // Synchronize the common rack location
    $(document).on("blur", ".roll_location_comm", function() {
        let itemId = $(this).attr("data-itemid");
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_loc_com" + itemId).val(loc);
        }
    });

    // Utility function to create or get the suggestions container
    function getSuggestionsContainer(inputField) {
        let suggestionsContainer = inputField.siblings(".suggestions-container");

        if (suggestionsContainer.length === 0) {
            // Create suggestions container if it doesn't exist
            suggestionsContainer = $("<div class='suggestions-container'></div>");
            suggestionsContainer.css({
                position: "absolute",
                zIndex: "1000",
                backgroundColor: "#fff",
                maxHeight: "150px",
                overflowY: "auto",
            });
            inputField.parent().append(suggestionsContainer);
        }

        // Adjust the position to appear below the input field
        const offset = inputField.position();
        suggestionsContainer.css({
            top: offset.top + inputField.outerHeight() + "px",
            left: offset.left + "px",
            width: inputField.outerWidth() + "px",
        });

        return suggestionsContainer;
    }



    // Function to get or create the suggestions container
    function getSuggestionsContainer(inputField) {
        let suggestionsContainer = inputField.siblings(".suggestions-container");

        if (suggestionsContainer.length === 0) {
            // Create suggestions container if it doesn't exist
            suggestionsContainer = $("<div class='suggestions-container'></div>");
            suggestionsContainer.css({
                position: "absolute",
                zIndex: "1000",
                backgroundColor: "#fff",
                maxHeight: "150px",
                overflowY: "auto",
            });
            inputField.parent().append(suggestionsContainer);
        }

        // Adjust the position to appear below the input field
        const offset = inputField.position(); // Use position relative to the parent
        suggestionsContainer.css({
            top: offset.top + inputField.outerHeight() + "px",
            left: offset.left + "px",
            width: inputField.outerWidth() + "px",
        });

        return suggestionsContainer;
    }

    //  Holder Location -----------------------------
    // Temporary object to store input values
    let rollLocationValues = {};

    // Function to store current input values
    function storeInputValues() {
        $(".roll_location, .roll_location_comm").each(function() {
            const inputField = $(this);
            const id = inputField.attr("id") || inputField.attr("data-itemid"); // Use unique identifier
            if (id) {
                rollLocationValues[id] = inputField.val();
            }
        });
    }

    // Function to restore stored values after DOM re-rendering
    function restoreInputValues() {
        Object.keys(rollLocationValues).forEach((id) => {
            const value = rollLocationValues[id];
            $(`#${id}, [data-itemid='${id}']`).val(value);
        });
    }





    $(document).on('click', '.approveTransfer', function() {
        var til_idToGet = $('#til_id').val();
        // Check if any `.roll_location` field is empty
        let isValid = true; // Flag to track validation
        let firstEmptyField = null; // To store the first empty field

        $('.roll_location').each(function() {
            if ($.trim($(this).val()) === "") {
                isValid = false;
                $(this).addClass('error'); // Add error class to highlight the empty field
                // Store the first empty field for focus and notification
                if (!firstEmptyField) {
                    firstEmptyField = $(this);
                }
            } else {
                $(this).removeClass('error'); // Remove error class if field is valid
            }
        });

        if (!isValid) {
            // Show notification for the first empty field
            showNotification("Please fill in all the rack location fields.", "danger");
            // Focus on the first empty field
            firstEmptyField.focus();
            return; // Prevent the function from continuing
        }

        // If all fields are valid, proceed with approval
        if (confirm('Are you sure you want to Accept the selected Transfer Entry?')) {
            $('.approveTransfer').html(spinner);
            approveTransferRolls(til_idToGet); 
        }
    });
 


    function approveTransferRolls(til_idToGet) {
        var listLimit = $('#listLimit').val();
        var user_id = $('#user_id').val();
        var tilRecDate = $('#tilRecDate').val();
        var tilRecRemark = $('#tilRecRemark').val();
        var labId = $('#labId').val();
        // Gather data from inputs within #poPreviewDiv
        const roll_id_data = []; // Array to store roll IDs
        const roll_location_data = []; // Array to store roll locations

        $('#poPreviewDiv .location-input').each(function() {
            const rollId = $(this).find('input[name="roll_id[]"]').val(); // Get roll_id
            const rollLocation = $(this).find('input[name="roll_location[]"]').val(); // Get roll_location
            // Push data into respective arrays
            roll_id_data.push(rollId);
            roll_location_data.push(rollLocation);
        });

        $('#invoiceList').html(spinner);
        $.ajax({
            url: '/approvalTransferAjax',
            data: {
                listLimit: listLimit,
                til_idToGet: til_idToGet,
                user_id: user_id,
                labId: labId,
                tilRecRemark: tilRecRemark,
                tilRecDate: tilRecDate,
                roll_id_data: roll_id_data, // Serialized roll ID data
                roll_location_data: roll_location_data, // Serialized roll location data
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            method: 'post',
            dataType: 'json',
            success: function(data) {
                transferListJson = data.transferList;
                loadListOfTransferIn();
                $('.approveTransfer').html('Confirm And Accept');
                $('#trnasferPreviewModal').modal('hide');
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                $('.approveTransfer').html('Confirm And Accept');
            }
        });
    }

    function dateFromDateTime(dateTimeString) {
        // Convert the datetime string to a Date object
        let dateObj = new Date(dateTimeString);
        // Extract the date part in YYYY-MM-DD format
        let year = dateObj.getFullYear();
        let month = ('0' + (dateObj.getMonth() + 1)).slice(-2); // Months are zero-based
        let day = ('0' + dateObj.getDate()).slice(-2);
        return dateOnly = `${day}/${month}/${year}`;
    }
</script>