<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<!-- Modal Structure -->

<style>
    .rounded-pill {
        font-size: inherit;
        border: none;
    }

    .fa {
        font-size: large;
    }

    [class^="pe-7s-"] {
        font-size: x-large;
    }

    .menu-pad {
        display: flex;
        align-items: center;
        padding: 3px;
        gap: 10px;
    }

    .menu-pad a {
        display: flex;
        align-items: center;
    }

    .menu-first {
        padding-left: 35px;
    }

    .menu-second {
        padding-left: 70px;
    }

    .menu-third {
        padding-left: 95px;
    }

    .menu-fourth {
        padding-left: 130px;
    }

    .dropdown-title {
        font-size: medium;
    }

    .border-round {
        z-index: 0;
    }

    /*======= Badge-color CSS starts ======= */

    .badge-primary {
        background-color: #007bff;
        color: #fff;
    }

    .badge-secondary {
        background-color: #6c757d;
        color: #fff;
    }

    .badge-success {
        background-color: #28a745;
        color: #fff;
    }

    .badge-danger {
        background-color: #dc3545;
        color: #fff;
    }

    .badge-info {
        background-color: #17a2b8;
        color: #fff;
    }

    .badge-dark {
        background-color: #343a40;
        color: #fff;
    }

    .badge-light {
        background-color: #f8f9fa;
        color: #212529;
        /* Theme body font color */
    }

    .badge-warning {
        background-color: #ffc107;
        color: #fff;
    }

    /*======= Badge-color CSS ends ======= */
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-sm-12 xl-100">
                <div class="card">
                    <div class="card-body">
                        <c class="card-title" style="font-size: large;"><?php echo  $userData->menuRemark; ?></c>
                        <c style="float: right;">
                            <button type="button" class="btn btn-outline-primary btn-sm checkMissingMenus">Check Missing / Seed</button>
                            <a class="btn btn-primary btn-sm addMenu" data-bs-toggle="modal" data-bs-target="#menuModal">Add Menu</a>
                        </c>
                        <hr>
                        <div class="alert alert-warning outline">
                            <p style="margin: 0px !important;"> You can modify the menu by changing its name, placement, position, and
                                enable or disable it according to your preferences. Feel free to tailor
                                these settings to meet your specific requirements .</p>
                        </div>
                        <div class="alert alert-secondary outline">
                            <p style="margin: 0px !important;"> Be cautious when configuring the <b>controller</b> and <b>dropdown</b>
                                attributes for the menu. If they are set incorrectly, the menu may not function as expected.</p>
                        </div>
                        <div class="row">
                            <div class="col l3"><button type="button" class="badge rounded-pill badge-primary">BM</button> - Base Menu
                            </div>
                            <div class="col l3"><button type="button" class="badge rounded-pill badge-secondary">FM</button> - 1<sup>st</sup>
                                level Menu</div>
                            <div class="col l3"><button type="button" class="badge rounded-pill badge-success">SM</button> - 2<sup>nd</sup>
                                level Menu</div>
                            <div class="col l3"><button type="button" class="badge rounded-pill badge-info">TM</button> - 3<sup>rd</sup>
                                level Menu</div>
                        </div>
                        <hr>
                        <div>
                            <div class="mb-3" id="menuData">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end main content-->
