<?php

use App\Models\Master\MasterModal;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Purchase/stock mat-id rules: primary alone OK; primary with shades must use a shade.
 *
 * @internal
 */
final class ResolveStockMatIdTest extends CIUnitTestCase
{
    /** @var MasterModal&\PHPUnit\Framework\MockObject\MockObject */
    private $model;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = $this->getMockBuilder(MasterModal::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getItemById', 'countChildShades'])
            ->getMock();
    }

    public function testRejectsEmptyMatId(): void
    {
        $result = $this->model->resolveStockMatId(0);

        $this->assertFalse($result['ok']);
        $this->assertNull($result['mat_id']);
        $this->assertStringContainsString('Select Article', $result['msg']);
    }

    public function testRejectsMissingItem(): void
    {
        $this->model->method('getItemById')->willReturn(null);

        $result = $this->model->resolveStockMatId(99);

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('not found', $result['msg']);
    }

    public function testAllowsStandalonePrimaryWithNoShades(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
        ];

        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('countChildShades')->with(10)->willReturn(0);

        $result = $this->model->resolveStockMatId(10);

        $this->assertTrue($result['ok']);
        $this->assertSame(10, $result['mat_id']);
    }

    /** Optional colour empty → 0 kids → primary still stockable. */
    public function testAllowsPrimaryWithEmptyColorAndNoShades(): void
    {
        $primary = (object) [
            'item_id'        => 16,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/16',
            'item_color'     => '',
        ];

        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('countChildShades')->with(16)->willReturn(0);

        $result = $this->model->resolveStockMatId(16);

        $this->assertTrue($result['ok']);
        $this->assertSame(16, $result['mat_id']);
    }

    /** After auto first shade from colour, primary is blocked; shade is OK. */
    public function testPrimaryBlockedAfterAutoBaseShadeButShadeAllowed(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'DEMO/ART-001',
            'item_color'     => 'BASE',
        ];
        $baseShade = (object) [
            'item_id'        => 99,
            'item_parent_id' => 10,
            'item_status'    => 1,
            'item_code'      => 'DEMO/ART-001',
            'item_color'     => 'BASE',
        ];

        $this->model->method('getItemById')->willReturnMap([
            [10, $primary],
            [99, $baseShade],
        ]);
        $this->model->method('countChildShades')->with(10)->willReturn(1);

        $blocked = $this->model->resolveStockMatId(10);
        $this->assertFalse($blocked['ok']);

        $ok = $this->model->resolveStockMatId(99);
        $this->assertTrue($ok['ok']);
        $this->assertSame(99, $ok['mat_id']);
    }

    public function testRejectsPrimaryWhenShadesExist(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
        ];

        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('countChildShades')->with(10)->willReturn(2);

        $result = $this->model->resolveStockMatId(10);

        $this->assertFalse($result['ok']);
        $this->assertNull($result['mat_id']);
        $this->assertStringContainsString('shade under the primary', $result['msg']);
    }

    public function testAllowsShadeUnderValidPrimary(): void
    {
        $shade = (object) [
            'item_id'        => 11,
            'item_parent_id' => 10,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
            'item_color'     => 'Navy',
        ];
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
        ];

        $this->model->method('getItemById')->willReturnMap([
            [11, $shade],
            [10, $primary],
        ]);

        $result = $this->model->resolveStockMatId(11);

        $this->assertTrue($result['ok']);
        $this->assertSame(11, $result['mat_id']);
    }

    public function testRejectsShadeWithBrokenParent(): void
    {
        $shade = (object) [
            'item_id'        => 11,
            'item_parent_id' => 10,
            'item_status'    => 1,
            'item_code'      => 'ST/10',
        ];

        $this->model->method('getItemById')->willReturnMap([
            [11, $shade],
            [10, null],
        ]);

        $result = $this->model->resolveStockMatId(11);

        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('not linked to a valid primary', $result['msg']);
    }

    public function testIsPrimaryItemTreatsNullAndZeroParentAsPrimary(): void
    {
        $this->assertTrue($this->model->isPrimaryItem((object) ['item_parent_id' => null]));
        $this->assertTrue($this->model->isPrimaryItem((object) ['item_parent_id' => 0]));
        $this->assertTrue($this->model->isPrimaryItem((object) ['item_parent_id' => '0']));
        $this->assertFalse($this->model->isPrimaryItem((object) ['item_parent_id' => 5]));
    }
}
