var fyList, tnxTypes, filterTypes;
var itemJsonData,
  parentArticlesData = [],
  articleSettings = { mode: "auto", prefix: "ST/" },
  nextArticleCode = "",
  gstSelect,
  keywordSelect,
  hsnSelect,
  unitSelect,
  categorySelect,
  itemTypeSelect,
  itemFormSelect,
  itemFinishedFormSelect,
  lastItemId,
  itemMasterViewMode = "flat",
  itemBoardFilterText = "",
  pendingItemImages = [],
  itemImageCropper = null,
  itemImageEditCtx = null,
  pendingImageSeq = 0;

var ITEM_MASTER_VIEW_KEY = "itemMasterViewMode";

function getStoredItemMasterViewMode() {
  try {
    var stored = localStorage.getItem(ITEM_MASTER_VIEW_KEY);
    return stored === "article" ? "article" : "flat";
  } catch (e) {
    return "flat";
  }
}

function setItemMasterViewMode(mode) {
  itemMasterViewMode = mode === "article" ? "article" : "flat";
  try {
    localStorage.setItem(ITEM_MASTER_VIEW_KEY, itemMasterViewMode);
  } catch (e) {}
  syncItemMasterViewToggleUi();
}

function syncItemMasterViewToggleUi() {
  if (!$("#itemViewModeToggle").length) {
    return;
  }
  $("#itemViewModeToggle [data-view]")
    .removeClass("active btn-secondary")
    .addClass("btn-outline-secondary");
  $("#itemViewModeToggle [data-view='" + itemMasterViewMode + "']")
    .addClass("active btn-secondary")
    .removeClass("btn-outline-secondary");
  if (itemMasterViewMode === "article") {
    $("#itemBoardFilterWrap").removeClass("d-none");
  } else {
    $("#itemBoardFilterWrap").addClass("d-none");
  }
}

function destroyItemDataTable() {
  if ($.fn.DataTable && $.fn.DataTable.isDataTable(".itemTableList")) {
    $(".itemTableList").DataTable().clear().destroy();
  }
}

function isParentItem(item) {
  return !item.item_parent_id || String(item.item_parent_id) === "0";
}

function childrenOfParent(parentId, list) {
  var pid = String(parentId);
  return (list || []).filter(function (i) {
    return String(i.item_parent_id) === pid;
  });
}

function filterItemsForBoard(list, q) {
  var query = String(q || "")
    .trim()
    .toLowerCase();
  if (!query) {
    return list || [];
  }
  return (list || []).filter(function (i) {
    var hay = [
      itemCodeDisplay(i),
      i.item_name,
      i.item_color,
      i.item_manufacturer,
      i.parent_item_name,
      i.parent_item_code,
    ]
      .join(" ")
      .toLowerCase();
    return hay.indexOf(query) !== -1;
  });
}

function groupItemsByArticle(list) {
  var source = list || itemJsonData || [];
  var parents = source.filter(isParentItem);
  // Include orphans only if their parent is missing from the filtered set:
  // when filtering, if a shade matches but parent does not, promote shade's parent from full list.
  var parentIds = {};
  parents.forEach(function (p) {
    parentIds[String(p.item_id)] = true;
  });
  var groups = parents.map(function (p) {
    return {
      parent: p,
      shades: childrenOfParent(p.item_id, source).sort(function (a, b) {
        return String(a.item_color || "").localeCompare(String(b.item_color || ""));
      }),
    };
  });

  // Shades whose parent is not in filtered parents: attach under parent from full itemJsonData
  var unmatchedShades = source.filter(function (i) {
    return !isParentItem(i) && !parentIds[String(i.item_parent_id)];
  });
  unmatchedShades.forEach(function (shade) {
    var fullParent = (itemJsonData || []).find(function (p) {
      return String(p.item_id) === String(shade.item_parent_id);
    });
    if (!fullParent) {
      return;
    }
    var existing = groups.find(function (g) {
      return String(g.parent.item_id) === String(fullParent.item_id);
    });
    if (existing) {
      if (
        !existing.shades.some(function (s) {
          return String(s.item_id) === String(shade.item_id);
        })
      ) {
        existing.shades.push(shade);
      }
    } else {
      groups.push({ parent: fullParent, shades: [shade] });
      parentIds[String(fullParent.item_id)] = true;
    }
  });

  groups.sort(function (a, b) {
    return String(itemCodeDisplay(a.parent)).localeCompare(
      String(itemCodeDisplay(b.parent))
    );
  });
  return groups;
}

function itemActionButtonsHtml(val) {
  var item_id = val.item_id;
  var item_status = val.item_status;
  var item_parent_id = val.item_parent_id;
  var editBtn =
    `<button type="button" class="btn btn-sm btn-outline-primary updateItem" data-id="${item_id}"><i class='bx bx-pencil' ></i></button >`;
  var addShadeChildBtn = isParentItem(val)
    ? `<button type="button" class="btn btn-sm btn-outline-secondary addShadeForParent" data-id="${item_id}" title="Add shade"><i class='bx bx-plus'></i></button>`
    : "";
  var enBtn = `<button type="button" class="btn btn-sm btn-outline-success disable" data-id="${item_id}"><i class='bx bx-check-circle' ></i></button >`;
  var dsBtn = `<button type="button" class="btn btn-sm btn-outline-danger enable" data-id="${item_id}"><i class='bx bx-x'></i></button >`;
  var actBtn = item_status == "1" ? dsBtn : enBtn;
  return getActionButtons(accessType, editBtn + addShadeChildBtn, actBtn);
}

function refreshItemListView(filterData) {
  if (!$(".itemTableDiv").length) {
    return;
  }
  if ($("#itemViewModeToggle").length && itemMasterViewMode === "article") {
    loaditemArticleBoard(filterData);
  } else {
    loaditemTable(filterData);
  }
}

