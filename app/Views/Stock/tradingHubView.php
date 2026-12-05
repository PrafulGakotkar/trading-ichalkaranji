<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
.th-sop { background: #f7fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 0.9rem; }
.th-sop ol { margin: 0; padding-left: 1.2rem; }
.th-card { border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; height: 100%; transition: box-shadow .15s; cursor: pointer; text-decoration: none; color: inherit; display: block; }
.th-card:hover { box-shadow: 0 4px 14px rgba(0,0,0,.08); color: inherit; }
.th-card .n { font-size: 1.75rem; font-weight: 700; line-height: 1.1; }
.th-card .l { color: #64748b; font-size: 0.85rem; }
.th-badge-qc { color: #7c3aed; }
.th-badge-dc { color: #0369a1; }
.th-badge-low { color: #be123c; }
.th-badge-cart { color: #15803d; }
.th-links a { margin-right: 8px; margin-bottom: 8px; }
</style>
<div class="page-wrapper">
    <div class="page-content pt-0">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><?php echo esc($userData->menuRemark ?? 'Trading Hub'); ?></h5>
                <div class="d-flex gap-2 align-items-center">
                    <select class="form-select form-select-sm" id="hubShop" style="min-width:160px">
                        <?php
                        if (($userData->userRole ?? 99) <= 2) {
                            echo '<option value="All">All shops</option>';
                            foreach ($shopData as $shop) {
                                $sel = ((int) ($userData->defaultShopId ?? 0) === (int) $shop->compId) ? 'selected' : '';
                                echo '<option value="' . (int) $shop->compId . '" ' . $sel . '>' . esc($shop->compName) . '</option>';
                            }
                        } else {
                            echo '<option value="' . (int) ($userData->defaultShopId ?? 0) . '">' . esc($userData->compName ?? 'Shop') . '</option>';
                        }
                        ?>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="hubRefresh">Refresh</button>
                </div>
            </div>
            <div class="card-body">
                <div class="th-sop mb-3">
                    <strong>Easy steps (Ichalkaranji)</strong>
                    <ol class="mt-1 mb-0">
                        <li><b>Purchase</b> — enter rolls (Design / Colour / Bale / Meter)</li>
                        <li><b>QC</b> — verify meters, or Mending → Checking</li>
                        <li><b>Design Live</b> — see Colour × Roll stock + balance</li>
                        <li><b>Scan / PI</b> — pick rolls; cut if partial meters</li>
                        <li><b>DC</b> — pack bale → Delivery Challan</li>
                        <li><b>Summary</b> — Design × Colour Total / Dispatched / Pending</li>
                    </ol>
                </div>
                <div class="row g-3 mb-3" id="hubCards">
                    <div class="col-6 col-md-4 col-xl">
                        <a class="th-card" href="<?= base_url('tradingQcBoard') ?>">
                            <div class="n th-badge-qc" id="statPendingQc">—</div>
                            <div class="l">Pending QC</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-xl">
                        <a class="th-card" href="<?= base_url('manageScanCartPi') ?>">
                            <div class="n th-badge-cart" id="statOpenCarts">—</div>
                            <div class="l">Open Scan Carts</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-xl">
                        <a class="th-card" href="<?= base_url('manageDeliveryChallan') ?>">
                            <div class="n th-badge-dc" id="statReadyDc">—</div>
                            <div class="l">PI ready for DC</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-xl">
                        <a class="th-card" href="<?= base_url('tradingDispatchRegister') ?>">
                            <div class="n" id="statTodayDc">—</div>
                            <div class="l">Today’s DCs</div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-xl">
                        <a class="th-card" href="<?= base_url('tradingSummary') ?>">
                            <div class="n th-badge-low" id="statLowPending">—</div>
                            <div class="l">Near-zero pending</div>
                        </a>
                    </div>
                </div>
                <div class="th-links">
                    <a class="btn btn-sm btn-primary" href="<?= base_url('tradingSummary') ?>">Trading Summary</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= base_url('tradingDesignBoard') ?>">Design Live</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= base_url('tradingDispatchRegister') ?>">Dispatch Register</a>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('tradingQcBoard') ?>">QC Board</a>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('purchaseStockApproval') ?>">Purchase Approval</a>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('managePerformaInvoice') ?>">Proforma</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footer'); ?>
<script>
function loadHubStats() {
    $.post('<?= base_url('tradingHubStatsAjax') ?>', { shopId: $('#hubShop').val() }, function (res) {
        if (!res || res.status !== 200) return;
        var s = res.stats || {};
        $('#statPendingQc').text(s.pending_qc ?? 0);
        $('#statOpenCarts').text(s.open_carts ?? 0);
        $('#statReadyDc').text(s.ready_for_dc ?? 0);
        $('#statTodayDc').text(s.todays_dc ?? 0);
        $('#statLowPending').text(s.low_pending_designs ?? 0);
    }, 'json');
}
$('#hubRefresh, #hubShop').on('click change', loadHubStats);
$(loadHubStats);
</script>
