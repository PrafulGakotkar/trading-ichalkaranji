<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'LoginController::loginPage');
$routes->get('login', 'LoginController::loginPage');
$routes->post('loginme', 'LoginController::loginme');
# Forgot password request
$routes->get('forgotPassword', 'LoginController::forgotPassword');
$routes->post('forgotPasswordAjax', 'LoginController::forgotPasswordAjax');
# Reset Password Link & OTP based reset
$routes->get('passwordResetMailBased', 'LoginController::passwordResetMailBased');
$routes->post('resetPasswordWithToken', 'LoginController::resetPasswordWithToken');
# Logout
$routes->add('logout', 'LoginController::userLogout');
# After Login with valid Session-----------------------------------------------
# Dashboard
$routes->get('dashboard', 'AppController::dashboard');
# Change Password 
$routes->get('changePassword', 'LoginController::changePassword');
$routes->post('changedPassword', 'LoginController::changedPassword');

$routes->get('manageProfile', 'AppController::manageProfile');
$routes->post('updateProfile', 'AppController::updateProfile');
$routes->post('getListActiveSessionAjax', 'AppController::getListActiveSessionAjax');
$routes->post('deActiveSession', 'AppController::deActiveSession');
$routes->post('deActiveSessionAll', 'AppController::deActiveSessionAll');

// SMTP Mail Management 
$routes->get('mailConfig', 'FunctionalController::mailConfig');
$routes->post('updateMailProtocol', 'FunctionalController::updateMailProtocol');
$routes->post('sendTestMail', 'FunctionalController::sendTestMail');
// Branding / Firmen Name, Logo, Favicon
$routes->get('brandingSettings', 'FunctionalController::brandingSettings');
$routes->post('updateBrandingSettings', 'FunctionalController::updateBrandingSettings');
$routes->get('stickerSettings', 'FunctionalController::stickerSettings');
$routes->post('updateStickerSettings', 'FunctionalController::updateStickerSettings');
$routes->get('workflowSettings', 'FunctionalController::workflowSettings');
$routes->post('updateWorkflowSettings', 'FunctionalController::updateWorkflowSettings');
// --=============================== Menu Controller ==============================--//
$routes->get('/manageMenu', 'MenuController::manageMenu');
$routes->post('/saveMenuDataAjax', 'MenuController::saveMenuDataAjax');
$routes->post('/updateMenuDataAjax', 'MenuController::updateMenuDataAjax');
$routes->post('/getListOfMenuAjax', 'MenuController::getListOfMenuAjax');
$routes->post('/checkMissingMenusAjax', 'MenuController::checkMissingMenusAjax');
$routes->post('/seedMissingMenusAjax', 'MenuController::seedMissingMenusAjax');
$routes->post('/changeMenuStatus', 'MenuController::changeMenuStatus');
// Menu Group 
$routes->get('/manageRoleMenuGroup', 'MenuController::manageRoleMenuGroup');
$routes->post('/saveRoleMenuGroupAjax', 'MenuController::saveRoleMenuGroupAjax');
$routes->post('/updateRoleMenuGroupAjax', 'MenuController::updateRoleMenuGroupAjax');
$routes->post('/getGroupedMenuRoleAjax', 'MenuController::getGroupedMenuRoleAjax');
$routes->post('/changeMenuGroupStatus', 'MenuController::changeMenuGroupStatus');
$routes->post('/getMenuGroupedRoleDataAjax', 'MenuController::getMenuGroupedRoleDataAjax');
//User Menu Group
$routes->get('/manageUserRoleMenuGroup', 'MenuController::manageUserRoleMenuGroup');
$routes->post('/getUserAllocatedMenuAjax', 'MenuController::getUserAllocatedMenuAjax');
$routes->post('/saveUserMenuGroupAllocatedDataAjax', 'MenuController::saveUserMenuGroupAllocatedDataAjax');
$routes->post('/saveAutoAllocationDataRoleBasedAjax', 'MenuController::saveAutoAllocationDataRoleBasedAjax');
# Dashboard Shortcuts Creation
$routes->get('/dashboardShortcutsManagement', 'MenuController::dashboardShortcutsManagement');
$routes->post('/getListDashboardShortcutsAjax', 'MenuController::getListDashboardShortcutsAjax');
$routes->post('/saveShortcutDataAjax', 'MenuController::saveShortcutDataAjax');
$routes->post('/updateSaveShortcutDataAjax', 'MenuController::updateSaveShortcutDataAjax');
$routes->post('/deleteShortcutAjax', 'MenuController::deleteShortcutAjax');
// --=============================== Company Controller ==============================--//
# Company Registration
$routes->get('manageCompany', 'AppController::manageCompany');
$routes->post('/saveCompanyData', 'AppController::saveCompanyData');
# Shop Management
$routes->get('shopRegistration', 'Master\CommonMasterController::shopRegistration');
$routes->post('getListOfShopsJsonAjax', 'Master\CommonMasterController::getListOfShopsJsonAjax');
$routes->post('saveShopDataAjax', 'Master\CommonMasterController::saveShopDataAjax');
$routes->post('updateShopDataAjax', 'Master\CommonMasterController::updateShopDataAjax');
$routes->post('changeShopStatusAjax', 'Master\CommonMasterController::changeShopStatusAjax');
# default shop management
$routes->get('defaultShopToWork', 'Master\CommonMasterController::defaultShopToWork');
$routes->post('getShopListAllocatedAjax', 'Master\CommonMasterController::getShopListAllocatedAjax');
$routes->post('updateDefaultLocation', 'Master\CommonMasterController::updateDefaultLocation');

