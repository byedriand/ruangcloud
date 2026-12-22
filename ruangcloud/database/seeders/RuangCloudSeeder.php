<?php

namespace Database\Seeders;

use App\Models\StorageNode;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RuangCloudSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = env('RUANGCLOUD_DEMO_PASSWORD');
        if (! $demoPassword) {
            throw new \RuntimeException('RUANGCLOUD_DEMO_PASSWORD belum diisi di file .env');
        }

        $gb = 1024 ** 3;

        $users = [
            ['Administrator',  'admin@ruangcloud.id',  'admin', 1000, true],
            ['Naufal Azmi',    'naufal@ruangcloud.id', 'user',  5,    true],
            ['Sona Mardiana',  'sona@ruangcloud.id',   'user',  5,    true],
            ['Anggraeni Ghea', 'ghea@ruangcloud.id',   'user',  5,    true],
            ['Muhamad Aziz',   'aziz@ruangcloud.id',   'user',  5,    false],
        ];

        foreach ($users as [$name, $email, $role, $quotaGb, $active]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill([
                'name'        => $name,
                'password'    => Hash::make($demoPassword),
                'role'        => $role,
                'quota_bytes' => $quotaGb * $gb,
                'is_active'   => $active,
                // Akun demo dianggap terverifikasi agar tetap bisa masuk.
                'email_verified_at' => now(),
            ])->save();
        }

        // 3 storage node, ditampilkan generik sebagai Server 1/2/3. Code & path internal tetap
        // (jakarta/bandung/surabaya) agar file replika yang sudah tersimpan tidak yatim.
        // Di pengembangan = 3 folder lokal; di server nyata arahkan ke mount/server berbeda.
        foreach ([['jakarta', 'Server 1'], ['bandung', 'Server 2'], ['surabaya', 'Server 3']] as [$code, $name]) {
            StorageNode::updateOrCreate(['code' => $code], [
                'name'           => $name,
                'path'           => storage_path('app/nodes/' . $code),
                'capacity_bytes' => 100 * $gb,
                'status'         => 'active',
            ]);
        }
    }
}
