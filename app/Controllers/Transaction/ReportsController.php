<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\ReportsModel;
use App\Models\Master\CommonMasterModal;
use App\Models\Master\MasterModal;
use App\Models\Transaction\AccountModal;

class ReportsController extends BaseController
{
    function purchaseReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/purchaseReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getPurchaseReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['inwardStatus'] = inwardStatus;
        $data['reportData'] = $ReportsModel->getPurchaseReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }
    function purchaseShortReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/purchaseShortReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getPurchaseShortReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['inwardStatus'] = inwardStatus;
        $data['reportData'] = $ReportsModel->getPurchaseShortReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }
    //sales report==============================================================================================================================================
    function salesReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/SalesReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getSalesReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['reportData'] = $ReportsModel->getSalesReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }

    // DC report==============================================================================================================================================
    function dcReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/dcReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getDcReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['reportData'] = $ReportsModel->getDcReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }
    // processOutwardReport ==============================================================================================================================================
    function processOutwardReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/processOutwardReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getProcessOutwardReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['reportData'] = $ReportsModel->getProcessOutwardReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }




    function processBalanceReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/processBalanceReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getProcessBalanceReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['reportData'] = $ReportsModel->getProcessBalanceReport($startDate, $endDate, $shopId);
        return $this->response->setJSON($data);
    }
    function grnAgainstProcessReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/grnAgainstProcessReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getGrnAgainstProcessReportAjax()
    {
        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['reportData'] = $ReportsModel->getProcessBalanceReport($startDate, $endDate, $shopId);
        return $this->response->setJSON($data);
    }

    function getItemsOnProcessNoReportAjax()
    {
        $processNo  = $this->request->getPost('processNo');
        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['proformaStatus'] = proformaStatus;
        $data['itemSend'] = $ReportsModel->getItemsOnProcessNoReportSend($startDate, $endDate, $shopId, $processNo);
        $data['itemReceived'] = $ReportsModel->getItemsOnProcessNoReportReceived($startDate, $endDate, $shopId, $processNo);
        return $this->response->setJSON($data);
    }
    // processOutwardReport ==============================================================================================================================================
    function stockTransferredReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/stockTransferredReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getStockTransferredReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['reportData'] = $ReportsModel->getStockTransferredReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }
    // processOutwardReport ==============================================================================================================================================
    function stockedReceivedReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Reports/stockedReceivedReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getStockedReceivedReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ReportsModel = new ReportsModel();
        $data['reportData'] = $ReportsModel->getStockedReceivedReport($startDate, $endDate, $shopId);

        return $this->response->setJSON($data);
    }

    //ledger report ================================================================
    function ledgerReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $AccountModal = new AccountModal();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();

            return view('Reports/ledgerReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getLedgerForLedgerReportAjax()
    {
        $AccountModal = new AccountModal();
        $data['ledgerListData'] = $AccountModal->getSupplierAndCustomer();
        $data['ledgerShopData'] = $AccountModal->getResultWhereData('mst_shop', ['compStatus' => 1]);
        return $this->response->setJSON($data);
    }
    function getLedgerReportAjax()
    {
        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ledgerId  = $this->request->getPost('ledgerId');
        $ReportsModel = new ReportsModel();
        // $data['reportData'] = $ReportsModel->getLedgerReport($startDate, $endDate, $shopId, $ledgerId);
        $data['reportData'] = $ReportsModel->getLedgerNewReport($startDate, $endDate, $shopId, $ledgerId);

        return $this->response->setJSON($data);
    }
    //agent report ================================================================
    function agentReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $AccountModal = new AccountModal();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['ledgerListData'] = $AccountModal->getResultWhereData('tbl_ledger', ['leg_type' => 10]);

            return view('Reports/agentReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getAgentReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ledgerId  = $this->request->getPost('ledgerId');
        $ReportsModel = new ReportsModel();
        $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['reportData'] = $ReportsModel->getAgentReport($startDate, $endDate, $shopId, $ledgerId);
        return $this->response->setJSON($data);
    }
    //getTransporterReport report ================================================================
    function transporterReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $AccountModal = new AccountModal();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['ledgerListData'] = $AccountModal->getResultWhereData('mst_trans', ['trans_status' => 1]);

            return view('Reports/TransporterReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getTransporterReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $ledgerId  = $this->request->getPost('ledgerId');
        $ReportsModel = new ReportsModel();
        $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['reportData'] = $ReportsModel->getTransporterReport($startDate, $endDate, $shopId, $ledgerId);
        return $this->response->setJSON($data);
    }
    // stock ledger ========================================================
    function stockLedger()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            $ReportsModel = new ReportsModel();
            $AccountModal = new AccountModal();
            $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $MasterModel = new MasterModal();
            $data['itemData'] = $MasterModel->getItems();
            return view('Reports/stockLedgerView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getStockLedgerReportAjax()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $itemNo  = $this->request->getPost('itemNo');
        $ReportsModel = new ReportsModel();
        $data['compDetails'] = $ReportsModel->getRowTableData('mst_company', ['compid' => 1]);
        $data['itemData'] = $ReportsModel->getRowTableData('mst_items', ['item_id' => $itemNo]);

        $data['imgData'] = $ReportsModel->getResultWhereData('item_imgs', ['item_img_id' => $itemNo]);
        $data['shopData'] = $ReportsModel->getResultWhereData('mst_shop', ['compId' => $shopId, 'compStatus' => 1,]);
        $data['reportData'] = $ReportsModel->getSockLedgerStatementData($startDate, $endDate, $shopId, $itemNo);

        return $this->response->setJSON($data);
    }
    // DASH BORD 


    function getStockDashAjax()
    {

        $shopId  = $this->request->getPost('shopId');
        $today  = $this->request->getPost('today');

        $ReportsModel = new ReportsModel();
        $data['StockAvailable'] = $ReportsModel->getStockDash($shopId);
        $data['peData'] = $ReportsModel->getPEDash($shopId, $today);
        $data['piData'] = $ReportsModel->getPIDash($shopId, $today);
        $data['dcData'] = $ReportsModel->getDCDash($shopId, $today);
        try {
            $data['extra'] = $ReportsModel->getDashboardExtraStats($shopId, $today);
        } catch (\Throwable $e) {
            $data['extra'] = [
                'todayPurchaseCount' => 0,
                'todayPurchaseTotal' => 0,
                'todaySalesCount'    => 0,
                'todaySalesTotal'    => 0,
                'openTransfers'      => 0,
                'pendingProcess'     => 0,
                'holdStock'          => 0,
                'unverifiedStock'    => 0,
                'pendingInward'      => 0,
                'pendingPo'          => 0,
            ];
        }
        return $this->response->setJSON($data);
    }
    function monthlyAndYearlySalesAjax()
    {
        $shopId = $this->request->getPost('shopId');
        $today  = $this->request->getPost('today');

        $ReportsModel = new ReportsModel();
        $data['monthlySales'] = $ReportsModel->getMonthlySalesReport(date('Y', strtotime($today)), $shopId);
        $data['yearlySales'] = $ReportsModel->getYearlySalesReport($shopId);
        try {
            $data['monthlyPurchase'] = $ReportsModel->getMonthlyPurchaseReport(date('Y', strtotime($today)), $shopId);
        } catch (\Throwable $e) {
            $data['monthlyPurchase'] = [];
        }

        return $this->response->setJSON($data);
    }
}
