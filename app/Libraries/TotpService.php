<?php

namespace App\Libraries;

/**
 * Implementasi RFC 6238 TOTP (Time-based One-Time Password) murni PHP
 * untuk autentikasi dua faktor (2FA) akun Admin & Owner (S-12).
 *
 * Kompatibel dengan Google Authenticator, Authy, 1Password, Microsoft Authenticator
 * (SHA-1, 6 digit, interval 30 detik, Base32 RFC 4648).
 */
class TotpService
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    private const PERIOD          = 30;
    private const DIGITS          = 6;

    /**
     * Hasilkan secret acak Base32 (default 32 karakter = 160 bit entropi).
     */
    public function generateSecret(int $length = 32): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $secret   = '';
        $bytes    = random_bytes($length);

        for ($i = 0; $i < $length; $i++) {
            $secret .= $alphabet[ord($bytes[$i]) & 31];
        }

        return $secret;
    }

    /**
     * Apakah 2FA wajib bagi admin/owner? Default aktif di production; paksa lewat env `security.enforceAdmin2FA`.
     */
    public static function enforcedForAdmins(): bool
    {
        return filter_var(env('security.enforceAdmin2FA', ENVIRONMENT === 'production'), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Enkripsi secret sebelum disimpan di database (kebocoran DB / backup .sql tidak membuka 2FA).
     * Memakai `encryption.key` dari .env (jalankan `php spark key:generate`). Tanpa kunci, secret disimpan apa adanya
     * dan peringatan dicatat di log supaya pengelola segera mengisi kunci.
     */
    public function protect(string $secret): string
    {
        if (config('Encryption')->key === '') {
            log_message('warning', 'encryption.key belum diisi: secret TOTP disimpan tanpa enkripsi.');

            return $secret;
        }

        return 'enc:' . base64_encode(service('encrypter')->encrypt($secret));
    }

    /**
     * Kebalikan protect(); secret lama yang masih plaintext (tanpa awalan "enc:") tetap dapat dibaca.
     */
    public function reveal(string $stored): string
    {
        if (!str_starts_with($stored, 'enc:')) {
            return $stored;
        }

        try {
            return (string) service('encrypter')->decrypt((string) base64_decode(substr($stored, 4), true));
        } catch (\Throwable $e) {
            log_message('error', 'Secret TOTP tidak dapat didekripsi (encryption.key berubah?): ' . $e->getMessage());

            return '';
        }
    }

    /**
     * Hitung kode TOTP 6 digit pada timestamp tertentu (default waktu sekarang).
     */
    public function getCode(string $secret, ?int $timestamp = null): string
    {
        $timestamp ??= time();
        $counter    = (int) floor($timestamp / self::PERIOD);
        $binaryKey  = $this->base32Decode($secret);

        if ($binaryKey === '') {
            throw new \InvalidArgumentException('Secret TOTP Base32 tidak valid.');
        }

        // Counter 64-bit big-endian
        $timeBytes = pack('N*', 0) . pack('N*', $counter);
        $hash      = hash_hmac('sha1', $timeBytes, $binaryKey, true);

        $offset    = ord($hash[strlen($hash) - 1]) & 0x0F;
        $truncated = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        );

        $otp = $truncated % (10 ** self::DIGITS);

        return str_pad((string) $otp, self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Verifikasi kode TOTP dari pengguna dengan toleransi drift ±$discrepancy window (±30 detik default).
     */
    public function verifyCode(string $secret, string $code, int $discrepancy = 1, ?int $timestamp = null): bool
    {
        $cleanCode = preg_replace('/\s+/', '', trim($code));
        if (!is_string($cleanCode) || !preg_match('/^\d{' . self::DIGITS . '}$/', $cleanCode)) {
            return false;
        }

        $timestamp ??= time();

        try {
            for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
                $candidate = $this->getCode($secret, $timestamp + ($i * self::PERIOD));
                if (hash_equals($candidate, $cleanCode)) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }

    /**
     * Bangun URI otpauth:// untuk aplikasi Authenticator.
     */
    public function getOtpAuthUri(string $secret, string $accountName, string $issuer = 'Street Culture'): string
    {
        $label = rawurlencode($issuer) . ':' . rawurlencode($accountName);

        return sprintf(
            'otpauth://totp/%s?secret=%s&issuer=%s&algorithm=SHA1&digits=%d&period=%d',
            $label,
            rawurlencode($secret),
            rawurlencode($issuer),
            self::DIGITS,
            self::PERIOD
        );
    }

    private function base32Decode(string $secret): string
    {
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $secret) ?? '');
        if ($secret === '') {
            return '';
        }

        $alphabet = self::BASE32_ALPHABET;
        $buffer   = 0;
        $bitsLeft = 0;
        $output   = '';

        $len = strlen($secret);
        for ($i = 0; $i < $len; $i++) {
            $pos = strpos($alphabet, $secret[$i]);
            if ($pos === false) {
                return '';
            }
            $buffer    = ($buffer << 5) | $pos;
            $bitsLeft += 5;

            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output   .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }

        return $output;
    }
}

