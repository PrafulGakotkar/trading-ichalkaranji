<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\UserModel;
use App\Models\LoginModel;

class UserController extends BaseController
{
    public function erpUserRegistration()
    {
        // $data['title'] = 'Manage CRM Users';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Master/erpUserRegistrationView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    // Post Request
    function userListData()
    {
        $userData = $this->checkUserValidity();
        $userRole = $userData->userRole;
        $UserModel = new UserModel();
        return $output = $UserModel->getUserListData($userRole);
    }
    function getListOfUserAjax()
    {
        $output['userList'] = $this->userListData();
        $output['genderListData'] = gender;
        $output['userRole'] = roleArray;
        $UserModel = new UserModel();
        $output['userShopAllocation'] =  $UserModel->getResultData('user_shop_mapping');
        $output['shopData'] =  $UserModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
        echo json_encode($output);
    }
    function updateUserDataAjax()
    {
        $userId = $this->request->getPost('userId');

        $postData['userFirstName'] = $this->request->getPost('userFirstName');
        $postData['userMobile'] = $this->request->getPost('userMobile');
        $postData['userEmail'] = $this->request->getPost('userEmail');
        $postData['userDOB'] = $this->request->getPost('userDOB');
        $postData['userGender'] = $this->request->getPost('userGender');
        $postData['userRole'] = $this->request->getPost('userRole');

        $contactData['tlc_address'] = $this->request->getPost('tlc_address');
        $contactData['tlc_city'] = $this->request->getPost('tlc_city');
        $contactData['tlc_state'] = $this->request->getPost('tlc_state');
        $contactData['tlc_pin'] = $this->request->getPost('tlc_pin');
        $contactData['tlc_phone'] =  $postData['userMobile'];
        $contactData['tlc_email'] = $postData['userEmail'];

        $ledgerData['leg_name'] = $this->request->getPost('userFirstName');
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $allocationData = '';
        if ($this->request->getPost('user_allocated_locations')) {
            $allocationData =    $this->request->getPost('user_allocated_locations');
        }
        $UserModel = new UserModel();
        $UserModel->updateCRMUserDataWithMenuAutoAssign($postData, $contactData, $ledgerData, $allocationData, $userId);

        $output['status'] = 200;
        $output['userList'] = $this->userListData();
        $output['userShopAllocation'] =  $UserModel->getResultData('user_shop_mapping');
        $output['msg'] = 'User Updated!';
        echo json_encode($output);
    }
    function saveUserDataAjax()
    {
        $postData['userFirstName'] = $this->request->getPost('userFirstName');
        $postData['userMobile'] = $this->request->getPost('userMobile');
        $postData['userEmail'] = $this->request->getPost('userEmail');
        $postData['userDOB'] = $this->request->getPost('userDOB');
        $postData['userGender'] = $this->request->getPost('userGender');
        $postData['userRole'] = $this->request->getPost('userRole');

        $contactData['tlc_address'] = $this->request->getPost('tlc_address');
        $contactData['tlc_city'] = $this->request->getPost('tlc_city');
        $contactData['tlc_state'] = $this->request->getPost('tlc_state');
        $contactData['tlc_pin'] = $this->request->getPost('tlc_pin');
        $contactData['tlc_phone'] =  $postData['userMobile'];
        $contactData['tlc_email'] = $postData['userEmail'];

        $ledgerData['leg_name'] = $this->request->getPost('userFirstName');
        $ledgerData['leg_type'] = 1;
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        $allocationData = '';
        if ($this->request->getPost('user_allocated_locations')) {
            $allocationData =    $this->request->getPost('user_allocated_locations');
        }

        $loginModel = new LoginModel();
        $emailCount = $loginModel->checkUSerEmail($postData['userEmail']);
        $phoneCount = $loginModel->checkUSerPhone($postData['userMobile']);
        if ($emailCount == 0 && $phoneCount == 0) {
            $UserModel = new UserModel();
            // save user data 
            // assign default menu to user
            $userId = $UserModel->saveCRMUserDataWithMenuAutoAssign($postData, $contactData, $ledgerData, $allocationData);
            if ($userId) {
                $this->sendCrmUserRegistrationMailToUser($userId);
                $output['status'] = 200;
                $output['userList'] = $this->userListData();
                $output['userShopAllocation'] =  $UserModel->getResultData('user_shop_mapping');
                $output['msg'] = 'User Added!';
            } else {
                $output = array(
                    'status' => 400,
                    'msg' => 'Oops! Something went wrong' . $userId,
                );
            }
        } else {
            $resultString = ($emailCount > 0 && $phoneCount == 0)
                ? "Email address is available, Please use different email id"
                : (($emailCount == 0 && $phoneCount > 0)
                    ? "Phone number is available,  Please use different phon no."
                    : "Both email and phone exit before, please use different");
            $output = array(
                'status' => 400,
                'msg' => $resultString,
            );
        }
        echo json_encode($output);
    }
    function sendCrmUserRegistrationMailToUser($userId)
    {
        $LoginModel = new LoginModel(); // initialize modal
        // get User details
        $mailBodyData = $LoginModel->getTableData('user_tblregistration', ['userId ' => $userId]);
        $userRole = $mailBodyData->userRole;
        $message = "<p>Dear " . $mailBodyData->userFirstName . ",</p>
        <p>Welcome to  " . compName . "!</p>
        <p>We are excited to welcome you as a member of our team at " . compName . ". Your role as an " . roleArray[$userRole] . " is crucial in helping us achieve our mission.</p>
        <p>To get started, please follow these simple steps:</p>
        <p>1. Go to the login section, click on 'Forgot Password,' and enter your email address to receive a password reset link in your email.</p>
        <p>2. Sign in to your " . compName . " ERP account.</p>
        <p>3. Familiarize yourself with our company policies and procedures.</p>
        <p>4. If you have any questions or need assistance, please reach out to your HR representative or manager.</p>
        <p>We are confident that your contributions will play a significant role in the success of " . compName . ".</p>
        <p>Thank you for choosing to be a part of our team. We look forward to working with you!</p>
        <p>Best regards,</p>
        <p>Your " . compName . " Team</p>
        <hr>
        <p><em>This email is automated. Please do not reply to this message.</em></p>
        <p><em>" . compName . " takes no responsibility for the misuse of this email or its contents.</em></p>";


        $table = 'config_mail';
        $where = ['mailId' => '1'];
        $mailData = $LoginModel->getTableData($table, $where);

        $email = \Config\Services::email();

        $config['protocol'] = $mailData->protocol; //mail, sendmail, or smtp
        $config['SMTPHost'] = $mailData->smtp_host; // mailer server namee
        $config['SMTPUser'] = $mailData->smtp_user; //user id used to login
        $config['SMTPPass'] = $mailData->smtp_pass; //password to login
        $config['SMTPPort'] = (int)$mailData->smtp_port; //port of mail server
        $config['SMTPCrypto'] = $mailData->smtp_crypto; //port of mail server
        $config['mailType'] = $mailData->mailtype; //port of mail server mailTitle

        $mailFrom = $mailData->smtp_user;
        $mailTitle = $mailData->mailTitle;


        $email->initialize($config);
        $email->setFrom($mailFrom, $mailTitle);
        $email->setTo($mailBodyData->userEmail);
        $email->setSubject('Welcome to ' . compName . ' - Onboard Mail');
        $email->setMessage($message); //your message here
        $email->send();
        $email->printDebugger(['headers']);
    }

    function changeUserStatus()
    {
        $where['userId'] = $this->request->getPost('userId');
        $postData['userStatus'] = $this->request->getPost('updatedStatus');
        $LoginModel = new LoginModel();
        $LoginModel->updateTableData($table = 'user_tblregistration', $where, $postData);
        $output['status'] = 200;
        $output['userList'] = $this->userListData();
        $output['msg'] = 'User Updated!';
        echo json_encode($output);
    }



    // ************************ Agent Master ***************************


    function agentMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/agentMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfAgentJsonAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $MasterModel = new UserModel();
        $data['agentList'] = $MasterModel->getLedger();
        $data['states'] = $MasterModel->getResultWhereData('mst_state', ['state_status' => 1]);
        return json_encode($data);
    }

