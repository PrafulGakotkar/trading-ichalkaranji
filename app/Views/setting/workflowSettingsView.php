<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php
$catalog = workflowFormCatalog();
$settings = $workflowSettings ?? workflowReadSettings();
$widths = workflowWidthOptions();
?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-1"><?php echo esc($userData->menuRemark ?? 'Workflow Settings'); ?></h4>
                <p class="text-muted mb-3">Control approvals and each form’s input groups (label, width, required, visible).</p>
                <form id="workflowSettingsForm">
                    <ul class="nav nav-tabs" role="tablist">
                        <?php $i = 0; foreach ($catalog as $formKey => $meta): ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" id="tab-<?= esc($formKey) ?>" data-bs-toggle="tab" data-bs-target="#pane-<?= esc($formKey) ?>" type="button" role="tab">
                                    <?= esc($meta['title']) ?>
                                </button>
                            </li>
                        <?php $i++; endforeach; ?>
                    </ul>
                    <div class="tab-content border border-top-0 p-3">
                        <?php $i = 0; foreach ($catalog as $formKey => $meta):
                            $formCfg = $settings[$formKey] ?? ['fields' => []];
                            ?>
                            <div class="tab-pane fade <?= $i === 0 ? 'show active' : '' ?>" id="pane-<?= esc($formKey) ?>" role="tabpanel">
                                <?php if (!empty($meta['approval'])): ?>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               id="approval_<?= esc($formKey) ?>"
                                               name="forms[<?= esc($formKey) ?>][approvalRequired]"
                                               value="1"
                                            <?= !empty($formCfg['approvalRequired']) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="approval_<?= esc($formKey) ?>">
                                            Approval required (off = auto-approve on save/submit)
                                        </label>
                                    </div>
                                <?php endif; ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light">
                                        <tr>
                                            <th style="width:18%">Field</th>
                                            <th>Label</th>
                                            <th style="width:16%">Width</th>
                                            <th style="width:10%" class="text-center">Required</th>
                                            <th style="width:10%" class="text-center">Visible</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach (($meta['fields'] ?? []) as $fid => $fdef):
                                            $f = $formCfg['fields'][$fid] ?? $fdef;
                                            ?>
                                            <tr>
                                                <td><code><?= esc($fid) ?></code></td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm"
                                                           name="forms[<?= esc($formKey) ?>][fields][<?= esc($fid) ?>][label]"
                                                           value="<?= esc($f['label'] ?? $fdef['label']) ?>">
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm"
                                                            name="forms[<?= esc($formKey) ?>][fields][<?= esc($fid) ?>][width]">
                                                        <?php foreach ($widths as $w): ?>
                                                            <option value="<?= esc($w) ?>" <?= (($f['width'] ?? '') === $w) ? 'selected' : '' ?>><?= esc($w) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox"
                                                           name="forms[<?= esc($formKey) ?>][fields][<?= esc($fid) ?>][required]"
                                                           value="1" <?= !empty($f['required']) ? 'checked' : '' ?>>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox"
                                                           name="forms[<?= esc($formKey) ?>][fields][<?= esc($fid) ?>][visible]"
                                                           value="1" <?= !isset($f['visible']) || !empty($f['visible']) ? 'checked' : '' ?>>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php $i++; endforeach; ?>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Save Workflow Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
(function ($) {
  $('#workflowSettingsForm').on('submit', function (e) {
    e.preventDefault();
    var fd = new FormData(this);
    // Explicit false for unchecked approval / required / visible
    <?php foreach ($catalog as $formKey => $meta): ?>
      <?php if (!empty($meta['approval'])): ?>
      if (!$('#approval_<?= $formKey ?>').is(':checked')) {
        fd.set('forms[<?= $formKey ?>][approvalRequired]', '0');
      }
      <?php endif; ?>
      <?php foreach (array_keys($meta['fields'] ?? []) as $fid): ?>
      if (!$('input[name="forms[<?= $formKey ?>][fields][<?= $fid ?>][required]"]').is(':checked')) {
        fd.set('forms[<?= $formKey ?>][fields][<?= $fid ?>][required]', '0');
      }
      if (!$('input[name="forms[<?= $formKey ?>][fields][<?= $fid ?>][visible]"]').is(':checked')) {
        fd.set('forms[<?= $formKey ?>][fields][<?= $fid ?>][visible]', '0');
      }
      <?php endforeach; ?>
    <?php endforeach; ?>

    $.ajax({
      url: '<?= base_url('updateWorkflowSettings') ?>',
      method: 'post',
      data: fd,
      processData: false,
      contentType: false,
      headers: { 'X-CSRF-TOKEN': typeof csrfToken !== 'undefined' ? csrfToken : '' },
      dataType: 'json',
      success: function (data) {
        if (data.status === 200) {
          showNotification(data.msg || 'Saved', 'success');
        } else {
          showNotification(data.msg || 'Save failed', 'danger');
        }
      },
      error: function (xhr) {
        showNotification('Error ' + xhr.status, 'danger');
      }
    });
  });
})(jQuery);
</script>
