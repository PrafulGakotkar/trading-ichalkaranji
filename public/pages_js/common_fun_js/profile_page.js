const processing =
  '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

$(".dropify").dropify();
checkPhoto();

function checkPhoto() {
  var userProfilePhoto = $("#userProfilePhoto_id").val();
  if (userProfilePhoto) {
    var urlofPhotot = "app-assets/userPhotos/" + userProfilePhoto;
    $(".dropify-render").html('<img src="' + urlofPhotot + '" >');
    $(".dropify").attr("data-default-file", urlofPhotot).dropify();
    $(".dropify-preview").css("display", "block");
  }
}

var datalist;
$(document).on("submit", "form#edit", function (e) {
  e.preventDefault();
  var formValues = new FormData(this);
  // var formData = $(this).serialize();
  var csrfToken = $("#csrf_token").val();
  $("#submitBtn").html(processing);

  $.ajax({
    url: "updateProfile",
    data: formValues,
    contentType: false,
    processData: false,
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      $("#submitBtn").html("Submit");
      showNotification("Profile Data Updated!", "success");
    },
    error: function () {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
      $("#submitBtn").html("Submit");
    },
  });
});

//******************************************* */ sesstion **************************************
var spinnerRow =
  '<tr><td colspan="9"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></td></tr>';
// Get Session List Data
getData();

function getData() {
  var csrfToken = $("#csrf_token").val();
  $("#tableView").html(spinnerRow);
  $.ajax({
    type: "POST",
    url: "getListActiveSessionAjax",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      datalist = data.list;
      loadList();
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
}

function getFormattedDate() {
  let currentDateTime = new Date();
  let formattedDate =
    currentDateTime.getFullYear() +
    "-" +
    ("0" + (currentDateTime.getMonth() + 1)).slice(-2) +
    "-" +
    ("0" + currentDateTime.getDate()).slice(-2) +
    " " +
    ("0" + currentDateTime.getHours()).slice(-2) +
    ":" +
    ("0" + currentDateTime.getMinutes()).slice(-2) +
    ":" +
    ("0" + currentDateTime.getSeconds()).slice(-2);
  return formattedDate;
}

function loadList() {
  $("#tableView").html("");
  var output = "";
  var cnt = 1;
  console.log("funtion called load list");
  var courseName = $("#searchCourse").val();
  $.each(datalist, function (index, val) {
    let dsBtn =
      '<c  class="btn-menu singleLogout  btn-outline-danger btn-sm radius-30" data-id="' +
      val.loggedUserId +
      '" data-user="' +
      val.loogedSeesionId +
      '" style="color:red;"><i class="fadeIn animated bx bx-power-off"></i></c>';
    let enBtn =
      '<span class=" btn-outline-danger btn-sm radius-30" data-id="' +
      val.loggedId +
      '" data-user="' +
      val.loogedSeesionId +
      '" >Active </span>';
    let actBtn =
      val.sessionExpiry > getFormattedDate() && val.loggedStatus == 1
        ? enBtn + dsBtn
        : '<span class="btn-outline-primary btn-sm radius-30">In-active</span>';
    output += `<tr>
                        <td>${cnt}</td>
                        <td>${val.loggedDateTime}</td>
                        <td>${val.sessionExpiry}</td>
                        <td>${val.loogedIp}</td>
                        <td>${actBtn}</td>
                     </tr>`;
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="9">No Data</td> </tr>`;
  }
  $("#tableView").append(output);
}

$(document).on("click", ".singleLogout", function () {
  let userId = $(this).attr("data-id");
  var user = $(this).attr("data-user");
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/deActiveSession",
    method: "POST",
    data: {
      loogedSeesionId: user,
      userId: userId,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Deactivated successfully", "success");
      datalist = data.list;
      loadList();
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
});

$(document).on("click", "#logoutAll", function () {
  let userId = $(this).attr("data-id");
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/deActiveSessionAll",
    method: "POST",
    data: {
      userId: userId,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Deactivated successfully", "success");
      datalist = data.list;
      loadList();
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "danger"
      );
    },
  });
});
