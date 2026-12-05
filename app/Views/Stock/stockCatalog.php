<html lang="en" class="<?php echo nightModeHtmlClass(); ?>">
<?php
$brandTitle = commonAttribute['titleName'];
$brandShort = defined('compName') ? compName : $brandTitle;
$brandDesc = !empty(commonAttribute['description']) ? commonAttribute['description'] : $brandTitle;
$brandFavicon = commonAttribute['favicon'];
$brandLogo = commonAttribute['logo'];
?>
<head>
<?php echo view('commFile/themeEarly'); ?>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="<?php echo esc($brandShort); ?>, textile exporters India, fabric exports, Indian garments, cotton exports, wholesale textiles">
    <meta name="description" content="<?php echo esc($brandDesc); ?>">
    <meta name="author" content="<?php echo esc($brandTitle); ?>">
    <meta name='copyright' content=''>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo esc($brandFavicon); ?>" />

    <!-- Meta for Image -->
    <meta property="og:title" content="<?php echo esc($brandTitle); ?>" />
    <meta property="og:description" content="<?php echo esc($brandDesc); ?>" />
    <meta property="og:image" content="<?php echo base_url($brandLogo); ?>" />
    <meta property="og:url" content="<?php echo base_url(); ?>" />
    <meta property="og:type" content="website" />
    <!-- Meta for Twitter -->
    <meta name="twitter:title" content="<?php echo esc($brandTitle); ?>">
    <meta name="twitter:description" content="<?php echo esc($brandDesc); ?>">
    <meta name="twitter:image" content="<?php echo base_url($brandLogo); ?>">
    <link rel="icon" type="image/png" href="<?php echo esc($brandFavicon); ?>">
    <!-- Meta For Twitter Ends -->





    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="<?php echo esc($brandFavicon); ?>" />
    <!--favicon-->
    <!--plugins-->
    <link href="/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet">
    <link href="/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="/assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet">
    <!-- loader-->
    <link href="/assets/css/pace.min.css" rel="stylesheet">
    <script src="/assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
    <link href="/assets/css/icons.css" rel="stylesheet">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="/assets/css/dark-theme.css">
    <link rel="stylesheet" href="/assets/css/semi-dark.css">
    <link rel="stylesheet" href="/assets/css/header-colors.css">
    <title><?php echo esc($brandTitle); ?></title>
</head>
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="searchModalLabel">Search and Sort Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-12 col-xl-12">
                                        <form>
                                            <div class="row row-cols-lg-2 row-cols-xl-auto g-2">
                                                <div class="col">
                                                    <div class="position-relative">
                                                        <input type="text" class="form-control ps-5" id="searchInput" placeholder="Search Product...">
                                                        <span class="position-absolute top-50 product-show translate-middle-y">
                                                            <i class="bx bx-search"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col text-end">
                                                    <select id="sortSelect" class="form-select w-100">
                                                        <option value="asc">Sort by Stock Qty</option>
                                                        <option value="asc">Ascending</option>
                                                        <option value="desc">Descending</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Buttons -->
<div class="floating-buttons">
    <button type="button" class="btn btn-primary floating-btn" data-bs-toggle="modal" data-bs-target="#searchModal">
        <i class="bx bx-search"></i>
    </button>
    <button type="button" class="btn btn-secondary floating-btn" id="printBtn">
        <i class="bx bx-printer"></i>
    </button>
</div>

<style>
    .floating-buttons {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .floating-btn {
        border-radius: 50%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn i {
        font-size: 1.3rem;
        margin: 0;
    }
</style>


<body>
    <input type="hidden" id="stockData" value='<?php echo json_encode($stockData); ?>'>

    <div class="container-fluid">
        <div class="page-content">


            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 product-grid" id="productGrid">
                <?php foreach ($stockData as $stock) { ?>
                    <div class="col item-div" data-name="<?php echo strtolower($stock->item_name); ?>" data-stock="<?php echo $stock->stockQty; ?>">
                        <div class="card">
                            <img src="/app-assets/uploads/itemImgs/<?php echo $stock->item_img; ?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h6 class="card-title cursor-pointer">
                                    <?php echo esc(itemCodeDisplay($stock)); ?>
                                </h6>
                                <div class="row">

                                    <div class="clearfix col-6">
                                        <p class="mb-0 float-start"><strong>QUALITY :</strong> <?php echo $stock->item_name; ?></p>
                                        <p class="mb-0 float-start"><strong>CT/CST :</strong> <?php echo $stock->item_count . '/' . $stock->item_construction; ?></p>
                                        <p class="mb-0 float-start"><strong>WD/GSM :</strong> <?php echo $stock->item_width . '/' . $stock->item_weight; ?></p>

                                    </div>
                                    <div class="clearfix col-6">
                                        <p class="mb-0 float-start"><strong>Available Qty:</strong> <?php echo $stock->availableQty; ?></p>
                                        <p class="mb-0 float-start"><strong>CLR/PTN :</strong> <?php echo $stock->item_color . '/' . $stock->item_pattern; ?></p>
                                        <p class="mb-0 float-start"><strong>Weave :</strong> <?php echo $stock->item_waving; ?></p>


                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>


        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="/assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <!--app JS-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const sortSelect = document.getElementById('sortSelect');
            const productGrid = document.getElementById('productGrid');
            const items = Array.from(productGrid.getElementsByClassName('item-div'));

            // Search Functionality
            searchInput.addEventListener('input', function() {
                const query = searchInput.value.toLowerCase();
                items.forEach(item => {
                    const name = item.getAttribute('data-name');
                    item.style.display = name.includes(query) ? '' : 'none';
                });
            });

            // Sorting Functionality
            sortSelect.addEventListener('change', function() {
                const order = sortSelect.value;
                const sortedItems = items.sort((a, b) => {
                    const stockA = parseInt(a.getAttribute('data-stock'), 10);
                    const stockB = parseInt(b.getAttribute('data-stock'), 10);
                    return order === 'asc' ? stockA - stockB : stockB - stockA;
                });

                // Reorder items in the grid
                productGrid.innerHTML = '';
                sortedItems.forEach(item => productGrid.appendChild(item));
            });
        });
        $('#printBtn').on('click', function() {
            const items = $('.item-div');
            const printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>Print Stock Items</title><link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"><style>');
            printWindow.document.write(`
            body {
            font-family: Arial, sans-serif;
            margin: 20px;
            }
            .card {
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 15px;
            page-break-after: always;
            width: 100%;
            }
            .card img {
            max-width: 100%;
            border-radius: 5px;
            }
            .card h6 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            }
            .card p {
            margin: 5px 0;
            }
            `);
            printWindow.document.write('</style></head><body class="container">');

            items.each(function() {
            const cardHTML = $(this).html();
            printWindow.document.write('<div class="card mb-4">' + cardHTML + '</div>');
            });

            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        });
    </script>

</body>

</html>
<!-- End of body content -->