<?php

namespace App\Models\Master;

use App\Models\CommonModal;

class MasterModal extends CommonModal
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

    function getLisofCompanies()
    {
        return $this->db->table('mst_shop, mst_compgroup')
            ->select('mst_shop.*,mst_compgroup.groupName')
            ->where('mst_shop.compGrp = mst_compgroup.gpId')
            ->get()->getResult();
    }

    function updateCompaAccessData($caompId, $acceessStatus)
    {
        $data = array(
            'compStatus' => $acceessStatus,
        );
        $builder = $this->db->table('mst_shop')->where('compId', $caompId)->update($data);
        return 2;
    }

    function getMineListData()
    {
        return $this->db->table('mst_mine, mst_client, mst_location')
            //    ->select('mst_mine.*,mst_client.groupName,mst_client.')
            ->where('mst_mine.clientId = mst_client.cl_id')
            ->where('mst_mine.locationId = mst_location.loc_id')
            ->get()->getResult();
        $sqlQry = 'SELECT * FROM mst_mine, mst_client, mst_location WHERE mst_mine.clientId = mst_client.cl_id AND mst_mine.locationId = mst_location.loc_id;';
    }

    function getUserRoleAreaListData()
    {
        return $this->db->table('erp_usercredintials')
            ->join('tbl_usershopmapping', 'erp_usercredintials.id =tbl_usershopmapping.usm_userId', 'left')
            ->orderBy('erp_usercredintials.id')->get()->getResult();
    }

    function getTailirSkillListData()
    {
        return $this->db->table('erp_usercredintials')
            ->where('erp_usercredintials.backEnd_role', 6)
            ->join('tbl_tailor_skill_mapping', 'erp_usercredintials.id =tbl_tailor_skill_mapping.ttsm_userId', 'left')
            ->orderBy('erp_usercredintials.id')->get()->getResult();
    }

    // save item 

    function saveItemDetails($data)
    {
        $this->db->transStart();
        // insert itemtable data
        $idata['mit_code'] = $data['mit_code'];
        $idata['mit_name'] = $data['mit_name'];
        $idata['mit_description'] = $data['mit_description'];
        $idata['mit_group'] = $data['mit_group'];
        $idata['mit_itemType'] = $data['mit_itemType'];
        $idata['mit_vat'] = $data['mit_vat'];
        $idata['mit_unit'] = $data['mit_unit'];
        $idata['mit_price'] = $data['mit_price'];
        $this->db->table('mst_item')->insert($idata); // insert item details
        $itemId = $this->db->insertId(); // get isnerted Id
        $mit_itemType = $data['mit_itemType'];
        if ($mit_itemType == 1 || $mit_itemType == 2) {
            $rData['mstc_ItemRefId'] = $itemId;
            $rData['mstc_purchasee'] = $data['mstc_purchasee'];
            $rData['mstc_brandId'] = $data['mstc_brandId'];
            $rData['mstc_image'] = $data['mstc_image'];
            $this->db->table('mst_itemaddcons')->insert($rData); // insert readymade item and consumables details
        }
        if ($mit_itemType == 3 || $mit_itemType == 6) {
            $tiData['mstt_refId'] = $itemId;
            $tiData['mstt_measuStyleId'] = $data['mstt_measuStyleId'];
            $tiData['mstt_draftCost'] = $data['mstt_draftCost'];
            $tiData['mstt_trailCost'] = $data['mstt_trailCost'];
            $tiData['mstt_stichiCost'] = $data['mstt_stichiCost'];
            $tiData['mstt_qc_checkid'] = $data['mstt_qc_checkid'];
            $this->db->table('mst_itemaddtailor')->insert($tiData); // insert tailor item details
            if (!empty($data['mstcl_itemId'])) {
                for ($i = 0; $i < sizeof($data['mstcl_itemId']); $i++) {
                    $tiConData['mstcl_refId'] = $itemId;
                    $tiConData['mstcl_itemId'] = $data['mstcl_itemId'][$i];
                    $tiConData['mstcl_qtyType'] = $data['mstcl_qtyType'][$i];
                    $tiConData['mstcl_title'] = $data['mstcl_title'][$i];
                    $tiConData['mstcl_qty'] = $data['mstcl_qty'][$i];
                    $this->db->table('mst_itematailconslist')->insert($tiConData); // insert tailor item details
                }
            }
        }
        if ($mit_itemType == 4 || $mit_itemType == 5) {
            if (!empty($data['msttlId_itemId'])) {
                for ($i = 0; $i < sizeof($data['msttlId_itemId']); $i++) {
                    $itmConData['msttl_refId'] = $itemId;
                    $itmConData['msttlId_itemId'] = $data['msttlId_itemId'][$i];
                    $itmConData['msttlId_qty'] = $data['msttlId_qty'][$i];
                    $this->db->table('mst_itematailitemlist')->insert($itmConData);
                }
            }
        }
        $this->db->transComplete();
        return 2;
    }

    function getItemList($itemListType)
    {
        $builder = $this->db->table('mst_item as a,mst_itemgroup as b, mst_units as c');
        $builder->select('a.*,b.*,c.*,CONCAT(a.mit_code,a.mit_name,b.itg_name) as searchFilled');
        if ($itemListType <= 6) {
            $statusCheck = 1;
            $builder->where('a.mit_itemType', $itemListType);
            $builder->where('a.mit_status', $statusCheck);
        } else {
            if ($itemListType == 7) {
                $statusCheck = 1;
            }
            if ($itemListType == 8) {
                $statusCheck = 0;
            }
            $builder->where('a.mit_status', $statusCheck);
        }
        $builder->where('a.mit_group=b.itGid')
            ->where('a.mit_unit=c.munId');
        return $builder->get()->getResult();
    }

    function getItemDetailWhileUpdating($id)
    {
        return $this->db->table('mst_item as a')
            ->join('mst_itemaddcons as b', 'a.itId=b.mstc_ItemRefId', 'left')
            ->join('mst_itemaddtailor as c', 'a.itId=c.mstt_refId', 'left')
            ->where('a.itId', $id)
            ->get()->getRow();
    }

    function updateItemDetails($data, $uid)
    {
        $this->db->transStart();
        // insert itemtable data
        $idata['mit_code'] = $data['mit_code'];
        $idata['mit_name'] = $data['mit_name'];
        $idata['mit_description'] = $data['mit_description'];
        $idata['mit_group'] = $data['mit_group'];
        $idata['mit_itemType'] = $data['mit_itemType'];
        $idata['mit_vat'] = $data['mit_vat'];
        $idata['mit_unit'] = $data['mit_unit'];
        $idata['mit_price'] = $data['mit_price'];
        $this->db->table('mst_item')->where('itId', $uid)->update($idata); // update item details

        $mit_itemType = $data['mit_itemType'];
        if ($mit_itemType == 1 || $mit_itemType == 2) {
            $rData['mstc_purchasee'] = $data['mstc_purchasee'];
            $rData['mstc_brandId'] = $data['mstc_brandId'];
            if (!empty($data['mstc_image'])) {
                $rData['mstc_image'] = $data['mstc_image'];
            }
            $this->db->table('mst_itemaddcons')->where('mstc_ItemRefId', $uid)->update($rData); // update readymade item and consumables details
        }
        if ($mit_itemType == 3 || $mit_itemType == 6) {
            $tiData['mstt_measuStyleId'] = $data['mstt_measuStyleId'];
            $tiData['mstt_draftCost'] = $data['mstt_draftCost'];
            $tiData['mstt_trailCost'] = $data['mstt_trailCost'];
            $tiData['mstt_stichiCost'] = $data['mstt_stichiCost'];
            $tiData['mstt_qc_checkid'] = $data['mstt_qc_checkid'];
            $this->db->table('mst_itemaddtailor')->where('mstt_refId', $uid)->update($tiData); // update tailor item details
            $this->db->table('mst_itematailconslist')->where('mstcl_refId', $uid)->delete();
            if (!empty($data['mstcl_itemId'])) {
                for ($i = 0; $i < sizeof($data['mstcl_itemId']); $i++) {
                    $tiConData['mstcl_refId'] = $uid;
                    $tiConData['mstcl_itemId'] = $data['mstcl_itemId'][$i];
                    $tiConData['mstcl_qtyType'] = $data['mstcl_qtyType'][$i];
                    $tiConData['mstcl_qty'] = $data['mstcl_qty'][$i];
                    $tiConData['mstcl_title'] = $data['mstcl_title'][$i];
                    $this->db->table('mst_itematailconslist')->insert($tiConData); // insert tailor item details
                }
            }
        }
        if ($mit_itemType == 4 || $mit_itemType == 5) {

            $this->db->table('mst_itematailitemlist')->where('msttl_refId', $uid)->delete();
            if (!empty($data['msttlId_itemId'])) {
                for ($i = 0; $i < sizeof($data['msttlId_itemId']); $i++) {
                    $itmConData['msttl_refId'] = $uid;
                    $itmConData['msttlId_itemId'] = $data['msttlId_itemId'][$i];
                    $itmConData['msttlId_qty'] = $data['msttlId_qty'][$i];
                    $this->db->table('mst_itematailitemlist')->insert($itmConData);
                }
            }
        }
        $this->db->transComplete();
        return 2;
    }

    function getOpeningStockData($shopId)
    {
        return $this->db->table('mst_item as a,mst_itemgroup as b, mst_units as c')
            ->where('a.mit_itemType<=', 2)
            ->where('a.mit_group=b.itGid')
            ->where('a.mit_unit=c.munId')
            ->join('stk_inventory as d', 'a.itId=d.stk_itemId AND d.stk_shopId =' . $shopId . ' AND d.stk_inouttype=0', 'left')
            // ->where('b.stk_shopId', $shopId)
            // ->where('b.stk_inouttype', 0)
            // ->where('b.stk_invoiceId', 0)
            ->groupBy('a.itId')
            ->get()->getResult();
    }

    function updateOpiningStock($output)
    {
        $cnt = 1;
        foreach ($output as $data) {
            $exitingRow = $this->getOpeningVlaueStausofItemSpecifcToShop($data['stk_itemId'], $data['stk_shopId']);
            if ($exitingRow == null) {
                $this->db->table('stk_inventory')->insert($data);
                $cnt++;
                // insert
            } else {
                //update
                $updateData = array(
                    'stk_qty' => $data['stk_qty'],
                    'stk_rate' => $data['stk_rate'],
                    'stk_date' => $data['stk_date'],
                );
                $this->db->table('stk_inventory')
                    ->where('stk_itemId', $data['stk_itemId'])
                    ->where('stk_shopId', $data['stk_shopId'])
                    ->where('stk_inouttype', 0)
                    ->where('stk_invoiceId', 0)
                    ->update($updateData);
            }
        }
        return $cnt;
    }

    function getOpeningVlaueStausofItemSpecifcToShop($stk_itemId, $stk_shopId)
    {
        return $this->db->table('stk_inventory')
            ->where('stk_inouttype', 0)
            ->where('stk_invoiceId', 0)
            ->where('stk_itemId', $stk_itemId)
            ->where('stk_shopId', $stk_shopId)
            ->countAllResults();
    }

    function getListOfStoriesData()
    {
        return $this->db->table('erp_usercredintials as a')
            ->select('a.id,a.userName,a.backEnd_role,b.*')
            ->join('erp_user_story as b', 'a.id=b.rs_userId', 'left')
            ->where('a.status', 1)
            ->get()->getResult();
    }
    //---------------------------Quality form management

    function getListOfQualityCheckFormsData()
    {
        return $this->db->table('mst_qc_form_main as a,mst_qc_form_child as b,erp_usercredintials as c')
            ->select('a.*,COUNT(b.qcc_formid) as noOfFilled,c.userName as createdby')
            ->where('a.qc_formid=b.qcc_formid')
            ->where('a.qc_addedBy=c.id')
            ->groupBy('a.qc_formid')
            ->get()->getResult();
    }

    function saveQualityCheckFormFilled($qc_formname, $qcc_filedname, $qcc_filleddescription, $qcc_filled_opt_req, $userid)
    {
        $this->db->transStart();
        $data = array(
            'qc_formname' => $qc_formname,
            'qc_createdDate' => date('Y-m-d H:i:s'),
            'qc_status' => 1,
            'qc_addedBy' => $userid,
        );
        $this->db->table('mst_qc_form_main')->insert($data); // insert item details
        $itemId = $this->db->insertId(); // get isnerted Id
        if (!empty($qcc_filedname)) {
            for ($i = 0; $i < sizeof($qcc_filedname); $i++) {
                $filledItem['qcc_formid'] = $itemId;
                $filledItem['qcc_filedname'] = preg_replace('/\s+/', '', $qcc_filedname[$i]);
                $filledItem['qcc_filleddescription'] = $qcc_filleddescription[$i];
                $filledItem['qcc_filled_opt_req'] = $qcc_filled_opt_req[$i];
                $this->db->table('mst_qc_form_child')->insert($filledItem);
            }
        }
        $this->db->transComplete();
        return $itemId;
    }

    function updateQualityCheckFormFilled($qc_formid, $qc_formname, $qcc_filedname, $qcc_filleddescription, $qcc_filled_opt_req, $userid)
    {
        $this->db->transStart();
        $data = array(
            'qc_formname' => $qc_formname,
            'qc_createdDate' => date('Y-m-d H:i:s'),
            'qc_status' => 1,
            'qc_addedBy' => $userid,
        );
        $this->db->table('mst_qc_form_main')->where('qc_formid', $qc_formid)->update($data); // insert item details
        $this->db->table('mst_qc_form_child')->where('qcc_formid', $qc_formid)->delete();
        if (!empty($qcc_filedname)) {
            for ($i = 0; $i < sizeof($qcc_filedname); $i++) {
                $filledItem['qcc_formid'] = $qc_formid;
                $filledItem['qcc_filedname'] = preg_replace('/\s+/', '', $qcc_filedname[$i]);
                $filledItem['qcc_filleddescription'] = $qcc_filleddescription[$i];
                $filledItem['qcc_filled_opt_req'] = $qcc_filled_opt_req[$i];
                $this->db->table('mst_qc_form_child')->insert($filledItem);
            }
        }
        $this->db->transComplete();
        return $qc_formid;
    }


    function updateQaulitCheckFormData($caompId, $acceessStatus)
    {
        $data = array(
            'qc_status' => $acceessStatus,
        );
        $builder = $this->db->table('mst_qc_form_main')->where('qc_formid', $caompId)->update($data);
        return 2;
    }
    function updateAlterMaster($caompId, $acceessStatus)
    {
        $data = array(
            'msa_status' => $acceessStatus,
        );
        $builder = $this->db->table('mst_alter_services')->where('msasId', $caompId)->update($data);
        return 2;
    }

    function saveBulkItemData($newItemData)
    {
        for ($i = 0; $i < sizeof($newItemData['itemTypeNew']); $i++) {
            // Item Data 
            $insItemTbaleData['mit_itemType'] = $newItemData['itemTypeNew'][$i];
            $insItemTbaleData['mit_group'] = $newItemData['itemGroupNew'][$i];
            $insItemTbaleData['mit_code'] = $newItemData['itemCodeNew'][$i];
            $insItemTbaleData['mit_name'] = $newItemData['itemNameNew'][$i];
            $insItemTbaleData['mit_description'] = $newItemData['descritopnNew'][$i];
            $insItemTbaleData['mit_unit'] = $newItemData['itemUnitNew'][$i];
            $insItemTbaleData['mit_vat'] = $newItemData['vatNew'][$i];
            $insItemTbaleData['mit_price'] = $newItemData['sugessttedPrice'][$i]; //sugeested price
            // insert item 
            $this->db->table('mst_item')->insert($insItemTbaleData); // insert item details
            $itemId = $this->db->insertId(); // get isnerted Id
            // insert remaining to other consubale table
            $insItemTbaleRelatedData['mstc_ItemRefId'] = $itemId;
            $insItemTbaleRelatedData['mstc_partyCode'] = $newItemData['partyCodeNew'][$i];
            $insItemTbaleRelatedData['mstc_purchasee'] = $newItemData['pruchasePrice'][$i];
            $insItemTbaleRelatedData['mstc_brandId'] = $newItemData['itemBrandNew'][$i];
            $this->db->table('mst_itemaddcons')->insert($insItemTbaleRelatedData); // insert item related details
        }
    }
    function saveLedger($postData, $ledgerData)
    {
        $this->db->transStart();
        $led_id =  $this->saveTableData($ledgerData, 'tbl_ledger');
        $postData['tbl_ledger_id'] = $led_id;
        $this->saveTableData($postData, 'tbl_led_bank');
        $this->db->transComplete();
        return $led_id;
    }
    function getLedger($type)
    {
        return $builder = $this->db->table('tbl_ledger as a')
            ->select('a.*,d.*,nm.tnx_id as noteMappingTNXId,')
            // ->join('tbl_led_contact as b', 'b.tlc_led_id = a.leg_id', 'left')
            // ->join('tbl_led_legal as c', 'c.tll_led_id = b.tlc_led_id', 'left')
            ->join('tbl_led_bank as d', 'd.tbl_ledger_id = a.leg_id', 'left')
            ->join('tbl_led_note_mapping nm','nm.leg_id = a.leg_id','left')
            ->whereNotIn('a.leg_type', $type)
            ->where('a.leg_status', 1)
            ->orderBy('a.leg_id')
            ->get()->getResult();
    }
    function updateLedger($postData, $ledgerData, $led_id)
    {
        $this->db->transStart();

        $this->updateTableData('tbl_ledger', ['leg_id' => $led_id], $ledgerData);
        $this->updateTableData('tbl_led_bank', ['tbl_ledger_id' => $led_id], $postData);

        $this->db->transComplete();
    }
    function getItems()
    {
        $this->ensureItemArticleSchema();

        // Host MySQL/MariaDB has no ANY_VALUE; sql_mode also omits ONLY_FULL_GROUP_BY.
        return $this->db->table('mst_items as a')
            ->select('a.*, 
                 parent.item_name AS parent_item_name,
                 parent.item_code AS parent_item_code,
                 GROUP_CONCAT(c.keyword_id SEPARATOR ",") AS keywords, 
                 GROUP_CONCAT(c.keyword_name SEPARATOR ",") AS keywordsName, 
                 e.uni_name, 
                 f.category_name, 
                 g.tgl_gst_per, 
                 h.thl_hsn, 
                 GROUP_CONCAT(d.item_img SEPARATOR ",") AS images')
            ->join('mst_items as parent', 'parent.item_id = a.item_parent_id', 'left')
            ->join('item_keywords_map as b', 'b.ikm_item_id = a.item_id', 'left')
            ->join('mst_keywords as c', 'c.keyword_id = b.ikm_keyword_id', 'left')
            ->join('item_imgs as d', 'd.item_img_id = a.item_id', 'left')
            ->join('mst_units as e', 'e.munId = a.item_unit', 'left')
            ->join('mst_category as f', 'f.category_id = a.item_category', 'left')
            ->join('tbl_gst_ledger as g', 'g.tgl_id = a.item_gst', 'left')
            ->join('tbl_hsn_ledger as h', 'h.thl_hsn_id = a.item_hsn', 'left')
            ->where('a.item_status', 1)
            ->orderBy('a.item_code', 'ASC')
            ->orderBy('a.item_parent_id', 'ASC')
            ->orderBy('a.item_id', 'ASC')
            ->groupBy('a.item_id')
            ->get()->getResult();
    }

    /**
     * Ensure article/shade columns exist (idempotent). Used by Item Master APIs.
     */
    function ensureItemArticleSchema(): void
    {
        $impl = new ProjectImplementationModal();
        $impl->ensureItemArticleColumns();
    }

    /**
     * Suggest next article code from settings prefix + max numeric suffix / max item_id.
     */
    function getNextItemArticleCode(?string $prefix = null): string
    {
        $settings = itemArticleReadSettings();
        $prefix = $prefix !== null && $prefix !== '' ? $prefix : ($settings['prefix'] ?? 'ST/');

        $rows = $this->db->table('mst_items')
            ->select('item_id, item_code')
            ->get()
            ->getResult();

        $maxNum = 0;
        foreach ($rows as $row) {
            $code = (string) ($row->item_code ?? '');
            if ($code !== '' && strpos($code, $prefix) === 0) {
                $suffix = substr($code, strlen($prefix));
                if (ctype_digit($suffix)) {
                    $maxNum = max($maxNum, (int) $suffix);
                }
            }
            $maxNum = max($maxNum, (int) $row->item_id);
        }

        return $prefix . ($maxNum + 1);
    }

    /**
     * Parent articles only (for Article → Shade picker).
     */
    function getParentArticles()
    {
        $this->ensureItemArticleSchema();
        return $this->db->table('mst_items')
            ->select('item_id, item_code, item_name, item_color, item_manufacturer, item_yarn, item_count, item_construction, item_width, item_weight, item_waving, item_pattern, item_type, item_form, item_finished_form, item_category, item_unit, item_gst, item_hsn, item_short_code, item_remark, item_buying_price, item_selling_price')
            ->where('item_status', 1)
            ->where('(item_parent_id IS NULL OR item_parent_id = 0)', null, false)
            ->orderBy('item_id', 'ASC')
            ->get()
            ->getResult();
    }

    function getItemById($itemId)
    {
        return $this->db->table('mst_items')->where('item_id', $itemId)->get()->getRow();
    }

    function isPrimaryItem($itemOrId): bool
    {
        if (is_object($itemOrId) || is_array($itemOrId)) {
            $row = (object) $itemOrId;
            $parentId = $row->item_parent_id ?? null;
            return empty($parentId) || (int) $parentId === 0;
        }
        $item = $this->getItemById($itemOrId);
        if (!$item) {
            return false;
        }
        return empty($item->item_parent_id) || (int) $item->item_parent_id === 0;
    }

    function countChildShades($parentId): int
    {
        if (empty($parentId)) {
            return 0;
        }
        return (int) $this->db->table('mst_items')
            ->where('item_parent_id', (int) $parentId)
            ->where('item_status', 1)
            ->countAllResults();
    }

    function getChildShades($parentId): array
    {
        if (empty($parentId)) {
            return [];
        }
        return $this->db->table('mst_items')
            ->where('item_parent_id', (int) $parentId)
            ->where('item_status', 1)
            ->orderBy('item_color', 'ASC')
            ->orderBy('item_id', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Find active child shade with the same colour (case-insensitive).
     */
    function findChildShadeByColor($parentId, string $color): ?object
    {
        $colorNorm = strtolower(trim($color));
        if ($parentId === null || $parentId === '' || $colorNorm === '') {
            return null;
        }
        foreach ($this->getChildShades($parentId) as $child) {
            if (strtolower(trim((string) ($child->item_color ?? ''))) === $colorNorm) {
                return $child;
            }
        }
        return null;
    }

    /**
     * Create (or return existing) first shade row from primary item_color.
     * Color optional: empty color → null. Duplicate colour → existing child id.
     */
    function createShadeFromParent(int $parentId): ?int
    {
        if ($parentId <= 0) {
            return null;
        }
        $parent = $this->getItemById($parentId);
        if (!$parent || !$this->isPrimaryItem($parent)) {
            return null;
        }
        $color = trim((string) ($parent->item_color ?? ''));
        if ($color === '') {
            return null;
        }
        $existing = $this->findChildShadeByColor($parentId, $color);
        if ($existing) {
            return (int) $existing->item_id;
        }

        $row = [
            'item_parent_id'     => $parentId,
            'item_code'          => $parent->item_code ?: ('ST/' . $parentId),
            'item_manufacturer'  => $parent->item_manufacturer ?? null,
            'item_color'         => $color,
            'item_name'          => $parent->item_name ?? null,
            'item_yarn'          => $parent->item_yarn ?? null,
            'item_count'         => $parent->item_count ?? null,
            'item_construction'  => $parent->item_construction ?? null,
            'item_width'         => $parent->item_width ?? null,
            'item_weight'        => $parent->item_weight ?? null,
            'item_waving'        => $parent->item_waving ?? null,
            'item_pattern'       => $parent->item_pattern ?? null,
            'item_type'          => $parent->item_type ?? null,
            'item_form'          => $parent->item_form ?? null,
            'item_finished_form' => $parent->item_finished_form ?? null,
            'item_category'      => $parent->item_category ?? null,
            'item_unit'          => $parent->item_unit ?? null,
            'item_gst'           => $parent->item_gst ?? null,
            'item_hsn'           => $parent->item_hsn ?? null,
            'item_short_code'    => $parent->item_short_code ?? null,
            'item_remark'        => $parent->item_remark ?? null,
            'item_buying_price'  => $parent->item_buying_price ?? null,
            'item_selling_price' => $parent->item_selling_price ?? null,
            'item_status'        => 1,
        ];

        $shadeId = (int) $this->saveTableData($row, 'mst_items');
        return $shadeId > 0 ? $shadeId : null;
    }

    /**
     * Remap stock/txn FKs that still point at a primary to its base-color shade.
     * Only touches known columns when table/field exist (idempotent).
     */
    function remapMatIdFromPrimaryToShade(int $primaryId, int $shadeId): int
    {
        if ($primaryId <= 0 || $shadeId <= 0 || $primaryId === $shadeId) {
            return 0;
        }
        $targets = [
            ['tbl_roll_stock', 'roll_mat_id'],
            ['inward_item_level', 'init_mat_id'],
            ['po_items', 'items_id'],
            ['physical_stock_items', 'psi_mat_id'],
            ['opening_stock_items', 'osi_mat_id'],
            ['proforma_items', 'proit_mat_id'],
            ['quotation_items', 'quit_item'],
            ['sales_items', 'sait_item'],
        ];
        $updated = 0;
        foreach ($targets as [$table, $column]) {
            if (!$this->db->tableExists($table) || !$this->db->fieldExists($column, $table)) {
                continue;
            }
            $this->db->table($table)
                ->where($column, $primaryId)
                ->update([$column => $shadeId]);
            $updated += (int) $this->db->affectedRows();
        }
        return $updated;
    }

    /**
     * Idempotent: for each primary with colour and no matching child shade, create shade
     * and remap FKs that still point at the primary.
     *
     * @return array{created:int,remapped:int,shades:array<int,int>}
     */
    function migrateParentBaseColorsToShades(): array
    {
        $result = ['created' => 0, 'remapped' => 0, 'shades' => []];

        $primaries = $this->db->table('mst_items')
            ->select('item_id, item_color')
            ->where('(item_parent_id IS NULL OR item_parent_id = 0)', null, false)
            ->where('item_status', 1)
            ->groupStart()
            ->where('item_color IS NOT NULL', null, false)
            ->where('item_color !=', '')
            ->groupEnd()
            ->get()
            ->getResult();

        foreach ($primaries as $primary) {
            $parentId = (int) $primary->item_id;
            $before = $this->findChildShadeByColor($parentId, (string) $primary->item_color);
            $shadeId = $this->createShadeFromParent($parentId);
            if (!$shadeId) {
                continue;
            }
            if (!$before) {
                $result['created']++;
            }
            $result['shades'][$parentId] = $shadeId;
            // Once a shade exists, primary must not remain as stock mat_id
            if ($this->countChildShades($parentId) > 0) {
                $result['remapped'] += $this->remapMatIdFromPrimaryToShade($parentId, $shadeId);
            }
        }

        return $result;
    }

    /**
     * Purchase/stock mat id: primary alone is OK; primary with shades must use a shade child.
     *
     * @return array{ok:bool,mat_id:?int,msg:string}
     */
    function resolveStockMatId($matId): array
    {
        $matId = (int) $matId;
        if ($matId <= 0) {
            return ['ok' => false, 'mat_id' => null, 'msg' => 'Select Article and Shade (or a standalone Article).'];
        }
        $item = $this->getItemById($matId);
        if (!$item || (int) ($item->item_status ?? 1) !== 1) {
            return ['ok' => false, 'mat_id' => null, 'msg' => 'Selected item not found'];
        }
        if ($this->isPrimaryItem($item)) {
            $kids = $this->countChildShades($matId);
            if ($kids > 0) {
                return [
                    'ok' => false,
                    'mat_id' => null,
                    'msg' => 'Select a shade under the primary article before saving stock',
                ];
            }
            return ['ok' => true, 'mat_id' => $matId, 'msg' => ''];
        }
        // Shade must point at an existing primary
        $parent = $this->getItemById($item->item_parent_id);
        if (!$parent || !$this->isPrimaryItem($parent)) {
            return ['ok' => false, 'mat_id' => null, 'msg' => 'Shade is not linked to a valid primary article'];
        }
        return ['ok' => true, 'mat_id' => $matId, 'msg' => ''];
    }

    /**
     * Unique item_code among parent/standalone rows (exclude current id when updating).
     */
    function isParentItemCodeUnique(string $itemCode, $excludeItemId = null): bool
    {
        $builder = $this->db->table('mst_items')
            ->where('item_code', $itemCode)
            ->where('(item_parent_id IS NULL OR item_parent_id = 0)', null, false);
        if ($excludeItemId) {
            $builder->where('item_id !=', $excludeItemId);
        }
        return $builder->countAllResults() === 0;
    }

    function cascadeItemCodeToChildren($parentId, string $itemCode): void
    {
        $this->db->table('mst_items')
            ->where('item_parent_id', $parentId)
            ->update(['item_code' => $itemCode]);
    }

    function cascadeManufacturerToChildren($parentId, $manufacturer): void
    {
        $this->db->table('mst_items')
            ->where('item_parent_id', $parentId)
            ->update(['item_manufacturer' => $manufacturer]);
    }

    function getPo()
    {
        // `po_id`, `po_no`, `po_date`, `ref_no`, `ref_date`, `suppliers_id`, `del_location`, 
        // `remark`, `net_amt`, `total_amt`, `gst_amount`, `freight_charges`, `additional_charges`,
        //  `gst_id`, `discount`, `round_off`, `invoice_amt`, `status` FROM `po_transactions` 
        return $this->db->table('po_transactions as a')
            // ->select('a.*,group_concat(c.keyword_id separator ",") as keywords,group_concat(c.keyword_name separator ",") as keywordsName,e.uni_name,f.category_name,g.tgl_gst_per,h.thl_hsn,group_concat(d.item_img separator ",") as images')
            // ->select('a.*,group_concat(b.* separator ",") as po_items')
            ->select('a.*,b.leg_name as supplier,s.leg_name as supplierAndCustomer')
            ->join('tbl_ledger as b', 'b.leg_id = a.suppliers_id', 'left')
            ->join('tbl_ledger as s', 's.leg_id = a.supplier_and_customer', 'left')
            // ->join('po_items as c', 'c.po_id = a.po_id', 'left')
            ->where('a.status', 1)
            ->orderBy('a.po_id')
            ->groupBy('a.po_id')
            ->get()->getResult();
    }

    function getPoInvoice()
    {
        //   `po_transactions`(`po_id`, `po_tnx_ref`, `po_inc_no`, `po_no`, `po_date`, `ref_no`, `ref_date`, 
        //   `suppliers_id`, `agent`, `del_location`, `supplier_and_customer`, `remark`, `net_amt`, `total_amt`, `gst_amount`, 
        //   `freight_charges`, `additional_charges`, `gst_id`, `discount`, `round_off`, `invoice_amt`, `status`) 
        return $this->db->table('po_transactions as a')
            ->select('a.*,b.leg_name as supplier,s.leg_name as supplierAndCustomer,agent.leg_name as Agent,shop.*,g.*')
            ->join('tbl_ledger as b', 'b.leg_id = a.suppliers_id', 'left')
            ->join('tbl_ledger as s', 's.leg_id = a.supplier_and_customer', 'left')
            ->join('tbl_ledger as agent', 'agent.leg_id = a.agent', 'left')
            ->join('mst_shop as shop', 'shop.compId = a.del_location', 'left')
            ->join('tbl_gst_ledger as g', 'g.tgl_id = a.gst_id', 'left')
            ->where('a.status', 1)
            ->orderBy('a.po_id')
            ->groupBy('a.po_id')
            ->get()->getResult();
    }
    function getPoItemsInvoice()
    {
        // `item_id`, `item_name`, `item_yarn`, `item_count`, `item_construction`, `item_color`,
        //  `item_width`, `item_weight`, `item_waving`, `item_buying_price`, `item_selling_price`,
        //  `item_remark`, `item_print_patten`, `item_type`, `item_category`, `item_unit`, `item_gst`,
        //  `item_hsn`, `item_keyword_id`, `item_images_id`, `item_status` FROM `mst_items`
        //  `po_id`, `items_id`, `unit_id`, `qty`, `rate`, `itemAmt`, `remarks` FROM `po_items`
        return $this->db->table('po_items as a')
            ->select('a.*,f.*,e.uni_name as unit')
            ->join('mst_units as e', 'e.munId = a.unit_id', 'left')
            ->join('mst_items as f', 'f.item_id = a.items_id', 'left')
            ->orderBy('a.items_id')
            ->groupBy('a.items_id')
            ->get()->getResult();
    }


    # transport master 
    function getTransport()
    {
        return $this->db->table('mst_trans as a ')
            ->select('a.*')
            // ->join('mst_state as b','b.state_gst_code = a.trans_state' ,'left')
            ->where('a.trans_status', 1)
            ->orderBy('a.trans_id')
            ->get()->getResult();
    }

    function getProcessList()
    {
        return $this->db->table('mst_process as a')
            ->select('a.*, g.tgl_gst_per, h.thl_hsn')
            ->join('tbl_gst_ledger as g', 'g.tgl_id = a.process_gst', 'left')
            ->join('tbl_hsn_ledger as h', 'h.thl_hsn_id = a.process_hsn', 'left')
            // ->where('a.process_status', 1)
            ->orderBy('a.process_id')
            ->get()->getResult();
    }
}
