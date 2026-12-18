<?php

namespace App\Validation;

/**
 * Aturan validasi kustom aplikasi.
 */
class CustomRules
{
    /** @var list<string> */
    private const COMMON_PASSWORDS = [
        '12345678', '123456789', '1234567890', '123123123', '11111111', '00000000', '87654321',
        'password', 'password1', 'password123', 'passw0rd', 'p@ssw0rd', 'qwertyui', 'qwerty123',
        'qwertyuiop', '1q2w3e4r', '1qaz2wsx', 'abc12345', 'abcd1234', 'iloveyou', 'admin123',
        'admin1234', 'administrator', 'welcome1', 'letmein1', 'monkey123', 'dragon123',
        'streetculture', 'street123', 'streetculture123', 'indonesia', 'indonesia123', 'bismillah',
        'sayangku', 'rahasia123', 'katasandi', 'kuncirahasia', '12341234', '123456a', 'a1234567',
    ];

    /**
     * Password minimal 8 karakter, bukan password umum, dan bukan satu karakter yang diulang.
     */
    public function strong_password(?string $str = null, ?string &$error = null): bool
    {
        $str = (string) $str;

        if (mb_strlen($str) < 8) {
            $error = 'Password minimal 8 karakter.';
            return false;
        }

        if (in_array(mb_strtolower($str), self::COMMON_PASSWORDS, true)) {
            $error = 'Password terlalu umum dan mudah ditebak. Gunakan kombinasi yang lebih unik.';
            return false;
        }

        if (preg_match('/^(.)\1+$/u', $str) === 1) {
            $error = 'Password tidak boleh berupa satu karakter yang diulang.';
            return false;
        }

        return true;
    }
}

