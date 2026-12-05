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
$(function () {
  const processing =
    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
  $("#resetForm").submit(function (e) {
    e.preventDefault();
    var formValues = $(this).serialize();
    var csrfToken = $("#csrf_token").val();
    var user_id = $("#user_id").val();
    $("#btnResetPass").html(processing);
    $.ajax({
      url: "/changedPassword",
      data: formValues + "&user_id=" + user_id,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        console.log(data.msg);
        if (data.msg == "Password Changed") {
          showNotification(data.msg, "success");
          $("form#resetForm")[0].reset();
        } else {
          console.log(data.msg);
          showNotification(data.msg, "danger");
        }
        $("#btnResetPass").html("Reset Password");
      },
      error: function (xhr) {
        $("#btnResetPass").html("Reset Password");
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "danger"
        );
      },
    });
  });
});
$(document).on("click", ".password-addon", function () {
  $(this).find("span").toggleClass("lock-open lock-alt");
});
