<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Controllers\Transaction\DocumentController;
use App\Models\Transaction\PurchaseModal;
use App\Models\Master\CommonMasterModal;
use App\Models\Master\MasterModal;
use App\Models\Transaction\POPrintModal;

class PurchaseController extends DocumentController
{
    /**
     * Primary with shades must not be used as roll_mat_id; standalone primary OK.
     * @return array{ok:bool,mat_id:?int,msg:string}
     */
    private function resolvePurchaseMatId($matId): array
    {
        $MasterModel = new MasterModal();
        return $MasterModel->resolveStockMatId($matId);
    }

    // ========================Purchase Order===============================

    function purchaseOrder()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['tnxData'] = $PurchaseModal->getTransactionListData([1]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/poView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getPoInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $PurchaseModal = new PurchaseModal();
        $lastEntryData = $PurchaseModal->getLastEntry($tnxType);
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->poi_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($poNo);
    }
    function getMasterDataAjax()
    {
        $PurchaseModal = new PurchaseModal();
        $output['itemData'] = $PurchaseModal->getItems();
        $output['parentArticles'] = $PurchaseModal->getParentArticles();
        $output['unitData'] = $PurchaseModal->getResultWhereData('mst_units', ['uni_status' => 1]);
        $output['gstData'] =  $PurchaseModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $output['poStatus'] = poStatus;
        $output['stockArray'] = stockArray;
        $output['packArray'] = packArray;
        $output['inwardStatus'] = inwardStatus;
        $output['hsnListArray'] = $PurchaseModal->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);

