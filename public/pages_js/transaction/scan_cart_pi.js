/* Scan-to-Cart Proforma Invoice */
var scanCartId = 0;
var scanCartGroups = [];
var scanCartRolls = [];
var scanCartScanner = null;
var scanCartBusy = false;
var scanCartPauseUntil = 0;
var lastCreatedProformaId = 0;
var scanCartReady = false;

function scanCartPost(url, data) {
  data = data || {};
  data.labId = data.labId || $("#labId").val();
  data.loggedUserId = data.loggedUserId || $("#user_id").val();
  data.cartId = data.cartId || scanCartId;
  return $.ajax({
    url: url,
    method: "POST",
    headers: { "X-CSRF-TOKEN": csrfToken },
    data: data,
    dataType: "json",
  });
}

function scanCartHeaderPayload() {
  return {
    cartId: scanCartId,
    profo_tnx_type: $("#profo_tnx_type").val(),
    profo_date: $("#profo_date").val(),
    profo_ref_doc: $("#profo_ref_doc").val(),
    profo_ref_date: $("#profo_ref_date").val(),
    profo_supplier: $("#profo_supplier").val(),
    profo_delivery: $("#profo_delivery").val(),
    profo_agent: $("#profo_agent").val(),
    profo_pay_term: $("#profo_pay_term").val(),
    profo_term_days: $("#profo_term_days").val(),
    profo_trans_on: $("#profo_trans_on").val(),
    profo_trans_by: $("#profo_trans_by").val(),
    profo_trans_mode: $("#profo_trans_mode").val(),
    profo_remark: $("#profo_remark").val(),
    profo_discount_per: $("#profo_discount_per").val(),
    profo_discount_amt: $("#profo_discount_amt").val(),
    profo_gst_per: $("#profo_gst_per").val(),
    profo_frieght: $("#profo_frieght").val(),
    profo_additional: $("#profo_additional").val(),
    profo_round_status: $("#profo_round_status").is(":checked") ? 1 : 0,
  };
}

function itemCodeLabel(row) {
  if (typeof itemCodeDisplay === "function") {
    return itemCodeDisplay(row);
  }
  return row.item_code || ("ST/" + (row.item_id || ""));
}

function renderLastScan(roll) {
  if (!roll) {
    $("#lastScanCard").html(
      '<div class="scan-empty"><i class="bx bx-scan"></i>Scan a roll to add it to the cart.</div>'
    );
    return;
  }
  var img = "";
  if (roll.item_imgs) {
    var first = String(roll.item_imgs).split(",")[0];
    img =
      '<img src="app-assets/uploads/itemImgs/' +
      $.trim(first) +
      '" alt="" class="rounded border" style="width:72px;height:72px;object-fit:cover;">';
  }
  $("#lastScanCard").html(
    '<div class="d-flex gap-3 align-items-start p-3">' +
      img +
      '<div class="flex-grow-1">' +
      '<div class="fw-semibold">' +
      (roll.roll_no || "") +
      "</div>" +
      '<div class="small text-muted">' +
      itemCodeLabel(roll) +
      " · " +
      (roll.item_name || "") +
      (roll.item_color ? " · " + roll.item_color : "") +
      "</div>" +
      "<div class=\"small\">Qty: <b>" +
      (roll.roll_qty != null ? roll.roll_qty : roll.qty) +
      " " +
      (roll.uni_code || "") +
      "</b>" +
      (roll.roll_location ? " · Loc: " + roll.roll_location : "") +
      "</div>" +
      '<div class="badge bg-warning text-dark mt-1">Held</div>' +
      "</div></div>"
  );
}

