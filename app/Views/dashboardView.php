<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php
$shopLabel = !empty($userData->compName) ? $userData->compName : 'All Locations';
$userName = !empty($userData->userFirstName) ? $userData->userFirstName : 'User';
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
?>
<style>
    .dash-hero {
        background: linear-gradient(135deg, #0f3d7a 0%, #1b6fd6 55%, #3aa0ff 100%);
        color: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(15, 61, 122, 0.18);
    }

    .dash-hero img {
        width: 64px;
        height: 64px;
        object-fit: contain;
        background: #fff;
        border-radius: 14px;
        padding: 6px;
    }

    .dash-kpi {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 8px 22px rgba(16, 24, 40, 0.06);
        height: 100%;
    }

    .dash-kpi .kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
    }

    .dash-shortcut {
        display: block;
        text-decoration: none;
        color: inherit;
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        height: 100%;
        box-shadow: 0 8px 22px rgba(16, 24, 40, 0.05);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .dash-shortcut:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(16, 24, 40, 0.1);
        color: inherit;
    }

    .dash-shortcut i,
    .dash-shortcut img {
        font-size: 22px;
        width: 38px;
        height: 38px;
        object-fit: contain;
    }

    html.dark-theme .dash-kpi,
    html.dark-theme .dash-shortcut {
        background: #12181a;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.28);
        color: #e4e5e6;
    }

    html.dark-theme .dash-shortcut:hover {
        background: #1a2224;
        color: #fff;
    }

    html.dark-theme .dash-hero img {
        background: #1a2224;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card dash-hero mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo commonAttribute['logo']; ?>" alt="<?php echo compName; ?>">
                        <div>
                            <p class="mb-1 opacity-75"><?php echo $greeting; ?>, <?php echo esc($userName); ?></p>
                            <h4 class="mb-1 text-white"><?php echo commonAttribute['titleName']; ?></h4>
                            <p class="mb-0 opacity-75">Shop: <?php echo esc($shopLabel); ?> &nbsp;|&nbsp; <?php echo date('d M Y'); ?></p>
                        </div>
                    </div>
                    <div class="text-end">
                        <p class="mb-1 opacity-75">Live operations</p>
                        <h5 class="mb-0 text-white">ERP Dashboard</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-3">
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-secondary">Stock Rolls</p>
                                <h4 class="mb-1 roll_countStock">0</h4>
                                <small class="text-muted">Available in shop</small>
                            </div>
                            <div class="kpi-icon bg-primary"><i class="bx bxs-package"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-secondary">Today's PE</p>
                                <h4 class="mb-1 pe_count">0</h4>
                                <small class="text-muted roll_countPE">Rolls 0</small>
                            </div>
                            <div class="kpi-icon bg-danger"><i class="bx bxs-truck"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-secondary">Today's PI</p>
                                <h4 class="mb-1 pi_count">0</h4>
                                <small class="text-muted roll_countPI">Rolls 0</small>
                            </div>
                            <div class="kpi-icon bg-success"><i class="bx bxs-file"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-secondary">Today's DC</p>
                                <h4 class="mb-1 dc_count">0</h4>
                                <small class="text-muted roll_countDC">Rolls 0</small>
                            </div>
                            <div class="kpi-icon bg-warning"><i class="bx bxs-send"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Today's Purchase</p>
                        <h4 class="mb-1 dashTodayPurchase">0</h4>
                        <small class="text-muted dashTodayPurchaseCount">0 invoices</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Open Transfers</p>
                        <h4 class="mb-1 dashOpenTransfers">0</h4>
                        <small class="text-muted">Pending receive</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Process Pending</p>
                        <h4 class="mb-1 dashPendingProcess">0</h4>
                        <small class="text-muted">Outward not GRN'd</small>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card dash-kpi">
                    <div class="card-body">
                        <p class="mb-1 text-secondary">Approvals / Hold</p>
                        <h4 class="mb-1 dashApprovals">0</h4>
                        <small class="text-muted dashHoldStock">Hold 0 | Unverified 0</small>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($dashShorts)) { ?>
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <h6 class="mb-3">Quick Shortcuts</h6>
                    <div class="row g-3">
                        <?php foreach ($dashShorts as $short) { ?>
                            <div class="col-6 col-md-4 col-xl-2">
                                <a class="dash-shortcut" href="<?php echo esc($short->ms_controller); ?>">
                                    <?php if (!empty($short->ms_icon_image_type) && (string) $short->ms_icon_image_type === '2') { ?>
                                        <img src="app-assets/images/dashshorts/<?php echo esc($short->ms_image); ?>" alt="">
                                    <?php } else { ?>
                                        <i class="<?php echo esc($short->ms_icon ?: 'bx bx-link'); ?>"></i>
                                    <?php } ?>
                                    <div class="fw-semibold mt-2"><?php echo esc($short->ms_title); ?></div>
                                    <small class="text-muted"><?php echo esc($short->menuGroupName ?? ''); ?></small>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>

        <div class="row g-3">
            <div class="col-12 col-lg-7">
                <div class="card radius-10 h-100">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0">Monthly Sales vs Purchase</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container-0">
                            <canvas id="chart2" height="320"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="card radius-10 h-100">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0">Yearly Sales</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container-0">
                            <canvas id="chart1" height="320"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="assets/plugins/chartjs/js/chart.js"></script>
<script>
    function dashNum(value, fallback) {
        var n = parseFloat(value);
        return isNaN(n) ? fallback : n;
    }

    function money(value) {
        return new Intl.NumberFormat('en-IN', {
            maximumFractionDigits: 0
        }).format(dashNum(value, 0));
    }

    (function() {
        $.ajax({
            type: "post",
            url: "getStockDashAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
                today: today
            },
            dataType: "json",
            success: function(data) {
                var rolls = (data.StockAvailable && data.StockAvailable[0] && data.StockAvailable[0].roll_count) || 0;
                var peCount = (data.peData && data.peData[0] && data.peData[0].pe_count) || 0;
                var peRolls = (data.peData && data.peData[1] && data.peData[1].roll_count) || 0;
                var piCount = (data.piData && data.piData[0] && data.piData[0].pi_count) || 0;
                var piRolls = (data.piData && data.piData[1] && data.piData[1].roll_count) || 0;
                var dcCount = (data.dcData && data.dcData[0] && data.dcData[0].dc_count) || 0;
                var dcRolls = (data.dcData && data.dcData[1] && data.dcData[1].roll_count) || 0;
                var extra = data.extra || {};

                $('.roll_countStock').html(money(rolls));
                $('.pe_count').html(money(peCount));
                $('.roll_countPE').html('Rolls ' + money(peRolls));
                $('.pi_count').html(money(piCount));
                $('.roll_countPI').html('Rolls ' + money(piRolls));
                $('.dc_count').html(money(dcCount));
                $('.roll_countDC').html('Rolls ' + money(dcRolls));
                $('.dashTodayPurchase').html(money(extra.todayPurchaseTotal));
                $('.dashTodayPurchaseCount').html(money(extra.todayPurchaseCount) + ' invoices');
                $('.dashOpenTransfers').html(money(extra.openTransfers));
                $('.dashPendingProcess').html(money(extra.pendingProcess));
                $('.dashApprovals').html(money((extra.pendingInward || 0) + (extra.pendingPo || 0)));
                $('.dashHoldStock').html('Hold ' + money(extra.holdStock) + ' | Unverified ' + money(extra.unverifiedStock));
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
            }
        });
    })();

    (function() {
        $.ajax({
            type: "post",
            url: "monthlyAndYearlySalesAjax",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                shopId: loggedShopId,
                today: today
            },
            dataType: "json",
            success: function(data) {
                prepareAndRenderChart2(data.monthlySales || [], data.monthlyPurchase || []);
                prepareAndRenderChart1(data.yearlySales || []);
            },
            error: function(xhr) {
                showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
            }
        });
    })();

    function prepareAndRenderChart2(monthlySales, monthlyPurchase) {
        let labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        let salesData = Array(12).fill(0);
        let purchaseData = Array(12).fill(0);
        monthlySales.forEach(function(sale) {
            salesData[parseInt(sale.month, 10) - 1] = dashNum(sale.totalSales, 0);
        });
        monthlyPurchase.forEach(function(row) {
            purchaseData[parseInt(row.month, 10) - 1] = dashNum(row.totalPurchase, 0);
        });
        renderChart2(labels, salesData, purchaseData);
    }

    function renderChart2(labels, salesData, purchaseData) {
        var ctx = document.getElementById('chart2').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales',
                    data: salesData,
                    backgroundColor: '#1b6fd6',
                    borderRadius: 8
                }, {
                    label: 'Purchase',
                    data: purchaseData,
                    backgroundColor: '#f59e0b',
                    borderRadius: 8
                }]
            },
            options: {
                maintainAspectRatio: false,
                barPercentage: 0.55,
                categoryPercentage: 0.7,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function prepareAndRenderChart1(yearlySales) {
        let labels = yearlySales.map(function(sale) {
            return sale.year;
        });
        let salesData = yearlySales.map(function(sale) {
            return dashNum(sale.totalSales, 0);
        });
        if (!labels.length) {
            labels = [new Date().getFullYear()];
            salesData = [0];
        }
        renderChart1(labels, salesData);
    }

    function renderChart1(labels, salesData) {
        var ctx = document.getElementById('chart1').getContext('2d');
        var gradientStroke = ctx.createLinearGradient(0, 0, 0, 300);
        gradientStroke.addColorStop(0, 'rgba(27, 111, 214, 0.28)');
        gradientStroke.addColorStop(1, 'rgba(27, 111, 214, 0.02)');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Yearly Sales',
                    data: salesData,
                    backgroundColor: gradientStroke,
                    borderColor: '#1b6fd6',
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#1b6fd6',
                    borderWidth: 2,
                    tension: 0.35
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
