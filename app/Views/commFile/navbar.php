<?php if (!empty($userData)) {
    echo '<input type="hidden" name="user_mapped_excess" id="user_mapped_excess" value="' . $userData->mapped_excess . '">';
    echo '<input type="hidden" name="user_id" id="user_id" value="' . $userData->userId . '">';
    echo '<input type="hidden" name="userRole" id="userRole" value="' . $userData->userRole . '">';
    echo '<input type="hidden" name="labId" id="labId" value="' . $userData->defaultShopId . '">';
} ?>
<input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">
<input type="hidden" id="csrf_header" value="<?= csrf_header() ?>">

<!-- Side Bar / Nav Bar -->

<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="<?php echo commonAttribute['logo']; ?>" class="logo-icon" alt="<?php echo compName; ?>">
        </div>
        <div>
            <h4 class="logo-text"> <?php echo compName; ?></h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <?php
        if (!empty($menu)) {
            $output = '';
            foreach ($menu as $zeroLevel) {
                $menuLevel = $zeroLevel->menuLevel;
                $menuId = $zeroLevel->menuId;
                if ($menuLevel == 0) {
                    $isDropDownMenu = $zeroLevel->isDropDownMenu;

                    if ($isDropDownMenu === '0') {
                        $output .= '
                                        <li>
                                            <a href="' . $zeroLevel->menuController . '">
                                                <div class="parent-icon"><i class="' . $zeroLevel->menuIcon . '"></i></div>
                                                <div class="menu-title">' . $zeroLevel->menuName . ' </div>
                                            </a>
                                        </li>';
                    } elseif ($isDropDownMenu === '1') {
                        $output .= '
                                       <li>
                                            <a class="has-arrow" href="javascript:;">
                                                <div class="parent-icon"> <i class="' . $zeroLevel->menuIcon . '"></i></div>
                                                <div class="menu-title">' . $zeroLevel->menuName . ' </div>
                                            </a>
                                            <ul>';
                    }

                    foreach ($menu as $firstLevel) {
                        $level1 = $firstLevel->menuLevel;
                        $menuId1 = $firstLevel->menuId;
                        $mappedLevel = $firstLevel->menuMappedUnder;

                        if ($level1 == 1 && $mappedLevel == $menuId) {
                            $dropdown1 = $firstLevel->isDropDownMenu;

                            if ($dropdown1 == 0) {
                                $output .= '   
                                                <li>
                                                    <a  href="' . $firstLevel->menuController . '">
                                                        <i class="bx bx-radio-circle"></i>' . $firstLevel->menuName . '
                                                    </a>
                                                </li>';
                            } elseif ($dropdown1 == 1) {
                                $output .= '   
                                                <li>
                                                    <a class="has-arrow" href="javascript:;">
                                                        <i class="bx bx-radio-circle"></i>' . $firstLevel->menuName . '
                                                    </a>
                                                    <ul>';
                            }
                            foreach ($menu as $secondLevel) {
                                $level2 = $secondLevel->menuLevel;
                                $menuId2 = $secondLevel->menuId;
                                $mappedLevel2 = $secondLevel->menuMappedUnder;

                                if ($level2 == 2 && $menuId1 == $mappedLevel2) {
                                    $dropdown2 = $secondLevel->isDropDownMenu;
                                    if ($dropdown2 == 0) {
                                        $output .= '    
                                                        <li>
                                                            <a  href="' . $secondLevel->menuController . '">
                                                                <i class="bx bx-radio-circle"></i>' . $secondLevel->menuName . '
                                                            </a>
                                                        </li>';
                                    } elseif ($dropdown2 == 1) {
                                        $output .= ' 
                                                        <li>
                                                            <a class="has-arrow" href="javascript:;">
                                                                <i class="bx bx-radio-circle"></i>' . $secondLevel->menuName . '
                                                            </a>
                                                            <ul>';
                                    }

                                    foreach ($menu as $thirdLevel) {
                                        $level3 = $thirdLevel->menuLevel;
                                        $menuId3 = $thirdLevel->menuId;
                                        $mappedLevel3 = $thirdLevel->menuMappedUnder;

                                        if ($level3 == 3 && $menuId2 == $mappedLevel3) {
                                            $dropdown3 = $thirdLevel->isDropDownMenu;

                                            if ($dropdown3 == 0) {
                                                $output .= '   
                                                                <li>
                                                                    <a  href="' . $thirdLevel->menuController . '">
                                                                        <i class="bx bx-radio-circle"></i>' . $thirdLevel->menuName . '
                                                                    </a>
                                                                </li>';
                                            } elseif ($dropdown3 == 1) {
                                                $output .= ' 
                                                                <li> 
                                                                    <a class="has-arrow" href="javascript:;">
                                                                        <i class="bx bx-radio-circle"></i>' . $thirdLevel->menuName . '
                                                                    </a>
                                                                    </ul>';
                                            }
                                            foreach ($menu as $fourthLevel) {
                                                $level4 = $fourthLevel->menuLevel;
                                                $menuId4 = $fourthLevel->menuId;
                                                $mappedLevel4 = $fourthLevel->menuMappedUnder;

                                                if ($level4 == 4 && $menuId3 == $mappedLevel4) {
                                                    $dropdown4 = $fourthLevel->isDropDownMenu;

                                                    if ($dropdown4 == 0) {
                                                        $output .= '   
                                                                        <li>
                                                                            <a  href="' . $fourthLevel->menuController . '">
                                                                                <i class="bx bx-radio-circle"></i>' . $fourthLevel->menuName . '
                                                                            </a>
                                                                        </li>';
                                                    }
                                                }
                                            }
                                            if ($dropdown3 == 1) {
                                                $output .= '
                                                    </ul>
                                                    </li>';
                                            }
                                        }
                                    }
                                    if ($dropdown2 == 1) {
                                        $output .= '
                                            </ul>
                                            </li>';
                                    }
                                }
                            }
                            if ($dropdown1 == 1) {
                                $output .= '
                                    </ul>
                                    </li>';
                            }
                        }
                    }
                    if ($isDropDownMenu == 1) {
                        $output .= '
                                </ul>
                            </li>';
                    }
                }
            }
            echo $output;
        }
        ?>
    </ul>
    <!--end navigation-->
