Array.from(document.querySelectorAll("form .auth-pass-inputgroup")).forEach(
  function (s) {
    Array.from(s.querySelectorAll(".password-addon")).forEach(function (t) {
      t.addEventListener("click", function (t) {
        var e = s.querySelector(".password-input");
        "password" === e.type ? (e.type = "text") : (e.type = "password");
      });
    });
  }
);
var password = document.getElementById("password-input"),
  confirm_password = document.getElementById("confirm-password-input");

function validatePassword() {
  confirm_password &&
    (password.value != confirm_password.value
      ? confirm_password.setCustomValidity("Passwords Don't Match")
      : confirm_password.setCustomValidity(""));
}
password.onchange = validatePassword;
confirm_password.onchange = validatePassword;
var myInput = document.getElementById("password-input"),
  letter = document.getElementById("pass-lower"),
  capital = document.getElementById("pass-upper"),
  number = document.getElementById("pass-number"),
  length = document.getElementById("pass-length");
(myInput.onfocus = function () {
  document.getElementById("password-contain").style.display = "block";
}),
  (myInput.onblur = function () {
    document.getElementById("password-contain").style.display = "none";
  }),
  (myInput.onkeyup = function () {
    myInput.value.match(/[a-z]/g)
      ? (letter.classList.remove("invalid"), letter.classList.add("valid"))
      : (letter.classList.remove("valid"), letter.classList.add("invalid")),
      myInput.value.match(/[A-Z]/g)
        ? (capital.classList.remove("invalid"), capital.classList.add("valid"))
        : (capital.classList.remove("valid"), capital.classList.add("invalid"));
    myInput.value.match(/[0-9]/g)
      ? (number.classList.remove("invalid"), number.classList.add("valid"))
      : (number.classList.remove("valid"), number.classList.add("invalid")),
      8 <= myInput.value.length
        ? (length.classList.remove("invalid"), length.classList.add("valid"))
        : (length.classList.remove("valid"), length.classList.add("invalid"));
  });
var loader = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
$("form#resetForm").submit(function (e) {
  e.preventDefault();
  var tokenno, userid;
  // get the current URL
  let currentURL = window.location.href;
  // split the URL by "?"
  let urlParts = currentURL.split("?");
  // check if there are any query parameters
  if (urlParts.length > 1) {
    // split the query parameters by "&"
    let queryParts = urlParts[1].split("&");
    // iterate over the query parameters
    for (let i = 0; i < queryParts.length; i++) {
      // split the query parameter by "="
      let parameterParts = queryParts[i].split("=");
      let paramName = parameterParts[0];
      let paramValue = parameterParts[1];
      // check if the parameter name is "tokenno"
      if (paramName === "tokenno") {
        // set the value of tokenno to a variable
        tokenno = paramValue;
      }
      // check if the parameter name is "userid"
      if (paramName === "userid") {
        // set the value of userid to a variable
        userid = paramValue;
      }
    }
  }
  var formData =
    $(this).serialize() + "&tokenNo=" + tokenno + "&tokeuseridnNo=" + userid;
  changePassword(formData);
});

function changePassword(formData) {
  $("#btnResetPass").html(loader).prop("disabled", true);
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/resetPasswordWithToken",
    method: "post",
    data: formData,
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      console.log(data);
      if (data.status == 1) {
        successHtml = `
    <div class="card-alert card green lighten-5">
        <div class="card-content green-text">
            <p>   ${data.msg}</p>
        </div>
    </div>`;
        $("#resetForm").html(successHtml);
        location.replace(data.redirect);
      } else {
        dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                      <p> ${data.msg}</p>
                      <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                 </div>`;
        $("#responseMsg").html(dangerHtml);
        $("#btnResetPass").html("Reset Password").prop("disabled", false); // enable button back button
      }
    },
    error: function (xhr) {
      if (xhr.status === 0) {
        // Internet connection error
        dangerHtml = `<div class="alert alert-danger outline alert-dismissible fade show" role="alert">
                    <p>   No internet connection. Please check your network.</p>
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                 </div>`;

        $("#responseMsg").html(dangerHtml);
      }
      $("#btnResetPass").html("Reset Password").prop("disabled", false); // enable button back button
    },
  });
}
$(document).on("click", ".password-addon", function () {
  $(this).find("span").toggleClass("lock-open lock-alt");
});
