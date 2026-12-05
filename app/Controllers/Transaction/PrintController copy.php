<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\POPrintModal;

class PrintController extends BaseController
{

    function poPrint()
    {
        $ID = $this->request->getGetPost('poId');
        echo $output = $this->poPrintHtml($ID);
    }

    function poPrintHtml($ID)
    {
        $POPrintModal = new POPrintModal();

        // Get invoice level data
        $invoiceLevelData = $POPrintModal->getPoInvoiceLevelData($ID);

        // Get item level data
        $itemLevelData = $POPrintModal->getItemLevelData($ID);

        // Company Data For Printing Header of PO Invoice
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);

        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        // Add CSS styles
        $output .= '<style>
         body {
                font-family: Arial, sans-serif;
            }
        .table {
           width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 12px;
        }
        .mp-0 {
            padding: 0; /* Remove padding */
            margin: 0; /* Remove margin */
            
        }
        .table th, .table td {
            padding: 0; /* Remove padding from cells */
            margin: 0; /* Remove margin from cells */
             /* Set line height to reduce spacing */
        }
        .header {
            margin: 0; /* Remove margin from headers */
        }
        
        .border{
            border: 1px solid black;
        }
        .header {
            text-align: center;
        }
        .header h4, .header h3 {
            padding: 0;
            margin: 0;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        
        .no-data {
            height: 200px;
            text-align: center;
            border: 1px solid black;
        }
        .remarks {
            margin-top: 0px;
        }
        .width-33{
            width:33%;
        }   
        .width-14{
            width:14%;
        }   
        .width-100{
            width:100%;
        } 
        .m-0{
           margin:0px;
        }  
           .w-70{
           width: 70%; background: aquamarine;
        }
        .bor-bot{
             border-bottom:none;
        }
        .bor-top{
             border-top:none;
        }
        </style>';

        // Create HTML For PO Invoice Level Data
        $output .= '
            <table class="table" cellpadding="0" cellspacing="0" >
                <tr >
                    <th colspan="3" class="text-center">
                        <h4 class="header" style="margin:0px; padding:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                    </th>
                </tr>
                <tr >
                    <th colspan="3" class="text-center" style="font-size:12px; margin:0px; padding:0px;">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></th>
                </tr>
                <tr  class="text-center mp-0">
                    <th class="text-left " > GSTIN: 07AABCL1911B1Z8</th>
                    <th class="text-center " >E-mail : lordshivatex@gmail.com </th>
                    <th class="text-right " >MOBILE NO.+91 9810067128,<br/> +91 9654300902 </th>
                </tr>
                <tr>
                    <td colspan="3" class="text-center">
                        <h3>PURCHASE INVOICE</h3>
                    </td>
                </tr>
            </table>

            

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33% "> To:</td>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33%"> Merchandiser:</td>
                     <td style="text-align:right; padding: 5px; width:17%;">Invoice No.</td>
                     <td style="padding: 5px; width:17%;">' . $invoiceLevelData->poi_po_no . '</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                        ' . $invoiceLevelData->suppName . '<br/>
                        ' . $invoiceLevelData->tlc_phone . '<br/>
                        ' . $invoiceLevelData->tlc_email . '<br/>
                        ' . $invoiceLevelData->tlc_address . '
                    </td>';

                $output .= '<td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                           Location: ' . $invoiceLevelData->compName . '<br/>
                            Pay Term: ';
                if ($invoiceLevelData->poi_pay_term = 1) {
                $output .= 'Cash';
                } else {
                $output .= 'After 1 Month';
                }
                $output .= '
                    </td>';

                $output .= ' <td style="text-align:right; padding: 5px;">Invoice Date</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan No</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_ref_doc . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan Date</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_ref_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Sales Person/Agent </td>
                    <td style="padding: 5px;">' . $invoiceLevelData->agentName . '</td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-left">GSTIN NO: ' . $invoiceLevelData->compGst . '</th>
                    <th class="text-left">Approved By: ' . $invoiceLevelData->userFirstName . '</th>
                </tr>
                
            </table>

            <table class="tbl-head">
                <tr>
                    <th class="text-left">BILLING ADDRESS:</th>
                    <th class="text-left">DELIVERY ADDRESS:</th>
                </tr>
                <tr>
                    <th class="text-left">' . $comp_name . '<br/>' . $comp_add . '</th>
                    <th class="text-left">' . $invoiceLevelData->compName . '<br/>' . $invoiceLevelData->compAdd . '</th>
                </tr>
                <tr>
                    <th class="text-left">OurRef:</th>
                </tr>
                <tr>
                    <th class="text-left">PCD Dt:</th>
                </tr>
            </table>

            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> -Fabric Details</h5>

                    <tr class=" m-0" >
                        <th class="text-center border" >Sr. No.</th>
                        <th class="text-center border" >Item Description</th>
                        <th class="text-center border" >HSN Code</th>
                        <th class="text-center border" >Color</th>
                        <th class="text-center border" >Pattern</th>
                        <th class="text-center border" >QTY</th>
                        <th class="text-center border" >UOM</th>
                        <th class="text-center border" >RATE</th>
                        <th class="text-center border" >AMOUNT</th>
                        
                    </tr>
                    
                ';

                // Loop to dynamically add item data
                $cnt = 0;
                $totalHeight = 320;
                $trHeight = 20;
                $remainingHeight = $totalHeight;

                foreach ($itemLevelData as $item) {
                    $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width . '</td>
                        <td class="text-center border">' . $item->item_hsn . '</td>
                        <td class="text-center border">' . $item->item_color . '</td>
                        <td class="text-center border">' . $item->item_pattern . '</td>
                        <td class="text-center border">' . $item->poit_qty . '</td>
                        <td class="text-center border">' . $item->item_unit . '</td>
                        <td class="text-center border">' . $item->item_selling_price . '</td>
                        <td class="text-center border">' . $item->poit_qty * $item->item_selling_price . '</td>
                    </tr>
                    ';
                
                }
                    $remainingHeight = $totalHeight - ($trHeight * $cnt);

                if ($cnt === 0) {
                    // If no data found, print "No Data"
                    $output .= '
                        <tr>
                            <td colspan="9" class="no-data">No Data</td>
                        </tr>';
                } else {
                // If data is found, fill the remaining space
                $output .= '
                        <tr>
                            <td colspan="15" style="height:' . $remainingHeight . 'px; border"></td>
                        </tr>';
                }

                $output .= '
            </table>';

        $output .= '
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="3" class="bor-bot" style="text-align:left; padding: 5px; "> Amount In Word:</td>
                     <td style="text-align:right; padding: 5px; width:20%">Item Total:</td>
                     <td style="padding: 5px; width:20%">' . $invoiceLevelData->poi_item_total .  '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="7" class="bor-top" style="text-align:left; padding: 5px;">
                         ' . $this->numberToWords($invoiceLevelData->poi_total) . ' rupees only
                    </td>
                    <td style="text-align:right; padding: 5px;">Discount: </td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_discount_amt . ' (' . $invoiceLevelData->poi_discount_per . '%) </td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Net Amount:</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_net_total . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">GST :</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_gst_per .  '%  - ₹ ' . $invoiceLevelData->poi_gst_amt .  '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Fright:</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_frieght . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Additional:</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_additional . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Total:</td>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_total . '</td>
                </tr>
            </table>
                ';

        $output .= '
            <table class="tbl-btm">
               <div class="remarks border">Remarks : Transport - ';
        if ($invoiceLevelData->poi_trans_on == 1) {
            $output .= 'On Supplier';
        } else {
            $output .= 'On Us';
        }

        $output .= '</div>
               <tr>
                <th class="text-left">Terms & Conditions</th>
                </tr>';

        // Terms and Conditions
        $terms = [
            "1. GST amount will be paid only on submission of GST paid Proof.",
            "2. All Delivery must have PO copy along with Invoice & E-way bill without this goods will not be unloaded.",
            "3. All Challans / Bills against this order must state our item specification and PO No. failure to render with this will render your bills acceptable at our end.",
            "4. FOB to be sent before 1 week before first flow dispatch.",
            "6. All fabric to be shipped along with four point inspection report. Test report to be shared before fabric dispatch. In case of dispute of Quantity and Quality, supplier has to send representative at their own cost.",
            "7. All the goods must be delivered according to the Sample / Specification and we reserve the right to return all the goods that do not conform with size / Quality / Specification.",
            "8. All goods will be received subject to inspection at a later date.",
            "9. Execution of this order shall be deemed to be an acceptance of these terms and conditions. In case any query, please get back within 24 hours of PO receipt.",
            "10. Mixing of design or Quality within a bale will not be acceptable.",
            "11. One set of documents including invoice should be sent along with the goods failing which goods may not be accepted.",
            "12. Please mention agent name if any or in case of no agent is involved.",
            "13. Please mention direct purchase on the face of the bill.",
            "14. No variation in Count / Reed / Pick / Width is accepted. Shortfall in width has to be replenished.",
            "15. Fabric should be free from weaving defects, slubs & stains and of top dyeable quality.",
            "16. Shrinkage and testing as per buyer protocol.",
            "17. (a) If Order Quantity up to 1000 MTR or 100 KG then excess/Short receiving allowance will be (+/-) 5%.",
            "(b) Above 1000 MTR or 100 KG, it is (+/-) 2% or 1000 MTR or 100 KG whichever is less.",
            "(c) If any extra quantity (more than PO tolerance) received, it will be booked @ zero value & there will be no payment against the extra quantity and extra qty will not be returned.",
            "(d) Above Points a,b,c terms not applicable for nominated business/ Job workers/Process orders.",
            "(e) Last supply of PO must be mentioned on D/C or Bill 'last dispatch.",
            "18. Fabric should be AZO & LEAD free.",
            "19. Transport cost ---------- Supplier Cost.",
            "20. Transit insurance ------ Supplier Cost.",
            "21. Insurance ---------------- Supplier Cost.",
            "22. Fabric testing ----------- Supplier Cost.",
            "23. Bills / Invoices Should be delivered to us Within 6 Days from Delivery of Goods.",
            "24. Please do mention your PAN details on all your invoices as per income tax regulations.",
            "25. Delivery - First flow - 2 days tolerance in delivery & Last flow - 5 days tolerance in delivery. After that discount @2% per day delayed portion of fabric will be door delivered at supplier cost. Garment airing due to delay will be borne by supplier.",
            "26. All fabrics should be zero zero finish with shrinkage control.",
            "27. In case any query regarding the PO terms, please contact sourcing person within 48 hours of PO receipt or the PO will be considered as accepted after 48 hours.",
            "28. In case of special Fabric purchase order, we will need the transaction certificate along with goods delivery. 10% of payment will be on hold till we get the transaction certificate.",
            "29. T.C CESS as Applicable.",
            "30. Fabric should be in roll form, Roll length should be 100 Mtr & above, Fabric should be PVA free, No excess quantity from PO.",
            "31. Goods will not be accepted before PO delivery dates. If Goods dispatched before dated, GRN will be done at time of delivery dates.",
            "32. Fabrics, Yarn, Fiber & Trims Supplier should send their quality report with their supply & in mail also.",
            "33. Need packing list + inv. inspection report with inv. (if inspection required)"
        ];

        foreach ($terms as $term) {
            $output .= '<tr><td class="terms">' . $term . '</td></tr>';
        }

        $output .= '
            </table>';

        // Return the output HTML 
        return $output;
    }

