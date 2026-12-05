var spinner =
  "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>";
var spinnerRow =
  "<tr><td colspan='5'><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span></td></tr>";
getListData();

function getListData() {
  $("#appednTable").html(spinnerRow);
  console.log(spinnerRow);
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/getShopListAllocatedAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    success: function (data) {
      $("#appednTable").html(data);
    },
  });
}

$(document).on("click", ".enable", function () {
  var ajaxStaus = "";
  var refId = $(this).attr("data-id");
  $(this).html(spinner).prop("disable", true);
  var cuStatus = 1;
  var urlToredirect = $.urlParam("redirect");
  changeStatus(refId, cuStatus).done(function (data) {
    if (data == "1") {
      $(".comClass")
        .removeClass("disable")
        .addClass("enable")
        .addClass("red")
        .html(' <i class="bx bx-x-circle"></i>')
        .prop("disable", false);
      $("#row" + refId)
        .removeClass("enable")
        .addClass("disable")
        .removeClass("red")
        .html(' <i class="bx bx-check-circle"></i>')
        .prop("disable", false);
    }

    if (urlToredirect != null) {
      window.location.replace(urlToredirect);
    }
  });
});

function changeStatus(refId, cuStatus) {
  var csrfToken = $("#csrf_token").val();
  return $.ajax({
    url: "/updateDefaultLocation",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      refId: refId,
      cuStatus: cuStatus,
    },
    success: function (res) {
      //  return res
    },
  });
}

$.urlParam = function (name) {
  var results = new RegExp("[?&]" + name + "=([^&#]*)").exec(
    window.location.href
  );
  if (results == null) {
    return null;
  } else {
    return results[1] || 0;
  }
};
