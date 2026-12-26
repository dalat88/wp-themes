<?php
defined('ABSPATH') || exit;

const S225_VERSION = '1.0.0';
const S225_HOST = 'https://api.383.im/';
const S225_MEDIA = 'https://img.383.im/';

function s225_zone(): DateTimeZone
{
    static $zone = null;
    return $zone ??= new DateTimeZone('Asia/Ho_Chi_Minh');
}

function s225_time(string $format, int $ts = 0): string
{
    return (string) wp_date($format, $ts ?: time(), s225_zone());
}

function s225_day(int $offset = 0): string
{
    return (new DateTimeImmutable('now', s225_zone()))->modify(($offset < 0 ? '' : '+') . $offset . ' days')->format('Y-m-d');
}

function s225_day_ok(string $day): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $day, s225_zone());
    return $date && $date->format('Y-m-d') === $day;
}

function s225_day_ts(string $day): int
{
    return (new DateTimeImmutable($day, s225_zone()))->getTimestamp();
}

function s225_weekday(string $day, bool $short = false): string
{
    $n = (int) s225_time('w', s225_day_ts($day));
    return $short ? array('CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7')[$n] : array('Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy')[$n];
}

function s225_day_label(string $day): string
{
    $near = array(s225_day(-1) => 'Hôm qua', s225_day() => 'Hôm nay', s225_day(1) => 'Ngày mai');
    return ($near[$day] ?? s225_weekday($day)) . ', ' . s225_time('d/m', s225_day_ts($day));
}

function s225_slug(string $text): string
{
    $slug = sanitize_title(remove_accents(str_replace(array('đ', 'Đ', 'ə', 'Ə', '&'), array('d', 'D', 'e', 'E', ' '), $text)));
    return trim(substr((string) preg_replace('/%[0-9a-f]{2}/', '', $slug), 0, 120), '-');
}

function s225_initials(string $name): string
{
    $words = array_values(array_filter(preg_split('/[\s.\-_]+/u', trim($name)) ?: array(), fn ($w) => $w !== '' && !preg_match('/^(?:fc|cf|sc|ac|afc|the|club|team|esports?|gaming)$/iu', $w)));
    $words = $words ?: array($name);
    $text = count($words) > 1 ? mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1) : mb_substr($words[0], 0, 2);
    return mb_strtoupper($text);
}

function s225_number($value, int $decimals = 0): string
{
    return number_format((float) $value, $decimals, ',', '.');
}

function s225_image(string $folder, string $file): string
{
    $id = pathinfo($file, PATHINFO_FILENAME);
    // Verified missing team badges. Retry the origin after the negative cache expires.
    if ($folder === 'teams' && in_array($id, array('28736', '28742'), true)
        && time() < strtotime('2027-01-02 UTC')) {
        return '';
    }
    return preg_match('/^[a-z0-9-]{1,40}$/i', $id) ? S225_MEDIA . $folder . '/' . strtolower($id) . '.webp' : '';
}

function s225_logo(array $who, int $size = 24): string
{
    $name = (string) ($who['name'] ?? '');
    $src = (string) ($who['logo'] ?? '');
    $mono = (string) ($who['code'] ?? '') ?: s225_initials($name);
    if ($src === '') {
        return '<span class="s225-trademark s225-is-mono" data-mono="' . esc_attr(mb_substr($mono, 0, 4)) . '" aria-hidden="true"></span>';
    }
    return '<span class="s225-trademark" data-mono="' . esc_attr(mb_substr($mono, 0, 4)) . '" aria-hidden="true"><img src="' . esc_url($src) . '" alt="' . esc_attr('Logo ' . $name) . '" width="' . $size . '" height="' . $size . '" loading="lazy" decoding="async"></span>';
}

function s225_flag(string $file, string $country = ''): string
{
    $src = $file !== '' ? s225_image('flags', $file) : '';
    return $src === '' ? '' : '<img class="s225-nationflag" src="' . esc_url($src) . '" alt="' . esc_attr('Cờ ' . $country) . '" width="20" height="14" loading="lazy" decoding="async">';
}

