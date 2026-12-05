<?php

namespace App\Models;

use App\Models\CommonModal;

class LoginModel extends CommonModal
{

    //check user validty is e hold values in \cookies
    public function checkUserValidityData()
    {
        $enCodeduserId = $_COOKIE['_HEID'];
        $userId = convert_uudecode($enCodeduserId);
        $randHashTag = $_COOKIE['hashTag'];
        $randSecCheck = $_COOKIE['secCheck'];
        $sessionId = $_COOKIE['sessionId'];
        $whereCondition = array(
            'user_tblregistration.userRefId' => $userId,
            'user_tblregistration.randomHashTag' => $randHashTag,
            'user_tblregistration.randSecTag' => $randSecCheck,
            'user_tblregistration.userStatus' => 1,
            'b.loogedSeesionId' => $sessionId,
            'b.loggedStatus' => 1
        );
        $builder = $this->db->table('user_tblregistration,user_logged_sessions as b');
        $builder->select('user_tblregistration.userRefId,user_tblregistration.userId,user_tblregistration.userProfilePhoto,user_tblregistration.userFirstName,user_tblregistration.userRole,user_tblregistration.randSecTag,user_tblregistration.randomHashTag,user_tblregistration.defaultShopId,b.sessionExpiry,xx.compName');
        $builder->where($whereCondition);
        $builder->where('user_tblregistration.userId = b.loggedUserId');
        $builder->join('mst_shop as xx', 'user_tblregistration.defaultShopId=xx.compid', 'left');
        // return $builder->get()->getResult();
        return $builder->get()->getRow();
    }

    function checkUSerEmail($pEmail)
    {
        return $this->db->table('user_tblregistration')->where('userEmail', $pEmail)->countAllResults();
    }
    function checkUSerPhone($phoneNumber)
    {
        return $this->db->table('user_tblregistration')->where('userMobile', $phoneNumber)->countAllResults();
    }
    function checkUserReferralId($referralCode)
    {
        return $this->db->table('user_tblregistration')->where('userRefId', $referralCode)->get()->getRow();
    }
    function checkPasswordData($pEmail)
    {
        return $this->db->table('user_tblregistration')->where('userEmail', $pEmail)->get()->getRow();
    }
    // Check Referral For Email
    function checkUSerEmailReferralOnRegistration($pEmail)
    {
        return $this->db->table('referral_tbl as a')
            ->select('a.*,b.userRefId')
            ->where('a.ref_email', $pEmail)
            ->join('user_tblregistration as b', 'a.ref_assigned_to=b.userId', 'left')
            ->get()->getRow();
    }
    // Check Referral For Phone
    function checkUSerPhoneReferralOnRegistration($phoneNumber)
    {
        return $this->db->table('referral_tbl as a')
            ->select('a.*,b.userRefId')
            ->where('a.ref_phone', $phoneNumber)
            ->join('user_tblregistration as b', 'a.ref_assigned_to=b.userId', 'left')
            ->get()->getRow();
    }
    function generatePasswordResetToken($userId)
    {
        $tokenOtp = mt_rand(1000, 9999);
        $tokenArray = array(
            'user_id' => $userId,
            'token_no' => md5(rand()),
            'token_otp' => $tokenOtp,
            'token_time' => date('Y-m-d H:i:s'),
        );
        $this->db->table('forgot_pass_token')->insert($tokenArray);
        $tokenId = $this->db->insertID();
        return $this->db->table('forgot_pass_token')->where('token_id ', $tokenId)->get()->getRow();
    }
    function getValidUserDataForToken($tokenno, $userid)
    {
        return $this->db->table('forgot_pass_token as a, user_tblregistration as b')
            ->where('a.user_id =b.userId')
            ->where('a.token_no', $tokenno)
            ->where('b.userRefId', $userid)
            ->get()->getRow();
    }


    public function checkUserValuesForLogin($userid, $password)
    {
        $whereCondition = array(
            'userEmail' => $userid,
            'userPassword' => $password,
        );
        $builder = $this->db->table('user_tblregistration');
        $builder->select('userFirstName,userRole,userRefId,randSecTag,randomHashTag,userId');
        $builder->where($whereCondition);
        return $builder->get()->getRow();
    }

    //check User Access
    function checkUserAccesData($moduleController)
    {
        $enCodeduserId = $_COOKIE['_HEID'];
        $userId = convert_uudecode($enCodeduserId);
        return $this->db->table('tbl_menu as a,tbl_menugroupusermapping as b,tbl_menugroupmapping as c,user_tblregistration as d')
            ->select('c.accessType')
            ->where('a.contoroller', $moduleController)
            ->where('d.userId', $userId)
            ->where('b.userId = d.id')
            ->where('b.menuGroupId=c.groupId')
            ->where('c.menuId=a.id')
            ->get()
            ->getRow()
            ->accessType;
    }