function renderCartTable(groups, rolls) {
  scanCartGroups = groups || [];
  scanCartRolls = rolls || [];
  $("#cartPcsCount").text(scanCartRolls.length);
  var totalQty = 0;
  scanCartRolls.forEach(function (r) {
    totalQty += parseFloat(r.qty || r.roll_qty || 0);
  });
  $("#cartQtyTotal").text(totalQty.toFixed(3));

  var tbody = $("#cartTableBody");
  tbody.empty();
  if (!scanCartGroups.length) {
    tbody.append('<tr><td colspan="5" class="text-center text-muted">Cart is empty</td></tr>');
    $("#reviewRatesBody").empty().append('<tr><td colspan="5" class="text-center text-muted">No items</td></tr>');
    return;
  }

  scanCartGroups.forEach(function (g) {
    tbody.append(
      '<tr class="table-light"><td colspan="5"><b>' +
        (g.item_code || "") +
        "</b> " +
        (g.item_name || "") +
        (g.item_color ? " (" + g.item_color + ")" : "") +
        " · " +
        g.pcs +
        " pcs · Qty " +
        parseFloat(g.qty || 0).toFixed(3) +
        " " +
        (g.uni_code || "") +
        "</td></tr>"
    );
    (g.rolls || []).forEach(function (r) {
      tbody.append(
        "<tr>" +
          "<td>" +
          (r.roll_no || "") +
          "</td>" +
          "<td>" +
          (r.item_color || "-") +
          "</td>" +
          "<td>" +
          parseFloat(r.qty || 0).toFixed(3) +
          " " +
          (r.uni_code || "") +
          "</td>" +
          "<td>" +
          (r.roll_location || "-") +
          "</td>" +
          '<td><button type="button" class="btn btn-sm btn-outline-danger px-2 scanCartRemoveBtn" data-roll-id="' +
          r.roll_id +
          '">&times;</button></td>' +
          "</tr>"
      );
    });
  });

  var ratesBody = $("#reviewRatesBody");
  ratesBody.empty();
  scanCartGroups.forEach(function (g) {
    var rate = parseFloat(g.rate || 0);
    var amt = rate * parseFloat(g.qty || 0);
    ratesBody.append(
      "<tr>" +
        "<td>" +
        (g.item_code || "") +
        "<br><small>" +
        (g.item_name || "") +
        "</small></td>" +
        "<td>" +
        g.pcs +
        "</td>" +
        "<td>" +
        parseFloat(g.qty || 0).toFixed(3) +
        " " +
        (g.uni_code || "") +
        "</td>" +
        '<td><input type="number" step="0.01" min="0" class="form-control form-control-sm scanCartRateInput" data-item-id="' +
        g.item_id +
        '" value="' +
        rate +
        '"></td>' +
        '<td class="scanCartLineAmt" data-item-id="' +
        g.item_id +
        '">' +
        amt.toFixed(2) +
        "</td>" +
        "</tr>"
    );
  });
  recalcScanCartTotals();
}

function collectItemRates() {
  var rates = {};
  $(".scanCartRateInput").each(function () {
    var itemId = $(this).attr("data-item-id");
    rates[itemId] = parseFloat($(this).val() || 0);
  });
  return rates;
}

function recalcScanCartTotals() {
  var itemTotal = 0;
  scanCartGroups.forEach(function (g) {
    var rateInput = $('.scanCartRateInput[data-item-id="' + g.item_id + '"]');
    var rate = rateInput.length ? parseFloat(rateInput.val() || 0) : parseFloat(g.rate || 0);
    var amt = rate * parseFloat(g.qty || 0);
    $('.scanCartLineAmt[data-item-id="' + g.item_id + '"]').text(amt.toFixed(2));
    itemTotal += amt;
  });
  var discPer = parseFloat($("#profo_discount_per").val() || 0);
  var discAmt = parseFloat($("#profo_discount_amt").val() || 0);
  if (discPer > 0 && (!$("#profo_discount_amt").data("manual") || discAmt <= 0)) {
    discAmt = Math.round((itemTotal * discPer) / 100 * 100) / 100;
    $("#profo_discount_amt").val(discAmt);
  }
  var net = itemTotal - discAmt;
  var gstPer = parseFloat($("#profo_gst_per").val() || 0);
  var gstAmt = gstPer > 0 ? Math.round((net * gstPer) / 100 * 100) / 100 : 0;
  var freight = parseFloat($("#profo_frieght").val() || 0);
  var additional = parseFloat($("#profo_additional").val() || 0);
  var grand = net + gstAmt + freight + additional;
  if ($("#profo_round_status").is(":checked")) {
    grand = Math.round(grand);
  }
  $("#scanCartItemTotal").text(itemTotal.toFixed(2));
  $("#scanCartGrandTotal").text(grand.toFixed(2));
}

