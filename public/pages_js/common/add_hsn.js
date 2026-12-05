$("form#hsnModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  var url = opt === "save" ? "/addHsnAjax" : "/updateHsnAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var fyId = $("#hsnUpdate").attr("data-hsnid");
    formData += "&thl_hsn_id=" + fyId;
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
      $("#hsnModal").modal("hide");
      var message = opt === "save" ? "Added" : "Updated";
      showNotification(message, "success");
      loadHsnList(data);
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status,
        "danger"
      );
    },
  });
});
