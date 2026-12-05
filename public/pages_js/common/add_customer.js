var customerJsonData, stateJsonData;

getCustomersData();
resetForm("#customerModalForm", 'button[href="#customerModal"]');
addSubmitBtn("#customerModalSubmitBtn", saveBtn);

function getCustomersData() {
  $.ajax({
    url: "/getListOfCustomerJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      stateJsonData = data.states;
      loadSelect(
        "customerState",
        stateJsonData,
        "state_code",
        "state_name",
        "Select State"
      );
      customerJsonData = data.customerList;
      if (typeof customerTableLoad === "function") {
        customerTableLoad(customerJsonData);
      }
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
}

$("form#customerModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  console.log(opt);
  var url =
    opt === "save" ? "/saveCustomerDataAjax" : "/updateCustomerDataAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var customerid = $("#customerUpdate").attr("data-customerid");
    formData += "&ledgerId=" + customerid;
  } else {
    formData += "&loggedUserId=" + loggedUserId;
  }

  $.ajax({
    url: url,
    data: formData,
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    method: "post",
    dataType: "json",
    success: function (data) {
      var message = opt === "save" ? "Added" : "Updated";
      showNotification(message, "success");
      customerJsonData = data.customerList;
      stateJsonData = data.states;
      if (typeof customerTableLoad === "function") {
        customerTableLoad();
      }
      $("#customerModal").modal("hide");
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(message, "danger");
      console.error("Error details:", xhr);
    },
  });
});
// On click load User Button
$(document).on("click", ".customerUpdate", function () {
  var customerId = $(this).attr("data-id");
  loadCustomerDataUpdate(customerId);
});
function loadCustomerDataUpdate(customerId) {
  const foundData = customerJsonData.find((fy) => fy.leg_id == customerId);

  if (foundData) {
    const fields = {
      customerName: "leg_name",
      shortCode: "tlc_short_code",
      customerEmail: "tlc_email",
      customerPhone: "tlc_phone",
      customerPerson: "tlc_con_person",
      customerAddress: "tlc_address",
      customerTown: "tlc_city",
      customerPin: "tlc_pin",
      customerPan: "tll_pan",
      customerGST: "tll_gstin",
      customerState: "tlc_state",
      ledgerType: "leg_type",
    };

    $.each(fields, function (key, val) {
      $(`#${key}`).val(foundData[val]);
      if (val === "leg_type" || val === "tlc_state") {
        $(`#${key}`).change();
      }
    });
  }
  const updateBtn = ` <button type="submit" id="customerUpdate" data-customerid="${customerId} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#customerModalSubmitBtn", updateBtn);
  $("#customerModal").modal("show");
}
