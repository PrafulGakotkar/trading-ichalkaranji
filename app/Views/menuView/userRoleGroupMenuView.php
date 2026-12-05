<?php echo view('commFile/header'); ?>
<link rel="stylesheet" type="text/css" href="assets/css/custom.css">
<?php echo view('commFile/navbar'); ?>
<style>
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
                    <div class="card-body">
                        <c class="card-title">User Role Access Management </c>
                        <c style="float: right;">
                            <a class="btn btn-primary newMenu btn-sm" data-bs-toggle="modal" data-bs-target="#menuGroupModal">Default Access Role Based</a>
                        </c>
                        </h4>
                        <hr>
                        <div class=" table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>User Name</th>
                                        <th>User Role <select class="access-select" name="role" id="role">
                                                <option value="">All</option>
                                                <?php
                                                foreach (roleArray as $key => $val) {
                                                    echo '<option value="' . $key . '">' . $val . '</option>';
                                                }
                                                ?>
                                            </select></th>
                                        <th>User Access Role Group</th>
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
<!-- Mange Auto Allocation Menu Specific User -->
<div id="userMenuGroupModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="saveUserMenuAllocatedForm">
                <div class="modal-header">
                    <h5>Manager User Role Menu Group Allocation</h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col l8">
                            <div>
                                <label for="userNameRef" class="form-label">User Name</label>
                                <input type="text" class="form-control" id="userNameRef" placeholder="User Name" readonly>
                                <input type="hidden" name="meur_userId" id="meur_userId">
                            </div>
                        </div>
                        <div class="col l12">
                            <div>
                                <label for="meur_menuGroupId" class="form-label">Select Role Menu Group To
                                    Allocate</label>
                                <select id="meur_menuGroupId" class="browser-default form-control js-example-basic-multiple" name="meur_menuGroupId[]" style="width: 100%" multiple="multiple" required>
                                </select>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    <button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal  Role wise Default Menu -->
<div id="menuGroupModal" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Role Based Auto Allocation Schedule</h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-alert card orange lighten-5">
                    <div class="alert alert-warning outline">
                        <p>This automatic allocation will apply
                            to all users listed below during the registration process. If you need to assign a
                            group after a user's registration, you must manually allocate the group to that
                            specific user. If you want to grant additional access, you can either assign it
                            directly or modify access from the menu group, which will be immediately applicable
                            to all users who have access under that group.</p>
                    </div>
                </div>
                <div class="mb-3 table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Role Name</th>
                                <th>Auto Access To</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="autoAccessMenuData">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Mange Auto Allocation Menu -->
