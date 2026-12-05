<?php

namespace App\Libraries;

use TCPDF;

require APPPATH . "ThirdParty/tcpdf/tcpdf.php";

class PDFLIB extends TCPDF
{
    protected $groupStartPage;  // Track the start page of the current group
    protected $totalGroupPages; // Total pages in the current group


    function __construct()
    {
        parent::__construct();
        $this->groupStartPage = 0; // Initialize to 0 (no group started)
        $this->totalGroupPages = 0; // Initialize total pages to 0
    }

    //Page header
    public function Header()
    {
        // Set font
        $this->SetFont('helvetica', 'B', 12);
        // Title
        $this->SetY(112.5); // Set Y position 150px from top
        $this->Cell(0, 12, '', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer()
    {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        // $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        // $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, false, 'C', 0, '', 0, false, 'T', 'M');    
        // Calculate the current page number relative to the group
        // $currentGroupPageNo = $this->PageNo() - $this->groupStartPage + 1;

        // // Display 'Page X of Y' in the footer
        // $this->Cell(0, 10, 'Page ' . $currentGroupPageNo . ' of ' . $this->totalGroupPages, 0, 0, 'C');
        // Calculate the current page number relative to the group
        // $currentGroupPageNo = $this->groupStartPage;
        // $currentGroupPageNo = $this->PageNo();
        // // Check if totalGroupPages has been calculated
        // // Display 'Page X of Y' in the footer
        // $this->Cell(0, 10, 'Page ' . $currentGroupPageNo . ' of ' . $this->totalGroupPages, 0, 0, 'C');
        // Calculate the current page number relative to the group
        $currentGroupPageNo = ($this->groupStartPage > 0) ? $this->PageNo() - $this->groupStartPage + 1 : 1;

        // Display 'Page X of Y' in the footer
        $this->Cell(0, 10, 'Page ' . $currentGroupPageNo, 0, 0, 'C');
    }

    // Start a new group of pages for each job report
    public function startCustomPageGroup()
    {
        // Set the starting page number for this group

        $this->groupStartPage = $this->PageNo(); // Set to current page number
        $this->totalGroupPages = 1; // Reset the total group pages to 1
    }

    // Finalize the total number of pages for the current group
    public function finalizeGroupPageCount()
    {
        // Calculate the total number of pages in the group
        // $this->startPageGroup();
        $this->totalGroupPages = $this->PageNo() - $this->groupStartPage + 1;
    }
}