        return $this->response->setJSON($output);
    }
    function getMasterDataShopBasedStockAjax()
    {
        $labId = $this->request->getPost('labId');
        $PurchaseModal = new PurchaseModal();
        $output['itemData'] = $PurchaseModal->getStockItemListData($labId);
        $output['parentArticles'] = $PurchaseModal->getParentArticles();
        $output['unitData'] = $PurchaseModal->getResultWhereData('mst_units', ['uni_status' => 1]);
        $output['gstData'] =  $PurchaseModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $output['poStatus'] = poStatus;
        $output['stockArray'] = stockArray;
        $output['packArray'] = packArray;
        $output['inwardStatus'] = inwardStatus;
        $output['proformaStatus'] = proformaStatus;
        $output['hsnListArray'] = $PurchaseModal->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);
        return $this->response->setJSON($output);
    }
    // Save Data-----------------------------
    function savePoDataAjax()
    {
        $postData = $this->request->getPost();
        $matErr = assertStockMatIds($postData['poit_item'] ?? []);
        if ($matErr !== null) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matErr]);
        }
        $PurchaseModal = new PurchaseModal();
        $invoiceId = $PurchaseModal->savePoData($postData);

        return $this->response->setJSON($invoiceId);
    }
    function updatePoDataAjax()
    {
        $postData = $this->request->getPost();
        $matErr = assertStockMatIds($postData['poit_item'] ?? []);
        if ($matErr !== null) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matErr]);
        }
        $PurchaseModal = new PurchaseModal();
        $invoiceId = $PurchaseModal->updatePoData($postData);

        return $this->response->setJSON($invoiceId);
    }

    function getListOfPoAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $PurchaseModal = new PurchaseModal();
        $data = $PurchaseModal->getListOfPos($listLimit, [0, 1, 2, 3, 4, 5]); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function getPODetailToEditAjax()
    {
        $poId = $this->request->getPost('poId');
        $PurchaseModal = new PurchaseModal();
        $data['poInvoiceData'] = $PurchaseModal->getRowTableData('po_invoice_level as a,po_invoice_level_trail as b', 'a.poi_id =b.poi_id AND a.poi_id=' . $poId); // get the invoice level data
        $data['poItemData'] = $PurchaseModal->getResultWhereData('po_item_level', ['poit_po_id' => $poId]); // This function will save the PO data
        $data['poRejectedData'] = $PurchaseModal->getResultWhereData('po_rejection_amend_copy', ['prac_po_id' => $poId]); // This function will save the PO data
        // $data['agentData'] = $PurchaseModal->getRowTableData('agent_maping', ['inv_id' => $poId, 'table_id' => 0]);
        return $this->response->setJSON($data);
    }
    function deletePOAjax()
    {
        $poId = $this->request->getPost('poId');
        $listLimit = $this->request->getPost('listLimit');
        $PurchaseModal = new PurchaseModal();
        // check current status of PO, if confirmed then give alter that is confirmed
        $poData =  $PurchaseModal->getRowTableData('po_invoice_level', ['poi_id' => $poId]);
        if ($poData->poi_status == 3) {
            $data['status'] = 400;
            $data['msg'] = 'PO Already Approved, thus cant be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'PO Deleted';
            $PurchaseModal->deleteDataWithWhere('po_invoice_level', ['poi_id' => $poId]);
            $PurchaseModal->deleteDataWithWhere('po_invoice_level_trail', ['poi_id' => $poId]);
            $PurchaseModal->deleteDataWithWhere('po_item_level', ['poit_po_id' => $poId]);
        }
        $data['poList'] = $PurchaseModal->getListOfPos($listLimit, [0, 1, 2, 3, 4, 5]); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    // ========================Purchase Order Approval===============================

    function poApproval()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/poListApprovalView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getListOfPoForApprovalAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $poStatusType = $this->request->getPost('poStatusType');
        $poStatusArray = explode(',', $poStatusType);
        $PurchaseModal = new PurchaseModal();
        $data['poList'] = $PurchaseModal->getListOfPos($listLimit, $poStatusArray); // This function will save the PO data
        $data['poStatus'] = poStatus;

        return $this->response->setJSON($data);
    }
    function getPODetailToPreviewAjax()
    {
        $poId = $this->request->getPost('poId');
        $PurchaseModal = new PurchaseModal();
        $data['poInvoiceData'] = $PurchaseModal->getPoInvoiceLevelData($poId); // get the invoice level data
        $data['poItemData'] = $PurchaseModal->getItemLevelData($poId); // This function will save the PO data
        $data['poRejectedData'] = $PurchaseModal->getRejectedPoData($poId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function approvalRejectionPoAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $poStatusType = $this->request->getPost('poStatusType');
        $poStatusArray = explode(',', $poStatusType);
        $poId = $this->request->getPost('poiIdToGet');
        $status = $this->request->getPost('status');
        $rejectionReason = $this->request->getPost('rejectionReason');
        $user_id = $this->request->getPost('user_id');
        $PurchaseModal = new PurchaseModal();
        if ($status == 2) {
            // Reject PO
            $poData['poInvoiceData'] = $PurchaseModal->getPoInvoiceLevelData($poId); // get the invoice level data
            $poData['poItemData'] = $PurchaseModal->getItemLevelData($poId); // get the item level data
            $rejectData['prac_po_id'] =  $poId;
            $rejectData['prac_date_time'] = date('Y-m-d H:is');
            $rejectData['prac_rejected_by'] =   $user_id;
            $rejectData['prac_rejected_remark'] =  $rejectionReason;
            $rejectData['prac_po_data'] = serialize($poData);
            $rejectData['prac_po_by'] =  $poData['poInvoiceData']->poi_added_by;
            $rejectData['prac_po_id'] =  $poId;
            $PurchaseModal->saveTableData($rejectData, 'po_rejection_amend_copy');
        }
        $PurchaseModal->updateTableData('po_invoice_level', ['poi_id' => $poId], ['poi_status' => $status, 'poi_approved_by' => $user_id]);
        $data['poList'] = $PurchaseModal->getListOfPos($listLimit, $poStatusArray); // This function will save the PO data
        return $this->response->setJSON($data);
    }

    // ========================Purchase Entry ===============================
    function purchaseEntry()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['tnxData'] = $PurchaseModal->getTransactionListData([8]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/purchaseEntryView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getInwardInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $PurchaseModal = new PurchaseModal();
        $lastEntryData = $PurchaseModal->getLastEntryInward($tnxType);
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->inw_tnx_inc_no + 1;
            $output['poNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['poNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $rollData =  $PurchaseModal->getLastEntryRollStock($tnxType);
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
    function getListOfOpenPoOfClientAjax()
    {
        $supplierId = $this->request->getPost('supplierId');
        $PurchaseModal = new PurchaseModal();
        $poData =  $PurchaseModal->getResultWhereData('po_invoice_level', ['poi_supplier' => $supplierId]);
        echo json_encode($poData);
    }
    function getListOfPurchaseEntryAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        // $labId = 2;
        $PurchaseModal = new PurchaseModal();
        $data = $PurchaseModal->getListOfPurchaseEntry($listLimit, $labId); // This function will save the PO data
        return $this->response->setJSON($data);
    }

    function getPurchaseDetailToEditAjax()
    {
        $inwardId = $this->request->getPost('inwId');
        $PurchaseModal = new PurchaseModal();
        $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
        $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
        $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
        $output['openPoList'] = $PurchaseModal->getResultWhereData('po_invoice_level', ['poi_supplier' => $output['invoiceData']->inw_supplier]);
        $output['inwardId'] = $inwardId;
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->inw_tnx_type]);
        $rollData =  $PurchaseModal->getLastEntryRollStock($output['invoiceData']->inw_tnx_type);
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
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function createInwardAndAddNewItemAjax()
    {
        // Invoice Data
        $invoiceData['inw_tnx_type'] = $this->request->getPost('inw_tnx_type');
        $invoiceData['inw_no'] = $this->request->getPost('inw_no');
        $invoiceData['inw_date'] = $this->request->getPost('inw_date');
        $invoiceData['inw_ref_doc'] = $this->request->getPost('inw_ref_doc');
        $invoiceData['inw_ref_date'] = $this->request->getPost('inw_ref_date');
        $invoiceData['inw_supplier'] = $this->request->getPost('inw_supplier');
        $invoiceData['inw_agent'] = $this->request->getPost('inw_agent');
        $invoiceData['inw_pay_term'] = $this->request->getPost('inw_pay_term');
        if ($this->request->getPost('inw_term_days')) {
            $invoiceData['inw_term_days'] = $this->request->getPost('inw_term_days');
        }
        $invoiceData['inw_ref_po'] = $this->request->getPost('inw_ref_po');
        $invoiceData['inw_trans_on'] = $this->request->getPost('inw_trans_on');
        $invoiceData['inw_trans_by'] = $this->request->getPost('inw_trans_by');
        $invoiceData['inw_trans_mode'] = $this->request->getPost('inw_trans_mode');
        $invoiceData['inw_remark'] = $this->request->getPost('inw_remark');

        $invoiceData['inw_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['inw_shop_id'] = $this->request->getPost('labId');
        $invoiceData['inw_timeStamp'] = date('Y-m-s H:i:s');
        // Invoice Trail Data
        $invoiceTrailData['inw_item_total'] = $this->request->getPost('inw_item_total');
        $invoiceTrailData['inw_discount_per'] = $this->request->getPost('inw_discount_per');
        $invoiceTrailData['inw_discount_amt'] = $this->request->getPost('inw_discount_amt');
        $invoiceTrailData['inw_net_total'] = $this->request->getPost('inw_net_total');
        $invoiceTrailData['inw_gst_per'] = $this->request->getPost('inw_gst_per');
        $invoiceTrailData['inw_gst_amt'] = $this->request->getPost('inw_gst_amt');
        $invoiceTrailData['inw_frieght'] = $this->request->getPost('inw_frieght');
        $invoiceTrailData['inw_additional'] = $this->request->getPost('inw_additional');
        $invoiceTrailData['inw_round_status'] = $this->request->getPost('inw_round_status');
        $invoiceTrailData['inw_round_amt'] = $this->request->getPost('inw_round_amt');
        $invoiceTrailData['inw_total'] = $this->request->getPost('inw_total');
        // Item  Details
        $matResolved = $this->resolvePurchaseMatId($this->request->getPost('init_mat_id'));
        if (!$matResolved['ok']) {
            echo json_encode(['status' => 400, 'msg' => $matResolved['msg']]);
            return;
        }
        $itemData['init_mat_id'] = $matResolved['mat_id'];
        $itemData['init_roll_lump'] = $this->request->getPost('init_roll_lump');
        $itemData['init_stock_type'] = $this->request->getPost('init_stock_type');
        $itemData['init_sup_dsg'] = $this->request->getPost('init_sup_dsg');
        $itemData['init_bale_no'] = $this->request->getPost('init_bale_no');
        $itemData['init_no_pcs'] = $this->request->getPost('init_no_pcs');
        $itemData['init_qty'] = $this->request->getPost('init_qty');
        $itemData['init_hsn'] = $this->request->getPost('init_hsn');
        $itemData['init_unit'] = $this->request->getPost('init_unit');
        $itemData['init_rate'] = $this->request->getPost('init_rate');
        $itemData['init_net_wt'] = $this->request->getPost('init_net_wt');
        $itemData['init_gross_wt'] = $this->request->getPost('init_gross_wt');
        $itemData['init_remark'] = $this->request->getPost('init_remark');
        $itemData['init_fold_len'] = $this->request->getPost('init_fold_len');
        // Roll Details
        $rollData['roll_no'] = $this->request->getPost('roll_no');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['iirm_sup_bale_no'] = $this->request->getPost('iirm_sup_bale_no');
        $rollData['iirm_sup_roll_no'] = $this->request->getPost('iirm_sup_roll_no');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');



        $PurchaseModal = new PurchaseModal();
        $inwardId = $PurchaseModal->createInwardAndAddNewItemData($invoiceData, $invoiceTrailData, $itemData, $rollData);
        $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
        $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
        $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
        $output['inwardId'] = $inwardId;


        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $invoiceData['inw_tnx_type']]);
        $rollData =  $PurchaseModal->getLastEntryRollStock($invoiceData['inw_tnx_type']);
        // `acc_tnxs_table`(`att_id`, `ref_table`, `ref_tnx_id`, `isMoneyFlow`, `inOutType`, `tnx_date`, `tnx_party`, `tnx_amount`, `tnx_against_leg`, `tnx_add_by`, `tnx_time_stamp`

        $tnxsData  = [
            'ref_table' => 1,
            'ref_tnx_id' => $inwardId,
            'isMoneyFlow' => 0,
            'inOutType' => 1, // we receive the goods thus considered as inflow
            'tnx_date' => $invoiceData['inw_date'],
            'tnx_party' => $invoiceData['inw_supplier'],
            'tnx_amount' => $invoiceTrailData['inw_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['inw_added_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $PurchaseModal->saveTableData($tnxsData, 'acc_tnxs_table');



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
        $output['msg'] = 'Invoice Created';
        $output['status'] = 200;
        echo json_encode($output);
    }
    function editItemToInwardInvoiceAjax()
    {
        // Job Details
        $inwardId = $this->request->getPost('inwardId');
        $itemId = $this->request->getPost('itemId');

        // Item  Details
        $matResolved = $this->resolvePurchaseMatId($this->request->getPost('init_mat_id'));
        if (!$matResolved['ok']) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matResolved['msg']]);
        }
        $itemData['init_mat_id'] = $matResolved['mat_id'];
        $itemData['init_roll_lump'] = $this->request->getPost('init_roll_lump');
        $itemData['init_stock_type'] = $this->request->getPost('init_stock_type');
        $itemData['init_sup_dsg'] = $this->request->getPost('init_sup_dsg');
        $itemData['init_bale_no'] = $this->request->getPost('init_bale_no');
        $itemData['init_no_pcs'] = $this->request->getPost('init_no_pcs');
        $itemData['init_qty'] = $this->request->getPost('init_qty');
        $itemData['init_hsn'] = $this->request->getPost('init_hsn');
        $itemData['init_unit'] = $this->request->getPost('init_unit');
        $itemData['init_rate'] = $this->request->getPost('init_rate');
        $itemData['init_net_wt'] = $this->request->getPost('init_net_wt');
        $itemData['init_gross_wt'] = $this->request->getPost('init_gross_wt');
        $itemData['init_remark'] = $this->request->getPost('init_remark');
        $itemData['init_fold_len'] = $this->request->getPost('init_fold_len');
        // Roll Details
        $rollData['roll_no'] = $this->request->getPost('roll_no');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['iirm_sup_bale_no'] = $this->request->getPost('iirm_sup_bale_no');
        $rollData['iirm_sup_roll_no'] = $this->request->getPost('iirm_sup_roll_no');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');


        $rollData['roll_id'] = $this->request->getPost('roll_id');
        //New Inputs
        $rollData['iirm_sup_bale_no'] = $this->request->getPost('iirm_sup_bale_no');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');

        $PurchaseModal = new PurchaseModal();
        $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
        $tnx_type = $output['invoiceData']->inw_tnx_type;
        $shopId = $output['invoiceData']->inw_shop_id;
        $suppId = $output['invoiceData']->inw_supplier;
        // Insert the item and rolls
        $PurchaseModal->updateItemToInwardInvoiceData($itemId, $inwardId, $tnx_type, $shopId, $suppId, $itemData, $rollData);



        $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
        $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
        $output['inwardId'] = $inwardId;
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->inw_tnx_type]);
        $rollData =  $PurchaseModal->getLastEntryRollStock($output['invoiceData']->inw_tnx_type);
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
        $output['msg'] = 'Item Updated';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function addNewItemToInwardInvoiceAjax()
    {
        // Job Details
        $inwardId = $this->request->getPost('inwardId');

        // Item  Details
        $matResolved = $this->resolvePurchaseMatId($this->request->getPost('init_mat_id'));
        if (!$matResolved['ok']) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matResolved['msg']]);
        }
        $itemData['init_mat_id'] = $matResolved['mat_id'];
        $itemData['init_roll_lump'] = $this->request->getPost('init_roll_lump');
        $itemData['init_stock_type'] = $this->request->getPost('init_stock_type');
        $itemData['init_sup_dsg'] = $this->request->getPost('init_sup_dsg');
        $itemData['init_bale_no'] = $this->request->getPost('init_bale_no');
        $itemData['init_no_pcs'] = $this->request->getPost('init_no_pcs');
        $itemData['init_qty'] = $this->request->getPost('init_qty');
        $itemData['init_hsn'] = $this->request->getPost('init_hsn');
        $itemData['init_unit'] = $this->request->getPost('init_unit');
        $itemData['init_rate'] = $this->request->getPost('init_rate');
        $itemData['init_net_wt'] = $this->request->getPost('init_net_wt');
        $itemData['init_gross_wt'] = $this->request->getPost('init_gross_wt');
        $itemData['init_remark'] = $this->request->getPost('init_remark');
        $itemData['init_fold_len'] = $this->request->getPost('init_fold_len');

        // Roll Details
        $rollData['roll_no'] = $this->request->getPost('roll_no');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['iirm_sup_bale_no'] = $this->request->getPost('iirm_sup_bale_no');
        $rollData['iirm_sup_roll_no'] = $this->request->getPost('iirm_sup_roll_no');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');


        $PurchaseModal = new PurchaseModal();
        $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
        $tnx_type = $output['invoiceData']->inw_tnx_type;
        $shopId = $output['invoiceData']->inw_shop_id;
        $suppId = $output['invoiceData']->inw_supplier;
        // Insert the item and rolls
        $PurchaseModal->addNewItemToInwardInvoiceData($inwardId, $tnx_type, $shopId, $suppId, $itemData, $rollData);

        $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
        $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
        $output['inwardId'] = $inwardId;
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->inw_tnx_type]);
        $rollData =  $PurchaseModal->getLastEntryRollStock($output['invoiceData']->inw_tnx_type);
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
        $output['msg'] = 'Item Added';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    // Delete Fabrice Added In Purchase Section
    function deleteFabricItemDataAjax()
    {
        $itemId = $this->request->getPost('itemIdToDelete');
        $inwardId = $this->request->getPost('inwId');
        $PurchaseModal = new PurchaseModal();
        $PurchaseModal->deleteFabricItemData($inwardId, $itemId);

        $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
        $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
        $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
        $output['inwardId'] = $inwardId;

        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->inw_tnx_type]);
        $rollData =  $PurchaseModal->getLastEntryRollStock($output['invoiceData']->inw_tnx_type);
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
        $output['msg'] = 'Item Deleted';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }

    function updateInwardInvoiceDataAjax()
    {
        $where['inw_id'] = $this->request->getPost('inwardId');
        // Invoice Data
        $invoiceData['inw_tnx_type'] = $this->request->getPost('inw_tnx_type');
        $invoiceData['inw_no'] = $this->request->getPost('inw_no');
        $invoiceData['inw_date'] = $this->request->getPost('inw_date');
        $invoiceData['inw_ref_doc'] = $this->request->getPost('inw_ref_doc');
        $invoiceData['inw_ref_date'] = $this->request->getPost('inw_ref_date');
        $invoiceData['inw_supplier'] = $this->request->getPost('inw_supplier');
        $invoiceData['inw_agent'] = $this->request->getPost('inw_agent');
        $invoiceData['inw_pay_term'] = $this->request->getPost('inw_pay_term');
        if ($this->request->getPost('inw_term_days')) {
            $invoiceData['inw_term_days'] = $this->request->getPost('inw_term_days');
        }
        $invoiceData['inw_ref_po'] = $this->request->getPost('inw_ref_po');
        $invoiceData['inw_trans_on'] = $this->request->getPost('inw_trans_on');
        $invoiceData['inw_trans_by'] = $this->request->getPost('inw_trans_by');
        $invoiceData['inw_trans_mode'] = $this->request->getPost('inw_trans_mode');
        $invoiceData['inw_remark'] = $this->request->getPost('inw_remark');

        $invoiceData['inw_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['inw_shop_id'] = $this->request->getPost('labId');
        $invoiceData['inw_timeStamp'] = date('Y-m-s H:i:s');
        // Invoice Trail Data
        $invoiceTrailData['inw_item_total'] = $this->request->getPost('inw_item_total');
        $invoiceTrailData['inw_discount_per'] = $this->request->getPost('inw_discount_per');
        $invoiceTrailData['inw_discount_amt'] = $this->request->getPost('inw_discount_amt');
        $invoiceTrailData['inw_net_total'] = $this->request->getPost('inw_net_total');
        $invoiceTrailData['inw_gst_per'] = $this->request->getPost('inw_gst_per');
        $invoiceTrailData['inw_gst_amt'] = $this->request->getPost('inw_gst_amt');
        $invoiceTrailData['inw_frieght'] = $this->request->getPost('inw_frieght');
        $invoiceTrailData['inw_additional'] = $this->request->getPost('inw_additional');
        $invoiceTrailData['inw_round_status'] = $this->request->getPost('inw_round_status');
        $invoiceTrailData['inw_round_amt'] = $this->request->getPost('inw_round_amt');
        $invoiceTrailData['inw_total'] = $this->request->getPost('inw_total');
        $PurchaseModal = new PurchaseModal();


        $PurchaseModal->updateTableData('inward_invoice_level', $where, $invoiceData);
        $PurchaseModal->updateTableData('inward_invoice_level_trail', $where, $invoiceTrailData);

        $tnxsData  = [
            'ref_table' => 1,
            'ref_tnx_id' => $where['inw_id'],
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' => $invoiceData['inw_date'],
            'tnx_party' => $invoiceData['inw_supplier'],
            'tnx_amount' => $invoiceTrailData['inw_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['inw_added_by'],
            'tnx_time_stamp' => date('Y-m-d H:i:s')

        ];
        $PurchaseModal->updateTableData('acc_tnxs_table', [
            'ref_table' => 1,
            'ref_tnx_id' => $where['inw_id']
        ], $tnxsData);

        $output['msg'] = 'Data Updated';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function submitApprovalInwardInvoiceDataAjax()
    {
        $where['inw_id'] = $this->request->getPost('inwardId');
        // Invoice Data
        $invoiceData['inw_tnx_type'] = $this->request->getPost('inw_tnx_type');
        $invoiceData['inw_no'] = $this->request->getPost('inw_no');
        $invoiceData['inw_date'] = $this->request->getPost('inw_date');
        $invoiceData['inw_ref_doc'] = $this->request->getPost('inw_ref_doc');
        $invoiceData['inw_ref_date'] = $this->request->getPost('inw_ref_date');
        $invoiceData['inw_supplier'] = $this->request->getPost('inw_supplier');
        $invoiceData['inw_agent'] = $this->request->getPost('inw_agent');
        $invoiceData['inw_pay_term'] = $this->request->getPost('inw_pay_term');
        if ($this->request->getPost('inw_term_days')) {
            $invoiceData['inw_term_days'] = $this->request->getPost('inw_term_days');
        }
        $invoiceData['inw_ref_po'] = $this->request->getPost('inw_ref_po');
        $invoiceData['inw_trans_on'] = $this->request->getPost('inw_trans_on');
        $invoiceData['inw_trans_by'] = $this->request->getPost('inw_trans_by');
        $invoiceData['inw_trans_mode'] = $this->request->getPost('inw_trans_mode');
        $invoiceData['inw_remark'] = $this->request->getPost('inw_remark');

        $invoiceData['inw_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['inw_shop_id'] = $this->request->getPost('labId');
        $invoiceData['inw_timeStamp'] = date('Y-m-s H:i:s');
        // Invoice Trail Data
        $invoiceTrailData['inw_item_total'] = $this->request->getPost('inw_item_total');
        $invoiceTrailData['inw_discount_per'] = $this->request->getPost('inw_discount_per');
        $invoiceTrailData['inw_discount_amt'] = $this->request->getPost('inw_discount_amt');
        $invoiceTrailData['inw_net_total'] = $this->request->getPost('inw_net_total');
        $invoiceTrailData['inw_gst_per'] = $this->request->getPost('inw_gst_per');
        $invoiceTrailData['inw_gst_amt'] = $this->request->getPost('inw_gst_amt');
        $invoiceTrailData['inw_frieght'] = $this->request->getPost('inw_frieght');
        $invoiceTrailData['inw_additional'] = $this->request->getPost('inw_additional');
        $invoiceTrailData['inw_round_status'] = $this->request->getPost('inw_round_status');
        $invoiceTrailData['inw_round_amt'] = $this->request->getPost('inw_round_amt');
        $invoiceTrailData['inw_total'] = $this->request->getPost('inw_total');
        $PurchaseModal = new PurchaseModal();

        // Check If Item Exist
        $itemData = $PurchaseModal->getResultWhereData('inward_item_level', ['init_inw_id' => $where['inw_id']]);

        // Insert data into agent table
        if ($where['inw_id'] && $invoiceData['inw_agent']) {
            $agentData = [
                'agent_id' => $invoiceData['inw_agent'],
                'agent_per' => $this->request->getPost('inw_agent_per'),
                'amount' =>  $this->request->getPost('inw_agent_amt'),
                'inv_id' => $where['inw_id'],
                'table_id' => 1 // purchaes entry
            ];
            $PurchaseModal->saveTableData($agentData, 'agent_maping');
        }
        $tnxsData  = [
            'ref_table' => 1,
            'ref_tnx_id' => $where['inw_id'],
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' => $invoiceData['inw_date'],
            'tnx_party' => $invoiceData['inw_supplier'],
            'tnx_amount' => $invoiceTrailData['inw_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['inw_added_by'],
            'tnx_time_stamp' => date('Y-m-d H:i:s')

        ];


        if (sizeof($itemData) > 0) {
            $needsApproval = function_exists('workflowPurchaseApprovalRequired')
                ? workflowPurchaseApprovalRequired()
                : true;
            // 1 = pending approval; 4 = approved (auto when workflow approval off)
            $invoiceData['inw_status'] = $needsApproval ? 1 : 4;
            $PurchaseModal->submitApprovalInwardInvoiceData($invoiceData, $invoiceTrailData, $where, $itemData);
            if (!$needsApproval) {
                // Match approval path: activate rolls into stock
                $rollRows = $PurchaseModal->getResultWhereData(
                    'inward_item_roll_map as a,tbl_roll_stock as b',
                    'a.iirm_roll_id = b.roll_id AND a.iirm_inw_id=' . (int) $where['inw_id']
                );
                if (!empty($rollRows)) {
                    $rollUpdates = [];
                    foreach ($rollRows as $rDa) {
                        $rollUpdates[] = [
                            'roll_id' => $rDa->roll_id,
                            'roll_status' => 1,
                        ];
                    }
                    if (!empty($rollUpdates)) {
                        $PurchaseModal->bulkUpdateTable('tbl_roll_stock', $rollUpdates, ['roll_id']);
                    }
                }
                $PurchaseModal->updateTableData(
                    'inward_invoice_level',
                    ['inw_id' => $where['inw_id']],
                    [
                        'inw_approved_date' => date('Y-m-d H:i:s'),
                        'inw_approved_by' => $invoiceData['inw_added_by'] ?? null,
                    ]
                );
            }
            $PurchaseModal->updateTableData('acc_tnxs_table', [
                'ref_table' => 1,
                'ref_tnx_id' => $where['inw_id']
            ], $tnxsData);

            $matIds = [];
            foreach ($itemData as $line) {
                $mid = (int) ($line->init_mat_id ?? 0);
                if ($mid > 0 && !in_array($mid, $matIds, true)) {
                    $matIds[] = $mid;
                }
            }
            $autoApproved = !$needsApproval;
            $output['msg'] = $needsApproval ? 'Submitted for Approval' : 'Submitted and auto-approved';
            $output['status'] = 200;
            $output['inwardId'] = (int) $where['inw_id'];
            $output['inw_status'] = (int) $invoiceData['inw_status'];
            $output['autoApproved'] = $autoApproved;
            $output['matIds'] = $matIds;
        } else {
            $output['msg'] = 'At least one fabric is required for submission to approval';
            $output['status'] = 500;
        }
        return $this->response->setJSON($output);
    }
    // ========================Purchase Approval===============================
    function purchaseStockApproval()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['tnxData'] = $PurchaseModal->getTransactionListData([1]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/purchaseListApprovalView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfPurchaseForApprovalAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $PurchaseModal = new PurchaseModal();
        $CommonMasterModal = new CommonMasterModal();
        $data['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForApproval($listLimit, $labId); // This function will save the PO data
        $data['inwardStatus'] = inwardStatus;
        $data['locationList'] = $CommonMasterModal->getListOfLocation($labId);

        return $this->response->setJSON($data);
    }

    function getDetailsOfPurchaseEntryForVerification()
    {
        $inw_id = $this->request->getPost('inwId');
        $PurchaseModal = new PurchaseModal();
        $output['invoiceData'] = $PurchaseModal->purchaseInvoiceLevelData($inw_id);
        $output['itemData'] = $PurchaseModal->purchaseItemLevelData($inw_id);
        $output['rollData'] = $PurchaseModal->purchaseRollLevelData($inw_id);
        return $this->response->setJSON($output);
    }

    function updateRollQuantityOnVerificationAjax()
    {
        $inw_id = $this->request->getPost('inw_id');
        $rollId = $this->request->getPost('rollId');
        $rollQty = $this->request->getPost('rollQty');
        $user_id = $this->request->getPost('user_id');
        $netWt = $this->request->getPost('netWt');
        $foldLen = $this->request->getPost('foldLen');
        $grossWt = $this->request->getPost('grossWt');
        $roll_sample_status = $this->request->getPost('roll_sample_status');
        $PurchaseModal = new PurchaseModal();
        $status =  $PurchaseModal->updateRollLengthQty($rollId, $rollQty, $user_id, $netWt, $grossWt, $roll_sample_status, $foldLen);
        if ($status == 0) {
            $output['status'] = 400;
            $output['msg'] = 'Something went wrong';
        } else {
            $output['invoiceData'] = $PurchaseModal->purchaseInvoiceLevelData($inw_id);
            $output['itemData'] = $PurchaseModal->purchaseItemLevelData($inw_id);
            $output['rollData'] = $PurchaseModal->purchaseRollLevelData($inw_id);
            $output['status'] = 200;
            $output['msg'] = 'Status Updated';
        }
        return $this->response->setJSON($output);
    }
    function approvalRejectionPurchaseAjax()
    {
        // $data['postData'] = $this->request->getPost();
        $labId = $this->request->getPost('labId');
        $listLimit = $this->request->getPost('listLimit');
        $inw_id = $this->request->getPost('purchaseIdToGet');
        $status = $this->request->getPost('status');
        $rejectionReason = $this->request->getPost('rejectionReason');
        $user_id = $this->request->getPost('user_id');
        // Decode rollData from POST request
        $roll_id_data = $this->request->getPost('roll_id_data'); // This should be a JSON-encoded string
        $roll_location_data = $this->request->getPost('roll_location_data'); // This should be a JSON-encoded string

        $PurchaseModal = new PurchaseModal();
        $appRejectData['inw_id'] =  $inw_id;
        $appRejectData['iar_status'] =  $status;
        $appRejectData['iar_reason'] =  $rejectionReason;
        $appRejectData['iar_by'] =   $user_id;
        $appRejectData['iar_date'] = date('Y-m-d H:i:s');
        $approved =  $PurchaseModal->approvalRejectionPurchaseData($appRejectData, $inw_id, $status, $roll_id_data, $roll_location_data);
        if ($approved && $status == 3) {
            $this->sendShortApprovalMail($inw_id);
        }
        $data['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForApproval($listLimit, $labId); // This function will save the PO data
        $data['inwardId'] = (int) $inw_id;
        $data['inw_status'] = (int) $status;
        $data['autoApproved'] = in_array((int) $status, [3, 4], true);
        $matIds = [];
        $lines = $PurchaseModal->getResultWhereData('inward_item_level', ['init_inw_id' => $inw_id]);
        foreach ($lines ?: [] as $line) {
            $mid = (int) ($line->init_mat_id ?? 0);
            if ($mid > 0 && !in_array($mid, $matIds, true)) {
                $matIds[] = $mid;
            }
        }
        $data['matIds'] = $matIds;
        return $this->response->setJSON($data);
    }


    //  For Purchase Entry From PO--------------------------------------------------
    public function getPODetailsForPurchaseAjax()
    {
        // Get the PO ID from the request
        $poId = $this->request->getPost('poId');

        if (empty($poId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'PO ID is required.',
            ]);
        }
        try {
            // Load the model
            $PurchaseModal = new PurchaseModal();
            // Get the PO Invoice Level and Trail Data
            $poInvoiceData = $PurchaseModal->getRowTableData('po_invoice_level as a, po_invoice_level_trail as b', 'a.poi_id = b.poi_id AND a.poi_id = ' . $poId);
            // Get the PO Item Level Data
            $poItemData = $PurchaseModal->getResultWhereData('po_item_level', ['poit_po_id' => $poId]);

            // Get the PO Rejection Data (if applicable)
            $poRejectedData = $PurchaseModal->getResultWhereData('po_rejection_amend_copy', ['prac_po_id' => $poId]);

            // Check if data exists
            if (empty($poInvoiceData) || empty($poItemData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No PO data found for the provided PO ID.',
                ]);
            }

            // Structure the response data
            $responseData = [
                'po_invoice_level' => $poInvoiceData,
                'po_invoice_level_trail' => [
                    'poi_item_total' => $poInvoiceData->poi_item_total ?? null,
                    'poi_discount_per' => $poInvoiceData->poi_discount_per ?? null,
                    'poi_discount_amt' => $poInvoiceData->poi_discount_amt ?? null,
                    'poi_net_total' => $poInvoiceData->poi_net_total ?? null,
                    'poi_gst_per' => $poInvoiceData->poi_gst_per ?? null,
                    'poi_gst_amt' => $poInvoiceData->poi_gst_amt ?? null,
                    'poi_frieght' => $poInvoiceData->poi_frieght ?? null,
                    'poi_additional' => $poInvoiceData->poi_additional ?? null,
                    'poi_round_status' => $poInvoiceData->poi_round_status ?? null,
                    'poi_round_amt' => $poInvoiceData->poi_round_amt ?? null,
                    'poi_total' => $poInvoiceData->poi_total ?? null,
                ],
                'po_item_level' => $poItemData,
                'po_rejected_data' => $poRejectedData,
            ];

            // Return response in JSON format
            return $this->response->setJSON([
                'success' => true,
                'data' => $responseData,
            ]);
        } catch (\Exception $e) {
            // Handle any errors
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while fetching PO details: ' . $e->getMessage(),
            ]);
        }
    }

    public function createPurchaseEntryFromPOAjax()
    {

        // Get POST data
        $poId = $this->request->getPost('poId'); // PO ID
        $items = $this->request->getPost('items'); // Array of selected items with their details
        $inw_tnx_type = $this->request->getPost('inw_tnx_type');
        // Load the Purchase Model
        $PurchaseModal = new PurchaseModal();
        try {
            // Get PO Details Data
            $poInvoiceData = $PurchaseModal->getRowTableData('po_invoice_level as a,po_invoice_level_trail as b', 'a.poi_id =b.poi_id AND a.poi_id=' . $poId); // get the invoice level data
            // Invoice Data
            $invoiceData['inw_tnx_type'] = $inw_tnx_type;
            $invoiceData['inw_date'] = date('Y-m-d');
            $invoiceData['inw_supplier'] = $poInvoiceData->poi_supplier;
            $invoiceData['inw_agent'] =  $poInvoiceData->poi_agent;
            $invoiceData['inw_pay_term'] =  $poInvoiceData->poi_pay_term;
            $invoiceData['inw_term_days'] = $poInvoiceData->poi_term_days;
            $invoiceData['inw_ref_po'] = $poId;
            $invoiceData['inw_trans_on'] =  $poInvoiceData->poi_trans_on;
            $invoiceData['inw_trans_by'] =  $poInvoiceData->poi_trans_by;
            $invoiceData['inw_trans_mode'] = $poInvoiceData->poi_trans_mode;


            $invoiceData['inw_added_by'] = $this->request->getPost('loggedUserId');
            $invoiceData['inw_shop_id'] = $this->request->getPost('labId');
            $invoiceData['inw_timeStamp'] = date('Y-m-d H:i:s');
            // Insert Details
            $PurchaseModal = new PurchaseModal();
            $inwardId = $PurchaseModal->createInwardPOBasedData($invoiceData, $items);
            $output['invoiceData'] = $PurchaseModal->invoiceDataDetail($inwardId);
            $output['itemData'] = $PurchaseModal->itemDataDetail($inwardId);
            $output['rollData'] = $PurchaseModal->rollDataDetail($inwardId);
            $output['openPoList'] = $PurchaseModal->getResultWhereData('po_invoice_level', ['poi_supplier' => $output['invoiceData']->inw_supplier]);
            $output['inwardId'] = $inwardId;
            $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->inw_tnx_type]);
            $rollData =  $PurchaseModal->getLastEntryRollStock($output['invoiceData']->inw_tnx_type);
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
            $output['msg'] = 'Purchase entry created successfully';
            $output['status'] = 200;
            return $this->response->setJSON($output);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // ========================Purchase Entry ===============================
    function mangePurchaseReturn()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['tnxData'] = $PurchaseModal->getTransactionListData([10]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/purchaseReturnView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getPurchaseReturnNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $PurchaseModal = new PurchaseModal();
        $lastEntryData = $PurchaseModal->getLastEntryPurchaseReturn($tnxType);
        $tnxData =  $PurchaseModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pri_tnx_inc_no + 1;
            $output['priNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['priNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($output);
    }
    function getSupplierRollDataAjax()
    {
        $supplierId = $this->request->getPost('itemIdSelected');
        $shopId = $this->request->getPost('shopId');
        $PurchaseModal = new PurchaseModal();
        $output['rollList'] = $PurchaseModal->supplierRollList($supplierId, $shopId);
        $output['invoiceList'] = $PurchaseModal->supplierInvoiceList($supplierId, $shopId);
        $output['invoiceCalList'] = $PurchaseModal->supplierInvoiceCalList($supplierId, $shopId);
        $output['gstData'] =  $PurchaseModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);

        echo json_encode($output);
    }
    function getSupplierAndCustomerAjax()
    {
        $PurchaseModal = new PurchaseModal();
        $output['supplierList'] = $PurchaseModal->getSupplierAndCustomer();
        echo json_encode($output);
    }

    function returnPurchaseRollsAjax()
    {
        // invoice level data
        $tnxType = $this->request->getPost('pri_tnx_type');

        $invoiceData['pri_tnx_type'] = $this->request->getPost('pri_tnx_type');
        $invoiceData['pri_no'] = $this->request->getPost('pri_no');
        $invoiceData['pri_date'] = $this->request->getPost('pri_date');
        $invoiceData['pri_supplier'] = $this->request->getPost('pri_supplier');
        $invoiceData['pri_trans_on'] = $this->request->getPost('pri_trans_on');
        $invoiceData['pri_trans_by'] = $this->request->getPost('pri_trans_by');
        $invoiceData['pri_remark'] = $this->request->getPost('pri_remark');
        $invoiceData['pri_add_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pri_shop'] = $this->request->getPost('labId');
        // rolls 
        $roll_id = $this->request->getPost('roll_id[]');
        // cal data
        $invoiceCalData['pri_item_total'] = $this->request->getPost('pri_item_total');
        $invoiceCalData['pri_discount_per'] = $this->request->getPost('pri_discount_per');
        $invoiceCalData['pri_discount_amt'] = $this->request->getPost('pri_discount_amt');
        $invoiceCalData['pri_net_total'] = $this->request->getPost('pri_net_total');
        $invoiceCalData['pri_gst_amt'] = $this->request->getPost('pri_gst_amt');
        $invoiceCalData['pri_frieght'] = $this->request->getPost('pri_frieght');
        $invoiceCalData['pri_additional'] = $this->request->getPost('pri_additional');
        $invoiceCalData['pri_round_amt'] = $this->request->getPost('pri_round_amt');
        $invoiceCalData['pri_total'] = $this->request->getPost('pri_total');


        $PurchaseModal = new PurchaseModal();
        $isSaved = $PurchaseModal->returnPurchaseRolls($roll_id, $invoiceData, $invoiceCalData, $tnxType);



        $tnxsData  = [
            'ref_table' => 4,
            'ref_tnx_id' => $isSaved,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $invoiceData['pri_date'],
            'tnx_party' => $invoiceData['pri_supplier'],
            'tnx_amount' => $this->request->getPost('crDrAmt'),
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['pri_add_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $PurchaseModal->saveTableData($tnxsData, 'acc_tnxs_table');

        $crDrData = [
            'cdnt_type' => 91, // 90 for credite note , 91 debite noe 
            'cdnt_against' => 5, // 5 for purchase return
            'cdnt_ledger' =>  $this->request->getPost('pri_supplier'),
            'cdnt_invoice_id' => $isSaved,
            'cdnt_date' => $this->request->getPost('pri_date'),
            'cdnt_amount' => $this->request->getPost('crDrAmt'),
            'cdnt_narration' => $this->request->getPost('narration'),
            'cdnt_created_by' => $this->request->getPost('loggedUserId'),
            'cdnt_shop' => $this->request->getPost('labId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];
        if ($isSaved) {
            $PurchaseModal->saveTableData($crDrData, 'credit_debit_note_table');
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are Return';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }
    function getListOfReturnRollAjax()
    {


        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $PurchaseModal = new PurchaseModal();
        $data['purchaseReturnList'] = $PurchaseModal->getListOfReturnRollEntries($listLimit, $labId); // This function will save the PO data


        return $this->response->setJSON($data);
    }
    function getPurchaseReturnRollsDetailsAjax()
    {
        $priId = $this->request->getPost('priId');
        $PurchaseModal = new PurchaseModal();
        $output['rollList'] = $PurchaseModal->getPurchaseReturnRolls($priId);
        $output['invoiceList'] = $PurchaseModal->getResultWhereData('purchase_return_invoice_level', ['pri_id' => $priId]);
        $output['invoiceCalList'] = $PurchaseModal->getRowTableData('purchase_return_invoice_cal', ['pri_id' => $priId]);
        $output['crdrData'] = $PurchaseModal->getRowTableData('credit_debit_note_table', ['cdnt_invoice_id' => 5, 'cdnt_invoice_id' => $priId]);

        return $this->response->setJSON($output);
    }

    function deleteReturnPurchaseAjax()
    {
        $priId = $this->request->getPost('priId');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $PurchaseModal = new PurchaseModal();
        $data['status'] = 200;
        $data['msg'] = 'Purchase Return  Deleted';
        $PurchaseModal->deleteReturnPurchase($priId);
        $PurchaseModal->deleteDataWithWhere('acc_tnxs_table', [
            'ref_table' => 4,
            'ref_tnx_id' => $priId
        ]);
        $data['purchaseReturnList'] = $PurchaseModal->getListOfReturnRollEntries($listLimit, $shopId);
        $PurchaseModal->deleteDataWithWhere('credit_debit_note_table', ['cdnt_invoice_id' => 5, 'cdnt_invoice_id' => $priId]);

        return $this->response->setJSON($data);
    }
    function updatePurchaseReturnDataAjax()
    {
        $priId = $this->request->getPost('priId');
        $invoiceData['pri_tnx_type'] = $this->request->getPost('pri_tnx_type');
        $invoiceData['pri_no'] = $this->request->getPost('pri_no');
        $invoiceData['pri_date'] = $this->request->getPost('pri_date');
        $invoiceData['pri_supplier'] = $this->request->getPost('pri_supplier');
        $invoiceData['pri_trans_on'] = $this->request->getPost('pri_trans_on');
        $invoiceData['pri_trans_by'] = $this->request->getPost('pri_trans_by');
        $invoiceData['pri_remark'] = $this->request->getPost('pri_remark');
        $invoiceData['pri_add_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pri_shop'] = $this->request->getPost('labId');

        $roll_id = $this->request->getPost('roll_id[]');

        $invoiceCalData['pri_item_total'] = $this->request->getPost('pri_item_total');
        $invoiceCalData['pri_discount_per'] = $this->request->getPost('pri_discount_per');
        $invoiceCalData['pri_discount_amt'] = $this->request->getPost('pri_discount_amt');
        $invoiceCalData['pri_net_total'] = $this->request->getPost('pri_net_total');
        $invoiceCalData['pri_gst_amt'] = $this->request->getPost('pri_gst_amt');
        $invoiceCalData['pri_frieght'] = $this->request->getPost('pri_frieght');
        $invoiceCalData['pri_additional'] = $this->request->getPost('pri_additional');
        $invoiceCalData['pri_round_amt'] = $this->request->getPost('pri_round_amt');
        $invoiceCalData['pri_total'] = $this->request->getPost('pri_total');

        $PurchaseModal = new PurchaseModal();
        $isUpdated = $PurchaseModal->updatePurchaseReturnData($priId, $invoiceData, $invoiceCalData, $roll_id);
        $crDrData = [
            'cdnt_type' => 91, // 90 for credite note , 91 debite noe 
            'cdnt_against' => 5, // 5 for purchase return
            'cdnt_ledger' =>  $this->request->getPost('pri_supplier'),
            'cdnt_invoice_id' => $priId,
            'cdnt_date' => $this->request->getPost('pri_date'),
            'cdnt_amount' => $this->request->getPost('crDrAmt'),
            'cdnt_narration' => $this->request->getPost('narration'),
            'cdnt_created_by' => $this->request->getPost('loggedUserId'),
            'cdnt_shop' => $this->request->getPost('labId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];
        $tnxsData  = [
            'ref_table' => 4,
            'ref_tnx_id' => $priId,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $invoiceData['pri_date'],
            'tnx_party' => $invoiceData['pri_supplier'],
            'tnx_amount' => $this->request->getPost('crDrAmt'),
            'tnx_against_leg' => 0,
            'tnx_add_by' => $invoiceData['pri_add_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $PurchaseModal->updateTableData('acc_tnxs_table', [
            'ref_table' => 4,
            'ref_tnx_id' => $priId
        ], $tnxsData);

        if ($isUpdated) {
            $PurchaseModal->updateTableData('credit_debit_note_table', [
                'cdnt_against' => 5,
                'cdnt_invoice_id' => $priId
            ], $crDrData,);
            $output['status'] = 200;
            $output['msg'] = 'Purchase return data updated successfully';
        } else {
            $output['status'] = 400;
            $output['msg'] = 'Failed to update purchase return data';
        }

        return $this->response->setJSON($output);
    }



    function poMail()
    {
        helper('filesystem');
        $poId = $this->request->getVar('poId');
        $date = $this->request->getVar('date');
        $userId = $this->request->getVar('userId');
        $PurchaseModal = new PurchaseModal();
        $CompData = $PurchaseModal->getRowTableData('mst_company', ['compid' => 1]);

        $mail_body = <<<EOD
    Dear Supplier,
        
    Please find the attached purchase order for the items we discussed.

    The document includes all necessary details such as item descriptions, quantities, and delivery dates.

    Kindly review the attached file and confirm receipt.

    Best regards,
    {$CompData->comp_name}
    EOD;

        $tempPdfPath = $this->poMailHtml($poId);

        $poi_supplier =  $PurchaseModal->getRowTableData('po_invoice_level', ['poi_id' => $poId]);
        $supplierData =  $PurchaseModal->getRowTableData('tbl_led_contact', ['tlc_led_id' => $poi_supplier->poi_supplier]);
        $test_mail =  $supplierData->tlc_email;
        // $test_mail = 'pratikthakare1221@gmail.com';
        $mailData = $PurchaseModal->getTableData('config_mail', ['mailId' => '1']);
        $emailLogData = [
            'mail_send_to_email' => $test_mail,
            'mail_subject' => 'Purchase Order',
            'mail_body' => $mail_body,
            'mail_inv_type' => 1,
            'mail_send_to' => $poi_supplier->poi_supplier,
            'mail_send_by' => $userId,
            'mail_inv_no' => $poi_supplier->poi_po_no,
            'mail_date' => $date,
            'mail_time_stamp' => date('Y-m-d H:i:s')
        ];

        $email = \Config\Services::email();
        $config = [
            'protocol' => $mailData->protocol,
            'SMTPHost' => $mailData->smtp_host,
            'SMTPUser' => $mailData->smtp_user,
            'SMTPPass' => $mailData->smtp_pass,
            'SMTPPort' => (int)$mailData->smtp_port,
            'SMTPCrypto' => $mailData->smtp_crypto,
            'mailType' => $mailData->mailtype
        ];

        $email->initialize($config);
        $email->setFrom($mailData->smtp_user, $mailData->mailTitle);
        $email->setTo($test_mail);
        $email->setSubject('Attached Purchase Order for Your Review');
        $email->setMessage($mail_body);
        $email->attach($tempPdfPath, 'attachment', 'PO_' . $poi_supplier->poi_po_no . '.pdf', 'application/pdf');

        if ($email->send()) {
            $PurchaseModal->saveTableData($emailLogData, 'mail_log_tbl');
            $output = ['status' => 200, 'msg' => 'Email sent successfully'];
        } else {
            $output = ['status' => 500, 'msg' => 'Failed to send email'];
        }

        echo json_encode($output);
    }
    function sendApprovalMail()
    {
        $inwId = $this->request->getPost('invoiceId');
        $PurchaseModal = new PurchaseModal();
        return $this->sendShortApprovalMail($inwId);
    }

    function sendShortApprovalMail($inwId)
    {
        helper('filesystem');
        $PurchaseModal = new PurchaseModal();
        $purchaseData = $PurchaseModal->getRowTableData('inward_invoice_level', ['inw_id' => $inwId]);

        if (empty($purchaseData)) {
            return $this->response->setJSON([
                'status' => 404,
                'msg' => 'Purchase entry not found'
            ]);
        }

        if (!in_array($purchaseData->inw_status, [3, 4])) {
            return $this->response->setJSON([
                'status' => 400,
                'msg' => 'Purchase entry is not in an approved state'
            ]);
        }

        $CompData = $PurchaseModal->getRowTableData('mst_company', ['compid' => 1]);
        $supplierData = $PurchaseModal->getRowTableData('tbl_led_contact', ['tlc_led_id' => $purchaseData->inw_supplier]);

        if (empty($supplierData) || empty($supplierData->tlc_email)) {
            return $this->response->setJSON([
                'status' => 400,
                'msg' => 'Supplier email not found'
            ]);
        }

        $statusText = $purchaseData->inw_status == 3 ? 'Approved with Shortage' : 'Approved';


        $mail_body = <<<EOD
        Dear Supplier,

        Your purchase entry {$purchaseData->inw_no} has been {$statusText}.

        Best regards,
        {$CompData->comp_name}
        EOD;




        $mailData = $PurchaseModal->getTableData('config_mail', ['mailId' => '1']);
        $emailLogData = [
            // 'mail_send_to_email' => $supplierData->tlc_email,
            'mail_send_to_email' => $CompData->comp_email,
            'mail_subject' => 'Purchase Approval Notification',
            'mail_body' => $mail_body,
            'mail_inv_type' => 2,
            'mail_send_to' => $purchaseData->inw_supplier,
            'mail_send_by' => $purchaseData->inw_approved_by,
            'mail_inv_no' => $purchaseData->inw_no,
            'mail_date' => date('Y-m-d'),
            'mail_time_stamp' => date('Y-m-d H:i:s')
        ];

        $email = \Config\Services::email();
        $config = [
            'protocol' => $mailData->protocol,
            'SMTPHost' => $mailData->smtp_host,
            'SMTPUser' => $mailData->smtp_user,
            'SMTPPass' => $mailData->smtp_pass,
            'SMTPPort' => (int)$mailData->smtp_port,
            'SMTPCrypto' => $mailData->smtp_crypto,
            'mailType' => $mailData->mailtype
        ];

        $email->initialize($config);
        $email->setFrom($mailData->smtp_user, $mailData->mailTitle);
        // if ($purchaseData->inw_status == 3) {
        //     $email->setTo([$supplierData->tlc_email, $CompData->comp_email]);
        // } else {
        //     $email->setTo($supplierData->tlc_email);
        // }
        if ($purchaseData->inw_status == 3) {
            $email->setTo($CompData->comp_email);
        }
        $email->setSubject('Purchase Approval Notification');
        $email->setMessage($mail_body);

        if ($email->send()) {
            $PurchaseModal->saveTableData($emailLogData, 'mail_log_tbl');
            $output = ['status' => 200, 'msg' => 'Approval email sent successfully'];
        } else {
            $output = ['status' => 500, 'msg' => 'Failed to send approval email'];
        }

        return json_encode($output);
    }



    # Delete Purchase Entry
    function deletePurchaseAjax()
    {
        $inwId = $this->request->getPost('inwId');
        $listLimit = $this->request->getPost('listLimit');
        $PurchaseModal = new PurchaseModal();

        // Check if the purchase entry exists
        $purchaseData = $PurchaseModal->getRowTableData('inward_invoice_level', ['inw_id' => $inwId]);
        if (empty($purchaseData)) {
            $output = [
                'status' => 404,
                'msg' => 'Purchase entry not found'
            ];
            return $this->response->setJSON($output);
        }

        // Check if the purchase entry is already approved
        if ($purchaseData->inw_status == 1) {
            $output = [
                'status' => 400,
                'msg' => 'Purchase entry is already approved and cannot be deleted'
            ];
            return $this->response->setJSON($output);
        }

        $PurchaseModal->deletePurchaseEntryData($inwId);
        $PurchaseModal->deleteDataWithWhere('acc_tnxs_table', [
            'ref_table' => 1,
            'ref_tnx_id' => $inwId
        ]);
        $labId = $purchaseData->inw_shop_id;
        // Fetch the updated list of purchase entries
        $data['purchaseList'] = $PurchaseModal->getListOfPurchaseEntry($listLimit, $labId);

        $output = [
            'status' => 200,
            'msg' => 'Purchase entry deleted successfully',
            'purchaseList' => $data['purchaseList']
        ];

        return $this->response->setJSON($output);
    }
    // --=============================== Purchase Short  ==============================--//

    function mangePurchaseShort()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $PurchaseModal = new PurchaseModal();
            $data['tnxData'] = $PurchaseModal->getTransactionListData([1]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/purchaseShortView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfPurchaseShortAjax()
    {
        $labId = $this->request->getPost('labId');

        $PurchaseModal = new PurchaseModal();
        $data['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForShort($labId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function getShortPurchaseDataAjax()
    {
        $inwId = $this->request->getPost('inwId');

        $PurchaseModal = new PurchaseModal();
        $data['purchaseShortData'] = $PurchaseModal->getPurchaseShortData($inwId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function savePurchaseShortDebitNoteAjax()
    {
        $inwId = $this->request->getPost('inwId');
        $labId = $this->request->getPost('labId');
        $tnxsData  = [
            'ref_table' => 9, // 9 for purchase short
            'ref_tnx_id' => $inwId,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' =>  $this->request->getPost('tnx_date'),
            'tnx_party' => $this->request->getPost('inw_supplier'),
            'tnx_amount' => $this->request->getPost('debit_amount'),
            'tnx_against_leg' => 0,
            'tnx_add_by' =>  $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $PurchaseModal = new PurchaseModal();

        $isSaved = $PurchaseModal->saveTableData($tnxsData, 'acc_tnxs_table');

        if ($isSaved) {
            $PurchaseModal->saveTableData(['inw_id' => $inwId, "tnxs_id" => $isSaved], 'purchase_short_debit_note_map');
            $outPut['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForShort($labId); // This function will save the PO data
            $outPut['status'] = 200;
            $outPut['msg'] = 'Note Added';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }

    function purchaseShortDebitNoteListAjax()
    {
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        $labId = $this->request->getPost('labId');
        $listLimit = $this->request->getPost('listLimit');

        $PurchaseModal = new PurchaseModal();
        $data['purchaseShortDebitNoteList'] = $PurchaseModal->purchaseShortDebitList(
            $startDate,
            $endDate,
            $listLimit,
            $labId
        ); // This function will save the PO data
        return $this->response->setJSON($data);
    }



    function updatePurchaseShortNoteAjax()
    {
        $inwId = $this->request->getPost('inwId');
        $tnxsId = $this->request->getPost('att_id');
        $labId = $this->request->getPost('labId');


        $tnxsData  = [
            'ref_table' => 9, // 9 for purchase short
            'ref_tnx_id' => $inwId,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' =>  $this->request->getPost('tnx_date'),
            'tnx_party' => $this->request->getPost('inw_supplier'),
            'tnx_amount' => $this->request->getPost('debit_amount'),
            'tnx_against_leg' => 0,
            'tnx_add_by' =>  $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $PurchaseModal = new PurchaseModal();
        $isUpdated = $PurchaseModal->updateTableData('acc_tnxs_table', ['att_id' => $tnxsId], $tnxsData);
        $outPut['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForShort($labId); // This function will save the PO data
        $output['status'] = 200;
        $output['msg'] = 'Short note updated successfully';


        return $this->response->setJSON($output);
    }




    function deletePurchaseShortNoteAjax()
    {
        $tnxsId = $this->request->getPost('attId');
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $PurchaseModal = new PurchaseModal();
        $data['status'] = 200;
        $data['msg'] = 'Purchase Short Note Deleted';
        $PurchaseModal->deleteDataWithWhere('acc_tnxs_table', ['att_id' => $tnxsId]);
        $PurchaseModal->deleteDataWithWhere('purchase_short_debit_note_map', ['tnxs_id' => $tnxsId]);
        $data['purchaseList'] = $PurchaseModal->getListOfPurchaseEntriesForShort($labId, $listLimit); // This function will save the PO data
        return $this->response->setJSON($data);
    }
}
