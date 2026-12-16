<?php

use App\Libraries\MidtransService;
use CodeIgniter\Config\Factories;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Midtrans;

/**
 * @internal
 */
final class MidtransServiceTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        Factories::reset('config');
        parent::tearDown();
    }

    private function makeService(string $serverKey): MidtransService
    {
        $cfg               = new Midtrans();
        $cfg->serverKey    = $serverKey;
        $cfg->clientKey    = 'TEST-CLIENT-KEY';
        $cfg->isProduction = false;

        Factories::injectMock('config', 'Midtrans', $cfg);

        return new MidtransService();
    }

    public function testVerifySignatureAcceptsValidSha512(): void
    {
        $serverKey = 'SB-Mid-server-UNIT-TEST-KEY';
        $service   = $this->makeService($serverKey);

        $orderId     = 'SC-10-1700000000';
        $statusCode  = '200';
        $grossAmount = '130000.00';
        $validSig    = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $this->assertTrue($service->verifySignature($orderId, $statusCode, $grossAmount, $validSig));
        // Format tanpa .00 juga tetap cocok berkat normalisasi
        $this->assertTrue($service->verifySignature($orderId, $statusCode, '130000', $validSig));
    }

    public function testVerifySignatureRejectsInvalidMockOrEmptyInputs(): void
    {
        $service = $this->makeService('SB-Mid-server-UNIT-TEST-KEY');

        $this->assertFalse($service->verifySignature('SC-10-1', '200', '130000.00', 'wrong-signature'));
        $this->assertFalse($service->verifySignature('MOCK-10-1', '200', '130000.00', 'MOCK-SIGNATURE'));
        $this->assertFalse($service->verifySignature('', '200', '130000.00', 'abc'));
        $this->assertFalse($service->verifySignature('SC-10-1', '', '130000.00', 'abc'));
        $this->assertFalse($service->verifySignature('SC-10-1', '200', '', 'abc'));
        $this->assertFalse($service->verifySignature('SC-10-1', '200', '130000.00', ''));
    }

    public function testVerifySignatureRejectsWhenServerKeyIsEmpty(): void
    {
        $service = $this->makeService('');
        $sig     = hash('sha512', 'SC-10-1200130000.00');

        $this->assertFalse($service->verifySignature('SC-10-1', '200', '130000.00', $sig));
    }

    public function testGetSnapTokenThrowsWhenServerKeyEmptyInsteadOfMockFallback(): void
    {
        $service = $this->makeService('');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('MIDTRANS_SERVER_KEY');

        $service->getSnapToken([
            'transaction_details' => [
                'order_id'     => 'SC-1-1700000000',
                'gross_amount' => 130000,
            ],
        ]);
    }

    public function testGetStatusThrowsWhenServerKeyEmpty(): void
    {
        $service = $this->makeService('');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('MIDTRANS_SERVER_KEY');

        $service->getStatus('SC-1-1700000000');
    }
}

