<?php

if (!function_exists('itemArticleSettingsPath')) {
    function itemArticleSettingsPath(): string
    {
        return FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'settings' . DIRECTORY_SEPARATOR . 'item_article_settings.json';
    }
}

if (!function_exists('itemArticleSettingsDefaults')) {
    function itemArticleSettingsDefaults(): array
    {
        return [
            'mode'       => 'auto', // auto | manual
            'prefix'     => 'ST/',
            'updated_at' => '',
        ];
    }
}

if (!function_exists('itemArticleReadSettings')) {
    function itemArticleReadSettings(): array
    {
        $defaults = itemArticleSettingsDefaults();
        $path = itemArticleSettingsPath();
        if (!is_file($path)) {
            return $defaults;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }
        $merged = array_merge($defaults, $decoded);
        if (!in_array($merged['mode'], ['auto', 'manual'], true)) {
            $merged['mode'] = 'auto';
        }
        if ($merged['prefix'] === '' || $merged['prefix'] === null) {
            $merged['prefix'] = 'ST/';
        }
        return $merged;
    }
}

if (!function_exists('itemArticleWriteSettings')) {
    function itemArticleWriteSettings(array $settings): bool
    {
        $path = itemArticleSettingsPath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $payload = array_merge(itemArticleSettingsDefaults(), $settings);
        $payload['updated_at'] = date('Y-m-d H:i:s');
        return file_put_contents($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
    }
}

/**
 * Prefer stored item_code; fallback ST/{item_id} (mirrors JS itemCodeDisplay).
 *
 * @param object|array|int|string|null $itemOrId
 * @param int|string|null              $maybeId  unused except for API parity with JS
 */
if (!function_exists('itemCodeDisplay')) {
    function itemCodeDisplay($itemOrId, $maybeId = null): string
    {
        if (is_object($itemOrId) || is_array($itemOrId)) {
            $row = (array) $itemOrId;
            $code = trim((string) ($row['item_code'] ?? ''));
            if ($code !== '') {
                return $code;
            }
            $id = $row['item_id'] ?? '';
            return $id === '' || $id === null ? '' : ('ST/' . $id);
        }
        if ($maybeId !== null && trim((string) $itemOrId) !== '') {
            return (string) $itemOrId;
        }
        if ($itemOrId === null || $itemOrId === '') {
            return '';
        }
        return 'ST/' . $itemOrId;
    }
}

/**
 * Resolve scanner / manual input to mst_items.item_id.
 * Accepts: item_code, ST/123, ST123, or plain numeric id.
 */
if (!function_exists('itemQrResolveToItemId')) {
    function itemQrResolveToItemId(string $raw): ?int
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }

        $db = \Config\Database::connect();

        // Prefer exact item_code (article + shades may share code — prefer parent/standalone).
        $byCode = $db->table('mst_items')
            ->where('item_code', $raw)
            ->where('item_status', 1)
            ->orderBy('item_parent_id', 'ASC')
            ->orderBy('item_id', 'ASC')
            ->get()
            ->getResult();
        if (!empty($byCode)) {
            foreach ($byCode as $row) {
                if (empty($row->item_parent_id) || (int) $row->item_parent_id === 0) {
                    return (int) $row->item_id;
                }
            }
            return (int) $byCode[0]->item_id;
        }

        if (preg_match('/^ST\/?(\d+)$/i', $raw, $m)) {
            return (int) $m[1];
        }

        if (ctype_digit($raw)) {
            return (int) $raw;
        }

        return null;
    }
}

/**
 * Validate one or more material ids for stock/txn writes.
 * Primary alone OK; primary with shades must use a shade child.
 *
 * @param array|int|string|null $ids
 * @return string|null First error message, or null if all ok
 */
if (!function_exists('assertStockMatIds')) {
    function assertStockMatIds($ids): ?string
    {
        if (!is_array($ids)) {
            $ids = [$ids];
        }
        $ids = array_values(array_filter($ids, static function ($id) {
            return !($id === null || $id === '' || $id === false);
        }));
        if ($ids === []) {
            return null;
        }
        $model = new \App\Models\Master\MasterModal();
        foreach ($ids as $id) {
            $resolved = $model->resolveStockMatId($id);
            if (!$resolved['ok']) {
                return $resolved['msg'] ?: 'Invalid article / shade selection';
            }
        }
        return null;
    }
}

/**
 * Resolve a single mat id; returns ['ok'=>bool,'mat_id'=>?int,'msg'=>string].
 */
if (!function_exists('resolveStockMatIdResult')) {
    function resolveStockMatIdResult($matId): array
    {
        $model = new \App\Models\Master\MasterModal();
        return $model->resolveStockMatId($matId);
    }
}

/**
 * Build <option>/<optgroup> HTML for item selects: primaries as groups, shades under them.
 *
 * @param iterable $items
 */
if (!function_exists('itemArticleOptgroupHtml')) {
    function itemArticleOptgroupHtml($items, $selectedId = null): string
    {
        $parents = [];
        $shadesByParent = [];
        $standalone = [];
        foreach ($items as $item) {
            $row = is_array($item) ? (object) $item : $item;
            $pid = $row->item_parent_id ?? null;
            if (empty($pid) || (int) $pid === 0) {
                $parents[(int) $row->item_id] = $row;
            } else {
                $shadesByParent[(int) $pid][] = $row;
            }
        }
        $html = '<option value="">Select Item</option>';
        foreach ($parents as $parentId => $parent) {
            $kids = $shadesByParent[$parentId] ?? [];
            $pLabel = esc(itemCodeDisplay($parent) . ' — ' . ($parent->item_name ?? '') . ' (Primary)');
            if (empty($kids)) {
                $sel = ((string) $selectedId === (string) $parentId) ? ' selected' : '';
                $html .= '<option value="' . (int) $parentId . '"' . $sel . '>' . $pLabel . '</option>';
                continue;
            }
            $html .= '<optgroup label="' . $pLabel . '">';
            // Allow selecting primary for family print (Item Sticker expands family)
            $sel = ((string) $selectedId === (string) $parentId) ? ' selected' : '';
            $html .= '<option value="' . (int) $parentId . '"' . $sel . '>' . esc(itemCodeDisplay($parent) . ' — All shades') . '</option>';
            foreach ($kids as $shade) {
                $sLabel = itemCodeDisplay($shade) . ' — ' . ($shade->item_color ?: 'Shade') . (!empty($shade->item_name) ? ' / ' . $shade->item_name : '');
                $sel = ((string) $selectedId === (string) $shade->item_id) ? ' selected' : '';
                $html .= '<option value="' . (int) $shade->item_id . '"' . $sel . '>' . esc($sLabel) . '</option>';
            }
            $html .= '</optgroup>';
        }
        // Orphan shades (parent missing from list)
        foreach ($shadesByParent as $parentId => $kids) {
            if (isset($parents[$parentId])) {
                continue;
            }
            foreach ($kids as $shade) {
                $sLabel = itemCodeDisplay($shade) . ' — ' . ($shade->item_color ?: 'Shade');
                $sel = ((string) $selectedId === (string) $shade->item_id) ? ' selected' : '';
                $html .= '<option value="' . (int) $shade->item_id . '"' . $sel . '>' . esc($sLabel) . '</option>';
            }
        }
        return $html;
    }
}
