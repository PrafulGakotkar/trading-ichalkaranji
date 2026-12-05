var spinner = `<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>`;
// var csrfToken = $("#csrf_token").val();
// var accessType = $("#user_mapped_excess").val();
var labId = $("#labId").val();
var userId = $("#user_id").val();
var roomJsonData;
getRoomData();
// on click add Location----------------------------------------------------------------------------------
$(document).on("click", ".addLocation", function () {
  refreshLocationForm();
});

function refreshLocationForm() {
  var addBtn =
    '<button type="submit" data-id="no" class="btn btn-primary btn-sm addLocBtnSub"  id="addMenuTitle" >Add</button>';
  $("#btnPosition").html(addBtn);
  $("form#locationForm")[0].reset();
}

$("form#locationForm").submit(function (e) {
  e.preventDefault();
  var opt = $(".addLocBtnSub").attr("data-id");
  var roomType = $("#roomType").val();
  var url = opt == "no" ? "/saveLocationDataAjax" : "/updateLocationDataAjax";
  var isNewEntry = opt == "no";
  var btnText = isNewEntry ? "Add" : "Update";
  $(".addLocBtnSub").html(spinner).prop("disabled", true);
  var formData =
    $(this).serialize() + "&labId=" + labId + "&roomType=" + roomType;
  if (opt !== "no") {
    var locId = $("#updateLocation").attr("data-locId");
    formData += "&locId=" + locId;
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
      showNotification(data.msg, "success");
      $(".addLocBtnSub").html(btnText).prop("disabled", false);
      $("#locationModal").modal("hide");
      locationListJson = data.locationList;
      loadLocationList();
    },
    error: function (xhr) {
      $(".addLocBtnSub").html(btnText).prop("disabled", false);
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
});

getListOfLocation();
var locationListJson, locationTypeJson, groupListJson;
$(document).on("change", "#roomType", function () {
  getListOfLocation();
});

function getListOfLocation() {
  $("#appendTable").html(spinner);
  var roomType = $("#roomType").val();
  $.ajax({
    url: "/getListOfLocation",
    method: "post",
    data: {
      labId: labId,
      roomType: roomType,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      locationListJson = data.locationList;
      locationTypeJson = data.locationType;
      loadLocationList();
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
}

$(document).on("keyup", "#searchName", function () {
  loadLocationList();
});

function loadLocationList() {
  $("#appendTable").html("");
  var output = "";
  var searchName = $("#searchName").val();
  // Filter the results based on searchName
  var result =
    searchName === ""
      ? locationListJson
      : locationListJson.filter(
          (el) =>
            el.room_name &&
            el.room_name.toLowerCase().includes(searchName.toLowerCase())
        );
  // Group by room_type
  var groupedByRoomType = result.reduce((acc, val) => {
    if (!acc[val.room_type]) acc[val.room_type] = [];
    acc[val.room_type].push(val);
    return acc;
  }, {});
  let cnt = 1;
  // Loop through each room group
  $.each(groupedByRoomType, function (room, roomTypeGroup) {
    var room_type = "";
    var room_name = "";
    // Group by loc_room_id within each room group
    var groupedByRoomName = roomTypeGroup.reduce((acc, val) => {
      if (!acc[val.loc_room_id]) acc[val.loc_room_id] = [];
      acc[val.loc_room_id].push(val);
      room_type = val.room_type;
      room_name = val.room_name;
      return acc;
    }, {});
    let firstRoomTypeRow = true; // Flag to handle the first row for room grouping
    let roomRowSpan = 0; // To calculate the total rows for this room group
    // Calculate the total number of rows for the room group (for rowspan)
    $.each(groupedByRoomName, function (roomName, roomGroup) {
      roomRowSpan += roomGroup.length;
    });
    // Loop through each roomName group
    $.each(groupedByRoomName, function (roomName, roomGroup) {
      let firstRoomNameRow = true; // Flag to handle the first row for roomName grouping
      let roomNameRowSpan = roomGroup.length; // Number of rows for this roomName within the room
      $.each(roomGroup, function (index, val) {
        let editBtn =
          '<button type="button" class="btn-sm btn-primary btn waves-light orange darken-1 updateLocation" data-id="' +
          val.loc_id +
          '" ><i class=" bx bx-message-square-edit"></i></button > ';
        let enBtn =
          '<button  type="button" class="btn-sm btn-primary btn waves-light blue darken-1 disable" data-id="' +
          val.loc_id +
          '" data-user="' +
          val.loc_name +
          '" value="Dis"><i class="bx bx-check-circle"></i></button>';
        let dsBtn =
          '<button type="button" class="btn-sm btn-primary btn waves-light red darken-1 enable" data-id="' +
          val.loc_id +
          '" data-user="' +
          val.loc_name +
          '" value="Ena" style="color:red;"><i class="bx bx-x-circle"></i></button>';
        let actBtn = val.loc_status == "1" ? enBtn : dsBtn;
        let deleteBtn =
          '<button  type="button" class="btn-sm btn-primary btn waves-light blue darken-1 deleteTest" data-id="' +
          val.loc_id +
          '" data-title="' +
          val.loc_name +
          '" value="Dis"><i class="fa fa-trash-o"></i></button>';
        var actionBtn =
          accessType >= 4
            ? editBtn + " " + actBtn
            : accessType >= 3
            ? editBtn
            : "-";
        output += `<tr>`;

        // Only add the room cell on the first row of the room group
        if (firstRoomTypeRow) {
          output += `<td rowspan="${roomRowSpan}">${locationTypeJson[room_type]}</td>`;
          firstRoomTypeRow = false;
        }

        // Only add the roomName cell on the first row of the roomName group within this room
        if (firstRoomNameRow) {
          output += `<td rowspan="${roomNameRowSpan}">${room_name}</td>`;
          firstRoomNameRow = false;
        }

        // Add the remaining cells
        output += `
                <td>${val.loc_name}</td>
                <td>${actionBtn}</td>
            `;
        output += `</tr>`;
        cnt++;
      });
    });
  });
  // Check if no data was added
  if (cnt == 1) {
    output += `<tr><td colspan="4">No Data</td></tr>`;
  }
  $("#appendTable").append(output);
}
$(document).on("click", ".deleteTest", function () {
  var loc_id = $(this).attr("data-id");
  var report_title = $(this).attr("data-title");
  var user_id = $("#user_id").val(); // Assuming you have user_id available in your element
  var delete_msg = prompt(
    "Please enter a message for deleting the Location titled: '" +
      report_title +
      "'"
  );

  if (delete_msg !== null && delete_msg.trim() !== "") {
    // User provided a message and confirmed the deletion
    $.ajax({
      url: "/deleteTestMasterDataAjax", // Replace with your server endpoint
      type: "POST",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      data: {
        user_id: user_id,
        loc_id: loc_id,
        delete_msg: delete_msg,
        report_title: report_title,
      },
      dataType: "json",
      success: function (response) {
        // Handle the response from the server
        showNotification(response.msg, "warning");
        // Optionally, refresh the list or remove the deleted item from the DOM
      },
      error: function (xhr, status, error) {
        // Handle any errors
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "danger"
        );
      },
    });
  } else {
    // User canceled the deletion or didn't provide a message
    showNotification("Deletion canceled.", "warning");
  }
});

// On click load User Button
$(document).on("click", ".updateLocation", function () {
  var loc_id = $(this).attr("data-id");
  const foundData = locationListJson.find((shopDa) => shopDa.loc_id == loc_id);
  var updateBtn =
    '<button id="updateLocation" data-id="update" data-locId ="' +
    foundData.loc_id +
    '"  type="submit" class="btn btn-primary btn-sm addLocBtnSub">Update</button>';
  $("#loc_name").val(foundData.loc_name);
  $("#loc_room_id").val(foundData.loc_room_id).change();
  $("#btnPosition").html(updateBtn);
  $("#locationModal").modal("show");
});

// *******************************************Room**************************************
// on click add Room----------------------------------------------------------------------------------
$(document).on("click", ".addDis", function () {
  refreshRoomForm();
});

function refreshRoomForm() {
  var addBtn =
    '<button type="submit" data-id="no" class="btn btn-primary btn-sm addDisBtnSub">Add</button>';
  $("#btnPositionRoom").html(addBtn);
  $("form#roomForm")[0].reset();
}

$("form#roomForm").submit(function (e) {
  e.preventDefault();
  var opt = $(".addDisBtnSub").attr("data-id");
  var url = opt == "no" ? "/saveRoomAjax" : "/updateRoomAjax";
  var isNewEntry = opt == "no";
  var btnText = isNewEntry ? "Add" : "Update";
  $(".addDisBtnSub").html(spinner).prop("disabled", true);

  var formData =
    $(this).serialize() + "&lab_id=" + labId + "&room_added_by=" + userId;
  if (opt !== "no") {
    var room_id = $("#updateRoom").attr("data-roomid");
    formData += "&room_id=" + room_id;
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
      showNotification(opt === "no" ? "Room Added" : "Room Updated", "success");
      roomJsonData = data.roomList;
      loadRoomList();
      $(".addDisBtnSub").html(btnText).prop("disabled", false);
      refreshRoomForm();
    },
    error: function (xhr) {
      $(".addDisBtnSub").html(btnText).prop("disabled", false);
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
});

function getRoomData() {
  $.ajax({
    url: "/getListOfRoomsAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      labId: labId,
    },
    dataType: "json",
    success: function (data) {
      roomJsonData = data.roomList;
      loadRoomList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
}

function loadRoomList() {
  $("#appendRoomTable").html("");
  var output = "";
  var cnt = 1;
  var roomOptionToAppend = "";
  console.log(roomJsonData);
  $.each(roomJsonData, function (index, val) {
    let editBtn =
      '<button type="button" class="btn-sm btn-primary btn waves-light orange  darken-1 updateRoom" data-id="' +
      val.room_id +
      '" ><i class=" bx bx-message-square-edit"></i></button > ';
    let enBtn =
      '<button  type="button" id="room' +
      val.room_name +
      '" class="btn-sm btn-primary btn waves-light blue  darken-1 disableRoom" data-id="' +
      val.room_id +
      '" data-user="' +
      val.room_name +
      '" value="Dis"><i class="bx bx-check-circle"></i></button>';
    let dsBtn =
      '<button type="button" id="room' +
      val.room_name +
      '" class="btn-sm btn-primary btn waves-light red  darken-1 enableRoom" data-id="' +
      val.room_id +
      '" data-user="' +
      val.room_name +
      '" value="Ena" style="color:red;"><i class="bx bx-x-circle"></i></button>';
    let actBtn = val.room_status == "1" ? enBtn : dsBtn;
    output += `<tr>
                            <td>${cnt}</td>
                            <td>${val.room_name}</td>
                            <td>${editBtn} ${actBtn} </td>
                        </tr>`;
    roomOptionToAppend +=
      val.room_status == "1"
        ? `<option value="${val.room_id}">${val.room_name}</option>`
        : "";
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="3">No Data</td> </tr>`;
    roomOptionToAppend += `<option value="">Please Add Room</option>`;
  }
  $("#appendRoomTable").append(output);
  $("#loc_room_id").html(roomOptionToAppend);
}

// On click load User Button
$(document).on("click", ".updateRoom", function () {
  var roomId = $(this).attr("data-id");
  console.log(roomId);
  const foundData = roomJsonData.find((shopDa) => shopDa.room_id == roomId);
  console.log(foundData);
  var updateBtn =
    '<button id="updateRoom" data-id="update" data-roomid="' +
    foundData.room_id +
    '"  type="submit" class="btn btn-primary btn-sm addDisBtnSub">Update</button><button  type="button" class="btn btn-primary btn-sm cancelRoomUpdate">Cancel</button>';
  $("#room_name").val(foundData.room_name);
  $("#room_type").val(foundData.room_type).change();
  $("#btnPositionRoom").html(updateBtn);
});

$(document).on("click", ".cancelRoomUpdate", function () {
  refreshRoomForm();
});

// enable / disable room status
$(document).on("click", ".disableRoom", function () {
  $(this).html(spinner).prop("disabled", true);
  var ajaxStaus = "";
  var caompId = $(this).attr("data-id");
  var acceessStatus = 0;
  changeRoomAccess(caompId, acceessStatus).done(function (data) {
    if (data == "0") {
      $("#room" + caompId)
        .removeClass("disableRoom")
        .addClass("enableRoom")
        .addClass("red")
        .html(' <i class="fa fa-ban"></i>')
        .prop("disabled", false);
    }
  });
});

$(document).on("click", ".enableRoom", function () {
  $(this).html(spinner).prop("disabled", true);
  var ajaxStaus = "";
  var caompId = $(this).attr("data-id");
  var acceessStatus = 1;
  changeRoomAccess(caompId, acceessStatus).done(function (data) {
    if (data == "1") {
      $("#room" + caompId)
        .removeClass("enableRoom")
        .addClass("disableRoom")
        .removeClass("red")
        .html(' <i class="fa fa-check"></i>')
        .prop("disabled", false);
    }
  });
});

function changeRoomAccess(caompId, acceessStatus) {
  return $.ajax({
    url: "/changeRoomStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      disId: caompId,
      acceessStatus: acceessStatus,
      lab_id: labId,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Status Updated", "success");
      roomJsonData = data.roomList;
      loadRoomList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      if (acceessStatus == 0) {
        $("#user" + caompId)
          .removeClass("disableRoom")
          .addClass("enableRoom")
          .addClass("red")
          .html(' <i class="fa fa-ban"></i>')
          .prop("disabled", false);
      } else if (acceessStatus == 0) {
        $("#user" + caompId)
          .removeClass("enableRoom")
          .addClass("disableRoom")
          .removeClass("red")
          .html(' <i class="fa fa-check"></i>')
          .prop("disabled", false);
      }
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
}

// enable / disable
$(document).on("click", ".disable", function () {
  var loc_id = $(this).attr("data-id");
  var loc_status = 0;
  changeReportStatus(loc_id, loc_status);
  $(this).html(spinner).prop("disabled", true);
});

$(document).on("click", ".enable", function () {
  var loc_id = $(this).attr("data-id");
  var loc_status = 1;
  changeReportStatus(loc_id, loc_status);
  $(this).html(spinner).prop("disabled", true);
});

function changeReportStatus(loc_id, loc_status) {
  var roomType = $("#roomType").val();
  return $.ajax({
    url: "/changeLocationStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      loc_id: loc_id,
      loc_status: loc_status,
      labId: labId,
      roomType: roomType,
    },
    dataType: "json",
    success: function (res) {
      showNotification("Status Updated", "success");
      locationListJson = res.locationList;
      loadLocationList();
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
}
