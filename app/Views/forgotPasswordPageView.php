<!doctype html>
<html lang="en" class="<?php echo nightModeHtmlClass(); ?>">

<head>
<?php echo view('commFile/themeEarly'); ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php echo commonAttribute['titleName']; ?>">
    <meta name="keywords" content="<?php echo commonAttribute['titleName']; ?> | ERP">
    <title>Reset Password | <?php echo commonAttribute['titleName']; ?> </title>
    <link rel="icon" type="image/x-icon" href="<?php echo commonAttribute['favicon']; ?>" />
    <!--favicon-->
    <link rel="icon" href="<?php echo commonAttribute['favicon']; ?>" type="image/png" />
    <!--plugins-->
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
    <link rel="stylesheet" href="assets/css/dark-theme.css" />
    <link rel="stylesheet" href="assets/css/dark-theme-overrides.css" />
</head>

<body class="">
    <!--wrapper-->
    <div class="wrapper">
        <div class="section-authentication-cover">
            <div class="">
                <div class="row g-0">
                    <!-- cover page -->
                    <div class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">
                        <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
                            <div class="card-body">
                                <!-- <img src="assets/images/login-images/forgot-password-cover.svg" class="img-fluid" width="600" alt="" /> -->
                            </div>
                        </div>
                    </div>
                    <!-- reset form -->
                    <div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
                        <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                            <div class="card-body p-sm-5">
                                <form id="forgotPassReqForm" class="p-3">
                                    <div class="text-center">
                                        <img src="<?php echo commonAttribute['logo']; ?>" width="60" alt="<?php echo compName; ?>">
                                    </div>
                                    <div class="app-brand ">
                                        <h5 class="mb-2" style="padding: 18px;font-size: 25px;">Welcome to <b> <i> <?php echo commonAttribute['titleName']; ?>!</i></b> 👋</h5>
                                    </div>
                                    <h4 class="mt-5 font-weight-bold">Forgot Password? 🔒</h4>
                                    <p class="text-muted">Enter your email and we'll send you instructions to reset your password</p>
                                    <span id="failMsg"></span>
                                    <span id="successMsg"></span>
                                        <div class="my-4">
                                            <label class="form-label">Email id</label>
                                            <input type="text" class="form-control" id="email_id" name="email" placeholder="Enter your email" autofocus required autocomplete="email" />
                                            <input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button id="btnResetLink" type="submit" class="btn btn-primary">Send Reset Link</button>
                                            <a href="login" class="btn btn-light"><i class='bx bx-arrow-back me-1'></i>Back to
                                                Login</a>
                                        </div>
                                    </span>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>
    <!--end wrapper-->
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <!--Password show & hide js -->
    <script>
        $(document).ready(function() {
            $("#show_hide_password a").on('click', function(event) {
                event.preventDefault();
                if ($('#show_hide_password input').attr("type") == "text") {
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass("bx-hide");
                    $('#show_hide_password i').removeClass("bx-show");
                } else if ($('#show_hide_password input').attr("type") == "password") {
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass("bx-hide");
                    $('#show_hide_password i').addClass("bx-show");
                }
            });
        });
    </script>
    <!--app JS-->
    <script src="assets/js/app.js"></script>
    <script src="pages_js/common_js/forgotPasswordPage.js"></script>
</body>

</html>