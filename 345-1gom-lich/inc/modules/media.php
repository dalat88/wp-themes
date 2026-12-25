<?php
defined('ABSPATH') || exit;

final class GOLI_Media
{
    public static function origin(): string
    {
        return (string) goli_design('media_base');
    }

    public static function reset_missing(): void
    {
        delete_option(self::MISSING_OPTION);
    }

    public const CANVAS = array(
        'flags' => array(90, 60),
        'teams' => array(150, 150),
        'leagues' => array(150, 150),
        'players' => array(128, 128),
        'coachs' => array(128, 128),
        'venues' => array(480, 270),
    );

    private const NAMED = array('flags', 'teams', 'leagues');

    private const INVALID = array('players' => array(133348, 18712, 19167, 63450));

    private const MISSING_OPTION = 'goli_media_missing';
    private const MISSING_TTL = WEEK_IN_SECONDS;
    private const MISSING_MAX = 5000;

    private static ?array $map = null;
    private static ?array $missing = null;
    private static array $cache = array();

    public static function identity(string $category, $value): ?string
    {
        if (!isset(self::CANVAS[$category]) || $value === null || $value === '' || $value === false) {
            return null;
        }
        $value = trim((string) $value);
        if (str_starts_with($value, 'http')) {
            $parts = wp_parse_url($value);
            $expected = $category === 'flags' ? '~^/flags/([a-z]{2}(?:-[a-z]{2,3})?)\.svg$~' : '~^/football/' . $category . '/(\d+)\.png$~';
            if (($parts['host'] ?? '') !== 'media.api-sports.io' || !preg_match($expected, $parts['path'] ?? '', $m)) {
                return null;
            }
            return $m[1];
        }
        if ($category === 'flags') {
            return preg_match('~^([a-z]{2}(?:-[a-z]{2,3})?)(?:\.svg)?$~D', strtolower($value), $m) ? $m[1] : null;
        }
        return preg_match('~^([1-9]\d{0,9})(?:\.(?:png|webp|jpe?g|svg))?$~D', $value, $m) ? $m[1] : null;
    }

    public static function url(string $category, $value): string
    {
        $key = $category . ':' . (is_scalar($value) ? $value : '');
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $id = self::identity($category, $value);
        $url = null;
        if ($id !== null && !self::blocked($category, $id) && !self::is_missing($category, $id)) {
            if (in_array($category, self::NAMED, true)) {
                $stem = self::map()[$category][$id] ?? null;
                if ($stem) {
                    $url = self::origin() . $category . '/' . $stem . '.webp';
                } elseif (apply_filters('goli_media_legacy_ids', true)) {
                    $url = self::origin() . $category . '/' . $id . '.webp';
                }
            } else {
                $url = self::origin() . $category . '/' . $id . '.webp';
            }
        }
        return self::$cache[$key] = $url ?? self::placeholder($category);
    }

    public static function placeholder(string $category): string
    {
        $file = match ($category) {
            'flags' => 'ph-flag',
            'leagues' => 'ph-league',
            'players', 'coachs' => 'ph-person',
            'venues' => 'ph-venue',
            default => 'ph-team',
        };
        return get_stylesheet_directory_uri() . '/assets/img/' . $file . '.svg';
    }

    public static function img(string $category, $value, string $alt, int $size, array $opts = array()): string
    {
        [$w, $h] = self::CANVAS[$category] ?? array(1, 1);
        $height = (int) round($size * $h / $w);
        return sprintf(
            '<img class="goli-picture goli-picture-%1$s%2$s" src="%3$s" alt="%4$s" width="%5$d" height="%6$d" loading="%7$s" decoding="async"%8$s>',
            esc_attr($category),
            empty($opts['class']) ? '' : ' ' . esc_attr($opts['class']),
            esc_url(self::url($category, $value)),
            esc_attr($alt),
            $size,
            $height,
            empty($opts['eager']) ? 'lazy' : 'eager',
            empty($opts['eager']) ? '' : ' fetchpriority="high"'
        );
    }

