<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// --=============================== PO Routes ==============================--//

$routes->get('purchaseOrder', 'Transaction\PurchaseController::purchaseOrder'); 
$routes->post('getPoInvoiceNoAjax', 'Transaction\PurchaseController::getPoInvoiceNoAjax');
$routes->post('getMasterDataAjax', 'Transaction\PurchaseController::getMasterDataAjax');
$routes->post('getMasterDataShopBasedStockAjax', 'Transaction\PurchaseController::getMasterDataShopBasedStockAjax');
#submit data
$routes->post('savePoDataAjax', 'Transaction\PurchaseController::savePoDataAjax');
$routes->post('updatePoDataAjax', 'Transaction\PurchaseController::updatePoDataAjax');
$routes->post('getListOfPoAjax', 'Transaction\PurchaseController::getListOfPoAjax');
$routes->post('getPODetailToEditAjax', 'Transaction\PurchaseController::getPODetailToEditAjax');
$routes->post('deletePOAjax', 'Transaction\PurchaseController::deletePOAjax');
$routes->add('poMail', 'Transaction\PurchaseController::poMail');
// --=============================== PO Approval Routes ==============================--//
# View to seer the list of PO pending for approval and amended PO
$routes->get('poApproval', 'Transaction\PurchaseController::poApproval');
$routes->post('getListOfPoForApprovalAjax', 'Transaction\PurchaseController::getListOfPoForApprovalAjax');
$routes->post('getPODetailToPreviewAjax', 'Transaction\PurchaseController::getPODetailToPreviewAjax');
$routes->post('approvalRejectionPoAjax', 'Transaction\PurchaseController::approvalRejectionPoAjax');

// --=============================== Print Routes ==============================--//
$routes->add('poPrint', 'Transaction\PrintController::poPrint');
$routes->add('stockTransferPrint', 'Transaction\PrintController::stockTransferPrint');
$routes->add('stockRejectionPrint', 'Transaction\PrintController::stockRejectionPrint');
$routes->add('physicalStockPrint', 'Transaction\PrintController::physicalStockPrint');
$routes->add('purchaseReturnPrint', 'Transaction\PrintController::purchaseReturnPrint');
$routes->add('salesReturnPrint', 'Transaction\PrintController::salesReturnPrint');
$routes->add('processOutPrint', 'Transaction\PrintController::processOutPrint');
$routes->add('pePrint', 'Transaction\PEPrintController::pePrint');
$routes->add('quotationPrint', 'Transaction\PrintController::quotationPrint');
$routes->add('proformaPrint', 'Transaction\PrintController::proformaPrint');
$routes->add('deleveryChallanPrint', 'Transaction\PrintController::deleveryChallanPrint');
$routes->add('salesOrderPrint', 'Transaction\PrintController::salesOrderPrint');
$routes->add('processGRNPrint', 'Transaction\PrintController::processGRNPrint');


// --======================PDFRouts==================================--//
$routes->add('poPdfPrint', 'Transaction\DocumentController::poPdfPrint');
$routes->add('quotationPdfPrint', 'Transaction\DocumentController::quotationPdfPrint');
$routes->add('proformaPdfPrint', 'Transaction\DocumentController::proformaPdfPrint');
$routes->add('deleveryChallanPdfPrint', 'Transaction\DocumentController::deleveryChallanPdfPrint');


// --=============================== Purchase Short Routes ==============================--//
$routes->get('mangePurchaseShort', 'Transaction\PurchaseController::mangePurchaseShort');
$routes->post('getListOfPurchaseShortAjax', 'Transaction\PurchaseController::getListOfPurchaseShortAjax');
$routes->post('getShortPurchaseDataAjax', 'Transaction\PurchaseController::getShortPurchaseDataAjax');
$routes->post('savePurchaseShortDebitNoteAjax', 'Transaction\PurchaseController::savePurchaseShortDebitNoteAjax');
$routes->post('purchaseShortDebitNoteListAjax', 'Transaction\PurchaseController::purchaseShortDebitNoteListAjax');
$routes->post('updatePurchaseShortNoteAjax', 'Transaction\PurchaseController::updatePurchaseShortNoteAjax');
$routes->post('deletePurchaseShortNoteAjax', 'Transaction\PurchaseController::deletePurchaseShortNoteAjax');