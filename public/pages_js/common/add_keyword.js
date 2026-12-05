let keywordJsonData;

getKeywordDataAjax();
resetForm(
  "#keywordModalForm",
  'button[href="#keywordModal"],a[data-bs-target="#keywordModal"],button[data-bs-target="#keywordModal"]'
);
addSubmitBtn('#keywordModalSubmitBtn', saveBtn)
$(document).on('click', '#tryBtn', function() {
    console.log('btn click');

    $('#keywordModal').modal('close');
})

function getKeywordDataAjax() {
    $.ajax({
        url: '/getListKeywordAndCategoryAjax',
        method: 'post',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        dataType: 'json',
        success: function(data) {
            keywordJsonData = data.keywordList;
            keywordTableLoad(keywordJsonData);
        },
        error: function(xhr) {
            var errorMessage = "Something is wrong, Error Code: " + xhr.status;
            showNotification(errorMessage, 'danger')
            console.error("Error details:", xhr);
        }
    })
}


function checkForKeywordExist() {
  let keyword = $("#keyword_name").val();
  let data = findKeywordInArray(keywordJsonData, keyword);
  console.log(data);

  if (data.length !== 0) {
    let message = "Keyword Already Exist";
    $("#keywordModal").modal("hide");
    showNotification(message, "danger");

    return false;
  }
  return 1;
}

function findKeywordInArray(array, keyword) {
  // Use jQuery's grep function to filter the array
  return $.grep(array, function (item) {
    // Check if any property of the object contains the keyword
    return Object.values(item).some(function (value) {
      return (
        typeof value === "string" &&
        value
          .toLocaleLowerCase()
          .trim() === keyword.toLocaleLowerCase().trim()
      );
    });
  });
}
$("form#keywordModalForm").submit(function (e) {
  e.preventDefault();
  var opt = $(e.originalEvent.submitter).data("id");
  console.log(opt);
  var url = opt === "save" ? "/addKeywordAjax" : "/updateKeywordAjax";
  var formData = $(this).serialize();

  if (opt !== "save") {
    var keywordid = $("#updateKeyword").attr("data-keywordid");
    formData += "&keyword_id=" + keywordid;
  }
  if (checkForKeywordExist()) {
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
        keywordJsonData = data;
        keywordTableLoad();
        $("#keywordModal").modal("hide");
      },
      error: function (xhr) {
        var errorMessage = "Something is wrong, Error Code: " + xhr.status;
        showNotification(errorMessage, "danger");
        console.error("Error details:", xhr);
      },
    });
  }
});
