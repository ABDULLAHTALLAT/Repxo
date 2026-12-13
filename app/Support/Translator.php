<?php

namespace App\Support;

/**
 * ترجمة الواجهة عربي → إنجليزي.
 * القاموس في lang/en-phrases.json (عبارة عربية => ما يقابلها بالإنجليزية).
 * تُطبَّق الترجمة على كلمات/عبارات كاملة فقط (لا تلمس أجزاء الكلمات).
 * لإضافة أو تعديل ترجمة: عدّل الملف فقط، بدون أي تعديل في الصفحات.
 */
class Translator
{
    private static ?array $map = null;
    private static ?string $regex = null;

    private static function load(): void
    {
        if (self::$map !== null) {
            return;
        }
        $file = lang_path('en-phrases.json');
        $map = is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
        uksort($map, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        self::$map = $map;
        self::$regex = $map
            ? '/(?<![\p{Arabic}])(?:'.implode('|', array_map(fn ($k) => preg_quote($k, '/'), array_keys($map))).')(?![\p{Arabic}])/u'
            : null;
    }

    public static function text(string $s): string
    {
        self::load();
        if (! self::$regex || ! preg_match('/\p{Arabic}/u', $s)) {
            return $s;
        }

        return preg_replace_callback(self::$regex, fn ($m) => self::$map[$m[0]], $s) ?? $s;
    }

    public static function data(mixed $v): mixed
    {
        if (is_string($v)) {
            return self::text($v);
        }
        if (is_array($v)) {
            return array_map([self::class, 'data'], $v);
        }

        return $v;
    }
}