    function saveAgentDataAjax()
    {
        //`tlc_id`, `tlc_led_id`, `tlc_phone`, `tlc_email`, `tlc_address`, `tlc_city`, `tlc_state`, `tlc_pin` FROM `tbl_led_contact`
        // $postData['name'] = $this->request->getPost('agentName');
        $postData['tlc_email'] = $this->request->getPost('agentEmail');
        $postData['tlc_phone'] = $this->request->getPost('agentPhone');
        $postData['tlc_address'] = $this->request->getPost('agentAddress');
        $postData['tlc_city'] = $this->request->getPost('agentTown');
        $postData['tlc_pin'] = $this->request->getPost('agentPin');
        $postData['tlc_state'] = $this->request->getPost('agentState');

        // `leg_id`, `leg_name`, `leg_type`, `leg_status`, `leg_added_by`, `leg_timeStamp` FROM `tbl_ledger` 
        $ledgerData['leg_name'] = $this->request->getPost('agentName');
        $ledgerData['leg_type'] = 10;
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        //`tll_id`, `tll_led_id`, `tll_pan`, `tll_tan`, `tll_gstin`, `tll_state_code` FROM `tbl_led_legal`
        $legalData['tll_pan'] = $this->request->getPost('agentPan');

        $MasterModel = new UserModel();

        $MasterModel->saveLedger($postData, $ledgerData, $legalData);
        $data['agentList'] = $MasterModel->getLedger();
        echo json_encode($data);
    }

