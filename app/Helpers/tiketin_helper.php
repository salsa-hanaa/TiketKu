<?php

use App\Models\ActivityLogModel;

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('current_user')) {
    /** Data user yang sedang login (id, name, email, role) atau null. */
    function current_user(): ?array
    {
        return session()->get('user');
    }
}

if (! function_exists('has_role')) {
    function has_role(string ...$roles): bool
    {
        $u = current_user();
        return $u !== null && in_array($u['role'], $roles, true);
    }
}

if (! function_exists('role_label')) {
    function role_label(string $role): string
    {
        return [
            'admin'     => 'Super Admin',
            'organizer' => 'Event Organizer',
            'officer'   => 'Ticket Officer',
            'customer'  => 'Customer',
        ][$role] ?? ucfirst($role);
    }
}

if (! function_exists('log_activity')) {
    /** Catat aktivitas penting ke activity_logs (NFR-015). */
    function log_activity(string $activity, ?string $description = null, ?int $userId = null): void
    {
        try {
            $req = service('request');
            model(ActivityLogModel::class)->insert([
                'user_id'     => $userId ?? (current_user()['id'] ?? null),
                'activity'    => $activity,
                'description' => $description,
                'ip_address'  => method_exists($req, 'getIPAddress') ? $req->getIPAddress() : null,
            ]);
        } catch (Throwable $e) {
            log_message('error', 'log_activity gagal: ' . $e->getMessage());
        }
    }
}

if (! function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        $map = [
            'pending' => 'warning', 'paid' => 'success', 'expired' => 'secondary', 'cancelled' => 'danger',
            'refunded' => 'info', 'failed' => 'danger', 'valid' => 'success', 'used' => 'primary',
            'draft' => 'secondary', 'published' => 'success', 'archived' => 'dark', 'active' => 'success',
            'inactive' => 'secondary', 'success' => 'success', 'rejected' => 'danger',
            'onsale' => 'success', 'soldout' => 'danger', 'upcoming' => 'info', 'ended' => 'secondary',
        ];
        $labels = [
            'pending' => 'Pending', 'paid' => 'Paid', 'expired' => 'Expired', 'cancelled' => 'Cancelled',
            'refunded' => 'Refunded', 'failed' => 'Failed', 'valid' => 'Valid', 'used' => 'Used',
            'draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived', 'active' => 'Aktif',
            'inactive' => 'Nonaktif', 'success' => 'Berhasil', 'rejected' => 'Ditolak',
            'onsale' => 'Tersedia', 'soldout' => 'Habis', 'upcoming' => 'Segera', 'ended' => 'Berakhir',
        ];
        $s = (string) $status;
        return '<span class="badge rounded-pill text-bg-' . ($map[$s] ?? 'secondary') . '">' . esc($labels[$s] ?? ucfirst($s)) . '</span>';
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(?string $date, bool $withDay = false): string
    {
        if (! $date) {
            return '-';
        }
        $ts    = strtotime($date);
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $out   = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        return $withDay ? $hari[(int) date('w', $ts)] . ', ' . $out : $out;
    }
}

if (! function_exists('tgl_jam')) {
    function tgl_jam(?string $datetime): string
    {
        return $datetime ? tgl_indo($datetime) . ' ' . date('H:i', strtotime($datetime)) : '-';
    }
}

if (! function_exists('poster_url')) {
    function poster_url(?string $poster): string
    {
        return $poster ? base_url('uploads/posters/' . $poster) : base_url('assets/img/poster-default.svg');
    }
}
