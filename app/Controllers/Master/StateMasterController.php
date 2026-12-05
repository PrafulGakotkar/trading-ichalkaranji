<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\StateMasterModal;

class StateMasterController extends BaseController
{
    // ========================Shope Registration ===============================

    function stateDistrictManagement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Master/stateDistrictMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getAllStateData()
    {
        $StateMasterModal = new StateMasterModal();
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        echo json_encode($output);
    }
    function addNewStateDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->saveTableData($postData, 'mst_state');
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "State Added!";
        echo json_encode($output);
    }
    function updateStateDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $where['stateId'] =  $postData['id'];
        unset($postData['id']);
        $StateMasterModal->updateTableData('mst_state', $where, $postData);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "State Update!";
        echo json_encode($output);
    }
    function addNewDistrictDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->saveTableData($postData, 'mst_district');
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "District Added!";
        echo json_encode($output);
    }
    function updateDistrictDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $where['district_id'] =  $postData['id'];
        unset($postData['id']);
        $StateMasterModal->updateTableData('mst_district', $where, $postData);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "District Update!";
        echo json_encode($output);
    }
    function addNewTahasilDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->saveTableData($postData, 'mst_tahasil');
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "Tahasil Added!";
        echo json_encode($output);
    }
    function updateTahasilDataAjax()
    {
        $postData = $this->request->getPost();
        $StateMasterModal = new StateMasterModal();
        $where['tahasil_id'] =  $postData['id'];
        unset($postData['id']);
        $StateMasterModal->updateTableData('mst_tahasil', $where, $postData);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = "Tahasil Update!";
        echo json_encode($output);
    }

    function deleteStateAjax()
    {
        $stateId = $this->request->getPost('id');
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->deleteDataWithWhere('mst_state', 'stateId=' . $stateId);
        $StateMasterModal->deleteDataWithWhere('mst_district', 'district_state=' . $stateId);
        $StateMasterModal->deleteDataWithWhere('mst_tahasil', 'tahasil_state=' . $stateId);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = 'State Deleted';
        echo json_encode($output);
    }
    function deleteDistrictAjax()
    {
        $stateId = $this->request->getPost('id');
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->deleteDataWithWhere('mst_district', 'district_id=' . $stateId);
        $StateMasterModal->deleteDataWithWhere('mst_tahasil', 'tahasil_district=' . $stateId);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = 'District Deleted';
        echo json_encode($output);
    }
    function deleteTahasilAjax()
    {
        $stateId = $this->request->getPost('id');
        $StateMasterModal = new StateMasterModal();
        $StateMasterModal->deleteDataWithWhere('mst_tahasil', 'tahasil_id=' . $stateId);
        $output['stateData'] = $StateMasterModal->getStateDistrictTahasilData();
        $output['status'] = 200;
        $output['msg'] = 'Tahasil Deleted';
        echo json_encode($output);
    }
}
