<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;
use LDAP\Result;

class JobWorkModal extends CommonModal

{
    // process_outward_item_level`(`po_poil_id`, `po_poil_roll_id`, `po_poil_remark`
    // `process_outward_invoice_level`(`poil_id`, `poil_shop_id`, `poil_tnx_type`, `poil_tnx_inc_no`, `poil_tnx_no`, `poil_date`, `poill_supplier`, `poil_process`, `poil_by`, `poil_remark`, `poil_status`, `poil_time_stamp`, `poil_rec_by`, `poil_rec_date`, `poil_rec_remark`, `poil_rec_time_stamp`, `poil_transporter`, `poil_vehicle_no`)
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

    function getSupplierAndCustomer()
    {
        return $this->db->table('tbl_ledger')
            ->select('tbl_ledger.*, tbl_led_contact.*')
            ->join('tbl_led_contact', 'tbl_ledger.leg_id = tbl_led_contact.tlc_led_id', 'left')
            ->whereIn('tbl_ledger.leg_type', [2, 3, 4])
            ->where('tbl_ledger.leg_status', 1)
            ->get()
            ->getResult();
    }
    function getLastEntryProcessOutward($tnxType)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->where('a.poil_tnx_type', $tnxType)
            ->where('a.poil_tnx_inc_no !=', 0)
            ->orderBy('a.poil_id', 'desc')
            ->get()->getRow();
    }
    function processOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId)
    {
        // $this->db->transStart();
        $lastEntryData = $this->getLastEntryProcessOutward($transType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $transType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->poil_tnx_inc_no + 1;
            $transNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $transNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $invoiceLevelData = [
            'poil_tnx_type' => $transType,
            'poil_tnx_inc_no' => $incNo,
            'poil_tnx_no' => $transNo,
            'poil_date' => $date,
            'poil_shop_id' => $shopId,
            'poil_process' => $process,
            'poil_supplier' => $supplier,
            'poil_remark' => $remark,
            'poil_by' => $loggedUserId,
            'poil_time_stamp' => date('Y-m-d H:i:s'),
            'poil_transporter' => $transporter,
            'poil_vehicle_no' => $vehicle_no,

        ];

        $tilId = $this->saveTableData($invoiceLevelData, 'process_outward_invoice_level');
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];

            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'po_poil_roll_id' => $roll_id[$i],
                    'po_poil_remark' => $roll_remark[$i],
                    'po_poil_id' => $tilId,
                ];

                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_status' => 3,
                    'roll_utilize' => 3,
                    'roll_out_date' => $date,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('process_outward_item_level', $mapDataRoll);
                $output = true;
            }
        }
        // $this->db->transComplete();
        return $output;
    }

    function getProcessOutwardRollsDetails($ProcessOutwardId)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.leg_name,g.trans_comp_name,h.userFirstName,')
            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('tbl_ledger as f', 'a.poil_supplier = f.leg_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.poil_transporter = g.trans_id', 'left')
            ->join('mst_process as i', 'a.poil_process = i.process_id', 'left')
            ->join('user_tblregistration as h', 'a.poil_by = h.userId', 'left')
            ->where('a.poil_id', $ProcessOutwardId)
            ->get()
            ->getRow();
    }
    function rollsItemDataDetail($poilID)
    {
        return $this->db->table('process_outward_item_level as a')
            ->select('a.*, c.roll_no, c.roll_id, c.roll_qty, c.roll_unit, c.roll_mat_id, c.roll_hsn, d.item_name, e.uni_name ,c.roll_location')
            ->join('tbl_roll_stock as c', 'a.po_poil_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->where('a.po_poil_id', $poilID)
            ->get()->getResult();
    }
    function transferParentItemDataDetail($poilID)
    {
        return $this->db->table('process_outward_item_level as a')
            ->select('a.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name ,c.roll_location')
            ->join('tbl_roll_stock as c', 'a.po_poil_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->where('a.po_poil_id', $poilID)
            ->groupBy('d.item_id')
            ->get()->getResult();
    }

    function getListProcessOutwardRolls($listLimit, $shopId)
    {
        $builder = $this->db->table('process_outward_invoice_level as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.leg_name,g.trans_comp_name,h.userFirstName ,i.process_name')
            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.poil_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.poil_by = h.userId', 'left')
            ->join('tbl_ledger as f', 'a.poil_supplier = f.leg_id', 'left')
            ->join('mst_process as i', 'a.poil_process = i.process_id', 'left')
            ->where('c.roll_shop', $shopId);
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.poil_id', 'desc');
        $builder->groupBy('a.poil_id');
        return  $builder->get()->getResult();
    }
    function deleteProcessOutwardRollData($poilID)
    {
        $this->db->transStart(); // Start transaction

        // Get Array of all Rolls From process_outward_item_level based on transfer Id
        $rolls = $this->getResultWhereData('process_outward_item_level', ['po_poil_id' => $poilID]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->po_poil_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                    'roll_utilize' => 0,

                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from process_outward_item_level where Roll is Mapped for the ProcessOutward
            $this->deleteDataWithWhere('process_outward_item_level', ['po_poil_id' => $poilID]);
        }

        // Delete from process_outward_invoice_level where ProcessOutward is recorded
        $this->deleteDataWithWhere('process_outward_invoice_level', ['poil_id' => $poilID]);

        $this->db->transComplete(); // End transaction
    }

    function updateProcessOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId, $poilID)
    {
        $this->db->transStart();
        // Invoice 12   ---+8( =>20 )= >12 => @21
        // Invoice Level Update
        // Apply delete Functionality for Rolls
        // Reinster the roll details

        $invoiceLevelData = [
            'poil_tnx_type' => $transType,
            'poil_tnx_no' => $transNo,
            'poil_date' => $date,
            'poil_shop_id' => $shopId,
            'poil_process' => $process,
            'poil_supplier' => $supplier,
            'poil_remark' => $remark,
            'poil_by' => $loggedUserId,
            'poil_time_stamp' => date('Y-m-d H:i:s'),
            'poil_transporter' => $transporter,
            'poil_vehicle_no' => $vehicle_no,

        ];
        $this->updateTableData('process_outward_invoice_level', ['poil_id' => $poilID], $invoiceLevelData);
        $rolls = $this->getResultWhereData('process_outward_item_level', ['po_poil_id' => $poilID]);
        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->po_poil_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                    'roll_utilize' => 0,
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from process_outward_item_level where Roll is Mapped for the ProcessOutward
            $this->deleteDataWithWhere('process_outward_item_level', ['po_poil_id' => $poilID]);
        }
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];

            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'po_poil_roll_id' => $roll_id[$i],
                    'po_poil_remark' => $roll_remark[$i],
                    'po_poil_id' => $poilID,
                ];

                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_status' => 3,
                    'roll_utilize' => 3,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('process_outward_item_level', $mapDataRoll);
                $output = true;
            }
        }

        $this->db->transComplete();
        return $output;
    }


    // prrocess Grn

    function getLastEntryProcessGrn($tnxType)
    {
        return $this->db->table('process_grn_invoice_level as a')
            ->where('a.pg_tnx_type', $tnxType)
            ->where('a.pg_tnx_inc_no !=', 0)
            ->orderBy('a.pg_id', 'desc')
            ->get()->getRow();
    }
    function getLastEntryRollStock($tnxType)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->where('a.roll_tnx_id', $tnxType)
            ->where('a.roll_inc_no !=', 0)
            ->orderBy('a.roll_inc_no', 'desc')
            ->get()->getRow();
    }

    function customerRollList($customerId, $shopId)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.*,d.*,e.*')
            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as d', 'b.po_poil_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->where('a.poil_supplier', $customerId)
            ->where('a.poil_shop_id', $shopId)
            ->whereIn('a.poil_status', [0])
            ->where(
                'd.roll_status',
                2
            )
            ->where(
                'd.roll_utilize',
                3
            )
            ->get()
            ->getResult();
    }
    function getItemsOnProcessNo($processNo)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.*,d.*,e.*')
            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as d', 'b.po_poil_roll_id = d.roll_id', 'left')
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->where('a.poil_id', $processNo)
            ->whereIn('a.poil_status', [0])
            ->where(
                'd.roll_status',
                2
            )
            ->where(
                'd.roll_utilize',
                3
            )
            ->orderBy('e.roll_supplier,e.roll_stk_date')
            ->get()
            ->getResult();
    }
    function customerInvoiceList(
        $customerId,
        $shopId
    ) {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.poil_tnx_no,a.poil_id,a.poil_date')
            ->where('a.poil_supplier', $customerId)
            ->where('a.poil_shop_id', $shopId)
            ->where(
                'a.poil_status',
                0
            )
            ->get()->getResult();
    }
    function removeLeadingZero($str)
    {
        // Extract the numeric part after the last slash
        $parts = explode('/', $str);
        $num = end($parts);
        // Remove leading zeros
        return ltrim($num, '0');
    }

    function addProcessGrnItem($invoiceData, $rollData, $invoiceCalData, $tnxType)
    {
        $this->db->transStart();
        //-------------------------------------------------------------------
        // Generate Invoice No Based on Last Entry
        $lastEntryData = $this->getLastEntryProcessGrn($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pg_tnx_inc_no + 1;
            $pgNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $pgNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        // Set Variable to Invoice nos............................
        $invoiceData['pg_no'] = $pgNo;
        $invoiceData['pg_tnx_inc_no'] = $incNo;
        // Save the invoice level data
        $pgId = $this->saveTableData($invoiceData, 'process_grn_invoice_level');
        //---------------------------------------------------------------------
        $invoiceCalData['pg_id'] = $pgId;
        $this->saveTableData($invoiceCalData, 'process_grn_invoice_cal');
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
        if (!empty($pgId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                $singleRollData = array(
                    'roll_no'   => $output['rollPrefix'] . $rollIncNo,
                    'roll_inc_no' => $rollIncNo,
                    'roll_shop' => $invoiceData['pg_shop'],
                    'roll_tnx_id' => $invoiceData['pg_tnx_type'],
                    'roll_stock_type' =>  $invoiceData['pg_stock_type'],
                    'roll_pack_type' =>  $invoiceData['pg_roll_lump'],
                    'roll_mat_id' => $rollData['itemId'][$i],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $invoiceData['pg_hsn'],
                    'roll_stk_date' => $invoiceData['pg_date'],
                    'roll_in_date' => $invoiceData['pg_date'],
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
                    'roll_source' => 4,
                    'roll_status' => 1,
                    'roll_sample' => $rollData['roll_sample'][$i],
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'pg_id' => $pgId,
                    'pgit_roll_id' => $rollId,
                );
                $rollIncNo++;
                $outputData[] = $rollMappingData;
            }
            $this->bulkInsertTable('process_grn_item_level', $outputData);
        }
        //---------------------------------------------------------------------
        $this->db->transComplete();
        return $pgId;
    }


    //================================= To Edit
    function getProcessGrnInvoice($pgId) //-----------------------------(1)
    {
        return $this->db->table('process_grn_invoice_level as a')
            ->select('a.*,b.*,c.*')
            ->where('a.pg_id', $pgId)
            ->join('process_outward_invoice_level b', 'a.pg_poil_id = b.poil_id', 'left')
            ->join('process_grn_invoice_cal c', 'a.pg_id = c.pg_id', 'left')
            ->get()
            ->getRow();
        $invoiceCalData[''] = $pgId;
        $this->saveTableData($invoiceCalData, '');
    }
    function getProcessGrnRolls($pgId) //-----------------------------(2)
    {
        return $this->db->table('process_grn_item_level as a')
            ->join('tbl_roll_stock as b', 'a.pgit_roll_id = b.roll_id', 'left')
            ->where('a.pg_id', $pgId)
            ->groupBy('b.roll_id')
            ->get()
            ->getResult();
    }
    function getRollReceivedListForEdit($processChallanId, $pgId)
    {
        // Function to get corresponding values excluding rolls with a.pd_id equal to $pgId
        return $this->db->table('process_grn_item_level as a')
            ->select('a.*, b.roll_no, b.roll_qty, b.roll_unit, b.roll_mat_id, h.thl_hsn as roll_hsn, d.item_name, e.uni_code, f.pg_no, f.pg_date, g.compName as shop_name')
            ->join('tbl_roll_stock as b', 'a.pgit_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('tbl_hsn_ledger as h', 'b.roll_hsn = h.thl_hsn_id', 'left')
            ->join('process_grn_invoice_level as f', 'a.pg_id = f.pg_id', 'left')
            ->join('mst_shop as g', 'f.pg_shop = g.compId', 'left')
            ->where('f.pg_poil_id', $processChallanId)
            ->where('a.pg_id !=', $pgId) // Exclude rolls with a.pd_id equal to $pgId
            ->groupBy('b.roll_id')
            ->get()
            ->getResult();
    }

    function getListOfProcessGrnRollEntries($listLimit, $shopId)
    {
        $builder =  $this->db->table('process_grn_invoice_level as a')
            ->select('COUNT(b.pg_id) as noOfRolls, a.*,e.userFirstName,l.leg_name,f.*')
            ->join(
                'process_grn_item_level as b',
                'a.pg_id = b.pg_id',
                'left'
            )
            ->join('user_tblregistration as e', 'a.pg_added_by = e.userId', 'left')
            ->join('process_outward_invoice_level as f', 'a.pg_poil_id = f.poil_id', 'left')

            ->join('tbl_ledger l', 'f.poil_supplier = l.leg_id', 'left')
            ->where(
                'a.pg_shop',
                $shopId
            )
            ->groupBy('a.pg_id')
            ->orderBy('a.pg_id', "DESC");
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        return $builder->get()
            ->getResult();
    }
    function getListOfProcessForceClosedGrnRoll($listLimit, $shopId)
    {
        $builder = $this->db->table('process_outward_invoice_level as f')
            ->select(
                "f.*, 
                (SELECT leg_id FROM tbl_ledger WHERE leg_id = f.poil_supplier LIMIT 1) as leg_id,
                (SELECT leg_name FROM tbl_ledger WHERE leg_id = f.poil_supplier LIMIT 1) as leg_name,
                (SELECT tlc_short_code FROM tbl_led_contact WHERE tlc_led_id = f.poil_supplier LIMIT 1) as tlc_short_code,
                (
                    SELECT COALESCE(SUM(rs.roll_qty), 0)
                    FROM process_outward_item_level as poi
                    LEFT JOIN tbl_roll_stock as rs ON poi.po_poil_roll_id = rs.roll_id
                    WHERE poi.po_poil_id = f.poil_id
                ) as qtySend,
                (
                    SELECT COALESCE(SUM(receiveRoll.roll_qty), 0)
                    FROM process_grn_invoice_level as pgInvoice
                    LEFT JOIN process_grn_item_level as pgItem ON pgInvoice.pg_id = pgItem.pg_id
                    LEFT JOIN tbl_roll_stock as receiveRoll ON pgItem.pgit_roll_id = receiveRoll.roll_id
                    WHERE pgInvoice.pg_poil_id = f.poil_id
                ) as qtyReceived,
                (
                    SELECT COUNT(DISTINCT pgInvoice.pg_id)
                    FROM process_grn_invoice_level as pgInvoice
                    WHERE pgInvoice.pg_poil_id = f.poil_id
                ) as grnCount",
                false
            )
            ->orderBy('f.poil_id', "DESC")
            ->where('f.poil_shop_id', $shopId);

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        return $builder->get()
            ->getResult();
    }


    function deleteProcessGrn($pgID)
    {
        $this->db->transStart(); // Start transaction
        // Get Array of all Rolls From physical_stock_item_roll_map based on pgID
        $rolls = $this->getResultWhereData('process_grn_item_level', ['pg_id' => $pgID]);

        if (!empty($rolls)) {
            // Check if any roll has roll_utilize status not equal to 0
            foreach ($rolls as $rollIdData) {
                $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdData->pgit_roll_id]);
                if ($rollData->roll_utilize != 0) {
                    return false; // If any roll has roll_utilize status not equal to 0, return false
                }
                $this->deleteDataWithWhere('tbl_roll_stock', ['roll_id' => $rollIdData->pgit_roll_id]);
            }
        }
        // Delete from physical_stock_item_roll_map where Roll is Mapped for the Physical Stock
        $this->deleteDataWithWhere('process_grn_item_level', ['pg_id' => $pgID]);
        $this->deleteDataWithWhere('process_grn_invoice_cal', ['pg_id' => $pgID]);
        // // Delete from physical_stock_invoice_level where Physical Stock is recorded
        $this->deleteDataWithWhere('process_grn_invoice_level', ['pg_id' => $pgID]);

        $this->db->transComplete(); // End transaction
        // return true;
    }



    function processOutwardRollsList($processInvId)
    {
        return $this->db->table('process_outward_item_level as b')
            ->select('d.*,e.*,SUM(child.roll_qty) as qtyReceived  ,SUM(grnRollStock.pgit_as_roll_qty) as asQty ,grnRollStock.pgit_as_roll_qty')
            ->where('b.po_poil_id', $processInvId)
            ->join('tbl_roll_stock as d', 'b.po_poil_roll_id = d.roll_id', 'left') // Let's get detail of original roll sent for processing
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->join('tbl_roll_stock as child', 'd.roll_id = child.roll_parent', 'left') // Join Roll Id Of CHile On Parent
            ->join('process_grn_item_level as grnRollStock', 'child.roll_id = grnRollStock.pgit_roll_id', 'left') // Join Roll Id Of CHile On Parent
            ->groupBy('d.roll_id')
            ->get()
            ->getResult();
    }

    function updateProcessGrnItem($pgId, $invoiceData, $rollData, $invoiceCalData, $tnxType)
    {
        $this->db->transStart();
        // Check Received TnxType matches the transaction saved in GRN Invoice Level.
        $oldDataGrn = $this->getRowTableData('process_grn_invoice_level', ['pg_id' => $pgId]);
        if ($tnxType != $oldDataGrn->pg_tnx_type) {
            $lastEntryData = $this->getLastEntryProcessGrn($tnxType);
            $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
            if (!empty($lastEntryData)) {
                $incNo = $lastEntryData->pg_tnx_inc_no + 1;
                $pgNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
            } else {
                $incNo =  $tnxData->tnx_num_starter;
                $pgNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
            }
            // Set Variable to Invoice nos............................
            $invoiceData['pg_no'] = $pgNo;
            $invoiceData['pg_tnx_inc_no'] = $incNo;
        }
        // Update invoice level data
        $this->updateTableData('process_grn_invoice_level', ['pg_id' => $pgId], $invoiceData);
        $this->updateTableData('process_grn_invoice_cal', ['pg_id' => $pgId], $invoiceCalData);
        // Get existing rolls
        $existingRolls = $this->getResultWhereData('process_grn_item_level', ['pg_id' => $pgId]);
        $dbRollIds = array_column($existingRolls, 'pgit_roll_id');
        // Get new roll IDs from $rollData
        $newRollIds = $rollData['roll_id'];
        $missingRollIds = array_diff($dbRollIds, $newRollIds);

        // Delete existing rolls and update their status
        if (!empty($missingRollIds)) {
            $this->db->table('tbl_roll_stock')
                ->whereIn('roll_id', $missingRollIds)
                ->delete();
            $this->db->table('process_grn_item_level')
                ->whereIn('pgit_roll_id', $missingRollIds)
                ->delete();
        }
        // Get DEtai for new roll no generation 
        if (!empty($pgId)) {
            $outputData = [];
            $rollItemDataToUpdate = [];
            $rollsData = $this->getLastEntryRollStock($tnxType);
            $rollIncNo = !empty($rollsData) ? $rollsData->roll_inc_no + 1 : 1;
            $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                // If roll ID exists, prepare for update
                if ($rollData['roll_id'][$i] > 0) {
                    $rollDataToUpdate = [
                        'roll_id' => $rollData['roll_id'][$i],
                        'roll_shop' => $invoiceData['pg_shop'],
                        'roll_stock_type' =>  $invoiceData['pg_stock_type'],
                        'roll_pack_type' =>  $invoiceData['pg_roll_lump'],
                        'roll_mat_id' => $rollData['itemId'][$i],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $invoiceData['pg_hsn'],
                        'roll_stk_date' => $invoiceData['pg_date'],
                        'roll_in_date' => $invoiceData['pg_date'],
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
                        'roll_source' => 4,
                        'roll_status' => 1,
                        'roll_sample' => $rollData['roll_sample'][$i],
                    ];
                    $rollItemDataToUpdate[] = $rollDataToUpdate;
                } else {
                    // Insert new rolls
                    $singleRollData = [
                        'roll_no' => $tnxData->tnx_rollPrefix . $rollIncNo,
                        'roll_inc_no' => $rollIncNo,
                        'roll_shop' => $invoiceData['pg_shop'],
                        'roll_tnx_id' => $invoiceData['pg_tnx_type'],
                        'roll_stock_type' =>  $invoiceData['pg_stock_type'],
                        'roll_pack_type' =>  $invoiceData['pg_roll_lump'],
                        'roll_mat_id' => $rollData['itemId'][$i],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_hsn' => $invoiceData['pg_hsn'],
                        'roll_stk_date' => $invoiceData['pg_date'],
                        'roll_in_date' => $invoiceData['pg_date'],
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
                        'roll_source' => 4,
                        'roll_status' => 1,
                        'roll_sample' => $rollData['roll_sample'][$i],
                    ];
                    $rollId = $this->saveTableData($singleRollData, 'tbl_roll_stock');
                    $rollMappingData = [
                        'pg_id' => $pgId,
                        'pgit_roll_id' => $rollId,
                    ];
                    $rollIncNo++;
                    $outputData[] = $rollMappingData;
                }
            }
            if (sizeof($outputData) > 0) {
                $this->bulkInsertTable('process_grn_item_level', $outputData);
            }
            if (sizeof($rollItemDataToUpdate) > 0) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollItemDataToUpdate, 'roll_id');
            }
        }
        $this->db->transComplete();
        return true;
    }

    function getSupplierSpecificOpenProcessChallanList($suppId)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.poil_tnx_no,a.poil_id,a.poil_date,f.compName')
            ->join('mst_shop as f', 'a.poil_shop_id = f.compId', 'left')
            ->where('a.poil_supplier', $suppId)
            ->where('a.poil_status', 0)
            ->get()->getResult();
    }
    function getItemSpecificToProcessSentChallan($processChallanId)
    {
        return $this->db->table('process_outward_item_level as a')
            ->select('b.roll_mat_id, d.item_name, MAX(b.roll_rate) as max_roll_rate, SUM(b.roll_qty) as total_qty')
            ->join('tbl_roll_stock as b', 'a.po_poil_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->where('a.po_poil_id', $processChallanId)
            ->groupBy('b.roll_mat_id')
            ->get()->getResult();
    }
    function getRollSentList($processChallanId)
    {
        # write a function to get corresponding values including actual HSN of material sent
        return $this->db->table('process_outward_item_level as a')
            ->select('a.*, b.roll_no, b.roll_qty, b.roll_unit, b.roll_mat_id, h.thl_hsn as roll_hsn, d.item_name, e.uni_code')
            ->join('tbl_roll_stock as b', 'a.po_poil_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('tbl_hsn_ledger as h', 'b.roll_hsn = h.thl_hsn_id', 'left')
            ->where('a.po_poil_id', $processChallanId)
            ->get()->getResult();
    }
    function getRollReceivedList($processChallanId)
    {
        # write a function to get corresponding values 
        return $this->db->table('process_grn_item_level as a')
            ->select('a.*, b.roll_no, b.roll_qty, b.roll_unit, b.roll_mat_id, h.thl_hsn as roll_hsn, d.item_name, e.uni_code, f.pg_no, f.pg_date, g.compName as shop_name')
            ->join('tbl_roll_stock as b', 'a.pgit_roll_id = b.roll_id', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'b.roll_unit = e.munId', 'left')
            ->join('tbl_hsn_ledger as h', 'b.roll_hsn = h.thl_hsn_id', 'left')
            ->join('process_grn_invoice_level as f', 'a.pg_id = f.pg_id', 'left')
            ->join('mst_shop as g', 'f.pg_shop = g.compId', 'left')
            ->where('f.pg_poil_id', $processChallanId)
            ->groupBy('b.roll_id')
            ->get()->getResult();
    }
}
