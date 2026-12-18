<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Tes autentikasi: S-05 (throttle, honeypot, sesi, redirect), S-05b (password kuat), S-12 (role & status akun).
 *
 * @internal
 */
final class AuthHardeningTest extends StreetCultureTestCase
{
    private function loginAs(string $email, string $password)
    {
        return $this->postWithCsrf('login', ['email' => $email, 'password' => $password]);
    }

    // ------------------------------------------------------------------ S-05: pesan generik

    public function testLoginFailureMessageIsGenericForUnknownEmailAndWrongPassword(): void
    {
        $this->loginAs('buyer1@test.local', 'password-salah');
        $wrongPassword = session()->getFlashdata('error');

        $this->loginAs('tidak-ada@test.local', 'password-salah');
        $unknownEmail = session()->getFlashdata('error');

        $this->assertSame('Email atau password salah.', $wrongPassword);
        $this->assertSame($wrongPassword, $unknownEmail);
    }

    public function testLoginSucceedsWithCorrectCredentials(): void
    {
        $res = $this->loginAs('buyer1@test.local', 'password123');

        $res->assertRedirect();
        $this->assertTrue((bool) session()->get('isLoggedIn'));
        $this->assertSame($this->fixtures['buyer1'], (int) session()->get('user_id'));
    }

    // ------------------------------------------------------------------ S-05: throttle

    public function testLoginIsThrottledAfterRepeatedFailuresForSameIpAndEmail(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->loginAs('buyer1@test.local', 'salah-' . $i);
            $this->assertSame('Email atau password salah.', session()->getFlashdata('error'));
        }