</div>



<!-- Header -->
<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand gap-3">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
            </div>

            <div class="search-bar d-lg-block d-none position-relative menu-search-wrap">
                <div class="menu-search-box">
                    <i class='bx bx-search'></i>
                    <input type="text" id="menuSearchInput" placeholder="Search menu..." autocomplete="off">
                </div>
                <div id="menuSearchResults" class="menu-search-results d-none"></div>
            </div>

            <div class="top-menu ms-auto">
                <ul class="navbar-nav align-items-center gap-1">
                    <li class="nav-item mobile-search-icon d-flex d-lg-none">
                        <a class="nav-link" href="javascript:;" id="mobileMenuSearchBtn" title="Search menu"><i class='bx bx-search'></i>
                        </a>
                    </li>
                    <li class="nav-item mobile-search-icon d-flex qrScanner" data-bs-toggle="modal" data-bs-target="#SearchModal">
                        <a class="nav-link" href="javascript:;" title="Search item / roll"><i class='bx bx-barcode'></i>
                        </a>
                    </li>
                    <li class="nav-item dark-mode d-flex">
                        <a class="nav-link dark-mode-icon" href="javascript:;" title="Night mode"><i class='bx <?php echo nightModeOn() ? 'bx-sun' : 'bx-moon'; ?>'></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown dropdown-large d-none">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" data-bs-toggle="dropdown"><span class="alert-count">7</span>
                            <i class='bx bx-bell'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end ">
                            <a href="javascript:;">
                                <div class="msg-header ">
                                    <p class="msg-header-title">Notifications</p>
                                    <p class="msg-header-badge">8 New</p>
                                </div>
                            </a>
                            <div class="header-notifications-list">
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="user-online">
                                            <img src="assets/images/avatars/avatar-1.png" class="msg-avatar" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Daisy Anderson<span class="msg-time float-end">5 sec
                                                    ago</span></h6>
                                            <p class="msg-info">The standard chunk of lorem</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-danger text-danger">dc
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">New Orders <span class="msg-time float-end">2 min
                                                    ago</span></h6>
                                            <p class="msg-info">You have recived new orders</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="user-online">
                                            <img src="assets/images/avatars/avatar-2.png" class="msg-avatar" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Althea Cabardo <span class="msg-time float-end">14
                                                    sec ago</span></h6>
                                            <p class="msg-info">Many desktop publishing packages</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-success text-success">
                                            <img src="assets/images/app/outlook.png" width="25" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Account Created<span class="msg-time float-end">28 min
                                                    ago</span></h6>
                                            <p class="msg-info">Successfully created new email</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-info text-info">Ss
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">New Product Approved <span
                                                    class="msg-time float-end">2 hrs ago</span></h6>
                                            <p class="msg-info">Your new product has approved</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="user-online">
                                            <img src="assets/images/avatars/avatar-4.png" class="msg-avatar" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Katherine Pechon <span class="msg-time float-end">15
                                                    min ago</span></h6>
                                            <p class="msg-info">Making this the first true generator</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-success text-success"><i class='bx bx-check-square'></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Your item is shipped <span class="msg-time float-end">5 hrs
                                                    ago</span></h6>
                                            <p class="msg-info">Successfully shipped your item</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-primary">
                                            <img src="assets/images/app/github.png" width="25" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">New 24 authors<span class="msg-time float-end">1 day
                                                    ago</span></h6>
                                            <p class="msg-info">24 new authors joined last week</p>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center">
                                        <div class="user-online">
                                            <img src="assets/images/avatars/avatar-8.png" class="msg-avatar" alt="user avatar">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Peter Costanzo <span class="msg-time float-end">6 hrs
                                                    ago</span></h6>
                                            <p class="msg-info">It was popularised in the 1960s</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <a href="javascript:;">
                                <div class="text-center msg-footer">
                                    <button class="btn btn-primary w-100">View All Notifications</button>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="user-box dropdown px-3">
                <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="app-assets/userPhotos/<?php echo $userData->userProfilePhoto; ?>" class="user-img" alt="user avatar">
                    <div class="user-info">
                        <p class="user-name mb-0"><?php echo $userData->userFirstName; ?></p>
                        <p class="designattion mb-0"><?php echo roleArray[$userData->userRole] ?></p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item d-flex align-items-center" href="manageProfile"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="changePassword"><i class="bx bx-cog fs-5"></i><span>Change Password</span></a>
                    </li>
                    <?php if (!empty($userData) && (int) $userData->userRole <= 2) { ?>
                    <li><a class="dropdown-item d-flex align-items-center" href="brandingSettings"><i class="bx bx-palette fs-5"></i><span>Branding</span></a>
                    </li>
                    <?php } ?>
                    <li><a class="dropdown-item d-flex align-items-center" href="dashboard"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
                    </li>
                    <li>
                        <div class="dropdown-divider mb-0"></div>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="logout"><i class="bx bx-log-out-circle"></i><span>Logout</span></a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>
