<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<!-- Modal Structure -->
<div id="modal1" class="modal bd-example-modal-lg" tabindex="-1" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="saveMenuForm">
                <div class="modal-header">
                    <h5>Manage Menu Details</h5>
                    <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="form-group col-lg-6">
                            <label class="from-label" for="ms_role_group_id">Select Module</label>
                            <div class="select-wrapper">
                                <select class="form-control" type="text" name="ms_role_group_id" id="ms_role_group_id" required="">
                                    <option value="">Select Module</option>
                                    <?php if (!empty($roleGroupData)) {
                                        foreach ($roleGroupData as $gpDa) {
                                            echo '<option value="' . $gpDa->menuGroupId . '">' . $gpDa->menuGroupName . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div><!--end col-->
                        <div class="form-group col-lg-6">
                            <label class="from-label" for="ms_controller">Controller Name</label>
                            <div class="select-wrapper">
                                <select class="form-control" type="text" name="ms_controller" id="ms_controller" required="">
                                    <option value="">Select Module</option>
                                    <?php if (!empty($controllerData)) {
                                        foreach ($controllerData as $conDa) {
                                            echo '<option value="' . $conDa->menuController . '">' . $conDa->menuController . ' -' . $conDa->menuName . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div><!--end col-->
                        <div class="form-group col-sm-12 col-lg-12">
                            <label class="from-label" for="ms_title" class="active">Shortcut Title (Display Name on Dashboard)</label>
                            <input class="form-control" type="text" name="ms_title" value="" id="ms_title" required="">
                        </div>
                        <div class="form-group col-sm-12 col-lg-12">
                            <label class=" from-label" for="ms_icon_image_type">Select Icon Type</label>
                            <div class="select-wrapper">
                                <select type="text" class="form-control browser-default" name="ms_icon_image_type" id="ms_icon_image_type" required="">
                                    <option value="1">Google Icon</option>
                                    <option value="2">Image</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-sm-12 col-lg-12" id="shorcutLocation">



                        </div>
                    </div><!--end row-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-sm modal-close" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    <span id="fromBtnSpan">
                        <button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary btn-sm">Save</button>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .btn-floating {
        z-index: 0;
    }

    .icon-img {
        width: 23px;
        height: 23px;
        padding: 1px;
        border: 2px solid grey;
        border-radius: 15px;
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
                    <div class="card-body">
                        <h4 class="card-title"><?php echo  $userData->menuRemark; ?>
                            <c style="float: right;">
                                <a class="btn btn-primary btn-sm addMenu" data-bs-toggle="modal" data-bs-target="#modal1">Add Shortcut</a>
                            </c>
                        </h4>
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
<!-- JAVASCRIPT -->
<div class="modal fade" id="menuModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalgridLabel" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Manage Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

            </div>
        </div>
    </div>
</div>
<?php echo view('commFile/footBar'); ?>
<?php echo view('commFile/footer'); ?>
<script>
    $(document).ready(function() {
        $('#ms_role_group_id').select2({
            dropdownParent: $('#modal1')
        });
        $('#ms_controller').select2({
            dropdownParent: $('#modal1')
        });

        $('#ms_icon_image_type').select2({
            dropdownParent: $('#modal1')
        });

        var dashIconType = ''
        var iconType = '';
        var dashTileImg = '';
        if (iconType != '') {
            $('#ms_icon_image_type').val(iconType).change();
        }

        loadSpecifInputFlied(); //dashTileImg
        // on click add menu----------------------------------------------------------------------------------
        $(document).on('change', '#ms_icon_image_type', function() {
            loadSpecifInputFlied();
        })

        function loadSpecifInputFlied() {
            dashIconType = $('#ms_icon_image_type').val();
            var htm = '';
            if (dashIconType == 2) {
                if (dashTileImg != '') {
                    htm += '<label for="ms_image" class="active">Shortcut Colour</label>';
                    htm += '<input class="form-control" type="file" name="ms_image" value="" id="ms_image">';
                    htm += '<img id="dashImg" src="app-assets/images/dashshorts/" alt="no image selected" style="max-height:200px;max-width:200px;" />';
                } else {
                    htm += '<label for="ms_image" class="active">Shortcut Colour</label>';
                    htm += '<input class="form-control" type="file" name="ms_image" value="" id="ms_image" required="">';
                    htm += '<img id="dashImg" src="" alt="no image selected" style="max-height:200px;max-width:200px;" />';
                }

                $('#shorcutLocation').html(htm).removeClass('form-group');
            } else if (dashIconType == 1) {
                htm += '<label for="ms_icon" class="active">Icon</label>';
                htm += '<input class="form-control" type="text" name="ms_icon" value="" id="ms_icon" required="">';
                htm += 'Get icon from <a href="https://fonts.google.com/icons">https://fonts.google.com/icons</a>';
                $('#shorcutLocation').html(htm).addClass('form-group');
            }

        }
        $(document).on('change', '#ms_image', function() {
            const [file] = ms_image.files
            if (file) {
                dashImg.src = URL.createObjectURL(file)
            }
        })


        var spinnerRow = `<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>`;
        menuSaveBtn = `<button type="submit" data-value="save" class="menuSubmitBtn btn btn-primary btn-sm">Save</button>`;
        $(document).on('click', '.newMenu', function() {
            refreshMenuForm();
        })

        function refreshMenuForm() {
            $("form#saveMenuForm")[0].reset();
            $('#fromBtnSpan').html(menuSaveBtn);
            $('#menuMappedUnder').html('<option value="">Please Select Level First</option>');
            $('#menuIcon').attr('readonly');
        }
        var shortcutListData;
        $('form#saveMenuForm').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var subType = $('.menuSubmitBtn').attr('data-value');
            var csrfToken = $('#csrf_token').val();
            if (subType == 'save') {
                $.ajax({
                    type: 'POST',
                    url: 'saveShortcutDataAjax',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        shortcutListData = data.shortcutList;
                        loadShortcutList()
                        refreshMenuForm();
                        $('#modal1').modal('hide')
                        showNotification("Menu Added ", 'success')
                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            } else {
                var menu = $('.menuSubmitBtn').attr('data-menu');
                formData.append('id', menu);
                $.ajax({
                    type: 'POST',
                    url: 'updateSaveShortcutDataAjax',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    success: function(data) {
                        //get the list of saved data
                        shortcutListData = data.shortcutList;
                        loadShortcutList()
                        refreshMenuForm();
                        $('#modal1').modal('hide')
                        showNotification("Menu Updated ", 'success')
                    },
                    error: function(xhr) {
                        showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                    }
                });
            }
        })
        getListDashboardShortcuts()

        function getListDashboardShortcuts() {
            $('#menuData').html(spinnerRow);
            var csrfToken = $('#csrf_token').val();
            $('.overlay').removeClass('noneGroup');
            $.ajax({
                type: 'POST',
                url: 'getListDashboardShortcutsAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    $('.overlay').addClass("noneGroup");
                    shortcutListData = data.shortcutList;
                    loadShortcutList();
                },
                error: function(xhr) {
                    $('.overlay').addClass("noneGroup");
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')
                }
            });
        }
        const bm = '<button type="button" class="badge rounded-pill badge-primary">BM</button>';

        function loadShortcutList() {
            var shortcut = shortcutListData;
            $('#menuData').html('');
            if (shortcut.length > 0) {
                var output = '';
                const uniqueArray = shortcut.filter(
                    (item, index, self) =>
                    index == self.findIndex((t) => t.ms_role_group_id === item.ms_role_group_id)
                );
                // Code here
                $.each(uniqueArray, function(index, groupData) {
                    var groupName = groupData.menuGroupName;
                    var groupId = groupData.ms_role_group_id;
                    output += '<div class="menu-pad" style="border-bottom: 1px dashed grey;">' + bm + '<b>' + groupName + '</b><hr>';
                    output += '</div>';
                    $.each(shortcut, function(index, shortcutData) {
                        if (groupId == shortcutData.ms_role_group_id) {
                            var title = shortcutData.ms_title;
                            var disType = shortcutData.ms_icon_image_type;
                            var image = shortcutData.ms_image;
                            var icon = shortcutData.ms_icon;
                            var shortcut_id = shortcutData.shortcut_id;
                            var iconView = disType == 1 ? '<i class="' + icon + '"></i>' : '<img src="app-assets/images/dashshorts/' + shortcutData.ms_image + '" class="icon-img">';
                            output += '<div class="menu-pad menu-first"> ' + iconView + title + '<i class="btn-menu bx bx-message-square-edit updateMenu" data-id="' + shortcut_id + '" value="Upd" ></i>';
                            output += '<i class="fa fa-trash-o btn-menu delete red-text" data-id="' + shortcut_id + '" value="Ena"></i>';
                            output += '</div>';
                        }
                    })
                })
                $('#menuData').append(output);
            } else {
                $('#menuData').html('');
            }
        }



        // Upon click Edit Menu btn
        $(document).on('click', '.updateMenu', function() {
            var shortcut_id = $(this).attr('data-id');
            const foundData = shortcutListData.find(shortDa => shortDa.shortcut_id == shortcut_id);

            $('#ms_role_group_id').val(foundData.ms_role_group_id).select2({
                dropdownParent: $('#modal1')
            }).change();
            $('#ms_controller').val(foundData.ms_controller).select2({
                dropdownParent: $('#modal1')
            }).change();
            $('#ms_title').val(foundData.ms_title);
            $('#ms_icon_image_type').val(foundData.ms_icon_image_type).select2({
                dropdownParent: $('#modal1')
            }).change();
            if (foundData.ms_icon_image_type == 2) {
                dashImg.src = 'app-assets/images/dashshorts/' + foundData.ms_image;
            }
            $('#ms_icon').val(foundData.ms_icon);
            menuUpdateBtn = `<button type="submit" data-value="update" class="menuSubmitBtn btn btn-primary btn-sm"  data-menu ="${foundData.shortcut_id}">Update</button>`;
            $('#fromBtnSpan').html(menuUpdateBtn);
            $('#modal1').modal('show');
        })

        // -------------------Delete Shortcut
        $(document).on('click', '.delete', function() {
            var shortcut_id = $(this).attr('data-id');
            if (confirm('Do you wan to delete the shortcut ?')) {
                deleteShortcut(shortcut_id);
            }
        })

        function deleteShortcut(shortcut_id) {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteShortcutAjax",
                method: "POST",
                data: {
                    shortcut_id: shortcut_id,
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    //get the list of saved data
                    shortcutListData = data.shortcutList;
                    loadShortcutList()
                    refreshMenuForm();
                    showNotification("Deleted ", 'success')
                },
                error: function(xhr) {
                    showNotification("Something is wrong, Error Code: " + xhr.status + " ", 'danger')

                }
            })
        } //end of changeStatus function
    })
</script>