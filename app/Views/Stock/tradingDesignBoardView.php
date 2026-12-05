<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
.db-chip { display: inline-block; padding: 4px 10px; margin: 2px; border-radius: 16px; border: 1px solid #cbd5e1; font-size: 0.8rem; cursor: pointer; background: #fff; }
.db-chip.active { background: #0ea5e9; color: #fff; border-color: #0284c7; }
.db-badge-ok { background: #dcfce7; color: #166534; }
.db-badge-mend { background: #ede9fe; color: #5b21b6; }
.db-badge-check { background: #f3e8ff; color: #6b21a8; }
.db-badge-stock { background: #dcfce7; color: #166534; }
.db-badge-hold { background: #fef3c7; color: #92400e; }
.db-badge-end { background: #e2e8f0; color: #475569; }
.db-badge-nv { background: #fee2e2; color: #991b1b; }
.db-matrix th, .db-matrix td { font-size: 0.75rem; text-align: right; white-space: nowrap; }
.db-matrix th:first-child, .db-matrix td:first-child { text-align: left; }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><?php echo esc($userData->menuRemark ?? 'Design Live'); ?>
                    <small class="text-muted fw-normal">— Colour / Bale / Roll + LIVE STOCK matrix</small>
                </h5>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('tradingHub') ?>" class="btn btn-sm btn-outline-secondary">Hub</a>
                    <select class="form-select form-select-sm" id="dbShop" style="min-width:140px">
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
                </div>
            </div>
            <div class="card-body">
                <div class="mb-2" id="dbChips">
                    <?php foreach ($designList as $d) {
                        $active = ((int) $articleId === (int) $d->item_id) ? 'active' : '';
                        echo '<span class="db-chip ' . $active . '" data-id="' . (int) $d->item_id . '">' . esc($d->item_code ?: $d->item_name) . '</span>';
                    } ?>
                </div>
                <div class="row g-3">
                    <div class="col-lg-7">
                        <h6>Register</h6>
                        <div class="table-responsive" style="max-height:520px;">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Colour</th>
                                        <th>Bale</th>
                                        <th>Roll</th>
                                        <th class="text-end">Meter</th>
                                        <th class="text-end">Dispatched</th>
                                        <th class="text-end">Balance</th>
                                        <th>Status</th>
                                        <th>QC</th>
                                    </tr>
                                </thead>
                                <tbody id="dbRegBody"><tr><td colspan="8" class="text-muted">Select a design</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h6>LIVE STOCK matrix</h6>
                        <div class="table-responsive" style="max-height:520px;" id="dbMatrixWrap">
                            <table class="table table-sm table-bordered db-matrix mb-0" id="dbMatrix"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
var currentArticle = <?= (int) $articleId ?>;
var qcMap = <?= json_encode($qcStageMap ?? []) ?>;

function statusBadge(st) {
    st = parseInt(st, 10);
    if (st === 1) return '<span class="badge db-badge-stock">In Stock</span>';
    if (st === 2) return '<span class="badge db-badge-hold">Hold</span>';
    if (st === 0) return '<span class="badge db-badge-nv">Not Verified</span>';
    if (st === 3) return '<span class="badge db-badge-end">Dispatched</span>';
    return st;
}
function qcBadge(q) {
    q = parseInt(q, 10) || 0;
    if (q === 1) return '<span class="badge db-badge-mend">Mending</span>';
    if (q === 2) return '<span class="badge db-badge-check">Checking</span>';
    return '<span class="badge db-badge-ok">OK</span>';
}
function loadBoard() {
    if (!currentArticle) {
        $('#dbRegBody').html('<tr><td colspan="8" class="text-muted">Select a design chip</td></tr>');
        $('#dbMatrix').html('');
        return;
    }
    $.post('<?= base_url('tradingDesignBoardDataAjax') ?>', {
        articleId: currentArticle,
        shopId: $('#dbShop').val()
    }, function (res) {
        var reg = (res && res.register) || [];
        var html = '';
        reg.forEach(function (r) {
            html += '<tr>';
            html += '<td>' + (r.colour_no || '') + '</td>';
            html += '<td>' + (r.bale_no || '') + '</td>';
            html += '<td>' + (r.roll_no || '') + '</td>';
            html += '<td class="text-end">' + Number(r.meter).toFixed(2) + '</td>';
            html += '<td class="text-end">' + Number(r.dispatched_m).toFixed(2) + '</td>';
            html += '<td class="text-end">' + Number(r.balance_m).toFixed(2) + '</td>';
            html += '<td>' + statusBadge(r.roll_status) + '</td>';
            html += '<td>' + qcBadge(r.roll_qc_stage) + '</td>';
            html += '</tr>';
        });
        $('#dbRegBody').html(html || '<tr><td colspan="8" class="text-muted">No rolls</td></tr>');

        var m = (res && res.matrix) || { colours: [], rows: [], col_totals: {}, grand_total: 0 };
        var mh = '<thead><tr><th>Roll</th>';
        (m.colours || []).forEach(function (c) { mh += '<th>' + c + '</th>'; });
        mh += '<th>Grand</th></tr></thead><tbody>';
        (m.rows || []).forEach(function (row) {
            mh += '<tr><td>' + row.roll_label + '</td>';
            (m.colours || []).forEach(function (c) {
                var v = (row.cells && row.cells[c]) || 0;
                mh += '<td>' + (v ? Number(v).toFixed(2) : '') + '</td>';
            });
            mh += '<td>' + Number(row.row_total || 0).toFixed(2) + '</td></tr>';
        });
        mh += '<tr class="table-light"><td>Total</td>';
        (m.colours || []).forEach(function (c) {
            mh += '<td>' + Number((m.col_totals && m.col_totals[c]) || 0).toFixed(2) + '</td>';
        });
        mh += '<td><b>' + Number(m.grand_total || 0).toFixed(2) + '</b></td></tr></tbody>';
        $('#dbMatrix').html(mh);
    }, 'json');
}
$('#dbChips').on('click', '.db-chip', function () {
    $('#dbChips .db-chip').removeClass('active');
    $(this).addClass('active');
    currentArticle = parseInt($(this).data('id'), 10) || 0;
    var url = new URL(window.location.href);
    url.searchParams.set('articleId', currentArticle);
    history.replaceState(null, '', url.toString());
    loadBoard();
});
$('#dbShop').on('change', loadBoard);
$(loadBoard);
</script>