// --=============================== ERP User Management ==============================--//
$routes->get('erpUserRegistration', 'Master\UserController::erpUserRegistration');
$routes->post('getListOfUserAjax', 'Master\UserController::getListOfUserAjax');
$routes->post('saveUserDataAjax', 'Master\UserController::saveUserDataAjax');
$routes->post('updateUserDataAjax', 'Master\UserController::updateUserDataAjax');
$routes->post('changeUserStatus', 'Master\UserController::changeUserStatus');
// --=============================== Masters ==============================--//

# Transction Master
$routes->get('transactionMaster', 'Master\MasterController::tranxMaster');
$routes->post('saveTranxDataAjax', 'Master\MasterController::saveTranxDataAjax');
$routes->post('getListOfTranxJsonAjax', 'Master\MasterController::getListOfTranxJsonAjax');
$routes->post('updateTranxDataAjax', 'Master\MasterController::updateTranxDataAjax');
$routes->post('changeTranxStatusAjax', 'Master\MasterController::changeTranxStatusAjax');
# process Master
$routes->get('processMaster', 'Master\MasterController::processMaster');
$routes->post('saveProcessDataAjax', 'Master\MasterController::saveProcessDataAjax');
$routes->post('getListOfProcessJsonAjax', 'Master\MasterController::getListOfProcessJsonAjax');
$routes->post('updateProcessDataAjax', 'Master\MasterController::updateProcessDataAjax');
$routes->post('changeProcessStatusAjax', 'Master\MasterController::changeProcessStatusAjax');
# Financial Year Masters
$routes->get('fyMaster', 'Master\MasterController::fyMaster');
$routes->post('saveFYDataAjax', 'Master\MasterController::saveFYDataAjax');
$routes->post('getListOfFYJsonAjax', 'Master\MasterController::getListOfFYJsonAjax');
$routes->post('updateFYDataAjax', 'Master\MasterController::updateFYDataAjax');
$routes->post('changeFYStatusAjax', 'Master\MasterController::changeFYStatusAjax');
# agent master
$routes->get('agentMaster', 'Master\UserController::agentMaster');
$routes->post('saveAgentDataAjax', 'Master\UserController::saveAgentDataAjax');
$routes->post('updateAgentDataAjax', 'Master\UserController::updateAgentDataAjax');
$routes->post('getListOfAgentJsonAjax', 'Master\UserController::getListOfAgentJsonAjax');
$routes->post('changeAgentStatusAjax', 'Master\UserController::changeAgentStatusAjax');
# transport master
$routes->get('transportMaster', 'Master\MasterController::transportMaster');
$routes->post('saveTransportDataAjax', 'Master\MasterController::saveTransportDataAjax');
$routes->post('getListOfTransportJsonAjax', 'Master\MasterController::getListOfTransportJsonAjax');
$routes->post('updateTransportDataAjax', 'Master\MasterController::updateTransportDataAjax');
$routes->post('changeTransportStatusAjax', 'Master\MasterController::changeTransportStatusAjax');
# suppiler and xoustmor
$routes->get('supplierCustomerMaster', 'Master\UserController::customerMaster');
$routes->post('saveCustomerDataAjax', 'Master\UserController::saveCustomerDataAjax');
$routes->post('updateCustomerDataAjax', 'Master\UserController::updateCustomerDataAjax');
$routes->post('getListOfCustomerJsonAjax', 'Master\UserController::getListOfCustomerJsonAjax');
$routes->post('changeCustomerStatusAjax', 'Master\UserController::changeCustomerStatusAjax');
#ledger
$routes->get('manageLedgers', 'Master\MasterController::manageLedgers');
$routes->post('saveLedgerDetails', 'Master\MasterController::saveLedgerDetails');
$routes->post('updateLedgerDetails', 'Master\MasterController::updateLedgerDetails');
$routes->post('changeLedgerStatus', 'Master\MasterController::changeLedgerStatus');
$routes->post('getLedgersList', 'Master\MasterController::getLedgersList');
// --===============================Category and Keyword Master ==============================--//
$routes->get('categoryMaster', 'Master\MasterController::categoryMaster');
$routes->get('keywordMaster', 'Master\MasterController::keywordMaster');
$routes->post('getListKeywordAndCategoryAjax', 'Master\MasterController::getListKeywordAndCategoryAjax');
// keyword
$routes->post('addKeywordAjax', 'Master\MasterController::addKeywordAjax');
$routes->post('updateKeywordAjax', 'Master\MasterController::updateKeywordAjax');
$routes->post('deleteKeywordAjax', 'Master\MasterController::deleteKeywordAjax');
//category
$routes->post('addCategoryAjax', 'Master\MasterController::addCategoryAjax');
$routes->post('updateCategoryAjax', 'Master\MasterController::updateCategoryAjax');
$routes->post('deleteCategoryAjax', 'Master\MasterController::deleteCategoryAjax');
// --=============================== Item Masters ==============================--//
$routes->get('itemMaster', 'Master\MasterController::itemMaster');
$routes->post('saveItemDataAjax', 'Master\MasterController::saveItemDataAjax');
$routes->post('updateItemDataAjax', 'Master\MasterController::updateItemDataAjax');
$routes->post('getListOfItemJsonAjax', 'Master\MasterController::getListOfItemJsonAjax');
$routes->post('saveBulkItemDataAjax', 'Master\MasterController::saveBulkItemDataAjax');
$routes->post('changeItemStatusAjax', 'Master\MasterController::changeItemStatusAjax');
$routes->post('getNextItemArticleCodeAjax', 'Master\MasterController::getNextItemArticleCodeAjax');
$routes->post('updateItemArticleSettingsAjax', 'Master\MasterController::updateItemArticleSettingsAjax');
# Delete Image
$routes->post('deleteItemImageAjax', 'Master\MasterController::deleteItemImageAjax');
# Unit Master
$routes->get('unitMaster', 'Master\MasterController::unitMaster');
$routes->post('saveUnitDetails', 'Master\MasterController::saveUnitDetails');
$routes->post('updateUnitsDetails', 'Master\MasterController::updateUnitsDetails');
$routes->post('getUnitsList', 'Master\MasterController::getUnitsList');
$routes->post('getUnitDetailsAjax', 'Master\MasterController::getUnitDetailsAjax');
$routes->post('changeUnitStatus', 'Master\MasterController::changeUnitStatus');
//gst 
$routes->get('gstAndHsnMaster', 'Master\MasterController::gstAndHsnMaster');
$routes->get('gstMaster', 'Master\MasterController::gstMaster');
$routes->post('getListGstAndHsnAjax', 'Master\MasterController::getListGstAndHsnAjax');
// GST
$routes->add('addGstAjax', 'Master\MasterController::addGstAjax');
$routes->post('updateGstAjax', 'Master\MasterController::updateGstAjax');
$routes->post('deleteGstAjax', 'Master\MasterController::deleteGstAjax');
// HSN
$routes->post('addHsnAjax', 'Master\MasterController::addHsnAjax');
$routes->post('updateHsnAjax', 'Master\MasterController::updateHsnAjax');
$routes->post('deleteHsnAjax', 'Master\MasterController::deleteHsnAjax');
#Insurance Master
$routes->get('insuranceMaster', 'Master\CommonMasterController::insuranceMaster');
$routes->post('getListOfInsuranceAjax', 'Master\CommonMasterController::getListOfInsuranceAjax');
$routes->post('saveInsuranceAjax', 'Master\CommonMasterController::saveInsuranceAjax');
$routes->post('updateInsuranceAjax', 'Master\CommonMasterController::updateInsuranceAjax');
$routes->post('changeInsuranceStatusAjax', 'Master\CommonMasterController::changeInsuranceStatusAjax');
# State Master
$routes->get('stateDistrictManagement', 'Master\StateMasterController::stateDistrictManagement');
$routes->post('getAllStateData', 'Master\StateMasterController::getAllStateData');
$routes->post('addNewStateDataAjax', 'Master\StateMasterController::addNewStateDataAjax');
$routes->post('updateStateDataAjax', 'Master\StateMasterController::updateStateDataAjax');
$routes->post('addNewDistrictDataAjax', 'Master\StateMasterController::addNewDistrictDataAjax');
$routes->post('updateDistrictDataAjax', 'Master\StateMasterController::updateDistrictDataAjax');
$routes->post('addNewTahasilDataAjax', 'Master\StateMasterController::addNewTahasilDataAjax');
$routes->post('updateTahasilDataAjax', 'Master\StateMasterController::updateTahasilDataAjax');
$routes->post('deleteStateAjax', 'Master\StateMasterController::deleteStateAjax');
$routes->post('deleteDistrictAjax', 'Master\StateMasterController::deleteDistrictAjax');
$routes->post('deleteTahasilAjax', 'Master\StateMasterController::deleteTahasilAjax');
# Location Master 
$routes->get('locationMaster', 'Master\CommonMasterController::locationMaster');
$routes->post('getListOfLocation', 'Master\CommonMasterController::getListOfLocation');
$routes->post('saveLocationDataAjax', 'Master\CommonMasterController::saveLocationDataAjax');
$routes->post('updateLocationDataAjax', 'Master\CommonMasterController::updateLocationDataAjax');
$routes->post('changeLocationStatusAjax', 'Master\CommonMasterController::changeLocationStatusAjax');
# rooms
$routes->post('getListOfRoomsAjax', 'Master\CommonMasterController::getListOfRoomsAjax');
$routes->post('saveRoomAjax', 'Master\CommonMasterController::saveRoomAjax');
$routes->post('updateRoomAjax', 'Master\CommonMasterController::updateRoomAjax');
$routes->post('changeRoomStatusAjax', 'Master\CommonMasterController::changeRoomStatusAjax');
# cutting
$routes->get('cutting', 'StockController::cutting');
$routes->post('getRoll', 'StockController::getRoll');
$routes->post('getStockOfItemAjax', 'StockController::getStockOfItemAjax');