<div id="menuModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Manage Menu Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="saveMenuForm">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="input-field col-lg-8">
                                <div>
                                    <label for="menuName" class="form-label">Menu Name</label>
                                    <input type="text" class="form-control" id="menuName" name="menuName" placeholder="Menu Name" required>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-3 col-lg-4">
                                <p class="active" for="fn" id="menuTitle">Select For Dropdown Menu</p>
                                <label class="active" for="fn" id="menuTitle">Is Dropdown</label>
                                <input id="isDropDownMenu" type="checkbox" class="filled-in">
                            </div>

                            <div class="input-field col-sm-12 col-lg-6">
                                <div>
                                    <label for="menuLevel" class="form-label">Menu Level / Position</label>
                                    <select class=" form-control" name="menuLevel" id="menuLevel" required>
                                        <option value="">Please Select Level</option>
                                        <?php foreach (menuLevel as $key => $value) { ?>
                                            <option data-key="<?php echo $key; ?>" value="<?php echo $key; ?>">
                                                <?php echo $value; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-12 col-lg-6">
                                <div>
                                    <label for="menuMappedUnder" class="form-label">Stacked Under</label>
                                    <select class="form-control" name="menuMappedUnder" id="menuMappedUnder">
                                        <option value="">Please Select Level First</option>
                                    </select>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-12 col-lg-6">
                                <div>
                                    <label for="menuController" class="form-label">Controller Name / Dropdown Trigger
                                        Name</label>
                                    <input type="text" class="form-control" id="menuController" name="menuController" placeholder="Controller Name / Dropdown Trigger Name" required>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-12 col-lg-6">
                                <div>
                                    <label for="menuIcon" class="form-label">Icon (Applicable to 0<sup>th</sup> level
                                        menu)</label>
                                    <input type="text" class="form-control" id="menuIcon" name="menuIcon" placeholder="Icon for 0th level menu eg. ph-gauge" readonly required>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-12 col-lg-6">
                                <div>
                                    <label for="menuRemark" class="form-label">Remark</label>
                                    <input type="text" class="form-control" id="menuRemark" name="menuRemark" placeholder="Remark" required>
                                </div>
                            </div><!--end col-->
                            <div class="input-field col-sm-12 col-lg-12">
                                # for Icons you may refer to <a href="https://fonts.google.com/icons" target="_new">https://fonts.google.com/icons</a> <br>
                            </div>
                        </div><!--end row-->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        <span id="fromBtnSpan">
                            <button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary">Save</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div id="seedMenuModal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Check Missing / Seed Menus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2">Scans page routes (like news_adv). Selected menus are added and mapped to <b>Super Admin</b> and <b>Admin</b> role groups.</p>
                <div class="mb-2 d-flex flex-wrap gap-2 align-items-center justify-content-between">
                    <div>
                        <label class="form-check-label me-2"><input type="checkbox" id="seedSelectAll" checked> Select all with view</label>
                        <small class="text-muted" id="seedSummary"></small>
                    </div>
                    <div style="min-width:220px">
                        <select class="form-select form-select-sm" id="seedParentMenu">
                            <option value="">— Use suggested parent —</option>
                        </select>
                    </div>
                </div>
                <div id="seedMissingList" style="max-height:420px; overflow:auto;">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btnSeedSelected" disabled><i class="bx bx-plus"></i> Add Selected Menus</button>
            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    $(document).ready(function() {

        var spinnerRow = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'`;
        menuSaveBtn = `<button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary">Save</button>`;
        $(document).on('click', '.newMenu', function() {
            refreshMenuForm();
        })
        $(document).on('keydown', function(e) {
            if (e.altKey && e.key.toLowerCase() === 'n') {
                if (!$('#menuModal').hasClass('show')) {
                    refreshMenuForm();
                    $('#menuModal').modal('show');
                }
            }
        });

        function refreshMenuForm() {
            $("form#saveMenuForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $('#menuMappedUnder').html('<option value="">Please Select Level First</option>');
            $('#menuIcon').attr('readonly');
        }
        var menuListData;
        $('form#saveMenuForm').submit(function(e) {
            e.preventDefault();
            if ($('#isDropDownMenu').is(":checked")) {
                isDropDownMenu = 1;
            } else {
                isDropDownMenu = 0;
            }
            var formValues = $(this).serialize() + '&isDropDownMenu=' + isDropDownMenu;
            var subType = $('.menuSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveMenuDataAjax',
                    data: formValues,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        menuListData = data.menuList;
                        loadMenuList()
                        refreshMenuForm();
                        $('#menuModal').modal('hide')
                        showNotification("Menu Added", 'success')
                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            } else {
                var menu = $('.menuSubmitBtn').attr('data-menu');
                $.ajax({
                    type: 'POST',
                    url: 'updateMenuDataAjax',
                    data: formValues + '&id=' + menu,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        menuListData = data.menuList;
                        loadMenuList()
                        refreshMenuForm();
                        $('#menuModal').modal('hide')
                        showNotification("Menu Updated", 'success')
                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            }
        })
        getListMenu()

        function getListMenu() {
            $('#menuData').html(spinnerRow);
            var csrfToken = $('#csrf_token').val();
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListOfMenuAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    menuListData = data.menuList;
                    loadMenuList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }
        const bm = '<button type="button" class="badge rounded-pill badge-primary">BM</button>';
        const fm = '<button type="button" class="badge rounded-pill badge-secondary">FM</button>';
        const sm = '<button type="button" class="badge rounded-pill badge-success">SM</button>';
        const tm = '<button type="button" class="badge rounded-pill badge-info">TM</button>';

        function loadMenuList() {
            var menu = menuListData;
            var dropdown2 = '';
            var dropdown3 = '';
            var dropdown4 = '';
            var dropdown5 = '';
            var output = '';

            if (menu.length > 0) {
                $('#menuData').html('');
                $.each(menu, function(index, zeroLevel) {
                    var level = zeroLevel.menuLevel;
                    var menuId = zeroLevel.menuId;
                    if (level == 0) {
                        var isDropDownMenu = zeroLevel.isDropDownMenu;
                        if (isDropDownMenu === '0') {
                            output += '<div class="menu-pad">' + bm + '<a href="' + zeroLevel.menuController + '"><i class="' + zeroLevel.menuIcon + '"></i><span><span class="dropdown-title" data-i18n="' + zeroLevel.menuName + '">' + zeroLevel.menuName + '</a></span></a></td><i class="btn-menu fadeIn animated bx bx-message-square-edit  modal-trigger updateMenu"   data-id="' + menuId + '" data-level="' + level + '" value="Upd" ></i>';

                            if (zeroLevel.menuStatus === '1') {
                                output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId + '" value="Dis"></i>';
                            } else {
                                output += '<i class="fadeIn animated bx bx-x-circle  btn-menu enable red-text" data-id="' + menuId + '" value="Ena"></i>';
                            }
                            output += '</div>';
                        } else if (isDropDownMenu === '1') {
                            output += '<div class="menu-pad">' + bm + '<a href="Javascript:void(0)" data-target="' + zeroLevel.menuController + '"><i class="' + zeroLevel.menuIcon + '"></i><span><span class="dropdown-title" data-i18n="' + zeroLevel.menuName + '">' + zeroLevel.menuName + '</span><i class="fa fa-angle-right "></i></span></a></td><i class="btn-menu fadeIn animated bx bx-message-square-edit   modal-trigger updateMenu"   data-id="' + menuId + '" data-level="' + level + '" value="Upd" ></i>';

                            if (zeroLevel.menuStatus === '1') {
                                output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId + '" value="Dis"></i>';
                            } else {
                                output += '<i class="fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId + '" value="Ena"></i>';
                            }

                            output += '</div>';
                        }

                        $.each(menu, function(index, firstLevel) {
                            var level1 = firstLevel.menuLevel;
                            var menuId1 = firstLevel.menuId;
                            var mappedLevel = firstLevel.menuMappedUnder;
                            if (level1 == 1 && mappedLevel == menuId) {
                                var dropdown1 = firstLevel.isDropDownMenu;
                                if (dropdown1 == 0) {
                                    output += '<div class="menu-pad menu-first">\t\t' + fm + '<a href="' + firstLevel.menuController + '"><span data-i18n="' + firstLevel.menuName + '">' + firstLevel.menuName + '</span></a><i class="btn-menu fadeIn animated bx bx-message-square-edit updateMenu"   data-id="' + menuId1 + '" data-level="' + level1 + '" value="Upd" ></i>';
                                    if (firstLevel.menuStatus == 1) {
                                        output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId1 + '" value="Dis"></i>';
                                    } else {
                                        output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId1 + '" value="Ena"></i>';
                                    }
                                    output += '</div>';
                                } else if (dropdown1 == 1) {
                                    output += '<div class="menu-pad menu-first">\t\t' + fm + '<a class="dropdownSub-menu" href="Javascript:void(0)" data-target="' + firstLevel.menuController + '"><span data-i18n="' + firstLevel.menuName + '">' + firstLevel.menuName + '</span><i class="fa fa-angle-right"></i></a><i class="btn-menu fadeIn animated bx bx-message-square-edit updateMenu"   data-id="' + menuId1 + '" data-level="' + level1 + '" value="Upd" ></i>';

                                    if (firstLevel.menuStatus == 1) {
                                        output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId1 + '" value="Dis"></i>';
                                    } else {
                                        output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId1 + '" value="Ena"></i>';
                                    }
                                    output += '</div>';
                                }

                                $.each(menu, function(index, secondLevel) {
                                    var level2 = secondLevel.menuLevel;
                                    var menuId2 = secondLevel.menuId;
                                    var mappedLevel2 = secondLevel.menuMappedUnder;

                                    if (level2 == 2 && menuId1 == mappedLevel2) {
                                        var dropdown2 = secondLevel.isDropDownMenu;

                                        if (dropdown2 == 0) {
                                            output += '<div class="menu-pad menu-second ">\t\t\t\t' + sm + '<a href="' + secondLevel.menuController + '"><span data-i18n="' + secondLevel.menuName + '">' + secondLevel.menuName + '</span></a><i class="btn-menu fadeIn animated bx bx-message-square-edit updateMenu"   data-id="' + menuId2 + '" data-level="' + level2 + '" value="Upd" ></i>';
                                            if (secondLevel.menuStatus == 1) {
                                                output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId2 + '" value="Dis"></i>';
                                            } else {
                                                output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId2 + '" value="Ena"></i>';
                                            }
                                            output += '</div>';
                                        } else if (dropdown2 == 1) {
                                            output += '<div class="menu-pad menu-second ">\t\t\t\t' + sm + '<a class="dropdownSub-menu-2" href="Javascript:void(0)" data-target="' + secondLevel.menuController + '"><span data-i18n="' + secondLevel.menuName + '">' + secondLevel.menuName + '</span><i class="fa fa-angle-right"></i></a></td><i class="btn-menu fadeIn animated bx bx-check-circle disable modal-trigger updateMenu"   data-id="' + menuId2 + '" data-level="' + level2 + '" value="Upd" ></i>';
                                            if (secondLevel.menuStatus == 1) {
                                                output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId2 + '" value="Dis"></i>';
                                            } else {
                                                output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId2 + '" value="Ena"></i>';
                                            }
                                            output += '</div>';
                                        }

                                        $.each(menu, function(index, thirdLevel) {
                                            var level3 = thirdLevel.menuLevel;
                                            var menuId3 = thirdLevel.menuId;
                                            var mappedLevel3 = thirdLevel.menuMappedUnder;

                                            if (level3 == 3 && menuId2 == mappedLevel3) {
                                                var dropdown3 = thirdLevel.isDropDownMenu;

                                                if (dropdown3 == 0) {
                                                    output += '<div class="menu-pad menu-third">\t\t\t\t\t\t\t\t' + tm + '<a href="' + thirdLevel.menuController + '"><span data-i18n="' + thirdLevel.menuName + '">' + thirdLevel.menuName + '</span></a><i class="btn-menu fadeIn animated bx bx-message-square-edit updateMenu"   data-id="' + menuId3 + '" data-level="' + level3 + '" value="Upd" ></i>';
                                                    if (thirdLevel.menuStatus == 1) {
                                                        output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId3 + '" value="Dis"></i>';
                                                    } else {
                                                        output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId3 + '" value="Ena"></i>';
                                                    }
                                                    output += '</div>';
                                                } else if (dropdown3 == 1) {
                                                    output += '<div class="menu-pad menu-third">\t\t\t\t\t\t\t\t' + tm + '<a class="dropdownSub-menu-3" href="Javascript:void(0)" data-target="' + thirdLevel.menuController + '"><span data-i18n="' + thirdLevel.menuName + '">' + thirdLevel.menuName + '</span><i class="fa fa-angle-right"></i></a><i class="btn-menu fadeIn animated bx bx-message-square-edit updateMenu"   data-id="' + menuId3 + '" data-level="' + level3 + '" value="Upd" ></i>';
                                                    if (thirdLevel.menuStatus == 1) {
                                                        output += '<i class="fadeIn animated bx bx-check-circle disable" data-id="' + menuId3 + '" value="Dis"></i>';
                                                    } else {
                                                        output += '<i class=" fadeIn animated bx bx-x-circle btn-menu enable red-text" data-id="' + menuId3 + '" value="Ena" ></i>';
                                                    }

                                                    output += '</div>';
                                                }
                                                output += '</ul></li>';
                                            }
                                        });
                                        output += '</ul></li>';
                                    }
                                });
                                output += '</ul></li>';
                            }
                        });
                    }

                });
            }
            $('#menuData').append(output);
        }

        // Initialize an empty object to store the grouped data

        $(document).on('change', '#menuLevel', function() {
            var selectedLevel = $('#menuLevel').val();
            // alert(selectedLevel);
            if (selectedLevel != '') {
                if (selectedLevel == 0) {
                    $("#menuMappedUnder").html('<option value="">For 0th Level, Mapping Isn\'t Available</option>');
                    $("#menuMappedUnder").attr('disabled', 'disabled');
                    $('#menuIcon').prop("disabled", false);
                    $('#menuIcon').removeAttr("readonly", false);

                } else {
                    $("#menuIcon").attr('disabled', 'disabled');
                    $('#menuIcon').val('');
                    $('#menuMappedUnder').prop("disabled", false);
                    appendListOfMenuBasedOnLevelForSelection(selectedLevel);
                }
            } else {
                $("#menuMappedUnder").html('<option value="">Please Select Level First</option>');
                $('#menuMappedUnder').prop("disabled", false);
                $('#menuIcon').val('');
            }
        })

        function appendListOfMenuBasedOnLevelForSelection(selectedLevel) {
            var cnt = 1;
            var validateMenuLevel = parseInt(selectedLevel) - 1;
            $("#menuMappedUnder").html('');
            $.each(menuListData, function(key, val) { //const [key, value] of Object.entries(test)
                if (val.menuLevel == validateMenuLevel && val.isDropDownMenu == 1) {
                    $('#menuMappedUnder').append('<option value="' + val.menuId + '">' + val.menuName + '=>' + val.menuRemark + '</option>');
                    cnt++;
                }
            });
            $("#menuMappedUnder").select();
            if (cnt == '1') {
                showNotification("Dropdown menu at level " + validateMenuLevel + " is not available ", 'success')

            }
        }

        // Upon click Edit Menu btn
        $(document).on('click', '.updateMenu', function() {
            var menuId = $(this).attr('data-id');
            const foundMenuData = menuListData.find(menuDa => menuDa.menuId == menuId);
            if (foundMenuData.menuLevel == 0) {
                $("#menuMappedUnder").html('<option value="">For 0th Level, Mapping Isn\'t Available</option>');
                $("#menuMappedUnder").attr('disabled', 'disabled');
                $('#menuIcon').prop("disabled", false);
                $('#menuIcon').removeAttr("readonly", false);

            } else {
                $("#menuIcon").attr('disabled', 'disabled');
                $('#menuIcon').val('');
                $('#menuMappedUnder').prop("disabled", false);
                appendListOfMenuBasedOnLevelForSelection(foundMenuData.menuLevel)
            }
            dropdownValue = foundMenuData.isDropDownMenu;
            if (dropdownValue == 1) {
                $('#isDropDownMenu').prop('checked', true);
            } else if (dropdownValue == 0) {
                $('#isDropDownMenu').prop('checked', false);
            }
            $('#menuName').val(foundMenuData.menuName);
            $('#menuLevel').val(foundMenuData.menuLevel);
            $('#menuMappedUnder').val(foundMenuData.menuMappedUnder);
            $('#menuController').val(foundMenuData.menuController);
            $('#menuIcon').val(foundMenuData.menuIcon);
            $('#menuRemark').val(foundMenuData.menuRemark);
            menuUpdateBtn = `<button type="submit" data-value="update" class="menuSubmitBtn btn btn-primary"  data-menu ="${foundMenuData.menuId}">Update</button>`;
            $('#fromBtnSpan').html(menuUpdateBtn);
            $('#menuModal').modal('show');
        })


        $(document).on('click', '.disable', function() {
            var menuId = $(this).attr('data-id');
            var updatedStatus = 0;
            if (confirm('Do you wan to disable the menu ?')) {
                changeStatus(menuId, updatedStatus);
            }
        })
        $(document).on('click', '.enable', function() {
            var menuId = $(this).attr('data-id');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the menu ?')) {
                changeStatus(menuId, updatedStatus);
            }
        })

        function fillSeedParentOptions() {
            var parentOpts = '<option value="">— Use suggested parent —</option>';
            if (menuListData) {
                $.each(menuListData, function(i, m) {
                    if (m.isDropDownMenu == '1' && m.menuStatus != 0) {
                        parentOpts += '<option value="' + m.menuId + '">' + m.menuName + ' (L' + m.menuLevel + ')</option>';
                    }
                });
            }
            $('#seedParentMenu').html(parentOpts);
        }

        function renderMissingRoutes(missing, existingCount) {
            if (!missing || missing.length === 0) {
                $('#seedMissingList').html('<div class="alert alert-success mb-0">All discoverable page menus are already present. Nothing to seed.</div>');
                $('#btnSeedSelected').prop('disabled', true);
                $('#seedSummary').text((existingCount || 0) + ' menus exist, 0 missing');
                return;
            }
            var html = '';
            $.each(missing, function(i, route) {
                var viewBadge = route.viewExists ?
                    '<span class="badge bg-success ms-1" title="View found">view</span>' :
                    '<span class="badge bg-danger ms-1" title="View not found">no view</span>';
                html += '<div class="d-flex align-items-center py-1 border-bottom">';
                html += '<input type="checkbox" class="form-check-input seed-check me-2" data-controller="' + route.controller + '" data-name="' + $('<div>').text(route.name).html() + '" data-icon="' + (route.icon || '') + '" data-parent="' + (route.parent || '') + '" data-dropdown="' + (route.dropdown ? '1' : '0') + '"' + (route.viewExists ? ' checked' : '') + '>';
                html += '<i class="' + (route.icon || 'bx bx-circle') + ' me-2 text-muted"></i>';
                html += '<span class="flex-grow-1"><b>' + $('<div>').text(route.name).html() + '</b>';
                if (route.parentName) html += ' <span class="badge bg-secondary">under ' + $('<div>').text(route.parentName).html() + '</span>';
                html += viewBadge + '</span>';
                html += '<code class="text-muted small">/' + route.controller + '</code>';
                html += '</div>';
            });
            $('#seedMissingList').html(html);
            $('#btnSeedSelected').prop('disabled', false);
            $('#seedSummary').text((existingCount || 0) + ' menus exist, ' + missing.length + ' missing');
        }

        $(document).on('click', '.checkMissingMenus', function() {
            $('#seedMissingList').html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm"></span> Checking routes...</div>');
            $('#btnSeedSelected').prop('disabled', true);
            $('#seedSummary').text('');
            fillSeedParentOptions();
            $('#seedMenuModal').modal('show');
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                type: 'POST',
                url: 'checkMissingMenusAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status == 403) {
                        $('#seedMissingList').html('<div class="alert alert-danger mb-0">Not allowed</div>');
                        return;
                    }
                    if (data.menuList) {
                        menuListData = data.menuList;
                        loadMenuList();
                        fillSeedParentOptions();
                    }
                    renderMissingRoutes(data.missing || [], data.existingCount || 0);
                },
                error: function(xhr) {
                    $('#seedMissingList').html('<div class="alert alert-danger mb-0">Something is wrong, Error Code: ' + xhr.status + '</div>');
                }
            });
        });

        $(document).on('change', '#seedSelectAll', function() {
            var checked = $(this).is(':checked');
            $('.seed-check').each(function() {
                if (checked) {
                    if ($(this).closest('div').find('.badge.bg-success').length) {
                        $(this).prop('checked', true);
                    }
                } else {
                    $(this).prop('checked', false);
                }
            });
        });

        $(document).on('click', '#btnSeedSelected', function() {
            var selected = [];
            $('.seed-check:checked').each(function() {
                selected.push({
                    controller: $(this).data('controller'),
                    name: $(this).data('name'),
                    icon: $(this).data('icon'),
                    parent: $(this).data('parent') || '',
                    dropdown: $(this).data('dropdown') == 1
                });
            });
            if (!selected.length) {
                showNotification('Select at least one menu to add', 'warning');
                return;
            }
            var btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Adding...');
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                type: 'POST',
                url: 'seedMissingMenusAjax',
                data: {
                    routes: JSON.stringify(selected),
                    parentMenuId: $('#seedParentMenu').val() || 0
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        menuListData = data.menuList;
                        loadMenuList();
                        $('#seedMenuModal').modal('hide');
                        showNotification((data.addedCount || 0) + ' menu(s) added & assigned to Super Admin / Admin', 'success');
                    } else {
                        showNotification(data.message || data.msg || 'Unable to seed menus', 'danger');
                    }
                    btn.prop('disabled', false).html('<i class="bx bx-plus"></i> Add Selected Menus');
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bx bx-plus"></i> Add Selected Menus');
                    showNotification('Something is wrong, Error Code: ' + xhr.status, 'danger');
                }
            });
        });

        function changeStatus(menuId, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/changeMenuStatus",
                method: "POST",
                data: {
                    menuId: menuId,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    menuListData = data.menuList;
                    loadMenuList()
                    refreshMenuForm();
                    showNotification("Menu Updated ", 'success')
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')

                }
            })
        } //end of changeStatus function
    })
</script>