<div id="modalMenuAutoAllocation" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="saveAutoMenuAllocationForm">
                <div class="modal-header">
                    <h5>Manage Auto Allocation of Menu Group Based On Role</h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div>
                                <label for="roleNameRef" class="form-label">Role Name</label>
                                <input type="text" class="form-control" id="roleNameRef" placeholder="Role Name" readonly>
                                <input type="hidden" name="roleId" id="roleId">
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-4">
                        </div><!--end col-->
                        <div class="col-lg-12">
                            <div>
                                <label for="auto_menuGroupId" class="form-label">Select Role Menu Group For Auto
                                    Allocation</label>
                                <select id="auto_menuGroupId" class="form-control js-example-basic-multiple" name="auto_menuGroupId[]" style="width: 100%" multiple="multiple" required>
                                </select>
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-12 row" id="manipulateMenu">

                        </div><!--end col-->
                    </div><!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary modal-close btn-sm" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    <button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary btn-sm">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script>
    $(document).ready(function() {
        var spinnerRow = "<tr><td colspan='9'><i class='bx bx-loader-alt bx-spin' ></i></td></tr>";

        menuSaveBtn = `<button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary btn-sm">Save</button>`;
        $(document).on('click', '.newMenu', function() {
            loadAutoAccessTableData();
        })

        function refreshMenuForm() {
            $("form#saveMenuGroupForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            loadUserOptionList();
        }

        var userRoleData;
        var userMenuGroupListJson;
        var menuGroupListJson;
        var menuAutoAllocationGroupListJson;
        //get List of Role Grouped
        getUsereAllocatedGroupedRoleData();

        function getUsereAllocatedGroupedRoleData() {
            $('#groupedMenuView').html(spinnerRow);

            var csrfToken = $('#csrf_token').val();
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getUserAllocatedMenuAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    userMenuGroupListJson = data.userGroupList;
                    userRoleData = data.userRoleName;
                    menuGroupListJson = data.menuGroupList;
                    menuAutoAllocationGroupListJson = data.autoList;
                    loadUserMenuRoleGroupedList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }
        $(document).on('change', '#role', function() {
            loadUserMenuRoleGroupedList();
        })

        function loadUserMenuRoleGroupedList() {
            $('#groupedMenuView').html('');
            var output = '';
            var cnt = 1;
            var role = $('#role').val();
            if (role == '') {
                result = userMenuGroupListJson;
            } else {
                result = $.grep(userMenuGroupListJson, function(el) {
                    return el.userRole.toLowerCase().indexOf(role) > -1;
                });
            }

            $.each(result, function(index, val) {
                var editBtn = '<button type="button" class="btn btn-primary btn-sm editUserRoleMenuGroup" data-userId="' + val.userId + '"><i class="bx bx-message-square-edit"></i> Manage</button>';
                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.userFirstName}</td>
                                <td>${userRoleData[val.userRole]}</td>
                                <td>${val.menuGroupNamesList}</td>
                                <td>${editBtn}</td>
                            </tr>`;
                cnt++;
            })
            $('#groupedMenuView').append(output);
        }
        $(document).on('click', '.editUserRoleMenuGroup', function() {
            var userId = $(this).attr('data-userId');
            const foundUserData = userMenuGroupListJson.find(userDa => userDa.userId == userId);
            $('#userNameRef').val(foundUserData.userFirstName)
            $('#meur_userId').val(foundUserData.userId)
            if (menuGroupListJson) {
                $('#meur_menuGroupId').html('')
                $.each(menuGroupListJson, function(key, val) {
                    $('#meur_menuGroupId').append('<option value="' + val.menuGroupId + '">' + val.menuGroupName + '</option>')
                })
                $('#meur_menuGroupId').select2({
                    dropdownParent: $('#userMenuGroupModal')
                });
            }
            // Split the string into an array of integers
            selectedId = foundUserData.menuGroupIdList;
            if (selectedId) {
                var stringArray = selectedId.split(',').map(function(item) {
                    return parseInt(item);
                });
                // Select options in the <select> element based on the array
                $('#meur_menuGroupId').val(stringArray).select2({
                    dropdownParent: $('#userMenuGroupModal')
                }).change();
            }
            $('#userMenuGroupModal').modal('show');
        })

        // Save the menu groups

        $('form#saveUserMenuAllocatedForm').submit(function(e) {
            e.preventDefault();
            var csrfToken = $('#csrf_token').val();
            var formValues = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: 'saveUserMenuGroupAllocatedDataAjax',
                data: formValues,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    userMenuGroupListJson = data.userGroupList;
                    menuGroupListJson = data.menuGroupList;
                    loadUserMenuRoleGroupedList();
                    $('#userMenuGroupModal').modal('hide');
                    showNotification("Menu Roles Allocated To User", 'success')
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        })

        function loadAutoAccessTableData() {
            $('#autoAccessMenuData').html('');
            var autoAccessMenuData = '';
            var cnt = 1;
            $.each(userRoleData, function(index, val) {
                var editBtn = '<button type="button" class="btn btn-primary btn-sm editAutoMenuAccess" data-roleId="' + index + '"><i class="bx bx-message-square-edit"></i> Manage</button>';
                autoAccessMenuData += '<tr><td>' + cnt + '</td><td>' + val + '</td>';
                const allocatedList = menuAutoAllocationGroupListJson.find(allocatedDa => allocatedDa.roleId == index);
                var listAuto = allocatedList ? allocatedList.menuAutoGroupNamesList : '-';
                autoAccessMenuData += '<td>' + listAuto + '</td><td>' + editBtn + '</td></tr>';
                cnt++;
            })
            $('#autoAccessMenuData').append(autoAccessMenuData);
        }

        $(document).on('click', '.editAutoMenuAccess', function() {
            var roleId = $(this).attr('data-roleId');
            $('#roleNameRef').val(userRoleData[roleId])
            $('#roleId').val(roleId)
            if (menuGroupListJson) {
                $('#auto_menuGroupId').html('')
                $.each(menuGroupListJson, function(key, val) {
                    $('#auto_menuGroupId').append('<option value="' + val.menuGroupId + '">' + val.menuGroupName + '</option>')
                })
                $('#auto_menuGroupId').select2({
                    dropdownParent: $('#modalMenuAutoAllocation')
                })
            }
            const foundAllocatedData = menuAutoAllocationGroupListJson.find(allocatedDa => allocatedDa.roleId == roleId);

            // Split the string into an array of integers
            if (foundAllocatedData) {
                selectedId = foundAllocatedData.menuAutoGroupIdList;
                var stringArray = selectedId.split(',').map(function(item) {
                    return parseInt(item);
                });
                // Select options in the <select> element based on the array
                $('#auto_menuGroupId').val(stringArray).select2({
                    dropdownParent: $('#modalMenuAutoAllocation')
                }).change();
            }
            $('#modalMenuAutoAllocation').modal('show');
        })

        // Save the menu groups

        $('form#saveAutoMenuAllocationForm').submit(function(e) {
            e.preventDefault();
            var csrfToken = $('#csrf_token').val();
            var formValues = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: 'saveAutoAllocationDataRoleBasedAjax',
                data: formValues,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    menuAutoAllocationGroupListJson = data.autoList;
                    loadAutoAccessTableData()
                    $('#modalMenuAutoAllocation').modal('hide');
                    showNotification("Role Base Auto Allocation Data saved", 'success')
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        })
    })
</script>