$routes->post('saveRoomAjax', 'Master\CommonMasterController::saveRoomAjax');
// $routes->post('updateRoomAjax', 'Master\CommonMasterController::updateRoomAjax');
// $routes->post('changeRoomStatusAjax', 'Master\CommonMasterController::changeRoomStatusAjax');

#Unit Conversion
$routes->get('unitConvert', 'StockController::unitConvert');
$routes->post('getStockUnitsList', 'StockController::getStockUnitsList');
// $routes->post('getUnitsList', 'Master\MasterController::getUnitsList');
$routes->post('saveCuttingRollsAjax', 'StockController::saveCuttingRollsAjax');
$routes->post('editCuttingRollsAjax', 'StockController::editCuttingRollsAjax');
$routes->add('getListOfCutPieceTransactionAjax', 'StockController::getListOfCutPieceTransactionAjax');
$routes->post('getRollsOfCutting', 'StockController::getRollsOfCutting');
#unitConvert
$routes->get('unitConvert', 'StockController::unitConvert');
$routes->post('getRoll', 'StockController::getRoll');
$routes->post('saveUnitConvertAjax', 'StockController::saveUnitConvertAjax');
$routes->add('getListOfUnitConvertedTransactionAjax', 'StockController::getListOfUnitConvertedTransactionAjax');
$routes->post('deleteUnitConvertedRollAjax', 'StockController::deleteUnitConvertedRollAjax');
#Location Ajax return
$routes->post('getLocationDataAjax', 'StockController::getLocationDataAjax');
$routes->post('editCutedRollsAjax', 'StockController::editCutedRollsAjax');
#ReLocation on same location
$routes->get('reallocation', 'StockController::reallocationView');
$routes->post('getRacksRollDetails', 'StockController::getRacksRollDetails');
$routes->post('getDateRollDetails', 'StockController::getDateRollDetails');
$routes->post('getRollDetails', 'StockController::getRollDetails');
$routes->post('UpdateRollLocationAjax', 'StockController::UpdateRollLocationAjax');
$routes->post('getReallocateRollsDetails', 'StockController::getReallocateRollsDetails');
#opening Stock
$routes->get('openingStockView', 'StockController::openingStockView');
$routes->post('getStockDetails', 'StockController::getStockDetails');
$routes->post('getStockSelects', 'StockController::getStockSelects');
$routes->post('saveOpeningStock', 'StockController::saveOpeningStock');
$routes->post('findExistingRollWithOP', 'StockController::findExistingRollWithOP');
#stock Statement
$routes->get('stockStatement', 'StockController::stockStatement');
$routes->post('getStockStatement', 'StockController::getStockStatement');
#stock Report
$routes->get('stockReport', 'StockController::stockReport');
$routes->post('getStockReport', 'StockController::getStockReport');
#stock Summery report (aliased to Trading Summary)
$routes->get('stockSummaryReports', 'StockController::stockSummaryReports');
$routes->post('getStockSummaryReports', 'StockController::getStockSummaryReports');
#stock Short report (aliased to Trading Summary)
$routes->get('stockShortReports', 'StockController::stockShortReports');
$routes->post('getStockShortReports', 'StockController::getStockShortReports');

