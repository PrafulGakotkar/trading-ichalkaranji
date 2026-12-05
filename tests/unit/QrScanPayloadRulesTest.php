<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Documents QR scan payload rules used by QRController::qrScanPayload
 * (shade → ST/{id}; primary → article item_code).
 *
 * @internal
 */
final class QrScanPayloadRulesTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('item_article');
    }

    /**
     * Mirror of QRController::qrScanPayload for pure unit coverage.
     */
    private function scanPayload(object $row): string
    {
        $parentId = $row->item_parent_id ?? null;
        if (!empty($parentId) && (int) $parentId > 0) {
            return 'ST/' . $row->item_id;
        }
        return itemCodeDisplay($row);
    }

    public function testPrimaryUsesArticleCode(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_code'      => 'ST/10',
            'item_parent_id' => null,
        ];

        $this->assertSame('ST/10', $this->scanPayload($primary));
    }

    public function testShadeUsesStSlashShadeIdEvenWhenArticleCodeShared(): void
    {
        $shade = (object) [
            'item_id'        => 11,
            'item_code'      => 'ST/10',
            'item_parent_id' => 10,
        ];

        $this->assertSame('ST/11', $this->scanPayload($shade));
        $this->assertSame('ST/10', itemCodeDisplay($shade));
    }

    public function testStandalonePrimaryWithoutStoredCodeFallsBack(): void
    {
        $primary = (object) [
            'item_id'        => 5,
            'item_code'      => '',
            'item_parent_id' => 0,
        ];

        $this->assertSame('ST/5', $this->scanPayload($primary));
    }
}
