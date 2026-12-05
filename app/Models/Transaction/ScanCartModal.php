<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class ScanCartModal extends CommonModal
{
    /**
     * Ensure pi_scan_cart + pi_scan_cart_roll tables exist.
     */
    public function ensureScanCartSchema(): array
    {
        $created = [];

        if (!$this->db->tableExists('pi_scan_cart')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS `pi_scan_cart` (
                `cart_id` INT(11) NOT NULL AUTO_INCREMENT,
                `shop_id` INT(11) NOT NULL,
                `user_id` INT(11) NOT NULL,
                `profo_tnx_type` INT(11) DEFAULT NULL,
                `profo_date` DATE DEFAULT NULL,
                `profo_ref_doc` VARCHAR(255) DEFAULT NULL,
                `profo_ref_date` DATE DEFAULT NULL,
                `profo_supplier` INT(11) DEFAULT NULL,
                `profo_delivery` INT(11) DEFAULT NULL,
                `profo_agent` INT(11) DEFAULT NULL,
                `profo_pay_term` INT(11) DEFAULT 1,
                `profo_term_days` INT(11) DEFAULT NULL,
                `profo_trans_on` INT(11) DEFAULT 1,
                `profo_trans_by` INT(11) DEFAULT NULL,
                `profo_trans_mode` INT(11) DEFAULT NULL,
                `profo_remark` VARCHAR(500) DEFAULT NULL,
                `profo_discount_per` DECIMAL(12,2) DEFAULT 0,
                `profo_discount_amt` DECIMAL(12,2) DEFAULT 0,
                `profo_gst_per` INT(11) DEFAULT 0,
                `profo_frieght` DECIMAL(12,2) DEFAULT 0,
                `profo_additional` DECIMAL(12,2) DEFAULT 0,
                `profo_round_status` TINYINT(1) DEFAULT 0,
                `status` VARCHAR(20) NOT NULL DEFAULT 'open',
                `profo_id` INT(11) DEFAULT NULL,
                `created_at` DATETIME DEFAULT NULL,
                `updated_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`cart_id`),
                KEY `idx_cart_user_shop_status` (`user_id`, `shop_id`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Scan-to-cart PI draft header'");
            $created[] = 'pi_scan_cart created';
        }

        if (!$this->db->tableExists('pi_scan_cart_roll')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS `pi_scan_cart_roll` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `cart_id` INT(11) NOT NULL,
                `roll_id` INT(11) NOT NULL,
                `item_id` INT(11) NOT NULL,
                `qty` DECIMAL(14,3) DEFAULT 0,
                `unit` INT(11) DEFAULT NULL,
                `rate` DECIMAL(14,2) DEFAULT NULL,
                `scanned_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_cart_roll` (`cart_id`, `roll_id`),
                KEY `idx_cart_item` (`cart_id`, `item_id`),
                KEY `idx_roll_id` (`roll_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Scan-to-cart PI draft rolls'");
            $created[] = 'pi_scan_cart_roll created';
        }

        return $created;
    }

    public function createOpenCart(int $shopId, int $userId): object
    {
        $this->ensureScanCartSchema();
        $now = date('Y-m-d H:i:s');
        $cartId = $this->saveTableData([
            'shop_id' => $shopId,
            'user_id' => $userId,
            'profo_date' => date('Y-m-d'),
            'profo_pay_term' => 1,
            'profo_trans_on' => 1,
            'status' => 'open',
            'created_at' => $now,
            'updated_at' => $now,
        ], 'pi_scan_cart');

        return $this->db->table('pi_scan_cart')->where('cart_id', $cartId)->get()->getRow();
    }

    public function getOrCreateOpenCart(int $shopId, int $userId): object
    {
        $this->ensureScanCartSchema();
        $cart = $this->db->table('pi_scan_cart')
            ->where(['shop_id' => $shopId, 'user_id' => $userId, 'status' => 'open'])
            ->orderBy('cart_id', 'DESC')
            ->get()
            ->getRow();

        if ($cart) {
            return $cart;
        }

        return $this->createOpenCart($shopId, $userId);
    }

    public function getCartById(int $cartId)
    {
        return $this->db->table('pi_scan_cart')->where('cart_id', $cartId)->get()->getRow();
    }

    /**
     * Open scan carts for hub list (optionally scoped to user).
     */
    public function listOpenCarts(int $shopId, ?int $userId = null, int $limit = 50): array
    {
        $this->ensureScanCartSchema();
        $builder = $this->db->table('pi_scan_cart as c')
            ->select('c.cart_id, c.shop_id, c.user_id, c.profo_date, c.profo_supplier, c.profo_delivery,
                c.updated_at, c.created_at, c.status,
                cust.leg_name as clientName,
                del.leg_name as deliverName,
                u.userFirstName as userName,
                COUNT(r.id) as pcsCount,
                COALESCE(SUM(r.qty), 0) as qtyTotal')
            ->join('tbl_ledger as cust', 'cust.leg_id = c.profo_supplier', 'left')
            ->join('tbl_ledger as del', 'del.leg_id = c.profo_delivery', 'left')
            ->join('user_tblregistration as u', 'u.userId = c.user_id', 'left')
            ->join('pi_scan_cart_roll as r', 'r.cart_id = c.cart_id', 'left')
            ->where('c.shop_id', $shopId)
            ->where('c.status', 'open')
            ->groupBy('c.cart_id')
            ->orderBy('c.updated_at', 'DESC')
            ->limit($limit);

        if ($userId && $userId > 0) {
            $builder->where('c.user_id', $userId);
        }

        return $builder->get()->getResult();
    }

    /**
     * Pending PIs relevant to scan / DC workflow (new, submitted, resend).
     */
    public function listPendingProformaDc(int $shopId, int $limit = 80): array
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.profo_id, a.profo_no, a.profo_date, a.profo_status,
                b.profo_total, c.leg_name as clientName, d.leg_name as agentName,
                e.userFirstName as addedName,
                COUNT(DISTINCT g.pirm_id) as pcsCount')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.profo_added_by = e.userId', 'left')
            ->join('proforma_item_roll_map as g', 'a.profo_id = g.pirm_inw_id', 'left')
            ->where('a.profo_shop_id', $shopId)
            ->whereIn('a.profo_status', [0, 1, 2])
            ->groupBy('a.profo_id')
            ->orderBy('a.profo_id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    }

    public function getCartRolls(int $cartId): array
    {
        return $this->db->table('pi_scan_cart_roll as c')
            ->select('c.*, r.roll_no, r.roll_qty, r.roll_status, r.roll_location, r.roll_net_wt, r.roll_gross_wt,
                r.roll_shop, i.item_id, i.item_code, i.item_name, i.item_color, i.item_pattern, i.item_width,
                i.item_weight, i.item_selling_price, i.item_unit, u.uni_code, u.uni_name,
                GROUP_CONCAT(img.item_img SEPARATOR ",") as item_imgs')
            ->join('tbl_roll_stock as r', 'r.roll_id = c.roll_id', 'left')
            ->join('mst_items as i', 'i.item_id = c.item_id', 'left')
            ->join('mst_units as u', 'u.munId = c.unit', 'left')
            ->join('item_imgs as img', 'i.item_id = img.item_img_id', 'left')
            ->where('c.cart_id', $cartId)
            ->groupBy('c.id')
            ->orderBy('c.id', 'ASC')
            ->get()
            ->getResult();
    }

    public function updateCartHeader(int $cartId, array $header): bool
    {
        $cart = $this->getCartById($cartId);
        if (!$cart || $cart->status !== 'open') {
            return false;
        }
        $header = $this->sanitizeCartHeaderFields($header);
        $header['updated_at'] = date('Y-m-d H:i:s');
        $this->updateTableData('pi_scan_cart', ['cart_id' => $cartId], $header);
        return true;
    }

    /**
     * Empty strings break MySQL DATE/INT columns — normalize to null.
     */
    public function sanitizeCartHeaderFields(array $header): array
    {
        $nullable = [
            'profo_tnx_type', 'profo_date', 'profo_ref_doc', 'profo_ref_date',
            'profo_supplier', 'profo_delivery', 'profo_agent', 'profo_term_days',
            'profo_trans_by', 'profo_trans_mode', 'profo_remark',
        ];
        foreach ($nullable as $key) {
            if (!array_key_exists($key, $header)) {
                continue;
            }
            if ($header[$key] === '' || $header[$key] === false) {
                $header[$key] = null;
            }
        }
        return $header;
    }

    /**
     * Find roll by roll_no for shop. Returns row or null.
     */
    public function findRollForScan(string $rollNo, int $shopId)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*, i.item_id, i.item_code, i.item_name, i.item_color, i.item_pattern, i.item_width,
                i.item_weight, i.item_selling_price, i.item_unit, u.uni_code, u.uni_name,
                GROUP_CONCAT(img.item_img SEPARATOR ",") as item_imgs, supplier.leg_name as supplierName')
            ->join('mst_items as i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as u', 'u.munId = a.roll_unit', 'left')
            ->join('item_imgs as img', 'i.item_id = img.item_img_id', 'left')
            ->join('tbl_ledger as supplier', 'a.roll_supplier = supplier.leg_id', 'left')
            ->where('a.roll_no', $rollNo)
            ->where('a.roll_shop', $shopId)
            ->groupBy('a.roll_id')
            ->get()
            ->getRow();
    }

    public function isRollInCart(int $cartId, int $rollId): bool
    {
        return $this->db->table('pi_scan_cart_roll')
            ->where(['cart_id' => $cartId, 'roll_id' => $rollId])
            ->countAllResults() > 0;
    }

    public function isRollInOtherOpenCart(int $rollId, int $excludeCartId = 0): bool
    {
        $builder = $this->db->table('pi_scan_cart_roll as r')
            ->join('pi_scan_cart as c', 'c.cart_id = r.cart_id', 'inner')
            ->where('r.roll_id', $rollId)
            ->where('c.status', 'open');
        if ($excludeCartId > 0) {
            $builder->where('c.cart_id !=', $excludeCartId);
        }
        return $builder->countAllResults() > 0;
    }

    public function isRollMappedToActivePi(int $rollId): bool
    {
        return $this->db->table('proforma_item_roll_map as pim')
            ->join('proforma_invoice_level as pi', 'pi.profo_id = pim.pirm_inw_id', 'inner')
            ->where('pim.pirm_roll_id', $rollId)
            ->where('pi.profo_status <=', 3)
            ->countAllResults() > 0;
    }

    /**
     * Validate + hold + add roll to cart.
     * @return array{status:int,msg:string,roll?:object}
     */
    public function addRollToCart(int $cartId, string $rollNo, int $shopId): array
    {
        $this->ensureScanCartSchema();
        $cart = $this->getCartById($cartId);
        if (!$cart || $cart->status !== 'open') {
            return ['status' => 400, 'msg' => 'Cart is not open'];
        }
        if ((int) $cart->shop_id !== $shopId) {
            return ['status' => 400, 'msg' => 'Cart shop mismatch'];
        }

        $roll = $this->findRollForScan(trim($rollNo), $shopId);
        if (!$roll || empty($roll->roll_id)) {
            return ['status' => 404, 'msg' => 'Roll not found in this shop'];
        }

        if ((int) $roll->roll_status !== 1) {
            $label = statusMap[(int) $roll->roll_status] ?? 'Unavailable';
            return ['status' => 400, 'msg' => 'Roll is not available (' . $label . ')'];
        }

        if ($this->isRollInCart($cartId, (int) $roll->roll_id)) {
            return ['status' => 400, 'msg' => 'Roll already in this cart'];
        }

        if ($this->isRollInOtherOpenCart((int) $roll->roll_id, $cartId)) {
            return ['status' => 400, 'msg' => 'Roll is already in another open scan cart'];
        }

        if ($this->isRollMappedToActivePi((int) $roll->roll_id)) {
            return ['status' => 400, 'msg' => 'Roll is already mapped to an active Proforma'];
        }

        $this->db->transStart();
        $this->db->table('tbl_roll_stock')
            ->where('roll_id', $roll->roll_id)
            ->where('roll_status', 1)
            ->update(['roll_status' => 2]);

        if ($this->db->affectedRows() < 1) {
            $this->db->transComplete();
            return ['status' => 400, 'msg' => 'Could not hold roll (status changed)'];
        }

        $this->saveTableData([
            'cart_id' => $cartId,
            'roll_id' => $roll->roll_id,
            'item_id' => $roll->roll_mat_id,
            'qty' => $roll->roll_qty,
            'unit' => $roll->roll_unit,
            'rate' => $roll->item_selling_price ?? null,
            'scanned_at' => date('Y-m-d H:i:s'),
        ], 'pi_scan_cart_roll');

        $this->updateTableData('pi_scan_cart', ['cart_id' => $cartId], ['updated_at' => date('Y-m-d H:i:s')]);
        $this->db->transComplete();

        if (!$this->db->transStatus()) {
            return ['status' => 500, 'msg' => 'Failed to add roll to cart'];
        }

        $roll->roll_status = 2;
        return ['status' => 200, 'msg' => 'Roll added to cart', 'roll' => $roll];
    }

    /**
     * Remove roll from cart and release Hold if safe.
     */
    public function removeRollFromCart(int $cartId, int $rollId): array
    {
        $cart = $this->getCartById($cartId);
        if (!$cart || $cart->status !== 'open') {
            return ['status' => 400, 'msg' => 'Cart is not open'];
        }

        $row = $this->db->table('pi_scan_cart_roll')
            ->where(['cart_id' => $cartId, 'roll_id' => $rollId])
            ->get()
            ->getRow();
        if (!$row) {
            return ['status' => 404, 'msg' => 'Roll not in cart'];
        }

        $this->db->transStart();
        $this->db->table('pi_scan_cart_roll')->where('id', $row->id)->delete();
        $this->releaseRollHoldIfSafe((int) $rollId, $cartId);
        $this->updateTableData('pi_scan_cart', ['cart_id' => $cartId], ['updated_at' => date('Y-m-d H:i:s')]);
        $this->db->transComplete();

        return ['status' => 200, 'msg' => 'Roll removed from cart'];
    }

    /**
     * Release Hold back to In Stock when not in another open cart or active PI.
     */
    public function releaseRollHoldIfSafe(int $rollId, int $excludeCartId = 0): void
    {
        if ($this->isRollInOtherOpenCart($rollId, $excludeCartId)) {
            return;
        }
        if ($this->isRollMappedToActivePi($rollId)) {
            return;
        }
        $this->db->table('tbl_roll_stock')
            ->where('roll_id', $rollId)
            ->where('roll_status', 2)
            ->update(['roll_status' => 1]);
    }

    public function cancelCart(int $cartId): array
    {
        $cart = $this->getCartById($cartId);
        if (!$cart || $cart->status !== 'open') {
            return ['status' => 400, 'msg' => 'Cart is not open'];
        }

        $rolls = $this->db->table('pi_scan_cart_roll')->where('cart_id', $cartId)->get()->getResult();
        $this->db->transStart();
        foreach ($rolls as $roll) {
            $this->db->table('pi_scan_cart_roll')->where('id', $roll->id)->delete();
            $this->releaseRollHoldIfSafe((int) $roll->roll_id, $cartId);
        }
        $this->updateTableData('pi_scan_cart', ['cart_id' => $cartId], [
            'status' => 'cancelled',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->transComplete();

        return ['status' => 200, 'msg' => 'Cart cancelled'];
    }

    /**
     * Update per-item rates on cart rolls (applied to all rolls of that item).
     * @param array<int,float> $ratesByItemId
     */
    public function applyItemRates(int $cartId, array $ratesByItemId): void
    {
        foreach ($ratesByItemId as $itemId => $rate) {
            $this->db->table('pi_scan_cart_roll')
                ->where('cart_id', $cartId)
                ->where('item_id', (int) $itemId)
                ->update(['rate' => (float) $rate]);
        }
    }

    /**
     * Group cart rolls by item for review UI.
     */
    public function getCartGroupedByItem(int $cartId): array
    {
        $rolls = $this->getCartRolls($cartId);
        $groups = [];
        foreach ($rolls as $roll) {
            $itemId = (int) $roll->item_id;
            if (!isset($groups[$itemId])) {
                $groups[$itemId] = [
                    'item_id' => $itemId,
                    'item_code' => $roll->item_code,
                    'item_name' => $roll->item_name,
                    'item_color' => $roll->item_color,
                    'unit' => $roll->unit,
                    'uni_code' => $roll->uni_code,
                    'rate' => $roll->rate !== null && $roll->rate !== ''
                        ? (float) $roll->rate
                        : (float) ($roll->item_selling_price ?? 0),
                    'pcs' => 0,
                    'qty' => 0,
                    'rolls' => [],
                ];
            }
            $groups[$itemId]['pcs']++;
            $groups[$itemId]['qty'] += (float) $roll->qty;
            $groups[$itemId]['rolls'][] = $roll;
        }
        return array_values($groups);
    }

    /**
     * Confirm cart → create Proforma with one item line per material.
     * Rolls stay on Hold; mapped via proforma_item_roll_map.
     *
     * @return array{status:int,msg:string,proformaId?:int}
     */
    public function confirmCartToProforma(int $cartId, array $headerOverrides, array $trailOverrides, array $ratesByItemId, int $userId): array
    {
        $this->ensureScanCartSchema();
        $cart = $this->getCartById($cartId);
        if (!$cart) {
            return ['status' => 404, 'msg' => 'Cart not found'];
        }

        // Already converted → return the same single PI (idempotent; editable on PI screen)
        if ($cart->status === 'converted' && !empty($cart->profo_id)) {
            $SalesModal = new SalesModal();
            $existing = $SalesModal->proformaDataDetail((int) $cart->profo_id);
            return [
                'status' => 200,
                'msg' => 'Cart already converted to Proforma',
                'proformaId' => (int) $cart->profo_id,
                'profo_no' => $existing->profo_no ?? '',
                'alreadyConverted' => true,
            ];
        }

        if ($cart->status !== 'open') {
            return ['status' => 400, 'msg' => 'Cart is not open'];
        }

        $groups = $this->getCartGroupedByItem($cartId);
        if (empty($groups)) {
            return ['status' => 400, 'msg' => 'Cart is empty'];
        }

        $supplier = $headerOverrides['profo_supplier'] ?? $cart->profo_supplier;
        if (empty($supplier)) {
            return ['status' => 400, 'msg' => 'Customer / Bill To is required'];
        }

        $tnxType = $headerOverrides['profo_tnx_type'] ?? $cart->profo_tnx_type;
        if (empty($tnxType)) {
            return ['status' => 400, 'msg' => 'Transaction format is required'];
        }

        if (!empty($ratesByItemId)) {
            $this->applyItemRates($cartId, $ratesByItemId);
            $groups = $this->getCartGroupedByItem($cartId);
        }

        $itemTotal = 0;
        foreach ($groups as $g) {
            $rate = isset($ratesByItemId[$g['item_id']])
                ? (float) $ratesByItemId[$g['item_id']]
                : (float) $g['rate'];
            $itemTotal += $g['qty'] * $rate;
        }

        $discountPer = (float) ($trailOverrides['profo_discount_per'] ?? $cart->profo_discount_per ?? 0);
        $discountAmt = (float) ($trailOverrides['profo_discount_amt'] ?? $cart->profo_discount_amt ?? 0);
        if ($discountPer > 0 && $discountAmt <= 0) {
            $discountAmt = round($itemTotal * $discountPer / 100, 2);
        }
        $netTotal = $itemTotal - $discountAmt;
        $gstPer = (int) ($trailOverrides['profo_gst_per'] ?? $cart->profo_gst_per ?? 0);
        $gstAmt = $gstPer > 0 ? round($netTotal * $gstPer / 100, 2) : 0;
        $freight = (float) ($trailOverrides['profo_frieght'] ?? $cart->profo_frieght ?? 0);
        $additional = (float) ($trailOverrides['profo_additional'] ?? $cart->profo_additional ?? 0);
        $grand = $netTotal + $gstAmt + $freight + $additional;
        $roundStatus = (int) ($trailOverrides['profo_round_status'] ?? $cart->profo_round_status ?? 0);
        $roundAmt = 0;
        if ($roundStatus) {
            $rounded = round($grand);
            $roundAmt = $rounded - $grand;
            $grand = $rounded;
        }

        $SalesModal = new SalesModal();
        $headerOverrides = $this->sanitizeCartHeaderFields($headerOverrides);

        $profoDate = $headerOverrides['profo_date'] ?? $cart->profo_date ?? date('Y-m-d');
        if ($profoDate === null || $profoDate === '') {
            $profoDate = date('Y-m-d');
        }
        $delivery = $headerOverrides['profo_delivery'] ?? $cart->profo_delivery ?? $supplier;
        if ($delivery === null || $delivery === '') {
            $delivery = $supplier;
        }

        $proformaData = $this->sanitizeCartHeaderFields([
            'profo_tnx_type' => $tnxType,
            'profo_date' => $profoDate,
            'profo_ref_doc' => $headerOverrides['profo_ref_doc'] ?? $cart->profo_ref_doc,
            'profo_ref_date' => $headerOverrides['profo_ref_date'] ?? $cart->profo_ref_date,
            'profo_supplier' => $supplier,
            'profo_delivery' => $delivery,
            'profo_agent' => $headerOverrides['profo_agent'] ?? $cart->profo_agent,
            'profo_pay_term' => $headerOverrides['profo_pay_term'] ?? $cart->profo_pay_term ?? 1,
            'profo_trans_on' => $headerOverrides['profo_trans_on'] ?? $cart->profo_trans_on ?? 1,
            'profo_trans_by' => $headerOverrides['profo_trans_by'] ?? $cart->profo_trans_by,
            'profo_trans_mode' => $headerOverrides['profo_trans_mode'] ?? $cart->profo_trans_mode,
            'profo_remark' => $headerOverrides['profo_remark'] ?? $cart->profo_remark,
            'profo_added_by' => $userId,
            'profo_shop_id' => $cart->shop_id,
            'profo_timeStamp' => date('Y-m-d H:i:s'),
            'profo_status' => 0, // draft — editable on regular PI screen
        ]);
        $termDays = $headerOverrides['profo_term_days'] ?? $cart->profo_term_days ?? null;
        if ($termDays !== null && $termDays !== '') {
            $proformaData['profo_term_days'] = $termDays;
        }

        $trailData = [
            'profo_item_total' => $itemTotal,
            'profo_discount_per' => $discountPer,
            'profo_discount_amt' => $discountAmt,
            'profo_net_total' => $netTotal,
            'profo_gst_per' => $gstPer,
            'profo_gst_amt' => $gstAmt,
            'profo_frieght' => $freight,
            'profo_additional' => $additional,
            'profo_round_status' => $roundStatus,
            'profo_round_amt' => $roundAmt,
            'profo_total' => $grand,
        ];

        // One PI only: first item creates header via existing SalesModal path; rest add lines
        $proformaId = 0;
        try {
            foreach ($groups as $idx => $g) {
                $rate = isset($ratesByItemId[$g['item_id']])
                    ? (float) $ratesByItemId[$g['item_id']]
                    : (float) $g['rate'];
                $itemData = [
                    'proit_mat_id' => $g['item_id'],
                    'proit_description' => '',
                    'proit_no_pcs' => $g['pcs'],
                    'proit_qty' => $g['qty'],
                    'proit_unit' => $g['unit'],
                    'proit_rate' => $rate,
                    'proit_remark' => 'Scan cart',
                ];
                $itemRoll = [];
                foreach ($g['rolls'] as $roll) {
                    $itemRoll[] = ['roll_id' => $roll->roll_id];
                }

                if ($idx === 0) {
                    $tnxData = $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
                    if (empty($tnxData)) {
                        throw new \RuntimeException('Invalid transaction format');
                    }
                    $proformaId = (int) $SalesModal->createProformaAndAddNewItemData(
                        $proformaData,
                        $trailData,
                        $itemData,
                        $itemRoll
                    );
                    if ($proformaId < 1) {
                        throw new \RuntimeException('Failed to create Proforma header');
                    }
                } else {
                    $SalesModal->addNewItemToProformaInvoiceData($proformaId, $itemData, $itemRoll);
                }
            }

            // Keep trail totals accurate after multi-item add
            $SalesModal->updateTableData('proforma_invoice_level_trail', ['profo_id' => $proformaId], $trailData);

            $SalesModal->saveTableData([
                'ref_table' => 2,
                'ref_tnx_id' => $proformaId,
                'isMoneyFlow' => 0,
                'inOutType' => 2,
                'tnx_date' => $proformaData['profo_date'],
                'tnx_party' => $proformaData['profo_supplier'],
                'tnx_amount' => $grand,
                'tnx_against_leg' => 0,
                'tnx_add_by' => $userId,
                'tnx_time_stamp' => date('Y-m-d H:i:s'),
            ], 'acc_tnxs_table');
        } catch (\Throwable $e) {
            // If PI was partially created, still close cart onto that PI to avoid duplicate convert
            if ($proformaId > 0) {
                $this->markCartConverted($cartId, $proformaId);
                $invoice = $SalesModal->proformaDataDetail($proformaId);
                return [
                    'status' => 200,
                    'msg' => 'Proforma created (some lines may need review on PI screen)',
                    'proformaId' => $proformaId,
                    'profo_no' => $invoice->profo_no ?? '',
                    'alreadyConverted' => false,
                    'warning' => $e->getMessage(),
                ];
            }
            return ['status' => 500, 'msg' => 'Failed to create Proforma from cart'];
        }

        $this->markCartConverted($cartId, $proformaId);
        $invoice = $SalesModal->proformaDataDetail($proformaId);

        return [
            'status' => 200,
            'msg' => 'Proforma Invoice created',
            'proformaId' => $proformaId,
            'profo_no' => $invoice->profo_no ?? '',
            'alreadyConverted' => false,
        ];
    }

    private function markCartConverted(int $cartId, int $proformaId): void
    {
        $this->db->table('pi_scan_cart_roll')->where('cart_id', $cartId)->delete();
        $this->updateTableData('pi_scan_cart', ['cart_id' => $cartId], [
            'status' => 'converted',
            'profo_id' => $proformaId,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
