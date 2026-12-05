<?php

namespace App\Controllers;

use App\Models\AppModel;
use App\Models\MenuModal;
use App\Config\Images;


class AppController extends FunctionalController
{
    public function dashboard()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $userId =  $data['userData']->userId;
            $data['grpArray'] = '';
            $MenuModal = new MenuModal();
            $data['dashShorts'] = $MenuModal->userDashboardShortcuts($userId);
            $tempArr = array_unique(array_column($data['dashShorts'], 'menuGroupName')); // to sor uni
            $data['grpArray'] = array_intersect_key($data['dashShorts'], $tempArr);
            return view('dashboardView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    # getUserDashboardDataAjax
    function getUserDashboardDataAjax()
    {
        $data['userData'] = $this->checkUserValidity();
        $userId = $data['userData']->userId;
        $AppModel = new AppModel();
        // get user Investment Data
        $outPut['userInvestment'] =  $AppModel->getUserDashboardInvestmentData($userId);
        // get Trade Details
        $outPut['userTrade'] =  $AppModel->getUserDashboardTradeData($userId);
        $outPut['userLastDeposit'] =  $AppModel->getUserLastDepositedAmount($userId);
        // get KPI dashboard
        $outPut['userKPIData'] =  $AppModel->getUserDashboardKPIData($userId);
        $outPut['bankData'] =  $AppModel->getResultWhereData('mst_bank_account', ['bnk_status' => 1]);
        echo json_encode($outPut);
    }

    // Manage Company Setting----------------------------------------------------------------------------------------------
    function manageCompany()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $AppModel = new AppModel();
            $data['companyData'] = $AppModel->getTableData('mst_company', ['compid' => 1]);
            return view('setting/companyView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function saveCompanyData()
    {
        helper('filesystem');

        $postData['comp_name'] = $this->request->getPost('comp_name');
        $postData['comp_registration_auth'] = $this->request->getPost('comp_registration_auth');
        $postData['comp_registration_no'] = $this->request->getPost('comp_registration_no');
        $postData['comp_gstn'] = $this->request->getPost('comp_gstn');
        $postData['comp_state_code'] = $this->request->getPost('comp_state_code');
        $postData['comp_pan'] = $this->request->getPost('comp_pan');
        $postData['comp_tan'] = $this->request->getPost('comp_tan');
        $postData['comp_reg_add'] = $this->request->getPost('comp_reg_add');
        $postData['comp_reg_city'] = $this->request->getPost('comp_reg_city');
        $postData['comp_reg_state'] = $this->request->getPost('comp_reg_state');
        $postData['comp_reg_pin'] = $this->request->getPost('comp_reg_pin');
        $postData['comp_corp_add'] = $this->request->getPost('comp_corp_add');
        $postData['comp_corp_city'] = $this->request->getPost('comp_corp_city');
        $postData['comp_corp_state'] = $this->request->getPost('comp_corp_state');
        $postData['comp_corp_pin'] = $this->request->getPost('comp_corp_pin');
        $postData['comp_phone'] = $this->request->getPost('comp_phone');
        $postData['comp_email'] = $this->request->getPost('comp_email');
        $postData['comp_website'] = $this->request->getPost('comp_website');
        if (($compLogo = $this->request->getFile('comp_logo')) && $this->request->getFile('comp_logo')->isValid()) {
            $newcompLogo = $compLogo->getRandomName();
            $compLogo->move('app-assets/images', $newcompLogo);
            $postData['comp_logo'] = $newcompLogo;
        }
        $AppModel = new AppModel();

        $companyData = $AppModel->getTableData($table = 'mst_company', ['compid ' => 1]);
        if ($companyData) {
            //update
            $AppModel->updateTableData($table = 'mst_company', ['compid ' => 1], $postData);
        } else {
            //insert
            $AppModel->saveTableData($postData, 'mst_company');
        }
        $output = ['status' => 200, 'msg' => $postData];
        echo json_encode($output);
    }
    #Manage Profile---------------------------------------------
    function manageProfile()
    {
        $data['title'] = 'Profile Management';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $AppModel = new AppModel();
            $data['companyData'] = $AppModel->getTableData('mst_company', ['compid ' => 1]);
            $data['user'] = $AppModel->getUserData($data['userData']->userId);
            return view('profileView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function UpdateProfile()
    {
        $where['userId'] = $this->request->getPost('userId');
        #user Data
        $postData['userFirstName'] = $this->request->getPost('userFirstName');
        $postData['userMobile'] = $this->request->getPost('userMobile');
        $postData['userDOB'] = $this->request->getPost('userDOB');
        #Contact Data
        $contactData['tlc_address'] = $this->request->getPost('tlc_address');
        $contactData['tlc_city'] = $this->request->getPost('tlc_city');
        $contactData['tlc_state'] = $this->request->getPost('tlc_state');
        $contactData['tlc_pin'] = $this->request->getPost('tlc_pin');
        $contactData['tlc_phone'] =  $postData['userMobile'];
        #Photo 
        helper('filesystem');
        if (!empty($this->request->getFile('userProfilePhoto'))) {
            $userProfilePhoto = $this->request->getFile('userProfilePhoto');
            if ($userProfilePhoto->getError() == UPLOAD_ERR_OK) {
                if (getimagesize($userProfilePhoto->getPathname())) {
                    $newNameBk = $userProfilePhoto->getRandomName();
                    $imgName = $newNameBk;
                    $userProfilePhoto->move('app-assets/userPhotos', $newNameBk);
                    $postData['userProfilePhoto'] = $newNameBk;
                }
            }
        }
        #ledger Data
        $ledgerData['leg_name'] = $this->request->getPost('userFirstName');
        $AppModel = new AppModel();
        # Check If ledger exist 
        $userData =  $AppModel->getRowTableData('user_tblregistration', $where);
        $ledg_ref_id = $userData->ledg_ref_id;
        if ($ledg_ref_id > 0) {
            $AppModel->updateTableData($table = 'user_tblregistration', $where, $postData);
            $AppModel->updateTableData($table = 'tbl_ledger', ['leg_id' => $ledg_ref_id], $ledgerData);
            $AppModel->updateTableData($table = 'tbl_led_contact', ['tlc_led_id' => $ledg_ref_id], $contactData);
        } else {
            $ledgerData['leg_type'] = 1;
            $ledgerData['leg_status'] = 1;
            $ledgerData['leg_added_by'] = $userData->userAddedBy;
            $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
            $ledgerId = $AppModel->saveTableData($ledgerData, $table = 'tbl_ledger');
            $contactData['tlc_email'] = $userData->userEmail;
            $contactData['tlc_led_id'] = $ledgerId;
            $AppModel->saveTableData($contactData, 'tbl_led_contact');
            $postData['ledg_ref_id'] =  $ledgerId;
            $AppModel->updateTableData($table = 'user_tblregistration', $where, $postData);
        }
        $output = ['status' => 200, 'msg' => 'updated'];
        echo json_encode($output);
    }

    function getListActiveSessionAjax()
    {
        $userData = $this->checkUserValidity();
        $userId = $userData->userId;
        $AppModel = new AppModel();
        $output['list'] = $AppModel->getSessionData($userId);
        echo json_encode($output);
    }

    function deActiveSession()
    {
        $userId = $this->request->getPost('userId');
        $sessionId = $this->request->getPost('loogedSeesionId');
        $AppModel = new AppModel();
        $AppModel->updateTableData($table = 'user_logged_sessions', ['loggedUserId' => $userId, 'loogedSeesionId' => $sessionId], ['loggedStatus' => '0']);
        $output['list'] = $AppModel->getSessionData($userId);
        echo json_encode($output);
    }

    function deActiveSessionAll()
    {
        $userId = $this->request->getPost('userId');
        $AppModel = new AppModel();
        $AppModel->updateTableData($table = 'user_logged_sessions', ['loggedUserId' => $userId], ['loggedStatus' => 0]);
        $output['list'] = $AppModel->getSessionData($userId);
        echo json_encode($output);
    }

















    // ===================Manage Bank Details===================================
    function manageCompanyBank()
    {
        $data['title'] = 'Manage Company Bank Account';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole == 7) {
                $AppModel = new AppModel();
                $data['companyData'] = $AppModel->getTableData('mst_company', ['compid ' => 1]);
                return view('setting/companyBankView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getListOfBankListAjax()
    {
        $userData = $this->checkUserValidity();
        $userRole = $userData->userRole;
        $userId = $userData->userId;
        $AppModel = new AppModel();
        $output['bankList'] = $AppModel->getBankListData();
        $output['genderListData'] = gender;
        $output['userRole'] = roleArray;
        $output['statusType'] = kycStatusType;
        echo json_encode($output);
    }
    function updateCompanyBankDataAjax()
    {
        $postData = $this->request->getPost();
        $where['bnk_id '] = $postData['bnk_id'];
        unset($postData['bnk_id']);
        $AppModel = new AppModel();
        $AppModel->updateTableData('mst_bank_account', $where, $postData);
        $output['bankList'] = $AppModel->getBankListData();
        echo json_encode($output);
    }
    function saveCompanyBankDataAjax()
    {
        $postData = $this->request->getPost();
        $AppModel = new AppModel();
        $bankCount = $AppModel->getRowTableData('mst_bank_account', ['bnk_acc_no' => $postData['bnk_acc_no']]);
        if (empty($bankCount)) {
            // check is by Franchise or Employee
            $userData = $this->checkUserValidity();
            $userRole = $userData->userRole;
            $loggedUserId = $userData->userId;
            $postData['bnk_by_user'] = $loggedUserId;
            $postData['bnk_timestamp'] = date('Y-m-d H:i:s');

            $bankId = $AppModel->saveTableData($postData, 'mst_bank_account');
            if ($bankId) {
                $output['status'] = 200;
                $output['bankList'] = $AppModel->getBankListData();
                $output['msg'] = 'Client Added!';
            } else {
                $output = array(
                    'status' => 400,
                    'msg' => 'Oops! Something went wrong' . $bankId,
                );
            }
        } else {
            $resultString = "Bank Account No: " . $postData['bnk_acc_no'] . " Already Exist, Please confirm! Before save.";
            $output = array(
                'status' => 400,
                'msg' => $resultString,
            );
        }
        echo json_encode($output);
    }
    function changeCompanyBankStatus()
    {
        $where['bnk_id'] = $this->request->getPost('bnk_id');
        $postData['bnk_status'] = $this->request->getPost('updatedStatus');
        $AppModel = new AppModel();
        $AppModel->updateTableData($table = 'mst_bank_account', $where, $postData);
        $output['status'] = 200;
        $output['bankList'] = $AppModel->getBankListData();
        $output['msg'] = 'Bank Data Updated!';
        echo json_encode($output);
    }
}
