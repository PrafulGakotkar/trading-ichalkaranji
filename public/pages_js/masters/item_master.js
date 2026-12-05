$("#myModal .select2").select2({
  dropdownParent: $("#myModal"),
});
let lastItemId = 0;

$("#itemsImages").change(function (event) {
  $("#previewContainer").empty(); // Clear previous previews
  const files = event.target.files;
  if (files) {
    for (let i = 0; i < files.length; i++) {
      const file = files[i];
      const reader = new FileReader();
      reader.onload = function (e) {
        const img = $("<img>")
          .attr("src", e.target.result)
          .css("max-width", "200px");
        $("#previewContainer").append(img);
      };
      reader.readAsDataURL(file);
    }
  }
});

function updatePreviewContainer(images = "") {
  $("#previewContainer").empty(); // Clear previous previews
  images.forEach(function (imageUrl) {
    const img = $("<img>")
      .attr("src", "/app-assets/uploads/itemImgs/" + imageUrl)
      .css("max-width", "200px");
    $("#previewContainer").append(img);
  });
}

$(document).on("click", ".addNewItem", function () {
  var addBtn =
    '<input type="submit" data-id="no" class="btn btn-small addCompBtnSub " value="Add" id="addMenuTitle" >';
  $("#btnPostion").html(addBtn);
  $(".comInput").val("");
  $("#itemsImages").val("");
  $("#previewContainer").empty();
  loadSelects();
  $(".labedActive").removeClass("active");
  $("#modalFrom .select2").val("").change();
  $("#modalFrom h5").html(`Add New Item ${addLeadingZero(lastItemId)}`);
});

$("#itemColor,#itemYarn,#itemCount,#itemConstruction").on("input", function () {
  var input1 = $("#itemYarn").val();
  var input2 = $("#itemCount").val();
  var input3 = $("#itemConstruction").val();
  var input4 = $("#itemColor").val();
  var result = `${input1
    .substring(0, 8)
    .replace("% ", "")}_${input2}_${input3}_${input4.substring(0, 3)}`;
  $("#itemShortCode").val(result);
  $("#itemShortCode + .labedActive").addClass("active");
});

