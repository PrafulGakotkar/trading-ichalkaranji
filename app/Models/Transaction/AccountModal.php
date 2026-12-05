<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;
use LDAP\Result;

class AccountModal extends CommonModal

{
    // `acc_tnx_table`
    // (`acc_tnx_id`, `acc_tnx_type`, `acc_tnx_date`, `acc_tnx_to`,
    //  `acc_tnx_amount`,  `acc_tnx_from`, `acc_tnx_narration`, `acc_tnx_status`,
    //  `acc_tnx_shop`, `acc_tnx_paid_by`, `acc_tnx_timeStamp`) 

    // `acc_tnx_table_mappaing`
    // (`acc_map_id`, `amap_tnx_id``amap_table_id`, `amap_tnx_tbl_id`, 
    // `amap_tnx_amount`)



    // `acc_voucher_rec_tbl`
    // (`avr_id`, `avr_type`, `avr_inc_no`, `avr_date`,
    //  `avr_inv_no`, `avr_by`,`avr_timestamp`, `avr_voucher_rec_type`)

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
    function purchaseListToSettle($shopId, $listLimit = '')
    {
        $builder = $this->db->table('inward_invoice_level as a')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_ref_doc,a.inw_ref_date,a.inw_term_days,a.inw_status ,b.inw_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount ')
            ->where('a.inw_shop_id', $shopId)
            ->whereIn('a.inw_status', [3, 4])
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id  AND am.amap_table_id = 1', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'at.acc_tnx_paid_by = e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }
    //create acountsLedger funtion which return active leger data where type 2 and 3 and status is 1

    function accountsLedger()
    {
        return $this->db->table('tbl_ledger lg')
            ->select('lg.leg_id,lg.leg_name')
            ->whereIn('lg.leg_Type', [5, 11])
            ->where('lg.leg_status', 1)
            ->get()->getResult();
    }

