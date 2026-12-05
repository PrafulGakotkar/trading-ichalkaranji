let categoryJsonData;
getcategoryDataAjax();
resetForm(
  "#categoryModalForm",
  'button[href="#categoryModal"],a[data-bs-target="#categoryModal"],button[data-bs-target="#categoryModal"]'
);
addSubmitBtn("#categoryModalSubmitBtn", saveBtn);

function checkForcategoryExist() {
  let category = $("#category_name").val();
  let data = findcategoryInArray(categoryJsonData, category);
  console.log(data);

  if (data.length !== 0) {
    let message = "category Already Exist";
    $("#categoryModal").modal("hide");
    showNotification(message, "danger");

    return false;
  }
  return 1;
}

function findcategoryInArray(array, category) {
  // Use jQuery's grep function to filter the array
  return $.grep(array, function (item) {
    // Check if any property of the object contains the category
    return Object.values(item).some(function (value) {
      return (
        typeof value === "string" &&
        value
          .toLocaleLowerCase()
          .trim() === category.toLocaleLowerCase().trim()
      );
    });
  });
}
$("form#categoryModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  console.log(opt);
  var url = opt === "save" ? "/addCategoryAjax" : "/updateCategoryAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var categoryid = $("#updateFy").attr("data-categoryid");
    formData += "&category_id=" + categoryid;
  }
  if (checkForcategoryExist()) {
    $.ajax({
      url: url,
      data: formData,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        var message = opt === "save" ? "Added" : "Updated";
        showNotification(message, "success");
        categoryJsonData = data.categoryList;
        categoryTableLoad();
        $("#categoryModal").modal("hide");
      },
      error: function (xhr) {
        var errorMessage = "Something is wrong, Error Code: " + xhr.status;
        showNotification(errorMessage, "danger");
        console.error("Error details:", xhr);
      },
    });
  }
});

$(document).on("click", "#tryBtn", function () {
  console.log("btn click");

  $("#categoryModal").modal("close");
});

function getcategoryDataAjax() {
  $.ajax({
    url: "/getListKeywordAndCategoryAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      categoryJsonData = data.categoryList;
      categoryTableLoad(categoryJsonData);
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
}
