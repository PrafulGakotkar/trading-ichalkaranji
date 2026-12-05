<?php

/**
 * Sticker customization for Item QR + PCS (roll) labels.
 * item profile → Item QR print (legacy 100×50 landscape).
 * pcs profile  → Roll / Item Sticker / purchase roll print (legacy 100×100).
 * Default engine = legacy → existing hardcoded print path stays unchanged.
 * Custom engine = drag/drop layout (mm positions) + editable field labels.
 */

if (!function_exists('stickerJsonPath')) {
    function stickerJsonPath(): string
    {
        return FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'sticker' . DIRECTORY_SEPARATOR . 'sticker_config.json';
    }
}

if (!function_exists('stickerConfigDir')) {
    function stickerConfigDir(): string
    {
        $dir = FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'sticker' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }
}

if (!function_exists('stickerFieldCatalog')) {
    function stickerFieldCatalog(): array
    {
        return [
            'roll_no' => 'Roll No',
            'item_code' => 'Item Code',
            'quantity' => 'Quantity',
            'quality' => 'Quality / Item Name',
            'colour' => 'Colour',
            'width' => 'Width',
            'gw' => 'Gross Weight',
            'nw' => 'Net Weight',
        ];
    }
}

if (!function_exists('stickerDefaultLabels')) {
    function stickerDefaultLabels(): array
    {
        return [
            'roll_no' => 'ROLL NO.',
            'item_code' => 'ITEM CODE',
            'quantity' => 'QUANTITY',
            'quality' => 'QUALITY',
            'colour' => 'COLOUR',
            'width' => 'WIDTH',
            'gw' => 'GW',
            'nw' => 'NW',
        ];
    }
}

if (!function_exists('stickerDefaultLayout')) {
    /**
     * Seed layout (mm from top-left) roughly matching the old sticker look.
     * Portrait (PCS/roll): QR top-right, fields below.
     * Landscape / short height (Item QR 100×50): QR left, fields right.
     */
    function stickerDefaultLayout(int $pageW = 100, int $pageH = 100): array
    {
        $labels = stickerDefaultLabels();

        // Item-style landscape (e.g. 100×50): QR on left, fields on right
        if ($pageW > $pageH && $pageH <= 60) {
            $codeW = min(32.0, max(22.0, $pageH - 10.0));
            $layout = [
                [
                    'id' => 'code',
                    'type' => 'code',
                    'x' => 2,
                    'y' => round(max(2, ($pageH - $codeW) / 2), 2),
                    'w' => round($codeW, 2),
                ],
            ];
            $fieldX = round($codeW + 6, 2);
            $fieldW = max(40, $pageW - $fieldX - 3);
            $y = 3.0;
            foreach (array_keys(stickerFieldCatalog()) as $key) {
                if ($y > $pageH - 5) {
                    break;
                }
                // Prefer core item fields on the short label; skip weights if tight
                if (in_array($key, ['gw', 'nw'], true) && $y > $pageH - 12) {
                    continue;
                }
                $layout[] = [
                    'id' => $key,
                    'type' => 'field',
                    'x' => $fieldX,
                    'y' => round($y, 2),
                    'w' => round($fieldW, 2),
                    'label' => $labels[$key] ?? strtoupper($key),
                ];
                $y += 5.5;
            }
            return $layout;
        }

        $codeW = 35;
        // Match legacy PCS look: QR top-right, fields stacked
        $layout = [
            [
                'id' => 'code',
                'type' => 'code',
                'x' => max(5, $pageW - $codeW - 4),
                'y' => 3,
                'w' => $codeW,
            ],
        ];
        $y = 40;
        foreach (array_keys(stickerFieldCatalog()) as $key) {
            $layout[] = [
                'id' => $key,
                'type' => 'field',
                'x' => 4,
                'y' => $y,
                'w' => max(40, $pageW - 10),
                'label' => $labels[$key] ?? strtoupper($key),
            ];
            $y += 6.5;
            if ($y > $pageH - 6) {
                break;
            }
        }
        return $layout;
    }
}

