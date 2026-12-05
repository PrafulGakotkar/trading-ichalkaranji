// on click add company --------------------------------------------------------------------------
var spinner =
  "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>";
var spinnerRow =
  "<tr><td colspan='7'><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span></td></tr>";
$(document).on("click", ".addComp", function () {
  var addBtn =
    '<button type="submit" data-id="no" class="btn btn-primary btn-sm addCompBtnSub" id="addMenuTitle" >Add</button>';
  $("#btnPostion").html(addBtn);
  $(".comInput form-control").val("");
  $(".labedActive").removeClass("active");
});

$("form#compForm").submit(function (e) {
  e.preventDefault();
  var csrfToken = $("#csrf_token").val();
  var opt = $(".addCompBtnSub").attr("data-id");
  $(".addCompBtnSub").html(spinner).prop("disable", true);
  if (opt == "no") {
    var formData = $(this).serialize();
    $.ajax({
      url: "/saveShopDataAjax",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        showNotification("Shope Added", "success");
        $("#myModal").modal("hide");
        registeredShopJsonData = data.registeredShopJsonData;
        loadShopList();
      },
      error: function (xhr) {
        $(".addCompBtnSub").html("Add").prop("disable", false);
        $(".overlay").addClass("noneGroup");
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "error"
        );
      },
    });
  } else {
    var compId = $("#updateCompany").attr("data-compid");
    var formData = $(this).serialize() + "&compId=" + compId;
    $.ajax({
      url: "/updateShopDataAjax",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        showNotification("Shope Updated", "success");
        $("#myModal").modal("hide");
        registeredShopJsonData = data.registeredShopJsonData;
        loadShopList();
      },
      error: function (xhr) {
        $(".addCompBtnSub").html("Update").prop("disable", false);
        $(".overlay").addClass("noneGroup");
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "error"
        );
      },
    });
  }
});

getRegisteredCompanyData();
var registeredShopJsonData, compTypeJson;

function getRegisteredCompanyData() {
  $("#appendTable").html(spinnerRow);
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/getListOfShopsJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      registeredShopJsonData = data.registeredShopJsonData;
      compTypeJson = data.compTypeJson;
      loadShopList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "error"
      );
    },
  });
}

function loadShopList() {
  $("#appendTable").html("");
  var output = "";
  var cnt = 1;
  $.each(registeredShopJsonData, function (index, val) {
    let editBtn =
      '<button type="button" class="btn btn-sm btn-primary waves-effect waves-light orange  darken-1 updateShope" data-id="' +
      val.compId +
      '"><i class="fadeIn animated bx bx-message-square-edit"></i></button > ';
    let enBtn =
      '<button  type="button" class="btn btn-sm btn-primary waves-effect waves-light blue  darken-1 disable" data-id="' +
      val.compId +
      '" data-user="' +
      val.compName +
      '" value="Dis"><i class="fadeIn animated bx bx-check-circle"></i></button>';
    let dsBtn =
      '<button type="button" class="btn btn-sm btn-warning waves-effect waves-light red  darken-1 enable" data-id="' +
      val.compId +
      '" data-user="' +
      val.compName +
      '" value="Ena" style="color:red;"><i class="fadeIn animated bx bx-x-circle"></i></button>';
    let actBtn = val.compStatus == "1" ? enBtn : dsBtn;
    output += `<tr>
                            <td>${cnt}</td>
                            <td>${val.compName}</td>
                            <td>${val.compAdd}, ${val.compTown}, ${
      val.compState
    } - ${val.compPin}</td>
                            <td>${val.compContact} / ${val.compEmail}</td>
                            <td>${val.compGst}</td>
                            <td>${compTypeJson[val.compType]}</td>
                            <td>${editBtn} ${actBtn} </td>
                        </tr>`;
    cnt++;
  });
  if (cnt == 1) {
    output += `<tr><td colspan="7">No Data</td> </tr>`;
  }
  $("#appendTable").append(output);
}

// On click load User Button
$(document).on("click", ".updateShope", function () {
  var compId = $(this).attr("data-id");
  console.log(compId);
  const foundData = registeredShopJsonData.find(
    (shopDa) => shopDa.compId == compId
  );
  console.log(foundData);
  var updateBtn =
    '<button id="updateCompany" data-id="update" data-compid="' +
    foundData.compId +
    '"  type="submit" class="btn btn-primary btn-sm addCompBtnSub"> Update</button>';
  $("#compName").val(foundData.compName);
  $("#compAdd").val(foundData.compAdd);
  $("#compTown").val(foundData.compTown);
  $("#compState").val(foundData.compState);
  $("#compPin").val(foundData.compPin);
  $("#compGst").val(foundData.compGst);
  $("#compType")
    .val(foundData.compType)
    .select2({
      dropdownParent: $("#myModal"),
    })
    .change();
  $("#compContact").val(foundData.compContact);
  $("#compEmail").val(foundData.compEmail);
  $("#compAuthPer").val(foundData.compAuthPer);
  $("#compDesignation").val(foundData.compDesignation);
  $("#shopShortCode").val(foundData.shopShortCode);
  $("#compGrp")
    .val(foundData.compGrp)
    .select2({
      dropdownParent: $("#myModal"),
    })
    .change();

  $(".labedActive").addClass("active");
  $("#btnPostion").html(updateBtn);
  $("#myModal").modal("show");
});

// enable / disable user access
$(document).on("click", ".disable", function () {
  var ajaxStaus = "";
  var caompId = $(this).attr("data-id");
  var acceessStatus = 0;
  changeUsersAccess(caompId, acceessStatus).done(function (data) {
    if (data == "0") {
      $("#user" + caompId)
        .removeClass("disable")
        .addClass("enable")
        .addClass("red")
        .html(' <i class="fa fa-ban"></i>');
    }
  });
});

$(document).on("click", ".enable", function () {
  var ajaxStaus = "";
  var caompId = $(this).attr("data-id");
  var acceessStatus = 1;
  changeUsersAccess(caompId, acceessStatus).done(function (data) {
    if (data == "1") {
      $("#user" + caompId)
        .removeClass("enable")
        .addClass("disable")
        .removeClass("red")
        .html(' <i class="fa fa-check"></i>');
    }
  });
});

function changeUsersAccess(caompId, acceessStatus) {
  var csrfToken = $("#csrf_token").val();
  return $.ajax({
    url: "/changeShopStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      caompId: caompId,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (res) {
      showNotification("Status Updated", "success");
      registeredShopJsonData = res.registeredShopJsonData;
      loadShopList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "error"
      );
    },
  });
}
$(document).on("keyup", "#compGst", function () {
  var gstin = $(this).val();
  var stateCodeMatch = gstin.match(/^\d+/);
  var stateCode = stateCodeMatch ? stateCodeMatch[0] : null;
  $("#compState").val(stateCode).change();
});
