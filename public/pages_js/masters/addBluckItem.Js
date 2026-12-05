function loadCsvDetails() {
    $("#registionfiled").empty();
    // Get the selected file
    var fileInput = $("#csvFile")[0];
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
      alert("Please select a file.");
      return;
    }
    var file = fileInput.files[0];
    var regex = /^([a-zA-Z0-9\s_\\.\-:])+\.csv$/;
    // Log the file name
    console.log(file.name.toLowerCase());
    // Check if the file is a valid CSV file
    if (!regex.test(file.name.toLowerCase())) {
      alert("Please upload a valid CSV file!");
      return;
    }
  
    // Check if the browser supports HTML5 File API
    if (typeof FileReader === "undefined") {
      alert("Sorry! Your browser does not support HTML5!");
      return;
    }
  
    let itemCnt = 1;
    // Read the CSV file
    let reader = new FileReader();
    reader.onload = function (e) {
      try {
        // Split the file content into rows
        let csvrows = e.target.result.split("\n");
  
        for (let i = 0; i < csvrows.length; i++) {
          let row = csvrows[i].trim(); // Trim to remove extra spaces
          if (row) {
            if (i === 0) {
              console.log("Header row:", row); // Optional: Log header row
            } else {
              let csvcols = row.split(",");
              loadCsvData(itemCnt,csvcols); // Call function to handle row data
              itemCnt++;
            }
          }
        }
  
        // Uncomment the line below if you want to trigger additional functionality
        // checkBulkFormBtn();
      } catch (error) {
        console.error("Error reading the CSV file:", error);
        alert("There was an error processing the file.");
      }
    };
  
    reader.onerror = function () {
      alert("Error reading the file. Please try again.");
    };
  
    reader.readAsText(file);
  }


  let spinner = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
// save data
  $(document).on("click", "#saveBulkData", function () {
    // var formData = $('form#saveBulkRegistration').serialize();
    $('#saveBulkData').html(spinner).prop('disabled', true);
    var formElement = $("form#saveBulkRegistration")[0];
    var formData = new FormData(formElement);
    $.ajax({
      url: "/saveBulkItemDataAjax",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (data) {
        showNotification('Added', 'success')
        itemJsonData = data.itemList;
        if (typeof refreshItemListView === "function") {
          refreshItemListView(itemJsonData);
        } else {
          loaditemTable(itemJsonData);
        }
        $("#bulkUploadModal").modal("hide");
        $('#saveBulkData').html('Save').prop('disabled', false);

      },
      error: function (xhr) {
        var errorMessage = "Something is wrong, Error Code: " + xhr.status;
                showNotification(errorMessage, 'danger')
      },
    });
  });

  function inputGenerator(inpValues = []) {
    console.log(inpValues);
    
    const itemName = [
      "item_name",
      "item_yarn",
      "item_count",
      "item_construction",
      "item_color",
      "item_width",
      "item_gsm",
      "item_waving",
      "item_buying_price",
      "item_selling_price",
      "item_remark",
      "item_pattern",
      "item_short_code",
    ];
    inpLabel = [
      "Name",
      "Blend",
      "Count",
      "Construction",
      "Color",
      "Width",
      "GSM",
      "Waving Pattern",
      "Buying Price",
      "Selling Price ",
      "Remark",
      "Print Patten",
      "Hidden Code",
    ];
    let output = "";
    let uniqueId = 0;
  
   output += `<div class="d-flex align-center flex-wrap" id="stockFormGroup${cnt}">`

    itemName.forEach((value, index) => {
      const label = inpLabel[index] ?? "";
      let fieldValue = inpValues[index] ?? "";
      // 
      if (value == "item_short_code") {
        var input1 = inpValues[1] ?? "";
        var input2 = inpValues[2] ?? "";
        var input3 = inpValues[3] ?? "";
        var input4 = inpValues[4] ?? "";
         fieldValue = `${input1
          .substring(0, 8)
          .replace("% ", "")}_${input2}_${input3}_${input4.substring(0, 3)}`;
      }
  
      output += `
        <div class="col-lg-2">
          <input class="form-control" type="text" name="${value}[]" id="${value}${uniqueId}" placeholder="${label}" value="${fieldValue}" required>
        </div>`;
      
      uniqueId++;
    });
  
    return output;
  }
  function selectGenerator(selNewId) {
    const selectName = [
      "item_category",
      "item_unit",
      "item_hsn",
      "item_gst",
      "item_form",
      "item_type",
      "item_finished_form"
    ];

    let output = selectName.map((value) => `
      <div class="col-lg-2">
        <select class="select2 form-select" name="${value}[]" id="${value + selNewId}">
        </select>
      </div>
    `).join('');
  
    output += '<div class="col-12"><hr></div>';
    output += '</div>';
    return output;
  }
  

  let cnt = 1;
  $("#registionfiled").empty();

  $('#addBtn').on('click', function() {
    let fieldsHtml ="";
    fieldsHtml += inputGenerator()
    fieldsHtml += selectGenerator(cnt)
    $('#registionfiled').append(fieldsHtml);
    loadSelects(cnt)
    // assignsVal(cnt, objectData)

    cnt++
});

