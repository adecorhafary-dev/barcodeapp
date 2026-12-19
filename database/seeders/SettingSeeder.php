<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'store', 'key' => 'store.name', 'value' => 'Kedai Siiteng', 'is_public' => true],
            ['group' => 'store', 'key' => 'store.logo', 'value' => '/images/logo-kedai-iteng.svg', 'is_public' => true],
            ['group' => 'store', 'key' => 'store.phone', 'value' => '+62 812-0000-0000', 'is_public' => true],
            ['group' => 'store', 'key' => 'store.address', 'value' => 'Alamat Kedai Siiteng', 'is_public' => true],
            ['group' => 'app', 'key' => 'app.currency', 'value' => 'IDR', 'is_public' => true],
            ['group' => 'app', 'key' => 'app.timezone', 'value' => 'Asia/Jakarta', 'is_public' => false],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