# Ichalkaranji Trading Hub & Excel-parity screens
$routes->get('tradingHub', 'StockController::tradingHub');
$routes->post('tradingHubStatsAjax', 'StockController::tradingHubStatsAjax');
$routes->get('tradingSummary', 'StockController::tradingSummary');
$routes->post('tradingSummaryDataAjax', 'StockController::tradingSummaryDataAjax');
$routes->get('tradingDesignBoard', 'StockController::tradingDesignBoard');
$routes->post('tradingDesignBoardDataAjax', 'StockController::tradingDesignBoardDataAjax');
$routes->get('tradingDispatchRegister', 'StockController::tradingDispatchRegister');
$routes->post('tradingDispatchRegisterDataAjax', 'StockController::tradingDispatchRegisterDataAjax');
$routes->get('tradingQcBoard', 'StockController::tradingQcBoard');
$routes->post('tradingQcBoardDataAjax', 'StockController::tradingQcBoardDataAjax');
$routes->post('tradingUpdateQcStageAjax', 'StockController::tradingUpdateQcStageAjax');
#srockShare
$routes->get('stockShareing', 'StockController::stockSharing');
$routes->post('getStockShareReport', 'StockController::getStockShareReport');
$routes->post('submitSharingForm', 'StockController::submitSharingForm');
$routes->get('share/(:segment)', 'StockController::handleShare/$1');


