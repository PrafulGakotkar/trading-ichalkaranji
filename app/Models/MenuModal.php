<?php

namespace App\Models;

use App\Models\CommonModal;

class MenuModal extends CommonModal
{
    function getLastPositionNoData()
    {
        return $this->db->table('menu_main')->select('COALESCE(menuPosition,0) as menuPosition')->orderBy('menuPosition', 'desc')->get()->getRow();
    }
    function getMenuListData()
    {
        return $this->db->table('menu_main')->orderBy('menuPosition', 'asc')->get()->getResult();
    }

    function saveRoleMenuGroupData($postData, $menuGroupedIds, $accessData)
    {
        $this->db->transStart();
        $roleGroupId = $this->saveTableData($postData, $table = 'menu_rolegroup');

        if (!empty($menuGroupedIds)) {
            $output = [];
            for ($i = 0; $i < sizeof($menuGroupedIds); $i++) {
                $data = array(
                    'mapped_groupId' => $roleGroupId,
                    'mapped_menuId' => $menuGroupedIds[$i],
                    'mapped_excess' => $accessData[$i],
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_groupmapping', $output);
        }
        $this->db->transComplete();
    }
    function getMenuGroupListData()
    {
        return $this->db->table('menu_rolegroup as a,menu_groupmapping as b')
            ->select('a.*,count(DISTINCT b.groupMapId) as noOfMenus')
            ->where('a.menuGroupId=b.mapped_groupId')
            ->groupBy('a.menuGroupId')
            ->get()
            ->getResult();
    }
    function updateRoleMenuGroupData($postData, $menuGroupedIdsArray, $accessDataArray, $where)
    {
        $this->db->transStart();
        $roleGroupId = $this->updateTableData($table = 'menu_rolegroup', $where, $postData);
        $this->deleteDataWithWhere('menu_groupmapping', ['mapped_groupId' => $where['menuGroupId']]);
        if (!empty($menuGroupedIdsArray)) {
            $output = [];
            for ($i = 0; $i < sizeof($menuGroupedIdsArray); $i++) {
                $data = array(
                    'mapped_groupId' => $where['menuGroupId'],
                    'mapped_menuId' => $menuGroupedIdsArray[$i],
                    'mapped_excess' => $accessDataArray[$i],
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_groupmapping', $output);
        }
        $this->db->transComplete();
    }

    function getUserMenuGroupListData()
    {
        return $this->db->table('user_tblregistration as a')
            ->select('a.userId,a.userFirstName,a.userRole,GROUP_CONCAT(c.menuGroupName SEPARATOR \',\') as menuGroupNamesList,GROUP_CONCAT(c.menuGroupId SEPARATOR \',\') AS menuGroupIdList')
            ->join('menu_usergroupmapping as b', 'a.userId=b.meur_userId', 'left')
            ->join('menu_rolegroup as c', 'b.meur_menuGroupId=c.menuGroupId', 'left')
            ->orderBy('a.userId')
            ->groupBy('a.userId')
            ->get()->getResult();
    }

    function saveUserAllocatedMelueRoleGroupData($meur_userId, $meur_menuGroupId)
    {
        $this->db->transStart();
        $this->deleteDataWithWhere('menu_usergroupmapping', ['meur_userId' => $meur_userId]);
        if (!empty($meur_menuGroupId)) {
            $output = [];
            for ($i = 0; $i < sizeof($meur_menuGroupId); $i++) {
                $data = array(
                    'meur_userId' => $meur_userId,
                    'meur_menuGroupId' => $meur_menuGroupId[$i],
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_usergroupmapping', $output);
        }
        $this->db->transComplete();
    }

    function menuAutoAllocationResult()
    {
        return $this->db->table('menu_auto_role_based as a')
            ->select('a.roleId,GROUP_CONCAT(c.menuGroupName SEPARATOR \',\') as menuAutoGroupNamesList,GROUP_CONCAT(c.menuGroupId SEPARATOR \',\') AS menuAutoGroupIdList')
            ->join('menu_rolegroup as c', 'a.auto_menuGroupId=c.menuGroupId', 'left')
            ->orderBy('a.roleId')
            ->groupBy('a.roleId')
            ->get()->getResult();
    }

    function saveAutoAllocatedMenuRoleGroupData($roleId, $auto_menuGroupId)
    {
        $this->db->transStart();
        $this->deleteDataWithWhere('menu_auto_role_based', ['roleId' => $roleId]);
        if (!empty($auto_menuGroupId)) {
            $output = [];
            for ($i = 0; $i < sizeof($auto_menuGroupId); $i++) {
                $data = array(
                    'roleId' => $roleId,
                    'auto_menuGroupId' => $auto_menuGroupId[$i],
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('menu_auto_role_based', $output);
        }
        $this->db->transComplete();
    }
    function userDashboardShortcuts($userId)
    {
        return $this->db->table('menu_rolegroup as a, menu_shortcuts as b, menu_usergroupmapping as c')
            ->select('b.*,a.menuGroupName')
            ->where('a.menuGroupId = b.ms_role_group_id')
            ->where('a.menuGroupId = c.meur_menuGroupId ')
            ->where('c.meur_userId', $userId)
            ->where('b.ms_status', 1)
            ->groupBy('b.shortcut_id')
            ->get()->getResult();
    }
    function getShortcutsListData()
    {
        return $this->db->table('menu_shortcuts as a,menu_rolegroup as b')
            ->where('a.ms_role_group_id=b.menuGroupId')
            ->groupBy('a.shortcut_id')
            ->get()->getResult();
    }
}
