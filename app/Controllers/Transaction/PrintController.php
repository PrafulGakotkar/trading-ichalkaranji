<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Libraries\PDFLIB;
use App\Models\Transaction\POPrintModal;
use App\Models\Transaction\SalesModal;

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
        // print_r($invoiceLevelData);
        // Get item level data
        $itemLevelData = $POPrintModal->getItemLevelData($ID);
        // print_r($itemLevelData);

        // Company Data For Printing Header of PO Invoice
        $compData = $POPrintModal->getResultWhereData('mst_company', ['compid' => 1]);

        foreach ($compData as $comp) {
            $comp_name = $comp->comp_name;
            $comp_gstn = $comp->comp_gstn;
            $comp_add = $comp->comp_reg_add;
        }

        $output = '';

        // Add CSS styles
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
            ';
        if ($invoiceLevelData->poi_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '
                <tr >
                    <th colspan="3" class="text-center">
                        <h4 class="header" style="margin:0px; padding:0px;">' . $invoiceLevelData->compName . '</h4>
                    </th>
                </tr>
                <tr >
                    <th colspan="3" class="text-center" style="font-size:12px; margin:0px; padding:0px;">' . $invoiceLevelData->compAdd . ' ' . $invoiceLevelData->compTown . ' ' . $invoiceLevelData->compPin . ' (INDIA)<br></th>
                </tr>
                <tr  class="text-center mp-0">
                    <th class="text-center " style="padding:5px;" > GSTIN: ' . $invoiceLevelData->compGst . '</th>
                    <th class="text-center "style="padding:5px;" >E-mail : ' . $invoiceLevelData->compEmail . ' </th>
                    <th class="text-center " style="padding:5px;">MOBILE NO. : ' . $invoiceLevelData->compContact . ' </th>
                </tr>';
        }
        $output .= '
                <tr>
                    <td colspan="3" class="text-center">
                        <h3>PURCHASE ORDER</h3>
                    </td>
                </tr>
            </table>

            

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <th colspan="4" class="bor-bot" style="text-align:left; padding: 5px; width:34% "> TO:</th>
                     <th style="text-align:right; padding: 5px; width:17%;">PO NO:</th>
                     <td style="padding: 5px; width:17%;">' . $invoiceLevelData->poi_po_no . '</td>
                </tr>
                <tr>
                    <td colspan="4" rowspan="7" class="bor-top" style="text-align:left; padding: 5px; width:50%">
                        <b>' . $invoiceLevelData->suppName . '</b><br/>
                        ' . $invoiceLevelData->tlc_address . '<br/>
                        ' . $invoiceLevelData->tll_gstin . ' <br/>
                        ' . $invoiceLevelData->tlc_con_person . ' - 
                        ' . $invoiceLevelData->tlc_phone . '<br/>
                        ' . $invoiceLevelData->tlc_email . '<br/>
                    </td>

                   ';

        $output .= '';

        $output .= ' <th style="text-align:right; padding: 5px;">PO DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($invoiceLevelData->poi_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">REF NO:</th>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_ref_doc . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">REF DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($invoiceLevelData->poi_ref_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">SALES PERSSON/AGENT: </th>
                    <td style="padding: 5px;">' . $invoiceLevelData->agentName . '</td>
                </tr>
                
            </table>

            <table class="table">
                <tr>
                    <td class="text-left border" style="width:25%; height:10px;padding:5px;"><b>PAY TERM:</b>   
                            ';
        if ($invoiceLevelData->poi_pay_term == 1) {
            $output .= 'Cash';
        } else {
            $output .= 'Credit for ' . $invoiceLevelData->poi_term_days . ' days';
        }
        $output .= '
                       </td>
                       
                       <td class="text-left border" style="width:25%; height:10px;padding:5px;"><b>TRANSPORT -</b>   
                       ';
        if ($invoiceLevelData->poi_trans_on == 1) {
            $output .= 'On Supplier';
        } else {
            $output .= 'On Us';
        }
        $output .= '
                        </td>
                        <td class="text-left border" style="width:25%; height:10px;padding:5px;"><b>TRANSPORTER:</b> ' . $invoiceLevelData->trans_comp_name . '</td>
                       
                        <td class="text-left border" style="width:25%; height:10px;padding:5px;"><b>MODE OF TRANSPORT:</b> ';
        if ($invoiceLevelData->poi_trans_mode == 1) {
            $output .= 'By Road';
        } elseif ($invoiceLevelData->poi_trans_mode == 2) {
            $output .= 'By Train';
        } elseif ($invoiceLevelData->poi_trans_mode == 3) {
            $output .= 'By Sea';
        } elseif ($invoiceLevelData->poi_trans_mode == 4) {
            $output .= 'By Air';
        } else {
            $output .= ' - ';
        }
        $output .= ' </td>
                </tr>
                <tr>
                   
                    <td class="text-left " style="height:10px; padding:5px;"><b>REMARKS : </b>' . $invoiceLevelData->poi_remark . '    </td>
                </tr>
            
                
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0"  class="tbl-head border  width-100" style="font-size: 12px;" >
                <tr >
                    <th class="text-left border" style="width:50%">BILLING ADDRESS:</th>
                    <th class="text-left border" style="width:50%">DELIVERY ADDRESS:</th>
                </tr>
                <tr>
                    <td class=" border text-left">
                        <b>' . $comp_name . '</b><br/>
                        ' . $invoiceLevelData->compName . '<br/>
                        ' . $invoiceLevelData->compAdd . '<br/>
                        ' . $invoiceLevelData->compTown . ' - 
                        ' . $invoiceLevelData->state_name . ' -
                        ' . $invoiceLevelData->compPin . '<br/>
                        ' . $invoiceLevelData->compGst . '</td>
                        ';

        if ($invoiceLevelData->poi_del_at == 0) {
            $output .= '   <td class=" border text-left">
                            <b>' . $comp_name . '</b><br/>
                            ' . $invoiceLevelData->compName . '<br/>
                            ' . $invoiceLevelData->compAdd . '<br/>
                            ' . $invoiceLevelData->compTown . ' - 
                            ' . $invoiceLevelData->state_name . ' -
                            ' . $invoiceLevelData->compPin . '<br/>
                            ' . $invoiceLevelData->compGst . '</td>';
        } else {
            $output .= '
                    
                            <td class=" border text-left">
                            <b>' . $invoiceLevelData->leg_name . '</b><br/>
                            ' . $invoiceLevelData->del_add . '<br/>
                            ' . $invoiceLevelData->del_gst . '<br/>
                            ' . $invoiceLevelData->del_con_person . ' -
                            ' . $invoiceLevelData->del_mob . '<br/>
                            ' . $invoiceLevelData->del_email . '</td>';
        }
        $output .= '
                </tr>
               
            </table>

            
          

            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> FABRIC DETAILS</h5>

                    <tr class=" m-0" >
                        <th class="text-center border" >SR. NO.</th>
                        <th class="text-center border" >ITEM DESCRIPTION</th>
                        <th class="text-center border" >IMAGE</th>
                        <th class="text-center border" >WEAVE</th>
                        <th class="text-center border" >HSN CODE</th>
                        <th class="text-center border" >COLOR</th>
                        <th class="text-center border" >PATTERN</th>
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
            $imagePath = 'app-assets/uploads/itemImgs/' . $item->item_img;
            $defaultImage = commonAttribute['logoFile'];

            $imagePath = ($item->item_img) ? $imagePath : $defaultImage;
            $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $this->addLeadingZero($item) . '/' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width . '</td>
                        <td class="text-center border">
                             <img src="' . $imagePath . '" alt="Item Image" width="50" height="50">
                        </td>
                        <td class="text-center border">' . $item->item_waving . '</td>
                        <td class="text-center border">' . $item->thl_hsn . '</td>
                        <td class="text-center border">' . $item->item_color . '</td>
                        <td class="text-center border">' . $item->item_pattern . '</td>
                        <td class="text-center border">' . $item->poit_qty . '</td>
                        <td class="text-center border">' . $item->uni_code . '</td>
                        <td class="text-center border">' . $item->poit_rate . '</td>
                        <td class="text-center border">' . $item->poit_qty * $item->poit_rate . '</td>
                       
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
                     <th colspan="3" class="bor-bot" style="text-align:left; padding: 5px; "> </th>
                     <th style="text-align:right; padding: 5px; width:20%">item total:</th>
                     <td style="padding: 5px; width:20%">' . $invoiceLevelData->poi_item_total .  '</td>
                </tr>
                <tr>
                    <th colspan="3" rowspan="7" class="bor-top" style="text-align:left; padding: 5px; text-transform:uppercase;">
                         Amount In Word:- ' . $this->numberToWords($invoiceLevelData->poi_total) . ' rupees only.
                    </th>
                    <th style="text-align:right; padding: 5px;">DISCOUNT: </th>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_discount_amt . ' (' . $invoiceLevelData->poi_discount_per . '%) </td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">NET AMOUNT:</th>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_net_total . '</td>
                </tr>                
                <tr>
                    <th style="text-align:right; padding: 5px;">REIGHT:</th>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_frieght . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">ADDITIONAL:</th>
                    <td style="padding: 5px;">' . $invoiceLevelData->poi_additional . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;"> ';
        if ($invoiceLevelData->compState === $invoiceLevelData->custStateCode) {
            $output .= ' CGST (' . $invoiceLevelData->poi_gst_per / 2 .  '%) + SGST (' . $invoiceLevelData->poi_gst_per / 2 . '% )';
        } else {
            $output .= ' IGST  (' . $invoiceLevelData->poi_gst_per .  '%)  ';
        }
        $output .= '</th>
                    <td style="padding: 5px;">';
        if ($invoiceLevelData->compState === $invoiceLevelData->custStateCode) {
            $output .= ' ' . $invoiceLevelData->poi_gst_amt / 2 . ' + ' . $invoiceLevelData->poi_gst_amt / 2;
        } else {
            $output .=  $invoiceLevelData->poi_gst_amt;
        }

        $output .= '</td>

                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">TOTAL:</th>
                    <th style="text-align:left;padding: 5px;">' . $invoiceLevelData->poi_total . '</th>
                </tr>
            </table>
                ';

        $output .= '
        <table border="1" cellpadding="4" cellspacing="0" style="width:100%">
                <tr >

                    <td  class="border bot-bot" style="text-align:left; border-bottom:none; padding: 5px;font-size:12px; width:33%; height:40px;"></td>
                    <td  class="border" style="text-align:left; padding: 5px ;  border-bottom:none;font-size:12px; width:33%"></td>
                    <td  class="border" style="text-align:left; padding: 5px;  border-bottom:none;font-size:12px; width:33%"></td>
                </tr>
                <tr >

                    <td  class="border " style="text-align:center;border-top:none; padding: 5px;font-size:12px; width:33%; height:40px;">
                        ' . $comp_name . '<br/>
                    </td>
                    <td  class="border" style="text-align:center; padding: 5px ; border-top:none;font-size:12px; width:33%">
                        
                        CREATED BY <br/>' . $invoiceLevelData->userFirstName . '
                       
                                               
                    </td>
                    <td  class="border" style="text-align:center; padding: 5px; border-top:none;font-size:12px; width:33%">
                       
                        APPROVED BY <br/>' . $invoiceLevelData->approvedByName . ' 
                                               
                    </td>
                </tr>
                </table>
                       <table class="tbl-btm border" >
               
                 
               <tr>
                <th class="text-left">TERMS & CONDITIONS</th>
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
        // print_r($quotationLevelData);
        // get Item level data
        $quotItemLevelData = $POPrintModal->getQuotItemLevelData($quotId);
        // print_r($quotItemLevelData);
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
       
             <table class="table" cellpadding="0" cellspacing="0" >';
        if ($quotationLevelData->qoui_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '
                <tr >
                    <th colspan="3" class="text-center">
                        <h4 class="header" style="margin:0px; font-size:15px; padding:0px;">' . $quotationLevelData->compName . ' </h4>
                    </th>
                </tr>
                <tr >
                    <th colspan="3" class="text-center" style="font-size:12px; margin:0px; padding:0px;">' . $quotationLevelData->compAdd . ' ' . $quotationLevelData->compTown . ' ' . $quotationLevelData->compPin . '- (INDIA)</th>
                </tr>
                <tr  class="text-center mp-0">
                    <th class="text-center mp-0"style="padding:5px;" > GSTIN: ' . $quotationLevelData->compGst . '</th>
                    <th class="text-center mp-0"style="padding:5px;" >E-mail : ' . $quotationLevelData->compEmail . ' </th>
                    <th class="text-center mp-0" style="padding:5px;">MOBILE NO :' . $quotationLevelData->compContact . '  </th>
                </tr>';
        }
        $output .= '
                <tr>
                    <td colspan="3" class="text-center">
                        <h3>QUOTATION</h3>
                    </td>
                </tr>
            </table>

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <th colspan="3" class="bor-bot" style="text-align:left; padding: 5px; ">QUOTATION TO:</th>
                     <th style="text-align:right; padding: 5px; width:20%">QUOTATION NO:</th>
                     <td style="padding: 5px; width:20%">' . $quotationLevelData->qoui_quot_no . '</td>
                </tr>
                <tr>
                    <td colspan="3" rowspan="5" class="bor-top" style="text-align:left; padding: 5px;">
                    <b>' . $quotationLevelData->suppName . '</b><br/>
                    ' . $quotationLevelData->tlc_address . '<br/>
                    ' . $quotationLevelData->tll_gstin . '<br/>
                    ' . $quotationLevelData->tlc_con_person . ' -
                    ' . $quotationLevelData->tlc_phone . '<br/>
                    ' . $quotationLevelData->tlc_email . '<br/>
                    </td>
                    <th style="text-align:right; padding: 5px;">QUOTATION DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($quotationLevelData->qoui_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">SALES PERSON/AGENT:</th>
                    <td style="padding: 5px;">' . $quotationLevelData->agentName . '</td>
                </tr>
            </table>
            
            <table class="table">
                <tr>
                   
                    <td style="padding: 5px; width:25%; " class="text-left border"><b>CREATED BY:</b> ' . $quotationLevelData->userFirstName . '</td>
                    <td style="padding: 5px; width:25%; " class="text-left border"><b>TRANSPORT - :</b> ';
        if ($quotationLevelData->qoui_trans_on == 1) {
            $output .= 'On Customer';
        } else {
            $output .= 'On Us';
        }
        $output .= '</td>
                    <td style="padding: 5px; width:25%; " class="text-left border"><b>TRANSPORTER:</b> ' . $quotationLevelData->trans_comp_name . '</td>

                     <td class="text-left border" style="width:25%; height:10px;padding:5px;"><b>MODE OF TRANSPORT:</b> ';
        if ($quotationLevelData->qoui_trans_mode == 1) {
            $output .= 'By Road';
        } elseif ($quotationLevelData->qoui_trans_mode == 2) {
            $output .= 'By Train';
        } elseif ($quotationLevelData->qoui_trans_mode == 3) {
            $output .= 'By Sea';
        } elseif ($quotationLevelData->qoui_trans_mode == 4) {
            $output .= 'By Air';
        } else {
            $output .= ' - ';
        }
        $output .= ' </td>
                </tr>
                <tr>
                   
                    <td style="padding: 5px;" colspan="4" class="text-left border"><b>REMARKS :</b>' . $quotationLevelData->qoui_remark . '</td>
                </tr>
                
            </table>

            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> <b>FABRIC DETAILS</b></h5>

                    <tr class=" m-0" >
                        <th class="text-center border">SR. NO.</th>
                        <th class="text-center border">ITEM DESCRIPTION </th>
                        <th class="text-center border">IMAGE </th>
                        <th class="text-center border">WEAVE</th>
                        <th class="text-center border">HSN CODE</th>
                        <th class="text-center border">COLOR</th>
                        <th class="text-center border">PATTERN </th>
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
            $defaultImage = commonAttribute['logoFile'];
            $imagePath = 'app-assets/uploads/itemImgs/' . $item->item_img;

            $imagePath = ($item->item_img) ? $imagePath : $defaultImage; // Example: "app-assets/uploads/itemImgsimages/item1.jpg"
            $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $this->addLeadingZero($item) . '/' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width .  '</td>
                        <td class="text-center border">
                             <img src="' . $imagePath . '" alt="Item Image" width="50" height="50">
                        </td>
                        <td class="text-center border">' . $item->item_waving . '</td>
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
                     <th colspan="3" class="bor-bot" style="text-align:left; padding: 5px; "></th>
                     <th style="text-align:right; padding: 5px; width:20%">ITEM TOTAL:</th>
                     <td style="padding: 5px; width:20%">' . $quotationLevelData->qoui_item_total .  '</td>
                </tr>
                <tr>
                    <th colspan="3" rowspan="7" class="bor-top" style="text-align:left; padding: 5px; text-transform:uppercase;">
                          Amount In Word:- ' . $this->numberToWords($quotationLevelData->qoui_total) . ' rupees only.<br/><br/><br/>
                    </th>
                    <th style="text-align:right; padding: 5px;">DISCOUNT: </th>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_discount_amt . ' (' . $quotationLevelData->qoui_discount_per . '%) </td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">NET AMOUNT:</th>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_net_total . '</td>
                </tr>
                
                <tr>
                    <th style="text-align:right; padding: 5px;">FREIGHT:</th>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_frieght . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">ADDITIONAL:</th>
                    <td style="padding: 5px;">' . $quotationLevelData->qoui_additional . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">';
        if ($quotationLevelData->compState === $quotationLevelData->supStateCode) {
            $output .= 'CGST (' . $quotationLevelData->qoui_gst_per / 2 .  '%) +  SGST(' . $quotationLevelData->qoui_gst_per / 2 . '%): ';
        } else {
            $output .= 'IGST (' . $quotationLevelData->qoui_gst_per .  '%):';
        }

        $output .= '</th>
                    <td style="padding: 5px;">';
        if ($quotationLevelData->compState === $quotationLevelData->supStateCode) {
            $output .=  $quotationLevelData->qoui_gst_amt / 2 . ' + ' . $quotationLevelData->qoui_gst_amt / 2;
        } else {
            $output .=  $quotationLevelData->qoui_gst_amt;
        }

        $output .= '</td>

                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">TOTAL:</th>
                    <th style="padding: 5px;text-align:left;">' . $quotationLevelData->qoui_total . '</th>
                </tr>
            </table>
            ';
        // return the Output HTML 
        return $output;
    }
    // ========================= proformaPrint Print ======================================
    function proformaPrint()
    {
        $profId = $this->request->getGetPost('profId');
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
       
            <table style="width:100%; border: 1px solid black; font-size:12px;">';
        if ($proformaLevelData->profo_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '
                <tr >
                    <th colspan="3" class="text-center">
                        <h4 class="header" style="margin:0px; font-size:15px; padding:0px;">' . $proformaLevelData->compName . ' </h4>
                    </th>
                </tr>
                <tr >
                    <th colspan="3" class="text-center" style="font-size:12px; margin:0px; padding:0px;">' . $proformaLevelData->compAdd . ' ' . $proformaLevelData->compTown . ' ' . $proformaLevelData->compPin . '- (INDIA)</th>
                </tr>
                <tr  class="text-center mp-0">
                    <th class="text-center mp-0"style="padding:5px;" > GSTIN: ' . $proformaLevelData->compGst . '</th>
                    <th class="text-center mp-0"style="padding:5px;" >E-mail : ' . $proformaLevelData->compEmail . ' </th>
                    <th class="text-center mp-0" style="padding:5px;">MOBILE NO :' . $proformaLevelData->compContact . '  </th>
                </tr>';
        }
        $output .= '
                 <tr>
                    <td colspan="3" class="m-0" style="text-align:center">
                        <h4 class="m-0" style="text-align:center;">PROFORMA INVOICE</h4>
                    </td>
                </tr>
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr>
                     <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; ">PROFORMA TO:</th>
                     <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; ">DELIVERY TO:</th>
                     <th style="text-align:right; padding: 5px; width:20%">PROFORMA NO:</th>
                     <td style="padding: 5px; width:20%">' . $proformaLevelData->profo_no . '</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="7" class="bor-top" style="text-align:left; padding: 5px;">
                        <b>' . $proformaLevelData->suppName . '</b><br/>
                        ' . $proformaLevelData->tlc_address . '<br/>
                        ' . $proformaLevelData->tll_gstin . '<br/>
                        ' . $proformaLevelData->tlc_con_person . ' -                        ' . $proformaLevelData->tlc_phone . '<br/>
                        ' . $proformaLevelData->tlc_email . '<br/>
                    </td>
                     <td colspan="2" rowspan="7" class="bor-top" style="text-align:left; padding: 5px;">
                        <b>' . $proformaLevelData->del_supp . '</b><br/>
                        ' . $proformaLevelData->del_add . '<br/>
                        ' . $proformaLevelData->del_gst . '<br/>
                        ' . $proformaLevelData->del_cont_per . ' -
                        ' . $proformaLevelData->tlc_phone . '<br/>
                        ' . $proformaLevelData->del_email . '<br/>
                    </td>
                    <th style="text-align:right; padding: 5px;">PROFORMA DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($proformaLevelData->profo_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">QUOTATION NO:</th>
                    <td style="padding: 5px;">' . $proformaLevelData->qoui_quot_no . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">QUOTATION DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($proformaLevelData->qoui_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">SALES PERSON/AGENT:</th>
                    <td style="padding: 5px;">' . $proformaLevelData->agentName . '</td>
                </tr>
                
            </table>

             <table class="table">

             <tr>
                    <td class="text-left border" style="width:30%; height:10px;padding:5px;"><b>CREATED BY:</b> ' . $proformaLevelData->userFirstName . ' </td>
                    <td class="text-left border" style="width:30%; height:10px;padding:5px;"><b>PAY TERM:</b>   
                            ';
        if ($proformaLevelData->profo_pay_term == 1) {
            $output .= 'Cash';
        } else {
            $output .= 'Credit for ' . $proformaLevelData->profo_term_days . ' days';
        }
        $output .= '
                       </td>

                       <td class="text-left border" style="width:40%; height:10px;padding:5px;"><b>LOCATION:</b> '  . $proformaLevelData->compTown . ' </td>
                    
                </tr>

                <tr>
                    <td class="text-left border" style="width:30%; height:10px;padding:5px;"><b>TRANSPORTER:</b> '  . $proformaLevelData->trans_comp_name . ' </td>
                    <td class="text-left border" style="width:30%; height:10px;padding:5px;"><b>TRANSPORT -</b>   
                    ';
        if ($proformaLevelData->profo_trans_by == 1) {
            $output .= 'On Buyer';
        } else {
            $output .= 'On Us';
        }
        $output .= '
                    </td>
                    <td class="text-left border" style="width:40%; height:10px;padding:5px;"><b> MODE OF TRANSPORT:</b> ';
        if ($proformaLevelData->profo_trans_mode == 1) {
            $output .= 'By Road';
        } elseif ($proformaLevelData->profo_trans_mode == 2) {
            $output .= 'By Train';
        } elseif ($proformaLevelData->profo_trans_mode == 3) {
            $output .= 'By Sea';
        } elseif ($proformaLevelData->profo_trans_mode == 4) {
            $output .= 'By Air';
        } else {
            $output .= ' - ';
        }
        $output .= ' </td>
                </tr>
                
                <tr>
                   
                    <td class="text-left " style="height:10px; padding:5px;"><b>REMARKS : </b>' .$proformaLevelData->profo_remark. '    </td>
                </tr>
            
                
            </table>


            <table class="table m-0">
                <h5 class=" width-100 text-center m-0  border"> FABRIC DETAILS</h5>

                    <tr class=" m-0" >
                        <th class="text-center border">SR. NO.</th>
                        <th class="text-center border">ITEM DESCRIPTION</th>
                        <th style="text-align: center; border: 1px solid black;" >IMAGE</th>
                        <th class="text-center border">WEAVE</th>
                        <th class="text-center border">COLOR</th>
                        <th class="text-center border">PATTERN</th>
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
            $defaultImage = commonAttribute['logoFile'];
            $imagePath = 'app-assets/uploads/itemImgs/' . $item->item_img;

            $imagePath = ($item->item_img) ? $imagePath : $defaultImage; // Example: "app-assets/uploads/itemImgsimages/item1.jpg"
            $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . $this->addLeadingZero($item) . '/' . $item->item_name . '/' . $item->item_count . '/' . $item->item_construction . '/' . $item->item_width .  '</td>
                        <td class="text-center border">
                             <img src="' . $imagePath . '" alt="Item Image" width="50" height="50">
                        </td>
                        <td class="text-center border">' . $item->item_waving . '</td>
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
                     <th colspan="3" class="bor-bot" style="text-align:left; padding: 5px; "> </th>
                     <th style="text-align:right; padding: 5px; width:20%">ITEM TOTAL:</th>
                     <td style="padding: 5px; width:20%">' . $proformaLevelData->profo_item_total .  '</td>
                </tr>
                <tr>
                    <th colspan="3" rowspan="8" class="bor-top" style="text-align:left; padding: 5px;text-transform:uppercase;">
                        Amount In Word:-  ' . $this->numberToWords($proformaLevelData->profo_total) . ' rupees only.<br/><br/>
                    </th>
                    <th style="text-align:right; padding: 5px;">DISCOUNT: </th>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_discount_amt . ' (' . $proformaLevelData->profo_discount_per . '%) </td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">NET AMOUNT:</th>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_net_total . '</td>
                </tr>
                
                <tr>
                    <th style="text-align:right; padding: 5px;">FREIGHT:</th>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_frieght . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">ADDITIONAL:</th>
                    <td style="padding: 5px;">' . $proformaLevelData->profo_additional . '</td>
                </tr>
                ';

        if (($proformaLevelData->compState ?? '') === ($proformaLevelData->supStateCode ?? '')) {
            $output .= '
        <tr>
            <th style="text-align:right;">CGST(' . (($proformaLevelData->profo_gst_per ?? 0) / 2) . '%)</th>
            <td>' . (($proformaLevelData->profo_gst_amt ?? 0) / 2) . '</td>
        </tr>
        <tr>
            <th style="text-align:right;">SGST(' . (($proformaLevelData->profo_gst_per ?? 0) / 2) . '%)</th>
            <td>' . (($proformaLevelData->profo_gst_amt ?? 0) / 2) . '</td>
        </tr>';
        } else {
            $output .= '
        <tr>
            <th style="text-align:right;">IGST(' . ($proformaLevelData->profo_gst_per ?? '0') . '%)</th>
            <td>' . ($proformaLevelData->profo_gst_amt ?? '0') . '</td>
        </tr>';
        }

        $output .= '
                <tr>
                    <th style="text-align:right; padding: 5px;">TOTAL:</th>
                    <th style="padding: 5px;text-align:left;">' . $proformaLevelData->profo_total . '</th>
                </tr>
            </table>
        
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
        $userData = $this->checkUserValidity();
        // print_r($userData->userFirstName);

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
                        <h3 class="header">FABRIC DELIVERY CHALLAN</h3>
                    </td>
                </tr>
            </table>
            
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
                <tr>
                     <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33% "> DETAILS OF RECEIVER(BILLED TO):</th>
                     <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33%"> DETAILS OF CONSIGNEE(SHIPPED TO):</th>
                     <th style="text-align:right; padding: 5px; width:17%;">DC No:</th>
                     <td style="padding: 5px; width:17%;">' . $deleveryChallanlData->dci_challan_no . '</td>
                </tr>
                <tr>
                    <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                    <b>' . $deleveryChallanlData->suppName . '</b><br/>
                    ' . $deleveryChallanlData->tlc_address . '<br/>
                    ' . $deleveryChallanlData->tll_gstin . '<br/>
                    ' . $deleveryChallanlData->tlc_con_person . ' -
                        ' . $deleveryChallanlData->tlc_phone . '<br/>
                        ' . $deleveryChallanlData->tlc_email . '<br/>
                    </td>
                    <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
                          <b>' . $deleveryChallanlData->suppName . '</b><br/>
                          ' . $deleveryChallanlData->tlc_address . '<br/>
                          ' . $deleveryChallanlData->tll_gstin . '<br/>
                          ' . $deleveryChallanlData->tlc_con_person . ' -
                        ' . $deleveryChallanlData->tlc_phone . '<br/>
                        ' . $deleveryChallanlData->tlc_email . '<br/>
                    </td>

                    <th style="text-align:right; padding: 5px;">DC DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($deleveryChallanlData->dci_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">PI NO:</th>
                    <td style="padding: 5px;">' . $deleveryChallanlData->profo_no . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">PI DATE:</th>
                    <td style="padding: 5px;">' . $this->formatDate($deleveryChallanlData->profo_date) . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">TRANSPORTER:  </th>
                    <td style="padding: 5px;">' . $deleveryChallanlData->trans_comp_name . '</td>
                </tr>
                <tr>
                    <th style="text-align:right; padding: 5px;">VEHICAL NO: </th>
                    <td style="padding: 5px;">' . $deleveryChallanlData->dci_vehicle_no . '</td>
                </tr>
                
            </table>
            
            <table class="table m-0" border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
                <h5 class=" width-100 text-center m-0  border" style="width: 100%; border: 1px solid black; text-align:center; margin: 0px;"> FABRIC DETAILS</h5>

                    <tr class=" m-0" >
                        <th class="text-center border">SR. NO.</th>
                        <th class="text-center border">BALE NO</th>
                        <th class="text-center border">PIECE NO</th>
                        <th class="text-center border">DESIGN NO</th>
                        <th class="text-center border">FOLD LENGTH</th>
                        <th class="text-center border">SHADE NO</th>
                        <th class="text-center border">FINISH METER</th>
                        <th class="text-center border">REMARK</th>
                    </tr>
                ';

        // Loop to dynamically add item data
        $cnt = 0;
        $totalHeight = 220;
        $trHeight = 20;
        $remainingHeight = $totalHeight;
        $totalMtr = 0;
        $totalBale = 0;
        $baleNumbers = [];
        $previousBaleNo = null;
        $totalBale = 0;
        $hasValidBale = false; // Flag to check if any valid bale number exists

        foreach ($deleveryChallanlRollData as $item) {
            $currentBaleNo = trim($item->dcr_bale_no); // Trim to handle empty strings

            // Ignore null, zero, or empty values
            if ($currentBaleNo === null || $currentBaleNo == 0 || $currentBaleNo === "") {
                continue;
            }

            $hasValidBale = true; // At least one valid bale number exists

            // If the bale number is different from the previous, count it
            if ($currentBaleNo !== $previousBaleNo) {
                $totalBale++;
                $previousBaleNo = $currentBaleNo;
            }
        }

        // If no valid bale number was found, ensure totalBale is 0
        if (!$hasValidBale) {
            $totalBale = 0;
        }
        foreach ($deleveryChallanlRollData as $item) {
            $totalMtr += $item->rollQty;

            $output .= '
                    <tr class="">
                        <td class="text-center border">' . ++$cnt . '</td>
                        <td class="text-center border">' . (!empty($item->dcr_bale_no) ? $item->dcr_bale_no : '-') . '</td>
                        <td class="text-center border">' . (!empty($item->rollNo) ? $item->rollNo : '-')  . '</td>
                        <td class="text-center border">' . (!empty($this->designNo($item->item_id)) ? $this->designNo($item->item_id) : '-') . '</td>
                        <td class="text-center border">' . (!empty($item->roll_fold_len) ? $item->roll_fold_len : '-') . '</td>
                        <td class="text-center border">' . (!empty($item->item_color) ? $item->item_color : '-') . '</td>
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
                        <th colspan="6" style="height:px;font-size:14px; border: 1px solid black;">TOTAL METER </th>
                        <th  style="height:px; font-size:14px; border: 1px solid black; text-align: center;">' . $totalMtr . ' </th>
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
                     <td colspan="2" class="bor-bot" style="text-align:left;width:33%; padding: 5px; ">
                         <b>TOTAL BALE:</b> ' . $totalBale . ' 
                     </td>
                     <td colspan="2" class="bor-bot" style="text-align:left;width:33%; padding: 5px; ">
                        <b>ROLL/PCS:</b>  ' . $cnt . ' 
                    </td>
                     <td colspan="2" class="bor-bot" style="text-align:left; width:33%;padding: 5px; ">
                        <b>TOTAL MTR:</b> ' . $totalMtr . ' MTRs
                     </td>
                </tr>
            </table>
            
                        
            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px;">
                <tr >
                     <td colspan="2" class="border" style="  width:25%; border-bottom: none; height:70px;"></td>
                     <td colspan="2" class="border" style="  width:25%;border-bottom: none;"></td>
                     <td colspan="2" class="border" style=" width:25%;border-bottom: none;"></td>
                     <td colspan="2" class="border" style=" width:25%;border-bottom: none;"></td>
                </tr>
                <tr>
                     <td colspan="2" class="border text-center" style="width:25%; text-align:center;border-top: none; "> PREPARED BY :' . $deleveryChallanlData->userName . '</td>
                     <td colspan="2" class="border text-center" style="width:25%; text-align:center;border-top: none;"> CHECKED BY :' . $userData->userFirstName . '</td>
                     <td colspan="2" class="border text-center" style="width:25%; text-align:center;border-top: none;"> AUTHORISED SIGNATURE</td>
                     <td colspan="2" class="border text-center" style="width:25%; text-align:center;border-top: none;"> RECEIVERS SIGNATURE</td>
                </tr>
                
            </table>
            
        
            ';

        // return the Oupt HTML 
        return $output;
    }
    // ========================= Print Proforma as DC Slip ======================================
    function printProformaAsDcSlipPrint()
    {
        $profId = $this->request->getGetPost('profId');
        //   print_r($profId);
        echo $output = $this->printProformaAsDcSlipPrintHtml($profId);
        // print_r($output);
    }
    function printProformaAsDcSlipPrintHtml($profId)
    {
        $POPrintModal = new POPrintModal();
        $proformaLevelData = $POPrintModal->getProforInvoiceLevelData($profId);
        $rollData = $POPrintModal->proformaRollLevelData($profId);

        // Get Roll Data
        $SalesModal = new SalesModal();
        // $rollData = $SalesModal->proformaRollLevelData($profId);

        $output = '';
        // CSS Styles with watermark
        $output .= '
        <style>
            body {
            font-family: Arial, sans-serif;                 
            margin: 0px;
            padding: 0px;
            position: relative;
            }
            .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            color: rgba(255, 0, 0, 0.1);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
            user-select: none;
            }
            .table {
            width: 100%;
            border: 1px solid black;
            border-collapse: collapse;
            font-size: 12px;
            margin: 0px;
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
            .width-33{
            width: 33%;
            }   
            .width-100{
            width: 100%;
            } 
            .m-0{
            margin: 0px;
            padding: 0px;
            }  
            .bor-bot{
            border-bottom: none;
            }
            .bor-top{
            border-top: none;
            }
            .pre-dc-header {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            border: 2px solid #dc3545;
            margin-bottom: 10px;
            }
        </style>';

        // Add watermark
        $output .= '<div class="watermark">PRE DC RECEIPT<br/>INTERNAL USE ONLY</div>';

        // Header indicating this is a pre-DC receipt
        $output .= '
        <div class="pre-dc-header">
            <h3 style="color: #dc3545; margin: 0;">PRE DELIVERY CHALLAN RECEIPT</h3>
            <p style="margin: 5px 0; color: #6c757d;">FOR INTERNAL USE ONLY - NOT FOR CUSTOMER</p>
        </div>';

        $output .= '
        <table class="table" style="width: 100%; border: 1px solid black; text-align:center; margin: 0px; padding: 0px;">
            <tr>
            <td colspan="3" class="text-center">
                <h3 class="header">FABRIC DELIVERY PREPARATION SLIP</h3>
            </td>
            </tr>
        </table>
        
        <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin: 0px; padding: 0px;">
            <tr>
            <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33%">CUSTOMER DETAILS:</th>
            <th colspan="2" class="bor-bot" style="text-align:left; padding: 5px; width:33%">DELIVERY DETAILS:</th>
            <th style="text-align:right; padding: 5px; width:17%;">PROFORMA NO:</th>
            <td style="padding: 5px; width:17%;">' . $proformaLevelData->profo_no . '</td>
            </tr>
            <tr>
            <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
            <b>' . $proformaLevelData->suppName . '</b><br/>
            Agent: ' . ($proformaLevelData->agentName ?: 'N/A') . '<br/>
            Contact: ' . ($proformaLevelData->compContact ?: 'N/A') . '<br/>
            Email: ' . ($proformaLevelData->compEmail ?: 'N/A') . '<br/>
            </td>
            <td colspan="2" rowspan="5" class="bor-top" style="text-align:left; padding: 5px; width:33%">
            <b>Same as Customer</b><br/>
            <br/>
            <br/>
            <br/>
            </td>
            <th style="text-align:right; padding: 5px;">PROFORMA DATE:</th>
            <td style="padding: 5px;">' . $this->formatDate($proformaLevelData->profo_date) . '</td>
            </tr>
            <tr>
            <th style="text-align:right; padding: 5px;">PREPARED DATE:</th>
            <td style="padding: 5px;">' . date('Y-m-d') . '</td>
            </tr>
            <tr>
            <th style="text-align:right; padding: 5px;">TRANSPORTER:</th>
            <td style="padding: 5px;">' . ($proformaLevelData->trans_comp_name ?: 'TBD') . '</td>
            </tr>
            <tr>
            <th style="text-align:right; padding: 5px;">VEHICLE NO:</th>
            <td style="padding: 5px;">TBD</td>
            </tr>
            <tr>
            <th style="text-align:right; padding: 5px;">STATUS:</th>
            <td style="padding: 5px; color: #dc3545; font-weight: bold;">PREPARATION STAGE</td>
            </tr>
        </table>
        
        <table class="table m-0" border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin: 0px; padding: 0px;">
            <thead>
            <tr>
                <th class="text-center border">SR. NO.</th>
                <th class="text-center border">ITEM</th>
                <th class="text-center border">ROLL NO</th>
                <th class="text-center border">QUANTITY</th>
                <th class="text-center border">UNIT</th>
                <th class="text-center border">LOCATION</th>
                <th class="text-center border">FOLD</th>
                <th class="text-center border">SHED</th>
                <th class="text-center border">REMARK</th>
            </tr>
            </thead>
            <tbody>';
        // Loop to dynamically add item data (PRE DC: bale number will be absent)
        $cnt = 0;
        $totalHeight = 220;
        $trHeight = 20;
        $remainingHeight = $totalHeight;
        $totalMtr = 0;

        foreach ($rollData as $item) {
            $totalMtr += $item->roll_qty;

            $output .= '
            <tr>
            <td class="text-center border">' . ++$cnt . '</td>
            <td class="text-center border">' . (!empty($this->designNo($item->roll_mat_id)) ? $this->designNo($item->roll_mat_id) : '-') . '</td>
            <td class="text-center border">' . (!empty($item->roll_no) ? $item->roll_no : '-') . '</td>
            <td class="text-center border">' . (!empty($item->roll_qty) ? $item->roll_qty : '-') . '</td>
            <td class="text-center border">' . (!empty($item->uni_name) ? $item->uni_name : '-') . '</td>
            <td class="text-center border">' . (!empty($item->roll_location) ? $item->roll_location : '-') . '</td>
            <td class="text-center border">' . (!empty($item->roll_fold_len) ? $item->roll_fold_len : '-') . '</td>
            <td class="text-center border">' . (!empty($item->item_color) ? $item->item_color : '-') . '</td>
            <td class="text-center border">' . (!empty($item->roll_remark) ? $item->roll_remark : '-') . '</td>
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
            <th colspan="3" style="height:px;font-size:14px; border: 1px solid black;">TOTAL </th>
            <th style="height:px; font-size:14px; border: 1px solid black; text-align: center;">' . $totalMtr . ' </th>
            <td colspan="5" style="height:px; border: 1px solid black; text-align: center;">  </td>
            </tr>
            <tr>
            <td colspan="9" style="height:' . $remainingHeight . 'px; border"></td>
            </tr>';
        }

        $output .= '
            </tbody>
            </table>

            <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin :0px; paddong:0px;">
            <tr>
            <td colspan="2" class="bor-bot" style="text-align:left;width:33%; padding: 5px;">
            <b>TOTAL BALE:</b> - 
            </td>
            <td colspan="2" class="bor-bot" style="text-align:left;width:33%; padding: 5px;">
            <b>ROLL/PCS:</b> ' . $cnt . ' 
            </td>
            <td colspan="2" class="bor-bot" style="text-align:left; width:33%;padding: 5px;">
            <b>TOTAL MTR:</b> ' . $totalMtr . ' MTRs
            </td>
            </tr>
            </table>
        
        <table border="1" cellpadding="4" cellspacing="0" style="width:100%; font-size:12px; margin-top: 10px;">
        <tr>
            <td colspan="4" class="border text-center" style="padding: 10px; background-color: #fff3cd; border: 2px solid #ffc107;">
            <h4 style="margin: 0; color: #856404;">PREPARATION CHECKLIST</h4>
            </td>
        </tr>
        <tr>
            <td class="border" style="width:25%; padding: 10px;">
            <b>PREPARED BY:</b><br/>
            Name: _______________<br/>
            Sign: _______________<br/>
            Date: _______________
            </td>
            <td class="border" style="width:25%; padding: 10px;">
            <b>VERIFIED BY:</b><br/>
            Name: _______________<br/>
            Sign: _______________<br/>
            Date: _______________
            </td>
            <td class="border" style="width:25%; padding: 10px;">
            <b>QUALITY CHECK:</b><br/>
            Name: _______________<br/>
            Sign: _______________<br/>
            Date: _______________
            </td>
            <td class="border" style="width:25%; padding: 10px;">
            <b>FINAL APPROVAL:</b><br/>
            Name: _______________<br/>
            Sign: _______________<br/>
            Date: _______________
            </td>
        </tr>
        </table>
        
        <div style="margin-top: 15px; padding: 10px; border: 2px solid #dc3545; background-color: #f8d7da;">
        <h4 style="color: #721c24; margin: 0 0 10px 0;">IMPORTANT NOTES:</h4>
        <ul style="margin: 0; color: #721c24;">
            <li>This is an internal preparation slip and NOT the final delivery challan</li>
            <li>All items must be physically verified before marking as READY</li>
            <li>Quality check is mandatory for all items</li>
            <li>Final delivery challan will be generated after all approvals</li>
            <li>Any discrepancies must be reported immediately</li>
        </ul>
        </div>';

        return $output;
    }
    // ========================= Sales Order Print ======================================
    function salesOrderPrint()
    {
        $profId = $this->request->getGetPost('profId');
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
                            <h3 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '-PACKING LIST</h3>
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

    // ****************PACKING LIST **************************************

    function printPackingList()
    {
        $Id = $this->request->getGetPost('Id');
        $output = $this->printPackingListSticker($Id);
    }

    function printPackingListSticker($Id)
    {
        $POPrintModal = new POPrintModal();
        $deleveryChallanlData = $POPrintModal->getDeleveryChallanlData($Id);
        // print_r($deleveryChallanlData);
        $id = $deleveryChallanlData->dci_id;
        $getSalesData = $POPrintModal->getSalesData($id);

        // Check if $getSalesData is not empty before processing
        if (empty($getSalesData)) {
            $itemArray = [];
        } else {
            $tempArr = array_unique(array_column($getSalesData, 'dcr_bale_no')); // get Unique Bale No
            $itemArray = array_intersect_key($getSalesData, $tempArr); // get Array with Unique Bale No
        }
        $rollNoCounts = $this->countAllRollNos($getSalesData);
        $maxCount = $this->getMaxElement($rollNoCounts);
        $maxSpan = $maxCount + 4;

        $companyName = compName;
        $width = 100;
        $height = 50;
        $pageLayout = array($width, $height);
        $pdf = new PDFLIB('L', 'mm', 'A5', true, 'UTF-8', false); // Landscape mode
        $pdf->SetCreator($companyName);
        $pdf->SetAuthor($companyName);
        $pdf->SetTitle($companyName);
        $pdf->SetSubject($companyName);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 0);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->SetFont('courier', '', 9); // Using Courier font for typewriter-like appearance

        if (!empty($itemArray)) {
            // print_r($itemArray);
            $LSTN = 0;
            foreach ($itemArray as $item) {
                ++$LSTN;
                $itemId = $item->roll_mat_id;
                $baleNo = $item->dcr_bale_no;

                $pdf->AddPage('P', 'mm', 'A5'); // Landscape mode
                // $roll_Item = $this->addLeadingZero($ItemId);
                $html = '<div style="display: flex; justify-content: space-between; align-items: center; flex-direction: row;">';
                // $html .= '<div style="text-align:left; width: 30%;">';
                // $html .= '<img src="https://quickchart.io/qr?width=500&height=500&text=' . $ItemId . '" alt="" width="40" style="padding:0px;margin:0px;"></div>';
                $html .= '<div style="width: 100%;  font-family: Courier, monospace;padding:0px; margin:0px;">';
                $widthtd = '50%';
                $html .= '
                    <table style="width: 100%;  border-collapse: collapse; text-align: left;">
                        <tr >
                            <th colspan="5" style="border:1px solid black; font-size:18px; text-align: center; width: 100%;"><b>PACKING LIST</b> </th>                            
                        </tr>
                        <tr >
                            <th colspan="5 " style="border:1px solid black; font-size:18px; text-align: center; width: 100%;"><b>BALE NO : ' . (!empty($item->dcr_bale_no) ? $item->dcr_bale_no : '-') . '</b> </th>                            
                        </tr>
                        <tr>
                            <td rowspan="4"style=" width: 67%; border-left:1px solid black;"><b>TO:</b><br/>' . $deleveryChallanlData->suppName . '<br/>' . $deleveryChallanlData->tlc_address . '<br/>' . $deleveryChallanlData->tll_gstin . '<br/>' . $deleveryChallanlData->tlc_con_person . ' - ' . $deleveryChallanlData->tlc_phone . '<br/>' . $deleveryChallanlData->tlc_email . '</td>
                            <td style="width: 18%;height:25px;border:1px solid black;text-align:right;"><b>DC NO:</b> </td>
                            <td style="width: 15%;border:1px solid black;">' . (!empty($deleveryChallanlData->dci_challan_no) ? $deleveryChallanlData->dci_challan_no : '-') . '</td>
                        </tr>
                        <tr>
                            <td style="width: 18%;height:25px;border:1px solid black;text-align:right;"><b>PACKING LIST NO:</b> </td>
                            <td style="width: 15%;border:1px solid black;">' . $LSTN . ' </td>
                        </tr>
                        <tr>
                            <td style="width: 18%;height:25px;border:1px solid black;text-align:right;"><b>PI NO:</b> </td>
                            <td style="width: 15%;border:1px solid black;">' . (!empty($deleveryChallanlData->profo_no) ? $deleveryChallanlData->profo_no : '-') . ' </td>
                        </tr>
                        <tr>
                            <td style="width: 18%;border:1px solid black;text-align:right;"><b>DATE:</b></td>
                            <td style="width: 15%;border:1px solid black;">' . $item->roll_out_date . ' </td>
                        </tr>
                        
                    </table>
                    <table style="width: 100%; border:1px solid black; border-collapse: collapse; text-align: left;">
                        <tr>
                            <th style="width:17%;border:1px solid black;"><b>DESIGN NO</b> </th>
                            <th style="width:15%;border:1px solid black; "><b>ROLL NO</b></th>
                            <th style="width:17%;border:1px solid black; "><b>FOLD LENGTH</b> </th>
                            <th style="width:18%;border:1px solid black; "><b>SHADE </b></th>
                            <th style="width:18%;border:1px solid black; "><b>METER </b></th>
                            <th style="width:15%;border:1px solid black; "><b>NET WT</b> </th>
                        </tr>
                        ';
                $rn = 0;
                $mtr = 0;
                $nw = 0;
                foreach ($getSalesData as $rollData) {
                    if ($baleNo == $rollData->dcr_bale_no) {
                        $rn++;
                        $mtr += $rollData->roll_qty;
                        $nw += $rollData->roll_net_wt;
                        $html .= '
                        <tr>
                            <td style=" width:17%;border:1px solid black;">' . $this->addLeadingZero($rollData) . '</td>
                            <td style=" width:15%;border:1px solid black;">' . (!empty($rollData->roll_no) ? $rollData->roll_no : '-') . '</td>
                            <td style=" width:17%;border:1px solid black;">' . (!empty($rollData->roll_fold_len) ? $rollData->roll_fold_len : '-')  . '</td>
                            <td style=" width:18% ;border:1px solid black;">' . (!empty($rollData->item_color) ? $rollData->item_color : '-')   . '</td>
                            <td style=" width:18% ;border:1px solid black;">' . (!empty($rollData->roll_qty) ? $rollData->roll_qty : '-')   . '</td>
                            <td style=" width:15% ;border:1px solid black;">' . (!empty($rollData->roll_net_wt) ? $rollData->roll_net_wt : '-')   . '</td>
                        </tr>';
                    }
                }
                $html .= '
                        <tr>
                            <td style="width:17%"><b>TOTAL </b></td>
                            <td style=" width:15%;border:1px solid black; "><b>ROLES: ' . $rn . '</b></td>
                            <td style="width:17% ;border:1px solid black;"> </td>
                            <td style="width:18%;border:1px solid black; "><b>TOTAL </b></td>
                            <td style="width:18%;border:1px solid black; "><b>' . $mtr . '</b> </td>
                            <td style="width:15%;border:1px solid black; "><b>' . $nw . '</b> </td>
                        </tr>
                        <tr>
                            <td  style=" width:32%;border:1px solid black; "><b>PREPARED BY :</b> ' . $deleveryChallanlData->userName . '</td>
                            <td  style=" width:68%;border:1px solid black; "> </td>
                        </tr>
                    </table>';
                $html .= '</div></div>';
                $pdf->writeHTML($html, true, false, true, false, '');
            }
        } else {
            $pdf->AddPage('L', $pageLayout); // Landscape mode
            $html = 'No Data Found! Please check input values';
            $pdf->writeHTML($html, true, false, true, false, '');
        }
        $pdf->lastPage();
        $this->response->setHeader("Content-Type", "application/pdf");
        $pdf->Output('Print.pdf', 'I');
    }



    // ************************* Design No ************************************************
    private function designNo($number)
    {
        // Validate that the input is a number
        if (!is_numeric($number) || $number < 0) {
            return "Invalid input. Please enter a non-negative number.";
        }

        // Format the number with leading zeros to ensure it is 5 digits
        $formattedNumber = itemCodeDisplay($number);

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
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . (!empty($comp_add) ? $comp_add : compAdd) . '<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-center: left;"> GSTIN: ' . $comp_gstn . ' </td>
                    <td style="text-center: center;">E-mail : ' . commonAttribute['email'] . ' </td>
                    <td style="text-center: right;">MOBILE NO.' . commonAttribute['phone'] . '</td>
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
                    
        <span id="cmadd">' . $stockLevelData->tocompName . '</span><br>
        <span id="cmadd">' . $stockLevelData->tocompAdd . '</span><br>
        <span id="cmadd">' . $stockLevelData->toCompAuthper . '</span> -
                    <span id="cmadd">' . $stockLevelData->tocompContact . '</span><br>
                    <span id="cmadd">' . $stockLevelData->tocompEmail . '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($stockLevelData->til_date) . '</td>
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
        <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) .  '</td>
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
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . (!empty($comp_add) ? $comp_add : compAdd) . '<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-center: left;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-center: center;">E-mail : ' . commonAttribute['email'] . ' </td>
                    <td style="text-center: right;">MOBILE NO.' . commonAttribute['phone'] . '</td>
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
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($stockLevelData->ril_date) . '</td>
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
        <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) .  '</td>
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
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . (!empty($comp_add) ? $comp_add : compAdd) . '<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: center;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : ' . commonAttribute['email'] . ' </td>
                    <td style="text-align: center;">MOBILE NO.' . commonAttribute['phone'] . '</td>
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
                <span id="cmadd">' . $stockLevelData->compName . '</span><br>
                <span id="cmadd">' . $stockLevelData->compAdd . '</span><br>
                <span id="cmadd">' . $stockLevelData->compAuthPer . '</span> -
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
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($stockLevelData->ps_date) . '</td>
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
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . '</td>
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
        <table style="width:100%; ">';
        if ($purchaseLevelData->pri_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . $purchaseLevelData->compName .  '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . $purchaseLevelData->compAdd .  ' ' . $purchaseLevelData->compTown .  ' ' . $purchaseLevelData->compPin .  ' (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: center;"> GSTIN: ' . $purchaseLevelData->compGst .  '</td>
                    <td style="text-align: center;">E-mail : ' . $purchaseLevelData->compEmail .  ' </td>
                    <td style="text-align: center;">MOBILE NO. :' . $purchaseLevelData->compContact .  ' </td>
            </tr>';
        }
        $output .= '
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
                <span id="cmadd">' . $purchaseLevelData->compName . '</span><br>
                <span id="cmadd">' . $purchaseLevelData->compAdd . '</span><br>
                <span id="cmadd">' . $purchaseLevelData->compGst . '</span><br>
                <span id="cmadd">' . $purchaseLevelData->compAuthPer . '</span> -
                <span id="cmadd">' . $purchaseLevelData->compContact . '</span><br>
                <span id="cmadd">' . $purchaseLevelData->compEmail . '</span><br>
                </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$purchaseLevelData->compName .*/  '</span><br>
                    
        <span id="cmadd">' . $purchaseLevelData->leg_name . '</span><br>
        <span id="cmadd">' . $purchaseLevelData->tlc_address . ' ' . $purchaseLevelData->tlc_city . '</span><br>
        <span id="cmadd">' . $purchaseLevelData->tll_gstin . '</span><br>
        <span id="cmadd">' . $purchaseLevelData->tlc_con_person . '</span> -
        <span id="cmadd">' . $purchaseLevelData->tlc_phone . '</span><br>
        <span id="cmadd">' . $purchaseLevelData->tlc_email . '</span><br>
                    ';



        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($purchaseLevelData->pri_date) . '</td>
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
        <div style="text-align: center; border: 1px solid black;"> FABRIC DETAILS</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">SR. NO.</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">ITEM CODE</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">ROLL ID</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">FOLD LENGTH</th>
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">HSN CODE</th>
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
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_fold_len .  '</td>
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
                <span style="text-align: left;font-size: 15px;">Amount In Word:- ' . $this->numberToWords($purchaseLevelData->pri_total) . ' rupees only </span>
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
            <th class="tbl_th" style="border: 1px solid black;height:17px">Fright: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $purchaseLevelData->pri_frieght . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Additional: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $purchaseLevelData->pri_additional . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">GST :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">';
        if ($purchaseLevelData->compState === $purchaseLevelData->supStateCode) {
            $output .= $purchaseLevelData->pri_gst_per / 2 .  '%CGST +' . $purchaseLevelData->pri_gst_per / 2 . '%SGST   - ₹ ' . $purchaseLevelData->pri_gst_amt / 2 . ' + ' . $purchaseLevelData->pri_gst_amt / 2;
        } else {
            $output .= $purchaseLevelData->pri_gst_per .  '%IGST  - ₹ ' . $purchaseLevelData->pri_gst_amt;
        }

        $output .= '</td>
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
        //    print_r($salesLevelData);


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
        <table style="width:100%; ">';
        if ($salesLevelData->sri_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '
            <tr>
                <td colspan="3" style="text-align:center">
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . (!empty($comp_add) ? $comp_add : compAdd) . '<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: center;"> GSTIN: ' . $comp_gstn .  '</td>
                    <td style="text-align: center;">E-mail : ' . commonAttribute['email'] . ' </td>
                    <td style="text-align: center;">MOBILE NO.' . commonAttribute['phone'] . '</td>
            </tr>';
        }
        $output .= '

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

            <span id="cmadd">' . $salesLevelData->leg_name . '</span><br>
            <span id="cmadd">' . $salesLevelData->tlc_address . ' ' . $salesLevelData->tlc_city . '</span><br>
            <span id="cmadd">' . $salesLevelData->tll_gstin . '</span><br>
            <span id="cmadd">' . $salesLevelData->tlc_con_person . '</span> - <span id="cmadd">' . $salesLevelData->tlc_phone . '</span><br>
            <span id="cmadd">' . $salesLevelData->tlc_email . '</span><br>
            </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$salesLevelData->compName .*/  '</span><br>
        <span id="cmadd">' . $salesLevelData->compName . '</span><br>
        <span id="cmadd">' . $salesLevelData->compAdd . '</span><br>
        <span id="cmadd">' . $salesLevelData->compGst . '</span><br>
        <span id="cmadd">' . $salesLevelData->compAuthPer . '</span> -
            <span id="cmadd">' . $salesLevelData->compContact . '</span><br>
            <span id="cmadd">' . $salesLevelData->compEmail . '</span><br>
            ';

        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($salesLevelData->sri_date) . '</td>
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
                    <th style="text-align: center; border: 1px solid black;" rowspan="2">Fold Length</th>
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
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no .  '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_fold_len .  '</td>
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
            <td class="tbl_td" style="border: 1px solid black;width:14%">₹ ' . $salesLevelData->sri_item_total .  '</td>
        </tr>
        <tr>
            <td colspan="2" rowspan="8" style="font-size: 12px; padding-left:20px; text-align:left; border: none;">
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span></span><br />
                <span style="text-align: left;font-size: 15px;">Amount In Word:- ' . $this->numberToWords($salesLevelData->sri_total) . ' rupees only </span>
            </td>
        </tr>
        
        
        <tr>
            <th class="tbl_th" style="border: 1px solid black;">Discount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id="gst_amount"> ₹ ' . $salesLevelData->sri_discount_amt  . ' (' . $salesLevelData->sri_discount_per . '%) </td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Net Amount: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_net_total .  '</td>
        </tr>
        
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Fright: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_frieght . '</td>
        </tr>
        <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">Additional: </th>
            <td class="tbl_td" style="border: 1px solid black;" id=""> ₹ ' . $salesLevelData->sri_additional . '</td>
        </tr>';
        if ($salesLevelData->compState === $salesLevelData->supStateCode) {
            $gstPer =  $salesLevelData->sri_gst_per / 2;
            $gstAmt =  $salesLevelData->sri_gst_amt / 2;
            $output .= ' <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">CGST (' . $gstPer . '%) :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">' . $gstAmt . '</td>
        </tr>
         <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">SGST (' . $gstPer . '%) :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">' . $gstAmt;
        } else {
            $output .= ' <tr>
            <th class="tbl_th" style="border: 1px solid black;height:17px">IGST (' . $salesLevelData->sri_gst_per .  '%) :</th>
            <td class="tbl_td" style="border: 1px solid black;" id="">₹' . $salesLevelData->sri_gst_amt;
        }

        $output .= '</td>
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
        // print_r($processLevelData);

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
                    <h4 style="text-align:center;padding:0px;margin:0px;">' . commonAttribute['titleName'] . '</h4>
                </td>
            </tr>
            <tr style=" font-size:12px;  ">
                <td colspan="3" style="text-align:center">' . $processLevelData->compAdd . ' ' . $processLevelData->compTown . ' ' . $processLevelData->compPin . ' (INDIA)<br></td>
            </tr>
            <tr style="font-size:12px; text-align:center;">
                   <td style="text-align: center;"> GSTIN: ' . $processLevelData->compGst . '</td>
                    <td style="text-align: center;">E-mail : ' . commonAttribute['email'] . ' </td>
                    <td style="text-align: center;">MOBILE NO.' . commonAttribute['phone'] . '</td>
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
            <span id="cmadd">' . $processLevelData->compName . '</span><br>
            <span id="cmadd">' . $processLevelData->compAdd . '</span><br>
            <span id="cmadd">' . $processLevelData->compGst . '</span><br>
            <span id="cmadd">' . $processLevelData->compAuthPer . '</span> - <span id="cmadd">' . $processLevelData->compContact . '</span><br>
            <span id="cmadd">' . $processLevelData->compEmail . '</span><br>

                
            </td>';


        $output .= '<td rowspan="6" style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmpnm">' . /*$processLevelData->compName .*/  '</span><br>
        <span id="cmadd">' . $processLevelData->leg_name . '</span><br>
        <span id="cmadd">' . $processLevelData->tlc_address . ' ' . $processLevelData->tlc_city . '</span><br>
        <span id="cmadd">' . $processLevelData->tll_gstin . '</span><br>
        <span id="cmadd">' . $processLevelData->tlc_con_person . '</span> - <span id="cmadd">' . $processLevelData->tlc_phone . '</span><br>
                <span id="cmadd">' . $processLevelData->tlc_email . '</span><br>
            ';

        $output .= '</span><br>

        </td>';

        $output .= '        <tr>
                <th style="text-align:right; border: 1px solid black; padding: 5px;">Invoice Date</th>
                <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($processLevelData->poil_date) . '</td>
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
       

       
        <!-- <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; max-height: 480px;"> -->
        <table class="collapsedBorder" style="width:100%; font-size:12px; border: 1px solid black; border-collapse: collapse;">
        <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
            <thead>
                <tr style="text-align: center; height:24px;">
                    <th style="text-align: center; border: 1px solid black;" >SR. NO.</th>
                    <th style="text-align: center; border: 1px solid black;" >ITEM DESCRIPTION</th>
                    <th style="text-align: center; border: 1px solid black;" >IMAGE</th>
                    <th style="text-align: center; border: 1px solid black;" >WEAVE</th>
                    <th style="text-align: center; border: 1px solid black;" >ROLL ID</th>
                    <th style="text-align: center; border: 1px solid black;" >HSN CODE</th>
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
            $defaultImage = commonAttribute['logoFile'];
            $imagePath = 'app-assets/uploads/itemImgs/' . $item->item_img;

            $imagePath = ($item->item_img) ? $imagePath : $defaultImage; // Example: "app-assets/uploads/itemImgsimages/item1.jpg"
            $output .= '<tr style="height:' . $trHeight . 'px; border-collapse: collapse;">
            <td style="border: 1px solid black; text-align: center;">' . ++$cnt . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . '/ ' . $item->item_name . '/ ' . $item->item_count . '/ ' . $item->item_construction . '/ ' . $item->item_width . '</td>
            <td class="text-center border">
                             <img src="' . $imagePath . '" alt="Item Image" width="50" height="50">
                        </td>
            <td style="border: 1px solid black; text-align: center;">' . $item->item_waving . ' </td>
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
                            <td colspan="10" style="height:' . $remainingHeight . 'px; border: 1px solid black; width:100%;"></td>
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

    // ========================= process Grn Print Print ======================================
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
            ';
        if ($processGRN->pg_gst_per == 0) {
            $output .= '
                <tr>
                    <th colspan="3" class="text-center">
                        
                    </th>
                </tr>';
        } else {
            $output .= '            
                <tr>
                    <td colspan="3" style="text-align:center">
                        <h4 style="text-align:center;padding:0px;margin:0px;">' . $processGRN->compName . '</h4>
                    </td>
                </tr>
                <tr style=" font-size:12px;  ">
                    <td colspan="3" style="text-align:center">' . $processGRN->compAdd . ' ' . $processGRN->compTown . ' ' . $processGRN->compPin . ' (INDIA)<br></td>
                </tr>
                <tr style="font-size:12px; text-align:center;">
                       <td style="text-align: center;"> GSTIN:' . $processGRN->compGst . '</td>
                        <td style="text-align: center;">E-mail : ' . $processGRN->compEmail . '</td>
                        <td style="text-align: center;">MOBILE NO. : ' . $processGRN->compContact . ' </td>
                </tr>';
        }
        $output .= '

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
                        <span id="cmadd">' . $processGRN->tlc_address . '</span><br/>
                        <span id="cmadd">' . $processGRN->tll_gstin . '</span><br/>
                        <span id="cmadd">' . $processGRN->tlc_con_person . '- <span id="cmadd">' . $processGRN->tlc_phone . '</span><br/>
                        <span id="cmadd">' . $processGRN->tlc_email . '</span><br/>
                    </td>
                   ';

        // Conditional rendering of consignee details

        $output .= '<td rowspan="7"  style="padding: 5px; width: 33%; text-align:left; ">
        <span id="cmadd"> To :</span><br>
                        <span id="cmadd">' . $processGRN->compName . '</span><br/>
                        <span id="cmadd">' . $processGRN->compAdd . '</span><br/>
                        <span id="cmadd">' . $processGRN->compGst . '</span><br/>
                        <span id="cmadd">' . $processGRN->compAuthPer . '</span> -  <span id="cmadd">' . $processGRN->compContact . '</span><br/>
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
                    <td style="text-align: left; border: 1px solid black; padding: 5px;" id="podt">' . $this->formatDate($processGRN->pg_date) . '</td>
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
            <div style="text-align: center; border: 1px solid black;"> Fabric Details</div>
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
            <td style="border: 1px solid black; text-align: center;">' . $this->addLeadingZero($item) . ' - ' . $item->item_name . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_no . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_hsn . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_batch . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->uni_name . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_rate . '</td>
            <td style="border: 1px solid black; text-align: center;">' . $item->roll_qty * $item->roll_rate . '</td>
            </tr>';

            // if ($invoiceLevelData->compState == $invoiceLevelData->state_gst_code) {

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
                                    <span style="text-align: left;font-size: 15px;">Amount In Word:- ' . $this->numberToWords($processGRN->pg_total) . ' rupees only </span>
                                </td>
                            </tr>
                            
                            
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;text-align:right;">Discount: </th>
                                <td class="tbl_td" style="border: 1px solid black;text-align:left;" id=""> ₹ ' . $processGRN->pg_discount_amt . ' (' . $processGRN->pg_discount_per . '%) </td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;text-align:right;height:17px">Net Amount: </th>
                                <td class="tbl_td" style="border: 1px solid black;text-align:left;" id=""> ₹ ' . $processGRN->pg_net_total . '</td>
                            </tr>
                            
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black; text-align:right; height:17px">Freight: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id=""> ₹ ' . $processGRN->pg_frieght . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;text-align:right;height:17px">Additional: </th>
                                <td class="tbl_td" style="border: 1px solid black; text-align:left;" id=""> ₹ ' . $processGRN->pg_additional . '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;height:17px;text-align:right;">';
        if ($processGRN->compState === $processGRN->supStateCode) {
            $output .= 'CGST ' . $processGRN->pg_gst_per / 2 .  '% + SGST' . $processGRN->pg_gst_per / 2 . '% ';
        } else {
            $output .= 'IGST' . $processGRN->pg_gst_per .  '% ';
        }

        $output .= '</th>
                                 <td class="tbl_td" style="border: 1px solid black;text-align:left;" id="">';
        if ($processGRN->compState === $processGRN->supStateCode) {
            $output .=  $processGRN->pg_gst_amt / 2 . ' + ' . $processGRN->pg_gst_amt / 2;
        } else {
            $output .= $processGRN->pg_gst_amt;
        }

        $output .= '</td>
                            </tr>
                            <tr>
                                <th class="tbl_th" style="border: 1px solid black;text-align:right;">Total:</th>
                                <th class="tbl_td" style="border: 1px solid black;text-align:left;"> ₹ ' . $processGRN->pg_total . '</th>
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

    private function formatDate($date)
    {
        if (!empty($date) && $date !== "0000-00-00") {
            return date("d-m-Y", strtotime($date));
        }
        return null; // Return null if the date is empty or invalid
    }
}