    // ========================= Quotation Print ======================================
    function quotationPrint()
    {
        $quotId = $this->request->getGetPost('poId');
 
        echo $output = $this->quotationPrintHtml($quotId);
    }

    function quotationPrintHtml($quotId)
    {
        $POPrintModal = new POPrintModal();

        // get invoice level data
        $quotationLevelData = $POPrintModal->getQuotInvoiceLevelData($quotId);
        // get Item level data
        $quotItemLevelData = $POPrintModal->getQuotItemLevelData($quotId);
        // Company Data For Printing Header of Po Invoice
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        // CSS Styles
        $output .= '
        <style>
            body {
                font-family: Arial, sans-serif;
            }
        .table {
           width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 12px;
        }
        
        .border{
            border: 1px solid black;
        }
        .header {
            text-align: center;
        }
        .header h4, .header h3 {
            padding: 0;
            margin: 0;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        
        .no-data {
            height: 200px;
            text-align: center;
            border: 1px solid black;
        }
        .remarks {
            margin-top: 0px;
        }
        .width-33{
            width:33%;
        }   
        .width-14{
            width:14%;
        }   
        .width-100{
            width:100%;
        } 
        .m-0{
           margin:0px;
        }  
           .w-70{
           width: 70%; background: aquamarine;
        }
        .bor-bot{
             border-bottom:none;
        }
        .bor-top{
             border-top:none;
        }
            </style>';

        $output .= '
       
             <table class="table" cellpadding="0" cellspacing="0" >
                <tr >
                    <th colspan="3" class="text-center">
                        <h4 class="header" style="margin:0px; padding:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                    </th>
                </tr>
                <tr >
                    <th colspan="3" class="text-center" style="font-size:12px; margin:0px; padding:0px;">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></th>
                </tr>
                <tr  class="text-center mp-0">
                    <th class="text-left mp-0" > GSTIN: 07AABCL1911B1Z8</th>
                    <th class="text-center mp-0" >E-mail : lordshivatex@gmail.com </th>
                    <th class="text-right mp-0" >MOBILE NO.+91 9810067128, <br/>+91 9654300902 </th>
                </tr>
                <tr>
                    <td colspan="3" class="text-center">
                        <h3>QUOTATION</h3>
                    </td>
                </tr>
            </table>

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="3" class="bor-bot" style="text-align:left; padding: 5px; ">Quotation To:</td>
                     <td style="text-align:right; padding: 5px; width:20%">Quotation No.</td>
                     <td style="padding: 5px; width:20%">' . $quotationLevelData->qoui_quot_no . '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="5" class="bor-top" style="text-align:left; padding: 5px;">
                        ' . $quotationLevelData->suppName . '<br/>
                        ' . $quotationLevelData->tlc_phone . '<br/>
                        ' . $quotationLevelData->tlc_email . '<br/>
                        ' . $quotationLevelData->tlc_address . '
                    </td>
                    <td style="text-align:right; padding: 5px;">Quotation Date</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan No</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_ref_doc . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan Date</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_ref_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Sales Person/Agent</td>
                    <td style="padding: 5px;">' . $quotationLevelData->agentName . '</td>
                </tr>
            </table>
            <table class="table">
                <tr>
                    <th class="text-left">GSTIN NO: ' . $quotationLevelData->compGst . '</th>
                    <th class="text-left">Approved By: ' . $quotationLevelData->qoui_approved_by . '</th>
                </tr>
                <tr>
                    <th class="text-left">Contact Person: ' . '</th>
                    <th class="text-left">Last Change Date : ' . '</th>
                </tr>
            </table>

            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> -Fabric Details</h5>

                    <tr class=" m-0" >
                        <th class="text-center border">Sr. No.</th>
                        <th class="text-center border">Item Description</th>
                        <th class="text-center border">HSN Code</th>
                        <th class="text-center border">Color</th>
                        <th class="text-center border">Pattern</th>
                        <th class="text-center border">QTY</th>
                        <th class="text-center border">UOM</th>
                        <th class="text-center border">RATE</th>
                        <th class="text-center border">AMOUNT</th>
                    </tr>
                ';

                // Loop to dynamically add item data
                $cnt = 0;
                $totalHeight = 200;
                $trHeight = 20;
                $remainingHeight = $totalHeight;

                foreach ($quotItemLevelData as $item) {
                $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width . '</td>
                        <td class="text-center border">' . $item->thl_hsn . '</td>
                        <td class="text-center border">' . $item->item_color . '</td>
                        <td class="text-center border">' . $item->item_pattern . '</td>
                        <td class="text-center border">' . $item->qouit_qty . '</td>
                        <td class="text-center border">' . $item->uni_name . '</td>
                        <td class="text-center border">' . $item->qouit_rate . '</td>
                        <td class="text-center border">' . $item->qouit_qty * $item->qouit_rate . '</td>
                    </tr>';
                }
                $remainingHeight = $totalHeight - ($trHeight * $cnt);

                if ($cnt === 0) {
                // If no data found, print "No Data"
                $output .= '
                    <tr>
                        <td colspan="9" class="no-data">No Data</td>
                    </tr>';
                } else {
                // If data is found, fill the remaining space
                $output .= '
                    <tr>
                        <td colspan="15" style="height:' . $remainingHeight . 'px; border"></td>
                    </tr>';
                }

                $output .= '
            </table>
        
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="3" class="bor-bot" style="text-align:left; padding: 5px; ">Amount In Word:</td>
                     <td style="text-align:right; padding: 5px; width:20%">Item Total:</td>
                     <td style="padding: 5px; width:20%">' . $quotationLevelData->qoui_item_total .  '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="7" class="bor-top" style="text-align:left; padding: 5px;">
                          ' . $this->numberToWords($quotationLevelData->qoui_total) . ' rupees only
                    </td>
                    <td style="text-align:right; padding: 5px;">Discount: </td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_discount_amt . ' (' . $quotationLevelData->qoui_discount_per . '%) </td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Net Amount:</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_net_total . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">GST :</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_gst_per .  '%  - ₹ ' . $quotationLevelData->qoui_gst_amt .  '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Fright:</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_frieght . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Additional:</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_additional . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Total:</td>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_total . '</td>
                </tr>
            </table>
            ';

        $output .= '<div class="remarks border">Remarks : Transport - ';
        if ($quotationLevelData->qoui_trans_on == 1) {
            $output .= 'On Supplier';
        } else {
            $output .= 'On Us';
        }

        $output .= '</div>
            ';
        // return the Output HTML 
        return $output;
    }
    // ========================= proformaPrint Print ======================================
    function proformaPrint()
    {
        $profId = $this->request->getGetPost('poId');
        $profId = 16;
        // $poId = 13;
        echo $output = $this->proformaPrintHtml($profId);
    }

    function proformaPrintHtml($profId)
    {
        $POPrintModal = new POPrintModal();

        // get invoice level data
        $proformaLevelData = $POPrintModal->getProforInvoiceLevelData($profId);
        // print_r($proformaLevelData);

        // get Item level data
        $proforItemLevelData = $POPrintModal->getProforItemLevelData(poId: $profId);
        // print_r($proforItemLevelData);


        $output = '';

        // CSS Styles
        $output .= '
         <style>
             body {
                 font-family: Arial, sans-serif;
             }
            .table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
            }
         
            .border{
                border: 1px solid black;
            }
            .header {
                text-align: center;
            }
            .header h4, .header h3 {
                padding: 0;
                margin: 0;
            }
            .text-left {
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .text-center {
                text-align: center;
            }

            .no-data {
                height: 200px;
                text-align: center;
                border: 1px solid black;
            }
            .remarks {
                margin-top: 0px;
            }
            .width-33{
                width:33%;
            }   
            .width-14{
                width:14%;
            }   
            .width-100{
                width:100%;
            } 
            .m-0{
                margin:0px;
              padding:0px;
            }  
               .w-70{
               width: 70%; background: aquamarine;
            }
            .bor-bot{
                 border-bottom:none;
            }
            .bor-top{
                 border-top:none;
            }
        </style>';

        $output .= '
       
            <table style="width:100%; border: 1px solid black; font-size:12px;">
                <tr>
                    <td colspan="3" style="text-align:center">
                        <h4 style="text-align:center;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                    </td>
                </tr>
                <tr style=" font-size:12px;  ">
                    <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
                </tr>
                <tr  class="m-0 border" style="font-size:12px; text-align:center;">
                       <td style="text-align: left;"> GSTIN: 07AABCL1911B1Z8</td>
                        <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                        <td style="text-align: right;">MOBILE NO.+91 9810067128,<br/> +91 9654300902 </td>
                </tr>

                 <tr>
                    <td colspan="3" class="m-0" style="text-align:center">
                        <h4 class="m-0" style="text-align:center;">Proforma Invoice</h4>
                    </td>
                </tr>
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="3" class="bor-bot" style="text-align:left; padding: 5px; ">Proforma To:</td>
                     <td style="text-align:right; padding: 5px; width:20%">Proforma No.</td>
                     <td style="padding: 5px; width:20%">' . $proformaLevelData->profo_no . '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="5" class="bor-top" style="text-align:left; padding: 5px;">
                        ' . $proformaLevelData->suppName . '<br/>
                        ' . $proformaLevelData->tlc_phone . '<br/>
                        ' . $proformaLevelData->tlc_email . '<br/>
                        ' . $proformaLevelData->tlc_address . '
                    </td>
                    <td style="text-align:right; padding: 5px;">Proforma Date</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan No</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_ref_doc . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Challan Date</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_ref_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Sales Person/Agent</td>
                    <td style="padding: 5px;">' . $proformaLevelData->agentName . '</td>
                </tr>
            </table>

            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> -Fabric Details</h5>

                    <tr class=" m-0" >
                        <th class="text-center border">Sr. No.</th>
                        <th class="text-center border">Item Description</th>
                        <th class="text-center border">Color</th>
                        <th class="text-center border">Pattern</th>
                        <th class="text-center border">QTY</th>
                        <th class="text-center border">UOM</th>
                        <th class="text-center border">RATE</th>
                        <th class="text-center border">AMOUNT</th>
                    </tr>
                ';

        // Loop to dynamically add item data
        $cnt = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        foreach ($proforItemLevelData as $item) {
            $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width . '</td>
                        <td class="text-center border">' . $item->item_color . '</td>
                        <td class="text-center border">' . $item->item_pattern . '</td>
                        <td class="text-center border">' . $item->proit_qty . '</td>
                        <td class="text-center border">' . $item->uni_name . '</td>
                        <td class="text-center border">' . $item->proit_rate . '</td>
                        <td class="text-center border">' . $item->proit_qty * $item->proit_rate . '</td>
                    </tr>';
        }
        $remainingHeight = $totalHeight - ($trHeight * $cnt);

        if ($cnt === 0) {
            // If no data found, print "No Data"
            $output .= '
                    <tr>
                        <td colspan="9" class="no-data">No Data</td>
                    </tr>';
        } else {
            // If data is found, fill the remaining space
            $output .= '
                    <tr>
                        <td colspan="15" style="height:' . $remainingHeight . 'px; border"></td>
                    </tr>';
        }

        $output .= '
            </table>

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <td colspan="3" class="bor-bot" style="text-align:left; padding: 5px; "> Amount In Word:</td>
                     <td style="text-align:right; padding: 5px; width:20%">Item Total:</td>
                     <td style="padding: 5px; width:20%">' . $proformaLevelData->profo_item_total .  '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="7" class="bor-top" style="text-align:left; padding: 5px;">
                         ' . $this->numberToWords($proformaLevelData->profo_total) . ' rupees only
                    </td>
                    <td style="text-align:right; padding: 5px;">Discount: </td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_discount_amt . ' (' . $proformaLevelData->profo_discount_per . '%) </td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Net Amount:</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_net_total . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">GST :</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_gst_per .  '%  - ₹ ' . $proformaLevelData->profo_gst_amt .  '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Fright:</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_frieght . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Additional:</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_additional . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Total:</td>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_total . '</td>
                </tr>
            </table>
        
            ';

        $output .= '<div class="remarks border">Remarks : Transport - ';
        if ($proformaLevelData->profo_trans_by == 1) {
            $output .= 'On Supplier';
        } else {
            $output .= 'On Us';
        }

        $output .= '</div>
        
       
            

            
                      
        ';


        // return the Oupt HTML 
        return $output;
    }

    // ========================= deleveryChallan Print ======================================
    function deleveryChallanPrint()
    {
        $dciId = $this->request->getGetPost('Id');
        //   print_r($profId);
        echo $output = $this->deleveryChallanPrintHtml($dciId);
        // print_r($output);
    }

    function deleveryChallanPrintHtml($dciId)
    {
        $POPrintModal = new POPrintModal();

        // get invoice level data
        $deleveryChallanlData = $POPrintModal->getDeleveryChallanlData($dciId);
        // print_r($deleveryChallanlData);

        // get Item level data
        $id = $deleveryChallanlData->dci_id;
        $deleveryChallanlRollData = $POPrintModal->getDeleveryChallanlRollData($id);
        // $deleveryChallanlRollData = $POPrintModal->getDeleveryChallanlRollData($dciId);
        // print_r($deleveryChallanlRollData);

        $output = '';

        // CSS Styles
        $output .= '
         <style>
             body {
                 font-family: Arial, sans-serif;                 
                margin :0px;
                padding: 0px;
             }
            .table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
                margin :0px;
                padding: 0px;
            }
         
            .border{
                border: 1px solid black;
            }
            .header {
                text-align: center;
            }
            .header h4, .header h3 {
                padding: 0;
                margin: 0;
            }
            .text-left {
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .text-center {
                text-align: center;
            }

            .no-data {
                height: 200px;
                text-align: center;
                border: 1px solid black;
            }
            .remarks {
                margin-top: 0px;
            }
            .width-33{
                width:33%;
            }   
            .width-14{
                width:14%;
            }   
            .width-100{
                width:100%;
            } 
            .m-0{
                margin:0px;
              padding:0px;
            }  
               .w-70{
               width: 70%; background: aquamarine;
            }
            .bor-bot{
                 border-bottom:none;
            }
            .bor-top{
                 border-top:none;
            }
        </style>';

        $output = '
        
            <table class="table" style="width: 100%; border: 1px solid black; text-align:center;margin :0px; paddong:0px;">
                <tr>
                    <td colspan="3" class="text-center">
                        <h4 class="header">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center" style="font-size:12px;">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
                </tr>
                <tr style="font-size:12px;" class="text-center">
                    <td class="text-left"> GSTIN: 07AABCL1911B1Z8</td>
                    <td class="text-center">E-mail : lordshivatex@gmail.com </td>
                    <td class="text-right">MOBILE NO.+91 9810067128,<br/> +91 9654300902 </td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center">
                        <h3 class="header">Febric Delevery Challan</h3>
                    </td>
                </tr>
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
                <tr>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33% "> Details of Receiver(Billed To):</td>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33%"> Details of Consignee(Shipped To):</td>
                     <td style="text-align:right; padding: 5px; width:17%;">Challan No.</td>
                     <td style="padding: 5px; width:17%;">' . $deleveryChallanlData->dci_challan_no . '</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                       ' . $deleveryChallanlData->suppName . '<br/>
                        ' . $deleveryChallanlData->tlc_phone . '<br/>
                        ' . $deleveryChallanlData->tlc_email . '<br/>
                        ' . $deleveryChallanlData->tlc_address . '
                    </td>
                    <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                          ' . $deleveryChallanlData->suppName . '<br/>
                        ' . $deleveryChallanlData->tlc_phone . '<br/>
                        ' . $deleveryChallanlData->tlc_email . '<br/>
                        ' . $deleveryChallanlData->tlc_address . '
                    </td>

                    <td style="text-align:right; padding: 5px;">Challan Date</td>
                    <td style="padding: 5px;">' . $deleveryChallanlData->dci_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Proforma No</td>
                    <td style="padding: 5px;">' . $deleveryChallanlData->profo_no . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Proforma Date</td>
                    <td style="padding: 5px;">' . $deleveryChallanlData->profo_date . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Through </td>
                    <td style="padding: 5px;">' . $deleveryChallanlData->leg_name . '</td>
                </tr>
                <tr>
                    <td style="text-align:right; padding: 5px;">Vehical No </td>
                    <td style="padding: 5px;">' . /*$invoiceLevelData->leg_name . */'</td>
                </tr>
            </table>
            
            <table class="table m-0" border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
                <h5 class=" width-100 text-center m-0  border" style="width: 100%; border: 1px solid black; text-align:center; margin: 0px;"> -Fabric Details</h5>

                    <tr class=" m-0" >
                        <th class="text-center border">Sr. No.</th>
                        <th class="text-center border">Bale No</th>
                        <th class="text-center border">HSN No</th>
                        <th class="text-center border">Piece No</th>
                        <th class="text-center border">Design No</th>
                        <th class="text-center border">Shade No</th>
                        <th class="text-center border">Finish Meter</th>
                        <th class="text-center border">Remark</th>
                    </tr>
                ';

                // Loop to dynamically add item data
                $cnt = 0;
                $totalHeight = 220;
                $trHeight = 20;
                $remainingHeight = $totalHeight;
                $totalMtr = 0;
                $totalBale = 0;
                foreach ($deleveryChallanlRollData as $item) {
                    $totalMtr += $item->rollQty;
                    $totalBale = !empty($item->dcr_bale_no) ? $item->dcr_bale_no : 0;   
                $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . (!empty($item->dcr_bale_no) ? $item->dcr_bale_no : '-'). '</td>
                        <td class="text-center border">' . (!empty($item->thl_hsn) ? $item->thl_hsn : '-') . '</td>
                        <td class="text-center border">' . (!empty($item->rollNo) ? $item->rollNo : '-')  . '</td>
                        <td class="text-center border">' . (!empty($this->designNo($item->item_id)) ? $this->designNo($item->item_id) : '-') . '</td>
                        <td class="text-center border">' . (!empty($item->item_color) ? $item->item_color : '-'). '</td>
                        <td class="text-center border">' . (!empty($item->rollQty) ? $item->rollQty : '-')  . '</td>
                        <td class="text-center border">' . (!empty($item->dcr_remark) ? $item->dcr_remark : '-') . '</td>
                    </tr>';
                }
                $remainingHeight = $totalHeight - ($trHeight * $cnt);

                if ($cnt === 0) {
                // If no data found, print "No Data"
                $output .= '
                    <tr>
                        <td colspan="9" class="no-data">No Data</td>
                    </tr>';
                } else {
                // If data is found, fill the remaining space
                $output .= '
                    <tr>
                        <td colspan="6" style="height:px; border: 1px solid black;">Total Meter </td>
                        <td  style="height:px; border: 1px solid black; text-align: center;">' . $totalMtr . ' </td>
                        <td  style="height:px; border: 1px solid black; text-align: center;">  </td>
                    </tr>
                    <tr>
                        <td colspan="9" style="height:' . $remainingHeight . 'px; border"></td>
                    </tr>';
                }

                $output .= '
            </table>

            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
                <tr>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 5px; ">
                         Total Bale: ' . $totalBale . ' <span style="margin-left:15px"></span>  Roll/Pcs:  ' . $cnt . ' <span style="margin-left:15px"></span> Total MTR: ' . $totalMtr . ' MTRs
                     </td>
                    
                </tr>
                
                <tr>
                    <td style="text-align:left; width:100%; padding: 0px;">
                        LR No.: <br/>
                        Date : 
                    </td>
                </tr>
            </table>
            
            <table  class="border"  style="width: 100%; border: 1px solid black; text-align:center;">
                
                <tr>
                     <td colspan="2" class="bor-bot" style="text-align:left; padding: 15px; Height:50px ">
                         Recived The Material in Good Condition. 
                     </td>
                </tr>
                <tr>
                    <td  class="" style="text-align:left; padding: 5px; Height:35px ">
                         Receivers Signature 
                    </td>
                    <td  class="" style="text-align:right; padding: 5px;  ">
                         For LORD SHIVA TEX EXPORTS PVT. LTD. 
                    </td>
                </tr>
                
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr >
                     <td colspan="2" class="border" style="  width:33%;  height:50px;"></td>
                     <td colspan="2" class="border" style="  width:34%"></td>
                     <td colspan="2" class="border" style=" width:33%"></td>
                </tr>
                <tr>
                     <td colspan="2" class="border text-center" style="width:33% "> Prepared By</td>
                     <td colspan="2" class="border text-center" style="width:34%"> Checked By</td>
                     <td colspan="2" class="border text-center" style="width:33%"> Authorised Signature</td>
                </tr>
                <tr >
                     <th colspan="2"  style="width:100%; height:45px; border:none;"></th>
                     
                </tr>
            </table>
            
        
            ';

        // return the Oupt HTML 
        return $output;
    }
   
    // ========================= Sales Order Print ======================================
    function salesOrderPrint()
    {
        $profId = $this->request->getGetPost('poId');
        echo $output = $this->salesOrderPrintHtml($profId);
    }

    // Count all roll nos row wise
    function countAllRollNos($getSalesData)
    {
        $rollNoCounts = []; // Initialize an array to store the counts of roll_no for each roll_mat_id 
        foreach ($getSalesData as $rollData) {
            $rollMatId = $rollData->roll_mat_id;
            if (!isset($rollNoCounts[$rollMatId])) {
                $rollNoCounts[$rollMatId] = 0; // Initialize count for this roll_mat_id 
            } // Increment the count for this roll_mat_id
            $rollNoCounts[$rollMatId]++;
        }
        return $rollNoCounts;
    }

    // get maximum number
    function getMaxElement($rollNoCounts)
    {
        return max($rollNoCounts);
    }

    function salesOrderPrintHtml($profId)
    {
        $POPrintModal = new POPrintModal();

        // get invoice level data
        $deleveryChallanlData = $POPrintModal->getDeleveryChallanlData($profId);
        // print_r($deleveryChallanlData);

        // get Item level data
        $id = $deleveryChallanlData->dci_id;
        $getSalesData = $POPrintModal->getSalesData($id);
        // Creat Uniuq Array First And Then Get Detail for Each User for Mine & Depot
        $tempArr = array_unique(array_column($getSalesData, 'roll_mat_id')); // to sor uni
        $itemArray = array_intersect_key($getSalesData, $tempArr); // Array with Uniq User
        $rollNoCounts = $this->countAllRollNos($getSalesData);
        $maxCount = $this->getMaxElement($rollNoCounts);
        $maxSpan = $maxCount + 4;
        // print_r($itemArray);
        // print_r($getSalesData);
        // print_r($maxCount);


        $output = '
        <div style="width:100*/%; border: 2px solid black;">
            <div style="width:100%; border: 1px solid black;">
                <table style="width:100%; ">
                    <tr>
                        <td colspan="3" style="text-align:center">
                            <h3 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT.LTD.-PACKING LIST</h3>
                        </td>
                    </tr>
                   

                    <tr>
                        <td colspan="3" style="text-align:center">
                            <h3 style="text-align:center;padding:0px;margin:0px;">Sales Order/Item:</h3>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="width:100%; border: 1px solid black;">
                <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
                   
                <tr>
                    <th rowspan="2" style="text-align: left;  padding: 5px; border: 1px solid black;">DESIGN NO.</th>
                    <th rowspan="2" style="text-align: left;  padding: 5px; border: 1px solid black;">REFERENCE NO. </th>
                    <th rowspan="2" style="text-align: left;  padding: 5px; border: 1px solid black;">BALE NO. </th>
                    <th rowspan="2" style="text-align: left;  padding: 5px; border: 1px solid black;"> </th>
                    <th colspan="' . $maxCount . '" style="text-align: center;  padding: 5px; border: 1px solid black;">INDIVIDUAL ROLL LENGTH IN METERS</th>
                    <th colspan="4" style="text-align: center;  padding: 5px; border: 1px solid black;">QUANTITY PACKED IN EACH CARTON</th>
                </tr>
                <tr>';
        for ($i = 1; $i <= $maxCount; $i++) {
            $output .= '<th style="text-align: left; padding: 5px; border: 1px solid black;">' . $i . '</th>';
        }
        $output .= '                      
                    <th style="text-align: left;  padding: 5px; border: 1px solid black;">ROLLS </th>
                    <th style="text-align: left;  padding: 5px; border: 1px solid black;">METER</th>
                    <th style="text-align: left;  padding: 5px; border: 1px solid black;">NET WT</th>
                    <th style="text-align: left;  padding: 5px; border: 1px solid black;">GROSS WT</th>

                </tr>';
        $RLS = 0;
        $TOTMTR = 0;
        $TOTNTWT = 0;
        $TOTGRWT = 0;
        foreach ($itemArray as $item) {
            $itemId = $item->roll_mat_id;
            $output .= ' <tr> 
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $this->designNo($item->roll_mat_id) . '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;"> </th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . (!empty($item->dcr_bale_no) ? $item->dcr_bale_no : '-') . '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">ROLL NO <br/>MTR <br/>SHD GRP</th>';
            $cnt = 0;
            $MTR = 0;
            $NTWT = 0;
            $GRWT = 0;

            foreach ($getSalesData as $rollData) {
                if ($itemId == $rollData->roll_mat_id) {
                    $MTR += $rollData->roll_qty;
                    $NTWT += $rollData->roll_net_wt;
                    $GRWT += $rollData->roll_gross_wt;
                    $output .= '<th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $rollData->roll_no . ' <br/>' . $rollData->roll_qty . '</th>';
                    ++$cnt;
                }
            }
            $RLS = $RLS +  $cnt;
            $TOTMTR = $TOTMTR +  $MTR;
            $TOTNTWT = $TOTNTWT +  $NTWT;
            $TOTGRWT = $TOTGRWT +  $GRWT;


            if ($cnt != $maxCount) {
                $space = $maxCount - $cnt;
                $output .= '<th colspan="' . $space . '" ></th>';
            }
            $output .= ' 
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $cnt . '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $MTR . '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $NTWT . '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">' . $GRWT . '</th>
                
                </tr>';
        }

        $output .= '
               <tr>
                            <td colspan="' . $maxSpan . '" style="border: 1px solid black; text-align: left; padding: 5px; "> Total </td>
                            <td  style="border: 1px solid black; text-align: left; padding: 5px; "> ' . $RLS . ' </td>
                            <td  style="border: 1px solid black; text-align: left; padding: 5px; "> ' . $TOTMTR . ' </td>
                            <td  style="border: 1px solid black; text-align: left; padding: 5px; "> ' . $TOTNTWT . ' </td>
                            <td  style="border: 1px solid black; text-align: left; padding: 5px; "> ' . $TOTGRWT . ' </td>
                          
                            
                        </tr>
               </table>
            </div>


                </table>
            </div>


        </div>';



        // return the Oupt HTML 
        return $output;
    }

    // ************************* Design No ************************************************
    private function designNo($number)
    {
        // Validate that the input is a number
        if (!is_numeric($number) || $number < 0) {
            return "Invalid input. Please enter a non-negative number.";
        }

        // Format the number with leading zeros to ensure it is 5 digits
        $formattedNumber = 'L' . str_pad($number, 6, '0', STR_PAD_LEFT);

        return $formattedNumber;
    }

    //********************************** Stock Transfer Print ******************************************** **/
    function stockTransferPrint()
    {
        $ID = $this->request->getGetPost('ID');
        echo $output = $this->stockTransferHtml($ID);
    }
    function stockTransferHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        // $invoiceLevelData = $POPrintModal->getPoInvoiceLevelData($ID);
        $stockLevelData = $POPrintModal->getStockLevelData($ID);
        // print_r($stockLevelData);

        // get Item level data
        $itemLevelData = $POPrintModal->getStockItemLevelData($ID);
        // print_r($itemLevelData);
        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;">STOCK TRANSFER</h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">From : ' .  '</th>
                <th style="text-align: left;  padding: 5px; border: 1px solid black;">To : </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $stockLevelData->til_tnx_no .  '</td>
            
            </tr>
            <tr>
                <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; border: 1px solid black;">
                   <span id="cmadd">' . $stockLevelData->fromCompAuthper . '</span><br>
                    <span id="cmadd">' . $stockLevelData->fromcompName . '</span><br>
                    <span id="cmadd">' . $stockLevelData->fromcompAdd . '</span><br>
                    <span id="cmadd">' . $stockLevelData->fromcompContact . '</span><br>
                    <span id="cmadd">' . $stockLevelData->fromcompEmail . '</span><br>
                </td>';

        // Conditional rendering of consignee details

        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left;border: 1px solid black; ">
        <span id="cmpnm">' . /*$stockLevelData->compName .*/  '</span><br>
                    
                     <span id="cmadd">' . $stockLevelData->toCompAuthper . '</span><br>
                    <span id="cmadd">' . $stockLevelData->tocompName . '</span><br>
                    <span id="cmadd">' . $stockLevelData->tocompAdd . '</span><br>
                    <span id="cmadd">' . $stockLevelData->tocompContact . '</span><br>
                    <span id="cmadd">' . $stockLevelData->tocompEmail . '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $stockLevelData->til_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Transporter </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $stockLevelData->trans_comp_name . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Vehicle Number </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $stockLevelData->til_vehicle_no . '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' . $stockLevelData->til_remark . '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->roll_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
        <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
        <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->roll_mat_id) .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>
       
