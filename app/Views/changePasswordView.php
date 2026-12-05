<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<link rel="stylesheet" type="text/css" href="assets/css/custom.css">
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h5 class="mb-0"><?php echo  $userData->menuRemark; ?></h5>
            </div>
            <div class="card-body">
                <form id="resetForm">
                    <span id="responseMsg"></span>
                    <div class="row ">
                        <div class="input-field col-sm-12">
                            <label class="form-label active" for="oldPass">Enter Old Password</label>
                            <div class="position-relative">
                                <input type="text" class="form-control pe-5t" name="oldPass" id="oldPass" placeholder="Enter Old Password" required>
                            </div>
                        </div>
                    </div>

                    <div class="row " style="padding: 0px 5px;">
                        <div class="input-field col-sm-12">
                            <label class="form-label active" for="password-input">Password (Your password must be 8-20 characters long.)</label>
                            <div class="position-relative auth-pass-inputgroup">
                                <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Enter password" id="password-input" aria-describedby="passwordInput" name="pass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required>
                                <button class="password-addon" type="button" id="password-addon"><span class="lock-alt"></span></button>
                            </div>
                        </div>
                    </div>

                    <div class="row " style="padding: 0px 5px;">
                        <div class="input-field col-sm-12">
                            <label class="form-label active" for="confirm-password-input">Confirm
                                Password</label>
                            <div class="position-relative auth-pass-inputgroup">
                                <input type="password" class="form-control pe-5 password-input" onpaste="return false" placeholder="Confirm password" name="confirmPass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" id="confirm-password-input" required>
                                <button class="password-addon" type="button"><span class="lock-alt"></span></button>
                            </div>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="input-field col-sm-12 p-3">
                            <div id="password-contain" class="p-3 bg-light mb-2">
                                <h5 class="fs-sm">Password must contain:</h5>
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
                    </div>

                    <div>
                        <button class="btn btn-primary w-100" type="submit" id="btnResetPass">Reset Password</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
<!--end container-->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="pages_js/common_fun_js/change_password_page.js"></script>
</body>

</html>