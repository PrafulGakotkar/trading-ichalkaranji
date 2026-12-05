var spinnerRow =
  "<tr><td colspan='8'><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span></td></tr>";
var spinner =
  "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>";
var editIcon = "<i class='bx bxs-edit'></i>";
const processing = spinner;
menuSaveBtn = `<button type="submit" data-value="save" class="userSubmitBtn btn btn-primary">Save</button>`;
$(document).on("click", ".newUser", function () {
  refreshUserForm();
});

function refreshUserForm() {
  $("form#saveUserForm")[0].reset();
  $("#fromBtnSpan").html(menuSaveBtn);
  $("#userRole,#userGender").select2({
    dropdownParent: $("#userModal"),
  });
  // Set the values after initialization and trigger change event
  $("#userRole").val("").change();
  $("#userGender").val("m").trigger("change");
  $("#TLforEmp").html("");
}
var userListData;
var genderData, shopData, userShopAllocation;
$("form#saveUserForm").submit(function (e) {
  e.preventDefault();
  $(".overlay").removeClass("noneGroup");
  $(".userSubmitBtn").html(processing);
  var formValues = $(this).serialize();
  var subType = $(".userSubmitBtn").attr("data-value");
  var csrfToken = $("#csrf_token").val();
  var loggedUserId = $("#user_id").val();
  if (subType == "save") {
    $.ajax({
      type: "POST",
      url: "saveUserDataAjax",
      data: formValues + "&loggedUserId=" + loggedUserId,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      dataType: "json",
      success: function (data) {
        if (data.status == 200) {
          //get the list of saved data
          userListData = data.userList;
          userShopAllocation = data.userShopAllocation;

          loadUserList();
          refreshUserForm();
          $("#userModal").modal("hide");
        } else {
          $(".userSubmitBtn").html("Save");
        }
        showNotification(data.msg, "info");
        $(".overlay").addClass("noneGroup");
      },
      error: function (xhr) {
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "error"
        );

        $(".userSubmitBtn").html("Save");
        $(".overlay").addClass("noneGroup");
      },
    });
  } else {
    var userId = $(".userSubmitBtn").attr("data-userId");
    $.ajax({
      type: "POST",
      url: "updateUserDataAjax",
      data: formValues + "&userId=" + userId + "&loggedUserId=" + loggedUserId,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      dataType: "json",
      success: function (data) {
        //get the list of saved data
        userListData = data.userList;
        userShopAllocation = data.userShopAllocation;

        loadUserList();
        refreshUserForm();
        $("#userModal").modal("hide");
        showNotification("User Updated", "info");
        $(".overlay").addClass("noneGroup");
      },
      error: function (xhr) {
        showNotification(
          "Something is wrong, Error Code: " + xhr.status + " ",
          "error"
        );
        $(".userSubmitBtn").html("Update");
        $(".overlay").addClass("noneGroup");
      },
    });
  }
});
getListUser();

function getListUser() {
  $("#userListView").html(spinnerRow);
  var csrfToken = $("#csrf_token").val();
  $(".overlay").removeClass("noneGroup");
  $.ajax({
    type: "POST",
    url: "getListOfUserAjax",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      $(".overlay").addClass("noneGroup");
      userListData = data.userList;
      genderData = data.genderListData;
      userRoleData = data.userRole;
      shopData = data.shopData;
      userShopAllocation = data.userShopAllocation;
      loadUserList();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "error"
      );
    },
  });
}
$(document).on("keyup", "#searchUser", function () {
  loadUserList();
});