    function userRegistationData($userFN, $middleName, $lastName, $username, $phoneReg, $password, $role)
    {
        $today = date('YmdHi');
        $startDate = date('YmdHi', strtotime('2012-03-14 09:06:00'));
        $range = $today - $startDate;
        $crestedIUserId = rand(0, $range);
        $randomHashTag = md5(rand()); //generate random number
        $randSecTag = crypt(100, $randomHashTag); // random Secutiry tag with crypt

        $userData = array(
            'userRefId' => $crestedIUserId,
            'userFirstName' => $userFN,
            'userEmail' => $username,
            'userMobile' => $phoneReg,
            'userRole' => $role,
            'userPassword' => $password,
            'randomHashTag' => $randomHashTag,
            'randSecTag' => $randSecTag,
            'isVerified' => 1,
            'adminId' => 1,
            'franchiseId' => 1,
        );
        $builder = $this->db->table('user_tblregistration')->insert($userData);
        return $userId = $this->db->insertID();
    }
    function saveWebUserRegistrationData($userFN, $username, $phoneReg, $password, $role, $referralCode)
    {
        $today = date('YmdHi');
        $startDate = date('YmdHi', strtotime('2012-03-14 09:06:00'));
        $range = $today - $startDate;
        $crestedIUserId = rand(0, $range);
        $randomHashTag = md5(rand()); //generate random number
        $randSecTag = crypt(100, $randomHashTag); // random Secutiry tag with crypt

        $userData = array(
            'userRefId' => $crestedIUserId,
            'userFirstName' => $userFN,
            'userEmail' => $username,
            'userMobile' => $phoneReg,
            'userRole' => $role,
            'userPassword' => md5($password),
            'randomHashTag' => $randomHashTag,
            'randSecTag' => $randSecTag,
            'userRegistrationDate' => date('Y-m-d'),
        );
        if (!empty($referralCode)) {
            $userData['referredBy'] = $referralCode;
        }
        $builder = $this->db->table('user_tblregistration')->insert($userData);
        return $userId = $this->db->insertID();
    }
    function userRegistationDatastudent($userFN, $username, $password, $role, $claroomId)
    {
        $today = date('YmdHi');
        $startDate = date('YmdHi', strtotime('2012-03-14 09:06:00'));
        $range = $today - $startDate;
        $crestedIUserId = rand(0, $range);
        $randomHashTag = md5(rand()); //generate random number
        $randSecTag = crypt(100, $randomHashTag); // random Secutiry tag with crypt

        $userData = array(
            'userId' => $crestedIUserId,
            'userFN' => $userFN,
            'emailId' => $username,
            'backEnd_role' => $role,
            'userLoginPassword' => $password,
            'randomHashTag' => $randomHashTag,
            'randSecTag' => $randSecTag,
            'verification' => 1,
            'classRoomId' => $claroomId,
        );
        $builder = $this->db->table('user_tblregistration')->insert($userData);
        return $userId = $this->db->insertID();
    }

    function getRegisteredUsersData()
    {
        return $this->db->table('user_tblregistration as a,erp_user as b')->where('a.erpUserId=b.erpUId')->get()->getResult();
    }
    function getUsersDataRow($userId)
    {
        return $this->db->table('user_tblregistration as a,erp_user as b')->where('a.erpUserId=b.erpUId')->where('a.id', $userId)->get()->getRow();
    }

    function
    updateUserData(
        $userName,
        $u_add1,
        $u_add2,
        $u_town,
        $u_pin,
        $u_state,
        $emailId,
        $phone,
        $userRole,
        $pass,
        $userid
    ) {
        $userData = array(
            'userName' => $userName,
            'emailId' => $emailId,
            'phone' => $phone,
            'backEnd_role' => $userRole,
            'userLoginPassword' => $pass,
        );

        $userData2 = array(
            'u_name' => $userName,
            'u_altName' => $userName,
            'u_email' => $emailId,
            'u_phone' => $phone,
            'u_add1' => $u_add1,
            'u_add2' => $u_add2,
            'u_town' => $u_town,
            'u_pin' => $u_pin,
            'u_state' => $u_state,
        );
        $builder = $this->db->table('user_tblregistration')->where('id', $userid)->update($userData);
        $erpUserId = $this->db->table('user_tblregistration')->where('id', $userid)->get()->getRow()->erpUserId;
        $builder2 = $this->db->table('erp_user')->where('erpUId', $erpUserId)->update($userData2);
        return 2;
    }

    function updateUserAccessData($userIdAccess, $acceessStatus)
    {
        $userData = array(
            'status' => $acceessStatus,
        );
        $builder = $this->db->table('user_tblregistration')->where('id', $userIdAccess)->update($userData);
        return 2;
    }
    ///0----------------------------------
    function checkTecherEamilAlreadyExist($username)
    {
        return $this->db->table('user_tblregistration')->where('emailId', $username)->countAllResults();
    }

    function getUserData($username)
    {
        return $this->db->table('user_tblregistration')->where('emailId', $username)->get()->getRow();
    }
}
