<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\CommonMasterModal;

class CommonMasterController extends BaseController
{
    // ========================Shope Registration ===============================

    function shopRegistration()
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
            $data['companyData'] = $CommonMasterModal->getTableData('mst_company', ['compid ' => 1]);
            $data['stateData'] = $CommonMasterModal->getResultWhereData('mst_state', ['state_status ' => 1]);
            return view('Master/shopRegistration', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfShopsJsonAjax()
    {
        $MasterModel = new CommonMasterModal();
        $data['registeredShopJsonData'] = $MasterModel->getResultData('mst_shop');
        $data['compTypeJson'] = compType;
        echo json_encode($data);
    }

    function saveShopDataAjax()
    {
        $postData = $this->request->getPost();
        $table = 'mst_shop';

        $MasterModel = new CommonMasterModal();
        $staus = $MasterModel->saveTableData($postData, $table);
        $data['registeredShopJsonData'] = $MasterModel->getResultData('mst_shop');
        echo json_encode($data);
    }
    function updateShopDataAjax()
    {
        $postData = $this->request->getPost();
        $table = 'mst_shop';
        $compId = $postData['compId'];
        $where = ['compId' => $compId];
        unset($postData['compId']);
        $MasterModel = new CommonMasterModal();
        $staus = $MasterModel->updateTableData($table, $where, $postData);
        $data['registeredShopJsonData'] = $MasterModel->getResultData($table);
        echo json_encode($data);
    }

    function changeShopStatusAjax()
    {
        $where['compId'] = $this->request->getPost('caompId');
        $postData['compStatus'] = $this->request->getPost('acceessStatus');
        $table = 'mst_shop';
        $MasterModel = new CommonMasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data['registeredShopJsonData'] = $MasterModel->getResultData($table);
        echo json_encode($data);
    }
    // ========================Default Location Management===============================
    function defaultShopToWork()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = 'dashboard';
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $CommonMasterModal = new CommonMasterModal();
            $data['companyData'] = $CommonMasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Master/defaultShopView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getShopListAllocatedAjax()
    {
        $output = '';
        $cnt = 1;
        $MasterModel = new CommonMasterModal();
        // check user Roll
        $userData = $this->checkUserValidity();
        $useType = $userData->userRole;
        $defaultShopId = $userData->defaultShopId;
        $userId = $userData->userId;
        if ($useType <= 2) {
            $table = 'mst_shop';
            $where = ['compStatus' => '1'];
            $data = $MasterModel->getResultWhereData($table, $where);
        } else {
            $table = 'user_shop_mapping as a,mst_shop as b'; //usm_userId
            $where = "a.usm_userId=" . $userId . " AND a.usm_facilityId = b.compId AND b.compStatus=1";
            // $where = ['compStatus' => '1'];
            $data = $MasterModel->getResultWhereData($table, $where);
        }
        if (!empty($data)) {
            foreach ($data as $va) {
                $id = $va->compId;
                $output .= '
                <tr>
                  <td>' . $cnt . '</td>
                  <td>' . $va->compName . ' </td>
                  <td>' . $va->compAdd . ' / ' . $va->compTown . ' / ' . $va->compState . '</td>
                  <td>' . compType[$va->compType] . '</td>
                  <td>';
                if ($defaultShopId == $id) {
                    $output .= '  <button id="row' . $id . '" class="disable comClass btn btn-primary btn-sm"  data-id="' . $id . '"><i class="bx bx-check-circle"></i></button>';
                } else {
                    $output .= ' <button id="row' . $id . '" class="enable comClass btn btn-warning btn-sm red "  data-id="' . $id . '" > <i class="bx bx-x-circle"></i></button> ';
                }
                $output .= '   </td>
                </tr>
            ';
                $cnt++;
            }
        } else {
            $output .= '<tr><td colspan="7">No Shops /Production Center / Warehouses allocated. Please contact system admin</td><tr>';
        }
        echo $output;
    }

    function updateDefaultLocation()
    {
        $refId = $this->request->getPost('refId');
        $cuStatus = $this->request->getPost('cuStatus');

        $userData = $this->checkUserValidity();
        $id = $userData->userId;
        //
        $table = 'user_tblregistration';
        $whereArray = ['userId ' => $id];
        $dataArray = ['defaultShopId' => $refId];
        $CommonMasterModal = new CommonMasterModal();
        $companyRegistrationId = $CommonMasterModal->updateStatus($table, $whereArray, $dataArray);
        if (!empty($companyRegistrationId)) {
            echo $cuStatus;
        }
    }

    // Manage Insurance -------------------------------------------------------------------------------------------------
    function insuranceMaster()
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
            $data['companyData'] = $CommonMasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Master/insuranceMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfInsuranceAjax()
    {
        $CommonMasterModal = new CommonMasterModal();
        $data['insuranceList'] = $CommonMasterModal->getResultData('mst_insurance');
        echo json_encode($data);
    }
    function saveInsuranceAjax()
    {
        $postData = $this->request->getPost();
        $postData['ins_timestamp'] = date('Y-m-d H:i:s');
        $table = 'mst_insurance';
        $MasterModel = new CommonMasterModal();
        $MasterModel->saveTableData($postData, $table);
        $data['insuranceList'] = $MasterModel->getResultData('mst_insurance');
        echo json_encode($data);
    }
    function updateInsuranceAjax()
    {
        $postData = $this->request->getPost();
        $table = 'mst_insurance';
        $uid = $postData['ins_id'];
        $where = ['ins_id' => $uid];
        unset($postData['ins_id']);
        $MasterModel = new CommonMasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data['insuranceList'] = $MasterModel->getResultData('mst_insurance');
        echo json_encode($data);
    }
    function changeInsuranceStatusAjax()
    {
        $where['ins_id'] = $this->request->getPost('ins_id');
        $postData['ins_status'] = $this->request->getPost('updatedStatus');
        $table = 'mst_insurance';
        $CommonMasterModal = new CommonMasterModal();
        $CommonMasterModal->updateTableData($table, $where, $postData);
        $data['insuranceList'] = $CommonMasterModal->getResultData('mst_insurance');
        echo json_encode($data);
    }
    // Location Master ------------------------------------------------------------------------------------------------------
    function locationMaster()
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
            $data['companyData'] = $CommonMasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Master/locationMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function saveLocationDataAjax()
    {
        $postData = $this->request->getPost();
        $roomType = $postData['roomType'];
        $labId = $postData['labId'];
        unset($postData['roomType']);
        unset($postData['labId']);
        $table = 'mst_room_location';
        $MasterModel = new CommonMasterModal();
        $staus = $MasterModel->saveTableData($postData, $table);
        $data['msg'] = "Location Added Successfully";
        $data['locationList'] = $MasterModel->getListOfRoomsLocationData($labId, $roomType);
        echo json_encode($data);
    }

    function updateLocationDataAjax()
    {
        $postData = $this->request->getPost();
        $roomType = $postData['roomType'];
        $labId = $postData['labId'];
        $where['loc_id'] = $postData['locId'];
        unset($postData['roomType']);
        unset($postData['labId']);
        unset($postData['locId']);
        $table = 'mst_room_location';
        $MasterModel = new CommonMasterModal();
        $status = $MasterModel->updateTableData($table, $where, $postData);
        $data['msg'] = "Location Updated Successfully";
        $data['locationList'] = $MasterModel->getListOfRoomsLocationData($labId, $roomType);
        echo json_encode($data);
    }

    function getListOfLocation()
    {
        $labId = $this->request->getPost('labId');
        $roomType = $this->request->getPost('roomType');
        $MasterModel = new CommonMasterModal();
        $data['locationList'] = $MasterModel->getListOfRoomsLocationData($labId, $roomType);
        $data['locationType'] = locationType;
        echo json_encode($data);
    }
    function changeLocationStatusAjax()
    {
        $where['loc_id'] = $this->request->getPost('loc_id');
        $postData['loc_status'] = $this->request->getPost('loc_status');
        $labId = $this->request->getPost('labId');
        $roomType = $this->request->getPost('roomType');
        //
        $table = 'mst_room_location';
        $MasterModel = new CommonMasterModal();
        $status = $MasterModel->updateTableData($table, $where, $postData);
        $data['msg'] = "Location Updated Successfully";
        $data['locationList'] = $MasterModel->getListOfRoomsLocationData($labId, $roomType);
        echo json_encode($data);
    }
    # Room Management
    function getListOfRoomsAjax()
    {
        $labId = $this->request->getPost('labId');
        $table = 'mst_room';
        $where = ['lab_id' => $labId];
        $CommonMasterModal = new CommonMasterModal();
        $output['roomList'] = $CommonMasterModal->getResultWhereData($table, $where);
        echo json_encode($output);
    }
    function saveRoomAjax()
    {
        $postData = $this->request->getPost();
        $table = 'mst_room';
        $postData['room_added_date'] = date('Y-m-d');
        $MasterModel = new CommonMasterModal();
        $where = ['lab_id' => $postData['lab_id']];
        $MasterModel->saveTableData($postData, $table);
        $output['roomList'] = $MasterModel->getResultWhereData($table, $where);
        echo json_encode($output);
    }

    function updateRoomAjax()
    {
        $postData = $this->request->getPost();
        $table = 'mst_room';
        $where = ['room_id' => $postData['room_id']];
        unset($postData['room_id']);
        $MasterModel = new CommonMasterModal();
        $status = $MasterModel->updateTableData($table, $where, $postData);
        $whereTwo = ['lab_id' => $postData['lab_id']];
        $output['roomList'] = $MasterModel->getResultWhereData($table, $whereTwo);
        echo json_encode($output);
    }
    function changeRoomStatusAjax()
    {
        $refId = $this->request->getPost('disId');
        $cuStatus = $this->request->getPost('acceessStatus');
        $lab_id = $this->request->getPost('lab_id');
        //
        $table = 'mst_room';
        $whereArray = ['room_id' => $refId];
        $dataArray = ['room_status' => $cuStatus];
        $MasterModel = new CommonMasterModal();
        $companyRegistrationId = $MasterModel->updateStatus($table, $whereArray, $dataArray);
        if (!empty($companyRegistrationId)) {
            $whereTwo = ['lab_id' => $lab_id];
            $output['roomList'] = $MasterModel->getResultWhereData($table, $whereTwo);
            echo json_encode($output);
        }
    }
    function getListOfPreserveAndDisposeRoomAndLocAjax()
    {
        $labId = $this->request->getPost('labId');
        $CommonMasterModal = new CommonMasterModal();
        $roomType = [3, 5];
        $data['locList'] = $CommonMasterModal->getListOfPreserveAndDisposeRoomAndLoData($labId, $roomType);
        echo json_encode($data);
    }
}
