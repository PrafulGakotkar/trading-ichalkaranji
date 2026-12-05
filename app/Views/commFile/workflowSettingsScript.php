<?php
if (!function_exists('workflowReadSettings')) {
    helper('workflow');
}
$__wf = workflowReadSettings();
?>
<script>
window.WorkflowSettings = <?= json_encode($__wf, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?>;
</script>
<script src="<?= base_url('pages_js/common/workflow_form.js') ?>"></script>
