<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\PEPrintModal;

class PEPrintController extends BaseController
{

    function pePrint()
    {
        $poId = $this->request->getGetPost('poId');
        // $poId = 8;
        // $poId = 11;
        echo $output = $this->pePrintHtml($poId);
    }
    function pePrintHtml($poId)
    {
        $PurchaseModal = new PEPrintModal();
        // get invoice level data
        $invoiceLevelData = $PurchaseModal->getPEInvoiceLevelData($poId);
        // print_r($invoiceLevelData);

        // get Item level datak
        $itemLevelData = $PurchaseModal->getPEItemLevelData($poId);
        // print_r($itemLevelData);
        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $PurchaseModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';
        // Create HTML For PO In voice Lvel Data
        //  $output .='<div>
        //             PO No:'.$invoiceLevelData->poi_po_no.' <br>
        //             PO Date:'.$invoiceLevelData->poi_date.' <br>
        //             SUpllier:'.$invoiceLevelData->suppName.' <br>
        //             </div>';
        // $cnt =1;
        // foreach ($itemLevelData as $iteData){
        //     $outPut .='<div>
        //     '.$cnt.') PO No:'.$iteData->item_name.' 
        //     </div>';
        // }

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
            <table style="width:100%; ">
                <tr>
                    <td colspan="3" style="text-align:center">
                        <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                    </td>
                </tr>
                               
                 <tr>
                    <td colspan="3" style="text-align:center">
                        <h5 style="text-align:center;padding:0px;margin:0px;">PURCHASE ENTRY VOUCHER</h5>
                    </td>
                </tr>
            </table>
            
        </div>
        <div style="width:100%; border: 1px solid black;">

            <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
               <tr>
                        <th style="padding: 5px; width: 33%; text-align:left; border-bottom: 1px solid black;">SUPPLIER :</th>
                        <th style="text-align:right;width: 16%; border: 1px solid black; padding: 5px;">SUPPLIER INVOICE NO:</th>
                        <td style="text-align: left;width: 17%; border: 1px solid black; padding: 5px;" id="pono">' . $invoiceLevelData->inw_ref_doc .  '</td>
                        <th style="text-align:right;width: 17%; border: 1px solid black; padding: 5px;">VOUCHER NO:</th>
                        <td style="text-align: left;width: 17%; border: 1px solid black; padding: 5px;" id="pono">' . $invoiceLevelData->inw_no .  '</td>
                        
                        </tr>';

                        $output .= '    
                            <tr>
                             <td rowspan="7" style="padding: 5px; width: 33%; text-align:left; border-bottom: 1px solid black;">
                       
                        <span id="cmadd"><b>' . $invoiceLevelData->suppName . '</b></span><br>
                        <span id="cmadd">' . $invoiceLevelData->tlc_address . '</span><br>
                        <span id="cmadd">' . $invoiceLevelData->tll_gstin . '</span><br>
                        <span id="cmadd">' . $invoiceLevelData->tlc_con_person . '</span> - 
                        <span id="cmadd">' . $invoiceLevelData->tlc_phone . '</span><br>
                        <span id="cmadd">' . $invoiceLevelData->tlc_email . '</span><br>
                        </td>
                                   <th style="text-align:right; border: 1px solid black; padding: 5px;">SUPPLIER INVOICE DATE:</th>
                                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' .$this->formatDate($invoiceLevelData->inw_ref_date) .     '</td>
                                   <th style="text-align:right; border: 1px solid black; padding: 5px;">VOUCHER DATE :</th>
                                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $this->formatDate($invoiceLevelData->inw_date) . '</td>
                            </tr>
                            <tr >
                                        <th style="text-align:right; border: 1px solid black; padding: 5px;"> PAY TERM: </th>
                                     <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">';
        if ($invoiceLevelData->inw_pay_term == 1) {
            $output .= 'Current ';
        } else {
            $output .= 'credit for ' . $invoiceLevelData->inw_term_days . ' days';
        }
        $output .= '</td>
                                        <th style="text-align:right; border: 1px solid black; padding: 5px;">PO NO:</th>
                                     <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $invoiceLevelData->poi_po_no . '</td>
                            </tr>
                            <tr>
                                <th style="text-align:right; border: 1px solid black; padding: 5px;">TRANSPORTER NAME: </th>
                                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $invoiceLevelData->trans_comp_name . '</td>
                                <th style="text-align:right; border: 1px solid black; padding: 5px;">PO DATE:</th>
                                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($invoiceLevelData->poi_date) . '</td>
                            </tr>
                            <tr>
                                <th style="text-align:right; border: 1px solid black; padding: 5px;">MODE OF TRANSPORTER:</th>
                                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt"> ';
                    if ($invoiceLevelData->inw_trans_mode == 1) {
                        $output .= 'By Road';
                    } elseif ($invoiceLevelData->inw_trans_mode == 2) {
                        $output .= 'By Train';
                    } elseif ($invoiceLevelData->inw_trans_mode == 3) {
                        $output .= 'By Sea';
                    }elseif ($invoiceLevelData->inw_trans_mode == 4) {
                        $output .= 'By Air';
                    }else {
                        $output .= ' - ';
                    }
                    $output .= ' </td>
                                <th style="text-align:right; border: 1px solid black; padding: 5px;">SALES PERSON/AGENT:</th>
                                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt"> ' . $invoiceLevelData->agentName .  '</td>
                            </tr>
                
            </table>
            <table  style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
                <tr>
                   <td style="text-align: left; border: 1px solid black;  padding: 5px;width:33%;"><b>CREATED BY:</b> ' . $invoiceLevelData->createdBy .  '</td>
                   <td style="text-align: left; border: 1px solid black;  padding: 5px;width:33%;"><b>APPROVED BY: </b>' . $invoiceLevelData->userFirstName .  '</td>
                   <td style="text-align: left; border: 1px solid black;  padding: 5px;width:34%;"><b>APPROVED DATE:</b> ' . $this->formatDate($invoiceLevelData->inw_approved_date) .  '</td>
                </tr>
                <tr>
                     <td colspan="3" style="text-align: left; border: 1px solid black;  padding: 5px; "><b> TRANSPORT - </b>';
        if ($invoiceLevelData->inw_trans_on == 1) {
            $output .= 'On Supplier';
        } else {
            $output .= 'On Us';
        }

        $output .= '</td>

                </tr>
                <tr>
                     <td colspan="3" style="text-align: left; border: 1px solid black;  padding: 5px; "><b>REMARKS :</b> ' .$invoiceLevelData->inw_remark . '</td>

                </tr>
                
            </table>
           
            <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
            <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <div style="text-align: center; border: 1px solid black;"> <b>FABRIC DETAILS</b></div>
                <thead>
                    <tr style="text-align: center; height:24px;">
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">SR. NO.</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">ITEM DESCRIPTION</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">IMAGE</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">WEAVE</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN CODE</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">COLOR</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">PATTERN</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">FOLD LENGHT</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">RATE</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">AMOUNT</th>
                    </tr>
                    
                </thead>
                <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;

        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {

               $defaultImage = commonAttribute['logoFile'];
            $imagePath = 'app-assets/uploads/itemImgs/' . $item->item_img;

            $imagePath = ($item->item_img ) ? $imagePath : $defaultImage;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
                <td style="border: 1px solid black; text-align: center;">' . ++$cnt .   '</td>
                <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . '/'  . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width  . '</td>
                <td class="text-center border">
                             <img src="' . $imagePath . '" alt="Item Image" width="50" height="50">
                        </td>
                <td style="border: 1px solid black; text-align: center;">' . $item->item_waving . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->item_color . '</td>
                <td style="border: 1px solid black; text-align: center;">' .  $item->item_pattern . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->init_qty . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->init_fold_len . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->init_rate . '</td>
                <td style="border: 1px solid black; text-align: center;">' . $item->init_qty *  $item->init_rate . '</td>
            </tr>';
        }
        $remainingHeight = $totalHeight - ($trHeight * $cnt);


        if ($cnt === 0) {
            // If no data found, print "No Data"
            $output .= '<tr>
                                    <td colspan="15" style="height:200px; text-align: center; border: 1px solid black;">No Data</td>
                                </tr>';
        } else {
            // If data is found, fill the remaining space
            $output .= '<tr>
                                    <td colspan="15" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                                </tr>';
        }

        $output .= ' <table style="width:100%;  margin-top:0px; font-size:12px; border: 1px solid black; border-collapse: collapse;">
                            <tr>
                                <th style="text-align: center;"></th>
                                <th ></th>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right; width:14%">ITEM TOTAL: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;width:14%"> ' . $invoiceLevelData->inw_item_total . '</td>
                            </tr>
                            <tr>
                                <td colspan="2" rowspan="8" style="font-size: 12px; padding:5px; text-align:left; border: none;text-transform: capitalize;">
                                    <span></span><br />
                                    <span style="text-align: left;font-size: 12px;text-transform: uppercase;"><b>Amount In Word: ' . $this->numberToWords($invoiceLevelData->inw_total) . ' rupees only. </b> </span>
                                    <span></span><br />
                                    <span></span><br />
                                    <span></span><br />
                                </td>
                            </tr>
                            
                            
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right;">DISCOUNT: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id="gst_amount ">  ' . $invoiceLevelData->inw_discount_amt  . ' (' . $invoiceLevelData->inw_discount_per . '%) </td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;text-align:right; height:17px">NET AMOUNT: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id="">  ' . $invoiceLevelData->inw_net_total . '</td>
                            </tr>
                            
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right;height:17px">FREIGHT: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id="">  ' . $invoiceLevelData->inw_frieght . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right;height:17px">ADDITIONAL: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id="">  ' . $invoiceLevelData->inw_additional . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right;height:17px">';
        if ($invoiceLevelData->compStateCode === $invoiceLevelData->supStateCode) {
            $output .= 'CGST ('.$invoiceLevelData->inw_gst_per / 2 .  '%) + SGST('. $invoiceLevelData->inw_gst_per / 2 . '%):';
        } else {
            $output .= 'IGST ('.$invoiceLevelData->inw_gst_per .  '% ):';
        }

        $output .= '</th>
                           <td style="padding: 0px;">';
        if ($invoiceLevelData->compStateCode === $invoiceLevelData->supStateCode) {
            $output .=  $invoiceLevelData->inw_gst_amt / 2 . ' + ' . $invoiceLevelData->inw_gst_amt / 2;
        } else {
            $output .=  $invoiceLevelData->inw_gst_amt;
        }

        $output .= '</td>

                                
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right;">TOTAL:</th>
                                <th class="tbl_td" style="border: 1px solid black; text-align:left;">  ' . $invoiceLevelData->inw_total . '</th>
                            </tr>
                            
            </table>';
                       

        // return the Oupt HTML 
        return $output;
    }


