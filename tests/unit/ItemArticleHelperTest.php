<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Unit tests for article / shade code helpers.
 *
 * @internal
 */
final class ItemArticleHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('item_article');
    }

    public function testSettingsDefaultsUseStPrefix(): void
    {
        $defaults = itemArticleSettingsDefaults();

        $this->assertSame('ST/', $defaults['prefix']);
        $this->assertSame('auto', $defaults['mode']);
    }

    public function testItemCodeDisplayPrefersStoredCode(): void
    {
        $row = (object) [
            'item_id'   => 99,
            'item_code' => 'ST/42',
        ];

        $this->assertSame('ST/42', itemCodeDisplay($row));
    }

    public function testItemCodeDisplayFallsBackToStSlashId(): void
    {
        $row = (object) [
            'item_id'   => 15,
            'item_code' => '',
        ];

        $this->assertSame('ST/15', itemCodeDisplay($row));
    }

    public function testItemCodeDisplayFromNumericId(): void
    {
        $this->assertSame('ST/7', itemCodeDisplay(7));
    }

    public function testItemCodeDisplayEmptyWhenNull(): void
    {
        $this->assertSame('', itemCodeDisplay(null));
        $this->assertSame('', itemCodeDisplay(''));
    }

    public function testShadeAndPrimaryShareArticleCodeDisplay(): void
    {
        $primary = (object) ['item_id' => 10, 'item_code' => 'ST/10', 'item_parent_id' => null];
        $shade   = (object) ['item_id' => 11, 'item_code' => 'ST/10', 'item_parent_id' => 10];

        $this->assertSame('ST/10', itemCodeDisplay($primary));
        $this->assertSame('ST/10', itemCodeDisplay($shade));
    }
}
