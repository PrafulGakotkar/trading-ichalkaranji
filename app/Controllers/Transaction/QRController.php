<?php

namespace App\Controllers\Transaction;

use App\Controllers\BaseController;
use App\Models\Transaction\QRModel;
use App\Models\Master\MasterModal;
use App\Libraries\PDFLIB;

class QRController extends BaseController
{
    function rollSticker()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $QRModel = new QRModel();
            $data['shopData'] = $QRModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['invoiceData'] = $QRModel->getInvoiceList($data['userData']->defaultShopId);
            return view('QR/rollStickerView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function qrScanner()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $QRModel = new QRModel();
            $data['shopData'] = $QRModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['invoiceData'] = $QRModel->getInvoiceList($data['userData']->defaultShopId);
            return view('QR/qrScannerView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }
    function getRollStickerAjax()
    {

        $baseOn = $this->request->getPost('baseOn');
        $shopId  = $this->request->getPost('shopId');
        $invId = $this->request->getPost('invoiceNo');
        // $invId = 19 ;
        $startDate = $this->request->getPost('startDate');
        $endDate =  $this->request->getPost('endDate');


        $rollFrom  = '';
        $rollTo  = '';

        $QRModel = new QRModel();

        if ($baseOn == 'roll' || $baseOn == 'rollDate') {
            $rollFrom  = $this->request->getPost('rollFrom');
            $rollTo  = $this->request->getPost('rollTo');
        } else {
            $rollFrom  = null;
            $rollTo  = null;
        }

        if ($baseOn === 'date' || $baseOn === 'rollDate') {
            $startDate = $this->request->getPost('startDate');
            $endDate =  $this->request->getPost('endDate');
        } else {
            $startDate = null;
            $endDate = null;
        }

        if ($baseOn == 'invoice') {
            $data = $QRModel->getDetailOfInvoiceRolls($invId);
            return $this->printItemQr($data, 'pcs');
        }
        // echo $startDate.' ' .
        //     $endDate.' ' .
        //     $shopId.' ' .
        //     $rollFrom.' ' .
        //     $rollTo;
        // $startTime = microtime(true);
        $data = $QRModel->getRolls(
            $startDate,
            $endDate,
            $shopId,
            $rollFrom,
            $rollTo,
        );
        // $endTime = microtime(true);
        // $executionTime = $endTime - $startTime;
        // echo "Execution time: " . $executionTime . " seconds";
        // echo '<pre>';
        // print_r($data);
        return $this->printItemQr($data, 'pcs');
    }

    function getRollStickerPrinted()
    {
        $invId = $this->request->getPost('inwId'); // Get Id of Purchase Entry 
        // $invId = 19;
        $QRModel = new QRModel();
        $rollData = $QRModel->getDetailOfInvoiceRolls($invId);
        $this->printItemQr($rollData, 'pcs');
    }
    private function addLeadingZero($num)
    {
        return itemCodeDisplay($num);
    }

    /** Scan payload: shade rows use ST/{id} (unique); parents/standalone use item_code. */
    private function qrScanPayload($itemRowOrId): string
    {
        if (is_object($itemRowOrId) || is_array($itemRowOrId)) {
            $row = (object) $itemRowOrId;
            $parentId = $row->item_parent_id ?? null;
            if (!empty($parentId) && (int) $parentId > 0) {
                return 'ST/' . $row->item_id;
            }
            return itemCodeDisplay($row);
        }
        return itemCodeDisplay($itemRowOrId);
    }

    /**
     * @param iterable|array $selectedItem
     * @param string $stickerType item|pcs — profile from Sticker Settings (default pcs).
     *   pcs = 100×100 portrait roll sticker; item profile is for Item QR (100×50) via printItemQRNData.
     */
    function printItemQr($selectedItem, string $stickerType = 'pcs')
    {
        $profile = function_exists('stickerGetProfile')
            ? stickerGetProfile($stickerType)
            : ['engine' => 'legacy'];

        if (($profile['engine'] ?? 'legacy') === 'custom') {
            return $this->printItemQrCustom($selectedItem, $profile);
        }

        // ---- Legacy hardcoded layout (unchanged) ----
        $companyName = compName;
        $width = 100;
        $height = 100;
        $pageLayout = array($width, $height);
        $pdf = new PDFLIB('P', 'mm', $pageLayout, true, 'UTF-8', false);
        $pdf->SetCreator($companyName);
        $pdf->SetAuthor($companyName);
        $pdf->SetTitle($companyName);
        $pdf->SetSubject($companyName);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(10, 0, 3);
        $pdf->SetAutoPageBreak(TRUE, 0);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->SetFont('courier', '', 11); // Using Courier font for typewriter-like appearance

        if (!empty($selectedItem)) {
            foreach ($selectedItem as $pcData) {
                $pdf->AddPage('P', $pageLayout);
                $roll_name = $pcData->roll_no;
                $roll_id = $pcData->roll_id;
                $roll_qty = $pcData->roll_qty;
                $unit = $pcData->uni_code;
                $ItemId = $pcData->roll_mat_id;
                $QUALITY = $pcData->item_name;
                // Colour/shade + width come from roll_mat_id (shade under primary when shades exist)
                $COLOR = $pcData->item_color ?? '';
                $width = $pcData->item_width ?? '';
                $NW = $pcData->roll_net_wt;
                $GW = $pcData->roll_gross_wt;
                $roll_Item = itemCodeDisplay($pcData);
                $html = '<div style="text-align:center;">';
                $html .= '<img src="https://quickchart.io/qr?width=500&height=500&text=' . $roll_name . '" alt="" width="140" style="padding:0px;margin:0px;float:right;bottom: -20px;position: relative;"></div>';
                $widthtd = '40%';
                $html .= <<<EOD
                    <table style="width: 80%; border-collapse: collapse; text-align: left; font-family: Courier, monospace;">
                        <tr>

                            <td style="font-weight: bold; width: $widthtd;">ROLL NO.</td>
                            <td style="font-weight: bold; width: 80%;">: $roll_name</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; width: $widthtd;">ITEM CODE</td>
                            <td style="font-weight: bold;">: $roll_Item</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; width: $widthtd;">QUANTITY</td>
                            <td style="font-weight: bold;">: $roll_qty $unit</td>
                        </tr>
                        <tr>
                            <td style="width: $widthtd;">QUALITY</td>
                            <td>: $QUALITY</td>
                        </tr>
                        <tr>
                            <td style="width: $widthtd;">CLR/SHADE</td>
                            <td>: $COLOR</td>
                        </tr>
                        <tr>
                            <td style="width: $widthtd;">WIDTH</td>
                            <td>: $width</td>
                        </tr>
                        <tr>
                            <td style="width: $widthtd;">GW</td>
                            <td>: $GW</td>
                        </tr>
                        <tr>
                            <td style="width: $widthtd;">NW</td>
                            <td>: $NW</td>
                        </tr>
                    </table>
                EOD;

                $pdf->writeHTML($html, true, false, true, false, '');
            }
        } else {
            $pdf->AddPage('P', $pageLayout);
            $html = 'No Data Found! Please check input values';
            $pdf->writeHTML($html, true, false, true, false, '');
        }

        $pdf->lastPage();
        $this->response->setHeader("Content-Type", "application/pdf");
        $pdf->Output('Print.pdf', 'I');
    }

    /**
     * Custom sticker renderer driven by Sticker Settings layout (does not alter legacy).
     */
    private function printItemQrCustom($selectedItem, array $profile)
    {
        $companyName = defined('compName') ? compName : 'Company';
        $pageW = (int) ($profile['page_w'] ?? 100);
        $pageH = (int) ($profile['page_h'] ?? 100);
        $fontSize = (int) ($profile['font_size'] ?? 11);
        $codeSize = (int) ($profile['code_size'] ?? 140);
        $codeType = ($profile['code_type'] ?? 'qr') === 'barcode' ? 'barcode' : 'qr';
        $layout = function_exists('stickerNormalizeLayout')
            ? stickerNormalizeLayout($profile['layout'] ?? [], $pageW, $pageH, $profile['labels'] ?? [])
            : [];

        $pageLayout = [$pageW, $pageH];
        $orient = ($pageW > $pageH) ? 'L' : 'P';
        $pdf = new PDFLIB($orient, 'mm', $pageLayout, true, 'UTF-8', false);
        $pdf->SetCreator($companyName);
        $pdf->SetAuthor($companyName);
        $pdf->SetTitle($companyName);
        $pdf->SetSubject($companyName);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->SetFont('courier', '', $fontSize);

        if (!empty($selectedItem)) {
            foreach ($selectedItem as $pcData) {
                $pdf->AddPage($orient, $pageLayout);
                $roll_name = (string) ($pcData->roll_no ?? '');
                $roll_qty = $pcData->roll_qty ?? '';
                $unit = $pcData->uni_code ?? '';
                $rows = [
                    'roll_no' => $roll_name,
                    'item_code' => itemCodeDisplay($pcData),
                    'quantity' => trim($roll_qty . ' ' . $unit),
                    'quality' => $pcData->item_name ?? '',
                    'colour' => $pcData->item_color ?? '',
                    'width' => $pcData->item_width ?? '',
                    'gw' => $pcData->roll_gross_wt ?? '',
                    'nw' => $pcData->roll_net_wt ?? '',
                ];

                $codePayload = rawurlencode($roll_name);
                if ($codeType === 'barcode') {
                    $codeImg = 'https://quickchart.io/barcode?type=code128&text=' . $codePayload . '&height=60&width=240';
                } else {
                    $codeImg = 'https://quickchart.io/qr?width=500&height=500&text=' . $codePayload;
                }

                foreach ($layout as $el) {
                    $type = $el['type'] ?? '';
                    $x = (float) ($el['x'] ?? 0);
                    $y = (float) ($el['y'] ?? 0);
                    $w = (float) ($el['w'] ?? 40);
                    if ($type === 'code') {
                        $mmW = max(12, min($pageW, $w));
                        $mmH = $codeType === 'barcode' ? max(10, $mmW * 0.35) : $mmW;
                        $pxHint = max(60, min(220, $codeSize));
                        $html = '<img src="' . $codeImg . '" width="' . $pxHint . '" />';
                        $pdf->writeHTMLCell($mmW, $mmH, $x, $y, $html, 0, 0, false, true, 'L', true);
                    } elseif ($type === 'company') {
                        $pdf->SetFont('courier', 'B', $fontSize);
                        $pdf->SetXY($x, $y);
                        $pdf->MultiCell($w, max(4, $fontSize * 0.4), $companyName, 0, 'L', false, 1);
                        $pdf->SetFont('courier', '', $fontSize);
                    } elseif ($type === 'field') {
                        $id = (string) ($el['id'] ?? '');
                        $label = (string) ($el['label'] ?? strtoupper($id));
                        $val = (string) ($rows[$id] ?? '');
                        $bold = in_array($id, ['roll_no', 'item_code', 'quantity'], true);
                        $pdf->SetFont('courier', $bold ? 'B' : '', $fontSize);
                        $pdf->SetXY($x, $y);
                        $pdf->MultiCell($w, max(4, $fontSize * 0.4), $label . ' : ' . $val, 0, 'L', false, 1);
                        $pdf->SetFont('courier', '', $fontSize);
                    }
                }
            }
        } else {
            $pdf->AddPage($orient, $pageLayout);
            $pdf->writeHTML('No Data Found! Please check input values', true, false, true, false, '');
        }

        $pdf->lastPage();
        $this->response->setHeader('Content-Type', 'application/pdf');
        $pdf->Output('Print.pdf', 'I');
    }

    //  item Sticker


    function itemSticker()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $QRModel = new QRModel();
            $MasterModel = new MasterModal();
            $data['shopData'] = $QRModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['itemData'] = $MasterModel->getItems();

            return view('QR/itemStickerView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function itemQRPrint()
    {
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $QRModel = new QRModel();
            $MasterModel = new MasterModal();
            $data['shopData'] = $QRModel->getResultWhereData('mst_shop', ['compStatus' => 1]);
            $data['itemData'] = $MasterModel->getItems();

            return view('QR/itemQrView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }


    function printItemSticker()
    {
        $itemId = $this->request->getPost('itemNo');
        $shopId = $this->request->getPost('shopId');
        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');
        $QRModel = new QRModel();
        // Item Sticker screen prints roll labels (same 100×100 layout as PCS)
        $data = $QRModel->getItemStickerData($startDate, $endDate, $shopId, $itemId);
        return $this->printItemQr($data, 'pcs');
    }

    function getQrBasedItemPcDataAjax()
    {
        $pcItemId = $this->request->getPost('pcItemId');
        $isRoll = $this->request->getPost('isRoll');
        if ($isRoll == 1) {
            $output = $this->getRollBasedData($pcItemId);
        } else {
            $output = $this->getItemBasedData($pcItemId);
        }
        return  $output;
    }
    function getRollBasedData($rollId)
    {
        $QRModel = new QRModel();
        $rollData = $QRModel->getRollBasedData($rollId);
        $htmlOutput = '';
        if ($rollData->roll_id > 0) {
            $htmlOutput = '<div style="border: 1px solid lightgrey; padding: 10px;">
            <h4>Roll Details</h4>
            <div class="row">
            <div class="col-md-4"><strong>Roll No:</strong> ' . $rollData->roll_no . '</div>
            <div class="col-md-4"><strong>Item Code:</strong> ' . htmlspecialchars(itemCodeDisplay($rollData)) . '</div>
            <div class="col-md-4"><strong>Quality Name:</strong> ' . $rollData->item_name . '</div>
            <div class="col-md-4"><strong>Count/Const:</strong> ' . $rollData->item_count . ' / ' . $rollData->item_construction . '</div>
            <div class="col-md-4"><strong>Colour/Pattern:</strong> ' . $rollData->item_color . ' / ' . $rollData->item_pattern . '</div>
            <div class="col-md-4"><strong>Qty:</strong> ' . $rollData->roll_qty . ' ' . $rollData->uni_code . '</div>
            <div class="col-md-4"><strong>Width/GSM:</strong> ' . $rollData->item_width . ' / ' . $rollData->item_weight . '</div>
            <div class="col-md-4"><strong>Net Weight:</strong> ' . $rollData->roll_net_wt . '</div>
            <div class="col-md-4"><strong>Gross Weight:</strong> ' . $rollData->roll_gross_wt . '</div>
            <div class="col-md-4"><strong>Supplier:</strong> ' . $rollData->supplierName . '</div>
            <div class="col-md-4"><strong>Shop Name:</strong> ' . $rollData->shopName . '</div>
            <div class="col-md-4"><strong>Unit:</strong> ' . $rollData->uni_code . '</div>
            </div>
            </div>';
            if ($rollData->roll_status == 3) {
                $htmlOutput .= '<div class="col-md-4"><strong>Status:</strong> Stock End</div>';
            } else {

                $htmlOutput .= '<div class="col-md-4"><strong>Status:</strong> ' . (statusMap[$rollData->roll_status] ?? 'Unknown') . '</div>';
            }


            $htmlOutput .= '<div class="col-md-4"><strong>Source:</strong> ' . (sourceMap[$rollData->roll_source] ?? 'Unknown') . '</div>';


            $htmlOutput .= '<div class="col-md-4"><strong>Utilization:</strong> ' . (utilizeMap[$rollData->roll_utilize] ?? 'Unknown') . '</div>';
            if (!empty($rollData->profo_no)) {
                $htmlOutput .= '<div class="col-md-4"><strong>Proforma Invoice No:</strong> ' . $rollData->profo_no . '</div>';
            } elseif (!empty($rollData->poil_tnx_no)) {
                $htmlOutput .= '<div class="col-md-4"><strong>Process GRN:</strong> ' . $rollData->poil_tnx_no . '</div>';
            }
            $htmlOutput .= '<div style="border: 1px solid lightgrey; padding: 10px;">
            <h4>Additional Item Details</h4>
            <div class="row">
            <div class="col-md-3"><strong>Yarn:</strong> ' . $rollData->item_yarn . '</div>
            <div class="col-md-3"><strong>Waving:</strong> ' . $rollData->item_waving . '</div>
            <div class="col-md-3"><strong>Remark:</strong> ' . $rollData->item_remark . '</div>
            <div class="col-md-3"><strong>Short Code:</strong> ' . $rollData->item_short_code . '</div>';
            if (!empty($rollData->item_imgs)) {
                $images = explode(',', $rollData->item_imgs);
                $htmlOutput .= '<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">';
                foreach ($images as $index => $image) {
                    $activeClass = $index === 0 ? 'active' : '';
                    $htmlOutput .= '<div class="carousel-item ' . $activeClass . '">
                                        <img src="app-assets/uploads/itemImgs/' . trim($image) . '" class="d-block w-100" alt="...">
                                    </div>';
                }
                $htmlOutput .= '</div>
                                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>';
            } else {
                $htmlOutput .= '<div>No Images Available</div>';
            }
            // $htmlOutput .= '<div class="col-12"><img src="app-assets/uploads/itemImgs/' . $rollData->item_img . '" ></div>
            // </div>
            // </div>';
        } else {
            $htmlOutput = '<div style="border: 1px solid lightgrey; padding: 10px;">No Data Found For ' . $rollId . '!</div>';
        }

        return $htmlOutput;
    }
    function getItemBasedData($itemId)
    {
        $resolvedId = itemQrResolveToItemId((string) $itemId);
        if (!$resolvedId) {
            return '<div class="qr-scan-card text-danger p-3 border rounded">Could not resolve item. Use item code (e.g. DEMO/ART-001) or ST/{id}.</div>';
        }

        $QRModel = new QRModel();
        $family = $QRModel->getArticleShadeFamily($resolvedId);
        $shades = $family['shades'] ?? [];
        $parent = $family['parent'] ?? null;
        $focusedId = $resolvedId;

        // Article scan with shades: focus first shade (or keep parent if no shades).
        $isParentFocus = $parent && (int) $parent->item_id === $resolvedId && !empty($shades);
        if ($isParentFocus) {
            $focusedId = (int) $shades[0]->item_id;
        }

        $itemData = $QRModel->getItemDetails($focusedId);
        if (empty($itemData)) {
            return '<div class="qr-scan-card text-danger p-3 border rounded">No Data Found!</div>';
        }

        $shopStockData = $QRModel->getItemStockInShops($focusedId);
        $cumStockData = $QRModel->getItemCumulativeStockInShops($focusedId);

        if (!empty($itemData->item_imgs)) {
            $itmImages = explode(',', $itemData->item_imgs);
            $firstImage = $itmImages[0] ?? null;
            $imgPath = 'app-assets/uploads/itemImgs/' . trim((string) $firstImage);
        } else {
            $imgPath = commonAttribute['logoFile'];
        }

        $code = htmlspecialchars(itemCodeDisplay($itemData));
        $parentCode = $parent ? htmlspecialchars(itemCodeDisplay($parent)) : $code;
        $name = htmlspecialchars((string) $itemData->item_name);
        $color = htmlspecialchars((string) ($itemData->item_color ?? ''));

        $htmlOutput = '<div class="qr-scan-wrap">';
        $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-3">';
        $htmlOutput .= '<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">';
        $htmlOutput .= '<div><div class="text-muted small">Article</div><div class="fw-semibold fs-5">' . $parentCode . '</div>';
        $htmlOutput .= '<div class="text-muted">' . htmlspecialchars((string) ($parent->item_name ?? $itemData->item_name)) . '</div></div>';
        $htmlOutput .= '<img src="' . htmlspecialchars($imgPath) . '" alt="" class="qr-scan-thumb rounded border" style="width:72px;height:72px;object-fit:cover;">';
        $htmlOutput .= '</div>';

        if (!empty($shades)) {
            $htmlOutput .= '<div class="text-muted small mb-1">Shades — tap to view stock &amp; history</div>';
            $htmlOutput .= '<div class="qr-shade-chips d-flex flex-wrap gap-2 mb-2">';
            foreach ($shades as $shade) {
                $active = ((int) $shade->item_id === (int) $focusedId) ? ' active btn-primary' : ' btn-outline-secondary';
                $label = trim((string) ($shade->item_color ?: 'Shade'));
                $stock = (float) ($shade->stock_in_stock ?? 0);
                $scanCode = 'ST/' . $shade->item_id;
                $htmlOutput .= '<button type="button" class="btn btn-sm qr-shade-chip' . $active . '" data-scan-code="' . htmlspecialchars($scanCode) . '" data-item-id="' . (int) $shade->item_id . '" title="' . htmlspecialchars(itemCodeDisplay($shade)) . '">'
                    . htmlspecialchars($label) . ' <span class="badge bg-dark bg-opacity-25">' . $stock . '</span></button>';
            }
            $htmlOutput .= '</div>';
        } else {
            $htmlOutput .= '<div class="mb-2"><span class="badge bg-secondary">Standalone article</span></div>';
        }

        $htmlOutput .= '<div class="border-top pt-2 mt-1">';
        $htmlOutput .= '<div class="fw-semibold mb-2">Selected: ' . $code . ($color !== '' ? ' / ' . $color : '') . '</div>';
        $htmlOutput .= '<div class="row g-2 small">';
        $fields = [
            'Name' => $name,
            'Short Code' => htmlspecialchars((string) $itemData->item_short_code),
            'Yarn' => htmlspecialchars((string) $itemData->item_yarn),
            'Count' => htmlspecialchars((string) $itemData->item_count),
            'Construction' => htmlspecialchars((string) $itemData->item_construction),
            'Color' => $color,
            'Width' => htmlspecialchars((string) $itemData->item_width),
            'GSM' => htmlspecialchars((string) $itemData->item_weight),
            'Weaving' => htmlspecialchars((string) $itemData->item_waving),
            'Pattern' => htmlspecialchars((string) $itemData->item_pattern),
            'Unit' => htmlspecialchars((string) $itemData->uni_code),
            'HSN' => htmlspecialchars((string) $itemData->hsnNo),
            'Remark' => htmlspecialchars((string) $itemData->item_remark),
        ];
        foreach ($fields as $label => $val) {
            $htmlOutput .= '<div class="col-md-4"><span class="text-muted">' . $label . ':</span> ' . ($val !== '' ? $val : '—') . '</div>';
        }
        $htmlOutput .= '</div></div></div>';

        if (!empty($cumStockData)) {
            $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-3">
                <h6 class="mb-2">Cumulative stock (this shade)</h6>
                <div class="row g-2 small">
                    <div class="col-6 col-md-3"><span class="text-muted">Unverified:</span> ' . ($cumStockData->stock_unverified ?? 0) . '</div>
                    <div class="col-6 col-md-3"><span class="text-muted">In Stock:</span> ' . ($cumStockData->stock_in_stock ?? 0) . '</div>
                    <div class="col-6 col-md-3"><span class="text-muted">On Hold:</span> ' . ($cumStockData->stock_in_hold ?? 0) . '</div>
                    <div class="col-6 col-md-3"><span class="text-muted">Dispatched:</span> ' . ($cumStockData->stock_dispatched ?? 0) . '</div>
                </div>
            </div>';
        } else {
            $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-3 text-muted">No cumulative stock for this shade.</div>';
        }

        if (!empty($shopStockData)) {
            $distinctShops = [];
            foreach ($shopStockData as $shop) {
                $distinctShops[$shop->shopName][] = $shop;
            }

            $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-3"><h6 class="mb-2">Stock by shop</h6>';
            foreach ($distinctShops as $shopName => $rolls) {
                $htmlOutput .= '<div class="mb-3"><div class="fw-semibold mb-1">' . htmlspecialchars((string) $shopName) . '</div>';
                $htmlOutput .= '<div class="table-responsive"><table class="table table-sm table-bordered mb-1">
                <thead><tr>
                    <th>Roll No</th><th>Qty</th><th>Unit</th><th>Supplier</th><th>Location</th><th>Status</th><th>Proforma</th>
                </tr></thead><tbody>';

                $totalQty = 0;
                $totalRolls = count($rolls);

                foreach ($rolls as $roll) {
                    $statusText = '';
                    $statusClass = '';
                    switch ($roll->roll_status) {
                        case 0:
                            $statusText = 'Unverified';
                            $statusClass = 'table-warning';
                            break;
                        case 1:
                            $statusText = 'In Stock';
                            $statusClass = 'table-success';
                            break;
                        case 2:
                            $statusText = 'On Hold';
                            $statusClass = 'table-warning';
                            break;
                        case 3:
                            $statusText = 'Stock End';
                            $statusClass = 'table-danger';
                            break;
                        default:
                            $statusText = 'Unknown';
                            $statusClass = '';
                            break;
                    }

                    $totalQty += $roll->roll_qty;
                    $Sample = '';
                    if ($roll->roll_sample == 1) {
                        $Sample = ' <span class="badge bg-primary">S</span>';
                    }
                    $htmlOutput .= '<tr class="' . $statusClass . '">
                <td>' . htmlspecialchars((string) $roll->roll_no) . $Sample . '</td>
                <td>' . $roll->roll_qty . '</td>
                <td>' . htmlspecialchars((string) $roll->unitCode) . '</td>
                <td>' . htmlspecialchars((string) $roll->supplierName) . '</td>
                <td>' . htmlspecialchars((string) $roll->location) . '</td>
                <td>' . $statusText . '</td>
                <td>' . (!empty($roll->profo_no) ? '<a href="javascript:void(0);" data-proId="' . $roll->profo_id . '" onclick="openProformaWindow(this);">' . htmlspecialchars((string) $roll->profo_no) . '</a>' : 'N/A') . '</td>
                </tr>';
                }

                $htmlOutput .= '</tbody></table></div>';
                $htmlOutput .= '<div class="small fw-semibold">Total Qty: ' . $totalQty . ' | Rolls: ' . $totalRolls . '</div></div>';
            }
            $htmlOutput .= '</div>';
        } else {
            $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-3 text-muted">No open stock rolls for this shade.</div>';
        }

        $htmlOutput .= '<div class="qr-scan-card border rounded p-3 mb-2 d-flex gap-2 flex-wrap">
            <button type="button" class="showTransactionHistory btn btn-primary btn-sm" data-item="' . (int) $itemData->item_id . '">Shade history</button>
            <span class="text-muted small align-self-center">History is for the selected shade only (item_id ' . (int) $itemData->item_id . ').</span>
        </div>
        <div class="qr-scan-card border rounded p-3" id="transactionHistoryContainer"></div>
      </div>';
        return $htmlOutput;
    }

    function getTransactionHistory()
    {
        $itemId = $this->request->getPost('itemId');
        $QRModel = new QRModel();
        $transactionHistory = $QRModel->getTransactionHistoryData($itemId);
        $htmlOutput = '<div style="border: 1px solid lightgrey; padding: 10px; margin-bottom: 10px;">
            <h4>Transaction History</h4>
            <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-family: Arial, sans-serif;">
                <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #ddd; padding: 8px;">Roll No</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Quantity</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Unit</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Supplier</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Location</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Status</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Client</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Proforma Invoice No</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Utilization</th>
                </tr>
                </thead>
                <tbody>';

        if (!empty($transactionHistory)) {
            foreach ($transactionHistory as $history) {
                $statusText = '';
                $statusColor = '';
                switch ($history->roll_status) {
                    case 0:
                        $statusText = 'Unverified';
                        $statusColor = 'background-color: lightyellow;';
                        break;
                    case 1:
                        $statusText = 'In Stock';
                        $statusColor = 'background-color: lightgreen;';
                        break;
                    case 2:
                        $statusText = 'On Hold';
                        $statusColor = 'background-color: orange;';
                        break;
                    case 3:
                        $statusText = 'Stock End';
                        $statusColor = 'background-color: lightcoral;';
                        break;
                    default:
                        $statusText = 'Unknown';
                        $statusColor = 'background-color: lightgray;';
                        break;
                }

                $utilizationText = '';
                switch ($history->roll_utilize) {
                    case 0:
                        $utilizationText = 'Not Utilized';
                        break;
                    case 1:
                        $utilizationText = 'For Sale';
                        break;
                    case 2:
                        $utilizationText = 'Cutting';
                        break;
                    case 3:
                        $utilizationText = 'Process';
                        break;
                    case 4:
                        $utilizationText = 'Bundling';
                        break;
                    case 5:
                        $utilizationText = 'Stock Journal';
                        break;
                    case 6:
                        $utilizationText = 'Purchase Return';
                        break;
                    default:
                        $utilizationText = 'Unknown';
                        break;
                }
                $Sample = '';
                if ($history->roll_sample == 1) {
                    $Sample = '<span class="badge bg-primary text-dark">S</span>';
                }
                $htmlOutput .= '<tr style="' . $statusColor . '">
                <td style="border: 1px solid #ddd; padding: 8px;">' . $history->roll_no . $Sample . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $history->roll_qty . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $history->uni_code . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $history->supplierName . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $history->shopName . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $statusText . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . (!empty($history->piCustName) ? $history->piCustName : 'N/A') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . (!empty($history->profo_no) ? $history->profo_no : (!empty($history->dci_challan_no) ? $history->dci_challan_no : (!empty($history->poil_tnx_no) ? $history->poil_tnx_no : 'N/A'))) . '</td>
                <td style="border: 1px solid #ddd; padding: 8px;">' . $utilizationText . '</td>
            </tr>';
            }
        } else {
            $htmlOutput .= '<tr>
            <td colspan="9" style="border: 1px solid #ddd; padding: 8px; text-align: center;">No Transaction History Found!</td>
            </tr>';
        }

        $htmlOutput .= '</tbody>
            </table>
            </div>
        </div>';

        return $htmlOutput;
    }


    function printItemQRCode()
    {
        $itemId = $this->request->getPost('itemNo');
        $shop = $this->request->getPost('roll_shop');
        $QRModel = new QRModel();
        $data = $QRModel->getItemUpdatedData($itemId);

        $profile = function_exists('stickerGetProfile')
            ? stickerGetProfile('item')
            : ['engine' => 'legacy'];

        if (($profile['engine'] ?? 'legacy') === 'custom') {
            // Map item-master rows into the shared custom sticker field keys
            $mapped = [];
            foreach (($data ?: []) as $pcData) {
                $rollRate = $pcData->roll_rate ?? 0;
                $price = (intval($rollRate) + 86) * 96;
                $obj = clone $pcData;
                $obj->roll_no = $this->qrScanPayload($pcData);
                $obj->roll_qty = $pcData->totalQty ?? '';
                $obj->uni_code = $pcData->unit ?? '';
                $obj->item_color = trim(($pcData->item_color ?? '') . ' / ' . ($pcData->item_pattern ?? ''), ' /');
                $obj->item_width = trim(($pcData->item_width ?? '') . ' / ' . ($pcData->item_weight ?? ''), ' /');
                $obj->roll_gross_wt = '##' . itemCodeDisplay($pcData) . '-' . $price;
                $obj->roll_net_wt = trim(($pcData->item_count ?? '') . ' / ' . ($pcData->item_construction ?? ''), ' /');
                $mapped[] = $obj;
            }
            return $this->printItemQrCustom($mapped, $profile);
        }

        return $this->printItemQRNData($data);
    }

    function printItemQRNData($selectedItem)
    {
        // Legacy Item QR: fixed 100×50 mm landscape (different from PCS 100×100)
        $companyName = compName;
        $width = 100;
        $height = 50;
        $pageLayout = array($width, $height);
        $pdf = new PDFLIB('L', 'mm', $pageLayout, true, 'UTF-8', false); // Landscape mode
        $pdf->SetCreator($companyName);
        $pdf->SetAuthor($companyName);
        $pdf->SetTitle($companyName);
        $pdf->SetSubject($companyName);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(TRUE, 0);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->SetFont('courier', '', 9); // Using Courier font for typewriter-like appearance

        if (!empty($selectedItem)) {
            foreach ($selectedItem as $pcData) {
                $pdf->AddPage('L', $pageLayout); // Landscape mode
                $item_type = strtoupper(itemType[$pcData->item_type] ?? 'N/A');
                $ItemId = strtoupper($pcData->item_id ?? 'N/A');
                $QUALITY = strtoupper($pcData->item_name ?? 'N/A');
                $COLOR = strtoupper($pcData->item_color ?? 'N/A');
                $width = strtoupper($pcData->item_width ?? 'N/A');
                $GSM = strtoupper($pcData->item_weight ?? 'N/A');
                $item_count = strtoupper($pcData->item_count ?? 'N/A');
                $item_construction = strtoupper($pcData->item_construction ?? 'N/A');
                $item_pattern = strtoupper($pcData->item_pattern ?? 'N/A');
                $total_qty = strtoupper($pcData->totalQty ?? 'N/A');
                $Unit = strtoupper($pcData->unit ?? 'N/A');
                $hidden_code = strtoupper($pcData->item_short_code ?? 'N/A');
                $roll_rate = $pcData->roll_rate ?? 0; // Initialize $roll_rate with a default value
                $price = strtoupper((intval($roll_rate) + 86) * 96);

                $roll_Item = itemCodeDisplay($pcData);
                $qrPayload = rawurlencode($this->qrScanPayload($pcData));
                $html = '<div style="display: flex; justify-content: space-between; align-items: center; flex-direction: row;">';
                // $html .= '<div style="text-align:left; width: 30%;">';
                // $html .= '<img src="https://quickchart.io/qr?width=500&height=500&text=' . $ItemId . '" alt="" width="40" style="padding:0px;margin:0px;"></div>';
                $html .= '<div style="width: 30%; font-family: Courier, monospace;">';
                $widthtd = '25%';
                $html .= <<<EOD
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <tr>
                        <td rowSpan="7" style="font-weight: bold; width: 30%;"><br><br><img src="https://quickchart.io/qr?width=500&height=500&margin=1&text=$qrPayload" alt="" width="130px" style="padding:0px;margin:0px;"></td>
                            <td style=" width: $widthtd;">ITEM_CODE</td>
                            <td style="font-weight: bold; width: 45%;">: $roll_Item</td>
                        </tr>
                        <tr>
                            <td style=" width: $widthtd;">QUALITY</td>
                            <td style="">: $QUALITY</td>
                        </tr>
                        <tr>
                            <td style=" width: $widthtd;">CT/CST</td>
                            <td style="">: $item_count / $item_construction</td>
                        </tr>
                        <tr>
                            <td style=" width: $widthtd;">CLR/PTN</td>
                            <td style="">: $COLOR / $item_pattern</td>
                        </tr>
                        <tr>
                            <td style=" width: $widthtd;">QUANTITY</td>
                            <td style="font-weight: bold;">: $total_qty $Unit</td>
                        </tr>
                        <tr>
                            <td style=" width: $widthtd;">WD/GSM</td>
                            <td style="">: $width / $GSM</td>
                        </tr>
                        <tr>
                            <td colSpan="2" style="">##$roll_Item-$price</td>
                        </tr>
                    </table>
                EOD;
                $html .= '</div></div>';

                $pdf->writeHTML($html, true, false, true, false, '');
            }
        } else {
            $pdf->AddPage('L', $pageLayout); // Landscape mode
            $html = 'No Data Found! Please check input values';
            $pdf->writeHTML($html, true, false, true, false, '');
        }

        $pdf->lastPage();
        $this->response->setHeader("Content-Type", "application/pdf");
        $pdf->Output('Print.pdf', 'I');
        // echo $html;
    }
}
