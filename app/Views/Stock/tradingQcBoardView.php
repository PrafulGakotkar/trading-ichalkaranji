<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
.qc-mend { background: #ede9fe; }
.qc-check { background: #f3e8ff; }
.qc-nv { background: #fff1f2; }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><?php echo esc($userData->menuRemark ?? 'QC Board'); ?>
                    <small class="text-muted fw-normal">— Not verified · Mending → Checking → OK</small>
                </h5>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('purchaseStockApproval') ?>" class="btn btn-sm btn-outline-primary">Purchase Approval</a>
                    <a href="<?= base_url('tradingHub') ?>" class="btn btn-sm btn-outline-secondary">Hub</a>
                    <select class="form-select form-select-sm" id="qcShop" style="min-width:140px">
                        <?php
                        if (($userData->userRole ?? 99) <= 2) {
                            echo '<option value="All">All shops</option>';
                            foreach ($shopData as $shop) {
                                echo '<option value="' . (int) $shop->compId . '">' . esc($shop->compName) . '</option>';
                            }
                        } else {
                            echo '<option value="' . (int) ($userData->defaultShopId ?? 0) . '">' . esc($userData->compName ?? 'Shop') . '</option>';
                        }
                        ?>
                    </select>
                    <button type="button" class="btn btn-sm btn-primary" id="qcLoad">Refresh</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height:560px;">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Design</th>
                                <th>Colour</th>
                                <th>Bale</th>
                                <th>Roll</th>
                                <th class="text-end">Meter</th>
                                <th>Stock status</th>
                                <th>QC stage</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="qcBody"><tr><td colspan="8" class="text-muted">Loading…</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
var statusMap = <?= json_encode(statusMap) ?>;
function loadQc() {
    $.post('<?= base_url('tradingQcBoardDataAjax') ?>', { shopId: $('#qcShop').val() }, function (res) {
        var rows = (res && res.rows) || [];
        var html = '';
        rows.forEach(function (r) {
            var stage = parseInt(r.roll_qc_stage, 10) || 0;
            var cls = stage === 1 ? 'qc-mend' : (stage === 2 ? 'qc-check' : (parseInt(r.roll_status, 10) === 0 ? 'qc-nv' : ''));
            html += '<tr class="' + cls + '" data-roll="' + r.roll_id + '">';
            html += '<td>' + (r.design_code || '') + '</td>';
            html += '<td>' + (r.colour_no || '') + '</td>';
            html += '<td>' + (r.bale_no || '') + '</td>';
            html += '<td>' + (r.roll_no || '') + '</td>';
            html += '<td class="text-end">' + Number(r.roll_qty || 0).toFixed(2) + '</td>';
            html += '<td>' + (statusMap[r.roll_status] || r.roll_status) + '</td>';
            html += '<td class="qc-stage-label">' + (<?= json_encode($qcStageMap) ?>[stage] || 'OK') + '</td>';
            html += '<td class="text-nowrap">';
            html += '<button type="button" class="btn btn-sm btn-outline-secondary py-0 qc-act" data-stage="1">Mending</button> ';
            html += '<button type="button" class="btn btn-sm btn-outline-primary py-0 qc-act" data-stage="2">Checking</button> ';
            html += '<button type="button" class="btn btn-sm btn-success py-0 qc-act" data-stage="0">OK</button>';
            html += '</td></tr>';
        });
        $('#qcBody').html(html || '<tr><td colspan="8" class="text-muted">No QC rolls</td></tr>');
    }, 'json');
}
$('#qcBody').on('click', '.qc-act', function () {
    var $tr = $(this).closest('tr');
    var rollId = $tr.data('roll');
    var stage = parseInt($(this).data('stage'), 10);
    $.post('<?= base_url('tradingUpdateQcStageAjax') ?>', { rollId: rollId, stage: stage }, function (res) {
        if (res && res.status === 200) {
            loadQc();
        } else {
            alert((res && res.msg) || 'Update failed');
        }
    }, 'json');
});
$('#qcLoad, #qcShop').on('click change', loadQc);
$(loadQc);
</script>
