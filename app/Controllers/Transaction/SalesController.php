<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Controllers\Transaction\DocumentController;
use App\Models\Transaction\SalesModal;
use App\Models\Transaction\ScanCartModal;
use App\Models\Transaction\PurchaseModal;
use App\Models\Master\CommonMasterModal;
use App\Models\Transaction\AccountModal;

use App\Models\StockModel;


class SalesController extends DocumentController
{
    // ========================Quotation===============================

    function manageQuotation()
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
            $data['tnxData'] = $PurchaseModal->getTransactionListData([4]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Transaction/quotationView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getQuotationInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $SalesModal = new SalesModal();
        $lastEntryData = $SalesModal->getLastEntryQuotation($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->qoui_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($poNo);
    }
    function getMasterDataAjax()
    {
        $PurchaseModal = new PurchaseModal();
        $output['itemData'] = $PurchaseModal->getResultWhereData('mst_items', ['item_status ' => 1]);
        $output['unitData'] = $PurchaseModal->getResultWhereData('mst_units', ['uni_status' => 1]);
        $output['gstData'] =  $PurchaseModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $output['poStatus'] = poStatus;
        $output['stockArray'] = stockArray;
        $output['packArray'] = packArray;
        $output['inwardStatus'] = inwardStatus;

        return $this->response->setJSON($output);
    }
    // Save Data-----------------------------

    function saveQuotationDataAjax()
    {
        $postData = $this->request->getPost();
        $matErr = assertStockMatIds($postData['qouit_item'] ?? []);
        if ($matErr !== null) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matErr]);
        }
        $SalesModal = new SalesModal();
        $invoiceId = $SalesModal->saveQuotationData($postData);
        return $this->response->setJSON($invoiceId);
    }
    function updateQuotationDataAjax()
    {
        $postData = $this->request->getPost();
        $matErr = assertStockMatIds($postData['qouit_item'] ?? []);
        if ($matErr !== null) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matErr]);
        }
        $SalesModal = new SalesModal();
        $invoiceId = $SalesModal->updateQuotationData($postData);
        // Update data in agent table
        // if ($invoiceId) {
        //     $agentData = [
        //     'agent_id' => $postData['qoui_agent'],
        //     'agent_per' => $postData['qoui_agent_per'],
        //     'amount' => $postData['qoui_agent_amt'],
        //     'inv_id' => $invoiceId,
        //     'table_id' => 2 // quotation
        //     ];
        //     $SalesModal->updateTableData('agent_maping', ['inv_id' => $invoiceId, 'table_id' => 2], $agentData);
        // }
        return $this->response->setJSON($invoiceId);
    }

    function getListOfQuotationAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $SalesModal = new SalesModal();
        $data = $SalesModal->getListOfQuotation($listLimit); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function getQuoteDetailToEditAjax()
    {
        $poId = $this->request->getPost('poId');
        $SalesModal = new SalesModal();

        $data['poInvoiceData'] = $SalesModal->getRowTableData(
            'quot_invoice_level as a, quot_invoice_level_trail as b',
            'b.qoui_id = ' . $poId . ' AND a.qoui_id = ' . $poId
        ); // get the invoice level data

        // $data['poInvoiceData'] = $SalesModal->getRowTableData('quot_invoice_level as a,quot_invoice_level_trail as b', 'b.qoui_id=. $poId AND a.qoui_id=' . $poId); // get the invoice level data
        $data['poItemData'] = $SalesModal->getResultWhereData('quot_item_level', ['qouit_quot_id' => $poId]); // This function will save the PO data
        // Get agent data
        // $data['agentData'] = $SalesModal->getResultWhereData('agent_maping', ['inv_id' => $poId, 'table_id' => 2]);
        return $this->response->setJSON($data);
    }
    function deleteQuoteAjax()
    {
        $poId = $this->request->getPost('poId');
        $listLimit = $this->request->getPost('listLimit');
        $SalesModal = new SalesModal();
        // check current status of PO, if confirmed then give alter that is confirmed
        $poData =  $SalesModal->getRowTableData('quot_invoice_level', ['qoui_id' => $poId]);
        if ($poData->qoui_status == 3) {
            $data['status'] = 400;
            $data['msg'] = 'Quote Already Approved, thus cant be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Quote Deleted';
            $SalesModal->deleteDataWithWhere('quot_invoice_level', ['qoui_id' => $poId]);
            $SalesModal->deleteDataWithWhere('quot_invoice_level_trail', ['qoui_id' => $poId]);
            $SalesModal->deleteDataWithWhere('quot_item_level', ['qouit_quot_id' => $poId]);
        }
        $data['poList'] = $SalesModal->getListOfQuotation($listLimit); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    // ========================Perform Invoice===============================

    function managePerformaInvoice()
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
            $data['tnxData'] = $PurchaseModal->getTransactionListData([3]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            // POST (form) or GET (?proId=) — load PI directly in editable mode
            $data['proId'] = $this->request->getPost('proId') ?: $this->request->getGet('proId');
            return view('Transaction/performInvoiceEntryView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getProformaInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $SalesModal = new SalesModal();
        $lastEntryData = $SalesModal->getLastEntryProforma($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->profo_tnx_inc_no + 1;
            $output['poNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['poNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($output);
    }
    function getStockOfSelectedItemDataAjax()
    {
        $inwId = $this->request->getPost('inwId');
        $shopId = $this->request->getPost('shopId');
        $itemId = $this->request->getPost('itemIdSelected');
        $invItemId = $this->request->getPost('invItemId');

        $SalesModal = new SalesModal();
        // Get Stock Pcs
        $data['stockPcs'] = $SalesModal->getStockOfShopPcsData($itemId, $shopId);
        // Get Added Pcs Inward Id Exist
        if ($invItemId > 0) {
            $data['addedPcs'] = $SalesModal->getProFormaAddedPcsData($itemId, $inwId, $invItemId);
        } else {
            $data['addedPcs'] = [];
        }
        return $this->response->setJSON($data);
    }


    function createProformaAndAddNewItemAjax()
    {
        // Proforma Invoice Data
        $proformaData['profo_tnx_type'] = $this->request->getPost('profo_tnx_type');
        $proformaData['profo_no'] = $this->request->getPost('profo_no');
        $proformaData['profo_date'] = $this->request->getPost('profo_date');
        $proformaData['profo_ref_doc'] = $this->request->getPost('profo_ref_doc');
        $proformaData['profo_ref_date'] = $this->request->getPost('profo_ref_date');
        $proformaData['profo_supplier'] = $this->request->getPost('profo_supplier');
        $proformaData['profo_delivery'] = $this->request->getPost('profo_delivery');
        $proformaData['profo_agent'] = $this->request->getPost('profo_agent');
        $proformaData['profo_pay_term'] = $this->request->getPost('profo_pay_term');
        if ($this->request->getPost('profo_term_days')) {
            $proformaData['profo_term_days'] = $this->request->getPost('profo_term_days');
        }
        $proformaData['profo_ref_quot'] = $this->request->getPost('profo_ref_quot');
        $proformaData['profo_trans_on'] = $this->request->getPost('profo_trans_on');
        $proformaData['profo_trans_by'] = $this->request->getPost('profo_trans_by');
        $proformaData['profo_trans_mode'] = $this->request->getPost('profo_trans_mode');
        $proformaData['profo_remark'] = $this->request->getPost('profo_remark');
        $proformaData['profo_added_by'] = $this->request->getPost('loggedUserId');
        $proformaData['profo_shop_id'] = $this->request->getPost('labId');
        $proformaData['profo_timeStamp'] = date('Y-m-d H:i:s');

        // Proforma Trail Data profo_term_days
        $proformaTrailData['profo_item_total'] = $this->request->getPost('profo_item_total');
        $proformaTrailData['profo_discount_per'] = $this->request->getPost('profo_discount_per');
        $proformaTrailData['profo_discount_amt'] = $this->request->getPost('profo_discount_amt');
        $proformaTrailData['profo_net_total'] = $this->request->getPost('profo_net_total');
        $proformaTrailData['profo_gst_per'] = $this->request->getPost('profo_gst_per');
        $proformaTrailData['profo_gst_amt'] = $this->request->getPost('profo_gst_amt');
        $proformaTrailData['profo_frieght'] = $this->request->getPost('profo_frieght');
        $proformaTrailData['profo_additional'] = $this->request->getPost('profo_additional');
        $proformaTrailData['profo_round_status'] = $this->request->getPost('profo_round_status');
        $proformaTrailData['profo_round_amt'] = $this->request->getPost('profo_round_amt');
        $proformaTrailData['profo_total'] = $this->request->getPost('profo_total');

        // Item Details
        $matResolved = resolveStockMatIdResult($this->request->getPost('proit_mat_id'));
        if (!$matResolved['ok']) {
            echo json_encode(['status' => 400, 'msg' => $matResolved['msg']]);
            return;
        }
        $itemData['proit_mat_id'] = $matResolved['mat_id'];
        $itemData['proit_description'] = $this->request->getPost('proit_description');
        $itemData['proit_no_pcs'] = $this->request->getPost('proit_no_pcs');
        $itemData['proit_qty'] = $this->request->getPost('proit_qty');
        $itemData['proit_unit'] = $this->request->getPost('proit_unit');
        $itemData['proit_rate'] = $this->request->getPost('proit_rate');
        $itemData['proit_remark'] = $this->request->getPost('proit_remark');
        // Roll Details
        $itemRoll = $this->request->getPost('itemRoll');

        $SalesModal = new SalesModal();
        $proformaId = $SalesModal->createProformaAndAddNewItemData($proformaData, $proformaTrailData, $itemData, $itemRoll);

        $tnxsData  = [
            'ref_table' => 2,
            'ref_tnx_id' => $proformaId,
            'isMoneyFlow' => 0,
            'inOutType' => 2, // Proforma Invoice 
            'tnx_date' => $proformaData['profo_date'],
            'tnx_party' => $proformaData['profo_supplier'],
            'tnx_amount' => $proformaTrailData['profo_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $proformaData['profo_added_by'],
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $SalesModal->saveTableData($tnxsData,'acc_tnxs_table');

        $output['invoiceData'] = $SalesModal->proformaDataDetail($proformaId);
        $output['itemData'] = $SalesModal->proformaItemDataDetail($proformaId);
        $output['proformaId'] = $proformaId;

        $output['msg'] = 'Proforma Invoice Created';
        $output['status'] = 200;

        echo json_encode($output);
    }

    function addNewItemToProformaInvoiceAjax()
    {
        // Proforma Invoice Details
        $proformaId = $this->request->getPost('proformaId');

        // Item Details
        $matResolved = resolveStockMatIdResult($this->request->getPost('proit_mat_id'));
        if (!$matResolved['ok']) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matResolved['msg']]);
        }
        $itemData['proit_mat_id'] = $matResolved['mat_id'];
        $itemData['proit_description'] = $this->request->getPost('proit_description');
        $itemData['proit_no_pcs'] = $this->request->getPost('proit_no_pcs');
        $itemData['proit_qty'] = $this->request->getPost('proit_qty');
        $itemData['proit_unit'] = $this->request->getPost('proit_unit');
        $itemData['proit_rate'] = $this->request->getPost('proit_rate');
        $itemData['proit_remark'] = $this->request->getPost('proit_remark');
        // Roll Details
        $itemRoll = $this->request->getPost('itemRoll');

        $SalesModal = new SalesModal();

        // Insert the item and rolls into the Proforma Invoice
        $SalesModal->addNewItemToProformaInvoiceData($proformaId, $itemData, $itemRoll);

        $output['itemData'] = $SalesModal->proformaItemDataDetail($proformaId);
        $output['proformaId'] = $proformaId;

        $output['msg'] = 'Item Added to Proforma Invoice';
        $output['status'] = 200;

        return $this->response->setJSON($output);
    }
    function editItemToProformaInvoiceAjax()
    {
        // Proforma Invoice and Item Details
        $proformaId = $this->request->getPost('proformaId');
        $itemId = $this->request->getPost('itemId');

        // Updated Item Details
        $matResolved = resolveStockMatIdResult($this->request->getPost('proit_mat_id'));
        if (!$matResolved['ok']) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matResolved['msg']]);
        }
        $itemData['proit_mat_id'] = $matResolved['mat_id'];
        $itemData['proit_description'] = $this->request->getPost('proit_description');
        $itemData['proit_no_pcs'] = $this->request->getPost('proit_no_pcs');
        $itemData['proit_qty'] = $this->request->getPost('proit_qty');
        $itemData['proit_unit'] = $this->request->getPost('proit_unit');
        $itemData['proit_rate'] = $this->request->getPost('proit_rate');
        $itemData['proit_remark'] = $this->request->getPost('proit_remark');

        // Updated Roll Details
        // Roll Details
        $itemRoll = $this->request->getPost('itemRoll');


        $SalesModal = new SalesModal();

        // Update the item and rolls in the Proforma Invoice
        $SalesModal->updateItemToProformaInvoiceData($itemId, $proformaId, $itemData, $itemRoll);

        $output['itemData'] = $SalesModal->proformaItemDataDetail($proformaId);
        $output['proformaId'] = $proformaId;

        $output['msg'] = 'Item Updated in Proforma Invoice';
        $output['status'] = 200;

        return $this->response->setJSON($output);
    }
    function deleteFabricItemProformaDataAjax()
    {
        $itemId = $this->request->getPost('itemIdToDelete');
        $proformaId = $this->request->getPost('proformaId');
        $SalesModal = new SalesModal();
        $SalesModal->deleteFabricItemProformaData($proformaId, $itemId);

        $output['invoiceData'] = $SalesModal->proformaDataDetail($proformaId);
        $output['itemData'] = $SalesModal->proformaItemDataDetail($proformaId);
        $output['proformaId'] = $proformaId;
        $output['msg'] = 'Item Deleted';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    /**
     * Retrieves a list of proforma entries via an AJAX request.
     * This function is intended to be called asynchronously to fetch
     * data without refreshing the page.
     *
     * @returns {void} This function does not return a value.
     */
    function getListOfProformaEntryAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new SalesModal();
        $data = $SalesModal->getListOffProformaEntry($listLimit, $shopId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    /**
     * Retrieves the details of a proforma invoice for editing via an AJAX request.
     *
     * This function fetches the proforma ID from the POST request, retrieves the 
     * corresponding invoice and item data using the SalesModal, and prepares 
     * a JSON response containing the data along with a status message.
     *
     * @return \CodeIgniter\HTTP\Response JSON response containing the proforma details,
     *                                   item data, proforma ID, status message, and HTTP status code.
     */
    function getProformaDetailToEditAjax()
    {
        $profo_id = $this->request->getPost('profo_id');
        $SalesModal = new SalesModal();
        $output['invoiceData'] = $SalesModal->proformaDataDetail($profo_id);
        $output['itemData'] = $SalesModal->proformaItemDataDetail($profo_id);
        $output['openQuotList'] = $SalesModal->getResultWhereData('quot_invoice_level', ['qoui_id' => $output['invoiceData']->profo_ref_quot]);
        $output['proformaId'] = $profo_id;
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }

    function updateProformaInvoiceDataAjax()
    {
        $where['profo_id'] = $this->request->getPost('proformaId');
        // Proforma Invoice Data
        $proformaData['profo_date'] = $this->request->getPost('profo_date');
        $proformaData['profo_ref_doc'] = $this->request->getPost('profo_ref_doc');
        $proformaData['profo_ref_date'] = $this->request->getPost('profo_ref_date');
        $proformaData['profo_supplier'] = $this->request->getPost('profo_supplier');
        $proformaData['profo_delivery'] = $this->request->getPost('profo_delivery');
        $proformaData['profo_agent'] = $this->request->getPost('profo_agent');
        $proformaData['profo_pay_term'] = $this->request->getPost('profo_pay_term');
        if ($this->request->getPost('profo_term_days')) {
            $proformaData['profo_term_days'] = $this->request->getPost('profo_term_days');
        }
        $proformaData['profo_ref_quot'] = $this->request->getPost('profo_ref_quot');
        $proformaData['profo_trans_on'] = $this->request->getPost('profo_trans_on');
        $proformaData['profo_trans_by'] = $this->request->getPost('profo_trans_by');
        $proformaData['profo_trans_mode'] = $this->request->getPost('profo_trans_mode');
        $proformaData['profo_remark'] = $this->request->getPost('profo_remark');
        $proformaData['profo_timeStamp'] = date('Y-m-d H:i:s');

        // Proforma Trail Data
        $proformaTrailData['profo_item_total'] = $this->request->getPost('profo_item_total');
        $proformaTrailData['profo_discount_per'] = $this->request->getPost('profo_discount_per');
        $proformaTrailData['profo_discount_amt'] = $this->request->getPost('profo_discount_amt');
        $proformaTrailData['profo_net_total'] = $this->request->getPost('profo_net_total');
        $proformaTrailData['profo_gst_per'] = $this->request->getPost('profo_gst_per');
        $proformaTrailData['profo_gst_amt'] = $this->request->getPost('profo_gst_amt');
        $proformaTrailData['profo_frieght'] = $this->request->getPost('profo_frieght');
        $proformaTrailData['profo_additional'] = $this->request->getPost('profo_additional');
        $proformaTrailData['profo_round_status'] = $this->request->getPost('profo_round_status');
        $proformaTrailData['profo_round_amt'] = $this->request->getPost('profo_round_amt');
        $proformaTrailData['profo_total'] = $this->request->getPost('profo_total');


        $PurchaseModal = new PurchaseModal();

        $tnxsData = [
            'ref_table' => 2, // Proforma Invoice
            'ref_tnx_id' => $where['profo_id'],
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $proformaData['profo_date'],
            'tnx_party' => $proformaData['profo_supplier'],
            'tnx_amount' => $proformaTrailData['profo_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];
        $PurchaseModal->updateTableData('acc_tnxs_table', ['ref_table' => 2, 'ref_tnx_id' => $where['profo_id']], $tnxsData);

        $PurchaseModal->updateTableData('proforma_invoice_level', $where, $proformaData);
        $PurchaseModal->updateTableData('proforma_invoice_level_trail', $where, $proformaTrailData);


        $output['msg'] = 'Data Updated';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function deleteProformaAjax()
    {
        $profo_id = $this->request->getPost('profo_id');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new SalesModal();
        // check current status of PO, if confirmed then give alter that is confirmed
        $poData =  $SalesModal->getRowTableData('proforma_invoice_level', ['profo_id' => $profo_id]);
        if ($poData->profo_status >= 3) {
            $data['status'] = 400;
            $data['msg'] = 'Proforma Invoice Is Already Marked Sold, thus cant be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Proforma Deleted';
            $SalesModal->deleteProformaInvoiceData($profo_id);
            $SalesModal->deleteDataWithWhere('acc_tnxs_table', ['ref_table' => 2, 'ref_tnx_id' => $profo_id]);
        }
        $data['proList'] = $SalesModal->getListOffProformaEntry($listLimit, $shopId);
        return $this->response->setJSON($data);
    }
    function cancelProformaAjax()
    {
        $profo_id = $this->request->getPost('profo_id');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new SalesModal();
        // check current status of PO, if confirmed then give alter that is confirmed
        $poData =  $SalesModal->getRowTableData('proforma_invoice_level', ['profo_id' => $profo_id]);
        if ($poData->profo_status >= 3) {
            $data['status'] = 400;
            $data['msg'] = 'Proforma Invoice Is Already Marked Sold, thus cant be Canceled';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Proforma Canceled';
            $SalesModal->cancelProformaInvoiceData($profo_id);
            $SalesModal->deleteDataWithWhere('acc_tnxs_table', ['ref_table' => 2, 'ref_tnx_id' => $profo_id]);
        }
        $data['proList'] = $SalesModal->getListOffProformaEntry($listLimit, $shopId);
        return $this->response->setJSON($data);
    }
    function getQuotDetailsForProformaAjax()
    {
        $quotId = $this->request->getPost('quotId');
        $SalesModal = new SalesModal();
        $data['invoiceData'] = $SalesModal->getRowTableData('quot_invoice_level as a,quot_invoice_level_trail as b', 'a.qoui_id =b.qoui_id AND a.qoui_id=' . $quotId); // get the invoice level data
        $data['itemData'] = $SalesModal->getResultWhereData('quot_item_level', ['qouit_quot_id' => $quotId]); // This function will save the PO data.
        $itemIds = []; // Initialize an empty array to store IDs
        foreach ($data['itemData'] as $item) {
            $itemIds[] = $item->qouit_item; // Push the 'qouit_item' value into the array
        }
        $shopId = $data['invoiceData']->qoui_shop_id;
        $data['stockPcs'] = $SalesModal->getStockOfShopPcsAllItemData($itemIds, $shopId);
        return $this->response->setJSON($data);
    }
    function getListOfOpenQuotOfClientAjax()
    {
        $supplierId = $this->request->getPost('supplierId');
        $SalesModal = new SalesModal();
        $quotData =  $SalesModal->getResultWhereData('quot_invoice_level', ['qoui_supplier' => $supplierId, 'qoui_status <=' => 4]);
        echo json_encode($quotData);
    }
    function createProformaEntryFromQuotAjax()
    {
        // Get POST data
        $quotId = $this->request->getPost('quotId'); // Quotation ID
        $items = $this->request->getPost('items'); // Array of selected items with their details
        $profo_tnx_type = $this->request->getPost('profo_tnx_type');

        // Load the Purchase Model
        $SalesModal = new SalesModal();

        try {
            // Get Quotation Details Data
            $quotInvoiceData = $SalesModal->getRowTableData('quot_invoice_level as a, quot_invoice_level_trail as b', 'a.qoui_id = b.qoui_id AND a.qoui_id = ' . $quotId);

            // Proforma Invoice Data
            $proformaData = [
                'profo_tnx_type' => $profo_tnx_type,
                'profo_date' => date('Y-m-d'),
                'profo_supplier' => $quotInvoiceData->qoui_supplier,
                // 'profo_delivery' => $quotInvoiceData->qoui_supplier,
                'profo_agent' => $quotInvoiceData->qoui_agent,
                'profo_pay_term' => $quotInvoiceData->qoui_pay_term,
                'profo_term_days' => $quotInvoiceData->qoui_term_days,
                'profo_ref_quot' => $quotId,
                'profo_trans_on' => $quotInvoiceData->qoui_trans_on,
                'profo_trans_by' => $quotInvoiceData->qoui_trans_by,
                'profo_trans_mode' => $quotInvoiceData->qoui_trans_mode,
                'profo_added_by' => $this->request->getPost('loggedUserId'),
                'profo_shop_id' => $this->request->getPost('labId'),
                'profo_timeStamp' => date('Y-m-d H:i:s')
            ];
            $proformaTrailData = [
                'profo_item_total' =>  $this->request->getPost('profQuotItemTotal'),
                'profo_discount_per' => $quotInvoiceData->qoui_discount_per,
                'profo_discount_amt' => $this->request->getPost('profQuotDiscount'),
                'profo_net_total' =>  $this->request->getPost('profQuotNetTotal'),
                'profo_gst_per' =>  $quotInvoiceData->qoui_gst_per,
                'profo_gst_amt' =>  $this->request->getPost('profQuoGSTTotal'),
                'profo_frieght' =>  $quotInvoiceData->qoui_frieght,
                'profo_additional' =>  $quotInvoiceData->qoui_additional,
                'profo_round_status' =>  $quotInvoiceData->qoui_round_status,
                'profo_total' => $this->request->getPost('totalInvoiceAmount'),
            ];

            // Insert Proforma Details
            $proformaId = $SalesModal->createProformaQuotBasedData($proformaData, $proformaTrailData, $items, $quotId);

            // Prepare the response data
            $output = [
                'invoiceData' => $SalesModal->proformaDataDetail($proformaId),
                'itemData' => $SalesModal->proformaItemDataDetail($proformaId),
                'openQuotList' => $SalesModal->getResultWhereData('quot_invoice_level', ['qoui_id' => $quotId]),
                'proformaId' => $proformaId,
                'msg' => 'Proforma entry created successfully',
                'status' => 200
            ];

            return $this->response->setJSON($output);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    function submitApprovalProformaInvoiceDataAjax()
    {
        $where['profo_id'] = $this->request->getPost('proformaId');
        // Proforma Invoice Data
        $proformaData['profo_date'] = $this->request->getPost('profo_date');
        $proformaData['profo_ref_doc'] = $this->request->getPost('profo_ref_doc');
        $proformaData['profo_ref_date'] = $this->request->getPost('profo_ref_date');
        $proformaData['profo_supplier'] = $this->request->getPost('profo_supplier');
        $proformaData['profo_delivery'] = $this->request->getPost('profo_delivery');
        $proformaData['profo_agent'] = $this->request->getPost('profo_agent');
        $proformaData['profo_pay_term'] = $this->request->getPost('profo_pay_term');
        $proformaData['profo_term_days'] = $this->request->getPost('profo_term_days');

        $proformaData['profo_ref_quot'] = $this->request->getPost('profo_ref_quot');
        $proformaData['profo_trans_on'] = $this->request->getPost('profo_trans_on');
        $proformaData['profo_trans_by'] = $this->request->getPost('profo_trans_by');
        $proformaData['profo_trans_mode'] = $this->request->getPost('profo_trans_mode');
        $proformaData['profo_remark'] = $this->request->getPost('profo_remark');
        $proformaData['profo_timeStamp'] = date('Y-m-d H:i:s');

        // Proforma Trail Data
        $proformaTrailData['profo_item_total'] = $this->request->getPost('profo_item_total');
        $proformaTrailData['profo_discount_per'] = $this->request->getPost('profo_discount_per');
        $proformaTrailData['profo_discount_amt'] = $this->request->getPost('profo_discount_amt');
        $proformaTrailData['profo_net_total'] = $this->request->getPost('profo_net_total');
        $proformaTrailData['profo_gst_per'] = $this->request->getPost('profo_gst_per');
        $proformaTrailData['profo_gst_amt'] = $this->request->getPost('profo_gst_amt');
        $proformaTrailData['profo_frieght'] = $this->request->getPost('profo_frieght');
        $proformaTrailData['profo_additional'] = $this->request->getPost('profo_additional');
        $proformaTrailData['profo_round_status'] = $this->request->getPost('profo_round_status');
        $proformaTrailData['profo_round_amt'] = $this->request->getPost('profo_round_amt');
        $proformaTrailData['profo_total'] = $this->request->getPost('profo_total');
        $tnxsData = [
            'ref_table' => 2, // Proforma Invoice
            'ref_tnx_id' => $where['profo_id'],
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' => $proformaData['profo_date'],
            'tnx_party' => $proformaData['profo_supplier'],
            'tnx_amount' => $proformaTrailData['profo_total'],
            'tnx_against_leg' => 0,
            'tnx_add_by' => $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];
        $PurchaseModal = new PurchaseModal();

        $PurchaseModal->updateTableData('acc_tnxs_table', ['ref_table' => 2, 'ref_tnx_id' => $where['profo_id']], $tnxsData);

        // Insert data into agent table
        if ($where['profo_id'] && $proformaData['profo_agent']) {
            $agentData = [
                'agent_id' => $proformaData['profo_agent'],
                'agent_per' => $this->request->getPost('profo_agent_per'),
                'amount' => $this->request->getPost('profo_agent_amt'),
                'inv_id' => $where['profo_id'],
                'table_id' => 3
            ];
            $PurchaseModal->saveTableData($agentData, 'agent_maping');
        }


        // Check If Item Exist
        $rollData = $PurchaseModal->getResultWhereData('proforma_item_roll_map', ['pirm_inw_id' => $where['profo_id']]);
        if (sizeof($rollData) > 0) {
            $proformaData['profo_status'] = 1;
            $PurchaseModal->updateTableData('proforma_invoice_level', $where, $proformaData);
            $PurchaseModal->updateTableData('proforma_invoice_level_trail', $where, $proformaTrailData);
            $output['msg'] = 'Confirmed';
            $output['status'] = 200;
        } else {
            $output['msg'] = 'At least one fabric is required for submission to approval';
            $output['status'] = 500;
        }
        return $this->response->setJSON($output);
    }
    // =================================== Delivery Challan Routs
    function manageDeliveryChallan()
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
            return view('Transaction/deliveryChallanEntryView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }


    function getListOfProformaForDeliveryChallanAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $SalesModal = new SalesModal();
        $PurchaseModal = new PurchaseModal();
        $data['proformaList'] = $SalesModal->getListOfProformaEntriesForDeliveryChallan($listLimit, $labId); // This function will save the PO data
        $data['inwardStatus'] = proformaStatus;
        $data['tnxData'] = $PurchaseModal->getTransactionListData([2]);
        return $this->response->setJSON($data);
    }
    function getDetailsOfProformaEntryForDeliveryChallan()
    {
        $profoId = $this->request->getPost('profoId');
        $tnxType = $this->request->getPost('dciTnxType');
        $SalesModal = new SalesModal();
        $output['invoiceData'] = $SalesModal->proformaInvoiceLevelData($profoId);
        $output['itemData'] = $SalesModal->proformaItemLevelData($profoId);
        $output['rollData'] = $SalesModal->proformaRollLevelData($profoId);
        $output['dci_challan_no'] = $this->makeDeliveryChallanNo($tnxType);
        return $this->response->setJSON($output);
    }
    function getDeliveryChallanInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $tnxNo = $this->makeDeliveryChallanNo($tnxType);
        echo json_encode($tnxNo);
    }
    function makeDeliveryChallanNo($tnxType)
    {
        $SalesModal = new SalesModal();
        $lastEntryData = $SalesModal->getLastEntryDeliveryChallan($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->dci_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        return $poNo;
    }
    function createResendProformaToDCAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $proformaIdToGet = $this->request->getPost('proformaIdToGet');
        $status = $this->request->getPost('status');
        $rejectionReason = $this->request->getPost('rejectionReason');
        $user_id = $this->request->getPost('user_id');
        $labId = $this->request->getPost('labId');
        $roll_id_data = $this->request->getPost('roll_id_data');
        $dcr_bale_no = $this->request->getPost('dcr_bale_no');
        $dcr_remark = $this->request->getPost('dcr_remark');
        $tnxType = $this->request->getPost('tnxType');
        $dci_date = $this->request->getPost('dci_date');
        $dci_vehicle_no = $this->request->getPost('dci_vehicle_no');
        if ($status == 3) {
            $this->createDeliveryChallan($proformaIdToGet, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $dci_vehicle_no);
        } else if ($status == 2) {
            $this->resendProformaToDC($proformaIdToGet);
        }
        $SalesModal = new SalesModal();
        $data['proformaList'] = $SalesModal->getListOfProformaEntriesForDeliveryChallan($listLimit, $labId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function resendProformaToDC($proformaIdToGet)
    {
        $where['profo_id'] = $proformaIdToGet;
        $SalesModal = new SalesModal();
        $proformaData['profo_status'] = 2;
        $SalesModal->updateTableData('proforma_invoice_level', $where, $proformaData);
        return true;
    }
    function createDeliveryChallan($proformaIdToGet, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $dci_vehicle_no)
    {
        $SalesModal = new SalesModal();
        $SalesModal->createDeliveryChallanData($proformaIdToGet, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $dci_vehicle_no);
        return true;
    }

    function getListOfDeliveryChallanAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        $SalesModal = new SalesModal();
        $data = $SalesModal->getListOfDeliveryChallanBasedOnDate($listLimit, $labId, $startDate, $endDate);
        return $this->response->setJSON($data);
    }
    function deleteDeliveryChallanAjax()
    {
        // For Responding Json of Report
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        // To Delete The Corresponding Data of Challan 
        $challanId = $this->request->getPost('challanId');
        $proId = $this->request->getPost('proId');
        $SalesModal = new SalesModal();
        $SalesModal->deleteDeliveryChallanData($challanId, $proId);
        $output['challanList'] = $SalesModal->getListOfDeliveryChallanBasedOnDate($listLimit, $labId, $startDate, $endDate);
        $output['msg'] = 'Delivery Challan Deleted';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function getChallanDetailToEditAjax()
    {
        $challanId = $this->request->getPost('challanId');
        $profoId = $this->request->getPost('proId');
        $SalesModal = new SalesModal();
        $output['invoiceData'] = $SalesModal->deliveryChallanInvoiceLevelData($challanId);
        $output['itemData'] = $SalesModal->deliveryChallanItemLevelData($profoId);
        $output['rollData'] = $SalesModal->deliveryChallanRollLevelData($challanId, $profoId);
        $output['status'] = 200;
        $output['msg'] = 'Delivery Challan Loaded';
        return $this->response->setJSON($output);
    }
    function updateDeliveryChallanAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $challanIdUpdate = $this->request->getPost('challanIdUpdate');
        $proformaIdUpdate = $this->request->getPost('proformaIdUpdate');
        $user_id = $this->request->getPost('user_id');
        $labId = $this->request->getPost('labId');
        $roll_id_data = $this->request->getPost('roll_id_data');
        $dcr_bale_no = $this->request->getPost('dcr_bale_no');
        $dcr_remark = $this->request->getPost('dcr_remark');
        $tnxType = $this->request->getPost('tnxType');
        $dci_date = $this->request->getPost('dci_date');
        $dci_vehicle_no = $this->request->getPost('dci_vehicle_no');
        $SalesModal = new SalesModal();
        $SalesModal->updateDeliveryChallan($challanIdUpdate, $user_id, $labId, $roll_id_data, $dcr_bale_no, $dcr_remark, $tnxType, $dci_date, $proformaIdUpdate, $dci_vehicle_no);

        $data['proformaList'] = $SalesModal->getListOfProformaEntriesForDeliveryChallan($listLimit, $labId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function submitCutRollFormAjax()
    {
        $qtyToCut = $this->request->getPost('qty_to_cut');
        $rollIdToCut = $this->request->getPost('roll_id_to_cut');
        $rollQty = $this->request->getPost('roll_qty');
        $rollRemark = $this->request->getPost('roll_remark');
        $gross_weight = $this->request->getPost('gross_weight');
        $net_weight = $this->request->getPost('net_weight');
        $net_weight = $this->request->getPost('net_weight');
        $userId = $this->request->getPost('userId');

        $SalesModal = new SalesModal();

        // Get the details of the roll to be cut
        $rollDetails = $SalesModal->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdToCut, 'roll_status' => 1]);
        if ($rollDetails) {

            // Get the last roll number with the same prefix
            $StockModel = new StockModel();
            $rollNo = $rollDetails->roll_no;
            if (strpos($rollNo, '-') !== false) {
                $alpha = $StockModel->getRollAlphabet($rollNo);
                $alpha = chr(ord($alpha) + 1);
            } else {
                $alpha = "A";
            }
            // Determine the starting alphabet for the new rolls
            $cutRollAlphaStart = $alpha;
            if (strpos($rollNo, '-') !== false) {
                $baseRollNo = substr($rollNo, 0, strrpos($rollNo, '-'));
            } else {
                $baseRollNo = $rollNo;
            }

            // Create new roll numbers
            $newRollDataArray = [];
            for ($i = 0; $i < $qtyToCut; $i++) {
                $newRollNo = $baseRollNo . '-' . $cutRollAlphaStart;
                $newRollDataArray[] = [
                    'roll_shop' => $rollDetails->roll_shop,
                    'roll_no' => $newRollNo,
                    'roll_stock_type' => $rollDetails->roll_stock_type,
                    'roll_pack_type' => $rollDetails->roll_pack_type,
                    'roll_mat_id' => $rollDetails->roll_mat_id,
                    'roll_qty' => $rollQty[$i],
                    'roll_hsn' => $rollDetails->roll_hsn,
                    'roll_unit' => $rollDetails->roll_unit,
                    'roll_rate' => $rollDetails->roll_rate,
                    'roll_remark' => $rollRemark[$i],
                    'roll_stk_date' =>  $rollDetails->roll_stk_date,
                    'roll_in_date' => date('Y-m-d'),
                    'roll_supplier' => $rollDetails->roll_supplier,
                    'roll_added_by' => $userId,
                    'roll_source' => 2,
                    'roll_status' => 1,
                    'roll_parent' => $rollIdToCut,
                    'roll_location' => $rollDetails->roll_location,
                    'roll_batch' => $rollDetails->roll_batch,
                    'roll_gross_wt' => $gross_weight[$i],
                    'roll_net_wt' => $net_weight[$i],
                    'roll_sample' => $rollDetails->roll_sample,
                ];
                // Increment the character for the next roll
                $cutRollAlphaStart = chr(ord($cutRollAlphaStart) + 1);
            }
            $SalesModal->bulkInsertTable('tbl_roll_stock', $newRollDataArray);
            // Fetch newly created child rolls (Ichalkaranji partial dispatch auto-map)
            $newRolls = $StockModel->getResultWhereData('tbl_roll_stock', [
                'roll_parent' => $rollIdToCut,
                'roll_status' => 1,
            ]);
            if (is_array($newRolls)) {
                usort($newRolls, static function ($a, $b) {
                    return ((int) $a->roll_id) <=> ((int) $b->roll_id);
                });
            } else {
                $newRolls = [];
            }
            // Update the original roll status to 3 and roll_utilize to 2
            $updateData = [
                'roll_status' => 3,
                'roll_utilize' => 2,
                'roll_out_date' => date('Y-m-d')
            ];
            $SalesModal->updateTableData('tbl_roll_stock', ['roll_id' => $rollIdToCut], $updateData);
            $output['stockPcs'] = $SalesModal->getStockOfShopPcsData($rollDetails->roll_mat_id, $rollDetails->roll_shop);
            $output['newRolls'] = $newRolls;
            $output['autoMapRoll'] = $newRolls[0] ?? null;
            $output['msg'] = 'Rolls cut successfully';
            $output['status'] = 200;
        } else {
            $rollDetails = $SalesModal->getRowTableData('tbl_roll_stock', ['roll_id' => $rollIdToCut]);
            if (!$rollDetails) {
                $output['msg'] = 'Roll does not exist';
            } elseif ($rollDetails->roll_status == 0) {
                $output['msg'] = 'Roll not verified';
            } elseif ($rollDetails->roll_status == 2) {
                $output['msg'] = 'Roll on hold';
            } elseif ($rollDetails->roll_status == 3) {
                $output['msg'] = 'Roll already used';
            }
            $output['status'] = 400;
        }
        return $this->response->setJSON($output);
    }

    // --=============================== Scan Cart PI ==============================--//

    function manageScanCartPi()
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
            $data['tnxData'] = $PurchaseModal->getTransactionListData([3]);
            $data['shopListData'] = $PurchaseModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $scanCart = new ScanCartModal();
            $scanCart->ensureScanCartSchema();
            return view('Transaction/scanCartPiView', $data);
        }
        $data['userData'] = $this->checkUserValidity();
        return view('errors/accessDeniedPageView', $data);
    }

    function scanCartHubListAjax()
    {
        $shopId = (int) $this->request->getPost('labId');
        $userId = (int) $this->request->getPost('loggedUserId');
        if ($shopId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Shop required']);
        }
        $scanCart = new ScanCartModal();
        $openCarts = $scanCart->listOpenCarts($shopId, $userId > 0 ? $userId : null);
        $pendingPi = $scanCart->listPendingProformaDc($shopId);
        return $this->response->setJSON([
            'status' => 200,
            'openCarts' => $openCarts,
            'pendingPi' => $pendingPi,
            'proformaStatus' => defined('proformaStatus') ? proformaStatus : [],
        ]);
    }

    function scanCartGetOrCreateAjax()
    {
        $shopId = (int) $this->request->getPost('labId');
        $userId = (int) $this->request->getPost('loggedUserId');
        $cartId = (int) $this->request->getPost('cartId');
        $forceNew = (int) $this->request->getPost('forceNew') === 1;
        if ($shopId < 1 || $userId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Shop / user required']);
        }
        $scanCart = new ScanCartModal();
        if ($cartId > 0) {
            $cart = $scanCart->getCartById($cartId);
            if (!$cart || (int) $cart->shop_id !== $shopId || ($cart->status ?? '') !== 'open') {
                return $this->response->setJSON(['status' => 404, 'msg' => 'Cart not found or closed']);
            }
        } elseif ($forceNew) {
            $cart = $scanCart->createOpenCart($shopId, $userId);
        } else {
            $cart = $scanCart->getOrCreateOpenCart($shopId, $userId);
        }
        if (!$cart || empty($cart->cart_id)) {
            return $this->response->setJSON(['status' => 500, 'msg' => 'Unable to create cart']);
        }
        $groups = $scanCart->getCartGroupedByItem((int) $cart->cart_id);
        $rolls = $scanCart->getCartRolls((int) $cart->cart_id);
        return $this->response->setJSON([
            'status' => 200,
            'cart' => $cart,
            'groups' => $groups,
            'rolls' => $rolls,
            'pcs' => count($rolls),
        ]);
    }

    function scanCartAddRollAjax()
    {
        $cartId = (int) $this->request->getPost('cartId');
        $shopId = (int) $this->request->getPost('labId');
        $rollNo = trim((string) $this->request->getPost('rollNo'));
        if ($cartId < 1 || $shopId < 1 || $rollNo === '') {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Cart, shop and roll no required']);
        }
        $scanCart = new ScanCartModal();
        $result = $scanCart->addRollToCart($cartId, $rollNo, $shopId);
        if (($result['status'] ?? 500) === 200) {
            $result['groups'] = $scanCart->getCartGroupedByItem($cartId);
            $result['rolls'] = $scanCart->getCartRolls($cartId);
            $result['pcs'] = count($result['rolls']);
        }
        return $this->response->setJSON($result);
    }

    function scanCartRemoveRollAjax()
    {
        $cartId = (int) $this->request->getPost('cartId');
        $rollId = (int) $this->request->getPost('rollId');
        if ($cartId < 1 || $rollId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Cart and roll required']);
        }
        $scanCart = new ScanCartModal();
        $result = $scanCart->removeRollFromCart($cartId, $rollId);
        if (($result['status'] ?? 500) === 200) {
            $result['groups'] = $scanCart->getCartGroupedByItem($cartId);
            $result['rolls'] = $scanCart->getCartRolls($cartId);
            $result['pcs'] = count($result['rolls']);
        }
        return $this->response->setJSON($result);
    }

    function scanCartUpdateHeaderAjax()
    {
        $cartId = (int) $this->request->getPost('cartId');
        if ($cartId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Cart required']);
        }
        $header = [
            'profo_tnx_type' => $this->request->getPost('profo_tnx_type'),
            'profo_date' => $this->request->getPost('profo_date'),
            'profo_ref_doc' => $this->request->getPost('profo_ref_doc'),
            'profo_ref_date' => $this->request->getPost('profo_ref_date'),
            'profo_supplier' => $this->request->getPost('profo_supplier'),
            'profo_delivery' => $this->request->getPost('profo_delivery'),
            'profo_agent' => $this->request->getPost('profo_agent'),
            'profo_pay_term' => $this->request->getPost('profo_pay_term'),
            'profo_term_days' => $this->request->getPost('profo_term_days'),
            'profo_trans_on' => $this->request->getPost('profo_trans_on'),
            'profo_trans_by' => $this->request->getPost('profo_trans_by'),
            'profo_trans_mode' => $this->request->getPost('profo_trans_mode'),
            'profo_remark' => $this->request->getPost('profo_remark'),
            'profo_discount_per' => $this->request->getPost('profo_discount_per'),
            'profo_discount_amt' => $this->request->getPost('profo_discount_amt'),
            'profo_gst_per' => $this->request->getPost('profo_gst_per'),
            'profo_frieght' => $this->request->getPost('profo_frieght'),
            'profo_additional' => $this->request->getPost('profo_additional'),
            'profo_round_status' => $this->request->getPost('profo_round_status'),
        ];
        $scanCart = new ScanCartModal();
        $ok = $scanCart->updateCartHeader($cartId, $header);
        return $this->response->setJSON([
            'status' => $ok ? 200 : 500,
            'msg' => $ok ? 'Header saved' : 'Unable to save header',
            'cart' => $scanCart->getCartById($cartId),
        ]);
    }

    function scanCartConfirmPiAjax()
    {
        $cartId = (int) $this->request->getPost('cartId');
        $userId = (int) $this->request->getPost('loggedUserId');
        if ($cartId < 1 || $userId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Cart / user required']);
        }

        $headerOverrides = [
            'profo_tnx_type' => $this->request->getPost('profo_tnx_type'),
            'profo_date' => $this->request->getPost('profo_date'),
            'profo_ref_doc' => $this->request->getPost('profo_ref_doc'),
            'profo_ref_date' => $this->request->getPost('profo_ref_date'),
            'profo_supplier' => $this->request->getPost('profo_supplier'),
            'profo_delivery' => $this->request->getPost('profo_delivery'),
            'profo_agent' => $this->request->getPost('profo_agent'),
            'profo_pay_term' => $this->request->getPost('profo_pay_term'),
            'profo_term_days' => $this->request->getPost('profo_term_days'),
            'profo_trans_on' => $this->request->getPost('profo_trans_on'),
            'profo_trans_by' => $this->request->getPost('profo_trans_by'),
            'profo_trans_mode' => $this->request->getPost('profo_trans_mode'),
            'profo_remark' => $this->request->getPost('profo_remark'),
        ];
        $trailOverrides = [
            'profo_discount_per' => $this->request->getPost('profo_discount_per'),
            'profo_discount_amt' => $this->request->getPost('profo_discount_amt'),
            'profo_gst_per' => $this->request->getPost('profo_gst_per'),
            'profo_frieght' => $this->request->getPost('profo_frieght'),
            'profo_additional' => $this->request->getPost('profo_additional'),
            'profo_round_status' => $this->request->getPost('profo_round_status'),
        ];

        $ratesRaw = $this->request->getPost('itemRates');
        $ratesByItemId = [];
        if (is_string($ratesRaw) && $ratesRaw !== '') {
            $decoded = json_decode($ratesRaw, true);
            if (is_array($decoded)) {
                foreach ($decoded as $itemId => $rate) {
                    $ratesByItemId[(int) $itemId] = (float) $rate;
                }
            }
        } elseif (is_array($ratesRaw)) {
            foreach ($ratesRaw as $itemId => $rate) {
                $ratesByItemId[(int) $itemId] = (float) $rate;
            }
        }

        $scanCart = new ScanCartModal();
        $result = $scanCart->confirmCartToProforma($cartId, $headerOverrides, $trailOverrides, $ratesByItemId, $userId);
        if (($result['status'] ?? 500) === 200 && !empty($result['proformaId'])) {
            $SalesModal = new SalesModal();
            $result['invoiceData'] = $SalesModal->proformaDataDetail($result['proformaId']);
            $result['itemData'] = $SalesModal->proformaItemDataDetail($result['proformaId']);
            if (empty($result['redirectUrl'])) {
                $result['redirectUrl'] = 'managePerformaInvoice?proId=' . (int) $result['proformaId'];
            }
        }
        return $this->response->setJSON($result);
    }

    function scanCartCancelAjax()
    {
        $cartId = (int) $this->request->getPost('cartId');
        if ($cartId < 1) {
            return $this->response->setJSON(['status' => 400, 'msg' => 'Cart required']);
        }
        $scanCart = new ScanCartModal();
        return $this->response->setJSON($scanCart->cancelCart($cartId));
    }

    // --=============================== Sales Return  ==============================--//
    function mangeSaleReturn()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $SalesModal = new SalesModal();
            $data['tnxData'] = $SalesModal->getTransactionListData([12]);
            $data['shopListData'] = $SalesModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['ledgerListData'] = $SalesModal->getSupplierAndCustomer();
            return view('Transaction/salesReturnNewView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getSalesReturnNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $SalesModal = new SalesModal();
        $lastEntryData = $SalesModal->getLastEntrySalesReturn($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->sri_tnx_inc_no + 1;
            $output['sriNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['sriNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $rollData =  $SalesModal->getLastEntryRollStock($tnxType);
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

    function getMasterDataForSalesReturn()
    {
        $shopId  = $this->request->getPost('shopId');
        $SalesModal = new SalesModal();
        $CommonMasterModal = new CommonMasterModal();
        $output['itemData'] = $SalesModal->getResultWhereData('mst_items', ['item_status' => 1]);
        $output['customerList'] = $SalesModal->getSupplierAndCustomer();
        $output['locationList'] = $CommonMasterModal->getListOfLocation($shopId);
        $output['gstData'] = $SalesModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $output['hsnData'] = $SalesModal->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);
        $output['unitList'] = $SalesModal->getResultWhereData('mst_units', ['uni_status' => 1]);
        return $this->response->setJSON($output);
    }


    function getSupplierBasedProformaInvoiceList()
    {
        $suppId = $this->request->getPost('supplierSelected');
        $JobWorkModal = new SalesModal();
        $output['invoiceList'] = $JobWorkModal->getSupplierSpecificDelevaryChallanList($suppId);
        return $this->response->setJSON($output);
    }


    function getProformaInvoiceBasedDetailsAjax()
    {
        $processChallanId = $this->request->getPost('profoChallanId');
        $JobWorkModal = new SalesModal();
        $output['itemListWithRate'] = $JobWorkModal->getItemSpecificToProfarmaChallan($processChallanId);
        $output['rollSentList'] = $JobWorkModal->getRollSentList($processChallanId);
        $output['rollReceivedList'] = $JobWorkModal->getRollReceivedListForSalesReturn($processChallanId);
        return $this->response->setJSON($output);
    }












































    function getCustomerRollDataAjax()
    {
        $customerId = $this->request->getPost('itemIdSelected');
        $shopId = $this->request->getPost('shopId');
        $SalesModal = new SalesModal();
        $CommonMasterModal = new CommonMasterModal();

        $output['rollList'] = $SalesModal->customerRollList($customerId, $shopId);
        $output['invoiceList'] = $SalesModal->customerInvoiceList($customerId, $shopId);
        $output['invoiceCalList'] = $SalesModal->customerInvoiceCalList($customerId, $shopId);
        $output['locationList'] = $CommonMasterModal->getListOfLocation($shopId);

        $output['gstData'] =  $SalesModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);

        echo json_encode($output);
    }

    function getItemsOnProfoNoAjax()
    {
        $processNo = $this->request->getPost('processNo');
        $SalesModal = new SalesModal();
        $output['rollList'] = $SalesModal->profoRollsList($processNo);
        echo json_encode($output);
    }
    function getCustomerAndSupplierAjax()
    {
        $SalesModal = new SalesModal();
        $output['customerList'] = $SalesModal->getSupplierAndCustomer();
        echo json_encode($output);
    }

    function returnSalesRollsAjax()
    {
        // invoice level data
        $tnxType = $this->request->getPost('sri_tnx_type');

        $invoiceData['sri_tnx_type'] = $this->request->getPost('sri_tnx_type');
        $invoiceData['sri_no'] = $this->request->getPost('sri_no');
        $invoiceData['sri_date'] = $this->request->getPost('sri_date');
        $invoiceData['sri_profo_id'] = $this->request->getPost('sri_pr_no'); // Id of Invoice for which its sent 
        $invoiceData['sri_batch_no'] = $this->request->getPost('sri_batch_no');
        $invoiceData['sri_fold_len'] = $this->request->getPost('sri_fold_len');
        $invoiceData['sri_customer'] = $this->request->getPost('sri_customer');
        $invoiceData['sri_remark'] = $this->request->getPost('sri_remark');
        $invoiceData['sri_ref_doc'] = $this->request->getPost('sri_ref_doc'); //++
        $invoiceData['sri_ref_doc_date'] = $this->request->getPost('sri_ref_doc_date'); //++
        $invoiceData['sri_sendDesign'] = $this->request->getPost('sendDesign'); //++
        $invoiceData['sri_recDesign'] = $this->request->getPost('recDesign'); //++
        $invoiceData['sri_hsn'] = $this->request->getPost('sri_hsn'); //++
        $invoiceData['sri_stock_type'] = $this->request->getPost('sri_stock_type'); //++
        $invoiceData['sri_roll_lump'] = $this->request->getPost('sri_roll_lump'); //++
        $invoiceData['sri_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['sri_shop'] = $this->request->getPost('labId');




        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('sri_customer');
        $rollData['roll_sample'] = $this->request->getPost('roll_sample');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['Sales_roll_rate'] = $this->request->getPost('Sales_roll_rate');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');

        // cal data
        $invoiceCalData['sri_item_total'] = $this->request->getPost('sri_item_total');
        $invoiceCalData['sri_discount_per'] = $this->request->getPost('sri_discount_per');
        $invoiceCalData['sri_discount_amt'] = $this->request->getPost('sri_discount_amt');
        $invoiceCalData['sri_net_total'] = $this->request->getPost('sri_net_total');
        $invoiceCalData['sri_frieght'] = $this->request->getPost('sri_frieght');
        $invoiceCalData['sri_additional'] = $this->request->getPost('sri_additional');
        $invoiceCalData['sri_gst_per'] = $this->request->getPost('sri_gst_per');
        $invoiceCalData['sri_gst_amt'] = $this->request->getPost('sri_gst_amt');
        $invoiceCalData['sri_round_amt'] = $this->request->getPost('sri_round_amt');
        $invoiceCalData['sri_total'] = $this->request->getPost('sri_total');
        // Ensure all required fields are accounted for
        if (empty($invoiceCalData['sri_discount_per'])) {
            $invoiceCalData['sri_discount_per'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_discount_amt'])) {
            $invoiceCalData['sri_discount_amt'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_frieght'])) {
            $invoiceCalData['sri_frieght'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_additional'])) {
            $invoiceCalData['sri_additional'] = 0; // Default to 0 if not provided
        }


        $SalesModal = new SalesModal();
        $isSaved = $SalesModal->SaveReturnSalesRolls($invoiceData, $rollData, $invoiceCalData, $tnxType);

        $tnxsData = [
          
            'ref_table' => 5, // Sales retutn
            'ref_tnx_id' => $isSaved,
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' => $invoiceData['sri_date'],
            'tnx_party' => $invoiceData['sri_customer'],
            'tnx_amount' => $this->request->getPost('crDrAmt'),
            'tnx_against_leg' => 0,
            'tnx_add_by' => $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];

        $SalesModal->saveTableData($tnxsData, 'acc_tnxs_table');

        $crDrData = [
            'cdnt_type' => 90, // 90 for credite note , 91 debite noe 
            'cdnt_against' => 6, // 6 for sales return
            'cdnt_ledger' =>  $this->request->getPost('sri_customer'),
            'cdnt_invoice_id' => $isSaved,
            'cdnt_date' => $this->request->getPost('sri_date'),
            'cdnt_amount' => $this->request->getPost('crDrAmt'),
            'cdnt_narration' => $this->request->getPost('narration'),
            'cdnt_created_by' => $this->request->getPost('loggedUserId'),
            'cdnt_shop' => $this->request->getPost('labId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];

        $AccountModal = new AccountModal();
        if ($isSaved) {
            $AccountModal->saveTableData($crDrData, 'credit_debit_note_table');
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are Return';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }

    function getListOfSalesReturnRollAjax()
    {

        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $SalesModal = new SalesModal();
        $data['SalesReturnList'] = $SalesModal->getListOfReturnRollEntries($listLimit, $labId); // T


        return $this->response->setJSON($data);
    }

    function getSalesReturnRollsDetailsAjax()
    {
        $sriId = $this->request->getPost('sriId');
        $SalesModal = new SalesModal();
        $output['rollData'] = $SalesModal->getSalesReturnRolls($sriId);
        $output['salesReturnData'] = $SalesModal->getSalesReturnInvoice($sriId);
        $profoId = $output['salesReturnData']->sri_profo_id;
        $output['itemListWithRate'] = $SalesModal->getItemSpecificToProfarmaChallan($profoId);
        $output['rollSentList'] = $SalesModal->getRollSentList($profoId);
        $output['rollReceivedList'] = $SalesModal->getRollReceivedListForEdit($profoId, $sriId);
        $output['crdrData'] = $SalesModal->getRowTableData('credit_debit_note_table', ['cdnt_invoice_id' => 6, 'cdnt_invoice_id'    => $sriId]);

        $output['status'] = 200;
        return $this->response->setJSON($output);
    }

    function deleteReturnSalesAjax()
    {
        $sriId = $this->request->getPost('sriId');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new SalesModal();
        $data['status'] = 200;
        $data['msg'] = 'Sales Return  Deleted';
       $rolls =  $SalesModal->deleteReturnSales($sriId);
        $SalesModal->deleteDataWithWhere('credit_debit_note_table', ['cdnt_invoice_id' => 6, 'cdnt_invoice_id' => $sriId]);
        $SalesModal->deleteDataWithWhere('acc_tnxs_table', ['ref_table' => 5, 'ref_tnx_id' => $sriId]);
        $data['SalesReturnList'] = $SalesModal->getListOfReturnRollEntries($listLimit, $shopId);
        return $this->response->setJSON($data);
    }
    function updateSalesReturnDataAjax()
    {
        $sriId = $this->request->getPost('sriId');
        $tnxType = $this->request->getPost('sri_tnx_type');

        $invoiceData['sri_tnx_type'] = $this->request->getPost('sri_tnx_type');
        $invoiceData['sri_no'] = $this->request->getPost('sri_no');
        $invoiceData['sri_date'] = $this->request->getPost('sri_date');
        $invoiceData['sri_profo_id'] = $this->request->getPost('sri_pr_no'); // Id of Invoice for which its sent 
        $invoiceData['sri_batch_no'] = $this->request->getPost('sri_batch_no');
        $invoiceData['sri_fold_len'] = $this->request->getPost('sri_fold_len');
        $invoiceData['sri_customer'] = $this->request->getPost('sri_customer');
        $invoiceData['sri_remark'] = $this->request->getPost('sri_remark');
        $invoiceData['sri_ref_doc'] = $this->request->getPost('sri_ref_doc'); //++
        $invoiceData['sri_ref_doc_date'] = $this->request->getPost('sri_ref_doc_date'); //++
        $invoiceData['sri_sendDesign'] = $this->request->getPost('sendDesign'); //++
        $invoiceData['sri_recDesign'] = $this->request->getPost('recDesign'); //++
        $invoiceData['sri_hsn'] = $this->request->getPost('sri_hsn'); //++
        $invoiceData['sri_stock_type'] = $this->request->getPost('sri_stock_type'); //++
        $invoiceData['sri_roll_lump'] = $this->request->getPost('sri_roll_lump'); //++
        $invoiceData['sri_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['sri_shop'] = $this->request->getPost('labId');

        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('sri_customer');
        $rollData['roll_sample'] = $this->request->getPost('roll_sample');
        $rollData['roll_id'] = $this->request->getPost('roll_id');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['Sales_roll_rate'] = $this->request->getPost('Sales_roll_rate');

        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');

        // cal data
        $invoiceCalData['sri_item_total'] = $this->request->getPost('sri_item_total');
        $invoiceCalData['sri_discount_per'] = $this->request->getPost('sri_discount_per');
        $invoiceCalData['sri_discount_amt'] = $this->request->getPost('sri_discount_amt');
        $invoiceCalData['sri_net_total'] = $this->request->getPost('sri_net_total');
        $invoiceCalData['sri_frieght'] = $this->request->getPost('sri_frieght');
        $invoiceCalData['sri_additional'] = $this->request->getPost('sri_additional');
        $invoiceCalData['sri_gst_per'] = $this->request->getPost('sri_gst_per');
        $invoiceCalData['sri_gst_amt'] = $this->request->getPost('sri_gst_amt');
        $invoiceCalData['sri_round_amt'] = $this->request->getPost('sri_round_amt');
        $invoiceCalData['sri_total'] = $this->request->getPost('sri_total');
        // Ensure all required fields are accounted for
        if (empty($invoiceCalData['sri_discount_per'])) {
            $invoiceCalData['sri_discount_per'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_discount_amt'])) {
            $invoiceCalData['sri_discount_amt'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_frieght'])) {
            $invoiceCalData['sri_frieght'] = 0; // Default to 0 if not provided
        }
        if (empty($invoiceCalData['sri_additional'])) {
            $invoiceCalData['sri_additional'] = 0; // Default to 0 if not provided
        }


        $crDrData = [
            'cdnt_type' => 90, // 90 for credite note , 91 debite noe 
            'cdnt_against' => 6, // 6 for sales return
            'cdnt_ledger' =>  $this->request->getPost('sri_customer'),
            'cdnt_invoice_id' => $sriId,
            'cdnt_date' => $this->request->getPost('sri_date'),
            'cdnt_amount' => $this->request->getPost('crDrAmt'),
            'cdnt_narration' => $this->request->getPost('narration'),
            'cdnt_created_by' => $this->request->getPost('loggedUserId'),
            'cdnt_shop' => $this->request->getPost('labId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];
        $tnxsData = [
            'ref_table' => 5, // Sales return
            'ref_tnx_id' => $sriId,
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' => $invoiceData['sri_date'],
            'tnx_party' => $invoiceData['sri_customer'],
            'tnx_amount' => $this->request->getPost('crDrAmt'),
            'tnx_against_leg' => 0,
            'tnx_add_by' => $this->request->getPost('loggedUserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];
        $SalesModal = new SalesModal();
        $isSaved = $SalesModal->updateSalesReturnRolls($sriId, $invoiceData, $rollData, $invoiceCalData, $tnxType);
        if (!empty($isSaved)) {
            $SalesModal->updateTableData('acc_tnxs_table', [
                'ref_table' => 5,
                'ref_tnx_id' => $sriId
            ], $tnxsData);
            $SalesModal->updateTableData('credit_debit_note_table', [
                'cdnt_against' => 6,
                'cdnt_invoice_id' => $sriId
            ], $crDrData,);
            $outPut['status'] = 200;
            $outPut['mapTempData'] = $isSaved;
            $outPut['msg'] = 'Rolls are Return';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }


    function quotationMail()
    {
        helper('filesystem');
        $poId = $this->request->getVar('poId');
        $date = $this->request->getVar('date');
        $userId = $this->request->getVar('userId');

        $PurchaseModal = new SalesModal();
        $CompData = $PurchaseModal->getRowTableData('mst_company', ['compid' => 1]);


        $tempPdfPath = $this->quotationPdfPrint($poId);

        $supplier =  $PurchaseModal->getRowTableData('quot_invoice_level', ['qoui_id' => $poId]);
        $supplierData =  $PurchaseModal->getRowTableData('tbl_led_contact', ['tlc_led_id' => $supplier->qoui_supplier]);
        $supplierName = $PurchaseModal->getRowTableData('tbl_ledger', ['leg_id' => $supplier->qoui_supplier])->ledger_name;
        $test_mail =  $supplierData->tlc_email;

        $mailData = $PurchaseModal->getTableData('config_mail', ['mailId' => '1']);

        $test_mail_body = <<<EOD
        Dear  {$supplierName},

        Please find attached the quotation for the requested fabrics. We have included all the necessary details regarding the fabric specifications, quantities, and pricing.

        If you have any questions or need further information, please do not hesitate to contact us.

        Thank you for your cooperation.

        Best regards,
        {$CompData->comp_name}
        EOD;
        $emailLogData = [
            'mail_send_to_email' => $test_mail,
            'mail_subject' => 'Quotation',
            'mail_body' => $test_mail_body,
            'mail_inv_type' => 2, // Quotation
            'mail_send_to' => $supplier->qoui_supplier,
            'mail_send_by' => $userId,
            'mail_inv_no' => $supplier->qoui_quot_no,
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
        $email->setSubject('Quotation');
        $email->setMessage($test_mail_body);
        $email->attach($tempPdfPath, 'attachment', 'Quotation_' . $supplier->qoui_quot_no . '.pdf', 'application/pdf');

        if ($email->send()) {
            $PurchaseModal->saveTableData($emailLogData, 'mail_log_tbl');
            $output = ['status' => 200, 'msg' => 'Email sent successfully'];
        } else {
            $output = ['status' => 500, 'msg' => 'Failed to send email'];
        }

        return $this->response->setJSON($output);
    }

    function proformaInvoiceMail()
    {
        helper('filesystem');
        $profoId = $this->request->getVar('profoId');
        $date = $this->request->getVar('date');
        $userId = $this->request->getVar('userId');

        $SalesModal = new SalesModal();
        $CompData = $SalesModal->getRowTableData('mst_company', ['compid' => 1]);
        $tempPdfPath = $this->proformaPdfPrint($profoId);
        $proforma = $SalesModal->getRowTableData('proforma_invoice_level', ['profo_id' => $profoId]);
        $supplierData = $SalesModal->getRowTableData('tbl_led_contact', ['tlc_led_id' => $proforma->profo_supplier]);
        $supplierName = $SalesModal->getRowTableData('tbl_ledger', ['leg_id' => $proforma->profo_supplier])->ledger_name;
        $recipient_email = $supplierData->tlc_email;

        $mailData = $SalesModal->getTableData('config_mail', ['mailId' => '1']);
        $mail_body = <<<EOD
        Dear  {$supplierName},

        Please find attached the Proforma Invoice for the requested fabrics. We have included all the necessary details regarding the fabric specifications, quantities, and pricing.

        If you have any questions or need further information, please do not hesitate to contact us.

        Thank you for your cooperation.

        Best regards,
        {$CompData->comp_name}
        EOD;

        $emailLogData = [
            'mail_subject' => 'Proforma Invoice',
            'mail_inv_type' => 3,
            'mail_send_to_email' => $recipient_email,
            'mail_body' => $mail_body,
            'mail_send_to' => $proforma->profo_supplier,
            'mail_send_by' => $userId,
            'mail_inv_no' => $proforma->profo_no,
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
        $email->setTo($recipient_email);
        $email->setSubject('Proforma Invoice');
        $email->setMessage($mail_body);
        $email->attach($tempPdfPath, 'attachment', 'Proforma_Invoice' . $proforma->profo_no . '.pdf', 'application/pdf');

        if ($email->send()) {
            $SalesModal->saveTableData($emailLogData, 'mail_log_tbl');
            $output = ['status' => 200, 'msg' => 'Email sent successfully'];
        } else {
            $output = ['status' => 500, 'msg' => 'Failed to send email'];
        }

        return $this->response->setJSON($output);
    }

    function dcMail()
    {
        helper('filesystem');

        $dcId = $this->request->getVar('dcId');
        $date = $this->request->getVar('date');
        $userId = $this->request->getVar('userId');


        $SalesModal = new SalesModal();
        $CompData = $SalesModal->getRowTableData('mst_company', ['compid' => 1]);

        $tempPdfPath = $this->deliveryChallahPdfPrint($dcId);

        $deliveryChallan = $SalesModal->getRowTableData('delivery_challan_invoice', ['dci_id' => $dcId]);
        $proforma = $SalesModal->getRowTableData('proforma_invoice_level', ['profo_id' => $deliveryChallan->dci_profo_id]);
        $supplierData = $SalesModal->getRowTableData('tbl_led_contact', ['tlc_led_id' => $proforma->profo_supplier]);
        $supplierNameData = $SalesModal->getRowTableData('tbl_ledger', ['leg_id' => $proforma->profo_supplier]);
        $supplierName = $supplierNameData->leg_name;
        $recipient_email = $supplierData->tlc_email;
        $mailData = $SalesModal->getTableData('config_mail', ['mailId' => '1']);
        $mail_body = <<<EOD
        Dear  {$supplierName},

        Please find the attached delivery challan for the items we discussed.

        The document includes all necessary details such as item descriptions, quantities, and delivery dates.

        Kindly review the attached file and confirm receipt.

        Best regards,
        {$CompData->comp_name}
        EOD;
        // Log the email details in the database
        $emailLogData = [
            'mail_send_to_email' => $recipient_email,
            'mail_subject' => 'Delivery Challan',
            'mail_body' => $mail_body,
            'mail_inv_type' => 4,
            'mail_send_to' => $proforma->profo_supplier,
            'mail_send_by' => $userId,
            'mail_inv_no' => $deliveryChallan->dci_challan_no,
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
        $email->setTo($recipient_email);
        $email->setSubject('Delivery Challan');
        $email->setMessage($mail_body);
        $email->attach($tempPdfPath, 'attachment', 'Delivery_Challan_' . $deliveryChallan->dci_challan_no . '.pdf', 'application/pdf');

        if ($email->send()) {
            $SalesModal->saveTableData($emailLogData, 'mail_log_tbl');
            $output = ['status' => 200, 'msg' => 'Email sent successfully'];
        } else {
            $output = ['status' => 500, 'msg' => 'Failed to send email'];
        }

        return $this->response->setJSON($output);
    }
}
