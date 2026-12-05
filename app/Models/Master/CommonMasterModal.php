<?php

namespace App\Models\Master;

use App\Models\CommonModal;

class CommonMasterModal extends CommonModal
{
    // Location Management 
    function getListOfRoomsLocationData($labId, $roomType)
    {
        $builder = $this->db->table('mst_room_location as a, mst_room as b');
        $builder->where('b.lab_id', $labId);
        $builder->where('a.loc_room_id=b.room_id');

        if ($roomType) {
            $builder->where('b.room_type', $roomType);
        }
        return $builder->get()->getResult();
    }
    function getListOfPreserveAndDisposeRoomAndLoData($labId, $roomType)
    {
        $builder = $this->db->table('mst_room_location as a, mst_room as b');
        $builder->where('b.lab_id', $labId);
        $builder->where('a.loc_room_id=b.room_id');
        $builder->whereIn('b.room_type', $roomType);
        return $builder->get()->getResult();
    }
    function getListOfLocation($labId)
    {
        $builder = $this->db->table('mst_room_location as a, mst_room as b');
        $builder->where('b.lab_id', $labId);
        $builder->where('a.loc_room_id=b.room_id');
        $builder->where('b.room_status', 1);
        return $builder->get()->getResult();
    }
}
