<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php echo view('commComponents/addCustomer'); ?>
<?php echo view('commComponents/addAgent'); ?>
<?php echo view('commComponents/addTransport'); ?>
<style>
    /* Align with app theme accent (#008cff) */
    body.scan-cart-page .page-footer { display: none; }
    .scan-app {
        --sc-accent: #008cff;
        --sc-accent-soft: rgba(0, 140, 255, 0.12);
        --sc-pad: 14px;
        --sc-bar-h: 68px;
        --sc-radius: 0.75rem;
        max-width: 720px;
        margin: 0 auto;
    }
    .scan-app-top {
        position: sticky;
        top: 0;
        z-index: 40;
        background: #fff;
        border-bottom: 1px solid #e4e4e4;
        padding: 10px var(--sc-pad) 12px;
    }
    html.dark-theme .scan-app-top {
        background: #12181a;
        border-bottom-color: rgba(255,255,255,.12);
    }
    .scan-nav-row {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
    }
    .scan-back-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid #e4e4e4;
        background: #fff;
        color: #212529;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        padding: 0;
        font-size: 1.25rem;
        line-height: 1;
    }
    .scan-back-btn:hover,
    .scan-back-btn:focus {
        background: var(--sc-accent-soft);
        border-color: var(--sc-accent);
        color: var(--sc-accent);
    }
    html.dark-theme .scan-back-btn {
        background: #1a2224;
        border-color: rgba(255,255,255,.18);
        color: #e9ecef;
    }
    .scan-nav-title {
        flex: 1;
        min-width: 0;
    }
    .scan-nav-title .t {
        font-weight: 600;
        font-size: 1rem;
        line-height: 1.25;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .scan-nav-title .s {
        display: block;
        font-size: .75rem;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .scan-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        justify-content: flex-end;
        flex: 0 0 auto;
    }
    .scan-stats .badge {
        font-size: .72rem;
        font-weight: 600;
        background: var(--sc-accent) !important;
    }
    .scan-stats .badge.bg-soft {
        background: var(--sc-accent-soft) !important;
        color: var(--sc-accent) !important;
    }

    /* Compact progress stepper */
    .scan-stepper {
        display: flex;
        align-items: center;
        gap: 0;
        margin-top: 12px;
        padding: 0 2px;
    }
    .scan-stepper .step {
        flex: 1;
        border: 0;
        background: transparent;
        padding: 0;
        text-align: center;
        position: relative;
        cursor: pointer;
    }
    .scan-stepper .step .n {
        width: 28px;
        height: 28px;
        margin: 0 auto 4px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .75rem;
        font-weight: 700;
        background: #e9ecef;
        color: #6c757d;
        border: 2px solid #e9ecef;
        position: relative;
        z-index: 1;
    }
    html.dark-theme .scan-stepper .step .n {
        background: #2a3436;
        border-color: #2a3436;
        color: #adb5bd;
    }
    .scan-stepper .step .lbl {
        display: block;
        font-size: .7rem;
        font-weight: 600;
        color: #6c757d;
    }
    .scan-stepper .step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 14px;
        left: calc(50% + 16px);
        right: calc(-50% + 16px);
        height: 2px;
        background: #e9ecef;
        z-index: 0;
    }
    html.dark-theme .scan-stepper .step:not(:last-child)::after {
        background: #2a3436;
    }
    .scan-stepper .step.active .n {
        background: var(--sc-accent);
        border-color: var(--sc-accent);
        color: #fff;
        box-shadow: 0 0 0 3px var(--sc-accent-soft);
    }
    .scan-stepper .step.active .lbl { color: var(--sc-accent); }
    .scan-stepper .step.done .n {
        background: #15ca20;
        border-color: #15ca20;
        color: #fff;
    }
    .scan-stepper .step.done .lbl { color: #15ca20; }
    .scan-stepper .step.done:not(:last-child)::after {
        background: #15ca20;
    }

    .scan-panel { display: none; padding: var(--sc-pad); padding-bottom: calc(var(--sc-bar-h) + 20px); }
    .scan-panel.active { display: block; }
    .scan-hero-title {
        font-size: 1.15rem;
        font-weight: 600;
        margin: 0 0 2px;
        color: inherit;
    }
    .scan-hero-sub {
        color: #6c757d;
        font-size: .85rem;
        margin-bottom: .9rem;
    }
    .scan-field { margin-bottom: .8rem; }
    .scan-field > label {
        display: block;
        font-size: .8rem;
        font-weight: 500;
        margin-bottom: .2rem;
        color: #495057;
    }
    html.dark-theme .scan-field > label { color: #adb5bd; }

    .scan-card {
        background: #fff;
        border: 1px solid #e4e4e4;
        border-radius: var(--sc-radius);
        padding: 14px;
        margin-bottom: 12px;
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.04);
    }
    html.dark-theme .scan-card {
        background: #12181a;
        border-color: rgba(255,255,255,.12);
        box-shadow: none;
    }
    .scan-card.accent {
        border-color: rgba(0,140,255,.35);
        background: linear-gradient(180deg, var(--sc-accent-soft), #fff 48%);
    }
    html.dark-theme .scan-card.accent {
        background: linear-gradient(180deg, rgba(0,140,255,.18), #12181a 55%);
    }

    .scan-more-details {
        border: 1px solid #e4e4e4;
        border-radius: var(--sc-radius);
        overflow: hidden;
        background: #fff;
    }
    html.dark-theme .scan-more-details {
        border-color: rgba(255,255,255,.12);
        background: #12181a;
    }
    .scan-more-details > summary {
        list-style: none;
        cursor: pointer;
        padding: 12px 14px;
        font-weight: 500;
        font-size: .88rem;
        background: #f8f9fa;
        color: #495057;
        user-select: none;
    }
    .scan-more-details > summary::-webkit-details-marker { display: none; }
    .scan-more-details > summary::before {
        content: "\ea4a";
        font-family: boxicons !important;
        margin-right: 6px;
        color: var(--sc-accent);
        vertical-align: middle;
    }
    .scan-more-details[open] > summary::before { content: "\ea4b"; }
    html.dark-theme .scan-more-details > summary {
        background: #151c1e;
        color: #ced4da;
    }
    .scan-more-details[open] > summary {
        border-bottom: 1px solid #e4e4e4;
    }
    html.dark-theme .scan-more-details[open] > summary {
        border-bottom-color: rgba(255,255,255,.12);
    }
    .scan-more-body { padding: 12px 14px; }

    .modified-select {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }
    .modified-select .select2-container {
        flex: 1 1 auto;
        width: auto !important;
        max-width: calc(100% - 42px);
    }
    .modified-select .select2-container .select2-selection--single {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        height: 40px !important;
    }
    .modified-select > .btn {
        flex: 0 0 42px;
        width: 42px;
        height: 40px;
        padding: 5px !important;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    .scan-app .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }
    .scan-app .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
    }
    .scan-app .select2-container .select2-selection--single {
        height: 40px !important;
        font-size: .95rem;
    }
    .scan-app .form-control { min-height: 40px; }

    /* —— Scan step: modern camera + entry —— */
    .scan-stage {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        background: #0b1220;
        margin-bottom: 12px;
        min-height: 260px;
        box-shadow: 0 8px 24px rgba(0, 60, 120, 0.18);
    }
    .scan-stage-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 12px;
        background: linear-gradient(90deg, rgba(0,140,255,.22), transparent);
        color: #e8f4ff;
        font-size: .8rem;
        font-weight: 600;
    }
    .scan-stage-header .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #15ca20;
        box-shadow: 0 0 0 3px rgba(21,202,32,.25);
        display: inline-block;
        margin-right: 6px;
        vertical-align: middle;
    }
    .scan-stage-header .dot.off {
        background: #ffc107;
        box-shadow: 0 0 0 3px rgba(255,193,7,.25);
    }
    .scan-cart-reader {
        min-height: 220px;
        padding: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }
    .scan-cart-reader #scanCartReader {
        width: 100%;
        max-width: 420px;
    }
    /* Corner frame overlay */
    .scan-frame {
        pointer-events: none;
        position: absolute;
        inset: 28px 18%;
        z-index: 2;
        border-radius: 12px;
    }
    .scan-frame::before,
    .scan-frame::after,
    .scan-frame span::before,
    .scan-frame span::after {
        content: "";
        position: absolute;
        width: 22px;
        height: 22px;
        border-color: var(--sc-accent);
        border-style: solid;
    }
    .scan-frame::before { top: 0; left: 0; border-width: 3px 0 0 3px; border-radius: 6px 0 0 0; }
    .scan-frame::after { top: 0; right: 0; border-width: 3px 3px 0 0; border-radius: 0 6px 0 0; }
    .scan-frame span::before { bottom: 0; left: 0; border-width: 0 0 3px 3px; border-radius: 0 0 0 6px; }
    .scan-frame span::after { bottom: 0; right: 0; border-width: 0 3px 3px 0; border-radius: 0 0 6px 0; }
    .scan-frame span { display: block; width: 100%; height: 100%; position: relative; }
    .scan-laser {
        pointer-events: none;
        position: absolute;
        left: 20%;
        right: 20%;
        height: 2px;
        top: 40%;
        background: linear-gradient(90deg, transparent, var(--sc-accent), transparent);
        box-shadow: 0 0 12px var(--sc-accent);
        z-index: 3;
        animation: scanLaser 2.4s ease-in-out infinite;
        opacity: .85;
    }
    @keyframes scanLaser {
        0%, 100% { top: 32%; opacity: .4; }
        50% { top: 68%; opacity: 1; }
    }
    .scan-stage.no-cam .scan-frame,
    .scan-stage.no-cam .scan-laser { display: none; }

    /* Theme Html5QrcodeScanner chrome */
    #scanCartReader img[alt="Info icon"] { display: none !important; }
    #scanCartReader > div { border: 0 !important; }
    #scanCartReader video {
        border-radius: 12px !important;
        width: 100% !important;
    }
    #html5-qrcode-anchor-scan-type-change {
        color: #9ec9ff !important;
        text-decoration: none !important;
        font-size: .8rem !important;
    }
    button#html5-qrcode-button-camera-permission,
    button#html5-qrcode-button-camera-start,
    button#html5-qrcode-button-file-selection,
    #html5-qrcode-button-camera-stop {
        background: var(--sc-accent) !important;
        color: #fff !important;
        border: 0 !important;
        border-radius: 999px !important;
        padding: 10px 18px !important;
        font-weight: 600 !important;
        font-size: .85rem !important;
        min-height: 42px;
        box-shadow: 0 4px 14px rgba(0,140,255,.35);
    }
    button#html5-qrcode-button-camera-stop {
        background: #f41127 !important;
        box-shadow: none;
    }
    #scanCartReader font,
    #scanCartReader span[style*="color: red"],
    #scanCartReader div[style*="color: red"] {
        color: #ffb4b4 !important;
        font-size: .8rem !important;
    }

    .scan-manual {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .scan-manual .form-control {
        flex: 1;
        min-height: 48px;
        border-radius: .65rem;
        font-size: 1rem;
        border-color: #cfe2ff;
    }
    .scan-manual .form-control:focus {
        border-color: var(--sc-accent);
        box-shadow: 0 0 0 .2rem var(--sc-accent-soft);
    }
    .scan-manual .btn-add {
        min-width: 96px;
        min-height: 48px;
        border-radius: .65rem;
        font-weight: 700;
        background: var(--sc-accent);
        border-color: var(--sc-accent);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }
    .scan-manual .btn-add:hover {
        background: #0077db;
        border-color: #0077db;
        color: #fff;
    }

    .scan-mode-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 10px;
        background: #f1f3f5;
        padding: 4px;
        border-radius: 999px;
    }
    html.dark-theme .scan-mode-tabs { background: #1a2224; }
    .scan-mode-tabs .btn-mode {
        flex: 1;
        border: 0;
        background: transparent;
        border-radius: 999px;
        min-height: 38px;
        font-size: .82rem;
        font-weight: 600;
        color: #6c757d;
    }
    .scan-mode-tabs .btn-mode.active {
        background: #fff;
        color: var(--sc-accent);
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
    }
    html.dark-theme .scan-mode-tabs .btn-mode.active {
        background: #243033;
        color: #7ec8ff;
    }
    .scan-cam-panel, .scan-type-panel { display: none; }
    .scan-cam-panel.show, .scan-type-panel.show { display: block; }

    #lastScanCard {
        border: 1px solid #e4e4e4;
        border-radius: var(--sc-radius);
        min-height: 72px;
        background: #fff;
        margin-bottom: 12px;
        overflow: hidden;
    }
    html.dark-theme #lastScanCard {
        background: #12181a;
        border-color: rgba(255,255,255,.12);
    }
    #lastScanCard .scan-empty {
        text-align: center;
        padding: 18px 14px;
        color: #6c757d;
    }
    #lastScanCard .scan-empty i {
        font-size: 1.6rem;
        color: var(--sc-accent);
        display: block;
        margin-bottom: 6px;
    }
    .scan-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .scan-section-head h6 {
        margin: 0;
        font-weight: 600;
        font-size: .95rem;
    }
    .scan-section-head .pill {
        font-size: .72rem;
        font-weight: 600;
        color: var(--sc-accent);
        background: var(--sc-accent-soft);
        border-radius: 999px;
        padding: 3px 10px;
    }
    .scan-cart-list {
        border: 1px solid #e4e4e4;
        border-radius: var(--sc-radius);
        overflow: hidden;
        max-height: 36vh;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        background: #fff;
    }
    html.dark-theme .scan-cart-list {
        border-color: rgba(255,255,255,.12);
        background: #12181a;
    }
    .scan-cart-list table { margin: 0; }
    .scan-cart-list .scanCartRemoveBtn {
        border-radius: 999px;
        width: 30px;
        height: 30px;
        padding: 0;
        line-height: 1;
    }

    .scan-total-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        padding: 12px 14px;
        border-radius: var(--sc-radius);
        background: var(--sc-accent-soft);
        border: 1px solid rgba(0,140,255,.2);
        margin-bottom: 12px;
        font-size: .95rem;
    }
    .scan-total-bar b { color: var(--sc-accent); }

    .scan-bottom-bar {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 50;
        background: #fff;
        border-top: 1px solid #e4e4e4;
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
        box-shadow: 0 -2px 12px rgba(0,0,0,.06);
    }
    html.dark-theme .scan-bottom-bar {
        background: #12181a;
        border-top-color: rgba(255,255,255,.12);
    }
    .scan-bottom-inner {
        max-width: 720px;
        margin: 0 auto;
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .scan-bottom-inner .btn {
        min-height: 46px;
        font-weight: 600;
        border-radius: .5rem;
    }
    .scan-bottom-inner .btn-grow { flex: 1; }
    .scan-bottom-inner .btn-primary {
        background-color: var(--sc-accent);
        border-color: var(--sc-accent);
    }
    .scan-bottom-inner .btn-primary:hover {
        background-color: #0077db;
        border-color: #0077db;
    }

    /* —— Hub list (pending carts + PI/DC) —— */
    .scan-hub { padding: var(--sc-pad); padding-bottom: calc(var(--sc-bar-h) + 24px); }
    .scan-hub-create {
        display: flex;
        gap: 8px;
        margin-bottom: 14px;
    }
    .scan-hub-create .btn {
        flex: 1;
        min-height: 48px;
        font-weight: 700;
        border-radius: .65rem;
    }
    .scan-hub-section {
        margin-bottom: 16px;
    }
    .scan-hub-section h6 {
        font-size: .8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #6c757d;
        margin: 0 0 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .scan-hub-section h6 .count {
        background: var(--sc-accent-soft);
        color: var(--sc-accent);
        border-radius: 999px;
        padding: 2px 8px;
        font-size: .72rem;
    }
    .scan-hub-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .scan-hub-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        text-align: left;
        border: 1px solid #e4e4e4;
        background: #fff;
        border-radius: var(--sc-radius);
        padding: 12px;
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.04);
        cursor: pointer;
        color: inherit;
        text-decoration: none;
    }
    .scan-hub-item:hover {
        border-color: rgba(0,140,255,.45);
        background: var(--sc-accent-soft);
        color: inherit;
        text-decoration: none;
    }
    html.dark-theme .scan-hub-item {
        background: #12181a;
        border-color: rgba(255,255,255,.12);
    }
    .scan-hub-item .ico {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sc-accent-soft);
        color: var(--sc-accent);
        font-size: 1.25rem;
        flex: 0 0 40px;
    }
    .scan-hub-item .ico.dc { background: rgba(255,152,0,.15); color: #ff9800; }
    .scan-hub-item .ico.done { background: rgba(21,202,32,.12); color: #15ca20; }
    .scan-hub-item .body { flex: 1; min-width: 0; }
    .scan-hub-item .body .title {
        font-weight: 600;
        font-size: .95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .scan-hub-item .body .meta {
        font-size: .75rem;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .scan-hub-item .right {
        text-align: right;
        flex: 0 0 auto;
    }
    .scan-hub-item .right .status {
        display: inline-block;
        font-size: .68rem;
        font-weight: 700;
        border-radius: 999px;
        padding: 2px 8px;
        background: #e9ecef;
        color: #495057;
        margin-bottom: 4px;
    }
    .scan-hub-item .right .status.s0 { background: var(--sc-accent-soft); color: var(--sc-accent); }
    .scan-hub-item .right .status.s1 { background: rgba(255,152,0,.18); color: #e67e00; }
    .scan-hub-item .right .status.s2 { background: rgba(244,17,39,.12); color: #f41127; }
    .scan-hub-item .right .chev { color: #adb5bd; font-size: 1.1rem; }
    .scan-hub-empty {
        text-align: center;
        padding: 18px 12px;
        color: #6c757d;
        border: 1px dashed #ced4da;
        border-radius: var(--sc-radius);
        font-size: .88rem;
    }
    #scanWizardWrap { display: none; }
    #scanHubWrap { display: block; }
    .scan-app.mode-wizard #scanHubWrap { display: none; }
    .scan-app.mode-wizard #scanWizardWrap { display: block; }
    .scan-app.mode-hub .scan-stats { display: none; }
    .scan-app.mode-hub .scan-stepper { display: none; }
    .scan-app.mode-hub .scan-bottom-bar { display: none; }

    @media (max-width: 991.98px) {
        body.scan-cart-page .page-wrapper {
            margin-bottom: 0;
        }
        body.scan-cart-page .page-content {
            padding: 0 !important;
        }
        .scan-app { max-width: none; }
        .scan-bottom-bar {
            left: 0;
            width: 100%;
        }
    }
    @media (min-width: 992px) {
        .scan-app {
            padding-top: 4px;
        }
        .scan-app-top {
            border-radius: var(--sc-radius) var(--sc-radius) 0 0;
        }
        .scan-bottom-bar {
            left: 250px;
        }
        .wrapper.toggled .scan-bottom-bar {
            left: 70px;
        }
    }
</style>
<script>document.body.classList.add('scan-cart-page');</script>
<div class="page-wrapper">
    <div class="page-content">
        <div class="scan-app mode-hub" id="scanCartApp" data-step="0">
            <div class="scan-app-top">
                <div class="scan-nav-row">
                    <button type="button" class="scan-back-btn" id="scanHeaderBackBtn" title="Back" aria-label="Back">
                        <i class="bx bx-arrow-back"></i>
                    </button>
                    <div class="scan-nav-title">
                        <p class="t" id="scanNavTitle"><?php echo esc($userData->menuRemark ?? 'Scan Cart PI'); ?></p>
                        <span class="s" id="scanNavSub">Pending carts &amp; PI / DC</span>
                    </div>
                    <div class="scan-stats">
                        <span class="badge bg-soft">#<span id="scanCartIdLabel">-</span></span>
                        <span class="badge">Pcs <span id="cartPcsCount">0</span></span>
                        <span class="badge bg-soft">Qty <span id="cartQtyTotal">0</span></span>
                    </div>
                </div>
                <div class="scan-stepper" role="tablist">
                    <button type="button" class="step active" data-goto="1" id="stepTab1">
                        <div class="n">1</div>
                        <span class="lbl">Client</span>
                    </button>
                    <button type="button" class="step" data-goto="2" id="stepTab2">
                        <div class="n">2</div>
                        <span class="lbl">Scan</span>
                    </button>
                    <button type="button" class="step" data-goto="3" id="stepTab3">
                        <div class="n">3</div>
                        <span class="lbl">Review</span>
                    </button>
                </div>
            </div>

            <!-- HUB: pending carts + PI/DC list -->
            <div id="scanHubWrap">
                <div class="scan-hub">
                    <div class="scan-hub-create">
                        <button type="button" class="btn btn-primary" id="scanHubCreateBtn">
                            <i class="bx bx-qr-scan"></i> Create PI with Scan
                        </button>
                    </div>

                    <div class="scan-hub-section">
                        <h6>Open scan carts <span class="count" id="hubCartCount">0</span></h6>
                        <div class="scan-hub-list" id="hubOpenCarts"></div>
                    </div>

                    <div class="scan-hub-section">
                        <h6>Pending PI / DC <span class="count" id="hubPiCount">0</span></h6>
                        <div class="scan-hub-list" id="hubPendingPi"></div>
                    </div>
                </div>
            </div>

            <div id="scanWizardWrap">
            <!-- STEP 1: Client -->
            <div class="scan-panel active" id="scanStep1" data-step="1">
                <h1 class="scan-hero-title">Select client</h1>
                <p class="scan-hero-sub">Choose the customer, then continue to scan rolls into the cart.</p>

                <div class="scan-card accent">
                    <div class="scan-field" data-wf-field="profo_supplier">
                        <label for="profo_supplier">Customer / Bill To *</label>
                        <div class="input-group modified-select">
                            <select class="form-control select2" id="profo_supplier" name="profo_supplier">
                                <option value="">Please Select</option>
                            </select>
                            <button class="btn btn-outline-primary" type="button" id="button-customer" title="Add customer"><i class="bx bx-buildings"></i></button>
                        </div>
                    </div>
                    <div class="scan-field mb-0">
                        <label for="profo_delivery">Deliver To *</label>
                        <select class="form-control select2" id="profo_delivery" name="profo_delivery" style="width:100%">
                            <option value="">Please Select</option>
                        </select>
                    </div>
                </div>

                <div class="scan-card">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="scan-field">
                                <label for="profo_tnx_type">Format *</label>
                                <select class="form-control" id="profo_tnx_type" name="profo_tnx_type">
                                    <?php
                                    if (!empty($tnxData)) {
                                        foreach ($tnxData as $tnxDa) {
                                            echo '<option value="' . $tnxDa->tnx_id . '">' . esc($tnxDa->tnx_format_name) . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="scan-field" data-wf-field="profo_date">
                                <label for="profo_date">Date *</label>
                                <input type="date" class="form-control" id="profo_date" name="profo_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="scan-field mb-0" data-wf-field="profo_pay_term">
                                <label for="profo_pay_term">Pay Term *</label>
                                <select class="form-control" id="profo_pay_term" name="profo_pay_term">
                                    <option value="1">Cash</option>
                                    <option value="2">Credit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="scan-field mb-0">
                                <label for="profo_term_days">Term Days</label>
                                <input type="number" class="form-control" id="profo_term_days" name="profo_term_days" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <details class="scan-more-details">
                    <summary>More details (agent, transport, ref)</summary>
                    <div class="scan-more-body">
                        <div class="scan-field">
                            <label for="profo_agent">Agent</label>
                            <div class="input-group modified-select">
                                <select class="form-control select2" id="profo_agent" name="profo_agent">
                                    <option value="">Please Select</option>
                                </select>
                                <button class="btn btn-outline-primary" type="button" id="button-agent" title="Add agent"><i class="bx bx-user-plus"></i></button>
                            </div>
                        </div>
                        <div class="scan-field" data-wf-field="profo_remark">
                            <label for="profo_remark">Remark</label>
                            <input type="text" class="form-control" id="profo_remark" name="profo_remark" placeholder="Remark">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="scan-field">
                                    <label for="profo_ref_doc">Ref Doc</label>
                                    <input type="text" class="form-control" id="profo_ref_doc" name="profo_ref_doc" placeholder="Reference">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="scan-field">
                                    <label for="profo_ref_date">Ref Date</label>
                                    <input type="date" class="form-control" id="profo_ref_date" name="profo_ref_date">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="scan-field">
                                    <label for="profo_trans_on">Transport On</label>
                                    <select class="form-control" id="profo_trans_on" name="profo_trans_on">
                                        <option value="1">On Party</option>
                                        <option value="2">On Us</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="scan-field">
                                    <label for="profo_trans_mode">Mode</label>
                                    <select class="form-control select2" id="profo_trans_mode" name="profo_trans_mode" style="width:100%">
                                        <option value="">Please Select</option>
                                        <option value="1">ROAD</option>
                                        <option value="2">TRAIN</option>
                                        <option value="3">SEA</option>
                                        <option value="4">AIR</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="scan-field mb-0">
                                    <label for="profo_trans_by">Transporter</label>
                                    <div class="input-group modified-select">
                                        <select class="form-control select2" id="profo_trans_by" name="profo_trans_by">
                                            <option value="">Please Select</option>
                                        </select>
                                        <button class="btn btn-outline-primary" type="button" id="button-transport" title="Add transporter"><i class="bx bx-bus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </details>
            </div>

            <!-- STEP 2: Scan -->
            <div class="scan-panel" id="scanStep2" data-step="2">
                <h1 class="scan-hero-title">Add rolls</h1>
                <p class="scan-hero-sub" id="scanCartCameraHint">Point at QR or type roll no — stock is held on add.</p>

                <div class="scan-mode-tabs" role="tablist">
                    <button type="button" class="btn-mode active" id="scanModeCameraBtn" data-mode="camera">
                        <i class="bx bx-qr-scan"></i> Camera
                    </button>
                    <button type="button" class="btn-mode" id="scanModeTypeBtn" data-mode="type">
                        <i class="bx bx-keyboard"></i> Type roll
                    </button>
                </div>

                <div class="scan-cam-panel show" id="scanCamPanel">
                    <div class="scan-stage" id="scanStage">
                        <div class="scan-stage-header">
                            <span><span class="dot off" id="scanCamDot"></span><span id="scanCamStatus">Camera ready</span></span>
                            <button type="button" class="btn btn-sm btn-light py-0 px-2" id="scanRetryCamBtn" title="Retry camera">
                                <i class="bx bx-refresh"></i>
                            </button>
                        </div>
                        <div class="scan-cart-reader" id="scanCartReaderWrap">
                            <div class="scan-frame"><span></span></div>
                            <div class="scan-laser"></div>
                            <div id="scanCartReader"></div>
                        </div>
                    </div>
                </div>

                <div class="scan-type-panel" id="scanTypePanel">
                    <div class="scan-card accent py-3 text-center mb-2">
                        <i class="bx bx-keyboard" style="font-size:1.75rem;color:var(--sc-accent);"></i>
                        <div class="fw-semibold mt-1">Manual entry</div>
                        <small class="text-muted">Type or paste the roll number below — stock is held on Add.</small>
                    </div>
                </div>

                <div class="scan-manual" id="scanQuickManual">
                    <input type="text" class="form-control" id="manualRollNo" placeholder="Type / paste roll no" inputmode="text" autocomplete="off" enterkeyhint="done">
                    <button type="button" class="btn btn-add" id="manualAddRollBtn">
                        <i class="bx bx-plus"></i> Add
                    </button>
                </div>

                <div id="lastScanCard">
                    <div class="scan-empty">
                        <i class="bx bx-scan"></i>
                        Scan a roll to add it to the cart.
                    </div>
                </div>

                <div class="scan-section-head">
                    <h6>Cart</h6>
                    <span class="pill">Held on scan</span>
                </div>
                <div class="scan-cart-list">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Roll</th>
                                <th>Colour</th>
                                <th>Qty</th>
                                <th>Loc</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            <tr><td colspan="5" class="text-center text-muted">Cart is empty</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- STEP 3: Review -->
            <div class="scan-panel" id="scanStep3" data-step="3">
                <h1 class="scan-hero-title">Review &amp; confirm</h1>
                <p class="scan-hero-sub">Set rates, then generate Proforma. Cancel releases held stock.</p>

                <div class="scan-card p-0 overflow-hidden">
                    <div class="table-responsive mb-0">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Pcs</th>
                                    <th>Qty</th>
                                    <th style="min-width:100px">Rate</th>
                                    <th>Amt</th>
                                </tr>
                            </thead>
                            <tbody id="reviewRatesBody">
                                <tr><td colspan="5" class="text-center text-muted">No items</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="scan-card">
                    <div class="row g-2">
                        <div class="col-6 col-md-4">
                            <div class="scan-field">
                                <label for="profo_discount_per">Disc %</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="profo_discount_per" name="profo_discount_per" value="0">
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="scan-field">
                                <label for="profo_discount_amt">Disc Amt</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="profo_discount_amt" name="profo_discount_amt" value="0">
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="scan-field">
                                <label for="profo_gst_per">GST %</label>
                                <input type="number" step="1" min="0" class="form-control" id="profo_gst_per" name="profo_gst_per" value="0">
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="scan-field">
                                <label for="profo_frieght">Freight</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="profo_frieght" name="profo_frieght" value="0">
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="scan-field">
                                <label for="profo_additional">Additional</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="profo_additional" name="profo_additional" value="0">
                            </div>
                        </div>
                        <div class="col-6 col-md-4 d-flex align-items-end">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="profo_round_status" name="profo_round_status" value="1">
                                <label class="form-check-label" for="profo_round_status">Round off</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="scan-total-bar">
                    <span>Item total: <b id="scanCartItemTotal">0.00</b></span>
                    <span>Grand: <b id="scanCartGrandTotal">0.00</b></span>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="saveHeaderBtn">Save header</button>
                    <a href="managePerformaInvoice" class="btn btn-outline-secondary btn-sm">Open PI screen</a>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="cancelCartBtn">Cancel cart</button>
                </div>

                <div id="scanCartPiDoneBox" class="alert alert-success d-none" role="status">
                    <div class="fw-semibold mb-1">Proforma created</div>
                    <div class="small mb-2">
                        <span id="scanCartDonePiNo">—</span>
                        <span class="text-muted"> · editable on PI screen</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-dark btn-sm" id="scanCartPrintPiBtn">
                            <i class="bx bx-printer"></i> Print
                        </button>
                        <a href="managePerformaInvoice" class="btn btn-outline-dark btn-sm" id="scanCartEditPiLink" target="_blank" rel="noopener">
                            Edit PI
                        </a>
                        <button type="button" class="btn btn-outline-success btn-sm" id="scanCartStartNewBtn">
                            New cart
                        </button>
                    </div>
                </div>
            </div>

            </div><!-- /#scanWizardWrap -->

            <div class="scan-bottom-bar">
                <div class="scan-bottom-inner">
                    <button type="button" class="btn btn-outline-secondary" id="scanStepBackBtn" style="display:none;">
                        <i class="bx bx-arrow-back"></i>
                    </button>
                    <button type="button" class="btn btn-primary btn-grow" id="scanStepNextBtn">Continue to scan</button>
                    <button type="button" class="btn btn-success btn-grow" id="confirmPiBtn" style="display:none;">Generate Proforma</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="assets/qr/html5-qrcode.min.js"></script>
<script src="pages_js/common/add_customer.js"></script>
<script src="pages_js/common/add_agent.js"></script>
<script src="pages_js/common/add_transport.js"></script>
<script src="pages_js/transaction/scan_cart_pi.js"></script>
<script>
$(function () {
    if (typeof WorkflowForm !== 'undefined') {
        WorkflowForm.applyForm('scanCartPi', '.page-content');
    }
});
</script>
