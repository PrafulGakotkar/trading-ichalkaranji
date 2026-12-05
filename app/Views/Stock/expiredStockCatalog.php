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

<body>
    <div class="container-fluid">
        <div class="page-content">

            <div class="row  product-grid" id="productGrid">
                <div class="col-12 text-center">
                    <div class="alert alert-warning" role="alert">
                        Either the link is expired or invalid. Please contact <?= commonAttribute['titleName'] ?> to get a new valid link for the required Fabric Stock.
                    </div>
                </div>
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