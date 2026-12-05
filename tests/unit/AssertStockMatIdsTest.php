<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Shared assertStockMatIds / resolveStockMatIdResult helpers used by txn saves.
 *
 * @internal
 */
final class AssertStockMatIdsTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('item_article');
    }

    public function testAssertStockMatIdsSkipsEmptyEntries(): void
    {
        // Empty slots in posted arrays should not fail validation
        $this->assertNull(assertStockMatIds([null, '', false]));
    }

    public function testItemArticleOptgroupHtmlStandalonePrimary(): void
    {
        $items = [
            (object) [
                'item_id'        => 10,
                'item_code'      => 'ST/10',
                'item_name'      => 'Poplin',
                'item_color'     => 'Base',
                'item_parent_id' => null,
            ],
        ];

        $html = itemArticleOptgroupHtml($items);

        $this->assertStringContainsString('value="10"', $html);
        $this->assertStringContainsString('Primary', $html);
        $this->assertStringNotContainsString('<optgroup', $html);
    }

    public function testItemArticleOptgroupHtmlNestsShadesUnderPrimary(): void
    {
        $items = [
            (object) [
                'item_id'        => 10,
                'item_code'      => 'ST/10',
                'item_name'      => 'Poplin',
                'item_color'     => '',
                'item_parent_id' => null,
            ],
            (object) [
                'item_id'        => 11,
                'item_code'      => 'ST/10',
                'item_name'      => 'Poplin',
                'item_color'     => 'Navy',
                'item_parent_id' => 10,
            ],
            (object) [
                'item_id'        => 12,
                'item_code'      => 'ST/10',
                'item_name'      => 'Poplin',
                'item_color'     => 'Ivory',
                'item_parent_id' => 10,
            ],
        ];

        $html = itemArticleOptgroupHtml($items, 11);

        $this->assertStringContainsString('<optgroup', $html);
        $this->assertStringContainsString('All shades', $html);
        $this->assertStringContainsString('Navy', $html);
        $this->assertStringContainsString('Ivory', $html);
        $this->assertStringContainsString('value="11" selected', $html);
    }

    public function testBackwardCompatibleStandaloneItemsStillSelectable(): void
    {
        // Legacy items without shades must remain selectable (no forced shade)
        $items = [
            (object) [
                'item_id'        => 5,
                'item_code'      => 'ST/5',
                'item_name'      => 'Legacy',
                'item_parent_id' => 0,
            ],
        ];
        $html = itemArticleOptgroupHtml($items, 5);

        $this->assertStringContainsString('value="5" selected', $html);
        $this->assertStringContainsString('Legacy', $html);
    }
}
