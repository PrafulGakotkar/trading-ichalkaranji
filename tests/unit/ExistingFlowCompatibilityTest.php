<?php

use App\Models\Master\MasterModal;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Guards that Article/Shade rules do not break legacy standalone-item workflows.
 *
 * @internal
 */
final class ExistingFlowCompatibilityTest extends CIUnitTestCase
{
    /** @var MasterModal&\PHPUnit\Framework\MockObject\MockObject */
    private $model;

    protected function setUp(): void
    {
        parent::setUp();
        helper('item_article');

        $this->model = $this->getMockBuilder(MasterModal::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getItemById', 'countChildShades'])
            ->getMock();
    }

    public function testLegacyStandaloneItemStillSavesAsStockMat(): void
    {
        $legacy = (object) [
            'item_id'        => 3,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/3',
        ];
        $this->model->method('getItemById')->willReturn($legacy);
        $this->model->method('countChildShades')->willReturn(0);

        $result = $this->model->resolveStockMatId(3);

        $this->assertTrue($result['ok'], 'Standalone primary without shades must remain valid for PE/PO/stock');
        $this->assertSame(3, $result['mat_id']);
    }

    public function testPrimaryWithZeroParentStringStillTreatedPrimary(): void
    {
        $legacy = (object) [
            'item_id'        => 8,
            'item_parent_id' => '0',
            'item_status'    => 1,
            'item_code'      => 'DEMO/8',
        ];
        $this->model->method('getItemById')->willReturn($legacy);
        $this->model->method('countChildShades')->willReturn(0);

        $this->assertTrue($this->model->isPrimaryItem($legacy));
        $result = $this->model->resolveStockMatId(8);
        $this->assertTrue($result['ok']);
    }

    public function testDisplayCodeDoesNotForceStPrefixWhenCustomCodeExists(): void
    {
        $row = (object) ['item_id' => 20, 'item_code' => 'ART-001'];
        $this->assertSame('ART-001', itemCodeDisplay($row));
    }

    public function testEmptyAssertArrayDoesNotBlockEmptyDrafts(): void
    {
        $this->assertNull(assertStockMatIds([]));
    }

    public function testShadeSelectionStillRequiredOnlyWhenChildrenExist(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
        ];
        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('countChildShades')->willReturnMap([
            [10, 2],
        ]);

        $blocked = $this->model->resolveStockMatId(10);
        $this->assertFalse($blocked['ok']);
        $this->assertStringContainsString('shade under the primary', $blocked['msg']);
    }
}
