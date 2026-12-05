<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class PurchaseModal extends CommonModal
{

    function getTransactionListData($tnxType)
    {
        return $this->db->table('mst_tranx as a,mst_financial_year as b')
            ->select('a.*,b.start_date,b.end_date')
            ->where('a.tnx_fin_year = b.id')
            ->where('a.tnx_status', 1)
            ->whereIn('a.tnx_type', $tnxType)
            ->where('b.status', 1)
            ->get()
            ->getResult();
    }
    function getLastEntry($tnxType)
    {
        return $this->db->table('po_invoice_level as a')
            ->where('a.poi_tnx_type', $tnxType)
            ->orderBy('a.poi_id', 'desc')
            ->get()->getRow();
    }
    function getMasterForCustomerAgentData($leg_type)
    {
        return $this->db->table('tbl_ledger as a')
            ->whereIn('a.leg_type', $leg_type)
            ->where('a.leg_status', 1)
            ->get()->getResult();
    }
    function getStockItemListData($labId)
    {
        return $this->db->table('mst_items as a')
            ->select('a.*,COALESCE(SUM(b.roll_qty),0) as stockQty,COALESCE(COUNT(DISTINCT b.roll_id),0) as countQty,img.item_img')
            ->join('tbl_roll_stock as b', 'a.item_id =b.roll_mat_id AND b.roll_shop=' . $labId . ' AND b.roll_status=1', 'left')
            ->join('item_imgs as img', 'a.item_id = img.item_img_id', 'left')
            ->where('a.item_status', 1)
            ->groupBy('a.item_id')
            ->get()
            ->getResult();
    }
    // Save PO Data 
    function savePoData($postData)
    {
        $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $tnxType = $postData['poi_tnx_type'];
        $lastEntryData = $this->getLastEntry($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->poi_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $postInvoiceData = [
            'poi_shop_id' => $postData['poi_shop_id'],
            'poi_tnx_type' => $postData['poi_tnx_type'],
            'poi_tnx_inc_no' => $incNo,
            'poi_po_no' => $poNo,
            'poi_date' => $postData['poi_date'],
            'poi_ref_doc' => $postData['poi_ref_doc'],
            'poi_ref_date' => $postData['poi_ref_date'],
            'poi_supplier' => $postData['poi_supplier'],
            'poi_agent' => $postData['poi_agent'],
            'poi_shop_del' => $postData['poi_shop_del'],
            'poi_pay_term' => $postData['poi_pay_term'],
            'poi_del_date' => $postData['poi_del_date'],
            'poi_del_at' => $postData['poi_del_at'],
            'poi_trans_on' => $postData['poi_trans_on'],
            'poi_trans_by' => $postData['poi_trans_by'],
            'poi_trans_mode' => $postData['poi_trans_mode'],
            'poi_remark' => $postData['poi_remark'],
            'poi_added_by' => $postData['poi_added_by'],
        ];
        if (!empty($postData['poi_term_days'])) {
            $postInvoiceData['poi_term_days'] = $postData['poi_term_days'];
        }
        // Workflow: skip approval queue when PO approval is disabled
        if (function_exists('workflowPoApprovalRequired') && !workflowPoApprovalRequired()) {
            $postInvoiceData['poi_status'] = 3; // Approved
        }
        $invoiceId = $this->saveTableData($postInvoiceData, $table = 'po_invoice_level');

        $postInvoiceDataTrail = [
            'poi_id' => $invoiceId,
            'poi_item_total' => $postData['poi_item_total'],
            'poi_discount_per' => $postData['poi_discount_per'],
            'poi_discount_amt' => $postData['poi_discount_amt'],
            'poi_net_total' => $postData['poi_net_total'],
            'poi_gst_per' => $postData['poi_gst_per'],
            'poi_gst_amt' => $postData['poi_gst_amt'],
            'poi_frieght' => $postData['poi_frieght'],
            'poi_additional' => $postData['poi_additional'],
            'poi_round_status' => $postData['poi_round_status'],
            'poi_round_amt' => $postData['poi_round_amt'],
            'poi_total' => $postData['poi_total'],
        ];
        $this->saveTableData($postInvoiceDataTrail, $table = 'po_invoice_level_trail');

        // Separate item-level data (arrays)

        if (!empty($invoiceId)) {
            $output = [];
            for ($i = 0; $i < sizeof($postData['poit_item']); $i++) {
                $data = array(
                    'poit_po_id' =>  $invoiceId,
                    'poit_item' => $postData['poit_item'][$i],
                    'poit_qty' => $postData['poit_qty'][$i],
                    'poit_unit' => $postData['poit_unit'][$i],
                    'poit_rate' => $postData['poit_rate'][$i],
                    'poit_remark' => $postData['poit_remark'][$i]
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('po_item_level', $output);
        }
        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    //  Get list of PO's
    function getListOfPos($listLimit, $statusArray)
    {
        $builder = $this->db->table('po_invoice_level as a,po_invoice_level_trail as b')
            ->select('a.poi_id,a.poi_po_no,a.poi_date,a.poi_status ,b.poi_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName')
            ->where('a.poi_id = b.poi_id')
            ->whereIn('a.poi_status', $statusArray)
            ->join('tbl_ledger as c', 'a.poi_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.poi_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.poi_added_by =e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.poi_id', 'desc');
        $builder->groupBy('a.poi_id');
        return  $builder->get()->getResult();
    }
    //  Update PO Data
    function updatePoData($postData)
    {
        $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $postInvoiceData = [
            'poi_date' => $postData['poi_date'],
            'poi_ref_doc' => $postData['poi_ref_doc'],
            'poi_ref_date' => $postData['poi_ref_date'],
            'poi_supplier' => $postData['poi_supplier'],
            'poi_agent' => $postData['poi_agent'],
            'poi_shop_del' => $postData['poi_shop_del'],
            'poi_pay_term' => $postData['poi_pay_term'],
            'poi_del_date' => $postData['poi_del_date'],
            'poi_del_at' => $postData['poi_del_at'],
            'poi_trans_on' => $postData['poi_trans_on'],
            'poi_trans_by' => $postData['poi_trans_by'],
            'poi_trans_mode' => $postData['poi_trans_mode'],
            'poi_remark' => $postData['poi_remark'],
        ];
        $poData =  $this->getRowTableData('po_invoice_level', ['poi_id' => $postData['poId']]);
        if ($poData->poi_status == 2) { // if rejected then change status to amended
            $postInvoiceData['poi_status'] = 1;
            $table = 'po_rejection_amend_copy';
            $where = ['prac_po_id' => $postData['poId']];
            $orderby = 'prac_id';
            $pattern = 'DESC';
            $latestEntry = $this->getRowTableWithOrderData($table, $where, $orderby, $pattern);
            $this->updateTableData($table = 'po_rejection_amend_copy', ['prac_po_id' => $postData['poId'], 'prac_id' => $latestEntry->prac_id], ['prac_ammnded_by' => $postData['poi_trans_by'], 'prac_ammnded_date' => date('Y-m-d H:is')]);
        }

        if (!empty($postData['poi_term_days'])) {
            $postInvoiceData['poi_term_days'] = $postData['poi_term_days'];
        }
        $this->updateTableData($table = 'po_invoice_level', ['poi_id' => $postData['poId']], $postInvoiceData);

        $postInvoiceDataTrail = [
            'poi_item_total' => $postData['poi_item_total'],
            'poi_discount_per' => $postData['poi_discount_per'],
            'poi_discount_amt' => $postData['poi_discount_amt'],
            'poi_net_total' => $postData['poi_net_total'],
            'poi_gst_per' => $postData['poi_gst_per'],
            'poi_gst_amt' => $postData['poi_gst_amt'],
            'poi_frieght' => $postData['poi_frieght'],
            'poi_additional' => $postData['poi_additional'],
            'poi_round_status' => $postData['poi_round_status'],
            'poi_round_amt' => $postData['poi_round_amt'],
            'poi_total' => $postData['poi_total'],
        ];
        $this->updateTableData($table = 'po_invoice_level_trail', ['poi_id' => $postData['poId']], $postInvoiceDataTrail,);
        // Separate item-level data (arrays)
        $this->deleteDataWithWhere('po_item_level', ['poit_po_id' => $postData['poId']]);


        $output = [];
        for ($i = 0; $i < sizeof($postData['poit_item']); $i++) {
            $data = array(
                'poit_po_id' =>  $postData['poId'],
                'poit_item' => $postData['poit_item'][$i],
                'poit_qty' => $postData['poit_qty'][$i],
                'poit_unit' => $postData['poit_unit'][$i],
                'poit_rate' => $postData['poit_rate'][$i],
                'poit_remark' => $postData['poit_remark'][$i]
            );
            $output[] = $data;
        }
        $this->bulkInsertTable('po_item_level', $output);
        $this->db->transComplete(); // Transaction Ended
        return $postData['poId'];
    }

    // =================Get PO Approval Function
    function getPoInvoiceLevelData($poId)
    {
        return $this->db->table('po_invoice_level as a,po_invoice_level_trail as b')
            ->select('a.*,b.*,c.tnx_format_name, d.leg_name as suppName,e.leg_name as agentName,f.compName,e.leg_name as delAtLoc,h.trans_comp_name,i.userFirstName')
            ->where('a.poi_id =b.poi_id')
            ->where('a.poi_id', $poId)
            ->join('mst_tranx as c', 'a.poi_tnx_type= c.tnx_id ', 'left') // join tnx type
            ->join('tbl_ledger as d', 'a.poi_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.poi_agent=  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.poi_shop_del= f.compId ', 'left') // join shop delivery at
            ->join('tbl_ledger as g', 'a.poi_del_at= g.leg_id ', 'left') // join delivery at
            ->join('mst_trans as h', 'a.poi_trans_by= h.trans_id ', 'left') // join transportation by
            ->join('user_tblregistration as i', 'a.poi_added_by= i.userId ', 'left') // join added by
            ->get()
            ->getRow();
    }
    function getItemLevelData($poId)
    {
        return $this->db->table('po_item_level as a')
            ->select('a.*,b.*,c.uni_code')
            ->where('a.poit_po_id', $poId)
            ->join('mst_items as b', 'a.poit_item= b.item_id ', 'left') // join tnx type
            ->join('mst_units as c', 'a.poit_unit= c.munId ', 'left') // join tnx type
            ->get()->getResult();
    }
    function getRejectedPoData($poId)
    {
        return $this->db->table('po_rejection_amend_copy as a')
            ->select('a.*,b.userFirstName as rejectedBy,c.userFirstName as poBy,c.userFirstName as amendedBy')
            ->where('a.prac_po_id', $poId)
            ->join('user_tblregistration as b', 'a.prac_rejected_by= b.userId ', 'left') // join tnx type
            ->join('user_tblregistration as c', 'a.prac_po_by= c.userId ', 'left') // join tnx type
            ->join('user_tblregistration as d', 'a.prac_ammnded_by= d.userId ', 'left') // join tnx type
            ->orderBy('a.prac_id', 'desc')
            ->get()->getResult();
    }
    // ===========================Pruchase Entry 
    function getLastEntryInward($tnxType)
    {
        return $this->db->table('inward_invoice_level as a')
            ->where('a.inw_tnx_type', $tnxType)
            ->where('a.inw_tnx_inc_no!=', 0)
            ->orderBy('a.inw_id', 'desc')
            ->get()->getRow();
    }
    function getLastEntryRollStock($tnxType)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->where('a.roll_tnx_id', $tnxType)
            ->where('a.roll_inc_no!=', 0)
            ->orderBy('a.roll_inc_no', 'desc')
            ->get()->getRow();
    }
    function createInwardAndAddNewItemData($invoiceData, $invoiceTrailData, $itemData, $rollData)
    {
        $this->db->transStart(); // Transaction Started

        // Insert Invoice Level Data
        $tnxType = $invoiceData['inw_tnx_type'];
        $lastEntryData = $this->getLastEntryInward($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->inw_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['inw_no'] = $poNo;
        $invoiceData['inw_tnx_inc_no'] = $incNo;
        $invoiceId = $this->saveTableData($invoiceData, $table = 'inward_invoice_level');

        // Insert PO Trail Data
        $invoiceTrailData['inw_id'] = $invoiceId;
        $this->saveTableData($invoiceTrailData, $table = 'inward_invoice_level_trail');

        // Separate Item Level Data 
        $itemData['init_inw_id'] = $invoiceId;
        $itemId = $this->saveTableData($itemData, $table = 'inward_item_level');

        // Insert Roll and map the roll data
        if (!empty($invoiceId)) {
            $output = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                $singleRollData = array(
                    'roll_shop' => $invoiceData['inw_shop_id'],
                    'roll_tnx_id' => $invoiceData['inw_tnx_type'],
                    'roll_stock_type' =>  $itemData['init_stock_type'],
                    'roll_pack_type' =>  $itemData['init_roll_lump'],
                    'roll_mat_id' => $itemData['init_mat_id'],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $itemData['init_hsn'],
                    'roll_unit' => $itemData['init_unit'],
                    'roll_rate' => $itemData['init_rate'],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_batch' => $rollData['roll_batch'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_fold_len' => $rollData['roll_fold_len'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_supplier' => $invoiceData['inw_supplier'],
                    'roll_source' => 1,
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'iirm_inw_id' => $invoiceId,
                    'iirm_item_id' =>  $itemId,
                    'iirm_roll_id' => $rollId,
                    'iirm_sup_roll_no' => $rollData['iirm_sup_roll_no'][$i],
                    'iirm_sup_bale_no' => $rollData['iirm_sup_bale_no'][$i],
                );
                $output[] = $rollMappingData;
            }
            $this->bulkInsertTable('inward_item_roll_map', $output);
        }
        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    function invoiceDataDetail($inwardId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.*,b.*,c.leg_name as suppName,d.leg_name as agentName,e.trans_comp_name')
            ->where('a.inw_id', $inwardId)
            ->join('inward_invoice_level_trail as b', 'a.inw_id=b.inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier=c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent=d.leg_id', 'left')
            ->join('mst_trans as e', 'a.inw_trans_by=e.trans_id', 'left')
            ->get()
            ->getRow();
    }
    function itemDataDetail($inwardId)
    {
        return $this->db->table('inward_item_level as a')
            ->select('a.*,b.*,c.*')
            ->where('a.init_inw_id', $inwardId)
            ->join('mst_items as b', 'a.init_mat_id=b.item_id', 'left')
            ->join('mst_units as c', 'a.init_unit=c.munId', 'left')
            ->get()
            ->getResult();
    }
    function rollDataDetail($inwardId)
    {
        return $this->db->table('inward_item_roll_map as a')
            ->select('a.*,b.*')
            ->where('a.iirm_inw_id', $inwardId)
            ->join('tbl_roll_stock as b', 'a.iirm_roll_id=b.roll_id', 'left')
            ->get()
            ->getResult();
    }
    function getListOfPurchaseEntry($listLimit, $labId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_status ,b.inw_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName')
            ->where('a.inw_shop_id', $labId)
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by =e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }

    function addNewItemToInwardInvoiceData($invoiceId, $tnx_type, $shopId, $suppId, $itemData, $rollData)
    {
        $this->db->transStart(); // Transaction Started

        // Insert Invoice Level Data
        $tnxType = $tnx_type;


        // Separate Item Level Data 
        $itemData['init_inw_id'] = $invoiceId;
        $itemId = $this->saveTableData($itemData, $table = 'inward_item_level');

        // Insert Roll and map the roll data
        if (!empty($invoiceId)) {
            $output = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                $singleRollData = array(
                    'roll_shop' =>  $shopId,
                    'roll_tnx_id' => $tnxType,
                    'roll_stock_type' =>  $itemData['init_stock_type'],
                    'roll_pack_type' =>  $itemData['init_roll_lump'],
                    'roll_mat_id' => $itemData['init_mat_id'],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $itemData['init_hsn'],
                    'roll_unit' => $itemData['init_unit'],
                    'roll_rate' => $itemData['init_rate'],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_batch' => $rollData['roll_batch'][$i],
                    'roll_fold_len' => $rollData['roll_fold_len'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_supplier' => $suppId,
                    'roll_source' => 1,
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'iirm_inw_id' => $invoiceId,
                    'iirm_item_id' =>  $itemId,
                    'iirm_roll_id' => $rollId,
                    'iirm_sup_roll_no' => $rollData['iirm_sup_roll_no'][$i],
                    'iirm_sup_bale_no' => $rollData['iirm_sup_bale_no'][$i],
                );
                $output[] = $rollMappingData;
            }
            $this->bulkInsertTable('inward_item_roll_map', $output);
        }
        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    function updateItemToInwardInvoiceData($itemId, $invoiceId, $tnx_type, $shopId, $suppId, $itemData, $rollData)
    {
        $this->db->transStart(); // Transaction Started

        $tnxType = $tnx_type;
        // Separate Item Level Data
        $itemDataWhere = [
            'init_inw_id' => $invoiceId,
            'init_item_id' => $itemId
        ];
        $this->updateTableData('inward_item_level', $itemDataWhere, $itemData);

        // Fetch all roll IDs for this item from the database
        $rollsIdData = $this->db->table('inward_item_roll_map')
            ->select('iirm_roll_id')
            ->where('iirm_inw_id', $invoiceId)
            ->where('iirm_item_id', $itemId)
            ->get()
            ->getResultArray();

        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'iirm_roll_id');

        // Get new roll IDs from $rollData
        $newRollIds = $rollData['roll_id'];
        $missingRollIds = array_diff($dbRollIds, $newRollIds);

        // Delete missing roll IDs from `tbl_roll_stock` and `inward_item_roll_map`
        if (!empty($missingRollIds)) {
            // Delete from `tbl_roll_stock`
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $missingRollIds)
                ->delete();

            // Delete from `inward_item_roll_map`
            $this->db->table('inward_item_roll_map')
                ->where('iirm_inw_id', $invoiceId)
                ->where('iirm_item_id', $itemId)
                ->whereIn('iirm_roll_id', $missingRollIds)
                ->delete();
        }

        // Insert and update roll data
        if (!empty($invoiceId)) {
            $output = [];
            $rollDataToUpdate = [];
            $rollItemDataToUpdate = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                // If roll ID exists, prepare for update
                if ($rollData['roll_id'][$i] > 0) {
                    $rollDataToUpdate[] = array(
                        'roll_id' => $rollData['roll_id'][$i],
                        'roll_shop' =>  $shopId,
                        'roll_tnx_id' => $tnxType,
                        'roll_stock_type' =>  $itemData['init_stock_type'],
                        'roll_pack_type' =>  $itemData['init_roll_lump'],
                        'roll_mat_id' => $itemData['init_mat_id'],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $itemData['init_hsn'],
                        'roll_unit' => $itemData['init_unit'],
                        'roll_rate' => $itemData['init_rate'],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_fold_len' => $rollData['roll_fold_len'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_supplier' => $suppId,
                        'roll_source' => 1,
                    );
                    // Map roll data for existing roll
                    $rollItemDataToUpdate[] = array(
                        'iirm_inw_id' => $invoiceId,
                        'iirm_item_id' =>  $itemId,
                        'iirm_roll_id' => $rollData['roll_id'][$i],
                        'iirm_sup_roll_no' => $rollData['iirm_sup_roll_no'][$i],
                        'iirm_sup_bale_no' => $rollData['iirm_sup_bale_no'][$i],
                    );
                } else {
                    // New roll data to insert
                    $singleRollData = array(
                        'roll_shop' =>  $shopId,
                        'roll_tnx_id' => $tnxType,
                        'roll_stock_type' =>  $itemData['init_stock_type'],
                        'roll_pack_type' =>  $itemData['init_roll_lump'],
                        'roll_mat_id' => $itemData['init_mat_id'],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $itemData['init_hsn'],
                        'roll_unit' => $itemData['init_unit'],
                        'roll_rate' => $itemData['init_rate'],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_fold_len' => $rollData['roll_fold_len'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_supplier' => $suppId,
                        'roll_source' => 1,
                    );
                    $rollId = $this->saveTableData($singleRollData, 'tbl_roll_stock');

                    // Map new roll data
                    $rollMappingData = array(
                        'iirm_inw_id' => $invoiceId,
                        'iirm_item_id' =>  $itemId,
                        'iirm_roll_id' => $rollId,
                        'iirm_sup_roll_no' => $rollData['iirm_sup_roll_no'][$i],
                        'iirm_sup_bale_no' => $rollData['iirm_sup_bale_no'][$i],
                    );
                    $output[] = $rollMappingData;
                }
            }
            if (sizeof($output) > 0) {
                $this->bulkInsertTable('inward_item_roll_map', $output);
            }
            if (sizeof($rollItemDataToUpdate) > 0) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollDataToUpdate, ['roll_id']);
                $this->bulkUpdateTable('inward_item_roll_map', $rollItemDataToUpdate, ['iirm_inw_id', 'iirm_item_id', 'iirm_roll_id']);
            }
        }

        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }

    function deleteFabricItemData($invoiceId, $itemId)
    {
        $this->db->transStart(); // Transaction Started

        // Fetch all roll IDs for this item from the database
        $rollsIdData = $this->db->table('inward_item_roll_map')
            ->select('iirm_roll_id')
            ->where('iirm_inw_id', $invoiceId)
            ->where('iirm_item_id', $itemId)
            ->get()
            ->getResultArray();

        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'iirm_roll_id');
        // Delete from `tbl_roll_stock`
        $this->db->table('inward_item_level')
            ->where('init_item_id', $itemId)
            ->where('init_inw_id', $invoiceId)
            ->delete();

        // Delete from `tbl_roll_stock`
        $this->db->table('tbl_roll_stock')
            ->whereIn('roll_id', $dbRollIds)
            ->delete();

        // Delete from `inward_item_roll_map`
        $this->db->table('inward_item_roll_map')
            ->where('iirm_inw_id', $invoiceId)
            ->where('iirm_item_id', $itemId)
            ->delete();
        $this->db->transComplete(); // Transaction Ended

    }
    function submitApprovalInwardInvoiceData($invoiceData, $invoiceTrailData, $where, $itemData)
    {
        $this->db->transStart(); // Transaction Started
        // update Invoice Data
        $this->updateTableData('inward_invoice_level', $where, $invoiceData);
        $this->updateTableData('inward_invoice_level_trail', $where, $invoiceTrailData);
        // Update Item Status as submitted to Verify
        $this->updateTableData('inward_item_level', ['init_inw_id' =>  $where['inw_id']], ['init_status' => 1]);
        // Update Roll No
        # Get Roll Naming  Detail
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $invoiceData['inw_tnx_type']]);
        $rollData =  $this->getLastEntryRollStock($invoiceData['inw_tnx_type']);
        $preFix = $tnxData->tnx_rollPrefix;
        if (!empty($rollData)) {
            $incNo = $rollData->roll_inc_no + 1;
        } else {
            if ($tnxData->tnx_rollNum_starter) {
                $incNo =  $tnxData->tnx_rollNum_starter;
            } else {
                $incNo = 1;
            }
        }
        $rollData = $this->getResultWhereData('inward_item_roll_map as a,tbl_roll_stock as b', 'a.iirm_roll_id =b.roll_id AND a.iirm_inw_id=' . $where['inw_id']);
        $output = [];
        // Get the list of ids
        foreach ($rollData as $rDa) {
            if (empty($rDa->roll_no)) {
                $output[] = array(
                    'roll_id' => $rDa->roll_id,
                    'roll_tnx_id' => $invoiceData['inw_tnx_type'],
                    'roll_inc_no' => $incNo,
                    'roll_no' => $preFix . $incNo,
                    'roll_in_date' => $invoiceData['inw_date'],
                    'roll_stk_date' => $invoiceData['inw_date']

                );
                $incNo++;
            }
        }
        if (sizeof($output) > 0) {
            $this->bulkUpdateTable('tbl_roll_stock', $output, ['roll_id']);
        }
        # Create an array with roll id , inc no & roll No
        # bulk Update the data
        $this->db->transComplete(); // Transaction Ended

    }

    // Purchase approval modal==========================================================
    function getListOfPurchaseEntriesForApproval($listLimit, $labId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_status ,b.inw_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName,COUNT(DISTINCT f.init_item_id) as itemCount, COUNT(DISTINCT g.iirm_id) as pcsCount ')
            ->where('a.inw_shop_id', $labId)
            ->where('a.inw_status', 1)
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by =e.userId', 'left')
            ->join('inward_item_level as f', 'a.inw_id =f.init_inw_id', 'left')
            ->join('inward_item_roll_map as g', 'a.inw_id =g.iirm_inw_id', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }
    function purchaseInvoiceLevelData($inw_id)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.*,b.*,c.leg_name as suppName,d.leg_name as agentName,e.trans_comp_name')
            ->where('a.inw_id', $inw_id)
            ->join('inward_invoice_level_trail as b', 'a.inw_id=b.inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier=c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent=d.leg_id', 'left')
            ->join('mst_trans as e', 'a.inw_trans_by=e.trans_id', 'left')
            ->get()
            ->getRow();
    }
    function purchaseItemLevelData($inw_id)
    {
        return $this->db->table('inward_item_level as a')
            ->select('a.*,b.*,c.*')
            ->where('a.init_inw_id', $inw_id)
            ->join('mst_items as b', 'a.init_mat_id=b.item_id', 'left')
            ->join('mst_units as c', 'a.init_unit=c.munId', 'left')
            ->get()
            ->getResult();
    }
    function purchaseRollLevelData($inw_id)
    {
        return $this->db->table('inward_item_roll_map as a')
            ->select('a.*,b.*,c.*')
            ->where('a.iirm_inw_id', $inw_id)
            ->join('tbl_roll_stock as b', 'a.iirm_roll_id=b.roll_id', 'left')
            ->join('tbl_roll_verify as c', 'a.iirm_roll_id=c.trv_roll_id', 'left')
            ->get()
            ->getResult();
    }

    function updateRollLengthQty($rollId, $rollQty, $user_id, $netWt, $grossWt, $roll_sample_status, $foldLen)
    {
        $this->db->transStart(); // Transaction Started
        $output = 0;
        // Check whether similar length was updated before 
        $valueToUpdateRoll['roll_qty'] = $rollQty;
        $valueToUpdateRoll['roll_sample'] = $roll_sample_status;
        if (!empty($netWt)) {
            $valueToUpdateRoll['roll_net_wt'] = $netWt;
        }
        if (!empty($foldLen)) {
            $valueToUpdateRoll['roll_fold_len'] = $foldLen;
        }
        if (!empty($grossWt)) {
            $valueToUpdateRoll['roll_gross_wt'] = $grossWt;
        }
        $rollUpdateData = $this->getRowTableData('tbl_roll_verify', ['trv_roll_id' => $rollId]);
        if ($rollUpdateData) {
            // If Yes then Update The Value Log
            $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId], $valueToUpdateRoll);
            $this->updateTableData('tbl_roll_verify',  ['trv_roll_id' => $rollId], ['trv_roll_ver_lenght' => $rollQty, 'trv_by' => $user_id, 'trv_date' => date('Y-m-d H:i:s'), 'trv_net_wt' => $netWt, 'trv_gross_wt' => $grossWt, 'trv_fold_len' => $foldLen]);
            $output = 1;
        } else {
            // Else Insert & Update the qty
            $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollId]);
            $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId], $valueToUpdateRoll);
            $this->saveTableData(['trv_roll_id' => $rollId, 'trv_roll_org_lenght' =>  $rollData->roll_qty, 'trv_roll_ver_lenght' => $rollQty, 'trv_by' => $user_id, 'trv_date' => date('Y-m-d H:i:s'), 'trv_net_wt' => $netWt, 'trv_gross_wt' => $grossWt, 'trv_fold_len' => $foldLen], 'tbl_roll_verify');
            $output = 2;
        }
        $this->db->transComplete(); // Transaction Ended
        return $output;
    }

    function approvalRejectionPurchaseData($appRejectData, $inw_id, $status, $roll_id_data, $roll_location_data)
    {
        // Start the transaction
        $this->db->transStart();

        // Save rejection or approval data into `po_rejection_amend_copy`
        $this->saveTableData($appRejectData, 'inward_approval_record');

        // Update the status of the inward invoice record
        $this->updateTableData('inward_invoice_level', ['inw_id' => $inw_id], ['inw_status' => $status , 'inw_approved_date' => date('Y-m-d H:i:s'),'inw_approved_by' => $appRejectData['iar_by']]);
        if ($status == 3 || $status == 4) {
            // TODO: If needed, fetch roll data based on `inw_id` and update the roll table 
            // to set the roll status based on `$status`. You might need an additional function
            // here if roll data needs to be retrieved and updated.
            // $rollIds = $this->db->table('inward_item_roll_map as a')
            //     ->select('GROUP_CONCAT(a.iirm_roll_id SEPARATOR \',\') as rollIds')
            //     ->where('a.iirm_inw_id', $inw_id)
            //     ->get()
            //     ->getRow()->rollIds;
            // $rollIdsArray = explode(',', $rollIds);
            // $this->db->table('tbl_roll_stock')->whereIn('roll_id', $rollIdsArray)->update(['roll_status' => 1]);
            $output = [];
            for ($i = 0; $i < sizeof($roll_id_data); $i++) {
                $rollMappingData = array(
                    'roll_id' => $roll_id_data[$i],
                    'roll_status' => 1,
                    'roll_location' => $roll_location_data[$i],
                );
                $output[] = $rollMappingData;
            }
            $this->bulkUpdateTable('tbl_roll_stock', $output, ['roll_id']);
        }
        // Complete the transaction
       return $this->db->transComplete();
    }
    //  Purchase Entry PO Based 
    function createInwardPOBasedData($invoiceData, $items)
    {
        $this->db->transStart(); // Transaction Started
        // Insert Invoice Level Data
        $tnxType = $invoiceData['inw_tnx_type'];
        $lastEntryData = $this->getLastEntryInward($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->inw_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['inw_no'] = $poNo;
        $invoiceData['inw_tnx_inc_no'] = $incNo;
        $invoiceId = $this->saveTableData($invoiceData, $table = 'inward_invoice_level');

        // Insert PO Trail Data
        $invoiceTrailData['inw_id'] = $invoiceId;
        $this->saveTableData($invoiceTrailData, $table = 'inward_invoice_level_trail');

        foreach ($items as $item) {
            $itemData = [
                'init_mat_id' => $item['itemId'],
                'init_roll_lump' => $item['packingType'],
                'init_stock_type' => $item['stockType'],
                'init_no_pcs' => $item['pcs'],
                'init_qty' => $item['qty'],
                'init_unit' => $item['unit'],
                'init_rate' => $item['rate'],
            ];
            $itemData['init_inw_id'] = $invoiceId;
            $itemId = $this->saveTableData($itemData, $table = 'inward_item_level');
            // Insert Roll
            $output = [];
            $rollQty = $item['qty'] / $item['pcs'];
            for ($i = 0; $i <  $item['pcs']; $i++) {
                // get hsn no for each item 
                $itemHsn = $this->getRowTableData('mst_items', ['item_id' => $itemData['init_mat_id']]);
                $singleRollData = array(
                    'roll_shop' => $invoiceData['inw_shop_id'],
                    'roll_tnx_id' => $invoiceData['inw_tnx_type'],
                    'roll_stock_type' =>  $itemData['init_stock_type'],
                    'roll_pack_type' =>  $itemData['init_roll_lump'],
                    'roll_mat_id' => $itemData['init_mat_id'],
                    'roll_qty' => $rollQty,
                    'roll_hsn' =>   $itemHsn->item_hsn,
                    'roll_unit' => $itemData['init_unit'],
                    'roll_rate' => $itemData['init_rate'],
                    'roll_supplier' => $invoiceData['inw_supplier'],
                    'roll_source' => 1,
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'iirm_inw_id' => $invoiceId,
                    'iirm_item_id' =>  $itemId,
                    'iirm_roll_id' => $rollId,
                );
                $output[] = $rollMappingData;
            }
            $this->bulkInsertTable('inward_item_roll_map', $output);
        }
        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    // purchase return 
    // `purchase_return_invoice_level`(`pri_id`, `pri_shop`, `pri_tnx_type`, `pri_tnx_inc_no`, `pri_no`, `pri_date`, `pri_supplier`, `pri_trans_on`, `pri_trans_by`, `pri_add_by`, `pri_remark`) 
    function getLastEntryPurchaseReturn($tnxType)
    {
        return $this->db->table('purchase_return_invoice_level as a')
            ->where('a.pri_tnx_type', $tnxType)
            ->where('a.pri_tnx_inc_no!=', 0)
            ->orderBy('a.pri_id', 'desc')
            ->get()->getRow();
    }
    // inw_supplier
    // inw_id
    //inward_item_level
    // init_inw_id
    // inward_item_roll_map`(`iirm_id`, `iirm_inw_id`, `iirm_item_id`, `iirm_roll_id`, `iirm_sup_roll_no`, `iirm_sup_bale_no`
    //  `purchase_return_item_level`(`prit_pri_id`, `prit_roll_id`) V
    // function supplierRollList($supplierId, $shopId)
    // {
    //     return $this->db->table('tbl_roll_stock as a')
    //         ->select('a.*,b.*,c.*,d.*,e.*')
    //         ->join('inward_item_level as b', 'a.inw_id = b.init_inw_id', 'left')
    //         ->join('inward_item_roll_map as c', 'a.inw_id = c.iirm_inw_id', 'left')
    //         ->join('tbl_roll_stock as d', 'c.iirm_roll_id = d.roll_id', 'left')
    //         ->join('mst_units as e', 'b.init_unit = e.munId', 'left')
    //         ->where('a.inw_supplier', $supplierId)
    //         ->where('a.inw_shop_id', $shopId)
    //         ->whereIn('a.inw_status',[2,3,4])
    //         ->where('d.roll_status',1)
    //         ->where('d.roll_utilize', 0)
    //         ->get()
    //         ->getResult();
    // }
    function supplierRollList($supplierId, $shopId)
    {
        // BUFFq=> 2,3 => FONAL PARENT -> INQW ID ->
        return $stockData = $this->db->table('tbl_roll_stock as a')
            ->select('a.*,b.*,c.*,e.*')
            ->join('inward_item_roll_map as c', 'a.roll_id = c.iirm_roll_id', 'left')
            ->join('inward_item_level as b', 'c.iirm_item_id = b.init_item_id', 'left')
            ->join('mst_units as e', 'a.roll_unit = e.munId', 'left')
            ->where('a.roll_supplier', $supplierId)
            ->where('a.roll_shop', $shopId)
            ->where('a.roll_status', 1)
            ->where('a.roll_utilize', 0)
            ->get()
            ->getResult();
        // $finalStockData = []; // Manage the pcs fron Stock Data nd Biff Data
        // return $finalStockData;
        // return $this->db->table('inward_invoice_level as a,tbl_roll_stock as d')
        //     ->select('a.*,b.*,c.*,d.*,e.*')
        //     ->join('inward_item_level as b', 'a.inw_id = b.init_inw_id', 'left')
        //     ->join('inward_item_roll_map as c', 'a.inw_id = c.iirm_inw_id', 'left')
        //     // ->join('tbl_roll_stock as d', 'c.iirm_roll_id = d.roll_id', 'left')
        //     ->whereIn('a.inw_status', [2, 3, 4])
        //     ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
        //     ->where('d.roll_supplier', $supplierId)
        //     ->where('a.inw_supplier', $supplierId)
        //     ->where('d.roll_shop', $shopId)
        //     ->where('d.roll_status', 1)
        //     ->where('d.roll_utilize', 0)
        //     ->groupBy('d.roll_id')
        //     ->get()
        //     ->getResult();
    }
    function supplierInvoiceList($supplierId, $shopId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.inw_no,a.inw_id')
            ->where('a.inw_shop_id', $shopId)
            ->where('a.inw_supplier', $supplierId)
            ->whereIn('a.inw_status', [2, 3, 4])

            ->get()->getResult();
    }
    function supplierInvoiceCalList($supplierId, $shopId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('b.*')
            ->join('inward_invoice_level_trail b', 'a.inw_id = b.inw_id', 'left')
            ->where('a.inw_supplier', $supplierId)->where('a.inw_shop_id', $shopId)
            ->where('a.inw_supplier', $supplierId)
            ->get()->getResult();
    }
    function getSupplierAndCustomer()
    {
        return $this->db->table('tbl_ledger')
            ->whereIn('leg_type', [2, 3, 4])
            ->get()
            ->getResult();
    }
    function returnPurchaseRolls($roll_id, $invoiceData, $invoiceCalData, $tnxType)
    {
        // $this->db->transStart();
        $lastEntryData = $this->getLastEntryPurchaseReturn($tnxType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pri_tnx_inc_no + 1;
            $priNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $priNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['pri_no'] = $priNo;
        $invoiceData['pri_tnx_inc_no'] = $incNo;
        $priId = $this->saveTableData($invoiceData, 'purchase_return_invoice_level');
        $invoiceCalData['pri_id'] = $priId;
        $this->saveTableData($invoiceCalData, 'purchase_return_invoice_cal');
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];
            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'prit_pri_id' => $priId,
                    'prit_roll_id' => $roll_id[$i],
                ];
                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_out_date' => $invoiceData['pri_date'],
                    'roll_status' => 3,
                    'roll_utilize' => 6,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('purchase_return_item_level', $mapDataRoll);
                $output = $priId;
            }
        }
        // $this->db->transComplete();
        return $output;
    }
    function getListOfReturnRollEntries($listLimit, $shopId)
    {
        $builder =  $this->db->table('purchase_return_invoice_level as a')
            ->select('COUNT(b.prit_pri_id) as noOfRolls, a.*,e.userFirstName,l.leg_name')
            ->join('purchase_return_item_level as b', 'a.pri_id = b.prit_pri_id', 'left')
            ->join('user_tblregistration as e', 'a.pri_add_by = e.userId', 'left')
            ->join('tbl_ledger l', 'a.pri_supplier = l.leg_id', 'left')
            ->where('a.pri_shop', $shopId)
            ->orderBy('a.pri_id', 'desc')
            ->groupBy('a.pri_id');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        return $builder->get()
            ->getResult();
    }
    function getPurchaseReturnRolls($priId)
    {
        return $this->db->table('purchase_return_invoice_level as a')
            ->select('a.*,b.*,d.*,e.*')
            ->where('a.pri_id', $priId)
            ->join('purchase_return_item_level as b', 'a.pri_id = b.prit_pri_id', 'left')
            ->join('tbl_roll_stock as d', 'b.prit_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->where('d.roll_status', 3)
            ->where('d.roll_utilize', 6)
            ->get()
            ->getResult();
    }
    function deleteReturnPurchase($priId)
    {
        $this->db->transStart(); // Transaction Started
        // Fetch all roll IDs for this purchase return
        $rollsIdData = $this->db->table('purchase_return_item_level')
            ->select('prit_roll_id')
            ->where('prit_pri_id', $priId)
            ->get()
            ->getResultArray();
        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'prit_roll_id');
        // Delete from `purchase_return_item_level`
        $this->db->table('purchase_return_item_level')
            ->where('prit_pri_id', $priId)
            ->delete();
        // Delete from `purchase_return_invoice_cal`
        $this->db->table('purchase_return_invoice_cal')
            ->where('pri_id', $priId)
            ->delete();
        // Delete from `purchase_return_invoice_level`
        $this->db->table('purchase_return_invoice_level')
            ->where('pri_id', $priId)
            ->delete();
        // Update `tbl_roll_stock` to set roll_status and roll_utilize back to default values
        if (!empty($dbRollIds)) {
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $dbRollIds)
                ->update(['roll_status' => 1, 'roll_utilize' => 0]);
        }
        $this->db->transComplete(); // Transaction Ended
    }
    function updatePurchaseReturnData($priId, $invoiceData, $invoiceCalData, $roll_id)
    {
        $this->db->transStart(); // Transaction Started
        // Update Invoice Level Data
        $this->updateTableData('purchase_return_invoice_level', ['pri_id' => $priId], $invoiceData);
        // Update Invoice Cal Level Data
        $this->updateTableData('purchase_return_invoice_cal', ['pri_id' => $priId], $invoiceCalData);
        // Fetch all roll IDs for this purchase return from the database
        $rollsIdData = $this->db->table('purchase_return_item_level')
            ->select('prit_roll_id')
            ->where('prit_pri_id', $priId)
            ->get()
            ->getResultArray();
        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'prit_roll_id');
        // Delete from `purchase_return_item_level`
        $this->db->table('purchase_return_item_level')
            ->where('prit_pri_id', $priId)
            ->delete();
        // Update `tbl_roll_stock` to set roll_status and roll_utilize back to default values for deleted rolls
        if (!empty($dbRollIds)) {
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $dbRollIds)
                ->update(['roll_status' => 1, 'roll_utilize' => 0]);
        }
        // Insert new roll data
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];
            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'prit_pri_id' => $priId,
                    'prit_roll_id' => $roll_id[$i],
                ];
                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_out_date' => $invoiceData['pri_date'],
                    'roll_status' => 3,
                    'roll_utilize' => 6,
                ];

                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('purchase_return_item_level', $mapDataRoll);
            }
        }
        $this->db->transComplete(); // Transaction Ended
        return $priId;
    }

    function getItems()
    {
        // Align with MasterModal for Article→Shade pickers (Purchase / PO).
        return $this->db->table('mst_items as a')
            ->select('a.*,
                 parent.item_name AS parent_item_name,
                 parent.item_code AS parent_item_code,
                 GROUP_CONCAT(d.item_img SEPARATOR ",") AS images')
            ->join('mst_items as parent', 'parent.item_id = a.item_parent_id', 'left')
            ->join('item_imgs as d', 'd.item_img_id = a.item_id', 'left')
            ->where('a.item_status', 1)
            ->orderBy('a.item_code', 'ASC')
            ->orderBy('a.item_parent_id', 'ASC')
            ->orderBy('a.item_id', 'ASC')
            ->groupBy('a.item_id')
            ->get()->getResult();
    }

    /**
     * Parent / standalone articles for Article → Shade transaction pickers.
     */
    function getParentArticles()
    {
        return $this->db->table('mst_items')
            ->select('item_id, item_code, item_name, item_color, item_manufacturer, item_unit, item_hsn, item_parent_id')
            ->where('item_status', 1)
            ->where('(item_parent_id IS NULL OR item_parent_id = 0)', null, false)
            ->orderBy('item_id', 'ASC')
            ->get()
            ->getResult();
    }
    function deletePurchaseEntryData($inwId)
    {
        $this->db->transStart();
        // Fetch all roll IDs for this purchase entry from the database
        $rollsIdData = $this->db->table('inward_item_roll_map')
            ->select('iirm_roll_id')
            ->where('iirm_inw_id', $inwId)
            ->get()
            ->getResultArray();

        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'iirm_roll_id');

        // Delete the purchase entry and related data
        $this->deleteDataWithWhere('inward_invoice_level', ['inw_id' => $inwId]);
        $this->deleteDataWithWhere('inward_invoice_level_trail', ['inw_id' => $inwId]);
        $this->deleteDataWithWhere('inward_item_level', ['init_inw_id' => $inwId]);
        $this->deleteDataWithWhere('inward_item_roll_map', ['iirm_inw_id' => $inwId]);

        // Delete from `tbl_roll_stock` if roll IDs exist
        if (!empty($dbRollIds)) {
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $dbRollIds)
                ->delete();
        }

        $this->db->transComplete(); // Transaction Ended
        return $this->db->transStatus(); // Return transaction status
    }



    // --=============================== Purchase Short  ==============================--//

    function getListOfPurchaseEntriesForShort($shopId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.*,b.inw_total,c.leg_name as clientName')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
            ->where('a.inw_shop_id', $shopId)
            ->where('a.inw_status',3)
            ->whereNotIn('a.inw_id', function ($builder) {
                $builder->select('inw_id')
                    ->from('purchase_short_debit_note_map');            })
            ->get()->getResult();
    }

    function getPurchaseShortData($inwId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.*,b.inw_total,c.leg_name as clientName,SUM(it.init_qty) as orgLength,SUM(tv.roll_qty) as verifiedLength ,g.*')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('purchase_short_debit_note_map as f', 'a.inw_id = f.inw_id', 'left')
            ->join('inward_item_level as it', 'a.inw_id = it.init_inw_id', 'left')
            ->join('inward_item_roll_map as im', 'a.inw_id = im.iirm_inw_id', 'left')
            ->join('tbl_roll_stock as tv', 'im.iirm_roll_id = tv.roll_id', 'left')
            ->join('acc_tnxs_table as g', 'f.tnxs_id = g.att_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by = e.userId', 'left')
            ->where('a.inw_id', $inwId)
            ->get()->getRow();
        
    }

    function purchaseShortDebitList($startDate,$endDate,$listLimit,
    $labId){
        $builder = $this->db->table('purchase_short_debit_note_map as a')
            ->select('a.*,b.inw_no,b.inw_date,c.leg_name as clientName,d.userFirstName as addedName,e.*')
            ->join('inward_invoice_level as b', 'a.inw_id = b.inw_id', 'left')
            ->join('tbl_ledger as c', 'b.inw_supplier = c.leg_id', 'left')
            ->join('acc_tnxs_table as e', 'a.tnxs_id = e.att_id', 'left')
            ->join('user_tblregistration as d', 'e.tnx_add_by = d.userId', 'left')
            ->where('b.inw_shop_id',$labId)
            ->where('e.ref_table',9);
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('e.tnx_date >=', $startDate);
            $builder->where('e.tnx_date <=', $endDate);
        }
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        return $builder->get()->getResult();

    }
}
