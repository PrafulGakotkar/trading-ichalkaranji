var csrfToken = $("#csrf_token").val();
// Invoice Level Management
getInvoiceNo();
initialCall();

function getInvoiceNo() {
  let tnxTypeId = $("#tnx_type").val();
  console.log("val" + tnxTypeId + "val");

  if (tnxTypeId != " ") {
    $.ajax({
      url: "getPoInvoiceNoAjax",
      data: {
        tnxTypeId: tnxTypeId,
      },
      method: "post",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      dataType: "json",
      success: function (data) {
        $("#poNO").val(data);
        $("#poNO+.labedActive").addClass("active");
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  }
}
$(document).on("change", "#tnx_type", function () {
  getInvoiceNo();
});
// ******************************************************* add items / remove items *********************************************************************************

let idForItem = 1;
output = "";

function addItems() {
  output = `<div class="row" id="row${idForItem}" style="padding:0 auto;">
        <div class="input-field col s12" style="text-align:start; width: 20px;" >
    <span class="comInput">${idForItem}</span>
       </div>
                <div class="input-field col l2 s12">
                    <div class="select-wrapper">
                        <select class="select2 browser-default" data-id='${idForItem}' name="item[]" id="item${idForItem}">
                        </select>
                    </div>
                </div>
                <div class="input-field col l2 s12">
                    <div class="select-wrapper">
                        <select class="select2 browser-default" data-id='${idForItem}' name="unit[]" id="unit${idForItem}">
                        </select>
                    </div>
                </div>
                <div class="input-field col  l2 s12">
                    <input class="comInput" type="number" step="0.01" data-id='${idForItem}' name="qty[]" id="quty${idForItem}" placeholder="Quantity">
                </div>
                <div class="input-field col  l1 s12">
                    <input class="comInput" type="number" step="0.01" data-id='${idForItem}' name="rate[]" id="rate${idForItem}" placeholder="Rate">
                </div>
                <div class="input-field col  l2 s12">
                    <input class="comInput" type="number" step="0.01" data-id='${idForItem}' name="itemAmt[]" id="itemAmt${idForItem}" placeholder="Amount">
                </div>
                <div class="input-field col  l2 s12">
                    <input class="comInput" type="text" data-id='${idForItem}' name="remark[]" id="remark${idForItem}" placeholder="Remark">
                </div>
            </div>`;

  return output;
}

appendItem();
$("#addNewItem").click(function () {
  appendItem();
});

$("#rmItem").click(function () {
  console.log(idForItem);

  if (idForItem > 2) {
    idForItem--;
    $("#row" + idForItem).remove();
    calculate();
  }
});

function appendItem() {
  $("#items").append(addItems());
  loadSelectFunc(idForItem);
  $("#itemCount").val(idForItem);
  $("#itemCount + label").addClass("active");

  idForItem++;
}
$(document).on("input", 'input[name="rate[]"]', function () {
  let id = $(this).data("id");
  let qty = $("#quty" + id).val();
  let rate = $("#rate" + id).val();
  let itemAmt = rate * qty;
  $("#itemAmt" + id).val(itemAmt);
  calculate();
  $(".labedActive").addClass("active");
});

function reloadForm() {
  $(".select2:not(#tnx_type)").val("").change();
  $(".comInput").val("");
  getInvoiceNo();
  $('.labedActive:not(label[for="poNo"])').remove("active");
  $("#items").empty();
  idForItem = 1;
  appendItem();
}
$(document).on("click", "#reloadform", reloadForm);

function netAmt() {
  let netAmt = 0;
  $('#items input[name="itemAmt[]"]').each(function () {
    netAmt += parseFloat($(this).val());
  });
  return netAmt;
}

function loadSelectFunc(id) {
  // $("#items").append(outputArr);
  // $('#itemCount').val(outputArr.length);

  loadSelect("unit[]", unitSelect, "munId", "uni_name", "", "", "unit" + id);
  loadSelectItems(
    "item[]",
    itemSelect,
    "item_id",
    "item_name",
    "",
    "",
    "item" + id
  );
  // loadSelectItems('item[]', itemSelect, 'item_id', 'item_name');
  $(".select2").select2({
    dropdownParent: $("#row" + id),
  });
}

$(document).on("change", 'select[name="del_loc"]', function () {
  let val = $(this).val();
  console.log(val);

  if (val != 0) {
    $("#deliveryAt").empty();
  } else {
    $("#deliveryAt").empty();
    let deliveryAt = `<div class="select-wrapper">
                            <select class="select2 browser-default" name="supplier_and_customer" id="supplierAndCustomer"></select>
                            <label class="" for="supplierAndCustomer">Delivery At <a type="button" class="modal-trigger" href="#customerModal">+</a> </label>
                        </div>`;
    $("#deliveryAt").append(deliveryAt);
    loadSelect(
      "supplier_and_customer",
      suppAndCustSelect,
      "leg_id",
      "leg_name"
    );
    $("#supplierAndCustomer").select2({
      placeholder: "Select An Option",
      allowClear: true,
    });
  }
});

function convertDateFormat(dateString) {
  // Split the date string into an array [YYYY, MM, DD]
  var dateParts = dateString.split("-");
  // Rearrange the array elements to [DD, MM, YYYY]
  var formattedDate = dateParts[2] + "-" + dateParts[1] + "-" + dateParts[0];
  return formattedDate;
}
// ******************************************************* fincial  date and fill seelct option *********************************************************************************

const today = new Date().toISOString().split("T")[0];
$("#poNoDate,#refNoDate").val(today);

var poJsonData,
  poItems,
  gstSelect,
  itemSelect,
  supplierSelect,
  unitSelect,
  tnxTypes;
var shopSelect, suppAndCustSelect, agentJsonData, transportJsonData;

function initialCall() {
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/initialCall",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      tnxTypes = data.tnxTypes;
      unitSelect = data.unitsList;
      itemSelect = data.itemList;
      poJsonData = data.poList;
      poItems = data.poItemsList;
      gstSelect = data.gstList;
      let supplierS = data.supplierList;
      shopSelect = data.shopList;
      agentJsonData = data.agentList;
      transportJsonData = data.transporter;
      suppAndCustSelect = data.supplierCustomerList;
      supplierSelect = suppAndCustSelect.concat(supplierS);
      loadAllSelect();
      setFinancialYear(data.financial_year);
      loadList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

function loadSelect(selectEle, data, optVal, optText, val, text, id) {
  var $select = $("select[name='" + selectEle + "']");
  if (id) {
    var $select = $("#" + text + id);
  }
  $select.empty();
  if (val != undefined) {
    $select.append($("<option></option>").attr("value", val).text(text));
  }
  $.each(data, function (index, item) {
    $select.append(
      $("<option></option>").attr("value", item[optVal]).text(item[optText])
    );
  });
}


function loadSelectItems(selectEle, data, optVal, optText, val, text, id) {
  var $select = $("select[name='" + selectEle + "']");
  if (id) {
    var $select = $("#" + text + id);
    console.log(data);
  }

  $select.empty();
  if (val != undefined) {
    $select.append($("<option></option>").attr("value", val).text(text));
  }
  $.each(data, function (index, item) {
    $select.append(
      $("<option></option>")
        .attr("value", item[optVal])
        .text(addLeadingZero(item[optVal]) + "-" + item[optText])
    );
  });
}

const loadAgentList = () => {
  loadSelect("agent", agentJsonData, "leg_id", "leg_name");
};
const loadTransportList = () => {
  loadSelect("transporter", transportJsonData, "trans_id", "trans_comp_name");
};
const customerLoadList = () => {
  supplierSelect = customerJsonData.filter(
    (item) => item.leg_type == "3" || item.leg_type == "4"
  );
  suppAndCustSelect = supplierSelect.filter((item) => item.leg_type == "4");
  loadSelect("supplier", supplierSelect, "leg_id", "leg_name");
  loadSelect("supplier_and_customer", suppAndCustSelect, "leg_id", "leg_name");
};

function loadAllSelect() {
  // loadSelect('po_tnx_type', tnxTypes, 'tnx_id', 'tnx_format_name')
  loadSelect("gst", gstSelect, "tgl_id", "tgl_gst_per");
  loadSelect("supplier", supplierSelect, "leg_id", "leg_name");
  loadSelect("agent", agentJsonData, "leg_id", "leg_name");
  loadSelect("transporter", transportJsonData, "trans_id", "trans_comp_name");
  loadSelect("del_loc", shopSelect, "compId", "compName", 0, "On Site");
  loadSelect("unit[]", unitSelect, "munId", "uni_name");
  loadSelectItems("item[]", itemSelect, "item_id", "item_name");
  loadSelect("supplier_and_customer", suppAndCustSelect, "leg_id", "leg_name");
  $(".select2").select2({
    dropdownParent: $("#poForm"),
  });
  $(".select2:not(#tnx_type)").val("").change();
  $('.labedActive:not(label[for="poNo"])').remove("active");
}

function setFinancialYear(financial_year) {
  console.log(financial_year.start_date);
  $("#poNoDate")
    .attr("min", financial_year.start_date)
    .attr("max", financial_year.end_date);
}

// ******************************************************* save and update po data *********************************************************************************

$("form#poForm").submit(function (e) {
  e.preventDefault();
  var csrfToken = $("#csrf_token").val();
  var loggedUserId = $("#user_id").val();
  var opt = $(".submitBtn").attr("data-type");
  var urlString = $(e.originalEvent.submitter).data("url");
  var fyId = $(e.originalEvent.submitter).data("id");

  var formData = new FormData(this);
  if (opt == "save") {
    $.ajax({
      url: urlString,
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
        poItems = data.poItemsList;
        poJsonData = data.poList;
        loadList();
        reloadForm();
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  } else {
    formData.append("po_id", fyId);
    $.ajax({
      url: urlString,
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      contentType: false,
      processData: false,
      success: function (data) {
        poItems = data.poItemsList;
        poJsonData = data.poList;
        loadList();
        reloadForm();
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
      },
    });
  }
});

$(document).on("click", ".updateComp", function () {
  var Id = $(this).attr("data-id");
  var updateBtn = `<button type="submit" class="btn btn-small updateBtn" style="float:right ;" data-id='${id}' data-type="update"><i class="fa fa-floppy-o"></i></button>`;

  $(".labedActive").addClass("active");
  $("#btnPostion").html(updateBtn);
});

// ******************************************************* load po  *********************************************************************************

function calculate() {
  var netAmount = netAmt() || 0;
  var discount = parseFloat($("#discount").val()) || 0;
  var discountINR = parseFloat($("#discountINR").val()) || 0;
  var gst = parseFloat($("#gst option:selected").text()) || 0;
  var freightCharges = parseFloat($("#freightCharges").val()) || 0;
  var additionalCharges = parseFloat($("#additionalCharges").val()) || 0;
  // var roundOff = parseFloat($('#roundOff').val()) || 0;

  // Calculate discount amount
  var discountINP = (netAmount * discount) / 100;
  var discountAmount = discountINP == 0 ? discountINR : discountINP;
  var discountedAmount = netAmount - discountAmount;
  var value4 = freightCharges + additionalCharges;
  var taxableAmount = discountedAmount + value4 || 0;
  // Calculate GST amount
  var gstAmount = (taxableAmount * gst) / 100 || 0;

  // Calculate total amount
  var totalAmount = taxableAmount + gstAmount || 0;

  let roundedUp = Math.ceil(totalAmount);
  // Calculate invoice amount
  // var invoiceAmount = totalAmount + freightCharges + additionalCharges + roundOff;

  // Update fields
  $("#netAmount").val(netAmount.toFixed(2));
  $("#gstAmount").val(gstAmount.toFixed(2));
  $("#totalAmount").val(totalAmount.toFixed(2));
  $("#roundOff").val(roundedUp);
  $(".labedActive").addClass("active");
}
// $(document).on('change', 'input[name="rate[]"]', calculate)
// Attach keyup and change event handlers
$("#discount,#discountINR #gst, #freightCharges, #additionalCharges").on(
  "keyup change",
  calculate
);

function loadList() {
  $("#appendTable").html("");
  var output = "";
  var cnt = 1;

  $.each(poJsonData, function (index, val) {
    let accessType = $("#user_mapped_excess").val();
    let printBtn = `<button type="button" class="btn btn-small btn-floating waves-effect waves-light orange  darken-1 printBtn" data-id=" ${val.po_id}" ><i class="fa fa-print"></i></button>`;
    let editBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updatePo" data-id="' +
      val.po_id +
      '"><i class="material-icons">edit_square</i></button > ';
    let enBtn =
      '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' +
      val.po_id +
      '" data-user="' +
      val.po_no +
      '" value="Dis"><i class="material-icons">check_circle</i></button>';
    let dsBtn =
      '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 enable" data-id="' +
      val.po_id +
      '" data-user="' +
      val.po_no +
      '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
    let actBtn = val.status == "0" ? enBtn : dsBtn;
    let deliveryAt =
      val.supplierAndCustomer == null ? val.compName : val.supplierAndCustomer;
    let btns =
      accessType == "1" ? `${editBtn} ${actBtn} ${printBtn}` : `${printBtn}`;
    output += `<tr>
                               <td>${cnt}</td>
                               <td>${val.po_no}</td>
                               <td>${val.supplier}</td>
                               <td>${convertDateFormat(val.po_date)}</td>
                               <td>${deliveryAt}</td>
                               <td>${btns} </td>
                           </tr>`;
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="7">No Data</td> </tr>`;
  }
  $("#appendTable").append(output);
}

$(document).on("click", ".updatePo", function () {
  var fyId = $(this).attr("data-id");
  const foundData = poJsonData.find((fy) => fy.po_id == fyId);
  setFormValues(foundData);
  const Items = filtersItems(poItems, fyId);
  createsItems(Items.length);
  passValueToItems(Items);
  var updateBtn = `<button type="submit" class="btn btn-small" style="float:right ;" data-id="${fyId}" data-url="/updatePoDataAjax">Update</button>`;
  // var updateBtn = `<button type="submit" class="btn btn-small" style="float:right ;" data-id="${fyId}" data-url="/updatePoDataAjax">Update</button>
  // <button type="submit" class="btn btn-small" style="float:right ;" data-id="${fyId}" data-url="updatePoDataAndPrint" >Update And Print</button>
  // <button type="submit" class="btn btn-small" style="float:right ;" data-id="${fyId}" data-url="updatePoDataAndMail">Update And Mail</button>`
  $(".labedActive").addClass("active");
  $("#btnPostion").html(updateBtn);
  $("#bulkUploadModal").modal("close");
});

function setFormValues({
  additional_charges = "",
  del_location = "",
  discount = "",
  freight_charges = "",
  gst_amount = "",
  gst_id = "",
  invoice_amt = "",
  net_amt = "",
  po_date = "",
  po_id = "",
  po_no = "",
  ref_date = "",
  ref_no = "",
  remark = "",
  round_off = "",
  status = "",
  supplier = "",
  suppliers_id = "",
  total_amt = "",
  agent = "",
  supplier_and_customer = "",
  discount_INR = "",
  transporter = "",
  transporterOn = "",
} = {}) {
  $("input[name='po_no']").val(po_no);
  $("input[name='po_date']").val(po_date);
  $("input[name='ref_no']").val(ref_no);
  $("input[name='ref_no_date']").val(ref_date);
  $("input[name='po_remark']").val(remark);
  $("input[name='net_amount']").val(net_amt);
  $("input[name='discount']").val(discount);
  $("input[name='gst_amount']").val(gst_amount);
  $("input[name='freight_charges']").val(freight_charges);
  $("input[name='additional_charges']").val(additional_charges);
  $("input[name='round_off']").val(round_off);
  $("input[name='total_amount']").val(total_amt);
  $("input[name='invoice_amount']").val(invoice_amt);
  $("input[name='discount_INR']").val(discount_INR);
  $("input[name='deliveryDate']").val(deliveryDate);
  $("input[name='paymentDays']").val(paymentDays);
  $("select[name='paymentType']").val(paymentType).change();
  $("select[name='supplier']").val(suppliers_id).change();
  $("select[name='transporter']").val(transporter).change();
  $("select[name='transporterOn']").val(transporterOn).change();
  $("select[name='agent']").val(agent).change();
  $("select[name='supplier_and_customer']").val(supplier_and_customer).change();
  $("select[name='del_loc']").val(del_location).change();
}
//po item array filter

const filtersItems = (array, id) => {
  return array.filter((item) => item.po_id === id);
};

function createsItems(noOfItems) {
  idForItem = 1;
  // let items = ''
  $("#items").html("");
  for (let i = 1; i <= noOfItems; i++) {
    // items += addItems()
    // idForItem++;
    appendItem();
  }
  // $("#items").append(items);
  // loadSelectFunc();
}

function passValueToItems(arr) {
  let id = 1;
  arr.forEach((ele) => {
    const { po_id, items_id, unit_id, qty, rate, remarks, itemAmt } = ele;

    $("select#item" + id)
      .val(items_id)
      .change();
    $("select#unit" + id)
      .val(unit_id)
      .change();
    $("#quty" + id).val(qty);
    $("#rate" + id).val(rate);
    $("#itemAmt" + id).val(itemAmt);
    $("#remark" + id).val(remarks);
    id++;
  });
}

// *************************************************change Status**********************

$(document).on("click", ".disable", function () {
  let id = $(this).attr("data-id");
  changeUsersAccess(id, 0);
});

$(document).on("click", ".enable", function () {
  let id = $(this).attr("data-id");
  changeUsersAccess(id, 0);
});

function changeUsersAccess(id, status) {
  var csrfToken = $("#csrf_token").val();
  return $.ajax({
    url: "/changePoStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      id: id,
      status: status,
    },
    dataType: "json",
    success: function (data) {
      toastr.success("Status Updated");
      poItems = data.poItemsList;
      poJsonData = data.poList;
      loadList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

// *************************************************Print **********************

$(document).on("click", ".printBtn", function () {
  let id = $(this).attr("data-id");
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/printPoAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      po_id: id,
    },
    success: function (data) {
      $("#printTable").html(data);
      printPo();
      $("#printTable").empty();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
});

function printPo() {
  var data = document.getElementById("printTable").innerHTML; // Get the invoice content
  var printWindow = window.open("", "_blank", "width=800,height=600");
  printWindow.document.write(data);
  printWindow.document.close();
  printWindow.focus();
  printWindow.print();
  // printWindow.close();
  return true;
}