$("form#modalFrom").submit(function (e) {
  e.preventDefault();
  var csrfToken = $("#csrf_token").val();
  var loggedUserId = $("#user_id").val();
  var opt = $(".addCompBtnSub").attr("data-id");
  var formData = new FormData(this);

  if (opt == "no") {
    $.ajax({
      url: "/saveItemDataAjax",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (data) {
        toastr.success("Added");
        $("#myModal").modal("close");
        itemJsonData = data.itemList;
        loadList();
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  } else {
    var fyId = $("#updateCompany").attr("data-fyid");
    formData.append("item_id", fyId);
    $.ajax({
      url: "/updateItemDataAjax",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      contentType: false,
      processData: false,
      success: function (data) {
        toastr.success("Updated");
        $("#myModal").modal("close");
        itemJsonData = data.itemList;
        loadList();
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  }
});

function loadSelect(selectEle, data, optVal, optText) {
  var $select = $("select[name='" + selectEle + "']");
  $select.empty();
  // $select.append($("<option></option>").attr("value",'').text(`Select ${selectName}`));
  $.each(data, function (index, item) {
    $select.append(
      $("<option></option>").attr("value", item[optVal]).text(item[optText])
    );
  });
}

$(document).on("change", "select[name='item_finished_form']", function () {
  if ($(this).val() == "DYED") {
    $("#itemPattern").removeAttr("required");
    $("#itemColor").attr("required", true);
  }
  if ($(this).val() == "PATTERN") {
    $("#itemColor").removeAttr("required");
    $("#itemPattern").attr("required", true);
  }
});
$(document).on("change", "select[name='item_form']", function () {
  console.log($(this).val());
  if ($(this).val() == "greige") {
    $("#itemFinishedForm").attr("disabled", true);
  }
  if ($(this).val() == "finished") {
    $("#itemFinishedForm").removeAttr("disabled");
  }
});
getRegisteredCompanyData();
var itemJsonData,
  gstSelect,
  keywordSelect,
  hsnSelect,
  unitSelect,
  categorySelect;

function getRegisteredCompanyData() {
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/getListOfItemJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      itemJsonData = data.itemList;
      gstSelect = data.gstList;
      keywordSelect = data.keywordsList;
      hsnSelect = data.hsnList;
      unitSelect = data.unitsList;
      categorySelect = data.categoryList;
      loadSelects();

      loadList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

function loadGstList(data) {
  gstSelect = data;
  loadSelect("item_gst", gstSelect, "tgl_id", "tgl_gst_per");
  $("#myModal .select2").select2({
    dropdownParent: $("#myModal"),
  });
}
function loadHsnList(data) {
  hsnSelect = data;
  loadSelect("item_hsn", hsnSelect, "thl_hsn_id", "thl_hsn");
  $("#itemHsn").select2({
    dropdownParent: $("#myModal"),
  });
  console.log("itemHsn");
}

function loadSelects() {
  loadSelect("item_gst", gstSelect, "tgl_id", "tgl_gst_per");
  loadSelect("item_keyword[]", keywordSelect, "keyword_id", "keyword_name");
  loadSelect("item_hsn", hsnSelect, "thl_hsn_id", "thl_hsn");
  loadSelect("item_unit", unitSelect, "munId", "uni_name");
  loadSelect("item_category", categorySelect, "category_id", "category_name");
  $("#myModal .select2").select2({
    dropdownParent: $("#myModal"),
  });
}
function loadList() {

  var output = "";

  output += `<table class="table table-bordered table-striped"  id="itemTableList">
  <thead>
      <tr>
         <th>Sr. No.</th>
          <th>Item Code</th>
          <th>Name</th>
          <th>Type</th>
          <th>Form</th>
          <th>Finished Form</th>
          <th>Count</th>
          <th>Const</th>
          <th>Width</th>
          <th>Action</th>
      </tr>
  </thead>
  <tbody id="itemTableBody">`;

  $.each(data, function (index, val) {
    let {
      item_id,
      item_name,
      item_short_code,
      item_yarn,
      item_count,
      item_construction,
      item_color,
      item_width,
      item_weight,
      item_waving,
      item_buying_price,
      item_selling_price,
      item_remark,
      item_pattern,
      item_form,
      item_type,
      item_category,
      item_unit,
      item_finished_form,

      item_status,
    } = val;
    lastItemId = item_id;
    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary updateItem" data-id="${item_id}"><i class='bx bx-pencil' ></i></button >`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${item_id}"><i class='bx bx-check-circle' ></i></button >`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${item_id}"><i class='bx bx-x'></i></button >`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${item_id}"><i class='bx bx-printer'></i></button >`;
    let actBtn = item_status == "1" ? dsBtn : enBtn;
    // let access = index + 1
    let actionBtn = getActionButtons(accessType, editBtn, actBtn);
    output += `<tr>
                            <td>${index + 1}</td>
                                <td>${addLeadingZero(item_id)}</td>
                        <td>${item_name}</td>
                        <td>${itemTypeSelect[item_type] ?? "-"}</td>
                        <td>${itemFormSelect[item_form] ?? "-"}</td>
                        <td>${itemFinishedFormSelect[item_finished_form] ?? "-"  }</td>
                        <td>${item_count}</td>
                        <td>${item_construction}</td>
                        <td>${item_width}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
  });

  if (!data || data.length === 0) {
    output += `<tr><td colspan="6">No Data</td></tr>`;
  }
  output += `</tbody>
</table>`;
  $(".itemTableDiv").empty().append(output);
  $("#itemTableList").DataTable({
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
  });
}

// On click load User Button
$(document).on("click", ".upadteItem", function () {
  refreshForm();
  $("#itemsImages").val(""); // Clear the file input
  var fyId = $(this).attr("data-id");
  const foundData = itemJsonData.find((fy) => fy.item_id == fyId);
  let {
    item_id,
    item_name,
    item_short_code,
    item_yarn,
    item_count,
    item_construction,
    item_color,
    item_width,
    item_weight,
    item_waving,
    item_buying_price,
    item_selling_price,
    item_remark,
    item_pattern,
    item_form,
    item_type,
    item_category,
    item_unit,
    item_finished_form,
    item_gst,
    item_hsn,
    item_keyword_id,
    item_images_id,
    item_status,
    keyword_name,
    uni_name,
    keywords,
    category_name,
    images,
  } = foundData;

  $("input[name='item_id']").val(item_id);
  $("input[name='item_short_code']").val(item_short_code);
  $("input[name='item_name']").val(item_name);
  $("input[name='item_yarn']").val(item_yarn);
  $("input[name='item_count']").val(item_count);
  $("input[name='item_construction']").val(item_construction);
  $("input[name='item_color']").val(item_color);
  $("input[name='item_width']").val(item_width);
  $("input[name='item_gsm']").val(item_weight);
  $("input[name='item_waving']").val(item_waving);
  $("input[name='item_buying_price']").val(item_buying_price);
  $("input[name='item_selling_price']").val(item_selling_price);
  $("input[name='item_remark']").val(item_remark);
  $("input[name='item_pattern']").val(item_pattern);
  $("select[name='item_form']").val(item_form);
  $("select[name='item_finished_form']").val(item_finished_form);
  $("select[name='item_category']").val(item_category);
  $("select[name='item_unit']").val(item_unit);
  $("select[name='item_gst']").val(item_gst);
  $("select[name='item_hsn']").val(item_hsn);
  $("select[name='uni_name']").val(uni_name);
  $("select[name='category_name']").val(category_name);
  if (keywords) {
    const arr = keywords.split(",").map((item) => item.trim());
    $("#itemKeyword").val(arr);
  } else {
    $("#itemKeyword").val([]);
  }
  $(".select2").select2({
    dropdownParent: $("#myModal"),
  });
  if (images) {
    const arr = images.split(",").map((item) => item.trim());
    console.log(arr);
    updatePreviewContainer(arr);
  } else {
    $("#previewContainer").empty();
  }
  var updateBtn =
    '<input id="updateCompany" data-id="update" data-fyid="' +
    item_id +
    '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
  $("#modalFrom h5").html(`Update Item ${addLeadingZero(item_id + 1)}`);
  $(".labedActive").addClass("active");
  $("#btnPostion").html(updateBtn);
  $("#myModal").modal("open");
});

// enable / disable item status
$(document).on("click", ".disable", function () {
  var itemIdForStatus = $(this).attr("data-id");
  var acceessStatus = 1;
  if (!confirm("Are you sure you want to enable this item?")) {
    return;
  }
  changeUsersAccess(itemIdForStatus, acceessStatus);
});

$(document).on("click", ".enable", function () {
  var itemIdForStatus = $(this).attr("data-id");
  var acceessStatus = 0;
  if (!confirm("Are you sure you want to disable this item?")) {
    return;
  }
  changeUsersAccess(itemIdForStatus, acceessStatus);
});

function changeUsersAccess(itemIdForStatus, acceessStatus) {
  var csrfToken = $("#csrf_token").val();
  return $.ajax({
    url: "/changeItemStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      itemIdForStatus: itemIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      toastr.success("Status Updated");
      itemJsonData = data.itemList;
      loadList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

// **********************************************************bulk upload**************
let outputArray = [];
$(document).on("click", "#bulkUploadBtn", function () {
  outputArray = [];
  $("#registionfiled").html("");
  $("#bulkUploadModal").modal("open");
});
$(document).on("click", "#removeRegFiled", function () {
  outputArray.pop();
  outputArray.pop();
  $("#registionfiled").html("");
  $("#registionfiled").append(outputArray);
});
$(document).on("click", "#saveBulkData", function () {
  var csrfToken = $("#csrf_token").val();
  // var formData = $('form#saveBulkRegistration').serialize();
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
      toastr.success("Added");
      itemJsonData = data.itemList;
      loadList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
});
$("#download").on("click", function () {
  // Define the table structure
  var table = $("<table></table>").addClass("dynamicTable");
  var thead = $("<thead></thead>");
  var tbody = $("<tbody></tbody>");

  // Define the table headers
  var headers = [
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
    "Type",
    "Form",
    "Finished Form",
    "Hidden Code",
    "Keywords",
    "Unit",
    "Category",
    "GST",
    "HSN",
  ];

  var headerRow = $("<tr></tr>");
  headers.forEach(function (header) {
    headerRow.append($("<th></th>").text(header));
  });
  thead.append(headerRow);
  // function convertToValuesArrays(data) {
  // return data.map(obj => Object.values(obj));
  // }
  const keysToRemove = [
    "keywords",
    "item_id",
    "item_images_id",
    "item_status",
    "item_keyword_id",
    "item_category",
    "item_unit",
    "item_hsn",
    "item_gst",
    "images",
  ];
  // Define the table data
  var data = itemJsonData.map((obj) => {
    keysToRemove.forEach((key) => {
      delete obj[key];
    });
    return Object.values(obj);
  });

  // Append data rows to the table body
  data.forEach(function (rowData) {
    var row = $("<tr></tr>");
    rowData.forEach(function (cellData) {
      row.append($("<td></td>").text(cellData));
    });
    tbody.append(row);
  });

  // Append thead and tbody to the table
  table.append(thead);
  table.append(tbody);

  // Append the table to the container
  $("#tableContainer").html(table);
});
const itemFormSelect = [
  {
    type_id: "greige",
    type_value: "GREIGE",
  },
  {
    type_id: "finished",
    type_value: "FINISHED",
  },
];
const itemTypeSelect = [
  {
    type_id: "WOVEN",
    type_value: "WOVEN",
  },
  {
    type_id: "YARN-DYED",
    type_value: "YARN DYED",
  },
  {
    type_id: "KNITTED",
    type_value: "KNITTED",
  },
];
const itemFinishedFormSelect = [
  {
    type_id: "DYED",
    type_value: "DYED",
  },
  {
    type_id: "PATTERN",
    type_value: "PRINT/PATTERN",
  },
];

function loadSelectAll() {
  loadSelect("item_form[]", itemFormSelect, "type_id", "type_value");
  loadSelect("item_type[]", itemTypeSelect, "type_id", "type_value");
  loadSelect(
    "item_finished_form[]",
    itemFinishedFormSelect,
    "type_id",
    "type_value"
  );
  loadSelect("item_gst[]", gstSelect, "tgl_id", "tgl_gst_per");
  loadSelect("item_hsn[]", hsnSelect, "thl_hsn_id", "thl_hsn");
  loadSelect("item_unit[]", unitSelect, "munId", "uni_name");
  loadSelect("item_category[]", categorySelect, "category_id", "category_name");
  $(".select2").select2({
    dropdownParent: $("#registionfiled"),
  });
}

function loadCsvData(data) {
  $("#registionfiled").html("");
  outputArray.push(inputGenerator("", data));
  outputArray.push(selectGenerator());
  $("#registionfiled").append(outputArray);
  loadSelectAll();
  console.log(data);
  selectValue(data.slice(-7));
}

$(document).on("click", "#addRegFiled", function () {
  const itemLable = [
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
  $("#registionfiled").html("");
  outputArray.push(inputGenerator(itemLable));
  outputArray.push(selectGenerator());
  $("#registionfiled").append(outputArray);
  loadSelectAll();
});

let inpNewId = 1;

function inputGenerator(inpLabel = "", inpValues = "") {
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
  let output = "";
  itemName.forEach((value, index) => {
    output += `<div class="input-field col l1 s12">
                <input class="comInput" type="text" name="${value}[]" id="${
      value + inpNewId
    }" placeholder="${inpLabel[index] ?? ""}" value="${
      inpValues[index] ?? ""
    }"required>
                </div>`;
    inpNewId++;
  });

  return output;
}

let selNewId = 1;

function selectGenerator(inputVal) {
  const selectName = [
    "item_category",
    "item_unit",
    "item_hsn",
    "item_gst",
    "item_form",
    "item_type",
    "item_finished_form",
  ];

  let output = "";
  selectName.forEach((value, index) => {
    output += `<div class="input-field col l2 s12">
                <div class="select-wrapper">
                    <select class="select2 browser-default" name="${value}[]" id="${
      value + selNewId
    }">
                    </select>
                </div>
            </div>`;

    selNewId++;
  });
  output += `<div class="col l12 m12 s12"><hr></div>`;
  return output;
}

let newId = 1;

function selectValue(inputVal) {
  const [itemType, itemForm, finishedForm, unit, category, gst, value] =
    inputVal;
  // value=value.replace(/\/r/g,'');
  // const sleNames = ['item_category', 'item_unit', 'item_hsn', 'item_gst'];
  // const abc = ['category', 'unit', 'value', 'gst'];

  $("select#item_category" + newId + " option")
    .filter(function () {
      return $(this).text() === category;
    })
    .prop("selected", true); // Select the option
  $("#select#item_category" + newId).trigger("change");
  newId++;

  $("select#item_unit" + newId + " option")
    .filter(function () {
      return $(this).text() === unit;
    })
    .prop("selected", true); // Select the option
  $("#select#item_unit" + newId).trigger("change");
  newId++;

  $("select#item_hsn" + newId + " option")
    .filter(function () {
      console.log(value);
      return $(this).text() === value;
    })
    .prop("selected", true); // Select the option
  $("#select#item_hsn" + newId).trigger("change");
  newId++;

  $("select#item_gst" + newId + " option")
    .filter(function () {
      return $(this).text() === gst;
    })
    .prop("selected", true); // Select the option
  $("#select#item_gst" + newId).trigger("change");
  newId++;

  $("select#item_form" + newId).val(itemForm);
  newId++;
  $("select#item_type" + newId).val(itemType);
  newId++;
  $("select#item_finished_form" + newId).val(finishedForm);
  newId++;

  $(".select2").select2({
    dropdownParent: $("#registionfiled"),
  });
}

$(document).on("click", "#download", () => {
  const dataType = "application/vnd.ms-excel";
  const tableSelect = document.querySelector("table.dynamicTable");
  const tableHTML = tableSelect.outerHTML.replace(/ /g, "%20");
  const downloadLink = document.createElement("a");
  const fileName = "table.xls";

  document.body.appendChild(downloadLink);
  downloadLink.href = `data:${dataType}, ${tableHTML}`;
  downloadLink.download = fileName;
  downloadLink.click();
});
$("#viewfile").click(function (e) {
  e.preventDefault();
  itemcntnew = 1;
  $("#registionfiled").html("");
  var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.csv)$/;
  //Checks whether the file is a valid csv file
  if (regex.test($("#csvfile").val().toLowerCase())) {
    //Checks whether the browser supports HTML5
    if (typeof FileReader != "undefined") {
      var reader = new FileReader();
      reader.onload = function (e) {
        //Splitting of Rows in the csv file
        var csvrows = e.target.result.split("\n");
        for (var i = 0; i < csvrows.length; i++) {
          if (csvrows[i] != "") {
            if (i != 0) {
              var csvcols = csvrows[i].split(",");
              // if (csvcols.length == 10) {
              loadCsvData(csvcols);
              // }
            }
          }
        }
        // checkBulkFormBtn();
      };
      reader.readAsText($("#csvfile")[0].files[0]);
    } else {
      alert("Sorry! Your browser does not support HTML5!");
    }
  } else {
    alert("Please upload a valid CSV file!");
  }
});

//************************************************************* Category functionlity*********************************************************

var categoryJsonData;

$(document).on("click", ".addNewCategory", function () {
  loadCategoryList(categorySelect);
});

function loadCategoryList(data) {
  categorySelect = categoryJsonData = data;
  loadSelect("item_category", categoryJsonData, "category_id", "category_name");

  $("#categoryTableView").html("");
  var output = "";
  var cnt = 1;
  $.each(data, function (index, val) {
    let editBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updateCategory" data-id="' +
      val.category_id +
      '"><i class="material-icons">edit_square</i></button > ';
    let enBtn =
      '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' +
      val.category_id +
      '" data-user="' +
      val.category_name +
      '" value="Dis"><i class="material-icons">check_circle</i></button>';
    let dsBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 delCategory" data-id="' +
      val.category_id +
      '" data-user="' +
      val.category_name +
      '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
    let actBtn = dsBtn;
    output += `<tr>
                   <td>${cnt}</td>
                   <td>${val.category_name}</td>
                   <td>${editBtn} ${actBtn} </td>
               </tr>`;
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="7">No Data</td> </tr>`;
  }
  $("#categoryTableView").append(output);
}

$("form#cardFrom2").submit(function (e) {
  e.preventDefault();
  var csrfToken = $("#csrf_token").val();
  var loggedUserId = $("#user_id").val();
  var opt = $("#addCategory").attr("data-id");
  if (opt == "no") {
    var formData = $(this).serialize();
    // formData = formData + '&loggedUserId=' + loggedUserId;
    $.ajax({
      url: "/addCategoryAjax",

      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        loadCategoryList(data);
        toastr.success("Category Added");
      },
      error: function () {
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  } else {
    var fyId = $("#updateCategory").attr("data-categoryid");
    var formData = $(this).serialize() + "&category_id=" + fyId;
    $.ajax({
      url: "/updateCategoryAjax",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        loadCategoryList(data);
        toastr.success("Category Update");
      },
      error: function () {
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  }
  refreshForm();
});

$(document).on("click", ".updateCategory", function () {
  //  `thl_category_id`, `thl_category`, `thl_category_remark` FROM `tbl_category_ledger`
  console.log(categoryJsonData);
  var categoryId = $(this).attr("data-id");
  const foundData = categoryJsonData.find((fy) => fy.category_id == categoryId);
  var updateBtn =
    '<input id="updateCategory" data-id="update" data-categoryid="' +
    foundData.category_id +
    '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
  $("#categoryInp").val(foundData.category_name);
  $(".labedActive").addClass("active");
  $("#btnPostion2").html(updateBtn);
});

$(document).on("click", ".delCategory", function () {
  if (!confirm("Are you sure you want to delete this category?")) {
    return;
  }
  let userId = $(this).attr("data-id");
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/deleteCategoryAjax",
    method: "POST",
    data: {
      userId: userId,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      toastr.success("Category Deleted");
      loadCategoryList(data);
    },
    error: function () {
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
});
//************************************************************* Keyword functionlity*********************************************************
var keywordJsonData;

$(document).on("click", ".addNewKeyword", function () {
  loadKeywordList(keywordSelect);
});

function refreshForm() {
  $("#cardFrom .comInput").val("");
  $("#cardFrom .labedActive").removeClass("active");
}

function loadKeywordList(data) {
  keywordSelect = keywordJsonData = data;
  loadSelect("item_keyword[]", keywordJsonData, "keyword_id", "keyword_name");
  $("#keywordTableView").html("");
  var output = "";
  var cnt = 1;
  $.each(data, function (index, val) {
    let editBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updateKeyword" data-id="' +
      val.keyword_id +
      '"><i class="material-icons">edit_square</i></button > ';
    let enBtn =
      '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' +
      val.keyword_id +
      '" data-user="' +
      val.keyword_name +
      '" value="Dis"><i class="material-icons">check_circle</i></button>';
    let dsBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 delKeyword" data-id="' +
      val.keyword_id +
      '" data-user="' +
      val.keyword_name +
      '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
    let actBtn = dsBtn;
    output += `<tr>
                <td>${cnt}</td>
                <td>${val.keyword_name}</td>
                <td>${editBtn} ${actBtn} </td>
            </tr>`;
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="7">No Data</td> </tr>`;
  }
  $("#keywordTableView").append(output);
}

$("form#cardFrom").submit(function (e) {
  e.preventDefault();

  var csrfToken = $("#csrf_token").val();
  var loggedUserId = $("#user_id").val();
  var opt = $("#addKeyword").attr("data-id");
  if (opt == "no") {
    var formData = $(this).serialize();
    // formData = formData + '&loggedUserId=' + loggedUserId;
    $.ajax({
      url: "/addKeywordAjax",

      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        loadKeywordList(data);
        toastr.success("Keyword Added");
      },
      error: function () {
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  } else {
    var fyId = $("#updateKeyword").attr("data-fyid");
    var formData = $(this).serialize() + "&keyword_id=" + fyId;
    $.ajax({
      url: "/updateKeywordAjax",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        loadKeywordList(data);
        toastr.success("Keyword updated");
      },
      error: function () {
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  }
  refreshForm();
});

$(document).on("click", ".updateKeyword", function () {
  $("#btnPostion").html("");
  var keywordId = $(this).attr("data-id");
  const foundData = keywordJsonData.find((fy) => fy.keyword_id == keywordId);
  var updateBtn =
    '<input id="updateKeyword" data-id="update" data-fyid="' +
    foundData.keyword_id +
    '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
  $("#keywordInp").val(foundData.keyword_name);
  $(".labedActive").addClass("active");
  $("#btnPostion3").html(updateBtn);
});

$(document).on("click", ".delKeyword", function () {
  if (!confirm("Are you sure you want to delete this keyword?")) {
    return;
  }
  let userId = $(this).attr("data-id");
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/deleteKeywordAjax",
    method: "POST",
    data: {
      userId: userId,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      loadKeywordList(data);
      toastr.success("Keyword Deleted");
    },
    error: function () {
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
});
