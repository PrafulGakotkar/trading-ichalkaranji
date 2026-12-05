getAgentDataAjax();
var stateJsonData, agentJsonData;

resetForm("#agentModalForm", 'button[href="#agentModal"]');
addSubmitBtn("#agentModalSubmitBtn", saveBtn);
$(document).on("click", "#tryBtn", function () {
  console.log("btn click");
  $("#agentModal").modal("close");
});

function getAgentDataAjax() {
  $.ajax({
    url: "/getListOfAgentJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      stateJsonData = data.states;
      loadSelect(
        "agentState",
        stateJsonData,
        "state_code",
        "state_name",
        "Select State"
      );
      agentJsonData = data.agentList;
      if (typeof agentTableLoad === "function") {
        agentTableLoad(agentJsonData);
      }
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
}

$("form#agentModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  console.log(opt);
  var url = opt === "save" ? "/saveAgentDataAjax" : "/updateAgentDataAjax";
  var formData = $(this).serialize();
  formData += "&loggedUserId=" + loggedUserId;
  
  if (opt !== "save") {
    var agentid = $("#updateAgent").attr("data-agentid");
    formData += "&agentId=" + agentid;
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
      agentJsonData = data.agentList;
      if (typeof agentTableLoad === "function") {
        agentTableLoad();
      }
      $("#agentModal").modal("hide");
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
});
$(document).on("click", ".agentUpdate", function () {
  const agentId = $(this).data("id");
  loadAgentDataUpdate(agentId);
});

function loadAgentDataUpdate(agentId) {
  const foundData = agentJsonData.find((agent) => agent.leg_id == agentId);

  if (foundData) {
    const fields = {
      agentName: "leg_name",
      agentEmail: "tlc_email",
      agentPhone: "tlc_phone",
      agentAddress: "tlc_address",
      agentTown: "tlc_city",
      agentState: "tlc_state",
      agentPin: "tlc_pin",
      agentPan: "tll_pan",
    };

    $.each(fields, function (key, val) {
      $(`#${key}`).val(foundData[val]);
      if (val === "tlc_state") {
        $(`#${key}`).change();
      }
    });
  }

  const updateBtn = ` <button type="submit" id="updateAgent" data-agentid="${agentId} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#agentModalSubmitBtn", updateBtn);
  $("#agentModal").modal("show");
}
