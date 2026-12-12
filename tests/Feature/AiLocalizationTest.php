<?php

namespace Tests\Feature;

use Database\Seeders\LanguageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class AiLocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LanguageSeeder::class);
    }

    public function test_ai_translation_keys_match_between_vi_and_en(): void
    {
        $vi = Lang::get('ai', [], 'vi');
        $en = Lang::get('ai', [], 'en');

        $this->assertSame(
            $this->flattenKeys($vi),
            $this->flattenKeys($en)
        );
    }

    public function test_ai_runtime_translation_keys_exist(): void
    {
        $required = [
            'busy',
            'session_expired',
            'course_writer_filled',
            'writer.content_applied',
            'tutor.title',
            'summary.error',
            'quiz.loading_detail',
            'common.close',
            'messages.network_error',
        ];

        foreach (['vi', 'en'] as $locale) {
            $catalog = Lang::get('ai', [], $locale);

            foreach ($required as $key) {
                $this->assertIsString(
                    data_get($catalog, $key),
                    "Missing ai.{$key} for locale {$locale}"
                );
            }
        }
    }

    private function flattenKeys(
        array $tree,
        string $prefix = ''
    ): array {
        $keys = [];

        foreach ($tree as $key => $value) {
            $path = $prefix === ''
                ? (string) $key
                : $prefix.'.'.$key;

            $keys[] = $path;

            if (is_array($value)) {
                $keys = array_merge(
                    $keys,
                    $this->flattenKeys($value, $path)
                );
            }
        }

        sort($keys);

        return $keys;
    }
}