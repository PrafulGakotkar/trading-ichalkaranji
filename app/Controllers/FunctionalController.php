<?php

namespace App\Controllers;

use App\Models\AppModel;
use App\Config\Images;
use App\Models\Master\ProjectImplementationModal;


class FunctionalController extends BaseController
{


    // Manage Mail Server setting===============================================
    function mailConfig()
    {
        // $data['title'] = 'Manage SMTP server setting';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            if ($data['userData']->userRole <= 2) {
                $AppModel = new AppModel();
                $data['mailData'] = $AppModel->getTableData('config_mail', ['mailId ' => 1]);
                return view('setting/mailConfigView', $data);
            } else {
                $data['userData'] = $this->checkUserValidity();
                return view('errors/accessDeniedPageView', $data);
            }
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function updateMailProtocol()
    {
        $postData = $this->request->getPost();
        $AppModel = new AppModel();
        $AppModel->updateTableData($table = 'config_mail', ['mailId ' => 1], $postData);
        $output = ['status' => 200, 'msg' => ''];
        echo json_encode($output);
    }
    function sendTestMail()
    {
        $test_mail = $this->request->getPost('test_mail');
        $test_mail_body = $this->request->getPost('test_mail_body');

        $AppModel = new AppModel(); // initialize modal
        $table = 'config_mail';
        $where = ['mailId' => '1'];
        $mailData = $AppModel->getTableData($table, $where);
        $email = \Config\Services::email();
        $config['protocol'] = $mailData->protocol; //mail, sendmail, or smtp
        $config['SMTPHost'] = $mailData->smtp_host; // mailer server namee
        $config['SMTPUser'] = $mailData->smtp_user; //user id used to login
        $config['SMTPPass'] = $mailData->smtp_pass; //password to login
        $config['SMTPPort'] = (int)$mailData->smtp_port; //port of mail server
        $config['SMTPCrypto'] = $mailData->smtp_crypto; //port of mail server
        $config['mailType'] = $mailData->mailtype; //port of mail server mailTitle

        $mailFrom = $mailData->smtp_user;
        $mailTitle = $mailData->mailTitle;

        $email->initialize($config);
        $email->setFrom($mailFrom, $mailTitle);
        $email->setTo($test_mail);
        $email->setSubject('Test Mail');
        $email->setMessage($test_mail_body); //your message here
        $email->send();
        $email->printDebugger(['headers']);
        $output = ['status' => 200, 'msg' => ''];
        echo json_encode($output);
    }

