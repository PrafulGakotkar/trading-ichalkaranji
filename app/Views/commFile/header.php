<!doctype html>
<html lang="en" class="<?php echo nightModeHtmlClass(); ?>">

<head>
<?php echo view('commFile/themeEarly'); ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="<?php echo commonAttribute['titleName']; ?>">
    <meta name="keywords" content="<?php echo commonAttribute['titleName']; ?>">
    <title><?php if (!empty($title)) {
                echo $title;
            } else {
                echo "ERP -" . $userData->menuRemark;
            } ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo commonAttribute['favicon']; ?>" />
    <!--favicon-->
    <link rel="icon" href="<?php echo commonAttribute['favicon']; ?>" type="image/png" />
    <!--plugins-->
    <link href="assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="assets/css/pace.min.css" rel="stylesheet" />
    <script src="assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="assets/css/dark-theme.css" />
    <link rel="stylesheet" href="assets/css/semi-dark.css" />
    <link rel="stylesheet" href="assets/css/header-colors.css" />

    <link rel="stylesheet" href="assets/plugins/notifications/css/lobibox.min.css" />
    <link rel="stylesheet" type="text/css" href="app-assets/css/daterange-picker.css">

    <!-- Select 2  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- flatpicker -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">
    <!-- Cropper.js (Item Master image crop / rotate / resize) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <style>
        .noneGroup {
            display: none;
        }

        .contentLandingPage {
            /* position: absolute; */
            /* left: 50%; */
            top: 50%;
            vertical-align: middle;
            /* -webkit-transform: translate(-50%, -50%);
                    transform: translate(-50%, -50%); */
        }

        .overlay {
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            position: fixed;
            background: #44485730;
            z-index: 10050;
        }

        .overlay__inner {
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            position: absolute;
        }

        .overlay__content {
            left: 50%;
            position: absolute;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .spinner {
            width: 30px;
            height: 30px;
            display: inline-block;
            border-width: 2px;
            border-color: #fff;
            border-top-color: #4c4a9e;
            animation: spin 1s infinite linear;
            border-radius: 100%;
            border-style: solid;
        }

        .tr-center td,
        th {
            text-align: center;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        .dataTables_info {
            text-align: left !important;
        }

        .dataTables_length {
            text-align: left !important;
        }

        /* ---- Image Overlay (mobile-safe) ---- */
        #imageOverlay {
            display: none;
            position: fixed;
            inset: 0; /* avoids 100vh mobile browser-chrome bug */
            z-index: 9999;
            background-color: rgba(128, 128, 128, 0.8);
            justify-content: center;
            align-items: center;
            overflow: hidden;
            touch-action: none;
        }

        #imageOverlay img {
            max-width: 90vw;
            max-height: 85svh; /* svh = small-viewport-height, safe on iOS/Android */
            width: auto;
            height: auto;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
            display: block;
        }

        #closeOverlay {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 2rem;
            color: white;
            background: rgba(0, 0, 0, 0.5);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            padding: 5px 10px;
            z-index: 10000;
        }
    </style>
    <link rel="stylesheet" href="assets/css/dark-theme-overrides.css" />

</head>

<body>
    <!--wrapper-->
    <div class="overlay noneGroup">
        <div class="overlay__inner">
            <div class="overlay__content"><span class="spinner"></span></div>
        </div>
    </div>
    <div class="wrapper">