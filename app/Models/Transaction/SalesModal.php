<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;
use PhpParser\Node\Stmt\Return_;

class SalesModal extends CommonModal
{
    function getLastEntryQuotation($tnxType)
    {
        return $this->db->table('quot_invoice_level as a')
            ->where('a.qoui_tnx_type', $tnxType)
            ->orderBy('a.qoui_id', 'desc')
            ->get()->getRow();
    }
    function getLastEntryDeliveryChallan($tnxType)
    {
        return $this->db->table('delivery_challan_invoice as a')
            ->where('a.dci_tnx_type', $tnxType)
            ->orderBy('a.dci_id', 'desc')
            ->get()->getRow();
    }

    function saveQuotationData($postData)
    {
        // $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $tnxType = $postData['qoui_tnx_type'];
        $lastEntryData = $this->getLastEntryQuotation($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->qoui_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $postInvoiceData = [
            'qoui_shop_id' => $postData['qoui_shop_id'],
            'qoui_tnx_type' => $postData['qoui_tnx_type'],
            'qoui_tnx_inc_no' => $incNo,
            'qoui_quot_no' => $poNo,
            'qoui_date' => $postData['qoui_date'],
            'qoui_ref_doc' => $postData['qoui_ref_doc'],
            'qoui_ref_date' => $postData['qoui_ref_date'],
            'qoui_supplier' => $postData['qoui_supplier'],
            'qoui_agent' => $postData['qoui_agent'],
            'qoui_shop_del' => $postData['qoui_shop_del'],
            'qoui_pay_term' => $postData['qoui_pay_term'],
            'qoui_del_date' => $postData['qoui_del_date'],
            'qoui_trans_on' => $postData['qoui_trans_on'],
            'qoui_trans_by' => $postData['qoui_trans_by'],
            'qoui_trans_mode' => $postData['qoui_trans_mode'],
            'qoui_remark' => $postData['qoui_remark'],
            'qoui_added_by' => $postData['qoui_added_by'],
        ];
        if (!empty($postData['qoui_term_days'])) {
            $postInvoiceData['qoui_term_days'] = $postData['qoui_term_days'];
        }
        $invoiceId = $this->saveTableData($postInvoiceData, $table = 'quot_invoice_level');

        $postInvoiceDataTrail = [
            'qoui_id' => $invoiceId,
            'qoui_item_total' => $postData['qoui_item_total'],
            'qoui_discount_per' => $postData['qoui_discount_per'],
            'qoui_discount_amt' => $postData['qoui_discount_amt'],
            'qoui_net_total' => $postData['qoui_net_total'],
            'qoui_gst_per' => $postData['qoui_gst_per'],
            'qoui_gst_amt' => $postData['qoui_gst_amt'],
            'qoui_frieght' => $postData['qoui_frieght'],
            'qoui_additional' => $postData['qoui_additional'],
            'qoui_round_status' => $postData['qoui_round_status'],
            'qoui_round_amt' => $postData['qoui_round_amt'],
            'qoui_total' => $postData['qoui_total'],
        ];
        $this->saveTableData($postInvoiceDataTrail, $table = 'quot_invoice_level_trail');

        // Separate item-level data (arrays)

        if (!empty($invoiceId)) {
            $output = [];
            for ($i = 0; $i < sizeof($postData['qouit_item']); $i++) {
                $data = array(
                    'qouit_quot_id' =>  $invoiceId,
                    'qouit_item' => $postData['qouit_item'][$i],
                    'qouit_qty' => $postData['qouit_qty'][$i],
                    'qouit_unit' => $postData['qouit_unit'][$i],
                    'qouit_rate' => $postData['qouit_rate'][$i],
                    'qouit_remark' => $postData['qouit_remark'][$i]
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('quot_item_level', $output);
        }
        // $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    //  Get list of PO's
    function getListOfQuotation($listLimit)
    {
        $builder = $this->db->table('quot_invoice_level as a, quot_invoice_level_trail as b')
            ->select('a.qoui_id,a.qoui_quot_no,a.qoui_date,a.qoui_status,b.qoui_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName')
            ->where('a.qoui_id = b.qoui_id')
            ->join('tbl_ledger as c', 'a.qoui_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.qoui_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.qoui_added_by =e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.qoui_id', 'desc');
        $builder->groupBy('a.qoui_id');
        return  $builder->get()->getResult();
    }
    //  Update PO Data
    function updateQuotationData($postData)
    {
        $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $postInvoiceData = [
            'qoui_date' => $postData['qoui_date'],
            'qoui_ref_doc' => $postData['qoui_ref_doc'],
            'qoui_ref_date' => $postData['qoui_ref_date'],
            'qoui_supplier' => $postData['qoui_supplier'],
            'qoui_agent' => $postData['qoui_agent'],
            'qoui_shop_del' => $postData['qoui_shop_del'],
            'qoui_pay_term' => $postData['qoui_pay_term'],
            'qoui_del_date' => $postData['qoui_del_date'],
            'qoui_trans_on' => $postData['qoui_trans_on'],
            'qoui_trans_by' => $postData['qoui_trans_by'],
            'qoui_trans_mode' => $postData['qoui_trans_mode'],
            'qoui_remark' => $postData['qoui_remark'],
        ];
        $poData =  $this->getRowTableData('quot_invoice_level', ['qoui_id' => $postData['poId']]);
        if ($poData->qoui_status == 2) { // if rejected then change status to amended
            $postInvoiceData['qoui_status'] = 1;
            $table = 'quot_rejection_amend_copy';
            $where = ['prac_quot_id' => $postData['poId']];
            $orderby = 'prac_id';
            $pattern = 'DESC';
            $latestEntry = $this->getRowTableWithOrderData($table, $where, $orderby, $pattern);
            $this->updateTableData($table = 'quot_rejection_amend_copy', ['prac_quot_id' => $postData['poId'], 'prac_id' => $latestEntry->prac_id], ['prac_ammnded_by' => $postData['qoui_trans_by'], 'prac_ammnded_date' => date('Y-m-d H:is')]);
        }

        if (!empty($postData['qoui_term_days'])) {
            $postInvoiceData['qoui_term_days'] = $postData['qoui_term_days'];
        }
        $this->updateTableData($table = 'quot_invoice_level', ['qoui_id' => $postData['poId']], $postInvoiceData);

        $postInvoiceDataTrail = [
            'qoui_item_total' => $postData['qoui_item_total'],
            'qoui_discount_per' => $postData['qoui_discount_per'],
            'qoui_discount_amt' => $postData['qoui_discount_amt'],
            'qoui_net_total' => $postData['qoui_net_total'],
            'qoui_gst_per' => $postData['qoui_gst_per'],
            'qoui_gst_amt' => $postData['qoui_gst_amt'],
            'qoui_frieght' => $postData['qoui_frieght'],
            'qoui_additional' => $postData['qoui_additional'],
            'qoui_round_status' => $postData['qoui_round_status'],
            'qoui_round_amt' => $postData['qoui_round_amt'],
            'qoui_total' => $postData['qoui_total'],
        ];
        $this->updateTableData($table = 'quot_invoice_level_trail', ['qoui_id' => $postData['poId']], $postInvoiceDataTrail,);
        // Separate item-level data (arrays)
        $this->deleteDataWithWhere('quot_item_level', ['qouit_quot_id' => $postData['poId']]);


        $output = [];
        for ($i = 0; $i < sizeof($postData['qouit_item']); $i++) {
            $data = array(
                'qouit_quot_id' =>  $postData['poId'],
                'qouit_item' => $postData['qouit_item'][$i],
                'qouit_qty' => $postData['qouit_qty'][$i],
                'qouit_unit' => $postData['qouit_unit'][$i],
                'qouit_rate' => $postData['qouit_rate'][$i],
                'qouit_remark' => $postData['qouit_remark'][$i]
            );
            $output[] = $data;
        }
        $this->bulkInsertTable('quot_item_level', $output);
        $this->db->transComplete(); // Transaction Ended
        return $postData['poId'];
    }
    // ================================ Pro forma Invoice===========================
    function getLastEntryProforma($tnxType)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->where('a.profo_tnx_type', $tnxType)
            ->where('a.profo_tnx_inc_no!=', 0)
            ->orderBy('a.profo_id', 'desc')
            ->get()->getRow();
    }
    function getStockOfShopPcsData($itemId, $shopId)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,supp.leg_name')
            ->join('tbl_ledger as supp', 'a.roll_supplier = supp.leg_id', 'left')
            ->where('a.roll_mat_id', $itemId)
            ->where('a.roll_shop', $shopId)
            ->where('a.roll_status', 1)
            ->orderBy('a.roll_supplier,a.roll_stk_date')
            ->get()
            ->getResult();
        return $builder;
    }
    function getProFormaAddedPcsData($itemId, $inwId, $invItemId)
    {

        return $this->db->table('proforma_item_roll_map as b,tbl_roll_stock as a')
            ->select('a.*')
            ->where('b.pirm_roll_id=a.roll_id')
            ->where('b.pirm_inw_id', $inwId)
            ->where('b.pirm_item_id', $invItemId)
            ->get()
            ->getResult();
    }
    function createProformaAndAddNewItemData($proformaData, $proformaTrailData, $itemData, $itemRoll)
    {
        $this->db->transStart(); // Start transaction

        // Insert Proforma Invoice Level Data
        $tnxType = $proformaData['profo_tnx_type'];
        $lastEntryData = $this->getLastEntryProforma($tnxType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->profo_tnx_inc_no + 1;
            $profoNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $profoNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $proformaData['profo_no'] = $profoNo;
        $proformaData['profo_tnx_inc_no'] = $incNo;
        $proformaId = $this->saveTableData($proformaData, 'proforma_invoice_level');

        // Insert Proforma Trail Data
        $proformaTrailData['profo_id'] = $proformaId;
        $this->saveTableData($proformaTrailData, 'proforma_invoice_level_trail');

        // Separate Item Level Data
        $itemData['proit_inw_id'] = $proformaId;
        $itemId = $this->saveTableData($itemData, 'proforma_item_level');

        // Insert Item Roll Data
        if (!empty($proformaId)) {
            $this->mapProformaItemRolls($proformaId, $itemId, $itemRoll);
        }


        $this->db->transComplete(); // End transaction
        return $proformaId;
    }
    function proformaDataDetail($proformaId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.*,b.*,c.leg_name as suppName,d.leg_name as agentName,e.trans_comp_name')
            ->where('a.profo_id', $proformaId)
            ->join('proforma_invoice_level_trail as b', 'a.profo_id=b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier=c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent=d.leg_id', 'left')
            ->join('mst_trans as e', 'a.profo_trans_by=e.trans_id', 'left')
            ->get()
            ->getRow();
    }

    function proformaItemDataDetail($proformaId)
    {
        return $this->db->table('proforma_item_level as a')
            ->select('a.*,b.*,c.*')
            ->where('a.proit_inw_id', $proformaId)
            ->join('mst_items as b', 'a.proit_mat_id=b.item_id', 'left')
            ->join('mst_units as c', 'a.proit_unit=c.munId', 'left')
            ->get()
            ->getResult();
    }
    function addNewItemToProformaInvoiceData($proformaId, $itemData, $itemRoll)
    {
        $this->db->transStart(); // Start transaction

        // Separate Item Level Data
        $itemData['proit_inw_id'] = $proformaId;
        $itemId = $this->saveTableData($itemData, 'proforma_item_level');

        // Insert Item Roll Data
        if (!empty($proformaId)) {
            $this->mapProformaItemRolls($proformaId, $itemId, $itemRoll);
        }


        $this->db->transComplete(); // End transaction
        return $proformaId;
    }
    function updateItemToProformaInvoiceData($itemId, $proformaId, $itemData, $itemRoll)
    {
        $this->db->transStart(); // Start transaction

        // Separate Item Level Data
        $itemData['proit_inw_id'] = $proformaId;
        $this->updateTableData('proforma_item_level', ['proit_item_id' => $itemId], $itemData);
        // Get Array of all Rolls From proforma_item_roll_map based on item Id
        $rolls = $this->getResultWhereData('proforma_item_roll_map', ['pirm_item_id' => $itemId]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->pirm_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from proforma_item_roll_map where Roll is Mapped for the Item
            $this->deleteDataWithWhere('proforma_item_roll_map', ['pirm_item_id' => $itemId]);
        }
        $this->mapProformaItemRolls($proformaId, $itemId, $itemRoll);

        $this->db->transComplete(); // End transaction
        return $proformaId;
    }

    private function normalizeItemRoll($itemRoll): array
    {
        if (is_string($itemRoll)) {
            $itemRoll = json_decode($itemRoll, true);
        }

        return is_array($itemRoll) ? $itemRoll : [];
    }

    private function mapProformaItemRolls($proformaId, $itemId, $itemRoll): void
    {
        $itemRoll = $this->normalizeItemRoll($itemRoll);
        $rollOutput = [];
        $output = [];

        foreach ($itemRoll as $roll) {
            if (is_object($roll)) {
                $roll = (array) $roll;
            }
            if (empty($roll['roll_id'])) {
                continue;
            }

            $rollOutput[] = [
                'roll_id' => $roll['roll_id'],
                'roll_status' => 2,
            ];
            $output[] = [
                'pirm_inw_id' => $proformaId,
                'pirm_item_id' => $itemId,
                'pirm_roll_id' => $roll['roll_id'],
            ];
        }

        if (!empty($rollOutput)) {
            $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
        }
        if (!empty($output)) {
            $this->bulkInsertTable('proforma_item_roll_map', $output);
        }
    }

    function getListOffProformaEntry($listLimit, $shopId)
    {
        $builder = $this->db->table('proforma_invoice_level as a, proforma_invoice_level_trail as b')
            ->select('a.profo_id,a.profo_no,a.profo_date,a.profo_status,b.profo_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName')
            ->where('a.profo_id = b.profo_id')
            ->where('a.profo_shop_id', $shopId)
            ->join('tbl_ledger as c', 'a.profo_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.profo_added_by =e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.profo_id', 'desc');
        $builder->groupBy('a.profo_id');
        return  $builder->get()->getResult();
    }
    /**
     * Deletes fabric item proforma data based on the provided proforma ID and item ID.
     *
     * This function performs the following operations:
     * 1. Starts a database transaction.
     * 2. Deletes the specified item from the 'proforma_item_level' table.
     * 3. Retrieves all rolls associated with the specified item from the 'proforma_item_roll_map' table.
     * 4. If rolls are found, updates their status to available (status 1) in the 'tbl_roll_stock' table.
     * 5. Deletes the mapping of the item from the 'proforma_item_roll_map' table.
     * 6. Completes the database transaction.
     *
     * @param int $proformaId The ID of the proforma.
     * @param int $itemId The ID of the item to be deleted.
     * @return void
     */
    function deleteFabricItemProformaData($proformaId, $itemId)
    {
        $this->db->transStart(); // Start transaction
        $this->deleteDataWithWhere('proforma_item_level', ['proit_item_id' => $itemId]);
        // Get Array of all Rolls From proforma_item_roll_map based on item Id
        $rolls = $this->getResultWhereData('proforma_item_roll_map', ['pirm_item_id' => $itemId]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->pirm_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from proforma_item_roll_map where Roll is Mapped for the Item
            $this->deleteDataWithWhere('proforma_item_roll_map', ['pirm_item_id' => $itemId]);
        }
        $this->db->transComplete(); // End transaction
    }

    function deleteProformaInvoiceData($profo_id)
    {
        $this->db->transStart(); // Start transaction

        $this->deleteDataWithWhere('proforma_invoice_level', ['profo_id' => $profo_id]);
        $this->deleteDataWithWhere('proforma_invoice_level_trail', ['profo_id' => $profo_id]);
        $this->deleteDataWithWhere('proforma_item_level', ['proit_inw_id' => $profo_id]);
        // Get Array of all Rolls From proforma_item_roll_map based on item Id
        $rolls = $this->getResultWhereData('proforma_item_roll_map', ['pirm_inw_id' => $profo_id]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->pirm_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from proforma_item_roll_map where Roll is Mapped for the Item
            $this->deleteDataWithWhere('proforma_item_roll_map', ['pirm_inw_id' => $profo_id]);
        }
        $this->db->transComplete(); // End transaction

    }
    function cancelProformaInvoiceData($profo_id)
    {
        $this->db->transStart(); // Start transaction

        $this->updateTableData('proforma_invoice_level', ['profo_id' => $profo_id], ['profo_status' => 5]);
        // Get Array of all Rolls From proforma_item_roll_map based on item Id
        $rolls = $this->getResultWhereData('proforma_item_roll_map', ['pirm_inw_id' => $profo_id]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->pirm_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

        }
        $this->db->transComplete(); // End transaction

    }

    function getStockOfShopPcsAllItemData($itemIds, $shopId)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,supp.leg_name')
            ->join('tbl_ledger as supp', 'a.roll_supplier = supp.leg_id', 'left')
            ->whereIn('a.roll_mat_id', $itemIds)
            ->where('a.roll_shop', $shopId)
            ->where('a.roll_status', 1)
            ->orderBy('a.roll_supplier,a.roll_stk_date')
            ->get()
            ->getResult();
    }

    function createProformaQuotBasedData($proformaData, $proformaTrailData, $items, $quotId)
    {
        $this->db->transStart(); // Start transaction

        // Generate Proforma Number
        $tnxType = $proformaData['profo_tnx_type'];
        $lastEntryData = $this->getLastEntryProforma($tnxType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->profo_tnx_inc_no + 1;
            $profoNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $profoNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $proformaData['profo_no'] = $profoNo;
        $proformaData['profo_tnx_inc_no'] = $incNo;

        // Insert Proforma Invoice Level Data
        $proformaId = $this->saveTableData($proformaData, 'proforma_invoice_level');

        // Insert Proforma Trail Data
        $proformaTrailData['profo_id'] = $proformaId;
        $this->saveTableData($proformaTrailData, 'proforma_invoice_level_trail');

        // Fetch Quotation Items
        $quotItems = $this->getResultWhereData('quot_item_level', ['qouit_quot_id' => $quotId]);

        // Insert Items into `proforma_item_level`
        $itemOutput = [];
        foreach ($quotItems as $quotItem) {
            $itemData = [
                'proit_inw_id' => $proformaId,
                'proit_mat_id' => $quotItem->qouit_item,
                'proit_no_pcs' => 0, // To be calculated from rolls
                'proit_qty' => 0,    // To be calculated from rolls
                'proit_unit' => $quotItem->qouit_unit,
                'proit_rate' => $quotItem->qouit_rate,
                'proit_remark' => $quotItem->qouit_remark,
                'proit_status' => 1 // Active status
            ];

            $itemId = $this->saveTableData($itemData, 'proforma_item_level');
            $itemOutput[$quotItem->qouit_item] = $itemId; // Map item to ID for rolls
        }

        // Process Roll Data
        $rollOutput = [];
        $rollMappings = [];
        foreach ($items as $roll) {
            $itemId = $roll['roll_mat_id'];
            if (!isset($itemOutput[$itemId])) {
                continue;
            }

            // Increment item data for quantity and pieces
            $this->incrementItemData($proformaId, $itemOutput[$itemId], $roll['roll_qty']);

            // Prepare roll status update
            $rollOutput[] = [
                'roll_id' => $roll['roll_id'],
                'roll_status' => 2 // Status for Proforma mapping
            ];

            // Prepare roll mapping data
            $rollMappings[] = [
                'pirm_inw_id' => $proformaId,
                'pirm_item_id' => $itemOutput[$itemId],
                'pirm_roll_id' => $roll['roll_id']
            ];
        }

        // Update Roll Stock Status
        if (!empty($rollOutput)) {
            $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
        }

        // Insert Roll Mappings
        if (!empty($rollMappings)) {
            $this->bulkInsertTable('proforma_item_roll_map', $rollMappings);
        }
        $this->updateTableData('quot_invoice_level', ['qoui_id' => $quotId], ['qoui_status' => 4]);
        $this->db->transComplete(); // End transaction

        return $proformaId;
    }

    private function incrementItemData($proformaId, $itemId, $quantity)
    {
        $sql = "
            UPDATE proforma_item_level
            SET 
                proit_no_pcs = proit_no_pcs + 1,
                proit_qty = proit_qty + ?
            WHERE 
                proit_inw_id = ? AND 
                proit_item_id = ?
        ";

        $this->db->query($sql, [(float)$quantity, $proformaId, $itemId]);
    }
    // ================================= Devliery Challan Quries=============================
    function getListOfProformaEntriesForDeliveryChallan($listLimit, $labId)
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('
                a.profo_id,
                a.profo_no,
                a.profo_date,
                a.profo_status,
                b.profo_total,
                c.leg_name as clientName,
                d.leg_name as agentName,
                e.userFirstName as addedName,
                COUNT(DISTINCT f.proit_item_id) as itemCount,
                COUNT(DISTINCT g.pirm_id) as pcsCount
            ')
            ->where('a.profo_shop_id', $labId)
            ->where('a.profo_status', 1)
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.profo_added_by = e.userId', 'left')
            ->join('proforma_item_level as f', 'a.profo_id = f.proit_inw_id', 'left')
            ->join('proforma_item_roll_map as g', 'a.profo_id = g.pirm_inw_id', 'left');

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }

        $builder->orderBy('a.profo_id', 'desc');
        $builder->groupBy('a.profo_id');

        return $builder->get()->getResult();
    }
    function proformaInvoiceLevelData($profoId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.*, b.*, c.leg_name as suppName, d.leg_name as agentName, e.trans_comp_name')
            ->where('a.profo_id', $profoId)
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('mst_trans as e', 'a.profo_trans_by = e.trans_id', 'left')
            ->get()
            ->getRow();
    }

    function proformaItemLevelData($profoId)
    {
        return $this->db->table('proforma_item_level as a')
            ->select('a.*, b.*, c.*')
            ->where('a.proit_inw_id', $profoId)
            ->join('mst_items as b', 'a.proit_mat_id = b.item_id', 'left')
            ->join('mst_units as c', 'a.proit_unit = c.munId', 'left')
            ->get()
            ->getResult();
    }

    function proformaRollLevelData($profoId)
    {
        $rows = $this->db->table('proforma_item_roll_map as a')
            ->select('a.*, b.*, c.*, map.iirm_sup_bale_no AS supplier_bale_no')
            ->where('a.pirm_inw_id', $profoId)
            ->join('tbl_roll_stock as b', 'a.pirm_roll_id = b.roll_id', 'left')
            ->join('tbl_roll_verify as c', 'a.pirm_roll_id = c.trv_roll_id', 'left')
            ->join('inward_item_roll_map as map', 'map.iirm_roll_id = a.pirm_roll_id', 'left')
            ->get()
            ->getResult();
        // Default packing bale from supplier bale (Ichalkaranji Dispatch Register)
        foreach ($rows as $row) {
            if (empty($row->dcr_bale_no) && !empty($row->supplier_bale_no)) {
                $row->dcr_bale_no = $row->supplier_bale_no;
            }
        }
        return $rows;
    }

    function createDeliveryChallanData($proformaIdToGet, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $dci_vehicle_no)
    {
        $this->db->transStart(); // Start transaction
        // get invoice no
        $delInvoiceData['dci_profo_id'] = $proformaIdToGet;
        $delInvoiceData['dci_tnx_type'] = $tnxType;
        $delInvoiceData['dci_date'] =  $dci_date;
        $delInvoiceData['dci_vehicle_no'] =  $dci_vehicle_no;
        $delInvoiceData['dci_by'] =  $user_id;
        $delInvoiceData['dci_timestamp'] =  date('Y-m-d H:i:s');

        $lastEntryData = $this->getLastEntryDeliveryChallan($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->dci_inc_no + 1;
            $delInvoiceData['dci_inc_no'] = $incNo;
            $delInvoiceData['dci_challan_no'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $delInvoiceData['dci_inc_no'] = $tnxData->tnx_num_starter;
            $delInvoiceData['dci_challan_no'] =  $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        // Insert delivery challan invoice data
        $deliveryChallanId =  $this->saveTableData($delInvoiceData, 'delivery_challan_invoice');

        // Update Proforma Invoice with New Status
        $where['profo_id'] = $proformaIdToGet;
        $proformaData['profo_status'] = 3;
        $this->updateTableData('proforma_invoice_level', $where, $proformaData);

        // Insert roll data
        // Prepare roll data for bulk insert
        $rollInsertData = [];
        $rollUpdateData = [];

        $StockModel = new \App\Models\StockModel();
        foreach ($roll_id_data as $index => $rollId) {
            $bale = $dcr_bale_no[$index] ?? null;
            if ($bale === null || $bale === '') {
                $bale = $StockModel->getSupplierBaleForRoll((int) $rollId);
            }
            // Data for bulk insert into `delivery_challan_roll`
            $rollInsertData[] = [
                'dcr_challan_id' => $deliveryChallanId,
                'dcr_roll_id' => $rollId,
                'dcr_bale_no' => $bale,
                'dcr_remark' => $dcr_remark[$index] ?? null,
            ];
            // Data for bulk update in `stock_rolls`
            $rollUpdateData[] = [
                'roll_id' => $rollId,
                'roll_status' => 3,
                'roll_utilize' => 1,
                'roll_out_date' => $dci_date,
            ];
        }
        // Bulk insert into `delivery_challan_roll`
        if (!empty($rollInsertData)) {
            $this->bulkInsertTable('delivery_challan_roll', $rollInsertData);
        }
        // Bulk update in `stock_rolls`
        if (!empty($rollUpdateData)) {
            $this->bulkUpdateTable('tbl_roll_stock', $rollUpdateData, 'roll_id');
        }
        $this->db->transComplete(); // End transaction

    }

    function getListOfDeliveryChallanBasedOnDate($listLimit, $labId, $startDate, $endDate)
    {
        $builder = $this->db->table('delivery_challan_invoice as x')
            ->select('
                x.dci_id,
                x.dci_challan_no,
                x.dci_date,
                a.profo_id,
                a.profo_no,
                a.profo_date,
                a.profo_status,
                b.profo_total,
                c.leg_name as clientName,
                d.leg_name as agentName,
                y.sri_no as returnNo,
                e.userFirstName as addedName,
                COUNT(DISTINCT f.proit_item_id) as itemCount,
                COUNT(DISTINCT g.pirm_id) as pcsCount
            ')
            ->where('a.profo_shop_id', $labId)
            ->join('proforma_invoice_level as a', 'x.dci_profo_id = a.profo_id', 'left')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('sales_return_invoice_level as y', 'a.profo_id = y.sri_profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('user_tblregistration as e', 'x.dci_by = e.userId', 'left')
            ->join('proforma_item_level as f', 'a.profo_id = f.proit_inw_id', 'left')
            ->join('proforma_item_roll_map as g', 'a.profo_id = g.pirm_inw_id', 'left');

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('DATE(x.dci_date) BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        }
        $builder->orderBy('x.dci_id', 'desc');
        $builder->groupBy('x.dci_id');

        return $builder->get()->getResult();
    }
    function deleteDeliveryChallanData($challanId, $proId)
    {
        $this->db->transStart(); // Start transaction

        $this->deleteDataWithWhere('delivery_challan_invoice', ['dci_id' => $challanId]);
        // Update proforma Invoice As Not Un Prepared From Same
        $where['profo_id'] = $proId;
        $proformaData['profo_status'] = 1;
        $this->updateTableData('proforma_invoice_level', $where, $proformaData);
        // Get Array of all Rolls From proforma_item_roll_map based on item Id
        $rolls = $this->getResultWhereData('delivery_challan_roll', ['dcr_challan_id' => $challanId]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->dcr_roll_id,
                    'roll_status' => 2, // Status 2 indicates on hold
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from proforma_item_roll_map where Roll is Mapped for the Item
            $this->deleteDataWithWhere('delivery_challan_roll', ['dcr_challan_id' => $challanId]);
        }
        $this->db->transComplete(); // End transaction

    }

    function deliveryChallanInvoiceLevelData($challanId)
    {
        return $this->db->table('delivery_challan_invoice as x')
            ->select('x.*,a.*,b.*, c.leg_name as suppName, d.leg_name as agentName, e.trans_comp_name')
            ->where('x.dci_id', $challanId)
            ->join('proforma_invoice_level as a', 'x.dci_profo_id = a.profo_id', 'left')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('mst_trans as e', 'a.profo_trans_by = e.trans_id', 'left')
            ->get()
            ->getRow();
    }

    function deliveryChallanItemLevelData($profoId)
    {
        return $this->db->table('proforma_item_level as a')
            ->select('a.*, b.*, c.*')
            ->where('a.proit_inw_id', $profoId)
            ->join('mst_items as b', 'a.proit_mat_id = b.item_id', 'left')
            ->join('mst_units as c', 'a.proit_unit = c.munId', 'left')
            ->get()
            ->getResult();
    }

    function deliveryChallanRollLevelData($challanId, $profoId)
    {
        return $this->db->table('delivery_challan_roll as a')
            ->select('a.*, b.*, c.*,x.*')
            ->where('a.dcr_challan_id', $challanId)
            ->join('proforma_item_roll_map as x', 'a.dcr_roll_id = x.pirm_roll_id AND x.pirm_inw_id=' . $profoId, 'left')
            ->join('tbl_roll_stock as b', 'a.dcr_roll_id = b.roll_id', 'left')
            ->join('tbl_roll_verify as c', 'a.dcr_roll_id = c.trv_roll_id', 'left')
            ->get()
            ->getResult();
    }
    function updateDeliveryChallan($challanIdUpdate, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $proformaIdUpdate, $dci_vehicle_no)
    {
        $this->db->transStart(); // Start transaction
        // get invoice no
        $delInvoiceData['dci_profo_id'] = $proformaIdUpdate;
        $delInvoiceData['dci_tnx_type'] = $tnxType;
        $delInvoiceData['dci_date'] =  $dci_date;
        $delInvoiceData['dci_vehicle_no'] =  $dci_vehicle_no;
        $delInvoiceData['dci_by'] =  $user_id;
        $delInvoiceData['dci_timestamp'] =  date('Y-m-d H:i:s');
        //get Delivery Challan Data
        $challanData = $this->getRowTableData('delivery_challan_invoice', ['dci_id' => $challanIdUpdate]);
        if ($challanData->dci_tnx_type != $tnxType) {
            $lastEntryData = $this->getLastEntryDeliveryChallan($tnxType);
            $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
            if (!empty($lastEntryData)) {
                $incNo = $lastEntryData->dci_inc_no + 1;
                $delInvoiceData['dci_inc_no'] = $incNo;
                $delInvoiceData['dci_challan_no'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
            } else {
                $delInvoiceData['dci_inc_no'] = $tnxData->tnx_num_starter;
                $delInvoiceData['dci_challan_no'] =  $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
            }
        }
        // Update delivery challan invoice data
        $deliveryChallanId =   $challanIdUpdate;
        $this->updateTableData('delivery_challan_invoice', ['dci_id' => $challanIdUpdate], $delInvoiceData);
        // delete existing roll entry
        $this->deleteDataWithWhere('delivery_challan_roll', ['dcr_challan_id' => $challanIdUpdate]);
        // Insert roll data
        // Prepare roll data for bulk insert
        $rollInsertData = [];
        $rollUpdateData = [];

        foreach ($roll_id_data as $index => $rollId) {
            // Data for bulk insert into `delivery_challan_roll`
            $rollInsertData[] = [
                'dcr_challan_id' => $deliveryChallanId,
                'dcr_roll_id' => $rollId,
                'dcr_bale_no' => $dcr_bale_no[$index] ?? null,
                'dcr_remark' => $dcr_remark[$index] ?? null,
            ];
            // Data for bulk update in `stock_rolls`
            $rollUpdateData[] = [
                'roll_id' => $rollId,
                'roll_status' => 3,
                'roll_utilize' => 1,
                'roll_out_date' => $dci_date,
            ];
        }
        // Bulk insert into `delivery_challan_roll`
        if (!empty($rollInsertData)) {
            $this->bulkInsertTable('delivery_challan_roll', $rollInsertData);
        }
        // Bulk update in `stock_rolls`
        if (!empty($rollUpdateData)) {
            $this->bulkUpdateTable('tbl_roll_stock', $rollUpdateData, 'roll_id');
        }
        $this->db->transComplete(); // End transaction
    }

    // --=============================== Sales Return  ==============================--//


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
    // sales return 
    // `sales_return_invoice_level`(`pri_id`, `sri_shop`, `sri_tnx_type`, `sri_tnx_inc_no`, `sri_no`, `sri_date`, `sri_supplier`, `sri_trans_on`, `sri_trans_by`, `sri_added_by`, `sri_remark`) 
    function getLastEntrySalesReturn($tnxType)
    {
        return $this->db->table('sales_return_invoice_level as a')
            ->where('a.sri_tnx_type', $tnxType)
            ->where('a.sri_tnx_inc_no!=', 0)
            ->orderBy('a.sri_id', 'desc')
            ->get()->getRow();
    }
    //new===========================================================================================
    function getItemSpecificToProfarmaChallan($proformaId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('b.roll_mat_id, d.item_name, MAX(b.roll_rate) as max_roll_rate, MAX(f.proit_rate) as sales_roll_rate, SUM(b.roll_qty) as total_qty')
            ->join('proforma_item_roll_map as c', 'a.profo_id = c.pirm_inw_id', 'left')
            ->join('tbl_roll_stock as b', 'c.pirm_roll_id = b.roll_id', 'left')
            ->join('proforma_item_level f', 'a.profo_id = f.proit_inw_id AND b.roll_mat_id = f.proit_mat_id ', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->where('a.profo_id', $proformaId)
            ->groupBy('b.roll_mat_id')
            ->get()->getResult();
    }


    function getRollSentList($proformaId)
    {
        # write a function to get corresponding values including actual HSN of material sent for proforma invoice
        return $this->db->table('proforma_item_roll_map as a')
            ->select('a.*, b.roll_no, b.roll_qty,b.roll_rate, b.roll_unit, b.roll_mat_id, h.thl_hsn as roll_hsn, d.item_name, e.uni_code')
            ->join('tbl_roll_stock as b', 'a.pirm_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('tbl_hsn_ledger as h', 'b.roll_hsn = h.thl_hsn_id', 'left')
            ->where('a.pirm_inw_id', $proformaId)
            ->get()->getResult();
    }


    function getRollReceivedListForSalesReturn($proformaId)
    {
        # write a function to get corresponding values for sales return
        return $this->db->table('sales_return_item_level as a')
            ->select('a.*, b.roll_no, b.roll_qty,b.roll_rate, b.roll_unit, b.roll_mat_id, d.item_name, e.uni_code, f.sri_no, f.sri_date, g.compName as shop_name')
            ->join('tbl_roll_stock as b', 'a.srit_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('sales_return_invoice_level as f', 'a.srit_sri_id = f.sri_id', 'left')
            ->join('mst_shop as g', 'f.sri_shop = g.compId', 'left')
            ->where('f.sri_profo_id', $proformaId)
            ->groupBy('b.roll_id')
            ->get()->getResult();
    }

    function getSupplierSpecificDelevaryChallanList($customerId)
    {
        return $this->db->table('proforma_invoice_level as a')

            ->select('a.profo_no,a.profo_id,a.profo_date,b.dci_challan_no,f.compName')
            ->join('delivery_challan_invoice as b', 'a.profo_id = b.dci_profo_id', 'left')
            ->join('mst_shop as f', 'a.profo_shop_id = f.compId', 'left')
            ->where('a.profo_supplier', $customerId)
            ->whereIn('a.profo_status', [2, 3, 4])
            ->get()->getResult();
    }
    function returnSalesRolls($roll_id, $roll_location, $invoiceData, $invoiceCalData, $tnxType, $roll_fold_len)
    {
        $this->db->transStart();
        $lastEntryData = $this->getLastEntrySalesReturn($tnxType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->sri_tnx_inc_no + 1;
            $sriNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $sriNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['sri_no'] = $sriNo;
        $invoiceData['sri_tnx_inc_no'] = $incNo;
        $sriId = $this->saveTableData($invoiceData, 'sales_return_invoice_level');
        $invoiceCalData['sri_id'] = $sriId;
        $this->saveTableData($invoiceCalData, 'sales_return_invoice_cal');
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];
            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'srit_sri_id' => $sriId,
                    'srit_roll_id' => $roll_id[$i],
                ];
                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_location' => $roll_location[$i],
                    'roll_fold_len' => $roll_fold_len[$i],
                    'roll_status' => 1,
                    'roll_utilize' => 0,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('sales_return_item_level', $mapDataRoll);
                $output = true;
            }
        }
        $this->db->transComplete();
        return $output;
    }

    function saveReturnSalesRolls($invoiceData, $rollData, $invoiceCalData, $tnxType)
    {

        // $this->db->transStart();
        //-------------------------------------------------------------------
        // Generate Invoice No Based on Last Entry
        $lastEntryData = $this->getLastEntrySalesReturn($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->sri_tnx_inc_no + 1;
            $sriNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $sriNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        // Set Variable to Invoice nos............................
        $invoiceData['sri_no'] = $sriNo;
        $invoiceData['sri_tnx_inc_no'] = $incNo;
        // Save the invoice level data
        $sriId = $this->saveTableData($invoiceData, 'sales_return_invoice_level');
        //---------------------------------------------------------------------
        $invoiceCalData['sri_id'] = $sriId;
        $this->saveTableData($invoiceCalData, 'sales_return_invoice_cal');
        //---------------------------------------------------------------------
        $Result = false;
        $output = [];
        $rollsData =  $this->getLastEntryRollStock($tnxType);
        if (!empty($rollsData)) {
            $rollIncNo = $rollsData->roll_inc_no + 1;
            $output['rollNo'] = $tnxData->tnx_rollPrefix . $rollIncNo;
            $output['rollIncNo'] = $rollIncNo;
            $output['rollPrefix'] = $tnxData->tnx_rollPrefix;
        } else {
            if ($tnxData->tnx_rollNum_starter) {
                $rollIncNo =  $tnxData->tnx_rollNum_starter;
            } else {
                $rollIncNo = 1;
            }
            $output['rollNo'] = $tnxData->tnx_rollPrefix . $incNo;
            $output['rollIncNo'] = $rollIncNo;
            $output['rollPrefix'] = $tnxData->tnx_rollPrefix;
        }
        if (!empty($sriId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                $singleRollData = array(
                    'roll_no'   => $output['rollPrefix'] . $rollIncNo,
                    'roll_inc_no' => $rollIncNo,
                    'roll_shop' => $invoiceData['sri_shop'],
                    'roll_tnx_id' => $invoiceData['sri_tnx_type'],
                    'roll_stock_type' =>  $invoiceData['sri_stock_type'],
                    'roll_pack_type' =>  $invoiceData['sri_roll_lump'],
                    'roll_mat_id' => $rollData['itemId'][$i],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $invoiceData['sri_hsn'],
                    'roll_stk_date' => $invoiceData['sri_date'],
                    'roll_in_date' => $invoiceData['sri_date'],
                    'roll_unit' => $rollData['roll_unit'][$i],
                    'roll_rate' => $rollData['roll_rate'][$i],
                    'roll_batch' => $rollData['roll_batch'][$i],
                    'roll_added_by' => $rollData['roll_added_by'],
                    'roll_supplier' => $rollData['roll_supplier'],
                    'roll_location' => $rollData['roll_location'][$i],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_fold_len' => $rollData['roll_fold_len'][$i],
                    'roll_source' => 1,
                    'roll_status' => 1,
                    'roll_sample' => $rollData['roll_sample'][$i],
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'srit_sri_id' => $sriId,
                    'srit_roll_id' => $rollId,
                    'sirt_roll_rate' => $rollData['Sales_roll_rate'][$i],

                );
                $rollIncNo++;
                $outputData[] = $rollMappingData;
            }
            $this->bulkInsertTable('sales_return_item_level', $outputData);
        }
        //---------------------------------------------------------------------
        // $this->db->transComplete();
        return $sriId;
    }


    //================================= To Edit
    function getSalesReturnInvoice($sriId) //-----------------------------(1)
    {
        return $this->db->table('sales_return_invoice_level as a')
            ->select('a.*,b.*,c.*,d.*,e.*')
            ->where('a.sri_id', $sriId)
            ->join('proforma_invoice_level b', 'a.sri_profo_id = b.profo_id', 'left')
            ->join('delivery_challan_invoice as e', 'b.profo_id = e.dci_profo_id', 'left')
            ->join('sales_return_item_level c', 'a.sri_id = c.srit_sri_id', 'left')
            ->join('sales_return_invoice_cal d', 'a.sri_id = d.sri_id', 'left')
            ->get()
            ->getRow();
    }

    // function getSalesReturnRolls($sriId) //-----------------------------(2)
    // {
    //     return $this->db->table('process_grn_item_level as a')
    //         ->join('tbl_roll_stock as b', 'a.pgit_roll_id = b.roll_id', 'left')
    //         ->where('a.pg_id', $sriId)
    //         ->groupBy('b.roll_id')
    //         ->get()
    //         ->getResult();
    // }

    function getItemSpecificToSalesSentChallan($processChallanId)
    {
        return $this->db->table('sales_return_item_level as a')
            ->select('b.roll_mat_id, d.item_name, MAX(b.roll_rate) as max_roll_rate, SUM(b.roll_qty) as total_qty')
            ->join('tbl_roll_stock as b', 'a.srit_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('sales_return_invoice_level ac', 'a.srit_sri_id = ac.sri_id')
            ->where('ac.sri_profo_id', $processChallanId)
            ->groupBy('b.roll_mat_id')
            ->get()->getResult();
    }

    function getRollReceivedListForEdit($proformaInvoiceId, $salesReturnId)
    {
        // Function to get corresponding values excluding rolls with a.srit_sri_id equal to $salesReturnId
        return $this->db->table('sales_return_item_level as a')
            ->select('a.*, b.roll_no, b.roll_qty, b.roll_unit, b.roll_mat_id, d.item_name, e.uni_code, f.sri_no, f.sri_date, g.compName as shop_name')
            ->join('tbl_roll_stock as b', 'a.srit_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('sales_return_invoice_level as f', 'a.srit_sri_id = f.sri_id', 'left')
            ->join('mst_shop as g', 'f.sri_shop = g.compId', 'left')
            ->where('f.sri_profo_id', $proformaInvoiceId)
            ->where('a.srit_sri_id !=', $salesReturnId) // Exclude rolls with a.srit_sri_id equal to $salesReturnId
            ->groupBy('b.roll_id')
            ->get()
            ->getResult();
    }


    function getListOfReturnRollEntries($listLimit, $shopId)
    {
        $builder =  $this->db->table('sales_return_invoice_level as a')
            ->select('COUNT(b.srit_sri_id) as noOfRolls, a.*,e.userFirstName,l.leg_name')
            ->join('sales_return_item_level as b', 'a.sri_id = b.srit_sri_id', 'left')
            ->join('user_tblregistration as e', 'a.sri_added_by = e.userId', 'left')
            ->join('tbl_ledger l', 'a.sri_customer = l.leg_id', 'left')
            ->where('a.sri_shop', $shopId)
            ->orderBy('a.sri_id', 'desc')
            ->groupBy('a.sri_id');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        return $builder->get()
            ->getResult();
    }


    //new===========================================================================================

    function customerRollList($customerId, $shopId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.*,b.*,c.*,d.*,e.*')
            ->join('proforma_item_level as b', 'a.profo_id = b.proit_inw_id', 'left')
            ->join('proforma_item_roll_map as c', 'a.profo_id = c.pirm_inw_id', 'left')
            ->join('tbl_roll_stock as d', 'c.pirm_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'b.proit_unit = e.munId', 'left')
            ->where('a.profo_supplier', $customerId)
            ->where('a.profo_shop_id', $shopId)
            ->whereIn('a.profo_status', [2, 3, 4])
            ->where('d.roll_status', 3)
            // ->where('d.roll_utilize', 0)
            ->get()
            ->getResult();
    }
    function profoRollsList($profo_id)
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('a.*,b.*,c.*,d.*,e.*')
            ->join('proforma_item_level as b', 'a.profo_id = b.proit_item_id', 'left')
            ->join('proforma_item_roll_map as c', 'a.profo_id = c.pirm_inw_id', 'left')
            ->join('tbl_roll_stock as d', 'c.pirm_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'b.proit_unit = e.munId', 'left');
        if ($profo_id != 'All') {
            $builder->where('a.profo_id', $profo_id);
        }
        if (!empty($statusList = [2, 3, 4])) {
            $builder->whereIn('a.profo_status', $statusList);
        }
        return  $builder->where('d.roll_status', 3)
            ->get()
            ->getResult();
    }

    function customerInvoiceCalList($customerId, $shopId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('b.*')
            ->join('proforma_invoice_level_trail b', 'a.profo_id = b.profo_id', 'left')
            ->where('a.profo_supplier', $customerId)->where('a.profo_shop_id', $shopId)
            ->where('a.profo_supplier', $customerId)
            ->get()->getResult();
    }
    function getSupplierAndCustomer()
    {
        return $this->db->table('tbl_ledger')
            ->select('tbl_ledger.*, tbl_led_contact.*')
            ->join('tbl_led_contact', 'tbl_ledger.leg_id = tbl_led_contact.tlc_led_id', 'left')
            ->whereIn('tbl_ledger.leg_type', [2, 3, 4])
            ->get()
            ->getResult();
    }

    function getLastEntryRollStock($tnxType)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->where('a.roll_tnx_id', $tnxType)
            ->where('a.roll_inc_no !=', 0)
            ->orderBy('a.roll_inc_no', 'desc')
            ->get()->getRow();
    }



    function getSalesReturnRolls($sriId)
    {
        return $this->db->table('sales_return_invoice_level as a')
            ->select('a.*,b.*,d.*,e.*')
            ->where('a.sri_id', $sriId)
            ->join('sales_return_item_level as b', 'a.sri_id = b.srit_sri_id', 'left')
            ->join('tbl_roll_stock as d', 'b.srit_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->where('d.roll_status', 1)
            // ->where('d.roll_utilize', 0)
            ->get()
            ->getResult();
    }
    function deleteReturnSales($sriId)
    {
        $this->db->transStart(); // Transaction Started
        // Fetch all roll IDs for this sales return

        $rolls = $this->getResultWhereData('sales_return_item_level', ['srit_sri_id' => $sriId]);

        if (!empty($rolls)) {
            // Check if any roll has roll_utilize status not equal to 0
            foreach ($rolls as $rollIdData) {
                $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdData->srit_roll_id]);
                if ($rollData->roll_utilize != 0) {
                    return false; // If any roll has roll_utilize status not equal to 0, return false
                }
                $this->deleteDataWithWhere('tbl_roll_stock', ['roll_id' => $rollIdData->srit_roll_id]);
            }
        }

        $this->deleteDataWithWhere('sales_return_item_level', ['srit_sri_id' => $sriId]);
        $this->deleteDataWithWhere('sales_return_invoice_cal', ['sri_id' => $sriId]);
        $this->deleteDataWithWhere('sales_return_invoice_level', ['sri_id' => $sriId]);


        $this->db->transComplete(); // Transaction Ended




    }
    // Update Sales Return Data


    function updateSalesReturnRolls($sriId, $invoiceData, $rollData, $invoiceCalData, $tnxType)
    {

        // $this->db->transStart();
        //-------------------------------------------------------------------
        // Generate Invoice No Based on Last Entry
        $oldReturnData = $this->getRowTableData('sales_return_invoice_level', ['sri_id' => $sriId]);
        if ($tnxType != $oldReturnData->sri_tnx_type) {
            $lastEntryData = $this->getLastEntrySalesReturn($tnxType);
            $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
            if (!empty($lastEntryData)) {
                $incNo = $lastEntryData->sri_tnx_inc_no + 1;
                $sriNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
            } else {
                $incNo =  $tnxData->tnx_num_starter;
                $sriNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
            }

            // Set Variable to Invoice nos............................
            $invoiceData['sri_no'] = $sriNo;
            $invoiceData['sri_tnx_inc_no'] = $incNo;
        }


        // Update invoice level data
        $this->updateTableData('sales_return_invoice_level', ['sri_id' => $sriId], $invoiceData);
        $this->updateTableData('sales_return_invoice_cal', ['sri_id' => $sriId], $invoiceCalData);
        // Get existing rolls
        $existingRolls = $this->getResultWhereData('sales_return_item_level', ['srit_sri_id' => $sriId]);
        $dbRollIds = array_column($existingRolls, 'srit_roll_id');
        // Get new roll IDs from $rollData
       $newRollIds = $rollData['roll_id'];
        $missingRollIds = array_diff($dbRollIds, $newRollIds);

        // Delete existing rolls and update their status
        if (!empty($missingRollIds)) {
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $missingRollIds)
                ->delete();
            $this->db->table('sales_return_item_level')
                ->whereIn('srit_roll_id', $missingRollIds)
                ->delete();
        }
        $rateMappingTemp = [];
        $outputData = [];
        $rollItemDataToUpdate = [];

        //---------------------------------------------------------------------
        if (!empty($sriId)) {
            

            $rollsData =  $this->getLastEntryRollStock($tnxType);
            $rollIncNo = !empty($rollsData) ? $rollsData->roll_inc_no + 1 : 1;
            $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                if ($rollData['roll_id'][$i] > 0) {
                    $rollDataToUpdate = [
                        'roll_id'   => $rollData['roll_id'][$i],
                        'roll_shop' => $invoiceData['sri_shop'],
                        'roll_tnx_id' => $invoiceData['sri_tnx_type'],
                        'roll_stock_type' =>  $invoiceData['sri_stock_type'],
                        'roll_pack_type' =>  $invoiceData['sri_roll_lump'],
                        'roll_mat_id' => $rollData['itemId'][$i],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $invoiceData['sri_hsn'],
                        'roll_stk_date' => $invoiceData['sri_date'],
                        'roll_in_date' => $invoiceData['sri_date'],
                        'roll_unit' => $rollData['roll_unit'][$i],
                        'roll_rate' => $rollData['roll_rate'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_added_by' => $rollData['roll_added_by'],
                        'roll_supplier' => $rollData['roll_supplier'],
                        'roll_location' => $rollData['roll_location'][$i],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_fold_len' => $rollData['roll_fold_len'][$i],
                        'roll_source' => 1,
                        'roll_status' => 1,
                        'roll_sample' => $rollData['roll_sample'][$i],
                    ];
                    $rollMappingToUpdateData = [
                        'sirt_roll_rate' => $rollData['Sales_roll_rate'][$i],
                        'srit_roll_id' => $rollData['roll_id'][$i]
                    ];
                    $this->updateTableData('sales_return_item_level', ['srit_roll_id' => $rollData['roll_id'][$i]], $rollMappingToUpdateData);
                    $rateMappingTemp[] = $rollMappingToUpdateData;
                    $rollItemDataToUpdate[] = $rollDataToUpdate;
                } else {
                    $singleRollData = [
                        'roll_no' => $tnxData->tnx_rollPrefix . $rollIncNo,
                        'roll_inc_no' => $rollIncNo,
                        'roll_shop' => $invoiceData['sri_shop'],
                        'roll_tnx_id' => $invoiceData['sri_tnx_type'],
                        'roll_stock_type' =>  $invoiceData['sri_stock_type'],
                        'roll_pack_type' =>  $invoiceData['sri_roll_lump'],
                        'roll_mat_id' => $rollData['itemId'][$i],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $invoiceData['sri_hsn'],
                        'roll_stk_date' => $invoiceData['sri_date'],
                        'roll_in_date' => $invoiceData['sri_date'],
                        'roll_unit' => $rollData['roll_unit'][$i],
                        'roll_rate' => $rollData['roll_rate'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_added_by' => $rollData['roll_added_by'],
                        'roll_supplier' => $rollData['roll_supplier'],
                        'roll_location' => $rollData['roll_location'][$i],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_fold_len' => $rollData['roll_fold_len'][$i],
                        'roll_source' => 1,
                        'roll_status' => 1,
                        'roll_sample' => $rollData['roll_sample'][$i],
                    ];

                    $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                    $rollMappingData = array(
                        'srit_sri_id' => $sriId,
                        'srit_roll_id' => $rollId,
                        'sirt_roll_rate' => $rollData['Sales_roll_rate'][$i]

                    );
                    $rollIncNo++;
                    $outputData[] = $rollMappingData;
                }
            }

            if (sizeof($outputData) > 0) {
                $this->bulkInsertTable('sales_return_item_level', $outputData);
            }
            if (sizeof($rollItemDataToUpdate) > 0) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollItemDataToUpdate, 'roll_id');
            }
            if (sizeof($rateMappingTemp) > 0) {
                $this->bulkUpdateTable('sales_return_item_level', $rateMappingTemp, 'srit_roll_id');
            }
        }
        //---------------------------------------------------------------------
        // $this->db->transComplete();
        return  $rateMappingTemp;
    }

































    function updateSalesReturnData($sriId, $invoiceData, $invoiceCalData, $roll_id, $roll_location, $roll_fold_len)
    {
        $this->db->transStart(); // Transaction Started
        // Update Invoice Level Data
        $this->updateTableData('sales_return_invoice_level', ['sri_id' => $sriId], $invoiceData);
        // Update Invoice Cal Level Data
        $this->updateTableData('sales_return_invoice_cal', ['sri_id' => $sriId], $invoiceCalData);
        // Fetch all roll IDs for this sales return from the database
        $rollsIdData = $this->db->table('sales_return_item_level')
            ->select('srit_roll_id')
            ->where('srit_sri_id', $sriId)
            ->get()
            ->getResultArray();
        // Extract roll IDs from the database result
        $dbRollIds = array_column($rollsIdData, 'srit_roll_id');
        // Delete from `sales_return_item_level`
        $this->db->table('sales_return_item_level')
            ->where('srit_sri_id', $sriId)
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
                    'srit_sri_id' => $sriId,
                    'srit_roll_id' => $roll_id[$i],
                ];
                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_location' => $roll_location[$i],
                    'roll_fold_len' => $roll_fold_len[$i],
                    'roll_status' => 1,
                    'roll_utilize' => 0,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('sales_return_item_level', $mapDataRoll);
            }
        }
        $this->db->transComplete(); // Transaction Ended
        return $sriId;
    }
}
