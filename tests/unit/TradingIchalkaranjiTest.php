<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Video cases V2/V3/V4/V9 formula + QC stage guards.
 *
 * @internal
 */
final class TradingIchalkaranjiTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('trading');
    }

    public function testPendingEqualsTotalMinusDispatched(): void
    {
        // V4 Summary
        $this->assertSame(14.01, tradingPendingMeters(64.01, 50.0));
        $this->assertSame(0.0, tradingPendingMeters(64.01, 64.01));
        $this->assertSame(0.01, tradingPendingMeters(256.03, 256.02));
    }

    public function testNearZeroPendingHighlight(): void
    {
        $this->assertTrue(tradingIsNearZeroPending(0.01));
        $this->assertTrue(tradingIsNearZeroPending(0.0));
        $this->assertFalse(tradingIsNearZeroPending(0.02));
    }

    public function testRollBalanceAndDispatched(): void
    {
        // V2 register
        $this->assertSame(64.01, tradingBalanceMeters(64.01, 1));
        $this->assertSame(0.0, tradingBalanceMeters(64.01, 3, 1));
        $this->assertSame(64.01, tradingDispatchedMeters(64.01, 3, 1));
        $this->assertSame(0.0, tradingDispatchedMeters(64.01, 1, 0));
        // Cutting end does not count as sale dispatched
        $this->assertSame(0.0, tradingDispatchedMeters(64.01, 3, 2));
    }

    public function testMatrixGrandTotal(): void
    {
        // V3
        $rows = [
            ['roll_label' => 'R1', 'cells' => ['1' => 64.01, '2' => 0.01], 'row_total' => 64.02],
            ['roll_label' => 'R2', 'cells' => ['1' => 64.01, '2' => 0.0], 'row_total' => 64.01],
        ];
        $this->assertSame(128.03, tradingMatrixGrandTotal($rows));
    }

    public function testQcStageNormalization(): void
    {
        // V9
        $this->assertSame(0, tradingNormalizeQcStage(0));
        $this->assertSame(1, tradingNormalizeQcStage(1));
        $this->assertSame(2, tradingNormalizeQcStage(2));
        $this->assertSame(0, tradingNormalizeQcStage(9));
        $this->assertSame('Mending', qcStageMap[1]);
        $this->assertSame('Checking', qcStageMap[2]);
        $this->assertSame('OK', qcStageMap[0]);
    }

    public function testPartialDispatchFiftyFromSixtyFour(): void
    {
        // V7 Excel demo: dispatch 50 from 64.01
        $meter = 64.01;
        $sold = 50.0;
        $leftover = tradingPendingMeters($meter, $sold);
        $this->assertSame(14.01, $leftover);
        $this->assertFalse(tradingIsNearZeroPending($leftover));
    }
}
