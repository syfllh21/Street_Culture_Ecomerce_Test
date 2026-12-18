<?php

/**
 * Helper audit log aksi admin/owner (S-09).
 * Dimuat otomatis oleh BaseController (lihat $helpers).
 */

if (!function_exists('audit_mask')) {
    /**
     * Menyamarkan field sensitif sebelum disimpan ke audit log.
     *
     * @param mixed $data
     * @return mixed
     */
    function audit_mask($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        $sensitive = ['password', 'midtrans_snap_token', 'snap_token', 'signature_key', 'totp_secret'];
        foreach ($data as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $sensitive, true)) {
                $data[$key] = '***';
            } elseif (is_array($value)) {
                $data[$key] = audit_mask($value);
            }
        }

        return $data;
    }
}

if (!function_exists('audit_log')) {
    /**
     * Mencatat satu aksi mutasi. Tidak pernah melempar exception ke pemanggil.
     *
     * @param mixed $entitasId
     * @param mixed $sebelum  data sebelum perubahan (array/scalar/null)
     * @param mixed $sesudah  data sesudah perubahan (array/scalar/null)
     */
    function audit_log(string $aksi, string $entitas, $entitasId = null, $sebelum = null, $sesudah = null): void
    {
        static $tableOk = null;

        try {
            $db = \Config\Database::connect();

            if ($tableOk === null || $tableOk === false) {
                $tableOk = $db->tableExists('audit_log');
            }
            if (!$tableOk) {
                return;
            }

            $request = service('request');
            $ip      = method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null;

            $db->table('audit_log')->insert([
                'user_id'    => session()->get('user_id') ? (int) session()->get('user_id') : null,
                'role'       => session()->get('role') ?: null,
                'aksi'       => substr($aksi, 0, 60),
                'entitas'    => substr($entitas, 0, 60),
                'entitas_id' => $entitasId !== null ? substr((string) $entitasId, 0, 64) : null,
                'sebelum'    => $sebelum === null ? null : json_encode(audit_mask($sebelum), JSON_UNESCAPED_UNICODE),
                'sesudah'    => $sesudah === null ? null : json_encode(audit_mask($sesudah), JSON_UNESCAPED_UNICODE),
                'ip'         => $ip,
                'waktu'      => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Audit log gagal dicatat: ' . $e->getMessage());
        }
    }
}

