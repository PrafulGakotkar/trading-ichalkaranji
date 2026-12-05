<?php

namespace App\Models\Master;

use App\Models\CommonModal;

class UserModel extends CommonModal
{


    function getUserListData($userRole)
    {
        $builder = $this->db->table('user_tblregistration as a');
        $builder->select('a.userId,a.userRefId,a.userFirstName,a.userMobile,a.userEmail,a.userDOB,a.userGender,a.userRole,a.userStatus,GROUP_CONCAT(c.menuGroupName SEPARATOR \',\') as menuGroupNamesList,GROUP_CONCAT(c.menuGroupId SEPARATOR \',\') AS menuGroupIdList,d.*');
        $builder->join('menu_usergroupmapping as b', 'a.userId=b.meur_userId', 'left');
        $builder->join('menu_rolegroup as c', 'b.meur_menuGroupId=c.menuGroupId', 'left');
        $builder->join('tbl_led_contact as d', 'a.ledg_ref_id=d.tlc_led_id', 'left');
        if ($userRole == 1) {
            $builder->whereIn('a.userRole', [2, 3, 4, 5, 6]);
        } else {
            $builder->whereIn('a.userRole', [2, 3, 4]);
        }
        $builder->orderBy('a.userId');
        $builder->groupBy('a.userId');
        return $builder->get()->getResult();
    }

    function saveCRMUserDataWithMenuAutoAssign($postData, $contactData, $ledgerData, $allocationData)
    {
        $this->db->transStart();
        #insert Ledger Value
        $ledgerId = $this->saveTableData($ledgerData, 'tbl_ledger');
        $today = date('YmdHi');
        $startDate = date('YmdHi', strtotime('2012-03-14 09:06:00'));
        $range = $today - $startDate;
        $crestedIUserId = rand(0, $range);
        $randomHashTag = md5(rand()); //generate random number
        $randSecTag = crypt(100, $randomHashTag); // random Secutiry tag with crypt
        $postData['userRefId'] = $crestedIUserId;
        $postData['userPassword'] = md5('Profit@123');
        $postData['userRegistrationDate'] = date('Y-m-d');
        $postData['randomHashTag'] = $randomHashTag;
        $postData['randSecTag'] = $randSecTag;
        $postData['userStatus'] = 1;
        $postData['ledg_ref_id'] = $ledgerId;
        $userId = $this->saveTableData($postData, 'user_tblregistration');
        // upload registration understand the user registration
        $contactData['tlc_led_id'] = $ledgerId;
        $this->saveTableData($contactData, 'tbl_led_contact');

        // get allocated menu to user 
        $roleBasedAllocatedData = $this->getResultWhereData('menu_auto_role_based', ['roleId' => $postData['userRole']]);

        if (!empty($roleBasedAllocatedData)) {
            $output = [];
            foreach ($roleBasedAllocatedData as $da) {
                $data = array(
                    'meur_userId' => $userId,
                    'meur_menuGroupId' => $da->auto_menuGroupId,
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_usergroupmapping', $output);
        }
        // Add location to users 
        if (!empty($allocationData)) {
            $outputShop = [];
            foreach ($allocationData as $key => $val) {
                $data = array(
                    'usm_userId' => $userId,
                    'usm_facilityId' => $val,
                    'usm_timeStamp' => date('Y-m-d H:i:s'),
                );
                $outputShop[] = $data;
            }
            $this->bulkInsertTable('user_shop_mapping', $outputShop);
        }
        $this->db->transComplete();
        return $userId;
    }

    function updateCRMUserDataWithMenuAutoAssign($postData, $contactData, $ledgerData, $allocationData, $userId)
    {
        $this->db->transStart();
        #get Ledger Id for User
        $userRegData = $this->getRowTableData('user_tblregistration', ['userId' => $userId]);
        $ledgerId = $userRegData->ledg_ref_id;
        #update ledger data
        $this->updateTableData('tbl_ledger', ['leg_id' => $ledgerId], $ledgerData);
        #update User Data
        $this->updateTableData('user_tblregistration', ['userId' => $userId], $postData);
        #update contact data
        $this->updateTableData('tbl_led_contact', ['tlc_led_id' => $ledgerId], $contactData);
        # delete previous allocated menu
        $this->deleteDataWithWhere('menu_usergroupmapping', ['meur_userId' => $userId]);
        # delete previous allocated shops
        $this->deleteDataWithWhere('user_shop_mapping', ['usm_userId' => $userId]);
        // get allocated menu to user 
        $roleBasedAllocatedData = $this->getResultWhereData('menu_auto_role_based', ['roleId' => $postData['userRole']]);

        if (!empty($roleBasedAllocatedData)) {
            $output = [];
            foreach ($roleBasedAllocatedData as $da) {
                $data = array(
                    'meur_userId' => $userId,
                    'meur_menuGroupId' => $da->auto_menuGroupId,
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_usergroupmapping', $output);
        }
        // Add location to users 
        if (!empty($allocationData)) {
            $outputShop = [];
            foreach ($allocationData as $key => $val) {
                $data = array(
                    'usm_userId' => $userId,
                    'usm_facilityId' => $val,
                    'usm_timeStamp' => date('Y-m-d H:i:s'),
                );
                $outputShop[] = $data;
            }
            $this->bulkInsertTable('user_shop_mapping', $outputShop);
        }
        $this->db->transComplete();
        return $userId;
    }
    function saveLedger($postData, $ledgerData, $legalData)
    {
        // $this->db->transStart();
        $led_id =  $this->saveTableData($ledgerData, 'tbl_ledger');
        $postData['tlc_led_id'] = $led_id;
        $this->saveTableData($postData, 'tbl_led_contact');
        $legalData['tll_led_id'] = $led_id;
        $ledId =  $this->saveTableData($legalData, 'tbl_led_legal');
        return $ledId;
        // $this->db->transComplete();
    }
    function updateLedger($postData, $ledgerData, $legalData, $led_id)
    {
        $this->db->transStart();
        $this->updateTableData('tbl_ledger', ['leg_id' => $led_id], $ledgerData);
        $legContactData = $this->getRowTableData('tbl_led_contact', ['tlc_led_id' => $led_id]);
        if ($legContactData) {
            $this->updateTableData('tbl_led_contact', ['tlc_led_id' => $led_id], $postData);
        } else {
            $postData['tlc_led_id'] = $led_id;
            $this->saveTableData($postData, 'tbl_led_contact');
        }
        $legLegData = $this->getRowTableData('tbl_led_legal', ['tll_led_id' => $led_id]);
        if ($legLegData) {
            $this->updateTableData('tbl_led_legal', ['tll_led_id' => $led_id], $legalData);
        } else {
            $legalData['tll_led_id'] = $led_id;
            $this->saveTableData($legalData, 'tbl_led_legal');
        }
        $this->db->transComplete();
        return $led_id;
    }
    function getLedger($type = [10])
    {
        return $builder = $this->db->table('tbl_ledger as a')
            ->select()
            ->join('tbl_led_contact as b', 'b.tlc_led_id = a.leg_id', 'left')
            ->join('tbl_led_legal as c', 'c.tll_led_id = b.tlc_led_id', 'left')
            ->whereIn('a.leg_type', $type)
            ->where('a.leg_status', 1)
            ->orderBy('a.leg_id')
            ->get()->getResult();
    }
}
