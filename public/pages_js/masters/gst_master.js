getGstData();

function getGstData() {
  $.ajax({
    type: "POST",
    url: "getListGstAndHsnAjax",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      loadGstList(data.gstList);
      // loadHsnList(data.hsnList);
    },
    error: function (xhr) {
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}

//******************************************* GST **************************************
var gstJsonData;

resetForm("#gstModalForm", 'button[href="#gstModal"]');

function loadGstList(data) {
  gstJsonData = data;
  $("#gstTableBody").empty();
  var output = "";
  $.each(data, function (index, val) {
    let { tgl_id } = val;

    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary gstUpdate" data-id="${tgl_id}"><i class='bx bx-pencil' ></i></button >`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${tgl_id}"><i class='bx bx-check-circle' ></i></button >`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${tgl_id}"><i class='bx bx-x'></i></button >`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${tgl_id}"><i class='bx bx-printer'></i></button >`;
    let actBtn = dsBtn;
    let actionBtn = getActionButtons(accessType, editBtn, actBtn);

    output += `<tr>
                    <td>${index + 1}</td>
                    <td>${val.tgl_gst_per}</td>
                                <td>${actionBtn}</td>
            </tr>`;
  });
  if (!data || data.length === 0) {
    output = `<tr><td colspan="6">No Data</td></tr>`;
  }
  $("#gstTableBody").append(output);
}

$(document).on("click", ".gstUpdate", function () {
  var gstId = $(this).attr("data-id");
  const foundData = gstJsonData.find((fy) => fy.tgl_id == gstId);

  $("#gstInp").val(foundData.tgl_gst_per);
  const updateBtn = ` <button type="submit" id="gstUpdate"  data-gstid="${gstId} " class="btn btn-primary">Update</button>`;
  addSubmitBtn("#gstModalSubmitBtn", updateBtn);
  $("#gstModal").modal("show");
});

$(document).on("click", ".disable, .enable", function () {
  const unitIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 0 : 1;
  changeUsersAccess(unitIdForStatus, acceessStatus);
});

function changeUsersAccess(unitIdForStatus, acceessStatus) {
  return $.ajax({
    url: "/deleteGstAjax",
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
      $("#gstModal").modal("hide");
      showNotification("deleted", "success");
      loadGstList(data);
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
}

// //******************************************* */ hsn **************************************
// var hsnJsonData;
// $(document).on("click", ".addNewHsn", function () {
//   var addBtn =
//     '<input type="submit" data-id="no" class="btn btn-small addHsnBtn" value="Add" >';
//   $("#hsnBtnPostion").html(addBtn);
//   // $('.comInput').val('');
//   $(".labedActive").removeClass("active");
// });

// function loadHsnList(data) {
//   hsnJsonData = data;
//   $("#hsnTableView").html("");
//   var output = "";
//   var cnt = 1;
//   $.each(data, function (index, val) {
//     let editBtn =
//       '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updateHsn" data-id="' +
//       val.thl_hsn_id +
//       '"><i class="material-icons">edit_square</i></button > ';
//     let enBtn =
//       '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' +
//       val.thl_hsn_id +
//       '" data-user="' +
//       val.thl_hsn +
//       '" value="Dis"><i class="material-icons">check_circle</i></button>';
//     let dsBtn =
//       '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 delHsn" data-id="' +
//       val.thl_hsn_id +
//       '" data-user="' +
//       val.thl_hsn +
//       '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
//     let actBtn = dsBtn;
//     output += `<tr>
//                         <td>${cnt}</td>
//                         <td>${val.thl_hsn}</td>
//                         <td>${val.thl_hsn_remark}</td>
//                         <td>${editBtn} ${actBtn} </td>
//                     </tr>`;
//     cnt++;
//   });
//   if (cnt == 1) {
//     output += `<tr><td colspan="7">No Data</td> </tr>`;
//   }
//   $("#hsnTableView").append(output);
// }

// $(document).on("click", ".updateHsn", function () {
//   //  `thl_hsn_id`, `thl_hsn`, `thl_hsn_remark` FROM `tbl_hsn_ledger`
//   console.log(hsnJsonData);
//   var hsnId = $(this).attr("data-id");
//   const foundData = hsnJsonData.find((fy) => fy.thl_hsn_id == hsnId);
//   var updateBtn =
//     '<input id="updateHsn" data-id="update" data-hsnid="' +
//     foundData.thl_hsn_id +
//     '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
//   $("#hsnInp").val(foundData.thl_hsn);
//   $("#hsnRemarkInp").val(foundData.thl_hsn_remark);
//   $(".labedActive").addClass("active");
//   $("#hsnBtnPostion").html(updateBtn);
//   $("#hsnModal").modal("open");
// });

// $(document).on("click", ".delHsn", function () {
//   let userId = $(this).attr("data-id");
//   var csrfToken = $("#csrf_token").val();
//   $.ajax({
//     url: "/deleteHsnAjax",
//     method: "POST",
//     data: {
//       userId: userId,
//     },
//     headers: {
//       "X-CSRF-TOKEN": csrfToken,
//     },
//     dataType: "json",
//     success: function (data) {
//       toastr.success("HSN Deleted");
//       loadHsnList(data);
//     },
//     error: function () {
//       toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
//     },
//   });
// });