function categoryTableLoad() {
  loadSelect("item_category", categoryJsonData, "category_id", "category_name");
}

function keywordTableLoad() {
  const selectedKeywords = $("#itemKeyword").val();
  console.log("Selected Keywords:", selectedKeywords);
  loadSelect("item_keyword[]", keywordJsonData, "keyword_id", "keyword_name");
  $("#itemKeyword").select2({
    dropdownParent: $("#itemAddModal"),
  });
  $("#itemKeyword").val(selectedKeywords).trigger("change");
}

function loadGstList(data) {
  let gstSelect = data;
  loadSelect("item_gst", gstSelect, "tgl_id", "tgl_gst_per");
}

function loadHsnList(data) {
  let hsnSelect = data;
  loadSelect("item_hsn", hsnSelect, "thl_hsn_id", "thl_hsn");
}

// const accessType = 4;
getItemDataAjax();
resetForm(
  "#itemAddModalForm",
  'button[href="#itemAddModal"],button[data-bs-target="#itemAddModal"],#addItemBtn'
);
addSubmitBtn("#itemAddModalSubmitBtn", saveBtn);
$(document).on("click", "#tryBtn", function () {
  console.log("btn click");

  $("#itemAddModal").modal("close");
});
$(document).on(
  "click",
  "#addItemBtn,button[href='#itemAddModal'],button[data-bs-target='#itemAddModal']",
  function () {
    prepareItemModalForAdd("article");
  }
);

$(document).on("click", "#addShadeBtn", function () {
  prepareItemModalForAdd("shade");
  $("#itemAddModal").modal("show");
});

$(document).on("click", "#itemViewModeToggle [data-view]", function () {
  var mode = $(this).data("view");
  setItemMasterViewMode(mode);
  refreshItemListView();
});

$(document).on("input", "#itemBoardFilter", function () {
  itemBoardFilterText = $(this).val() || "";
  if (itemMasterViewMode === "article") {
    loaditemArticleBoard();
  }
});

function ensureItemImagePreviewHosts() {
  if (!$("#previewContainer").length) {
    return;
  }
  if (!$("#itemSavedImagesHost").length) {
    $("#previewContainer").html(
      '<div id="itemSavedImagesHost" class="d-inline"></div><div id="itemPendingImagesHost" class="d-inline"></div>'
    );
  }
}

function clearPendingItemImages() {
  pendingItemImages.forEach(function (p) {
    if (p.previewUrl && String(p.previewUrl).indexOf("blob:") === 0) {
      try {
        URL.revokeObjectURL(p.previewUrl);
      } catch (e) {}
    }
  });
  pendingItemImages = [];
  $("#itemsImages").val("");
  ensureItemImagePreviewHosts();
  $("#itemPendingImagesHost").empty();
}

function syncItemsImagesRequired() {
  // Never use native `required` on the file input: pending cropped blobs
  // clear the input value, which would make the browser block submit.
  $("#itemsImages").removeAttr("required");
}

function prepareItemModalForAdd(mode) {
  $("#itemAddModalForm")[0].reset();
  $("#itemKeyword").val(null).trigger("change");
  clearPendingItemImages();
  ensureItemImagePreviewHosts();
  $("#itemSavedImagesHost").empty();
  syncItemsImagesRequired();
  addSubmitBtn("#itemAddModalSubmitBtn", saveBtn);
  $("#itemEntryMode").val(mode || "article");
  applyEntryModeUI();
  loadParentArticleSelect();
  if ((mode || "article") === "article") {
    applyArticleCodeDefaultForAdd();
  } else {
    $("#itemCode").val("");
  }
  var titleCode =
    mode === "shade"
      ? "Add Shade"
      : `Add Article ${nextArticleCode || itemCodeDisplay({ item_id: parseInt(lastItemId || 0) + 1 })}`;
  $("#itemAddModalLabel").text(titleCode);
}

function applyEntryModeUI() {
  var mode = $("#itemEntryMode").val();
  if (mode === "shade") {
    $(".item-parent-wrap").removeClass("d-none");
    $("#itemParentId").attr("required", true);
    $("#itemCode").prop("readonly", true);
    $("#suggestArticleCodeBtn").prop("disabled", true);
    $("#itemColor").attr("required", true);
    $("#itemColorLabel").text("Color / Shade *");
    $("#itemCodeLabel").attr(
      "title",
      "Required. Shade copies Article / Item Code from the selected parent. Set Color/Shade for this child."
    );
    $("#itemCode").attr(
      "title",
      "Required. Copied from parent article for shade rows."
    );
  } else {
    $(".item-parent-wrap").addClass("d-none");
    $("#itemParentId").val("").removeAttr("required");
    $("#itemCode").prop("readonly", false);
    $("#suggestArticleCodeBtn").prop("disabled", false);
    // Color optional on Parent Article — if set, server creates first shade
    $("#itemColor").removeAttr("required");
    $("#itemColorLabel").text("Color (optional — becomes first shade)");
    $("#itemCodeLabel").attr(
      "title",
      "Required. Auto suggests next code (default ST/n). You can edit it."
    );
    $("#itemCode").attr(
      "title",
      "Required. Auto suggests next code (default ST/n). Existing items keep ST/{id}."
    );
  }
}

function applyArticleCodeDefaultForAdd() {
  $("#articleCodeMode").val(articleSettings.mode || "auto");
  $("#articleCodePrefix").val(articleSettings.prefix || "ST/");
  if ((articleSettings.mode || "auto") === "auto") {
    $("#itemCode").val(nextArticleCode || "");
  } else {
    $("#itemCode").val("");
  }
}

