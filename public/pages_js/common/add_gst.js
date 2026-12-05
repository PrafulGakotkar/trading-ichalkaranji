$("form#gstModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
    var url = opt === "save" ? "/addGstAjax" : "/updateGstAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var fyId = $("#gstUpdate").attr("data-gstid");
    formData += "&tgl_id=" + fyId;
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
      $("#gstModal").modal("hide");
      var message = opt === "save" ? "Added" : "Updated";
      showNotification(message, "success");
      loadGstList(data);
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
});
