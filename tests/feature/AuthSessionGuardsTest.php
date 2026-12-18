<?php

use App\Libraries\TotpService;
use Config\Services;
use Tests\Support\StreetCultureTestCase;

/**
 * Hasil review 18 Desember 2026: sesi harus mengikuti keadaan akun di database.
 *
 * @internal
 */
final class AuthSessionGuardsTest extends StreetCultureTestCase
{
    public function testSessionOfDeletedAccountIsRejected(): void
    {
        $session = $this->adminSession();
        $this->db->table('users')->where('id', $this->fixtures['admin'])->delete();

        $res = $this->withSession($session)->get('admin/dashboard');
        $res->assertRedirect();
        $this->assertStringEndsWith('/login', $res->getRedirectUrl());
    }

    public function testDemotedAdminLosesAccessImmediately(): void
    {
        $session = $this->adminSession();
        $this->db->table('users')->where('id', $this->fixtures['admin'])->update(['role' => 'user']);

        $res = $this->withSession($session)->get('admin/dashboard');
        $res->assertRedirect();
        $this->assertStringNotContainsString('/admin', $res->getRedirectUrl());
        $this->assertStringNotContainsString('/login', $res->getRedirectUrl());
    }

    public function testPasswordChangeEndsOlderSessionsButNotTheCurrentOne(): void
    {
        $oldSession               = $this->buyerSession();
        $oldSession['auth_at']    = time() - 3600;
        $this->db->table('users')->where('id', $this->fixtures['buyer1'])->update([
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        $res = $this->withSession($oldSession)->get('dashboard/account');
        $res->assertRedirect();
        $this->assertStringEndsWith('/login', $res->getRedirectUrl());

        $freshSession            = $this->buyerSession();
        $freshSession['auth_at'] = time() + 5;
        $this->withSession($freshSession)->get('dashboard/account')->assertStatus(200);
    }

    public function testAccessDeniedMessageDoesNotRevealRole(): void
    {
        $res = $this->withSession($this->buyerSession())->get('admin/dashboard');
        $res->assertRedirect();
        $this->assertStringNotContainsString('user', strtolower((string) session()->getFlashdata('error')));
    }

    public function testTotpSecretIsEncryptedAtRestAndReadable(): void
    {
        $cfg      = new \Config\Encryption();
        $cfg->key = 'hex2bin:' . bin2hex(random_bytes(32));
        \CodeIgniter\Config\Factories::injectMock('config', 'Encryption', $cfg);
        Services::resetSingle('encrypter');

        $totp   = new TotpService();
        $secret = $totp->generateSecret();
        $stored = $totp->protect($secret);

        $this->assertStringStartsWith('enc:', $stored);
        $this->assertStringNotContainsString($secret, $stored);
        $this->assertLessThanOrEqual(255, strlen($stored));
        $this->assertSame($secret, $totp->reveal($stored));

        // Secret lama (plaintext) tetap terbaca
        $this->assertSame($secret, $totp->reveal($secret));
    }
}