$(document).on('click', '#subBtn', function(e) {
  e.preventDefault();
  if (cnt >=2) {
    cnt--
    $(`#stockFormGroup${cnt}`).remove();
  }
});

function loadCsvData(itemCnt,data) {
  let fieldsHtml ="";
  fieldsHtml += inputGenerator(data)
  fieldsHtml +=  selectGenerator(itemCnt)
  $('#registionfiled').append(fieldsHtml);
  loadSelects(itemCnt)
  selectValue(itemCnt,data.slice(-7));
  cnt++

  // assignsVal(cnt, objectData)

//   loadSelectAll();
  // if (loadSelectAll()) {
  // }
}

  function loadSelects(selNewId) {
    loadSelectConst("item_type[]", itemTypeSelect, "Select Type",`item_type${selNewId}`);
    loadSelectConst("item_form[]", itemFormSelect, "Select Form",`item_form${selNewId}`);
    loadSelectConst(
      "item_finished_form[]",
      itemFinishedFormSelect,
      "Select Finished Form",
      `item_finished_form${selNewId}`
    );
    loadSelect("item_hsn[]", hsnSelect, "thl_hsn_id", "thl_hsn", "Select HSN",`item_hsn${selNewId}`);
    loadSelect("item_unit[]", unitSelect, "munId", "uni_name", "select UNIT",`item_unit${selNewId}`);
    loadSelect("item_gst[]", gstSelect, "tgl_id", "tgl_gst_per", "Select Gst",`item_gst${selNewId}`);
    loadSelect(
      "item_category[]",
      categorySelect,
      "category_id",
      "category_name",
      "Select Category",
      `item_category${selNewId}`
    );
  return true;
  //   $(".select2").select2({
  //     dropdownParent: $("#registionfiled"),
  //   });
  }

  function selectValue(itemCnt,inputVal) {
    const [category, unit, gst, value, itemForm, itemType, finishedForm] = inputVal;
  
    // Dynamically select the option for the category
    selectOptionByText("item_category" + itemCnt, category);
    selectOptionByText("item_unit" + itemCnt, unit);
    selectOptionByText("item_hsn" + itemCnt, value);
    selectOptionByText("item_gst" + itemCnt, parseFloat(gst).toFixed(2));
    selectOptionByText("item_type" + itemCnt, itemType);
    selectOptionByText("item_form" + itemCnt, itemForm);
    selectOptionByText("item_finished_form" + itemCnt, finishedForm);
  }
  
  // Function to match and select the option dynamically by its text
  function selectOptionByText(selectId, matchText) {
    console.log("Function call for select ID:", selectId, "Match Text:", matchText);
  
    let selectedValue = null;
  
    $(`select#${selectId} option`).each(function () {
      if ($(this).text().trim().toLowerCase() === matchText.trim().toLowerCase()) {
        selectedValue = $(this).val(); // Get the value of the matched option
        $(this).prop("selected", true); // Mark this option as selected
      } else {
        $(this).prop("selected", false); // Deselect all other options
      }
    });
  
    // Trigger change event to notify any listeners
    $(`select#${selectId}`).trigger("change");
  
    console.log("Selected value:", selectedValue);
  }
