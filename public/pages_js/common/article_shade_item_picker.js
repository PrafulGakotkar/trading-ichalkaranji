/**
 * Article → Shade item picker for Purchase / PO.
 * Final selected value is always shade (or standalone article) item_id.
 * Depends on itemCodeDisplay() from commonMastarFun.js
 */
(function (window, $) {
  "use strict";

  function itemLabel(item) {
    if (!item) {
      return "";
    }
    var code =
      typeof itemCodeDisplay === "function"
        ? itemCodeDisplay(item)
        : item.item_code || "ST/" + item.item_id;
    // Shade number lives in item_color
    var color = item.item_color ? " / " + item.item_color : "";
    var stock = "";
    if (item.stockQty !== undefined && item.stockQty !== null && item.stockQty !== "") {
      stock = " - " + item.stockQty + "(" + (item.countQty || 0) + ")";
    }
    return code + " - " + (item.item_name || "") + color + stock;
  }

  /** Shade dropdown under a primary: colour first, then code/name. */
  function shadeLabel(item) {
    if (!item) {
      return "";
    }
    var color = item.item_color || "Shade #" + item.item_id;
    var stock = "";
    if (item.stockQty !== undefined && item.stockQty !== null && item.stockQty !== "") {
      stock = " - " + item.stockQty + "(" + (item.countQty || 0) + ")";
    }
    return color + stock;
  }

  function isParent(item) {
    return !item.item_parent_id || item.item_parent_id === "0" || item.item_parent_id === 0;
  }

  function findItem(itemList, itemId) {
    if (!itemList || itemId === undefined || itemId === null || itemId === "") {
      return null;
    }
    return (
      itemList.find(function (it) {
        return String(it.item_id) === String(itemId);
      }) || null
    );
  }

  function childrenOf(itemList, parentId) {
    return (itemList || []).filter(function (it) {
      return String(it.item_parent_id) === String(parentId);
    });
  }

  function destroySelect2($el) {
    if ($el.length && $el.hasClass("select2-hidden-accessible")) {
      try {
        $el.select2("destroy");
      } catch (e) {
        /* ignore */
      }
    }
  }

  function initSelect2($el, dropdownParent) {
    if (!$el.length || typeof $el.select2 !== "function") {
      return;
    }
    destroySelect2($el);
    var opts = { width: "100%" };
    if (dropdownParent && dropdownParent.length) {
      opts.dropdownParent = dropdownParent;
    }
    $el.select2(opts);
  }

  function fillOptions($sel, items, placeholder) {
    $sel.empty();
    $sel.append(
      $("<option></option>")
        .attr("value", "")
        .text(placeholder || "Select")
    );
    $.each(items || [], function (_i, item) {
      $sel.append(
        $("<option></option>")
          .attr("value", item.item_id)
          .text(itemLabel(item))
      );
    });
  }

  /**
   * @param {object} cfg
   * @param {string|jQuery} cfg.articleSelect
   * @param {string|jQuery} cfg.shadeSelect
   * @param {string|jQuery} cfg.itemSelect - final item_id (may be hidden)
   * @param {Array} cfg.itemList
   * @param {Array} [cfg.parentArticles]
   * @param {jQuery} [cfg.dropdownParent]
   * @param {function} [cfg.onItemSelected]
   * @param {boolean} [cfg.hideItemSelect=true]
   */
  function bind(cfg) {
    var $article = $(cfg.articleSelect);
    var $shade = $(cfg.shadeSelect);
    var $item = $(cfg.itemSelect);
    var itemList = cfg.itemList || [];
    var parents =
      cfg.parentArticles && cfg.parentArticles.length
        ? cfg.parentArticles
        : itemList.filter(isParent);
    var $parent = cfg.dropdownParent || null;
    var onSelected =
      typeof cfg.onItemSelected === "function" ? cfg.onItemSelected : null;
    var hideItem = cfg.hideItemSelect !== false;

    if (!$article.length || !$shade.length || !$item.length) {
      return null;
    }

    if (hideItem) {
      $item.addClass("d-none");
      $item.closest(".select2-container").addClass("d-none");
      // Keep native select for form post; hide select2 UI if already inited
      destroySelect2($item);
      $item.css("display", "none");
      $item.prop("required", false);
    }

    function emitItem(itemId) {
      var item = findItem(itemList, itemId);
      if (itemId) {
        $item.val(String(itemId));
      } else {
        $item.val("");
      }
      $item.trigger("change");
      if (onSelected) {
        onSelected(item, itemId);
      }
    }

    function fillShadeOptions(kids, placeholder) {
      $shade.empty();
      $shade.append(
        $("<option></option>")
          .attr("value", "")
          .text(placeholder || "Select Shade under article")
      );
      $.each(kids || [], function (_i, item) {
        $shade.append(
          $("<option></option>")
            .attr("value", item.item_id)
            .text(shadeLabel(item))
        );
      });
    }

    function zeroShadePlaceholder(articleId) {
      var parent = findItem(itemList, articleId);
      var colorHint =
        parent && parent.item_color ? " (" + parent.item_color + ")" : "";
      return "No shade — using article" + colorHint;
    }

    function loadShades(articleId, selectedShadeId) {
      var kids = childrenOf(itemList, articleId);
      if (!kids.length) {
        fillShadeOptions([], zeroShadePlaceholder(articleId));
        $shade.prop("disabled", true);
        destroySelect2($shade);
        initSelect2($shade, $parent);
        emitItem(articleId);
        return;
      }
      $shade.prop("disabled", false);
      fillShadeOptions(kids, "Select Shade under article");
      destroySelect2($shade);
      initSelect2($shade, $parent);
      if (selectedShadeId) {
        $shade.val(String(selectedShadeId)).trigger("change.select2");
        emitItem(selectedShadeId);
      } else {
        $shade.val("").trigger("change.select2");
        emitItem("");
      }
    }

    function refreshLists(newItemList, newParents) {
      if (newItemList) {
        itemList = newItemList;
      }
      if (newParents && newParents.length) {
        parents = newParents;
      } else {
        parents = itemList.filter(isParent);
      }
      var keepArticle = $article.val();
      var keepShade = $shade.val();
      var keepItem = $item.val();
      fillOptions($article, parents, "Select Article");
      destroySelect2($article);
      initSelect2($article, $parent);
      if (keepItem) {
        api.setByItemId(keepItem);
      } else if (keepArticle) {
        $article.val(String(keepArticle)).trigger("change.select2");
        loadShades(keepArticle, keepShade || null);
      } else {
        fillOptions($shade, [], "Select Shade");
        $shade.prop("disabled", true);
        destroySelect2($shade);
        initSelect2($shade, $parent);
        emitItem("");
      }
    }

    var api = {
      refresh: refreshLists,
      setByItemId: function (itemId) {
        var item = findItem(itemList, itemId);
        if (!item) {
          $article.val("").trigger("change.select2");
          fillOptions($shade, [], "Select Shade");
          $shade.prop("disabled", true);
          emitItem("");
          return;
        }
        if (isParent(item)) {
          var kids = childrenOf(itemList, item.item_id);
          $article.val(String(item.item_id)).trigger("change.select2");
          if (kids.length) {
            // Primary with shades: select article only — never emit parent as mat_id
            loadShades(item.item_id, null);
          } else {
            // Standalone primary (no shades yet) — stock may use primary
            loadShades(item.item_id, null);
          }
        } else {
          $article.val(String(item.item_parent_id)).trigger("change.select2");
          loadShades(item.item_parent_id, item.item_id);
        }
      },
      /**
       * True when article has shades but final mat id is still empty / wrongly the primary.
       */
      needsShadeSelection: function () {
        var articleId = $article.val();
        if (!articleId) {
          return false;
        }
        var kids = childrenOf(itemList, articleId);
        if (!kids.length) {
          return false;
        }
        var matId = $item.val();
        if (!matId) {
          return true;
        }
        // Primary id is invalid once shades exist
        return String(matId) === String(articleId);
      },
      getItemId: function () {
        return $item.val();
      },
      getItem: function () {
        return findItem(itemList, $item.val());
      },
    };

    $article.off("change.articleShade");
    $shade.off("change.articleShade");

    // Preserve selection across re-bind (PE reloads options often)
    var priorItem = $item.val();
    var priorArticle = $article.val();
    var priorShade = $shade.val();

    fillOptions($article, parents, "Select Article");
    fillOptions($shade, [], "Select Shade");
    $shade.prop("disabled", true);
    destroySelect2($article);
    destroySelect2($shade);
    initSelect2($article, $parent);
    initSelect2($shade, $parent);

    $article.on("change.articleShade", function () {
      var articleId = $(this).val();
      if (!articleId) {
        fillOptions($shade, [], "Select Shade");
        $shade.prop("disabled", true);
        destroySelect2($shade);
        initSelect2($shade, $parent);
        emitItem("");
        return;
      }
      loadShades(articleId, null);
    });

    $shade.on("change.articleShade", function () {
      var shadeId = $(this).val();
      var articleId = $article.val();
      if (shadeId) {
        emitItem(shadeId);
      } else if (articleId && !childrenOf(itemList, articleId).length) {
        emitItem(articleId);
      } else {
        emitItem("");
      }
    });

    // Re-sync if article/item was already selected before this bind
    if (priorItem) {
      api.setByItemId(priorItem);
    } else if (priorArticle) {
      $article.val(String(priorArticle)).trigger("change.select2");
      loadShades(priorArticle, priorShade || null);
    }

    return api;
  }

  /**
   * Flat option filler using itemCodeDisplay (for fallback / labels).
   */
  function fillFlatItemSelect($select, itemList, placeholder, dropdownParent) {
    fillOptions($select, itemList || [], placeholder || "Please Select Items");
    destroySelect2($select);
    initSelect2($select, dropdownParent);
  }

  window.ArticleShadePicker = {
    bind: bind,
    itemLabel: itemLabel,
    findItem: findItem,
    fillFlatItemSelect: fillFlatItemSelect,
    isParent: isParent,
    childrenOf: childrenOf,
  };
})(window, jQuery);