    // function updateAgentDataAjax(){

    // }

    function updateAgentDataAjax()

    {
        $led_id = $this->request->getPost('agentId');
        $postData['tlc_email'] = $this->request->getPost('agentEmail');
        $postData['tlc_phone'] = $this->request->getPost('agentPhone');
        $postData['tlc_address'] = $this->request->getPost('agentAddress');
        $postData['tlc_city'] = $this->request->getPost('agentTown');
        $postData['tlc_pin'] = $this->request->getPost('agentPin');
        $postData['tlc_state'] = $this->request->getPost('agentState');

        // `leg_id`, `leg_name`, `leg_type`, `leg_status`, `leg_added_by`, `leg_timeStamp` FROM `tbl_ledger` 
        $ledgerData['leg_name'] = $this->request->getPost('agentName');
        $ledgerData['leg_type'] = 10;
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        //`tll_id`, `tll_led_id`, `tll_pan`, `tll_tan`, `tll_gstin`, `tll_state_code` FROM `tbl_led_legal`
        $legalData['tll_pan'] = $this->request->getPost('agentPan');
        $MasterModel = new UserModel();
        $MasterModel->updateLedger($postData, $ledgerData, $legalData, $led_id);
        $data['agentList'] = $MasterModel->getLedger();
        echo json_encode($data);
    }

    // // changeFYStatusAjax

    function changeAgentStatusAjax()
    {
        $where['leg_id'] = $this->request->getPost('agentIdForStatus');
        $postData['leg_status'] = $this->request->getPost('acceessStatus');
        $table = 'tbl_ledger';
        $MasterModel = new UserModel();
        $MasterModel->updateTableData($table, $where, $postData);
        $data['agentList'] = $MasterModel->getLedger();
        echo json_encode($data);
    }

    // ************************ customer/supplier Master ***************************


