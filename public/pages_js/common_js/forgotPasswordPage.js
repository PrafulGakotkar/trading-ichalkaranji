var loader = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
$("form#forgotPassReqForm").submit(function (e) {
  e.preventDefault();
  var csrfToken = $("#csrf_token").val();
  var email = $("#email_id").val();
  $("#btnResetLink").html(loader).prop("disabled", true);
  $.ajax({
    url: "/forgotPasswordAjax",
    data: {
      email: email,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    method: "post",
    dataType: "json",
    success: function (data) {
      if (data.status == 2) {
        dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                    <c> ${data.msg}</c>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
        $("#failMsg").html(dangerHtml);
        $("#btnResetLink").html("Submit").prop("disabled", false); // enable button back button
      } else {
        successHtml = `<div class="alert alert-success outline alert-dismissible fade show" role="alert">
                    <c>  ${data.msg}</c>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
        $("#successMsg").html(successHtml);
        // window.location.replace('login');
      }
    },
    error: function (xhr) {
      $("#btnResetLink").html("Send Reset Link").prop("disabled", false); // enable button back button
      if (xhr.status === 0) {
        // Internet connection error
        dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                    <c>   No internet connection. Please check your network.</c>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                 </div>`;
        $("#failMsg").html(dangerHtml);
      }
    },
  });
});
