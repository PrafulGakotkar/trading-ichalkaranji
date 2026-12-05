var csrfToken = $("#csrf_token").val();
// const accessType = $('#user_mapped_excess').val();
var accessType = 4;
var loggedUserId = $("#user_id").val();
var loggedShopId = $("#labId").val();
var saveBtn = ` <button type="submit" data-id="save" class="btn btn-primary">Submit</button>`;
var today = new Date().toISOString().split("T")[0];

function addSubmitBtn(pos, btn) {
  $(pos).empty().html(btn);
}

function setupPrintButton(buttonId, tableId) {
  $("#" + buttonId).click(function () {
    var printContents = $("#" + tableId).prop("outerHTML");
    var originalContents = $("body").html();
    $("body").html(printContents);
    window.print();
    $("body").html(originalContents);
  });
}

function getActionButtons(accessType, editBtn, deleteBtn, printBtn = "") {
  if (accessType >= 4) {
    return `${editBtn} ${deleteBtn} ${printBtn}`;
  } else if (accessType >= 3) {
    return `${editBtn} ${printBtn}`;
  } else if (accessType >= 1) {
    return printBtn;
  } else {
    return "-";
  }
}

function loadSelectConst(selectEle, data, text, id) {
  var $select = id ? $("#" + id) : $("select[name='" + selectEle + "']");
  $select.empty();
  $select.append(
    $("<option></option>")
      .attr("value", "")
      .text(text)
      .attr("selected", "selected")
  );
  $.each(data, function (key, value) {
    $select.append($("<option></option>").attr("value", key).text(value));
  });
}

function loadSelect(selectEle, data, optVal, optText, text, id) {
  var $select = id ? $("#" + id) : $("select[name='" + selectEle + "']");
  $select.empty();
  // $select.attr("placeholder",text)
  $select.append(
    $("<option></option>")
      .attr("value", "")
      .text(text)
      .attr("selected", "selected")
  );
  $.each(data, function (index, item) {
    $select.append(
      $("<option></option>").attr("value", item[optVal]).text(item[optText])
    );
  });
}

function resetForm(formId, onBtn) {
  $(onBtn).click(function () {
    $(formId)[0].reset();
    addSubmitBtn(extractOtherText(formId) + "SubmitBtn", saveBtn);
  });
}
function extractOtherText(inputString) {
  // Define the regular expression to match everything except "Form"
  var regex = /(.*?)(Form)/;

  // Use the replace method to remove "Form" from the input string
  var result = inputString.replace(regex, "$1");

  // Return the result
  return result;
}

// Example usage
var inputString = "#unitModalForm";
var extractedText = extractOtherText(inputString);

function convertDateFormat(dateString) {
  // Split the date string into an array [YYYY, MM, DD]
  var dateParts = dateString.split("-");
  // Rearrange the array elements to [DD, MM, YYYY]
  var formattedDate = dateParts[2] + "-" + dateParts[1] + "-" + dateParts[0];
  return formattedDate;
}

function addLeadingZero(num) {
  if (num !== null && typeof num === 'object') {
    var code = num.item_code;
    if (code !== undefined && code !== null && String(code).trim() !== '') {
      return String(code);
    }
    num = num.item_id;
  }
  return 'ST/' + num;
}

/** Prefer stored item_code; fallback ST/{item_id} for gradual screen migration. */
function itemCodeDisplay(itemOrId, maybeId) {
  if (itemOrId !== null && typeof itemOrId === "object") {
    var code = itemOrId.item_code;
    var id = itemOrId.item_id;
    if (code !== undefined && code !== null && String(code).trim() !== "") {
      return String(code);
    }
    return addLeadingZero(id);
  }
  if (maybeId !== undefined && maybeId !== null && String(itemOrId || "").trim() !== "") {
    return String(itemOrId);
  }
  return addLeadingZero(itemOrId);
}
function loadBtn(selector, btnText, enable) {
  var button = $(selector);
  if (enable) {
    button.html(btnText).prop("disabled", false);
  } else {
    button
      .html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
      )
      .prop("disabled", true);
  }
}