function loadParentArticleSelect(selectedId) {
  var $sel = $("#itemParentId");
  $sel.empty().append($("<option></option>").attr("value", "").text("Select Article"));
  $.each(parentArticlesData || [], function (_i, item) {
    var label =
      itemCodeDisplay(item) +
      " - " +
      (item.item_name || "") +
      (item.item_color ? " (" + item.item_color + ")" : "");
    $sel.append(
      $("<option></option>").attr("value", item.item_id).text(label)
    );
  });
  if (selectedId) {
    $sel.val(String(selectedId));
  }
}

function fillFormFromParentArticle(parent) {
  if (!parent) return;
  $("#itemCode").val(itemCodeDisplay(parent));
  $("#itemManufacturer").val(parent.item_manufacturer || "");
  $("#itemName").val(parent.item_name || "");
  $("#itemYarn").val(parent.item_yarn || "");
  $("#itemCount").val(parent.item_count || "");
  $("#itemConstruction").val(parent.item_construction || "");
  $("#itemWidth").val(parent.item_width || "");
  $("#itemGsm").val(parent.item_weight || "");
  $("#itemWaving").val(parent.item_waving || "");
  $("#itemPattern").val(parent.item_pattern || "");
  $("#itemRemark").val(parent.item_remark || "");
  $("#itemShortCode").val(parent.item_short_code || "");
  if (parent.item_type) $("#itemType").val(parent.item_type).change();
  if (parent.item_form) $("#itemForm").val(parent.item_form).change();
  if (parent.item_finished_form)
    $("#itemFinishedForm").val(parent.item_finished_form).change();
  if (parent.item_category) $("#itemCategory").val(parent.item_category);
  if (parent.item_unit) $("#itemUnit").val(parent.item_unit);
  if (parent.item_gst) $("#itemGst").val(parent.item_gst);
  if (parent.item_hsn) $("#itemHsn").val(parent.item_hsn);
  $("#itemColor").val("").focus();
}

window.prepareItemModalForAdd = prepareItemModalForAdd;
window.fillFormFromParentArticle = fillFormFromParentArticle;
window.loadParentArticleSelect = loadParentArticleSelect;

