/**
 * Quick Add Item on Purchase / PO screens.
 * Visibility preference is stored locally so each user can show or hide the +.
 */
(function (window, $) {
  "use strict";

  var STORAGE_KEY = "sutram_txn_quick_add_item";

  function isVisible() {
    var v = localStorage.getItem(STORAGE_KEY);
    if (v === null || v === undefined || v === "") {
      return true; // default: show
    }
    return v === "1" || v === "true";
  }

  function setVisible(on) {
    localStorage.setItem(STORAGE_KEY, on ? "1" : "0");
    applyVisibility();
  }

  function applyVisibility() {
    var show = isVisible();
    // Button is a direct input-group child (same pattern as Agent / Supplier)
    $(".txn-quick-add-item").toggleClass("d-none", !show);
    $(".txn-quick-add-item-wrap").toggleClass("d-none", !show); // legacy wrap if any
    $(".txn-quick-add-select").toggleClass("no-quick-add", !show);
    $(".txn-quick-add-item-toggle").prop("checked", show);
  }

  function stackModalAbove($modal) {
    if (!$modal || !$modal.length) return;
    // Always sit above Bootstrap backdrop (1050) and any open modal
    var baseZ = 1055;
    $(".modal.show")
      .add(".modal")
      .not($modal)
      .each(function () {
        var z = parseInt($(this).css("z-index"), 10);
        if (!isNaN(z) && z > baseZ) baseZ = z;
      });
    $modal.css("z-index", baseZ + 20);
    setTimeout(function () {
      var $backs = $(".modal-backdrop");
      if ($backs.length) {
        $backs.last().css("z-index", baseZ + 10);
      }
      // Keep this modal dialog above its own backdrop
      $modal.css("z-index", baseZ + 20);
    }, 10);
  }

  function openAddItemModal(opts) {
    opts = opts || {};
    window.__txnQuickAddItemContext = {
      screen: opts.screen || "",
      rowId: opts.rowId || null,
      parentId: opts.parentId || null,
    };
    if (typeof prepareItemModalForAdd === "function") {
      prepareItemModalForAdd(opts.mode || "article");
    }
    if (opts.parentId && typeof loadParentArticleSelect === "function") {
      loadParentArticleSelect(opts.parentId);
    }
    // Duplicate IDs break Bootstrap stacking — always use the first instance
    var $modal = $("#itemAddModal").first();
    if (!$modal.length) {
      if (typeof showNotification === "function") {
        showNotification("Add Item form is not available on this screen", "error");
      }
      return;
    }
    // Close any open Select2 so its dropdown isn't above the modal
    try {
      if ($.fn.select2) {
        $(".select2-hidden-accessible").each(function () {
          var $s = $(this);
          if ($s.data("select2")) {
            $s.select2("close");
          }
        });
      }
    } catch (e) {}
    $modal.off("shown.bs.modal.txnQuickAdd").one("shown.bs.modal.txnQuickAdd", function () {
      stackModalAbove($modal);
      if (opts.parentId && opts.mode === "shade") {
        var list =
          typeof parentArticlesData !== "undefined" && parentArticlesData
            ? parentArticlesData
            : window.parentArticlesData || [];
        var parent = (list || []).find(function (p) {
          return String(p.item_id) === String(opts.parentId);
        });
        if (parent && typeof fillFormFromParentArticle === "function") {
          fillFormFromParentArticle(parent);
        }
      }
    });
    $modal.modal("show");
  }

  $(function () {
    applyVisibility();

    $(document).on("change", ".txn-quick-add-item-toggle", function () {
      setVisible($(this).is(":checked"));
    });

    $(document).on("click", ".txn-quick-add-item", function (e) {
      e.preventDefault();
      e.stopPropagation();
      var $btn = $(this);
      var mode = $btn.data("mode") || "article";
      var screen = $btn.data("screen") || "";
      var rowId = $btn.data("row") || null;
      var parentId = $btn.data("parent") || "";
      if (!parentId && mode === "shade") {
        if (screen === "purchase") {
          parentId = $("#init_article_id").val() || "";
        } else if (screen === "po" && rowId) {
          parentId = $("#poit_article" + rowId).val() || "";
        }
      }
      if (mode === "shade" && !parentId) {
        if (typeof showNotification === "function") {
          showNotification("Select an Article first, then add a Shade", "error");
        }
        return;
      }
      openAddItemModal({
        screen: screen,
        rowId: rowId,
        mode: mode,
        parentId: parentId,
      });
    });
  });

  window.TxnQuickAddItem = {
    isVisible: isVisible,
    setVisible: setVisible,
    applyVisibility: applyVisibility,
    open: openAddItemModal,
  };
})(window, jQuery);
