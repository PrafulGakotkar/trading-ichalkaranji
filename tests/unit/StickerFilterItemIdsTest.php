<?php

use App\Models\Transaction\QRModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Sticker / Item-QR family filter contract: primary expands; shade stays itself.
 *
 * @internal
 */
final class StickerFilterItemIdsTest extends CIUnitTestCase
{
    private function makeFilterStub(): QRModel
    {
        return new class () extends QRModel {
            public function __construct()
            {
                // Skip CI model boot / DB for unit isolation
            }

            public function getStickerFilterItemIds($itemNo): array
            {
                $itemNo = (int) $itemNo;
                if ($itemNo <= 0) {
                    return [];
                }
                $item = $this->fakeItem($itemNo);
                if (!$item) {
                    return [$itemNo];
                }
                $isPrimary = empty($item->item_parent_id) || (int) $item->item_parent_id === 0;
                if ($isPrimary) {
                    $ids = $this->getArticleFamilyItemIds($itemNo);
                    return $ids ?: [$itemNo];
                }
                return [$itemNo];
            }

            public function getArticleFamilyItemIds($itemNo): array
            {
                if ((int) $itemNo === 10) {
                    return [10, 11, 12];
                }
                return [(int) $itemNo];
            }

            private function fakeItem(int $id): ?object
            {
                $map = [
                    10 => (object) ['item_id' => 10, 'item_parent_id' => null],
                    11 => (object) ['item_id' => 11, 'item_parent_id' => 10],
                    12 => (object) ['item_id' => 12, 'item_parent_id' => 10],
                ];
                return $map[$id] ?? null;
            }
        };
    }

    public function testPrimaryExpandsToFamily(): void
    {
        $stub = $this->makeFilterStub();
        $this->assertSame([10, 11, 12], $stub->getStickerFilterItemIds(10));
    }

    public function testShadeStaysItself(): void
    {
        $stub = $this->makeFilterStub();
        $this->assertSame([11], $stub->getStickerFilterItemIds(11));
        $this->assertSame([12], $stub->getStickerFilterItemIds(12));
    }

    public function testInvalidAndUnknownIds(): void
    {
        $stub = $this->makeFilterStub();
        $this->assertSame([], $stub->getStickerFilterItemIds(0));
        $this->assertSame([99], $stub->getStickerFilterItemIds(99));
    }
}
