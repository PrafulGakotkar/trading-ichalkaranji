// const accessType = 4;

function agentTableLoad(filterData) {
  const data = filterData === undefined ? agentJsonData : filterData;
  $("#agentTableBody").empty();
  var output = "";
  $.each(data, function (index, val) {
    let { leg_id, tlc_email, leg_name, tlc_phone, tlc_address, leg_status } = val;

    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary agentUpdate" data-id="${leg_id}"><i class='bx bx-pencil'></i></button>`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${leg_id}"><i class='bx bx-check-circle'></i></button>`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${leg_id}"><i class='bx bx-x'></i></button>`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${leg_id}"><i class='bx bx-printer'></i></button>`;
    let actBtn = leg_status == "1" ? dsBtn : enBtn;
    let access = 4;
    let actionBtn = getActionButtons(access, editBtn, actBtn);
    output += `<tr>
    <td>${index + 1}</td>
    <td>${leg_name}</td>
    <td>${tlc_email}</td>
    <td>${tlc_phone}</td>
    <td>${tlc_address}</td>
    <td>${actionBtn}</td>
</tr>`;
  });

  if (!data || data.length === 0) {
    output = `<tr>
    <td colspan="6">No Data</td>
</tr>`;
  }
  $("#agentTableBody").append(output);
}

$(document).on("click", ".agentUpdate", function () {
  const agentid = $(this).data("id");
  const foundData = agentJsonData.find((agent) => agent.leg_id == agentid);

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

  const updateBtn = ` <button type="submit" id="updateAgent" data-agentid="${agentid} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#agentModalSubmitBtn", updateBtn);
  $("#agentModal").modal("show");
});

$(document).on("click", ".disable, .enable", function () {
  const agentIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 1 : 0;
  changeUsersAccess(agentIdForStatus, acceessStatus);
});

function changeUsersAccess(agentIdForStatus, acceessStatus) {
  const csrfToken = $("#csrf_token").val();
  return $.ajax({
    url: "/changeAgentStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      agentIdForStatus: agentIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Status Update", "success");
      agentJsonData = data.agentList;
      agentTableLoad(agentJsonData);
    },
    error: function (xhr) {
      let errorMessage = "Something is wrong, Error Code: " + xhr.status + " ";
      showNotification(errorMessage, "danger");
    },
  });
}
setupPrintButton("tryBtn", "agentTable");

function setupPrintButton(buttonId, tableId) {
  $("#" + buttonId).click(function () {
    var printContents = $("#" + tableId).prop("outerHTML");
    var originalContents = $("body").html();
    $("body").html(printContents);
    window.print();
    $("body").html(originalContents);
  });
}
