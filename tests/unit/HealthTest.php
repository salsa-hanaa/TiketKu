<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class HealthTest extends CIUnitTestCase
{
    public function testAppPathIsDefined(): void
    {
        $this->assertTrue(defined('APPPATH'));
    }

    public function testTiketinConfigLoads(): void
    {
        $cfg = config('Tiketin');
        $this->assertGreaterThan(0, $cfg->paymentTimeoutMinutes);
        $this->assertArrayHasKey('qris', $cfg->paymentMethods);
    }
}
