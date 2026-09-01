<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class I18nCoverageTest extends TestCase
{
    public function test_all_view_message_keys_exist_in_english(): void
    {
        $keysInViews = $this->getMessageKeysFromViews();
        $enKeys = array_keys(require lang_path('en/messages.php'));
        $missing = array_diff($keysInViews, $enKeys);
        $this->assertEmpty($missing, 'Keys used in views but missing from lang/en/messages.php: '.implode(', ', $missing));
    }

    public function test_all_view_message_keys_exist_in_swahili(): void
    {
        $keysInViews = $this->getMessageKeysFromViews();
        $swKeys = array_keys(require lang_path('sw/messages.php'));
        $missing = array_diff($keysInViews, $swKeys);
        $this->assertEmpty($missing, 'Keys used in views but missing from lang/sw/messages.php: '.implode(', ', $missing));
    }

    public function test_english_and_swahili_have_same_keys(): void
    {
        $enKeys = array_keys(require lang_path('en/messages.php'));
        $swKeys = array_keys(require lang_path('sw/messages.php'));
        $enOnly = array_diff($enKeys, $swKeys);
        $swOnly = array_diff($swKeys, $enKeys);
        $this->assertEmpty($enOnly, 'Keys in EN but missing from SW: '.implode(', ', $enOnly));
        $this->assertEmpty($swOnly, 'Keys in SW but missing from EN: '.implode(', ', $swOnly));
    }

    private function getMessageKeysFromViews(): array
    {
        $bladeFiles = File::glob(resource_path('views/**/*.blade.php'));
        $keys = [];
        foreach ($bladeFiles as $file) {
            $content = File::get($file);
            preg_match_all("/__\(\s*'messages\.([a-z_]+)'\s*\)/", $content, $matches);
            if (! empty($matches[1])) {
                $keys = array_merge($keys, $matches[1]);
            }
        }

        return array_unique($keys);
    }
}