function loadUserList() {
  $("#userListView").html("");
  var output = "";
  var cnt = 1;
  var userName = $("#searchUser").val();
  if (userName == "") {
    result = userListData;
  } else {
    result = $.grep(userListData, function (el) {
      return el.userFirstName.toLowerCase().indexOf(userName) > -1;
    });
  }

  $.each(result, function (index, val) {
    var editBtn =
      '<button type="button" class="btn-icon btn-primary btn-sm updateUser" data-id="' +
      val.userId +
      '"><i class="fadeIn animated bx bx-message-square-edit"></i></button>';
    var enBtn =
      '<c  type="button" class="btn-menu disable" data-id="' +
      val.userId +
      '" data-user="' +
      val.userFirstName +
      '" value="Dis"><i class="fadeIn animated bx bx-check-circle"></i></c>';
    var dsBtn =
      '<c type="button" class="btn-menu enable" data-id="' +
      val.userId +
      '" data-user="' +
      val.userFirstName +
      '" value="Ena" style="color:red;"><i class="fadeIn animated bx bx-x-circle"></i></c>';
    console.log(val.userStatus);
    var actBtn = val.userStatus == "1" ? enBtn : dsBtn;
    const shopNamesString = getUserShops(
      val.userId,
      shopData,
      userShopAllocation
    );
    var location = val.userRole <= 2 ? "All Shops" : shopNamesString;
    output += `<tr>
                            <td>${cnt}</td>
                            <td>${val.userFirstName}</td>
                            <td>${val.userMobile} / ${val.userEmail}</td>
                            <td>${val.userDOB} </td>
                            <td>${genderData[val.userGender]} </td>
                            <td>${userRoleData[val.userRole]}</td>
                            <td>${val.menuGroupNamesList}</td>
                            <td>${location}</td>
                            <td>${editBtn} ${actBtn}</td>
                        </tr>`;
    cnt++;
  });
  $("#userListView").append(output);
}
const getUserShops = (userId, shopDetails, userShopAllocations) => {
  // Filter user shop allocations by userId
  const userAllocations = userShopAllocations.filter(
    (allocation) => allocation.usm_userId === userId.toString()
  );

  // Extract shop names based on facility IDs
  const shopNames = userAllocations
    .map((allocation) => {
      const shop = shopDetails.find(
        (shop) => shop.compId === allocation.usm_facilityId
      );
      return shop ? shop.compName : null;
    })
    .filter((name) => name !== null); // Remove any null values in case of unmatched facilityId

  // Return comma-separated string of shop names
  return shopNames.join(", ");
};
$(document).on("change", "#userRole", function () {
  var roleType = $(this).val();
  if (roleType) {
    if (roleType <= 2) {
      $("#TLforEmp").html("<br><br>All Locations");
    } else {
      var html = ` <label for="userRole" >Location</label><select class="browser-default select2" name="user_allocated_locations[]" style="width: 100%!important" multiple="" id="user_allocated_locations" required> </select>`;
      $("#TLforEmp").html(html);
      $.each(shopData, function (ind, val) {
        $("#user_allocated_locations").append(
          '<option value="' + val.compId + '">' + val.compName + "</option>"
        );
      });
      $("#user_allocated_locations").select2({
        dropdownParent: $("#userModal"),
      });
    }
  } else {
    $("#TLforEmp").html("<br><br>Please Select User Role First");
  }
});

// Upon click Edit User btn
$(document).on("click", ".updateUser", function () {
  $("form#saveUserForm")[0].reset();
  var userId = $(this).attr("data-id");
  const foundUserData = userListData.find((userDa) => userDa.userId == userId);
  $("#userFirstName").val(foundUserData.userFirstName);
  $("#userMobile").val(foundUserData.userMobile);
  $("#userEmail").val(foundUserData.userEmail);
  $("#userDOB").val(foundUserData.userDOB);

  // Initialize select2 for both elements first
  $("#userRole,#userGender").select2({
    dropdownParent: $("#userModal"),
  });
  // Set the values after initialization and trigger change event
  $(".userRoleToUpdate").val(foundUserData.userRole).change();
  $("#userGender").val(foundUserData.userGender).trigger("change");

  console.log(foundUserData.userRole);

  $("#tlc_address").val(foundUserData.tlc_address);
  $("#tlc_city").val(foundUserData.tlc_city);
  $("#tlc_state").val(foundUserData.tlc_state);
  $("#tlc_pin").val(foundUserData.tlc_pin);
  if (foundUserData.userRole > 2) {
    const userAllocations = userShopAllocation.filter(
      (allocation) => allocation.usm_userId === userId.toString()
    );
    // Extract only the shop (facility) IDs
    const stringArray = userAllocations.map(
      (allocation) => allocation.usm_facilityId
    );
    $("#user_allocated_locations")
      .val(stringArray)
      .select2({
        dropdownParent: $("#userModal"),
      });
  }
  userUpdateBtn = `<button type="submit" data-value="update" class="userSubmitBtn btn btn-primary"  data-userId ="${foundUserData.userId}">Update</button>`;
  $("#fromBtnSpan").html(userUpdateBtn);
  $("#userModal").modal("show");
});

$(document).on("click", ".disable", function () {
  var userId = $(this).attr("data-id");
  var user = $(this).attr("data-user");
  var updatedStatus = 0;
  if (confirm("Do you wan to disable the access to " + user + " ?")) {
    changeStatus(userId, updatedStatus);
  }
});
$(document).on("click", ".enable", function () {
  var userId = $(this).attr("data-id");
  var user = $(this).attr("data-user");
  var updatedStatus = 1;
  if (confirm("Do you wan to enable the access to " + user + " ??")) {
    changeStatus(userId, updatedStatus);
  }
});

function changeStatus(userId, updatedStatus) {
  var csrfToken = $("#csrf_token").val();
  $.ajax({
    url: "/changeUserStatus",
    method: "POST",
    data: {
      userId: userId,
      updatedStatus: updatedStatus,
    },
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      //get the list of saved data
      userListData = data.userList;
      loadUserList();
      refreshUserForm();
      showNotification("User Access Updated", "info");
    },
    error: function (xhr) {
      showNotification(
        "Something is wrong, Error Code: " + xhr.status + " ",
        "error"
      );
    },
  });
} //end of changeStatus function.
