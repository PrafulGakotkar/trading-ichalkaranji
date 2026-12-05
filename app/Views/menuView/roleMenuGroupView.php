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
</style>
<!-- Page Content -->
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-sm-12 xl-100">
                <div class="card">
                    <div class="card">
                        <div class="card-body">
                            <c class="card-title" style="font-size: large;">Manage Role Menu Group </c>
                            <c style="float: right;">
                                <a class="btn btn-primary btn-sm  newMenu" data-bs-toggle="modal" data-bs-target="#modal1">New
                                    Role Menu Group</a>
                            </c>
                            </h4>
                            <hr>
                            <table style="width:100%;" class="table-striped table ">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Menu Role Group Title</th>
                                        <th>Menu Role Group Description</th>
                                        <th>No of Menus</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="groupedMenuView">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end main content-->
<div id="modal1" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="saveMenuGroupForm">
                <div class="modal-header">
                    <h5>Role Menu Group Details</h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="input-field col-lg-8">
                            <div>
                                <label for="menuGroupName" class="form-label">Role Menu Group Title</label>
                                <input type="text" class="form-control" id="menuGroupName" name="menuGroupName" placeholder="Role Menu Group Title" required>
                            </div>
                        </div><!--end col-->

                        <div class="input-field col-sm-12 col-lg-12">
                            <div>
                                <label for="menuGroupReamrk" class="form-label">Role Menu Group Description</label>
                                <textarea class="form-control" name="menuGroupReamrk" id="menuGroupReamrk" cols="10" rows="4" placeholder=" Role Menu Group Description" style="border: none;border-bottom: 0.5px solid #9e9e9e;"></textarea>
                            </div>
                        </div>
                        <div class="input-field col-sm-12 col-lg-12" id="manipulateMenu">

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    <span id="fromBtnSpan">
                        <button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary  btn-sm">Save</button>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- JAVASCRIPT -->

