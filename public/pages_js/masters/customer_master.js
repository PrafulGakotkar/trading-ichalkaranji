const legType = ["Customer", "Supplier", "Supplier & Customer"];
$(document).on("change", "#ledgerTypeSort", function () {
  let val = $(this).val();
  const filterData = customerJsonData.filter((ele) => {
    return ele.leg_type == val;
  });

  if (val == "all") {
    customerTableLoad(customerJsonData);
  } else {
    customerTableLoad(filterData);
  }
});

$(document).on("input", "#searchName", function () {
  let val = $(this).val().toLowerCase(); // Convert input value to lowercase for case-insensitive search
  const filterData = customerJsonData.filter((ele) => {
    return ele.leg_name.toLowerCase().includes(val) || ele.tlc_con_person.toLowerCase().includes(val) ; // Convert customer name to lowercase and check if it includes the input value
  });
  customerTableLoad(filterData); // Load filtered data into the table
});

function customerTableLoad(filterData) {
  $("#customerTableBody").empty();
  const data = filterData === undefined ? customerJsonData : filterData;
  var output = "";

  $.each(data, function (index, val) {
    let {
      leg_id,
      leg_name,
      leg_status,
      leg_type,
      tlc_address,
      tll_gstin,
      tlc_email,
      tlc_phone,
      tlc_con_person,
    } = val;

    let editBtn = `<button type="button" class="btn btn-sm btn-outline-primary customerUpdate" data-id="${leg_id}"><i class='bx bx-pencil'></i></button>`;
    let enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${leg_id}"><i class='bx bx-check-circle'></i></button>`;
    let dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${leg_id}"><i class='bx bx-x'></i></button>`;
    // let printBtn = `<button type="button" class="btn btn-sm btn-outline-info print" data-id="${leg_id}"><i class='bx bx-printer'></i></button>`;
    let actBtn = leg_status == "1" ? dsBtn : enBtn;
    let access = 4;
    let actionBtn = getActionButtons(access, editBtn, actBtn);
    output += `<tr>
                        <td>${index + 1}</td>
                        <td>${leg_name}</td>
                        <td>${tlc_email}</td>
                        <td>${tlc_con_person}</td>
                        <td>${tlc_phone}</td>
                        <td>${tlc_address}</td>
                        <td>${tll_gstin}</td>
                        <td>${legType[leg_type - 2]}</td>
                  <td>${actionBtn} </td>
                    </tr>`;
  });
  if (!data || data.length === 0) {
    output = `<tr>
    <td colspan="6">No Data</td>
    </tr>`;
  }
  $("#customerTableBody").append(output);
}

$(document).on("click", ".disable, .enable", function () {
  const customerIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 1 : 0;
  changeUsersAccess(customerIdForStatus, acceessStatus);
});

function changeUsersAccess(customerIdForStatus, acceessStatus) {
  return $.ajax({
    url: "/changeCustomerStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      customerIdForStatus: customerIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Status Update", "success");
      customerJsonData = data.customerList;
      customerTableLoad();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}
setupPrintButton("tryBtn", "customerTable");

function setupPrintButton(buttonId, tableId) {
  $("#" + buttonId).click(function () {
    var printContents = $("#" + tableId).prop("outerHTML");
    var originalContents = $("body").html();
    $("body").html(printContents);
    window.print();
    $("body").html(originalContents);
  });
}
