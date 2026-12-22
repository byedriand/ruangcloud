<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Hapus akun pengguna yang emailnya tidak pernah terverifikasi
 * lebih dari 7 hari (email asal/tidak aktif). Akun terverifikasi
 * dan admin tidak pernah disentuh.
 */
class PruneUnverifiedUsers extends Command
{
    protected $signature = 'users:prune-unverified {--days=7 : Umur minimal akun belum terverifikasi sebelum dihapus}';

    protected $description = 'Hapus akun pengguna belum terverifikasi email yang sudah kedaluwarsa';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));

        $deleted = User::where('role', 'user')
            ->whereNull('email_verified_at')
            ->where('created_at', '<', now()->subDays($days))
            ->delete();

        $this->info("{$deleted} akun belum terverifikasi dihapus.");

        return self::SUCCESS;
    }
}
