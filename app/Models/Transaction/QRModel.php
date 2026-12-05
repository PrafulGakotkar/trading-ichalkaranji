<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class QRModel extends CommonModal
{
    function getPurchaseReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_status ,b.inw_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName, COUNT(f.init_inw_id) AS noOfItem ,SUM(f.init_no_pcs) AS noOPcs,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount ')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('inward_item_level as f', 'a.inw_id =f.init_inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by =e.userId', 'left');
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.inw_date >=', $startDate);
            $builder->where('a.inw_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.inw_shop_id', $shopId);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }
    function getInvoiceList($shopId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no')
            ->whereIn('a.inw_status', [3, 4]);

        if ($shopId != 'All') {
            $builder->where('a.inw_shop_id', $shopId);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        $builder->groupBy('a.inw_no');
        return  $builder->get()->getResult();
    }

    function getRolls($startDate = null, $endDate  = null, $shopId, $rollFrom = '', $rollTo = '')
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('a.*, b.compName as shopName, e.uni_code, i.*')
            ->join('mst_shop as b', 'a.roll_shop = b.compId', 'left')
            ->join('mst_items i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left');

        if (!empty($startDate) && !empty($endDate)) {
            $startDate = date('Y-m-d', strtotime($startDate));
            $endDate = date('Y-m-d', strtotime($endDate));
            $builder->where('DATE(a.roll_in_date) BETWEEN "' . $startDate . '" AND  "' . $endDate . '"');
        }

        if ($shopId != 'All') {
            $builder->where('a.roll_shop', $shopId);
        }

        if (!empty($rollFrom) && !empty($rollTo)) {
            $fromRoll = $this->getRowTableData('tbl_roll_stock', ['roll_no' => $rollFrom]);
            $toRoll = $this->getRowTableData('tbl_roll_stock', ['roll_no' => $rollTo]);

            if ($fromRoll && $toRoll) {
                $fromRollId = $fromRoll->roll_id;
                $toRollId = $toRoll->roll_id;
                $builder->where('a.roll_id >=', $fromRollId)
                    ->where('a.roll_id <=', $toRollId);
            }
        }

        $builder->orderBy('a.roll_no', 'asc');
        $builder->groupBy('a.roll_no');

        return $builder->get()->getResult();
    }

    function getDetailOfInvoiceRolls($invId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('d.*, 
                  e.compName as shopName,
                  f.uni_code,
                  item.*
                 ')
            ->join('inward_item_level as b', 'a.inw_id = b.init_inw_id', 'left')
            ->join('inward_item_roll_map as c', 'a.inw_id = c.iirm_inw_id', 'left')
            ->join('tbl_roll_stock as d', 'c.iirm_roll_id = d.roll_id', 'left')
            ->join('mst_items as item', 'd.roll_mat_id = item.item_id', 'left')
            ->join("mst_shop as e", "d.roll_shop = e.compId", "left")
            ->join('mst_units as f', 'd.roll_unit = f.munId', 'left')

            ->whereIn('a.inw_status', [2, 3, 4])
            ->where('a.inw_id', $invId)
            ->groupBy('d.roll_id')
            ->where('d.roll_status', 1)
            ->where('d.roll_utilize', 0)
            ->get()
            ->getResult();
    }



    /**
     * Item ids in a primary↔shade family (primary + all active shades under it).
     */
    function getArticleFamilyItemIds($itemNo): array
    {
        $itemNo = (int) $itemNo;
        if ($itemNo <= 0) {
            return [];
        }
        $family = $this->getArticleShadeFamily($itemNo);
        $ids = [];
        if (!empty($family['parent']->item_id)) {
            $ids[] = (int) $family['parent']->item_id;
        } else {
            $ids[] = $itemNo;
        }
        foreach (($family['shades'] ?? []) as $shade) {
            $ids[] = (int) $shade->item_id;
        }
        return array_values(array_unique(array_filter($ids)));
    }

    /**
     * Filter ids for sticker/QR: primary expands to whole family; shade stays itself.
     */
    function getStickerFilterItemIds($itemNo): array
    {
        $itemNo = (int) $itemNo;
        if ($itemNo <= 0) {
            return [];
        }
        $item = $this->db->table('mst_items')->where('item_id', $itemNo)->get()->getRow();
        if (!$item) {
            return [$itemNo];
        }
        $isPrimary = empty($item->item_parent_id) || (int) $item->item_parent_id === 0;
        if ($isPrimary) {
            $ids = $this->getArticleFamilyItemIds($itemNo);
            return $ids ?: [$itemNo];
        }
        return [$itemNo];
    }

    function getItemStickerData($startDate = null, $endDate = null, $shopId, $itemNo)
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('a.*, b.compName as shopName, e.uni_code, i.*')
            ->join('mst_shop as b', 'a.roll_shop = b.compId', 'left')
            ->join('mst_items i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left');

        if (!empty($itemNo)) {
            // Primary article print includes rolls on primary and every shade under it
            $familyIds = $this->getStickerFilterItemIds($itemNo);
            if (count($familyIds) > 1) {
                $builder->whereIn('a.roll_mat_id', $familyIds);
            } else {
                $builder->where('a.roll_mat_id', (int) ($familyIds[0] ?? $itemNo));
            }
        }

        if (!empty($startDate) && !empty($endDate)) {
            $startDate = date('Y-m-d', strtotime($startDate));
            $endDate = date('Y-m-d', strtotime($endDate));
            $builder->where('DATE(a.roll_in_date) BETWEEN "' . $startDate . '" AND  "' . $endDate . '"');
        }

        if ($shopId != 'All') {
            $builder->where('a.roll_shop', $shopId);
        }

        $builder->where('a.roll_status', 1);
        $builder->where('a.roll_utilize', 0);
        $builder->orderBy('a.roll_no', 'asc');
        $builder->groupBy('a.roll_no');
        return $builder->get()->getResult();
    }
    function getItemData($itemNo)
    {
        $builder = $this->db->table('mst_items as i')
            ->select('i.*, a.* ,SUM(a.roll_qty) as totalQty,e.uni_code as unit')
            ->join('tbl_roll_stock as a', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->where('a.roll_status', 1);
        if (!empty($itemNo)) {
            $builder->where('i.item_id', $itemNo);
        }
        $builder->orderBy('i.item_id', 'desc');
        $builder->groupBy('i.item_id');
        return $builder->get()->getResult();
    }
    function getItemUpdatedData($itemNo)
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('i.*, a.*, (SELECT SUM(aa.roll_qty) FROM tbl_roll_stock as aa WHERE aa.roll_mat_id = a.roll_mat_id AND aa.roll_status = 1) as totalQty, e.uni_code as unit')
            ->join('mst_items as i', ' a.roll_mat_id=i.item_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->where('a.roll_status', 1);
        if (!empty($itemNo)) {
            // Primary → one Item-QR row per family member with stock; shade → that shade only
            $familyIds = $this->getStickerFilterItemIds($itemNo);
            if (count($familyIds) > 1) {
                $builder->whereIn('i.item_id', $familyIds);
            } else {
                $builder->where('i.item_id', (int) ($familyIds[0] ?? $itemNo));
            }
        }
        $builder->orderBy('i.item_parent_id', 'asc');
        $builder->orderBy('i.item_color', 'asc');
        $builder->orderBy('i.item_id', 'asc');
        $builder->groupBy('i.item_id');
        return $builder->get()->getResult();
    }
    function getRollBasedData($rollId)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*, b.compName as shopName, e.uni_code, i.*, GROUP_CONCAT(img.item_img SEPARATOR ",") as item_imgs, supplier.leg_name as supplierName, pi.profo_no, ps.poil_tnx_no')
            ->join('mst_shop as b', 'a.roll_shop = b.compId', 'left')
            ->join('mst_items i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->join('item_imgs as img', 'i.item_id = img.item_img_id', 'left')
            ->join('tbl_ledger as supplier', 'a.roll_supplier = supplier.leg_id', 'left')
            ->join('proforma_item_roll_map as pim', 'a.roll_id = pim.pirm_roll_id', 'left')
            ->join('proforma_invoice_level as pi', 'pim.pirm_inw_id = pi.profo_id', 'left')
            ->join('process_outward_item_level as psm', 'a.roll_id = psm.po_poil_roll_id', 'left')
            ->join('process_outward_invoice_level as ps', 'psm.po_poil_id = ps.poil_id', 'left')
            ->where('a.roll_no', $rollId)
            ->get()
            ->getRow();
    }
    function  getItemDetails($itemId)
    {
        return $this->db->table('mst_items as a')
            ->select('a.*, b.uni_code, GROUP_CONCAT(img.item_img SEPARATOR ",") as item_imgs, c.thl_hsn as hsnNo,
                parent.item_name AS parent_item_name, parent.item_code AS parent_item_code, parent.item_id AS parent_item_id_join')
            ->join('mst_units as b', 'a.item_unit = b.munId', 'left')
            ->join('item_imgs as img', 'a.item_id = img.item_img_id', 'left')
            ->join('tbl_hsn_ledger as c', 'a.item_hsn = c.thl_hsn_id', 'left')
            ->join('mst_items as parent', 'parent.item_id = a.item_parent_id', 'left')
            ->where('a.item_id', $itemId)
            ->groupBy('a.item_id')
            ->get()
            ->getRow();
    }

    /**
     * Sibling shades (and optional parent row) for QR Article → Shade UI.
     * Returns rows with stock_in_stock aggregate.
     */
    function getArticleShadeFamily(int $itemId): array
    {
        $item = $this->db->table('mst_items')->where('item_id', $itemId)->get()->getRow();
        if (!$item) {
            return ['parent' => null, 'shades' => [], 'focused_id' => $itemId];
        }

        $parentId = (!empty($item->item_parent_id) && (int) $item->item_parent_id > 0)
            ? (int) $item->item_parent_id
            : (int) $item->item_id;

        $parent = $this->db->table('mst_items')->where('item_id', $parentId)->get()->getRow();

        $shades = $this->db->table('mst_items as a')
            ->select('a.item_id, a.item_code, a.item_name, a.item_color, a.item_parent_id, a.item_short_code,
                COALESCE(SUM(CASE WHEN r.roll_status = 1 THEN r.roll_qty ELSE 0 END), 0) AS stock_in_stock')
            ->join('tbl_roll_stock as r', 'r.roll_mat_id = a.item_id', 'left')
            ->where('a.item_status', 1)
            ->where('a.item_parent_id', $parentId)
            ->groupBy('a.item_id')
            ->orderBy('a.item_color', 'ASC')
            ->orderBy('a.item_id', 'ASC')
            ->get()
            ->getResult();

        return [
            'parent'     => $parent,
            'shades'     => $shades,
            'focused_id' => (int) $itemId,
            'parent_id'  => $parentId,
        ];
    }
    function getItemCumulativeStockInShops($itemId)
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('
            SUM(CASE WHEN a.roll_status = 0 THEN a.roll_qty ELSE 0 END) as stock_unverified,
            SUM(CASE WHEN a.roll_status = 1 THEN a.roll_qty ELSE 0 END) as stock_in_stock,
            SUM(CASE WHEN a.roll_status = 2 THEN a.roll_qty ELSE 0 END) as stock_in_hold,
            SUM(CASE WHEN a.roll_status = 3 AND a.roll_utilize  IN (1, 3, 5, 6) THEN a.roll_qty ELSE 0 END) as stock_dispatched
            ')
            ->where('a.roll_mat_id', $itemId)
            ->groupBy('a.roll_mat_id');

        return $builder->get()->getRow();
    }
    function getItemStockInShops($itemId)
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('
        a.roll_id,
        a.roll_no,
        a.roll_qty,
        a.roll_status,
        a.roll_sample,
        b.compName as shopName,
        supplier.leg_name as supplierName,
        e.uni_code as unitCode,
        i.item_name as itemName,
        i.item_short_code as itemCode,
        a.roll_location as location,
        pi.profo_no,
        pi.profo_id
        ')
            ->join('mst_shop as b', 'a.roll_shop = b.compId', 'left')
            ->join('mst_items i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->join('tbl_ledger as supplier', 'a.roll_supplier = supplier.leg_id', 'left')
            ->join('proforma_item_roll_map as pim', 'a.roll_id = pim.pirm_roll_id', 'left')
            ->join('proforma_invoice_level as pi', 'pim.pirm_inw_id = pi.profo_id AND pi.profo_status <= 3', 'left')
            ->where('a.roll_mat_id', $itemId)
            ->whereIn('a.roll_status', [0, 1, 2])
            ->groupBy('a.roll_id');

        return $builder->get()->getResult();
    }
    function getTransactionHistoryData($itemId)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*, b.compName as shopName, e.uni_code, i.*, supplier.leg_name as supplierName, picust.leg_name as piCustName, pi.profo_no, ps.poil_tnx_no,dc.dci_challan_no')
            ->join('mst_shop as b', 'a.roll_shop = b.compId', 'left')
            ->join('mst_items i', 'i.item_id = a.roll_mat_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->join('tbl_ledger as supplier', 'a.roll_supplier = supplier.leg_id', 'left')
            ->join('proforma_item_roll_map as pim', 'a.roll_id = pim.pirm_roll_id', 'left')
            ->join('proforma_invoice_level as pi', 'pim.pirm_inw_id = pi.profo_id', 'left')
            ->join('tbl_ledger as picust', 'pi.profo_supplier = picust.leg_id', 'left')
            ->join('delivery_challan_invoice as dc', 'pi.profo_id = dc.dci_profo_id', 'left')
            ->join('process_outward_item_level as psm', 'a.roll_id = psm.po_poil_roll_id', 'left')
            ->join('process_outward_invoice_level as ps', 'psm.po_poil_id = ps.poil_id', 'left')
            ->where('a.roll_mat_id', $itemId)
            ->where('a.roll_status', 3)
            ->orderBy('dc.dci_date', 'desc')
            ->get()
            ->getResult();
    }
}
