<?php

namespace App\Models\Transaction;

use App\Models\CommonModal;

class ReportsModel extends CommonModal
{
    function getPurchaseReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_status ,b.inw_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName, COUNT(f.init_inw_id) AS noOfItem ,SUM(f.init_no_pcs) AS noOPcs,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount ')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('inward_item_level as f', 'a.inw_id =f.init_inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by =e.userId', 'left');
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.inw_date >=', $startDate);
            $builder->where('a.inw_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.inw_shop_id', $shopId);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }
    function getPurchaseShortReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('inward_invoice_level as a,')
            ->select('a.inw_id,a.inw_no,a.inw_date,a.inw_status ,b.inw_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName, COUNT(f.init_inw_id) AS noOfItem ,SUM(f.init_no_pcs) AS noOPcs,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount ')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.inw_id', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('inward_item_level as f', 'a.inw_id =f.init_inw_id', 'left')
            ->join('tbl_ledger as c', 'a.inw_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.inw_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.inw_added_by =e.userId', 'left')
            ->where('a.inw_status', 3);
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.inw_date >=', $startDate);
            $builder->where('a.inw_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.inw_shop_id', $shopId);
        }
        $builder->orderBy('a.inw_id', 'desc');
        $builder->groupBy('a.inw_id');
        return  $builder->get()->getResult();
    }
    function getSalesReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('proforma_invoice_level as a,')
            ->select('a.profo_id,a.profo_no,a.profo_date,a.profo_status ,b.profo_total ,c.leg_name as clientName,d.leg_name as agentName,e.userFirstName as addedName, COUNT(f.proit_inw_id) AS noOfItem ,SUM(f.proit_no_pcs) AS noOPcs,at.acc_tnx_id,am.amap_tnx_amount,at.acc_tnx_status,SUM(am.amap_tnx_amount) as totalRecAmount ')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.profo_id', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('proforma_item_level as f', 'a.profo_id =f.proit_inw_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent =d.leg_id', 'left')
            ->join('user_tblregistration as e', 'a.profo_added_by =e.userId', 'left');
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.profo_date >=', $startDate);
            $builder->where('a.profo_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.profo_shop_id', $shopId);
        }
        $builder->orderBy('a.profo_id', 'desc');
        $builder->groupBy('a.profo_id');
        return  $builder->get()->getResult();
    }
    function getDcReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('delivery_challan_invoice as x')
            ->select('
                x.dci_id,
                x.dci_challan_no,
                x.dci_date,
                a.profo_id,
                a.profo_no,
                a.profo_date,
                a.profo_status,
                b.profo_total,
                c.leg_name as clientName,
                d.leg_name as agentName,
                e.userFirstName as addedName,
                COUNT(DISTINCT f.proit_item_id) as itemCount,
                COUNT(DISTINCT g.pirm_id) as pcsCount,
                SUM(am.amap_tnx_amount) as totalRecAmount 
            ')
            ->join('proforma_invoice_level as a', 'x.dci_profo_id = a.profo_id', 'left')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->join('tbl_ledger as c', 'a.profo_supplier = c.leg_id', 'left')
            ->join('acc_tnx_table_mappaing as am', 'am.amap_tnx_tbl_id = a.profo_id', 'left')
            ->join('acc_tnx_table as at', 'am.amap_tnx_id = at.acc_tnx_id', 'left')
            ->join('tbl_ledger as d', 'a.profo_agent = d.leg_id', 'left')
            ->join('user_tblregistration as e', 'x.dci_by = e.userId', 'left')
            ->join('proforma_item_level as f', 'a.profo_id = f.proit_inw_id', 'left')
            ->join('proforma_item_roll_map as g', 'a.profo_id = g.pirm_inw_id', 'left');

        $builder->where('DATE(x.dci_date) BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        if ($shopId != 'All') {
            $builder->where('x.profo_shop_id', $shopId);
        }
        $builder->orderBy('x.dci_id', 'desc');
        $builder->groupBy('x.dci_id');

        return $builder->get()->getResult();
    }

    function getProcessOutwardReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('process_outward_invoice_level as a,')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.leg_name,g.trans_comp_name,h.userFirstName ,i.process_name,COUNT(b.po_poil_id) AS noOfItem ')
            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.poil_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.poil_by = h.userId', 'left')
            ->join('tbl_ledger as f', 'a.poil_supplier = f.leg_id', 'left')
            ->join('mst_process as i', 'a.poil_process = i.process_id', 'left');
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.poil_date >=', $startDate);
            $builder->where('a.poil_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.poil_shop_id', $shopId);
        }
        $builder->orderBy('a.poil_id', 'desc');
        $builder->groupBy('a.poil_id');
        return  $builder->get()->getResult();
    }
    function getProcessBalanceReport($startDate, $endDate, $shopId)
    {
        $builder = $this->db->table('process_outward_invoice_level as a,')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.leg_name,g.trans_comp_name,h.userFirstName ,i.process_name,COUNT(b.po_poil_id) AS noOfItem,SUM(c.roll_qty)as qtySend , SUM(child.roll_qty) as qtyReceived')

            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')

            ->join('process_grn_invoice_level as grnInvoice', 'a.poil_id = grnInvoice.pg_poil_id', 'left')
            ->join('tbl_roll_stock as child', 'c.roll_id = child.roll_parent', 'left')
            ->join('process_grn_item_level as grnRollStock', 'child.roll_id = grnRollStock.pgit_roll_id AND grnInvoice.pg_id = grnRollStock.pg_id', 'left')

            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.poil_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.poil_by = h.userId', 'left')
            ->join('tbl_ledger as f', 'a.poil_supplier = f.leg_id', 'left')
            ->join('mst_process as i', 'a.poil_process = i.process_id', 'left');
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.poil_date >=', $startDate);
            $builder->where('a.poil_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.poil_shop_id', $shopId);
        }
        $builder->orderBy('a.poil_id', 'desc');
        $builder->groupBy('a.poil_id');
        return  $builder->get()->getResult();
    }
    function getItemsOnProcessNoReportSend($startDate, $endDate, $shopId, $processNo)
    {
        $builder = $this->db->table('process_outward_invoice_level as a,')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name,SUM(c.roll_qty)as qtySend , SUM(child.roll_qty) as qtyReceived,e.*')

            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')

            ->join('process_grn_invoice_level as grnInvoice', 'a.poil_id = grnInvoice.pg_poil_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('tbl_roll_stock as child', 'c.roll_id = child.roll_parent', 'left')
            ->join('process_grn_item_level as grnRollStock', 'child.roll_id = grnRollStock.pgit_roll_id AND grnInvoice.pg_id = grnRollStock.pg_id', 'left')
            ->Where('a.poil_id', $processNo);

        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.poil_date >=', $startDate);
            $builder->where('a.poil_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.poil_shop_id', $shopId);
        }
        $builder->orderBy('c.roll_no', 'desc');
        $builder->groupBy('c.roll_no');
        return  $builder->get()->getResult();
    }
    function getItemsOnProcessNoReportReceived($startDate, $endDate, $shopId, $processNo)
    {
        $builder = $this->db->table('process_outward_invoice_level as a,')
            ->select('a.*, grnInvoice.*, child.roll_no, child.roll_qty, child.roll_unit, child.roll_mat_id, d.item_name,c.roll_no as parent_roll,e.*')

            ->join('process_outward_item_level as b', 'a.poil_id = b.po_poil_id', 'left')
            ->join('tbl_roll_stock as c', 'b.po_poil_roll_id = c.roll_id', 'left')

            ->join('process_grn_invoice_level as grnInvoice', 'a.poil_id = grnInvoice.pg_poil_id', 'left')
            ->join('tbl_roll_stock as child', 'c.roll_id = child.roll_parent', 'left')
            ->join('mst_units as e', 'child.roll_unit = e.munId', 'left')
            ->join('process_grn_item_level as grnRollStock', 'child.roll_id = grnRollStock.pgit_roll_id AND grnInvoice.pg_id = grnRollStock.pg_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->Where('a.poil_id', $processNo);
            
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.poil_date >=', $startDate);
            $builder->where('a.poil_date <=', $endDate);
        }
        if ($shopId != 'All') {
            $builder->where('a.poil_shop_id', $shopId);
        }
        $builder->orderBy('child.roll_no', 'desc');
        $builder->groupBy('child.roll_no');
        return  $builder->get()->getResult();
    }
    function getStockTransferredReport($startDate, $endDate, $shopId)
    {
        // `roll_reloc_map`(`rrm_roll_no`, `rrm_old_loc`, `rrm_new_loc`, `rrm_added_by

        $builder = $this->db->table('trans_invoice_lavel as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.compName,g.trans_comp_name,h.userFirstName,COUNT(b.tr_til_id) AS noOfItem ')
            ->join('trans_item_leval as b', 'a.til_id = b.tr_til_id', 'left')
            ->join('tbl_roll_stock as c', 'b.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.til_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.til_by = h.userId', 'left')
            ->join('mst_shop as f', 'a.til_to_shop_id = f.compId', 'left')
            ->where('a.til_status', 0);
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.til_date >=', $startDate);
            $builder->where('a.til_date <=', $endDate);
        }

        if ($shopId != 'All') {
            $builder->where('a.til_shop_id', $shopId);
        }
        $builder->orderBy('a.til_id', 'desc');
        $builder->groupBy('a.til_id');
        return  $builder->get()->getResult();
    }
    function getStockedReceivedReport($startDate, $endDate, $shopId)
    {

        $builder = $this->db->table('trans_invoice_lavel as a')
            ->select('a.*, b.*, c.roll_no, c.roll_qty, c.roll_unit, c.roll_mat_id, d.item_name, e.uni_name,f.compName,g.trans_comp_name,h.userFirstName,COUNT(b.tr_til_id) AS noOfItem ')
            ->join('trans_item_leval as b', 'a.til_id = b.tr_til_id', 'left')
            ->join('tbl_roll_stock as c', 'b.tr_til_roll_id = c.roll_id', 'left')
            ->join('mst_items as d', 'c.roll_mat_id = d.item_id', 'left')
            ->join('mst_units as e', 'c.roll_unit = e.munId', 'left')
            ->join('mst_trans as g', 'a.til_transporter = g.trans_id', 'left')
            ->join('user_tblregistration as h', 'a.til_by = h.userId', 'left')
            ->join('mst_shop as f', 'a.til_shop_id = f.compId', 'left')
            ->where('a.til_status', 1);
        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('a.til_date >=', $startDate);
            $builder->where('a.til_date <=', $endDate);
        }

        if ($shopId != 'All') {
            $builder->where('a.til_shop_id', $shopId);
        }
        $builder->orderBy('a.til_id', 'desc');
        $builder->groupBy('a.til_id');
        return $builder->get()->getResult();
    }

    function getLedgerReport($startDate, $endDate, $shopId, $ledgerId)
    {
        $builder = $this->db->table('acc_tnx_table as at')
            ->select('
                IFNULL(P.inw_no, IFNULL(S.profo_no,IFNULL(O.poil_tnx_no,IFNULL(av.av_no, ar.ar_no)))) as invoice_no,
                IFNULL(P.inw_ref_doc, IFNULL(S.profo_ref_doc,NULL)) as refNo,
                at.acc_tnx_date as transaction_date,
                IF(at.acc_tnx_type = 1, at.acc_tnx_amount, NULL) as credit,
                IF(at.acc_tnx_type != 1, at.acc_tnx_amount, NULL) as debit,
                to.leg_name as ledgerTo,
                by.leg_name as ledgerBy,
                IF(av.av_no IS NOT NULL, "Voucher", IF(ar.ar_no IS NOT NULL, "Receipt", "Transaction")) as type,
                shop.compName as shopName
            ')
            ->join('acc_tnx_table_mappaing as atm', 'at.acc_tnx_id = atm.amap_tnx_id', 'left')
            ->join('inward_invoice_level as P', 'P.inw_id = atm.amap_tnx_tbl_id AND atm.amap_table_id = 1', 'left')
            ->join('proforma_invoice_level as S', 'S.profo_id = atm.amap_tnx_tbl_id AND atm.amap_table_id = 2', 'left')
            ->join('process_outward_invoice_level as O', 'O.poil_id = atm.amap_tnx_tbl_id AND atm.amap_table_id = 3', 'left')
            ->join('acc_receipt_tbl as ar', 'at.acc_tnx_id = ar.acc_tnx_id', 'left')
            ->join('acc_voucher_tbl as av', 'at.acc_tnx_id = av.acc_tnx_id', 'left')
            ->join('tbl_ledger as to', 'at.acc_tnx_to = to.leg_id', 'left')
            ->join('tbl_ledger as by', 'at.acc_tnx_from = by.leg_id', 'left')
            ->join('mst_shop as shop', 'at.acc_tnx_shop = shop.compId', 'left')
            ->where('at.acc_tnx_to', $ledgerId);

        $purchase = $this->db->table('inward_invoice_level as iil')
            ->select('
                iil.inw_no as invoice_no,
                iil.inw_ref_doc as refNo,
                iil.inw_date as transaction_date,
                NULL as credit,
                ba.inw_total as debit,
                l.leg_name as ledgerTo,
                NULL as ledgerBy,
                "Purchase" as type,
                shop.compName as shopName
            ')
            ->join('inward_invoice_level_trail as ba', 'iil.inw_id = ba.inw_id', 'left')
            ->join('tbl_ledger as l', 'iil.inw_supplier = l.leg_id', 'left')
            ->join('mst_shop as shop', 'iil.inw_shop_id = shop.compId', 'left')
            ->where('iil.inw_supplier', $ledgerId);

        $sales = $this->db->table('proforma_invoice_level as pil')
            ->select('
                pil.profo_no as invoice_no,
                pil.profo_ref_doc as refNo,
                pil.profo_date as transaction_date,
                ga.profo_total as credit,
                NULL as debit,
                l.leg_name as ledgerTo,
                NULL as ledgerBy,
                "Sales" as type,
                shop.compName as shopName
            ')
            ->join('proforma_invoice_level_trail as ga', 'ga.profo_id = pil.profo_id', 'left')
            ->join('tbl_ledger as l', 'pil.profo_supplier = l.leg_id', 'left')
            ->join('mst_shop as shop', 'pil.profo_shop_id = shop.compId', 'left')
            ->where('pil.profo_supplier', $ledgerId);

        $pgrn = $this->db->table('process_grn_invoice_level as pg')
            ->select('
                pg.pg_no as invoice_no,
                NULL as refNo,
                pg.pg_date as transaction_date,
                NULL as credit,
                pgc.pg_total as debit,
                l.leg_name as ledgerTo,
                NULL as ledgerBy,
                "Process GRN" as type,
                shop.compName as shopName
            ')
            ->join('process_grn_invoice_cal as pgc', 'pg.pg_id = pgc.pg_id', 'left')
            ->join('process_outward_invoice_level as po', 'po.poil_id = pg.pg_poil_id', 'left')
            ->join('tbl_ledger as l', 'po.poil_supplier = l.leg_id', 'left')
            ->join('mst_shop as shop', 'po.poil_shop_id = shop.compId', 'left')
            ->where('po.poil_supplier', $ledgerId);

        $crdrnote = $this->db->table('credit_debit_note_table as cn')
            ->select('
                IFNULL(P.inw_no, IFNULL(S.profo_no,IFNULL(O.poil_tnx_no,NULL))) as invoice_no,
                NULL as refNo,
                cn.cdnt_date as transaction_date,
                IF(cn.cdnt_type = 90, cn.cdnt_amount, NULL) as credit,
                IF(cn.cdnt_type = 91, cn.cdnt_amount, NULL) as debit,
                to.leg_name as ledgerTo,
                NULL as ledgerBy,
                note.leg_name as type,
                shop.compName as shopName
            ')
            ->join('cr_dr_settelment_mapping as cdsm', 'cn.cdnt_id = cdsm.cdsm_id', 'left')
            ->join('inward_invoice_level as P', 'P.inw_id = cn.cdnt_invoice_id AND cn.cdnt_against = 2', 'left')
            ->join('proforma_invoice_level as S', 'S.profo_id = cn.cdnt_invoice_id AND cn.cdnt_against = 3', 'left')
            ->join('process_outward_invoice_level as O', 'O.poil_id = cn.cdnt_invoice_id AND cn.cdnt_against = 4', 'left')
            ->join('tbl_ledger as to', 'cn.cdnt_ledger = to.leg_id', 'left')
            ->join('tbl_ledger as note', 'cn.cdnt_type = note.leg_id', 'left')
            ->join('mst_shop as shop', 'cn.cdnt_shop = shop.compId', 'left')
            ->where('cn.cdnt_ledger', $ledgerId);

        if (!empty($startDate) && !empty($endDate)) {
            $builder->where('at.acc_tnx_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
            $purchase->where('iil.inw_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
            $sales->where('pil.profo_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
            $pgrn->where('pg.pg_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
            $crdrnote->where('cn.cdnt_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        }
        if ($shopId != 'All') {
            $builder->where('at.acc_tnx_shop', $shopId);
            $purchase->where('iil.inw_shop_id', $shopId);
            $sales->where('pil.profo_shop_id', $shopId);
            $pgrn->where('po.poil_shop_id', $shopId);
            $crdrnote->where('cn.cdnt_shop', $shopId);
        }
        $query1 = $builder->getCompiledSelect();
        $query2 = $purchase->getCompiledSelect();
        $query3 = $sales->getCompiledSelect();
        $query4 = $pgrn->getCompiledSelect();
        $query5 = $crdrnote->getCompiledSelect();

        $finalQuery = $this->db->query("
            SELECT * 
            FROM ($query1 UNION ALL $query2 UNION ALL $query3 UNION ALL $query4 UNION ALL $query5) as combined
            ORDER BY transaction_date ASC
        ");

        return $finalQuery->getResult();
    }
    function getLedgerNewReport($startDate, $endDate, $shopId, $ledgerId)
    {


        // Query to calculate opening balance
        $openingBalanceQuery = $this->db->table('acc_tnxs_table as at')
            ->select('
                SUM(CASE 
                    WHEN at.inOutType = 1 AND at.tnx_date <"' . $startDate . '" THEN at.tnx_amount 
                    WHEN at.inOutType = 2 AND at.tnx_date < "' . $startDate . '" THEN -at.tnx_amount 
                    ELSE 0 
                END) as openingBalance
            ')
            ->where('at.tnx_party', $ledgerId)
            ->get()
            ->getRow();

        // Merge the opening balance into the main query
        $results['openingBalance'] = $openingBalanceQuery->openingBalance ?? 0;
        
        $builder = $this->db->table('acc_tnxs_table as at')
            ->select('
               ( CASE 
                    WHEN P.inw_no IS NOT NULL THEN P.inw_no
                    WHEN PS.inw_no IS NOT NULL THEN PS.inw_no
                    WHEN S.profo_no IS NOT NULL THEN S.profo_no 
                    WHEN PG.pg_no IS NOT NULL THEN PG.pg_no
                    WHEN O.poil_tnx_no IS NOT NULL THEN O.poil_tnx_no
                    WHEN pri.pri_no IS NOT NULL THEN pri.pri_no
                    WHEN sri.sri_no IS NOT NULL THEN sri.sri_no
                    WHEN VC.av_no IS NOT NULL THEN VC.av_no
                    WHEN RC.ar_no IS NOT NULL THEN RC.ar_no
                    ELSE 0
                END ) as invoice_no,
               ( CASE 
                    WHEN P.inw_no IS NOT NULL THEN "Purchase Invoice"
                    WHEN PS.inw_no IS NOT NULL THEN "Purchase Short Invoice"
                    WHEN S.profo_no IS NOT NULL THEN "Proforma Invoice"
                    WHEN PG.pg_no IS NOT NULL THEN "Process GRN"
                    WHEN O.poil_tnx_no IS NOT NULL THEN "Process Outward"
                    WHEN pri.pri_no IS NOT NULL THEN "Purchase Return"
                    WHEN sri.sri_no IS NOT NULL THEN "Sales Return"
                    WHEN VC.av_no IS NOT NULL THEN "Voucher"
                    WHEN RC.ar_no IS NOT NULL THEN "Receipt"
                END ) as type,
               ( CASE 
                    WHEN P.inw_no IS NOT NULL THEN P.inw_shop_id
                    WHEN PS.inw_no IS NOT NULL THEN PS.inw_shop_id
                    WHEN S.profo_no IS NOT NULL THEN S.profo_shop_id
                    WHEN PG.pg_no IS NOT NULL THEN PG.pg_shop
                    WHEN O.poil_tnx_no IS NOT NULL THEN O.poil_shop_id
                    WHEN pri.pri_no IS NOT NULL THEN pri.pri_shop
                    WHEN sri.sri_no IS NOT NULL THEN sri.sri_shop
                    WHEN VC.av_no IS NOT NULL THEN VC.av_shop
                    WHEN RC.ar_no IS NOT NULL THEN RC.ar_shop
                    ELSE 0
                END ) as shopId,
                ( CASE 
                    WHEN P.inw_ref_doc IS NOT NULL THEN P.inw_ref_doc
                    WHEN PS.inw_ref_doc IS NOT NULL THEN PS.inw_ref_doc
                    WHEN S.profo_no IS NOT NULL THEN S.profo_ref_doc
                    WHEN PG.pg_no IS NOT NULL THEN "-"
                    WHEN O.poil_tnx_no IS NOT NULL THEN "-"
                    WHEN VC.av_no IS NOT NULL THEN "-"
                    WHEN RC.ar_no IS NOT NULL THEN "-"
                    WHEN P.inw_ref_doc IS NOT NULL THEN P.inw_ref_doc
                    WHEN S.profo_ref_doc IS NOT NULL THEN S.profo_ref_doc
                    WHEN PG.pg_no IS NOT NULL THEN PG.pg_no
                    WHEN O.poil_tnx_no IS NOT NULL THEN O.poil_tnx_no
                    WHEN pri.pri_no IS NOT NULL THEN "-"
                    WHEN sri.sri_no IS NOT NULL THEN sri.sri_ref_doc
                    ELSE 0
                END ) as referenceDocNo,
                at.tnx_date as transaction_date,
                IF(at.inOutType = 1, at.tnx_amount, NULL) as credit,
                IF(at.inOutType != 1, at.tnx_amount, NULL) as debit,
                to.leg_name as ledgerTo,
                by.leg_name as ledgerBy,
                 D.dci_challan_no as dci_no

            ')
            ->join('inward_invoice_level as P', 'P.inw_id = at.ref_tnx_id AND at.ref_table = 1', 'left')
            ->join('inward_invoice_level as PS', 'PS.inw_id = at.ref_tnx_id AND at.ref_table = 9', 'left')
            ->join('proforma_invoice_level as S', 'S.profo_id = at.ref_tnx_id AND at.ref_table = 2', 'left')
            ->join('delivery_challan_invoice as D', 'D.dci_profo_id = S.profo_id', 'left')
            ->join('process_grn_invoice_level PG' , 'PG.pg_id = at.ref_tnx_id AND at.ref_table = 3 ', 'left')
            ->join('purchase_return_invoice_level as pri', 'pri.pri_id = at.ref_tnx_id AND at.ref_table = 4', 'left')
            ->join('sales_return_invoice_level as sri', 'sri.sri_id = at.ref_tnx_id AND at.ref_table = 5', 'left')
            ->join('process_outward_invoice_level as O', 'O.poil_id = at.ref_tnx_id AND at.ref_table = 8', 'left')

            ->join('acc_voucher_tbl as VC', 'VC.av_id = at.ref_tnx_id AND at.ref_table = 6', 'left')
            ->join('acc_receipt_tbl as RC', 'RC.ar_id = at.ref_tnx_id AND at.ref_table = 7', 'left')
            ->join('tbl_ledger as to', 'at.tnx_party = to.leg_id', 'left')
            ->join('tbl_ledger as by', 'at.tnx_against_leg = by.leg_id', 'left')
            ->where('at.tnx_party', $ledgerId);
        
            if (!empty($startDate) && !empty($endDate)) {
                $builder->where('at.tnx_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
            }
            if ($shopId != 'All') {
                $builder->having('shopId', $shopId);
            }
            $results['tnxData'] = $builder->get()->getResult();
            // Merge the opening balance into the results
            return $results;
    }

    function getAgentReport($startDate, $endDate, $shopId, $ledgerId)
    {
        $builder = $this->db->table('agent_maping as ag')
            ->select('
                            ag.*,
                IFNULL(P.inw_no, IFNULL(S.profo_no, IFNULL(Po.poi_po_no, IFNULL(Q.qoui_quot_no, NULL)))) AS invoice_no,
                IFNULL(P.inw_date, IFNULL(S.profo_date, IFNULL(Po.poi_date, IFNULL(Q.qoui_date, NULL)))) AS transaction_date,
                by.leg_name AS ledgerBy,
                IF(ag.table_id = 0, "PurchasOrder", IF(ag.table_id = 1, "PurchaseEntry", IF(ag.table_id = 2, "Quotation", "ProformaInvoice"))) AS type,
                IFNULL(P.inw_shop_id, IFNULL(S.profo_shop_id, IFNULL(Po.poi_shop_id, IFNULL(Q.qoui_shop_id, NULL)))) AS shop
            ')
            ->join('po_invoice_level as Po', 'Po.poi_id = ag.inv_id AND ag.table_id = 0', 'left')
            ->join('inward_invoice_level as P', 'P.inw_id = ag.inv_id AND ag.table_id = 1', 'left')
            ->join('quot_invoice_level as Q', 'Q.qoui_id = ag.inv_id AND ag.table_id = 2', 'left')
            ->join('proforma_invoice_level as S', 'S.profo_id = ag.inv_id AND ag.table_id = 3', 'left')
            ->join('acc_voucher_tbl as av', 'ag.voucher = av.av_id', 'left')
            ->join('tbl_ledger as by', 'ag.agent_id = by.leg_id', 'left')
            ->where('ag.agent_id', $ledgerId);

        if (!empty($startDate) && !empty($endDate)) {
            $builder->having('transaction_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        }
        if ($shopId != 'All') {
            $builder->having('shop', $shopId);
        }
        return $builder->get()->getResult();
    }
    function getTransporterReport($startDate, $endDate, $shopId, $ledgerId)
    {
        $purchase = $this->db->table('inward_invoice_level as iil')
            ->select('
            iil.inw_no as invoice_no,
            iil.inw_ref_doc as refNo,
            iil.inw_date as transaction_date,
            iil.inw_trans_on as trans_on,
            ba.inw_total as amount,
            t.trans_comp_name as ledgerTo,
            NULL as ledgerBy,
            "Purchase" as type,
            shop.compName as shopName
        ')
            ->join('inward_invoice_level_trail as ba', 'iil.inw_id = ba.inw_id', 'left')
            ->join('mst_trans as t', 'iil.inw_trans_by = t.trans_id', 'left')
            ->join('mst_shop as shop', 'iil.inw_shop_id = shop.compId', 'left')
            ->where('iil.inw_trans_by', $ledgerId);

        $sales = $this->db->table('proforma_invoice_level as pil')
            ->select('
            pil.profo_no as invoice_no,
            pil.profo_ref_doc as refNo,
            pil.profo_date as transaction_date,
            pil.profo_trans_on as trans_on,
            ga.profo_total as amount,
            t.trans_comp_name as ledgerTo,
            NULL as ledgerBy,
            "Sales" as type,
            shop.compName as shopName
        ')
            ->join('proforma_invoice_level_trail as ga', 'ga.profo_id = pil.profo_id', 'left')
            ->join('mst_trans as t', 'pil.profo_trans_by = t.trans_id', 'left')
            ->join('mst_shop as shop', 'pil.profo_shop_id = shop.compId', 'left')
            ->where('pil.profo_trans_by', $ledgerId);

        $builder = $purchase->unionAll($sales);

        if (!empty($startDate) && !empty($endDate)) {
            $builder->having('transaction_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"');
        }
        if ($shopId != 'All') {
            $builder->having('shop', $shopId);
        }
        return $builder->get()->getResult();
    }



    // dash bord getStockDash 


    function getStockDash($shopId)
    {
        $builder = $this->db->table('tbl_roll_stock as a')
            ->select('COUNT(*) AS roll_count')
            ->where('a.roll_status', 1)
            ->where('a.roll_utilize', 0)
            ->where('a.roll_shop', $shopId);

        return $builder->get()->getResult();
    }
    function getPEDash($shopId, $today)
    {
        // First query to get the pe_count
        $peQuery = $this->db->table('inward_invoice_level as iil')
            ->select('COUNT(iil.inw_id) AS pe_count')
            ->where('iil.inw_date', $today)
            ->where('iil.inw_shop_id', $shopId)
            ->get()
            ->getResultArray();

        // Second query to get the roll_count
        $rollQuery = $this->db->table('tbl_roll_stock as t')
            ->select('COUNT(rm.iirm_roll_id) AS roll_count')
            ->join('inward_item_roll_map as rm', 'rm.iirm_roll_id = t.roll_id', 'left')
            ->where('t.roll_status', 1)
            ->where('t.roll_utilize', 0)
            ->where('t.roll_in_date', $today)
            ->get()
            ->getResultArray();

        // Union the results of both queries
        $result = array_merge($peQuery, $rollQuery);
        return $result;
    }



    function getPIDash($shopId, $today)
    {
        $piQuery = $this->db->table('proforma_invoice_level as pil')
            ->select('COUNT(pil.profo_id) AS pi_count')
            ->where('pil.profo_date', $today)
            ->where('pil.profo_shop_id', $shopId)
            ->get()
            ->getResultArray();

        $rollQuery = $this->db->table('tbl_roll_stock as t')
            ->select('COUNT(rm.pirm_roll_id) AS roll_count')
            ->join('proforma_item_roll_map as rm', 'rm.pirm_roll_id = t.roll_id', 'left')
            ->where('t.roll_status', 1)
            ->where('t.roll_utilize', 0)
            ->where('t.roll_in_date', $today)
            ->get()
            ->getResultArray();

        // Union the results of both queries
        $result = array_merge($piQuery, $rollQuery);
        return $result;
    }

    function getDCDash($shopId, $today)
    {
        $dcQuery = $this->db->table('delivery_challan_invoice as dc')
            ->select('COUNT(dc.dci_id) AS dc_count')
            ->join('proforma_invoice_level as pil', 'pil.profo_id = dc.dci_profo_id', 'left')
            ->where('dc.dci_date', $today)
            ->where('pil.profo_shop_id', $shopId)
            ->get()
            ->getResultArray();

        $rollQuery = $this->db->table('tbl_roll_stock as t')
            ->select('COUNT(rm.dcr_roll_id) AS roll_count')
            ->join('delivery_challan_roll as rm', 'rm.dcr_roll_id = t.roll_id', 'left')
            // ->join('proforma_invoice_level as pil', 'pil.profo_id = dc.dci_profo_id', 'left')
            ->where('t.roll_status', 1)
            ->where('t.roll_utilize', 0)
            ->where('t.roll_in_date', $today)
            ->get()
            ->getResultArray();

        // Union the results of both queries
        $result = array_merge($dcQuery, $rollQuery);
        return $result;
    }
    function getMonthlySalesReport($year, $shopId)
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('MONTH(a.profo_date) as month, SUM(b.profo_total) as totalSales')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->where('YEAR(a.profo_date)', $year);

        if ($shopId != 'All') {
            $builder->where('a.profo_shop_id', $shopId);
        }

        $builder->groupBy('MONTH(a.profo_date)');
        $builder->orderBy('MONTH(a.profo_date)', 'asc');

        return $builder->get()->getResult();
    }
    function getMonthlyPurchaseReport($year, $shopId)
    {
        $builder = $this->db->table('inward_invoice_level as a')
            ->select('MONTH(a.inw_date) as month, SUM(b.inw_total) as totalPurchase')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->where('YEAR(a.inw_date)', $year);

        if ($shopId != 'All') {
            $builder->where('a.inw_shop_id', $shopId);
        }

        $builder->groupBy('MONTH(a.inw_date)');
        $builder->orderBy('MONTH(a.inw_date)', 'asc');

        return $builder->get()->getResult();
    }

    function getDashboardExtraStats($shopId, $today)
    {
        $shopFilter = ($shopId != 'All' && $shopId !== '' && $shopId !== null);

        $todayPurchase = $this->db->table('inward_invoice_level as a')
            ->select('COUNT(a.inw_id) as invoice_count, COALESCE(SUM(b.inw_total),0) as invoice_total')
            ->join('inward_invoice_level_trail as b', 'a.inw_id = b.inw_id', 'left')
            ->where('a.inw_date', $today);
        if ($shopFilter) {
            $todayPurchase->where('a.inw_shop_id', $shopId);
        }

        $todaySales = $this->db->table('proforma_invoice_level as a')
            ->select('COUNT(a.profo_id) as invoice_count, COALESCE(SUM(b.profo_total),0) as invoice_total')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left')
            ->where('a.profo_date', $today);
        if ($shopFilter) {
            $todaySales->where('a.profo_shop_id', $shopId);
        }

        $openTransfers = $this->db->table('trans_invoice_lavel')
            ->select('COUNT(til_id) as transfer_count')
            ->where('til_status', 0);
        if ($shopFilter) {
            $openTransfers->groupStart()
                ->where('til_to_shop_id', $shopId)
                ->orWhere('til_shop_id', $shopId)
                ->groupEnd();
        }

        $pendingProcess = $this->db->table('process_outward_invoice_level')
            ->select('COUNT(poil_id) as process_count')
            ->where('poil_status', 0);
        if ($shopFilter) {
            $pendingProcess->where('poil_shop_id', $shopId);
        }

        $holdStock = $this->db->table('tbl_roll_stock')
            ->select('SUM(CASE WHEN roll_status = 2 THEN 1 ELSE 0 END) as hold_count, SUM(CASE WHEN roll_status = 0 THEN 1 ELSE 0 END) as unverified_count')
            ->whereIn('roll_status', [0, 2]);
        if ($shopFilter) {
            $holdStock->where('roll_shop', $shopId);
        }

        $pendingInward = $this->db->table('inward_invoice_level')
            ->select('COUNT(inw_id) as pending_count')
            ->where('inw_status', 1);
        if ($shopFilter) {
            $pendingInward->where('inw_shop_id', $shopId);
        }

        $pendingPo = $this->db->table('po_invoice_level')
            ->select('COUNT(poi_id) as pending_count')
            ->whereIn('poi_status', [0, 1]);
        if ($shopFilter) {
            $pendingPo->where('poi_shop_id', $shopId);
        }

        $safeRow = static function ($builder) {
            try {
                return $builder->get()->getRow();
            } catch (\Throwable $e) {
                return null;
            }
        };

        $todayPurchaseRow = $safeRow($todayPurchase);
        $todaySalesRow = $safeRow($todaySales);
        $openTransfersRow = $safeRow($openTransfers);
        $pendingProcessRow = $safeRow($pendingProcess);
        $holdStockRow = $safeRow($holdStock);
        $pendingInwardRow = $safeRow($pendingInward);
        $pendingPoRow = $safeRow($pendingPo);

        return [
            'todayPurchaseCount' => (int) ($todayPurchaseRow->invoice_count ?? 0),
            'todayPurchaseTotal' => (float) ($todayPurchaseRow->invoice_total ?? 0),
            'todaySalesCount'    => (int) ($todaySalesRow->invoice_count ?? 0),
            'todaySalesTotal'    => (float) ($todaySalesRow->invoice_total ?? 0),
            'openTransfers'      => (int) ($openTransfersRow->transfer_count ?? 0),
            'pendingProcess'     => (int) ($pendingProcessRow->process_count ?? 0),
            'holdStock'          => (int) ($holdStockRow->hold_count ?? 0),
            'unverifiedStock'    => (int) ($holdStockRow->unverified_count ?? 0),
            'pendingInward'      => (int) ($pendingInwardRow->pending_count ?? 0),
            'pendingPo'          => (int) ($pendingPoRow->pending_count ?? 0),
        ];
    }

    function getYearlySalesReport($shopId)
    {
        $builder = $this->db->table('proforma_invoice_level as a')
            ->select('YEAR(a.profo_date) as year, SUM(b.profo_total) as totalSales')
            ->join('proforma_invoice_level_trail as b', 'a.profo_id = b.profo_id', 'left');
      
        if ($shopId != 'All') {
            $builder->where('a.profo_shop_id', $shopId);
        }
        $builder->groupBy('YEAR(a.profo_date)');
        $builder->orderBy('YEAR(a.profo_date)', 'asc');

        return $builder->get()->getResult();
    }

    function getItemReport($startDate, $endDate, $shopId, $itemId)
    {
        $openingBalanceQuery = $this->db->table('tbl_roll_stock as stock')
            ->select('

                "opening Stock" as type,
                stock.roll_in_date as transactionDate,
                NULL as invoiceNo,
                item.item_name as itemName,
                unit.uni_name as unitName,
                SUM(stock.roll_qty) as openingBalance,
                COUNT(stock.roll_id) as openingCount
            ')
            ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
            ->where('stock.roll_in_date <', $startDate)
            ->where('stock.roll_mat_id', $itemId);

        if ($shopId != 'All') {
            $openingBalanceQuery->where('stock.roll_shop', $shopId);
        }
        return $openingBalanceQuery->groupBy('stock.roll_mat_id')->get()->getResult();
    }
function getItemPurchseIN($startDate, $endDate, $shopId, $itemId){
        $inwardQuery = $this->db->table('inward_item_roll_map as inwardItem')
            ->select('
                inwardItem.iirm_roll_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                SUM(stock.roll_qty) as inwardQty,
                COUNT(inwardItem.iirm_roll_id) as inwardCount,
                inward.inw_no as invoiceNo,
                inward.inw_date as transactionDate,
                "Inward" as type

            ')
            ->join('tbl_roll_stock as stock', 'inwardItem.iirm_roll_id = stock.roll_id', 'left')
            ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
            ->join('inward_invoice_level as inward', 'inwardItem.iirm_inw_id = inward.inw_id', 'left')
            ->where('inward.inw_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"')
            ->where('stock.roll_mat_id', $itemId);

        if ($shopId != 'All') {
            $inwardQuery->where('stock.roll_shop', $shopId);
        }
        return $inwardQuery->groupBy('invoiceNo','itemName','unitName')->get()->getResult();
    }

function processGrnItemReort($startDate, $endDate, $shopId, $itemId){
    $builder = $this->db->table('process_grn_item_level as grnItem')
        ->select('
            grnItem.pgit_roll_id as itemId,
            item.item_name as itemName,
            unit.uni_name as unitName,
            SUM(stock.roll_qty) as inwardQty,
            COUNT(grnItem.pgit_roll_id) as inwardCount,
            inward.pg_no as invoiceNo,
            inward.pg_date as transactionDate,
            "Inward" as type
        ')
        ->join('tbl_roll_stock as stock', 'grnItem.pgit_roll_id = stock.roll_id', 'left')
        ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
        ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
        ->join('process_grn_invoice_level as inward', 'grnItem.pg_id = inward.pg_id', 'left')
        ->where('inward.pg_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"')
        ->where('stock.roll_mat_id', $itemId);

    if ($shopId != 'All') {
        $builder->where('stock.roll_shop', $shopId);
    }
    return $builder->groupBy('invoiceNo','itemName','unitName')->get()->getResult();
}


// $params = [
//     'startDate' => $startDate,
//     'endDate' => $endDate,
//     'shopId' => $shopId,
//     'itemId' => $itemId
// ];


// ============================= Itemwise Stocke Ledger Statmenen==============================
function getSockLedgerStatementData($startDate, $endDate, $shopId, $itemId){
    $sql = "
        (SELECT 
            DATE($startDate) AS tnxDate, 
            'Opening Stock' AS tnxType,
            '-' AS tnxNo, 
            'Opening Stock' AS particulars, 
            SUM(a.roll_qty) AS tnxQty, 
            COUNT(a.roll_id) AS no_of_rolls,
            0 AS inOutType 
        FROM 
            tbl_roll_stock AS a
        LEFT JOIN 
            mst_items AS item ON a.roll_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON a.roll_unit = unit.munId
        WHERE 
            a.roll_in_date <= $startDate 
            AND a.roll_out_date <= $endDate 
            AND a.roll_mat_id = $itemId 
        GROUP BY 
            a.roll_mat_id)

    UNION ALL
    
    (SELECT 
            DATE(a.inw_date) as  tnxDate, 
            'Purchase' AS tnxType,
            a.inw_no AS tnxNo, 
            b.leg_name AS praticulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            0 as inOutType 
        FROM 
             inward_invoice_level AS a
        LEFT JOIN
            tbl_ledger AS b ON a.inw_supplier = b.leg_id
        LEFT JOIN 
            inward_item_roll_map AS inwardItem  ON  a.inw_id= inwardItem.iirm_inw_id 
        LEFT JOIN 
            tbl_roll_stock AS stock ON inwardItem.iirm_roll_id = stock.roll_id
        WHERE 
            a.inw_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        GROUP BY 
            a.inw_id
    )
    UNION ALL
    
    (SELECT 
            DATE(a.pg_date) as  tnxDate, 
            'Purchase GRN' AS tnxType,
            a.pg_no AS tnxNo, 
            b.leg_name AS praticulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            0 as inOutType 
        FROM 
             process_grn_invoice_level AS a
        LEFT JOIN
            process_outward_invoice_level AS poil ON a.pg_poil_id = poil.poil_id
        LEFT JOIN
            tbl_ledger AS b ON poil.poil_supplier = b.leg_id
        LEFT JOIN 
            process_grn_item_level AS grnItem  ON  a.pg_id= grnItem.pg_id 
        LEFT JOIN 
            tbl_roll_stock AS stock ON grnItem.pgit_roll_id = stock.roll_id
        WHERE 
            a.pg_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        GROUP BY 
            a.pg_id
    )
    UNION ALL
    
    (SELECT 
            DATE(a.ps_date) as  tnxDate, 
            'Physical ' AS tnxType,
            a.ps_no AS tnxNo, 
            'Physical ' AS praticulars, 
             psItem.psi_qty as tnxQty, 
             psItem.psi_no_pcs as no_of_rolls,
            0 as inOutType 
        FROM 
             physical_stock_invoice_level AS a
        LEFT JOIN
        
            physical_stock_item_level AS psItem  ON  a.ps_id= psItem.psi_ps_id 
        LEFT JOIN 
            tbl_roll_stock AS stock ON psItem.psi_mat_id = stock.roll_mat_id
        WHERE 
            a.ps_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        GROUP BY 
            a.ps_id
    )
            
    UNION ALL 

    ( SELECT 
            a.profo_date as  tnxDate, 
           'Sales' AS tnxType,
            CONCAT(a.profo_no, IF(d.dci_challan_no IS NOT NULL, CONCAT(' (', d.dci_challan_no, ')'), '')) AS tnxNo, 
            b.leg_name AS praticulars, 
            salesItem.proit_qty as tnxQty, 
           salesItem.proit_no_pcs as no_of_rolls,
            1 as inOutType

        FROM 
             proforma_invoice_level AS a
        LEFT JOIN
              proforma_item_level AS salesItem  ON a.profo_id = salesItem.proit_inw_id
        LEFT JOIN 
            tbl_ledger AS b ON a.profo_supplier = b.leg_id
        LEFT JOIN 
            delivery_challan_invoice AS d ON a.profo_id = d.dci_profo_id
        LEFT JOIN 
            mst_items AS item ON salesItem.proit_item_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON salesItem.proit_unit = unit.munId
        WHERE 
            a.profo_date BETWEEN '$startDate' AND '$endDate'
            AND salesItem.proit_item_id = $itemId AND a.profo_status != 5
      GROUP BY 
         a.profo_id
    )
            
    UNION ALL 

    ( SELECT 
            a.poil_date as  tnxDate, 
           'Process Outward' AS tnxType,
            a.poil_tnx_no AS tnxNo, 
            b.leg_name AS praticulars, 
            SUM(stock.roll_qty) as tnxQty,
         COUNT(stock.roll_id) as no_of_rolls, 
            1 as inOutType

        FROM 
             process_outward_invoice_level AS a
        LEFT JOIN
              process_outward_item_level AS outwardItem  ON a.poil_id = outwardItem.po_poil_id
        LEFT JOIN 
            tbl_ledger AS b ON a.poil_supplier = b.leg_id
              LEFT JOIN 
            tbl_roll_stock AS stock ON outwardItem.po_poil_roll_id = stock.roll_id
        LEFT JOIN 
            mst_units AS unit ON stock.roll_unit = unit.munId
        WHERE 
            a.poil_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
      GROUP BY 
         a.poil_id
    )
    UNION ALL 

    (SELECT 
            DATE(a.pri_date) as tnxDate, 
            'Purchase Return' AS tnxType,
            a.pri_no AS tnxNo, 
            b.leg_name AS particulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            1 as inOutType 
        FROM 
             purchase_return_invoice_level AS a
        LEFT JOIN
            tbl_ledger AS b ON a.pri_supplier = b.leg_id
        LEFT JOIN 
            purchase_return_item_level AS returnItem ON a.pri_id = returnItem.prit_pri_id
        LEFT JOIN 
            tbl_roll_stock AS stock ON returnItem.prit_roll_id = stock.roll_id
        WHERE 
            a.pri_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        GROUP BY 
            a.pri_id
    )
    UNION ALL

    (SELECT 
        DATE(rejection.ril_date) as tnxDate, 
        'Stock Rejection' AS tnxType,
        rejection.ril_tnx_no AS tnxNo, 
        'Stock Rejection' AS particulars, 
        SUM(stock.roll_qty) as tnxQty, 
        COUNT(stock.roll_id) as no_of_rolls,
        1 as inOutType 
        FROM 
         rejection_invoice_level AS rejection
        LEFT JOIN
        rejection_item_level AS rsItem ON rsItem.ri_ril_id = rejection.ril_id
        LEFT JOIN 
        tbl_roll_stock AS stock ON rsItem.ri_roll_id = stock.roll_id
        WHERE 
        rejection.ril_date BETWEEN '$startDate' AND '$endDate'
        AND stock.roll_mat_id = $itemId
        GROUP BY 
        rejection.ril_id
    )
    ";
 
    return $this->db->query($sql)->getResult();

   

}


    function salesItemReport($startDate, $endDate, $shopId, $itemId)
    {
        $salesQuery = $this->db->table('proforma_item_level as salesItem')
            ->select('
                salesItem.proit_item_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                salesItem.proit_qty as salesQty,
                salesItem.proit_no_pcs as salesCount,
                sales.profo_no as invoiceNo,
                sales.profo_date as transactionDate,
                "Sales" as type
            ')
            ->join('mst_items as item', 'salesItem.proit_item_id = item.item_id', 'left')
            ->join('mst_units as unit', 'salesItem.proit_unit = unit.munId', 'left')
            ->join('proforma_invoice_level as sales', 'salesItem.proit_inw_id = sales.profo_id', 'left')
            ->where('sales.profo_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"')
            ->where('salesItem.proit_item_id', $itemId);

        if ($shopId != 'All') {
            $salesQuery->where('stock.roll_shop', $shopId);
        }
        return $salesQuery->get()->getResult();
    }

 function physicalItemReport ($startDate, $endDate, $shopId, $itemId){
        $builder = $this->db->table('physical_stock_invoice_level as physical')
            ->select('
                stock.roll_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                psItem.psi_qty as inwardQty,
                psItem.psi_no_pcs as inwardCount,
                stock.roll_in_date as transactionDate,
                physical.ps_no as invoiceNo,
                "Physical" as type
            ')
            ->join('physical_stock_item_level as psItem', 'psItem.psi_ps_id = physical.ps_id', 'left')
            ->join('tbl_roll_stock as stock', 'stock.roll_mat_id = psItem.psi_mat_id', 'left')
            ->join('mst_items as item', 'psItem.psi_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'psItem.psi_unit = unit.munId', 'left')
            ->where('psItem.psi_mat_id', $itemId)
            ->where('physical.ps_date >=', $startDate)
            ->where('physical.ps_date <=', $endDate)
            ->where('physical.ps_shop', $shopId)
            ->groupBy('invoiceNo','itemName','unitName');
        return $builder->get()->getResult();
 }

 function getProcessOutwardItemReport($startDate, $endDate, $shopId, $itemId){
        $builder = $this->db->table('process_outward_item_level as outwardItem')
            ->select('
                outwardItem.po_poil_roll_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                SUM(stock.roll_qty) as inwardQty,
                COUNT(outwardItem.po_poil_roll_id) as inwardCount,
                outward.poil_tnx_no as invoiceNo,
                outward.poil_date as transactionDate,
                "Process Outward" as type
            ')
            ->join('tbl_roll_stock as stock', 'outwardItem.po_poil_roll_id = stock.roll_id', 'left')
            ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
            ->join('process_outward_invoice_level as outward', 'outwardItem.po_poil_id = outward.poil_id', 'left')
            ->where('outward.poil_date BETWEEN "' . $startDate . '" AND "' . $endDate . '"')
            ->where('outwardItem.po_poil_roll_id', $itemId);

        if ($shopId != 'All') {
            $builder->where('stock.roll_shop', $shopId);
        }
        return $builder->groupBy('invoiceNo','itemName','unitName')->get()->getResult();
 }

 function purchaseReturnItemReport($startDate, $endDate, $shopId, $itemId){
        $builder = $this->db->table('purchase_return_item_level as purchaseReturnItem')
            ->select('
                purchaseReturnItem.prit_roll_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                SUM(stock.roll_qty) as inwardQty,
                COUNT(purchaseReturnItem.prit_roll_id) as inwardCount,
                purchaseReturn.pri_no as invoiceNo,
                purchaseReturn.pri_date as transactionDate,
                "Purchase Return" as type
            ')
            ->join('tbl_roll_stock as stock', 'purchaseReturnItem.prit_roll_id = stock.roll_id', 'left')
            ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
            ->join('purchase_return_invoice_level as purchaseReturn', 'purchaseReturnItem.prit_pri_id = purchaseReturn.pri_id', 'left')
            ->where('purchaseReturnItem.prit_roll_id', $itemId)
            ->where('purchaseReturn.pri_date >=', $startDate)
            ->where('purchaseReturn.pri_date <=', $endDate)
            ->where('purchaseReturn.pri_shop', $shopId)
            ->groupBy('invoiceNo','itemName','unitName');
        return $builder->get()->getResult();}
    function stockRejectionItemReport($startDate, $endDate, $shopId, $itemId){
        $builder = $this->db->table('rejection_invoice_level as rejection')
            ->select('
                stock.roll_id as itemId,
                item.item_name as itemName,
                unit.uni_name as unitName,
                 SUM(stock.roll_qty) as inwardQty,
                COUNT(stock.roll_id) as inwardCount,
                stock.roll_in_date as transactionDate,
                rejection.ril_tnx_no as invoiceNo,
                "Rejection" as type
            ')
            ->join('rejection_item_level as rsItem', 'rsItem.ri_ril_id = rejection.ril_id', 'left')
            ->join('tbl_roll_stock as stock', 'stock.roll_id = rsItem.ri_roll_id', 'left')
            ->join('mst_items as item', 'stock.roll_mat_id = item.item_id', 'left')
            ->join('mst_units as unit', 'stock.roll_unit = unit.munId', 'left')
            ->where('stock.roll_mat_id', $itemId)
            ->where('rejection.ril_date >=', $startDate)
            ->where('rejection.ril_date <=', $endDate)
            ->where('rejection.ril_shop', $shopId)
            ->groupBy('invoiceNo','itemName','unitName');
        return $builder->get()->getResult();
    }
}