    // ****************************************convert roll ***************************************************

    private function addLeadingZero($num)
    {
        return itemCodeDisplay($num);
    }

    // ****************************************convert number to words***************************************************

    private function convertBelowThousand($num, $words)
    {
        $result = '';
        if ($num >= 100) {
            $result .= $words[intdiv($num, 100)] . ' hundred ';
            $num %= 100;
        }

        if ($num >= 20) {
            $result .= $words[intdiv($num, 10) * 10] . ' ';
            $num %= 10;
        }

        if ($num > 0) {
            $result .= $words[$num] . ' ';
        }

        return trim($result);
    }

    public function numberToWords($num)
    {
        if ($num == 0) return 'zero';

        $words = [
            0 => 'zero',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            20 => 'twenty',
            30 => 'thirty',
            40 => 'forty',
            50 => 'fifty',
            60 => 'sixty',
            70 => 'seventy',
            80 => 'eighty',
            90 => 'ninety'
        ];

        $result = '';
        $place = 0;
        $units = ['', 'thousand', 'lakh', 'crore'];

        while ($num > 0) {
            $chunk = $num % 1000;
            if ($chunk != 0) {
                $result = $this->convertBelowThousand($chunk, $words) . ' ' . $units[$place] . ' ' . $result;
            }
            $num = intdiv($num, 1000);
            $place++;
        }

        return trim($result);
    }

    private function formatDate($date)
    {
        if (!empty($date) && $date !== "0000-00-00") {
            return date("d-m-Y", strtotime($date));
        }
        return null; // Return null if the date is empty or invalid
    }
}
