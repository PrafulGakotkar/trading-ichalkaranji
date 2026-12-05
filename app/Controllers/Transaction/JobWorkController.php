<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\JobWorkModal;
use App\Models\Master\CommonMasterModal;


class JobWorkController extends BaseController
{

    function manageOutwardProcess()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $JobWorkModal = new JobWorkModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['tnxData'] = $JobWorkModal->getTransactionListData([13]);
            $data['ledgerListData'] = $JobWorkModal->getSupplierAndCustomer();
            $data['processListData'] = $JobWorkModal->getResultWhereData('mst_process', ['process_status' => 1]);

            return view('JobWork/processOutwardView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    // process_outward_item_leval`(`po_poil_id`, `po_poil_roll_id`, `po_poil_remark
    // `process_outward_invoice_level`(`poil_id`, `poil_shop_id`, `poil_tnx_type`, `poil_tnx_inc_no`, `poil_tnx_no`, `poil_date`, `poill_supplier`, `poil_process`, `poil_by`, `poil_remark`, `poil_status`, `poil_time_stamp`, `poil_rec_by`, `poil_rec_date`, `poil_rec_remark`, `poil_rec_time_stamp`, `poil_transporter`, `poil_vehicle_no`)
    function processOutwardRollsAjax()
    {

        $roll_id  = $this->request->getPost('roll_id[]');
        $roll_remark  = $this->request->getPost('po_poil_remark[]');

        $transType  = $this->request->getPost('poil_tnx_type');
        $transNo  = $this->request->getPost('poil_tnx_no');
        $date  = $this->request->getPost('poil_date');
        $process  = $this->request->getPost('poil_process');
        $supplier  = $this->request->getPost('poil_supplier');
        $remark  = $this->request->getPost('poil_remark');
        $transporter  = $this->request->getPost('poil_transporter');
        $vehicle_no  = $this->request->getPost('vehicle_no');
        $loggedUserId  = $this->request->getPost('loggedUserId');
        $shopId  = $this->request->getPost('labId');

        $JobWorkModal = new JobWorkModal();
        $isSaved = $JobWorkModal->processOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are shipping to process';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }

        return $this->response->setJSON($outPut);
    }
    function processOutwardInvoiceNoAjax()
    {

        $tnxType = $this->request->getPost('tnxType');
        $JobWorkModal = new JobWorkModal();
        $lastEntryData = $JobWorkModal->getLastEntryProcessOutward($tnxType);
        $tnxData =  $JobWorkModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->poil_tnx_inc_no + 1;
            $output['poNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['poNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($output);
    }
    function getMasterDataStockTransAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $JobWorkModal = new JobWorkModal();
        $data['itemData'] = $JobWorkModal->getResultWhereData('mst_items', ['item_status' => 1]);
        $data['registeredShopJsonData'] = $JobWorkModal->getResultData('mst_shop');
        return $this->response->setJSON($data);
    }
    function getListProcessOutwardRollsAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $JobWorkModal = new JobWorkModal();
        $data = $JobWorkModal->getListProcessOutwardRolls($listLimit, $shopId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function getProcessOutwardRollsDetailsToEditAjax()
    {
        $poil_id = $this->request->getPost('poil_id');
        $JobWorkModal = new JobWorkModal();
        $output['invoiceData'] = $JobWorkModal->getProcessOutwardRollsDetails($poil_id);
        $output['itemData'] = $JobWorkModal->rollsItemDataDetail($poil_id);
        // $output['openQuotList'] = $JobWorkModal->getResultWhereData('quot_invoice_level', ['qoui_id' => $output['invoiceData']->profo_ref_quot]);
        // $output['proformaId'] = $poil_id;
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function deleteProcessOutwardAjax()
    {
        $transfer_id = $this->request->getPost('poil_id');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $JobWorkModal = new JobWorkModal();
        // check current status of transfer, if confirmed then give alert that it is confirmed
        $transferData =  $JobWorkModal->getRowTableData('process_outward_invoice_level', ['poil_id' => $transfer_id]);
        if ($transferData->poil_status >= 1) {
            $data['status'] = 400;
            $data['msg'] = 'Process Outward Invoice Is Already Marked Completed, thus can\'t be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Process Outward Deleted';
            $JobWorkModal->deleteProcessOutwardRollData($transfer_id);
        }
        $data['transferList'] = $JobWorkModal->getListProcessOutwardRollsEntry($listLimit, $shopId);
        return $this->response->setJSON($data);
    }

    function updateProcessOutwardRollsAjax()
    {

        $poilID  = $this->request->getPost('poilID');

        $roll_id  = $this->request->getPost('roll_id[]');
        $roll_remark  = $this->request->getPost('po_poil_remark[]');

        $transType  = $this->request->getPost('poil_tnx_type');
        $transNo  = $this->request->getPost('poil_tnx_no');
        $date  = $this->request->getPost('poil_date');
        $process  = $this->request->getPost('poil_process');
        $supplier  = $this->request->getPost('poil_supplier');
        $remark  = $this->request->getPost('poil_remark');
        $transporter  = $this->request->getPost('poil_transporter');
        $vehicle_no  = $this->request->getPost('vehicle_no');
        $loggedUserId  = $this->request->getPost('loggedUserId');
        $shopId  = $this->request->getPost('labId');

        $JobWorkModal = new JobWorkModal();
        $isSaved = $JobWorkModal->updateProcessOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId, $poilID);

        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are Updated';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }

        return $this->response->setJSON($outPut);
    }


    // ==================================== manageProcessGrn ===================================


    function manageProcessGrn()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $JobWorkModal = new JobWorkModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['tnxData'] = $JobWorkModal->getTransactionListData([14]);
            $data['ledgerListData'] = $JobWorkModal->getSupplierAndCustomer();
            return view('JobWork/processGrnView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function processGrnInvoiceNoAjax()
    {

        $tnxType = $this->request->getPost('tnxType');
        $JobWorkModal = new JobWorkModal();
        $lastEntryData = $JobWorkModal->getLastEntryProcessGrn($tnxType);
        $tnxData =  $JobWorkModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pg_tnx_inc_no + 1;
            $output['pgNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['pgNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $rollData =  $JobWorkModal->getLastEntryRollStock($tnxType);
        if (!empty($rollData)) {
            $incNo = $rollData->roll_inc_no + 1;
            $output['rollNo'] = $tnxData->tnx_rollPrefix . $incNo;
            $output['rollIncNo'] = $incNo;
            $output['rollPrefix'] = $tnxData->tnx_rollPrefix;
        } else {
            if ($tnxData->tnx_rollNum_starter) {
                $incNo =  $tnxData->tnx_rollNum_starter;
            } else {
                $incNo = 1;
            }
            $output['rollNo'] = $tnxData->tnx_rollPrefix . $incNo;
            $output['rollIncNo'] = $incNo;
            $output['rollPrefix'] = $tnxData->tnx_rollPrefix;
        }
        echo json_encode($output);
    }

    function getMasterDataForProcessGrn()
    {
        $shopId  = $this->request->getPost('shopId');
        $JobWorkModal = new JobWorkModal();
        $CommonMasterModal = new CommonMasterModal();
        $MasterItemModel = new \App\Models\Master\MasterModal();
        $output['itemData'] = $JobWorkModal->getResultWhereData('mst_items', ['item_status' => 1]);
        $output['parentArticles'] = $MasterItemModel->getParentArticles();
        $output['customerList'] = $JobWorkModal->getSupplierAndCustomer();
        $output['locationList'] = $CommonMasterModal->getListOfLocation($shopId);
        $output['gstData'] = $JobWorkModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $output['hsnData'] = $JobWorkModal->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);
        $output['unitList'] = $JobWorkModal->getResultWhereData('mst_units', ['uni_status' => 1]);
        return $this->response->setJSON($output);
    }

    function getSupplierBasedOpenProcessChallanList()
    {
        $suppId = $this->request->getPost('supplierSelected');
        $JobWorkModal = new JobWorkModal();
        $output['invoiceList'] = $JobWorkModal->getSupplierSpecificOpenProcessChallanList($suppId);
        return $this->response->setJSON($output);
    }
    function getProcessChallanBasedDetailsAjax()
    {
        $processChallanId = $this->request->getPost('processChallanId');
        $JobWorkModal = new JobWorkModal();
        $output['itemListWithRate'] = $JobWorkModal->getItemSpecificToProcessSentChallan($processChallanId);
        $output['rollSentList'] = $JobWorkModal->getRollSentList($processChallanId);
        $output['rollReceivedList'] = $JobWorkModal->getRollReceivedList($processChallanId);
        return $this->response->setJSON($output);
    }


    function addProcessGrnItemAjax()
    {
        // invoice level data pg_hsn
        $tnxType = $this->request->getPost('pg_tnx_type');
        
        $invoiceData['pg_tnx_type'] = $this->request->getPost('pg_tnx_type');
        $invoiceData['pg_no'] = $this->request->getPost('pg_no');
        $invoiceData['pg_date'] = $this->request->getPost('pg_date');
        $invoiceData['pg_poil_id'] = $this->request->getPost('pg_pr_no'); // Id of Invoice for which its sent 
        $invoiceData['pg_batch_no'] = $this->request->getPost('pg_batch_no');
        $invoiceData['pg_fold_len'] = $this->request->getPost('pg_fold_len');
        $invoiceData['pg_job_rate'] = $this->request->getPost('pg_job_rate');
        $invoiceData['pg_remark'] = $this->request->getPost('pg_remark');
        $invoiceData['pg_ref_doc'] = $this->request->getPost('pg_ref_doc'); //++
        $invoiceData['pg_ref_doc_date'] = $this->request->getPost('pg_ref_doc_date'); //++
        $invoiceData['pg_sendDesign'] = $this->request->getPost('sendDesign'); //++
        $invoiceData['pg_recDesign'] = $this->request->getPost('recDesign'); //++
        $invoiceData['pg_hsn'] = $this->request->getPost('pg_hsn'); //++
        $invoiceData['pg_stock_type'] = $this->request->getPost('pg_stock_type'); //++
        $invoiceData['pg_roll_lump'] = $this->request->getPost('pg_roll_lump'); //++
        $invoiceData['pg_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pg_shop'] = $this->request->getPost('labId');

        // Customer is not required since we are mapping the data of invoice against sent invoice, thus supplier will be same as sent to .
        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('pg_customer');
        $rollData['roll_sample'] = $this->request->getPost('roll_sample');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');

        // cal data
        $invoiceCalData['pg_item_total'] = $this->request->getPost('pg_item_total');
        $invoiceCalData['pg_discount_per'] = $this->request->getPost('pg_discount_per');
        $invoiceCalData['pg_discount_amt'] = $this->request->getPost('pg_discount_amt');
        $invoiceCalData['pg_net_total'] = $this->request->getPost('pg_net_total');
        $invoiceCalData['pg_frieght'] = $this->request->getPost('pg_frieght');
        $invoiceCalData['pg_additional'] = $this->request->getPost('pg_additional');
        $invoiceCalData['pg_gst_per'] = $this->request->getPost('pg_gst_per');
        $invoiceCalData['pg_gst_amt'] = $this->request->getPost('pg_gst_amt');
        $invoiceCalData['pg_round_amt'] = $this->request->getPost('pg_round_amt');
        $invoiceCalData['pg_total'] = $this->request->getPost('pg_total');
        // Ensure all required fields are accounted for
        if (empty($invoiceCalData['pg_discount_per'])) {
            $invoiceCalData['pg_discount_per'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_discount_amt'])) {
            $invoiceCalData['pg_discount_amt'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_frieght'])) {
            $invoiceCalData['pg_frieght'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_additional'])) {
            $invoiceCalData['pg_additional'] = 0; // Default to 0 if not provided
        }

        $SalesModal = new JobWorkModal();
        $isSaved = $SalesModal->addProcessGrnItem($invoiceData, $rollData, $invoiceCalData, $tnxType);

        $tnxsData  = [
            'ref_table' => 3,
            'ref_tnx_id' =>$isSaved,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $invoiceData['pg_date'],
            'tnx_party' => $rollData['roll_supplier'],
            'tnx_amount' => $invoiceCalData['pg_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['pg_added_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        if ($isSaved) {
            $SalesModal->saveTableData($tnxsData,'acc_tnxs_table' );
            $outPut['status'] = 200;
            $outPut['msg'] = 'GRN Created Successfully';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something went wrong try again.';
        }

        return $this->response->setJSON($outPut);
    }

    function getListOfProcessGrnRollAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        $SalesModal = new JobWorkModal();
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessGrnRollEntries($listLimit, $labId);
        return $this->response->setJSON($data);
    }
    function getListOfProcessForceClosedGrnRollAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        $SalesModal = new JobWorkModal();
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessForceClosedGrnRoll($listLimit, $labId);
        return $this->response->setJSON($data);
    }

    function deleteProcessGrnAjax()
    {
        $pgId = $this->request->getPost('pgId');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new JobWorkModal();
        $data['status'] = 200;
        $data['msg'] = 'Process Grn  Deleted';
       $rollData =  $SalesModal->deleteProcessGrn($pgId);
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessGrnRollEntries($listLimit, $shopId);
        $SalesModal->deleteDataWithWhere('acc_tnxs_table', ['ref_table' => 3, 'ref_tnx_id' => $pgId]);
        return $this->response->setJSON($data);
    }
    function closedProcessGrnAjax()
    {
        $Id = $this->request->getPost('Id');
        $pgId = $this->request->getPost('pgId');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new JobWorkModal();
        $data['status'] = 200;
        $data['msg'] = 'Status Changed';
        $SalesModal->updateTableData('process_outward_invoice_level', ['poil_id' => $pgId], ['poil_status' => $Id]);
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessForceClosedGrnRoll($listLimit, $shopId);
        return $this->response->setJSON($data);
    }

    function getProcessGrnRollsDetailsAjax()
    {
        $pgId = $this->request->getPost('pgId');
        $SalesModal = new JobWorkModal();
        // Get Data od GRN TO Edit Invoice Level Data -------(1)
        $output['invoiceList'] = $SalesModal->getProcessGrnInvoice($pgId);
        $output['invoiceCalList'] = $SalesModal->getRowTableData('process_grn_invoice_cal', ['pg_id' => $pgId]);
        // Get GRN Roll Details Data
        // Get Process Send ID From Above Invoice level (1) data
        $processInvId = $output['invoiceList']->pg_poil_id;
        $output['grnRoll'] = $SalesModal->getProcessGrnRolls($pgId);
        // Based on Process Send Id get the roll list & balance detail
        // Previous Received Rolls For Same Invoice Id(1)
        $customerId =  $output['invoiceList']->poil_supplier;
        $shopId =  $output['invoiceList']->poil_shop_id;
        $output['itemList'] = $SalesModal->getResultWhereData('mst_items', ['item_status' => 1]);
        $output['itemInStock'] = $SalesModal->processOutwardRollsList($processInvId);
        $output['invoiceIDList'] = $SalesModal->customerInvoiceList($customerId, $shopId);
        $output['gstData'] =  $SalesModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        return $this->response->setJSON($output);
    }

    function getProcessGrnDetailsAjax()
    {
        $pgId = $this->request->getPost('pgId');
        $JobWorkModal = new JobWorkModal();
        // Get GRN Invoice level Data
        $output['grnData'] = $JobWorkModal->getProcessGrnInvoice($pgId);
        $processChallanId =  $output['grnData']->pg_poil_id;
        // Get Roll Data of Current Invoice
        $output['rollData'] = $JobWorkModal->getProcessGrnRolls($pgId);
        // Get Data of Invoice Sent
        $output['itemListWithRate'] = $JobWorkModal->getItemSpecificToProcessSentChallan($processChallanId);
        $output['rollSentList'] = $JobWorkModal->getRollSentList($processChallanId);
        // Get Data of Roll Received for Other Connected GRN to Same Challan
        $output['rollReceivedList'] = $JobWorkModal->getRollReceivedListForEdit($processChallanId, $pgId);
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function updateProcessGrnItemAjax()
    {
        // invoice level data
        $tnxType = $this->request->getPost('pg_tnx_type');
        $pgId = $this->request->getPost('pgId');

        $invoiceData['pg_tnx_type'] = $this->request->getPost('pg_tnx_type');
        $invoiceData['pg_no'] = $this->request->getPost('pg_no');
        $invoiceData['pg_date'] = $this->request->getPost('pg_date');
        $invoiceData['pg_poil_id'] = $this->request->getPost('pg_pr_no');
        $invoiceData['pg_batch_no'] = $this->request->getPost('pg_batch_no');
        $invoiceData['pg_fold_len'] = $this->request->getPost('pg_fold_len');
        $invoiceData['pg_job_rate'] = $this->request->getPost('pg_job_rate');
        $invoiceData['pg_remark'] = $this->request->getPost('pg_remark');
        $invoiceData['pg_ref_doc'] = $this->request->getPost('pg_ref_doc'); //++
        $invoiceData['pg_ref_doc_date'] = $this->request->getPost('pg_ref_doc_date'); //++
        $invoiceData['pg_sendDesign'] = $this->request->getPost('sendDesign'); //++
        $invoiceData['pg_recDesign'] = $this->request->getPost('recDesign'); //++
        $invoiceData['pg_hsn'] = $this->request->getPost('pg_hsn'); //++
        $invoiceData['pg_stock_type'] = $this->request->getPost('pg_stock_type'); //++
        $invoiceData['pg_roll_lump'] = $this->request->getPost('pg_roll_lump'); //++
        $invoiceData['pg_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pg_shop'] = $this->request->getPost('labId');
        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('pg_customer');
        $rollData['roll_sample'] = $this->request->getPost('roll_sample');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');
        $rollData['roll_id'] = $this->request->getPost('roll_id'); //  to edit if data exist
        // cal data
        $invoiceCalData['pg_item_total'] = $this->request->getPost('pg_item_total');
        $invoiceCalData['pg_discount_per'] = $this->request->getPost('pg_discount_per');
        $invoiceCalData['pg_discount_amt'] = $this->request->getPost('pg_discount_amt');
        $invoiceCalData['pg_net_total'] = $this->request->getPost('pg_net_total');
        $invoiceCalData['pg_frieght'] = $this->request->getPost('pg_frieght');
        $invoiceCalData['pg_additional'] = $this->request->getPost('pg_additional');
        $invoiceCalData['pg_gst_per'] = $this->request->getPost('pg_gst_per');
        $invoiceCalData['pg_gst_amt'] = $this->request->getPost('pg_gst_amt');
        $invoiceCalData['pg_round_amt'] = $this->request->getPost('pg_round_amt');
        $invoiceCalData['pg_total'] = $this->request->getPost('pg_total');
        // Ensure all required fields are accounted for
        if (empty($invoiceCalData['pg_discount_per'])) {
            $invoiceCalData['pg_discount_per'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_discount_amt'])) {
            $invoiceCalData['pg_discount_amt'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_frieght'])) {
            $invoiceCalData['pg_frieght'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['pg_additional'])) {
            $invoiceCalData['pg_additional'] = 0; // Default to 0 if not provided
        }
        $tnxsData  = [
            'ref_table' => 3,
            'ref_tnx_id' =>$pgId,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $invoiceData['pg_date'],
            'tnx_party' => $rollData['roll_supplier'],
            'tnx_amount' => $invoiceCalData['pg_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['pg_added_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $SalesModal = new JobWorkModal();
        $isSaved = $SalesModal->updateProcessGrnItem($pgId, $invoiceData, $rollData, $invoiceCalData, $tnxType);
        if ($isSaved) {
            $SalesModal->updateTableData('acc_tnxs_table', ['ref_table' => 3,
            'ref_tnx_id' =>$pgId], $tnxsData);
            $outPut['status'] = 200;
            $outPut['msg'] = 'GRN Updated Successfully';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something went wrong try again.';
        }
        // $outPut['status'] = $isSaved;
        return $this->response->setJSON($outPut);
    }
}
