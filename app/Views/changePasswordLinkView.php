<!doctype html>
<html lang="en" class="<?php echo nightModeHtmlClass(); ?>">

<head>
<?php echo view('commFile/themeEarly'); ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <title>Create New Password | <?php echo commonAttribute['titleName']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="<?php echo commonAttribute['description']; ?>" name="description">
    <meta content="<?php echo commonAttribute['titleName']; ?>" name="author">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo commonAttribute['favicon']; ?>" />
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
    <link rel="stylesheet" type="text/css" href="assets/css/custom.css">

</head>

<body class="">
    <!--wrapper-->
    <div class="wrapper">
        <div class="section-authentication-cover">
            <div class="">
                <div class="row g-0">
                    <div class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">
                        <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
                            <div class="card-body">
                                <img src="assets/images/login-images/reset-password-cover.svg" class="img-fluid" width="600" alt="" />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
                        <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                            <div class="card-body p-sm-5">
                                <form id="resetForm" class="theme-form">
                                    <div class="mb-4 text-center">
                                        <img src="<?php echo commonAttribute['logo']; ?>" alt="<?php echo compName; ?>" style="width: 75px;">
                                        <h5 class="mb-2" style="padding: 18px;font-size: 25px;"> <i> <?php echo commonAttribute['titleName']; ?>!</i></h5>
                                    </div>
                                    <div class="text-start mb-4">
                                        <h6 class="mb-2">Create new password! 🔒</h6>
                                        <p class="mb-4">This link expires after 10 minutes.</p>
                                        <span id="responseMsg"></span>
                                    </div>
                                    <div class="form-group rounded opt-box">
                                        <label class="form-label col-form-label pt-0">Enter OTP</label>
                                        <div class="form-row">
                                            <div class="col">
                                                <input class="form-control digits text-center opt-text" type="text" name="opt" id="otp" maxlength="4" placeholder="- - - -">
                                                <input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="f-14 mt-4 mb-3">CREATE YOUR PASSWORD</h6>
                                    <div class="form-group">
                                        <label class="form-label col-form-label">New Password</label>
                                        <div class="position-relative auth-pass-inputgroup">
                                            <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Enter password" id="password-input" aria-describedby="passwordInput" name="pass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                                            <button class="password-addon" type="button" id="password-addon"><span class="lock-alt"></span></button>
                                        </div>
                                        <div id="passwordInput" class="form-text">Your password must be 8-20
                                            characters long.</div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label col-form-label">Retype Password</label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Confirm password" name="confirmPass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" id="confirm-password-input" required>
                                            <button class="password-addon" type="button"><span class="lock-alt"></span></button>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div id="password-contain">
                                            <h6 class="fs-sm">Password must contain:</h6>
                                            <p id="pass-length" class="invalid fs-xs mb-2">Minimum <b>8
                                                    characters</b></p>
                                            <p id="pass-lower" class="invalid fs-xs mb-2">At <b>lowercase</b> letter
                                                (a-z)</p>
                                            <p id="pass-upper" class="invalid fs-xs mb-2">At least <b>uppercase</b>
                                                letter (A-Z)</p>
                                            <p id="pass-number" class="invalid fs-xs mb-0">A least <b>number</b>
                                                (0-9)</p>
                                        </div>
                                    </div>
                                    <div class="form-group form-row mb-2">
                                        <button id="btnResetPass" type="submit" class="btn btn-primary loginSubmit" style="width: 100%;"> Reset
                                            Password</button>
                                        <a href="login" class="btn btn-light" style="width: 100%;"><i class='bx bx-arrow-back mr-1'></i>Back to Login</a>
                                    </div>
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
    <script src="pages_js/common_js/resetPasswordPageWithOTP.js"></script>
</body>

</html>