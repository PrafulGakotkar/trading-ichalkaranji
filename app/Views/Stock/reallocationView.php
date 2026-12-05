<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 35px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 35px !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        font-size: 1rem;
        font-weight: 400;
    }

    .select-wrapper {
        width: 99%;
    }

    .location-input {
        display: flex;
        align-items: center;
        justify-content: space-evenly;
        border-bottom: 1px solid gray;
        padding-bottom: 2px;
    }

    .btn {

        vertical-align: unset;
    }
    #searchByRackInp{
        width: 50% !important;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">

        <div class="card">
            <div class="card-header px-4 py-3">
                <div class=" d-flex align-baseline justify-content-between">
                    <h5 class="mb-0">Roll Reallocation</h5>
                    <button type="button" class="btn btn-primary btn-sm listPos modal-trigger float-end" data-bs-toggle="modal" id="reallocateRollList1" href="#reallocateRollList"> <i class="fadeIn animated bx bx-list-ul"></i> Reallocate List</button>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs nav-primary" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" href="#primaryhome" role="tab" aria-selected="true">
                            <div class="d-flex align-items-center">
                                <div class="tab-title">Search By Roll</div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#primaryprofile" role="tab" aria-selected="false" tabindex="-1">
                            <div class="d-flex align-items-center">

                                <div class="tab-title">Search By Rack</div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#primarycontact" role="tab" aria-selected="false" tabindex="-1">
                            <div class="d-flex align-items-center">
                                <div class="tab-title">Search By Date</div>
                            </div>
                        </a>
                    </li>
                </ul>
                <div class="tab-content py-3">
                    <div class="tab-pane fade active show" id="primaryhome" role="tabpanel">
                     
                            <div class="d-flex gutter-1">
                            <select class="form-select select2 d-inline-block w-50" id="rollToCut" required>
                                <?php
                                    if (!empty($rollData)) {
                                        echo ' <option selected value="All">Search By Roll</option>';
                                        foreach ($rollData as $roll) {
                                            echo '<option value="' . $roll->roll_no. '">' . $roll->roll_no . '</option>';
                                        }
                                    }
                               ?>
                            </select>
                        <button
                            data-url="roll"
                            id="searchByRollBtn"
                            class="btn btn-primary d-inline-block searchBtn mx-2"
                            type="button">Search</button>

                            </div>
                           
                    </div>
                    <div class="tab-pane fade" id="primaryprofile" role="tabpanel">

                    <div class="d-flex gutter-1">
                            <select class="form-select select2 d-inline-block w-50" id="searchByRackInp" required>
                                <?php
                                    if (!empty($rackData)) {
                                        echo ' <option selected value="All"> Search By Rack</option>';
                                        foreach ($rackData as $rack) {
                                            echo '<option value="' . $rack->loc_name . '">' . $rack->loc_name . '</option>';
                                        }
                                    }
                               ?>
                            </select>
                        <!-- <input type="text" class="form-control d-inline-block w-50 roll_location" id='searchByRackInp' placeholder="Search By Rack" required> -->
                        <button
                            data-url="rack"
                            id="searchByRackBtn"
                            class="btn btn-primary d-inline-block searchBtn  mx-2"
                            type="button">Search</button>
                    </div>
                    </div>

                    <div class="tab-pane fade" id="primarycontact" role="tabpanel">
                        <input type="date" class="form-control d-inline-block w-50" placeholder="Search By Date" id='rollToCut' required>
                        <button
                            data-url="date"
                            id="searchByDateBtn"
                            class="btn btn-primary d-inline-block searchBtn"
                            type="button">Search</button>
                    </div>
                </div>

                <div>
                    <form id="itemDetails">

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
<div class="modal fade show" id="reallocateRollList">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Roll List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
            </div>
            <form id="reallocateRollListForm">
                <div class="modal-body  py-1 px-3">
                    <div class="row g-3">
                        <div class="mb-3 col-md-6 col-lg-6">
                            <label class="form-label">Date Range</label>
                            <input type="hidden" class="form-control date-range flatpickr-input" required>
                            <!-- <input class="form-control date-range input active" placeholder="" tabindex="0" type="text" readonly="readonly"> -->
                        </div>
                        <div class="col-md-3 col-lg-3">
                            <label class="form-label" for="rollLimitForList">No of rolls</label>
                            <select class="form-select select2" id="rollLimitForList" required>
                                <option selected value="20">20</option>
                                <option value="40">40</option>
                                <option value="80">80</option>
                                <option value="100">100</option>
                                <option value="150">150</option>
                                <option value="200">200</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-lg-3">
                            <button type="submit" id="reallocateRollListBtn" class="btn btn-primary mt-4">Get List</button>
                        </div>
                    </div>
                </div>
                <!-- <div class="modal-footer">
                    <div id="cuttingRollListSubmitBtn">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <button type="reset" class="btn btn-light">Reset</button>
                </div> -->
            </form>
            <div class="card-body text-center mt-1">
                <div class=" table-responsive">
                    <table class="table table-bordered mb-0" id="tnxTable">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Roll Name</th>
                                <th>Rolls location</th>
                                <th>Date</th>
                                <th>Added By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="reallocateRollListTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="poPreviewModal" tabindex="-1" aria-labelledby="poPreviewModalLabel" aria-modal="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Purchase Entry Preview
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12" id="poPreviewDiv">
                    </div>
                    <div class="col-lg-12 col-md-12 col-12">

                        <input type="hidden" name="inw_id" id="inw_id">
                        <button type="button" class="btn btn-sm btn-success approvePurchase">Approve</button>
                        <button type="button" class="btn btn-sm btn-danger rejectPurchase">Reject</button>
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
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    let locationListArray;
    let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;

    // search by rack
    $(document).on('click', '.searchBtn', function() {
        $(this).html(spinner).prop('disabled', true);
        let btnId = $(this).attr('id');
        let dataUrl = $(this).attr('data-url');
        let inputValue = $(this).siblings('input').val() || $(this).siblings('select').val();
        let url = dataUrl == 'rack' ? 'getRacksRollDetails' : dataUrl == 'date' ? 'getDateRollDetails' : 'getRollDetails';
        getRollData(inputValue, url, btnId)

    })
    $('.select2').select2();
    

    function getRollData(searchBy, url, btnId) {

        $.ajax({
            url: url, // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                searchBy: searchBy,
                loggedShopId: loggedShopId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            success: function(response) {
                locationListArray = response.locationList
                showRollsDetails(response.rollsData)
                $(`#${btnId}`).html('Search').prop('disabled', false);
            },
            error: function(xhr, status, error) {
                $(`#${btnId}`).html('Search').prop('disabled', false);
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    }



    function showRollsDetails(data) {
        let poHtml = '';
        $('#itemDetails').html(poHtml);

        poHtml += `
         <div class=" table-responsive">

                    <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Item Code</th>
                    <th>Roll No</th>
                    <th>Roll Details</th>
                    <th>Roll location</th>
                    <th>Roll New location</th>
                </tr>
            </thead>
            <tbody>
        `;




        $.each(data, function(ind, val) {
            // roll_location
            poHtml += ` <tr>
                <td>${ind+1}</td>
                <td> ${addLeadingZero(val.item_id)} - ${val.item_name}</td>
                <td>${val.roll_no}</td>
                <td> ${val.item_yarn} - ${val.item_count} - ${val.item_construction} - ${val.item_color} - ${val.item_width} - ${val.item_waving} - ${val.item_pattern} - ${val.item_type}</td>
                <td>
                    <input type="hidden" class="roll_id" value="${val.roll_id}" name="roll_id[]" >
                    <input type="hidden" class="roll_id" value="${val.roll_no}" name="roll_no[]" >
                    <input type="text" class="roll_id form-control" value="${val.roll_location}" name="roll_locationOld[]" readonly>
                </td>
                <td style="position: relative;"> 
                    <input type="text" class="form-control roll_location" name="roll_location[]" data-itemid="${val.roll_id}" id="roll_location${val.roll_id}" value="${val.roll_location}"  placeholder="Rack Location" required> 
                </td>
            </tr>`

        })

        poHtml += `
                    </tbody>
                </table>
                 <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary float-end">Submit</button> 
               </div>
               </div>`;
        if (!data || data.length === 0) {
            poHtml = ` <div class="col-12 mt-2">
                    <p> Data Not Found </p>
               </div>`;
        }

        $('#itemDetails').html(poHtml);

    }


    $("form#itemDetails").submit(function(e) {
        e.preventDefault()
        var formData = $(this).serialize();
        formData += `&loggedUserId=${loggedUserId},&loggedShopId=${loggedShopId},&today=${today}`

        $.ajax({
            type: "post",
            url: "UpdateRollLocationAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            data: formData,
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    showNotification(response.msg, "success");
                    $('#itemDetails').empty();

                } else {
                    showNotification(response.msg, "error");
                }
            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
        });
    })

    // showRollsListDetails 
    let startDate, endDate, rollLimit;

    const now = new Date();
    const date = now.toISOString().split("T")[0];
    const time = now.toTimeString().split(" ")[0];
    var today = `${date} ${time}` // Outputs: 2024-11-09 12:44:26 (or the current date and time)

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

    let rollDataList;
    $("#reallocateRollListForm").submit(function(e) {
        $('#reallocateRollListBtn').html(spinner).prop('disabled', true);

        e.preventDefault()
        let limit = $('#rollLimitForList').val();
        $.ajax({
            type: "post",
            url: "getReallocateRollsDetails",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
                startDate: startDate,
                endDate: endDate,
                limit: limit
            },
            dataType: "json",
            success: function(data) {
                $('#reallocateRollListBtn').html('Get List').prop('disabled', false);
                rollDataList = data.rollsListData;
                loadRollListTable(data.rollsListData)
            },
            error: function(xhr) {
                var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
                $('#reallocateRollListBtn').html('Get List').prop('disabled', false);

            }
        });

    })

    function loadRollListTable(filterData) {
        // const tnxData = currentYearTranx()
        const data = filterData === undefined ? rollDataList : filterData;
        $('#reallocateRollListTableBody').empty();
        var output = '';
        $.each(data, function(index, val) {
            let {
                rrm_roll_no,
                rrm_new_loc,
                rlt_date,
                userName,

            } = val;

            let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateCuttingRoll" data-id="${rrm_roll_no}"><i class='bx bx-pencil' ></i></button >`;
            // let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${tcbt_id}"><i class='bx bx-check-circle' ></i></button >`;
            // let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${tcbt_id}"><i class='bx bx-x'></i></button >`;
            // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${tnx_id}"><i class='bx bx-printer'></i></button >`;
            let actBtn = accessType >= '1' ? editBtn : '';
            // let access = index + 1
            // let actionBtn = getActionButtons(accessType, editBtn, actBtn);
            output += `<tr>
                            <td>${index+1}</td>
                                <td>${rrm_roll_no}</td>
                                <td>${rrm_new_loc}</td>
                                <td>${convertDateFormat(rlt_date)}</td>
                                <td>${userName}</td>
                                <td>${actBtn}</td>
                            </tr>`;
        })

        if (!data || data.length === 0) {
            output = `<tr><td colspan="6">No Data</td></tr>`;
        }
        $('#reallocateRollListTableBody').append(output);
    }
    $('#reallocateRollList1').on('click', function() {
        $('#reallocateRollListTableBody').empty();
    });

    $(document).on('click', '.updateCuttingRoll', function() {
        let roll = $(this).attr('data-id');
        $.ajax({
            url: 'getRollDetails', // Use determined URL
            type: 'POST', // Set method to POST
            data: {
                searchBy: roll,
                loggedShopId: loggedShopId
            },
            headers: {
                'X-CSRF-TOKEN': csrfToken // Add CSRF token to headers
            },
            dataType:'json',
            success: function(response) {
                locationListArray = response.locationList
                showRollsDetails(response.rollsData)

            },
            error: function(xhr, status, error) {
                showNotification(
                    "Something is wrong, Error Code: " + xhr.status + " ",
                    "error"
                );
            }
            
        });
        $('#reallocateRollList').modal('hide');
    })


    $(document).on("blur", ".roll_location_comm", function() {
        let loc = $(this).val();
        // Update only if `loc` is not empty
        if ($.trim(loc) !== "") {
            $(".roll_location").val(loc);
        }
    });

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
                suggestionsContainer.empty();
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
    $(document).on("blur", ".roll_location_comm,.roll_location", function() {
        const inputField = $(this);
        const inputValue = inputField.val();
        const suggestionsContainer = getSuggestionsContainer(inputField);

        setTimeout(() => suggestionsContainer.empty(), 200); // Delay to allow click events

        // Check if the entered value is valid
        const isValid = locationListArray.some((loc) => loc.loc_name === inputValue);
        if (!isValid && inputValue !== "") {
            showNotification("Invalid location entered! Please select a valid location from the suggestions.",
                "danger");
            inputField.val(""); // Clear the invalid input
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
</script>