    function brandingSettings()
    {
        brandingSeedMenu();
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = [];
        if (!empty($data['menu'])) {
            $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
                return $userDa->menuController == $url;
            });
        }

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
        } else {
            $data['userData'] = $this->checkUserValidity();
            if (empty($data['userData'])) {
                return redirect()->to(base_url('login'));
            }
            $data['userData']->mapped_excess = $data['userData']->mapped_excess ?? '1';
            $data['userData']->menuRemark = 'Branding Settings';
        }

        if (($data['userData']->userRole ?? 99) > 2) {
            return view('errors/accessDeniedPageView', $data);
        }

        $data['title'] = 'Branding Settings';
        $data['branding'] = brandingReadJson();
        return view('setting/brandingSettingsView', $data);
    }

    function stickerSettings()
    {
        brandingSeedMenu();
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = [];
        if (!empty($data['menu'])) {
            $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
                return $userDa->menuController == $url;
            });
        }

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
        } else {
            $data['userData'] = $this->checkUserValidity();
            if (empty($data['userData'])) {
                return redirect()->to(base_url('login'));
            }
            $data['userData']->mapped_excess = $data['userData']->mapped_excess ?? '1';
            $data['userData']->menuRemark = 'Sticker Settings';
        }

        if (($data['userData']->userRole ?? 99) > 2) {
            return view('errors/accessDeniedPageView', $data);
        }

        $data['title'] = 'Sticker Settings';
        $data['stickerConfig'] = stickerReadConfig();
        return view('setting/stickerSettingsView', $data);
    }

    function updateStickerSettings()
    {
        $userData = $this->checkUserValidity();
        if (empty($userData) || ($userData->userRole ?? 99) > 2) {
            echo json_encode(['status' => 403, 'msg' => 'Not allowed']);
            return;
        }

        $existing = stickerReadConfig();
        $request = $this->request;
        $buildProfile = static function (string $key) use ($request, $existing): array {
            $raw = $request->getPost($key);
            if (!is_array($raw)) {
                $raw = [];
            }
            $engine = ($raw['engine'] ?? 'legacy') === 'custom' ? 'custom' : 'legacy';
            // Keep prior custom options when leaving engine on legacy
            if ($engine === 'legacy') {
                $prev = $existing[$key] ?? stickerDefaultProfile($key);
                $prev['engine'] = 'legacy';
                return $prev;
            }
            $defaults = stickerDefaultProfile($key);
            $pageW = (int) ($raw['page_w'] ?? ($defaults['page_w'] ?? 100));
            $pageH = (int) ($raw['page_h'] ?? ($defaults['page_h'] ?? 100));
            $layoutRaw = $raw['layout_json'] ?? ($raw['layout'] ?? []);
            if (is_string($layoutRaw)) {
                $decoded = json_decode($layoutRaw, true);
                $layoutRaw = is_array($decoded) ? $decoded : [];
            }
            $layout = stickerNormalizeLayout($layoutRaw, $pageW, $pageH);
            $fields = stickerFieldsFromLayout($layout);
            $anyField = in_array(true, $fields, true);
            $hasCode = false;
            foreach ($layout as $el) {
                if (($el['type'] ?? '') === 'code') {
                    $hasCode = true;
                    break;
                }
            }
            if (!$anyField && !$hasCode) {
                return ['_error' => 'Place at least one field or code on the ' . strtoupper($key) . ' custom sticker'];
            }
            return [
                'engine' => 'custom',
                'code_type' => $raw['code_type'] ?? 'qr',
                'page_w' => $pageW,
                'page_h' => $pageH,
                'font_size' => (int) ($raw['font_size'] ?? 11),
                'code_size' => (int) ($raw['code_size'] ?? 140),
                'show_company' => false, // derived from layout
                'fields' => $fields,
                'labels' => stickerLabelsFromLayout($layout),
                'layout' => $layout,
            ];
        };

        $itemProfile = $buildProfile('item');
        $pcsProfile = $buildProfile('pcs');
        if (!empty($itemProfile['_error']) || !empty($pcsProfile['_error'])) {
            echo json_encode([
                'status' => 400,
                'msg' => $itemProfile['_error'] ?? $pcsProfile['_error'],
            ]);
            return;
        }

        $payload = [
            'item' => $itemProfile,
            'pcs' => $pcsProfile,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!stickerWriteConfig($payload)) {
            echo json_encode(['status' => 500, 'msg' => 'Unable to save sticker settings']);
            return;
        }

        echo json_encode([
            'status' => 200,
            'msg' => 'Sticker settings saved',
            'config' => stickerReadConfig(),
        ]);
    }

    function updateBrandingSettings()
    {
        $userData = $this->checkUserValidity();
        if (empty($userData) || ($userData->userRole ?? 99) > 2) {
            echo json_encode(['status' => 403, 'msg' => 'Not allowed']);
            return;
        }

        $firmName = trim((string) $this->request->getPost('firm_name'));
        $firmShortName = trim((string) $this->request->getPost('firm_short_name'));
        if ($firmName === '') {
            echo json_encode(['status' => 400, 'msg' => 'Firmen Name is required']);
            return;
        }

        $current = brandingReadJson();
        $current['firm_name'] = $firmName;
        $current['firm_short_name'] = $firmShortName !== '' ? $firmShortName : $firmName;
        $current['updated_at'] = date('Y-m-d H:i:s');

        $logoFile = $this->request->getFile('brand_logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            if (!in_array(strtolower($logoFile->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'], true)) {
                echo json_encode(['status' => 400, 'msg' => 'Logo must be an image (jpg, png, gif, svg, webp)']);
                return;
            }
            $newLogo = $logoFile->getRandomName();
            $logoFile->move(brandingUploadDir(), $newLogo);
            brandingDeletePublicFile((string) ($current['logo'] ?? ''));
            $current['logo'] = 'app-assets/branding/' . $newLogo;
        }

        $faviconFile = $this->request->getFile('brand_favicon');
        if ($faviconFile && $faviconFile->isValid() && !$faviconFile->hasMoved()) {
            if (!in_array(strtolower($faviconFile->getExtension()), ['ico', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'], true)) {
                echo json_encode(['status' => 400, 'msg' => 'Favicon must be ico, png, jpg, gif, svg or webp']);
                return;
            }
            $newFavicon = $faviconFile->getRandomName();
            $faviconFile->move(brandingUploadDir(), $newFavicon);
            brandingDeletePublicFile((string) ($current['favicon'] ?? ''));
            $current['favicon'] = 'app-assets/branding/' . $newFavicon;
        }

        if (!brandingWriteJson($current)) {
            echo json_encode(['status' => 500, 'msg' => 'Unable to write branding.json']);
            return;
        }

        echo json_encode(['status' => 200, 'msg' => 'Branding updated', 'branding' => $current]);
    }

    function resizeImage($filepath, $thumbnailPath)
    {
        $image = \Config\Services::image();
        $image->withFile($filepath)
            ->resize(700, 600, true, 'auto')
            ->save($thumbnailPath, 60);
        //   ->fit(100, 100, 'center') 
        //   ->save($thumbnailPath);
        unlink($filepath);
    }
    # Run this modal when project is required to implement
    function projectTableImplementation()
    {
        $ProjectImplementationModal = new ProjectImplementationModal();
        $response = $ProjectImplementationModal->createTables();
        if (empty($response)) {
            echo "No tables left to create.";
        } else {
            echo "Table Create:<br>";
            foreach ($response as $index => $table) {
                echo ($index + 1) . ". " . $table . "<br>";
            }
        }
    }

    function workflowSettings()
    {
        brandingSeedMenu();
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = [];
        if (!empty($data['menu'])) {
            $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
                return $userDa->menuController == $url;
            });
        }

        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
        } else {
            $data['userData'] = $this->checkUserValidity();
            if (empty($data['userData'])) {
                return redirect()->to(base_url('login'));
            }
            $data['userData']->mapped_excess = $data['userData']->mapped_excess ?? '1';
            $data['userData']->menuRemark = 'Workflow Settings';
        }

        if (($data['userData']->userRole ?? 99) > 2) {
            return view('errors/accessDeniedPageView', $data);
        }

        $data['title'] = 'Workflow Settings';
        $data['workflowSettings'] = workflowReadSettings();
        return view('setting/workflowSettingsView', $data);
    }

    function updateWorkflowSettings()
    {
        $userData = $this->checkUserValidity();
        if (empty($userData) || ($userData->userRole ?? 99) > 2) {
            echo json_encode(['status' => 403, 'msg' => 'Not allowed']);
            return;
        }

        $forms = $this->request->getPost('forms');
        if (!is_array($forms)) {
            echo json_encode(['status' => 400, 'msg' => 'Invalid payload']);
            return;
        }

        $payload = [];
        foreach ($forms as $formKey => $formData) {
            if (!is_array($formData)) {
                continue;
            }
            $entry = [];
            if (array_key_exists('approvalRequired', $formData)) {
                $entry['approvalRequired'] = !empty($formData['approvalRequired']) && $formData['approvalRequired'] !== '0';
            }
            $entry['fields'] = [];
            $fields = is_array($formData['fields'] ?? null) ? $formData['fields'] : [];
            foreach ($fields as $fid => $fraw) {
                if (!is_array($fraw)) {
                    continue;
                }
                $entry['fields'][$fid] = [
                    'label'    => trim((string) ($fraw['label'] ?? $fid)),
                    'width'    => (string) ($fraw['width'] ?? 'col-md-3'),
                    'required' => !empty($fraw['required']) && $fraw['required'] !== '0',
                    'visible'  => !isset($fraw['visible']) || (!empty($fraw['visible']) && $fraw['visible'] !== '0'),
                ];
            }
            $payload[$formKey] = $entry;
        }

        if (!workflowWriteSettings($payload)) {
            echo json_encode(['status' => 500, 'msg' => 'Could not write settings file']);
            return;
        }
        echo json_encode(['status' => 200, 'msg' => 'Workflow settings saved', 'settings' => workflowReadSettings()]);
    }
}
