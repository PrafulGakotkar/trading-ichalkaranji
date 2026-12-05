<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<?php
$config = $stickerConfig ?? stickerReadConfig();
$fieldCatalog = stickerFieldCatalog();
$companyPreview = defined('compName') ? (string) compName : 'Company Name';
$profiles = [
    'item' => [
        'title' => 'Item QR Sticker',
        'blurb' => 'Legacy: 100×50 mm landscape — used by Item QR print',
        'link' => 'itemQRPrint',
        'linkLabel' => 'Open Item QR Print',
    ],
    'pcs' => [
        'title' => 'PCS / Roll Sticker',
        'blurb' => 'Legacy: 100×100 mm — Roll Sticker, Item Sticker & purchase roll print',
        'link' => 'rollSticker',
        'linkLabel' => 'Open Roll Sticker',
    ],
];
$activeTab = 'item';
$legacyLabels = stickerDefaultLabels();
?>
<style>
    .sticker-page-head p { max-width: 56rem; }
    .sticker-tabs .nav-link {
        border: 0;
        border-bottom: 2px solid transparent;
        border-radius: 0;
        color: inherit;
        font-weight: 500;
        padding: .75rem 1rem;
    }
    .sticker-tabs .nav-link.active {
        border-bottom-color: var(--bs-primary, #0d6efd);
        background: transparent;
        color: var(--bs-primary, #0d6efd);
    }
    .sticker-mode-pill {
        display: inline-flex;
        align-items: center;
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        padding: .15rem .45rem;
        border-radius: 4px;
        border: 1px solid transparent;
    }
    .sticker-mode-pill.is-legacy {
        background: rgba(108, 117, 125, .12);
        color: #5c636a;
        border-color: rgba(108, 117, 125, .25);
    }
    .sticker-mode-pill.is-custom {
        background: rgba(13, 110, 253, .1);
        color: #0d6efd;
        border-color: rgba(13, 110, 253, .28);
    }
    html.dark-theme .sticker-mode-pill.is-legacy {
        background: rgba(255,255,255,.08);
        color: #cfd3d6;
        border-color: rgba(255,255,255,.2);
    }
    html.dark-theme .sticker-mode-pill.is-custom {
        background: rgba(13, 110, 253, .2);
        color: #8abbff;
        border-color: rgba(138, 187, 255, .35);
    }
    .sticker-actions {
        position: sticky;
        bottom: 0;
        z-index: 5;
        backdrop-filter: blur(6px);
        background: rgba(255,255,255,.94);
        border-top: 1px solid rgba(0,0,0,.08);
        padding: .75rem 0;
        margin-top: 1rem;
    }
    html.dark-theme .sticker-actions {
        background: rgba(18, 24, 26, .94);
        border-top-color: rgba(255,255,255,.15);
    }
    .sticker-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
    }
    @media (min-width: 1100px) {
        .sticker-layout-grid {
            grid-template-columns: minmax(240px, 300px) minmax(0, 1fr);
            align-items: start;
        }
    }
    .sticker-side-card {
        border: 1px solid rgba(0,0,0,.1);
        border-radius: .55rem;
        padding: .85rem;
        background: #fff;
    }
    html.dark-theme .sticker-side-card {
        background: #151c1e;
        border-color: rgba(255,255,255,.12);
    }
    .sticker-palette {
        display: flex;
        flex-direction: column;
        gap: .4rem;
        max-height: 420px;
        overflow: auto;
    }
    .sticker-chip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .4rem;
        border: 1px dashed rgba(0,0,0,.25);
        border-radius: .4rem;
        padding: .4rem .55rem;
        background: #f8f9fa;
        cursor: grab;
        user-select: none;
        font-size: .82rem;
    }
    .sticker-chip.is-used {
        opacity: .45;
        cursor: default;
        border-style: solid;
    }
    html.dark-theme .sticker-chip {
        background: #1b2326;
        border-color: rgba(255,255,255,.2);
    }
    .sticker-chip .chip-add {
        font-size: .72rem;
        font-weight: 600;
        color: #0d6efd;
        white-space: nowrap;
    }
    .sticker-chip:active:not(.is-used) { cursor: grabbing; }
    @media (min-width: 1100px) {
        .sticker-side-card {
            position: sticky;
            top: 72px;
        }
    }
    .sticker-canvas-wrap {
        border: 1px solid rgba(0,0,0,.1);
        border-radius: .55rem;
        background: #f3f4f6;
        padding: .75rem;
    }
    html.dark-theme .sticker-canvas-wrap {
        background: #12181a;
        border-color: rgba(255,255,255,.12);
    }
    .sticker-canvas-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
        justify-content: space-between;
        align-items: center;
        margin-bottom: .55rem;
    }
    .sticker-size-badge {
        font-size: .72rem;
        font-weight: 600;
        color: #6c757d;
        background: rgba(0,0,0,.05);
        border-radius: 4px;
        padding: .15rem .45rem;
    }
    html.dark-theme .sticker-size-badge {
        background: rgba(255,255,255,.08);
        color: #adb5bd;
    }
    .sticker-canvas-stage {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        overflow: auto;
        padding: .65rem;
        min-height: 260px;
        background:
            linear-gradient(45deg, rgba(0,0,0,.035) 25%, transparent 25%),
            linear-gradient(-45deg, rgba(0,0,0,.035) 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, rgba(0,0,0,.035) 75%),
            linear-gradient(-45deg, transparent 75%, rgba(0,0,0,.035) 75%);
        background-size: 14px 14px;
        background-position: 0 0, 0 7px, 7px -7px, -7px 0;
        border-radius: .4rem;
    }
    .sticker-canvas {
        position: relative;
        background: #fff;
        color: #111;
        border: 1px solid #cfcfcf;
        box-shadow: 0 10px 28px rgba(0,0,0,.12);
        overflow: hidden;
        font-family: Courier, "Courier New", monospace;
        touch-action: none;
    }
    .sticker-canvas.is-drop-target {
        outline: 2px dashed #0d6efd;
        outline-offset: 2px;
    }
    .sticker-canvas.is-dragging,
    .sticker-canvas.is-dragging * {
        user-select: none !important;
        cursor: grabbing !important;
    }
    .sticker-canvas-empty {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
        color: #8a9096;
        font-family: system-ui, sans-serif;
        font-size: .85rem;
        pointer-events: none;
        line-height: 1.35;
    }
    .sticker-el {
        position: absolute;
        box-sizing: border-box;
        border: 1px solid transparent;
        border-radius: 2px;
        padding: 2px 4px;
        cursor: move;
        background: rgba(255,255,255,.85);
        line-height: 1.15;
        min-height: 18px;
        z-index: 1;
    }
    .sticker-el:hover {
        border-color: rgba(13,110,253,.35);
    }
    .sticker-el.is-selected {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px rgba(13,110,253,.2);
        z-index: 3;
    }
    .sticker-el.is-code {
        background: #fff;
        padding: 3px;
    }
    .sticker-el .el-remove {
        position: absolute;
        top: -9px;
        right: -9px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 0;
        background: #dc3545;
        color: #fff;
        font-size: 12px;
        line-height: 20px;
        display: none;
        cursor: pointer;
        padding: 0;
        z-index: 4;
    }
    .sticker-el.is-selected .el-remove { display: block; }
    .sticker-props .props-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .45rem;
    }
    .sticker-props .props-grid .span-2 { grid-column: 1 / -1; }
    .sticker-fake-qr {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 2px;
        width: 100%;
        aspect-ratio: 1;
        border: 1px solid #222;
        padding: 3px;
        box-sizing: border-box;
        background: #fff;
    }
    .sticker-fake-qr i {
        aspect-ratio: 1;
        background: #111;
        display: block;
    }
    .sticker-fake-qr i:nth-child(2n) { background: #fff; border: 1px solid #111; }
    .sticker-fake-barcode {
        display: flex;
        gap: 1px;
        align-items: stretch;
        width: 100%;
        height: 100%;
        min-height: 28px;
        border: 1px solid #ccc;
        padding: 3px;
        box-sizing: border-box;
        background: #fff;
    }
    .sticker-fake-barcode b {
        flex: 1;
        background: #111;
        display: block;
    }
    .sticker-fake-barcode b:nth-child(3n) { opacity: .55; }
    .sticker-fake-barcode b:nth-child(5n) { flex: 1.6; }
    .sticker-props {
        margin-top: .65rem;
        border-top: 1px solid rgba(0,0,0,.08);
        padding-top: .65rem;
    }
    html.dark-theme .sticker-props { border-top-color: rgba(255,255,255,.12); }
    .sticker-legacy-only .sticker-canvas-wrap { opacity: .95; }
    .sticker-custom-only.is-hidden,
    .sticker-legacy-only.is-hidden { display: none !important; }
    .sticker-hint { font-size: .75rem; color: #6c757d; }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="sticker-page-head mb-3">
            <h4 class="mb-1"><?php echo esc($userData->menuRemark ?? 'Sticker Settings'); ?></h4>
            <p class="text-muted mb-0">
                <strong>Legacy</strong> keeps the old hardcoded print (unchanged).
                <strong>Custom</strong> lets you drag variables onto the sticker and edit their labels.
            </p>
        </div>

        <form id="stickerSettingsForm">
            <div class="card">
                <div class="card-body pb-2">
                    <ul class="nav sticker-tabs mb-3" role="tablist">
                        <?php foreach ($profiles as $key => $meta):
                            $p = $config[$key] ?? stickerDefaultProfile();
                            $engine = ($p['engine'] ?? 'legacy') === 'custom' ? 'custom' : 'legacy';
                        ?>
                        <li class="nav-item" role="presentation">
                            <button type="button"
                                class="nav-link <?php echo $key === $activeTab ? 'active' : ''; ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#sticker-tab-<?php echo $key; ?>"
                                role="tab">
                                <?php echo esc($meta['title']); ?>
                                <span class="sticker-mode-pill ms-2 <?php echo $engine === 'custom' ? 'is-custom' : 'is-legacy'; ?>" data-mode-pill="<?php echo $key; ?>">
                                    <?php echo $engine === 'custom' ? 'Custom' : 'Legacy'; ?>
                                </span>
                            </button>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="tab-content">
                        <?php foreach ($profiles as $key => $meta):
                            $p = $config[$key] ?? stickerDefaultProfile($key);
                            $engine = ($p['engine'] ?? 'legacy') === 'custom' ? 'custom' : 'legacy';
                            $codeType = ($p['code_type'] ?? 'qr') === 'barcode' ? 'barcode' : 'qr';
                            $defW = $key === 'item' ? 100 : 100;
                            $defH = $key === 'item' ? 50 : 100;
                            $layoutJson = json_encode($p['layout'] ?? stickerDefaultLayout((int)($p['page_w'] ?? $defW), (int)($p['page_h'] ?? $defH)), JSON_UNESCAPED_UNICODE);
                        ?>
                        <div class="tab-pane fade <?php echo $key === $activeTab ? 'show active' : ''; ?>"
                             id="sticker-tab-<?php echo $key; ?>"
                             role="tabpanel"
                             data-profile="<?php echo $key; ?>">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <div class="fw-semibold"><?php echo esc($meta['title']); ?></div>
                                    <div class="text-muted small"><?php echo esc($meta['blurb']); ?></div>
                                </div>
                                <a href="<?php echo esc($meta['link']); ?>" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">
                                    <?php echo esc($meta['linkLabel']); ?>
                                </a>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="<?php echo $key; ?>_engine">Print engine</label>
                                    <select class="form-select sticker-engine" id="<?php echo $key; ?>_engine" name="<?php echo $key; ?>[engine]" data-profile="<?php echo $key; ?>">
                                        <option value="legacy" <?php echo $engine === 'legacy' ? 'selected' : ''; ?>>Legacy (fixed print)</option>
                                                <option value="custom" <?php echo $engine === 'custom' ? 'selected' : ''; ?>>Custom (drag &amp; drop)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 sticker-custom-field">
                                    <label class="form-label" for="<?php echo $key; ?>_code_type">Code type</label>
                                    <select class="form-select sticker-opt" id="<?php echo $key; ?>_code_type" name="<?php echo $key; ?>[code_type]" data-profile="<?php echo $key; ?>">
                                        <option value="qr" <?php echo $codeType === 'qr' ? 'selected' : ''; ?>>QR Code</option>
                                        <option value="barcode" <?php echo $codeType === 'barcode' ? 'selected' : ''; ?>>Barcode (Code 128)</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 sticker-custom-field">
                                    <label class="form-label" for="<?php echo $key; ?>_page_w">Width (mm)</label>
                                    <input type="number" class="form-control sticker-opt" id="<?php echo $key; ?>_page_w" name="<?php echo $key; ?>[page_w]" value="<?php echo (int) ($p['page_w'] ?? $defW); ?>" min="40" max="200" data-profile="<?php echo $key; ?>">
                                </div>
                                <div class="col-6 col-md-2 sticker-custom-field">
                                    <label class="form-label" for="<?php echo $key; ?>_page_h">Height (mm)</label>
                                    <input type="number" class="form-control sticker-opt" id="<?php echo $key; ?>_page_h" name="<?php echo $key; ?>[page_h]" value="<?php echo (int) ($p['page_h'] ?? $defH); ?>" min="40" max="200" data-profile="<?php echo $key; ?>">
                                </div>
                                <div class="col-6 col-md-2 sticker-custom-field">
                                    <label class="form-label" for="<?php echo $key; ?>_font_size">Font size</label>
                                    <input type="number" class="form-control sticker-opt" id="<?php echo $key; ?>_font_size" name="<?php echo $key; ?>[font_size]" value="<?php echo (int) ($p['font_size'] ?? ($key === 'item' ? 9 : 11)); ?>" min="7" max="18" data-profile="<?php echo $key; ?>">
                                </div>
                                <div class="col-6 col-md-2 sticker-custom-field">
                                    <label class="form-label" for="<?php echo $key; ?>_code_size">Code size</label>
                                    <input type="number" class="form-control sticker-opt" id="<?php echo $key; ?>_code_size" name="<?php echo $key; ?>[code_size]" value="<?php echo (int) ($p['code_size'] ?? ($key === 'item' ? 130 : 140)); ?>" min="60" max="220" data-profile="<?php echo $key; ?>" title="Print image width hint (px)">
                                </div>
                            </div>

                            <input type="hidden" class="sticker-layout-json" name="<?php echo $key; ?>[layout_json]" id="<?php echo $key; ?>_layout_json" value="<?php echo esc($layoutJson); ?>" data-profile="<?php echo $key; ?>">

                            <!-- Legacy read-only preview -->
                            <div class="sticker-legacy-only <?php echo $engine === 'custom' ? 'is-hidden' : ''; ?>" data-legacy-wrap="<?php echo $key; ?>">
                                <div class="sticker-canvas-wrap">
                                    <div class="sticker-canvas-toolbar">
                                        <div>
                                            <strong>Legacy preview</strong>
                                            <div class="sticker-hint">Fixed layout — same as today’s print. Not editable.</div>
                                        </div>
                                    </div>
                                    <div class="sticker-canvas-stage">
                                        <div class="sticker-canvas" id="legacyCanvas_<?php echo $key; ?>"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Custom drag editor -->
                            <div class="sticker-custom-only <?php echo $engine === 'legacy' ? 'is-hidden' : ''; ?>" data-custom-wrap="<?php echo $key; ?>">
                                <div class="sticker-layout-grid">
                                    <div class="sticker-side-card">
                                        <div class="fw-semibold mb-1">Variables</div>
                                        <div class="sticker-hint mb-2">Drag onto the sticker, or click + to place.</div>
                                        <div class="sticker-palette" id="palette_<?php echo $key; ?>" data-profile="<?php echo $key; ?>"></div>
                                        <div class="sticker-props" id="props_<?php echo $key; ?>">
                                            <div class="sticker-hint">Select a field on the sticker to edit its label.</div>
                                        </div>
                                    </div>
                                    <div class="sticker-canvas-wrap">
                                        <div class="sticker-canvas-toolbar">
                                            <div>
                                                <strong>Custom sticker canvas</strong>
                                                <div class="sticker-hint">Drag to move · arrows to nudge · Esc to deselect · × to remove</div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="sticker-size-badge" data-size-badge="<?php echo $key; ?>"><?php echo (int)($p['page_w'] ?? $defW); ?> × <?php echo (int)($p['page_h'] ?? $defH); ?> mm</span>
                                                <button type="button" class="btn btn-outline-secondary btn-sm sticker-reset-layout" data-profile="<?php echo $key; ?>">Reset layout</button>
                                            </div>
                                        </div>
                                        <div class="sticker-canvas-stage">
                                            <div class="sticker-canvas" id="customCanvas_<?php echo $key; ?>" data-profile="<?php echo $key; ?>" tabindex="0"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="sticker-actions d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-primary" id="saveStickerSettingsBtn">Save settings</button>
                <span class="text-muted small">Legacy prints stay unchanged. Custom uses this canvas on next print.</span>
            </div>
        </form>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
$(function () {
  var COMPANY = <?php echo json_encode($companyPreview); ?>;
  var FIELD_CATALOG = <?php echo json_encode($fieldCatalog); ?>;
  var LEGACY_LABELS = <?php echo json_encode($legacyLabels); ?>;
  var DEFAULT_LAYOUTS = {
    item: <?php echo json_encode(($config['item']['layout'] ?? stickerDefaultLayout(100, 50))); ?>,
    pcs: <?php echo json_encode(($config['pcs']['layout'] ?? stickerDefaultLayout(100, 100))); ?>
  };
  var SAMPLE = {
    item: {
      item_code: 'ST/79',
      quality: 'DEMO COTTON POPLIN',
      ct_cst: '40s / 110×80',
      clr_ptn: 'A / NAVY',
      quantity: '245.500 MTR',
      wd_gsm: '58" / 120',
      price_line: '##ST/79-86400'
    },
    pcs: { roll_no: 'R-LS/1024', item_code: 'ST/79', quantity: '52.000 MTR', quality: 'Demo Cotton Poplin', colour: 'B / Ivory', width: '58"', gw: '13.10', nw: '12.55' }
  };
  var MM = 3.4;
  var SNAP = 0.5;
  var state = { item: { layout: [], selected: null }, pcs: { layout: [], selected: null } };
  var drag = null;
  var activeProfile = 'item';

  function csrf() {
    return (typeof csrfToken !== 'undefined' && csrfToken) ? csrfToken : ($('#csrf_token').val() || '');
  }
  function esc(s) {
    return String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  function clone(o) { return JSON.parse(JSON.stringify(o)); }
  function snap(v) { return Math.round(v / SNAP) * SNAP; }
  function round1(v) { return Math.round(v * 10) / 10; }

  function defaultLayout(pageW, pageH) {
    // Landscape / short (Item QR): QR left, fields right
    if (pageW > pageH && pageH <= 60) {
      var codeWL = Math.min(32, Math.max(22, pageH - 10));
      var layoutL = [
        { id: 'code', type: 'code', x: 2, y: Math.max(2, (pageH - codeWL) / 2), w: codeWL }
      ];
      var fieldX = codeWL + 6;
      var fieldW = Math.max(40, pageW - fieldX - 3);
      var yL = 3;
      Object.keys(FIELD_CATALOG).forEach(function (k) {
        if (yL > pageH - 5) return;
        if ((k === 'gw' || k === 'nw') && yL > pageH - 12) return;
        layoutL.push({ id: k, type: 'field', x: fieldX, y: yL, w: fieldW, label: LEGACY_LABELS[k] || k.toUpperCase() });
        yL += 5.5;
      });
      return layoutL;
    }
    var codeW = 35;
    var layout = [
      { id: 'code', type: 'code', x: Math.max(5, pageW - codeW - 4), y: 3, w: codeW }
    ];
    var y = 40;
    Object.keys(FIELD_CATALOG).forEach(function (k) {
      if (y > pageH - 6) return;
      layout.push({ id: k, type: 'field', x: 4, y: y, w: Math.max(40, pageW - 10), label: LEGACY_LABELS[k] || k.toUpperCase() });
      y += 6.5;
    });
    return layout;
  }

  function profilePageFallback(profile, key) {
    if (profile === 'item') return key === 'page_h' ? 50 : 100;
    return 100;
  }

  function readOpts(profile) {
    return {
      engine: $('.sticker-engine[data-profile="' + profile + '"]').val() === 'custom' ? 'custom' : 'legacy',
      code_type: $('#' + profile + '_code_type').val() === 'barcode' ? 'barcode' : 'qr',
      page_w: Math.max(40, Math.min(200, parseInt($('#' + profile + '_page_w').val(), 10) || profilePageFallback(profile, 'page_w'))),
      page_h: Math.max(40, Math.min(200, parseInt($('#' + profile + '_page_h').val(), 10) || profilePageFallback(profile, 'page_h'))),
      font_size: Math.max(7, Math.min(18, parseInt($('#' + profile + '_font_size').val(), 10) || (profile === 'item' ? 9 : 11))),
      code_size: Math.max(60, Math.min(220, parseInt($('#' + profile + '_code_size').val(), 10) || (profile === 'item' ? 130 : 140)))
    };
  }

  function clampLayout(profile) {
    var opts = readOpts(profile);
    state[profile].layout.forEach(function (el) {
      el.x = round1(Math.max(0, Math.min(opts.page_w - 5, el.x)));
      el.y = round1(Math.max(0, Math.min(opts.page_h - 5, el.y)));
      el.w = round1(Math.max(10, Math.min(opts.page_w, el.w)));
    });
  }

  function loadLayout(profile) {
    var raw = $('#' + profile + '_layout_json').val();
    var parsed = [];
    try { parsed = JSON.parse(raw || '[]'); } catch (e) { parsed = []; }
    if (!Array.isArray(parsed) || !parsed.length) {
      var opts = readOpts(profile);
      parsed = DEFAULT_LAYOUTS[profile] && DEFAULT_LAYOUTS[profile].length
        ? clone(DEFAULT_LAYOUTS[profile])
        : defaultLayout(opts.page_w, opts.page_h);
    }
    state[profile].layout = parsed;
    state[profile].selected = null;
    clampLayout(profile);
  }

  function saveLayoutInput(profile) {
    $('#' + profile + '_layout_json').val(JSON.stringify(state[profile].layout));
  }

  function placedIds(profile) {
    var map = {};
    state[profile].layout.forEach(function (el) { map[el.id] = true; });
    return map;
  }

  function findEl(profile, id) {
    return state[profile].layout.find(function (e) { return e.id === id; });
  }

  function qrCells() {
    var h = '';
    for (var i = 0; i < 25; i++) h += '<i></i>';
    return h;
  }
  function barcodeBars() {
    var h = '';
    for (var i = 0; i < 22; i++) h += '<b></b>';
    return h;
  }

  function updateSizeBadge(profile) {
    var opts = readOpts(profile);
    $('[data-size-badge="' + profile + '"]').text(opts.page_w + ' × ' + opts.page_h + ' mm');
  }

  function renderLegacy(profile) {
    var sample = SAMPLE[profile] || SAMPLE.pcs;
    var $c = $('#legacyCanvas_' + profile);
    var opts = readOpts(profile);

    // Item QR legacy = 100×50 landscape (matches printItemQRNData)
    if (profile === 'item') {
      var wI = Math.round(100 * MM);
      var hI = Math.round(50 * MM);
      var itemRows = [
        ['ITEM_CODE', sample.item_code, true],
        ['QUALITY', sample.quality, false],
        ['CT/CST', sample.ct_cst, false],
        ['CLR/PTN', sample.clr_ptn, false],
        ['QUANTITY', sample.quantity, true],
        ['WD/GSM', sample.wd_gsm, false]
      ];
      var rowsI = '';
      itemRows.forEach(function (r) {
        var strong = r[2] ? 'font-weight:700;' : '';
        rowsI += '<tr><td style="width:28%;' + strong + '">' + esc(r[0]) + '</td><td style="' + strong + '">: ' + esc(r[1]) + '</td></tr>';
      });
      rowsI += '<tr><td colspan="2" style="font-size:10px;">' + esc(sample.price_line) + '</td></tr>';
      $c.css({ width: wI + 'px', height: hI + 'px', position: 'relative', fontSize: '9px', padding: '4px 6px', boxSizing: 'border-box' })
        .html(
          '<table style="width:100%;border-collapse:collapse;height:100%;">' +
            '<tr>' +
              '<td style="width:30%;vertical-align:middle;padding-right:6px;">' +
                '<div class="sticker-fake-qr" style="width:72px;height:72px;margin:0 auto;">' + qrCells() + '</div>' +
              '</td>' +
              '<td style="vertical-align:middle;">' +
                '<table style="width:100%;border-collapse:collapse;">' + rowsI + '</table>' +
              '</td>' +
            '</tr>' +
          '</table>'
        );
      $('[data-size-badge="' + profile + '"]').text('100 × 50 mm');
      return;
    }

    var w = Math.round((opts.page_w || 100) * MM);
    var h = Math.round((opts.page_h || 100) * MM);
    var rows = '';
    Object.keys(LEGACY_LABELS).forEach(function (k) {
      var strong = (k === 'roll_no' || k === 'item_code' || k === 'quantity') ? 'font-weight:700;' : '';
      rows += '<tr><td style="width:40%;' + strong + '">' + esc(LEGACY_LABELS[k]) + '</td><td style="' + strong + '">: ' + esc(sample[k]) + '</td></tr>';
    });
    $c.css({ width: w + 'px', height: h + 'px', position: 'relative', fontSize: '11px', padding: '6px 8px', boxSizing: 'border-box' })
      .html(
        '<div style="float:right;width:90px;margin:0 0 4px 6px;"><div class="sticker-fake-qr">' + qrCells() + '</div></div>' +
        '<table style="width:100%;border-collapse:collapse;clear:both;">' + rows + '</table>'
      );
  }

  function renderPalette(profile) {
    var used = placedIds(profile);
    var items = [
      { id: 'code', type: 'code', title: 'QR / Barcode' },
      { id: 'company', type: 'company', title: 'Company name' }
    ];
    Object.keys(FIELD_CATALOG).forEach(function (k) {
      items.push({ id: k, type: 'field', title: FIELD_CATALOG[k] });
    });
    var html = '';
    items.forEach(function (it) {
      var isUsed = !!used[it.id];
      html += '<div class="sticker-chip' + (isUsed ? ' is-used' : '') + '" draggable="' + (!isUsed) + '" data-chip-id="' + it.id + '" data-chip-type="' + it.type + '" data-profile="' + profile + '">' +
        '<span>' + esc(it.title) + '</span>' +
        (isUsed
          ? '<span class="chip-add">Placed</span>'
          : '<button type="button" class="btn btn-link btn-sm p-0 chip-add sticker-chip-add" data-profile="' + profile + '" data-chip-id="' + it.id + '" data-chip-type="' + it.type + '">+ Place</button>') +
        '</div>';
    });
    $('#palette_' + profile).html(html);
  }

  function renderProps(profile) {
    var sel = state[profile].selected;
    var $props = $('#props_' + profile);
    if (!sel) {
      $props.html('<div class="sticker-hint">Select an item on the sticker to edit label and position.</div>');
      return;
    }
    var el = findEl(profile, sel);
    if (!el) {
      $props.html('<div class="sticker-hint">Select an item on the sticker to edit label and position.</div>');
      return;
    }
    var title = el.type === 'code' ? 'QR / Barcode' : (el.type === 'company' ? 'Company name' : (FIELD_CATALOG[el.id] || el.id));
    var html = '<div class="fw-semibold small mb-2">' + esc(title) + '</div><div class="props-grid">';
    if (el.type === 'field') {
      html += '<div class="span-2"><label class="form-label small mb-1">Label text</label>' +
        '<input type="text" class="form-control form-control-sm sticker-el-label" data-profile="' + profile + '" value="' + esc(el.label || '') + '"></div>';
    }
    html +=
      '<div><label class="form-label small mb-1">X (mm)</label><input type="number" step="0.5" class="form-control form-control-sm sticker-el-x" data-profile="' + profile + '" value="' + el.x + '"></div>' +
      '<div><label class="form-label small mb-1">Y (mm)</label><input type="number" step="0.5" class="form-control form-control-sm sticker-el-y" data-profile="' + profile + '" value="' + el.y + '"></div>' +
      '<div class="span-2"><label class="form-label small mb-1">Width (mm)</label><input type="number" step="0.5" class="form-control form-control-sm sticker-el-w" data-profile="' + profile + '" min="10" max="200" value="' + el.w + '"></div>' +
      '</div>';
    $props.html(html);
  }

  function elInnerHtml(profile, el, opts, sample) {
    if (el.type === 'code') {
      if (opts.code_type === 'barcode') {
        return '<div class="sticker-fake-barcode" style="height:' + Math.max(24, el.w * MM * 0.35) + 'px;">' + barcodeBars() + '</div>';
      }
      return '<div class="sticker-fake-qr">' + qrCells() + '</div>';
    }
    if (el.type === 'company') {
      return '<strong>' + esc(COMPANY) + '</strong>';
    }
    var bold = (el.id === 'roll_no' || el.id === 'item_code' || el.id === 'quantity') ? 'font-weight:700;' : '';
    return '<span style="' + bold + '">' + esc(el.label || LEGACY_LABELS[el.id] || el.id) + ' : ' + esc(sample[el.id] || '') + '</span>';
  }

  function setSelectionUI(profile) {
    var $c = $('#customCanvas_' + profile);
    $c.find('.sticker-el').removeClass('is-selected');
    if (state[profile].selected) {
      $c.find('.sticker-el[data-el-id="' + state[profile].selected + '"]').addClass('is-selected');
    }
    renderProps(profile);
  }

  function renderCanvas(profile) {
    var opts = readOpts(profile);
    var sample = SAMPLE[profile] || SAMPLE.pcs;
    var $c = $('#customCanvas_' + profile);
    updateSizeBadge(profile);
    $c.css({
      width: Math.round(opts.page_w * MM) + 'px',
      height: Math.round(opts.page_h * MM) + 'px',
      fontSize: opts.font_size + 'px'
    });
    var html = '';
    if (!state[profile].layout.length) {
      html = '<div class="sticker-canvas-empty">Drop variables here<br>or use + Place from the list</div>';
    }
    state[profile].layout.forEach(function (el) {
      var selected = state[profile].selected === el.id ? ' is-selected' : '';
      var codeCls = el.type === 'code' ? ' is-code' : '';
      html += '<div class="sticker-el' + selected + codeCls + '" data-el-id="' + esc(el.id) + '" data-profile="' + profile + '" style="left:' + (el.x * MM) + 'px;top:' + (el.y * MM) + 'px;width:' + (el.w * MM) + 'px;">' +
        '<button type="button" class="el-remove" title="Remove" data-profile="' + profile + '" data-el-id="' + esc(el.id) + '">&times;</button>' +
        elInnerHtml(profile, el, opts, sample) +
        '</div>';
    });
    $c.html(html);
    renderPalette(profile);
    renderProps(profile);
    saveLayoutInput(profile);
  }

  function placeChip(profile, id, type, x, y) {
    if (placedIds(profile)[id]) return;
    var opts = readOpts(profile);
    var el = {
      id: id,
      type: type,
      x: snap(Math.max(0, Math.min(opts.page_w - 5, x))),
      y: snap(Math.max(0, Math.min(opts.page_h - 5, y))),
      w: type === 'code' ? 35 : Math.min(80, opts.page_w - 8)
    };
    if (type === 'field') el.label = LEGACY_LABELS[id] || id.toUpperCase();
    if (type === 'company') el.w = Math.min(60, opts.page_w - 8);
    state[profile].layout.push(el);
    state[profile].selected = id;
    renderCanvas(profile);
  }

  function syncEngine(profile) {
    var isLegacy = $('.sticker-engine[data-profile="' + profile + '"]').val() === 'legacy';
    $('[data-legacy-wrap="' + profile + '"]').toggleClass('is-hidden', !isLegacy);
    $('[data-custom-wrap="' + profile + '"]').toggleClass('is-hidden', isLegacy);
    $('#sticker-tab-' + profile + ' .sticker-custom-field .sticker-opt').prop('disabled', isLegacy);
    var $pill = $('[data-mode-pill="' + profile + '"]');
    $pill.toggleClass('is-legacy', isLegacy).toggleClass('is-custom', !isLegacy).text(isLegacy ? 'Legacy' : 'Custom');
    if (isLegacy) renderLegacy(profile);
    else renderCanvas(profile);
  }

  ['item', 'pcs'].forEach(function (profile) {
    loadLayout(profile);
    syncEngine(profile);
  });

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target = $(e.target).attr('data-bs-target') || '';
    if (target.indexOf('item') >= 0) activeProfile = 'item';
    if (target.indexOf('pcs') >= 0) activeProfile = 'pcs';
  });

  $('.sticker-engine').on('change', function () {
    var profile = $(this).data('profile');
    if ($(this).val() === 'custom' && (!state[profile].layout || !state[profile].layout.length)) {
      var opts = readOpts(profile);
      state[profile].layout = defaultLayout(opts.page_w, opts.page_h);
      saveLayoutInput(profile);
    }
    syncEngine(profile);
  });

  $(document).on('input change', '.sticker-opt', function () {
    var profile = $(this).data('profile');
    if ($('.sticker-engine[data-profile="' + profile + '"]').val() !== 'custom') return;
    clampLayout(profile);
    renderCanvas(profile);
  });

  $(document).on('click', '.sticker-chip-add', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var profile = $(this).data('profile');
    var opts = readOpts(profile);
    placeChip(profile, $(this).data('chip-id'), $(this).data('chip-type'), 6, Math.min(opts.page_h - 12, 20 + state[profile].layout.length * 7));
  });

  $(document).on('click', '.sticker-el', function (e) {
    if ($(e.target).closest('.el-remove').length) return;
    var profile = $(this).data('profile');
    state[profile].selected = $(this).data('el-id');
    activeProfile = profile;
    setSelectionUI(profile);
    $('#customCanvas_' + profile).trigger('focus');
  });

  $(document).on('click', '.sticker-canvas', function (e) {
    if ($(e.target).closest('.sticker-el').length) return;
    var profile = $(this).data('profile');
    state[profile].selected = null;
    setSelectionUI(profile);
  });

  $(document).on('click', '.el-remove', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var profile = $(this).data('profile');
    var id = $(this).data('el-id');
    state[profile].layout = state[profile].layout.filter(function (el) { return el.id !== id; });
    if (state[profile].selected === id) state[profile].selected = null;
    renderCanvas(profile);
  });

  $(document).on('input', '.sticker-el-label', function () {
    var profile = $(this).data('profile');
    var sel = state[profile].selected;
    var el = findEl(profile, sel);
    if (el && el.type === 'field') {
      el.label = $(this).val();
      saveLayoutInput(profile);
      var sample = SAMPLE[profile] || SAMPLE.pcs;
      var bold = (el.id === 'roll_no' || el.id === 'item_code' || el.id === 'quantity') ? 'font-weight:700;' : '';
      $('#customCanvas_' + profile + ' .sticker-el[data-el-id="' + sel + '"]').find('span').first()
        .attr('style', bold)
        .html(esc(el.label || '') + ' : ' + esc(sample[el.id] || ''));
    }
  });

  function applyGeom(profile, key, val) {
    var sel = state[profile].selected;
    var el = findEl(profile, sel);
    if (!el) return;
    var opts = readOpts(profile);
    if (key === 'x') el.x = snap(Math.max(0, Math.min(opts.page_w - 5, val)));
    if (key === 'y') el.y = snap(Math.max(0, Math.min(opts.page_h - 5, val)));
    if (key === 'w') el.w = snap(Math.max(10, Math.min(opts.page_w, val)));
    var $el = $('#customCanvas_' + profile + ' .sticker-el[data-el-id="' + sel + '"]');
    $el.css({ left: (el.x * MM) + 'px', top: (el.y * MM) + 'px', width: (el.w * MM) + 'px' });
    if (el.type === 'code') {
      var opts2 = readOpts(profile);
      $el.html(
        '<button type="button" class="el-remove" title="Remove" data-profile="' + profile + '" data-el-id="' + esc(el.id) + '">&times;</button>' +
        elInnerHtml(profile, el, opts2, SAMPLE[profile] || SAMPLE.pcs)
      );
      $el.addClass('is-selected');
    }
    saveLayoutInput(profile);
  }

  $(document).on('change input', '.sticker-el-x', function () {
    applyGeom($(this).data('profile'), 'x', parseFloat($(this).val()) || 0);
  });
  $(document).on('change input', '.sticker-el-y', function () {
    applyGeom($(this).data('profile'), 'y', parseFloat($(this).val()) || 0);
  });
  $(document).on('change input', '.sticker-el-w', function () {
    applyGeom($(this).data('profile'), 'w', parseFloat($(this).val()) || 10);
  });

  $(document).on('click', '.sticker-reset-layout', function () {
    var profile = $(this).data('profile');
    if (!window.confirm('Reset ' + (profile === 'item' ? 'Item' : 'PCS') + ' layout to the default arrangement?')) return;
    var opts = readOpts(profile);
    state[profile].layout = defaultLayout(opts.page_w, opts.page_h);
    state[profile].selected = null;
    renderCanvas(profile);
  });

  $(document).on('dragstart', '.sticker-chip:not(.is-used)', function (e) {
    var profile = $(this).data('profile');
    drag = { from: 'palette', profile: profile, id: $(this).data('chip-id'), type: $(this).data('chip-type') };
    e.originalEvent.dataTransfer.setData('text/plain', drag.id);
    e.originalEvent.dataTransfer.effectAllowed = 'copy';
  });

  $(document).on('mousedown', '.sticker-el', function (e) {
    if ($(e.target).closest('.el-remove').length) return;
    if (e.which !== 1) return;
    e.preventDefault();
    var profile = $(this).data('profile');
    var id = $(this).data('el-id');
    var el = findEl(profile, id);
    if (!el) return;
    activeProfile = profile;
    state[profile].selected = id;
    setSelectionUI(profile);
    var $c = $('#customCanvas_' + profile);
    var rect = $c[0].getBoundingClientRect();
    drag = {
      from: 'canvas',
      profile: profile,
      id: id,
      moved: false,
      ox: e.clientX - rect.left - el.x * MM,
      oy: e.clientY - rect.top - el.y * MM
    };
    $c.addClass('is-dragging');
  });

  $(document).on('dragover', '.sticker-canvas', function (e) {
    e.preventDefault();
    $(this).addClass('is-drop-target');
  });
  $(document).on('dragleave', '.sticker-canvas', function (e) {
    if (!this.contains(e.relatedTarget)) $(this).removeClass('is-drop-target');
  });
  $(document).on('drop', '.sticker-canvas', function (e) {
    e.preventDefault();
    $(this).removeClass('is-drop-target');
    var profile = $(this).data('profile');
    if (!drag || drag.from !== 'palette' || drag.profile !== profile) return;
    var rect = this.getBoundingClientRect();
    var opts = readOpts(profile);
    var x = Math.max(0, Math.min(opts.page_w - 10, (e.originalEvent.clientX - rect.left) / MM - 8));
    var y = Math.max(0, Math.min(opts.page_h - 8, (e.originalEvent.clientY - rect.top) / MM - 4));
    placeChip(profile, drag.id, drag.type, x, y);
    drag = null;
  });

  $(document).on('mousemove', function (e) {
    if (!drag || drag.from !== 'canvas') return;
    var profile = drag.profile;
    var opts = readOpts(profile);
    var $c = $('#customCanvas_' + profile);
    var rect = $c[0].getBoundingClientRect();
    var el = findEl(profile, drag.id);
    if (!el) return;
    var x = (e.clientX - rect.left - drag.ox) / MM;
    var y = (e.clientY - rect.top - drag.oy) / MM;
    el.x = snap(Math.max(0, Math.min(opts.page_w - 5, x)));
    el.y = snap(Math.max(0, Math.min(opts.page_h - 5, y)));
    drag.moved = true;
    $c.find('.sticker-el[data-el-id="' + drag.id + '"]').css({ left: (el.x * MM) + 'px', top: (el.y * MM) + 'px' });
    var $px = $('#props_' + profile + ' .sticker-el-x');
    var $py = $('#props_' + profile + ' .sticker-el-y');
    if ($px.length) $px.val(el.x);
    if ($py.length) $py.val(el.y);
  });

  $(document).on('mouseup', function () {
    if (!drag || drag.from !== 'canvas') return;
    var profile = drag.profile;
    $('#customCanvas_' + profile).removeClass('is-dragging');
    saveLayoutInput(profile);
    drag = null;
  });

  $(document).on('keydown', function (e) {
    var profile = activeProfile;
    if ($('.sticker-engine[data-profile="' + profile + '"]').val() !== 'custom') return;
    if (!$('#sticker-tab-' + profile).hasClass('active') && !$('#sticker-tab-' + profile).hasClass('show')) return;
    var tag = (e.target && e.target.tagName || '').toLowerCase();
    if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

    if (e.key === 'Escape') {
      state[profile].selected = null;
      setSelectionUI(profile);
      return;
    }
    var sel = state[profile].selected;
    if (!sel) return;
    var el = findEl(profile, sel);
    if (!el) return;
    var step = e.shiftKey ? 2 : SNAP;
    var opts = readOpts(profile);
    var moved = false;
    if (e.key === 'ArrowLeft') { el.x = snap(Math.max(0, el.x - step)); moved = true; }
    if (e.key === 'ArrowRight') { el.x = snap(Math.min(opts.page_w - 5, el.x + step)); moved = true; }
    if (e.key === 'ArrowUp') { el.y = snap(Math.max(0, el.y - step)); moved = true; }
    if (e.key === 'ArrowDown') { el.y = snap(Math.min(opts.page_h - 5, el.y + step)); moved = true; }
    if (e.key === 'Delete' || e.key === 'Backspace') {
      e.preventDefault();
      state[profile].layout = state[profile].layout.filter(function (x) { return x.id !== sel; });
      state[profile].selected = null;
      renderCanvas(profile);
      return;
    }
    if (moved) {
      e.preventDefault();
      $('#customCanvas_' + profile + ' .sticker-el[data-el-id="' + sel + '"]').css({ left: (el.x * MM) + 'px', top: (el.y * MM) + 'px' });
      $('#props_' + profile + ' .sticker-el-x').val(el.x);
      $('#props_' + profile + ' .sticker-el-y').val(el.y);
      saveLayoutInput(profile);
    }
  });

  $('#stickerSettingsForm').on('submit', function (e) {
    e.preventDefault();
    ['item', 'pcs'].forEach(function (p) {
      clampLayout(p);
      saveLayoutInput(p);
    });

    for (var i = 0; i < 2; i++) {
      var key = ['item', 'pcs'][i];
      if ($('.sticker-engine[data-profile="' + key + '"]').val() !== 'custom') continue;
      var hasFieldOrCode = state[key].layout.some(function (el) {
        return el.type === 'field' || el.type === 'code';
      });
      if (!hasFieldOrCode) {
        showNotification('Place at least one field or code on the ' + (key === 'item' ? 'Item' : 'PCS') + ' sticker', 'error');
        var tabBtn = document.querySelector('[data-bs-target="#sticker-tab-' + key + '"]');
        if (tabBtn && typeof bootstrap !== 'undefined') bootstrap.Tab.getOrCreateInstance(tabBtn).show();
        return;
      }
    }

    var $disabled = $(this).find(':disabled').prop('disabled', false);
    var fd = new FormData(this);
    $disabled.prop('disabled', true);

    var $btn = $('#saveStickerSettingsBtn');
    $btn.prop('disabled', true).text('Saving...');
    $.ajax({
      url: 'updateStickerSettings',
      method: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      headers: { 'X-CSRF-TOKEN': csrf() },
      dataType: 'json'
    }).done(function (res) {
      showNotification(res.msg || 'Saved', res.status === 200 ? 'success' : 'error');
      if (res.config) {
        ['item', 'pcs'].forEach(function (p) {
          if (res.config[p] && res.config[p].layout) {
            state[p].layout = res.config[p].layout;
            $('#' + p + '_layout_json').val(JSON.stringify(res.config[p].layout));
          }
        });
      }
    }).fail(function (xhr) {
      showNotification('Save failed (' + xhr.status + ')', 'error');
    }).always(function () {
      $btn.prop('disabled', false).text('Save settings');
      $('.sticker-engine').each(function () { syncEngine($(this).data('profile')); });
    });
  });
});
</script>
