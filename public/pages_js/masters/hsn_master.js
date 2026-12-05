getHsnData();

function getHsnData() {
  $.ajax({
    type: "POST",
    url: "getListGstAndHsnAjax",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      loadHsnList(data.hsnList);
    },
    error: function (xhr) {
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

//******************************************* GST **************************************
var hsnJsonData;

resetForm("#hsnModalForm", 'button[href="#hsnModal"]');

function loadHsnList(data) {
  hsnJsonData = data;
  $("#hsnTableBody").empty();
  var output = "";
  $.each(data, function (index, val) {
    let { thl_hsn_id } = val;

    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary hsnUpdate" data-id="${thl_hsn_id}"><i class='bx bx-pencil' ></i></button >`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${thl_hsn_id}"><i class='bx bx-check-circle' ></i></button >`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${thl_hsn_id}"><i class='bx bx-x'></i></button >`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${thl_hsn_id}"><i class='bx bx-printer'></i></button >`;
    let actBtn = dsBtn;
    let actionBtn = getActionButtons(accessType, editBtn, actBtn);

    output += `<tr>
                    <td>${index + 1}</td>
                    <td>${val.thl_hsn}</td>
                     <td>${val.thl_hsn_remark}</td>

                                <td>${actionBtn}</td>
            </tr>`;
  });
  if (!data || data.length === 0) {
    output = `<tr><td colspan="6">No Data</td></tr>`;
  }
  $("#hsnTableBody").append(output);
}

$(document).on("click", ".hsnUpdate", function () {
  var hsnId = $(this).attr("data-id");
  const foundData = hsnJsonData.find((fy) => fy.thl_hsn_id == hsnId);
  $("#hsnRemarkInp").val(foundData.thl_hsn_remark);

  $("#hsnInp").val(foundData.thl_hsn);
  const updateBtn = ` <button type="submit" id="hsnUpdate"  data-hsnid="${hsnId} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#hsnModalSubmitBtn", updateBtn);
  $("#hsnModal").modal("show");
});

$(document).on("click", ".disable, .enable", function () {
  const unitIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 0 : 1;
  changeUsersAccess(unitIdForStatus, acceessStatus);
});

function changeUsersAccess(unitIdForStatus, acceessStatus) {
  return $.ajax({
    url: "/deleteHsnAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      userId: unitIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      $("#hsnModal").modal("hide");
      showNotification("deleted", "success");
      loadHsnList(data);
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
}
