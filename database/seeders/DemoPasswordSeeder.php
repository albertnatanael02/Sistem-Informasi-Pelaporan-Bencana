<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Masyarakat;

class DemoPasswordSeeder extends Seeder
{
    /**
     * Set password tiap akun masyarakat dengan pola: username + "123".
     * Setiap akun mendapat hash bcrypt sendiri (password boleh berbeda-beda).
     *
     * Jalankan: php artisan db:seed --class=DemoPasswordSeeder
     */
    public function run(): void
    {
        $updated = 0;

        Masyarakat::whereNotNull('username')
            ->orderBy('id_masyarakat')
            ->each(function (Masyarakat $m) use (&$updated) {
                $plain = $m->username . '123';

                $m->password_hash = Hash::make($plain);
                $m->save();

                $updated++;
                $this->command->info("  {$m->username}  ->  {$plain}");
            });

        $this->command->info("Selesai. {$updated} akun diperbarui.");
    }
}
