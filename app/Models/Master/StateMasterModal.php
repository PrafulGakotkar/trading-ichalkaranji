<?php

namespace App\Models\Master;

use App\Models\CommonModal;

class StateMasterModal extends CommonModal
{
    function getStateDistrictTahasilData()
    {
        return $this->db->table('mst_state as a')
            ->where('a.state_status', 1)
            ->join('mst_district as b', 'a.stateId = b.district_state AND b.district_status=1', 'left')
            ->join('mst_tahasil as c', 'b.district_id = c.tahasil_district AND c.tahasil_status=1', 'left')
            ->get()
            ->getResult();
    }
}