function applyCartToForm(cart) {
  if (!cart) return;
  // Always write fields so a fresh cart after convert does not keep old trail values
  if (cart.profo_tnx_type) {
    $("#profo_tnx_type").val(cart.profo_tnx_type).trigger("change");
  }
  $("#profo_date").val(cart.profo_date || "");
  $("#profo_ref_doc").val(cart.profo_ref_doc || "");
  $("#profo_ref_date").val(cart.profo_ref_date || "");
  $("#profo_supplier").val(cart.profo_supplier || "").trigger("change");
  $("#profo_delivery").val(cart.profo_delivery || "").trigger("change");
  $("#profo_agent").val(cart.profo_agent || "").trigger("change");
  $("#profo_pay_term").val(cart.profo_pay_term || 1).trigger("change");
  $("#profo_term_days").val(cart.profo_term_days || "");
  $("#profo_trans_on").val(cart.profo_trans_on || 1);
  $("#profo_trans_by").val(cart.profo_trans_by || "").trigger("change");
  $("#profo_trans_mode").val(cart.profo_trans_mode || "").trigger("change");
  $("#profo_remark").val(cart.profo_remark || "");
  $("#profo_discount_per").val(cart.profo_discount_per != null ? cart.profo_discount_per : 0);
  $("#profo_discount_amt").val(cart.profo_discount_amt != null ? cart.profo_discount_amt : 0).removeData("manual");
  $("#profo_gst_per").val(cart.profo_gst_per != null ? cart.profo_gst_per : 0);
  $("#profo_frieght").val(cart.profo_frieght != null ? cart.profo_frieght : 0);
  $("#profo_additional").val(cart.profo_additional != null ? cart.profo_additional : 0);
  $("#profo_round_status").prop("checked", parseInt(cart.profo_round_status || 0, 10) === 1);
  recalcScanCartTotals();
  updateScanClientChip();
}

function setScanCamStatus(text, ok) {
  $("#scanCamStatus").text(text || "Camera");
  $("#scanCamDot").toggleClass("off", !ok);
  $("#scanStage").toggleClass("no-cam", !ok);
}

function stopScanCartCamera() {
  try {
    if (scanCartScanner) {
      scanCartScanner.clear();
    }
  } catch (e) {}
  scanCartScanner = null;
  $("#scanCartReaderWrap").html(
    '<div class="scan-frame"><span></span></div>' +
      '<div class="scan-laser"></div>' +
      '<div id="scanCartReader"></div>'
  );
  setScanCamStatus("Camera stopped", false);
}

function initScanCart(opts) {
  opts = opts || {};
  scanCartReady = false;
  var payload = {};
  if (opts.cartId) payload.cartId = opts.cartId;
  if (opts.forceNew) payload.forceNew = 1;
  return scanCartPost("scanCartGetOrCreateAjax", payload)
    .done(function (data) {
      if (data.status !== 200) {
        showNotification(data.msg || "Unable to open cart", "error");
        return;
      }
      scanCartId = data.cart.cart_id;
      scanCartReady = true;
      $("#scanCartIdLabel").text(scanCartId);
      applyCartToForm(data.cart);
      renderCartTable(data.groups, data.rolls);
      if (data.rolls && data.rolls.length) {
        renderLastScan(data.rolls[data.rolls.length - 1]);
      } else {
        renderLastScan(null);
      }
    })
    .fail(function (xhr) {
      showNotification("Unable to open cart (" + xhr.status + ")", "error");
    });
}

var scanCartProformaStatus = {
  0: "NEW ENTRY",
  1: "SUBMITTED FOR DC",
  2: "RESEND FROM DC",
  3: "DC DONE",
  5: "CANCELED",
};

function showScanHub() {
  stopScanCartCamera();
  scanCartCurrentStep = 0;
  $("#scanCartApp").removeClass("mode-wizard").addClass("mode-hub").attr("data-step", 0);
  $("#scanNavSub").text("Pending carts & PI / DC");
  loadScanCartHub();
}

function showScanWizard() {
  $("#scanCartApp").removeClass("mode-hub").addClass("mode-wizard");
}

