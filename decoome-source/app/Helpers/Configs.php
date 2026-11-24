<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class Configs
{
    public static function getContent(string $key, $default = null)
    {
        return DB::table('configs')->where('key', $key)->first()->value ?? $default;
    }

    public static function convertPersianNumbersToEnglish($string = 1)
    {

        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', 'أ', 'إ', 'ك', 'ي', 'ؤ', 'ة', 'ۀ', '', ''];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'ا', 'ا', 'ک', 'ی', 'و', '', '', '', ''];

        return str_replace($persianNumbers, $englishNumbers, $string);

    }

    public static function isMobile()
    {
        try {
            return $GLOBALS['isMobile'];
        } catch (\Exception $exception) {
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

            return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $ua);
        }
    }

    public static function loadConfigs($array)
    {
        if (is_array($array)) {
            $configs = DB::table('configs')->whereIn('key', $array)->pluck('value', 'key')->toArray();
            $GLOBALS['configs'] = array_merge($GLOBALS['configs'], $configs);
        }
    }

    public static function getCurrency()
    {
        if (Configs::get('currency') == '$') {
            return '$';
        } elseif (Configs::get('currency') == '€') {
            return '€';
        } elseif (Configs::get('currency') == '£') {
            return '£';
        } else {
            return __('wallet.toman');
        }
    }

    public static function get(string $key, $default = null, $disable_cache = false)
    {
        try {
            if ($disable_cache) {
                $config = DB::table('configs')->where('key', $key)->first()->value ?? null;
            } else {
                $config =
                    (
                        $GLOBALS['configs'][$key] ??
                        $GLOBALS['_ENV'][$key] ??
                        Config::get('env')[$key] ??
                        DB::table('configs')->where('key', $key)->first()->value ??
                        Configs::set($key, $default) ??
                        $default ??
                        null
                    );
            }

            return $config ?? null;
        } catch (\Exception $exception) {
            if (app()->environment() == 'update') {
                header('Location: /setup/optimize');
                exit();
            } elseif (!app()->isLocal()) {
                abort('500');
            } else {
                dd($exception->getMessage());
            }
        }
    }

    public static function set(?string $key = null, ?string $value = null, $type = 'active')
    {
        if (($key !== null)) {
            try {
                DB::table('configs')->updateOrInsert([
                    'key' => $key,
                    'value' => $value,
                    'type' => $type,
                ]);
            } catch (\Exception $exception) {
                DB::table('configs')->wherekey($key)->update([
                    'value' => $value,
                ]);
            }
        } else {
            try {
                DB::table('configs')->updateOrInsert([
                    'key' => $key,
                    'value' => $value,
                ]);
            } catch (\Exception $exception) {
                DB::table('configs')->wherekey($key)->update([
                    'value' => $value,
                ]);
            }
        }
        if ($value == null) {
            DB::table('configs')->wherekey($key)->update([
                'value' => null,
            ]);
        }

        return null;
    }
}
