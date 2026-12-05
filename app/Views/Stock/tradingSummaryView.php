<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
.tr-pending-low { background: #ffe4e6 !important; }
.tr-sticky { position: sticky; left: 0; background: #fff; z-index: 1; }
.tr-master-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px; font-size: 0.85rem; }
.tr-master-card.active { border-color: #0284c7; background: #f0f9ff; }
.tr-table th { white-space: nowrap; font-size: 0.8rem; }
.tr-table td { font-size: 0.85rem; }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><?php echo esc($userData->menuRemark ?? 'Trading Summary'); ?>
                    <small class="text-muted fw-normal">— Design × Colour Total / Dispatched / Pending</small>
                </h5>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('tradingHub') ?>" class="btn btn-sm btn-outline-secondary">Hub</a>
                    <select class="form-select form-select-sm" id="sumShop" style="min-width:150px">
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
                    <input type="search" class="form-control form-control-sm" id="sumSearch" placeholder="Filter design / colour" style="min-width:160px">
                    <button type="button" class="btn btn-sm btn-primary" id="sumLoad">Load</button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 mb-3">
                        <h6 class="text-muted">Design master</h6>
                        <div id="sumMasters" style="max-height:520px; overflow:auto;"></div>
                    </div>
                    <div class="col-lg-9">
                        <div class="table-responsive" style="max-height:560px;">
                            <table class="table table-sm table-bordered tr-table mb-0" id="sumTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="tr-sticky">Design</th>
                                        <th>Colour</th>
                                        <th class="text-end">Total Meter</th>
                                        <th class="text-end">Dispatched</th>
                                        <th class="text-end">Pending</th>
                                        <th class="text-end">Rolls</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="sumBody"><tr><td colspan="7" class="text-muted">Click Load</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
var sumRows = [], sumMasters = [];
function renderSummary() {
    var q = ($('#sumSearch').val() || '').toLowerCase();
    var html = '';
    sumRows.forEach(function (r) {
        var hay = ((r.design_code || '') + ' ' + (r.design_name || '') + ' ' + (r.colour_no || '')).toLowerCase();
        if (q && hay.indexOf(q) < 0) return;
        var pending = parseFloat(r.pending_m) || 0;
        var cls = pending <= 0.01 ? 'tr-pending-low' : '';
        html += '<tr class="' + cls + '" data-design="' + r.design_id + '">';
        html += '<td class="tr-sticky"><a href="<?= base_url('tradingDesignBoard') ?>?articleId=' + r.design_id + '">' + (r.design_code || r.design_name || '') + '</a></td>';
        html += '<td>' + (r.colour_no || '') + '</td>';
        html += '<td class="text-end">' + Number(r.total_m).toFixed(2) + '</td>';
        html += '<td class="text-end">' + Number(r.dispatched_m).toFixed(2) + '</td>';
        html += '<td class="text-end fw-semibold">' + Number(r.pending_m).toFixed(2) + '</td>';
        html += '<td class="text-end">' + (r.pending_rolls || 0) + '/' + (r.dispatched_rolls || 0) + '</td>';
        html += '<td><a class="btn btn-sm btn-outline-primary py-0" href="<?= base_url('tradingDesignBoard') ?>?articleId=' + r.design_id + '">Open</a></td>';
        html += '</tr>';
    });
    $('#sumBody').html(html || '<tr><td colspan="7" class="text-muted">No stock rows</td></tr>');

    var mhtml = '';
    sumMasters.forEach(function (m) {
        mhtml += '<div class="tr-master-card" data-design="' + m.design_id + '">';
        mhtml += '<div class="fw-semibold">' + (m.design_code || '') + '</div>';
        mhtml += '<div>' + (m.design_name || '') + '</div>';
        mhtml += '<div class="text-muted">Quality: ' + (m.quality || '—') + ' · HSN: ' + (m.hsn || '—') + '</div>';
        mhtml += '<div>Colours: ' + (m.colour_count || 0) + '</div>';
        mhtml += '</div>';
    });
    $('#sumMasters').html(mhtml || '<div class="text-muted">No designs</div>');
}
function loadSummary() {
    $.post('<?= base_url('tradingSummaryDataAjax') ?>', { shopId: $('#sumShop').val() }, function (res) {
        sumRows = (res && res.rows) || [];
        sumMasters = (res && res.masters) || [];
        renderSummary();
    }, 'json');
}
$('#sumLoad').on('click', loadSummary);
$('#sumSearch').on('input', renderSummary);
$(loadSummary);
</script>
