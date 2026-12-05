<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
.dr-table th { font-size: 0.8rem; white-space: nowrap; }
.dr-table td { font-size: 0.85rem; }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><?php echo esc($userData->menuRemark ?? 'Dispatch Register'); ?>
                    <small class="text-muted fw-normal">— Date · Design · Colour · Bale · Roll · Party · Meter</small>
                </h5>
                <a href="<?= base_url('tradingHub') ?>" class="btn btn-sm btn-outline-secondary">Hub</a>
            </div>
            <div class="card-body">
                <form id="drForm" class="row g-2 align-items-end mb-3">
                    <div class="col-md-2">
                        <label class="form-label mb-0 small">From</label>
                        <input type="date" class="form-control form-control-sm" id="drFrom" value="<?= date('Y-m-01') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-0 small">To</label>
                        <input type="date" class="form-control form-control-sm" id="drTo" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-0 small">Shop</label>
                        <select class="form-select form-select-sm" id="drShop">
                            <?php
                            if (($userData->userRole ?? 99) <= 2) {
                                echo '<option value="All">All</option>';
                                foreach ($shopData as $shop) {
                                    echo '<option value="' . (int) $shop->compId . '">' . esc($shop->compName) . '</option>';
                                }
                            } else {
                                echo '<option value="' . (int) ($userData->defaultShopId ?? 0) . '">' . esc($userData->compName ?? 'Shop') . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-0 small">Party</label>
                        <select class="form-select form-select-sm" id="drParty">
                            <option value="">All parties</option>
                            <?php foreach ($customerList as $c) {
                                echo '<option value="' . (int) $c->leg_id . '">' . esc($c->leg_name) . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-0 small">Design</label>
                        <select class="form-select form-select-sm" id="drDesign">
                            <option value="">All designs</option>
                            <?php foreach ($designList as $d) {
                                echo '<option value="' . (int) $d->item_id . '">' . esc($d->item_code ?: $d->item_name) . '</option>';
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Load</button>
                    </div>
                </form>
                <div class="table-responsive" style="max-height:560px;">
                    <table class="table table-sm table-bordered dr-table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>DC No</th>
                                <th>Design</th>
                                <th>Colour</th>
                                <th>Bale</th>
                                <th>Roll</th>
                                <th>Party</th>
                                <th class="text-end">Dispatch Meter</th>
                                <th class="text-end">Rate</th>
                                <th>QC / Remark</th>
                            </tr>
                        </thead>
                        <tbody id="drBody"><tr><td colspan="10" class="text-muted">Click Load</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
var qcMap = <?= json_encode($qcStageMap ?? []) ?>;
$('#drForm').on('submit', function (e) {
    e.preventDefault();
    $.post('<?= base_url('tradingDispatchRegisterDataAjax') ?>', {
        shopId: $('#drShop').val(),
        from: $('#drFrom').val(),
        to: $('#drTo').val(),
        partyId: $('#drParty').val(),
        designId: $('#drDesign').val()
    }, function (res) {
        var rows = (res && res.rows) || [];
        var html = '';
        rows.forEach(function (r) {
            var qc = qcMap[r.roll_qc_stage] || 'OK';
            var note = [qc !== 'OK' ? qc : '', r.remark || ''].filter(Boolean).join(' · ');
            html += '<tr>';
            html += '<td>' + (r.dispatch_date || '') + '</td>';
            html += '<td>' + (r.dci_challan_no || '') + '</td>';
            html += '<td>' + (r.design_code || '') + '</td>';
            html += '<td>' + (r.colour_no || '') + '</td>';
            html += '<td>' + (r.bale_no || '') + '</td>';
            html += '<td>' + (r.roll_no || '') + '</td>';
            html += '<td>' + (r.party_name || '') + '</td>';
            html += '<td class="text-end">' + Number(r.dispatch_meter || 0).toFixed(2) + '</td>';
            html += '<td class="text-end">' + (r.rate != null ? Number(r.rate).toFixed(2) : '') + '</td>';
            html += '<td>' + (note || '') + '</td>';
            html += '</tr>';
        });
        $('#drBody').html(html || '<tr><td colspan="10" class="text-muted">No dispatch rows</td></tr>');
    }, 'json');
});
$('#drForm').trigger('submit');
</script>
