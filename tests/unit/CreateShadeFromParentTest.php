<?php

use App\Models\Master\MasterModal;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Base colour on primary → first shade child (optional colour).
 *
 * @internal
 */
final class CreateShadeFromParentTest extends CIUnitTestCase
{
    /** @var MasterModal&\PHPUnit\Framework\MockObject\MockObject */
    private $model;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = $this->getMockBuilder(MasterModal::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getItemById', 'getChildShades', 'saveTableData'])
            ->getMock();
    }

    public function testReturnsNullWhenParentHasNoColor(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_color'     => '  ',
            'item_code'      => 'ST/10',
            'item_status'    => 1,
        ];
        $this->model->method('getItemById')->willReturn($primary);

        $this->assertNull($this->model->createShadeFromParent(10));
    }

    public function testReturnsNullForNonPrimary(): void
    {
        $shade = (object) [
            'item_id'        => 11,
            'item_parent_id' => 10,
            'item_color'     => 'BASE',
            'item_status'    => 1,
        ];
        $this->model->method('getItemById')->willReturn($shade);

        $this->assertNull($this->model->createShadeFromParent(11));
    }

    public function testReturnsExistingShadeIdWhenColorAlreadyExists(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_color'     => 'BASE',
            'item_code'      => 'DEMO/ART-001',
            'item_status'    => 1,
        ];
        $existing = (object) [
            'item_id'        => 55,
            'item_parent_id' => 10,
            'item_color'     => 'base',
            'item_status'    => 1,
        ];
        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('getChildShades')->with(10)->willReturn([$existing]);
        $this->model->expects($this->never())->method('saveTableData');

        $this->assertSame(55, $this->model->createShadeFromParent(10));
    }

    public function testCreatesShadeFromParentColor(): void
    {
        $primary = (object) [
            'item_id'           => 10,
            'item_parent_id'    => null,
            'item_color'        => 'BASE',
            'item_code'         => 'DEMO/ART-001',
            'item_name'         => 'Demo Cotton',
            'item_manufacturer' => 'Demo Mill',
            'item_yarn'         => '100%C',
            'item_unit'         => 1,
            'item_status'       => 1,
        ];
        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('getChildShades')->with(10)->willReturn([]);
        $this->model->expects($this->once())
            ->method('saveTableData')
            ->with(
                $this->callback(function (array $row) {
                    return (int) $row['item_parent_id'] === 10
                        && $row['item_color'] === 'BASE'
                        && $row['item_code'] === 'DEMO/ART-001'
                        && $row['item_name'] === 'Demo Cotton'
                        && (int) $row['item_status'] === 1;
                }),
                'mst_items'
            )
            ->willReturn(99);

        $this->assertSame(99, $this->model->createShadeFromParent(10));
    }

    public function testFindChildShadeByColorIsCaseInsensitive(): void
    {
        $kids = [
            (object) ['item_id' => 2, 'item_color' => 'Navy'],
            (object) ['item_id' => 3, 'item_color' => 'BASE'],
        ];
        $this->model->method('getChildShades')->with(10)->willReturn($kids);

        $found = $this->model->findChildShadeByColor(10, 'base');
        $this->assertNotNull($found);
        $this->assertSame(3, (int) $found->item_id);
        $this->assertNull($this->model->findChildShadeByColor(10, 'Maroon'));
    }

    public function testReturnsNullForInvalidOrMissingParent(): void
    {
        $this->assertNull($this->model->createShadeFromParent(0));
        $this->model->method('getItemById')->willReturn(null);
        $this->assertNull($this->model->createShadeFromParent(404));
    }

    public function testSiblingShadesDoNotBlockCreatingBaseColorShade(): void
    {
        $primary = (object) [
            'item_id'        => 10,
            'item_parent_id' => null,
            'item_color'     => 'BASE',
            'item_code'      => 'DEMO/ART-001',
            'item_name'      => 'Demo',
            'item_status'    => 1,
        ];
        $siblings = [
            (object) ['item_id' => 20, 'item_color' => 'MAROON'],
            (object) ['item_id' => 21, 'item_color' => 'NAVY'],
        ];
        $this->model->method('getItemById')->willReturn($primary);
        $this->model->method('getChildShades')->with(10)->willReturn($siblings);
        $this->model->expects($this->once())
            ->method('saveTableData')
            ->with(
                $this->callback(static function (array $row) {
                    return $row['item_color'] === 'BASE' && (int) $row['item_parent_id'] === 10;
                }),
                'mst_items'
            )
            ->willReturn(22);

        $this->assertSame(22, $this->model->createShadeFromParent(10));
    }

    public function testRemapIsNoOpWhenIdsInvalidOrSame(): void
    {
        $this->assertSame(0, $this->model->remapMatIdFromPrimaryToShade(0, 5));
        $this->assertSame(0, $this->model->remapMatIdFromPrimaryToShade(5, 0));
        $this->assertSame(0, $this->model->remapMatIdFromPrimaryToShade(7, 7));
    }
}
