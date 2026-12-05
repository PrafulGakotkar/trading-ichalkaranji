<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class POPrintModal extends CommonModal
{

    function getTransactionListData($tnxType)
    {
        return $this->db->table('mst_tranx as a,mst_financial_year as b')
            ->select('a.*,b.start_date,b.end_date')
            ->where('a.tnx_fin_year = b.id')
            ->where('a.tnx_status', 1)
            ->whereIn('a.tnx_type', $tnxType)
            ->where('b.status', 1)
            ->get()
            ->getResult();
    }
    function getLastEntry($tnxType)
    {
        return $this->db->table('po_invoice_level as a')
            ->where('a.poi_tnx_type', $tnxType)
            ->orderBy('a.poi_id', 'desc')
            ->get()->getRow();
    }
    function getMasterForCustomerAgentData($leg_type)
    {
        return $this->db->table('tbl_ledger as a')
            ->whereIn('a.leg_type', $leg_type)
            ->where('a.leg_status', 1)
            ->get()->getResult();
    }
    // Save PO Data 
    function savePoData($postData)
    {
        $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $tnxType = $postData['poi_tnx_type'];
        $lastEntryData = $this->getLastEntry($tnxType);
        $tnxData = $this->getRowTableData('mst_tranx', ['tnx_id' => $tnxType]);
        if (!empty($lastEntryData)) {
            $incNo = $lastEntryData->poi_tnx_inc_no + 1;
            $poNo = $tnxData->tnx_prefix . $incNo . $tnxData->tnx_suffix;
        } else {
            $incNo = $tnxData->tnx_num_starter;
            $poNo = $tnxData->tnx_prefix . $tnxData->tnx_num_starter . $tnxData->tnx_suffix;
        }
        $postInvoiceData = [
            'poi_shop_id' => $postData['poi_shop_id'],
            'poi_tnx_type' => $postData['poi_tnx_type'],
            'poi_tnx_inc_no' => $incNo,
            'poi_po_no' => $poNo,
            'poi_date' => $postData['poi_date'],
            'poi_ref_doc' => $postData['poi_ref_doc'],
            'poi_ref_date' => $postData['poi_ref_date'],
            'poi_supplier' => $postData['poi_supplier'],
            'poi_agent' => $postData['poi_agent'],
            'poi_shop_del' => $postData['poi_shop_del'],
            'poi_pay_term' => $postData['poi_pay_term'],
            'poi_del_date' => $postData['poi_del_date'],
            'poi_del_at' => $postData['poi_del_at'],
            'poi_trans_on' => $postData['poi_trans_on'],
            'poi_trans_by' => $postData['poi_trans_by'],
            'poi_remark' => $postData['poi_remark'],
            'poi_added_by' => $postData['poi_added_by'],
        ];
        if (!empty($postData['poi_term_days'])) {
            $postInvoiceData['poi_term_days'] = $postData['poi_term_days'];
        }
        $invoiceId = $this->saveTableData($postInvoiceData, $table = 'po_invoice_level');

        $postInvoiceDataTrail = [
            'poi_id' => $invoiceId,
            'poi_item_total' => $postData['poi_item_total'],
            'poi_discount_per' => $postData['poi_discount_per'],
            'poi_discount_amt' => $postData['poi_discount_amt'],
            'poi_net_total' => $postData['poi_net_total'],
            'poi_gst_per' => $postData['poi_gst_per'],
            'poi_gst_amt' => $postData['poi_gst_amt'],
            'poi_frieght' => $postData['poi_frieght'],
            'poi_additional' => $postData['poi_additional'],
            'poi_round_status' => $postData['poi_round_status'],
            'poi_round_amt' => $postData['poi_round_amt'],
            'poi_total' => $postData['poi_total'],
        ];
        $this->saveTableData($postInvoiceDataTrail, $table = 'po_invoice_level_trail');

        // Separate item-level data (arrays)

        if (!empty($invoiceId)) {
            $output = [];
            for ($i = 0; $i < sizeof($postData['poit_item']); $i++) {
                $data = array(
                    'poit_po_id' => $invoiceId,
                    'poit_item' => $postData['poit_item'][$i],
                    'poit_qty' => $postData['poit_qty'][$i],
                    'poit_unit' => $postData['poit_unit'][$i],
                    'poit_rate' => $postData['poit_rate'][$i],
                    'poit_remark' => $postData['poit_remark'][$i]
                );
                $output[] = $data;
            }
            $this->bulkInsertTable('po_item_level', $output);
        }
        $this->db->transComplete(); // Transaction Ended
        return $invoiceId;
    }
    //  Get list of PO's
    function getListOfPos($listLimit, $statusArray)
    {
        $builder = $this->db->table('po_invoice_level as a,po_invoice_level_trail as b')
            ->select('a.poi_id,a.poi_po_no,a.poi_date,a.poi_status ,b.poi_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName')
            ->where('a.poi_id = b.poi_id')
            ->whereIn('a.poi_status', $statusArray)
            ->join('tbl_ledger as c', 'a.poi_supplier =c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.poi_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.poi_added_by =e.userId', 'left');
        if (!empty($listLimit)) {
            $builder->limit($listLimit);
        }
        $builder->orderBy('a.poi_id', 'desc');
        $builder->groupBy('a.poi_id');
        return $builder->get()->getResult();
    }
    //  Update PO Data  
    function updatePoData($postData)
    {
        $this->db->transStart(); // Transaction Started
        // Separate invoice-level data
        $postInvoiceData = [
            'poi_date' => $postData['poi_date'],
            'poi_ref_doc' => $postData['poi_ref_doc'],
            'poi_ref_date' => $postData['poi_ref_date'],
            'poi_supplier' => $postData['poi_supplier'],
            'poi_agent' => $postData['poi_agent'],
            'poi_shop_del' => $postData['poi_shop_del'],
            'poi_pay_term' => $postData['poi_pay_term'],
            'poi_del_date' => $postData['poi_del_date'],
            'poi_del_at' => $postData['poi_del_at'],
            'poi_trans_on' => $postData['poi_trans_on'],
            'poi_trans_by' => $postData['poi_trans_by'],
            'poi_remark' => $postData['poi_remark'],
        ];
        $poData = $this->getRowTableData('po_invoice_level', ['poi_id' => $postData['poId']]);
        if ($poData->poi_status == 2) { // if rejected then change status to amended
            $postInvoiceData['poi_status'] = 1;
            $table = 'po_rejection_amend_copy';
            $where = ['prac_po_id' => $postData['poId']];
            $orderby = 'prac_id';
            $pattern = 'DESC';
            $latestEntry = $this->getRowTableWithOrderData($table, $where, $orderby, $pattern);
            $this->updateTableData($table = 'po_rejection_amend_copy', ['prac_po_id' => $postData['poId'], 'prac_id' => $latestEntry->prac_id], ['prac_ammnded_by' => $postData['poi_trans_by'], 'prac_ammnded_date' => date('Y-m-d H:is')]);
        }

        if (!empty($postData['poi_term_days'])) {
            $postInvoiceData['poi_term_days'] = $postData['poi_term_days'];
        }
        $this->updateTableData($table = 'po_invoice_level', ['poi_id' => $postData['poId']], $postInvoiceData);

        $postInvoiceDataTrail = [
            'poi_item_total' => $postData['poi_item_total'],
            'poi_discount_per' => $postData['poi_discount_per'],
            'poi_discount_amt' => $postData['poi_discount_amt'],
            'poi_net_total' => $postData['poi_net_total'],
            'poi_gst_per' => $postData['poi_gst_per'],
            'poi_gst_amt' => $postData['poi_gst_amt'],
            'poi_frieght' => $postData['poi_frieght'],
            'poi_additional' => $postData['poi_additional'],
            'poi_round_status' => $postData['poi_round_status'],
            'poi_round_amt' => $postData['poi_round_amt'],
            'poi_total' => $postData['poi_total'],
        ];
        $this->updateTableData($table = 'po_invoice_level_trail', ['poi_id' => $postData['poId']], $postInvoiceDataTrail,);
        // Separate item-level data (arrays)
        $this->deleteDataWithWhere('po_item_level', ['poit_po_id' => $postData['poId']]);


        $output = [];
        for ($i = 0; $i < sizeof($postData['poit_item']); $i++) {
            $data = array(
                'poit_po_id' => $postData['poId'],
                'poit_item' => $postData['poit_item'][$i],
                'poit_qty' => $postData['poit_qty'][$i],
                'poit_unit' => $postData['poit_unit'][$i],
                'poit_rate' => $postData['poit_rate'][$i],
                'poit_remark' => $postData['poit_remark'][$i]
            );
            $output[] = $data;
        }
        $this->bulkInsertTable('po_item_level', $output);
        $this->db->transComplete(); // Transaction Ended
        return $postData['poId'];
    }

    // =================Get PO Approval Function
    function getPoInvoiceLevelData($poId)
    {
        return $this->db->table('po_invoice_level as a,po_invoice_level_trail as b')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.*,c.tnx_format_name, d.leg_name as suppName,e.leg_name as agentName,f.*,e.leg_name as delAtLoc,h.trans_comp_name,i.userFirstName,j.*,k.userFirstName as approvedByName,l.tll_gstin,m.trans_comp_name,n.leg_name,o.tlc_address as del_add,o.tlc_email as del_email,o.tlc_phone as del_mob,o.tlc_con_person as del_con_person,o.tlc_state as custStateCode,p.tll_gstin as del_gst,q.state_name')
            ->where('a.poi_id =b.poi_id')
            ->where('a.poi_id', $poId)
            ->join('mst_tranx as c', 'a.poi_tnx_type= c.tnx_id ', 'left') // join tnx type
            ->join('tbl_ledger as d', 'a.poi_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.poi_agent =  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.poi_shop_id = f.compId ', 'left') // join shop delivery at
            ->join('tbl_ledger as g', 'a.poi_del_at= g.leg_id ', 'left') // join delivery at
            ->join('mst_trans as h', 'a.poi_trans_by= h.trans_id ', 'left') // join transportation by
            ->join('user_tblregistration as i', 'a.poi_added_by= i.userId ', 'left') // join added by
            ->join('user_tblregistration as k', 'a.poi_approved_by= k.userId ', 'left') // join added by
            ->join('tbl_led_contact as j', 'a.poi_supplier= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as l', 'j.tlc_led_id= l.tll_led_id ', 'left') // join delivery at
            ->join('mst_trans as m', 'a.poi_trans_by= m.trans_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_ledger as n', 'a.poi_del_at= n.leg_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_contact as o', 'a.poi_del_at= o.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as p', 'a.poi_del_at= p.tll_led_id ', 'left') // join delivery at
            ->join('mst_state as q', 'f.compState= q.state_code ', 'left') // join delivery at


            ->get()
            ->getRow();
    }
    function getItemLevelData($poId)
    {
        return $this->db->table('po_item_level as a')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn,e.item_img')
            ->where('a.poit_po_id', $poId)
            ->join('mst_items as b', 'a.poit_item= b.item_id ', 'left') // join Item table
            ->join('mst_units as c', 'a.poit_unit= c.munId ', 'left') // join Unit table
            ->join('item_imgs as e', 'b.item_id= e.item_img_id ', 'left') // join Item table
            ->join('tbl_hsn_ledger as d', 'b.item_hsn= d.thl_hsn_id ', 'left') // join Unit table
            ->get()->getResult();
    }

    function getCompanyData($status = 1)
    {
        return $this->db->table('mst_shop as a')
            ->select('a.*')
            ->where('a.compStatus', $status)

            ->get()->getResult();
    }

    function getRejectedPoData($poId)
    {
        return $this->db->table('po_rejection_amend_copy as a')
            ->select('a.*,b.userFirstName as rejectedBy,c.userFirstName as poBy,c.userFirstName as amendedBy')
            ->where('a.prac_po_id', $poId)
            ->join('user_tblregistration as b', 'a.prac_rejected_by= b.userId ', 'left') // join tnx type
            ->join('user_tblregistration as c', 'a.prac_po_by= c.userId ', 'left') // join tnx type
            ->join('user_tblregistration as d', 'a.prac_ammnded_by= d.userId ', 'left') // join tnx type
            ->orderBy('a.prac_id', 'desc')
            ->get()->getResult();
    }
    // ===========================Pruchase Entry 
    function getLastEntryInward($tnxType)
    {
        return $this->db->table('inward_invoice_level as a')
            ->where('a.inw_tnx_type', $tnxType)
            ->orderBy('a.inw_id', 'desc')
            ->get()->getRow();
    }
    function getLastEntryRollStock($tnxType)
    {
        return $this->db->table('tbl_roll_stock as a')
            ->where('a.roll_tnx_id', $tnxType)
            ->orderBy('a.roll_id', 'desc')
            ->get()->getRow();
    }

    // ===========================Quotation ========================

    function getQuotInvoiceLevelData($poId)
    {
        return $this->db->table('quot_invoice_level as a,quot_invoice_level_trail as b')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.*,e.leg_name as agentName,d.leg_name as suppName,j.*,j.tlc_state as supStateCode,f.* ,c.userFirstName,g.tll_gstin,k.trans_comp_name')
            ->where('a.qoui_id', $poId)
            ->where('b.qoui_id', $poId)
            ->join('tbl_ledger as d', 'a.qoui_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.qoui_agent=  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.qoui_shop_id= f.compId ', 'left') // join shop 
            ->join('tbl_led_contact as j', 'a.qoui_supplier= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as g', 'g.tll_led_id= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('user_tblregistration as c', 'a.qoui_added_by= c.userId ', 'left') // join tnx type
            ->join('mst_trans as k', 'a.qoui_trans_by= k.trans_id ', 'left') // join Contact
            ->get()
            ->getRow();
    }

    function getQuotItemLevelData($poId)
    {
        return $this->db->table('quot_item_level as a')
            ->select('a.*,b.*,c.uni_name,d.*,e.item_img')
            ->where('a.qouit_quot_id', $poId)
            ->join('mst_items as b', 'a.qouit_item= b.item_id ', 'left') // join tnx type
            ->join('item_imgs as e', 'b.item_id= e.item_img_id ', 'left') // join Item table
            ->join('mst_units as c', 'a.qouit_unit= c.munId ', 'left') // join tnx type
            ->join('tbl_hsn_ledger as d', 'b.item_hsn= d.thl_hsn_id ', 'left') // join tnx type
            ->get()->getResult();
    }

    // ===========================Proforma  ========================

    function getProforInvoiceLevelData($poId)
    {
        return $this->db->table('proforma_invoice_level as a,proforma_invoice_level_trail as b')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.*,e.leg_name as agentName,d.leg_name as suppName,j.*,j.tlc_state as supStateCode,k.qoui_quot_no,k.qoui_date,g.tll_gstin,f.*,l.trans_comp_name,c.userFirstName,m.tlc_con_person as del_cont_per,m.tlc_phone as del_mob ,m.tlc_email as del_email,m.tlc_address as del_add,m.tlc_city as del_city,n.leg_name as del_supp,o.tll_gstin as del_gst')
            ->where('a.profo_id', $poId)
            ->where('b.profo_id', $poId)
            ->join('tbl_ledger as d', 'a.profo_supplier= d.leg_id ', 'left') // join supplier
            ->join('tbl_ledger as e', 'a.profo_agent=  e.leg_id', 'left') // join agent
            ->join('mst_shop as f', 'a.profo_shop_id= f.compId ', 'left') // join shop 
            ->join('tbl_led_contact as j', 'a.profo_supplier= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as g', 'g.tll_led_id= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('quot_invoice_level as k', ' a.profo_ref_quot = k.qoui_id', 'left') // join quotation    
            ->join('mst_trans as l', ' a.profo_trans_by = l.trans_id', 'left') // join Transporter
            ->join('user_tblregistration as c', 'a.profo_added_by= c.userId ', 'left') // join User
            ->join('tbl_led_contact as m', 'a.profo_delivery= m.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as o', 'm.tlc_led_id= o.tll_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_ledger as n', 'm.tlc_led_id=  n.leg_id', 'left') // join agent


            ->get()
            ->getRow();
    }

    function getProforItemLevelData($poId)
    {
        return $this->db->table('proforma_item_level as a')
            ->select('a.*,b.*,c.uni_name,e.item_img')
            ->where('a.proit_inw_id', value: $poId)
            ->join('mst_items as b', 'a.proit_mat_id= b.item_id ', 'left') // join tnx type
            // ->join('mst_items as b', 'a.proit_item_id= b.item_id ', 'left') // join tnx type
            ->join('item_imgs as e', 'b.item_id= e.item_img_id ', 'left') // join Item table
            ->join('mst_units as c', 'a.proit_unit= c.munId ', 'left') // join tnx type
            // ->join('tbl_hsn_ledger as d', 'b.item_hsn= d.thl_hsn_id ', 'left') // join tnx type
            ->get()->getResult();
    }
    function proformaRollLevelData($profoId)
    {
        return $this->db->table('proforma_item_roll_map as a')
            ->select('a.*, b.*, c.uni_name,d.item_color')
            ->where('a.pirm_inw_id', $profoId)
            ->join('tbl_roll_stock as b', 'a.pirm_roll_id = b.roll_id', 'left')
            ->join('mst_units as c', 'b.roll_unit = c.munId', 'left')
            ->join('mst_items as d', 'b.roll_mat_id = d.item_id', 'left')
            ->get()
            ->getResult();
    }
    // =================Get Stock Invoice level data  Function
    function getStockLevelData($poId)
    {
        return $this->db->table('trans_invoice_lavel as a')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,e.trans_comp_name as trans_comp_name,c.compAuthPer as toCompAuthper,c.compName as tocompName,c.compAdd as tocompAdd,c.compContact as tocompContact,c.compEmail as tocompEmail,d.compAuthPer as fromCompAuthper,d.compName as fromcompName,d.compAdd as fromcompAdd,d.compContact as fromcompContact,d.compEmail as fromcompEmail')
            ->where('a.til_id', $poId)
            ->join('mst_shop as c', 'a.til_to_shop_id= c.compId ', 'left') // join tnx type
            ->join('mst_shop as d', 'a.til_shop_id= d.compId ', 'left') // join tnx type
            ->join('mst_trans as e', 'a.til_transporter= e.trans_id ', 'left') // join tnx type
            ->get()
            ->getRow();
    }
    function getStockItemLevelData($poId)
    {
        return $this->db->table('trans_item_leval as a')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn')
            ->where('a.tr_til_id', $poId)
            ->join('tbl_roll_stock as b', 'a.tr_til_roll_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'b.roll_hsn= d.thl_hsn_id ', 'left') // join HSN table
            ->get()->getResult();
    }

    // =================Get Rejected data  Function
    function getRejectedStockLevelData($poId)
    {
        return $this->db->table('rejection_invoice_level as a')
            ->select('a.*,c.*,g.userFirstName')
            // ->select('a.*,e.trans_comp_name as trans_comp_name,c.compAuthPer as toCompAuthper,c.compName as tocompName,c.compAdd as tocompAdd,c.compContact as tocompContact,c.compEmail as tocompEmail,d.compAuthPer as fromCompAuthper,d.compName as fromcompName,d.compAdd as fromcompAdd,d.compContact as fromcompContact,d.compEmail as fromcompEmail')
            ->where('a.ril_id', $poId)
            ->join('mst_shop as c', 'a.ril_shop= c.compId ', 'left') // join tnx type
            ->join('user_tblregistration as g', 'a.ril_by= g.userId ', 'left') // join user type

            // ->join('mst_shop as d', 'a.til_to_shop_id= d.compId ', 'left') // join tnx type
            // ->join('mst_trans as e', 'a.til_transporter= e.trans_id ', 'left') // join tnx type
            ->get()
            ->getRow();
    }
    function getRejectedStockItemLevelData($poId)
    {
        return $this->db->table('rejection_item_level as a')
            //   ->select('a.*,b.*')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn')
            ->where('a.ri_ril_id', $poId)
            ->join('tbl_roll_stock as b', 'a.ri_roll_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'b.roll_hsn= d.thl_hsn_id ', 'left') // join HSN table
            ->get()->getResult();
    }

    // =================Get Physical Stock  data  Function
    function getPhysicalStockLevelData($poId)
    {
        return $this->db->table('physical_stock_invoice_level as a')
            ->select('a.*,c.*,g.userFirstName')
            ->where('a.ps_id', $poId)
            ->join('mst_shop as c', 'a.ps_shop= c.compId ', 'left') // join Shop type
            ->join('user_tblregistration as g', 'a.ps_added_by= g.userId ', 'left') // join user type
            ->get()
            ->getRow();
    }
    function getPhysicalStockItemLevelData($poId)
    {
        return $this->db->table('physical_stock_item_level as a')
            ->select('a.*,c.uni_code,d.thl_hsn,b.roll_no')
            // ->select('a.*,b.*,c.uni_code,d.thl_hsn')
            ->where('a.psi_ps_id', $poId)
            ->join('tbl_roll_stock as b', 'a.psi_mat_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_units as c', 'a.psi_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'a.psi_hsn= d.thl_hsn_id ', 'left') // join HSN table

            ->get()->getResult();
    }



    // ===========================Challan  ========================

    function getDeleveryChallanlData($dciId)
    {
        return $this->db->table('delivery_challan_invoice as a')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.*,c.*,d.leg_name as suppName,j.*,e.*,f.userFirstName as userName,h.tll_gstin,i.trans_comp_name')
            // ->select('a.*,b.*,e.leg_name as agentName,d.leg_name as suppName,j.*,f.compGst as compGst,f.compState,h.trans_comp_name ')
            ->where('a.dci_id', $dciId)
            ->join('proforma_invoice_level as b', 'a.dci_profo_id= b.profo_id ', 'left') // join Proforma
            ->join('tbl_ledger as d', 'b.profo_supplier= d.leg_id ', 'left') // join supplier
            ->join('delivery_challan_roll as e', 'a.dci_id=  e.dcr_id', 'left') // join Delevery challan roll
            ->join('tbl_led_contact as j', 'b.profo_supplier= j.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('tbl_led_legal as h', 'j.tlc_led_id= h.tll_led_id ', 'left') // join Shop type
            ->join('tbl_ledger as c', 'a.dci_by=  c.leg_id', 'left') // join agent
            ->join('user_tblregistration as f', 'a.dci_by=  f.userId', 'left') // join user registration
            ->join('proforma_invoice_level as g', 'a.dci_profo_id=  g.profo_id', 'left') // join user registration
            ->join('mst_trans as i', 'i.trans_id=  g.profo_trans_by', 'left') // join user registration
            ->get()
            ->getRow();
    }

    function getDeleveryChallanlRollData($id)
    {
        return $this->db->table('delivery_challan_roll as a')
            ->select('a.*,b.roll_no as rollNo,b.roll_qty as rollQty,b.roll_fold_len,c.item_id as item_id,c.item_color  as item_color,d.*')
            ->where('a.dcr_challan_id', value: $id)
            ->join('tbl_roll_stock as b', 'a.dcr_roll_id= b.roll_id ', 'left') // join tnx type
            ->join('mst_items as c', 'b.roll_mat_id= c.item_id ', 'left') // join tnx type
            // ->join('mst_units as c', 'a.proit_unit= c.munId ', 'left') // join tnx type
            ->join('tbl_hsn_ledger as d', 'c.item_hsn= d.thl_hsn_id ', 'left') // join tnx type
            ->get()->getResult();
    }
    function getProformaAsDcSlipRollData($profId)
    {
        return $this->db->table('delivery_challan_roll as a')
            ->select('a.*,b.roll_no as rollNo,b.roll_qty as rollQty,b.roll_fold_len,c.item_id as item_id,c.item_color  as item_color,d.*')
            ->where('a.dcr_challan_id', $profId)
            ->join('tbl_roll_stock as b', 'a.dcr_roll_id= b.roll_id ', 'left') // join tnx type
            ->join('mst_items as c', 'b.roll_mat_id= c.item_id ', 'left') // join tnx type
            // ->join('mst_units as c', 'a.proit_unit= c.munId ', 'left') // join tnx type
            ->join('tbl_hsn_ledger as d', 'c.item_hsn= d.thl_hsn_id ', 'left') // join tnx type
            ->get()->getResult();
    }

    function getSalesData($id)
    {
        return $this->db->table('delivery_challan_roll as a')
            ->select('a.*,b.*, c.item_color')
            ->where('a.dcr_challan_id', value: $id)
            ->join('tbl_roll_stock as b', 'a.dcr_roll_id= b.roll_id ', 'left') // join tnx type
            ->join('mst_items as c', 'c.item_id= b.roll_mat_id ', 'left') // join tnx type
            ->groupBy('b.roll_id') // Ensures unique item_id
            ->orderBy('b.roll_id', 'DESC') // Sort by item_id in ascending order
            ->get()->getResult();
    }


    // =================Get Purchase Return  data  Function
    function getPurchaseReturnLevelData($poId)
    {
        return $this->db->table('purchase_return_invoice_level as a')
            //  ->select('a.*,b.*')
            ->select('a.*,b.*,c.*,d.*,d.tlc_state as supStateCode,e.*,f.*,g.userFirstName,h.tll_gstin')
            ->where('a.pri_id', $poId)
            ->join('tbl_ledger as b', 'a.pri_supplier= b.leg_id ', 'left') // join Shop type
            ->join('mst_shop as c', 'a.pri_shop= c.compId ', 'left') // join Shop type
            ->join('tbl_led_contact as d', 'b.leg_id= d.tlc_id ', 'left') // join Shop type
            ->join('tbl_led_legal as h', 'd.tlc_led_id= h.tll_led_id ', 'left') // join Shop type
            ->join('mst_trans as e', 'a.pri_trans_by= e.trans_id ', 'left') // join Shop type
            ->join('purchase_return_invoice_cal as f', 'a.pri_id= f.pri_id ', 'left') // join Shop type
            ->join('user_tblregistration as g', 'a.pri_add_by= g.userId ', 'left') // join user type

            ->get()
            ->getRow();
    }
    function getPurchaseReturnItemLevelData($poId)
    {
        return $this->db->table('purchase_return_item_level as a')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn')
            // ->select('a.*')
            ->where('a.prit_pri_id', $poId)
            ->join('tbl_roll_stock as b', 'a.prit_roll_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'b.roll_hsn= d.thl_hsn_id ', 'left') // join HSN table
            ->get()->getResult();
    }


    // =================Get Sales Return  data  Function
    function getSalesReturnLevelData($poId)
    {
        return $this->db->table('sales_return_invoice_level as a')
            //  ->select('a.*,b.*')
            ->select('a.*,b.*,c.*,d.*,d.tlc_state as supStateCode,e.*,f.*,g.userFirstName,h.tll_gstin')
            ->where('a.sri_id', $poId)
            ->join('tbl_ledger as b', 'a.sri_customer= b.leg_id ', 'left') // join Shop type
            ->join('mst_shop as c', 'a.sri_shop= c.compId ', 'left') // join Shop type
            ->join('tbl_led_contact as d', 'b.leg_id= d.tlc_id ', 'left') // join Shop type
            ->join('tbl_led_legal as h', 'h.tll_led_id= d.tlc_led_id ', 'left') // join Contact #Confuse bet  tlc_led_id And tlc_id
            ->join('mst_trans as e', 'a.sri_trans_by= e.trans_id ', 'left') // join Shop type
            ->join('sales_return_invoice_cal as f', 'a.sri_id= f.sri_id ', 'left') // join Shop type
            ->join('user_tblregistration as g', 'a.sri_added_by= g.userId ', 'left') // join user type

            ->get()
            ->getRow();
    }
    function getSalesReturnItemLevelData($poId)
    {
        return $this->db->table('sales_return_item_level as a')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn')
            // ->select('a.*')
            ->where('a.srit_sri_id', $poId)
            ->join('tbl_roll_stock as b', 'a.srit_roll_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'b.roll_hsn= d.thl_hsn_id ', 'left') // join HSN table
            ->get()->getResult();
    }

    // =================Get Process Outward  data  Function
    function getProcessOutLevelData($poId)
    {
        return $this->db->table('process_outward_invoice_level as a')
            ->select('a.*,b.*,c.*,d.*,e.userFirstName,h.tll_gstin')
            ->where('a.poil_id', $poId)
            ->join('tbl_ledger as b', 'a.poil_supplier= b.leg_id ', 'left') // join Shop type
            ->join('mst_shop as c', 'a.poil_shop_id= c.compId ', 'left') // join Shop type
            ->join('tbl_led_contact as d', 'b.leg_id= d.tlc_id ', 'left') // join Shop type
            ->join('tbl_led_legal as h', 'h.tll_led_id= d.tlc_led_id ', 'left') // 
            ->join('user_tblregistration as e', 'a.poil_by= e.userId ', 'left') // join Shop type
            ->get()
            ->getRow();
    }
    function getProcessOutItemLevelData($poId)
    {
        return $this->db->table('process_outward_item_level as a')
            ->select('a.*,b.*,c.uni_code,d.thl_hsn,e.*,f.item_img')
            // ->select('a.*')
            ->where('a.po_poil_id', $poId)
            ->join('tbl_roll_stock as b', 'a.po_poil_roll_id= b.roll_id ', 'left') // join Stock table
            ->join('mst_items as e', 'e.item_id= b.roll_mat_id ', 'left') // join Stock table
            ->join('item_imgs as f', 'e.item_id= f.item_img_id ', 'left') // join Item table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join Unit table
            ->join('tbl_hsn_ledger as d', 'b.roll_hsn= d.thl_hsn_id ', 'left') // join HSN table
            ->get()->getResult();
    }

    // ===========================Proforma  ========================
    // process_grn_invoice_level Full texts pg_id pg_poil_id pg_shop pg_tnx_type  pg_tnx_inc_no
    // pg_no pg_batch_nopg_date pg_job_rate pg_added_by pg_remark
    // process_grn_invoice_level

    function getProcessGRNInvoiceLevelData($poId)
    {
        return $this->db->table('process_grn_invoice_level as a')  //d.leg_name as suppName f.compName,f.compAdd
            ->select('a.*,b.userFirstName,c.poil_shop_id,c.poil_supplier,d.leg_name as suppName,f.*,f.tlc_state as supStateCode,e.*,g.*,h.tll_gstin')
            // ->select('a.*,b.*,e.leg_name as agentName,d.leg_name as suppName,j.*,f.compGst as compGst,f.compState ')
            ->where('a.pg_id', $poId)
            ->join('user_tblregistration as b', 'a.pg_added_by= b.userId ', 'left') // join User Table
            ->join('process_outward_invoice_level as c', 'a.pg_poil_id= c.poil_id ', 'left') // join Process Outward
            ->join('tbl_ledger as d', 'c.poil_supplier= d.leg_id ', 'left') // join supplier
            ->join('mst_shop as e', 'a.pg_shop= e.compId ', 'left') // join shop 
            ->join('tbl_led_contact as f', 'c.poil_supplier= f.tlc_led_id ', 'left') // join Contact 
            ->join('tbl_led_legal as h', 'h.tll_led_id= f.tlc_led_id ', 'left') // 
            ->join('process_grn_invoice_cal as g', 'a.pg_id= g.pg_id ', 'left') // join Calculation Table 
            ->get()
            ->getRow();
    }

    function getProcessGRNItemLevelData($poId)
    {
        return $this->db->table('process_grn_item_level as a')
            ->select('a.*,b.*,c.uni_name,d.item_id,d.item_name')
            // ->select('a.*,b.*,c.uni_name,d.*')
            ->where('a.pg_id', value: $poId)
            ->join('tbl_roll_stock as b', 'a.pgit_roll_id= b.roll_id ', 'left') // join ROll Table
            ->join('mst_units as c', 'b.roll_unit= c.munId ', 'left') // join tnx type
            ->join('mst_items as d', 'b.roll_mat_id= d.item_id ', 'left') // join tnx type
            // ->join('tbl_hsn_ledger as d', 'b.item_hsn= d.thl_hsn_id ', 'left') // join tnx type
            ->get()->getResult();
    }
}