#stock Transfer
$routes->get('manageStockTransfer', 'StockController::manageStockTransfer');
$routes->post('transferRollsAjax', 'StockController::transferRollsAjax'); //create transfer
$routes->post('transferInvoiceNoAjax', 'StockController::transferInvoiceNoAjax'); //create transfer
$routes->post('getMasterDataStockTransAjax', 'StockController::getMasterDataStockTransAjax');
$routes->post('getListTransferRollsEntryAjax', 'StockController::getListTransferRollsEntryAjax'); //get list of transfer
$routes->post('getTransferRollsDetailsToEditAjax', 'StockController::getTransferRollsDetailsToEditAjax');   //get transfer details
$routes->post('deleteTransferAjax', 'StockController::deleteTransferAjax');   //get transfer details
$routes->post('updateTransferRollsAjax', 'StockController::updateTransferRollsAjax');   //get transfer details
#stock receive
$routes->get('manageStockRecive', 'StockController::manageStockReceive');
$routes->post('getListOfTransferForApprovalAjax', 'StockController::getListOfTransferForApprovalAjax');
$routes->post('getDetailsOfTransferEntryForVerification', 'StockController::getDetailsOfTransferEntryForVerification');
$routes->post('approvalTransferAjax', 'StockController::approvalTransferAjax');
#stock manageRejection
$routes->get('manageRejection', 'StockController::manageRejection');
$routes->post('rejectionInvoiceNoAjax', 'StockController::rejectionInvoiceNoAjax');
$routes->post('rejectRollsAjax', 'StockController::rejectRollsAjax');
$routes->post('getRejectedRollsDetailsAjax', 'StockController::getRejectedRollsDetailsAjax');
$routes->post('deleteRejectionAjax', 'StockController::deleteRejectionAjax');
$routes->post('getListOfRejectedRollAjax', 'StockController::getListOfRejectedRollAjax');
#physical stock  
$routes->get('managePhyStock', 'StockController::physicalStock');
$routes->post('getPhysicalStockInvoiceNoAjax', 'StockController::getPhysicalStockInvoiceNoAjax');
$routes->post('addPhysicalStockAjax', 'StockController::addPhysicalStockAjax');
$routes->post('updatePhysicalStockAjax', 'StockController::updatePhysicalStockAjax');
$routes->post('getListOfPhysicalStockListAjax', 'StockController::getListOfPhysicalStockListAjax');
$routes->post('getPhysicalStockDetailsToEditAjax', 'StockController::getPhysicalStockDetailsToEditAjax');
$routes->post('deletePhysicalStockAjax', 'StockController::deletePhysicalStockAjax');
// ===========================================Job Work ====================================================
# manage Outward Process 
$routes->get('manageOutwardProcess', 'Transaction\JobWorkController::manageOutwardProcess');
$routes->post('processOutwardInvoiceNoAjax', 'Transaction\JobWorkController::processOutwardInvoiceNoAjax');
$routes->post('processOutwardRollsAjax', 'Transaction\JobWorkController::processOutwardRollsAjax');
$routes->post('getMasterDataStockTransAjax', 'Transaction\JobWorkController::getMasterDataStockTransAjax');
$routes->post('getListProcessOutwardRollsAjax', 'Transaction\JobWorkController::getListProcessOutwardRollsAjax');
$routes->post('getProcessOutwardRollsDetailsToEditAjax', 'Transaction\JobWorkController::getProcessOutwardRollsDetailsToEditAjax');
$routes->post('deleteProcessOutwardAjax', 'Transaction\JobWorkController::deleteProcessOutwardAjax');
$routes->post('updateProcessOutwardRollsAjax', 'Transaction\JobWorkController::updateProcessOutwardRollsAjax');