    function customerMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/customerMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfCustomerJsonAjax()
    {
        $MasterModel = new UserModel();
        $data['customerList'] = $MasterModel->getLedger([2, 3, 4]);
        $data['states'] = $MasterModel->getResultWhereData('mst_state', ['state_status' => 1]);
        return json_encode($data);
    }

    function saveCustomerDataAjax()
    {
        //`tlc_id`, `tlc_led_id`, `tlc_phone`, `tlc_email`, `tlc_address`, `tlc_city`, `tlc_state`, `tlc_pin` FROM `tbl_led_contact`
        $postData['tlc_short_code'] = $this->request->getPost('shortCode');
        $postData['tlc_email'] = $this->request->getPost('customerEmail');
        $postData['tlc_phone'] = $this->request->getPost('customerPhone');
        $postData['tlc_con_person'] = $this->request->getPost('customerPerson');
        $postData['tlc_address'] = $this->request->getPost('customerAddress');
        $postData['tlc_city'] = $this->request->getPost('customerTown');
        $postData['tlc_pin'] = $this->request->getPost('customerPin');
        $postData['tlc_state'] = $this->request->getPost('customerState');

        // `leg_id`, `leg_name`, `leg_type`, `leg_status`, `leg_added_by`, `leg_timeStamp` FROM `tbl_ledger` 
        $ledgerData['leg_name'] = $this->request->getPost('customerName');
        $ledgerData['leg_type'] = $this->request->getPost('ledgerType');
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        //`tll_id`, `tll_led_id`, `tll_pan`, `tll_tan`, `tll_gstin`, `tll_state_code` FROM `tbl_led_legal`
        $legalData['tll_pan'] = $this->request->getPost('customerPan');
        $legalData['tll_gstin'] = $this->request->getPost('customerGST');
        $MasterModel = new UserModel();
        $MasterModel->saveLedger($postData, $ledgerData, $legalData);
        $data['customerList'] = $MasterModel->getLedger([2, 3, 4]);

        echo json_encode($data);
    }

    function updateCustomerDataAjax()
    {
        $led_id = $this->request->getPost('ledgerId');
        $postData['tlc_short_code'] = $this->request->getPost('shortCode');
        $postData['tlc_email'] = $this->request->getPost('customerEmail');
        $postData['tlc_phone'] = $this->request->getPost('customerPhone');
        $postData['tlc_con_person'] = $this->request->getPost('customerPerson');
        $postData['tlc_address'] = $this->request->getPost('customerAddress');
        $postData['tlc_city'] = $this->request->getPost('customerTown');
        $postData['tlc_pin'] = $this->request->getPost('customerPin');
        $postData['tlc_state'] = $this->request->getPost('customerState');

        // `leg_id`, `leg_name`, `leg_type`, `leg_status`, `leg_added_by`, `leg_timeStamp` FROM `tbl_ledger` 
        $ledgerData['leg_name'] = $this->request->getPost('customerName');
        $ledgerData['leg_type'] = $this->request->getPost('ledgerType');
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        //`tll_id`, `tll_led_id`, `tll_pan`, `tll_tan`, `tll_gstin`, `tll_state_code` FROM `tbl_led_legal`
        $legalData['tll_pan'] = $this->request->getPost('customerPan');
        $legalData['tll_gstin'] = $this->request->getPost('customerGST');
        $MasterModel = new UserModel();
        $MasterModel->updateLedger($postData, $ledgerData, $legalData, $led_id);
        $data['customerList'] = $MasterModel->getLedger([2, 3, 4]);

        echo json_encode($data);
    }

    // // changeFYStatusAjax

    function changeCustomerStatusAjax()
    {
        $where['leg_id'] = $this->request->getPost('customerIdForStatus');
        $postData['leg_status'] = $this->request->getPost('acceessStatus');
        $table = 'tbl_ledger';
        $MasterModel = new UserModel();
        $MasterModel->updateTableData($table, $where, $postData);

        $data['customerList'] = $MasterModel->getLedger([2, 3, 4]);

        echo json_encode($data);
    }
}
