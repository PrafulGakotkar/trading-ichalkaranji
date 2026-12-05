<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// --=============================== Purchase Routes ==============================--//

$routes->get('purchaseEntry', 'Transaction\PurchaseController::purchaseEntry');
$routes->post('getInwardInvoiceNoAjax', 'Transaction\PurchaseController::getInwardInvoiceNoAjax');
$routes->post('getListOfOpenPoOfClientAjax', 'Transaction\PurchaseController::getListOfOpenPoOfClientAjax');
//  Save Data
$routes->post('addNewItemToInwardInvoiceAjax', 'Transaction\PurchaseController::addNewItemToInwardInvoiceAjax');
$routes->post('editItemToInwardInvoiceAjax', 'Transaction\PurchaseController::editItemToInwardInvoiceAjax');
$routes->post('createInwardAndAddNewItemAjax', 'Transaction\PurchaseController::createInwardAndAddNewItemAjax');
// Get List of Purchase Entry 
$routes->post('getListOfPurchaseEntryAjax', 'Transaction\PurchaseController::getListOfPurchaseEntryAjax');
$routes->post('getPurchaseDetailToEditAjax', 'Transaction\PurchaseController::getPurchaseDetailToEditAjax');
// Delete the item Data
$routes->post('deleteFabricItemDataAjax', 'Transaction\PurchaseController::deleteFabricItemDataAjax');
$routes->post('updateInwardInvoiceDataAjax', 'Transaction\PurchaseController::updateInwardInvoiceDataAjax');
$routes->post('submitApprovalInwardInvoiceDataAjax', 'Transaction\PurchaseController::submitApprovalInwardInvoiceDataAjax');
# Delete Purchase Entry
$routes->post('deletePurchaseAjax', 'Transaction\PurchaseController::deletePurchaseAjax');
// --=============================== Purchase Approval  Routes ==============================--//
$routes->get('purchaseStockApproval', 'Transaction\PurchaseController::purchaseStockApproval');
$routes->post('getListOfPurchaseForApprovalAjax', 'Transaction\PurchaseController::getListOfPurchaseForApprovalAjax');
$routes->post('getDetailsOfPurchaseEntryForVerification', 'Transaction\PurchaseController::getDetailsOfPurchaseEntryForVerification');
$routes->post('updateRollQuantityOnVerificationAjax', 'Transaction\PurchaseController::updateRollQuantityOnVerificationAjax');
$routes->post('approvalRejectionPurchaseAjax', 'Transaction\PurchaseController::approvalRejectionPurchaseAjax');
$routes->post('sendApprovalMail', 'Transaction\PurchaseController::sendApprovalMail');
// --=============================== Purchase From PO ==============================--//
$routes->post('getPODetailsForPurchaseAjax', 'Transaction\PurchaseController::getPODetailsForPurchaseAjax');
$routes->post('createPurchaseEntryFromPOAjax', 'Transaction\PurchaseController::createPurchaseEntryFromPOAjax');

// --=============================== Purchase Return ==============================--//
$routes->get('mangePurchaseReturn', 'Transaction\PurchaseController::mangePurchaseReturn');
$routes->post('getPurchaseReturnNoAjax', 'Transaction\PurchaseController::getPurchaseReturnNoAjax');
$routes->post('getSupplierRollDataAjax', 'Transaction\PurchaseController::getSupplierRollDataAjax');
$routes->post('getSupplierAndCustomerAjax', 'Transaction\PurchaseController::getSupplierAndCustomerAjax');
$routes->post('returnPurchaseRollsAjax', 'Transaction\PurchaseController::returnPurchaseRollsAjax');
$routes->post('getListOfReturnRollAjax', 'Transaction\PurchaseController::getListOfReturnRollAjax');
$routes->post('getPurchaseReturnRollsDetailsAjax', 'Transaction\PurchaseController::getPurchaseReturnRollsDetailsAjax');
$routes->post('updatePurchaseReturnDataAjax', 'Transaction\PurchaseController::updatePurchaseReturnDataAjax');
$routes->post('deleteReturnPurchaseAjax', 'Transaction\PurchaseController::deleteReturnPurchaseAjax');
