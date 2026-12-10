<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Penulisan audit log booking ke channel `audit`.
 *
 * Satu kejadian = satu baris JSON (JSON Lines). Field bawaan:
 * user_id, ip, url. Data tambahan diberikan lewat $context.
 *
 * Jangan pernah mengirim data pribadi penumpang (nama, NIK) atau data
 * sensitif pembayaran (nomor VA/kartu) ke method ini.
 */
trait LogsAudit
{
    /**
     * Tulis satu catatan audit.
     *
     * @param  string               $action  mis. "booking.paid"
     * @param  array<string,mixed>  $context data tambahan (sudah tersanitasi)
     */
    protected function audit(string $action, array $context = []): void
    {
        // Di CLI (artisan) tidak ada request HTTP yang bermakna untuk IP/URL.
        // Saat unit test, IP/URL tetap disertakan agar hasil bisa diperiksa.
        $isConsole = app()->runningInConsole() && ! app()->runningUnitTests();

        Log::channel('audit')->info($action, array_merge([
            'user_id' => Auth::id(),
            'ip' => $isConsole ? null : request()->ip(),
            'url' => $isConsole ? null : request()->url(),
        ], $context));
    }
}
