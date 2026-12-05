<?php echo view('commFile/header'); ?>
<link rel="stylesheet" href="assets/featured/dropify/css/dropify.min.css" />
<?php echo view('commFile/navbar'); ?>
<?php
$firmName = $branding['firm_name'] ?? commonAttribute['titleName'];
$firmShortName = $branding['firm_short_name'] ?? compName;
$logoUrl = commonAttribute['logo'];
$faviconUrl = commonAttribute['favicon'];
$logoDefault = ' data-default-file="' . htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') . '"';
$faviconDefault = ' data-default-file="' . htmlspecialchars($faviconUrl, ENT_QUOTES, 'UTF-8') . '"';
?>
<style>
    .brand-preview-card {
        border: 1px dashed #c7c7c7;
        border-radius: 12px;
        background: linear-gradient(180deg, #f8f9ff 0%, #ffffff 70%);
        min-height: 280px;
    }

    .brand-preview-logo {
        width: 72px;
        height: 72px;
        object-fit: contain;
        border-radius: 12px;
        background: #fff;
        padding: 6px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .brand-preview-favicon {
        width: 32px;
        height: 32px;
        object-fit: contain;
        border-radius: 6px;
        background: #fff;
        border: 1px solid #eee;
    }

    html.dark-theme .brand-preview-card {
        background: linear-gradient(180deg, #1a2224 0%, #12181a 70%);
        border-color: rgba(255, 255, 255, 0.2);
        color: #e4e5e6;
    }

    html.dark-theme .brand-preview-logo,
    html.dark-theme .brand-preview-favicon {
        background: #1a2224;
        border-color: rgba(255, 255, 255, 0.2);
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?php echo esc($userData->menuRemark ?? 'Branding Settings'); ?></h4>
                        <p class="text-muted mb-4">Set Firmen Name, logo and favicon. Changes apply to login, forgot password, reset password, header, navbar and footer.</p>
                        <form id="brandingForm" class="row g-3">
                            <div class="col-lg-12">
                                <label class="form-label" for="firm_name">Firmen Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="firm_name" name="firm_name" value="<?php echo esc($firmName); ?>" placeholder="Company / Firm Name" required>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label" for="firm_short_name">Short Name (Navbar)</label>
                                <input type="text" class="form-control" id="firm_short_name" name="firm_short_name" value="<?php echo esc($firmShortName); ?>" placeholder="Short name shown in sidebar">
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label" for="brand_logo">Company Logo</label>
                                <input type="file" class="dropify" name="brand_logo" id="brand_logo" accept=".jpg,.jpeg,.png,.gif,.svg,.webp" data-allowed-file-extensions="jpg jpeg png gif svg webp" data-max-file-size="2M" <?php echo $logoDefault; ?> />
                                <small class="text-muted">JPG, PNG, GIF, SVG or WEBP. Max 2MB.</small>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label" for="brand_favicon">Favicon</label>
                                <input type="file" class="dropify" name="brand_favicon" id="brand_favicon" accept=".ico,.png,.jpg,.jpeg,.gif,.svg,.webp" data-allowed-file-extensions="ico png jpg jpeg gif svg webp" data-max-file-size="1M" <?php echo $faviconDefault; ?> />
                                <small class="text-muted">ICO or PNG recommended. Max 1MB.</small>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary brandSub">Save Branding</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Live Preview</h5>
                        <div class="brand-preview-card p-4 text-center d-flex flex-column align-items-center justify-content-center">
                            <img id="previewFavicon" src="<?php echo esc($faviconUrl); ?>" class="brand-preview-favicon mb-3" alt="Favicon">
                            <img id="previewLogo" src="<?php echo esc($logoUrl); ?>" class="brand-preview-logo mb-3" alt="Logo">
                            <h5 class="mb-1">Welcome to <b><i id="previewFirmName"><?php echo esc($firmName); ?></i></b></h5>
                            <p class="mb-0 text-muted">Sidebar: <span id="previewShortName"><?php echo esc($firmShortName); ?></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/featured/dropify/js/dropify.min.js"></script>
<script>
    $(document).ready(function() {
        $('.dropify').dropify();
        var spinner = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

        function readPreview(input, target) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $(target).attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        $('#firm_name').on('input', function() {
            $('#previewFirmName').text($(this).val() || 'Firmen Name');
        });
        $('#firm_short_name').on('input', function() {
            $('#previewShortName').text($(this).val() || $('#firm_name').val());
        });
        $('#brand_logo').on('change', function() {
            readPreview(this, '#previewLogo');
        });
        $('#brand_favicon').on('change', function() {
            readPreview(this, '#previewFavicon');
        });

        $(document).on('submit', 'form#brandingForm', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $('.brandSub').html(spinner).prop('disabled', true);
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: 'updateBrandingSettings',
                data: formData,
                method: 'post',
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status == 200) {
                        showNotification("Branding updated. Refresh to see it on all pages.", 'success');
                        setTimeout(function() {
                            window.location.reload();
                        }, 800);
                    } else {
                        showNotification(data.msg || "Unable to save branding", 'danger');
                        $('.brandSub').html('Save Branding').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status, 'danger');
                    $('.brandSub').html('Save Branding').prop('disabled', false);
                }
            });
        });
    });
</script>
