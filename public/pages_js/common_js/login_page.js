$(document).ready(function () {
  // Reference to the form
  var form = $("#loginForm");
  var loader = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
  // Add a submit event listener to the form
  form.on("submit", function (e) {
    e.preventDefault(); // Prevent the default form submission
    // Get the CSRF token value
    var csrfToken = $("#csrf_token").val();
    // Serialize the form data
    var formData = form.serialize();
    $(".loginSubmit").html(loader).prop("disabled", true); // disable button
    $.ajax({
      type: "POST",
      url: "loginme",
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      dataType: "json",
      success: function (data) {
        var status = data.status;
        console.log(status);
        if (status === 1) {
          successHtml = `<div class="alert alert-success outline alert-dismissible fade show" role="alert">
                                          <p>  ${data.msg}</p>
                                          <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                                      </div>`;
          $("#msgBar").html(successHtml);
          console.log("1");
          var url_string = window.location.href;
          var url = new URL(url_string);
          var redirect = url.searchParams.get("redirect");
          if (redirect) {
            location.replace(redirect);
          } else {
            location.replace(data.redirect);
          }
        } else if (status == 2) {
          $(".loginSubmit").html("Sign In").prop("disabled", false); // enable button back button
          warnHtml = `<div class="alert alert-warning outline alert-dismissible fade show" role="alert">
                                      <c> ${data.msg}</c>
                                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>`;
          $("#msgBar").html(warnHtml);
          console.log("2");
        } else if (status === 3) {
          $(".loginSubmit").html("Sign In").prop("disabled", false); // enable button back button
          dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                                      <c> ${data.msg}</c>
                                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                                   </div>`;
          $("#msgBar").html(dangerHtml);
          console.log("3");
        }
      },
      error: function (xhr) {
        // Request failed, handle errors here
        // Internet connection error
        dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                                  <c>   No internet connection. Please check your network.</c>
                                  <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>`;
        $("#msgBar").html(dangerHtml);
        $(".loginSubmit").html("Sign In").prop("disabled", false); // enable button back button
      },
    });
  });
});
