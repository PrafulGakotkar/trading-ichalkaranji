<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\AccountModal;
use App\Models\Master\CommonMasterModal;


class AccountsController extends BaseController
{

    function purchaseSettlement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['tnxData'] = $AccountModal->getTransactionListData([13]);
            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
            $data['processListData'] = $AccountModal->getResultWhereData('mst_process', ['process_status' => 1]);

            return view('Accounts/purchaseSettlementView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function purchaseListToSettleAjax()
    {

        $shopId  = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['purchaseInvoiceList'] = $AccountModal->purchaseListToSettle($shopId);
        $data['accountsLedgerList'] = $AccountModal->accountsLedger();
        return $this->response->setJSON($data);
    }



    function savePurchasePaymentAjax()
    {

        // invoice level data

        $accMapData['amap_tnx_tbl_id'] = $this->request->getPost('amap_tnx_tbl_id');
        $accMapData['amap_tnx_amount'] = $this->request->getPost('amap_tnx_amount');
        $accMapData['amap_table_id'] = 1; // for purchase

        $accTransData['invoice_balance'] = $this->request->getPost('invoice_balance');
        $accTransData['acc_tnx_to'] = $this->request->getPost('supplier');
        $accTransData['acc_tnx_paid_by'] = $this->request->getPost('loggedUserId');
        $accTransData['acc_tnx_shop'] = $this->request->getPost('labId');

        $accTransData['acc_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accTransData['acc_tnx_date'] = $this->request->getPost('acc_tnx_date[]');
        $accTransData['acc_tnx_narration'] = $this->request->getPost('acc_tnx_narration[]');
        $accTransData['acc_tnx_from'] = $this->request->getPost('acc_tnx_from[]');
        $accTransData['acc_tnx_id'] = $this->request->getPost('acc_tnx_id[]');

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->savePurchasePayment($accTransData, $accMapData);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Payment Added';
            $outPut['purchaseInvoiceList'] = $AccountModal->purchaseListToSettle($accTransData['acc_tnx_shop']);
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }
    function savePurchaseBulkPaymentAjax()
    {

        // invoice level data

        $accMapData['amap_tnx_tbl_id'] = $this->request->getPost('amap_tnx_tbl_id[]');
        $accMapData['amap_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accMapData['amap_table_id'] = 1; // for purchase

        $accTransData['acc_tnx_date'] = $this->request->getPost('acc_tnx_date');
        $accTransData['acc_tnx_to'] = $this->request->getPost('acc_tnx_to');
        $accTransData['acc_tnx_shop'] = $this->request->getPost('labId');
        $accTransData['acc_tnx_paid_by'] = $this->request->getPost('loggedUserId');
        $accTransData['acc_tnx_from'] = $this->request->getPost('acc_tnx_from');

        $accTransData['invoice_balance'] = $this->request->getPost('invoice_balance[]');

        $accTransData['acc_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accTransData['acc_tnx_narration'] = $this->request->getPost('acc_tnx_narration');
        $accTransData['acc_tnx_id'] = $this->request->getPost('acc_tnx_id[]');

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->savePurchaseBulkPayment($accTransData, $accMapData);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Payment Added';
            $outPut['purchaseInvoiceList'] = $AccountModal->purchaseListToSettle($accTransData['acc_tnx_shop']);
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }



    function paymentPaidAgainstInvoiceAjax()
    {

        $inwId  = $this->request->getPost('inwId');
        $AccountModal = new AccountModal();
        $data['paymentPaidAgainstInvoice'] = $AccountModal->paymentPaidAgainstInvoice($inwId);
        return $this->response->setJSON($data);
    }


    function purchasePaymentSettledListAjax()
    {

        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['purchasePaymentSettledList'] = $AccountModal->purchasePaymentSettledList($shopId, $listLimit, $startDate, $endDate);
        return $this->response->setJSON($data);
    }
    function getBulkPaySupplierListAjax()
    {
        $supplier = $this->request->getPost('tnx_suppler');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['getBulkPaySupplierList'] = $AccountModal->getBulkPaySupplierList($shopId, $supplier); // This function will save the PO data
        return $this->response->setJSON($data);
    }



    //  sales =====================================================================================



    function salesSettlement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['tnxData'] = $AccountModal->getTransactionListData([13]);
            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
            $data['processListData'] = $AccountModal->getResultWhereData('mst_process', ['process_status' => 1]);

            return view('Accounts/salesSettlementView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function salesListToSettleAjax()
    {

        $shopId  = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['salesInvoiceList'] = $AccountModal->salesListToSettle($shopId);
        $data['accountsLedgerList'] = $AccountModal->accountsLedger();

        return $this->response->setJSON($data);
    }



    function saveSalesPaymentAjax()
    {

        // invoice level data

        $accMapData['amap_tnx_tbl_id'] = $this->request->getPost('amap_tnx_tbl_id');
        $accMapData['amap_tnx_amount'] = $this->request->getPost('amap_tnx_amount');
        $accMapData['amap_table_id'] = 2; // for sales

        $accTransData['invoice_balance'] = $this->request->getPost('invoice_balance');
        $accTransData['acc_tnx_to'] = $this->request->getPost('supplier');
        $accTransData['acc_tnx_paid_by'] = $this->request->getPost('loggedUserId');
        $accTransData['acc_tnx_shop'] = $this->request->getPost('labId');

        $accTransData['acc_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accTransData['acc_tnx_date'] = $this->request->getPost('acc_tnx_date[]');
        $accTransData['acc_tnx_narration'] = $this->request->getPost('acc_tnx_narration[]');
        $accTransData['acc_tnx_from'] = $this->request->getPost('acc_tnx_from[]');
        $accTransData['acc_tnx_id'] = $this->request->getPost('acc_tnx_id[]');

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveSalesPayment($accTransData, $accMapData);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Payment Added';
            $outPut['salesInvoiceList'] = $AccountModal->salesListToSettle($accTransData['acc_tnx_shop']);
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }
    function saveSalesBulkPaymentAjax()
    {

        // invoice level data

        $accMapData['amap_tnx_tbl_id'] = $this->request->getPost('amap_tnx_tbl_id[]');
        $accMapData['amap_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accMapData['amap_table_id'] = 2; // for sales

        $accTransData['acc_tnx_date'] = $this->request->getPost('acc_tnx_date');
        $accTransData['acc_tnx_to'] = $this->request->getPost('acc_tnx_to');
        $accTransData['acc_tnx_shop'] = $this->request->getPost('labId');
        $accTransData['acc_tnx_paid_by'] = $this->request->getPost('loggedUserId');
        $accTransData['acc_tnx_from'] = $this->request->getPost('acc_tnx_from');

        $accTransData['invoice_balance'] = $this->request->getPost('invoice_balance[]');

        $accTransData['acc_tnx_amount'] = $this->request->getPost('acc_tnx_amount[]');
        $accTransData['acc_tnx_narration'] = $this->request->getPost('acc_tnx_narration');
        $accTransData['acc_tnx_id'] = $this->request->getPost('acc_tnx_id[]');

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveSalesBulkPayment($accTransData, $accMapData);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Payment Added';
            $outPut['salesInvoiceList'] = $AccountModal->salesListToSettle($accTransData['acc_tnx_shop']);
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }



    function paymentPaidAgainstSalesInvoiceAjax()
    {

        $profoId  = $this->request->getPost('profoId');
        $AccountModal = new AccountModal();
        $data['paymentPaidAgainstSalesInvoice'] = $AccountModal->paymentPaidAgainstSalesInvoice($profoId);
        return $this->response->setJSON($data);
    }


    function salesPaymentSettledListAjax()
    {
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['salesPaymentSettledList'] = $AccountModal->salesPaymentSettledList($shopId, $listLimit, $startDate, $endDate);
        return $this->response->setJSON($data);
    }
    function getBulkPaySupplierListSalesAjax()
    {
        $supplier = $this->request->getPost('tnx_suppler');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['getBulkPaySupplierListSales'] = $AccountModal->getBulkPaySupplierListSales($shopId, $supplier); // This function will save the PO data
        return $this->response->setJSON($data);
    }






    //  debate credits =====================================================================================



    function debitNote()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
            $data['noteType'] = $AccountModal->getResultWhereData('tbl_ledger', ['leg_type' => '12', 'leg_status' => 1]);
            $data['processListData'] = $AccountModal->getResultWhereData('mst_process', ['process_status' => 1]);
            return view('Accounts/debitNoteView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getNoteTransactionAjax()
    {
        $noteType = $this->request->getPost('noteType');
        $AccountModal = new AccountModal();
        $data['tnxData'] = $AccountModal->getTransactionFormatList($noteType);

        return $this->response->setJSON($data);
    }


    function crDrNoAjax()
    {
        $tnxID = $this->request->getPost('tnxType');
        $AccountModal = new AccountModal();
        $lastEntryData = $AccountModal->getLastEntryCrDr($tnxID);
        $tnxData =  $AccountModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxID]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->cdnt_inc_no + 1;
            $output['crDrNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['crDrNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($output);
    }

    function purchaseInvoiceNoAjax()
    {
        $ledger = $this->request->getPost('ledger');
        $shopId = $this->request->getPost('shopId');
        $noteAgainst = $this->request->getPost('noteAgainst');
        $AccountModal = new AccountModal();
        if ($noteAgainst == 2) {
            $output['invoiceNoList'] = $AccountModal->purchaseInvoiceSetalList($ledger, $shopId);
            $output['noteAgainst'] = $noteAgainst;
        } else if ($noteAgainst == 3) {
            $output['invoiceNoList'] = $AccountModal->salesInvoiceSetalList($ledger, $shopId);
            $output['noteAgainst'] = $noteAgainst;
        } else if ($noteAgainst == 4) {
            $output['invoiceNoList'] = $AccountModal->processInvoiceList($ledger, $shopId);
            $output['noteAgainst'] = $noteAgainst;
        }
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }


    function saveNoteAjax()
    {
        $debitNoteData = [
            'cdnt_tnx_id' => $this->request->getPost('tnxType'),
            'cdnt_type' => $this->request->getPost('noteType'),
            'cdnt_against' => $this->request->getPost('noteAgainst'),
            'cdnt_ledger' => $this->request->getPost('ledgerList'),
            'cdnt_invoice_id' => $this->request->getPost('invoiceList'),
            'cdnt_date' => $this->request->getPost('date'),
            'cdnt_amount' => $this->request->getPost('amount'),
            'cdnt_narration' => $this->request->getPost('Narration'),
            'cdnt_created_by' => $this->request->getPost('UserId'),
            'cdnt_shop' => $this->request->getPost('ShopId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveNote($debitNoteData);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Note Added';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }

    function getListOfNotesAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['noteList'] = $AccountModal->getListOfNotes($listLimit, $shopId);
        return $this->response->setJSON($data);
    }
    function getPreviesnoteAjax()
    {
        $noteAgainst = $this->request->getPost('noteAgainst');
        $invoiceId = $this->request->getPost('invoiceId');
        $noteType = $this->request->getPost('noteType');

        $AccountModal = new AccountModal();
        $data['previousNote'] = $AccountModal->getListOfNotesOnInvoice($invoiceId, $noteAgainst, $noteType);

        if (!empty($data['previousNote'])) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Previous note data loaded successfully.';
            $outPut['data'] = $data['previousNote'];
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'No data found for the given note ID.';
        }

        return $this->response->setJSON($outPut);
    }
    function updateNoteAjax()
    {
        $cdnt_id = $this->request->getPost('cdnt_id');
        $debitNoteData = [
            'cdnt_date' => $this->request->getPost('date'),
            'cdnt_amount' => $this->request->getPost('amount'),
            'cdnt_narration' => $this->request->getPost('Narration'),
            'cdnt_created_by' => $this->request->getPost('UserId'),
            'cdnt_shop' => $this->request->getPost('ShopId'),
            'cdnt_time_stamp' => date('Y-m-d H:i:s'),
        ];
        $AccountModal = new AccountModal();
        $AccountModal->updateTableData('credit_debit_note_table', ['cdnt_id' => $cdnt_id], $debitNoteData);

        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Updated';


        return $this->response->setJSON($outPut);
    }

    function deleteNoteAjax()
    {
        $cdnt_id = $this->request->getPost('cdnt_id');
        $AccountModal = new AccountModal();
        $isDeleted = $AccountModal->deleteDataWithWhere('credit_debit_note_table', ['cdnt_id' => $cdnt_id]);
        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Deleted';
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $outPut['noteList'] = $AccountModal->getListOfNotes($listLimit, $shopId);

        return $this->response->setJSON($outPut);
    }

    // notes sttlement =====================================================================================



    function notesSettlement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
            $data['noteType'] = $AccountModal->getResultWhereData('tbl_ledger', ['leg_type' => '12', 'leg_status' => 1]);
            $data['processListData'] = $AccountModal->getResultWhereData('mst_process', ['process_status' => 1]);

            return view('Accounts/notesSettlementView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function crDrNoteListAjax()
    {
        // `credit_debit_note_table`(`cdnt_id`, `cdnt_type`, `cdnt_against`, `cdnt_invoice_id`,
        //  `cdnt_ledger`, `cdnt_date`, `cdnt_narration`, `cdnt_created_by`, `cdnt_shop`, `cdnt_time_stamp`)

        $ledger = $this->request->getPost('ledger');
        $shopId = $this->request->getPost('shopId');
        $noteType = $this->request->getPost('noteType');
        $AccountModal = new AccountModal();
        $data['noteList'] = $AccountModal->getNotesList($ledger, $shopId, $noteType);
        if ($noteType == 91) {
            $data['invoiceData'] = $AccountModal->purchaseInvoiceList($ledger, $shopId);
        } else if ($noteType == 90) {
            $data['invoiceData'] = $AccountModal->salesInvoiceList($ledger, $shopId);
        } else if ($noteType == 91) {
            $data['invoiceData'] = $AccountModal->processInvoiceList($ledger, $shopId);
        }
        $data['voucherList'] = $AccountModal->getVoucherList($ledger, $shopId);
        return json_encode($data);
    }

    function saveNoteSettlementAjax()
    {

        // `cr_dr_settelment_mapping`(`cdsm_id`, `cdnote_id`,
        //  `reftbl`, `refinvId`, `amount`, `date`, `selteld_by`) 

        $debitNoteData = [
            'reftbl' => $this->request->getPost('against'),
            'refinvId' => $this->request->getPost('invoiceId'),
            'cdnote_id' => $this->request->getPost('noteList'),
            'date' => $this->request->getPost('date'),
            'amount' => $this->request->getPost('amount'),
            'selteld_by' => $this->request->getPost('UserId'),
        ];
        $isSettled = $this->request->getPost('isSettled');
        $noteType = $this->request->getPost('noteType');
        $tableId = $this->request->getPost('against');
        $invoiceId = $this->request->getPost('invoiceId');
        $invoiceAmount = 0;
        $tnxType = $noteType == 91 ? 0 : 1;

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveTableData($debitNoteData, 'cr_dr_settelment_mapping');

        if ($isSettled == 'true' &&  $isSaved) {
            $AccountModal->updateTableData('credit_debit_note_table', ['cdnt_id' => $this->request->getPost('noteList')], ['cdnt_status' => 0]);
            $crdrData = $AccountModal->getRowTableData('credit_debit_note_table', ['cdnt_id' => $this->request->getPost('noteList')]);
            if ($crdrData->cdnt_against != 0) {
                $tableType = $crdrData->cdnt_against - 1;
                $invoiceId = $crdrData->cdnt_invoice_id;
                // $amap_tnx_id = $AccountModal->getRowTableData('amap_table_id', ['amap_table_id' => $tableType ,'amap_tnx_tbl_id'=>$invoiceId])->amap_tnx_id;
                // $AccountModal->updateTableData('acc_tnx_table', ['amap_tnx_id' => $amap_tnx_id], ['acc_tnx_status' => 2]);

                $paymentDataToUpdate = [
                    'acc_tnx_amount' =>  $this->request->getPost('amount'),
                    'acc_tnx_date' => $this->request->getPost('date'),
                    'acc_tnx_narration' => $crdrData->cdnt_crdr_no,
                    'acc_tnx_from' =>  1,
                    'acc_tnx_type' => $tnxType,
                    'acc_tnx_status' =>  2,
                    'acc_tnx_to' =>  $this->request->getPost('ledgerList'),
                    'acc_tnx_shop' => $this->request->getPost('labId'),
                    'acc_tnx_paid_by' =>  $this->request->getPost('UserId'),
                    'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),
        
                ];
                $acc_tnx_id = $AccountModal->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
                $PaymentMappingData = [
                    'amap_tnx_id' => $acc_tnx_id,
                    'amap_tnx_tbl_id' => $invoiceId,
                    'amap_table_id' =>$tableType,
                    'amap_tnx_amount' => $this->request->getPost('amount')
                ];
                $AccountModal->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');
            }
        }





       
        $crdrNo = $AccountModal->getRowTableData('credit_debit_note_table', ['cdnt_id' => $this->request->getPost('noteList')])->cdnt_crdr_no;

        $totalRecAmt =  $AccountModal->totalRecAmt($invoiceId, $tableId - 1)->totalRecAmount ?? 0;

        if ($tableId == 2) {
            $invoiceAmount = $AccountModal->getRowTableData('inward_invoice_level_trail', ['inw_id' => $invoiceId])->inw_total;
        } else if ($tableId == 3) {
            $invoiceAmount = $AccountModal->getRowTableData('proforma_invoice_level_trail', ['profo_id' => $invoiceId])->profo_total;
        }

        $totalAmt = $totalRecAmt + $this->request->getPost('amount');
        $status = $totalAmt == $invoiceAmount ? 2 : 1;
        $paymentDataToUpdate = [
            'acc_tnx_amount' =>  $this->request->getPost('amount'),
            'acc_tnx_date' => $this->request->getPost('date'),
            'acc_tnx_narration' => $crdrNo,
            'acc_tnx_from' =>  1,
            'acc_tnx_type' => $tnxType,
            'acc_tnx_status' =>  $status,
            'acc_tnx_to' =>  $this->request->getPost('ledgerList'),
            'acc_tnx_shop' => $this->request->getPost('labId'),
            'acc_tnx_paid_by' =>  $this->request->getPost('UserId'),
            'acc_tnx_timeStamp' => date('Y-m-d H:i:s'),

        ];
        $acc_tnx_id = $AccountModal->saveTableData($paymentDataToUpdate,  'acc_tnx_table');
        $PaymentMappingData = [
            'amap_tnx_id' => $acc_tnx_id,
            'amap_tnx_tbl_id' => $this->request->getPost('invoiceId'),
            'amap_table_id' => $tableId - 1,
            'amap_tnx_amount' => $this->request->getPost('amount')
        ];
        $AccountModal->saveTableData($PaymentMappingData,  'acc_tnx_table_mappaing');



        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Note settled';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }


    function updateNoteSettlementAjax()
    {
        $cdsm_id = $this->request->getPost('cdsm_id');
        $debitNoteData = [
            'reftbl' => $this->request->getPost('against'),
            'refinvId' => $this->request->getPost('invoiceId'),
            'cdnote_id' => $this->request->getPost('noteList'),
            'date' => $this->request->getPost('date'),
            'amount' => $this->request->getPost('amount'),
            'selteld_by' => $this->request->getPost('UserId'),
        ];
        $isSettled = $this->request->getPost('isSettled');
        $AccountModal = new AccountModal();
        $AccountModal->updateTableData('cr_dr_settelment_mapping', ['cdsm_id' => $cdsm_id], $debitNoteData);

        if ($isSettled == 'true') {
            $AccountModal->updateTableData('credit_debit_note_table', ['cdnt_id' => $this->request->getPost('noteList')], ['cdnt_status' => 0]);
        }
        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Updated';


        return $this->response->setJSON($outPut);
    }
    function getListOfSettledNotesAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['noteList'] = $AccountModal->getListOfSettledNotes($listLimit, $shopId);
        return $this->response->setJSON($data);
    }


    function deleteSettlementAjax()
    {
        $cdsm_id = $this->request->getPost('cdsm_id');
        $SalesModal = new AccountModal();
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $rowData = $SalesModal->getRowTableData('cr_dr_settelment_mapping', ['cdsm_id' => $cdsm_id]);
        $settlementStatus = $SalesModal->getRowTableData('credit_debit_note_table', ['cdnt_id' => $rowData->cdnote_id]);
        if ($settlementStatus->cdnt_status == 0) {
            $data['status'] = 400;
            $data['msg'] = 'Note is already settled, thus can\'t be deleted';
        } else {
            $isDeleted = $SalesModal->deleteDataWithWhere('cr_dr_settelment_mapping', ['cdsm_id' => $cdsm_id]);
            $SalesModal->updateTableData('credit_debit_note_table', ['cdnt_id' => $rowData->cdnote_id], ['cdnt_status' => 1]);
            $data['status'] = 200;
            $data['msg'] = 'Note Deleted';
            $data['noteList'] = $SalesModal->getListOfSettledNotes($listLimit, $shopId);
        }
        return $this->response->setJSON($data);
    }

    #voucher =============================================================

    function voucher()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomerWithBalance();
            $data['accountsLedgerList'] = $AccountModal->accountsLedgerWithBalance();
            $data['tnxData'] = $AccountModal->getTransactionListData([15]);
            return view('Accounts/voucherView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function voucherNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $AccountModal = new AccountModal();
        $lastEntryData = $AccountModal->getLastEntryVoucher($tnxType);
        $tnxData =  $AccountModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->av_tnx_inc_no + 1;
            $output['vouNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['vouNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $output['ledgerListData'] = $AccountModal->getSupplierAndCustomerWithBalance();
        $output['accountsLedgerList'] = $AccountModal->accountsLedgerWithBalance();

        echo json_encode($output);
    }

    function saveVoucherAjax()
    {

       
        $tnxsData  = [
            'ref_table' => 6, //voucher
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' =>  $this->request->getPost('date'),
            'tnx_party' =>$this->request->getPost('acc_tnx_to'),
            'tnx_amount' =>$this->request->getPost('acc_tnx_amount'),
            'tnx_against_leg' => $this->request->getPost('acc_tnx_from'),
            'tnx_add_by' => $this->request->getPost('UserId'),
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
       $shop = $this->request->getPost('ShopId');
       $narration = $this->request->getPost('acc_tnx_narration');

        $transType = $this->request->getPost('tnxType');
        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveVoucher($tnxsData, $transType,$shop,$narration);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Voucher Added';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }
    function getListOfVoucherAjax()
    {

        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['voucherList'] = $AccountModal->listOfVoucher($listLimit, $shopId);
        return $this->response->setJSON($data);
    }


    function updateVoucherAjax()
    {
        $av_id = $this->request->getPost('av_id');
        $tnxsData  = [
            'ref_table' => 6,
            'isMoneyFlow' => 0,
            'inOutType' => 2,
            'tnx_date' =>  $this->request->getPost('date'),
            'tnx_party' => $this->request->getPost('acc_tnx_to'),
            'tnx_amount' => $this->request->getPost('acc_tnx_amount'),
            'tnx_against_leg' => $this->request->getPost('acc_tnx_from'),
            'tnx_add_by' => $this->request->getPost('UserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];
        
        $shop = $this->request->getPost('ShopId');
        $narration = $this->request->getPost('acc_tnx_narration');

        $AccountModal = new AccountModal();
        $AccountModal->updateTableData('acc_tnxs_table', [ 'ref_table' => 6, 'ref_tnx_id' =>  $av_id ], $tnxsData);
        $AccountModal->updateTableData('acc_voucher_tbl', ['av_id' => $av_id], ['av_narration' => $narration]);

        $outPut['status'] = 200;
        $outPut['msg'] = 'Voucher Updated';

        return $this->response->setJSON($outPut);
    }

    function deleteVoucher()
    {
        $av_id = $this->request->getPost('av_id');
        $AccountModal = new AccountModal();
        $AccountModal->deleteDataWithWhere('acc_tnxs_table', [ 'ref_table' => 6, 'ref_tnx_id' =>  $av_id ]);
        $AccountModal->deleteDataWithWhere('acc_voucher_tbl', [ 'av_id' =>  $av_id ]);

        $outPut['status'] = 200;
        $outPut['msg'] = 'Voucher Deleted';
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $outPut['voucherList'] = $AccountModal->listOfvocher($listLimit, $shopId);

        return $this->response->setJSON($outPut);
    }

    #receipt =============================================================

    function receipt()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomerWithBalance();
            $data['accountsLedgerList'] = $AccountModal->accountsLedgerWithBalance();
            $data['tnxData'] = $AccountModal->getTransactionListData([16]);
            return view('Accounts/receiptView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function receiptNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $AccountModal = new AccountModal();
        $lastEntryData = $AccountModal->getLastEntryReceipt($tnxType);
        $tnxData =  $AccountModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ar_tnx_inc_no + 1;
            $output['vouNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['vouNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $output['ledgerListData'] = $AccountModal->getSupplierAndCustomerWithBalance();
        $output['accountsLedgerList'] = $AccountModal->accountsLedgerWithBalance();

        echo json_encode($output);
    }

    function saveReceiptAjax()
    {

        $tnxsData  = [
            'ref_table' => 7,//recipt
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' =>  $this->request->getPost('date'),
            'tnx_party' =>$this->request->getPost('acc_tnx_to'),
            'tnx_amount' =>$this->request->getPost('acc_tnx_amount'),
            'tnx_against_leg' => $this->request->getPost('acc_tnx_from'),
            'tnx_add_by' => $this->request->getPost('UserId'),
            'tnx_time_stamp' => date('Y-m-s H:i:s')

        ];
        $shop = $this->request->getPost('ShopId');
       $narration = $this->request->getPost('ar_narration');
       $transType = $this->request->getPost('tnxType');

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->saveReceipt($tnxsData, $transType,$shop,$narration);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Receipt Added';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Something Went Wrong.';
        }

        return $this->response->setJSON($outPut);
    }
    function getListOfReceiptAjax()
    {

        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $AccountModal = new AccountModal();
        $data['receiptList'] = $AccountModal->listOfReceipt($listLimit, $shopId);
        return $this->response->setJSON($data);
    }


    function updateReceiptAjax()
    {
        $ar_id = $this->request->getPost('ar_id');
        $tnxsData  = [
            'ref_table' => 7,
            'isMoneyFlow' => 0,
            'inOutType' => 1,
            'tnx_date' =>  $this->request->getPost('date'),
            'tnx_party' => $this->request->getPost('acc_tnx_to'),
            'tnx_amount' => $this->request->getPost('acc_tnx_amount'),
            'tnx_against_leg' => $this->request->getPost('acc_tnx_from'),
            'tnx_add_by' => $this->request->getPost('UserId'),
            'tnx_time_stamp' => date('Y-m-d H:i:s')
        ];
        $narration = $this->request->getPost('acc_tnx_narration');
        $AccountModal = new AccountModal();
        $AccountModal->updateTableData('acc_tnxs_table', [ 'ref_table' => 7, 'ref_tnx_id' =>  $ar_id ], $tnxsData);
        $AccountModal->updateTableData('acc_receipt_tbl', ['ar_id' => $ar_id], ['ar_narration' => $narration]);

        $outPut['status'] = 200;
        $outPut['msg'] = 'Receipt Updated';

        return $this->response->setJSON($outPut);
    }

    function deleteReceipt()
    {
        $ar_id = $this->request->getPost('ar_id');
        $AccountModal = new AccountModal();
        $AccountModal->deleteDataWithWhere('acc_tnxs_table', [ 'ref_table' => 7, 'ref_tnx_id' =>  $ar_id ]);
        $AccountModal->deleteDataWithWhere('acc_receipt_tbl', [ 'ar_id' =>  $ar_id ]);
        $outPut['status'] = 200;
        $outPut['msg'] = 'Receipt Deleted';
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $outPut['receiptList'] = $AccountModal->listOfvocher($listLimit, $shopId);

        return $this->response->setJSON($outPut);
    }


















    function getProcessOutwardRollsDetailsToEditAjax()
    {
        $poil_id = $this->request->getPost('poil_id');
        $AccountModal = new AccountModal();
        $output['invoiceData'] = $AccountModal->getProcessOutwardRollsDetails($poil_id);
        $output['itemData'] = $AccountModal->rollsItemDataDetail($poil_id);
        // $output['openQuotList'] = $AccountModal->getResultWhereData('quot_invoice_level', ['qoui_id' => $output['invoiceData']->profo_ref_quot]);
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
        $AccountModal = new AccountModal();
        // check current status of transfer, if confirmed then give alert that it is confirmed
        $transferData =  $AccountModal->getRowTableData('process_outward_invoice_level', ['poil_id' => $transfer_id]);
        if ($transferData->poil_status >= 1) {
            $data['status'] = 400;
            $data['msg'] = 'Process Outward Invoice Is Already Marked Completed, thus can\'t be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Process Outward Deleted';
            $AccountModal->deleteProcessOutwardRollData($transfer_id);
        }
        $data['transferList'] = $AccountModal->getListProcessOutwardRollsEntry($listLimit, $shopId);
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

        $AccountModal = new AccountModal();
        $isSaved = $AccountModal->updateProcessOutwardRolls($roll_id, $roll_remark, $process, $transType, $transNo, $date, $supplier, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId, $poilID);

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
        $AccountModal = new AccountModal();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $data['tnxData'] = $AccountModal->getTransactionListData([14]);
            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
            return view('Accounts/processGrnView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function processGrnInvoiceNoAjax()
    {

        $tnxType = $this->request->getPost('tnxType');
        $AccountModal = new AccountModal();
        $lastEntryData = $AccountModal->getLastEntryProcessGrn($tnxType);
        $tnxData =  $AccountModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->pg_tnx_inc_no + 1;
            $output['pgNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['pgNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }

        $rollData =  $AccountModal->getLastEntryRollStock($tnxType);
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



    function getProcessGRNCustomerRollDataAjax()
    {
        $customerId = $this->request->getPost('itemIdSelected');
        $shopId = $this->request->getPost('shopId');
        $SalesModal = new AccountModal();
        $CommonMasterModal = new CommonMasterModal();
        $output['rollList'] = $SalesModal->customerRollList($customerId, $shopId);
        $output['invoiceList'] = $SalesModal->customerInvoiceList($customerId, $shopId);
        // $output['invoiceCalList'] = $SalesModal->customerInvoiceCalList($customerId, $shopId);
        $output['locationList'] = $CommonMasterModal->getListOfLocation($shopId);
        $output['gstData'] =  $SalesModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);

        echo json_encode($output);
    }
    function getItemsOnProcessNoAjax()
    {
        $processNo = $this->request->getPost('processNo');
        $SalesModal = new AccountModal();
        $output['rollList'] = $SalesModal->processOutwardRollsList($processNo);

        echo json_encode($output);
    }

    function addProcessGrnItemAjax()
    {
        // invoice level data
        $tnxType = $this->request->getPost('pg_tnx_type');

        $invoiceData['pg_tnx_type'] = $this->request->getPost('pg_tnx_type');
        $invoiceData['pg_no'] = $this->request->getPost('pg_no');
        $invoiceData['pg_date'] = $this->request->getPost('pg_date');
        $invoiceData['pg_poil_id'] = $this->request->getPost('pg_pr_no');
        $invoiceData['pg_batch_no'] = $this->request->getPost('pg_batch_no');
        $invoiceData['pg_job_rate'] = $this->request->getPost('pg_job_rate');
        $invoiceData['pg_remark'] = $this->request->getPost('pg_remark');
        $invoiceData['pg_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pg_shop'] = $this->request->getPost('labId');
        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('pg_customer');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['old_roll_qty'] = $this->request->getPost('old_roll_qty');
        $rollData['roll_parent'] = $this->request->getPost('processRollNo');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_id'] = $this->request->getPost('roll_id');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        // cal data
        $invoiceCalData['pg_item_total'] = $this->request->getPost('pg_item_total');
        $invoiceCalData['pg_discount_per'] = $this->request->getPost('pg_discount_per');
        $invoiceCalData['pg_discount_amt'] = $this->request->getPost('pg_discount_amt');
        $invoiceCalData['pg_net_total'] = $this->request->getPost('pg_net_total');
        $invoiceCalData['pg_gst_amt'] = $this->request->getPost('pg_gst_amt');
        $invoiceCalData['pg_frieght'] = $this->request->getPost('pg_frieght');
        $invoiceCalData['pg_additional'] = $this->request->getPost('pg_additional');
        $invoiceCalData['pg_round_amt'] = $this->request->getPost('pg_round_amt');
        $invoiceCalData['pg_total'] = $this->request->getPost('pg_total');

        $SalesModal = new AccountModal();
        $isSaved = $SalesModal->addProcessGrnItem($invoiceData, $rollData, $invoiceCalData, $tnxType);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are added';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }

    function getListOfProcessGrnRollAjax()
    {

        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');

        $SalesModal = new AccountModal();
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessGrnRollEntries($listLimit, $labId);


        return $this->response->setJSON($data);
    }
    function deleteProcessGrnAjax()
    {
        $pgId = $this->request->getPost('pgId');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new AccountModal();
        $data['status'] = 200;
        $data['msg'] = 'Process Grn  Deleted';
        $SalesModal->deleteProcessGrn($pgId);
        $data['ProcessGrnList'] = $SalesModal->getListOfProcessGrnRollEntries($listLimit, $shopId);
        return $this->response->setJSON($data);
    }

    function getProcessGrnRollsDetailsAjax()
    {
        $pgId = $this->request->getPost('pgId');
        $SalesModal = new AccountModal();
        // Get Data od GRN TO Edit Invoice Level Data -------(1)
        $output['invoiceList'] = $SalesModal->getProcessGrnInvoice($pgId);
        $output['invoiceCalList'] = $SalesModal->getRowTableData('process_grn_invoice_cal', ['pg_id' => $pgId]);
        // Get GRN Roll Details Data
        // Get Process Send ID From Above Invoice level (1) data
        $processInvId = $output['invoiceList']->pg_poil_id;
        $output['grnRoll'] = $SalesModal->getProcessGrnRolls($processInvId);
        // Based on Process Send Id get the roll list & balance detail
        // Previous Received Rolls For Same Invoice Id(1)
        $customerId =  $output['invoiceList']->poil_supplier;
        $shopId =  $output['invoiceList']->poil_shop_id;
        $output['itemInStock'] = $SalesModal->processOutwardRollsList($processInvId);
        $output['invoiceIDList'] = $SalesModal->customerInvoiceList($customerId, $shopId);
        $output['gstData'] =  $SalesModal->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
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
        $invoiceData['pg_job_rate'] = $this->request->getPost('pg_job_rate');
        $invoiceData['pg_remark'] = $this->request->getPost('pg_remark');
        $invoiceData['pg_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['pg_shop'] = $this->request->getPost('labId');
        // rolls 
        $rollData['roll_supplier'] = $this->request->getPost('pg_customer');
        $rollData['itemId'] = $this->request->getPost('itemId');
        $rollData['roll_rate'] = $this->request->getPost('roll_rate');
        $rollData['old_roll_qty'] = $this->request->getPost('old_roll_qty');
        $rollData['roll_parent'] = $this->request->getPost('processRollNo');
        $rollData['roll_added_by'] = $this->request->getPost('loggedUserId');
        $rollData['roll_unit'] = $this->request->getPost('roll_unit');
        $rollData['roll_id'] = $this->request->getPost('roll_id');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('bachNo');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');
        // cal data
        $invoiceCalData['pg_item_total'] = $this->request->getPost('pg_item_total');
        $invoiceCalData['pg_discount_per'] = $this->request->getPost('pg_discount_per');
        $invoiceCalData['pg_discount_amt'] = $this->request->getPost('pg_discount_amt');
        $invoiceCalData['pg_net_total'] = $this->request->getPost('pg_net_total');
        $invoiceCalData['pg_gst_amt'] = $this->request->getPost('pg_gst_amt');
        $invoiceCalData['pg_frieght'] = $this->request->getPost('pg_frieght');
        $invoiceCalData['pg_additional'] = $this->request->getPost('pg_additional');
        $invoiceCalData['pg_round_amt'] = $this->request->getPost('pg_round_amt');
        $invoiceCalData['pg_total'] = $this->request->getPost('pg_total');

        $SalesModal = new AccountModal();
        $isSaved = $SalesModal->updateProcessGrnItem($pgId, $invoiceData, $rollData, $invoiceCalData, $tnxType);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are update';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
        }

        return $this->response->setJSON($outPut);
    }


// process credite note 


function processCreditNote()
{
    $data['menu'] = $this->getUserMenuData();
    $uri = service('uri');
    $url = $uri->getSegment(1);
    $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
        return $userDa->menuController == $url;
    });
    $AccountModal = new AccountModal();

    if (!empty($foundUserData)) {
        $data['userData'] = reset($foundUserData);

        $data['tnxData'] = $AccountModal->getTransactionListData([14]);
        $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
        return view('Accounts/processCreditNoteView', $data);
    } else {
        $data['userData'] = $this->checkUserValidity();
        return view('errors/accessDeniedPageView', $data);
    }
}

function saveProcessCreditNoteAjax()
{
   
    $AccountModal = new AccountModal();

    $tnxsData  = [
        'ref_table' => 8,
        'ref_tnx_id' =>$this->request->getPost('pg_pr_no'),
        'isMoneyFlow' => 0,
        'inOutType' => 1,
        'tnx_date' =>  $this->request->getPost('pg_date'),
        'tnx_party' => $this->request->getPost('pg_customer'),
        'tnx_amount' => $this->request->getPost('tnx_amount'),
        'tnx_against_leg' => 0,
        'tnx_add_by' =>  $this->request->getPost('loggedUserId'),
        'tnx_time_stamp' => date('Y-m-s H:i:s')

    ];
     $isSaved = $AccountModal->saveTableData($tnxsData, 'acc_tnxs_table');

     if ($isSaved) {
        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Added';
    } else {
        $outPut['status'] = 400;
        $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
    }

    return $this->response->setJSON($outPut);

}
function getListOfProcessCreditNoteAjax()
{
    $listLimit = $this->request->getPost('listLimit');
    $labId = $this->request->getPost('labId');

    $SalesModal = new AccountModal();
    $data['ProcessGrnList'] = $SalesModal->getListOfProcessCreditNote($listLimit, $labId);

    return $this->response->setJSON($data);
}
function getProcessCreditNoteDataToEditAjax(){
    $Id = $this->request->getPost('Id');

    $SalesModal = new AccountModal();
    $data = $SalesModal->getProcessCreditNoteToEdit($Id);
    if ( $data) {
        $outPut['data'] = $data;
        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Added';
    } else {
        $outPut['status'] = 400;
        $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
    }
    return $this->response->setJSON($outPut);


}

 function updateProcessCreditNoteAjax(){
    $Id = $this->request->getPost('pgId');
    $AccountModal = new AccountModal();
    $tnxsData  = [
        'ref_table' => 8,
        'ref_tnx_id' =>$this->request->getPost('pg_pr_no'),
        'isMoneyFlow' => 0,
        'inOutType' => 1,
        'tnx_date' =>  $this->request->getPost('pg_date'),
        'tnx_party' => $this->request->getPost('pg_customer'),
        'tnx_amount' => $this->request->getPost('tnx_amount'),
        'tnx_against_leg' => 0,
        'tnx_add_by' =>  $this->request->getPost('loggedUserId'),
        'tnx_time_stamp' => date('Y-m-s H:i:s')

    ];
     
     if ($Id) {
        $AccountModal->updateTableData('acc_tnxs_table', [ 'ref_table' => 8,
     'ref_tnx_id' =>$Id], $tnxsData);
        $outPut['status'] = 200;
        $outPut['msg'] = 'Note Updated';
    } else {
        $outPut['status'] = 400;
        $outPut['msg'] = 'Oops! Please check the roll piece might be added.';
    }

    return $this->response->setJSON($outPut);

}
}