    function savePurchasePayment($accTransData, $accMapData)
    {
        $this->db->transStart();
        $inwId  = $accMapData['amap_tnx_tbl_id'];
        $existingPayment = $this->getResultWhereData('acc_tnx_table_mappaing', ['amap_tnx_tbl_id' => $inwId, 'amap_table_id' => 1]);
        $dbPaymentIds = array_column($existingPayment, 'amap_tnx_id');
        $newPaymentIds = $accTransData['acc_tnx_id'];
        $missingPaymentIds = array_diff($dbPaymentIds, $newPaymentIds);

        if (!empty($missingPaymentIds)) {

            $this->db->table('acc_tnx_table_mappaing')
                ->whereIn('amap_tnx_id', $missingPaymentIds)
                ->delete();

            $this->db->table('acc_tnx_table')
                ->whereIn('acc_tnx_id', $missingPaymentIds)
                ->delete();
        }

        $invoiceBalance = $accTransData['invoice_balance']; // Replace with the actual invoice balance
        $status = ($invoiceBalance == 0) ? 2 : 1;
        if (!empty($inwId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($accTransData['acc_tnx_amount']); $i++) {
                // If roll ID exists, prepare for update
                if ($accTransData['acc_tnx_id'][$i] > 0) {
                    $paymentDataToUpdate = array(
                        'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                        'acc_tnx_date' =>  $accTransData['acc_tnx_date'][$i],
                        'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'][$i],
                        'acc_tnx_from' =>  $accTransData['acc_tnx_from'][$i],
                        'acc_tnx_type' =>  0,
                        'acc_tnx_status' =>  $status,
                        'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                        'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                        'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                        'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                    );
                    $this->updateTableData('acc_tnx_table', ['acc_tnx_id' => $accTransData['acc_tnx_id'][$i]], $paymentDataToUpdate);
                    $PaymentMappingData = array(
                        'amap_table_id' =>  $accMapData['amap_table_id'],
                        'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'],
                        'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'],
                    );
                    $this->updateTableData('acc_tnx_table_mappaing', ['amap_tnx_id' => $accTransData['acc_tnx_id'][$i]], $PaymentMappingData);
                } else {

                    $paymentDataToUpdate = array(
                        'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                        'acc_tnx_date' =>  $accTransData['acc_tnx_date'][$i],
                        'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'][$i],
                        'acc_tnx_from' =>  $accTransData['acc_tnx_from'][$i],
                        'acc_tnx_type' =>  1,
                        'acc_tnx_status' =>  $status,
                        'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                        'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                        'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                        'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                    );
                    $acc_tnx_id = $this->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
                    $PaymentMappingData = array(
                        'amap_tnx_id' => $acc_tnx_id,
                        'amap_table_id' =>  $accMapData['amap_table_id'],
                        'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'],
                        'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'],
                    );
                    $this->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');
                }
            }
        }
        $this->db->transComplete();
        return true;
    }
    function savePurchaseBulkPayment($accTransData, $accMapData)
    {
        // $this->db->transStart();

        for ($i = 0; $i < sizeof($accTransData['acc_tnx_amount']); $i++) {
            // If roll ID exists, prepare for update
            if ($accTransData['acc_tnx_amount'][$i] > 0) {
                $invoiceBalance = $accTransData['invoice_balance'][$i]; // Replace with the actual invoice balance
                $status = ($invoiceBalance == 0) ? 2 : 1;
                $paymentDataToUpdate = array(
                    'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                    'acc_tnx_date' =>  $accTransData['acc_tnx_date'],
                    'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'],
                    'acc_tnx_from' =>  $accTransData['acc_tnx_from'],
                    'acc_tnx_type' =>  0,
                    'acc_tnx_status' =>  $status,
                    'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                    'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                    'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                    'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                );
                $acc_tnx_id = $this->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
                $PaymentMappingData = array(
                    'amap_tnx_id' => $acc_tnx_id,
                    'amap_table_id' =>  $accMapData['amap_table_id'],
                    'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'][$i],
                    'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'][$i],
                );
                $this->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');
            }
        }
        // $this->db->transComplete();
        return true;
    }


    // function getLastEntryAccountTnx($tnxType)
    // {
    //     return $this->db->table('acc_voucher_rec_tbl as a')
    //         ->where('a.avr_type', $tnxType)
    //         ->where('a.avr_inc_no !=', 0)
    //         ->orderBy('a.avr_id', 'desc')
    //         ->get()->getRow();
    // }
    function paymentPaidAgainstInvoice($inwId)
    {
        return $this->db->table('acc_tnx_table_mappaing as a')
            ->select('a.*,b.*')
            ->join('acc_tnx_table as b', 'a.amap_tnx_id = b.acc_tnx_id', 'left')
            // ->where('b.acc_tnx_status', 1)
            ->where('a.amap_table_id', 1)
            ->where('a.amap_tnx_tbl_id', $inwId)
            ->groupBy('b.acc_tnx_id')
            ->get()
            ->getResult();
    }


    function purchasePaymentSettledList($shopId, $listLimit,$startDate,$endDate)
    { 
       $builder = $this->db->table('acc_tnx_table_mappaing as am,')
                ->select('a.inw_id,a.inw_no,at.acc_tnx_date,b.inw_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName userName,at.acc_tnx_id, SUM(COALESCE(at.acc_tnx_amount, 0)) as totalRecAmount')
                ->join('inward_invoice_level as a', 'am.amap_tnx_tbl_id = a.inw_id', 'left')
                ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
                ->where('at.acc_tnx_shop', $shopId)
                ->where('at.acc_tnx_status', 2)
                ->where('am.amap_table_id', 1)
                ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
                ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
                ->join('user_tblregistration as e', 'at.acc_tnx_paid_by =e.userId', 'left');
            if (!empty($listLimit)) {
                $builder->limit($listLimit);
            }
            if (!empty($startDate) && !empty($endDate)) {
                $builder->where('at.acc_tnx_date >=', $startDate);
                $builder->where('at.acc_tnx_date <=', $endDate);
            }
            $builder->orderBy('am.acc_map_id', 'desc');
            $builder->groupBy('am.amap_tnx_tbl_id');
            return  $builder->get()->getResult();
        
    }


    function getBulkPaySupplierList($shopId, $supplier)
    {
        $builder = $this->db->table('inward_invoice_level as a')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_term_days,a.inw_status ,b.inw_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName,at.acc_tnx_id,COALESCE(am.amap_tnx_amount, 0) as amap_tnx_amount,at.acc_tnx_status, SUM(COALESCE(am.amap_tnx_amount, 0)) as totalRecAmount')
            ->where('a.inw_shop_id', $shopId)
            ->where('a.inw_supplier', $supplier)
            ->whereIn('a.inw_status', [3, 4])
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left') // get amount to pay information
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id AND am.amap_table_id=1', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'at.acc_tnx_paid_by = e.userId', 'left');
        $builder->having('b.inw_total > totalRecAmount');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.inw_id');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }

    //  sales =====================================================================================
    //

    function salesListToSettle($shopId, $listLimit = '')
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('a.profo_id,a.profo_no,a.profo_date,a.profo_term_days,a.profo_status ,b.profo_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount')
            ->where('a.profo_shop_id', $shopId)
            ->whereIn('a.profo_status', [3, 4])
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.profo_id AND am.amap_table_id=2', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'at.acc_tnx_paid_by = e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.profo_id', 'desc');
        $builder->groupBy('a.profo_id');
        return  $builder->get()->getResult();
    }


    function saveSalesPayment($accTransData, $accMapData)
    {
        $this->db->transStart();
        $profoId  = $accMapData['amap_tnx_tbl_id'];
        $existingPayment = $this->getResultWhereData('acc_tnx_table_mappaing', ['amap_tnx_tbl_id' => $profoId, 'amap_table_id' => 1]);
        $dbPaymentIds = array_column($existingPayment, 'amap_tnx_id');
        $newPaymentIds = $accTransData['acc_tnx_id'];
        $missingPaymentIds = array_diff($dbPaymentIds, $newPaymentIds);

        if (!empty($missingPaymentIds)) {

            $this->db->table('acc_tnx_table_mappaing')
                ->whereIn('amap_tnx_id', $missingPaymentIds)
                ->delete();

            $this->db->table('acc_tnx_table')
                ->whereIn('acc_tnx_id', $missingPaymentIds)
                ->delete();
        }

        $invoiceBalance = $accTransData['invoice_balance']; // Replace with the actual invoice balance
        $status = ($invoiceBalance == 0) ? 2 : 1;
        if (!empty($profoId)) {
            $outputData = [];
            for ($i = 0; $i < sizeof($accTransData['acc_tnx_amount']); $i++) {
                // If roll ID exists, prepare for update
                if ($accTransData['acc_tnx_id'][$i] > 0) {
                    $paymentDataToUpdate = array(
                        'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                        'acc_tnx_date' =>  $accTransData['acc_tnx_date'][$i],
                        'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'][$i],
                        'acc_tnx_from' =>  $accTransData['acc_tnx_from'][$i],
                        'acc_tnx_type' =>  1,
                        'acc_tnx_status' =>  $status,
                        'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                        'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                        'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                        'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                    );
                    $this->updateTableData('acc_tnx_table', ['acc_tnx_id' => $accTransData['acc_tnx_id'][$i]], $paymentDataToUpdate);
                    $PaymentMappingData = array(
                        'amap_table_id' =>  $accMapData['amap_table_id'],
                        'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'],
                        'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'],
                    );
                    $this->updateTableData('acc_tnx_table_mappaing', ['amap_tnx_id' => $accTransData['acc_tnx_id'][$i]], $PaymentMappingData);
                } else {

                    $paymentDataToUpdate = array(
                        'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                        'acc_tnx_date' =>  $accTransData['acc_tnx_date'][$i],
                        'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'][$i],
                        'acc_tnx_from' =>  $accTransData['acc_tnx_from'][$i],
                        'acc_tnx_type' =>  2,
                        'acc_tnx_status' =>  $status,
                        'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                        'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                        'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                        'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                    );
                    $acc_tnx_id = $this->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
                    $PaymentMappingData = array(
                        'amap_tnx_id' => $acc_tnx_id,
                        'amap_table_id' =>  $accMapData['amap_table_id'],
                        'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'],
                        'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'],
                    );
                    $this->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');
                }
            }
        }
        $this->db->transComplete();
        return true;
    }
    function saveSalesBulkPayment($accTransData, $accMapData)
    {
        // $this->db->transStart();

        for ($i = 0; $i < sizeof($accTransData['acc_tnx_amount']); $i++) {
            // If roll ID exists, prepare for update
            if ($accTransData['acc_tnx_amount'][$i] > 0) {
                $invoiceBalance = $accTransData['invoice_balance'][$i]; // Replace with the actual invoice balance
                $status = ($invoiceBalance == 0) ? 2 : 1;
                $paymentDataToUpdate = array(
                    'acc_tnx_amount' =>  $accTransData['acc_tnx_amount'][$i],
                    'acc_tnx_date' =>  $accTransData['acc_tnx_date'],
                    'acc_tnx_narration' =>  $accTransData['acc_tnx_narration'],
                    'acc_tnx_from' =>  $accTransData['acc_tnx_from'],
                    'acc_tnx_type' =>  2,
                    'acc_tnx_status' =>  $status,
                    'acc_tnx_to' =>  $accTransData['acc_tnx_to'],
                    'acc_tnx_shop' =>  $accTransData['acc_tnx_shop'],
                    'acc_tnx_paid_by' =>  $accTransData['acc_tnx_paid_by'],
                    'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

                );
                $acc_tnx_id = $this->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
                $PaymentMappingData = array(
                    'amap_tnx_id' => $acc_tnx_id,
                    'amap_table_id' =>  $accMapData['amap_table_id'],
                    'amap_tnx_tbl_id' =>  $accMapData['amap_tnx_tbl_id'][$i],
                    'amap_tnx_amount' =>  $accMapData['amap_tnx_amount'][$i],
                );
                $this->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');
            }
        }
        // $this->db->transComplete();
        return true;
    }

    function paymentPaidAgainstSalesInvoice($profoId)
    {
        return $this->db->table('acc_tnx_table_mappaing as a')
            ->select('a.*,b.*')
            ->join('acc_tnx_table as b', 'a.amap_tnx_id = b.acc_tnx_id', 'left')
            // ->where('b.acc_tnx_status', 1)
            ->where('a.amap_table_id', 1)
            ->where('a.amap_tnx_tbl_id', $profoId)
            ->groupBy('b.acc_tnx_id')
            ->get()
            ->getResult();
    }


    function salesPaymentSettledList($shopId, $listLimit,$startDate,$endDate)
    { 
   
            $builder = $this->db->table('acc_tnx_table_mappaing as am,')
                ->select('a.profo_id,a.profo_no,at.acc_tnx_date,b.profo_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName userName,at.acc_tnx_id,am.amap_tnx_amount , SUM(COALESCE(am.amap_tnx_amount, 0)) as totalRecAmount')
                ->join('proforma_invoice_level as a', 'am.amap_tnx_tbl_id = a.profo_id', 'left')
                ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
                ->where('at.acc_tnx_shop', $shopId)
                ->where('at.acc_tnx_status',2)
                ->where('am.amap_table_id',2)
                ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
                ->join('tbl_ledger as c', 'a.profo_supplier =c.leg_id', 'left')
                ->join('user_tblregistration as e', 'at.acc_tnx_paid_by =e.userId', 'left');
            if (!empty($listLimit)) {
                $builder->limit($listLimit);
            }
            if (!empty($startDate) && !empty($endDate)) {
                $builder->where('at.acc_tnx_date >=', $startDate);
                $builder->where('at.acc_tnx_date <=', $endDate);
            }
            $builder->orderBy('am.acc_map_id', 'desc');
            $builder->groupBy('am.amap_tnx_tbl_id');
            return  $builder->get()->getResult();
     }
    


    function getBulkPaySupplierListSales($shopId, $supplier)
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('a.profo_id,a.profo_no,a.profo_date,a.profo_term_days,a.profo_status ,b.profo_total ,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(COALESCE(am.amap_tnx_amount, 0)) as totalRecAmount ')
            ->where('a.profo_shop_id', $shopId)
            ->where('a.profo_supplier', $supplier)
            ->whereIn('a.profo_status', [3, 4])
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.profo_id  AND am.amap_table_id = 2', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'at.acc_tnx_paid_by = e.userId', 'left');

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.profo_id');
        $builder->groupBy('a.profo_id');
        return  $builder->get()->getResult();
    }

    // credite debit note =====================================================================================







    function getSupplierAndCustomer()
    {
        return $this->db->table('tbl_ledger')
            ->join('tbl_led_contact tl', 'tl.tlc_led_id = leg_id', 'left')
            ->whereIn('leg_type', [2, 3, 4])
            ->where('leg_status', 1)
            ->get()
            ->getResult();
    }

    function purchaseInvoiceList($supplierId, $shopId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.inw_no,a.inw_id,b.inw_total , 2 AS againstTable')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->where('a.inw_shop_id', $shopId)
            ->where('a.inw_supplier', $supplierId)
            ->whereIn('a.inw_status', [2, 3, 4])
            ->get()->getResult();
    }

    function purchaseInvoiceSetalList($supplierId, $shopId)
    {
        return $this->db->table('inward_invoice_level as a')
            ->select('a.inw_no,a.inw_id,b.inw_total , 2 AS againstTable')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
           ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id AND am.amap_table_id = 1', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id ', 'left')
            ->where('a.inw_shop_id', $shopId)
            ->where('at.acc_tnx_status',2)
            ->where('a.inw_supplier', $supplierId)
            ->whereIn('a.inw_status', [2, 3, 4])
            ->groupBy('a.inw_id')
            ->get()->getResult();
    }
    function salesInvoiceSetalList($supplierId, $shopId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.profo_no,a.profo_id,b.profo_total , 3 AS againstTable')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.profo_id  AND am.amap_table_id = 2', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->where('at.acc_tnx_status',2)
            ->where('a.profo_shop_id', $shopId)
            ->where('a.profo_supplier', $supplierId)
            ->whereIn('a.profo_status', [2, 3, 4])
            ->groupBy('a.profo_id')
            ->get()->getResult();
    }
    function salesInvoiceList($supplierId, $shopId)
    {
        return $this->db->table('proforma_invoice_level as a')
            ->select('a.profo_no,a.profo_id,b.profo_total , 3 AS againstTable')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->where('a.profo_shop_id', $shopId)
            ->where('a.profo_supplier', $supplierId)
            ->whereIn('a.profo_status', [2, 3, 4])
            ->get()->getResult();
    }
    function processInvoiceList($supplierId, $shopId)
    {
        return $this->db->table('process_outward_invoice_level as a ')
            ->select('a.poil_id,a.poil_id ,a.poil_tnx_no,b.poil_total , 4 AS againstTable')
            ->where('a.poil_supplier', $shopId)
            ->where('a.poil_supplier', $supplierId)
            ->where('a.poil_status', 1)
            ->get()->getResult();
    }


    function getListOfNotes($listLimit, $shopId)
    {

        $builder = $this->db->table('credit_debit_note_table a')
            ->select('a.*, c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user,b.inw_no,g.profo_no,f.poil_tnx_no')
            ->join('tbl_ledger as c', 'a.cdnt_ledger = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.cdnt_type = d.leg_id', 'left')
            ->join('inward_invoice_level as b', 'b.inw_id = a.cdnt_invoice_id AND a.cdnt_against = 2', 'left')
            ->join('proforma_invoice_level as g', 'g.profo_id = a.cdnt_invoice_id AND a.cdnt_against = 3', 'left')
            ->join('process_outward_invoice_level as f', 'f.poil_id = a.cdnt_invoice_id AND a.cdnt_against = 4', 'left')
            ->join('user_tblregistration as e', 'a.cdnt_created_by = e.userId', 'left')
            ->where('a.cdnt_status', 1);

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        if (!empty($shopId)) {
            $builder->where('a.cdnt_shop', $shopId);
        }

        $builder->orderBy('a.cdnt_id');
        $builder->groupBy('a.cdnt_id');

        return $builder->get()->getResult();
    }
    function getListOfNotesOnInvoice($invoiceId, $noteAgainst,$noteType)
    {

        $builder = $this->db->table('credit_debit_note_table a')
            ->select('a.*, c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user,b.inw_no,g.profo_no,f.poil_tnx_no')
            ->join('tbl_ledger as c', 'a.cdnt_ledger = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.cdnt_type = d.leg_id', 'left')
            ->join('inward_invoice_level as b', 'b.inw_id = a.cdnt_invoice_id AND a.cdnt_against = 2', 'left')
            ->join('proforma_invoice_level as g', 'g.profo_id = a.cdnt_invoice_id AND a.cdnt_against = 3', 'left')
            ->join('process_outward_invoice_level as f', 'f.poil_id = a.cdnt_invoice_id AND a.cdnt_against = 4', 'left')
            ->join('user_tblregistration as e', 'a.cdnt_created_by = e.userId', 'left')
            ->where('a.cdnt_invoice_id', $invoiceId)
            ->where('a.cdnt_type', $noteType)
            ->where('a.cdnt_against', $noteAgainst);

        $builder->orderBy('a.cdnt_id');
        $builder->groupBy('a.cdnt_id');

        return $builder->get()->getResult();
    }

    function saveNote($noteData)
    {
        $this->db->transStart();

        $lastEntryData = $this->getLastEntryCrDr($noteData['cdnt_tnx_id']);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $noteData['cdnt_tnx_id']]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->cdnt_inc_no + 1;
            $noteNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $noteNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $noteData['cdnt_inc_no'] = $incNo;
        $noteData['cdnt_crdr_no'] = $noteNo;

        $isSaved = $this->saveTableData($noteData, 'credit_debit_note_table');

        $this->db->transComplete();
        return $isSaved;
    }
 

    /// stllement nots ========================================================================

    // function getListOfSettledNotes($listLimit, $shopId)
    // {
    //     // Initialize the builder
    //     $builder = $this->db->table('credit_debit_note_table a')
    //         ->select('a.*, h.*,c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user,b.inw_no,g.profo_no,f.poil_tnx_no,j.pri_no,k.sri_no,r.av_no')
    //         ->join('tbl_ledger as c', 'a.cdnt_ledger = c.leg_id', 'left')
    //         ->join('tbl_ledger as d', 'a.cdnt_type = d.leg_id', 'left')
    //         ->join('inward_invoice_level as b', 'b.inw_id = a.cdnt_invoice_id AND a.cdnt_against = 2', 'left')
    //         ->join('proforma_invoice_level as g', 'g.profo_id = a.cdnt_invoice_id AND a.cdnt_against = 3', 'left')
    //         ->join('process_outward_invoice_level as f', 'f.poil_id = a.cdnt_invoice_id AND a.cdnt_against = 4', 'left')
    //         ->join('purchase_return_invoice_level as j', 'j.pri_id = a.cdnt_invoice_id AND a.cdnt_against = 5', 'left')
    //         ->join('sales_return_invoice_level as k', 'k.sri_id = a.cdnt_invoice_id AND a.cdnt_against = 6', 'left')
    //         ->join('acc_voucher_tbl as r', 'r.av_id = a.cdnt_invoice_id AND a.cdnt_against = 7', 'left')
    //         ->join('user_tblregistration as e', 'a.cdnt_created_by = e.userId', 'left')
    //         ->join('cr_dr_settelment_mapping as h', 'a.cdnt_id = h.cdsm_id', 'left');
    //     // ->where('a.cdnt_status', 0);
    //     if (!empty($listLimit)) {
    //         $builder->limit($listLimit);
    //     }
    //     if (!empty($shopId)) {
    //         $builder->where('a.cdnt_shop', $shopId);
    //     }

    //     $builder->orderBy('h.cdsm_id', 'desc');
    //     $builder->groupBy('h.cdsm_id');



    //     return $builder->get()->getResult();
    // }
    function getListOfSettledNotes($listLimit, $shopId)
    {
        // Initialize the builder
        $builder = $this->db->table('cr_dr_settelment_mapping as a')
            ->select('a.*, h.*,c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user,b.inw_no,g.profo_no,f.poil_tnx_no,j.pri_no,k.sri_no,r.av_no,
es.userFirstName as settalby,bs.inw_no as inw_no_s,gs.profo_no as profo_no_s,fs.poil_tnx_no as poil_tnx_no_s ,js.pri_no as pri_no_s,ks.sri_no as sri_no_s,rs.av_no as av_no_s')
            
            
            ->join('credit_debit_note_table as h', 'h.cdnt_id = a.cdnote_id', 'left')
            ->join('tbl_ledger as c', 'h.cdnt_ledger = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'h.cdnt_type = d.leg_id', 'left')
            ->join('inward_invoice_level as b', 'b.inw_id = a.refinvId AND a.reftbl = 2', 'left')
            ->join('proforma_invoice_level as g', 'g.profo_id = a.refinvId AND a.reftbl = 3', 'left')
            ->join('process_outward_invoice_level as f', 'f.poil_id = a.refinvId AND a.reftbl = 4', 'left')
            ->join('purchase_return_invoice_level as j', 'j.pri_id = a.refinvId AND a.reftbl = 5', 'left')
            ->join('sales_return_invoice_level as k', 'k.sri_id = a.refinvId AND a.reftbl = 6', 'left')
            ->join('acc_voucher_tbl as r', 'r.av_id = a.refinvId AND a.reftbl = 7', 'left')
            ->join('user_tblregistration as e', 'a.selteld_by = e.userId', 'left')

                     ->join('inward_invoice_level as bs', 'bs.inw_id = h.cdnt_invoice_id AND h.cdnt_against = 2', 'left')
                    ->join('proforma_invoice_level as gs', 'gs.profo_id = h.cdnt_invoice_id AND h.cdnt_against = 3', 'left')
                    ->join('process_outward_invoice_level as fs', 'fs.poil_id = h.cdnt_invoice_id AND h.cdnt_against = 4', 'left')
                    ->join('purchase_return_invoice_level as js', 'js.pri_id = h.cdnt_invoice_id AND h.cdnt_against = 5', 'left')
                    ->join('sales_return_invoice_level as ks', 'ks.sri_id = h.cdnt_invoice_id AND h.cdnt_against = 6', 'left')
                    ->join('acc_voucher_tbl as rs', 'r.av_id = h.cdnt_invoice_id AND h.cdnt_against = 7', 'left')
                    ->join('user_tblregistration as es', 'h.cdnt_created_by = es.userId', 'left');
        // ->where('a.cdnt_status', 0);
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        if (!empty($shopId)) {
            $builder->where('h.cdnt_shop', $shopId);
        }

        $builder->orderBy('a.cdsm_id', 'desc');
        $builder->groupBy('a.cdsm_id');



        return $builder->get()->getResult();
    }

    function totalRecAmt($inwId,$tableId)
    {
        return $this->db->table('acc_tnx_table_mappaing as a')
            ->select('SUM(COALESCE(b.acc_tnx_amount, 0)) as totalRecAmount')
            ->join('acc_tnx_table as b', 'a.amap_tnx_id = b.acc_tnx_id', 'left')
            // ->where('b.acc_tnx_status', 1)
            ->where('a.amap_table_id',$tableId)
            ->where('a.amap_tnx_tbl_id', $inwId)
            ->groupBy('b.acc_tnx_id')
            ->get()
            ->getRow();
    }

    function getNotesList($ledger, $shopId, $noteType)
    {
        // Initialize the builder
        $builder = $this->db->table('credit_debit_note_table a')
            ->select('a.*,c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user,b.inw_no,g.profo_no,f.poil_tnx_no')
            ->join('tbl_ledger as c', 'a.cdnt_ledger = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.cdnt_type = d.leg_id', 'left')
            ->join('inward_invoice_level as b', 'b.inw_id = a.cdnt_invoice_id AND a.cdnt_against = 2', 'left')
            ->join('proforma_invoice_level as g', 'g.profo_id = a.cdnt_invoice_id AND a.cdnt_against = 3', 'left')
            ->join('process_outward_invoice_level as f', 'f.poil_id = a.cdnt_invoice_id AND a.cdnt_against = 4', 'left')
            ->join('user_tblregistration as e', 'a.cdnt_created_by = e.userId', 'left')
            ->where('a.cdnt_type', $noteType,)
            ->where('a.cdnt_ledger', $ledger)
            ->where('a.cdnt_shop', $shopId);
            // ->where('a.cdnt_status', 1);

        $builder->orderBy('a.cdnt_id');
        $builder->groupBy('a.cdnt_id');

        return $builder->get()->getResult();
    }

    function getVoucherList($ledger, $shopId)
    {

        $builder = $this->db->table('acc_tnxs_table as a')
        ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
        ->join('acc_voucher_tbl as b', 'a.ref_tnx_id = b.av_id AND a.ref_table = 6 ', 'left')
        ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
        ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
        ->where('b.av_shop', $shopId)
        ->where('a.tnx_party',$ledger );


        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }

        return $builder->get()->getResult();
    }
    // function deleteSettlement($cdsm_id)
    // {
    //     // Initialize the builder
    //     $builder = $this->db->table('credit_debit_note_table a')
    //         ->select('a.*, c.leg_name as supplier, d.leg_name as noteType, e.userFirstName as user');
    //     $builder->join('tbl_ledger as c', 'a.cdnt_ledger = c.leg_id', 'left')
    //         ->join('tbl_ledger as d', 'a.cdnt_type = d.leg_id', 'left')
    //         ->join('user_tblregistration as e', 'a.cdnt_created_by = e.userId', 'left')
    //         ->where('a.cdnt_type', $noteType,)
    //         ->where('a.cdnt_ledger', $ledger)
    //         ->where('a.cdnt_shop', $shopId)
    //         ->where('a.cdnt_status', 1);

    //     $builder->orderBy('a.cdnt_id');
    //     $builder->groupBy('a.cdnt_id');

    //     return $builder->get()->getResult();
    // }

    // vocher ===================================================

    // `acc_voucher_tbl`(`av_id`, `av_tnx_type`, `av_tnx_inc_no`, 
    // `av_no`, `av_add_by`, `av_shop`, `av_narretion`, `acc_tnx_id`)
    function getLastEntryVoucher()
    {
        return $this->db->table('acc_voucher_tbl as a')
            ->where('a.av_tnx_inc_no !=', 0)
            ->orderBy('a.av_id', 'desc')
            ->get()->getRow();
    }

    function getSupplierAndCustomerWithBalance()
    {
        return $this->db->table('tbl_ledger as a')
            ->select('a.*,tl.tlc_short_code,
         
    SUM(CASE WHEN b.inOutType = 1 THEN b.tnx_amount ELSE 0 END) as total_credit,
    SUM(CASE WHEN b.inOutType = 2 THEN b.tnx_amount ELSE 0 END) as total_debit,
    (SUM(CASE WHEN b.inOutType = 1 THEN b.tnx_amount ELSE 0 END) - SUM(CASE WHEN b.inOutType = 2 THEN b.tnx_amount ELSE 0 END)) as total_balance
        ')
            ->join('acc_tnxs_table as b', 'a.leg_id = b.tnx_party', 'left')
            ->join('tbl_led_contact tl', 'tl.tlc_led_id = a.leg_id', 'left')
            ->whereIn('a.leg_type', [2, 3, 4])
            ->where('a.leg_status', 1)
            ->groupBy('a.leg_id')
            ->get()
            ->getResult();
    }

    function accountsLedgerWithBalance()
    {
        return $this->db->table('tbl_ledger as a')
            ->select('a.*,
         
    SUM(CASE WHEN b.inOutType = 1 THEN b.tnx_amount ELSE 0 END) as total_credit,
    SUM(CASE WHEN b.inOutType = 2 THEN b.tnx_amount ELSE 0 END) as total_debit,
    (SUM(CASE WHEN b.inOutType = 1 THEN b.tnx_amount ELSE 0 END) - SUM(CASE WHEN b.inOutType = 2 THEN b.tnx_amount ELSE 0 END)) as total_balance
        ')
            ->join('acc_tnxs_table as b', 'a.leg_id = b.tnx_against_leg', 'left')
            ->whereIn('a.leg_type', [5, 11])
            ->where('a.leg_status', 1)
            ->groupBy('a.leg_id')
            ->get()
            ->getResult();
    }

    function saveVoucher($tnxsData, $transType,$shop,$narration)
    {
        // $this->db->transStart();
        $lastEntryData = $this->getLastEntryVoucher();
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $transType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->av_tnx_inc_no + 1;
            $transNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $transNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $voucherData = [
            'av_tnx_type' => $transType,
            'av_tnx_inc_no' => $incNo,
            'av_no' => $transNo,
            'av_shop' => $shop,
            'av_narration' => $narration,
        ];
        $isSaved = $this->saveTableData($voucherData, 'acc_voucher_tbl');
        $tnxsData['ref_tnx_id'] = $isSaved;
        $acc_tnx_id = $this->saveTableData($tnxsData, 'acc_tnxs_table');

        // $this->db->transComplete();
        return $isSaved;
    }

    function listOfVoucher($listLimit, $shopId)
    {

        $builder = $this->db->table('acc_tnxs_table as a')
        ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
        ->join('acc_voucher_tbl as b', 'a.ref_tnx_id = b.av_id AND a.ref_table = 6 ', 'left')
        ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
        ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
        ->where('b.av_shop', $shopId);

      

        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }

        return $builder->get()->getResult();
    }

    // receipt ===================================================

    // `acc_receipt_tbl`(`ar_id`, `ar_tnx_type`, `ar_tnx_inc_no`, 
    // `ar_no`, `ar_add_by`, `ar_shop`, `ar_narretion`, `acc_tnx_id`)
    function getLastEntryReceipt()
    {
        return $this->db->table('acc_receipt_tbl as a')
            ->where('a.ar_tnx_inc_no !=', 0)
            ->orderBy('a.ar_id', 'desc')
            ->get()->getRow();
    }

    // function getSupplierAndCustomerWithBalance(){
    //     return $this->db->table('tbl_ledger as a')
    //         ->select('a.*,

    //     SUM(CASE WHEN b.acc_tnx_type = 1 THEN b.acc_tnx_amount ELSE 0 END) as total_credit,
    //     SUM(CASE WHEN b.acc_tnx_type = 0 THEN b.acc_tnx_amount ELSE 0 END) as total_debit,
    //     (SUM(CASE WHEN b.acc_tnx_type = 1 THEN b.acc_tnx_amount ELSE 0 END) - SUM(CASE WHEN b.acc_tnx_type = 0 THEN b.acc_tnx_amount ELSE 0 END)) as total_balance
    //         ')
    //         ->join('acc_tnx_table as b', 'a.leg_id = b.acc_tnx_to', 'left')

    //         ->whereIn('a.leg_type', [2, 3, 4])
    //         ->where('a.leg_status', 1)
    //         ->groupBy('a.leg_id')
    //         ->get()
    //         ->getResult();
    // }

    // function accountsLedgerWithBalance()
    // {
    //     return $this->db->table('tbl_ledger as a')
    //         ->select('a.*,

    //     SUM(CASE WHEN b.acc_tnx_type = 1 THEN b.acc_tnx_amount ELSE 0 END) as total_credit,
    //     SUM(CASE WHEN b.acc_tnx_type = 0 THEN b.acc_tnx_amount ELSE 0 END) as total_debit,
    //     (SUM(CASE WHEN b.acc_tnx_type = 1 THEN b.acc_tnx_amount ELSE 0 END) - SUM(CASE WHEN b.acc_tnx_type = 0 THEN b.acc_tnx_amount ELSE 0 END)) as total_balance
    //         ')
    //         ->join('acc_tnx_table as b', 'a.leg_id = b.acc_tnx_from', 'left')
    //         ->whereIn('a.leg_type', [5, 11])
    //         ->where('a.leg_status', 1)
    //         ->groupBy('a.leg_id')
    //         ->get()
    //         ->getResult();
    // }

    function saveReceipt($tnxsData, $transType,$shop,$narration)
    {
        // $this->db->transStart();
        $lastEntryData = $this->getLastEntryReceipt();
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $transType]);

        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ar_tnx_inc_no + 1;
            $transNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $transNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $receiptData = [
            'ar_tnx_type' => $transType,
            'ar_tnx_inc_no' => $incNo,
            'ar_no' => $transNo,
            'ar_shop' => $shop,
            'ar_narration' => $narration,
        ];
        $isSaved = $this->saveTableData($receiptData, 'acc_receipt_tbl');
        $tnxsData['ref_tnx_id'] = $isSaved;

         $this->saveTableData($tnxsData, 'acc_tnxs_table');

        // $this->db->transComplete();
        return $isSaved;
    }

    function listOfReceipt($listLimit, $shopId)
    {

        $builder = $this->db->table('acc_tnxs_table as a')
        ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
        ->join('acc_receipt_tbl as b', 'a.ref_tnx_id = b.ar_id AND a.ref_table = 7 ', 'left')
        ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
        ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
        ->where('b.ar_shop', $shopId);


        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }

        return $builder->get()->getResult();
    }



    function getReceiptList($ledger, $shopId)
    {

        $builder = $this->db->table('acc_tnxs_table as a')
        ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
        ->join('acc_receipt_tbl as b', 'a.ref_tnx_id = b.ar_id AND a.ref_table = 6 ', 'left')
        ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
        ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
        ->where('b.ar_shop', $shopId)
        ->where('a.tnx_party',$ledger );


        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }

        return $builder->get()->getResult();
    }





































    function getTransactionFormatList($noteType)
    {

        return $this->db->table('mst_financial_year as b , tbl_led_note_mapping as c')
            ->select('a.*,b.start_date,b.end_date')
            ->join('mst_tranx as a', 'a.tnx_id = c.tnx_id', 'left')
            ->where('a.tnx_fin_year = b.id')
            ->where('a.tnx_status', 1)
            ->where('c.leg_id', $noteType)
            ->where('b.status', 1)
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

    function getLastEntryCrDr($tnxID)
    {
        return $this->db->table('credit_debit_note_table as a')
            ->where('a.cdnt_tnx_id', $tnxID)
            ->where('a.cdnt_inc_no !=', 0)
            ->orderBy('a.cdnt_id', 'desc')
            ->get()->getRow();
    }
    function processOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId)
    {
        $this->db->transStart();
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
                    'roll_status' => 2,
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
                    'roll_status' => 2,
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
        // $this->db->transStart();

        $lastEntryData = $this->getLastEntryProcessGrn($tnxType);
        $tnxData =  $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pg_tnx_inc_no + 1;
            $pgNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo =  $tnxData->tnx_num_starter;
            $pgNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $invoiceData['pg_no'] = $pgNo;
        $invoiceData['pg_tnx_inc_no'] = $incNo;
        $pgId = $this->saveTableData($invoiceData, 'process_grn_invoice_level');
        $invoiceCalData['pg_id'] = $pgId;
        $this->saveTableData($invoiceCalData, 'process_grn_invoice_cal');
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
                    // 'roll_stock_type' =>  $itemData['psi_stock_type'],
                    // 'roll_pack_type' =>  $itemData['psi_roll_lump'],
                    'roll_mat_id' => $this->removeLeadingZero($rollData['itemId'][$i]),
                    'roll_qty' => $rollData['roll_qty'][$i],
                    // 'roll_hsn' => '-',
                    'roll_unit' => $rollData['roll_unit'][$i],
                    'roll_rate' => $rollData['roll_rate'][$i],
                    'roll_parent' => $rollData['roll_parent'][$i],
                    'roll_batch' => $rollData['roll_batch'][$i],
                    'roll_added_by' => $rollData['roll_added_by'],
                    'roll_supplier' => $rollData['roll_supplier'],
                    'roll_location' => $rollData['roll_location'][$i],
                    'roll_remark' => $rollData['roll_remark'][$i],
                    'roll_net_wt' => $rollData['roll_net_wt'][$i],
                    'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                    'roll_source' => 4,
                    'roll_status' => 1,
                );
                $old_qty = $rollData['old_roll_qty'][$i];
                $rollId = $this->saveTableData($singleRollData, $table = 'tbl_roll_stock');
                $rollMappingData = array(
                    'pg_id' => $pgId,
                    'pgit_roll_id' => $rollId,
                    'pgit_old_qty' => $old_qty,

                );
                $rollIncNo++;
                $outputData[] = $rollMappingData;
            }
            $this->bulkInsertTable(
                'process_grn_item_level',
                $outputData
            );
            $Result = true;
        }
        // $this->db->transComplete();
        return $Result;
    }

    function getListOfProcessGrnRollEntries($listLimit, $shopId)
    {
        $builder =  $this->db->table('process_grn_invoice_level as a')
            ->select('COUNT(b.pg_id) as noOfRolls, a.*,e.userFirstName,l.leg_name')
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

    function deleteProcessGrn($pgID)
    {
        // $this->db->transStart(); // Start transaction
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
        // Delete from physical_stock_invoice_level where Physical Stock is recorded
        $this->deleteDataWithWhere(
            'process_grn_invoice_level',
            ['pg_id' => $pgID]
        );

        // $this->db->transComplete(); // End transaction
        // return true;
    }

    function getProcessGrnRolls($pgId)
    {
        return $this->db->table('process_grn_invoice_level as a')
            ->select('a.*,b.*,d.*,e.*,f.roll_no as parent_roll')
            ->where('a.pg_poil_id', $pgId)
            ->join('process_grn_item_level as b', 'a.pg_id = b.pg_id', 'left')
            ->join(
                'tbl_roll_stock as d',
                'b.pgit_roll_id = d.roll_id',
                'left'
            )
            ->join(
                'tbl_roll_stock as f',
                'd.roll_parent = f.roll_id',
                'left'
            )
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->where('d.roll_status', 1)
            ->where('d.roll_utilize', 0)
            ->groupBy('d.roll_id')
            ->get()
            ->getResult();
    }

    function getProcessGrnInvoice($pgId)
    {
        return $this->db->table('process_grn_invoice_level as a')
            ->select('a.*,b.*')
            ->where('a.pg_id', $pgId)
            ->join('process_outward_invoice_level b', 'b.poil_id = a.pg_poil_id', 'left')
            ->get()
            ->getRow();
    }
    function processOutwardRollsList($processInvId)
    {
        return $this->db->table('process_outward_item_level as b')
            ->select('d.*,e.*,SUM(child.roll_qty) as qtyReceived')
            ->where('b.po_poil_id', $processInvId)
            ->join('tbl_roll_stock as d', 'b.po_poil_roll_id = d.roll_id', 'left') // Let's get detail of original roll sent for processing
            ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
            ->join('tbl_roll_stock as child', 'd.roll_id = child.roll_parent', 'left') // Join Roll Id Of CHile On Parent
            ->join('process_grn_item_level as grnRollStock', 'child.roll_id = grnRollStock.pgit_roll_id', 'left') // Join Roll Id Of CHile On Parent
            ->groupBy('d.roll_id')
            ->get()
            ->getResult();
    }
    // function processOutwardRollsList($processInvId)
    // {
    //     return $this->db->table('process_outward_invoice_level as a')
    //         ->select('a.*,d.*,e.*')
    //         ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
    //         ->join('tbl_roll_stock as d', 'b.po_poil_roll_id = d.roll_id', 'left')
    //         ->join('mst_units as e', 'd.roll_unit = e.munId', 'left')
    //         ->where('a.poil_id', $processInvId)
    //         ->whereIn('a.poil_status', [0])
    //         ->where(
    //             'd.roll_status',
    //             2
    //         )
    //         ->where(
    //             'd.roll_utilize',
    //             3
    //         )
    //         ->get()
    //         ->getResult();
    // }
    function updateProcessGrnItem($pgId, $invoiceData, $rollData, $invoiceCalData, $tnxType)
    {
        $this->db->transStart();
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
        if (!empty($pgId)) {
            $outputData = [];
            $rollDataToUpdate = [];
            $rollItemDataToUpdate = [];
            for ($i = 0; $i < sizeof($rollData['roll_qty']); $i++) {
                // If roll ID exists, prepare for update
                if ($rollData['roll_id'][$i] > 0) {
                    $rollDataToUpdate = [
                        'roll_no' =>  $rollData['roll_id'][$i],
                        'roll_shop' => $invoiceData['pg_shop'],
                        'roll_tnx_id' => $invoiceData['pg_tnx_type'],
                        'roll_mat_id' => $this->removeLeadingZero($rollData['itemId'][$i]),
                        'roll_parent' => $rollData['roll_parent'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_added_by' => $rollData['roll_added_by'],
                        'roll_supplier' => $rollData['roll_supplier'],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_unit' => $rollData['roll_unit'][$i],
                        'roll_rate' => $rollData['roll_rate'][$i],
                        'roll_location' => $rollData['roll_location'][$i],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_source' => 4,
                        'roll_status' => 1,
                    ];
                } else {
                    // Insert new rolls
                    $rollsData = $this->getLastEntryRollStock($tnxType);
                    $rollIncNo = !empty($rollsData) ? $rollsData->roll_inc_no + 1 : 1;
                    $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
                    $singleRollData = [
                        'roll_no' => $tnxData->tnx_rollPrefix . $rollIncNo,
                        'roll_inc_no' => $rollIncNo,
                        'roll_shop' => $invoiceData['pg_shop'],
                        'roll_tnx_id' => $invoiceData['pg_tnx_type'],
                        'roll_mat_id' => $this->removeLeadingZero($rollData['itemId'][$i]),
                        'roll_parent' => $rollData['roll_parent'][$i],
                        'roll_batch' => $rollData['roll_batch'][$i],
                        'roll_added_by' => $rollData['roll_added_by'],
                        'roll_supplier' => $rollData['roll_supplier'],
                        'roll_qty' => $rollData['roll_qty'][$i],
                        'roll_unit' => $rollData['roll_unit'][$i],
                        'roll_rate' => $rollData['roll_rate'][$i],
                        'roll_location' => $rollData['roll_location'][$i],
                        'roll_remark' => $rollData['roll_remark'][$i],
                        'roll_net_wt' => $rollData['roll_net_wt'][$i],
                        'roll_gross_wt' => $rollData['roll_gross_wt'][$i],
                        'roll_source' => 4,
                        'roll_status' => 1,
                    ];
                    $old_qty = $rollData['old_roll_qty'][$i];
                    $rollId = $this->saveTableData($singleRollData, 'tbl_roll_stock');
                    $rollMappingData = [
                        'pg_id' => $pgId,
                        'pgit_roll_id' => $rollId,
                        'pgit_old_qty' => $old_qty,
                    ];
                    $rollIncNo++;
                    $outputData[] = $rollMappingData;
                }
            }
            if (sizeof($outputData) > 0) {
                $this->bulkInsertTable('process_grn_item_level', $outputData);
            }
            if (sizeof($rollItemDataToUpdate) > 0) {
                $this->bulkUpdateTable('tbl_roll_stock', $rollDataToUpdate, ['roll_id']);
            }
        }
        $this->db->transComplete();
        return true;
    }


    // process credit note
     function getListOfProcessCreditNote($listLimit, $shopId){
           $builder =  $this->db->table('acc_tnxs_table as a')
            ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
            ->join('process_outward_invoice_level as b', 'a.ref_tnx_id = b.poil_id AND a.ref_table = 8', 'left')
            ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
            ->where('b.poil_shop_id', $shopId);
            if (!empty($listLimit)) {
                $builder->limit($listLimit);
            }
        return $builder->get()->getResult();

     }
     function getProcessCreditNoteToEdit($ID){
           $builder =  $this->db->table('acc_tnxs_table as a')
            ->select('a.*,b.*,c.leg_name as clientName,c.leg_id as clientId,e.userFirstName as userName')
            ->join('process_outward_invoice_level as b', 'a.ref_tnx_id = b.poil_id AND a.ref_table = 8', 'left')
            ->join('tbl_ledger as c', 'a.tnx_party = c.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.tnx_add_by = e.userId', 'left')
            ->where('b.poil_id', $ID);
        return $builder->get()->getRow();

     }
}
