<?php
defined('ABSPATH') || exit;

const SM_VERSION = '1.0.0';

defined('SM_IMG') || define('SM_IMG', 'https://img.383.im/');

define('SM_DIR', dirname(__DIR__));

function sm_input(string $key, string $method = 'GET'): string {
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}


function sm_tz(): DateTimeZone {
    static $tz;
    return $tz ??= new DateTimeZone(SM_TZ);
}

function sm_day(int $offset = 0, ?string $from = null): string {
    $date = new DateTimeImmutable($from ?? 'now', sm_tz());
    return $date->modify(sprintf('%+d day', $offset))->format('Y-m-d');
}

function sm_is_day($value): bool {
    return is_string($value)
        && preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $m)
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function sm_weekday(string $day, bool $long = false): string {
    $n = (int) (new DateTimeImmutable($day, sm_tz()))->format('w');
    $short = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    $full = ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'];
    return $long ? $full[$n] : $short[$n];
}

function sm_dm(string $day, string $format = 'd/m'): string {
    return (new DateTimeImmutable($day, sm_tz()))->format($format);
}

function sm_day_label(string $day): string {
    return [sm_day(-1) => 'Hôm qua', sm_day() => 'Hôm nay', sm_day(1) => 'Ngày mai'][$day]
        ?? sm_weekday($day) . ' ' . sm_dm($day);
}

function sm_day_long(string $day): string {
    return sm_weekday($day, true) . ', ' . sm_dm($day, 'd/m/Y');
}

function sm_img(string $group, $ref): string {
    $key = strtolower(preg_replace('/\.[a-z]+\z/i', '', basename((string) $ref)));
    if ($group === 'flags') {
        return preg_match('/\A[a-z]{2}(-[a-z0-9]+)?\z/', $key) ? SM_IMG . "flags/$key.webp" : '';
    }
    return preg_match('/\A[1-9]\d{0,9}\z/', $key) ? SM_IMG . "$group/$key.webp" : '';
}

function sm_logo(string $src, string $name, int $size = 24, string $class = ''): string {
    $initial = mb_strtoupper(mb_substr(trim($name) ?: '•', 0, 1));
    $img = $src ? sprintf('<img src="%1$s" alt="%3$s" width="%2$d" height="%2$d" loading="lazy" decoding="async" referrerpolicy="no-referrer">', esc_url($src), $size, esc_attr('Logo ' . $name)) : '';
    return sprintf('<span class="m7-logo m7-logo-%d %s" data-i="%s" aria-hidden="true">%s</span>',
        $size, esc_attr($class), esc_attr($initial), $img);
}

function sm_team_logo(array $team, int $size = 24): string {
    return sm_logo(sm_img('teams', $team['logo'] ?? $team['id'] ?? ''), $team['name'] ?? '', $size, 'm7-logo-team');
}

function sm_league_logo(array $league, int $size = 20): string {
    return sm_logo(sm_img('leagues', $league['logo'] ?? $league['id'] ?? ''), sm_league_name($league), $size, 'm7-logo-league');
}

function sm_flag(string $flag, int $size = 16, string $country = ''): string {
    $src = sm_img('flags', $flag);
    return $src ? sprintf('<img class="m7-flag" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
        esc_url($src), esc_attr(trim('Cờ ' . $country)), $size, (int) round($size * 0.7)) : '';
}

function sm_yt_thumb(string $id, string $size = 'mqdefault'): string {
    return 'https://i.ytimg.com/vi/' . rawurlencode($id) . "/$size.jpg";
}

function sm_slug(string $text): string {
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(remove_accents($text))), '-');
}

const SM_SECTIONS = [
    'streams' => 'truc-tiep-bong-da', 'fixtures' => 'lich-thi-dau-bong-da', 'results' => 'ket-qua-bong-da',
    'odds' => 'ty-le-keo-bong-da', 'standings' => 'bang-xep-hang', 'leagues' => 'giai-dau', 'video' => 'video',
];

const SM_SECTION_LABELS = [
    'streams' => 'Trực tiếp bóng đá', 'fixtures' => 'Lịch thi đấu', 'results' => 'Kết quả',
    'odds' => 'Tỷ lệ kèo', 'standings' => 'Bảng xếp hạng', 'leagues' => 'Giải đấu', 'video' => 'Video',
];

const SM_ROUTE_SECTION = [
    'streams' => 'streams', 'stream' => 'streams', 'fixtures' => 'fixtures', 'results' => 'results',
    'odds' => 'odds', 'odds-live' => 'odds', 'standings-index' => 'standings', 'standings' => 'standings',
    'leagues' => 'leagues', 'league' => 'leagues', 'video' => 'video',
];

const SM_SECTION_ROOTS = ['streams' => 'streams', 'fixtures' => 'fixtures', 'results' => 'results', 'odds' => 'odds', 'standings-index' => 'standings', 'leagues' => 'leagues', 'video' => 'video'];

const SM_LEGACY_BASES = ['lich-thi-dau' => 'fixtures', 'ket-qua' => 'results', 'ty-le-keo' => 'odds', 'xem-truc-tiep' => 'streams', 'truc-tiep' => 'streams'];

function sm_section_page(string $section, bool $fresh = false): ?WP_Post {
    static $memo = [];
    if (!$fresh && array_key_exists($section, $memo)) {
        return $memo[$section];
    }
    $ids = (array) get_option('sm_section_pages', []);
    $page = !empty($ids[$section]) ? get_post((int) $ids[$section]) : null;
    if ((!$page || $page->post_type === 'attachment') && isset(SM_SECTIONS[$section]) && ($found = sm_post_by_path(SM_SECTIONS[$section]) ?: sm_section_page_seeded($section))) {
        $page = $found;
        $ids[$section] = $found->ID;
        update_option('sm_section_pages', $ids, true);
    }
    return $memo[$section] = $page && $page->post_type === 'page' && $page->post_status === 'publish' ? $page : null;
}

