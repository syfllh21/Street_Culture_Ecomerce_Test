<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Tes unit helper keamanan: response (S-02/S-07), upload (S-06), audit mask (S-09), aturan password (S-05b).
 *
 * @internal
 */
final class SecurityHelpersTest extends CIUnitTestCase
{
    /** PNG 1x1 piksel valid */
    private const PNG_B64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private string $tmpDir;

    protected function setUp(): void
    {
        parent::setUp();
        helper(['response', 'upload', 'audit']);

        $this->tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sc_upload_test_' . bin2hex(random_bytes(4));
        mkdir($this->tmpDir, 0755, true);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->tmpDir . DIRECTORY_SEPARATOR . '*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir($this->tmpDir);
        parent::tearDown();
    }

    private function writeTmp(string $bytes, string $name = 'upload.tmp'): string
    {
        $path = $this->tmpDir . DIRECTORY_SEPARATOR . $name;
        file_put_contents($path, $bytes);

        return $path;
    }

    // ------------------------------------------------------------------ S-07 / S-02

    public function testSafeErrorMessageHidesInternalDetails(): void
    {
        $e = new \RuntimeException("SQLSTATE[42S02]: Base table or view not found: 1146 Table 'street_culture.rahasia' doesn't exist");

        $msg = safe_error_message($e);

        $this->assertStringNotContainsString('SQLSTATE', $msg);
        $this->assertStringNotContainsString('rahasia', $msg);
        $this->assertSame('Terjadi kesalahan pada server. Silakan coba lagi.', $msg);
    }

    public function testJsonErrorSetsRealStatusCodeAndBothMessageKeys(): void
    {
        $res = json_error(404, 'Data tidak ditemukan');

        $this->assertSame(404, $res->getStatusCode());
        $body = json_decode((string) $res->getBody(), true);
        $this->assertSame('error', $body['status']);
        $this->assertSame('Data tidak ditemukan', $body['message']);
        $this->assertSame('Data tidak ditemukan', $body['msg']);
    }

    public function testJsonErrorDoesNotLeakExceptionMessage(): void
    {
        $res = json_error(500, 'Gagal menyimpan', new \RuntimeException('detail-internal-sql'));

        $this->assertSame(500, $res->getStatusCode());
        $this->assertStringNotContainsString('detail-internal-sql', (string) $res->getBody());
    }

    public function testJsonValidationErrorReturns422WithErrorList(): void
    {
        $res = json_validation_error(['nama' => 'Nama wajib diisi.', 'harga' => 'Harga tidak valid.']);

        $this->assertSame(422, $res->getStatusCode());
        $body = json_decode((string) $res->getBody(), true);
        $this->assertSame('Nama wajib diisi.', $body['message']);
        $this->assertSame(['nama' => 'Nama wajib diisi.', 'harga' => 'Harga tidak valid.'], $body['msg']);
    }

    // ------------------------------------------------------------------ S-06

