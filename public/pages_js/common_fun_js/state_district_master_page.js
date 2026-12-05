$(document).ready(function () {
  var spinner = `<div class="loader-box"><div class="loader-8"></div></div>`;
  var csrfToken = $("#csrf_token").val();
  var accessType = $("#user_mapped_excess").val();
  //Define Required Variable
  var allStateJsonList;
  // Get All List Data
  getAllStateData();

  function getAllStateData() {
    $("#stateListView").html(spinner);
    $("#districtListView").html(spinner);
    $("#tahasilListView").html(spinner);
    $.ajax({
      url: "/getAllStateData",
      method: "post",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      dataType: "json",
      success: function (data) {
        allStateJsonList = data.stateData;
        loadSateList();
      },
      error: function (xhr) {
        $(".overlay").addClass("noneGroup");
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "danger"
        );
      },
    });
  }
  // Open Modal for New Data Entry
  // Modal To Open
  $(document).on("click", ".newEntry", function () {
    var type = $(this).attr("data-load-modal");
    var capType = capitalize(type);
    var addBtn =
      ' <button type="submit" class="btn btn-primary btn-small btnSubmit' +
      capType +
      '" data-submission="save">Add</button>';
    $("form#" + type + "Form")[0].reset();
    $("#" + type + "SubmitBtnDiv").html(addBtn);
    if (stateId) {
      $("#district_state_tahasil").val(stateId).change();
      if (districtId) {
        $("#tahasil_district").val(districtId).change();
      }
    }

    $("#" + type + "Modal").modal("show");
  });

  $(document).on("submit", "form", function (e) {
    e.preventDefault();
    var form = $(this);
    var formId = form.attr("id");
    // var type = formId.replace('Form', '');
    var type = capitalize(formId.replace("Form", ""));
    var formData = form.serialize();
    $(".btnSubmit" + type)
      .html(spinner)
      .prop("disabled", true);
    var submissionType = $(".btnSubmit" + type).attr("data-submission");
    var urlTo =
      submissionType == "save"
        ? "/addNew" + type + "DataAjax"
        : "/update" + type + "DataAjax";
    var fromDataFinal =
      submissionType == "save"
        ? formData
        : formData + "&id=" + $(".btnSubmit" + type).attr("data-id");
    console.log($(".btnSubmit" + type).attr("data-submission"));
    $.ajax({
      url: urlTo, // Make sure your endpoint matches this format
      data: fromDataFinal,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        showNotification(data.msg, "success");
        $("#" + decapitalize(type) + "Modal").modal("hide");
        allStateJsonList = data.stateData;
        loadSateList();
      },
      error: function (xhr) {
        $(".btnSubmit" + type)
          .html("Add")
          .prop("disabled", false);
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "danger"
        );
      },
    });
  });

  function capitalize(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
  }

  function decapitalize(string) {
    return string.charAt(0).toLowerCase() + string.slice(1);
  }
  var stateId, districtId, tahasilId;
  $(document).on("click", ".stateCard", function () {
    stateId = $(this).attr("aria-controls");
    districtId = "";
    tahasilId = "";
    loadSateList();
  });
  $(document).on("click", ".districtCard", function () {
    districtId = $(this).attr("aria-controls");
    tahasilId = "";
    loadSateList();
  });
  $(document).on("click", ".tahasilCard", function () {
    tahasilId = $(this).attr("aria-controls");
    loadSateList();
  });

  function loadSateList() {
    $("#stateListView").html("");
    $("#districtListView").html("");
    $("#tahasilListView").html("");
    var stateOutput = "";
    var stateOptionForDistrict = "";
    var districtOutput = "";
    var tahasilOutput = "";
    stateDataArray = [
      ...new Map(allStateJsonList.map((item) => [item.stateId, item])).values(),
    ];
    districtDataArray = [
      ...new Map(
        allStateJsonList.map((item) => [item.district_id, item])
      ).values(),
    ];
    $.each(stateDataArray, function (index, val) {
      var deleteBtn = `<i class="bx bx-trash deleteState" title="Delete" data-stateId="${val.stateId}"></i>`;
      var editBtn = `<i class="bx bx-message-square-edit editState" title="Edit" data-stateId="${val.stateId}"></i>`;
      var actionBtn =
        accessType >= 4
          ? editBtn + " " + deleteBtn
          : accessType >= 3
          ? editBtn
          : "";
      stateOutput += `<div style="padding:1px;"><a class="edit-title stateCard stateCard${val.stateId} tile-view btn-light" id="${val.stateId}-tile" aria-controls="${val.stateId}">${val.state_name} <span style="float:right;">${actionBtn} <span></a></div>`;
      stateOptionForDistrict += `<option value="${val.stateId}">${val.state_name}</option>`;
    });
    $("#stateListView").append(stateOutput);
    $("#district_state").html(stateOptionForDistrict);
    $("#district_state_tahasil").html(stateOptionForDistrict);
    $(".stateCard").removeClass("btn-info").addClass("btn-light");
    $(".stateCard" + stateId)
      .removeClass("btn-light")
      .addClass("btn-info");
    if (stateId) {
      console.log(districtDataArray);
      $.each(districtDataArray, function (index, val) {
        if (val.district_state == stateId) {
          var deleteBtn = `<i class="bx bx-trash deleteDistrict" title="Delete" data-districtId="${val.district_id}"></i>`;
          var editBtn = `<i class="bx bx-message-square-edit editDistrict" title="Edit" data-districtId="${val.district_id}"></i>`;
          var actionBtn =
            accessType >= 4
              ? editBtn + " " + deleteBtn
              : accessType >= 3
              ? editBtn
              : "";
          districtOutput += `<div style="padding:1px;"><a class="edit-title districtCard districtCard${val.district_id} tile-view btn-light" id="${val.district_id}-tile" aria-controls="${val.district_id}">${val.district_name} <span style="float:right;">${actionBtn} <span></a></div>`;
        }
      });
      $("#districtListView").append(districtOutput);
      $(".districtCard").removeClass("btn-info").addClass("btn-light");
      if (districtId) {
        $(".districtCard" + districtId)
          .removeClass("btn-light")
          .addClass("btn-info");
      }
    } else {
      $("#districtListView").html("<div>Please Select State</div>");
    }
    if (districtId) {
      $.each(allStateJsonList, function (index, val) {
        if (val.district_id == districtId && val.tahasil_id != null) {
          var deleteBtn = `<i class="bx bx-trash deleteTahasil" title="Delete" data-tahasilId="${val.tahasil_id}"></i>`;
          var editBtn = `<i class="bx bx-message-square-edit editTahasil" title="Edit" data-tahasilId="${val.tahasil_id}"></i>`;
          var actionBtn =
            accessType >= 4
              ? editBtn + " " + deleteBtn
              : accessType >= 3
              ? editBtn
              : "";
          tahasilOutput += `<div style="padding:1px;"><a class="edit-title tahasilCard tahasilCard${val.tahasil_id} tile-view btn-light" id="${val.tahasil_id}-tile" aria-controls="${val.tahasil_id}">${val.tahasil_name} <span style="float:right;">${actionBtn}<span></a></div>`;
        }
      });
      $("#tahasilListView").append(tahasilOutput);
      $(".tahasilCard").removeClass("btn-info").addClass("btn-light");
      if (tahasilId) {
        $(".tahasilCard" + tahasilId)
          .removeClass("btn-light")
          .addClass("btn-info");
      }
    } else {
      $("#tahasilListView").html("<div>Please Select District</div>");
    }
    appendDistrictOption();
  }

  $(document).on("change", "#district_state_tahasil", function () {
    appendDistrictOption();
  });

  function appendDistrictOption() {
    var district_state_tahasil = $("#district_state_tahasil").val();
    var districtOptionForTahasil = "";
    var cnt = 1;
    $.each(districtDataArray, function (index, val) {
      if (
        val.district_state == district_state_tahasil &&
        val.district_id != null
      ) {
        districtOptionForTahasil += `<option value="${val.district_id}">${val.district_name}</option>`;
        cnt++;
      }
    });
    if (cnt == 1) {
      districtOptionForTahasil += `<option value="">No District Added to Selected State</option>`;
    }
    $("#tahasil_district").html(districtOptionForTahasil);
  }

  function openUpdatedModal(type, id) {
    var capType = capitalize(type);
    var updateBtn =
      ' <button type="submit" class="btn btn-primary btn-small btnSubmit' +
      capType +
      '" data-submission="update" data-id="' +
      id +
      '">Update</button>';
    $("#" + type + "SubmitBtnDiv").html(updateBtn);
    $("#" + type + "Modal").modal("show");
  }
  $(document).on("click", ".editState", function () {
    stateToEdit = $(this).attr("data-stateId");
    const foundData = allStateJsonList.find(
      (ListData) => ListData.stateId == stateToEdit
    );
    $("#state_name").val(foundData.state_name);
    $("#state_code").val(foundData.state_code);
    $("#state_alpha").val(foundData.state_alpha);
    var type = "state";
    openUpdatedModal(type, stateToEdit);
  });

  $(document).on("click", ".deleteState", function () {
    stateToDelete = $(this).attr("data-stateId");
    if (confirm("Do you want to delete State?")) {
      deleteRequest("deleteStateAjax", stateToDelete);
    }
  });
  $(document).on("click", ".editDistrict", function () {
    districtToEdit = $(this).attr("data-districtId");
    const foundData = allStateJsonList.find(
      (ListData) => ListData.district_id == districtToEdit
    );
    $("#district_name").val(foundData.district_name);
    $("#district_code").val(foundData.district_code);
    $("#district_state").val(foundData.district_state).change();
    var type = "district";
    openUpdatedModal(type, districtToEdit);
  });
  $(document).on("click", ".deleteDistrict", function () {
    districtToDelete = $(this).attr("data-districtId");
    if (confirm("Do you want to delete District?")) {
      deleteRequest("deleteDistrictAjax", districtToDelete);
    }
  });
  $(document).on("click", ".editTahasil", function () {
    tahasilToEdit = $(this).attr("data-tahasilId");
    const foundData = allStateJsonList.find(
      (ListData) => ListData.tahasil_id == tahasilToEdit
    );
    $("#tahasil_name").val(foundData.tahasil_name);
    $("#district_state_tahasil").val(foundData.district_state).change();
    $("#tahasil_district").val(foundData.district_id).change();
    var type = "tahasil";
    openUpdatedModal(type, tahasilToEdit);
  });
  $(document).on("click", ".deleteTahasil", function () {
    tahasilToDelete = $(this).attr("data-tahasilId");
    if (confirm("Do you want to delete Tahasil?")) {
      deleteRequest("deleteTahasilAjax", tahasilToDelete);
    }
  });

  function deleteRequest(url, stateToDelete) {
    $.ajax({
      url: url, // Make sure your endpoint matches this format
      data: {
        id: stateToDelete,
      },
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      method: "post",
      dataType: "json",
      success: function (data) {
        showNotification(data.msg, "success");
        allStateJsonList = data.stateData;
        loadSateList();
      },
      error: function (xhr) {
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "danger"
        );
      },
    });
  }
});
