<!-- Confirm submission + optional Roll / Item sticker print -->
<div class="modal fade" id="purchaseConfirmPrintModal" tabindex="-1" aria-labelledby="purchaseConfirmPrintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="purchaseConfirmPrintModalLabel">Confirm &amp; Print Stickers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2" id="purchaseConfirmPrintMsg">Purchase submitted successfully.</p>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="pcpPrintRollStickers" checked>
                    <label class="form-check-label" for="pcpPrintRollStickers">Print Roll stickers</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="pcpPrintItemStickers">
                    <label class="form-check-label" for="pcpPrintItemStickers">Print Item stickers (Item QR)</label>
                </div>
                <p class="small text-muted mb-0" id="pcpRollHint" style="display:none;">
                    Roll stickers are available after approval when approval is required.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" id="pcpSkipPrintBtn">Skip print</button>
                <button type="button" class="btn btn-primary" id="pcpContinuePrintBtn">Print &amp; Continue</button>
            </div>
        </div>
    </div>
</div>
<script>
(function (window, $) {
  "use strict";

  var _pcpState = {
    inwardId: null,
    inwStatus: null,
    autoApproved: false,
    matIds: [],
    onDone: null,
  };

  function csrfVal() {
    return typeof csrfToken !== "undefined"
      ? csrfToken
      : $("#csrf_token").val() || "";
  }

  function openRollStickerPrint(inwId) {
    if (!inwId) return;
    var form = $("<form>", {
      action: "getRollStickerPrinted",
      method: "post",
      target: "_blank",
    })
      .append($("<input>", { type: "hidden", name: "inwId", value: inwId }))
      .append($("<input>", { type: "hidden", name: "csrfToken", value: csrfVal() }));
    $("body").append(form);
    form.submit();
    form.remove();
  }

  function openItemStickerPrint(matIds) {
    var ids = Array.isArray(matIds) ? matIds : [];
    var shop =
      typeof loggedShopId !== "undefined"
        ? loggedShopId
        : $("#labId").val() || "";
    ids.forEach(function (matId, idx) {
      if (!matId) return;
      setTimeout(function () {
        var form = $("<form>", {
          action: "printItemQRCode",
          method: "post",
          target: "_blank",
        })
          .append($("<input>", { type: "hidden", name: "itemNo", value: matId }))
          .append($("<input>", { type: "hidden", name: "roll_shop", value: shop }))
          .append($("<input>", { type: "hidden", name: "csrfToken", value: csrfVal() }));
        $("body").append(form);
        form.submit();
        form.remove();
      }, idx * 350);
    });
  }

  function canPrintRolls(state) {
    if (state.autoApproved) return true;
    var st = parseInt(state.inwStatus, 10);
    return st === 3 || st === 4;
  }

  var _pcpClosing = false;

  function finishPcp() {
    if (_pcpClosing) {
      return;
    }
    _pcpClosing = true;
    var done = _pcpState.onDone;
    _pcpState.onDone = null;
    $("#purchaseConfirmPrintModal").modal("hide");
    _pcpState = {
      inwardId: null,
      inwStatus: null,
      autoApproved: false,
      matIds: [],
      onDone: null,
    };
    if (typeof done === "function") {
      done();
    }
    setTimeout(function () {
      _pcpClosing = false;
    }, 300);
  }

  /**
   * @param {object} opts
   * @param {number|string} opts.inwardId
   * @param {number|string} [opts.inwStatus]
   * @param {boolean} [opts.autoApproved]
   * @param {Array} [opts.matIds]
   * @param {string} [opts.message]
   * @param {function} [opts.onDone]
   */
  function openPurchaseConfirmPrintModal(opts) {
    opts = opts || {};
    _pcpState.inwardId = opts.inwardId || null;
    _pcpState.inwStatus = opts.inwStatus != null ? opts.inwStatus : null;
    _pcpState.autoApproved = !!opts.autoApproved;
    _pcpState.matIds = opts.matIds || [];
    _pcpState.onDone = typeof opts.onDone === "function" ? opts.onDone : null;

    $("#purchaseConfirmPrintMsg").text(
      opts.message || "Purchase submitted successfully."
    );
    var printable = canPrintRolls(_pcpState);
    $("#pcpPrintRollStickers").prop("checked", printable);
    $("#pcpPrintItemStickers").prop("checked", false);
    $("#pcpRollHint").toggle(!printable);
    $("#purchaseConfirmPrintModal").modal("show");
  }

  $(document).on("click", "#pcpSkipPrintBtn", function () {
    finishPcp();
  });

  $(document).on("click", "#pcpContinuePrintBtn", function () {
    var printRoll = $("#pcpPrintRollStickers").is(":checked");
    var printItem = $("#pcpPrintItemStickers").is(":checked");

    if (printRoll) {
      if (canPrintRolls(_pcpState)) {
        openRollStickerPrint(_pcpState.inwardId);
      } else if (typeof showNotification === "function") {
        showNotification(
          "Roll stickers available after approval.",
          "warning"
        );
      }
    }
    if (printItem && _pcpState.matIds && _pcpState.matIds.length) {
      openItemStickerPrint(_pcpState.matIds);
    } else if (printItem && typeof showNotification === "function") {
      showNotification("No items found to print stickers.", "warning");
    }
    finishPcp();
  });

  $("#purchaseConfirmPrintModal").on("hidden.bs.modal", function () {
    // If closed via X without Continue/Skip, still run onDone once
    if (_pcpState.onDone) {
      finishPcp();
    }
  });

  window.PurchaseConfirmPrint = {
    open: openPurchaseConfirmPrintModal,
    openRollStickerPrint: openRollStickerPrint,
    openItemStickerPrint: openItemStickerPrint,
  };
})(window, jQuery);
</script>
