<?php

if (!function_exists('brandingJsonPath')) {
    function brandingJsonPath(): string
    {
        return FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR . 'branding.json';
    }
}

if (!function_exists('brandingUploadDir')) {
    function brandingUploadDir(): string
    {
        $dir = FCPATH . 'app-assets' . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }
}

if (!function_exists('brandingReadJson')) {
    function brandingReadJson(): array
    {
        $defaults = [
            'firm_name'       => defined('commonAttribute') ? (commonAttribute['titleName'] ?? 'Sutram') : 'Sutram',
            'firm_short_name' => defined('compName') ? compName : 'Sutram',
            'phone'           => defined('commonAttribute') ? (commonAttribute['phone'] ?? '8329194456') : '8329194456',
            'email'           => defined('commonAttribute') ? (commonAttribute['email'] ?? '') : '',
            'description'     => defined('commonAttribute') ? (commonAttribute['description'] ?? '') : '',
            'comp_add'        => defined('compAdd') ? compAdd : 'Sutram',
            'comp_email'      => defined('compEmail') ? compEmail : '',
            'logo'            => defined('commonAttribute') ? (commonAttribute['logoFile'] ?? 'assets/lord_shiva_logo.jpg') : 'assets/lord_shiva_logo.jpg',
            'favicon'         => defined('commonAttribute') ? (commonAttribute['faviconFile'] ?? 'assets/images/favicon-32x32.png') : 'assets/images/favicon-32x32.png',
            'updated_at'      => '',
        ];

        $path = brandingJsonPath();
        if (!is_file($path)) {
            return $defaults;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }
}

if (!function_exists('brandingWriteJson')) {
    function brandingWriteJson(array $data): bool
    {
        brandingUploadDir();
        $payload = [
            'firm_name'       => $data['firm_name'] ?? '',
            'firm_short_name' => $data['firm_short_name'] ?? '',
            'phone'           => $data['phone'] ?? '',
            'email'           => $data['email'] ?? '',
            'description'     => $data['description'] ?? '',
            'comp_add'        => $data['comp_add'] ?? '',
            'comp_email'      => $data['comp_email'] ?? '',
            'logo'            => $data['logo'] ?? 'assets/lord_shiva_logo.jpg',
            'favicon'         => $data['favicon'] ?? 'assets/images/favicon-32x32.png',
            'updated_at'      => $data['updated_at'] ?? date('Y-m-d H:i:s'),
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return file_put_contents(brandingJsonPath(), $json . PHP_EOL) !== false;
    }
}

if (!function_exists('brandingDeletePublicFile')) {
    function brandingDeletePublicFile(string $relativePath): void
    {
        $relativePath = str_replace(['\\', '..'], ['/', ''], $relativePath);
        if ($relativePath === '' || strpos($relativePath, 'app-assets/branding/') !== 0) {
            return;
        }

        $absolute = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
}

if (!function_exists('branding')) {
    function branding(bool $refresh = false): array
    {
        $json = brandingReadJson();
        $version = !empty($json['updated_at']) ? strtotime((string) $json['updated_at']) : 0;
        $versionQs = $version ? ('?v=' . $version) : '';

        return [
            'firm_name'       => $json['firm_name'],
            'firm_short_name' => $json['firm_short_name'],
            'logo'            => $json['logo'] . $versionQs,
            'favicon'         => $json['favicon'] . $versionQs,
            'logo_file'       => $json['logo'],
            'favicon_file'    => $json['favicon'],
            'updated_at'      => $json['updated_at'],
        ];
    }
}

if (!function_exists('brandTitle')) {
    function brandTitle(): string
    {
        return commonAttribute['titleName'];
    }
}

if (!function_exists('brandShortName')) {
    function brandShortName(): string
    {
        return compName;
    }
}

if (!function_exists('brandLogo')) {
    function brandLogo(): string
    {
        return commonAttribute['logo'];
    }
}

if (!function_exists('brandFavicon')) {
    function brandFavicon(): string
    {
        return commonAttribute['favicon'];
    }
}

if (!function_exists('seedableMenuCatalog')) {
    function seedableMenuCatalog(): array
    {
        // Catalog used by brandingSeedMenu() auto-seed + legacy seed helpers.
        // Full route discovery / admin allocation lives in MenuController (news_adv style).
        return [
            [
                'menuName'       => 'Branding',
                'menuController' => 'brandingSettings',
                'menuRemark'     => 'Branding Settings',
                'menuIcon'       => 'bx bx-palette',
                'placeNear'      => ['manageCompany', 'mailConfig'],
            ],
            [
                'menuName'       => 'Scan Cart PI',
                'menuController' => 'manageScanCartPi',
                'menuRemark'     => 'Scan rolls to cart and create Proforma',
                'menuIcon'       => 'bx bx-qr-scan',
                'placeNear'      => ['managePerformaInvoice'],
            ],
            [
                'menuName'       => 'Sticker Settings',
                'menuController' => 'stickerSettings',
                'menuRemark'     => 'Item & PCS sticker customization',
                'menuIcon'       => 'bx bx-barcode',
                'placeNear'      => ['brandingSettings', 'rollSticker', 'itemSticker'],
            ],
            [
                'menuName'       => 'Workflow',
                'menuController' => 'workflowSettings',
                'menuRemark'     => 'Workflow Settings',
                'menuIcon'       => 'bx bx-git-branch',
                'placeNear'      => ['stickerSettings', 'brandingSettings', 'manageCompany'],
            ],
        ];
    }
}

if (!function_exists('checkSeedableMenus')) {
    function checkSeedableMenus(): array
    {
        $result = [
            'missing'  => [],
            'present'  => [],
            'inactive' => [],
        ];

        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('menu_main')) {
                $result['missing'] = seedableMenuCatalog();
                return $result;
            }

            foreach (seedableMenuCatalog() as $item) {
                $existing = $db->table('menu_main')->where('menuController', $item['menuController'])->get()->getRow();
                if (empty($existing)) {
                    $result['missing'][] = $item;
                    continue;
                }
                $item['menuId'] = $existing->menuId;
                if (isset($existing->menuStatus) && (string) $existing->menuStatus !== '1') {
                    $result['inactive'][] = $item;
                } else {
                    $result['present'][] = $item;
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Check seedable menus failed: ' . $e->getMessage());
            $result['missing'] = seedableMenuCatalog();
        }

        return $result;
    }
}

if (!function_exists('seedCatalogMenuItem')) {
    function seedCatalogMenuItem(array $item): string
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('menu_main')) {
            return 'skipped';
        }

        $existing = $db->table('menu_main')->where('menuController', $item['menuController'])->get()->getRow();
        $placeNear = $item['placeNear'] ?? [];
        if (empty($existing)) {
            $sibling = null;
            if (!empty($placeNear)) {
                $sibling = $db->table('menu_main')
                    ->whereIn('menuController', $placeNear)
                    ->orderBy('menuLevel', 'asc')
                    ->get()
                    ->getRow();
            }
            $last = $db->table('menu_main')->select('COALESCE(MAX(menuPosition),0) as menuPosition')->get()->getRow();
            $insert = [
                'menuName'       => $item['menuName'],
                'isDropDownMenu' => '0',
                'menuLevel'      => $sibling->menuLevel ?? 0,
                'menuController' => $item['menuController'],
                'menuRemark'     => $item['menuRemark'] ?? $item['menuName'],
                'menuIcon'       => $item['menuIcon'] ?? 'bx bx-menu',
                'menuPosition'   => (int) ($last->menuPosition ?? 0) + 1,
                'menuStatus'     => 1,
            ];
            if (!empty($sibling) && isset($sibling->menuMappedUnder) && $sibling->menuMappedUnder !== '' && $sibling->menuMappedUnder !== null) {
                $insert['menuMappedUnder'] = $sibling->menuMappedUnder;
            }
            $db->table('menu_main')->insert($insert);
            $menuId = $db->insertID();
            $action = 'added';
        } else {
            $menuId = $existing->menuId;
            if (isset($existing->menuStatus) && (string) $existing->menuStatus !== '1') {
                $db->table('menu_main')->where('menuId', $menuId)->update(['menuStatus' => 1]);
                $action = 'enabled';
            } else {
                $action = 'already';
            }
        }

        seedMenuItemToGroups($db, $menuId, $placeNear);
        return $action;
    }
}

if (!function_exists('seedMenuItemToGroups')) {
    function seedMenuItemToGroups($db, $menuId, array $placeNear = []): void
    {
        if (empty($menuId) || !$db->tableExists('menu_groupmapping')) {
            return;
        }

        $groupIds = [];

        // Prefer Super Admin (1) + Admin (2) groups from menu_auto_role_based
        if ($db->tableExists('menu_auto_role_based')) {
            $adminRoleGroups = $db->table('menu_auto_role_based')
                ->select('auto_menuGroupId')
                ->whereIn('roleId', [1, 2])
                ->get()->getResultArray();
            $groupIds = array_unique(array_map('intval', array_column($adminRoleGroups, 'auto_menuGroupId')));
        }

        // Also include groups that already have nearby sibling menus
        if (!empty($placeNear)) {
            $refMenus = $db->table('menu_main')->select('menuId')->whereIn('menuController', $placeNear)->get()->getResult();
            $refIds = array_map(static fn($row) => $row->menuId, $refMenus);
            if (!empty($refIds)) {
                $nearGroups = $db->table('menu_groupmapping')
                    ->select('mapped_groupId')
                    ->whereIn('mapped_menuId', $refIds)
                    ->groupBy('mapped_groupId')
                    ->get()
                    ->getResult();
                foreach ($nearGroups as $g) {
                    $groupIds[] = (int) ($g->mapped_groupId ?? 0);
                }
            }
        }

        $groupIds = array_values(array_unique(array_filter($groupIds)));

        if (empty($groupIds) && $db->tableExists('menu_rolegroup')) {
            $groups = $db->table('menu_rolegroup')->select('menuGroupId as mapped_groupId')->get()->getResult();
            foreach ($groups as $group) {
                $groupIds[] = (int) ($group->mapped_groupId ?? 0);
            }
            $groupIds = array_values(array_unique(array_filter($groupIds)));
        }

        foreach ($groupIds as $groupId) {
            $mapped = $db->table('menu_groupmapping')
                ->where(['mapped_groupId' => $groupId, 'mapped_menuId' => $menuId])
                ->get()->getRow();
            if (!$mapped) {
                $db->table('menu_groupmapping')->insert([
                    'mapped_groupId' => $groupId,
                    'mapped_menuId'  => $menuId,
                    'mapped_excess'  => 4,
                ]);
            } elseif ((int) $mapped->mapped_excess < 4) {
                $db->table('menu_groupmapping')
                    ->where(['mapped_groupId' => $groupId, 'mapped_menuId' => $menuId])
                    ->update(['mapped_excess' => 4]);
            }
        }
    }
}

if (!function_exists('seedCatalogMenus')) {
    function seedCatalogMenus(?array $controllers = null): array
    {
        $seeded = [];
        foreach (seedableMenuCatalog() as $item) {
            if (!empty($controllers) && !in_array($item['menuController'], $controllers, true)) {
                continue;
            }
            $seeded[] = [
                'menuName'       => $item['menuName'],
                'menuController' => $item['menuController'],
                'action'         => seedCatalogMenuItem($item),
            ];
        }
        return $seeded;
    }
}

if (!function_exists('brandingSeedMenu')) {
    function brandingSeedMenu(): void
    {
        static $alreadySeeded = false;
        if ($alreadySeeded) {
            return;
        }
        $alreadySeeded = true;

        try {
            seedCatalogMenus(['brandingSettings', 'manageScanCartPi', 'stickerSettings', 'workflowSettings']);
        } catch (\Throwable $e) {
            log_message('error', 'Branding menu seed failed: ' . $e->getMessage());
        }
    }
}
