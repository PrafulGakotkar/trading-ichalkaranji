<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class PEPrintModal extends CommonModal
{

    
    function getItemLevelData($poId)
    {
        return $this->db->table('po_item_level as a')
            ->select('a.*,b.*,c.uni_code')
            ->where('a.poit_po_id', $poId)
            ->join('mst_items as b', 'a.poit_item= b.item_id ', 'left') // join tnx type
            ->join('mst_units as c', 'a.poit_unit= c.munId ', 'left') // join tnx type
            ->get()->getResult();
    }

    function getCompanyData($status = 1)
    {
        return $this->db->table('mst_shop as a')
            ->select('a.*')
            ->where('a.compStatus', $status)

            ->get()->getResult();
    }


    // ===========================Pruchase Entry 

    function getPEInvoiceLevelData($poId)
    {
        return $this->db->table('inward_invoice_level as a,inward_invoice_level_trail as b')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.*,e.leg_name as agentName,j.*,j.tlc_state as supStateCode, d.leg_name as suppName,f.*,k.userFirstName,c.*,g.tll_gstin,l.poi_po_no,l.poi_date,m.userFirstName as createdBy,n.trans_comp_name')
            ->where('a.inw_id =b.inw_id')
            ->where('a.inw_id', $poId)
            ->join('tbl_ledger as d', 'a.inw_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.inw_agent=  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.inw_shop_id= f.compId ', 'left') // join shop 
            ->join('tbl_led_contact as j', 'a.inw_supplier= j.tlc_led_id ', 'left') // join Contact 
            ->join('user_tblregistration as k', 'a.inw_approved_by= k.userId ', 'left') // join added by
            ->join('user_tblregistration as m', 'a.inw_added_by= m.userId ', 'left') // join added by
            ->join('mst_shop as c', 'a.inw_shop_id= c.compId ', 'left') // join Contact
            ->join('tbl_led_legal as g', 'j.tlc_led_id= g.tll_led_id ', 'left') // join Contact
            ->join('po_invoice_level as l', 'a.inw_ref_po= l.poi_id ', 'left') // join Contact
            ->join('mst_trans as n', 'a.inw_pay_term= n.trans_id ', 'left') // join Contact
            ->get()
            ->getRow();
    }

    function getPEItemLevelData($poId)
    {
        return $this->db->table('inward_item_level as a')
            // ->select('a.*,b.*,c.*,d.thl_hsn,rm.*')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn,e.item_img')
            ->where('a.init_inw_id', $poId)
            ->join('mst_items as b', 'a.init_mat_id = b.item_id ', 'left') // join tnx type
            ->join('item_imgs as e', 'b.item_id= e.item_img_id ', 'left') // join Item table
            ->join('mst_units as c', 'a.init_unit= c.munId ', 'left') // join Units
            ->join('tbl_hsn_ledger as d', 'a.init_hsn= d.thl_hsn_id ', 'left') // join HSN
            ->get()->getResult();
    }
    

}
