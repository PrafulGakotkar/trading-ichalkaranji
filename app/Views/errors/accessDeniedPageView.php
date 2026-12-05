<!DOCTYPE html>
<html lang="en" class="<?php echo nightModeHtmlClass(); ?>">

<head>
<?php echo view('commFile/themeEarly'); ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dark-theme.css" />
    <link rel="stylesheet" href="assets/css/dark-theme-overrides.css" />
    <meta name="keywords" content="<?php echo commonAttribute['titleName']; ?>">
    <title><?php if (!empty($title)) {
                echo $title;
            } else {
                echo "ERP -" . $userData->menuRemark;
            } ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo commonAttribute['favicon']; ?>" />
</head>

<body>
    <!-- wrapper -->
    <div class="wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded fixed-top rounded-0 shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="dashboard">
                    <img src="<?php echo commonAttribute['logo']; ?>" class="logo-icon" alt="<?php echo compName; ?>" />
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent1" aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent1">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <div class="user-box dropdown px-3">
                            <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="app-assets/userPhotos/<?php echo $userData->userProfilePhoto; ?>" class="user-img" alt="user avatar">
                                <div class="user-info">
                                    <p class="user-name mb-0"><?php echo $userData->userFirstName; ?></p>
                                    <p class="designattion mb-0"><?php echo roleArray[$userData->userRole] ?></p>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item d-flex align-items-center" href="manageProfile"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
                                </li>
                                <li><a class="dropdown-item d-flex align-items-center" href="changePassword"><i class="bx bx-cog fs-5"></i><span>Change Password</span></a>
                                </li>
                                <li><a class="dropdown-item d-flex align-items-center" href="dashboard"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
                                </li>
                                <li>
                                    <div class="dropdown-divider mb-0"></div>
                                </li>
                                <li><a class="dropdown-item d-flex align-items-center" href="logout"><i class="bx bx-log-out-circle"></i><span>Logout</span></a>
                                </li>
                            </ul>
                        </div>
                </div>
                </ul>
            </div>
        </nav>
        <div class="error-404 d-flex align-items-center justify-content-center">
            <div class="container">
                <div class="card py-5">
                    <div class="row g-0">
                        <div class="col col-xl-5">
                            <div class="card-body p-4">
                                <h1 class="display-1"><span class="text-primary">4</span><span class="text-danger">0</span><span class="text-success">4</span></h1>
                                <h2 class="font-weight-bold display-4">Oppss!!!!!!</h2>
                                <p>You dont have access to this part of ERP.
                                    <br>If you think its by mistake then contact admin with page URl.
                                </p>
                                <div class="mt-5"> <a href="dashboard" class="btn btn-primary btn-lg px-md-5 radius-30">Home</a>
                                    <a href="logout" class="btn btn-outline-dark btn-lg ms-3 px-md-5 radius-30">Logout</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-7">
                            <img src="assets/images/access_denied.avif" class="img-fluid" alt="">
                        </div>
                    </div>
                    <!--end row-->
                </div>
            </div>
        </div>
        <footer class="page-footer" style="left: 0px;">
            <div class="row">
                <div class="col-md-6 footer-copyright" style="text-align: start;">
                    <p class="mb-0"><span>&copy;<?php echo date('Y'); ?></span><span class="hide-on-small-only"> | <?php echo commonAttribute['titleName']; ?></span></p>
                </div>
                <div class="col-md-6 shopLoacation" style="text-align: end;">
                    <p class="pull-right mb-0">
                        <?php if (!empty($userData)) {
                            echo $userData->userFirstName;
                            echo '  |  ';
                            if ($userData->defaultShopId >= 1) {
                                echo '<u><a href="defaultShopToWork">' . $userData->compName . '</a></u> ';
                            } else {
                                echo '<u><a href="defaultShopToWork">Set Location</a></u> ';
                            }
                        } ?></p>
                </div>
            </div>
        </footer>
    </div>
    <!-- end wrapper -->
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>