/**
 * Bootstrap 5 jQuery modal bridge + nested modal stacking.
 * Open child with .nested-modal-open (no data-bs-toggle) so parent stays open.
 * Child gets higher z-index + its own backdrop; page scroll unlocks when all close.
 */
(function initModalHelpersAndNesting() {
  var BASE_Z = 1060;
  var STEP = 20;

  if (window.jQuery && !jQuery.fn.modal) {
    jQuery.fn.modal = function (action) {
      return this.each(function () {
        if (typeof bootstrap === "undefined" || !bootstrap.Modal) {
          return;
        }
        var inst = bootstrap.Modal.getOrCreateInstance(this);
        if (action === "show") {
          inst.show();
        } else if (action === "hide" || action === "close") {
          inst.hide();
        } else if (action === "toggle") {
          inst.toggle();
        }
      });
    };
  }

  if (!document.getElementById("nested-modal-stack-style")) {
    var style = document.createElement("style");
    style.id = "nested-modal-stack-style";
    style.textContent = ".modal-backdrop.modal-stack{opacity:.5;}";
    document.head.appendChild(style);
  }

  function openModalCount() {
    return document.querySelectorAll(".modal.show").length;
  }

  function applyZ(el, z) {
    el.style.setProperty("z-index", String(z), "important");
    el.style.setProperty("--bs-modal-zindex", String(z));
  }

  function clearZ(el) {
    el.style.removeProperty("z-index");
    el.style.removeProperty("--bs-modal-zindex");
    delete el.dataset.stackZ;
  }

  function placeTopBackdrop(modalZ) {
    var backs = document.querySelectorAll(".modal-backdrop");
    if (!backs.length) {
      return;
    }
    backs.forEach(function (back, i) {
      var z = BASE_Z + i * STEP - 10;
      back.style.setProperty("z-index", String(z), "important");
      back.classList.add("modal-stack");
    });
    backs[backs.length - 1].style.setProperty(
      "z-index",
      String(modalZ - 10),
      "important"
    );
  }

  function unlockBodyIfIdle() {
    if (openModalCount() > 0) {
      document.body.classList.add("modal-open");
      document.body.style.overflow = "hidden";
      return;
    }
    document.querySelectorAll(".modal-backdrop").forEach(function (b) {
      b.remove();
    });
    document.body.classList.remove("modal-open");
    document.body.style.overflow = "";
    document.body.style.paddingRight = "";
  }

  $(document).on("click", ".nested-modal-open", function (e) {
    e.preventDefault();
    e.stopPropagation();
    var target =
      $(this).attr("data-bs-target") ||
      ($(this).attr("href") && $(this).attr("href").charAt(0) === "#"
        ? $(this).attr("href")
        : null);
    if (!target || typeof bootstrap === "undefined" || !bootstrap.Modal) {
      return;
    }
    var el = document.querySelector(target);
    if (!el) {
      return;
    }
    bootstrap.Modal.getOrCreateInstance(el).show();
  });

  $(document).on("show.bs.modal", ".modal", function () {
    // At this point current modal does not have .show yet → count = parents open.
    var z = BASE_Z + openModalCount() * STEP;
    this.dataset.stackZ = String(z);
    applyZ(this, z);
  });

  $(document).on("shown.bs.modal", ".modal", function () {
    var z = parseInt(this.dataset.stackZ || String(BASE_Z), 10);
    applyZ(this, z);
    placeTopBackdrop(z);
    document.body.classList.add("modal-open");
    document.body.style.overflow = "hidden";
    setTimeout(function () {
      placeTopBackdrop(z);
    }, 0);
  });

  $(document).on("hidden.bs.modal", ".modal", function () {
    clearZ(this);
    unlockBodyIfIdle();
    // Re-stack remaining open modal + its backdrop.
    var stillOpen = document.querySelectorAll(".modal.show");
    if (stillOpen.length) {
      stillOpen.forEach(function (el, i) {
        var z = BASE_Z + i * STEP;
        el.dataset.stackZ = String(z);
        applyZ(el, z);
      });
      var top = stillOpen[stillOpen.length - 1];
      placeTopBackdrop(parseInt(top.dataset.stackZ || String(BASE_Z), 10));
      document.body.classList.add("modal-open");
      document.body.style.overflow = "hidden";
    }
  });
})();