    public function testSecureImageProcessStoresValidImageWithRandomName(): void
    {
        $tmp  = $this->writeTmp(base64_decode(self::PNG_B64), 'kiriman-klien.php.png');
        $name = secure_image_process($tmp, $this->tmpDir . DIRECTORY_SEPARATOR . 'out');

        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}\.(webp|png|jpg)$/', $name);
        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'out' . DIRECTORY_SEPARATOR . $name);
        $this->assertStringNotContainsString('kiriman-klien', $name);

        foreach (glob($this->tmpDir . DIRECTORY_SEPARATOR . 'out' . DIRECTORY_SEPARATOR . '*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir($this->tmpDir . DIRECTORY_SEPARATOR . 'out');
    }

    public function testSecureImageProcessRejectsPhpDisguisedAsImage(): void
    {
        $tmp = $this->writeTmp('<?php system($_GET["c"]); ?>', 'shell.png');

        $this->expectException(\RuntimeException::class);
        secure_image_process($tmp, $this->tmpDir . DIRECTORY_SEPARATOR . 'out');
    }

    public function testSecureImageProcessRejectsNonImageContent(): void
    {
        $tmp = $this->writeTmp("GIF89a<script>alert(1)</script>", 'x.jpg');

        $this->expectException(\RuntimeException::class);
        secure_image_process($tmp, $this->tmpDir . DIRECTORY_SEPARATOR . 'out');
    }

    public function testSecureImageProcessStripsAppendedPayloadWhenGdIsAvailable(): void
    {
        if (!function_exists('imagecreatefromstring')) {
            $this->markTestSkipped('Ekstensi GD tidak aktif di PHP ini (aktifkan extension=gd untuk menguji re-encode).');
        }

        $polyglot = base64_decode(self::PNG_B64) . '<?php system($_GET["c"]); ?>';
        $tmp      = $this->writeTmp($polyglot, 'polyglot.png');
        $outDir   = $this->tmpDir . DIRECTORY_SEPARATOR . 'out';

        $name = secure_image_process($tmp, $outDir);
        $this->assertStringNotContainsString('<?php', (string) file_get_contents($outDir . DIRECTORY_SEPARATOR . $name));

        @unlink($outDir . DIRECTORY_SEPARATOR . $name);
        @rmdir($outDir);
    }

    public function testSafeDeleteUploadOnlyRemovesInsideTargetDirectory(): void
    {
        $inside  = $this->writeTmp('x', 'lama.png');
        $outsideDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sc_outside_' . bin2hex(random_bytes(3));
        mkdir($outsideDir);
        $outside = $outsideDir . DIRECTORY_SEPARATOR . 'rahasia.txt';
        file_put_contents($outside, 'penting');

        // Path traversal harus dinetralkan oleh basename()
        safe_delete_upload($this->tmpDir, '../' . basename($outsideDir) . '/rahasia.txt');
        safe_delete_upload($this->tmpDir, 'lama.png');

        $this->assertFileDoesNotExist($inside);
        $this->assertFileExists($outside);

        @unlink($outside);
        @rmdir($outsideDir);
    }

    // ------------------------------------------------------------------ S-09

    public function testAuditMaskHidesSensitiveKeysRecursively(): void
    {
        $masked = audit_mask([
            'name'                => 'Budi',
            'password'            => 'rahasia',
            'midtrans_snap_token' => 'tok',
            'nested'              => ['password' => 'x', 'ok' => 1],
        ]);

        $this->assertSame('Budi', $masked['name']);
        $this->assertSame('***', $masked['password']);
        $this->assertSame('***', $masked['midtrans_snap_token']);
        $this->assertSame('***', $masked['nested']['password']);
        $this->assertSame(1, $masked['nested']['ok']);
    }

    // ------------------------------------------------------------------ S-05b

    /**
     * @dataProvider provideWeakPasswords
     */
    public function testStrongPasswordRuleRejectsWeakPasswords(string $password): void
    {
        $error = null;
        $rules = new \App\Validation\CustomRules();

        $this->assertFalse($rules->strong_password($password, $error));
        $this->assertNotEmpty($error);
    }

    /** @return iterable<string, array{0: string}> */
    public static function provideWeakPasswords(): iterable
    {
        yield 'terlalu pendek' => ['abc123'];
        yield '7 karakter' => ['abcd123'];
        yield 'umum: password' => ['password'];
        yield 'umum: qwerty123' => ['qwerty123'];
        yield 'umum: huruf besar' => ['PASSWORD123'];
        yield 'satu karakter diulang' => ['aaaaaaaaaa'];
        yield 'angka diulang' => ['1111111111'];
    }

    public function testStrongPasswordRuleAcceptsReasonablePasswords(): void
    {
        $error = null;
        $rules = new \App\Validation\CustomRules();

        foreach (['Kata-Sandi-Kuat-123', 'kopi susu gula aren', 'S7reet#Culture!', '8karakter'] as $pw) {
            $this->assertTrue($rules->strong_password($pw, $error), "Password '{$pw}' seharusnya diterima.");
        }
    }

    // ------------------------------------------------------------------ S-12 (TOTP RFC 6238)

    public function testTotpServiceGeneratesValidBase32SecretAndVerifiesCodes(): void
    {
        $totp   = new \App\Libraries\TotpService();
        $secret = $totp->generateSecret();

        $this->assertMatchesRegularExpression('/^[A-Z2-7]{32}$/', $secret);

        $now  = 1700000000;
        $code = $totp->getCode($secret, $now);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);

        // Kode valid pada timestamp yang sama & dalam toleransi ±30 detik
        $this->assertTrue($totp->verifyCode($secret, $code, 1, $now));
        $this->assertTrue($totp->verifyCode($secret, $code, 1, $now + 30));
        // Kode ditolak di luar jendela waktu & format salah
        $this->assertFalse($totp->verifyCode($secret, $code, 1, $now + 120));
        $this->assertFalse($totp->verifyCode($secret, 'abcdef', 1, $now));
        $this->assertFalse($totp->verifyCode($secret, '12345', 1, $now));

        // URI otpauth terbentuk rapi
        $uri = $totp->getOtpAuthUri($secret, 'owner@test.local');
        $this->assertStringStartsWith('otpauth://totp/', $uri);
        $this->assertStringContainsString('secret=' . $secret, $uri);
    }

    public function testTotpServiceMatchesRfc6238Sha1Vector(): void
    {
        // RFC 6238 Appendix B: secret ASCII "12345678901234567890" = Base32 "GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ"
        // Pada t = 59 (counter = 1), 8-digit = 94287082 -> 6-digit = 287082
        $totp = new \App\Libraries\TotpService();
        $code = $totp->getCode('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', 59);

        $this->assertSame('287082', $code);
    }
}