    public static function script_config(): array
    {
        $map = array();
        foreach (array_keys(self::CANVAS) as $category) {
            $map[$category] = self::placeholder($category);
        }
        $map['stream'] = self::placeholder('teams');
        return array('placeholders' => $map, 'origin' => self::origin(), 'report' => rest_url('goli/v1/media-missing'));
    }

    private static function map(): array
    {
        if (self::$map === null) {
            $file = apply_filters('goli_media_map_file', GOLI_DIR . '/data/media-map.php');
            $map = is_file($file) ? include $file : array();
            self::$map = is_array($map) ? $map : array();
        }
        return self::$map;
    }

    private static function missing(): array
    {
        if (self::$missing === null) {
            $list = get_option(self::MISSING_OPTION, array());
            self::$missing = is_array($list) ? $list : array();
        }
        return self::$missing;
    }

    private static function is_missing(string $category, string $id): bool
    {
        $at = self::missing()[$category . ':' . $id] ?? 0;
        return $at > 0 && $at > time() - self::MISSING_TTL;
    }

    public static function report_missing(string $category, string $value): bool
    {
        if (!in_array($category, self::NAMED, true) && !isset(self::CANVAS[$category])) {
            return false;
        }
        $id = self::identity($category, $value);
        if ($id === null || self::is_missing($category, $id)) {
            return $id !== null;
        }
        $url = self::url($category, $id);
        if (!str_starts_with($url, self::origin())) {
            return false;
        }
        $res = wp_remote_head($url, array('timeout' => 5, 'redirection' => 2));
        $code = is_wp_error($res) ? 0 : (int) wp_remote_retrieve_response_code($res);
        $type = is_wp_error($res) ? '' : (string) wp_remote_retrieve_header($res, 'content-type');
        if ($code === 404 || ($code === 200 && !str_starts_with($type, 'image/'))) {
            wp_cache_delete('alloptions', 'options');
            wp_cache_delete(self::MISSING_OPTION, 'options');
            $stored = get_option(self::MISSING_OPTION, array());
            $list = array_filter(is_array($stored) ? $stored : array(), fn ($at) => $at > time() - self::MISSING_TTL);
            $list[$category . ':' . $id] = time();
            if (count($list) > self::MISSING_MAX) {
                asort($list);
                $list = array_slice($list, -self::MISSING_MAX, null, true);
            }
            self::$missing = $list;
            self::$cache = array();
            update_option(self::MISSING_OPTION, $list, false);
            return true;
        }
        return false;
    }

    private static function blocked(string $category, string $id): bool
    {
        if (in_array((int) $id, self::INVALID[$category] ?? array(), true)) {
            return true;
        }
        return $category === 'venues' && isset(self::map()['venue_ambiguous'][$id]);
    }
}

function goli_img(string $category, $value, string $alt, int $size, array $opts = array()): string
{
    return GOLI_Media::img($category, $value, $alt, $size, $opts);
}

function goli_media_url(string $category, $value): string
{
    return GOLI_Media::url($category, $value);
}

add_action('rest_api_init', function () {
    register_rest_route('goli/v1', '/media-missing', array(
        'methods' => 'POST',
        'permission_callback' => '__return_true',
        'args' => array(
            'c' => array('type' => 'string', 'required' => true, 'enum' => array_keys(GOLI_Media::CANVAS)),
            'v' => array('type' => 'string', 'required' => true, 'maxLength' => 40),
        ),
        'callback' => function (WP_REST_Request $r) {
            $key = 'goli_mm_' . md5((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
            $n = (int) get_transient($key);
            if ($n >= 30) {
                return rest_ensure_response(array('missing' => false));
            }
            set_transient($key, $n + 1, MINUTE_IN_SECONDS);
            return rest_ensure_response(array('missing' => GOLI_Media::report_missing((string) $r['c'], (string) $r['v'])));
        },
    ));
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('goli-media', goli_asset_url('js/media.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    wp_localize_script('goli-media', 'GOLI_MEDIA', GOLI_Media::script_config());
}, 20);
