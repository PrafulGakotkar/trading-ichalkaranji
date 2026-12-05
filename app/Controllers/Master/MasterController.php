<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\MasterModal;

class MasterController extends BaseController
{

    function tranxMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/tranxMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfTranxJsonAjax()
    {
        // `tnx_id`, `tnx_renewal`, `tnx_fin_year`, `tnx_type`, `tnx_prefix`, `tnx_num_starter`,
        //  `tnx_suffix`, `tnx_format_name`, `tnx_challan_title`, `tnx_invoice_title`, `tnx_status`
        //  FROM `mst_tranx`    
        $MasterModel = new MasterModal();
        $data['fyList'] = $MasterModel->getResultData('mst_financial_year');
        $data["tnxList"] = $MasterModel->getResultData('mst_tranx');
        $data["tnxTypes"] = tnxType;
        echo json_encode($data);
    }

    function saveTranxDataAjax()
    {
        // `tnx_id`, `tnx_renewal`, `tnx_fin_year`, `tnx_type`, `tnx_prefix`, `tnx_num_starter`,
        //  `tnx_suffix`, `tnx_format_name`, `tnx_challan_title`, `tnx_invoice_title`, `tnx_status`
        //  FROM `mst_tranx` 
        $postData = [
            'tnx_renewal' => 1,
            'tnx_fin_year' => $this->request->getPost('tnx_fin_year'),
            'tnx_type' => $this->request->getPost('tnx_type'),
            'tnx_prefix' => $this->request->getPost('tnx_prefix'),
            'tnx_num_starter' => $this->request->getPost('tnx_num_starter'),
            'tnx_invoice_title' => $this->request->getPost('tnx_invoice_title'),
            'tnx_suffix' => $this->request->getPost('tnx_suffix'),
            'tnx_format_name' => $this->request->getPost('tnx_format_name'),
            'tnx_challan_title' => $this->request->getPost('tnx_challan_title'),
            'tnx_rollNum_starter' => $this->request->getPost('tnx_rollNum_starter'),
            'tnx_rollPrefix' => $this->request->getPost('tnx_rollPrefix')
        ];
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_tranx');
        $data["tnxList"] = $MasterModel->getResultData('mst_tranx');
        echo json_encode($data);
    }

    function updateTranxDataAjax()
    {
        $id['id'] = $this->request->getPost('tnxId');
        $postData = [
            'tnx_renewal' => 1,
            'tnx_fin_year' => $this->request->getPost('tnx_fin_year'),
            'tnx_type' => $this->request->getPost('tnx_type'),
            'tnx_prefix' => $this->request->getPost('tnx_prefix'),
            'tnx_num_starter' => $this->request->getPost('tnx_num_starter'),
            'tnx_invoice_title' => $this->request->getPost('tnx_invoice_title'),
            'tnx_suffix' => $this->request->getPost('tnx_suffix'),
            'tnx_format_name' => $this->request->getPost('tnx_format_name'),
            'tnx_challan_title' => $this->request->getPost('tnx_challan_title'),
            'tnx_rollNum_starter' => $this->request->getPost('tnx_rollNum_starter'),
            'tnx_rollPrefix' => $this->request->getPost('tnx_rollPrefix')
        ];
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_tranx', ['tnx_id' => $id], $postData);
        $data["tnxList"] = $MasterModel->getResultData('mst_tranx');
        echo json_encode($data);
    }

    // // changeTranxStatusAjax

    function changeTranxStatusAjax()
    {
        $where['tnx_id'] = $this->request->getPost('tranxIdForStatus');
        $postData['tnx_status'] = $this->request->getPost('acceessStatus');
        $table = 'mst_tranx';
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data["tnxList"] = $MasterModel->getResultData('mst_tranx');
        echo json_encode($data);
    }


    // ************************ financial year Master ***************************


    function fyMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/fyMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfFYJsonAjax()
    {
        // `mst_        `(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $MasterModel = new MasterModal();
        $data['fyList'] = $MasterModel->getResultData('mst_financial_year');
        echo json_encode($data);
    }

