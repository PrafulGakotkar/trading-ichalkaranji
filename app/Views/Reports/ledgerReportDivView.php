<div class="card">
    <div class="card-header ">
        <div class=" d-flex align-baseline justify-content-between">
            <h5 class="mb-0"> Ledger Report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row" id='ledgerReportCard'>
            <div class="col col-lg-4">
                <input class="form-control digits" type="text" placeholder="Date Range" id="dateRangeLedgerReport" >
            </div>
            <div class="col col-lg-2">
                <select class="form-select select2" id="selectShop" required>
                    <?php
                    if ($userData->userRole <= 2) {
                        echo ' <option selected value="All">All</option>';
                        if (!empty($shopData)) {
                            foreach ($shopData as $shop) {
                                echo '<option value="' . $shop->compId . '">' . $shop->compName . '</option>';
                            }
                        }
                    } else {
                        echo '<option value="' . $userData->defaultShopId . '">' . $userData->compName . '</option>';
                    } ?>
                </select>
            </div>
            <div class="col col-lg-2">
                <select class="form-control select2" name="ledgerListForLedger" id="ledgerListForLedger" required>

                </select>
            </div>
            <div class="col col-lg-2">
                <button type="submit" id="getLegerReportBtn" class="btn btn-primary btn-sm m-1 searchBtn">Get Ledger Report</button>
            </div>
        
            <div class="col col-lg-2" id="ledgerReportOption">
            </div>
        </div>
        <hr style=" border-top: 1px solid #000000;">
        <div class="table-responsive" id="legReportWrapper">


        </div>
    </div>
</div>