        ';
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
                        <td colspan="7" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                    </tr>
                   <tr style="text-align: center;">
                        <td ></td>
                        <td ></td>
                        <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                        <td > </td>
                        <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                        <td>  </td>
                    </tr>
                    ';
        }



        $output .= '</div>';


        // return the Oupt HTML 
        return $output;
    }

    //********************************** Rejected Stock  Print ******************************************** **/
    function stockRejectionPrint()
    {
        $ID = $this->request->getGetPost('ID');

        echo $output = $this->stockRejectionHtml($ID);
    }
    function stockRejectionHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        // $invoiceLevelData = $POPrintModal->getPoInvoiceLevelData($ID);
        $stockLevelData = $POPrintModal->getRejectedStockLevelData($ID);
        // print_r($stockLevelData);

        // get Item level data
        $itemLevelData = $POPrintModal->getRejectedStockItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;"> REJECTED STOCK </h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; ">From : ' .  '</th>
                <th style="text-align: left;  padding: 5px; "> </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $stockLevelData->ril_tnx_no .  '</td>
            
            </tr>
            <tr>
                <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
                   <span id="cmadd">' . $stockLevelData->compAuthPer . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compName . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compAdd . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compContact . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compEmail . '</span><br>
                </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$stockLevelData->compName .*/  '</span><br>
                    
                     <span id="cmadd">' ./* $stockLevelData->toCompAuthper . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompName . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompAdd . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompContact . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompEmail . */ '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $stockLevelData->ril_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Rejected By </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $stockLevelData->userFirstName . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;"> </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' ./* $stockLevelData->til_vehicle_no . Vehicle Number */ '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' . $stockLevelData->ril_remark . '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->roll_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
        <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
        <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->roll_mat_id) .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
        <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>
       
        ';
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
                        <td colspan="7" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                    </tr>
                   <tr style="text-align: center;">
                        <td ></td>
                        <td ></td>
                        <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                        <td > </td>
                        <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                        <td>  </td>
                    </tr>
                    ';
        }



        $output .= '</div>';


        // return the Oupt HTML 
        return $output;
    }

    /********************************** Physical Stock  Print ******************************************** **/
    function physicalStockPrint()
    {
        $ID = $this->request->getGetPost('ID');

        echo $output = $this->physicalStockHtml($ID);
    }
    function physicalStockHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        // $invoiceLevelData = $POPrintModal->getPoInvoiceLevelData($ID);
        $stockLevelData = $POPrintModal->getPhysicalStockLevelData($ID);
        // print_r($stockLevelData);

        // get Item level data
        $itemLevelData = $POPrintModal->getPhysicalStockItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;"> PHYSICAL STOCK </h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; ">Shop : ' .  '</th>
                <th style="text-align: left;  padding: 5px; "> </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $stockLevelData->ps_no .  '</td>
            
            </tr>
            <tr>
                <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
                   <span id="cmadd">' . $stockLevelData->compAuthPer . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compName . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compAdd . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compContact . '</span><br>
                    <span id="cmadd">' . $stockLevelData->compEmail . '</span><br>
                </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$stockLevelData->compName .*/  '</span><br>
                    
                     <span id="cmadd">' ./* $stockLevelData->toCompAuthper . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompName . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompAdd . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompContact . */ '</span><br>
                    <span id="cmadd">' ./* $stockLevelData->tocompEmail . */ '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $stockLevelData->ps_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Rejected By </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $stockLevelData->userFirstName . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;"> </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' ./* $stockLevelData->til_vehicle_no . Vehicle Number */ '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' . $stockLevelData->ps_remark . '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->psi_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->psi_mat_id) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->psi_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>';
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
                            <td colspan="7" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                        </tr>
                       <tr style="text-align: center;">
                            <td ></td>
                            <td ></td>
                            <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                            <td > </td>
                            <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                            <td>  </td>
                        </tr>
                        ';
        }

        $output .= '</div>';


        // return the Oupt HTML 
        return $output;
    }

    /********************************** Purchase Return  Print ******************************************** **/
    function purchaseReturnPrint()
    {
        $ID = $this->request->getGetPost('ID');
        echo $output = $this->purchaseReturnHtml($ID);
    }
    function purchaseReturnHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        $purchaseLevelData = $POPrintModal->getPurchaseReturnLevelData($ID);
        // print_r($purchaseLevelData);

        // get Item level data
        $itemLevelData = $POPrintModal->getPurchaseReturnItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;"> PURCHASE RETURN </h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; border-right: 1px solid black;  ">From : ' .  '</th>
                <th style="text-align: left;  padding: 5px;">To:  </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $purchaseLevelData->pri_no .  '</td>
            
            </tr>
            <tr>
                <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; border-right: 1px solid black;">
                   <span id="cmadd">' . $purchaseLevelData->compAuthPer . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->compName . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->compAdd . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->compContact . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->compEmail . '</span><br>
                </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$purchaseLevelData->compName .*/  '</span><br>
                    
                     <span id="cmadd">' . $purchaseLevelData->tlc_con_person . '</span><br>
                     <span id="cmadd">' . $purchaseLevelData->leg_name . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->tlc_address . ' ' . $purchaseLevelData->tlc_city . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->tlc_phone . '</span><br>
                    <span id="cmadd">' . $purchaseLevelData->tlc_email . '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $purchaseLevelData->pri_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Added By </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $purchaseLevelData->userFirstName . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;"> </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' ./* $purchaseLevelData->til_vehicle_no . Vehicle Number */ '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' . $purchaseLevelData->pri_remark . '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->roll_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->prit_roll_id) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>';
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
                            <td colspan="7" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                        </tr>
                       <tr style="text-align: center;">
                            <td ></td>
                            <td ></td>
                            <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                            <td > </td>
                            <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                            <td>  </td>
                        </tr>
                        ';
        }
        $output .= ' <table style="width:100%; text-align:center; margin-top:15px; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <tr>
            <th style="text-align: center;"></th>
            <th ></th>
            <th class="tbl_th" style="border: 1px solid black; width:14%">Item Total: </th>
            <td class="tbl_td" style="border: 1px solid black;width:14%">₹ ' . $purchaseLevelData->pri_item_total . '</td>
        </tr>
        <tr>
            <td colspan="2" rowspan="8" style="font-size: 12px; padding-left:20px; text-align:left; border: none;">
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span style="text-align: left;font-size: 15px;">Amount In Word: ' . $this->numberToWords($purchaseLevelData->pri_total) . ' rupees only </span>
            </td>
        </tr>
        
        
        <tr>
            <th class="tbl_th" style="border: 1px solid black;">Discount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id="gst_amount"> ₹ ' . $purchaseLevelData->pri_discount_amt  . ' (' . $purchaseLevelData->pri_discount_per .     ') </td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Net Amount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $purchaseLevelData->pri_net_total .  '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">GST :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">' . $purchaseLevelData->pri_gst_per . ' - ₹ ' . $purchaseLevelData->pri_gst_amt . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Fright: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $purchaseLevelData->pri_frieght . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Additional: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $purchaseLevelData->pri_additional . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;">Total:</th>
            <td class="tbl_td" style="border: 1px solid black;"> ₹ ' . $purchaseLevelData->pri_total .  '</td>
        </tr>
        
        </table>

        <div> Transport - ';
        if ($purchaseLevelData->pri_trans_on = 2) {
            $output .= 'On Supplier';
        } else {
            $output .= $purchaseLevelData->trans_comp_name;
        }
        $output .= '</div>';
        // return the Oupt HTML 
        return $output;
    }

    /********************************** Sales Return  Print ******************************************** **/
    function salesReturnPrint()
    {
        $ID = $this->request->getGetPost('ID');

        echo $output = $this->salesReturnHtml($ID);
    }
    function salesReturnHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        $salesLevelData = $POPrintModal->getSalesReturnLevelData($ID);
        // print_r($salesLevelData);

        // get Item level data
        $itemLevelData = $POPrintModal->getSalesReturnItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;"> SALES RETURN </h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; border-right: 1px solid black;  ">From : ' .  '</th>
                <th style="text-align: left;  padding: 5px;">To:  </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $salesLevelData->sri_no .  '</td>
            
            </tr>
            <tr>
            <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; border-right: 1px solid black;">

                <span id="cmadd">' . $salesLevelData->tlc_con_person . '</span><br>
                <span id="cmadd">' . $salesLevelData->leg_name . '</span><br>
                <span id="cmadd">' . $salesLevelData->tlc_address . ' ' . $salesLevelData->tlc_city . '</span><br>
                <span id="cmadd">' . $salesLevelData->tlc_phone . '</span><br>
                <span id="cmadd">' . $salesLevelData->tlc_email . '</span><br>
            </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$salesLevelData->compName .*/  '</span><br>
            <span id="cmadd">' . $salesLevelData->compAuthPer . '</span><br>
            <span id="cmadd">' . $salesLevelData->compName . '</span><br>
            <span id="cmadd">' . $salesLevelData->compAdd . '</span><br>
            <span id="cmadd">' . $salesLevelData->compContact . '</span><br>
            <span id="cmadd">' . $salesLevelData->compEmail . '</span><br>
            ';

        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $salesLevelData->sri_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Added By </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $salesLevelData->userFirstName . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;"> </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' ./* $salesLevelData->til_vehicle_no . Vehicle Number */ '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' ./*$salesLevelData->pri_remark. */ '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $totalHeight = 200;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->roll_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->srit_roll_id) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>';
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
                            <td colspan="7" style="height:' . $remainingHeight . 'px; border: 1px solid black;"></td>
                        </tr>
                       <tr style="text-align: center;">
                            <td ></td>
                            <td ></td>
                            <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                            <td > </td>
                            <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                            <td>  </td>
                        </tr>
                        ';
        }
        $output .= ' <table style="width:100%; text-align:center; margin-top:15px; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <tr>
            <th style="text-align: center;"></th>
            <th ></th>
            <th class="tbl_th" style="border: 1px solid black; width:14%">Item Total: </th>
            <td class="tbl_td" style="border: 1px solid black;width:14%">₹ ' . /*$salesLevelData->pri_item_total . */ '</td>
        </tr>
        <tr>
            <td colspan="2" rowspan="8" style="font-size: 12px; padding-left:20px; text-align:left; border: none;">
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span style="text-align: left;font-size: 15px;">Amount In Word: ' . $this->numberToWords($salesLevelData->sri_total) . ' rupees only </span>
            </td>
        </tr>
        
        
        <tr>
            <th class="tbl_th" style="border: 1px solid black;">Discount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id="gst_amount"> ₹ ' . $salesLevelData->sri_discount_amt  . ' (' . $salesLevelData->sri_discount_per . ') </td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Net Amount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_net_total .  '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">GST :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">' . $salesLevelData->sri_gst_per . ' - ₹ ' . $salesLevelData->sri_gst_amt . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Fright: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_frieght . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Additional: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_additional . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;">Total:</th>
            <td class="tbl_td" style="border: 1px solid black;"> ₹ ' . $salesLevelData->sri_total .  '</td>
        </tr>
        
        </table>

        <div> Transport - ';
        if ($salesLevelData->pri_trans_on = 1) {
            $output .= 'On Supplier';
        } else {
            $output .= $salesLevelData->trans_comp_name;
        }
        $output .= '</div>';
        // return the Oupt HTML 
        return $output;
    }

    /**********************************  Process Outward  Print ******************************************** **/
    function processOutPrint()
    {
        $ID = $this->request->getGetPost('ID');
        echo $output = $this->processOutHtml($ID);
    }
    function processOutHtml($ID)
    {
        $POPrintModal = new POPrintModal();
        // get invoice level data
        $processLevelData = $POPrintModal->getProcessOutLevelData($ID);

        // get Item level data
        $itemLevelData = $POPrintModal->getProcessOutItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Heder of Po Invoice # Task 
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);
        //  print_r($compData);
        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
        <table style="width:100%; ">
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                    <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
            </tr>

             <tr>
                <td colspan="3" style="text-align:center">
                    <h5 style="text-align:center;padding:0px;margin:0px;">  PROCESS OUTWARD</h5>
                </td>
            </tr>
        </table>
        
        </div>
        <div style="width:100%; border: 1px solid black;">

        <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
            <tr>
                <th style="text-align: left;  padding: 5px; border-right: 1px solid black;  ">From : ' .  '</th>
                <th style="text-align: left;  padding: 5px;">To:  </th>
                
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice No.</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $processLevelData->poil_tnx_no .  '</td>
            
            </tr>
            <tr>
            <td rowspan="6" style="padding: 5px; width: 33%; text-align:left; border-right: 1px solid black;">
            <span id="cmadd">' . $processLevelData->compAuthPer . '</span><br>
            <span id="cmadd">' . $processLevelData->compName . '</span><br>
            <span id="cmadd">' . $processLevelData->compAdd . '</span><br>
            <span id="cmadd">' . $processLevelData->compContact . '</span><br>
            <span id="cmadd">' . $processLevelData->compEmail . '</span><br>

                
            </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$processLevelData->compName .*/  '</span><br>
           <span id="cmadd">' . $processLevelData->tlc_con_person . '</span><br>
                <span id="cmadd">' . $processLevelData->leg_name . '</span><br>
                <span id="cmadd">' . $processLevelData->tlc_address . ' ' . $processLevelData->tlc_city . '</span><br>
                <span id="cmadd">' . $processLevelData->tlc_phone . '</span><br>
                <span id="cmadd">' . $processLevelData->tlc_email . '</span><br>
            ';

        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $processLevelData->poil_date . '</td>
            </tr>
                        
            
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Added By </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $processLevelData->userFirstName . '</td>
            </tr>
            <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;"> </th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' ./* $processLevelData->til_vehicle_no . Vehicle Number */ '</td>
            </tr>
        </table>
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <tr>
                <th style="text-align: left;  padding: 5px;">Remarks - ' . $processLevelData->poil_remark . '</th>
            </tr>
                        
        </table>
       

        <div style=" margin-top:10px;"></div>
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" >Sr. No.</th>
                    <th style="text-align: center; border: 1px solid black;" >Item Code</th>
                    <th style="text-align: center; border: 1px solid black;" >Roll Id</th>
                    <th style="text-align: center; border: 1px solid black;" >HSN Code</th>
                    <th style="text-align: center; border: 1px solid black;" >QTY</th>
                    <th style="text-align: center; border: 1px solid black;" >UOM</th>
                    <th style="text-align: center; border: 1px solid black;" >Rate</th>
                    <th style="text-align: center; border: 1px solid black;" >Amount</th>
                   
                   
                </tr>
                
            </thead>
            <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $qty = 0;
        $amt = 0;
        $totalHeight = 650;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($itemLevelData as $item) {
            $qty += $item->roll_qty;
            $amt += ($item->roll_rate * $item->roll_qty);
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->po_poil_id) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->thl_hsn .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_code . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_rate . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_rate * $item->roll_qty   . '</td>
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
                            <td colspan="8" style="height:' . $remainingHeight . 'px; border: 1px solid black; width:100%;"></td>
                        </tr>
                       <tr style="text-align: center;">
                            <td ></td>
                            <td ></td>
                            <td colspan=""  border: 1px solid black;  text-align: center; "><b> Total Rolls</b>: ' . $cnt . '</td>
                            <td > </td>
                            <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total QTY: </b>' . $qty . '</td>
                            <td>  </td>
                            <td>  </td>
                            <td colspan=""  border: 1px solid black; "><b style="padding-left:15px;">  Total AMT: </b>' . $amt . '</td>
                        </tr>
                        ';
        }

        $output .= '</div>';
        // return the Oupt HTML 
        return $output;
    }

    // ========================= proformaPrint Print ======================================
    function processGRNPrint()
    {
        $grnId = $this->request->getGetPost('Id');
        echo $output = $this->processGrnPrintHtml($grnId);
    }

    function processGrnPrintHtml($grnId)
    {
        $POPrintModal = new POPrintModal();

        // get invoice level data
        $processGRN = $POPrintModal->getProcessGRNInvoiceLevelData($grnId);
        // print_r($processGRN);

        // get Item level data
        $processGRNData = $POPrintModal->getProcessGRNItemLevelData(poId: $grnId);
        // print_r($processGRNData);


        $output = '';

        $output .= '<div >
        <div style="width:100%; border: 1px solid black;">
            <table style="width:100%; ">
                <tr>
                    <td colspan="3" style="text-align:center">
                        <h4 style="text-align:center;padding:0px;margin:0px;">LORD SHIVA TEX EXPORTS PVT. LTD.</h4>
                    </td>
                </tr>
                <tr style=" font-size:12px;  ">
                    <td colspan="3" style="text-align:center">PLOT NO.96,DLF INDUSTRIAL ESTATE PHASE-1,FARIDABAD,HARYANA-121003 (INDIA)<br></td>
                </tr>
                <tr style="font-size:12px; text-align:center;">
                       <td style="text-align: left;"> GSTIN: 07AABCL1911B1Z8</td>
                        <td style="text-align: center;">E-mail : lordshivatex@gmail.com </td>
                        <td style="text-align: right;">MOBILE NO.+91 9810067128, +91 9654300902 </td>
                </tr>

                 <tr>
                    <td colspan="3" style="text-align:center">
                        <h3 style="text-align:center;padding:0px;margin:0px;">Process GRN Invoice</h3>
                    </td>
                </tr>
            </table>
            
        </div>
        <div style="width:100%; border: 1px solid black;">

            <table style="width:100%; text-align:center; border: 1px solid black; border-collapse: collapse; font-size:12px;">
                
                <tr>
                    <td rowspan="7" style="padding: 5px; width: 33%; text-align:left; border-bottom: 1px solid black;">
                        <span id="cmadd"> From :</span><br>
                        <span id="cmadd">' . $processGRN->suppName . '</span><br/>
                        <span id="cmadd">' . $processGRN->tlc_phone . '</span><br/>
                        <span id="cmadd">' . $processGRN->tlc_email . '</span><br/>
                        <span id="cmadd">' . $processGRN->tlc_address . '</span><br/>
                    </td>
                   ';

        // Conditional rendering of consignee details

        $output .= '<td rowspan="7"  style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmadd"> To :</span><br>
                        <span id="cmadd">' . $processGRN->compName . '</span><br/>
                        <span id="cmadd">' . $processGRN->compAdd . '</span><br/>
                        <span id="cmadd">' . $processGRN->compContact . '</span><br/>
                        <span id="cmadd">' . $processGRN->compEmail . '</span><br/>
            </td>
         <tr/>';

        $output .= '    
        <tr>
        <th style="text-align:right; border: 1px solid black; padding: 5px;">Process GRN No.</th>
                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="pono">' . $processGRN->pg_no . '</td>
                    </tr>
        <tr >
                    <th style="text-align:right; border: 1px solid black; padding: 5px;">Process GRN Date</th>
                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $processGRN->pg_date . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; border: 1px solid black; padding: 5px;">Batch No</th>
                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $processGRN->pg_batch_no . '</td>
                </tr>
                                
                <tr>
                    <th style="text-align:right; border: 1px solid black; padding: 5px;">Added By</th>
                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="">' . $processGRN->userFirstName . '</td>
                </tr>
            </table>
                        

            <div style=" margin-top:10px;"></div>
            <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
            <div style="text-align: center; border: 1px solid black;"> -Fabric Details</div>
                <thead>
                    <tr style="text-align: center; height:24px;">
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">Sr. No.</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">Material Id</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">Roll No</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN NO</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">Batch</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">QTY</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">UOM</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">RATE</th>
                        <th style="text-align: center; border: 1px solid black;" rowspan="2">AMOUNT</th>
                        
                    </tr>
                    
                </thead>
                <tbody id="inv_items">';

        // Loop to dynamically add item data
        $cnt = 0;
        $QTY = 0;
        $totalHeight = 550;
        $trHeight = 20;
        $remainingHeight = $totalHeight;

        // Initialize variables before the loop

        foreach ($processGRNData as $item) {
            $QTY += $item->roll_qty;
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item->item_id) . ' - ' . $item->item_name . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_hsn . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_batch . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_name . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_rate . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty * $item->roll_rate . '</td>
            </tr>';

            // if ($invoiceLevelData->compStateCode == $invoiceLevelData->state_gst_code) {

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
                        </tr>
                        <tr style="text-align:center;">
                            <td colspan="">Total Item :' . $cnt . '</td>
                            <td colspan=""></td>
                            <td colspan=""></td>
                            <td colspan=""></td>
                            <td colspan=""></td>
                            <td colspan="">Total QTY: ' . $QTY . '</td>
                            <td colspan=""></td>
                            <td colspan=""></td>
                            <td colspan=""></td>
                        </tr>
                                ';
        }

        $output .= '</tbody>
                    </table> 
        
                <table style="width:100%; text-align:center; margin-top:15px; font-size:12px; border: 1px solid black; border-collapse: collapse;">
                            <tr>
                                <th style="text-align: center;"></th>
                                <th ></th>
                                <th class="tbl_th" style="border: 1px solid black; width:14%">Item Total: </th>
                                <td class="tbl_td" style="border: 1px solid black;width:14%">₹ ' . $processGRN->pg_item_total . '</td>
                            </tr>
                            <tr>
                                <td colspan="2" rowspan="8" style="font-size: 12px; padding-left:20px; text-align:left; border: none;">
                                    <span></span><br />
                                    <span></span><br />
                                    <span></span><br />
                                    <span></span><br />
                                    <span style="text-align: left;font-size: 15px;">Amount In Word: ' . $this->numberToWords($processGRN->pg_total) . ' rupees only </span>
                                </td>
                            </tr>
                            
                            
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;">Discount: </th>
                                <td class="tbl_td" style="border: 1px solid black;" id="gst_amount"> ₹ ' . $processGRN->pg_discount_amt . ' (' . $processGRN->pg_discount_per . '%) </td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;height:17px">Net Amount: </th>
                                <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $processGRN->pg_net_total . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;height:17px">GST :</th>
                                <td class="tbl_td" style="border: 1px solid black;" id="">' . $processGRN->pg_gst_per . '%  - ₹ ' . $processGRN->pg_gst_amt . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;height:17px">Fright: </th>
                                <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $processGRN->pg_frieght . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;height:17px">Additional: </th>
                                <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $processGRN->pg_additional . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;">Total:</th>
                                <td class="tbl_td" style="border: 1px solid black;"> ₹ ' . $processGRN->pg_total . '</td>
                            </tr>
                            
                        </table>

                        </div>
        <table>
            <tr>
                <th></th>
                <td></td>
            </tr>
        </table>
        ';


        // return the Oupt HTML 
        return $output;
    }

    // ****************************************convert roll ***************************************************

    private function addLeadingZero($num)
    {
        return 'L' . str_pad($num, 6, '0', STR_PAD_LEFT);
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

        $units = ['', 'thousand', 'lakh', 'crore'];

        // Convert number to integer and decimal parts
        $parts = explode('.', number_format($num, 2, '.', ''));
        $integerPart = (int)$parts[0];
        $decimalPart = (isset($parts[1]) && (int)$parts[1] > 0) ? (int)$parts[1] : 0;

        $result = '';
        $place = 0;

        while ($integerPart > 0) {
            if ($place == 1) {
                $chunk = $integerPart % 100; // Get two digits for thousand place
                $integerPart = intdiv($integerPart, 100);
            } else {
                $chunk = $integerPart % 1000; // Get three digits for other places
                $integerPart = intdiv($integerPart, 1000);
            }

            if ($chunk > 0) {
                $chunkWords = $this->convertBelowThousand($chunk, $words);
                $result = $chunkWords . ' ' . $units[$place] . ' ' . $result;
            }
            $place++;
        }

        $result = trim($result);

        // Process decimal part if it exists
        if ($decimalPart > 0) {
            $decimalWords = $this->convertBelowThousand($decimalPart, $words);
            $result .= ' and ' . $decimalWords . ' paisa';
        }

        return ucfirst(trim($result));
    }

}
