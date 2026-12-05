<?php

namespace App\Models;

use App\Models\CommonModal;

class StockModel extends CommonModal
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
    function getRoll($roll_no)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,unit.uni_name as unit')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left') // unit
            ->where('a.roll_status', 1)
            ->where('a.roll_status', 1)
            ->where('a.roll_no', $roll_no)
            ->orderBy('a.roll_id', 'desc')
            ->get()->getRow();
    }

    function getStockUnitData()
    {
        return $this->db->table('lums_to_roll_logs as a')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*')
            ->join('tbl_ledger as d', 'a.inw_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.inw_agent=  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.inw_shop_id= f.compId ', 'left') // join shop 
            ->join('tbl_led_contact as j', 'a.inw_supplier= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            // ->join('tbl_led_contact as j', 'a.poi_supplier= j.tlc_id ', 'left') // join Contact
            ->get()
            ->getRow();
    }


    function getRollAlphabet($rollNo)
    {
        // If rollNo already has '-', return 'a'
        // if (strpos($rollNo, '-') != false) {
        //     return 'aa';
        // }

        // Extract base roll number
        $baseRollNo = strstr($rollNo, '-', true) ?: $rollNo;
        // Fetch the last assigned roll number for this base
        $query = $this->db->table('tbl_roll_stock as a')
            ->like('a.roll_no', "$baseRollNo-%")
            ->orderBy('roll_no', 'DESC')
            ->get()
            ->getRow();

        // If no roll found, start with 'A'
        if (!$query) {
            return $query;
        }

        // Extract last alphabet from existing roll number
        $lastAlphabet = substr($query->roll_no, -1);

        // Ensure it's a letter and increment it
        if (ctype_alpha($lastAlphabet)) {
            return chr(ord($lastAlphabet));
        }

        // Default to 'A' if no valid alphabet is found
        return '';
    }

    function getStockOfItem($item, $shop)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.roll_no,a.roll_qty')
            ->where('a.roll_status', 1)
            ->where('a.roll_mat_id', $item)
            ->where('a.roll_shop', $shop)
            ->orderBy('a.roll_id', 'asc')
            ->get()->getResult();
    }


    function getRollsOfCutting($roll_no)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,item.*,unit.uni_name as unit')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left') // unit
            ->join('mst_items as item', 'item.item_id = a.roll_mat_id')
            ->where('a.roll_status', 1)
            ->where('a.roll_utilize', 0)
            ->where('a.roll_parent', $roll_no)
            ->orderBy('a.roll_id', 'asc')
            ->get()->getResult();
    }

    function saveRollAfterCutting($rollId, $today, $loggedShopId, $loggedUserId, $roll_no, $roll_qty, $roll_ramark,  $roll_location, $rollChecked_unit, $rollChecked_hsn, $rollChecked_roll_type, $rollChecked_stock_type, $roll_sample, $roll_fold_len)
    {
        $this->db->transStart();
        // Get data of existing roll
        $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollId]);
        if ($rollData->roll_status == 1) { // if available for cutting
            if (!empty($roll_no)) {
                $rollType = (!empty($rollChecked_roll_type)) ? $rollChecked_roll_type : $rollData->roll_pack_type;
                $rollHSN = (!empty($rollChecked_hsn)) ? $rollChecked_hsn : $rollData->roll_hsn;
                $rollUnit = (!empty($rollChecked_unit)) ? $rollChecked_unit : $rollData->roll_unit;
                $rollStockType = (!empty($rollChecked_stock_type)) ? $rollChecked_stock_type : $rollData->roll_stock_type;
                $mapTnxData = [
                    'tcbt_type' => 1,
                    'tcbt_stock_type' => $rollStockType,
                    'tcbt_pack_type' => $rollType,
                    'tcbt_unit' => $rollUnit,
                    'tcbt_by' => $loggedUserId,
                    'tcbt_date_time' => $today,
                ];
                $tnxRollID =  $this->saveTableData($mapTnxData, 'tbl_cut_bundle_tnx');
                $mapDataRoll = [];
                for ($i = 0; $i < count($roll_no); $i++) {
                    $rollDataToInsert = [
                        'roll_shop' => $loggedShopId,
                        'roll_no' => $roll_no[$i],
                        'roll_remark' => $roll_ramark[$i],
                        'roll_qty' => $roll_qty[$i],
                        'roll_fold_len' => $roll_fold_len[$i],
                        'roll_stock_type' => $rollStockType,
                        'roll_pack_type' => $rollType,
                        'roll_hsn' => $rollHSN,
                        'roll_unit' => $rollUnit,
                        'roll_stk_date' => $rollData->roll_stk_date,
                        'roll_in_date' => $today,
                        'roll_mat_id' => $rollData->roll_mat_id,
                        'roll_rate' => $rollData->roll_rate,
                        'roll_supplier' => $rollData->roll_supplier,
                        'roll_added_by' => $loggedUserId,
                        'roll_source' => 2,
                        'roll_status' => 1,
                        'roll_parent' => $rollId,
                        'roll_location' => $roll_location[$i],
                        'roll_sample' => $roll_sample[$i]
                    ];
                    $subRollID =  $this->saveTableData($rollDataToInsert, 'tbl_roll_stock');
                    $mapDataRoll[] = [
                        'tcbm_tcbt_id' => $tnxRollID,
                        'tcbm_parent' => $rollId,
                        'tcbm_child' => $subRollID
                    ];
                }
                $this->bulkInsertTable('tbl_cut_bundle_mapping', $mapDataRoll);
                $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId], ['roll_status' => 3,  'roll_utilize' => 2, 'roll_out_date' => $today]);
                $output = true;
            }
        } else {
            $output =  false;
        }
        $this->db->transComplete();
        return $output;
    }
    function updateRollAfterCutting($loggedUserId, $roll_qty, $roll_remark,  $roll_location, $roll_sample, $rollIdsForEdit, $roll_fold_len)
    {
        $this->db->transStart();
        $output = false;
        // Get data of existing roll
        if (!empty($rollIdsForEdit)) {
            for ($i = 0; $i < count($rollIdsForEdit); $i++) {
                $rollDataInsert = [
                    'roll_remark' => $roll_remark[$i],
                    'roll_qty' => $roll_qty[$i],
                    'roll_fold_len' => $roll_fold_len[$i],
                    'roll_added_by' => $loggedUserId,
                    'roll_location' => $roll_location[$i],
                    'roll_sample' => $roll_sample[$i]
                ];
                $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollIdsForEdit[$i], 'roll_status' => 1, 'roll_utilize' => 0], $rollDataInsert);
            }
            $output = true;
        }
        $this->db->transComplete();
        return $output;
    }


    // lump to roll
    function saveUnitConvert($rollId, $rollChecked, $loggedShopId, $loggedUserId, $today)
    // function saveUnitConvert($rollId, $toady, $loggedShopId, $loggedUserId, $rollChecked_unit, $rollChecked_roll_type, $rollChecked_stock_type, $rollChecked_item, $rollChecked_qty, $rollChecked_remark, $rollChecked_rate, $rollChecked_name)
    {
        $this->db->transStart();
        // get roll data 
        $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollId]);
        // Destructuring the rollChecked array
        $rollChecked_unit = $rollChecked['unit'];
        $rollChecked_stock_type = $rollChecked['stock_type'];
        $rollChecked_roll_type = $rollChecked['roll_type'];
        $rollChecked_item = $rollChecked['item'];
        $rollChecked_qty = $rollChecked['qty'];
        $rollChecked_fold_len = $rollChecked['fold_len'];
        $rollChecked_roll_sample = $rollChecked['sample'];
        $rollChecked_rate = $rollChecked['rate'];
        $rollChecked_remark = $rollChecked['remark'];

        if ($rollData->roll_status == 1) { // if available in stock
            // insert roll 
            $rollDataToInsert = [
                'roll_remark' => $rollChecked_remark,
                'roll_qty' => $rollChecked_qty,
                'roll_fold_len' => $rollChecked_fold_len,
                'roll_stock_type' => $rollChecked_stock_type,
                'roll_pack_type' => $rollChecked_roll_type,
                'roll_unit' => $rollChecked_unit,
                'roll_mat_id' => $rollChecked_item,
                'roll_rate' => $rollChecked_rate,
                'roll_sample' => $rollChecked_roll_sample
            ];

            $rollTnxDataToInsert = [
                'tovl_remark' => $rollData->roll_remark,
                'tovl_qty' => $rollData->roll_qty,
                'tovl_fold_len' => $rollData->roll_fold_len,
                'tovl_stock_type' => $rollData->roll_stock_type,
                'tovl_pack_type' => $rollData->roll_pack_type,
                'tovl_unit' => $rollData->roll_unit,
                'tovl_date_time' => $today,
                'tovl_item' => $rollData->roll_mat_id,
                'tovl_rate' => $rollData->roll_rate,
                'tovl_sample' => $rollData->roll_sample,
                'tovl_by' => $loggedUserId,
                'tovl_roll_id' => $rollData->roll_id
            ];

            $rollOldData = $this->getRowTableData('tbl_log_of_old_value', ['tovl_roll_id' => $rollId]);
            if ($rollOldData) {
                // Check if the roll ID in the old data matches the current roll ID
                if ($rollOldData->tovl_roll_id == $rollId) {
                    $this->deleteDataWithWhere('tbl_log_of_old_value', ['tovl_roll_id' => $rollId]);
                }
            }

            $this->saveTableData($rollTnxDataToInsert, 'tbl_log_of_old_value');

            // finshed the roll to convert
            $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId], $rollDataToInsert);
        } else {
            return false;
        }
        return $this->db->transComplete();
        // return $rollOldData;
    }

    function getListOfUnitConvertedTransactionData($limit, $startDate, $endDate, $shopId)
    {
        $query = $this->db->table('tbl_log_of_old_value as a')
            ->select('a.*,c.*,unit.uni_name as unitName, user.userFirstName as userName')
            ->join('tbl_roll_stock as c', 'a.tovl_roll_id = c.roll_id', 'left')
            ->join('user_tblregistration as user', 'a.tovl_by = user.userId', 'left') // user
            ->join('mst_units as unit', 'a.tovl_unit = unit.munId', 'left') // unit
            ->where('a.tovl_date_time >=', $startDate)
            ->where('a.tovl_date_time <=', $endDate)
            ->where('c.roll_shop', $shopId); // Add shop ID condition
        if ($limit !== 'all') {
            $query->limit($limit); // Add LIMIT clause if limit is not 'all'
        }

        return $query->get()->getResult();
    }

    function getListOfCutPieceTransactionData($limit, $startDate, $endDate, $shopId)
    {
        $query = $this->db->table('tbl_cut_bundle_tnx as a')
            ->select('a.*, COUNT(DISTINCT b.tcbm_child) as pcsCutCount, c.roll_no as parentNo, c.roll_id ,c.roll_utilize, unit.uni_name as unitName, user.userFirstName as userName')
            ->join('tbl_cut_bundle_mapping as b', 'a.tcbt_id = b.tcbm_tcbt_id', 'left')
            ->join('tbl_roll_stock as c', 'b.tcbm_parent = c.roll_id', 'left')
            ->join('user_tblregistration as user', 'a.tcbt_by = user.userId', 'left') // user
            ->join('mst_units as unit', 'a.tcbt_unit = unit.munId', 'left') // unit
            ->where('a.tcbt_type', 1)
            ->where('c.roll_out_date >=', $startDate)
            ->where('c.roll_out_date <=', $endDate)
            ->where('c.roll_shop', $shopId) // Add shop ID condition
            ->groupBy('a.tcbt_id');
        if ($limit !== 'all') {
            $query->limit($limit); // Add LIMIT clause if limit is not 'all'
        }

        return $query->get()->getResult();
    }


    function deleteUnitConvertedRollData($rollId)
    {
        $this->db->transStart();

        // get data old data 
        $rollOldData = $this->getRowTableData('tbl_log_of_old_value', ['tovl_roll_id' => $rollId]);
        $rollDataToInsert = [
            'roll_remark' => $rollOldData->tovl_remark,
            'roll_qty' => $rollOldData->tovl_qty,
            'roll_stock_type' => $rollOldData->tovl_stock_type,
            'roll_pack_type' => $rollOldData->tovl_pack_type,
            'roll_unit' => $rollOldData->tovl_unit,
            'roll_mat_id' => $rollOldData->tovl_item,
            'roll_rate' => $rollOldData->tovl_rate,
            'roll_sample' => $rollOldData->tovl_sample,
        ];
        $this->deleteDataWithWhere('tbl_log_of_old_value', ['tovl_roll_id' => $rollId]);
        $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId], $rollDataToInsert);
        return  $this->db->transComplete();;
    }

    // relocation
    function getRacksRollDetails($loc_name, $loggedShopId)
    {
        //`mst_room_location`(`loc_id`, `loc_room_id`, `loc_name`, `loc_status`)
        // `tbl_roll_stock`(`roll_id`, `roll_shop`, `roll_tnx_id`, `roll_inc_no`, `roll_no`, `roll_stock_type`, `roll_pack_type`, `roll_mat_id`, `roll_qty`, 
        // `roll_unit`, `roll_rate`, `roll_remark`, `roll_in_date`, `roll_out_date`, `roll_supplier`, `roll_added_by`, `roll_source`, `roll_status`,
        //  `roll_parent`, `roll_location`)

        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,b.*,c.*')
            ->join('mst_room_location as b', 'a.roll_location = b.loc_id ', 'left')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->where('a.roll_location', $loc_name)
            ->where('a.roll_shop', $loggedShopId)
            ->where('a.roll_status', 1)
            ->get()
            ->getResult();
    }
    function getDateRollDetails($date, $loggedShopId)
    {
        //`mst_room_location`(`loc_id`, `loc_room_id`, `loc_name`, `loc_status`)
        // `tbl_roll_stock`(`roll_id`, `roll_shop`, `roll_tnx_id`, `roll_inc_no`, `roll_no`, `roll_stock_type`, `roll_pack_type`, `roll_mat_id`, `roll_qty`, 
        // `roll_unit`, `roll_rate`, `roll_remark`, `roll_in_date`, `roll_out_date`, `roll_supplier`, `roll_added_by`, `roll_source`, `roll_status`,
        //  `roll_parent`, `roll_location`)

        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,b.*,c.*')
            ->join('mst_room_location as b', 'a.roll_location = b.loc_id ', 'left')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->where('a.roll_in_date', $date)
            ->where('a.roll_shop', $loggedShopId)
            ->where('a.roll_status', 1)


            ->get()
            ->getResult();
    }
    function getRollDetails($roll_name, $loggedShopId)
    {
        //`mst_room_location`(`loc_id`, `loc_room_id`, `loc_name`, `loc_status`)
        // `tbl_roll_stock`(`roll_id`, `roll_shop`, `roll_tnx_id`, `roll_inc_no`, `roll_no`, `roll_stock_type`, `roll_pack_type`, `roll_mat_id`, `roll_qty`, 
        // `roll_unit`, `roll_rate`, `roll_remark`, `roll_in_date`, `roll_out_date`, `roll_supplier`, `roll_added_by`, `roll_source`, `roll_status`,
        //  `roll_parent`, `roll_location`)

        return $this->db->table('tbl_roll_stock as a')
            ->select('a.*,b.*,c.*,unit.uni_name as unit')
            ->join('mst_room_location as b', 'a.roll_location = b.loc_id ', 'left')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left') // unit
            ->where('a.roll_no', $roll_name)
            ->where('a.roll_shop', $loggedShopId)
            ->where('a.roll_status', 1)
            ->get()
            ->getResult();
    }

    function UpdateRollLocation($rollIds, $rollNo, $rollLocationOld, $rollLocation, $loggedUserId, $loggedShopId, $today)
    {
        $this->db->transStart();
        // `roll_reloc_map`(`rrm_roll_no`, `rrm_old_loc`, `rrm_new_loc`, `rrm_added_by

        if (!empty($rollIds)) {
            $mapDataRoll = [];
            $tnxDataRoll = [
                'rlt_added_by' => $loggedUserId,
                'rlt_shop' => $loggedShopId,
                'rlt_date' => $today,
            ];

            $rltId = $this->saveTableData($tnxDataRoll, 'roll_loc_tnx');

            for ($i = 0; $i < count($rollIds); $i++) {
                $mapDataRoll[] = [
                    'rrm_roll_no' => $rollNo[$i],
                    'rrm_old_loc' => $rollLocationOld[$i],
                    'rrm_new_loc' => $rollLocation[$i],
                    'rrm_rlt_id' => $rltId,

                ];

                $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollIds[$i]], ['roll_location' => $rollLocation[$i]]);
            }

            $this->bulkInsertTable('roll_reloc_map', $mapDataRoll);
        } else {
            return false;
        }
        return $this->db->transComplete();
    }
    function getReallocateRollsDetails($startDate, $endDate, $limit, $loggedShopId)
    {
        // `roll_reloc_map`(`rrm_roll_no`, `rrm_old_loc`, `rrm_new_loc`, `rrm_added_by

        $query = $this->db->table('roll_loc_tnx as a')
            ->select('a.*,b.*, user.userFirstName as userName')
            ->join('roll_reloc_map as b', 'b.rrm_rlt_id = a.rlt_id', 'left')
            ->join('user_tblregistration as user', 'user.userId = a.rlt_added_by', 'left') // user

            ->where('a.rlt_shop', $loggedShopId)
            ->where('a.rlt_date >=', $startDate)
            ->where('a.rlt_date <=', $endDate);

        if ($limit !== 'all') {
            $query->limit($limit); // Add LIMIT clause if limit is not 'all'
        }

        return $query->get()->getResult();
    }
    // opning stock 
    function getStockDetails($startDate, $endDate, $loggedShopId)
    {
        // `tbl_roll_stock`(`roll_id`, `roll_shop`, `roll_tnx_id`, `roll_inc_no`, `roll_no`, `roll_stock_type`, `roll_pack_type`, `roll_mat_id`, `roll_qty`, 

        $query =  $this->db->table('tbl_roll_stock as a')
            ->select('a.*,b.*,c.*,unit.uni_name as unit,supp.leg_name as supplier,user.userFirstName as userName')
            ->join('mst_room_location as b', 'a.roll_location = b.loc_id ', 'left')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('user_tblregistration as user', 'a.roll_added_by = user.userId', 'left') // user
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left') // unit
            ->join('tbl_ledger as supp', 'a.roll_supplier = supp.leg_id', 'left')
            ->where('a.roll_in_date >=', $startDate)
            ->where('a.roll_in_date <=', $endDate)
            ->where('a.roll_shop', $loggedShopId)
            ->where('a.roll_status', 1)
            ->where('a.roll_source', 0);

        return $query->get()->getResult();
    }


    // function getLastRollNumberStartingWithOP($op)
    // {
    //     $query = $this->db->table('tbl_roll_stock as a')
    //         ->select('a.roll_no')
    //         ->like('a.roll_no', $op . '%', 'after')
    //         ->orderBy('LENGTH(a.roll_no)', 'DESC')
    //         ->orderBy('a.roll_no', 'DESC')
    //         ->limit(1)
    //         ->get()
    //         ->getRow();

    //     if ($query) {
    //         // Extract the digits after "OP" from the roll number
    //         preg_match('/OP(\d+)/', $query->roll_no, $matches);
    //         return isset($matches[1]) ? (int)$matches[1] : null;
    //     }

    //     return null; // Return null if no matching roll is found
    // }

    function getLastRollNumberStartingWithOP($op)
    {
        // Escape the input if setBind is not available
        $escapedOp = $this->db->escapeLikeString($op);

        // Query to fetch the last roll number
        $result = $this->db->table('tbl_roll_stock as a')
            ->select("MAX(CAST(SUBSTRING(a.roll_no, LENGTH('$escapedOp') + 1) AS UNSIGNED)) AS last_roll_no")
            ->like('a.roll_no', $op . '%', 'after') // Using sanitized input
            ->limit(1)
            ->get()
            ->getRow();

        return $result && $result->last_roll_no ? intval($result->last_roll_no) : null;
    }


    function saveOpeningStock($rollId, $rollNo, $stockType, $packType, $matId, $qty, $unit, $rate, $supplier, $location, $remark, $loggedUserId, $loggedShopId, $today, $roll_fold_len, $isSample, $netWeight, $GrossWeight, $roll_hsn)
    {
        // $this->db->transStart();
        $rNO = $this->getLastRollNumberStartingWithOP('OP');
        $roNo = 0;
        if ($rNO) {
            $roNo = $rNO;
        }

        if (!empty($rollNo)) {
            $mapDataRoll = [];
            for ($i = 0; $i < count($rollNo); $i++) {
                if (!empty($rollId[$i])) {
                    $updateDataRoll = [
                        'roll_shop' => $loggedShopId,
                        'roll_stock_type' => $stockType[$i],
                        'roll_no' => $rollNo[$i],
                        'roll_pack_type' => $packType[$i],
                        'roll_mat_id' => $matId[$i],
                        'roll_qty' => $qty[$i],
                        'roll_unit' => $unit[$i],
                        'roll_rate' => $rate[$i],
                        'roll_remark' => $remark[$i],
                        'roll_fold_len' => $roll_fold_len[$i],
                        'roll_supplier' => $supplier[$i],
                        'roll_hsn' => $roll_hsn[$i],
                        'roll_added_by' => $loggedUserId,
                        'roll_net_wt' => $netWeight[$i],
                        'roll_gross_wt' => $GrossWeight[$i],
                        'roll_sample' => $isSample[$i],
                        'roll_in_date' => $today,
                        'roll_stk_date' => $today,
                        'roll_location' => $location[$i],
                    ];
                    $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId[$i]], $updateDataRoll);
                } else {
                    $rollNoInc = ++$roNo;
                    $mapDataRoll[] = [
                        'roll_shop' => $loggedShopId,
                        'roll_tnx_id' => 0,
                        'roll_inc_no' => 0,
                        'roll_inc_no' => $rollNoInc,
                        'roll_no' => 'OP' . $rollNoInc,
                        'roll_stock_type' => $stockType[$i],
                        'roll_pack_type' => $packType[$i],
                        'roll_mat_id' => $matId[$i],
                        'roll_qty' => $qty[$i],
                        'roll_unit' => $unit[$i],
                        'roll_rate' => $rate[$i],
                        'roll_remark' => $remark[$i],
                        'roll_fold_len' => $roll_fold_len[$i],
                        'roll_supplier' => $supplier[$i],
                        'roll_net_wt' => $netWeight[$i],
                        'roll_gross_wt' => $GrossWeight[$i],
                        'roll_hsn' => $roll_hsn[$i],
                        'roll_sample' => $isSample[$i],
                        'roll_added_by' => $loggedUserId,
                        'roll_in_date' => $today,
                        'roll_stk_date' => $today,
                        'roll_location' => $location[$i],
                        'roll_status' => 1,
                        'roll_source' => 0
                    ];
                }
            }
            if (!empty($mapDataRoll)) {
                $this->bulkInsertTable('tbl_roll_stock', $mapDataRoll);
            }
        } else {
            return false;
        }
        return 1;
        // $this->db->transComplete();
    }

    //DOnt delete this function, it is used in opening stock
    // function saveOpeningStock($rollId, $rollNo, $stockType, $packType, $matId, $qty, $unit, $rate, $supplier, $location, $remark, $loggedUserId, $loggedShopId, $today, $roll_fold_len)
    // {
    //     $this->db->transStart();

    //     if (!empty($rollNo)) {
    //         $mapDataRoll = [];
    //         for ($i = 0; $i < count($rollNo); $i++) {
    //             if (!empty($rollId[$i])) {
    //                 $updateDataRoll = [
    //                     'roll_shop' => $loggedShopId,
    //                     'roll_no' => $rollNo[$i],
    //                     'roll_stock_type' => $stockType[$i],
    //                     'roll_pack_type' => $packType[$i],
    //                     'roll_mat_id' => $matId[$i],
    //                     'roll_qty' => $qty[$i],
    //                     'roll_unit' => $unit[$i],
    //                     'roll_rate' => $rate[$i],
    //                     'roll_remark' => $remark[$i],
    //                     'roll_fold_len' => $roll_fold_len[$i],
    //                     'roll_supplier' => $supplier[$i],
    //                     'roll_added_by' => $loggedUserId,
    //                     'roll_in_date' => $today,
    //                     'roll_stk_date' => $today,
    //                     'roll_location' => $location[$i],

    //                 ];
    //                 $this->updateTableData('tbl_roll_stock', ['roll_id' => $rollId[$i]], $updateDataRoll);
    //             } else {
    //                 $mapDataRoll[] = [
    //                     'roll_shop' => $loggedShopId,
    //                     'roll_tnx_id' => 0,
    //                     'roll_inc_no' => 0,
    //                     'roll_no' => $rollNo[$i],
    //                     'roll_stock_type' => $stockType[$i],
    //                     'roll_pack_type' => $packType[$i],
    //                     'roll_mat_id' => $matId[$i],
    //                     'roll_qty' => $qty[$i],
    //                     'roll_unit' => $unit[$i],
    //                     'roll_rate' => $rate[$i],
    //                     'roll_remark' => $remark[$i],
    //                     'roll_fold_len' => $roll_fold_len[$i],
    //                     'roll_supplier' => $supplier[$i],
    //                     'roll_added_by' => $loggedUserId,
    //                     'roll_in_date' => $today,
    //                     'roll_stk_date' => $today,
    //                     'roll_location' => $location[$i],
    //                     'roll_status' => 1,
    //                     'roll_source' => 0
    //                 ];
    //             }
    //         }
    //         if (!empty($mapDataRoll)) {
    //             $this->bulkInsertTable('tbl_roll_stock', $mapDataRoll);
    //         }
    //     } else {
    //         return false;
    //     }
    //     return $this->db->transComplete();
    // }

    // function getStockStatement($startDate, $endDate, $shopId)
    // {

    //     $query =  $this->db->table('tbl_roll_stock as a')
    //         ->select('a.*,b.*,c.*,unit.uni_name as unit,supp.leg_name as supplier,user.userFirstName as userName')
    //         ->join('mst_room_location as b', 'a.roll_location = b.loc_id ', 'left')
    //         ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
    //         ->join('user_tblregistration as user', 'a.roll_added_by = user.userId', 'left') // user
    //         ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left') // unit
    //         ->join('tbl_ledger as supp', 'a.roll_supplier = supp.leg_id', 'left')

    //         ->where('a.roll_in_date >=',$startDate)
    //         ->where('a.roll_in_date  <=',$endDate)
    //         ->where('a.roll_shop', $shopId)
    //         ->groupBy("a.roll_mat_id");


    //     return $query->get()->getResult();
    // }











    function getStockStatement($startDate, $endDate, $shopId)
    {
        return $this->db->table('mst_items as a')
            ->select('a.*,COALESCE(SUM(b.roll_qty),0) as stockQty,COALESCE(COUNT(DISTINCT b.roll_id),0) as countQty')
            ->join('tbl_roll_stock as b', 'a.item_id =b.roll_mat_id AND b.roll_shop=' . $shopId . ' AND b.roll_status=1', 'left')
            ->where('a.item_status', 1)
            ->groupBy('a.item_id')
            ->get()
            ->getResult();
    }

    function getAvgPauseTailorWise($startDate, $endDate, $tailorId)
    {
        $builder = $this->db->table('job_pause_record as a,job_operation_record as b,erp_usercredintials as c');
        $builder->select('
            c.userName as tailorName,
            COUNT(DISTINCT a.pauseId) as noOfPauses,
            SUM(CASE WHEN a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS TotalDuration,
            AVG(CASE WHEN a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS AVGDuration,
           
            SUM(CASE WHEN  b.job_type=1 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS TotalDurationCutting,
            AVG(CASE WHEN  b.job_type=1 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS AVGDurationCutting,

            SUM(CASE WHEN  b.job_type=2 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS TotalDurationDraft,
            AVG(CASE WHEN  b.job_type=2 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS AVGDurationDraft,

            SUM(CASE WHEN  b.job_type=3 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS TotalDurationTrail,
            AVG(CASE WHEN  b.job_type=3 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS AVGDurationTrail,

            SUM(CASE WHEN  b.job_type=4 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS TotalDurationStiching,
            AVG(CASE WHEN  b.job_type=4 AND a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN TIMEDIFF(a.pause_end,a.pause_start) END) AS AVGDurationStiching,
        ');
        $builder->where('a.pause_end BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        $builder->where('b.job_mast_tailor_id=c.id');
        $builder->where('a.job_operation_id=b.joid');
        if (!empty($tailorId)) {
            $builder->where('b.job_mast_tailor_id', $tailorId);
        }
        return $builder->groupBy('b.job_mast_tailor_id')->get()->getResult();
    }
    function getAccountsStatementReportData($startDate, $endDate)
    {
        $prev_date = date('Y-m-d', strtotime($startDate . ' -1 day'));
        $builder = $this->db->table('erp_user as a')
            ->select('
                SUM(CASE WHEN b.actnx_date<="' . $prev_date . '" AND b.actnx_inOutType =1 THEN b.actnx_amt WHEN b.actnx_date<="' . $prev_date . '" AND b.actnx_inOutType =0 THEN -b.actnx_amt ELSE  0 END) as opnBal,
                SUM(CASE WHEN b.actnx_inOutType=1 AND b.actnx_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN b.actnx_amt ELSE 0.00 END) as amtkRecived,
                SUM(CASE WHEN b.actnx_inOutType=0 AND b.actnx_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" THEN b.actnx_amt ELSE 0.00 END) as amtPaid,
                SUM(CASE WHEN b.actnx_date <="' . $endDate . '"  AND b.actnx_inOutType =1 THEN b.actnx_amt WHEN b.actnx_date <="' . $endDate . '"  AND b.actnx_inOutType =0 THEN -b.actnx_amt ELSE  0 END) as closBal,
                a.u_name,c.compId,c.compName')
            ->where('a.u_status', 1) // check if its live account
            ->where('a.u_type BETWEEN 11 AND 12'); // check 11 for cash and 12 for bank ledgers
        $builder->join('acc_transaction as b', 'a.erpUId=b.actnx_to', 'left');
        $builder->join('mst_shop as c', 'b.actnx_ShopId=c.compId', 'left');

        return $builder->groupBy('a.erpUId')->groupBy('c.compId')->get()->getResult();
    }


    function getFabricstockStatement($startDate, $endDate, $shopId, $itemType, $itemForm, $itemCategory, $itemFinishedForm, $itemColor, $itemPattern, $itemCount, $itemConstruction, $itemWidth, $itemYarn, $itemGsm, $itemWaving, $itemName, $keywords)
    {
        // Item  - InDate & OutDate
        // Opening Stock RN123 -> Inward 10 and Outward 11  -> 11 (Date Less That Start Date) 
        // Recvied Items
        // Issued Items
        // Closing Stock
        // group by item and unit
        // Calculate the previous date based on the given start date
        $prev_date = date('Y-m-d', strtotime($startDate . ' -1 day'));

        // Build the query to calculate opening stock, stock issued, stock received, and closing stock
        $builder = $this->db->table('tbl_roll_stock AS a')
            ->select('
            SUM(
                CASE
                    WHEN a.roll_in_date <= "' . $prev_date . '" AND (a.roll_out_date = "0000-00-00" OR a.roll_out_date >= "' . $startDate . '")  THEN a.roll_qty
                ELSE 0
                END
            ) AS openingStock,
            SUM(
                CASE
                    WHEN a.roll_in_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" AND (a.roll_source = 1 or  a.roll_source =  4 or a.roll_source = 5)  THEN a.roll_qty
                ELSE 0
                END
            ) AS stockReceived,
            SUM(
                CASE
                    WHEN a.roll_in_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" AND a.roll_source = 2 THEN a.roll_qty
                ELSE 0
                END
            ) AS stockCutting,
            SUM(
                CASE
                    WHEN a.roll_out_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" AND (a.roll_utilize = 1 or a.roll_utilize = 3 or a.roll_utilize = 6)  THEN a.roll_qty
                ELSE 0
                END
            ) AS stockOutward,
            SUM(
                CASE
                    WHEN a.roll_out_date BETWEEN "' . $startDate . '" AND "' . $endDate . '" AND (a.roll_utilize = 3 or a.roll_utilize = 2 or a.roll_utilize = 4 or a.roll_utilize = 5 ) THEN   a.roll_qty
                ELSE 0 
                END 
            ) AS stockIssued,
            SUM(
                CASE
                    WHEN DATE(a.roll_in_date) <= "' . $endDate . '" AND a.roll_status = 2 THEN a.roll_qty
                ELSE 0
                END
            ) AS stockOnHold,
             a.*,c.*,unit.uni_name')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left');


        if (!empty($itemType)) {
            $builder->where('c.item_type', $itemType);
        }
        if (!empty($itemForm)) {
            $builder->where('c.item_form', $itemForm);
        }
        if (!empty($itemCategory)) {
            $builder->where('c.item_category', $itemCategory);
        }
        if (!empty($itemFinishedForm)) {
            $builder->where('c.item_finished_form', $itemFinishedForm);
        }
        if (!empty($itemColor)) {
            $builder->where('c.item_color', $itemColor);
        }
        if (!empty($itemPattern)) {
            $builder->where('c.item_pattern', $itemPattern);
        }
        if (!empty($itemCount)) {
            $builder->where('c.item_count', $itemCount);
        }
        if (!empty($itemConstruction)) {
            $builder->where('c.item_construction', $itemConstruction);
        }
        if (!empty($itemWidth)) {
            $builder->where('c.item_width', $itemWidth);
        }
        if (!empty($itemYarn)) {
            $builder->where('c.item_yarn', $itemYarn);
        }
        if (!empty($itemGsm)) {
            $builder->where('c.item_gsm', $itemGsm);
        }
        if (!empty($itemWaving)) {
            $builder->where('c.item_waving', $itemWaving);
        }
        if (!empty($itemName)) {
            $builder->where('c.item_name', $itemName);
        }
        if (!empty($keywords)) {
            $builder->like('kw.keyword_name', $keywords);
        }
        $builder->groupBy('c.item_id')->groupBy('a.roll_unit');
        if ($shopId != 'All') {
            $builder->having('a.roll_shop', $shopId);
        }
        // Execute the query and return the result
        return
            $builder->get()->getResult();
    }

    // Report 
    function getFabricStockReport($startDate, $endDate, $shopId, $itemType, $itemForm, $itemCategory, $itemFinishedForm, $itemColor, $itemPattern, $itemCount, $itemConstruction, $itemWidth, $itemYarn, $itemGsm, $itemWaving, $itemName, $keywords)
    {
        // Item  - InDate & OutDate
        // Opening Stock RN123 -> Inward 10 and Outward 11  -> 11 (Date Less That Start Date) 
        // Recvied Items
        // Issued Items
        // Closing Stock
        // group by item and unit
        // Calculate the previous date based on the given start date
        $prev_date = date('Y-m-d', strtotime($startDate . ' -1 day'));

        // Build the query to calculate opening stock, stock issued, stock received, and closing stock
        $builder = $this->db->table('tbl_roll_stock AS a')
            ->select('
            SUM(
                CASE
                    WHEN a.roll_in_date <= "' . $startDate . '" AND (a.roll_out_date = "0000-00-00" OR a.roll_out_date >= "' . $startDate . '") THEN 1 ELSE 0
                END
            ) AS totalRolls,
            SUM(
                CASE
                    WHEN a.roll_in_date <= "' . $startDate . '" AND (a.roll_out_date = "0000-00-00" OR a.roll_out_date >= "' . $startDate . '") THEN a.roll_qty
                END
            ) AS stockQty,
          
         ,a.*,c.*,unit.uni_name,(SELECT img.item_img 
         FROM item_imgs AS img 
         WHERE img.item_img_id = a.roll_mat_id 
         LIMIT 1) AS item_img')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left');


        if (!empty($itemType)) {
            $builder->where('c.item_type', $itemType);
        }
        if (!empty($itemForm)) {
            $builder->where('c.item_form', $itemForm);
        }
        if (!empty($itemCategory)) {
            $builder->where('c.item_category', $itemCategory);
        }
        if (!empty($itemFinishedForm)) {
            $builder->where('c.item_finished_form', $itemFinishedForm);
        }
        if (!empty($itemColor)) {
            $builder->where('c.item_color', $itemColor);
        }
        if (!empty($itemPattern)) {
            $builder->where('c.item_pattern', $itemPattern);
        }
        if (!empty($itemCount)) {
            $builder->where('c.item_count', $itemCount);
        }
        if (!empty($itemConstruction)) {
            $builder->where('c.item_construction', $itemConstruction);
        }
        if (!empty($itemWidth)) {
            $builder->where('c.item_width', $itemWidth);
        }
        if (!empty($itemYarn)) {
            $builder->where('c.item_yarn', $itemYarn);
        }
        if (!empty($itemGsm)) {
            $builder->where('c.item_gsm', $itemGsm);
        }
        if (!empty($itemWaving)) {
            $builder->where('c.item_waving', $itemWaving);
        }
        if (!empty($itemName)) {
            $builder->where('c.item_name', $itemName);
        }
        if (!empty($keywords)) {
            $builder->like('kw.keyword_name', $keywords);
        }
        $builder->groupBy('a.roll_mat_id')->groupBy('a.roll_unit');
        if ($shopId != 'All') {
            $builder->having('a.roll_shop', $shopId);
        }
        return $builder->get()->getResult();
    }
    function getFabricStockData($shopId)
    {
        // Item  - InDate & OutDate
        // Opening Stock RN123 -> Inward 10 and Outward 11  -> 11 (Date Less That Start Date) 
        // Recvied Items
        // Issued Items
        // Closing Stock
        // group by item and unit
        // Calculate the previous date based on the given start date

        // Build the query to calculate opening stock, stock issued, stock received, and closing stock
        $builder = $this->db->table('tbl_roll_stock AS a')
            ->select('
            SUM(
                CASE
                    WHEN  a.roll_status != 0 AND  a.roll_status != 3 THEN 1 ELSE 0
                END
            ) AS totalRolls,
            SUM(
                CASE
                    WHEN a.roll_status != 0 AND  a.roll_status != 3 THEN a.roll_qty
                END
            ) AS stockQty,
                SUM(
                CASE
                    WHEN a.roll_status = 1 THEN a.roll_qty ELSE 0
                END
            ) AS availableQty,
            SUM(
                CASE
                    WHEN a.roll_status = 2 THEN a.roll_qty ELSE 0
                END
            ) AS onHoldQty,
          
         ,a.*,c.*,unit.uni_name,(SELECT img.item_img 
         FROM item_imgs AS img 
         WHERE img.item_img_id = a.roll_mat_id 
         LIMIT 1) AS item_img')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left')
            ->whereNotIn('a.roll_status', [0, 3]);

        $builder->groupBy('a.roll_mat_id')->groupBy('a.roll_unit');
        // if ($shopId != 'All') {
        //     $builder->having('a.roll_shop', $shopId);
        // }
        return $builder->get()->getResult();
    }
    function getStockCatalogData($shareId)
    {

        $itemData = $this->getResultWhereData('tbl_stock_share_map', ['tss_id' => $shareId]);
        $itemIds = array_column($itemData, 'item_id');

        $builder = $this->db->table('tbl_roll_stock AS a')
            ->select('
            SUM(
                CASE
                    WHEN  a.roll_status != 0 AND  a.roll_status != 3 THEN 1 ELSE 0
                END
            ) AS totalRolls,
            SUM(
                CASE
                    WHEN a.roll_status != 0 AND  a.roll_status != 3 THEN a.roll_qty
                END
            ) AS stockQty,
                SUM(
                CASE
                    WHEN a.roll_status = 1 THEN a.roll_qty ELSE 0
                END
            ) AS availableQty,
            SUM(
                CASE
                    WHEN a.roll_status = 2 THEN a.roll_qty ELSE 0
                END
            ) AS onHoldQty,
          
         ,c.*,a.*,unit.uni_name,(SELECT img.item_img 
         FROM item_imgs AS img 
         WHERE img.item_img_id = a.roll_mat_id 
         LIMIT 1) AS item_img')
            ->join('mst_items as c', 'c.item_id = a.roll_mat_id ', 'left')
            ->join('mst_units as unit', 'a.roll_unit = unit.munId', 'left')
            ->whereNotIn('a.roll_status', [0, 3]);

        $builder->groupBy('a.roll_mat_id')->groupBy('a.roll_unit');
        if (!empty($itemIds)) {
            $builder->whereIn('a.roll_mat_id', $itemIds);
        }
        return $builder->get()->getResult();
    }

    // stock  sahainring 



    function processSharingForm($exp_date, $show_qty, $show_brand, $selectedData, $filterData)
    {
        $formData = [
            'exp_date' => $exp_date,
            'show_qty' => $show_qty,
            'show_brand' => $show_brand,
            'filter_data' => $filterData,
        ];




        // Start transaction (optional, uncomment if needed)
        // $this->db->transStart();

        // Generate a random 16-character token
        $token = bin2hex(random_bytes(8));
        $formData['token'] = $token;
        // $formData['created_at'] = date('Y-m-d H:i:s'); // Add current timestamp

        // Save form data into the table
        $formId = $this->saveTableData($formData, 'tbl_stock_share');
        // Save selected data into the mapping table
        // Convert selectedData into an array
        if (!empty($selectedData)) {
            $selectedDataArray = explode(',', $selectedData); // Split string by commas

            $mapData = [];
            $uniqueSelectedData = array_unique(array_map('intval', $selectedDataArray)); // Remove duplicates and convert to integers

            foreach ($uniqueSelectedData as $item) {
                if ($item > 0) { // Ensure valid IDs
                    $mapData[] = [
                        'tss_id' => $formId,
                        'item_id' => $item,
                    ];
                }
            }

            if (!empty($mapData)) {
                $this->bulkInsertTable('tbl_stock_share_map', $mapData);
            }
        }
        return $token;
    }


    function getLastEntryTransfer($tnxType)
    {
        return $this->db->table('trans_invoice_lavel as a')
            ->where('a.til_tnx_type', $tnxType)
            ->where('a.til_tnx_inc_no!=', 0)
            ->orderBy('a.til_id', 'desc')
            ->get()->getRow();
    }
    function transferRolls($roll_id, $transType, $transNo, $date, $transShop, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId)
    {
        $this->db->transStart();
        $lastEntryData = $this->getLastEntryTransfer($transType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $transType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->til_tnx_inc_no + 1;
            $transNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $transNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $invoiceLevelData = [
            'til_tnx_type' => $transType,
            'til_tnx_inc_no' => $incNo,
            'til_tnx_no' => $transNo,
            'til_date' => $date,
            'til_shop_id' => $shopId,
            'til_to_shop_id' => $transShop,
            'til_remark' => $remark,
            'til_by' => $loggedUserId,
            'til_time_stamp' => date('Y-m-d H:i:s'),
            'til_transporter' => $transporter,
            'til_vehicle_no' => $vehicle_no,

        ];

        $tilId = $this->saveTableData($invoiceLevelData, 'trans_invoice_lavel');
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];

            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'tr_til_roll_id' => $roll_id[$i],
                    'tr_til_id' => $tilId,
                ];

                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_status' => 2,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('trans_item_leval', $mapDataRoll);
                $output = true;
            }
        }
        $this->db->transComplete();
        return $output;
    }

    function getTransferRollsDetails($TransferId)
    {
        return $this->db->table('trans_invoice_lavel as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.compName,g.trans_comp_name,h.userFirstName')
            ->join('trans_item_leval as b', 'a.til_id = b.tr_til_id', 'left')
            ->join('tbl_roll_stock as c', 'b.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_shop as f', 'a.til_to_shop_id = f.compId', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.til_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.til_by = h.userId', 'left')
            ->where('a.til_id', $TransferId)
            ->get()
            ->getRow();
    }
    function transferRollsItemDataDetail($transferId)
    {
        return $this->db->table('trans_item_leval as a')
            ->select('a.*, c.roll_no, c.roll_id, c.roll_qty, c.roll_unit, c.roll_mat_id, c.roll_hsn, d.item_name, e.uni_name ,c.roll_location')
            ->join('tbl_roll_stock as c', 'a.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->where('a.tr_til_id', $transferId)
            ->get()->getResult();
    }
    function transferParentItemDataDetail($transferId)
    {
        return $this->db->table('trans_item_leval as a')
            ->select('a.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name ,c.roll_location')
            ->join('tbl_roll_stock as c', 'a.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->where('a.tr_til_id', $transferId)
            ->groupBy('d.item_id')
            ->get()->getResult();
    }

    function getListTransferRollsEntry($listLimit, $shopId)
    {
        $builder = $this->db->table('trans_invoice_lavel as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.compName,g.trans_comp_name,h.userFirstName')
            ->join('trans_item_leval as b', 'a.til_id = b.tr_til_id', 'left')
            ->join('tbl_roll_stock as c', 'b.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.til_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.til_by = h.userId', 'left')
            ->join('mst_shop as f', 'a.til_to_shop_id = f.compId', 'left')
            ->where('c.roll_shop', $shopId);
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.til_id', 'desc');
        $builder->groupBy('a.til_id');
        return  $builder->get()->getResult();
    }
    function deleteTransferRollData($transferId)
    {
        $this->db->transStart(); // Start transaction

        // Get Array of all Rolls From trans_item_leval based on transfer Id
        $rolls = $this->getResultWhereData('trans_item_leval', ['tr_til_id' => $transferId]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->tr_til_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from trans_item_leval where Roll is Mapped for the Transfer
            $this->deleteDataWithWhere('trans_item_leval', ['tr_til_id' => $transferId]);
        }

        // Delete from trans_invoice_lavel where Transfer is recorded
        $this->deleteDataWithWhere('trans_invoice_lavel', ['til_id' => $transferId]);

        $this->db->transComplete(); // End transaction
    }

    function updateTransferRolls($roll_id, $transType, $transNo, $date, $transShop, $remark, $loggedUserId, $shopId, $transporter, $transferId, $vehicle_no)
    {
        $this->db->transStart();
        // Invoice 12   ---+8( =>20 )= >12 => @21
        // Invoice Level Update
        // Apply delete Functionality for Rolls
        // Reinster the roll details

        $invoiceLevelData = [
            'til_tnx_type' => $transType,
            'til_tnx_no' => $transNo,
            'til_date' => $date,
            'til_shop_id' => $shopId,
            'til_to_shop_id' => $transShop,
            'til_remark' => $remark,
            'til_by' => $loggedUserId,
            'til_time_stamp' => date('Y-m-d H:i:s'),
            'til_transporter' => $transporter,
            'til_vehicle_no' => $vehicle_no,

        ];
        $this->updateTableData('trans_invoice_lavel', ['til_id' => $transferId], $invoiceLevelData);
        $rolls = $this->getResultWhereData('trans_item_leval', ['tr_til_id' => $transferId]);
        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->tr_til_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from trans_item_leval where Roll is Mapped for the Transfer
            $this->deleteDataWithWhere('trans_item_leval', ['tr_til_id' => $transferId]);
        }
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];

            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'tr_til_roll_id' => $roll_id[$i],
                    'tr_til_id' => $transferId,
                ];

                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_status' => 2,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('trans_item_leval', $mapDataRoll);
                $output = true;
            }
        }

        $this->db->transComplete();
        return $output;
    }

    function getListReceiveRollsEntry($listLimit, $shopId)
    {
        $builder = $this->db->table('trans_invoice_lavel as a')
            ->select('COUNT(b.tr_til_id) as noOfRolls, a.*,h.userFirstName')
            ->join('trans_item_leval as b', 'a.til_id = b.tr_til_id', 'left')
            ->join('user_tblregistration as h', 'a.til_by = h.userId', 'left')
            ->where('a.til_to_shop_id', $shopId);
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.til_id', 'desc');
        $builder->groupBy('a.til_id');
        return  $builder->get()->getResult();
    }
    function approvalTransfer($tilId, $userId, $rollIds, $rollLocs, $tilRecRemark, $tilRecDate, $shopId)
    {
        $this->db->transStart();
        $invoiceLevelData = [
            'til_rec_date' => $tilRecDate,
            'til_rec_remark' => $tilRecRemark,
            'til_rec_by' => $userId,
            'til_rec_time_stamp' => date('Y-m-d H:i:s'),
            'til_status' => 1,

        ];
        $this->updateTableData('trans_invoice_lavel', ['til_id' => $tilId], $invoiceLevelData);
        if (!empty($rollIds)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            for ($i = 0; $i < count($rollIds); $i++) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIds[$i],
                    'roll_location' => $rollLocs[$i],
                    'roll_shop' => $shopId,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses


        }

        return $this->db->transComplete();
    }

    // rejection 

    function getLastEntryRejection($tnxType)
    {
        return $this->db->table('rejection_invoice_level as a')
            ->where('a.ril_tnx_type', $tnxType)
            ->where('a.ril_inc_no!=', 0)
            ->orderBy('a.ril_id', 'desc')
            ->get()->getRow();
    }

    function rejectionRolls($roll_id, $transType, $transNo, $date, $remark, $loggedUserId, $shopId)
    {
        $this->db->transStart();
        $lastEntryData = $this->getLastEntryRejection($transType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $transType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ril_inc_no + 1;
            $transNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $transNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $invoiceLevelData = [
            'ril_tnx_type' => $transType,
            'ril_inc_no' => $incNo,
            'ril_tnx_no' => $transNo,
            'ril_date' => $date,
            'ril_shop' => $shopId,
            'ril_remark' => $remark,
            'ril_by' => $loggedUserId,
            'ril_time_stamp' => date('Y-m-d H:i:s'),
        ];
        $tilId = $this->saveTableData($invoiceLevelData, 'rejection_invoice_level');
        $output = false;
        if (!empty($roll_id)) {
            $mapDataRoll = [];
            $rollOutput = [];

            for ($i = 0; $i < count($roll_id); $i++) {
                $mapDataRoll[] = [
                    'ri_roll_id' => $roll_id[$i],
                    'ri_ril_id' => $tilId,
                ];

                $updateRollData = [
                    'roll_id' => $roll_id[$i],
                    'roll_status' => 0,
                ];
                $rollOutput[] = $updateRollData;
            }
            if (!empty($mapDataRoll)) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollOutput, 'roll_id');
                $this->bulkInsertTable('rejection_item_level', $mapDataRoll);
                $output = true;
            }
        }
        $this->db->transComplete();
        return $output;
    }
    function getListOfRejectedRoll($listLimit, $shopId)
    {
        $builder = $this->db->table('rejection_invoice_level as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name, f.compName, h.userFirstName')
            ->join('rejection_item_level as b', 'a.ril_id = b.ri_ril_id', 'left')
            ->join('tbl_roll_stock as c', 'b.ri_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('user_tblregistration as h', 'a.ril_by = h.userId', 'left')
            ->join('mst_shop as f', 'a.ril_shop = f.compId', 'left')
            ->where('c.roll_shop', $shopId);
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.ril_id', 'desc');
        $builder->groupBy('a.ril_id');
        return  $builder->get()->getResult();
    }
    function deleteRejectionRollData($rejectionId)
    {
        $this->db->transStart(); // Start transaction

        // Get Array of all Rolls From rejection_item_level based on rejection Id
        $rolls = $this->getResultWhereData('rejection_item_level', ['ri_ril_id' => $rejectionId]);

        if (!empty($rolls)) {
            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->ri_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from rejection_item_level where Roll is Mapped for the rejection
            $this->deleteDataWithWhere('rejection_item_level', ['ri_ril_id' => $rejectionId]);
        }

        // Delete from rejection_invoice_level where rejection is recorded
        $this->deleteDataWithWhere('rejection_invoice_level', ['ril_id' => $rejectionId]);

        $this->db->transComplete(); // End transactio   n

    }
    function rejectionInvoiceDetails($rejectionId)
    {
        return $this->db->table('rejection_invoice_level as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name, f.compName, h.userFirstName')
            ->join('rejection_item_level as b', 'a.ril_id = b.ri_ril_id', 'left')
            ->join('tbl_roll_stock as c', 'b.ri_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('user_tblregistration as h', 'a.ril_by = h.userId', 'left')
            ->join('mst_shop as f', 'a.ril_shop = f.compId', 'left')
            ->where('a.ril_id', $rejectionId)
            ->get()->getRow();
    }
    function rejectionItemsDetails($rejectionId)
    {
        return $this->db->table('rejection_item_level as a')
            ->select('a.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name ,c.roll_location,c.roll_hsn')
            ->join('tbl_roll_stock as c', 'a.ri_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->where('a.ri_ril_id', $rejectionId)
            ->get()->getResult();
    }


    // physcial stock function 

    // `physical_stock_invoice_level`(`ps_id`, `ps_shop`, `ps_tnx_type`, `ps_tnx_inc_no`, `ps_no`, `ps_date`, `ps_added_by`, `ps_remark`)

    // `physical_stock_item_level`(`psi_id`, `psi_ps_id`, `psi_mat_id`, `psi_roll_lump`, `psi_stock_type`, `psi_no_pcs`, `psi_hsn`, `psi_qty`, `psi_unit`, `psi_rate`, `psi_net_wt`, `psi_gross_wt`, `psi_remark`)


    //`physical_stock_item_roll_map`(`psirm_id`, `psirm_ps_id`, `psirm_item_id`, `psirm_roll_id`)
    function getLastEntryPhysical($tnxType)
    {
        return $this->db->table('physical_stock_invoice_level as a')
            ->where('a.ps_tnx_type', $tnxType)
            ->where('a.ps_tnx_inc_no !=', 0)
            ->orderBy('a.ps_id', 'desc')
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

    function addPhysicalStock($invoiceData, $itemData, $rollData)
    {
        //  $this->db->transStart(); // Transaction Started

        // Insert Invoice Level Data
        $tnxType = $invoiceData['ps_tnx_type'];
        $lastEntryData = $this->getLastEntryPhysical($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ps_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['ps_no'] = $poNo;
        $invoiceData['ps_tnx_inc_no'] = $incNo;
        $invoiceId = $this->saveTableData($invoiceData, $table = 'physical_stock_invoice_level');


        // Separate Item Level Data 
        $itemData['psi_ps_id'] = $invoiceId;
        $itemId = $this->saveTableData($itemData, $table = 'physical_stock_item_level');
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $invoiceData['ps_tnx_type']]);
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
        // Insert Roll and map the roll data
        if (!empty($invoiceId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {

                $singleRollData = array(
                    'roll_no'   => $output['rollPrefix'] . $rollIncNo,
                    'roll_inc_no' => $rollIncNo,
                    'roll_shop' => $invoiceData['ps_shop'],
                    'roll_tnx_id' => $invoiceData['ps_tnx_type'],
                    'roll_stock_type' =>  $itemData['psi_stock_type'],
                    'roll_pack_type' =>  $itemData['psi_roll_lump'],
                    'roll_mat_id' => $itemData['psi_mat_id'],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $itemData['psi_hsn'],
                    'roll_unit' => $itemData['psi_unit'],
                    'roll_rate' => $itemData['psi_rate'],
                    'roll_location' => $rollData['roll_location'][$i],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_fold_len' => $rollData['roll_fold_len'][$i],
                    'roll_source' => 5,
                );
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'psirm_ps_id' => $invoiceId,
                    'psirm_item_id' =>  $itemId,
                    'psirm_roll_id' => $rollId,

                );
                $rollIncNo++;
                $outputData[] = $rollMappingData;
            }
            $this->bulkInsertTable('physical_stock_item_roll_map', $outputData);
        }
        //  $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }


    function itemDataDetail($inwardId)
    {
        return $this->db->table('physical_stock_item_level as a')
            ->select('a.*,b.*,c.*')
            ->where('a.psi_ps_id', $inwardId)
            ->join('mst_items as b', 'a.psi_mat_id=b.item_id', 'left')
            ->join('mst_units as c', 'a.psi_unit=c.munId', 'left')
            ->get()
            ->getResult();
    }
    function rollDataDetail($inwardId)
    {
        return $this->db->table('physical_stock_item_roll_map as a')
            ->select('a.*,b.*')
            ->where('a.psirm_ps_id', $inwardId)
            ->join('tbl_roll_stock as b', 'a.psirm_roll_id=b.roll_id', 'left')
            ->get()
            ->getResult();
    }

    function getListOfPhysicalStockList($limit, $labId)
    {
        $builder = $this->db->table('physical_stock_invoice_level as a')
            ->select('a.*, b.userFirstName as addedName,c.psi_no_pcs')
            ->where('a.ps_shop', $labId)
            ->join('physical_stock_item_level as c', 'a.ps_id = c.psi_ps_id', 'left')
            ->join('user_tblregistration as b', 'a.ps_added_by = b.userId', 'left');
        if (!empty($limit)) {
            $builder->limit($limit);
        }
        $builder->orderBy('a.ps_id', 'desc');
        $builder->groupBy('a.ps_id');
        return $builder->get()->getResult();
    }
    function deletePhysicalStockItemData($psId)
    {
        $this->db->transStart(); // Start transaction

        // Get Array of all Rolls From physical_stock_item_roll_map based on psId
        $rolls = $this->getResultWhereData('physical_stock_item_roll_map', ['psirm_ps_id' => $psId]);

        if (!empty($rolls)) {
            // Check if any roll has roll_utilize status not equal to 0
            foreach ($rolls as $rollIdData) {
                $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdData->psirm_roll_id]);
                if ($rollData->roll_utilize != 0) {
                    return false; // If any roll has roll_utilize status not equal to 0, return false
                }
            }

            // Change the status of array rolls back to 1 based on roll_id
            $updateRollStatus = [];
            foreach ($rolls as $rollIdData) {
                $updateRollStatus[] = [
                    'roll_id' => $rollIdData->psirm_roll_id,
                    'roll_status' => 1, // Status 1 indicates available
                ];
                $this->deleteDataWithWhere('tbl_roll_stock', ['roll_id' => $rollIdData->psirm_roll_id]);
            }
            $this->bulkUpdateTable('tbl_roll_stock', $updateRollStatus, 'roll_id'); // Bulk update roll statuses

            // Delete from physical_stock_item_roll_map where Roll is Mapped for the Physical Stock
            $this->deleteDataWithWhere('physical_stock_item_roll_map', ['psirm_ps_id' => $psId]);
        }

        // Delete from physical_stock_item_level where Physical Stock is recorded
        $this->deleteDataWithWhere('physical_stock_item_level', ['psi_ps_id' => $psId]);

        // Delete from physical_stock_invoice_level where Physical Stock is recorded
        $this->deleteDataWithWhere('physical_stock_invoice_level', ['ps_id' => $psId]);

        $this->db->transComplete(); // End transaction
        return true;
    }

    function updatePhysicalStock($psId, $invoiceData, $itemData, $rollData)
    {
        // $this->db->transStart(); // Start transaction

        // Get Array of all Rolls From physical_stock_item_roll_map based on psId
        $rolls = $this->getResultWhereData('physical_stock_item_roll_map', ['psirm_ps_id' => $psId]);

        if (!empty($rolls)) {
            // Check if any roll has roll_utilize status not equal to 0
            foreach ($rolls as $rollIdData) {
                $rollData = $this->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdData->psirm_roll_id]);
                if ($rollData->roll_utilize != 0) {
                    return false; // If any roll has roll_utilize status not equal to 0, return false
                }
            }

            // Delete from physical_stock_item_roll_map where Roll is Mapped for the Physical Stock
            $this->deleteDataWithWhere('physical_stock_item_roll_map', ['psirm_ps_id' => $psId]);

            // Delete from tbl_roll_stock where Roll is Mapped for the Physical Stock
            foreach ($rolls as $rollIdData) {
                $this->deleteDataWithWhere('tbl_roll_stock', ['roll_id' => $rollIdData->psirm_roll_id]);
            }
        }

        // Update Invoice Level Data
        $this->updateTableData('physical_stock_invoice_level', ['ps_id' => $psId], $invoiceData);

        // Update Item Level Data
        $this->updateTableData('physical_stock_item_level', ['psi_ps_id' => $psId], $itemData);

        // Insert new Roll and map the roll data
        $tnxType = $invoiceData['ps_tnx_type'];
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        $rollsData = $this->getLastEntryRollStock($tnxType);
        if (!empty($rollsData)) {
            $rollIncNo = $rollsData->roll_inc_no + 1;
            $rollPrefix = $tnxData->tnx_rollPrefix;
        } else {
            $rollIncNo = $tnxData->tnx_rollNum_starter ?: 1;
            $rollPrefix = $tnxData->tnx_rollPrefix;
        }

        if (!empty($psId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                $singleRollData = [
                    'roll_no' => $rollPrefix . $rollIncNo,
                    'roll_inc_no' => $rollIncNo,
                    'roll_shop' => $invoiceData['ps_shop'],
                    'roll_tnx_id' => $invoiceData['ps_tnx_type'],
                    'roll_stock_type' => $itemData['psi_stock_type'],
                    'roll_pack_type' => $itemData['psi_roll_lump'],
                    'roll_mat_id' => $itemData['psi_mat_id'],
                    'roll_qty' => $rollData['roll_qty'][$i],
                    'roll_hsn' => $itemData['psi_hsn'],
                    'roll_unit' => $itemData['psi_unit'],
                    'roll_rate' => $itemData['psi_rate'],
                    'roll_location' => $rollData['roll_location'][$i],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_fold_len' => $rollData['roll_fold_len'][$i],
                    'roll_source' => 5,
                ];
                $rollId = $this->saveTableData($singleRollData, 'tbl_roll_stock');
                $rollMappingData = [
                    'psirm_ps_id' => $psId,
                    'psirm_item_id' => $itemData['psi_id'],
                    'psirm_roll_id' => $rollId,
                ];
                $rollIncNo++;
                $outputData[] = $rollMappingData;
            }
            $this->bulkInsertTable('physical_stock_item_roll_map', $outputData);
        }

        // $this->db->transComplete(); // End transaction
        return true;
    }
    function getItems()
    {
        return $this->db->table('mst_items as a')
            ->select('a.*, 
                 GROUP_CONCAT(d.item_img SEPARATOR ",") AS images')
            ->join('item_imgs as d', 'd.item_img_id = a.item_id', 'left')
            ->where('a.item_status', 1)
            ->orderBy('a.item_id')
            ->groupBy('a.item_id')
            ->get()->getResult();
    }

    /**
     * Ensure Ichalkaranji trading columns on tbl_roll_stock (idempotent).
     */
    public function ensureTradingSchema(): array
    {
        $created = [];
        if (!$this->db->tableExists('tbl_roll_stock')) {
            return $created;
        }
        if (!$this->db->fieldExists('roll_qc_stage', 'tbl_roll_stock')) {
            $this->db->query(
                "ALTER TABLE tbl_roll_stock
                 ADD COLUMN roll_qc_stage TINYINT(1) NOT NULL DEFAULT 0
                 COMMENT '0=OK,1=Mending,2=Checking' AFTER roll_status"
            );
            $created[] = 'roll_qc_stage added to tbl_roll_stock';
        }
        try {
            $idx = $this->db->query("SHOW INDEX FROM tbl_roll_stock WHERE Key_name = 'idx_roll_mat_status_shop'")->getResult();
            if (empty($idx)) {
                $this->db->query(
                    'ALTER TABLE tbl_roll_stock ADD INDEX idx_roll_mat_status_shop (roll_mat_id, roll_status, roll_shop)'
                );
                $created[] = 'idx_roll_mat_status_shop added';
            }
        } catch (\Throwable $e) {
            log_message('error', 'ensureTradingSchema index: ' . $e->getMessage());
        }
        return $created;
    }

    /**
     * Design × Colour Total / Dispatched / Pending (Excel Summary).
     * Pending = in-stock + hold + unverified meters (available-ish).
     * Total = pending + dispatched (sale/process utilize).
     *
     * @return list<object>
     */
    public function getDesignColourPending($shopId = 'All'): array
    {
        $this->ensureTradingSchema();
        $builder = $this->db->table('mst_items as shade')
            ->select("
                COALESCE(NULLIF(shade.item_parent_id, 0), shade.item_id) AS design_id,
                COALESCE(parent.item_code, shade.item_code) AS design_code,
                COALESCE(parent.item_name, shade.item_name) AS design_name,
                COALESCE(parent.item_manufacturer, shade.item_manufacturer) AS design_quality,
                shade.item_id AS colour_item_id,
                COALESCE(NULLIF(shade.item_color, ''), shade.item_short_code, shade.item_code) AS colour_no,
                shade.item_code AS colour_code,
                shade.item_name AS colour_name,
                h.thl_hsn AS hsn_code,
                COALESCE(SUM(CASE WHEN r.roll_status IN (0,1,2) THEN r.roll_qty ELSE 0 END), 0) AS pending_m,
                COALESCE(SUM(CASE WHEN r.roll_status = 3 AND r.roll_utilize IN (1,3,5,6) THEN r.roll_qty ELSE 0 END), 0) AS dispatched_m,
                COALESCE(SUM(CASE
                    WHEN r.roll_status IN (0,1,2) THEN r.roll_qty
                    WHEN r.roll_status = 3 AND r.roll_utilize IN (1,3,5,6) THEN r.roll_qty
                    ELSE 0 END), 0) AS total_m,
                COUNT(DISTINCT CASE WHEN r.roll_status IN (0,1,2) THEN r.roll_id END) AS pending_rolls,
                COUNT(DISTINCT CASE WHEN r.roll_status = 3 AND r.roll_utilize IN (1,3,5,6) THEN r.roll_id END) AS dispatched_rolls
            ", false)
            ->join(
                'mst_items as parent',
                'parent.item_id = COALESCE(NULLIF(shade.item_parent_id, 0), shade.item_id)',
                'left'
            )
            ->join('tbl_roll_stock as r', 'r.roll_mat_id = shade.item_id', 'left')
            ->join('tbl_hsn_ledger as h', 'h.thl_hsn_id = shade.item_hsn', 'left')
            ->where('shade.item_status', 1);

        if ($shopId !== 'All' && $shopId !== '' && $shopId !== null) {
            $builder->groupStart()
                ->where('r.roll_shop', $shopId)
                ->orWhere('r.roll_id IS NULL', null, false)
            ->groupEnd();
        }

        $builder->groupBy('shade.item_id')
            ->having('total_m >', 0)
            ->orderBy('design_code', 'ASC')
            ->orderBy('colour_no', 'ASC');

        $rows = $builder->get()->getResult();

        $counts = [];
        foreach ($rows as $row) {
            $did = (int) $row->design_id;
            $counts[$did] = ($counts[$did] ?? 0) + 1;
        }
        foreach ($rows as $row) {
            $row->colour_count = $counts[(int) $row->design_id] ?? 0;
            $row->total_m = round((float) $row->total_m, 3);
            $row->dispatched_m = round((float) $row->dispatched_m, 3);
            $row->pending_m = round((float) $row->pending_m, 3);
        }
        return $rows;
    }

    /**
     * Per-design Colour/Bale/Roll/Meter/Dispatched/Balance register.
     *
     * @return list<object>
     */
    public function getDesignRollRegister(int $articleId, $shopId = 'All'): array
    {
        $this->ensureTradingSchema();
        if ($articleId <= 0) {
            return [];
        }

        $shadeIds = $this->db->table('mst_items')
            ->select('item_id')
            ->groupStart()
                ->where('item_id', $articleId)
                ->orWhere('item_parent_id', $articleId)
            ->groupEnd()
            ->where('item_status', 1)
            ->get()
            ->getResultArray();
        $ids = array_map(static fn($r) => (int) $r['item_id'], $shadeIds);
        if (empty($ids)) {
            return [];
        }

        $builder = $this->db->table('tbl_roll_stock as r')
            ->select("
                r.roll_id,
                r.roll_no,
                r.roll_qty AS meter,
                r.roll_status,
                r.roll_utilize,
                COALESCE(r.roll_qc_stage, 0) AS roll_qc_stage,
                r.roll_shop,
                r.roll_location,
                i.item_id AS colour_item_id,
                COALESCE(NULLIF(i.item_color, ''), i.item_short_code, i.item_code) AS colour_no,
                i.item_name AS colour_name,
                COALESCE(NULLIF(i.item_parent_id, 0), i.item_id) AS design_id,
                map.iirm_sup_bale_no AS bale_no,
                CASE
                    WHEN r.roll_status = 3 AND r.roll_utilize IN (1,3,5,6) THEN r.roll_qty
                    ELSE 0
                END AS dispatched_m,
                CASE
                    WHEN r.roll_status IN (0,1,2) THEN r.roll_qty
                    ELSE 0
                END AS balance_m
            ", false)
            ->join('mst_items as i', 'i.item_id = r.roll_mat_id', 'left')
            ->join('inward_item_roll_map as map', 'map.iirm_roll_id = r.roll_id', 'left')
            ->whereIn('r.roll_mat_id', $ids)
            ->whereIn('r.roll_status', [0, 1, 2, 3]);

        if ($shopId !== 'All' && $shopId !== '' && $shopId !== null) {
            $builder->where('r.roll_shop', $shopId);
        }

        return $builder
            ->orderBy('colour_no', 'ASC')
            ->orderBy('bale_no', 'ASC')
            ->orderBy('r.roll_no', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Colour × Roll live matrix for available stock (status 0/1/2).
     * Rows = roll labels (R1.. or roll_no), columns = colour numbers.
     *
     * @return array{colours:list<string>,rows:list<array>,col_totals:array,grand_total:float}
     */
    public function getColourRollMatrix(int $articleId, $shopId = 'All'): array
    {
        $register = $this->getDesignRollRegister($articleId, $shopId);
        $available = array_values(array_filter(
            $register,
            static fn($r) => in_array((int) $r->roll_status, [0, 1, 2], true)
        ));

        $colours = [];
        foreach ($available as $r) {
            $c = (string) ($r->colour_no ?? '');
            if ($c !== '' && !in_array($c, $colours, true)) {
                $colours[] = $c;
            }
        }
        sort($colours, SORT_NATURAL);

        // Group by roll slot label within colour (Excel R1..R8 style using sequential per colour)
        $byColourSlots = [];
        foreach ($available as $r) {
            $c = (string) ($r->colour_no ?? '');
            if (!isset($byColourSlots[$c])) {
                $byColourSlots[$c] = [];
            }
            $byColourSlots[$c][] = $r;
        }

        $maxSlots = 0;
        foreach ($byColourSlots as $list) {
            $maxSlots = max($maxSlots, count($list));
        }
        if ($maxSlots === 0) {
            return [
                'colours' => $colours,
                'rows' => [],
                'col_totals' => array_fill_keys($colours, 0.0),
                'grand_total' => 0.0,
            ];
        }

        $rows = [];
        $colTotals = array_fill_keys($colours, 0.0);
        $grand = 0.0;
        for ($i = 0; $i < $maxSlots; $i++) {
            $label = 'R' . ($i + 1);
            $cells = [];
            $rowTotal = 0.0;
            foreach ($colours as $c) {
                $qty = 0.0;
                if (isset($byColourSlots[$c][$i])) {
                    $qty = round((float) $byColourSlots[$c][$i]->balance_m, 3);
                }
                $cells[$c] = $qty;
                $colTotals[$c] = round($colTotals[$c] + $qty, 3);
                $rowTotal += $qty;
            }
            $rows[] = [
                'roll_label' => $label,
                'cells' => $cells,
                'row_total' => round($rowTotal, 3),
            ];
            $grand += $rowTotal;
        }

        return [
            'colours' => $colours,
            'rows' => $rows,
            'col_totals' => $colTotals,
            'grand_total' => round($grand, 3),
        ];
    }

    /**
     * Roll-level dispatch register (Excel Dispatch Register).
     *
     * @return list<object>
     */
    public function getDispatchRegisterRows($shopId, string $from, string $to, $partyId = null, $designId = null): array
    {
        $this->ensureTradingSchema();
        $builder = $this->db->table('delivery_challan_roll as dcr')
            ->select("
                dci.dci_id,
                dci.dci_challan_no,
                dci.dci_date AS dispatch_date,
                r.roll_id,
                r.roll_no,
                r.roll_qty AS dispatch_meter,
                COALESCE(r.roll_qc_stage, 0) AS roll_qc_stage,
                dcr.dcr_bale_no AS bale_no,
                dcr.dcr_remark AS remark,
                COALESCE(NULLIF(i.item_color, ''), i.item_short_code, i.item_code) AS colour_no,
                i.item_name AS colour_name,
                COALESCE(NULLIF(i.item_parent_id, 0), i.item_id) AS design_id,
                COALESCE(parent.item_code, i.item_code) AS design_code,
                COALESCE(parent.item_name, i.item_name) AS design_name,
                party.leg_name AS party_name,
                party.leg_id AS party_id,
                pi.profo_no,
                pil.proit_rate AS rate
            ", false)
            ->join('delivery_challan_invoice as dci', 'dci.dci_id = dcr.dcr_challan_id', 'inner')
            ->join('tbl_roll_stock as r', 'r.roll_id = dcr.dcr_roll_id', 'left')
            ->join('mst_items as i', 'i.item_id = r.roll_mat_id', 'left')
            ->join(
                'mst_items as parent',
                'parent.item_id = COALESCE(NULLIF(i.item_parent_id, 0), i.item_id)',
                'left'
            )
            ->join('proforma_invoice_level as pi', 'pi.profo_id = dci.dci_profo_id', 'left')
            ->join('tbl_ledger as party', 'party.leg_id = pi.profo_supplier', 'left')
            ->join(
                'proforma_item_level as pil',
                'pil.proit_inw_id = pi.profo_id AND pil.proit_item_id = r.roll_mat_id',
                'left'
            )
            ->where('DATE(dci.dci_date) >=', $from)
            ->where('DATE(dci.dci_date) <=', $to);

        if ($shopId !== 'All' && $shopId !== '' && $shopId !== null) {
            // DC shop via proforma
            $builder->where('pi.profo_shop_id', $shopId);
        }
        if (!empty($partyId) && $partyId !== 'All') {
            $builder->where('pi.profo_supplier', $partyId);
        }
        if (!empty($designId) && (int) $designId > 0) {
            $builder->groupStart()
                ->where('i.item_id', (int) $designId)
                ->orWhere('i.item_parent_id', (int) $designId)
            ->groupEnd();
        }

        return $builder
            ->orderBy('dci.dci_date', 'DESC')
            ->orderBy('dci.dci_id', 'DESC')
            ->orderBy('r.roll_no', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Parent articles that have shade children or rolls (Design chips).
     *
     * @return list<object>
     */
    public function getTradingDesignList($shopId = 'All'): array
    {
        $builder = $this->db->table('mst_items as p')
            ->select('p.item_id, p.item_code, p.item_name, p.item_manufacturer,
                (SELECT COUNT(*) FROM mst_items c WHERE c.item_parent_id = p.item_id AND c.item_status = 1) AS colour_count')
            ->where('p.item_status', 1)
            ->groupStart()
                ->where('p.item_parent_id IS NULL', null, false)
                ->orWhere('p.item_parent_id', 0)
            ->groupEnd()
            ->orderBy('p.item_code', 'ASC');

        return $builder->get()->getResult();
    }

    /**
     * Update roll QC stage (0=OK, 1=Mending, 2=Checking).
     */
    public function updateRollQcStage(int $rollId, int $stage): bool
    {
        $this->ensureTradingSchema();
        if (!in_array($stage, [0, 1, 2], true) || $rollId <= 0) {
            return false;
        }
        return (bool) $this->db->table('tbl_roll_stock')
            ->where('roll_id', $rollId)
            ->update(['roll_qc_stage' => $stage]);
    }

    /**
     * Rolls pending QC: unverified OR mending/checking stages.
     *
     * @return list<object>
     */
    public function getQcBoardRolls($shopId = 'All'): array
    {
        $this->ensureTradingSchema();
        $builder = $this->db->table('tbl_roll_stock as r')
            ->select("
                r.roll_id, r.roll_no, r.roll_qty, r.roll_status,
                COALESCE(r.roll_qc_stage, 0) AS roll_qc_stage,
                r.roll_shop, r.roll_location, r.roll_in_date,
                i.item_id AS colour_item_id,
                COALESCE(NULLIF(i.item_color, ''), i.item_short_code) AS colour_no,
                i.item_name,
                COALESCE(parent.item_code, i.item_code) AS design_code,
                COALESCE(parent.item_name, i.item_name) AS design_name,
                map.iirm_sup_bale_no AS bale_no,
                shop.compName AS shop_name
            ", false)
            ->join('mst_items as i', 'i.item_id = r.roll_mat_id', 'left')
            ->join(
                'mst_items as parent',
                'parent.item_id = COALESCE(NULLIF(i.item_parent_id, 0), i.item_id)',
                'left'
            )
            ->join('inward_item_roll_map as map', 'map.iirm_roll_id = r.roll_id', 'left')
            ->join('mst_shop as shop', 'shop.compId = r.roll_shop', 'left')
            ->groupStart()
                ->where('r.roll_status', 0)
                ->orWhereIn('r.roll_qc_stage', [1, 2])
            ->groupEnd()
            ->whereIn('r.roll_status', [0, 1, 2]);

        if ($shopId !== 'All' && $shopId !== '' && $shopId !== null) {
            $builder->where('r.roll_shop', $shopId);
        }

        return $builder->orderBy('r.roll_in_date', 'DESC')->get()->getResult();
    }

    /**
     * Hub counters for Trading Hub.
     */
    public function getTradingHubStats($shopId): array
    {
        $this->ensureTradingSchema();
        $shopFilter = ($shopId !== 'All' && $shopId !== '' && $shopId !== null);

        $qc = $this->db->table('tbl_roll_stock')
            ->groupStart()
                ->where('roll_status', 0)
                ->orWhereIn('roll_qc_stage', [1, 2])
            ->groupEnd()
            ->whereIn('roll_status', [0, 1, 2]);
        if ($shopFilter) {
            $qc->where('roll_shop', $shopId);
        }
        $pendingQc = (int) $qc->countAllResults();

        $piReady = $this->db->table('proforma_invoice_level')->where('profo_status', 1);
        if ($shopFilter) {
            $piReady->where('profo_shop_id', $shopId);
        }
        $readyDc = (int) $piReady->countAllResults();

        $today = date('Y-m-d');
        $dcToday = $this->db->table('delivery_challan_invoice as dci')
            ->join('proforma_invoice_level as pi', 'pi.profo_id = dci.dci_profo_id', 'left')
            ->where('DATE(dci.dci_date)', $today);
        if ($shopFilter) {
            $dcToday->where('pi.profo_shop_id', $shopId);
        }
        $todaysDc = (int) $dcToday->countAllResults();

        $lowPending = 0;
        foreach ($this->getDesignColourPending($shopId) as $row) {
            if ((float) $row->pending_m <= 0.01 && (float) $row->total_m > 0) {
                $lowPending++;
            }
        }

        $openCarts = 0;
        if ($this->db->tableExists('pi_scan_cart')) {
            $cartQ = $this->db->table('pi_scan_cart')->where('status', 'open');
            if ($shopFilter) {
                $cartQ->where('shop_id', $shopId);
            }
            $openCarts = (int) $cartQ->countAllResults();
        }

        return [
            'pending_qc' => $pendingQc,
            'ready_for_dc' => $readyDc,
            'todays_dc' => $todaysDc,
            'low_pending_designs' => $lowPending,
            'open_carts' => $openCarts,
        ];
    }

    /**
     * Supplier bale for a roll (for DC packing default).
     */
    public function getSupplierBaleForRoll(int $rollId): ?string
    {
        $row = $this->db->table('inward_item_roll_map')
            ->select('iirm_sup_bale_no')
            ->where('iirm_roll_id', $rollId)
            ->orderBy('iirm_id', 'DESC')
            ->get()
            ->getRow();
        if ($row && $row->iirm_sup_bale_no !== null && $row->iirm_sup_bale_no !== '') {
            return (string) $row->iirm_sup_bale_no;
        }
        return null;
    }
}
