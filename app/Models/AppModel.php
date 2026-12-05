<?php

namespace App\Models;

use App\Models\CommonModal;

class AppModel extends CommonModal
{

    function getUserData($userId)
    {
        $builder = $this->db->table('user_tblregistration as a');
        $builder->select('a.userId,a.userRefId,a.userFirstName,a.userMobile,a.userEmail,a.userDOB,a.userGender,a.userRole,a.userStatus,GROUP_CONCAT(c.menuGroupName SEPARATOR \',\') as menuGroupNamesList,GROUP_CONCAT(c.menuGroupId SEPARATOR \',\') AS menuGroupIdList,d.*');
        $builder->join('menu_usergroupmapping as b', 'a.userId=b.meur_userId', 'left');
        $builder->join('menu_rolegroup as c', 'b.meur_menuGroupId=c.menuGroupId', 'left');
        $builder->join('tbl_led_contact as d', 'a.ledg_ref_id=d.tlc_led_id', 'left');
        $builder->where('a.userId', $userId);
        $builder->orderBy('a.userId');
        $builder->groupBy('a.userId');
        return $builder->get()->getRow();
    }
    // Get Losing Session Details-----------------------------------------
    function getSessionData($userId)
    {
        return $this->db->table('user_logged_sessions as a')
            ->where('a.loggedUserId', $userId)
            ->orderBy('a.loggedDateTime', 'DESC')
            ->limit(15)
            ->get()->getResult();
    }
}