const S225_ICONS = array(
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
    'left' => '<path d="m15 5-7 7 7 7"/>',
    'right' => '<path d="m9 5 7 7-7 7"/>',
    'down' => '<path d="m5 9 7 7 7-7"/>',
    'go' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'out' => '<path d="M8 16 17 7M9 7h8v8"/>',
    'play' => '<path d="M7 4.5v15l12-7.5z" fill="currentColor"/>',
    'star' => '<path d="m12 3.6 2.6 5.3 5.8.8-4.2 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8L3.600 9.700l5.800-.8z"/>',
    'clock' => '<circle cx="12" cy="12" r="8.500"/><path d="M12 7.500V12l3 2"/>',
    'calendar' => '<rect x="3.500" y="5" width="17" height="15.500" rx="2.500"/><path d="M3.500 10h17M8 3v4M16 3v4"/>',
    'table' => '<rect x="3.500" y="4.500" width="17" height="15" rx="2"/><path d="M3.500 9.500h17M9 9.500v10"/>',
    'chart' => '<path d="M4 20V4M4 20h16M8.500 16v-5M13 16V7.500M17.500 16v-3"/>',
    'ball' => '<circle cx="12" cy="12" r="8.500"/><path d="m12 8 3.800 2.800-1.500 4.400H9.700l-1.500-4.400zM12 3.500V8M20 10l-4.200.8M17 19l-2.700-3.800M7 19l2.700-3.800M4 10l4.200.8"/>',
    'cup' => '<path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4.500c0 3 1.500 4.500 3.700 4.800M16 6h3.500c0 3-1.500 4.500-3.700 4.800M12 14v3.500M8.500 20h7"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4.500 20c1-4 4-6 7.500-6s6.500 2 7.500 6"/>',
    'shield' => '<path d="M12 3.500 5 6v5.500c0 4.500 3 7.500 7 9 4-1.500 7-4.500 7-9V6z"/>',
    'ticket' => '<path d="M4 7h16v3.500a1.800 1.800 0 0 0 0 3.500V17.500H4V14a1.800 1.800 0 0 0 0-3.500zM14 7v10.500"/>',
    'code' => '<path d="m8.500 7-5 5 5 5M15.500 7l5 5-5 5M13.500 5l-3 14"/>',
    'pad' => '<path d="M7 8h10a4 4 0 0 1 4 4.400l-.4 3.600a2.400 2.400 0 0 1-4.300 1.200L15 15.500H9l-1.300 1.700a2.400 2.400 0 0 1-4.300-1.200L3 12.400A4 4 0 0 1 7 8zM8 10.500v3M6.500 12h3"/>',
    'news' => '<rect x="3.500" y="5" width="17" height="14" rx="2"/><path d="M7 9h6M7 12.500h10M7 16h10M16 9h1"/>',
    'swap' => '<path d="M4 8h14l-3.500-3.500M20 16H6l3.500 3.500"/>',
    'mail' => '<rect x="3.500" y="5.500" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
    'pin' => '<path d="M12 21s6.500-6 6.500-11a6.500 6.500 0 0 0-13 0c0 5 6.500 11 6.500 11z"/><circle cx="12" cy="10" r="2.300"/>',
    'bolt' => '<path d="M13 3 5 13.500h6L10 21l8.500-11H12.500z"/>',
);

function s225_icon(string $name, int $size = 20): string
{
    return '<svg class="s225-iconbox" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . (S225_ICONS[$name] ?? '') . '</svg>';
}

function s225_cache_dir(string $sub): string
{
    $dir = WP_CONTENT_DIR . '/cache/' . S225_STORE . '/' . $sub;
    if (!is_dir($dir) && wp_mkdir_p($dir)) {
        @file_put_contents($dir . '/index.html', '');
    }
    return $dir;
}
