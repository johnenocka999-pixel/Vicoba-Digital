<?php

use App\Models\Group;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    function setting(string $key, $default = null): ?string
    {
        try {
            return Setting::get($key, $default);
        } catch (\Exception $e) {
            return $default;
        }
    }
}
if (! function_exists('format_currency')) {
    function format_currency($amount): string
    {
        $symbol = setting('currency', 'TSh');

        return number_format((float) $amount).' '.$symbol;
    }
}
if (! function_exists('defaultGroup')) {
    function defaultGroup(): ?Group
    {
        if (Cache::has('default_group')) {
            return Cache::get('default_group');
        }
        $group = Group::first();
        if ($group) {
            Cache::put('default_group', $group, 3600);
        }
        return $group;
    }
}
if (! function_exists('defaultGroupId')) {
    function defaultGroupId(): ?int
    {
        return defaultGroup()?->id;
    }
}
