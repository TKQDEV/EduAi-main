<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            [
                'locale' => 'vi',
                'name' => 'Vietnamese',
                'native_name' => 'Tiếng Việt',
                'flag' => '🇻🇳',
                'direction' => 'ltr',
                'is_active' => true,
                'is_default' => true,
                'is_system' => true,
                'sort_order' => 1,
            ],
            [
                'locale' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'flag' => '🇬🇧',
                'direction' => 'ltr',
                'is_active' => true,
                'is_default' => false,
                'is_system' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['locale' => $language['locale']],
                [
                    ...$language,
                    'installed_at' => now(),
                ]
            );
        }
    }
}