function sm_section_page_seeded(string $section): ?WP_Post {
    $order = array_search($section, array_keys(SM_SECTIONS), true) + 1;
    foreach (get_posts(['post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 30, 'meta_key' => '_theme_owner', 'meta_value' => SM_STORE]) as $p) {
        $tag = get_post_meta($p->ID, '_sm_section', true);
        if ($tag === $section || ($tag === '' && (int) $p->menu_order === $order)) {
            return $p;
        }
    }
    return null;
}

function sm_base(string $section): string {
    $page = sm_section_page($section);
    $uri = $page ? (string) get_page_uri($page) : '';
    return $uri !== '' ? $uri : SM_SECTIONS[$section];
}

function sm_bases(): array {
    $out = [];
    foreach (array_keys(SM_SECTIONS) as $section) {
        $out[$section] = sm_base($section);
    }
    return $out;
}

function sm_section_label(string $section): string {
    $page = sm_section_page($section);
    return $page ? wp_strip_all_tags(get_the_title($page)) : SM_SECTION_LABELS[$section];
}

function sm_url(string $route, string $arg = ''): string {
    $path = match ($route) {
        'live', 'streams' => sm_base('streams') . '/' . ($route === 'streams' && $arg ? "$arg/" : ''),
        'fixtures', 'results', 'odds' => sm_base($route) . '/' . ($arg && sm_is_day($arg) && $arg !== sm_day() ? '?ngay=' . $arg : ''),
        'odds-live' => sm_base('odds') . '/truc-tiep/',
        'standings', 'leagues', 'video' => sm_base($route) . '/' . ($arg ? "$arg/" : ''),
        default => '',
    };
    return home_url('/' . $path);
}

function sm_url_league(array $league, string $base = 'leagues'): string {
    $name = $league['name_vi'] ?? $league['name'] ?? '';
    return sm_url($base, trim(sm_slug($name) . '-' . (int) $league['id'], '-'));
}

function sm_url_season(string $base, int $season, int $latest): string {
    return $season && $season !== $latest ? trailingslashit($base) . $season . '/' : $base;
}

function sm_url_odds(string $day, string $bookmaker = ''): string {
    $url = home_url('/' . sm_base('odds') . '/' . ($bookmaker ? sanitize_key($bookmaker) . '/' : ''));
    return $day !== sm_day() && sm_is_day($day) ? $url . '?ngay=' . $day : $url;
}

function sm_req_day(): string {
    $d = sanitize_text_field(sm_input('ngay'));
    return sm_is_day($d) ? $d : sm_day();
}

function sm_url_match(array $m): string {
    $slug = sm_slug(($m['home']['name'] ?? '') . ' vs ' . ($m['away']['name'] ?? ''));
    return home_url(sprintf('/tran-dau/%s-%d-%d/', $slug ?: 'tran', $m['lg'], $m['id']));
}

const SM_PARTS = [
    'match-list' => 'matches', 'league-group' => 'matches', 'match-row' => 'matches', 'match-toolbar' => 'matches',
    'day-strip' => 'matches', 'odds-group' => 'matches', 'side-widgets' => 'matches',
    'match-tabs' => 'match', 'match-odds' => 'match',
    'league-head' => 'league', 'league-nav' => 'league', 'browse-nav' => 'league', 'league-directory' => 'league',
    'season-select' => 'league', 'standings-table' => 'league',
    'video-card' => 'media', 'video-dialog' => 'media', 'stream-card' => 'media',
    'seo-box' => 'content', 'auto-day' => 'content', 'auto-match' => 'content', 'auto-standings' => 'content', 'auto-league' => 'content',
];

function sm_part(string $name, array $vars = []): void {
    $fn = 'sm_part_' . str_replace('-', '_', $name);
    if (!function_exists($fn) && isset(SM_PARTS[$name])) {
        require_once SM_DIR . '/parts/' . SM_PARTS[$name] . '.php';
    }
    if (function_exists($fn)) {
        $fn($vars);
    }
}

function sm_attr(array $attrs): string {
    $out = '';
    foreach ($attrs as $key => $value) {
        if ($value === false || $value === null) {
            continue;
        }
        $out .= $value === true ? ' ' . esc_attr($key) : sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
    }
    return $out;
}

function sm_empty(string $text, string $icon = '⚽'): void {
    printf('<div class="m7-empty"><span class="m7-empty-icon" aria-hidden="true">%s</span><p>%s</p></div>', esc_html($icon), esc_html($text));
}

function sm_compact_number($n): string {
    $n = (int) $n;
    return $n >= 1000 ? rtrim(rtrim(number_format($n / 1000, 1, ',', ''), '0'), ',') . 'K' : (string) $n;
}

function sm_iso_duration(string $iso): string {
    if (!preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $iso, $m)) {
        return '';
    }
    [$h, $i, $s] = [(int) ($m[1] ?? 0), (int) ($m[2] ?? 0), (int) ($m[3] ?? 0)];
    return $h ? sprintf('%d:%02d:%02d', $h, $i, $s) : sprintf('%d:%02d', $i, $s);
}

function sm_ago(int $ts): string {
    $diff = time() - $ts;
    return match (true) {
        $diff < HOUR_IN_SECONDS => max(1, intdiv($diff, 60)) . ' phút trước',
        $diff < DAY_IN_SECONDS => intdiv($diff, HOUR_IN_SECONDS) . ' giờ trước',
        $diff < 7 * DAY_IN_SECONDS => intdiv($diff, DAY_IN_SECONDS) . ' ngày trước',
        default => sm_time($ts, 'd/m/Y'),
    };
}
