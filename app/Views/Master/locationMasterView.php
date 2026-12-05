<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div class="page-wrapper">
    <div class="page-content">
        <div class="card">
            <div class="card-header px-4 py-3">
                <h4 class="card-title"><?php echo  $userData->menuRemark; ?>
                    <c style="float: right;"><input type="button" class="btn btn-primary btn-sm grey addLocation" data-bs-toggle="modal" data-bs-target="#locationModal" value="+ Location"></c>
                    <c style="float: right;"><input type="button" class="btn btn-primary btn-sm grey addDis" data-bs-toggle="modal" data-bs-target="#roomModal" value="Rooms"></c>

                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <input class="form-control" type="text" name="searchName" id="searchName" placeholder="Search By Location Name">
                    </div>
                    <div class="col-lg-12 dataTables_wrapper no-footer scrolldiv">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Floor <select name="roomType" id="roomType" required>
                                            <option value="">All</option>
                                            <?php foreach (locationType as $key => $val) {
                                                echo '<option value="' . $key . '">' . $val . '</option>';
                                            } ?>
                                        </select> </th>
                                    <th>Room No Name</th>
                                    <th>Location</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="appendTable">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Location Modal -->
<div id="locationModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="locationForm">
                <div class="modal-header pt-2">
                    <h5 class="modal-title">Add Location
                    </h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="yarnDataSelected">
                        <div class="row">
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class="form-label" for="loc_name">Name of Location</label>
                                <input class="form-control " type="text" name="loc_name" id="loc_name" placeholder="Name of Location" required>
                            </div>
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class="form-label" for="loc_room_id">Room</label>
                                <select class="form-control" name="loc_room_id" id="loc_room_id" required></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="form-group col-lg-12 col-sm-12">
                        <span id="btnPosition"></span>
                        <button type="button" class="btn btn-primary btn-sm modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Room Modal -->
<div id="roomModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header pt-2">
                <h5 class="modal-title">Manage Rooms
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="roomDataSelected">
                    <form id="roomForm">
                        <div class="row">
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class=" form-label" for="room_name">Room No / Name</label>
                                <input class="form-control " type="text" name="room_name" id="room_name" required>
                            </div>
                            <div class="form-group col-lg-6 col-sm-12">
                                <label class=" form-label" for="room_type">Floor</label>
                                <select class="form-control" name="room_type" id="room_type" required>
                                    <?php foreach (locationType as $key => $val) {
                                        echo '<option value="' . $key . '">' . $val . '</option>';
                                    } ?>
                                </select>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <span id="btnPositionRoom"></span>
                            </div>
                        </div>

                    </form>
                    <hr>
                    <div class="row">
                        <div class="col s12 dataTables_wrapper no-footer scrolldiv">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Room Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="appendRoomTable">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="form-group col-lg-12 col-sm-12">
                    <button type="button" class="btn btn-primary btn-sm modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script src="pages_js/common_fun_js/location_master_page.js"></script>