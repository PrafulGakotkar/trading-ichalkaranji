// const accessType = 4;

const tds = ["Yes", "No"];

function transTableLoad(filterData) {
  const data = filterData === undefined ? transJsonData : filterData;
  $("#transTableBody").empty();
  var output = "";
  $.each(data, function (index, val) {
    let {
      trans_id,
      trans_contactPerson,
      trans_comp_name,
      trans_town,
      trans_address,
      state_name,
      trans_number,
      trans_tds,
      trans_status,
    } = val;

    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary transUpdate" data-id="${trans_id}"><i class='bx bx-pencil'></i></button>`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${trans_id}"><i class='bx bx-check-circle'></i></button>`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${trans_id}"><i class='bx bx-x'></i></button>`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${trans_id}"><i class='bx bx-printer'></i></button>`;
    let actBtn = trans_status == "1" ? dsBtn : enBtn;
    let access = 4;
    let actionBtn = getActionButtons(access, editBtn, actBtn);
    output += `<tr>
<td>${index + 1}</td>
<td>${trans_comp_name}</td>
                 <td>${trans_contactPerson}</td>
                 <td>${trans_number}</td>
                 <td>${tds[trans_tds - 1]}</td>
                 <td>${trans_address}${trans_town}${state_name}</td>
                  <td>${actionBtn} </td>
                 </tr>`;
  });

  if (!data || data.length === 0) {
    output = `<tr>
<td colspan="6">No Data</td>
</tr>`;
  }
  $("#transTableBody").append(output);
}

$(document).on("click", ".disable, .enable", function () {
  const transIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 1 : 0;
  changeUsersAccess(transIdForStatus, acceessStatus);
});

function changeUsersAccess(transIdForStatus, acceessStatus) {
  return $.ajax({
    url: "/changeTransportStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      transIdForStatus: transIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Status Update", "success");
      transJsonData = data.transList;
      transTableLoad();
    },
    error: function (xhr) {
      let error = "Something is wrong, Error Code: " + xhr.status + " ";
      showNotification(error, "danger");
    },
  });
}
setupPrintButton("tryBtn", "transTable");

function setupPrintButton(buttonId, tableId) {
  $("#" + buttonId).click(function () {
    var printContents = $("#" + tableId).prop("outerHTML");
    var originalContents = $("body").html();
    $("body").html(printContents);
    window.print();
    $("body").html(originalContents);
  });
}
