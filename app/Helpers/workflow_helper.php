<?php

/**
 * Workflow / App Account settings: approvals + per-form field groups
 * (label, width, required, visible) for all transaction screens.
 */

if (!function_exists('workflowJsonPath')) {
    function workflowJsonPath(): string
    {
        return FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'settings' . DIRECTORY_SEPARATOR . 'workflow_settings.json';
    }
}

if (!function_exists('workflowConfigDir')) {
    function workflowConfigDir(): string
    {
        $dir = FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'settings' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }
}

if (!function_exists('workflowWidthOptions')) {
    function workflowWidthOptions(): array
    {
        return ['col-md-1', 'col-md-2', 'col-md-3', 'col-md-4', 'col-md-5', 'col-md-6', 'col-md-7', 'col-md-8', 'col-md-9', 'col-md-10', 'col-md-11', 'col-md-12'];
    }
}

if (!function_exists('workflowFieldDefaults')) {
    /** @return array{label:string,width:string,required:bool,visible:bool} */
    function workflowFieldDefaults(string $label, string $width = 'col-md-3', bool $required = true, bool $visible = true): array
    {
        return [
            'label'    => $label,
            'width'    => $width,
            'required' => $required,
            'visible'  => $visible,
        ];
    }
}

if (!function_exists('workflowFormCatalog')) {
    /**
     * All txn forms + seed field maps (id => defaults).
     *
     * @return array<string, array{title:string,approval?:bool,fields:array<string,array>}>
     */
    function workflowFormCatalog(): array
    {
        return [
            'po' => [
                'title' => 'Purchase Order',
                'approval' => true,
                'fields' => [
                    'poi_tnx_type'  => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'poi_po_no'     => workflowFieldDefaults('PO No', 'col-md-2', true),
                    'poi_date'      => workflowFieldDefaults('PO Date', 'col-md-2', true),
                    'poi_supplier'  => workflowFieldDefaults('Supplier', 'col-md-3', true),
                    'poi_agent'     => workflowFieldDefaults('Agent', 'col-md-3', false),
                    'poi_pay_term'  => workflowFieldDefaults('Pay Term', 'col-md-2', true),
                    'poi_term_days' => workflowFieldDefaults('Term Days', 'col-md-2', false),
                    'poi_trans_on'  => workflowFieldDefaults('Transportation On', 'col-md-2', true),
                    'poi_trans_by'  => workflowFieldDefaults('Transporter', 'col-md-3', true),
                    'poi_trans_mode'=> workflowFieldDefaults('Mode of Transport', 'col-md-3', false),
                    'poi_remark'    => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
            'purchase' => [
                'title' => 'Purchase Entry',
                'approval' => true,
                'fields' => [
                    'inw_tnx_type'  => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'inw_no'        => workflowFieldDefaults('Purchase No', 'col-md-3', true),
                    'inw_date'      => workflowFieldDefaults('Purchase Date', 'col-md-2', true),
                    'inw_ref_doc'   => workflowFieldDefaults('Invoice / Challan No', 'col-md-3', true),
                    'inw_ref_date'  => workflowFieldDefaults('Invoice / Challan Date', 'col-md-2', true),
                    'inw_supplier'  => workflowFieldDefaults('Supplier', 'col-md-4', true),
                    'inw_agent'     => workflowFieldDefaults('Agent', 'col-md-4', false),
                    'inw_agent_per' => workflowFieldDefaults('Agent %', 'col-md-1', false),
                    'inw_agent_amt' => workflowFieldDefaults('Agent Amount', 'col-md-2', false),
                    'inw_pay_term'  => workflowFieldDefaults('Pay Term', 'col-md-1', true),
                    'inw_term_days' => workflowFieldDefaults('Term Days', 'col-md-1', false),
                    'inw_ref_po'    => workflowFieldDefaults('Against PO', 'col-md-2', false),
                    'inw_trans_on'  => workflowFieldDefaults('Transportation On', 'col-md-2', true),
                    'inw_trans_by'  => workflowFieldDefaults('Transporter', 'col-md-2', true),
                    'inw_trans_mode'=> workflowFieldDefaults('Mode of Transport', 'col-md-2', true),
                    'inw_remark'    => workflowFieldDefaults('Remark', 'col-md-4', false),
                    'init_article_id' => workflowFieldDefaults('Article', 'col-md-3', true),
                    'init_shade_id'    => workflowFieldDefaults('Shade', 'col-md-2', false),
                    'init_qty'         => workflowFieldDefaults('Qty', 'col-md-2', true),
                    'init_rate'        => workflowFieldDefaults('Rate', 'col-md-2', true),
                ],
            ],
            'purchaseShort' => [
                'title' => 'Purchase Short',
                'fields' => [
                    'invoice_no'       => workflowFieldDefaults('Invoice No', 'col-md-3', true),
                    'invoice_date'     => workflowFieldDefaults('Invoice Date', 'col-md-2', true),
                    'debit_amount'     => workflowFieldDefaults('Debit Amount', 'col-md-2', true),
                    'inw_supplier_name'=> workflowFieldDefaults('Supplier', 'col-md-3', false),
                ],
            ],
            'purchaseReturn' => [
                'title' => 'Purchase Return',
                'fields' => [
                    'pri_tnx_type' => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'pri_no'       => workflowFieldDefaults('Return No', 'col-md-2', true),
                    'pri_date'     => workflowFieldDefaults('Date', 'col-md-2', true),
                    'pri_supplier' => workflowFieldDefaults('Supplier', 'col-md-3', true),
                    'pri_trans_by' => workflowFieldDefaults('Transporter', 'col-md-3', true),
                    'pri_remark'   => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
            'quotation' => [
                'title' => 'Quotation',
                'fields' => [
                    'qoui_tnx_type'  => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'qoui_quot_no'   => workflowFieldDefaults('Quotation No', 'col-md-2', true),
                    'qoui_date'      => workflowFieldDefaults('Date', 'col-md-2', true),
                    'qoui_supplier'  => workflowFieldDefaults('Customer', 'col-md-3', true),
                    'qoui_agent'     => workflowFieldDefaults('Agent', 'col-md-3', false),
                    'qoui_pay_term'  => workflowFieldDefaults('Pay Term', 'col-md-2', true),
                    'qoui_trans_by'  => workflowFieldDefaults('Transporter', 'col-md-3', true),
                    'qoui_remark'    => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
            'proforma' => [
                'title' => 'Proforma Invoice',
                'fields' => [
                    'profo_tnx_type' => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'profo_no'       => workflowFieldDefaults('Proforma No', 'col-md-2', true),
                    'profo_date'     => workflowFieldDefaults('Date', 'col-md-2', true),
                    'profo_supplier' => workflowFieldDefaults('Customer', 'col-md-3', true),
                    'profo_agent'    => workflowFieldDefaults('Agent', 'col-md-3', false),
                    'profo_pay_term' => workflowFieldDefaults('Pay Term', 'col-md-2', true),
                    'profo_trans_by' => workflowFieldDefaults('Transporter', 'col-md-3', true),
                    'profo_remark'   => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
            'deliveryChallan' => [
                'title' => 'Delivery Challan',
                'fields' => [
                    'dci_tnx_type'   => workflowFieldDefaults('Tnx Type', 'col-md-3', true),
                    'dci_challan_no' => workflowFieldDefaults('Challan No', 'col-md-3', true),
                    'dci_date'       => workflowFieldDefaults('Challan Date', 'col-md-3', true),
                    'dci_vehicle_no' => workflowFieldDefaults('Vehicle No', 'col-md-3', false),
                ],
            ],
            'salesReturn' => [
                'title' => 'Sales Return',
                'fields' => [
                    'sri_tnx_type' => workflowFieldDefaults('Transaction Format', 'col-md-2', true),
                    'sri_no'       => workflowFieldDefaults('Return No', 'col-md-2', true),
                    'sri_date'     => workflowFieldDefaults('Date', 'col-md-2', true),
                    'sri_customer' => workflowFieldDefaults('Customer', 'col-md-3', true),
                    'sri_remark'   => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
            'scanCartPi' => [
                'title' => 'Scan Cart PI',
                'fields' => [
                    'profo_supplier' => workflowFieldDefaults('Customer', 'col-md-4', true),
                    'profo_date'     => workflowFieldDefaults('Date', 'col-md-2', true),
                    'profo_pay_term' => workflowFieldDefaults('Pay Term', 'col-md-2', true),
                    'profo_remark'   => workflowFieldDefaults('Remark', 'col-md-4', false),
                ],
            ],
        ];
    }
}

if (!function_exists('workflowDefaultSettings')) {
    function workflowDefaultSettings(): array
    {
        $out = [];
        foreach (workflowFormCatalog() as $key => $meta) {
            $entry = ['fields' => $meta['fields'] ?? []];
            if (!empty($meta['approval'])) {
                $entry['approvalRequired'] = true;
            }
            $out[$key] = $entry;
        }
        return $out;
    }
}

if (!function_exists('workflowNormalizeField')) {
    function workflowNormalizeField(array $field, array $fallback): array
    {
        $widths = workflowWidthOptions();
        $width = (string) ($field['width'] ?? $fallback['width'] ?? 'col-md-3');
        if (!in_array($width, $widths, true)) {
            $width = $fallback['width'] ?? 'col-md-3';
        }
        return [
            'label'    => trim((string) ($field['label'] ?? $fallback['label'] ?? 'Field')) ?: ($fallback['label'] ?? 'Field'),
            'width'    => $width,
            'required' => !empty($field['required']),
            'visible'  => array_key_exists('visible', $field) ? !empty($field['visible']) : true,
        ];
    }
}

if (!function_exists('workflowMergeSettings')) {
    function workflowMergeSettings(?array $stored): array
    {
        $defaults = workflowDefaultSettings();
        $catalog = workflowFormCatalog();
        $stored = is_array($stored) ? $stored : [];
        $merged = [];

        foreach ($defaults as $formKey => $defForm) {
            $src = is_array($stored[$formKey] ?? null) ? $stored[$formKey] : [];
            $fields = [];
            $defFields = $defForm['fields'] ?? [];
            $srcFields = is_array($src['fields'] ?? null) ? $src['fields'] : [];
            foreach ($defFields as $fid => $fdef) {
                $fields[$fid] = workflowNormalizeField(
                    is_array($srcFields[$fid] ?? null) ? $srcFields[$fid] : [],
                    $fdef
                );
            }
            // Keep unknown custom field keys from stored file
            foreach ($srcFields as $fid => $fraw) {
                if (isset($fields[$fid]) || !is_array($fraw)) {
                    continue;
                }
                $fields[$fid] = workflowNormalizeField($fraw, workflowFieldDefaults($fid));
            }
            $entry = ['fields' => $fields];
            if (!empty($catalog[$formKey]['approval'])) {
                $entry['approvalRequired'] = array_key_exists('approvalRequired', $src)
                    ? !empty($src['approvalRequired'])
                    : !empty($defForm['approvalRequired']);
            }
            $merged[$formKey] = $entry;
        }

        return $merged;
    }
}

if (!function_exists('workflowReadSettings')) {
    function workflowReadSettings(bool $refresh = false): array
    {
        static $cache = null;
        if ($refresh) {
            $cache = null;
        }
        if ($cache !== null) {
            return $cache;
        }
        $path = workflowJsonPath();
        $stored = [];
        if (is_file($path)) {
            $raw = file_get_contents($path);
            $decoded = json_decode($raw ?: '', true);
            if (is_array($decoded)) {
                $stored = $decoded;
            }
        }
        $cache = workflowMergeSettings($stored);
        return $cache;
    }
}

if (!function_exists('workflowWriteSettings')) {
    function workflowWriteSettings(array $data): bool
    {
        workflowConfigDir();
        $merged = workflowMergeSettings($data);
        $json = json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $ok = file_put_contents(workflowJsonPath(), $json) !== false;
        if ($ok) {
            workflowReadSettings(true);
        }
        return $ok;
    }
}

if (!function_exists('workflowPoApprovalRequired')) {
    function workflowPoApprovalRequired(): bool
    {
        $s = workflowReadSettings();
        return !empty($s['po']['approvalRequired']);
    }
}

if (!function_exists('workflowPurchaseApprovalRequired')) {
    function workflowPurchaseApprovalRequired(): bool
    {
        $s = workflowReadSettings();
        return !empty($s['purchase']['approvalRequired']);
    }
}