# manage Outward Process 
$routes->get('manageProcessGrn', 'Transaction\JobWorkController::manageProcessGrn');
$routes->post('processGrnInvoiceNoAjax', 'Transaction\JobWorkController::processGrnInvoiceNoAjax');
$routes->post('getMasterDataForProcessGrn', 'Transaction\JobWorkController::getMasterDataForProcessGrn');
$routes->post('getSupplierBasedOpenProcessChallanList', 'Transaction\JobWorkController::getSupplierBasedOpenProcessChallanList');
$routes->post('getProcessChallanBasedDetailsAjax', 'Transaction\JobWorkController::getProcessChallanBasedDetailsAjax');

$routes->post('addProcessGrnItemAjax', 'Transaction\JobWorkController::addProcessGrnItemAjax');
$routes->post('getListOfProcessGrnRollAjax', 'Transaction\JobWorkController::getListOfProcessGrnRollAjax');
$routes->post('deleteProcessGrnAjax', 'Transaction\JobWorkController::deleteProcessGrnAjax');
$routes->post('getProcessGrnRollsDetailsAjax', 'Transaction\JobWorkController::getProcessGrnRollsDetailsAjax'); /// Scaped
$routes->post('getProcessGrnDetailsAjax', 'Transaction\JobWorkController::getProcessGrnDetailsAjax');
$routes->post('updateProcessGrnItemAjax', 'Transaction\JobWorkController::updateProcessGrnItemAjax');
$routes->post('getListOfProcessForceClosedGrnRollAjax', 'Transaction\JobWorkController::getListOfProcessForceClosedGrnRollAjax');
$routes->post('closedProcessGrnAjax', 'Transaction\JobWorkController::closedProcessGrnAjax');


// =========================================== Accounts  ====================================================
$routes->get('purchaseSettlement', 'Transaction\AccountsController::purchaseSettlement');
$routes->post('purchaseListToSettleAjax', 'Transaction\AccountsController::purchaseListToSettleAjax');
$routes->post('savePurchasePaymentAjax', 'Transaction\AccountsController::savePurchasePaymentAjax');
$routes->post('paymentPaidAgainstInvoiceAjax', 'Transaction\AccountsController::paymentPaidAgainstInvoiceAjax');
$routes->post('purchasePaymentSettledListAjax', 'Transaction\AccountsController::purchasePaymentSettledListAjax');
$routes->post('getBulkPaySupplierListAjax', 'Transaction\AccountsController::getBulkPaySupplierListAjax');
$routes->post('savePurchaseBulkPaymentAjax', 'Transaction\AccountsController::savePurchaseBulkPaymentAjax');


$routes->get('salesSettlement', 'Transaction\AccountsController::salesSettlement');
$routes->post('salesListToSettleAjax', 'Transaction\AccountsController::salesListToSettleAjax');
$routes->post('saveSalesPaymentAjax', 'Transaction\AccountsController::saveSalesPaymentAjax');
$routes->post('paymentPaidAgainstSalesInvoiceAjax', 'Transaction\AccountsController::paymentPaidAgainstSalesInvoiceAjax');
$routes->post('salesPaymentSettledListAjax', 'Transaction\AccountsController::salesPaymentSettledListAjax');
$routes->post('getBulkPaySupplierListSalesAjax', 'Transaction\AccountsController::getBulkPaySupplierListSalesAjax');
$routes->post('saveSalesBulkPaymentAjax', 'Transaction\AccountsController::saveSalesBulkPaymentAjax');


