<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// --=============================== Quotation Routes ==============================--//

$routes->get('manageQuotation', 'Transaction\SalesController::manageQuotation');
$routes->post('getQuotationInvoiceNoAjax', 'Transaction\SalesController::getQuotationInvoiceNoAjax');
$routes->post('saveQuotationDataAjax', 'Transaction\SalesController::saveQuotationDataAjax');
$routes->post('updateQuotationDataAjax', 'Transaction\SalesController::updateQuotationDataAjax');

$routes->post('getListOfQuotationAjax', 'Transaction\SalesController::getListOfQuotationAjax');
$routes->post('deleteQuoteAjax', 'Transaction\SalesController::deleteQuoteAjax');
$routes->post('getQuoteDetailToEditAjax', 'Transaction\SalesController::getQuoteDetailToEditAjax');
$routes->add('quotationMail', 'Transaction\SalesController::quotationMail');
$routes->add('proformaInvoiceMail', 'Transaction\SalesController::proformaInvoiceMail');
$routes->add('dcMail', 'Transaction\SalesController::dcMail');

// --=============================== Proforma Invoice Routes ==============================--//
// 
$routes->get('managePerformaInvoice', 'Transaction\SalesController::managePerformaInvoice');
$routes->post('managePerformaInvoice', 'Transaction\SalesController::managePerformaInvoice');

$routes->post('getListOfProformaEntryAjax', 'Transaction\SalesController::getListOfProformaEntryAjax');
$routes->post('getProformaInvoiceNoAjax', 'Transaction\SalesController::getProformaInvoiceNoAjax');
$routes->post('addNewItemToProformaInvoiceAjax', 'Transaction\SalesController::addNewItemToProformaInvoiceAjax');
$routes->post('editItemToProformaInvoiceAjax', 'Transaction\SalesController::editItemToProformaInvoiceAjax');
$routes->post('createProformaAndAddNewItemAjax', 'Transaction\SalesController::createProformaAndAddNewItemAjax');
$routes->post('deleteFabricItemProformaDataAjax', 'Transaction\SalesController::deleteFabricItemProformaDataAjax');
$routes->post('updateProformaInvoiceDataAjax', 'Transaction\SalesController::updateProformaInvoiceDataAjax');
$routes->post('submitApprovalProformaInvoiceDataAjax', 'Transaction\SalesController::submitApprovalProformaInvoiceDataAjax');
$routes->post('deleteProformaAjax', 'Transaction\SalesController::deleteProformaAjax');
$routes->post('cancelProformaAjax', 'Transaction\SalesController::cancelProformaAjax');
$routes->post('getProformaDetailToEditAjax', 'Transaction\SalesController::getProformaDetailToEditAjax');
$routes->post('getStockOfSelectedItemDataAjax', 'Transaction\SalesController::getStockOfSelectedItemDataAjax');
# Proforma from Quot
$routes->post('getQuotDetailsForProformaAjax', 'Transaction\SalesController::getQuotDetailsForProformaAjax');
$routes->post('getListOfOpenQuotOfClientAjax', 'Transaction\SalesController::getListOfOpenQuotOfClientAjax');
$routes->post('createProformaEntryFromQuotAjax', 'Transaction\SalesController::createProformaEntryFromQuotAjax');
$routes->post('submitCutRollFormAjax', 'Transaction\SalesController::submitCutRollFormAjax');

// --=============================== Scan Cart PI Routes ==============================--//
$routes->get('manageScanCartPi', 'Transaction\SalesController::manageScanCartPi');
$routes->post('scanCartHubListAjax', 'Transaction\SalesController::scanCartHubListAjax');
$routes->post('scanCartGetOrCreateAjax', 'Transaction\SalesController::scanCartGetOrCreateAjax');
$routes->post('scanCartAddRollAjax', 'Transaction\SalesController::scanCartAddRollAjax');
$routes->post('scanCartRemoveRollAjax', 'Transaction\SalesController::scanCartRemoveRollAjax');
$routes->post('scanCartUpdateHeaderAjax', 'Transaction\SalesController::scanCartUpdateHeaderAjax');
$routes->post('scanCartConfirmPiAjax', 'Transaction\SalesController::scanCartConfirmPiAjax');
$routes->post('scanCartCancelAjax', 'Transaction\SalesController::scanCartCancelAjax');

// --=============================== Delivery Challan Routes ==============================--//
$routes->get('manageDeliveryChallan', 'Transaction\SalesController::manageDeliveryChallan');
$routes->post('getListOfProformaForDeliveryChallanAjax', 'Transaction\SalesController::getListOfProformaForDeliveryChallanAjax');
$routes->post('getDetailsOfProformaEntryForDeliveryChallan', 'Transaction\SalesController::getDetailsOfProformaEntryForDeliveryChallan');
$routes->post('getDeliveryChallanInvoiceNoAjax', 'Transaction\SalesController::getDeliveryChallanInvoiceNoAjax');
$routes->post('createResendProformaToDCAjax', 'Transaction\SalesController::createResendProformaToDCAjax');
$routes->post('getListOfDeliveryChallanAjax', 'Transaction\SalesController::getListOfDeliveryChallanAjax');
$routes->post('deleteDeliveryChallanAjax', 'Transaction\SalesController::deleteDeliveryChallanAjax');
$routes->post('getChallanDetailToEditAjax', 'Transaction\SalesController::getChallanDetailToEditAjax');
$routes->post('updateDeliveryChallanAjax', 'Transaction\SalesController::updateDeliveryChallanAjax');
$routes->post('proformaPrintDCSlipAjax', 'Transaction\PrintController::salesOrderPrint');
$routes->post('printProformaAsDcSlipPrint', 'Transaction\PrintController::printProformaAsDcSlipPrint'); // Print Proforma as Delivery Challan Slip
// --=============================== Sales Return Routes ==============================--//
$routes->get('mangeSaleReturn', 'Transaction\SalesController::mangeSaleReturn');
$routes->post('getSalesReturnNoAjax', 'Transaction\SalesController::getSalesReturnNoAjax');

$routes->post('getCustomerRollDataAjax', 'Transaction\SalesController::getCustomerRollDataAjax');
$routes->post('getCustomerAndSupplierAjax', 'Transaction\SalesController::getCustomerAndSupplierAjax');
$routes->post('returnSalesRollsAjax', 'Transaction\SalesController::returnSalesRollsAjax');
$routes->post('getListOfSalesReturnRollAjax', 'Transaction\SalesController::getListOfSalesReturnRollAjax');
$routes->post('updateSalesReturnDataAjax', 'Transaction\SalesController::updateSalesReturnDataAjax');
$routes->post('deleteReturnSalesAjax', 'Transaction\SalesController::deleteReturnSalesAjax');
$routes->post('getItemsOnProfoNoAjax', 'Transaction\SalesController::getItemsOnProfoNoAjax');

// new 
$routes->post('getMasterDataForSalesReturn', 'Transaction\SalesController::getMasterDataForSalesReturn');
$routes->post('getSupplierBasedProformaInvoiceList', 'Transaction\SalesController::getSupplierBasedProformaInvoiceList');
$routes->post('getProformaInvoiceBasedDetailsAjax', 'Transaction\SalesController::getProformaInvoiceBasedDetailsAjax');
$routes->post('getSalesReturnRollsDetailsAjax', 'Transaction\SalesController::getSalesReturnRollsDetailsAjax');