function escHtml(s) {
  return String(s == null ? "" : s)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function loadScanCartHub() {
  var $carts = $("#hubOpenCarts").html('<div class="scan-hub-empty">Loading…</div>');
  var $pis = $("#hubPendingPi").html('<div class="scan-hub-empty">Loading…</div>');
  scanCartPost("scanCartHubListAjax", {}).done(function (data) {
    if (data.status !== 200) {
      $carts.html('<div class="scan-hub-empty">Unable to load</div>');
      $pis.html('<div class="scan-hub-empty">Unable to load</div>');
      return;
    }
    if (data.proformaStatus && typeof data.proformaStatus === "object") {
      scanCartProformaStatus = data.proformaStatus;
    }
    var carts = data.openCarts || [];
    var pis = data.pendingPi || [];
    $("#hubCartCount").text(carts.length);
    $("#hubPiCount").text(pis.length);

    if (!carts.length) {
      $carts.html('<div class="scan-hub-empty">No open scan carts. Create a PI with Scan to start.</div>');
    } else {
      $carts.empty();
      carts.forEach(function (c) {
        var client = c.clientName || "No client yet";
        var pcs = parseInt(c.pcsCount || 0, 10);
        var qty = parseFloat(c.qtyTotal || 0).toFixed(3);
        var when = c.updated_at || c.created_at || "";
        $carts.append(
          '<button type="button" class="scan-hub-item hub-open-cart" data-cart-id="' +
            c.cart_id +
            '">' +
            '<div class="ico"><i class="bx bx-cart-alt"></i></div>' +
            '<div class="body">' +
            '<div class="title">Cart #' +
            c.cart_id +
            " · " +
            escHtml(client) +
            "</div>" +
            '<div class="meta">' +
            pcs +
            " pcs · Qty " +
            qty +
            (when ? " · " + escHtml(when) : "") +
            "</div>" +
            "</div>" +
            '<div class="right"><span class="status s0">OPEN</span><div class="chev"><i class="bx bx-chevron-right"></i></div></div>' +
            "</button>"
        );
      });
    }

    if (!pis.length) {
      $pis.html('<div class="scan-hub-empty">No pending Proforma / DC right now.</div>');
    } else {
      $pis.empty();
      pis.forEach(function (p) {
        var st = String(p.profo_status);
        var stLabel = scanCartProformaStatus[st] || scanCartProformaStatus[p.profo_status] || "Pending";
        var icoClass = st === "1" || st === "2" ? "dc" : "";
        var href = "managePerformaInvoice?proId=" + encodeURIComponent(p.profo_id);
        var total = p.profo_total != null ? parseFloat(p.profo_total).toFixed(2) : "-";
        var pcs = parseInt(p.pcsCount || 0, 10);
        $pis.append(
          '<a class="scan-hub-item" href="' +
            href +
            '">' +
            '<div class="ico ' +
            icoClass +
            '"><i class="bx bx-file"></i></div>' +
            '<div class="body">' +
            '<div class="title">' +
            escHtml(p.profo_no || "#" + p.profo_id) +
            " · " +
            escHtml(p.clientName || "") +
            "</div>" +
            '<div class="meta">' +
            escHtml(p.profo_date || "") +
            " · " +
            pcs +
            " pcs · ₹ " +
            total +
            "</div>" +
            "</div>" +
            '<div class="right"><span class="status s' +
            escHtml(st) +
            '">' +
            escHtml(stLabel) +
            '</span><div class="chev"><i class="bx bx-chevron-right"></i></div></div>' +
            "</a>"
        );
      });
    }
  });
}

function openScanWizard(opts) {
  opts = opts || {};
  showScanWizard();
  return initScanCart(opts).done(function (data) {
    if (!data || data.status !== 200) {
      showScanHub();
      return;
    }
    // If cart already has client + rolls, jump to scan; else client step
    var hasClient = data.cart && data.cart.profo_supplier;
    var hasRolls = data.rolls && data.rolls.length;
    if (hasClient && hasRolls) {
      setScanCartStep(2, { force: true });
    } else if (hasClient) {
      setScanCartStep(2, { force: true });
    } else {
      setScanCartStep(1, { force: true });
    }
  });
}

function addRollByCode(rollNo) {
  if (!rollNo || scanCartBusy) return;
  if (!scanCartReady || !scanCartId) {
    showNotification("Cart not ready yet — try again", "error");
    resumeScanCartCamera();
    return;
  }
  if (Date.now() < scanCartPauseUntil) return;
  scanCartBusy = true;
  scanCartPauseUntil = Date.now() + 1500;
  $("#manualRollNo").val(rollNo);
  scanCartPost("scanCartAddRollAjax", { rollNo: rollNo })
    .done(function (data) {
      if (data.status !== 200) {
        showNotification(data.msg || "Scan rejected", "error");
        return;
      }
      showNotification(data.msg || "Added", "success");
      renderLastScan(data.roll);
      renderCartTable(data.groups, data.rolls);
      $("#manualRollNo").val("");
    })
    .fail(function (xhr) {
      showNotification("Scan failed (" + xhr.status + ")", "error");
    })
    .always(function () {
      scanCartBusy = false;
      resumeScanCartCamera();
    });
}

function onScanCartSuccess(decodedText) {
  if (!decodedText) return;
  stopScanCartCamera();
  addRollByCode($.trim(decodedText));
}

function startScanCartCamera() {
  if (typeof Html5QrcodeScanner === "undefined") {
    $("#scanCartCameraHint").text("QR library not loaded — use Type roll.");
    setScanCamStatus("Unavailable", false);
    return;
  }
  stopScanCartCamera();
  setScanCamStatus("Requesting camera…", false);
  var boxSize = Math.min(220, Math.floor((window.innerWidth || 360) * 0.55));
  scanCartScanner = new Html5QrcodeScanner(
    "scanCartReader",
    { fps: 10, qrbox: boxSize, aspectRatio: 1.0 },
    false
  );
  scanCartScanner.render(
    function (decodedText) {
      setScanCamStatus("Scanned", true);
      onScanCartSuccess(decodedText);
    },
    function () {
      // ignore continuous scan failures
    }
  );
  // After UI mounts, detect permission / video
  setTimeout(function () {
    var hasVideo = $("#scanCartReader video").length > 0;
    var denied =
      $("#scanCartReader").text().toLowerCase().indexOf("notallowed") >= 0 ||
      $("#scanCartReader").text().toLowerCase().indexOf("permission") >= 0;
    if (hasVideo) {
      setScanCamStatus("Scanning…", true);
    } else if (denied) {
      setScanCamStatus("Permission needed", false);
    } else {
      setScanCamStatus("Tap to allow camera", false);
    }
  }, 700);
}

function setScanEntryMode(mode) {
  mode = mode === "type" ? "type" : "camera";
  $("#scanModeCameraBtn, #scanModeTypeBtn").removeClass("active");
  if (mode === "type") {
    $("#scanModeTypeBtn").addClass("active");
    $("#scanCamPanel").removeClass("show");
    $("#scanTypePanel").addClass("show");
    stopScanCartCamera();
    $("#manualRollNo").trigger("focus");
  } else {
    $("#scanModeCameraBtn").addClass("active");
    $("#scanTypePanel").removeClass("show");
    $("#scanCamPanel").addClass("show");
    if (scanCartCurrentStep === 2) {
      startScanCartCamera();
    }
  }
}

function resumeScanCartCamera() {
  setTimeout(function () {
    // Only restart camera while user is on Scan step
    if (scanCartCurrentStep === 2) {
      startScanCartCamera();
    }
  }, 400);
}

var scanCartCurrentStep = 1;

function scanCartClientLabel() {
  var $opt = $("#profo_supplier option:selected");
  var txt = $.trim($opt.text() || "");
  var val = $("#profo_supplier").val();
  if (val && txt && txt.toLowerCase().indexOf("please") !== 0) {
    return txt;
  }
  return "";
}

function updateScanClientChip() {
  // Kept for callers after header apply; subtitle refreshes via setScanCartStep
  if (typeof scanCartCurrentStep !== "undefined") {
    refreshScanNavSub(scanCartCurrentStep);
  }
}

function refreshScanNavSub(step) {
  var client = scanCartClientLabel();
  var sub = "Step " + step + " · ";
  if (step === 1) sub += "Select client";
  else if (step === 2) sub += client ? "Scanning for " + client : "Scan rolls";
  else sub += client ? "Review · " + client : "Review & confirm";
  $("#scanNavSub").text(sub);
}

function setScanCartStep(step, opts) {
  opts = opts || {};
  step = parseInt(step, 10) || 1;
  if (step < 1) step = 1;
  if (step > 3) step = 3;

  if (!opts.force) {
    if (step >= 2 && !$("#profo_supplier").val()) {
      showNotification("Select Customer / Bill To first", "error");
      step = 1;
    }
    if (step === 3 && !scanCartRolls.length) {
      showNotification("Scan at least one roll before review", "error");
      step = 2;
    }
  }

  var prev = scanCartCurrentStep;
  scanCartCurrentStep = step;
  $("#scanCartApp").attr("data-step", step);

  $(".scan-panel").removeClass("active");
  $("#scanStep" + step).addClass("active");

  $(".scan-stepper .step").removeClass("active done");
  for (var i = 1; i <= 3; i++) {
    var $tab = $("#stepTab" + i);
    if (i < step) $tab.addClass("done");
    if (i === step) $tab.addClass("active");
  }

  refreshScanNavSub(step);

  // Bottom bar: primary CTA; back arrow lives in header (+ compact bottom on step 2/3)
  if (step === 1) {
    $("#scanStepBackBtn").hide();
    $("#scanStepNextBtn").show().text("Continue to scan");
    $("#confirmPiBtn").hide();
  } else if (step === 2) {
    $("#scanStepBackBtn").show().html('<i class="bx bx-arrow-back"></i>');
    $("#scanStepNextBtn").show().text("Review cart");
    $("#confirmPiBtn").hide();
  } else {
    $("#scanStepBackBtn").show().html('<i class="bx bx-arrow-back"></i>');
    $("#scanStepNextBtn").hide();
    $("#confirmPiBtn").show();
  }

  // Camera only on scan step
  if (step === 2) {
    if (prev !== 2) startScanCartCamera();
  } else if (prev === 2) {
    stopScanCartCamera();
  }

  if (step === 3) {
    recalcScanCartTotals();
  }

  try {
    window.scrollTo({ top: 0, behavior: "smooth" });
  } catch (e) {
    window.scrollTo(0, 0);
  }
}

function customerTableLoad() {
  if (typeof customerJsonData === "undefined" || !customerJsonData) return;
  var custOption = '<option value="">Please select</option>';
  custOption += customerJsonData
    .map(function (customer) {
      return (
        '<option value="' +
        customer.leg_id +
        '">' +
        customer.leg_id +
        " " +
        (customer.tlc_short_code || "") +
        "-" +
        customer.leg_name +
        "</option>"
      );
    })
    .join("");
  var keepSup = $("#profo_supplier").val();
  var keepDel = $("#profo_delivery").val();
  $("#profo_supplier").html(custOption);
  $("#profo_delivery").html(custOption);
  $("#profo_supplier, #profo_delivery").select2({ dropdownParent: $(".page-wrapper") });
  if (keepSup) $("#profo_supplier").val(keepSup).trigger("change");
  if (keepDel) $("#profo_delivery").val(keepDel).trigger("change");
}

function agentTableLoad() {
  if (typeof agentJsonData === "undefined" || !agentJsonData) return;
  var keep = $("#profo_agent").val();
  loadSelect("profo_agent", agentJsonData, "leg_id", "leg_name", "Please Select Agent");
  $("#profo_agent").select2({ dropdownParent: $(".page-wrapper") });
  if (keep) $("#profo_agent").val(keep).trigger("change");
}

function transportTableLoad() {
  if (typeof transJsonData === "undefined" || !transJsonData) return;
  var keep = $("#profo_trans_by").val();
  var $select = $("#profo_trans_by");
  $select.empty().append($("<option></option>").attr("value", "").text("Please select"));
  $.each(transJsonData, function (i, item) {
    $select.append($("<option></option>").attr("value", item.trans_id).text(item.trans_comp_name));
  });
  $select.select2({ dropdownParent: $(".page-wrapper") });
  if (keep) $select.val(keep).trigger("change");
}
// add_transport.js expects this name
function transTableLoad() {
  transportTableLoad();
}

$(document).ready(function () {
  $("#profo_trans_mode").select2({ dropdownParent: $(".page-wrapper") });
  showScanHub();

  $("#scanHubCreateBtn").on("click", function () {
    openScanWizard({ forceNew: true });
  });
  $(document).on("click", ".hub-open-cart", function () {
    var cartId = parseInt($(this).data("cart-id"), 10);
    if (!cartId) return;
    openScanWizard({ cartId: cartId });
  });

  $(document).on("change", "#profo_pay_term", function () {
    $(this).val() == 1
      ? $("#profo_term_days").prop("disabled", true).val("")
      : $("#profo_term_days").prop("disabled", false);
  });

  $(document).on("change", "#profo_supplier", function () {
    if (!$("#profo_delivery").val()) {
      $("#profo_delivery").val($(this).val()).trigger("change");
    }
    updateScanClientChip();
  });

  $("#scanStepNextBtn").on("click", function () {
    if (scanCartCurrentStep === 1) {
      if (!$("#profo_supplier").val()) {
        showNotification("Select Customer / Bill To", "error");
        return;
      }
      // Persist header before scanning
      scanCartPost("scanCartUpdateHeaderAjax", scanCartHeaderPayload()).done(function (data) {
        if (data.status !== 200) {
          showNotification(data.msg || "Could not save header", "error");
          return;
        }
        setScanCartStep(2);
      });
      return;
    }
    if (scanCartCurrentStep === 2) {
      setScanCartStep(3);
    }
  });

  function goScanCartBack() {
    if (!$("#scanCartApp").hasClass("mode-wizard") || scanCartCurrentStep <= 1) {
      // From hub leave page; from wizard step 1 return to hub list
      if ($("#scanCartApp").hasClass("mode-wizard")) {
        showScanHub();
        return;
      }
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.location.href = "dashboard";
      }
      return;
    }
    if (scanCartCurrentStep === 2) setScanCartStep(1, { force: true });
    else if (scanCartCurrentStep === 3) setScanCartStep(2, { force: true });
  }

  $("#scanStepBackBtn").on("click", goScanCartBack);
  $("#scanHeaderBackBtn").on("click", goScanCartBack);

  $(".scan-stepper .step").on("click", function () {
    var goto = parseInt($(this).data("goto"), 10);
    if (goto === scanCartCurrentStep) return;
    // Allow free back; forward still gated
    if (goto < scanCartCurrentStep) {
      setScanCartStep(goto, { force: true });
    } else if (goto === 2) {
      $("#scanStepNextBtn").trigger("click");
    } else if (goto === 3) {
      setScanCartStep(3);
    }
  });

  $(document).on("click", "#button-customer", function () {
    var customerId = $("#profo_supplier").val();
    if (customerId && typeof loadCustomerDataUpdate === "function") {
      loadCustomerDataUpdate(customerId);
    } else {
      resetForm("#customerModalForm", "#button-customer");
      if (typeof addSubmitBtn === "function" && typeof saveBtn !== "undefined") {
        addSubmitBtn("#customerModalSubmitBtn", saveBtn);
      }
      $("#customerModal").modal("show");
    }
  });

  $(document).on("click", "#button-agent", function () {
    var agentId = $("#profo_agent").val();
    if (agentId && typeof loadAgentDataUpdate === "function") {
      loadAgentDataUpdate(agentId);
    } else {
      resetForm("#agentModalForm", "#button-agent");
      if (typeof addSubmitBtn === "function" && typeof saveBtn !== "undefined") {
        addSubmitBtn("#agentModalSubmitBtn", saveBtn);
      }
      $("#agentModal").modal("show");
    }
  });

  $(document).on("click", "#button-transport", function () {
    var transId = $("#profo_trans_by").val();
    if (transId && typeof loadTransportDataUpdate === "function") {
      loadTransportDataUpdate(transId);
    } else {
      resetForm("#transportModalForm", "#button-transport");
      if (typeof addSubmitBtn === "function" && typeof saveBtn !== "undefined") {
        addSubmitBtn("#transportModalSubmitBtn", saveBtn);
      }
      $("#transportModal").modal("show");
    }
  });

  $("#manualAddRollBtn").on("click", function () {
    addRollByCode($.trim($("#manualRollNo").val()));
  });
  $("#manualRollNo").on("keypress", function (e) {
    if (e.which === 13) {
      e.preventDefault();
      addRollByCode($.trim($(this).val()));
    }
  });

  $("#scanModeCameraBtn").on("click", function () {
    setScanEntryMode("camera");
  });
  $("#scanModeTypeBtn").on("click", function () {
    setScanEntryMode("type");
  });
  $("#scanRetryCamBtn").on("click", function () {
    setScanEntryMode("camera");
    startScanCartCamera();
  });

  $(document).on("click", ".scanCartRemoveBtn", function () {
    var rollId = $(this).data("roll-id");
    scanCartPost("scanCartRemoveRollAjax", { rollId: rollId }).done(function (data) {
      if (data.status !== 200) {
        showNotification(data.msg || "Remove failed", "error");
        return;
      }
      showNotification(data.msg || "Removed", "success");
      renderCartTable(data.groups, data.rolls);
    });
  });

  $("#saveHeaderBtn").on("click", function () {
    scanCartPost("scanCartUpdateHeaderAjax", scanCartHeaderPayload()).done(function (data) {
      showNotification(data.msg || "Saved", data.status === 200 ? "success" : "error");
    });
  });

  $(document).on("input", ".scanCartRateInput, #profo_discount_per, #profo_gst_per, #profo_frieght, #profo_additional", recalcScanCartTotals);
  $(document).on("input", "#profo_discount_amt", function () {
    $(this).data("manual", true);
    recalcScanCartTotals();
  });
  $(document).on("change", "#profo_round_status", recalcScanCartTotals);

  $("#cancelCartBtn").on("click", function () {
    if (!confirm("Cancel cart and release held rolls?")) return;
    if (!scanCartId) return;
    scanCartPost("scanCartCancelAjax", {}).done(function (data) {
      showNotification(data.msg || "Cancelled", data.status === 200 ? "success" : "error");
      if (data.status === 200) {
        $("#scanCartPiDoneBox").addClass("d-none");
        resetScanCartAfterConvert();
      }
    });
  });

  function showScanCartPiDone(proformaId, profoNo) {
    lastCreatedProformaId = parseInt(proformaId, 10) || 0;
    $("#scanCartDonePiNo").text(profoNo || ("#" + lastCreatedProformaId));
    $("#scanCartEditPiLink").attr(
      "href",
      "managePerformaInvoice?proId=" + encodeURIComponent(lastCreatedProformaId)
    );
    $("#scanCartPiDoneBox").removeClass("d-none");
    setScanCartStep(3, { force: true });
  }

  function printScanCartProforma(proformaId) {
    if (!proformaId) {
      showNotification("No Proforma to print", "error");
      return;
    }
    var $btn = $("#scanCartPrintPiBtn");
    $btn.prop("disabled", true).text("Printing...");
    $.ajax({
      url: "proformaPrint",
      method: "POST",
      headers: { "X-CSRF-TOKEN": csrfToken },
      data: { profId: proformaId },
    })
      .done(function (html) {
        var win = window.open("", "PRINT", "height=600,width=900");
        if (!win) {
          showNotification("Allow popups to print", "error");
          return;
        }
        win.document.write(html);
        win.document.close();
        win.focus();
        var images = win.document.images;
        var total = images.length;
        var loaded = 0;
        var printed = false;
        function tryPrint() {
          if (printed) return;
          printed = true;
          win.print();
        }
        if (!total) {
          tryPrint();
          return;
        }
        for (var i = 0; i < total; i++) {
          if (images[i].complete) {
            loaded++;
            if (loaded >= total) tryPrint();
          } else {
            images[i].onload = images[i].onerror = function () {
              loaded++;
              if (loaded >= total) tryPrint();
            };
          }
        }
        // Safety: print even if an image never fires load/error
        setTimeout(tryPrint, 2500);
      })
      .fail(function (xhr) {
        showNotification("Print failed (" + xhr.status + ")", "error");
      })
      .always(function () {
        $btn.prop("disabled", false).html('<i class="bx bx-printer"></i> Print');
      });
  }

  function resetScanCartAfterConvert() {
    scanCartReady = false;
    scanCartBusy = true;
    scanCartId = 0;
    scanCartGroups = [];
    scanCartRolls = [];
    renderCartTable([], []);
    renderLastScan(null);
    stopScanCartCamera();
    updateScanClientChip();
    // Keep wizard on review while done box is visible; else hub
    if (!$("#scanCartPiDoneBox").hasClass("d-none")) {
      scanCartBusy = false;
      return $.Deferred().resolve().promise();
    }
    scanCartBusy = false;
    showScanHub();
    return $.Deferred().resolve().promise();
  }

  $("#confirmPiBtn").on("click", function () {
    if (!$("#profo_supplier").val()) {
      showNotification("Select Customer / Bill To", "error");
      return;
    }
    if (!$("#profo_tnx_type").val()) {
      showNotification("Select transaction format", "error");
      return;
    }
    if (!scanCartRolls.length) {
      showNotification("Cart is empty", "error");
      return;
    }
    if (!confirm("Generate Proforma Invoice from this cart?")) return;

    var payload = scanCartHeaderPayload();
    payload.itemRates = JSON.stringify(collectItemRates());
    var $btn = $("#confirmPiBtn");
    $btn.prop("disabled", true).text("Generating...");
    scanCartPost("scanCartConfirmPiAjax", payload)
      .done(function (data) {
        if (data.status !== 200) {
          showNotification(data.msg || "Confirm failed", "error");
          return;
        }
        showNotification((data.msg || "PI done") + " " + (data.profo_no || ""), "success");
        // Stay on Scan Cart: show done + print; cart closes; new cart for next scans
        showScanCartPiDone(data.proformaId, data.profo_no);
        resetScanCartAfterConvert();
      })
      .fail(function (xhr) {
        showNotification("Confirm failed (" + xhr.status + ")", "error");
      })
      .always(function () {
        $btn.prop("disabled", false).text("Generate Proforma");
      });
  });

  $("#scanCartPrintPiBtn").on("click", function () {
    printScanCartProforma(lastCreatedProformaId);
  });

  $("#scanCartStartNewBtn").on("click", function () {
    $("#scanCartPiDoneBox").addClass("d-none");
    showScanHub();
    showNotification("Create a new scan PI when ready", "success");
  });

  // When customer/agent/transport lists load asynchronously
  var waitLists = setInterval(function () {
    if (typeof customerJsonData !== "undefined" && customerJsonData) {
      customerTableLoad();
    }
    if (typeof agentJsonData !== "undefined" && agentJsonData) {
      agentTableLoad();
    }
    if (typeof transJsonData !== "undefined" && transJsonData) {
      transportTableLoad();
      clearInterval(waitLists);
    }
  }, 400);
  setTimeout(function () {
    clearInterval(waitLists);
  }, 8000);
});