$routes->get('debitNote', 'Transaction\AccountsController::debitNote');
$routes->post('purchaseInvoiceNoAjax', 'Transaction\AccountsController::purchaseInvoiceNoAjax');
$routes->post('saveNoteAjax', 'Transaction\AccountsController::saveNoteAjax');
$routes->post('updateNoteAjax', 'Transaction\AccountsController::updateNoteAjax');
$routes->post('deleteNoteAjax', 'Transaction\AccountsController::deleteNoteAjax');
$routes->post('getListOfNotesAjax', 'Transaction\AccountsController::getListOfNotesAjax');
$routes->post('getNoteTransactionAjax', 'Transaction\AccountsController::getNoteTransactionAjax');
$routes->post('crDrNoAjax', 'Transaction\AccountsController::crDrNoAjax');
$routes->post('getPreviesnoteAjax', 'Transaction\AccountsController::getPreviesnoteAjax');



#note settlement
$routes->get('notesSettlement', 'Transaction\AccountsController::notesSettlement');
$routes->post('crDrNoteListAjax', 'Transaction\AccountsController::crDrNoteListAjax');
$routes->post('saveNoteSettlementAjax', 'Transaction\AccountsController::saveNoteSettlementAjax');
$routes->post('updateNoteSettlementAjax', 'Transaction\AccountsController::updateNoteSettlementAjax');
$routes->post('getListOfSettledNotesAjax', 'Transaction\AccountsController::getListOfSettledNotesAjax');
$routes->post('deleteSettlementAjax', 'Transaction\AccountsController::deleteSettlementAjax');

#voucher 
$routes->get('voucher', 'Transaction\AccountsController::voucher');
$routes->post('voucherNoAjax', 'Transaction\AccountsController::voucherNoAjax');
$routes->post('saveVoucherAjax', 'Transaction\AccountsController::saveVoucherAjax');
$routes->post('getListOfVoucherAjax', 'Transaction\AccountsController::getListOfVoucherAjax');
$routes->post('updateVoucherAjax', 'Transaction\AccountsController::updateVoucherAjax');
$routes->post('deleteVoucher', 'Transaction\AccountsController::deleteVoucher');

#reciept 
$routes->get('receipt', 'Transaction\AccountsController::receipt');
$routes->post('receiptNoAjax', 'Transaction\AccountsController::receiptNoAjax');
$routes->post('saveReceiptAjax', 'Transaction\AccountsController::saveReceiptAjax');
$routes->post('getListOfReceiptAjax', 'Transaction\AccountsController::getListOfReceiptAjax');
$routes->post('updateReceiptAjax', 'Transaction\AccountsController::updateReceiptAjax');
$routes->post('deleteReceipt', 'Transaction\AccountsController::deleteReceipt');

#processCreditNote
$routes->get('processCreditNote', 'Transaction\AccountsController::processCreditNote');
$routes->post('saveProcessCreditNoteAjax', 'Transaction\AccountsController::saveProcessCreditNoteAjax');
$routes->post('updateProcessCreditNoteAjax', 'Transaction\AccountsController::updateProcessCreditNoteAjax');
$routes->post('getListOfProcessCreditNoteAjax', 'Transaction\AccountsController::getListOfProcessCreditNoteAjax');
$routes->post('deleteProcessCreditNoteAjax', 'Transaction\AccountsController::deleteProcessCreditNoteAjax');
$routes->post('getProcessCreditNoteDataToEditAjax', 'Transaction\AccountsController::getProcessCreditNoteDataToEditAjax');




// =========================================== Reports  ====================================================
#purchase
$routes->get('purchaseReport', 'Transaction\ReportsController::purchaseReport');
$routes->post('getPurchaseReportAjax', 'Transaction\ReportsController::getPurchaseReportAjax');
#purchase
$routes->get('purchaseShortRegister', 'Transaction\ReportsController::purchaseShortReport');
$routes->post('getPurchaseShortReportAjax', 'Transaction\ReportsController::getPurchaseShortReportAjax');
#Sales
$routes->get('proformaInvoiceRegister', 'Transaction\ReportsController::salesReport');
$routes->post('getSalesReportAjax', 'Transaction\ReportsController::getSalesReportAjax');
#DC
$routes->get('deliveryChallanRegister', 'Transaction\ReportsController::dcReport');
$routes->post('getDcReportAjax', 'Transaction\ReportsController::getDcReportAjax');
#processed outward
$routes->get('processedTransferredReport', 'Transaction\ReportsController::processOutwardReport');
$routes->post('getProcessOutwardReportAjax', 'Transaction\ReportsController::getProcessOutwardReportAjax');

