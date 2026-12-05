<?php

namespace App\Controllers\Transaction;

use App\Controllers\FunctionalController;
use App\Models\CommonModal;



class AddPreviousDataController extends FunctionalController
{
    // Function to add previous purchase entries
    function addPrePE()
    {
        $CommonModal = new CommonModal();
        $invoiceData = $CommonModal->getResultData('inward_invoice_level');
        //loop on result data
        foreach ($invoiceData as $invoice) {
            $inwardId = $invoice->inw_id;
            $tnx_amount = $CommonModal->getRowTableData('inward_invoice_level_trail', ['inw_id' => $inwardId])->inw_total ?? 0;
            $AccData = $CommonModal->getRowTableData('acc_tnxs_table', ['ref_table' => 1, 'ref_tnx_id' => $inwardId]);
            if (empty($AccData)) {
                $tnxsData  = [
                    'ref_table' => 1,
                    'ref_tnx_id' => $inwardId,
                    'isMoneyFlow' => 0,
                    'inOutType' => 1, // Indicates inflow due to goods received
                    'tnx_date' => $invoice->inw_date,
                    'tnx_party' => $invoice->inw_supplier,
                    'tnx_amount' => $tnx_amount,
                    'tnx_against_leg' => 0,
                    'tnx_add_by' => $invoice->inw_added_by,
                    'tnx_time_stamp' => date('Y-m-d H:i:s')

                ];
                $saveResult = $CommonModal->saveTableData($tnxsData, 'acc_tnxs_table');
                if (!$saveResult) {
                    error_log("Failed to save transaction data for inward ID: $inwardId");
                }
                
            }
        }
    }
// function  to add previous purchase return entries
    function addPrePRE()
    {
        $CommonModal = new CommonModal();
        $returnData = $CommonModal->getResultData('purchase_return_invoice_level');
        //loop on result data
        foreach ($returnData as $return) {
            $returnId = $return->pri_id;
            $tnx_amount = $CommonModal->getRowTableData('purchase_return_invoice_cal', ['pri_id' => $returnId])->pri_total ?? 0;
            $AccData = $CommonModal->getRowTableData('acc_tnxs_table', ['ref_table' => 4, 'ref_tnx_id' => $returnId]);
            if (empty($AccData)) {
                $tnxsData  = [
                    'ref_table' => 4, // Assuming 4 is the reference for inward return
                    'ref_tnx_id' => $returnId,
                    'isMoneyFlow' => 0,
                    'inOutType' => 2, // Indicates outflow due to goods returned
                    'tnx_date' => $return->pri_date,
                    'tnx_party' => $return->pri_supplier,
                    'tnx_amount' => $tnx_amount,
                    'tnx_against_leg' => 0,
                    'tnx_add_by' => $return->pri_add_by,
                    'tnx_time_stamp' => date('Y-m-d H:i:s')

                ];
                $saveResult = $CommonModal->saveTableData($tnxsData, 'acc_tnxs_table');
                if (!$saveResult) {
                    error_log("Failed to save transaction data for return ID: $returnId");
                }
                
            }
        }
    }
// function  to add previous performa invoice entries
    function addPrePI()
    {
        $CommonModal = new CommonModal();
        $invoiceData = $CommonModal->getResultData('proforma_invoice_level');
        //loop on result data
        foreach ($invoiceData as $invoice) {
            $piId = $invoice->profo_id;
            $tnx_amount = $CommonModal->getRowTableData('proforma_invoice_level_trail', ['profo_id' => $piId])->profo_total ?? 0;
            $AccData = $CommonModal->getRowTableData('acc_tnxs_table', ['ref_table' => 2, 'ref_tnx_id' => $piId]);
            if (empty($AccData)) {
                $tnxsData  = [
                    'ref_table' => 2, // Assuming 2 is the reference for proforma invoice
                    'ref_tnx_id' => $piId,
                    'isMoneyFlow' => 0,
                    'inOutType' => 2, // Indicates inflow due to goods received
                    'tnx_date' => $invoice->profo_date,
                    'tnx_party' => $invoice->profo_supplier,
                    'tnx_amount' => $tnx_amount,
                    'tnx_against_leg' => 0,
                    'tnx_add_by' => $invoice->profo_added_by,
                    'tnx_time_stamp' => date('Y-m-d H:i:s')

                ];
                $saveResult = $CommonModal->saveTableData($tnxsData, 'acc_tnxs_table');
                if (!$saveResult) {
                    error_log("Failed to save transaction data for proforma ID: $piId");
                }
                
            }
        }
    }

// function  to add previous sales return  invoice entries
    function addPreSRI()
    {
        $CommonModal = new CommonModal();
        $returnData = $CommonModal->getResultData('sales_return_invoice_level');
        //loop on result data
        foreach ($returnData as $return) {
            $returnId = $return->sri_id;
            $tnx_amount = $CommonModal->getRowTableData('sales_return_invoice_cal', ['sri_id' => $returnId])->sri_total ?? 0;
            $AccData = $CommonModal->getRowTableData('acc_tnxs_table', ['ref_table' => 5, 'ref_tnx_id' => $returnId]);
            if (empty($AccData)) {
                $tnxsData  = [
                    'ref_table' => 5, // Assuming 5 is the reference for sales return invoice
                    'ref_tnx_id' => $returnId,
                    'isMoneyFlow' => 0,
                    'inOutType' => 1, // Indicates inflow due to goods received
                    'tnx_date' => $return->sri_date,
                    'tnx_party' => $return->sri_customer,
                    'tnx_amount' => $tnx_amount,
                    'tnx_against_leg' => 0,
                    'tnx_add_by' => $return->sri_added_by,
                    'tnx_time_stamp' => date('Y-m-d H:i:s')

                ];
                $saveResult = $CommonModal->saveTableData($tnxsData, 'acc_tnxs_table');
                if (!$saveResult) {
                    error_log("Failed to save transaction data for sales return ID: $returnId");
                }
                
            }
        }
    }

    // function  to add previous  process outward   entries
    function addPreProcessGrn()
    {
        $CommonModal = new CommonModal();
        $receivingData = $CommonModal->getResultData('process_grn_invoice_level');
        //loop on result data
        foreach ($receivingData as $receiving) {
            $pgId = $receiving->pg_id;
            $poId = $receiving->pg_poil_id;

            $supplier = $CommonModal->getRowTableData('process_outward_invoice_level', ['poil_id' => $poId])->poil_supplier ?? '';
            $tnx_amount = $CommonModal->getRowTableData('process_grn_invoice_cal', ['pg_id' => $pgId])->pg_total ?? 0;
            $AccData = $CommonModal->getRowTableData('acc_tnxs_table', ['ref_table' => 3, 'ref_tnx_id' => $poId]);
            if (empty($AccData)) {
                $tnxsData  = [
                    'ref_table' => 3, // Assuming 3 is the reference for process recived$receiving
                    'ref_tnx_id' => $pgId,
                    'isMoneyFlow' => 0,
                    'inOutType' => 2, // Indicates outflow due to goods returned
                    'tnx_date' => $receiving->pg_date,
                    'tnx_party' => $supplier,
                    'tnx_amount' => $tnx_amount,
                    'tnx_against_leg' => 0,
                    'tnx_add_by' => $receiving->pg_added_by,
                    'tnx_time_stamp' => date('Y-m-d H:i:s')

                ];
                $saveResult = $CommonModal->saveTableData($tnxsData, 'acc_tnxs_table');
                if (!$saveResult) {
                    error_log("Failed to save transaction data for process GRN ID: $poId");
                }
                
            }
        }
    }

}