<style>
    #divQrScanner {
        justify-content: center;
        align-items: center;
        padding: 16px 8px 20px;
        margin-left: 0;
        margin-right: 0;
    }

    #divQrScanner #reader {
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 12px;
        overflow: hidden;
        background: #fff;
    }

    #divQrScanner button {
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.2rem;
        cursor: pointer;
    }

    #divQrScanner button:hover {
        background-color: #0056b3;
    }

    #divQrScanner button:focus {
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(38, 143, 255, 0.5);
    }

    #SearchModal .search-scan-field {
        width: 100%;
        max-width: 500px;
        margin: 0 auto 16px;
    }

    #SearchModal .search-scan-field .input-group {
        box-shadow: none;
    }

    #SearchModal .search-scan-field .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    #SearchModal .search-scan-field .manualSubmition {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
</style>
<div class="modal fade" id="SearchModal" tabindex="-1" aria-labelledby="SearchModalLabel" aria-modal="true" style="z-index: 1064;">
    <div class="modal-dialog" style="max-width: 96%; width: 96%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Search for Item / Roll
                </h5>
                <button type="button" class="btn-close modal-action modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4">
                <div id="divQrScanner" class="row">
                    <div style="width:100%;max-width:500px;" id="reader"></div>
                </div>
                <div class="search-scan-field">
                    <div class="form-check form-switch d-flex align-items-center justify-content-center p-0 mb-2">
                        <label class="form-check-label me-5" for="flexSwitchCheckDefault1">Item Code</label>
                        <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault1" checked>
                        <label class="form-check-label ms-2" for="flexSwitchCheckDefault1">Roll No</label>
                    </div>
                    <div class="input-group">
                        <input type="text" id="pcItemId" class="form-control py-2" placeholder="Roll No">
                        <input type="button" value="Submit" class="btn btn-primary manualSubmition">
                    </div>
                </div>
                <div id="scanOutput">

                </div>
            </div>
            <div class="input-field col l12 s12">
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo view('Masters/itemMasterModal'); ?>
<style>
    .menu-search-wrap {
        width: min(420px, 42%);
        cursor: default;
    }

    .menu-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f7f7ff;
        border-radius: 8px;
        padding: 0 12px;
        height: 40px;
        border: 1px solid #e7e7f3;
    }

    .menu-search-box i {
        color: #7b8288;
        font-size: 18px;
    }

    .menu-search-box input {
        border: 0;
        background: transparent;
        outline: none;
        width: 100%;
        font-size: 14px;
        color: #2c2f36;
    }

    .menu-search-results {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(16, 24, 40, 0.14);
        z-index: 1080;
        padding: 6px 0;
    }

    .menu-search-results a {
        display: block;
        padding: 8px 14px;
        color: #2c2f36;
        text-decoration: none;
    }

    .menu-search-results a:hover,
    .menu-search-results a.active {
        background: #f3f6ff;
        color: #1b6fd6;
    }

    .menu-search-empty {
        padding: 10px 14px;
        color: #7b8288;
        font-size: 13px;
    }

    html.dark-theme .menu-search-box {
        background: #2a2d3a;
        border-color: #3a3e4d;
    }

    html.dark-theme .menu-search-box input,
    html.dark-theme .menu-search-results a {
        color: #e9ecf3;
    }

    html.dark-theme .menu-search-results {
        background: #2a2d3a;
    }

    html.dark-theme #divQrScanner #reader {
        background: #12181a;
        border-color: rgba(255, 255, 255, 0.28);
    }

    @media (max-width: 991.98px) {
        .menu-search-wrap.mobile-open {
            display: block !important;
            position: absolute;
            left: 12px;
            right: 12px;
            top: 58px;
            width: auto;
            z-index: 1080;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var input = document.getElementById('menuSearchInput');
        var results = document.getElementById('menuSearchResults');
        var wrap = document.querySelector('.menu-search-wrap');
        var mobileBtn = document.getElementById('mobileMenuSearchBtn');
        if (!input || !results) {
            return;
        }

        function collectLoadedMenus() {
            var items = [];
            var seen = {};
            document.querySelectorAll('#menu a').forEach(function(link) {
                var href = (link.getAttribute('href') || '').trim();
                if (!href || href.indexOf('javascript:') === 0) {
                    return;
                }
                var titleNode = link.querySelector('.menu-title');
                var title = (titleNode ? titleNode.textContent : link.textContent).replace(/\s+/g, ' ').trim();
                if (!title || seen[href + '|' + title]) {
                    return;
                }
                seen[href + '|' + title] = true;
                items.push({
                    title: title,
                    href: href
                });
            });
            return items;
        }

        function filterSidebar(query) {
            var q = query.toLowerCase();
            document.querySelectorAll('#menu li').forEach(function(li) {
                if (!q) {
                    li.style.display = '';
                    return;
                }
                var texts = Array.prototype.map.call(li.querySelectorAll('a'), function(a) {
                    return (a.textContent || '').toLowerCase();
                });
                li.style.display = texts.some(function(text) {
                    return text.indexOf(q) !== -1;
                }) ? '' : 'none';
            });
        }

        function renderResults(query) {
            var q = query.trim().toLowerCase();
            filterSidebar(q);
            if (!q) {
                results.classList.add('d-none');
                results.innerHTML = '';
                return;
            }
            var matches = collectLoadedMenus().filter(function(item) {
                return item.title.toLowerCase().indexOf(q) !== -1 || item.href.toLowerCase().indexOf(q) !== -1;
            }).slice(0, 12);
            if (!matches.length) {
                results.innerHTML = '<div class="menu-search-empty">No menu found</div>';
                results.classList.remove('d-none');
                return;
            }
            results.innerHTML = matches.map(function(item, index) {
                return '<a href="' + item.href + '" class="' + (index === 0 ? 'active' : '') + '">' + item.title + '</a>';
            }).join('');
            results.classList.remove('d-none');
        }

        input.addEventListener('input', function() {
            renderResults(this.value);
        });
        input.addEventListener('keydown', function(e) {
            var links = results.querySelectorAll('a');
            var current = results.querySelector('a.active');
            if (e.key === 'Escape') {
                input.value = '';
                renderResults('');
                input.blur();
                return;
            }
            if (!links.length) {
                return;
            }
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                var list = Array.prototype.slice.call(links);
                var idx = Math.max(0, list.indexOf(current));
                idx = e.key === 'ArrowDown' ? (idx + 1) % list.length : (idx - 1 + list.length) % list.length;
                list.forEach(function(link) {
                    link.classList.remove('active');
                });
                list[idx].classList.add('active');
                list[idx].scrollIntoView({
                    block: 'nearest'
                });
            }
            if (e.key === 'Enter' && current) {
                e.preventDefault();
                window.location.href = current.getAttribute('href');
            }
        });
        document.addEventListener('click', function(e) {
            if (wrap && !wrap.contains(e.target) && (!mobileBtn || !mobileBtn.contains(e.target))) {
                results.classList.add('d-none');
                if (wrap.classList.contains('mobile-open') && e.target !== input) {
                    wrap.classList.remove('mobile-open');
                }
            }
        });
        if (mobileBtn) {
            mobileBtn.addEventListener('click', function() {
                wrap.classList.toggle('mobile-open');
                if (wrap.classList.contains('mobile-open')) {
                    input.focus();
                }
            });
        }
    });
</script>