$routes->get('processBalanceReport', 'Transaction\ReportsController::processBalanceReport');
$routes->post('getProcessBalanceReportAjax', 'Transaction\ReportsController::getProcessBalanceReportAjax');

$routes->get('grnAgainstProcessReport', 'Transaction\ReportsController::grnAgainstProcessReport');
$routes->post('getGrnAgainstProcessReportAjax', 'Transaction\ReportsController::getGrnAgainstProcessReportAjax');
$routes->post('getItemsOnProcessNoReportAjax', 'Transaction\ReportsController::getItemsOnProcessNoReportAjax');
#stockTransferredReport 
$routes->get('stockTransferredReport', 'Transaction\ReportsController::stockTransferredReport');
$routes->post('getStockTransferredReportAjax', 'Transaction\ReportsController::getStockTransferredReportAjax');
#stockedReceivedReport 
$routes->get('stockedReceivedReport', 'Transaction\ReportsController::stockedReceivedReport');
$routes->post('getStockedReceivedReportAjax', 'Transaction\ReportsController::getStockedReceivedReportAjax');
#ledgerReport 
$routes->get('ledgerReport', 'Transaction\ReportsController::ledgerReport');
$routes->post('getLedgerReportAjax', 'Transaction\ReportsController::getLedgerReportAjax');
$routes->post('getLedgerForLedgerReportAjax', 'Transaction\ReportsController::getLedgerForLedgerReportAjax');

#agentReport 
$routes->get('agentReport', 'Transaction\ReportsController::agentReport');
$routes->post('getAgentReportAjax', 'Transaction\ReportsController::getAgentReportAjax');
#agentReport 
$routes->get('transporterReport', 'Transaction\ReportsController::transporterReport');
$routes->post('getTransporterReportAjax', 'Transaction\ReportsController::getTransporterReportAjax');
#srockLedger 
$routes->get('stockLedger', 'Transaction\ReportsController::stockLedger');
$routes->post('getStockLedgerReportAjax', 'Transaction\ReportsController::getStockLedgerReportAjax');


// =========================================== DASHBORD  ====================================================
$routes->post('getStockDashAjax', 'Transaction\ReportsController::getStockDashAjax');
$routes->post('purchaseEntryDashData', 'Transaction\ReportsController::purchaseEntryDashData');
$routes->post('monthlyAndYearlySalesAjax', 'Transaction\ReportsController::monthlyAndYearlySalesAjax');



// =========================================== sticker  ====================================================
$routes->get('rollSticker', 'Transaction\QRController::rollSticker');
$routes->post('printRollSticker', 'Transaction\QRController::getRollStickerAjax');
$routes->add('getRollStickerPrinted', 'Transaction\QRController::getRollStickerPrinted');

$routes->get('itemSticker', 'Transaction\QRController::itemSticker');
$routes->post('printItemSticker', 'Transaction\QRController::printItemSticker');

$routes->get('itemQRPrint', 'Transaction\QRController::itemQRPrint');
$routes->post('printItemQRCode', 'Transaction\QRController::printItemQRCode');


$routes->get('qrScanner', 'Transaction\QRController::qrScanner');
$routes->post('getQrBasedItemPcDataAjax', 'Transaction\QRController::getQrBasedItemPcDataAjax');
$routes->post('getTransactionHistory', 'Transaction\QRController::getTransactionHistory');
$routes->get('projectTableImplementation', 'FunctionalController::projectTableImplementation');

$routes->post('printPackingList', 'Transaction\PrintController::printPackingList');

//
// =========================================== Transaction  ====================================================
$routes->get('addPrePE', 'Transaction\AddPreviousDataController::addPrePE');
$routes->get('addPrePRE', 'Transaction\AddPreviousDataController::addPrePRE');
$routes->get('addPrePI', 'Transaction\AddPreviousDataController::addPrePI');
$routes->get('addPreSRI', 'Transaction\AddPreviousDataController::addPreSRI');
$routes->get('addPreProcessGrn', 'Transaction\AddPreviousDataController::addPreProcessGrn');