    function saveFYDataAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $postData['name'] = $this->request->getPost('fyName');
        $postData['start_date'] = $this->request->getPost('fyStartDate');
        $postData['end_date'] = $this->request->getPost('fyEndDate');
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_financial_year');
        $data['fyList'] = $MasterModel->getResultData('mst_financial_year');
        echo json_encode($data);
    }

    function updateFYDataAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $id['id'] = $this->request->getPost('fyId');
        $postData['name'] = $this->request->getPost('fyName');
        $postData['start_date'] = $this->request->getPost('fyStartDate');
        $postData['end_date'] = $this->request->getPost('fyEndDate');
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_financial_year', ['id' => $id], $postData);
        $data['fyList'] = $MasterModel->getResultData('mst_financial_year');
        echo json_encode($data);
    }

    // changeFYStatusAjax

    function changeFYStatusAjax()
    {
        $where['id'] = $this->request->getPost('fyIdForStatus');
        // $postData['status'] = $this->request->getPost('acceessStatus');
        $postData['status'] = 1;
        $table = 'mst_financial_year';
        $MasterModel = new MasterModal();
        $MasterModel->updateAllStatus($table, ['status' => 0]);
        $MasterModel->updateTableData($table, $where, $postData);
        $data['fyList'] = $MasterModel->getResultData($table);
        echo json_encode($data);
    }
    #transport master
    function transportMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);

            return view('Masters/transportMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfTransportJsonAjax()
    {

        $MasterModel = new MasterModal();
        $data["transList"] = $MasterModel->getTransport();
        $data['states'] = $MasterModel->getResultWhereData('mst_state', ['state_status' => 1]);
        echo json_encode($data);
    }

    function saveTransportDataAjax()
    {
        //    ? `trans_id`, `trans_comp_name`, `trans_address`, `trans_town`, `trans_state`, `trans_gst`, `trans_pin`, `trans_stateCode`, 
        // `trans_contactPerson`, `trans_number`, `trans_email`, `trans_pan`, `trans_tds`, `trans_status` FROM `trans_tds`
        $postData = [
            'trans_comp_name' => $this->request->getPost('trans_comp_name'),
            'trans_address' => $this->request->getPost('trans_address'),
            'trans_town' => $this->request->getPost('trans_town'),
            'trans_state' => $this->request->getPost('trans_state'),
            'trans_gst' => $this->request->getPost('trans_gst'),
            'trans_pin' => $this->request->getPost('trans_pin'),
            'trans_stateCode' => $this->request->getPost('trans_stateCode'),
            'trans_contactPerson' => $this->request->getPost('trans_contactPerson'),
            'trans_number' => $this->request->getPost('trans_number'),
            'trans_email' => $this->request->getPost('trans_email'),
            'trans_pan' => $this->request->getPost('trans_pan'),
            'trans_tds' => $this->request->getPost('trans_tds'),
        ];
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_trans');
        $data["transList"] = $MasterModel->getTransport();
        echo json_encode($data);
    }

    function updateTransportDataAjax()
    {
        $id = $this->request->getPost('transId');
        $postData = [
            'trans_comp_name' => $this->request->getPost('trans_comp_name'),
            'trans_address' => $this->request->getPost('trans_address'),
            'trans_town' => $this->request->getPost('trans_town'),
            'trans_state' => $this->request->getPost('trans_state'),
            'trans_gst' => $this->request->getPost('trans_gst'),
            'trans_pin' => $this->request->getPost('trans_pin'),
            // 'trans_stateCode' => $this->request->getPost('trans_stateCode'),
            'trans_contactPerson' => $this->request->getPost('trans_contactPerson'),
            'trans_number' => $this->request->getPost('trans_number'),
            'trans_email' => $this->request->getPost('trans_email'),
            'trans_pan' => $this->request->getPost('trans_pan'),
            'trans_tds' => $this->request->getPost('trans_tds'),
        ];
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_trans', ['trans_id' => $id], $postData);
        $data["transList"] = $MasterModel->getTransport();
        echo json_encode($data);
    }

    // // changeTransportStatusAjax

    function changeTransportStatusAjax()
    {
        $where['trans_id'] = $this->request->getPost('transIdForStatus');
        $postData['trans_status'] = $this->request->getPost('acceessStatus');
        $table = 'mst_trans';
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data["transList"] = $MasterModel->getTransport();
        echo json_encode($data);
    }

    // lledgeer data 

    function manageLedgers()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/ledgerMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getLedgersList()
    {
        $MasterModel = new MasterModal();
        $data['listData'] = $this->getLedgerDataList();
        $data['ledgerType'] = ledgerType;
        $data['tnxData'] = $MasterModel->getTransactionListData([17, 18]);
        echo json_encode($data);
    }

    function saveLedgerDetails()
    {
        $ledgerData['leg_name'] = $this->request->getPost('ledgerName');
        $ledgerData['leg_type'] = $this->request->getPost('ledgerType');
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        $MasterModel = new MasterModal();
        if ($ledgerData['leg_type'] == 5) {
            // `tlb_id`, `tbl_ledger_id`, `tlb_name`, `tlb_accNo`, `tlb_bank_ifsc`, `tlb_branch_name`, `tlb_bank_address`, `` FROM `tbl_led_bank`
            $bankData['tlb_name'] = $this->request->getPost('ledgerAccountHolder');
            $bankData['tlb_accNo'] = $this->request->getPost('ledgerAccountNumber');
            $bankData['tlb_bank_address'] = $this->request->getPost('ledgerBankAddress');
            $bankData['tlb_bank_ifsc'] = $this->request->getPost('ledgerIFSCCode');
            $bankData['tlb_bank_name'] = $this->request->getPost('ledgerBankName');
            $bankData['tlb_branch_name'] = $this->request->getPost('ledgerBranchName');
            $MasterModel->saveLedger($bankData, $ledgerData);
        }

        $legId =  $MasterModel->saveTableData($ledgerData, 'tbl_ledger');

        if ($ledgerData['leg_type'] == 12 && !empty($legId)) {
            $transactionData = [
                'tnx_id' => $this->request->getPost('noteTransactionType'),
                'leg_id' => $legId,
            ];
            $MasterModel->saveTableData($transactionData, 'tbl_led_note_mapping');
        }

        $data['listData'] = $MasterModel->getLedger([1, 2, 3, 4, 10]);
        echo json_encode($data);
    }
    function getLedgerDataList()
    {
        $MasterModel = new MasterModal();
        return $MasterModel->getLedger([1, 2, 3, 4, 10]);
    }
    function updateLedgerDetails()
    {
        $led_id = $this->request->getPost('ledgerId');

        $ledgerData['leg_name'] = $this->request->getPost('ledgerName');
        $ledgerData['leg_type'] = $this->request->getPost('ledgerType');
        $ledgerData['leg_status'] = 1;
        $ledgerData['leg_added_by'] = $this->request->getPost('loggedUserId');
        $ledgerData['leg_timeStamp'] = date('Y-m-d H:i:s');
        $MasterModel = new MasterModal();
        if ($ledgerData['leg_type'] == 5) {
            // `tlb_id`, `tbl_ledger_id`, `tlb_name`, `tlb_accNo`, `tlb_bank_ifsc`, `tlb_branch_name`, `tlb_bank_address`, `` FROM `tbl_led_bank`
            $bankData['tlb_name'] = $this->request->getPost('ledgerAccountHolder');
            $bankData['tlb_accNo'] = $this->request->getPost('ledgerAccountNumber');
            $bankData['tlb_bank_address'] = $this->request->getPost('ledgerBankAddress');
            $bankData['tlb_bank_ifsc'] = $this->request->getPost('ledgerIFSCCode');
            $bankData['tlb_bank_name'] = $this->request->getPost('ledgerBankName');
            $bankData['tlb_branch_name'] = $this->request->getPost('ledgerBranchName');

            $MasterModel->updateLedger($bankData, $ledgerData, $led_id);
        }
        if ($ledgerData['leg_type'] == 12) {
            $transactionData = [
                'tnx_id' => $this->request->getPost('noteTransactionType'),
                'leg_id' => $led_id
            ];
            $MasterModel->updateTableData('tbl_led_note_mapping', ['leg_id' => $led_id], $transactionData);
        }
        $MasterModel->updateTableData('tbl_ledger', ['leg_id' => $led_id], $ledgerData);
        $data['listData'] = $MasterModel->getLedger([1, 2, 3, 4, 10]);
        echo json_encode($data);
    }
    function changeLedgerStatus()
    {
        $where['leg_id'] = $this->request->getPost('ledgerIdForStatus');
        $postData['leg_status'] = $this->request->getPost('acceessStatus') == 1 ? 0 : 1;
        $table = 'tbl_ledger';
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data['listData'] = $MasterModel->getLedger([1, 2, 3, 4, 10]);
        echo json_encode($data);
    }


    function keywordMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $MasterModal = new MasterModal();
            $data['companyData'] = $MasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Masters/keywordView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function categoryMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            // return view('Masters/categoryAndKeywordView', $data);
            return view('Masters/categoryView ', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListKeywordAndCategoryAjax()
    {
        // `keyword_id`, `keyword_name` FROM `mst_keywords`
        // `category_id`, `category_name` FROM `mst_category`
        $MasterModel = new MasterModal();
        $data['keywordList'] = $MasterModel->getResultData('mst_keywords');
        $data['categoryList'] = $MasterModel->getResultData('mst_category');
        echo json_encode($data);
    }

    function addKeywordAjax()
    {
        // {SELECT `tgl_id`, `tgl_keyword_per` FROM `tbl_keyword_ledger` WHERE 1
        $postData['keyword_name'] = $this->request->getPost('keyword_name');
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_keywords');
        $data = $MasterModel->getResultData('mst_keywords');
        echo json_encode($data);
    }

    function updateKeywordAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $id['keyword_id'] = $this->request->getPost('keyword_id');
        $postData['keyword_name'] = $this->request->getPost('keyword_name');
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_keywords', ['keyword_id' => $id], $postData);
        $data['keywordList'] = $MasterModel->getResultData('mst_keywords');
        echo json_encode($data);
    }

    function deleteKeywordAjax()
    {
        $where['keyword_id'] = $this->request->getPost('userId');
        $table = 'mst_keywords';
        $MasterModel = new MasterModal();
        $MasterModel->deleteDataWithWhere($table, $where);
        $data['keywordList'] = $MasterModel->getResultData('mst_keywords');
        echo json_encode($data);
    }
    function addCategoryAjax()
    {
        // `category_id`, `category_name` FROM `mst_category`
        $postData['category_name'] = $this->request->getPost('category_name');
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_category');
        $data['categoryList'] = $MasterModel->getResultData('mst_category');
        echo json_encode($data);
    }

    function updateCategoryAjax()
    {
        $id['category_id'] = $this->request->getPost('category_id');
        $postData['category_name'] = $this->request->getPost('category_name');
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_category', ['category_id' => $id], $postData);
        $data['categoryList'] = $MasterModel->getResultData('mst_category');
        echo json_encode($data);
    }

    function deleteCategoryAjax()
    {
        $where['category_id'] = $this->request->getPost('userId');
        $table = 'mst_category';
        $MasterModel = new MasterModal();
        $MasterModel->deleteDataWithWhere($table, $where);
        $data['categoryList'] = $MasterModel->getResultData('mst_category');
        echo json_encode($data);
    }
    //---------------------------item Master----------------------------------------
    // Phase 1 (done): item_code + parent/shade on mst_items; Item Master UX.
    // Phase 2 (done): Article→Shade pickers on Purchase Inward + PO; item_code labels.
    // Phase 3A (done): QR scan Article→Shade + stickers/labels use item_code.
    // Phase 3B (done): Quotation/Proforma ArticleShadePicker. FKs remain item_id.

    function itemMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/itemMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfItemJsonAjax()
    {
        $MasterModel = new MasterModal();
        $MasterModel->ensureItemArticleSchema();

        $settings = itemArticleReadSettings();
        $data['itemType'] = itemType;
        $data['itemForm'] = itemForm;
        $data['itemFinishedForm'] = itemFinishedForm;
        $data['categoryList'] = $MasterModel->getResultData('mst_category');
        $data['itemList'] = $MasterModel->getItems();
        $data['parentArticles'] = $MasterModel->getParentArticles();
        $data['keywordsList'] = $MasterModel->getResultData('mst_keywords');
        $data['unitsList'] = $MasterModel->getResultData('mst_units');
        $data['gstList'] = $MasterModel->getResultData('tbl_gst_ledger');
        $data['hsnList'] = $MasterModel->getResultData('tbl_hsn_ledger');
        $data['articleSettings'] = $settings;
        $data['nextArticleCode'] = $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/');

        return json_encode($data);
    }

    function getNextItemArticleCodeAjax()
    {
        $MasterModel = new MasterModal();
        $MasterModel->ensureItemArticleSchema();
        $settings = itemArticleReadSettings();
        $prefix = $this->request->getPost('prefix');
        if ($prefix === null || $prefix === '') {
            $prefix = $settings['prefix'] ?? 'ST/';
        }
        echo json_encode([
            'status' => 200,
            'nextArticleCode' => $MasterModel->getNextItemArticleCode($prefix),
            'articleSettings' => $settings,
        ]);
    }

    function updateItemArticleSettingsAjax()
    {
        $mode = trim((string) $this->request->getPost('mode'));
        $prefix = trim((string) $this->request->getPost('prefix'));
        if (!in_array($mode, ['auto', 'manual'], true)) {
            $mode = 'auto';
        }
        if ($prefix === '') {
            $prefix = 'ST/';
        }
        $ok = itemArticleWriteSettings([
            'mode' => $mode,
            'prefix' => $prefix,
        ]);
        $settings = itemArticleReadSettings();
        $MasterModel = new MasterModal();
        echo json_encode([
            'status' => $ok ? 200 : 500,
            'msg' => $ok ? 'Article settings saved' : 'Unable to save settings',
            'articleSettings' => $settings,
            'nextArticleCode' => $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/'),
        ]);
    }

    /**
     * Build mst_items payload including article/shade fields.
     */
    private function buildItemPostData(bool $isUpdate = false): array
    {
        $MasterModel = new MasterModal();
        $MasterModel->ensureItemArticleSchema();
        $settings = itemArticleReadSettings();

        $parentId = $this->request->getPost('item_parent_id');
        $parentId = ($parentId === '' || $parentId === null || $parentId === '0') ? null : (int) $parentId;

        $postData = [
            'item_form' => $this->request->getPost('item_form'),
            'item_finished_form' => $this->request->getPost('item_finished_form'),
            'item_short_code' => $this->request->getPost('item_short_code'),
            'item_name' => $this->request->getPost('item_name'),
            'item_yarn' => $this->request->getPost('item_yarn'),
            'item_count' => $this->request->getPost('item_count'),
            'item_construction' => $this->request->getPost('item_construction'),
            'item_color' => $this->request->getPost('item_color'),
            'item_width' => $this->request->getPost('item_width'),
            'item_weight' => $this->request->getPost('item_gsm'),
            'item_waving' => $this->request->getPost('item_waving'),
            'item_buying_price' => $this->request->getPost('item_buying_price'),
            'item_selling_price' => $this->request->getPost('item_selling_price'),
            'item_remark' => $this->request->getPost('item_remark'),
            'item_pattern' => $this->request->getPost('item_pattern'),
            'item_type' => $this->request->getPost('item_type'),
            'item_category' => $this->request->getPost('item_category'),
            'item_unit' => $this->request->getPost('item_unit'),
            'item_gst' => $this->request->getPost('item_gst'),
            'item_hsn' => $this->request->getPost('item_hsn'),
            'item_manufacturer' => $this->request->getPost('item_manufacturer'),
            'item_parent_id' => $parentId,
        ];

        $itemCode = trim((string) $this->request->getPost('item_code'));
        $entryMode = strtolower(trim((string) $this->request->getPost('item_entry_mode')));
        // Explicit article mode always creates/keeps a primary (never demote via stray parent id)
        if ($entryMode === 'article') {
            $parentId = null;
            $postData['item_parent_id'] = null;
        }

        if ($parentId) {
            $parent = $MasterModel->getItemById($parentId);
            // Parent must itself be primary — never nest under a shade
            if ($parent && $MasterModel->isPrimaryItem($parent)) {
                $postData['item_code'] = $parent->item_code ?: ('ST/' . $parent->item_id);
                if ($postData['item_manufacturer'] === null || $postData['item_manufacturer'] === '') {
                    $postData['item_manufacturer'] = $parent->item_manufacturer;
                }
                // Copy shared fabric specs from parent when blank on shade create
                if (!$isUpdate) {
                    $copyFields = [
                        'item_name', 'item_yarn', 'item_count', 'item_construction', 'item_width',
                        'item_weight', 'item_waving', 'item_pattern', 'item_type', 'item_form',
                        'item_finished_form', 'item_category', 'item_unit', 'item_gst', 'item_hsn',
                        'item_short_code', 'item_remark',
                    ];
                    foreach ($copyFields as $field) {
                        $posted = $postData[$field] ?? null;
                        if ($posted === null || $posted === '') {
                            if ($field === 'item_weight') {
                                $postData[$field] = $parent->item_weight;
                            } else {
                                $postData[$field] = $parent->$field ?? null;
                            }
                        }
                    }
                }
                $postData['item_parent_id'] = (int) $parentId;
            } else {
                // Invalid parent → fall back to new primary article
                $postData['item_code'] = $itemCode !== '' ? $itemCode : $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/');
                $postData['item_parent_id'] = null;
            }
        } else {
            if ($itemCode === '') {
                if (($settings['mode'] ?? 'auto') === 'auto' || !$isUpdate) {
                    $itemCode = $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/');
                }
            }
            $postData['item_code'] = $itemCode;
            $postData['item_parent_id'] = null;
        }

        return $postData;
    }

    function saveItemDataAjax()
    {
        $MasterModel = new MasterModal();
        $postData = $this->buildItemPostData(false);

        if (empty($postData['item_parent_id'])) {
            if ($postData['item_code'] === '' || $postData['item_code'] === null) {
                echo json_encode(['status' => 400, 'msg' => 'Article Number is required']);
                return;
            }
            if (!$MasterModel->isParentItemCodeUnique((string) $postData['item_code'])) {
                echo json_encode(['status' => 400, 'msg' => 'Article Number already exists on another parent article']);
                return;
            }
        } else {
            if (trim((string) ($postData['item_color'] ?? '')) === '') {
                echo json_encode(['status' => 400, 'msg' => 'Shade / Colour is required under the primary article']);
                return;
            }
        }

        $itemId = $MasterModel->saveTableData($postData, 'mst_items');

        $keywords = $this->request->getPost('item_keyword[]');
        if (!empty($keywords)) {
            $itemKeyword = [];
            foreach ($keywords as $keyword) {
                $itemKeyword[] = [
                    'ikm_item_id' => $itemId,
                    'ikm_keyword_id' => $keyword,
                ];
            }
            $MasterModel->bulkInsertTable('item_keywords_map', $itemKeyword);
        }
        $itemData = [];
        $uploadMsg = $this->storeItemImagesFromRequest($itemId);
        if ($uploadMsg !== '') {
            $itemData['msg'] = $uploadMsg;
        }
        $itemData['status'] = 200;
        $itemData['itemId'] = (int) $itemId;

        // Article with colour → auto-create first shade so base colour is stockable
        $shadeId = null;
        if (empty($postData['item_parent_id']) && trim((string) ($postData['item_color'] ?? '')) !== '') {
            $shadeId = $MasterModel->createShadeFromParent((int) $itemId);
            if ($shadeId) {
                $itemData['shadeId'] = (int) $shadeId;
                // Prefer shade id for pickers / listUpdated selection
                $itemData['itemId'] = (int) $shadeId;
                $itemData['parentItemId'] = (int) $itemId;
            }
        }

        $itemData['itemList'] = $MasterModel->getItems();
        $itemData['parentArticles'] = $MasterModel->getParentArticles();
        $settings = itemArticleReadSettings();
        $itemData['nextArticleCode'] = $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/');

        echo json_encode($itemData);
    }

    function updateItemDataAjax()
    {
        $itemId = $this->request->getPost('item_id');
        $MasterModel = new MasterModal();
        $existing = $MasterModel->getItemById($itemId);
        if (!$existing) {
            echo json_encode(['status' => 404, 'msg' => 'Item not found']);
            return;
        }

        $postData = $this->buildItemPostData(true);
        $entryMode = strtolower(trim((string) $this->request->getPost('item_entry_mode')));

        // Primary stays primary forever — never demote an existing primary into a shade
        if ($MasterModel->isPrimaryItem($existing) || $entryMode === 'article') {
            $postData['item_parent_id'] = null;
            if ($postData['item_code'] === '' || $postData['item_code'] === null) {
                $postData['item_code'] = $existing->item_code ?: ('ST/' . $existing->item_id);
            }
        } else {
            // Keep existing shade→primary linkage unless a valid primary parent was posted
            $postedParent = $this->request->getPost('item_parent_id');
            if ($postedParent === null || $postedParent === '' || $postedParent === '0') {
                $postData['item_parent_id'] = $existing->item_parent_id ?: null;
            }
            if (!empty($postData['item_parent_id'])) {
                $parent = $MasterModel->getItemById($postData['item_parent_id']);
                if ($parent && $MasterModel->isPrimaryItem($parent)) {
                    $postData['item_code'] = $parent->item_code ?: ('ST/' . $parent->item_id);
                } else {
                    // Broken parent → keep as primary rather than orphan shade
                    $postData['item_parent_id'] = null;
                    if ($postData['item_code'] === '' || $postData['item_code'] === null) {
                        $postData['item_code'] = $existing->item_code ?: ('ST/' . $existing->item_id);
                    }
                }
            }
        }

        $isParent = empty($postData['item_parent_id']);
        if ($isParent) {
            if ($postData['item_code'] === '' || $postData['item_code'] === null) {
                $postData['item_code'] = $existing->item_code ?: ('ST/' . $existing->item_id);
            }
            if (!$MasterModel->isParentItemCodeUnique((string) $postData['item_code'], $itemId)) {
                echo json_encode(['status' => 400, 'msg' => 'Article Number already exists on another parent article']);
                return;
            }
        } else {
            // Shade create/update requires colour (shade identity under primary)
            if (trim((string) ($postData['item_color'] ?? '')) === '') {
                echo json_encode(['status' => 400, 'msg' => 'Shade / Colour is required under the primary article']);
                return;
            }
        }

        $MasterModel->updateTableData('mst_items', ['item_id' => $itemId], $postData);

        if ($isParent && !empty($postData['item_code'])) {
            $MasterModel->cascadeItemCodeToChildren($itemId, (string) $postData['item_code']);
            $MasterModel->cascadeManufacturerToChildren($itemId, $postData['item_manufacturer']);
        }

        $MasterModel->deleteDataWithWhere('item_keywords_map', ['ikm_item_id' => $itemId]);

        $keywords = $this->request->getPost('item_keyword[]');
        if (!empty($keywords)) {
            $itemKeyword = [];
            foreach ($keywords as $keyword) {
                $itemKeyword[] = [
                    'ikm_item_id' => $itemId,
                    'ikm_keyword_id' => $keyword,
                ];
            }
            $MasterModel->bulkInsertTable('item_keywords_map', $itemKeyword);
        }
        $itemData = [];
        $uploadMsg = $this->storeItemImagesFromRequest($itemId);
        if ($uploadMsg !== '') {
            $itemData['msg'] = $uploadMsg;
        }
        $itemData['status'] = 200;
        $itemData['itemId'] = (int) $itemId;
        $itemData['itemList'] = $MasterModel->getItems();
        $itemData['parentArticles'] = $MasterModel->getParentArticles();
        $settings = itemArticleReadSettings();
        $itemData['nextArticleCode'] = $MasterModel->getNextItemArticleCode($settings['prefix'] ?? 'ST/');

        echo json_encode($itemData);
    }

    /**
     * Normalize CI4 single/multi file upload for items_images[] and store under itemImgs.
     */
    private function storeItemImagesFromRequest($itemId): string
    {
        $files = $this->request->getFiles();
        if (empty($files) || empty($files['items_images'])) {
            return '';
        }

        $uploaded = $files['items_images'];
        if (!is_array($uploaded)) {
            $uploaded = [$uploaded];
        }

        $MasterModel = new MasterModal();
        $rows = [];
        $msg = '';
        foreach ($uploaded as $file) {
            if (!is_object($file) || !method_exists($file, 'isValid')) {
                continue;
            }
            if ($file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move('app-assets/uploads/itemImgs', $fileName);
                $rows[] = [
                    'item_img_id' => $itemId,
                    'item_img' => $fileName,
                ];
            } else {
                $err = method_exists($file, 'getErrorString') ? $file->getErrorString() : 'upload failed';
                // Ignore empty file slot (no file chosen)
                if (method_exists($file, 'getError') && (int) $file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $msg .= 'Failed to upload file' . (method_exists($file, 'getName') ? ': ' . $file->getName() : '') . ' (' . $err . ')<br>';
            }
        }

        if (!empty($rows)) {
            $MasterModel->bulkInsertTable('item_imgs', $rows);
        }
        return $msg;
    }

    function changeItemStatusAjax()
    {
        $where['item_id'] = $this->request->getPost('itemIdForStatus');
        $postData['item_status'] = $this->request->getPost('acceessStatus');
        $table = 'mst_items';
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data['itemList'] = $MasterModel->getItems();
        $data['parentArticles'] = $MasterModel->getParentArticles();
        echo json_encode($data);
    }
    function deleteItemImageAjax()
    {
        $itemImgId = $this->request->getPost('imageUrl');
        $itemImgId = basename((string) $itemImgId);
        if ($itemImgId === '' || $itemImgId === '.' || $itemImgId === '..') {
            return $this->response->setJSON(['success' => false, 'msg' => 'Invalid image']);
        }
        $MasterModel = new MasterModal();
        $MasterModel->deleteDataWithWhere('item_imgs', ['item_img' => $itemImgId]);
        $path = 'app-assets/uploads/itemImgs/' . $itemImgId;
        if (is_file($path)) {
            @unlink($path);
        }
        return $this->response->setJSON(['success' => true]);
    }
    public function saveBulkItemDataAjax()
    {
        $request = \Config\Services::request();
        $data = [];

        $MasterModel = new MasterModal();
        $MasterModel->ensureItemArticleSchema();
        $settings = itemArticleReadSettings();
        $prefix = $settings['prefix'] ?? 'ST/';

        $item_names = $request->getPost('item_name');
        $item_yarns = $request->getPost('item_yarn');
        $item_counts = $request->getPost('item_count');
        $item_constructions = $request->getPost('item_construction');
        $item_colors = $request->getPost('item_color');
        $item_widths = $request->getPost('item_width');
        $item_weights = $request->getPost('item_gsm');
        $item_wavings = $request->getPost('item_waving');
        $item_buying_prices = $request->getPost('item_buying_price');
        $item_selling_prices = $request->getPost('item_selling_price');
        $item_remarks = $request->getPost('item_remark');
        $item_print_pattens = $request->getPost('item_pattern');
        $item_categories = $request->getPost('item_category');
        $item_units = $request->getPost('item_unit');
        $item_hsns = $request->getPost('item_hsn');
        $item_gsts = $request->getPost('item_gst');
        $item_types = $request->getPost('item_type');
        $item_short_code = $request->getPost('item_short_code');
        $item_form = $request->getPost('item_form');
        $item_finished_form = $request->getPost('item_finished_form');
        $item_codes = $request->getPost('item_code');
        $item_manufacturers = $request->getPost('item_manufacturer');
        $item_parent_ids = $request->getPost('item_parent_id');

        for ($i = 0; $i < count($item_names); $i++) {
            $parentId = null;
            if (is_array($item_parent_ids) && isset($item_parent_ids[$i]) && $item_parent_ids[$i] !== '' && $item_parent_ids[$i] !== '0') {
                $parentId = (int) $item_parent_ids[$i];
            }

            $code = (is_array($item_codes) && isset($item_codes[$i])) ? trim((string) $item_codes[$i]) : '';
            $manuf = (is_array($item_manufacturers) && isset($item_manufacturers[$i])) ? $item_manufacturers[$i] : null;

            if ($parentId) {
                $parent = $MasterModel->getItemById($parentId);
                if ($parent) {
                    $code = $parent->item_code ?: ('ST/' . $parent->item_id);
                    if ($manuf === null || $manuf === '') {
                        $manuf = $parent->item_manufacturer;
                    }
                }
            } elseif ($code === '') {
                $code = $MasterModel->getNextItemArticleCode($prefix);
            }

            $data[] = [
                'item_name' => $item_names[$i],
                'item_yarn' => $item_yarns[$i],
                'item_count' => $item_counts[$i],
                'item_construction' => $item_constructions[$i],
                'item_color' => $item_colors[$i],
                'item_width' => $item_widths[$i],
                'item_weight' => $item_weights[$i],
                'item_waving' => $item_wavings[$i],
                'item_buying_price' => $item_buying_prices[$i],
                'item_selling_price' => $item_selling_prices[$i],
                'item_remark' => $item_remarks[$i],
                'item_pattern' => $item_print_pattens[$i],
                'item_category' => $item_categories[$i],
                'item_unit' => $item_units[$i],
                'item_hsn' => $item_hsns[$i],
                'item_gst' => $item_gsts[$i],
                'item_type' => $item_types[$i],
                'item_short_code' => $item_short_code[$i],
                'item_form' => $item_form[$i],
                'item_finished_form' => $item_finished_form[$i],
                'item_code' => $code,
                'item_manufacturer' => $manuf,
                'item_parent_id' => $parentId,
            ];
        }

        $db = \Config\Database::connect();
        $builder = $db->table('mst_items');

        foreach ($data as $item) {
            $builder->insert($item);
            $newId = (int) $db->insertID();
            // Bulk primary with colour → first shade child
            if ($newId > 0 && empty($item['item_parent_id']) && trim((string) ($item['item_color'] ?? '')) !== '') {
                $MasterModel->createShadeFromParent($newId);
            }
        }

        $itemData['itemList'] = $MasterModel->getItems();
        $itemData['parentArticles'] = $MasterModel->getParentArticles();
        $itemData['nextArticleCode'] = $MasterModel->getNextItemArticleCode($prefix);

        echo json_encode($itemData);
    }

    function unitMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $MasterModal = new MasterModal();
            $data['companyData'] = $MasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Masters/unitMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function saveUnitDetails()
    {
        $postData = $this->request->getPost();
        $table = 'mst_units';
        $MasterModel = new MasterModal();
        $staus = $MasterModel->saveTableData($postData, $table);

        $orderby = 'munId';
        $pattern = 'desc';
        if ($staus > 0) {
            $data['msg'] = "Unit Added Successfully";
            $data['unitListJson'] = $MasterModel->getResultWithOrderData($table, $orderby, $pattern);
        } else {
            $data['msg'] = "Unit Added Successfully";
            $data['unitListJson'] = $MasterModel->getResultWithOrderData($table, $orderby, $pattern);
        }
        echo json_encode($data);
    }

    function updateUnitsDetails()
    {
        $postData = $this->request->getPost();
        $table = 'mst_units';
        $uid = $postData['uid'];
        $where = ['munId' => $uid];
        unset($postData['uid']);

        unset($postData['listType']);
        $MasterModel = new MasterModal();
        $status = $MasterModel->updateTableData($table, $where, $postData);
        $orderby = 'munId';
        $pattern = 'desc';
        $data['msg'] = "Unit Updated Successfully";
        $data['unitListJson'] = $MasterModel->getResultWithOrderData($table, $orderby, $pattern);
        echo json_encode($data);;
    }

    function getUnitsList()
    {
        $table = 'mst_units';
        $orderby = 'munId';
        $pattern = 'desc';
        $MasterModel = new MasterModal();
        $data['unitListJson'] = $MasterModel->getResultWithOrderData($table, $orderby, $pattern);
        echo json_encode($data);
    }

    function getUnitDetailsAjax()
    {
        $id = $this->request->getPost('id');
        $table = 'mst_units';
        $where = ['munId' => $id];
        $MasterModal = new MasterModal();
        $output = $MasterModal->getRowTableData($table, $where);
        echo json_encode($output);
        $data['userData'] = $this->checkUserValidity();
    }

    function changeUnitStatus()
    {
        $refId = $this->request->getPost('userId');
        $cuStatus = $this->request->getPost('acceessStatus');
        //
        $table = 'mst_units';
        $whereArray = ['munId' => $refId];
        $dataArray = ['uni_status' => $cuStatus];
        $MasterModel = new MasterModal();
        $status = $MasterModel->updateTableData($table, $whereArray, $dataArray);
        $orderby = 'munId';
        $pattern = 'desc';
        $data['msg'] = "Unit Updated Successfully";
        $data['unitListJson'] = $MasterModel->getResultWithOrderData($table, $orderby, $pattern);
        echo json_encode($data);;
    }

    // ************************ gstAndHsnMaster Master ***************************


    function gstAndHsnMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $MasterModal = new MasterModal();
            $data['companyData'] = $MasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Masters/hsnView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function gstMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $MasterModal = new MasterModal();
            $data['companyData'] = $MasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Masters/gstView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListGstAndHsnAjax()
    {
        // `thl_hsn_id`, `thl_hsn`, `thl_hsn_remark` FROM `tbl_hsn_ledger` 
        $MasterModel = new MasterModal();
        $data['gstList'] = $MasterModel->getResultData('tbl_gst_ledger');
        $data['hsnList'] = $MasterModel->getResultData('tbl_hsn_ledger');
        echo json_encode($data);
    }

    function addGstAjax()
    {
        // {SELECT `tgl_id`, `tgl_gst_per` FROM `tbl_gst_ledger` WHERE 1
        $postData['tgl_gst_per'] = $this->request->getPost('tgl_gst_per');
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'tbl_gst_ledger');
        $data = $MasterModel->getResultData('tbl_gst_ledger');
        echo json_encode($data);
    }

    function updateGstAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $id['tgl_id'] = $this->request->getPost('tgl_id');
        $postData['tgl_gst_per'] = $this->request->getPost('tgl_gst_per');
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('tbl_gst_ledger', ['tgl_id' => $id], $postData);
        $data = $MasterModel->getResultData('tbl_gst_ledger');
        echo json_encode($data);
    }

    // // changeFYStatusAjax

    function deleteGstAjax()
    {
        $where['tgl_id'] = $this->request->getPost('userId');
        $table = 'tbl_gst_ledger';
        $MasterModel = new MasterModal();
        $MasterModel->deleteDataWithWhere($table, $where);
        $data = $MasterModel->getResultData($table);
        echo json_encode($data);
    }

    function hsnMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $MasterModal = new MasterModal();
            $data['companyData'] = $MasterModal->getTableData('mst_company', ['compid ' => 1]);
            return view('Masters/hsnAndGstView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function addHsnAjax()
    {
        // `thl_hsn_id`, `thl_hsn`, `thl_hsn_remark` FROM `tbl_hsn_ledger` 
        $postData['thl_hsn'] = $this->request->getPost('thl_hsn');
        $postData['thl_hsn_remark'] = $this->request->getPost('thl_hsn_remark');
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'tbl_hsn_ledger');
        $data = $MasterModel->getResultData('tbl_hsn_ledger');
        echo json_encode($data);
    }

    function updateHsnAjax()
    {
        // `mst_financial_year`(`id`, `name`, `start_date`, `end_date`, `status`) ;
        $id['thl_hsn_id'] = $this->request->getPost('thl_hsn_id');
        $postData['thl_hsn'] = $this->request->getPost('thl_hsn');
        $postData['thl_hsn_remark'] = $this->request->getPost('thl_hsn_remark');
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('tbl_hsn_ledger', ['thl_hsn_id' => $id], $postData);
        $data = $MasterModel->getResultData('tbl_hsn_ledger');
        echo json_encode($data);
    }

    function deleteHsnAjax()
    {
        $where['thl_hsn_id'] = $this->request->getPost('userId');
        $table = 'tbl_hsn_ledger';
        $MasterModel = new MasterModal();
        $MasterModel->deleteDataWithWhere($table, $where);
        $data = $MasterModel->getResultData($table);
        echo json_encode($data);
    }


    ///
    function processMaster()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            return view('Masters/processMasterView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getListOfProcessJsonAjax()
    {

        // `mst_process`(`process_id`, `process_name`, `process_gst`, `process_hsn`, `process_status`
        $MasterModel = new MasterModal();
        $data['gstList'] = $MasterModel->getResultWhereData('tbl_gst_ledger', ['tgl_status' => 1]);
        $data['hsnList'] = $MasterModel->getResultWhereData('tbl_hsn_ledger', ['thl_hsn_status' => 1]);
        $data["processList"] = $MasterModel->getProcessList();
        echo json_encode($data);
    }

    function saveProcessDataAjax()
    {

        $postData = [

            'process_name' => $this->request->getPost('process_name'),
            'process_gst' => $this->request->getPost('process_gst'),
            'process_hsn' => $this->request->getPost('process_hsn'),

        ];
        $MasterModel = new MasterModal();
        $MasterModel->saveTableData($postData, 'mst_process');
        $data["processList"] = $MasterModel->getProcessList();
        echo json_encode($data);
    }

    function updateProcessDataAjax()
    {
        $id = $this->request->getPost('processId');
        $postData = [
            'process_name' => $this->request->getPost('process_name'),
            'process_gst' => $this->request->getPost('process_gst'),
            'process_hsn' => $this->request->getPost('process_hsn'),

        ];
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData('mst_process', ['process_id' => $id], $postData);
        $data["processList"] = $MasterModel->getProcessList();
        echo json_encode($data);
    }

    // // changeProcessStatusAjax

    function changeProcessStatusAjax()
    {
        $where['process_id'] = $this->request->getPost('processIdForStatus');
        $postData['process_status'] = $this->request->getPost('acceessStatus');
        $table = 'mst_process';
        $MasterModel = new MasterModal();
        $MasterModel->updateTableData($table, $where, $postData);
        $data["processList"] = $MasterModel->getProcessList();
        echo json_encode($data);
    }
}