        $this->loginAs('buyer1@test.local', 'salah-lagi');
        $this->assertStringContainsString('Terlalu banyak percobaan login', (string) session()->getFlashdata('error'));
    }

    public function testThrottleOnOneEmailDoesNotLockOtherAccountsFromSameIp(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->loginAs('buyer1@test.local', 'salah-' . $i);
        }
        $this->assertStringContainsString('Terlalu banyak', (string) session()->getFlashdata('error'));

        // Akun lain dari IP yang sama masih dapat login normal
        $res = $this->loginAs('buyer2@test.local', 'password123');
        $res->assertRedirect();
        $this->assertTrue((bool) session()->get('isLoggedIn'));
    }

    public function testAccountThrottleKeyIsBoundToIpSoAttackerCannotLockVictim(): void
    {
        $superglobals = service('superglobals');
        $prevIp       = $superglobals->server('REMOTE_ADDR');

        try {
            // Penyerang dari IP A menghabiskan kuota untuk email korban
            $superglobals->setServer('REMOTE_ADDR', '203.0.113.10');
            for ($i = 0; $i < 6; $i++) {
                $this->loginAs('buyer1@test.local', 'salah-' . $i);
            }
            $this->assertStringContainsString('Terlalu banyak', (string) session()->getFlashdata('error'));

            // Korban dari IP B tetap bisa login
            $superglobals->setServer('REMOTE_ADDR', '198.51.100.77');
            $res = $this->loginAs('buyer1@test.local', 'password123');

            $res->assertRedirect();
            $this->assertTrue((bool) session()->get('isLoggedIn'));
            $this->assertSame($this->fixtures['buyer1'], (int) session()->get('user_id'));
        } finally {
            $superglobals->setServer('REMOTE_ADDR', $prevIp ?? '127.0.0.1');
        }
    }

    // ------------------------------------------------------------------ S-05: honeypot

    public function testHoneypotBlocksBotSubmissionsOnLoginAndRegister(): void
    {
        $this->expectException(\CodeIgniter\Honeypot\Exceptions\HoneypotException::class);

        $this->postWithCsrf('login', [
            'email'    => 'buyer1@test.local',
            'password' => 'password123',
            'honeypot' => 'bot-mengisi-field-tersembunyi',
        ]);
    }

    public function testRegisterHoneypotBlocksBots(): void
    {
        $this->expectException(\CodeIgniter\Honeypot\Exceptions\HoneypotException::class);

        $this->postWithCsrf('register', [
            'name'     => 'Bot Spam',
            'email'    => 'bot@test.local',
            'password' => 'Kata-Sandi-Kuat-123',
            'honeypot' => 'spam',
        ]);
    }

    // ------------------------------------------------------------------ S-05b: password kuat

    public function testRegisterRejectsShortAndCommonPasswords(): void
    {
        foreach (['abc12', 'password', 'qwerty123', '11111111', '1234567'] as $weak) {
            $this->postWithCsrf('register', [
                'name'     => 'Calon User',
                'email'    => 'calon@test.local',
                'password' => $weak,
            ]);

            $this->assertNotEmpty(session()->getFlashdata('error'), "Password lemah '{$weak}' seharusnya ditolak.");
            $this->assertSame(0, $this->db->table('users')->where('email', 'calon@test.local')->countAllResults());
        }
    }

    public function testRegisterAcceptsStrongPasswordAndAlwaysAssignsUserRole(): void
    {
        $res = $this->postWithCsrf('register', [
            'name'     => 'Calon User',
            'email'    => 'calon@test.local',
            'password' => 'Kata-Sandi-Kuat-123',
            'role'     => 'admin', // upaya mass-assignment harus diabaikan
        ]);

        $res->assertRedirectTo('/login');

        $row = $this->db->table('users')->where('email', 'calon@test.local')->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertSame('user', $row['role']);
        $this->assertTrue(password_verify('Kata-Sandi-Kuat-123', $row['password']));
    }

    public function testRegisterIsThrottledPerIp(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postWithCsrf('register', [
                'name'     => 'User ' . $i,
                'email'    => "user{$i}@test.local",
                'password' => 'Kata-Sandi-Kuat-123',
            ]);
        }

        $this->postWithCsrf('register', [
            'name'     => 'User Enam',
            'email'    => 'user6@test.local',
            'password' => 'Kata-Sandi-Kuat-123',
        ]);

        $this->assertStringContainsString('Terlalu banyak percobaan pendaftaran', (string) session()->getFlashdata('error'));
        $this->assertSame(0, $this->db->table('users')->where('email', 'user6@test.local')->countAllResults());
    }

    // ------------------------------------------------------------------ S-05: redirect_url hanya GET

    public function testRedirectUrlIsStoredOnlyForGetRequests(): void
    {
        // GET ke halaman terproteksi -> tersimpan
        $this->get('dashboard/cart');
        $this->assertStringContainsString('dashboard/cart', (string) session()->get('redirect_url'));

        session()->remove('redirect_url');

        // POST ke endpoint terproteksi -> TIDAK disimpan
        $this->postWithCsrf('upsell/respond', ['pesanan_id' => 1, 'action' => 'accept']);
        $this->assertEmpty(session()->get('redirect_url'));
    }

    // ------------------------------------------------------------------ S-12: status akun

    public function testSuspendedAccountCannotLogin(): void
    {
        $this->db->table('users')->where('id', $this->fixtures['buyer1'])->update(['status' => 'nonaktif']);

        $this->loginAs('buyer1@test.local', 'password123');

        $this->assertEmpty(session()->get('isLoggedIn'));
        $this->assertStringContainsString('dinonaktifkan', (string) session()->getFlashdata('error'));
    }

    public function testSuspendingAccountEndsActiveSession(): void
    {
        $session = $this->buyerSession('buyer2');

        $this->withSession($session)->get('dashboard/cart')->assertStatus(200);

        $this->db->table('users')->where('id', $this->fixtures['buyer2'])->update(['status' => 'nonaktif']);

        $this->withSession($session)->get('dashboard/cart')->assertRedirectTo('/login');
    }

    // ------------------------------------------------------------------ S-12: role di panel admin

    public function testAdminCannotCreateAdminOrOwnerAccounts(): void
    {
        $ajax = ['X-Requested-With' => 'XMLHttpRequest'];

        foreach (['admin', 'owner'] as $role) {
            $res = $this->postWithCsrf('admin/user/store', [
                'name'     => 'Akun Baru',
                'email'    => "baru-{$role}@test.local",
                'role'     => $role,
                'password' => 'Kata-Sandi-Kuat-123',
            ], $this->adminSession(), $ajax);

            $res->assertStatus(403);
            $this->assertSame(0, $this->db->table('users')->where('email', "baru-{$role}@test.local")->countAllResults());
        }
    }

    public function testAdminCanCreateCustomerAccountWithStrongPasswordOnly(): void
    {
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];
        $admin = $this->adminSession();

        $weak = $this->postWithCsrf('admin/user/store', [
            'name' => 'Akun Lemah', 'email' => 'lemah@test.local', 'role' => 'user', 'password' => 'password',
        ], $admin, $ajax);
        $weak->assertStatus(422);

        $empty = $this->postWithCsrf('admin/user/store', [
            'name' => 'Akun Kosong', 'email' => 'kosong@test.local', 'role' => 'user', 'password' => '',
        ], $admin, $ajax);
        $empty->assertStatus(422);

        $ok = $this->postWithCsrf('admin/user/store', [
            'name' => 'Akun Kuat', 'email' => 'kuat@test.local', 'role' => 'user', 'password' => 'Kata-Sandi-Kuat-123',
        ], $admin, $ajax);
        $ok->assertStatus(200);

        $row = $this->db->table('users')->where('email', 'kuat@test.local')->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertSame('user', $row['role']);
        $this->assertSame('aktif', $row['status']);
    }

    public function testAdminCannotModifyOrDeleteOtherAdminAccounts(): void
    {
        $ajax    = ['X-Requested-With' => 'XMLHttpRequest'];
        $otherId = $this->createExtraUser('admin-lain@test.local', 'admin');

        $update = $this->postWithCsrf('admin/user/update', [
            'id' => $otherId, 'name' => 'Diambil Alih', 'email' => 'admin-lain@test.local', 'role' => 'admin',
            'password' => 'Kata-Sandi-Kuat-123', 'status' => 'aktif',
        ], $this->adminSession(), $ajax);
        $update->assertStatus(403);
        $this->assertSame('Extra admin', $this->db->table('users')->where('id', $otherId)->get()->getRowArray()['name']);

        $delete = $this->postWithCsrf('admin/user/delete', ['id' => $otherId], $this->adminSession(), $ajax);
        $delete->assertStatus(403);
        $this->assertNotNull($this->db->table('users')->where('id', $otherId)->get()->getRowArray());
    }

    public function testAdminCannotPromoteSelfOrOthersToOwner(): void
    {
        $ajax = ['X-Requested-With' => 'XMLHttpRequest'];

        $self = $this->postWithCsrf('admin/user/update', [
            'id' => $this->fixtures['admin'], 'name' => 'Admin Test', 'email' => 'admin@test.local', 'role' => 'owner',
        ], $this->adminSession(), $ajax);
        $self->assertStatus(403);

        $other = $this->postWithCsrf('admin/user/update', [
            'id' => $this->fixtures['buyer1'], 'name' => 'Buyer Satu', 'email' => 'buyer1@test.local', 'role' => 'admin',
        ], $this->adminSession(), $ajax);
        $other->assertStatus(403);

        $this->assertSame('admin', $this->db->table('users')->where('id', $this->fixtures['admin'])->get()->getRowArray()['role']);
        $this->assertSame('user', $this->db->table('users')->where('id', $this->fixtures['buyer1'])->get()->getRowArray()['role']);
    }

    public function testAdminCanSuspendCustomerButNotSelf(): void
    {
        $ajax = ['X-Requested-With' => 'XMLHttpRequest'];

        $self = $this->postWithCsrf('admin/user/update', [
            'id' => $this->fixtures['admin'], 'name' => 'Admin Test', 'email' => 'admin@test.local', 'role' => 'admin', 'status' => 'nonaktif',
        ], $this->adminSession(), $ajax);
        $self->assertStatus(403);

        $cust = $this->postWithCsrf('admin/user/update', [
            'id' => $this->fixtures['buyer2'], 'name' => 'Buyer Dua', 'email' => 'buyer2@test.local', 'role' => 'user', 'status' => 'nonaktif',
        ], $this->adminSession(), $ajax);
        $cust->assertStatus(200);

        $this->assertSame('nonaktif', $this->db->table('users')->where('id', $this->fixtures['buyer2'])->get()->getRowArray()['status']);
    }

    // ------------------------------------------------------------------ S-05b: Lupa/Reset Password & Ubah Password Akun

    public function testForgotPasswordStoresHashedTokenAndResetIsSingleUse(): void
    {
        // 1. Minta reset untuk email yang tidak ada -> pesan generik sama (anti enumerasi)
        $this->postWithCsrf('forgot-password', ['email' => 'tidak-ada@test.local'])
            ->assertRedirectTo('/forgot-password');
        $msgUnknown = (string) session()->getFlashdata('success');
        $this->assertSame(0, $this->db->table('password_resets')->countAllResults());

        // 2. Sisipkan token mentah yang kita ketahui hash-nya (simulasi link dari email)
        $rawToken = bin2hex(random_bytes(32));
        $now      = date('Y-m-d H:i:s');
        $this->db->table('password_resets')->insert([
            'email'      => 'buyer1@test.local',
            'token_hash' => hash('sha256', $rawToken),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
            'used_at'    => null,
            'created_at' => $now,
        ]);

        // Form reset dapat diakses dengan token valid
        $this->get('reset-password/' . $rawToken)->assertStatus(200);

        // Password lemah ditolak
        $this->postWithCsrf('reset-password', [
            'token'            => $rawToken,
            'password'         => '123456',
            'password_confirm' => '123456',
        ])->assertRedirect();

        // Password kuat diterima & token langsung ditandai terpakai
        $this->postWithCsrf('reset-password', [
            'token'            => $rawToken,
            'password'         => 'Sandi-Baru-Kuat-99',
            'password_confirm' => 'Sandi-Baru-Kuat-99',
        ])->assertRedirectTo('/login');

        $user = $this->db->table('users')->where('id', $this->fixtures['buyer1'])->get()->getRowArray();
        $this->assertTrue(password_verify('Sandi-Baru-Kuat-99', (string) $user['password']));

        // Token yang sama tidak boleh bisa dipakai kedua kalinya
        $this->get('reset-password/' . $rawToken)->assertRedirectTo('/forgot-password');
        $this->assertNotEmpty($msgUnknown);
    }

    public function testAccountChangeProfileAndPasswordWorksSecurely(): void
    {
        $session = $this->buyerSession('buyer1');

        // Ubah nama profil
        $this->postWithCsrf('dashboard/account/profile', ['name' => 'Buyer Satu Baru'], $session)
            ->assertRedirect();
        $this->assertSame('Buyer Satu Baru', $this->db->table('users')->where('id', $this->fixtures['buyer1'])->get()->getRowArray()['name']);

        // Ubah password dengan password lama salah -> ditolak
        $this->postWithCsrf('dashboard/account/password', [
            'current_password' => 'salah-banget',
            'new_password'     => 'Kata-Sandi-Baru-777',
            'confirm_password' => 'Kata-Sandi-Baru-777',
        ], $session)->assertRedirect();
        $this->assertStringContainsString('tidak sesuai', (string) session()->getFlashdata('error'));

        // Ubah password dengan password lama benar + password baru kuat -> berhasil
        $this->postWithCsrf('dashboard/account/password', [
            'current_password' => 'password123',
            'new_password'     => 'Kata-Sandi-Baru-777',
            'confirm_password' => 'Kata-Sandi-Baru-777',
        ], $session)->assertRedirect();

        $user = $this->db->table('users')->where('id', $this->fixtures['buyer1'])->get()->getRowArray();
        $this->assertTrue(password_verify('Kata-Sandi-Baru-777', (string) $user['password']));
    }

    // ------------------------------------------------------------------ S-12: 2FA TOTP Login Challenge

    public function testAdminWith2faEnabledMustVerifyTotpBeforeSessionIsGranted(): void
    {
        $totp   = new \App\Libraries\TotpService();
        $secret = $totp->generateSecret();

        $this->db->table('users')->where('id', $this->fixtures['admin'])->update([
            'totp_secret'  => $secret,
            'totp_enabled' => 1,
        ]);

        // Langkah 1: Password benar -> belum isLoggedIn, diarahkan ke /login/2fa
        $res = $this->loginAs('admin@test.local', 'password123');
        $res->assertRedirectTo('/login/2fa');
        $this->assertEmpty(session()->get('isLoggedIn'));
        $pending = session()->get('pending_2fa');
        $this->assertIsArray($pending);

        // Langkah 2: Kode 2FA salah -> tetap belum login
        $this->postWithCsrf('login/2fa', ['code' => '000000'], ['pending_2fa' => $pending])
            ->assertRedirect();
        $this->assertEmpty(session()->get('isLoggedIn'));

        // Langkah 3: Kode 2FA benar -> login penuh ke admin dashboard
        $validCode = $totp->getCode($secret);
        $ok = $this->postWithCsrf('login/2fa', ['code' => $validCode], ['pending_2fa' => $pending]);
        $ok->assertRedirectTo('/admin/dashboard');
        $this->assertTrue((bool) session()->get('isLoggedIn'));
        $this->assertSame('admin', session()->get('role'));
    }
}

