<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\StockModel;
use App\Models\Master\CommonMasterModal;
use App\Models\Master\MasterModal;
use App\Models\Master\UserModel;

class StockController extends BaseController
{
    const DATE_FORMAT = 'Y-m-d';
    // cutting
    function cutting()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $StockModel = new StockModel();
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Stock/stockCuttingView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getRoll()
    {
        $StockModel = new StockModel();
        $roll = $this->request->getPost('roll');
        $output['roll'] = $StockModel->getRoll($roll);
        $output['alpha'] = $StockModel->getRollAlphabet($roll);
        echo json_encode($output);
    }
    function  getStockOfItemAjax()
    {
        $StockModel = new StockModel();
        $item = $this->request->getPost('item');
        $shop = $this->request->getPost('shop');
        $output['stock'] = $StockModel->getStockOfItem($item, $shop);
        echo json_encode($output);
    }
    function getRollsOfCutting()
    {
        $StockModel = new StockModel();
        $roll = $this->request->getPost('roll');
        $outPut['getRoll'] = $StockModel->getRowTableData('tbl_roll_stock', ['roll_id' => $roll]);
        $outPut['getRollCutting'] = $StockModel->getRollsOfCutting($roll);

        echo json_encode($outPut);
    }

    function saveCuttingRollsAjax()
    {

        $rollId = $this->request->getPost('rollId'); // parent Roll Id
        $rollChecked_unit = $this->request->getPost('rollChecked_unit');
        $rollChecked_hsn = $this->request->getPost('rollChecked_hsn');
        $rollChecked_stock_type = $this->request->getPost('rollChecked_stock_type');
        $rollChecked_roll_type = $this->request->getPost('rollChecked_roll_type');
        $init_no_pcs = $this->request->getPost('init_no_pcs');
        $toady = $this->request->getPost('today');
        $loggedUserId = $this->request->getPost('loggedUserId');
        $loggedShopId = $this->request->getPost('loggedShopId');
        $roll_no = $this->request->getPost('roll_no[]');
        $roll_qty = $this->request->getPost('roll_qty[]');
        $roll_fold_len = $this->request->getPost('roll_fold_len[]');
        $roll_ramark = $this->request->getPost('roll_ramark[]');
        $roll_location = $this->request->getPost('roll_location[]');
        $roll_sample = $this->request->getPost('roll_sample[]');
        $StockModel = new StockModel();
        $isSaved = $StockModel->saveRollAfterCutting($rollId, $toady, $loggedShopId, $loggedUserId, $roll_no, $roll_qty, $roll_ramark,  $roll_location, $rollChecked_unit, $rollChecked_hsn, $rollChecked_roll_type, $rollChecked_stock_type, $roll_sample, $roll_fold_len);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'New Roles Are Created After Cutting.';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added or not available for cutting.';
        }
        return $this->response->setJSON($outPut);
    }
    function editCuttingRollsAjax()
    {

        $rollId = $this->request->getPost('rollId'); // parent Roll Id
        $rollIdsForEdit = $this->request->getPost('roll_ids[]'); // edited Roll Id
        $rollChecked_unit = $this->request->getPost('rollChecked_unit');
        $rollChecked_hsn = $this->request->getPost('rollChecked_hsn');
        $rollChecked_stock_type = $this->request->getPost('rollChecked_stock_type');
        $rollChecked_roll_type = $this->request->getPost('rollChecked_roll_type');
        $init_no_pcs = $this->request->getPost('init_no_pcs');
        $toady = $this->request->getPost('today');
        $loggedUserId = $this->request->getPost('loggedUserId');
        $loggedShopId = $this->request->getPost('loggedShopId');
        $roll_no = $this->request->getPost('roll_no[]');
        $roll_qty = $this->request->getPost('roll_qty[]');
        $roll_fold_len = $this->request->getPost('roll_fold_len[]');
        $roll_ramark = $this->request->getPost('roll_ramark[]');
        $roll_location = $this->request->getPost('roll_location[]');
        $roll_sample = $this->request->getPost('roll_sample[]');
        $StockModel = new StockModel();
        $isSaved = $StockModel->updateRollAfterCutting($loggedUserId, $roll_qty, $roll_ramark,  $roll_location, $roll_sample, $rollIdsForEdit, $roll_fold_len);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Roles Are Update.';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added or not available for cutting.';
        }
        return $this->response->setJSON($outPut);
    }

    function getListOfCutPieceTransactionAjax()
    {
        // $data = $this->request->getPost(); // parent Roll Id
        $shopId = $this->request->getPost('shopId'); // parent Roll Id
        $limit = $this->request->getPost('limit'); // parent Roll Id
        $startDate = $this->request->getPost('startDate'); // parent Roll Id
        $endDate = $this->request->getPost('endDate'); // parent Roll Id
        $StockModel = new StockModel();
        $output = $StockModel->getListOfCutPieceTransactionData($limit, $startDate, $endDate, $shopId);
        return $this->response->setJSON($output);
    }


    // unitConvert
    function unitConvert()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Stock/rollConvertingView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    // unit
    function saveUnitConvertAjax()
    {

        $rollId = $this->request->getPost('rollId'); // parent Roll Id
        $rollChecked = [
            'unit' => $this->request->getPost('rollChecked_unit'),
            'sample' => $this->request->getPost('rollChecked_roll_sample'),
            'stock_type' => $this->request->getPost('rollChecked_stock_type'),
            'roll_type' => $this->request->getPost('rollChecked_roll_type'),
            'item' => $this->request->getPost('rollChecked_item'),
            'qty' => $this->request->getPost('rollChecked_qty'),
            'fold_len' => $this->request->getPost('rollChecked_fold_len'),
            'name' => $this->request->getPost('rollChecked_name'),
            'rate' => $this->request->getPost('rollChecked_rate'),
            'remark' => $this->request->getPost('rollChecked_remark')
        ];
        $today = $this->request->getPost('today');
        $loggedUserId = $this->request->getPost('loggedUserId');
        $loggedShopId = $this->request->getPost('loggedShopId');

        $StockModel = new StockModel();
        $isSaved = $StockModel->saveUnitConvert($rollId, $rollChecked, $loggedShopId, $loggedUserId, $today);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'roll is updated';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added or not available for cutting.';
        }
        return $this->response->setJSON($outPut);
    }

    function getListOfUnitConvertedTransactionAjax()
    {

        // $data = $this->request->getPost(); // parent Roll Id
        $shopId = $this->request->getPost('shopId'); // parent Roll Id
        $limit = $this->request->getPost('limit'); // parent Roll Id
        $startDate = $this->request->getPost('startDate'); // parent Roll Id
        $endDate = $this->request->getPost('endDate'); // parent Roll Id
        $StockModel = new StockModel();
        $output = $StockModel->getListOfUnitConvertedTransactionData($limit, $startDate, $endDate, $shopId);
        return $this->response->setJSON($output);
    }
    function deleteUnitConvertedRollAjax()
    {
        $rollId = $this->request->getPost('roll'); // parent Roll Id
        $StockModel = new StockModel();
        $output = $StockModel->deleteUnitConvertedRollData($rollId);

        return $this->response->setJSON($output);
    }
    function getLocationDataAjax()
    {
        $labId = $this->request->getPost('labId');
        $CommonMasterModal = new CommonMasterModal();
        $data['locationList'] = $CommonMasterModal->getListOfLocation($labId);
        return $this->response->setJSON($data);
    }





    // reallocation 
    function reallocationView()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $CommonMasterModal = new CommonMasterModal();
            $data['rollData'] = $CommonMasterModal->getResultWhereData('tbl_roll_stock', ['roll_status' => 1, 'roll_shop' => $data['userData']->defaultShopId]);
            $data['rackData'] = $CommonMasterModal->getListOfLocation($data['userData']->defaultShopId);

            return view('Stock/reallocationView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getRacksRollDetails()
    {
        $search  = $this->request->getPost('searchBy');
        $loggedShopId  = $this->request->getPost('loggedShopId');

        $CommonMasterModal = new CommonMasterModal();
        $StockModel = new StockModel();
        $data['locationList'] = $CommonMasterModal->getListOfLocation($loggedShopId);
        $data['rollsData'] = $StockModel->getRacksRollDetails($search, $loggedShopId);

        return $this->response->setJSON($data);
    }
    function getDateRollDetails()
    {
        $search  = $this->request->getPost('searchBy');
        $loggedShopId  = $this->request->getPost('loggedShopId');

        $CommonMasterModal = new CommonMasterModal();
        $StockModel = new StockModel();
        $data['locationList'] = $CommonMasterModal->getListOfLocation($loggedShopId);
        $data['rollsData'] = $StockModel->getDateRollDetails($search, $loggedShopId);

        return $this->response->setJSON($data);
    }
    function getRollDetails()
    {

        $search  = $this->request->getPost('searchBy');
        $loggedShopId  = $this->request->getPost('loggedShopId');
        $CommonMasterModal = new CommonMasterModal();
        $StockModel = new StockModel();
        $data['locationList'] = $CommonMasterModal->getListOfLocation($loggedShopId);
        $data['rollsData'] = $StockModel->getRollDetails($search, $loggedShopId);

        return $this->response->setJSON($data);
    }

    function UpdateRollLocationAjax()
    {
        $rollIds = $this->request->getPost('roll_id');
        $rollNo = $this->request->getPost('roll_no');
        $rollLocationOld = $this->request->getPost('roll_locationOld');
        $rollLocation = $this->request->getPost('roll_location');
        $loggedUserId = $this->request->getPost('loggedUserId');
        $loggedShopId = $this->request->getPost('loggedShopId');
        $today = $this->request->getPost('today');

        $StockModel = new StockModel();
        $isSaved = $StockModel->UpdateRollLocation($rollIds, $rollNo, $rollLocationOld, $rollLocation, $loggedUserId, $loggedShopId, $today);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'roll is updated';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added or not available for cutting.';
        }
        return $this->response->setJSON($outPut);
    }



    function getReallocateRollsDetails()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $limit  = $this->request->getPost('limit');
        $loggedShopId  = $this->request->getPost('shopId');
        $StockModel = new StockModel();
        $data['rollsListData'] = $StockModel->getReallocateRollsDetails($startDate, $endDate, $limit, $loggedShopId);

        return $this->response->setJSON($data);
    }


    // opening stock OLD  ============================================================= DONT DELETE
    // // function openingStockView()
    // {
    //     $data['menu'] = $this->getUserMenuData();
    //     $uri = service('uri');
    //     $url = $uri->getSegment(1);
    //     $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
    //         return $userDa->menuController == $url;
    //     });
    //     if (!empty($foundUserData)) {
    //         $data['userData'] = reset($foundUserData);
    //         if ($data['userData']->userRole <= 2) {
    //             return view('Stock/openingStockView', $data);
    //         } else {
    //             $data['userData'] = $this->checkUserValidity();
    //             return view('errors/accessDeniedPageView', $data);
    //         }
    //     } else {
    //         $data['userData'] = $this->checkUserValidity();
    //         return view('errors/accessDeniedPageView', $data);
    //     }
    // }

    // function getStockDetails()
    // {

    //     $openingDate  = $this->request->getPost('openingDate');
    //     $loggedShopId  = $this->request->getPost('shopId');
    //     $StockModel = new StockModel();
    //     $data['rollsListData'] = $StockModel->getStockDetails($openingDate, $loggedShopId);

    //     return $this->response->setJSON($data);
    // }
    // function saveOpeningStock()
    // {
    //     $rollId = $this->request->getPost('roll_id');
    //     $rollNo = $this->request->getPost('roll_no');
    //     $stockType = $this->request->getPost('roll_stock_type');
    //     $packType = $this->request->getPost('roll_pack_type');
    //     $matId = $this->request->getPost('roll_mat_id');
    //     $qty = $this->request->getPost('roll_qty');
    //     $unit = $this->request->getPost('roll_unit');
    //     $rate = $this->request->getPost('roll_rate');
    //     $supplier = $this->request->getPost('roll_supplier');
    //     $location = $this->request->getPost('roll_location');
    //     $remark = $this->request->getPost('roll_remark');
    //     $roll_fold_len = $this->request->getPost('roll_fold_len');
    //     $loggedUserId = $this->request->getPost('loggedUserId');
    //     $loggedShopId = $this->request->getPost('loggedShopId');
    //     $today = $this->request->getPost('today');

    //     $StockModel = new StockModel();
    //     $isSaved = $StockModel->saveOpeningStock($rollId, $rollNo, $stockType, $packType, $matId, $qty, $unit, $rate, $supplier, $location, $remark, $loggedUserId, $loggedShopId, $today,$roll_fold_len);
    //     if ($isSaved) {
    //         $outPut['status'] = 200;
    //         $outPut['msg'] = 'Stock Created';
    //     } else {
    //         $outPut['status'] = 400;
    //         $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
    //     }
    //     return $this->response->setJSON($outPut);
    // }
    // function getStockSelects()
    // {

    //     $loggedShopId  = $this->request->getPost('shopId');
    //     $StockModel = new StockModel();
    //     $MasterModel = new UserModel();
    //     $CommonMasterModal = new CommonMasterModal();
    //     $output['itemData'] = $StockModel->getResultWhereData('mst_items', ['item_status' => 1]);
    //     $output['unitData'] = $StockModel->getResultWhereData('mst_units', ['uni_status' => 1]);
    //     $output['customerList'] = $MasterModel->getLedger([2, 3, 4]);
    //     $output['locationList'] = $CommonMasterModal->getListOfLocation($loggedShopId);

    //     return $this->response->setJSON($output);
    // }


    // opening NEW stock
    function openingStockView()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Stock/openingStockNewView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function findExistingRollWithOP()
    {
        $op = 'OP';
        $StockModel = new StockModel();
        $result = $StockModel->getLastRollNumberStartingWithOP($op);
        if ($result) {
            $output['status'] = 200;
            $output['msg'] = 'Roll found.';
            $output['rollNo'] = $result == null ? 1 : $result + 1;;
        } else {
            $output['status'] = 404;
            $output['msg'] = 'Roll not found.';
        }

        return $this->response->setJSON($output);
    }

    function getStockDetails()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $loggedShopId  = $this->request->getPost('shopId');
        $StockModel = new StockModel();
        $data['rollsListData'] = $StockModel->getStockDetails($startDate, $endDate, $loggedShopId);

        return $this->response->setJSON($data);
    }
    function saveOpeningStock()
    {
        $rollId = $this->request->getPost('roll_id');
        $rollNo = $this->request->getPost('roll_no');
        $isSample = $this->request->getPost('roll_sample_check');
        $stockType = $this->request->getPost('roll_stock_type');
        $packType = $this->request->getPost('roll_pack_type');
        $roll_hsn = $this->request->getPost('roll_hsn');
        $matId = $this->request->getPost('roll_mat_id');
        $qty = $this->request->getPost('roll_qty');
        $unit = $this->request->getPost('roll_unit');
        $rate = $this->request->getPost('roll_rate');
        $netWeight = $this->request->getPost('roll_net_wt');
        $GrossWeight = $this->request->getPost('roll_gross_wt');
        $supplier = $this->request->getPost('roll_supplier');
        $location = $this->request->getPost('roll_location');
        $remark = $this->request->getPost('roll_remark');
        $roll_fold_len = $this->request->getPost('roll_fold_len');
        $loggedUserId = $this->request->getPost('loggedUserId');
        $loggedShopId = $this->request->getPost('loggedShopId');
        $today = $this->request->getPost('today');

        $matErr = assertStockMatIds(is_array($matId) ? $matId : [$matId]);
        if ($matErr !== null) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matErr]);
        }

        $StockModel = new StockModel();
        $isSaved = $StockModel->saveOpeningStock($rollId, $rollNo, $stockType, $packType, $matId, $qty, $unit, $rate, $supplier, $location, $remark, $loggedUserId, $loggedShopId, $today, $roll_fold_len, $isSample, $netWeight, $GrossWeight, $roll_hsn);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Stock Created';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }
        return $this->response->setJSON($outPut);
    }
    function getStockSelects()
    {

        $loggedShopId  = $this->request->getPost('shopId');
        $StockModel = new StockModel();
        $MasterModel = new UserModel();
        $CommonMasterModal = new CommonMasterModal();
        $output['itemData'] = $StockModel->getItems();
        $MasterItemModel = new MasterModal();
        $output['parentArticles'] = $MasterItemModel->getParentArticles();
        $output['unitData'] = $StockModel->getResultWhereData('mst_units', ['uni_status' => 1]);
        $output['hsnData'] = $StockModel->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);
        $output['customerList'] = $MasterModel->getLedger([2, 3, 4]);
        $output['locationList'] = $CommonMasterModal->getListOfLocation($loggedShopId);

        return $this->response->setJSON($output);
    }
    // stock statement =============================================================
    function stockStatement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $StockModel = new StockModel();
            $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['itemType'] = itemType;
            $data['itemForm'] = itemForm;
            $data['itemFinishedForm'] = itemFinishedForm;
            $data['keywords'] = $StockModel->getResultData('mst_keywords');
            $data['categoryList'] = $StockModel->getResultData('mst_category');
            $data['itemList'] = $StockModel->getResultWhereData('mst_items', ['item_status' => 1]);
            return view('Stock/stockStamentView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getStockStatement()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $itemType  = $this->request->getPost('item_type');
        $itemForm  = $this->request->getPost('item_form');
        $itemCategory  = $this->request->getPost('item_category');
        $itemFinishedForm  = $this->request->getPost('item_finished_form');
        $itemColor  = $this->request->getPost('item_color');
        $itemName  = $this->request->getPost('item_name');
        $keywords  = $this->request->getPost('keyword_name');
        $itemPattern  = $this->request->getPost('item_pattern');
        $itemCount  = $this->request->getPost('item_count');
        $itemConstruction  = $this->request->getPost('item_construction');
        $itemWidth  = $this->request->getPost('item_width');
        $itemYarn  = $this->request->getPost('item_yarn');
        $itemGsm  = $this->request->getPost('item_gsm');
        $itemWaving  = $this->request->getPost('item_waving');

        $StockModel = new StockModel();
        $data = $StockModel->getFabricstockStatement($startDate, $endDate, $shopId, $itemType, $itemForm, $itemCategory, $itemFinishedForm, $itemColor, $itemPattern, $itemCount, $itemConstruction, $itemWidth, $itemYarn, $itemGsm, $itemWaving, $itemName, $keywords);

        return $this->response->setJSON($data);
    }

    // stock report =============================================================
    function stockReport()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $StockModel = new StockModel();
            $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['itemType'] = itemType;
            $data['itemForm'] = itemForm;
            $data['itemFinishedForm'] = itemFinishedForm;
            $data['keywords'] = $StockModel->getResultData('mst_keywords');
            $data['categoryList'] = $StockModel->getResultData('mst_category');
            $data['itemList'] = $StockModel->getResultWhereData('mst_items', ['item_status' => 1]);
            return view('Stock/stockReportView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getStockReport()
    {

        $startDate  = $this->request->getPost('startDate');
        $endDate  = $this->request->getPost('endDate');
        $shopId  = $this->request->getPost('shopId');
        $itemType  = $this->request->getPost('item_type');
        $itemForm  = $this->request->getPost('item_form');
        $itemCategory  = $this->request->getPost('item_category');
        $itemFinishedForm  = $this->request->getPost('item_finished_form');
        $itemName  = $this->request->getPost('item_name');
        $keywords  = $this->request->getPost('keyword_name');
        $itemColor  = $this->request->getPost('item_color');
        $itemPattern  = $this->request->getPost('item_pattern');
        $itemCount  = $this->request->getPost('item_count');
        $itemConstruction  = $this->request->getPost('item_construction');
        $itemWidth  = $this->request->getPost('item_width');
        $itemYarn  = $this->request->getPost('item_yarn');
        $itemGsm  = $this->request->getPost('item_gsm');
        $itemWaving  = $this->request->getPost('item_waving');

        $StockModel = new StockModel();
        $data = $StockModel->getFabricStockReport($startDate, $endDate, $shopId, $itemType, $itemForm, $itemCategory, $itemFinishedForm, $itemColor, $itemPattern, $itemCount, $itemConstruction, $itemWidth, $itemYarn, $itemGsm, $itemWaving, $itemName, $keywords);

        return $this->response->setJSON($data);
    }

    // stock stockSharing =============================================================
    function stockSharing()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $StockModel = new StockModel();
            $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['itemType'] = itemType;
            $data['itemForm'] = itemForm;
            $data['itemFinishedForm'] = itemFinishedForm;
            $data['keywords'] = $StockModel->getResultData('mst_keywords');
            $data['categoryList'] = $StockModel->getResultData('mst_category');
            $data['itemList'] = $StockModel->getResultWhereData('mst_items', ['item_status' => 1]);
            return view('Stock/StockShareableView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getStockShareReport()
    {


        $shopId  = $this->request->getPost('shopId');

        $StockModel = new StockModel();
        $data['fabricStock'] = $StockModel->getFabricStockData($shopId);
        $data['keywordsData'] = $StockModel->getResultData('item_keywords_map');

        return $this->response->setJSON($data);
    }


    function submitSharingForm()
    {
        // $formData = $this->request->getPost(); // Get all form data
        $exp_date = $this->request->getPost('exp_date');
        $show_qty = $this->request->getPost('show_qty');
        $show_brand = $this->request->getPost('show_brand');
        $selectedItems = $this->request->getPost('selectedItems');
        $filterData = $this->request->getPost('filterData');
        $StockModel = new StockModel();
        $show_brand = $show_brand == 1 ? 1 : 0; // Convert checkbox value to 1 or 0
        $show_qty = $show_qty == 1 ? 1 : 0; // Convert checkbox value to 1 or 0
        $isShared = $StockModel->processSharingForm($exp_date, $show_qty, $show_brand, $selectedItems, $filterData); // Call the new function in StockModel
        // $StockModel-> deleteDataWithWhere('tbl_stock_share', ['exp_date <' => $today]);


        if ($isShared) {
            $output['status'] = 200;
            $output['msg'] = 'Form submitted successfully.';
            $output['token'] = $isShared;
        } else {
            $output['status'] = 400;
            $output['msg'] = 'Failed to submit the form. Please try again.';
        }

        return $this->response->setJSON($output);
    }



    public function handleShare($id)
    {
        // Validate the ID format if needed
        if (!ctype_alnum($id)) {
            return redirect()->to('/error')->with('message', 'Invalid share ID');
        }
        // Query the database or perform actions based on the ID
        $StockModel = new StockModel();
        $shareIdData = $StockModel->getRowTableData('tbl_stock_share', ['token' => $id]);
        if (!$shareIdData) {
            $data['title'] = 'Expired Stock Catalog'; // Set the title for the expired view
            return view('Stock/expiredStockCatalog', $data);
        } else {
            $data['stockData'] = $StockModel->getStockCatalogData($shareIdData->tss_id);
            // delete the expired data from the table
            $today = date('Y-m-d');
            $expDate = $shareIdData->exp_date;
            if ($today <= $expDate) {
                $data['title'] = 'Stock Catalog'; // Set the title for the view
                return view('Stock/stockCatalog', $data);
            } else {
                $data['title'] = 'Expired Stock Catalog'; // Set the title for the expired view
                return view('Stock/expiredStockCatalog', $data);
            }
        }
    }
    // function getStockShareReport()
    // {

    //     $startDate  = $this->request->getPost('startDate');
    //     $endDate  = $this->request->getPost('endDate');
    //     $shopId  = $this->request->getPost('shopId');
    //     $itemType  = $this->request->getPost('item_type');
    //     $itemForm  = $this->request->getPost('item_form');
    //     $itemCategory  = $this->request->getPost('item_category');
    //     $itemFinishedForm  = $this->request->getPost('item_finished_form');
    //     $itemColor  = $this->request->getPost('item_color');
    //     $itemName  = $this->request->getPost('item_name');
    //     $keywords  = $this->request->getPost('keyword_name');
    //     $itemPattern  = $this->request->getPost('item_pattern');
    //     $itemCount  = $this->request->getPost('item_count');
    //     $itemConstruction  = $this->request->getPost('item_construction');
    //     $itemWidth  = $this->request->getPost('item_width');
    //     $itemYarn  = $this->request->getPost('item_yarn');
    //     $itemGsm  = $this->request->getPost('item_gsm');
    //     $itemWaving  = $this->request->getPost('item_waving');

    //     $StockModel = new StockModel();
    //     $data = $StockModel->getFabricStockReport($startDate, $endDate, $shopId, $itemType, $itemForm, $itemCategory, $itemFinishedForm, $itemColor, $itemPattern, $itemCount, $itemConstruction, $itemWidth, $itemYarn, $itemGsm, $itemWaving, $itemName, $keywords);

    //     return $this->response->setJSON($data);
    // }

    // stock Journal =============================================================
    function manageStockTransfer()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $StockModel = new StockModel();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $data['tnxData'] = $StockModel->getTransactionListData([7]);
            $data['shopListData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Stock/stockTransferView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }


    function transferRollsAjax()
    {

        $roll_id  = $this->request->getPost('roll_id[]');
        $transType  = $this->request->getPost('til_tnx_type');
        $transNo  = $this->request->getPost('til_tnx_no');
        $date  = $this->request->getPost('til_date');
        $transShop  = $this->request->getPost('trans_shop');
        $remark  = $this->request->getPost('til_remark');
        $transporter  = $this->request->getPost('til_transporter');
        $vehicle_no  = $this->request->getPost('vehicle_no');
        $loggedUserId  = $this->request->getPost('loggedUserId');
        $shopId  = $this->request->getPost('labId');

        $StockModel = new StockModel();
        $isSaved = $StockModel->transferRolls($roll_id, $transType, $transNo, $date, $transShop, $remark, $loggedUserId, $transporter, $vehicle_no, $shopId);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are transferred';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }

        return $this->response->setJSON($outPut);
    }
    function transferInvoiceNoAjax()
    {

        $tnxType = $this->request->getPost('tnxType');
        $SalesModal = new StockModel();
        $lastEntryData = $SalesModal->getLastEntryTransfer($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->til_tnx_inc_no + 1;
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
        $StockModel = new StockModel();
        $data['itemData'] = $StockModel->getResultWhereData('mst_items', ['item_status' => 1]);
        $data['registeredShopJsonData'] = $StockModel->getResultData('mst_shop');
        return $this->response->setJSON($data);
    }
    function getListTransferRollsEntryAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $SalesModal = new StockModel();
        $data = $SalesModal->getListTransferRollsEntry($listLimit, $shopId); // This function will save the PO data
        return $this->response->setJSON($data);
    }
    function getTransferRollsDetailsToEditAjax()
    {
        $profo_id = $this->request->getPost('til_id');
        $SalesModal = new StockModel();
        $output['invoiceData'] = $SalesModal->getTransferRollsDetails($profo_id);
        $output['itemData'] = $SalesModal->transferRollsItemDataDetail($profo_id);
        // $output['openQuotList'] = $SalesModal->getResultWhereData('quot_invoice_level', ['qoui_id' => $output['invoiceData']->profo_ref_quot]);
        // $output['proformaId'] = $profo_id;
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function deleteTransferAjax()
    {
        $transfer_id = $this->request->getPost('til_id');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $StockModel = new StockModel();
        // check current status of transfer, if confirmed then give alert that it is confirmed
        $transferData =  $StockModel->getRowTableData('trans_invoice_lavel', ['til_id' => $transfer_id]);
        if ($transferData->til_status >= 1) {
            $data['status'] = 400;
            $data['msg'] = 'Transfer Invoice Is Already Marked Completed, thus can\'t be deleted';
        } else {
            $data['status'] = 200;
            $data['msg'] = 'Transfer Deleted';
            $StockModel->deleteTransferRollData($transfer_id);
        }
        $data['transferList'] = $StockModel->getListTransferRollsEntry($listLimit, $shopId);
        return $this->response->setJSON($data);
    }

    function updateTransferRollsAjax()
    {

        $transferId  = $this->request->getPost('transferId');

        $roll_id  = $this->request->getPost('roll_id[]');
        $transType  = $this->request->getPost('til_tnx_type');
        $transNo  = $this->request->getPost('til_tnx_no');
        $date  = $this->request->getPost('til_date');
        $transShop  = $this->request->getPost('trans_shop');
        $remark  = $this->request->getPost('til_remark');
        $transporter  = $this->request->getPost('til_transporter');
        $vehicle_no  = $this->request->getPost('vehicle_no');
        $loggedUserId  = $this->request->getPost('loggedUserId');
        $shopId  = $this->request->getPost('labId');


        $StockModel = new StockModel();
        $isSaved = $StockModel->updateTransferRolls($roll_id, $transType, $transNo, $date, $transShop, $remark, $loggedUserId, $shopId, $transporter, $transferId, $vehicle_no);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are transfered';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }

        return $this->response->setJSON($outPut);
    }

    // stock receive =============================================================
    function manageStockReceive()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        $StockModel = new StockModel();

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Stock/stockReciveView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getListOfTransferForApprovalAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $StockModel = new StockModel();
        $CommonMasterModal = new CommonMasterModal();
        $data['transferList'] = $StockModel->getListReceiveRollsEntry($listLimit, $shopId);
        $data['locationList'] = $CommonMasterModal->getListOfLocation($shopId);
        return $this->response->setJSON($data);
    }
    function approvalTransferAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $tilId = $this->request->getPost('til_idToGet');
        $tilRecRemark = $this->request->getPost('tilRecRemark');
        $tilRecDate = $this->request->getPost('tilRecDate');
        $userId = $this->request->getPost('user_id');
        $rollIds = $this->request->getPost('roll_id_data[]');
        $rollLocs = $this->request->getPost('roll_location_data[]');

        $StockModel = new StockModel();
        $CommonMasterModal = new CommonMasterModal();
        $StockModel->approvalTransfer($tilId, $userId, $rollIds, $rollLocs, $tilRecRemark, $tilRecDate, $shopId);
        $data['transferList'] = $StockModel->getListReceiveRollsEntry($listLimit, $shopId);
        $data['locationList'] = $CommonMasterModal->getListOfLocation($shopId);
        return $this->response->setJSON($data);
    }
    function  getDetailsOfTransferEntryForVerification()
    {
        $profo_id = $this->request->getPost('tilId');
        $SalesModal = new StockModel();
        $output['invoiceData'] = $SalesModal->getTransferRollsDetails($profo_id);
        $output['itemData'] = $SalesModal->transferRollsItemDataDetail($profo_id);
        // $output['rollData'] = $SalesModal->transferParentItemDataDetail($profo_id);
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }

    // manageRejection ==================================================================
    function manageRejection()
    {
        $StockModel = new StockModel();
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $data['tnxData'] = $StockModel->getTransactionListData([6]);
            $data['shopListData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Stock/stockRejectionView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getStockUnitsList()
    {
        $table = 'lums_to_roll_logs';
        $orderby = 'id';
        $pattern = 'desc';
        $StockModel = new StockModel();
        $data['stockUnitListJson'] = $StockModel->getResultWithOrderData($table, $orderby, $pattern);
        echo json_encode($data);
    }

    function rejectionInvoiceNoAjax()
    {

        $tnxType = $this->request->getPost('tnxType');
        $SalesModal = new StockModel();
        $lastEntryData = $SalesModal->getLastEntryRejection($tnxType);
        $tnxData =  $SalesModal->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ril_inc_no + 1;
            $output['poNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['poNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        echo json_encode($output);
    }

    function rejectRollsAjax()
    {

        $roll_id  = $this->request->getPost('roll_id[]');
        $transType  = $this->request->getPost('ril_tnx_type');
        $transNo  = $this->request->getPost('ril_tnx_no');
        $date  = $this->request->getPost('ril_date');
        $remark  = $this->request->getPost('ril_remark');
        $loggedUserId  = $this->request->getPost('loggedUserId');
        $shopId  = $this->request->getPost('labId');

        $StockModel = new StockModel();
        $isSaved = $StockModel->rejectionRolls($roll_id, $transType, $transNo, $date, $remark, $loggedUserId, $shopId);
        if ($isSaved) {
            $outPut['status'] = 200;
            $outPut['msg'] = 'Rolls are Rejected';
        } else {
            $outPut['status'] = 400;
            $outPut['msg'] = 'Opps! Please check the roll piece might be added .';
        }

        return $this->response->setJSON($outPut);
    }

    function getListOfRejectedRollAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $StockModel = new StockModel();
        $data = $StockModel->getListOfRejectedRoll($listLimit, $shopId);
        return $this->response->setJSON($data);
    }
    function getRejectedRollsDetailsAjax()
    {
        $ril_id = $this->request->getPost('ril_id');
        $SalesModal = new StockModel();
        $output['invoiceData'] = $SalesModal->rejectionInvoiceDetails($ril_id);
        $output['itemData'] = $SalesModal->rejectionItemsDetails($ril_id);
        $output['msg'] = 'Data Loaded';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }

    function deleteRejectionAjax()
    {
        $rejection_id = $this->request->getPost('ril_id');
        $listLimit = $this->request->getPost('listLimit');
        $shopId = $this->request->getPost('labId');
        $StockModel = new StockModel();
        // check current status of transfer, if confirmed then give alert that it is confirmed
        $rejectionData =  $StockModel->getRowTableData('rejection_invoice_level', ['ril_id' => $rejection_id]);
        if ($rejectionData->ril_id) {
            $data['status'] = 200;
            $data['msg'] = 'Rejection Deleted';
            $StockModel->deleteRejectionRollData($rejection_id);
        } else {
            $data['status'] = 400;
            $data['msg'] = 'Rejection Invoice Is Already Marked Completed, thus can\'t be deleted';
        }
        $data['rejectionList'] = $StockModel->getListOfRejectedRoll($listLimit, $shopId);
        return $this->response->setJSON($data);
    }

    // manage physical stock ==================================================================


    function physicalStock()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $StockModel = new StockModel();
            $data['tnxData'] = $StockModel->getTransactionListData([5]);
            $data['shopListData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            return view('Stock/physicalStockView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getPhysicalStockInvoiceNoAjax()
    {
        $tnxType = $this->request->getPost('tnxType');
        $StockModel = new StockModel();
        $lastEntryData = $StockModel->getLastEntryPhysical($tnxType);
        $tnxData =  $StockModel->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->ps_tnx_inc_no + 1;
            $output['poNo'] = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $output['poNo'] = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $rollData =  $StockModel->getLastEntryRollStock($tnxType);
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


    function addPhysicalStockAjax()
    {
        // Invoice Data


        $invoiceData['ps_no'] = $this->request->getPost('ps_no');
        $invoiceData['ps_tnx_type'] = $this->request->getPost('ps_tnx_type');
        $invoiceData['ps_date'] = $this->request->getPost('ps_date');
        $invoiceData['ps_remark'] = $this->request->getPost('ps_remark');
        $invoiceData['ps_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['ps_shop'] = $this->request->getPost('labId');

        // Item  Details
        $matResolved = resolveStockMatIdResult($this->request->getPost('psi_mat_id'));
        if (!$matResolved['ok']) {
            echo json_encode(['status' => 400, 'msg' => $matResolved['msg']]);
            return;
        }
        $itemData['psi_mat_id'] = $matResolved['mat_id'];
        $itemData['psi_roll_lump'] = $this->request->getPost('psi_roll_lump');
        $itemData['psi_stock_type'] = $this->request->getPost('psi_stock_type');
        $itemData['psi_no_pcs'] = $this->request->getPost('psi_no_pcs');
        $itemData['psi_qty'] = $this->request->getPost('psi_qty');
        $itemData['psi_hsn'] = $this->request->getPost('psi_hsn');
        $itemData['psi_unit'] = $this->request->getPost('psi_unit');
        $itemData['psi_rate'] = $this->request->getPost('psi_rate');
        $itemData['psi_net_wt'] = $this->request->getPost('psi_net_wt');
        $itemData['psi_gross_wt'] = $this->request->getPost('psi_gross_wt');
        $itemData['psi_remark'] = $this->request->getPost('psi_remark');
        // Roll Details
        $rollData['roll_no'] = $this->request->getPost('roll_no');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');

        $StockModel = new stockModel();
        $psId = $StockModel->addPhysicalStock($invoiceData, $itemData, $rollData);
        $output['invoiceData'] = $StockModel->getRowTableData('physical_stock_invoice_level', ['ps_id' => $psId]);
        $output['itemData'] = $StockModel->itemDataDetail($psId);
        $output['rollData'] = $StockModel->rollDataDetail($psId);
        $output['psId'] = $psId;
        $tnxData =  $StockModel->getRowTableData('mst_tranx', ['tnx_id' => $invoiceData['ps_tnx_type']]);
        $rollData =  $StockModel->getLastEntryRollStock($invoiceData['ps_tnx_type']);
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
        $output['msg'] = 'Stock Added';
        $output['status'] = 200;
        echo json_encode($output);
    }

    function  getListOfPhysicalStockListAjax()
    {
        $listLimit = $this->request->getPost('listLimit');
        $labId = $this->request->getPost('labId');
        // $labId = 2;
        $StockModel = new StockModel();
        $data = $StockModel->getListOfPhysicalStockList($listLimit, $labId); // This function will save the PO data
        return $this->response->setJSON($data);
    }

    function getPhysicalStockDetailsToEditAjax()
    {
        $psId = $this->request->getPost('psId');
        $StockModel = new StockModel();
        $output['invoiceData'] = $StockModel->getRowTableData('physical_stock_invoice_level', ['ps_id' => $psId]);
        $output['itemData'] = $StockModel->itemDataDetail($psId);
        $output['rollData'] = $StockModel->rollDataDetail($psId);
        $output['psId'] = $psId;

        $tnxData = $StockModel->getRowTableData('mst_tranx', ['tnx_id' => $output['invoiceData']->ps_tnx_type]);

        $rollData = $StockModel->getLastEntryRollStock($output['invoiceData']->ps_tnx_type);
        if (!empty($rollData)) {
            $incNo = $rollData->roll_inc_no + 1;
            $output['rollNo'] = $tnxData->tnx_rollPrefix . $incNo;
            $output['rollIncNo'] = $incNo;
            $output['rollPrefix'] = $tnxData->tnx_rollPrefix;
        } else {
            if ($tnxData->tnx_rollNum_starter) {
                $incNo = $tnxData->tnx_rollNum_starter;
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

    function deletePhysicalStockAjax()
    {
        $psId = $this->request->getPost('psId');
        $tnxType = $this->request->getPost('tnxType');
        $StockModel = new StockModel();
        $StockModel->deletePhysicalStockItemData($psId);

        $output['invoiceData'] = $StockModel->getLastEntryPhysical($tnxType);
        $output['itemData'] = $StockModel->itemDataDetail($psId);
        $output['rollData'] = $StockModel->rollDataDetail($psId);
        $output['psId'] = $psId;
        $tnxData =  $StockModel->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        $rollData =  $StockModel->getLastEntryRollStock($tnxType);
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
        $output['msg'] = 'stock Deleted';
        $output['status'] = 200;
        return $this->response->setJSON($output);
    }
    function  updatePhysicalStockAjax()
    {
        $psId = $this->request->getPost('psId');
        // Invoice Data
        $invoiceData['ps_tnx_type'] = $this->request->getPost('ps_tnx_type');
        $invoiceData['ps_no'] = $this->request->getPost('ps_no');
        $invoiceData['ps_date'] = $this->request->getPost('ps_date');
        $invoiceData['ps_remark'] = $this->request->getPost('ps_remark');
        $invoiceData['ps_added_by'] = $this->request->getPost('loggedUserId');
        $invoiceData['ps_shop'] = $this->request->getPost('labId');

        // Item Details
        $matResolved = resolveStockMatIdResult($this->request->getPost('psi_mat_id'));
        if (!$matResolved['ok']) {
            return $this->response->setJSON(['status' => 400, 'msg' => $matResolved['msg']]);
        }
        $itemData['psi_mat_id'] = $matResolved['mat_id'];
        $itemData['psi_roll_lump'] = $this->request->getPost('psi_roll_lump');
        $itemData['psi_stock_type'] = $this->request->getPost('psi_stock_type');
        $itemData['psi_no_pcs'] = $this->request->getPost('psi_no_pcs');
        $itemData['psi_qty'] = $this->request->getPost('psi_qty');
        $itemData['psi_hsn'] = $this->request->getPost('psi_hsn');
        $itemData['psi_unit'] = $this->request->getPost('psi_unit');
        $itemData['psi_rate'] = $this->request->getPost('psi_rate');
        $itemData['psi_net_wt'] = $this->request->getPost('psi_net_wt');
        $itemData['psi_gross_wt'] = $this->request->getPost('psi_gross_wt');
        $itemData['psi_remark'] = $this->request->getPost('psi_remark');

        // Roll Details
        $rollData['roll_no'] = $this->request->getPost('roll_no');
        $rollData['roll_qty'] = $this->request->getPost('roll_qty');
        $rollData['roll_batch'] = $this->request->getPost('roll_batch');
        $rollData['roll_net_wt'] = $this->request->getPost('roll_net_wt');
        $rollData['roll_gross_wt'] = $this->request->getPost('roll_gross_wt');
        $rollData['roll_fold_len'] = $this->request->getPost('roll_fold_len');
        $rollData['roll_location'] = $this->request->getPost('roll_location');
        $rollData['roll_remark'] = $this->request->getPost('roll_remark');

        $StockModel = new StockModel();
        $isSaved = $StockModel->updatePhysicalStock($psId, $invoiceData, $itemData, $rollData);
        if ($isSaved) {
            $output['msg'] = 'Data Updated';
            $output['status'] = 200;
        } else {
            $output['msg'] = 'Roll Are In Used';
            $output['status'] = 400;
        }



        return $this->response->setJSON($output);
    }

    // ===================== Ichalkaranji Trading screens =====================

    private function tradingPageAccess(string $fallbackRemark = 'Trading')
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return $data;
        }
        // Admin/super-admin can open before menu seed
        $user = $this->checkUserValidity();
        if ($user && (int) ($user->userRole ?? 99) <= 2) {
            $user->menuRemark = $fallbackRemark;
            $user->menuController = $url;
            $data['userData'] = $user;
            return $data;
        }
        return null;
    }

    function tradingHub()
    {
        $data = $this->tradingPageAccess('Trading Hub');
        if ($data === null) {
            $denied['userData'] = $this->checkUserValidity();
            $denied['menu'] = $this->getUserMenuData();
            return view('errors/accessDeniedPageView', $denied);
        }
        $StockModel = new StockModel();
        $StockModel->ensureTradingSchema();
        $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['qcStageMap'] = qcStageMap;
        return view('Stock/tradingHubView', $data);
    }

    function tradingHubStatsAjax()
    {
        $shopId = $this->request->getPost('shopId') ?: session()->get('defaultShopId');
        $StockModel = new StockModel();
        return $this->response->setJSON([
            'status' => 200,
            'stats' => $StockModel->getTradingHubStats($shopId),
        ]);
    }

    function tradingSummary()
    {
        $data = $this->tradingPageAccess('Trading Summary');
        if ($data === null) {
            $denied['userData'] = $this->checkUserValidity();
            $denied['menu'] = $this->getUserMenuData();
            return view('errors/accessDeniedPageView', $denied);
        }
        $StockModel = new StockModel();
        $StockModel->ensureTradingSchema();
        $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        return view('Stock/tradingSummaryView', $data);
    }

    /** Alias dead route → Trading Summary */
    function stockSummaryReports()
    {
        return $this->tradingSummary();
    }

    function getStockSummaryReports()
    {
        return $this->tradingSummaryDataAjax();
    }

    function stockShortReports()
    {
        return $this->tradingSummary();
    }

    function getStockShortReports()
    {
        return $this->tradingSummaryDataAjax();
    }

    function tradingSummaryDataAjax()
    {
        $shopId = $this->request->getPost('shopId') ?: 'All';
        $StockModel = new StockModel();
        $rows = $StockModel->getDesignColourPending($shopId);
        $masters = [];
        foreach ($rows as $row) {
            $did = (int) $row->design_id;
            if (!isset($masters[$did])) {
                $masters[$did] = [
                    'design_id' => $did,
                    'design_code' => $row->design_code,
                    'design_name' => $row->design_name,
                    'quality' => $row->design_quality,
                    'hsn' => $row->hsn_code,
                    'colour_count' => (int) $row->colour_count,
                ];
            }
        }
        return $this->response->setJSON([
            'status' => 200,
            'rows' => $rows,
            'masters' => array_values($masters),
        ]);
    }

    function tradingDesignBoard()
    {
        $data = $this->tradingPageAccess('Design Live');
        if ($data === null) {
            $denied['userData'] = $this->checkUserValidity();
            $denied['menu'] = $this->getUserMenuData();
            return view('errors/accessDeniedPageView', $denied);
        }
        $StockModel = new StockModel();
        $StockModel->ensureTradingSchema();
        $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['designList'] = $StockModel->getTradingDesignList();
        $data['articleId'] = (int) ($this->request->getGet('articleId') ?: 0);
        $data['qcStageMap'] = qcStageMap;
        return view('Stock/tradingDesignBoardView', $data);
    }

    function tradingDesignBoardDataAjax()
    {
        $articleId = (int) $this->request->getPost('articleId');
        $shopId = $this->request->getPost('shopId') ?: 'All';
        $StockModel = new StockModel();
        return $this->response->setJSON([
            'status' => 200,
            'register' => $StockModel->getDesignRollRegister($articleId, $shopId),
            'matrix' => $StockModel->getColourRollMatrix($articleId, $shopId),
            'qcStageMap' => qcStageMap,
            'statusMap' => statusMap,
        ]);
    }

    function tradingDispatchRegister()
    {
        $data = $this->tradingPageAccess('Dispatch Register');
        if ($data === null) {
            $denied['userData'] = $this->checkUserValidity();
            $denied['menu'] = $this->getUserMenuData();
            return view('errors/accessDeniedPageView', $denied);
        }
        $StockModel = new StockModel();
        $MasterModel = new MasterModal();
        $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['designList'] = $StockModel->getTradingDesignList();
        $data['customerList'] = $MasterModel->getLedger([2, 3, 4]);
        $data['qcStageMap'] = qcStageMap;
        return view('Stock/tradingDispatchRegisterView', $data);
    }

    function tradingDispatchRegisterDataAjax()
    {
        $shopId = $this->request->getPost('shopId') ?: 'All';
        $from = $this->request->getPost('from') ?: date('Y-m-01');
        $to = $this->request->getPost('to') ?: date('Y-m-d');
        $partyId = $this->request->getPost('partyId');
        $designId = $this->request->getPost('designId');
        $StockModel = new StockModel();
        return $this->response->setJSON([
            'status' => 200,
            'rows' => $StockModel->getDispatchRegisterRows($shopId, $from, $to, $partyId, $designId),
            'qcStageMap' => qcStageMap,
        ]);
    }

    function tradingQcBoard()
    {
        $data = $this->tradingPageAccess('QC Board');
        if ($data === null) {
            $denied['userData'] = $this->checkUserValidity();
            $denied['menu'] = $this->getUserMenuData();
            return view('errors/accessDeniedPageView', $denied);
        }
        $StockModel = new StockModel();
        $StockModel->ensureTradingSchema();
        $data['shopData'] = $StockModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        $data['qcStageMap'] = qcStageMap;
        return view('Stock/tradingQcBoardView', $data);
    }

    function tradingQcBoardDataAjax()
    {
        $shopId = $this->request->getPost('shopId') ?: 'All';
        $StockModel = new StockModel();
        return $this->response->setJSON([
            'status' => 200,
            'rows' => $StockModel->getQcBoardRolls($shopId),
            'qcStageMap' => qcStageMap,
            'statusMap' => statusMap,
        ]);
    }

    function tradingUpdateQcStageAjax()
    {
        $rollId = (int) $this->request->getPost('rollId');
        $stage = (int) $this->request->getPost('stage');
        $StockModel = new StockModel();
        $ok = $StockModel->updateRollQcStage($rollId, $stage);
        // When clearing to OK from checking, leave roll_status as-is (approval flow still owns verify)
        return $this->response->setJSON([
            'status' => $ok ? 200 : 400,
            'msg' => $ok ? 'QC stage updated' : 'Unable to update QC stage',
            'stageLabel' => qcStageMap[$stage] ?? '',
        ]);
    }
}
