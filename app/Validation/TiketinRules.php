<?php

namespace App\Validation;

class TiketinRules
{
    /** Tanggal harus hari ini atau setelahnya. */
    public function after_today(?string $value, ?string &$error = null): bool
    {
        if ($value === null || $value === '' || strtotime($value) === false) {
            return false;
        }
        if ($value < date('Y-m-d')) {
            $error = 'Tanggal acara tidak boleh di masa lalu.';
            return false;
        }
        return true;
    }
}
