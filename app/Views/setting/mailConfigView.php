<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<style>
    #test_mail_body {
        border-top: none;
        border-right: none;
        border-left: none;
        border-image: initial;
        border-bottom: 1px solid grey;
        min-height: 97px;
        min-width: 293px;
    }

    .info-boarder-all {
        border-right: 1px solid #0dcaf0 !important;
        border-top: 1px solid #0dcaf0 !important;
        border-bottom: 1px solid #0dcaf0 !important;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-lg-8 xl-100">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?php echo  $userData->menuRemark; ?>
                        </h4>
                        <hr>
                        <form id="mailForm" class="row">
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="protocol">Mail
                                        Protocol</label>
                                    <input type="text" class="form-control kycInput" id="protocol" name="protocol" value="<?php echo $mailData->protocol; ?>" placeholder="Mail Protocol">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-8">
                                    <label class="form-label" for="protocol_label">Protocol for Sending Mail</label>
                                    <p> Choose from options - 'mail,' 'sendmail,' or 'smtp.'". Use SMTP for control.
                                    </p>
                                </div>
                            </div>

                            <!-- SMTPHost -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_host">SMTP Host</label>
                                    <input type="text" class="form-control kycInput" id="smtp_host" name="smtp_host" value="<?php echo $mailData->smtp_host; ?>" placeholder="SMTP Host Details">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_host_label">SMTP Host Details</label>
                                    <p>This is the address of the SMTP (Simple Mail Transfer Protocol) server, which
                                        you will obtain from your email service provider. For example,
                                        smtp.gmail.com for Gmail.</p>
                                </div>
                            </div>
                            <!-- SMTPUser -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_user">SMTP User</label>
                                    <input type="text" class="form-control kycInput" id="smtp_user" name="smtp_user" value="<?php echo $mailData->smtp_user; ?>" placeholder="SMTP User Details">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_user_label">SMTP User Details</label>
                                    <p>This is the SMTP (Simple Mail Transfer Protocol) username, which is used for
                                        authentication and login through the email service provider's panel.</p>
                                </div>
                            </div>
                            <!-- SMTPPass -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_pass">SMTP Password</label>
                                    <input type="password" class="form-control kycInput" id="smtp_pass" name="smtp_pass" value="<?php echo $mailData->smtp_pass; ?>" placeholder="SMTP Password Details">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-8">
                                    <label class="form-label" for="smtp_pass_label">SMTP Password Details</label>
                                    <p> Password for SMTP server login</p>
                                </div>
                            </div>
                            <!-- SMTPPort -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_port">SMTP Port</label>
                                    <input type="text" class="form-control kycInput" id="smtp_port" name="smtp_port" value="<?php echo $mailData->smtp_port; ?>" placeholder="SMTP Port Details">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_port_label">SMTP Port Details</label>
                                    <p> The port used for SMTP communication. If set to 465, TLS will be used for
                                        the connection regardless of SMTPCrypto setting. Use the SMTP port provided
                                        by your mail service provider.</p>
                                </div>
                            </div>
                            <!-- SMTPCrypto -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_crypto">SMTP Crypto</label>
                                    <input type="text" class="form-control kycInput" id="smtp_crypto" name="smtp_crypto" value="<?php echo $mailData->smtp_crypto; ?>" placeholder="SMTP Crypto Details">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label" for="smtp_crypto_label">SMTP Crypto Details</label>
                                    <p>SMTP Encryption. Use "ssl" for a secure SSL connection or "tls" for STARTTLS
                                        command. Leave it blank if using port 465.</p>
                                </div>
                            </div>

                            <!-- mailFrom -->
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form-label" for="mailTitle">Mail Title</label>
                                    <input type="text" class="form-control kycInput" id="mailTitle" name="mailTitle" value="<?php echo $mailData->mailTitle; ?>" placeholder="Title of Email">
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label" for="mailTitle_label">Mail Title Details</label>
                                    <p> Sender's title or name. This is the name or title associated with the sender
                                        of the email. e.g. Name of Company</p>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <button type="submit" class="btn btn-primary " id="saveMailBtn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title ">Send Test Mail
                        </h5>
                        <hr>
                        <form id="sendTestMail" class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">

                                    <label class="form-label" for="test_mail">Email Id</label>
                                    <input type="text" class="form-control kycInput" id="test_mail" name="test_mail" placeholder="Enter Your Email Id" required>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label" for="test_mail_body">Mail Title</label>
                                    <textarea type="text" class="form-control kycInput" id="test_mail_body" name="test_mail_body" placeholder="Test Mail Body" rows="3" cols="3" required>Dear,<br>
This is test mail sent to check the configuration of SMTP setting.<br>
Thank You!</textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <button type="submit" class="btn btn-primary" id="sendMailBtn">Send Test Mail</button>
                                <div class="mb-3 my-2">
                                    <div class="alert border-0 border-start border-5 border-info alert-dismissible fade show py-2 info-boarder-all">
                                        <div class="card-content orange-text">
                                            After updating the parameters in the SMTP server, please check your email to
                                            ensure that the updates are functioning correctly.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div><!--end col-->
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    $(document).ready(function() {
        var spinnerRow = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
        $(document).on('submit', 'form#mailForm', function(e) {
            $('#saveMailBtn').html(spinnerRow);
            e.preventDefault();
            var formData = $(this).serialize();
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: 'updateMailProtocol',
                data: formData,
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status == 200) {
                        showNotification("Mail Data Updated! ", 'success')
                    }
                    $('#saveMailBtn').html('Submit');

                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    $('#saveMailBtn').html('Submit');

                }
            })
        });
        $(document).on('submit', 'form#sendTestMail', function(e) {

            $('#sendMailBtn').html(spinnerRow);
            e.preventDefault();
            var formData = $(this).serialize();
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: 'sendTestMail',
                data: formData,
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status == 200) {
                        showNotification("Mail Sent! ", 'success')
                    }
                    $('#sendMailBtn').html('Send Test Mail');
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger');
                    $('#sendMailBtn').html('Send Test Mail');

                }
            })
        });
    })
</script>