<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    $(document).ready(function() {
        var spinnerRow = "<tr><td colspan='9'><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span></div></td></tr>";
        var spinner = "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>";

        menuSaveBtn = `<button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary btn-sm">Save</button>`;
        $(document).on('click', '.newMenu', function() {
            refreshMenuForm();
        })

        function refreshMenuForm() {
            $("form#saveMenuGroupForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            loadMenuList();
        }
        var menuListData;
        var menuGroupListData;
        getListMenu()

        function getListMenu() {
            $('#groupedMenuView').html(spinnerRow);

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
        //get List of Role Grouped
        getGroupedRoleData();

        function getGroupedRoleData() {
            var csrfToken = $('#csrf_token').val();
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getGroupedMenuRoleAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    menuGroupListData = data.menuGroupList;
                    loadMenuRoleGroupedList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }

        function loadMenuRoleGroupedList() {
            $('#groupedMenuView').html('');
            var output = '';
            var cnt = 1;
            $.each(menuGroupListData, function(index, val) {
                var editBtn = '<button type="button" class="btn btn-primary  btn-sm  border-round editRoleMenuGrouped" data-groupid="' + val.menuGroupId + '"><i class="bx bx-message-square-edit"></i> Edit</button>';
                var disableBtn = '<button type="button" class="btn-floating btn btn-primary  btn-sm disable blue" data-groupid="' + val.menuGroupId + '"><i class="fadeIn animated bx bx-check-circle"></i></button>';
                var enableBtn = '<button type="button" class="btn-floating btn btn-warning  btn-sm enable red"  data-groupid="' + val.menuGroupId + '"><i class="fadeIn animated bx bx-x-circle"></i></button>';
                var actBtn = val.menuGroupStatus == 1 ? disableBtn : enableBtn;
                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.menuGroupName}</td>
                                <td>${val.menuGroupReamrk}</td>
                                <td>${val.noOfMenus}</td>
                                <td>${editBtn} ${actBtn}</td>
                            </tr>`;
                cnt++;
            })
            $('#groupedMenuView').append(output);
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
                $('#manipulateMenu').html('');
                $.each(menu, function(index, zeroLevel) {
                    var level = zeroLevel.menuLevel;
                    var menuId = zeroLevel.menuId;
                    if (level == 0) {
                        var isDropDownMenu = zeroLevel.isDropDownMenu;
                        if (isDropDownMenu === '0') {
                            output += '<div class="menu-pad">' + bm + ' <label for="isDropDownMenu"><input class="form-check-input" data-id="' + zeroLevel.menuId + '"   id="menuId' + zeroLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + zeroLevel.menuId + '"><i class="' + zeroLevel.menuIcon + '"></i><span class="dropdown-title" data-i18n="' + zeroLevel.menuName + '">' + zeroLevel.menuName + '</label><span id="accessSpan' + zeroLevel.menuId + '"></span>';

                            output += '</div>';
                        } else if (isDropDownMenu === '1') {
                            output += '<div class="menu-pad">' + bm + ' <label for="isDropDownMenu"><input class="form-check-input" data-id="' + zeroLevel.menuId + '"   id="menuId' + zeroLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + zeroLevel.menuId + '"><i class="' + zeroLevel.menuIcon + '"></i><span class="dropdown-title" data-i18n="' + zeroLevel.menuName + '">' + zeroLevel.menuName + '</label><span id="accessSpan' + zeroLevel.menuId + '"></span>';

                            output += '</div>';
                        }

                        $.each(menu, function(index, firstLevel) {
                            var level1 = firstLevel.menuLevel;
                            var menuId1 = firstLevel.menuId;
                            var mappedLevel = firstLevel.menuMappedUnder;
                            if (level1 == 1 && mappedLevel == menuId) {
                                var dropdown1 = firstLevel.isDropDownMenu;
                                if (dropdown1 == 0) {
                                    output += '<div class=" menu-pad menu-first">\t\t' + fm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + firstLevel.menuId + '"   id="menuId' + firstLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + firstLevel.menuId + '"><span class="dropdown-title" data-i18n="' + firstLevel.menuName + '">' + firstLevel.menuName + '</label><span id="accessSpan' + firstLevel.menuId + '"></span>';
                                    output += '</div>';
                                } else if (dropdown1 == 1) {
                                    output += '<div class=" menu-pad menu-first">\t\t' + fm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + firstLevel.menuId + '"   id="menuId' + firstLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + firstLevel.menuId + '"><span class="dropdown-title" data-i18n="' + firstLevel.menuName + '">' + firstLevel.menuName + '</label><span id="accessSpan' + firstLevel.menuId + '"></span>';
                                    output += '</div>';
                                }

                                $.each(menu, function(index, secondLevel) {
                                    var level2 = secondLevel.menuLevel;
                                    var menuId2 = secondLevel.menuId;
                                    var mappedLevel2 = secondLevel.menuMappedUnder;

                                    if (level2 == 2 && menuId1 == mappedLevel2) {
                                        var dropdown2 = secondLevel.isDropDownMenu;

                                        if (dropdown2 == 0) {
                                            output += '<div class=" menu-pad menu-second ">\t\t\t\t' + sm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + secondLevel.menuId + '"   id="menuId' + secondLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + secondLevel.menuId + '"><span class="dropdown-title" data-i18n="' + secondLevel.menuName + '">' + secondLevel.menuName + '</label><span id="accessSpan' + secondLevel.menuId + '"></span>';

                                            output += '</div>';
                                        } else if (dropdown2 == 1) {
                                            output += '<div class=" menu-pad menu-second ">\t\t\t\t' + sm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + secondLevel.menuId + '"   id="menuId' + secondLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + secondLevel.menuId + '"><span class="dropdown-title" data-i18n="' + secondLevel.menuName + '">' + secondLevel.menuName + '</label><span id="accessSpan' + secondLevel.menuId + '"></span>';
                                            output += '</div>';
                                        }

                                        $.each(menu, function(index, thirdLevel) {
                                            var level3 = thirdLevel.menuLevel;
                                            var menuId3 = thirdLevel.menuId;
                                            var mappedLevel3 = thirdLevel.menuMappedUnder;

                                            if (level3 == 3 && menuId2 == mappedLevel3) {
                                                var dropdown3 = thirdLevel.isDropDownMenu;

                                                if (dropdown3 == 0) {
                                                    output += '<div class=" menu-pad menu-third">\t\t\t\t\t\t\t\t' + tm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + thirdLevel.menuId + '"   id="menuId' + thirdLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + thirdLevel.menuId + '"><span class="dropdown-title" data-i18n="' + thirdLevel.menuName + '">' + thirdLevel.menuName + '</label><span id="accessSpan' + thirdLevel.menuId + '"></span>';
                                                    output += '</div>';
                                                } else if (dropdown3 == 1) {
                                                    output += '<div class=" menu-pad menu-third">\t\t\t\t\t\t\t\t' + tm + '<label for="isDropDownMenu"><input class="form-check-input" data-id="' + thirdLevel.menuId + '"   id="menuId' + thirdLevel.menuId + '" type="checkbox" class="filled-in"><span></span></label><label class="form-check-label" for="menuId' + thirdLevel.menuId + '"><span class="dropdown-title" data-i18n="' + thirdLevel.menuName + '">' + thirdLevel.menuName + '</label><span id="accessSpan' + thirdLevel.menuId + '"></span>';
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
            $('#manipulateMenu').append(output);
        }
        $(document).on('change', '.form-check-input', function() {
            var menuIdHere = $(this).attr('data-id');
            var value = '';
            if ($(this).is(":checked")) {
                loadAccessDropDown(menuIdHere, value);
            } else {
                $('#accessSpan' + menuIdHere).html('');
            }
            checkCheckedValues();
        })

        function loadAccessDropDown(menuId, value) {
            var output = '';
            output += `<select class="browser-default access-select" id="mapped_excess${menuId}" required>
                            <option value="1">View</option>
                            <option value="2">+ Add</option>
                            <option value="3">+ Edit</option>
                            <option value="4">+ Delete</option>
                       </select>`;
            $('#accessSpan' + menuId).html(output);
            $('#mapped_excess' + menuId).select();
            if (value) {
                $('#mapped_excess' + menuId).val(value).select();
            }
        }

        function checkCheckedValues() {
            console.log(selectedMenu);
            console.log(selectedAccess);
        }

        $('form#saveMenuGroupForm').submit(function(e) {
            e.preventDefault();
            var csrfToken = $('#csrf_token').val();
            var formData = new FormData();
            formData.append('menuGroupName', $('#menuGroupName').val());
            formData.append('menuGroupReamrk', $('#menuGroupReamrk').val());
            var selectedMenu = [];
            var selectedAccess = [];
            $(":checkbox:checked").each(function() {
                var checkbox = $(this);
                var menuId = checkbox.data("id");
                var accessValue = $('#mapped_excess' + menuId).val();
                // Push the object to the array
                selectedMenu.push(menuId);
                selectedAccess.push(accessValue);
            });
            formData.append('selectedMenu', selectedMenu);
            formData.append('selectedAccess', selectedAccess);
            console.log(formData);
            if (selectedMenu.length == 0) {
                showNotification("Please select atleast single menu to assigned under role group.", 'success')
            } else {
                var subType = $('.menuSubmitBtn').attr('data-value');
                if (subType == 'save') {
                    $.ajax({
                        url: '/saveRoleMenuGroupAjax',
                        data: formData,
                        method: 'post',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        success: function(data) {
                            //get the list of saved data
                            menuGroupListData = data.menuGroupList;
                            loadMenuRoleGroupedList();
                            refreshMenuForm();
                            $('#modal1').modal('hide')
                            showNotification("Menu Role Group Added.", 'success')
                        },
                        error: function(xhr) {
                            showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                        }
                    })
                } else {
                    var menuGroupId = $('.menuSubmitBtn').attr('data-menu');
                    formData.append('menuGroupId', menuGroupId);

                    $.ajax({
                        url: '/updateRoleMenuGroupAjax',
                        data: formData,
                        method: 'post',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        success: function(data) {
                            //get the list of saved data
                            menuGroupListData = data.menuGroupList;
                            loadMenuRoleGroupedList();
                            refreshMenuForm();
                            $('#modal1').modal('hide')
                            showNotification("Menu Role Group Updated.", 'success')
                        },
                        error: function(xhr) {
                            showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                        }
                    })
                }
            }

        })

        $(document).on('click', '.disable', function() {
            var groupid = $(this).attr('data-groupid');
            var updatedStatus = 0;
            if (confirm('Do you wan to disable the menu role group ?')) {
                changeStatus(groupid, updatedStatus);
            }
        })
        $(document).on('click', '.enable', function() {
            var groupid = $(this).attr('data-groupid');
            var updatedStatus = 1;
            if (confirm('Do you wan to enable the menu role group ?')) {
                changeStatus(groupid, updatedStatus);
            }
        })

        function changeStatus(groupid, updatedStatus) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/changeMenuGroupStatus",
                method: "POST",
                data: {
                    groupid: groupid,
                    updatedStatus: updatedStatus,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    menuGroupListData = data.menuGroupList;
                    loadMenuRoleGroupedList();
                    showNotification("Menu Role Group Status Updated.", 'success')

                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            })
        } //end of changeStatus function
        var editButton = '<i class="bx bx-message-square-edit"></i> Edit';
        $(document).on('click', '.editRoleMenuGrouped', function() {
            var groupid = $(this).attr('data-groupid');
            var csrfToken = $('#csrf_token').val();
            $(this).html(spinner);
            $.ajax({
                url: "/getMenuGroupedRoleDataAjax",
                method: "POST",
                data: {
                    groupid: groupid,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    menuGroupRoleData = data.menuGroupRole;
                    selectedMenuData = data.selectedMenuData;
                    $('#menuGroupName').val(selectedMenuData.menuGroupName);
                    $('#menuGroupReamrk').val(selectedMenuData.menuGroupReamrk);
                    loadMenuRoleGroupedListUpdate(menuGroupRoleData);
                    $('#modal1').modal('show')
                    menuUpdateBtn = `<button type="submit" data-value="update" class="menuSubmitBtn btn btn-primary  btn-sm"  data-menu ="${groupid}">Update</button>`;
                    $('#fromBtnSpan').html(menuUpdateBtn);
                    $('.editRoleMenuGrouped').html(editButton);
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    $('.editRoleMenuGrouped').html(editButton);
                }
            })
        })

        function loadMenuRoleGroupedListUpdate(menuGroupRoleData) {
            loadMenuList();
            if (menuGroupRoleData.length > 0) {
                $.each(menuGroupRoleData, function(ind, val) {
                    menuId = val.mapped_menuId;
                    accessLevel = val.mapped_excess;
                    $('#menuId' + menuId).prop('checked', true);
                    loadAccessDropDown(menuId, accessLevel)
                })
            }
        }
    })
</script>