<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModal extends Model
{

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        // $session = \Config\Services::session();
    }
    function saveTableData($valueArray, $table)
    {
        $this->db->table($table)->insert($valueArray);
        return $this->db->insertId();
    }
    function getTableData($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getRow();
    }
    function updateTableData($table, $where, $value)
    {
        $this->db->table($table)->where($where)->update($value);
    }

    function getRowTableData($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getRow();
    }
    function getRowTableWithOrderData($table, $where, $orderby, $pattern)
    {
        return $this->db->table($table)->where($where)->orderBy($orderby, $pattern)->get()->getRow();
    }
    function getResultData($table)
    {
        return $this->db->table($table)->get()->getResult();
    }
    function getResultWhereData($table, $where)
    {
        return $this->db->table($table)->where($where)->get()->getResult();
    }
    function getResultWhereInData($table, $whereIn)
    {
        return $this->db->table($table)->whereIn($whereIn)->get()->getResult();
    }
    function getResultWhereWithOrderData($table, $where, $orderby, $pattern)
    {
        return $this->db->table($table)->where($where)->orderBy($orderby, $pattern)->get()->getResult();
    }
    function getResultWithOrderData($table, $orderby, $pattern)
    {
        return $this->db->table($table)->orderBy($orderby, $pattern)->get()->getResult();
    }
    function updateStatus($table, $whereArray, $dataArray)
    {
        $this->db->table($table)->where($whereArray)->update($dataArray);
        return 2;
    }
    function updateAllStatus($table, $dataArray)
    {
        $this->db->table($table)->update($dataArray);
        return 2;
    }

    function deleteDataWithWhere($table, $where)
    {
        $this->db->table($table)->where($where)->delete();
    }
    function deleteDataWithWhereIn($table, $on, $where)
    {
        $this->db->table($table)->whereIn($on, $where)->delete();
    }
    function bulkUpdateTable($table, $output, $key)
    {
        $this->db->table($table)->updateBatch($output, $key);
        return 2;
    }
    function bulkInsertTable($table, $output)
    {
        $this->db->table($table)->insertBatch($output);
    }
    function countNoOfEntries($table, $where)
    {
        return $this->db->table($table)->where($where)->countAllResults();
    }
    function getUserMenuDetailData()
    {

        if (!empty($_COOKIE['_HEID']) && !empty($_COOKIE['hashTag']) && !empty($_COOKIE['secCheck']) && !empty($_COOKIE['sessionId'])) {
            $enCodeduserId = $_COOKIE['_HEID'];
            $userId = convert_uudecode($enCodeduserId);
            $builder = $this->db->table('user_tblregistration as a,menu_usergroupmapping as b,menu_groupmapping as c,menu_main as d,user_logged_sessions as bb');
            // $this->db->select('d.*');
            $builder->select('a.userRefId,a.userId,a.userFirstName,a.userProfilePhoto,a.userGender,a.userRole,a.randSecTag,a.randomHashTag,a.defaultShopId,a.ledg_ref_id,bb.sessionExpiry,b.*,c.*,d.*,xx.compName');
            $builder->where('a.userRefId', $userId);
            $builder->where('a.userId=b.meur_userId');
            $builder->where('a.userId=bb.loggedUserId');
            $builder->where('b.meur_menuGroupId=c.mapped_groupId');
            $builder->where('c.mapped_menuId=d.menuId');
            $builder->where('d.menuStatus', 1);
            $builder->orderBy('d.menuId', 'asc');
            $builder->groupBy('d.menuId');
            $builder->join('mst_shop as xx', 'a.defaultShopId=xx.compid', 'left');
            return $builder->get()->getResult();
        }
    }
}