function getItemDataAjax() {
  $.ajax({
    url: "/getListOfItemJsonAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    dataType: "json",
    success: function (data) {
      itemJsonData = data.itemList;
      parentArticlesData = data.parentArticles || [];
      articleSettings = data.articleSettings || { mode: "auto", prefix: "ST/" };
      nextArticleCode = data.nextArticleCode || "";
      gstSelect = data.gstList;
      keywordSelect = data.keywordsList;
      hsnSelect = data.hsnList;
      unitSelect = data.unitsList;
      categorySelect = data.categoryList;
      itemTypeSelect = data.itemType;
      itemFormSelect = data.itemForm;
      itemFinishedFormSelect = data.itemFinishedForm;

      if ($("#itemViewModeToggle").length) {
        itemMasterViewMode = getStoredItemMasterViewMode();
        syncItemMasterViewToggleUi();
        $("#itemBoardFilter").val(itemBoardFilterText || "");
      }
      refreshItemListView(data.itemList);
      loadParentArticleSelect();
      $("#articleCodeMode").val(articleSettings.mode || "auto");
      $("#articleCodePrefix").val(articleSettings.prefix || "ST/");
      loadSelectConst("item_type", data.itemType, "Select Type");
      loadSelectConst("item_form", data.itemForm, "Select Form");
      loadSelectConst(
        "item_finished_form",
        data.itemFinishedForm,
        "Select Finished Form"
      );
      loadSelect("item_hsn", hsnSelect, "thl_hsn_id", "thl_hsn", "Select HSN");
      loadSelect("item_unit", unitSelect, "munId", "uni_name", "Select UNIT");
      loadSelect("item_gst", gstSelect, "tgl_id", "tgl_gst_per", "Select Gst");
      loadSelect(
        "item_category",
        categorySelect,
        "category_id",
        "category_name",
        "Select Category"
      );
      if (typeof keywordTableLoad === "function") {
        keywordJsonData = keywordSelect;
        keywordTableLoad();
      }
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
}
$("form#itemAddModalForm").submit(function (e) {
  e.preventDefault();

  var submitter =
    (e.originalEvent && e.originalEvent.submitter) ||
    document.activeElement ||
    $("#itemAddModalSubmitBtn button[type='submit']")[0];
  var opt = $(submitter).data("id") || $("#itemAddModalSubmitBtn button[type='submit']").data("id") || "save";

  var url = opt === "save" ? "/saveItemDataAjax" : "/updateItemDataAjax";

  var hasSavedPreview = $("#itemSavedImagesHost .item-saved-thumb").length > 0;
  if (opt === "save" && pendingItemImages.length === 0 && !hasSavedPreview) {
    showNotification("Please add at least one image (you can crop/rotate before save).", "danger");
    syncItemsImagesRequired();
    return;
  }

  // Create a FormData object to handle file uploads
  var formData = new FormData(this);

  // Prefer edited/pending blobs over raw file input (avoids double upload)
  formData.delete("items_images[]");
  formData.delete("items_images");
  pendingItemImages.forEach(function (p) {
    if (p.file) {
      formData.append("items_images[]", p.file, p.name || p.file.name || "item.jpg");
    }
  });

  // Article / primary mode: always clear parent so first item stays primary
  if ($("#itemEntryMode").val() !== "shade") {
    formData.set("item_parent_id", "");
    formData.set("item_entry_mode", "article");
  } else {
    formData.set("item_entry_mode", "shade");
    if (!$("#itemParentId").val()) {
      showNotification("Select the primary article for this shade.", "danger");
      return;
    }
    if (!$.trim($("#itemColor").val() || "")) {
      showNotification("Shade / Colour is required under the primary article.", "danger");
      return;
    }
  }

  if (opt !== "save") {
    var itemId =
      $("#updateItem").attr("data-itemid") ||
      $("input[name='item_id']").val() ||
      "";
    if (!itemId) {
      showNotification("Missing item id for update.", "danger");
      return;
    }
    formData.append("item_id", itemId);
  }

  $.ajax({
    url: url,
    data: formData,
    headers: {
      "X-CSRF-TOKEN": csrfToken, // CSRF token for security
    },
    contentType: false, // Required for sending FormData
    processData: false, // Prevent automatic data processing
    method: "post",
    dataType: "json",
    success: function (data) {
      if (data.status === 400 || data.status === 404) {
        showNotification(data.msg || "Save failed", "danger");
        return;
      }
      var message = opt === "save" ? "Added" : "Updated";
      showNotification(message, "success");
      itemJsonData = data.itemList;
      parentArticlesData = data.parentArticles || parentArticlesData;
      nextArticleCode = data.nextArticleCode || nextArticleCode;
      clearPendingItemImages();
      refreshItemListView();
      loadParentArticleSelect();
      $("#itemAddModal").modal("hide");
      resetForm(
        "#itemAddModalForm",
        'button[href="#itemAddModal"],button[data-bs-target="#itemAddModal"],#addItemBtn,.txn-quick-add-item'
      );
      // Notify Purchase / PO screens to refresh Article→Shade pickers
      // Pass as [payload] — jQuery expands plain objects into multiple args
      try {
        // Prefer shade id when article create auto-made first shade from colour
        var selectId = data.shadeId || data.itemId || null;
        $(document).trigger("itemMaster:listUpdated", [
          {
            itemList: itemJsonData,
            parentArticles: parentArticlesData,
            itemId: selectId,
            shadeId: data.shadeId || null,
            parentItemId: data.parentItemId || null,
            action: opt === "save" ? "save" : "update",
          },
        ]);
      } catch (err) {}
    },
    error: function (xhr) {
      var errorMessage = "Something is wrong, Error Code: " + xhr.status;
      showNotification(errorMessage, "danger");
      console.error("Error details:", xhr);
    },
  });
});

function itemThumbHtml(images) {
  var first = "";
  if (images) {
    first = String(images)
      .split(",")
      .map(function (s) {
        return s.trim();
      })
      .filter(Boolean)[0];
  }
  if (first) {
    var src = "/app-assets/uploads/itemImgs/" + encodeURIComponent(first);
    return (
      `<a href="${src}" target="_blank" class="item-thumb-link" title="Open image">` +
      `<img src="${src}" alt="" class="item-list-thumb" loading="lazy" ` +
      `onerror="this.style.display='none';this.parentElement.insertAdjacentHTML('beforeend','<span class=\\'item-list-thumb-empty\\'>—</span>');">` +
      `</a>`
    );
  }
  return `<span class="item-list-thumb-empty">—</span>`;
}

function loaditemTable(filterData) {
  const data = filterData === undefined ? itemJsonData : filterData;
  destroyItemDataTable();

  var output = "";

  output += `<table class="table table-bordered table-striped itemTableList align-middle"  id="itemTableList">
  <thead>
      <tr>
         <th>Sr. No.</th>
          <th>Image</th>
          <th>Article / Item Code</th>
          <th>Name</th>
          <th>Shade</th>
          <th>Role</th>
          <th>Manufacturer</th>
          <th>Type</th>
          <th>Form</th>
          <th>Count</th>
          <th>Const</th>
          <th>Width</th>
          <th>Action</th>
      </tr>
  </thead>
  <tbody id="itemTableBody">`;

  $.each(data, function (index, val) {
    let {
      item_name,
      item_count,
      item_construction,
      item_color,
      item_width,
      item_form,
      item_type,
      item_parent_id,
      item_manufacturer,
      parent_item_name,
      images,
    } = val;
    lastItemId = val.item_id;
    let actionBtn = itemActionButtonsHtml(val);
    let roleLabel = !isParentItem(val)
      ? `Shade of ${parent_item_name || itemCodeDisplay(val)}`
      : "Article";
    let nameCell = !isParentItem(val)
      ? `<span class="ps-3">${item_name}</span>`
      : item_name;
    output += `<tr>
                            <td>${index + 1}</td>
                            <td class="text-center">${itemThumbHtml(images)}</td>
                                <td>${itemCodeDisplay(val)}</td>
                        <td>${nameCell}</td>
                        <td>${item_color || "-"}</td>
                        <td>${roleLabel}</td>
                        <td>${item_manufacturer || "-"}</td>
                        <td>${itemTypeSelect[item_type] ?? "-"}</td>
                        <td>${itemFormSelect[item_form] ?? "-"}</td>
                        <td>${item_count}</td>
                        <td>${item_construction}</td>
                        <td>${item_width}</td>
                                <td>${actionBtn}</td>
                            </tr>`;
  });

  if (!data || data.length === 0) {
    output += `<tr><td colspan="13">No Data</td></tr>`;
  }
  output += `</tbody>
</table>`;
  $(".itemTableDiv").empty().append(output);
  $(".itemTableList").DataTable({
    lengthMenu: [
      [10, 25, 50, -1],
      [10, 25, 50, "All"],
    ],
    columnDefs: [{ orderable: false, targets: [1, 12] }],
  });
}

function loaditemArticleBoard(filterData) {
  destroyItemDataTable();
  var source = filterData === undefined ? itemJsonData : filterData;
  var filtered = filterItemsForBoard(source, itemBoardFilterText);
  var groups = groupItemsByArticle(filtered);

  var output = `<div class="item-article-board">`;
  if (!groups.length) {
    output += `<div class="text-muted p-3">No articles match this filter.</div>`;
  }

  groups.forEach(function (group) {
    var parent = group.parent;
    lastItemId = parent.item_id;
    var shadeCount = group.shades.length;
    output += `<div class="item-article-card" data-parent-id="${parent.item_id}">
      <div class="item-article-card-head">
        <div class="item-article-meta">
          <div class="text-center">${itemThumbHtml(parent.images)}</div>
          <div>
            <p class="item-article-title"><span class="badge bg-secondary me-1">Primary</span>${itemCodeDisplay(parent)} — ${parent.item_name || ""}</p>
            <p class="item-article-sub">${parent.item_manufacturer ? parent.item_manufacturer + " · " : ""}${shadeCount} shade${shadeCount === 1 ? "" : "s"} under it${parent.item_color ? " · base " + parent.item_color : ""}</p>
          </div>
        </div>
        <div class="item-article-actions">${itemActionButtonsHtml(parent)}</div>
      </div>
      <div class="item-shade-strip">`;

    if (!group.shades.length) {
      output += `<span class="item-shade-empty">No shades yet — use + to add one</span>`;
    } else {
      group.shades.forEach(function (shade) {
        output += `<div class="item-shade-chip" data-item-id="${shade.item_id}">
          ${itemThumbHtml(shade.images)}
          <span class="item-shade-chip-label">${shade.item_color || "Shade"}</span>
          <span class="text-muted small">${itemCodeDisplay(shade)}</span>
          <span>${itemActionButtonsHtml(shade)}</span>
        </div>`;
      });
    }
    output += `</div></div>`;
  });

  output += `</div>`;
  $(".itemTableDiv").empty().append(output);
}

$(document).on("click", ".updateItem", function () {
  resetForm();
  clearPendingItemImages();
  $("#itemsImages").val(""); // Clear the file input
  const itemId = $(this).data("id");
  $(".select2-selection__rendered").html("");
  const foundData = itemJsonData.find((item) => item.item_id == itemId);

  if (foundData) {
    $("#itemAddModalLabel").text(`Update Item ${itemCodeDisplay(foundData)}`);
    loadParentArticleSelect(foundData.item_parent_id || "");
    $("#itemEntryMode").val(foundData.item_parent_id ? "shade" : "article");
    applyEntryModeUI();
    const fields = {
      "input[name = 'item_id']": "item_id",
      "input[name = 'item_code']": "item_code",
      "input[name = 'item_manufacturer']": "item_manufacturer",
      "input[name = 'item_short_code']": "item_short_code",
      "input[name = 'item_name']": "item_name",
      "input[name = 'item_yarn']": "item_yarn",
      "input[name = 'item_count']": "item_count",
      "input[name = 'item_construction']": "item_construction",
      "input[name = 'item_color']": "item_color",
      "input[name = 'item_width']": "item_width",
      "input[name = 'item_gsm']": "item_weight",
      "input[name = 'item_waving']": "item_waving",
      "input[name = 'item_buying_price']": "item_buying_price",
      "input[name = 'item_selling_price']": "item_selling_price",
      "input[name = 'item_remark']": "item_remark",
      "input[name = 'item_pattern']": "item_pattern",
      "select[name = 'item_form']": "item_form",
      "select[name = 'item_finished_form']": "item_finished_form",
      "select[name = 'item_category']": "item_category",
      "select[name = 'item_unit']": "item_unit",
      "select[name = 'item_gst']": "item_gst",
      "select[name = 'item_hsn']": "item_hsn",
      "select[name = 'uni_name']": "uni_name",
      "select[name = 'item_type']": "item_type",
    };

    $.each(fields, function (key, val) {
      $(key).val(foundData[val]);
      if (
        val === "item_form" ||
        val === "item_finished_form" ||
        val === "item_unit" ||
        val === "item_gst" ||
        val === "item_hsn" ||
        val === "uni_name" ||
        val === "item_type"
      ) {
        $(key).change();
      }
    });
    if (!foundData.item_code) {
      $("#itemCode").val(itemCodeDisplay(foundData));
    }
    if (foundData.item_parent_id) {
      $("#itemParentId").val(String(foundData.item_parent_id));
    }
    console.log(foundData.keywords);
    if (foundData.keywords) {
      const uniqueKeywords = [
        ...new Set(foundData.keywords.split(",").map((item) => item.trim())),
      ];
      if (Array.isArray(uniqueKeywords) && uniqueKeywords.length > 0) {
        $("#itemKeyword").val(uniqueKeywords).trigger("change"); // Set the new value and trigger change for select2
      } else {
        $("#itemKeyword").val("").trigger("change");
      }
    } else {
      $("#itemKeyword").val("").trigger("change");
    }
    if (foundData.images) {
      const arr = [
        ...new Set(foundData.images.split(",").map((item) => item.trim())),
      ]; // Remove duplicate image names
      console.log(arr);
      updatePreviewContainer(arr);
    } else {
      ensureItemImagePreviewHosts();
      $("#itemSavedImagesHost").empty();
      syncItemsImagesRequired();
    }
    const updateBtn = ` <button type="submit" id="updateItem"  data-itemid="${itemId} " class="btn btn-primary">Update</button>`;
    addSubmitBtn("#itemAddModalSubmitBtn", updateBtn);
  }
  $("#itemAddModal").modal("show");
});

$(document).on("click", ".disable, .enable", function () {
  const itemIdForStatus = $(this).data("id");
  const acceessStatus = $(this).hasClass("disable") ? 1 : 0;
  const actionMsg =
    acceessStatus == 1
      ? "Are you sure you want to enable this item?"
      : "Are you sure you want to disable this item?";
  if (!confirm(actionMsg)) {
    return;
  }
  changeUsersAccess(itemIdForStatus, acceessStatus);
});

function changeUsersAccess(itemIdForStatus, acceessStatus) {
  return $.ajax({
    url: "/changeItemStatusAjax",
    method: "post",
    headers: {
      "X-CSRF-TOKEN": csrfToken,
    },
    data: {
      itemIdForStatus: itemIdForStatus,
      acceessStatus: acceessStatus,
    },
    dataType: "json",
    success: function (data) {
      showNotification("Status Upadte", "success");
      itemJsonData = data.itemList;
      refreshItemListView();
    },
    error: function (xhr) {
      $(".overlay").addClass("noneGroup");
      toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
    },
  });
}
// setupPrintButton("tryBtn", "itemTableList");

function setupPrintButton(buttonId, tableId) {
  $("#" + buttonId).click(function () {
    var printContents = $("#" + tableId).prop("outerHTML");
    var originalContents = $("body").html();
    $("body").html(printContents);
    window.print();
    $("body").html(originalContents);
  });
}

////imp — pending images + Cropper.js (crop / rotate / resize)
function renderPendingItemImages() {
  ensureItemImagePreviewHosts();
  var $host = $("#itemPendingImagesHost");
  $host.empty();
  pendingItemImages.forEach(function (p) {
    var $wrap = $(
      '<div class="item-pending-thumb" data-pending-id="' + p.id + '"></div>'
    );
    $wrap.append(
      $("<img>")
        .attr("src", p.previewUrl)
        .attr("alt", p.name || "Pending")
    );
    var $actions = $('<div class="item-img-actions"></div>');
    $actions.append(
      '<button type="button" class="btn btn-outline-primary btn-sm editPendingItemImage" data-pending-id="' +
        p.id +
        '" title="Crop / rotate / resize">Edit</button>'
    );
    $actions.append(
      '<button type="button" class="btn btn-outline-danger btn-sm removePendingItemImage" data-pending-id="' +
        p.id +
        '" title="Remove">×</button>'
    );
    $wrap.append($actions);
    $host.append($wrap);
  });
  syncItemsImagesRequired();
}

function addFilesToPendingItemImages(fileList) {
  if (!fileList || !fileList.length) {
    return;
  }
  Array.prototype.forEach.call(fileList, function (file) {
    if (!file || !String(file.type || "").match(/^image\//i)) {
      return;
    }
    pendingImageSeq += 1;
    var id = "p" + pendingImageSeq + "_" + Date.now();
    var previewUrl = URL.createObjectURL(file);
    pendingItemImages.push({
      id: id,
      file: file,
      name: file.name || "item.jpg",
      previewUrl: previewUrl,
    });
  });
  // Drop required before clearing the input so native validation never blocks
  // an empty file field when pending blobs already exist.
  $("#itemsImages").removeAttr("required");
  $("#itemsImages").val("");
  renderPendingItemImages();
}

function destroyItemImageCropper() {
  if (itemImageCropper) {
    try {
      itemImageCropper.destroy();
    } catch (e) {}
    itemImageCropper = null;
  }
}

function resetItemImageEditTarget(src) {
  destroyItemImageCropper();
  var $stage = $("#itemImageEditStage");
  if (!$stage.length) {
    return null;
  }
  $stage.empty();
  var $img = $("<img>", {
    id: "itemImageEditTarget",
    alt: "Edit",
    css: { maxWidth: "100%", display: "block" },
  });
  $stage.append($img);
  return $img[0];
}

function openItemImageEditor(ctx) {
  if (typeof Cropper === "undefined") {
    showNotification("Image editor library failed to load. Refresh and try again.", "danger");
    return;
  }
  itemImageEditCtx = ctx;
  var el = resetItemImageEditTarget();
  if (!el) {
    return;
  }
  $("#itemImageAspect").val("NaN");
  $("#itemImageEditApply").prop("disabled", false).text("Apply");
  var opened = false;
  var onReady = function () {
    if (opened) {
      return;
    }
    opened = true;
    $("#itemImageEditModal").modal("show");
  };
  el.onload = onReady;
  el.onerror = function () {
    showNotification("Could not load image for editing.", "danger");
    itemImageEditCtx = null;
  };
  // Same-origin path; cache-bust saved files so canvas is not stale
  var src = ctx.src || "";
  if (ctx.mode === "saved" && src && src.indexOf("blob:") !== 0) {
    src += (src.indexOf("?") >= 0 ? "&" : "?") + "_=" + Date.now();
  }
  el.src = src;
  if (el.complete && el.naturalWidth > 0) {
    onReady();
  }
}

$("#itemsImages").on("change", function (event) {
  addFilesToPendingItemImages(event.target.files);
});

$(document).on("click", "#itemAddModalResetBtn", function () {
  clearPendingItemImages();
  ensureItemImagePreviewHosts();
  $("#itemSavedImagesHost").empty();
  syncItemsImagesRequired();
});

function updatePreviewContainer(images) {
  ensureItemImagePreviewHosts();
  var $host = $("#itemSavedImagesHost");
  $host.empty();
  if (!images || !images.length) {
    syncItemsImagesRequired();
    return;
  }
  images.forEach(function (imageUrl) {
    if (!imageUrl) {
      return;
    }
    var src = "/app-assets/uploads/itemImgs/" + encodeURIComponent(imageUrl);
    var $wrap = $('<div class="item-pending-thumb item-saved-thumb"></div>').attr(
      "data-saved",
      imageUrl
    );
    $wrap.append($("<img>").attr("src", src).attr("alt", imageUrl));
    var $actions = $('<div class="item-img-actions"></div>');
    $actions.append(
      $('<button type="button" class="btn btn-outline-primary btn-sm editSavedItemImage" title="Crop / rotate / resize into a new upload">Edit</button>').attr(
        "data-id",
        imageUrl
      )
    );
    $actions.append(
      $('<button type="button" class="btn btn-outline-danger btn-sm deleteBtn" title="Delete saved image">×</button>').attr(
        "data-id",
        imageUrl
      )
    );
    $wrap.append($actions);
    $host.append($wrap);
  });
  syncItemsImagesRequired();
}

$(document).on("click", ".removePendingItemImage", function () {
  var id = String($(this).data("pending-id"));
  var idx = pendingItemImages.findIndex(function (p) {
    return String(p.id) === id;
  });
  if (idx >= 0) {
    var removed = pendingItemImages.splice(idx, 1)[0];
    if (removed && removed.previewUrl && String(removed.previewUrl).indexOf("blob:") === 0) {
      try {
        URL.revokeObjectURL(removed.previewUrl);
      } catch (e) {}
    }
  }
  renderPendingItemImages();
});

$(document).on("click", ".editPendingItemImage", function () {
  var id = String($(this).data("pending-id"));
  var found = pendingItemImages.find(function (p) {
    return String(p.id) === id;
  });
  if (!found) {
    return;
  }
  openItemImageEditor({
    mode: "pending",
    pendingId: found.id,
    src: found.previewUrl,
    name: found.name,
  });
});

$(document).on("click", ".editSavedItemImage", function () {
  var imageUrl = $(this).attr("data-id");
  if (!imageUrl) {
    return;
  }
  var src = "/app-assets/uploads/itemImgs/" + encodeURIComponent(imageUrl);
  openItemImageEditor({
    mode: "saved",
    savedName: imageUrl,
    src: src,
    name: String(imageUrl).replace(/^.*[\\/]/, "") || "item.jpg",
  });
});

$(document).on("shown.bs.modal", "#itemImageEditModal", function () {
  var el = document.getElementById("itemImageEditTarget");
  if (!el || !el.getAttribute("src") || typeof Cropper === "undefined") {
    return;
  }
  destroyItemImageCropper();
  // Wait a tick so nested modal layout/size is stable
  setTimeout(function () {
    if (!$("#itemImageEditModal").is(":visible")) {
      return;
    }
    el = document.getElementById("itemImageEditTarget");
    if (!el || !el.src) {
      return;
    }
    itemImageCropper = new Cropper(el, {
      viewMode: 1,
      autoCropArea: 1,
      responsive: true,
      background: false,
      movable: true,
      zoomable: true,
      rotatable: true,
      scalable: true,
    });
  }, 80);
});

$(document).on("hidden.bs.modal", "#itemImageEditModal", function () {
  destroyItemImageCropper();
  itemImageEditCtx = null;
  $("#itemImageEditApply").prop("disabled", false).text("Apply");
  resetItemImageEditTarget();
});

$(document).on("change", "#itemImageAspect", function () {
  if (!itemImageCropper) {
    return;
  }
  var v = parseFloat($(this).val());
  itemImageCropper.setAspectRatio(isNaN(v) ? NaN : v);
});

$(document).on("click", "#itemImageRotateLeft", function () {
  if (itemImageCropper) {
    itemImageCropper.rotate(-90);
  }
});
$(document).on("click", "#itemImageRotateRight", function () {
  if (itemImageCropper) {
    itemImageCropper.rotate(90);
  }
});
$(document).on("click", "#itemImageZoomIn", function () {
  if (itemImageCropper) {
    itemImageCropper.zoom(0.1);
  }
});
$(document).on("click", "#itemImageZoomOut", function () {
  if (itemImageCropper) {
    itemImageCropper.zoom(-0.1);
  }
});
$(document).on("click", "#itemImageReset", function () {
  if (itemImageCropper) {
    itemImageCropper.reset();
  }
});

$(document).on("click", "#itemImageEditApply", function () {
  if (!itemImageCropper || !itemImageEditCtx) {
    showNotification("Nothing to apply.", "danger");
    return;
  }
  var $applyBtn = $("#itemImageEditApply");
  if ($applyBtn.prop("disabled")) {
    return;
  }
  $applyBtn.prop("disabled", true).text("Applying…");

  var maxEdge = parseInt($("#itemImageMaxEdge").val(), 10) || 0;
  var canvas = itemImageCropper.getCroppedCanvas(
    maxEdge > 0
      ? { maxWidth: maxEdge, maxHeight: maxEdge, imageSmoothingEnabled: true, imageSmoothingQuality: "high" }
      : { imageSmoothingEnabled: true, imageSmoothingQuality: "high" }
  );
  if (!canvas) {
    $applyBtn.prop("disabled", false).text("Apply");
    showNotification("Could not process image.", "danger");
    return;
  }
  var ctx = itemImageEditCtx;
  var baseName = (ctx.name || "item.jpg").replace(/\.[^.]+$/, "") + ".jpg";
  canvas.toBlob(
    function (blob) {
      if (!blob) {
        $applyBtn.prop("disabled", false).text("Apply");
        showNotification("Could not export image.", "danger");
        return;
      }
      var file;
      try {
        file = new File([blob], baseName, { type: "image/jpeg" });
      } catch (e) {
        file = blob;
        file.name = baseName;
      }
      var previewUrl = URL.createObjectURL(blob);
      if (ctx.mode === "pending" && ctx.pendingId) {
        var found = pendingItemImages.find(function (p) {
          return String(p.id) === String(ctx.pendingId);
        });
        if (found) {
          if (found.previewUrl && String(found.previewUrl).indexOf("blob:") === 0) {
            try {
              URL.revokeObjectURL(found.previewUrl);
            } catch (err) {}
          }
          found.file = file;
          found.name = baseName;
          found.previewUrl = previewUrl;
        }
      } else {
        pendingImageSeq += 1;
        pendingItemImages.push({
          id: "p" + pendingImageSeq + "_" + Date.now(),
          file: file,
          name: baseName,
          previewUrl: previewUrl,
        });
      }
      renderPendingItemImages();
      $("#itemImageEditModal").modal("hide");
      showNotification("Image adjusted. Save the item to upload.", "success");
    },
    "image/jpeg",
    0.9
  );
});

$(document).on("click", "#previewContainer .deleteBtn", function () {
  const imageUrl = $(this).attr("data-id");
  const imgContainer = $(this).closest(".item-saved-thumb");
  if (!imageUrl) {
    return;
  }

  if (confirm("Are you sure you want to delete this image?")) {
    $.ajax({
      url: "/deleteItemImageAjax",
      method: "post",
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      data: {
        imageUrl: imageUrl,
      },
      dataType: "json",
      success: function (response) {
        if (response.success) {
          imgContainer.remove();
          syncItemsImagesRequired();
          showNotification("Image deleted successfully", "success");
        } else {
          showNotification("Failed to delete image", "danger");
        }
      },
      error: function (xhr) {
        const errorMessage = "Error deleting image, Code: " + xhr.status;
        showNotification(errorMessage, "danger");
        console.error("Error details:", xhr);
      },
    });
  }
});

$("#itemColor,#itemYarn,#itemCount,#itemConstruction").on("input", function () {
  var input1 = $("#itemYarn").val();
  var input2 = $("#itemCount").val();
  var input3 = $("#itemConstruction").val();
  var input4 = $("#itemColor").val();
  var result = `${input1
    .substring(0, 8)
    .replace("% ", "")}_${input2}_${input3}_${input4.substring(0, 3)}`;
  $("#itemShortCode").val(result);
  $("#itemShortCode + .labedActive").addClass("active");
});

$(document).on("change", "select[name='item_finished_form']", function () {
  var shadeMode = $("#itemEntryMode").val() === "shade";
  if ($(this).val() == 1) {
    $("#itemPattern").removeAttr("required");
    // Color required only for shade rows; article colour stays optional
    if (shadeMode) {
      $("#itemColor").attr("required", true);
    }
  }
  if ($(this).val() == 2) {
    if (!shadeMode) {
      $("#itemColor").removeAttr("required");
    }
    $("#itemPattern").attr("required", true);
  }
});

$(document).on("change", "select[name='item_form']", function () {
  console.log($(this).val());
  if ($(this).val() == 1) {
    $("#itemFinishedForm").attr("disabled", true);
  }
  if ($(this).val() == 2) {
    $("#itemFinishedForm").removeAttr("disabled");
  }
});

$(document).on("change", "#itemEntryMode", function () {
  applyEntryModeUI();
  if ($(this).val() === "article") {
    applyArticleCodeDefaultForAdd();
  } else {
    $("#itemCode").val("");
    var parent = (parentArticlesData || []).find(
      (p) => String(p.item_id) === String($("#itemParentId").val())
    );
    if (parent) {
      fillFormFromParentArticle(parent);
    }
  }
});

$(document).on("change", "#itemParentId", function () {
  var parent = (parentArticlesData || []).find(
    (p) => String(p.item_id) === String($(this).val())
  );
  fillFormFromParentArticle(parent);
});

$(document).on("click", ".addShadeForParent", function () {
  var parentId = $(this).data("id");
  prepareItemModalForAdd("shade");
  loadParentArticleSelect(parentId);
  var parent = (parentArticlesData || []).find(
    (p) => String(p.item_id) === String(parentId)
  );
  fillFormFromParentArticle(parent);
  $("#itemAddModal").modal("show");
});

$(document).on("click", "#suggestArticleCodeBtn", function () {
  $.ajax({
    url: "/getNextItemArticleCodeAjax",
    method: "post",
    headers: { "X-CSRF-TOKEN": csrfToken },
    data: { prefix: $("#articleCodePrefix").val() || "ST/" },
    dataType: "json",
    success: function (data) {
      nextArticleCode = data.nextArticleCode || "";
      articleSettings = data.articleSettings || articleSettings;
      $("#itemCode").val(nextArticleCode);
    },
  });
});

$(document).on("click", "#saveArticleSettingsBtn", function () {
  $.ajax({
    url: "/updateItemArticleSettingsAjax",
    method: "post",
    headers: { "X-CSRF-TOKEN": csrfToken },
    data: {
      mode: $("#articleCodeMode").val(),
      prefix: $("#articleCodePrefix").val() || "ST/",
    },
    dataType: "json",
    success: function (data) {
      if (data.status === 200) {
        articleSettings = data.articleSettings || articleSettings;
        nextArticleCode = data.nextArticleCode || nextArticleCode;
        showNotification(data.msg || "Settings saved", "success");
        if (
          $("#itemEntryMode").val() === "article" &&
          (articleSettings.mode || "auto") === "auto"
        ) {
          $("#itemCode").val(nextArticleCode);
        }
      } else {
        showNotification(data.msg || "Unable to save", "danger");
      }
    },
    error: function (xhr) {
      showNotification("Error Code: " + xhr.status, "danger");
    },
  });
});

// $(document).on("click", "#download", () => {
//   const dataType = "application/vnd.ms-excel";
//   const tableSelect = document.getElementById("itemTableList");
//   const tableHTML = tableSelect.outerHTML.replace(/ /g, "%20");
//   const downloadLink = document.createElement("a");
//   const fileName = "table.xls";

//   document.body.appendChild(downloadLink);
//   downloadLink.href = `data:${dataType}, ${tableHTML}`;
//   downloadLink.download = fileName;
//   downloadLink.click();
// });
