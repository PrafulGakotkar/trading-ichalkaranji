/**
 * Apply WorkflowSettings field maps to transaction form input groups.
 * Each group: [data-wf-field="id"] wrapping label + input/select.
 */
(function (window, $) {
  "use strict";

  var COL_RE = /\bcol-(?:xs|sm|md|lg|xl|xxl)-\d+\b/g;

  function settingsFor(formKey) {
    var root = window.WorkflowSettings || {};
    return (root[formKey] && root[formKey].fields) || {};
  }

  function controlIn($group) {
    return $group
      .find("input, select, textarea")
      .not('[type="hidden"]')
      .not('[type="button"]')
      .not('[type="submit"]')
      .first();
  }

  /**
   * @param {string|jQuery} root
   * @param {object} fields map id -> {label,width,required,visible}
   * @returns {string[]} CSS selectors of required visible controls
   */
  function apply(root, fields) {
    var $root = $(root);
    var requiredSelectors = [];
    if (!$root.length || !fields) {
      return requiredSelectors;
    }

    Object.keys(fields).forEach(function (id) {
      var cfg = fields[id] || {};
      var $group = $root.find('[data-wf-field="' + id + '"]').first();
      if (!$group.length) {
        return;
      }

      var visible = cfg.visible !== false;
      if (!visible) {
        $group.addClass("d-none");
        controlIn($group).prop("required", false).removeAttr("required");
        return;
      }
      $group.removeClass("d-none");

      if (cfg.width) {
        var cls = ($group.attr("class") || "").replace(COL_RE, "").trim();
        $group.attr("class", (cls + " " + cfg.width).replace(/\s+/g, " ").trim());
      }

      var $label = $group.find("label.form-label, label").first();
      if ($label.length && cfg.label) {
        var req = !!cfg.required;
        $label.text(cfg.label + (req ? " *" : ""));
      }

      var $ctrl = controlIn($group);
      if (!$ctrl.length) {
        return;
      }
      if (cfg.required) {
        $ctrl.prop("required", true).attr("required", "required");
        var sid = $ctrl.attr("id");
        if (sid) {
          requiredSelectors.push("#" + sid);
        } else {
          var name = $ctrl.attr("name");
          if (name) {
            requiredSelectors.push('[name="' + name + '"]');
          }
        }
      } else {
        $ctrl.prop("required", false).removeAttr("required");
      }
    });

    return requiredSelectors;
  }

  function applyForm(formKey, root) {
    return apply(root || document, settingsFor(formKey));
  }

  window.WorkflowForm = {
    apply: apply,
    applyForm: applyForm,
    settingsFor: settingsFor,
  };
})(window, jQuery);
