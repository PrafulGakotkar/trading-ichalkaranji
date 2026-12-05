<?php

namespace App\Controllers;

use App\Models\MenuModal;

class MenuController extends BaseController
{
    public function __construct()
    {
        $session = \Config\Services::session();
    }
    function manageMenu()
    {
        $data['title'] = 'Manage Menu Details';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole <= 2) {
                return view('menuView/mainMenuView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function saveMenuDataAjax()
    {
        $MenuModal = new MenuModal();
        $postData['menuName'] = $this->request->getPost('menuName');
        $postData['isDropDownMenu'] = $this->request->getPost('isDropDownMenu');
        $postData['menuLevel'] = $this->request->getPost('menuLevel');
        if ($this->request->getPost('menuMappedUnder')) {
            $postData['menuMappedUnder'] = $this->request->getPost('menuMappedUnder');
        }
        $postData['menuController'] = $this->request->getPost('menuController');
        $postData['menuRemark'] = $this->request->getPost('menuRemark');
        if ($this->request->getPost('menuIcon')) {
            $postData['menuIcon'] = $this->request->getPost('menuIcon');
        }
        $positionData = $MenuModal->getLastPositionNoData();
        if ($positionData) {
            $getLastPostNo = $positionData->menuPosition;
            $postData['menuPosition'] = $getLastPostNo + 1;
        } else {
            $postData['menuPosition'] = 1;
        }
        // save data to table
        $MenuModal->saveTableData($postData, $table = 'menu_main');
        $output['menuList'] = $MenuModal->getMenuListData();
        echo json_encode($output);
    }
    function getListOfMenuAjax()
    {
        $MenuModal = new MenuModal();
        $output['menuList'] = $MenuModal->getMenuListData();
        echo json_encode($output);
    }
    function updateMenuDataAjax()
    {
        $MenuModal = new MenuModal();
        $postData['menuName'] = $this->request->getPost('menuName');
        $postData['isDropDownMenu'] = $this->request->getPost('isDropDownMenu');
        $postData['menuLevel'] = $this->request->getPost('menuLevel');
        if ($this->request->getPost('menuMappedUnder')) {
            $postData['menuMappedUnder'] = $this->request->getPost('menuMappedUnder');
        }
        $postData['menuController'] = $this->request->getPost('menuController');
        $postData['menuRemark'] = $this->request->getPost('menuRemark');
        if ($this->request->getPost('menuIcon')) {
            $postData['menuIcon'] = $this->request->getPost('menuIcon');
        }
        $where['menuId'] = $this->request->getPost('id');
        // save data to table
        $MenuModal->updateTableData($table = 'menu_main', $where, $postData,);
        $output['menuList'] = $MenuModal->getMenuListData();
        echo json_encode($output);
    }

    function checkMissingMenusAjax()
    {
        $userData = $this->checkUserValidity();
        if (empty($userData) || ($userData->userRole ?? 99) > 2) {
            echo json_encode(['status' => 403, 'msg' => 'Not allowed', 'success' => false]);
            return;
        }

        $MenuModal = new MenuModal();
        $existingMenus = $MenuModal->getMenuListData();
        $existingControllers = array_map(
            static fn($m) => trim((string) $m->menuController),
            $existingMenus
        );

        $seedableRoutes = $this->getSeedableRoutes();
        $missing = [];
        foreach ($seedableRoutes as $route) {
            if (!in_array($route['controller'], $existingControllers, true)) {
                $missing[] = $route;
            }
        }

        echo json_encode([
            'status' => 200,
            'success' => true,
            'missing' => $missing,
            'existingCount' => count($existingMenus),
            'menuList' => $existingMenus,
            // Keep legacy catalog payload for older UI fragments
            'check' => checkSeedableMenus(),
        ]);
    }

    function seedMissingMenusAjax()
    {
        $userData = $this->checkUserValidity();
        if (empty($userData) || ($userData->userRole ?? 99) > 2) {
            echo json_encode(['status' => 403, 'msg' => 'Not allowed', 'success' => false]);
            return;
        }

        $MenuModal = new MenuModal();
        $db = \Config\Database::connect();
        $selectedRoutes = $this->request->getPost('routes');
        $parentMenuId = (int) $this->request->getPost('parentMenuId');

        // Backward compatible: controllers=a,b,c from older UI
        if (empty($selectedRoutes)) {
            $controllers = $this->request->getPost('controllers');
            if (is_string($controllers) && $controllers !== '') {
                $controllers = array_filter(array_map('trim', explode(',', $controllers)));
            }
            if (is_array($controllers) && !empty($controllers)) {
                $selectedRoutes = [];
                $hints = $this->getMenuSeedHints();
                foreach ($controllers as $controller) {
                    $hint = $hints[$controller] ?? [];
                    $selectedRoutes[] = [
                        'controller' => $controller,
                        'name' => $hint['name'] ?? $controller,
                        'icon' => $hint['icon'] ?? 'bx bx-circle',
                        'parent' => $hint['parent'] ?? '',
                        'dropdown' => !empty($hint['dropdown']),
                    ];
                }
                $selectedRoutes = json_encode($selectedRoutes);
            }
        }

        if (empty($selectedRoutes)) {
            echo json_encode(['success' => false, 'status' => 400, 'message' => 'No routes selected']);
            return;
        }

        $routes = is_array($selectedRoutes) ? $selectedRoutes : json_decode($selectedRoutes, true);
        if (!is_array($routes)) {
            echo json_encode(['success' => false, 'status' => 400, 'message' => 'Invalid routes']);
            return;
        }

        $positionData = $MenuModal->getLastPositionNoData();
        $position = $positionData ? ((int) $positionData->menuPosition + 1) : 1;
        $addedCount = 0;
        $adminGroupIds = $this->adminMenuGroupIds($db);
        $hints = $this->getMenuSeedHints();

        foreach ($routes as $route) {
            $controller = trim((string) ($route['controller'] ?? ''));
            if ($controller === '') {
                continue;
            }
            $exists = $db->query('SELECT menuId FROM menu_main WHERE TRIM(menuController) = ? LIMIT 1', [$controller])->getRow();
            if ($exists) {
                // Ensure admin/super-admin mapping even if menu already exists
                $this->mapMenuToAdminGroups($db, (int) $exists->menuId, $adminGroupIds);
                continue;
            }

            $hint = $hints[$controller] ?? [];
            $resolvedParentId = $parentMenuId;
            if ($resolvedParentId <= 0) {
                $suggested = trim((string) ($route['parent'] ?? $hint['parent'] ?? ''));
                if ($suggested !== '') {
                    $parentRow = $this->ensureHintParentMenu($db, $suggested, $hints, $adminGroupIds, $position);
                    $resolvedParentId = $parentRow ? (int) $parentRow->menuId : 0;
                    if ($parentRow) {
                        $position = max($position, (int) ($parentRow->menuPosition ?? $position) + 1);
                    }
                }
            }

            $menuLevel = 0;
            $isDropdown = !empty($hint['dropdown']) || !empty($route['dropdown']);
            if ($resolvedParentId > 0) {
                $parentRow = $db->table('menu_main')->where('menuId', $resolvedParentId)->get()->getRow();
                if ($parentRow) {
                    $menuLevel = (int) $parentRow->menuLevel + 1;
                    if ((int) $parentRow->isDropDownMenu !== 1) {
                        $db->table('menu_main')->where('menuId', $resolvedParentId)->update(['isDropDownMenu' => 1]);
                    }
                    $this->mapMenuToAdminGroups($db, $resolvedParentId, $adminGroupIds);
                } else {
                    $resolvedParentId = 0;
                }
            }

            $name = $route['name'] ?? $hint['name'] ?? $controller;
            $menuId = $MenuModal->saveTableData([
                'menuName' => $name,
                'menuLevel' => $menuLevel,
                'isDropDownMenu' => $isDropdown ? 1 : 0,
                'menuMappedUnder' => $resolvedParentId,
                'menuController' => $controller,
                'menuIcon' => $route['icon'] ?? $hint['icon'] ?? 'bx bx-circle',
                'menuStatus' => 1,
                'menuRemark' => $name,
                'menuPosition' => $position++,
            ], 'menu_main');

            if ($menuId) {
                $this->mapMenuToAdminGroups($db, (int) $menuId, $adminGroupIds);
            }
            $addedCount++;
        }

        echo json_encode([
            'success' => true,
            'status' => 200,
            'addedCount' => $addedCount,
            'menuList' => $MenuModal->getMenuListData(),
            'check' => checkSeedableMenus(),
            'message' => $addedCount . ' menu(s) added and assigned to Super Admin / Admin',
        ]);
    }

    function changeMenuStatus()
    {
        $MenuModal = new MenuModal();
        $postData['menuStatus'] = $this->request->getPost('updatedStatus');
        $where['menuId'] = $this->request->getPost('menuId');
        // save data to table
        $MenuModal->updateTableData($table = 'menu_main', $where, $postData,);
        $output['menuList'] = $MenuModal->getMenuListData();
        echo json_encode($output);
    }
    // Manage Menu Role Group========================================================================
    function manageRoleMenuGroup()
    {
        $data['title'] = 'Manage Role Menu Group';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole <= 2) {
                return view('menuView/roleMenuGroupView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getGroupedMenuRoleAjax()
    {
        $MenuModal = new MenuModal();
        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        echo json_encode($output);
    }
    function saveRoleMenuGroupAjax()
    {
        $MenuModal = new MenuModal();
        $postData['menuGroupName'] = $this->request->getPost('menuGroupName');
        $postData['menuGroupReamrk'] = $this->request->getPost('menuGroupReamrk');

        $menuGroupedIds = (string)$this->request->getPost('selectedMenu');
        $accessData = (string)$this->request->getPost('selectedAccess');

        $menuGroupedIdsArray = preg_split("/\,/", $menuGroupedIds);
        $accessDataArray = preg_split("/\,/", $accessData);

        $MenuModal->saveRoleMenuGroupData($postData, $menuGroupedIdsArray, $accessDataArray);

        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        echo json_encode($output);
    }
    function updateRoleMenuGroupAjax()
    {

        $MenuModal = new MenuModal();
        $postData['menuGroupName'] = $this->request->getPost('menuGroupName');
        $postData['menuGroupReamrk'] = $this->request->getPost('menuGroupReamrk');

        $menuGroupedIds =  (string)$this->request->getPost('selectedMenu');
        $accessData = (string)$this->request->getPost('selectedAccess');

        $where['menuGroupId'] = $this->request->getPost('menuGroupId');

        $menuGroupedIdsArray = preg_split("/\,/", $menuGroupedIds);
        $accessDataArray = preg_split("/\,/", $accessData);

        $MenuModal->updateRoleMenuGroupData($postData, $menuGroupedIdsArray, $accessDataArray, $where);

        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        echo json_encode($output);
    }

    function changeMenuGroupStatus()
    {
        $MenuModal = new MenuModal();
        $postData['menuGroupStatus'] = $this->request->getPost('updatedStatus');
        $where['menuGroupId'] = $this->request->getPost('groupid');
        // save data to table
        $MenuModal->updateTableData($table = 'menu_rolegroup', $where, $postData,);
        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        echo json_encode($output);
    }
    function getMenuGroupedRoleDataAjax()
    {
        $MenuModal = new MenuModal();
        $where['mapped_groupId'] = $this->request->getPost('groupid');
        $output['menuGroupRole'] = $MenuModal->getResultWhereData($table = 'menu_groupmapping', $where);
        $output['selectedMenuData'] = $MenuModal->getRowTableData($table = 'menu_rolegroup', ['menuGroupId' => $where['mapped_groupId']]);
        echo json_encode($output);
    }
    // Manage User Wise Group Role ======================================================================
    function manageUserRoleMenuGroup()
    {
        $data['title'] = 'Manage User Role Menu Group';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole <= 2) {
                return view('menuView/userRoleGroupMenuView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function getUserAllocatedMenuAjax()
    {
        $MenuModal = new MenuModal();
        $output['userGroupList'] = $MenuModal->getUserMenuGroupListData();
        $output['userRoleName'] = roleArray;
        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        $output['autoList'] = $MenuModal->menuAutoAllocationResult();
        echo json_encode($output);
    }

    function saveUserMenuGroupAllocatedDataAjax()
    {
        $meur_userId = $this->request->getPost('meur_userId');
        $meur_menuGroupId = $this->request->getPost('meur_menuGroupId');
        $MenuModal = new MenuModal();
        $MenuModal->saveUserAllocatedMelueRoleGroupData($meur_userId, $meur_menuGroupId);
        $output['userGroupList'] = $MenuModal->getUserMenuGroupListData();
        $output['menuGroupList'] = $MenuModal->getMenuGroupListData();
        echo json_encode($output);
    }

    function saveAutoAllocationDataRoleBasedAjax()
    {
        $roleId = $this->request->getPost('roleId');
        $auto_menuGroupId = $this->request->getPost('auto_menuGroupId');
        $MenuModal = new MenuModal();
        $MenuModal->saveAutoAllocatedMenuRoleGroupData($roleId, $auto_menuGroupId);
        $output['autoList'] = $MenuModal->menuAutoAllocationResult();
        echo json_encode($output);
    }

    // Dashboard Shortcut Creation ======================================================================
    function dashboardShortcutsManagement()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole <= 2) {
                $MenuModal = new MenuModal();
                $data['roleGroupData'] = $MenuModal->getResultData('menu_rolegroup');
                $data['controllerData'] = $MenuModal->getResultWhereData('menu_main', ['isDropDownMenu' => 0]);
                return view('menuView/dashboardShortcutCreationView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getListDashboardShortcutsAjax()
    {
        $MenuModal = new MenuModal();
        $output['shortcutList'] = $MenuModal->getShortcutsListData();
        echo json_encode($output);
    }
    function saveShortcutDataAjax()
    {
        helper('filesystem');
        $postData['ms_role_group_id'] = $this->request->getPost('ms_role_group_id');
        $postData['ms_controller'] = $this->request->getPost('ms_controller');
        $postData['ms_title'] = $this->request->getPost('ms_title');
        $postData['ms_icon_image_type'] = $this->request->getPost('ms_icon_image_type');
        if ($postData['ms_icon_image_type'] == 1) {
            $postData['ms_icon'] = $this->request->getPost('ms_icon');
        }
        if (!empty($this->request->getFile('ms_image'))) {
            $shortConeImage = $this->request->getFile('ms_image');
            if ($shortConeImage->getError() == UPLOAD_ERR_OK) {
                if (getimagesize($shortConeImage->getPathname())) {
                    $newNameBk = $shortConeImage->getRandomName();
                    $shortConeImage->move('app-assets/images/dashshorts', $newNameBk);
                    $postData['ms_image'] = $newNameBk;
                }
            }
        }
        $postData['ms_status'] = 1;
        $postData['ms_timestamp'] = date('Y-m-d H:i:s');
        $MenuModal = new MenuModal();
        $MenuModal->saveTableData($postData, 'menu_shortcuts');
        $output['shortcutList'] = $MenuModal->getShortcutsListData();
        echo json_encode($output);
    }
    function updateSaveShortcutDataAjax()
    {

        helper('filesystem');
        $postData['ms_role_group_id'] = $this->request->getPost('ms_role_group_id');
        $postData['ms_controller'] = $this->request->getPost('ms_controller');
        $postData['ms_title'] = $this->request->getPost('ms_title');
        $postData['ms_icon_image_type'] = $this->request->getPost('ms_icon_image_type');
        if ($postData['ms_icon_image_type'] == 1) {
            $postData['ms_icon'] = $this->request->getPost('ms_icon');
        }
        if (!empty($this->request->getFile('ms_image'))) {
            $shortConeImage = $this->request->getFile('ms_image');
            if ($shortConeImage->getError() == UPLOAD_ERR_OK) {
                if (getimagesize($shortConeImage->getPathname())) {
                    $newNameBk = $shortConeImage->getRandomName();
                    $shortConeImage->move('app-assets/images/dashshorts', $newNameBk);
                    $postData['ms_image'] = $newNameBk;
                }
            }
        }
        $postData['ms_status'] = 1;
        $postData['ms_timestamp'] = date('Y-m-d H:i:s');
        #Where Condition
        $where['shortcut_id'] = $this->request->getPost('id');

        $MenuModal = new MenuModal();
        $MenuModal->updateTableData('menu_shortcuts', $where, $postData);
        $output['shortcutList'] = $MenuModal->getShortcutsListData();
        echo json_encode($output);
    }
    function deleteShortcutAjax()
    {
        $where['shortcut_id'] = $this->request->getPost('shortcut_id');
        $MenuModal = new MenuModal();
        $MenuModal->deleteDataWithWhere('menu_shortcuts', $where);
        $output['shortcutList'] = $MenuModal->getShortcutsListData();
        echo json_encode($output);
    }

    /**
     * news_adv-style: discover GET page routes that can be seeded into menu_main.
     */
    private function getSeedableRoutes(): array
    {
        $routes = service('routes');
        $allRoutes = $routes->getRoutes('get');
        $seedable = [];
        $skipPatterns = [
            'login',
            'logout',
            'forgotPassword',
            'passwordResetMailBased',
            'changePassword',
            'projectTableImplementation',
            'initialDataImplementation',
            'getStates',
            'share',
        ];

        foreach ($allRoutes as $uri => $handler) {
            if (strpos((string) $uri, '(') !== false) {
                continue;
            }
            $controller = ltrim((string) $uri, '/');
            if ($controller === '' || $controller === '/') {
                continue;
            }
            if (in_array($controller, $skipPatterns, true)) {
                continue;
            }

            if (is_string($handler) && strpos($handler, '::') !== false) {
                [$ctrlPath, $method] = explode('::', $handler);
                $ctrlClass = 'App\\Controllers\\' . str_replace('/', '\\', $ctrlPath);
                if (!class_exists($ctrlClass) || !method_exists($ctrlClass, $method)) {
                    continue;
                }

                $viewExists = $this->findViewForRoute($controller, $ctrlClass, $method);
                $hint = $this->getMenuSeedHints()[$controller] ?? [];
                $name = $hint['name'] ?? ucwords(str_replace(['-', '_'], ' ', preg_replace('/^manage/', 'Manage ', $controller)));
                $seedable[] = [
                    'controller' => $controller,
                    'name' => $name,
                    'icon' => $hint['icon'] ?? 'bx bx-circle',
                    'parent' => $hint['parent'] ?? '',
                    'parentName' => $hint['parentName'] ?? '',
                    'handler' => $ctrlPath . '::' . $method,
                    'viewExists' => $viewExists || !empty($hint),
                    'dropdown' => !empty($hint['dropdown']),
                ];
            }
        }

        $have = [];
        foreach ($seedable as $row) {
            $have[strtolower($row['controller'])] = true;
        }
        foreach ($this->getMenuSeedHints() as $controller => $hint) {
            $key = strtolower(trim((string) $controller));
            if ($key === '' || isset($have[$key])) {
                continue;
            }
            $seedable[] = [
                'controller' => $controller,
                'name' => $hint['name'] ?? $controller,
                'icon' => $hint['icon'] ?? 'bx bx-circle',
                'parent' => $hint['parent'] ?? '',
                'parentName' => $hint['parentName'] ?? '',
                'handler' => '',
                'viewExists' => true,
                'dropdown' => !empty($hint['dropdown']),
            ];
        }

        return $seedable;
    }

    private function findViewForRoute($uri, $ctrlClass, $method): bool
    {
        $viewPath = APPPATH . 'Views/';
        $attempts = [
            $uri . 'View.php',
            $uri . '.php',
            lcfirst($uri) . 'View.php',
            strtolower(str_replace(['App\\Controllers\\', '\\'], ['', '/'], $ctrlClass)) . '/' . $uri . 'View.php',
        ];

        try {
            $ref = new \ReflectionMethod($ctrlClass, $method);
            $file = $ref->getFileName();
            $start = $ref->getStartLine();
            $end = $ref->getEndLine();
            $source = implode('', array_slice(file($file), $start - 1, $end - $start + 1));
            if (preg_match_all("/(?:view|loadMenuPage)\\(['\"]([^'\"]+)['\"]/", $source, $matches)) {
                foreach ($matches[1] as $viewName) {
                    $vFile = $viewPath . str_replace('/', DIRECTORY_SEPARATOR, $viewName) . '.php';
                    if (file_exists($vFile)) {
                        return true;
                    }
                }
            }
        } catch (\Exception $e) {
            // fall through
        }

        foreach ($attempts as $path) {
            if (file_exists($viewPath . $path)) {
                return true;
            }
        }
        return false;
    }

    private function getMenuSeedHints(): array
    {
        return [
            'mastersDd' => ['name' => 'Masters', 'icon' => 'bx bx-data', 'parent' => '', 'parentName' => '', 'dropdown' => true],
            'settingsDd' => ['name' => 'Settings', 'icon' => 'bx bx-cog', 'parent' => '', 'parentName' => '', 'dropdown' => true],
            'stockDd' => ['name' => 'Stock', 'icon' => 'bx bx-package', 'parent' => '', 'parentName' => '', 'dropdown' => true],
            'reportsDd' => ['name' => 'Reports', 'icon' => 'bx bx-bar-chart', 'parent' => '', 'parentName' => '', 'dropdown' => true],
            'brandingSettings' => ['name' => 'Branding', 'icon' => 'bx bx-palette', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'workflowSettings' => ['name' => 'Workflow', 'icon' => 'bx bx-git-branch', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'mailConfig' => ['name' => 'Mail Config', 'icon' => 'bx bx-envelope', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'manageCompany' => ['name' => 'Company', 'icon' => 'bx bx-buildings', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'manageMenu' => ['name' => 'Manage Menu', 'icon' => 'bx bx-menu', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'manageRoleMenuGroup' => ['name' => 'Role Menu Group', 'icon' => 'bx bx-group', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'manageUserRoleMenuGroup' => ['name' => 'User Role Menu Group', 'icon' => 'bx bx-user-check', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'dashboardShortcutsManagement' => ['name' => 'Dashboard Shortcuts', 'icon' => 'bx bx-grid-alt', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'itemMaster' => ['name' => 'Item Master', 'icon' => 'bx bx-cube', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'categoryMaster' => ['name' => 'Category Master', 'icon' => 'bx bx-category', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'keywordMaster' => ['name' => 'Keyword Master', 'icon' => 'bx bx-purchase-tag', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'unitMaster' => ['name' => 'Unit Master', 'icon' => 'bx bx-ruler', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'gstAndHsnMaster' => ['name' => 'GST & HSN', 'icon' => 'bx bx-receipt', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'transportMaster' => ['name' => 'Transport Master', 'icon' => 'bx bx-truck', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'processMaster' => ['name' => 'Process Master', 'icon' => 'bx bx-cog', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'fyMaster' => ['name' => 'FY Master', 'icon' => 'bx bx-calendar', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'transactionMaster' => ['name' => 'Transaction Master', 'icon' => 'bx bx-transfer', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'supplierCustomerMaster' => ['name' => 'Supplier / Customer', 'icon' => 'bx bx-user', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'agentMaster' => ['name' => 'Agent Master', 'icon' => 'bx bx-id-card', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'manageLedgers' => ['name' => 'Ledgers', 'icon' => 'bx bx-book', 'parent' => 'mastersDd', 'parentName' => 'Masters'],
            'defaultShopToWork' => ['name' => 'Default Shop', 'icon' => 'bx bx-store', 'parent' => 'settingsDd', 'parentName' => 'Settings'],
            'stockReport' => ['name' => 'Stock Report', 'icon' => 'bx bx-bar-chart-alt-2', 'parent' => 'reportsDd', 'parentName' => 'Reports'],
            'stockLedger' => ['name' => 'Stock Ledger', 'icon' => 'bx bx-book-content', 'parent' => 'reportsDd', 'parentName' => 'Reports'],
            'ledgerReport' => ['name' => 'Ledger Report', 'icon' => 'bx bx-file', 'parent' => 'reportsDd', 'parentName' => 'Reports'],
            'tradingHub' => ['name' => 'Trading Hub', 'icon' => 'bx bx-grid-alt', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'tradingSummary' => ['name' => 'Trading Summary', 'icon' => 'bx bx-table', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'tradingDesignBoard' => ['name' => 'Design Live', 'icon' => 'bx bx-grid', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'tradingDispatchRegister' => ['name' => 'Dispatch Register', 'icon' => 'bx bx-list-ul', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'tradingQcBoard' => ['name' => 'QC Board', 'icon' => 'bx bx-check-shield', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'stockSummaryReports' => ['name' => 'Trading Summary', 'icon' => 'bx bx-table', 'parent' => 'stockDd', 'parentName' => 'Stock'],
            'stockShortReports' => ['name' => 'Trading Summary', 'icon' => 'bx bx-table', 'parent' => 'stockDd', 'parentName' => 'Stock'],
        ];
    }

    private function ensureHintParentMenu($db, string $controller, array $hints, array $adminGroupIds, int $position)
    {
        $existing = $this->findMenuByController($db, $controller);
        if ($existing) {
            if ((int) $existing->isDropDownMenu !== 1) {
                $db->table('menu_main')->where('menuId', $existing->menuId)->update(['isDropDownMenu' => 1, 'menuStatus' => 1]);
            }
            $this->mapMenuToAdminGroups($db, (int) $existing->menuId, $adminGroupIds);
            return $existing;
        }
        $hint = $hints[$controller] ?? [];
        $name = $hint['name'] ?? $controller;
        $MenuModal = new MenuModal();
        $id = $MenuModal->saveTableData([
            'menuName' => $name,
            'menuLevel' => 0,
            'isDropDownMenu' => 1,
            'menuMappedUnder' => 0,
            'menuController' => $controller,
            'menuIcon' => $hint['icon'] ?? 'bx bx-folder',
            'menuStatus' => 1,
            'menuRemark' => $name,
            'menuPosition' => $position,
        ], 'menu_main');
        if ($id) {
            $this->mapMenuToAdminGroups($db, (int) $id, $adminGroupIds);
        }
        return $this->findMenuByController($db, $controller);
    }

    private function findMenuByController($db, string $controller)
    {
        return $db->table('menu_main')
            ->where('menuController', trim($controller))
            ->limit(1)
            ->get()->getRow();
    }

    /** Super Admin (1) + Admin (2) menu groups from menu_auto_role_based. */
    private function adminMenuGroupIds($db): array
    {
        $ids = [];
        if ($db->tableExists('menu_auto_role_based')) {
            $adminRoleGroups = $db->table('menu_auto_role_based')
                ->select('auto_menuGroupId')
                ->whereIn('roleId', [1, 2])
                ->get()->getResultArray();
            $ids = array_unique(array_map('intval', array_column($adminRoleGroups, 'auto_menuGroupId')));
        }
        if ($ids) {
            return array_values(array_filter($ids));
        }
        if ($db->tableExists('menu_rolegroup')) {
            return array_map('intval', array_column(
                $db->table('menu_rolegroup')->select('menuGroupId')->where('menuGroupStatus', 1)->get()->getResultArray(),
                'menuGroupId'
            ));
        }
        return [];
    }

    private function mapMenuToAdminGroups($db, int $menuId, array $groupIds): void
    {
        if ($menuId < 1 || !$db->tableExists('menu_groupmapping')) {
            return;
        }
        foreach (array_unique(array_filter($groupIds)) as $groupId) {
            $mapped = $db->table('menu_groupmapping')
                ->where(['mapped_groupId' => $groupId, 'mapped_menuId' => $menuId])
                ->get()->getRow();
            if (!$mapped) {
                $db->table('menu_groupmapping')->insert([
                    'mapped_groupId' => $groupId,
                    'mapped_menuId' => $menuId,
                    'mapped_excess' => 4,
                ]);
            } elseif ((int) $mapped->mapped_excess < 4) {
                $db->table('menu_groupmapping')
                    ->where(['mapped_groupId' => $groupId, 'mapped_menuId' => $menuId])
                    ->update(['mapped_excess' => 4]);
            }
        }
    }
}
