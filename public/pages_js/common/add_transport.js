getDataAjax();
resetForm("#transportModalForm", 'button[href="#transportModal"]');
addSubmitBtn("#transportModalSubmitBtn", saveBtn);
var transJsonData, stateJsonData;

function refreshTransportSelects(attempt) {
  attempt = attempt || 0;
  // Page may define transTableLoad later (script race) or as transportTableLoad (Scan Cart)
  if (typeof transTableLoad === "function") {
    transTableLoad();
  } else if (typeof transportTableLoad === "function") {
    transportTableLoad();
  } else if (attempt < 25) {
    setTimeout(function () {
      refreshTransportSelects(attempt + 1);
    }, 100);
  }
}

function getDataAjax() {
  $.ajax({
    url: "/getListOfTransportJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      stateJsonData = data.states;
      loadSelect(
        "trans_state",
        stateJsonData,
        "state_code",
        "state_name",
        "Select State"
      );
      transJsonData = data.transList;
      refreshTransportSelects();
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
}

$("form#transportModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  console.log(opt);
  var url =
    opt === "save" ? "/saveTransportDataAjax" : "/updateTransportDataAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var transid = $("#updateTrans").attr("data-transid");
    formData += "&transId=" + transid;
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
      transJsonData = data.transList;
      refreshTransportSelects();
      $("#transportModal").modal("hide");
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
});

$(document).on("click", ".transUpdate", function () {
  const transId = $(this).data("id");
  loadTransportDataUpdate(transId);
});

function loadTransportDataUpdate(transId) {
  const foundData = transJsonData.find((trans) => trans.trans_id == transId);

  if (foundData) {
    const fields = {
      trans_comp_name: "trans_comp_name",
      trans_email: "trans_email",
      trans_number: "trans_number",
      trans_address: "trans_address",
      trans_town: "trans_town",
      trans_state: "trans_state",
      trans_pin: "trans_pin",
      trans_pan: "trans_pan",
      trans_gst: "trans_gst",
      trans_contactPerson: "trans_contactPerson",
      trans_tds: "trans_tds",
    };

    $.each(fields, function (key, val) {
      $(`#${key}`).val(foundData[val]);
      if (val === "trans_state" || val === "trans_tds") {
        $(`#${key}`).change();
      }
    });
  }
  const updateBtn = ` <button type="submit" id="updateTrans" data-transid="${transId} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#transportModalSubmitBtn", updateBtn);
  $("#transportModal").modal("show");
}
