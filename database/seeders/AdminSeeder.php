<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('hmc.admin.password') ?: Str::password(12, symbols: false);

        Admin::updateOrCreate(
            ['email' => config('hmc.admin.email')],
            ['name' => config('hmc.admin.name'), 'password' => $password],
        );

        if (! config('hmc.admin.password')) {
            $this->command?->warn("ADMIN_PASSWORD tanımlı değil. Oluşturulan şifre: {$password}");
        }
    }
}
