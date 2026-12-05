<?php

namespace App\Controllers\Transaction;

use App\Controllers\FunctionalController;
use App\Models\Transaction\TestReportLabModal;
use App\Models\Master\ReportMasterModal;
use App\Controllers\Transaction\PrintController;
use App\Libraries\PDFLIB;


class DocumentController extends FunctionalController
{


    public function  poMailHtml($poId)
    {
        $PrintContoller = new PrintController();
        $html = $PrintContoller->poPrintHtml($poId);
        $style = '
        <style>
            .tbl {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
            }
            .tbl-head {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
            }
            .tbl-btm {
                width: 100%;
                font-size: 12px;
                border: 1px solid black;
            }
            .tbl td, .tbl th {
                padding-right: 5px;
                border: 1px solid black;
            }
        
            .text-center {
                text-align: center;
            }
            .text-left {
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .cust-info {
                padding: 0px;
                border-bottom: 1px solid black;
            }
            .head {
                text-align: center;
                border: 1px solid black;
            }
            .trr {
                height: 24px;
            }
            .no-data {
                height: 200px;
                text-align: center;
                border: 1px solid black;
            }
            .remarks {
                text-align: left;
                font-size: 12px;
            }
            .terms {
                font-size: 12px;
            }
            .bord {
                border: 1px solid black;
            }
            .p-0{
                padding:0px;
                margin:0px;
            }
        </style>';

        $output = $style . $html;
        $pdf = new PDFLIB('P', 'mm', 'A4', true, 'UTF-8', false); // (P = Portrait, L = Landscape)
        // set document information
        $pdf->SetCreator('GramensonEngineering');
        $pdf->SetAuthor('GramensonEngineering');
        $pdf->SetTitle('GramensonEngineering');
        $pdf->SetSubject('GramensonEngineering');
        // remove default header/footer
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, 23, PDF_MARGIN_RIGHT);
        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 25.4);
        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        //-------------------------------------------------------------------------------------------
        $pdf->AddPage();
        $pdf->writeHTML($output, true, false, true, false, '');
        $pdf->lastPage();
        error_reporting(E_ALL);
        // Close and output PDF document
        return $pdf->Output('Print_Qutation.pdf', 'S'); // Return the PDF as a string
    }


    public function poPdfPrint($poId)
    {
        // $poId = $this->request->getGet('poId');
        $PrintContoller = new PrintController();
        $html = $PrintContoller->poPrintHtml($poId);
        $style = '
        <style>
            .tbl {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
            }
            .mp-0 {
            padding: 0; /* Remove padding */
            margin: 0; /* Remove margin */
            }
            .header {
                margin: 0; /* Remove margin from headers */
            }
            
            .tbl-head {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
                font-size: 12px;
            }
            .tbl-btm {
                width: 100%;
                font-size: 12px;
                border: 1px solid black;
            }
            .tbl td, .tbl th {
                padding-right: 5px;
                border: 1px solid black;
            }
        
            .text-center {
                text-align: center;
            }
            .text-left {
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .cust-info {
                padding: 0px;
                border-bottom: 1px solid black;
            }
            .head {
                text-align: center;
                border: 1px solid black;
            }
            .trr {
                height: 24px;
            }
            .no-data {
                height: 200px;
                text-align: center;
                border: 1px solid black;
            }
            .remarks {
                text-align: left;
                font-size: 12px;
            }
            .terms {
                font-size: 12px;
            }
            .bord {
                border: 1px solid black;
            }
            .p-0{
                padding:0px;
                margin:0px;
            }
        </style>';

        $output = $style . $html;
        // $output = $html;
        $pdf = new PDFLIB('P', 'mm', 'A4', true, 'UTF-8', false); // (P = Portrait, L = Landscape)
        // set document information
        $pdf->SetCreator('GramensonEngineering');
        $pdf->SetAuthor('GramensonEngineering');
        $pdf->SetTitle('GramensonEngineering');
        $pdf->SetSubject('GramensonEngineering');
        // remove default header/footer
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);
        // set auto page breaks
        // $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->SetAutoPageBreak(TRUE, 25.4);
        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        //-------------------------------------------------------------------------------------------
        $pdf->AddPage();
        // $pdf->SetY(23);
        $pdf->writeHTML($output, true, false, true, false, '');
        $pdf->lastPage();
        error_reporting(E_ALL);
        // Close and output PDF document
        $this->response->setHeader("Content-Type", "application/pdf");
        $pdf->Output('Print_Qutation.pdf', 'I'); //D->Download ,I ->Iframe
        // echo $output;
    }

    public function quotationPdfPrint($quotId)
    {

        $PrintContoller = new PrintController();
        $html = $PrintContoller->quotationPrintHtml($quotId);
        $style = '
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
        .width-14{
            width:14%;
        } 
                .width-33{
                 width:33%;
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
            </style>
            ';
        $output = $style . $html;
        $pdf = new PDFLIB('P', 'mm', 'A4', true, 'UTF-8', false); // (P = Portrait, L = Landscape)
        // set document information
        $pdf->SetCreator('GramensonEngineering');
        $pdf->SetAuthor('GramensonEngineering');
        $pdf->SetTitle('GramensonEngineering');
        $pdf->SetSubject('GramensonEngineering');
        // remove default header/footer
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, 23, PDF_MARGIN_RIGHT);
        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 25.4);
        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        //-------------------------------------------------------------------------------------------
        $pdf->AddPage();
        $pdf->writeHTML($output, true, false, true, false, '');
        $pdf->lastPage();
        error_reporting(E_ALL);
        // Close and output PDF document
        return $pdf->Output('Print_Qutation.pdf', 'S'); // Return the PDF as a string
    }

    public function proformaPdfPrint($profId)
    {
        // $profId = $this->request->getGet('profId');
        $PrintContoller = new PrintController();
        $html = $PrintContoller->proformaPrintHtml($profId);
        $style = '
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
        .width-14{
            width:14%;
        } 
                .width-33{
                 width:33%;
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
            </style>
            ';
        $output = $style . $html;
        $pdf = new PDFLIB('P', 'mm', 'A4', true, 'UTF-8', false); // (P = Portrait, L = Landscape)
        // set document information
        $pdf->SetCreator('GramensonEngineering');
        $pdf->SetAuthor('GramensonEngineering');
        $pdf->SetTitle('GramensonEngineering');
        $pdf->SetSubject('GramensonEngineering');
        // remove default header/footer
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);
        // set auto page breaks
        // $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->SetAutoPageBreak(TRUE, 25.4);
        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        //-------------------------------------------------------------------------------------------
        $pdf->AddPage();
        // $pdf->SetY(23);
        $pdf->writeHTML($output, true, false, true, false, '');
        $pdf->lastPage();
        error_reporting(E_ALL);
        return $pdf->Output('Print_Qutation.pdf', 'S'); // Return the PDF as a string

    }

    public function deliveryChallahPdfPrint($dciId)
    {
        $PrintContoller = new PrintController();
        $html = $PrintContoller->deleveryChallanPrintHtml($dciId);
        $style = '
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
            .width-14{
                width:14%;
            } 
            .width-33{
                width:33%;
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
            </style>
            ';
        $output = $style . $html;
        $pdf = new PDFLIB('P', 'mm', 'A4', true, 'UTF-8', false); // (P = Portrait, L = Landscape)
        // set document information
        $pdf->SetCreator('GramensonEngineering');
        $pdf->SetAuthor('GramensonEngineering');
        $pdf->SetTitle('GramensonEngineering');
        $pdf->SetSubject('GramensonEngineering');
        // remove default header/footer
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);
        // set auto page breaks
        // $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->SetAutoPageBreak(TRUE, 25.4);
        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        //-------------------------------------------------------------------------------------------
        $pdf->AddPage();
        // $pdf->SetY(23);
        $pdf->writeHTML($output, true, false, true, false, '');
        $pdf->lastPage();
        error_reporting(E_ALL);
        // Close and output PDF document
        return $pdf->Output('DcPrint.pdf', 'S'); // Return the PDF as a string

    }
}
