<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class WorkflowSettingsTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('workflow');
    }

    public function testDefaultsIncludeAllTxnFormsAndApprovals(): void
    {
        $defaults = workflowDefaultSettings();
        foreach (['po', 'purchase', 'purchaseShort', 'purchaseReturn', 'quotation', 'proforma', 'deliveryChallan', 'salesReturn', 'scanCartPi'] as $key) {
            $this->assertArrayHasKey($key, $defaults);
            $this->assertArrayHasKey('fields', $defaults[$key]);
        }
        $this->assertTrue($defaults['po']['approvalRequired']);
        $this->assertTrue($defaults['purchase']['approvalRequired']);
    }

    public function testMergePreservesOptionalApprovalOff(): void
    {
        $merged = workflowMergeSettings([
            'po' => [
                'approvalRequired' => false,
                'fields' => [
                    'poi_supplier' => [
                        'label' => 'Vendor',
                        'width' => 'col-md-6',
                        'required' => false,
                        'visible' => true,
                    ],
                ],
            ],
        ]);

        $this->assertFalse($merged['po']['approvalRequired']);
        $this->assertSame('Vendor', $merged['po']['fields']['poi_supplier']['label']);
        $this->assertSame('col-md-6', $merged['po']['fields']['poi_supplier']['width']);
        $this->assertFalse($merged['po']['fields']['poi_supplier']['required']);
    }

    public function testNormalizeRejectsInvalidWidth(): void
    {
        $field = workflowNormalizeField(
            ['label' => 'X', 'width' => 'not-a-col', 'required' => 1, 'visible' => 1],
            workflowFieldDefaults('X', 'col-md-3', true)
        );
        $this->assertSame('col-md-3', $field['width']);
    }
}