if (!function_exists('stickerNormalizeLayout')) {
    function stickerNormalizeLayout($layout, int $pageW = 100, int $pageH = 100, array $labels = []): array
    {
        if (is_string($layout)) {
            $decoded = json_decode($layout, true);
            $layout = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($layout) || $layout === []) {
            return stickerDefaultLayout($pageW, $pageH);
        }

        $catalog = stickerFieldCatalog();
        $defaultLabels = array_merge(stickerDefaultLabels(), $labels);
        $out = [];
        $seen = [];

        foreach ($layout as $el) {
            if (!is_array($el)) {
                continue;
            }
            $type = (string) ($el['type'] ?? '');
            $id = (string) ($el['id'] ?? '');
            if ($type === 'code') {
                $id = 'code';
            } elseif ($type === 'company') {
                $id = 'company';
            } elseif ($type === 'field') {
                if ($id === '' || !isset($catalog[$id])) {
                    continue;
                }
            } else {
                continue;
            }
            if (isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;

            $x = max(0, min($pageW - 5, (float) ($el['x'] ?? 4)));
            $y = max(0, min($pageH - 5, (float) ($el['y'] ?? 4)));
            $w = max(10, min($pageW, (float) ($el['w'] ?? ($type === 'code' ? 35 : 80))));

            $row = [
                'id' => $id,
                'type' => $type,
                'x' => round($x, 2),
                'y' => round($y, 2),
                'w' => round($w, 2),
            ];
            if ($type === 'field') {
                $label = trim((string) ($el['label'] ?? ($defaultLabels[$id] ?? strtoupper($id))));
                $row['label'] = $label !== '' ? $label : ($defaultLabels[$id] ?? strtoupper($id));
            }
            $out[] = $row;
        }

        if ($out === []) {
            return stickerDefaultLayout($pageW, $pageH);
        }
        return $out;
    }
}

if (!function_exists('stickerFieldsFromLayout')) {
    function stickerFieldsFromLayout(array $layout): array
    {
        $fields = [];
        foreach (array_keys(stickerFieldCatalog()) as $key) {
            $fields[$key] = false;
        }
        foreach ($layout as $el) {
            if (($el['type'] ?? '') === 'field' && isset($fields[$el['id'] ?? ''])) {
                $fields[$el['id']] = true;
            }
        }
        return $fields;
    }
}

if (!function_exists('stickerLabelsFromLayout')) {
    function stickerLabelsFromLayout(array $layout): array
    {
        $labels = stickerDefaultLabels();
        foreach ($layout as $el) {
            if (($el['type'] ?? '') === 'field' && !empty($el['id'])) {
                $lab = trim((string) ($el['label'] ?? ''));
                if ($lab !== '') {
                    $labels[$el['id']] = $lab;
                }
            }
        }
        return $labels;
    }
}

if (!function_exists('stickerDefaultProfile')) {
    /**
     * Defaults mirror today's hardcoded sticker layout.
     * item → printItemQRNData (100×50 landscape); pcs → printItemQr (100×100 portrait).
     */
    function stickerDefaultProfile(string $type = 'pcs'): array
    {
        $type = strtolower(trim($type));
        if ($type === 'item') {
            $pageW = 100;
            $pageH = 50;
            $fontSize = 9;
            $codeSize = 130;
        } else {
            $pageW = 100;
            $pageH = 100;
            $fontSize = 11;
            $codeSize = 140;
        }
        $layout = stickerDefaultLayout($pageW, $pageH);
        return [
            'engine' => 'legacy', // legacy | custom
            'code_type' => 'qr',  // qr | barcode
            'page_w' => $pageW,
            'page_h' => $pageH,
            'font_size' => $fontSize,
            'show_company' => false,
            'code_size' => $codeSize,
            'fields' => stickerFieldsFromLayout($layout),
            'labels' => stickerDefaultLabels(),
            'layout' => $layout,
        ];
    }
}

if (!function_exists('stickerDefaultConfig')) {
    function stickerDefaultConfig(): array
    {
        return [
            'item' => stickerDefaultProfile('item'),
            'pcs' => stickerDefaultProfile('pcs'),
            'updated_at' => '',
        ];
    }
}

if (!function_exists('stickerNormalizeProfile')) {
    function stickerNormalizeProfile(array $profile, string $type = 'pcs'): array
    {
        $defaults = stickerDefaultProfile($type);
        $merged = array_merge($defaults, $profile);
        $merged['engine'] = in_array(($merged['engine'] ?? ''), ['legacy', 'custom'], true)
            ? $merged['engine']
            : 'legacy';
        $merged['code_type'] = in_array(($merged['code_type'] ?? ''), ['qr', 'barcode'], true)
            ? $merged['code_type']
            : 'qr';
        $merged['page_w'] = max(40, min(200, (int) ($merged['page_w'] ?? 100)));
        $merged['page_h'] = max(40, min(200, (int) ($merged['page_h'] ?? 100)));
        $merged['font_size'] = max(7, min(18, (int) ($merged['font_size'] ?? 11)));
        $merged['code_size'] = max(60, min(220, (int) ($merged['code_size'] ?? 140)));

        $labels = stickerDefaultLabels();
        if (!empty($profile['labels']) && is_array($profile['labels'])) {
            foreach ($labels as $key => $defaultLabel) {
                $labels[$key] = trim((string) ($profile['labels'][$key] ?? $defaultLabel)) ?: $defaultLabel;
            }
        }
        $merged['labels'] = $labels;

        $layout = stickerNormalizeLayout(
            $profile['layout'] ?? ($merged['layout'] ?? []),
            $merged['page_w'],
            $merged['page_h'],
            $labels
        );
        $merged['layout'] = $layout;
        $merged['fields'] = stickerFieldsFromLayout($layout);
        $merged['show_company'] = false;
        foreach ($layout as $el) {
            if (($el['type'] ?? '') === 'company') {
                $merged['show_company'] = true;
                break;
            }
            if (($el['type'] ?? '') === 'field' && !empty($el['label']) && isset($labels[$el['id'] ?? ''])) {
                $merged['labels'][$el['id']] = $el['label'];
            }
        }
        // Sync labels from layout field elements
        $merged['labels'] = array_merge($merged['labels'], stickerLabelsFromLayout($layout));

        return $merged;
    }
}

if (!function_exists('stickerReadConfig')) {
    function stickerReadConfig(): array
    {
        $defaults = stickerDefaultConfig();
        $path = stickerJsonPath();
        if (!is_file($path)) {
            return $defaults;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }
        return [
            'item' => stickerNormalizeProfile($decoded['item'] ?? [], 'item'),
            'pcs' => stickerNormalizeProfile($decoded['pcs'] ?? [], 'pcs'),
            'updated_at' => (string) ($decoded['updated_at'] ?? ''),
        ];
    }
}

if (!function_exists('stickerGetProfile')) {
    function stickerGetProfile(string $type): array
    {
        $type = strtolower(trim($type));
        if (!in_array($type, ['item', 'pcs'], true)) {
            $type = 'pcs';
        }
        $cfg = stickerReadConfig();
        return $cfg[$type] ?? stickerDefaultProfile($type);
    }
}

if (!function_exists('stickerWriteConfig')) {
    function stickerWriteConfig(array $data): bool
    {
        stickerConfigDir();
        $payload = [
            'item' => stickerNormalizeProfile($data['item'] ?? [], 'item'),
            'pcs' => stickerNormalizeProfile($data['pcs'] ?? [], 'pcs'),
            'updated_at' => $data['updated_at'] ?? date('Y-m-d H:i:s'),
        ];
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return file_put_contents(stickerJsonPath(), $json . PHP_EOL) !== false;
    }
}
