 UNION ALL
    
    ( SELECT 
           $startDate as  tnxDate, 
           'Physical Stock' AS tnxType,
            'a.ps_no' AS tnxNo, 
            'Physical Stock' AS praticulars, 
            itemIN.psi_qty as tnxQty, 
            itemIN.psi_no_pcs as no_of_rolls,
            '0' as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             physical_stock_item_level AS a
        LEFT JOIN
            physical_stock_item_level AS itemIN ON itemIN.psi_ps_id = a.ps_id
        LEFT JOIN 
            mst_items AS item ON itemIN.psi_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON itemIN.psi_unit = unit.munId
        WHERE 
            a.ps_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = itemId
        groupBy tnxNo,itemName,unitName;
    )

    UNION ALL 
    ( SELECT 
           $startDate as  tnxDate, 
           'Process Grn' AS tnxType,
            'a.pg_no' AS tnxNo, 
            b.leg_name AS praticulars, 
             SUM(stock.roll_qty) as tnxQty, 
           COUNT(stock.roll_id) as no_of_rolls,
            '0' as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             process_grn_invoice_level AS a
        LEFT JOIN
              process_outward_invoice_level AS pOut  ON a.pg_poil_id = pOut.poil_id
        LEFT JOIN 
            tbl_ledger AS b ON pOut.poil_supplier = b.leg_id
        LEFT JOIN 
            process_grn_item_level AS itemIN ON itemIN.pg_id = a.pg_id
        LEFT JOIN 
            tbl_roll_stock AS stock ON itemIN.pgit_roll_id = stock.roll_id
        LEFT JOIN 
            mst_items AS item ON stock.roll_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON stock.roll_unit = unit.munId
        WHERE 
            a.pg_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        groupBy tnxNo,itemName,unitName;
    )
    UNION ALL 

    ( SELECT 
           $startDate as  tnxDate, 
           'Process Outward' AS tnxType,
            'a.poil_tnx_no' AS tnxNo, 
            b.leg_name AS praticulars, 
          SUM(stock.roll_qty) as tnxQty, 
           COUNT(stock.roll_id) as no_of_rolls,
            1 as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             process_outward_item_level AS a
        LEFT JOIN
            tbl_ledger AS b ON a.poil_supplier = b.leg_id
        LEFT JOIN 
            process_outward_item_level AS itemOut ON itemOut.poil_id = a.poil_id
        LEFT JOIN 
            tbl_roll_stock AS stock ON itemOut.po_poil_roll_id = stock.roll_id
        LEFT JOIN 
            mst_items AS item ON stock.roll_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON stock.roll_unit = unit.munId
        WHERE 
            a.poil_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        groupBy tnxNo,itemName,unitName;
    )

    UNION ALL 
    ( SELECT 
           $startDate as  tnxDate, 
           'Purchase Return' AS tnxType,
            'a.pri_no' AS tnxNo, 
            b.leg_name AS praticulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            '1' as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             purchase_return_invoice_level AS a
        LEFT JOIN
            tbl_ledger AS b ON a.pri_supplier = b.leg_id
        LEFT JOIN 
            purchase_return_item_level AS itemOut ON itemOut.prit_pri_id = a.pri_id
        LEFT JOIN 
            tbl_roll_stock AS stock ON itemOut.prit_roll_id = stock.roll_id
        LEFT JOIN 
            mst_items AS item ON stock.roll_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON stock.roll_unit = unit.munId
        WHERE 
            a.pri_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        groupBy tnxNo,itemName,unitName;
    )

    UNION ALL 

    ( SELECT 
           $startDate as  tnxDate, 
           'Item Rejection' AS tnxType,
            'a.ril_tnx_no' AS tnxNo, 
            'item rection' AS praticulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            '1' as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             rejection_invoice_level AS a
        LEFT JOIN
            rejection_item_level AS itemOut ON itemOut.ri_ril_id = a.ril_id
        LEFT JOIN 
            tbl_roll_stock AS stock ON itemOut.ri_roll_id = stock.roll_id
        LEFT JOIN 
            mst_items AS item ON stock.roll_mat_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON stock.roll_unit = unit.munId
        WHERE 
            a.ril_date BETWEEN '$startDate' AND '$endDate'
            AND stock.roll_mat_id = $itemId
        groupBy tnxNo,itemName,unitName;
    )

    UNION ALL 

    ( SELECT 
           $startDate as  tnxDate, 
           'Sales' AS tnxType,
            'a.profo_no' AS tnxNo, 
            b.leg_name AS praticulars, 
            SUM(stock.roll_qty) as tnxQty, 
            COUNT(stock.roll_id) as no_of_rolls,
            '1' as inOutType, 
            item.item_name AS itemName,
            unit.uni_name AS unitName

        FROM 
             proforma_invoice_level AS a
        LEFT JOIN
              proforma_item_level AS salesItem  ON a.profo_id = salesItem.proit_inw_id
        LEFT JOIN 
            tbl_ledger AS b ON a.profo_supplier = b.leg_id
        LEFT JOIN 
            mst_items AS item ON salesItem.proit_item_id = item.item_id
        LEFT JOIN 
            mst_units AS unit ON salesItem.proit_unit = unit.munId
        WHERE 
            a.profo_date BETWEEN '$startDate' AND '$endDate'
            AND salesItem.proit_item_id = $itemId
        groupBy tnxNo,itemName,unitName;
    )