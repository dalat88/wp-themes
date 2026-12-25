<?php
defined('ABSPATH') || exit;

const SVTD_VERSION = '1.0.0';

defined('SVTD_IMG') || define('SVTD_IMG', 'https://img.383.im/');

define('SVTD_DIR', dirname(__DIR__));

function svtd_input(string $key, string $method = 'GET'): string {
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}


function svtd_tz(): DateTimeZone {
    static $tz;
    return $tz ??= new DateTimeZone(SVTD_TZ);
}

function svtd_day(int $offset = 0, ?string $from = null): string {
    $date = new DateTimeImmutable($from ?? 'now', svtd_tz());
    return $date->modify(sprintf('%+d day', $offset))->format('Y-m-d');
}

function svtd_is_day($value): bool {
    return is_string($value)
        && preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $m)
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function svtd_weekday(string $day, bool $long = false): string {
    $n = (int) (new DateTimeImmutable($day, svtd_tz()))->format('w');
    $short = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    $full = ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'];
    return $long ? $full[$n] : $short[$n];
}

function svtd_dm(string $day, string $format = 'd/m'): string {
    return (new DateTimeImmutable($day, svtd_tz()))->format($format);
}

function svtd_day_label(string $day): string {
    return [svtd_day(-1) => 'Hôm qua', svtd_day() => 'Hôm nay', svtd_day(1) => 'Ngày mai'][$day]
        ?? svtd_weekday($day) . ' ' . svtd_dm($day);
}

function svtd_day_long(string $day): string {
    return svtd_weekday($day, true) . ', ' . svtd_dm($day, 'd/m/Y');
}

function svtd_img(string $group, $ref): string {
    $key = strtolower(preg_replace('/\.[a-z]+\z/i', '', basename((string) $ref)));
    if ($group === 'flags') {
        return preg_match('/\A[a-z]{2}(-[a-z0-9]+)?\z/', $key) ? SVTD_IMG . "flags/$key.webp" : '';
    }
    return preg_match('/\A[1-9]\d{0,9}\z/', $key) ? SVTD_IMG . "$group/$key.webp" : '';
}

function svtd_logo(string $src, string $name, int $size = 24, string $class = ''): string {
    $initial = mb_strtoupper(mb_substr(trim($name) ?: '•', 0, 1));
    $img = $src ? sprintf('<img src="%1$s" alt="%3$s" width="%2$d" height="%2$d" loading="lazy" decoding="async" referrerpolicy="no-referrer">', esc_url($src), $size, esc_attr('Logo ' . $name)) : '';
    return sprintf('<span class="m7-logo m7-logo-%d %s" data-i="%s" aria-hidden="true">%s</span>',
        $size, esc_attr($class), esc_attr($initial), $img);
}

function svtd_team_logo(array $team, int $size = 24): string {
    return svtd_logo(svtd_img('teams', $team['logo'] ?? $team['id'] ?? ''), $team['name'] ?? '', $size, 'm7-logo-team');
}

function svtd_league_logo(array $league, int $size = 20): string {
    return svtd_logo(svtd_img('leagues', $league['logo'] ?? $league['id'] ?? ''), svtd_league_name($league), $size, 'm7-logo-league');
}

function svtd_flag(string $flag, int $size = 16, string $country = ''): string {
    $src = svtd_img('flags', $flag);
    return $src ? sprintf('<img class="m7-flag" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
        esc_url($src), esc_attr(trim('Cờ ' . $country)), $size, (int) round($size * 0.7)) : '';
}

function svtd_yt_thumb(string $id, string $size = 'mqdefault'): string {
    return 'https://i.ytimg.com/vi/' . rawurlencode($id) . "/$size.jpg";
}

function svtd_slug(string $text): string {
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(remove_accents($text))), '-');
}

const SVTD_SECTIONS = [
    'streams' => 'truc-tiep-bong-da', 'fixtures' => 'lich-thi-dau-bong-da', 'results' => 'ket-qua-bong-da',
    'odds' => 'ty-le-keo-bong-da', 'standings' => 'bang-xep-hang', 'leagues' => 'giai-dau', 'video' => 'video',
];

const SVTD_SECTION_LABELS = [
    'streams' => 'Trực tiếp bóng đá', 'fixtures' => 'Lịch thi đấu', 'results' => 'Kết quả',
    'odds' => 'Tỷ lệ kèo', 'standings' => 'Bảng xếp hạng', 'leagues' => 'Giải đấu', 'video' => 'Video',
];

const SVTD_ROUTE_SECTION = [
    'streams' => 'streams', 'stream' => 'streams', 'fixtures' => 'fixtures', 'results' => 'results',
    'odds' => 'odds', 'odds-live' => 'odds', 'standings-index' => 'standings', 'standings' => 'standings',
    'leagues' => 'leagues', 'league' => 'leagues', 'video' => 'video',
];

const SVTD_SECTION_ROOTS = ['streams' => 'streams', 'fixtures' => 'fixtures', 'results' => 'results', 'odds' => 'odds', 'standings-index' => 'standings', 'leagues' => 'leagues', 'video' => 'video'];

const SVTD_LEGACY_BASES = ['lich-thi-dau' => 'fixtures', 'ket-qua' => 'results', 'ty-le-keo' => 'odds', 'xem-truc-tiep' => 'streams', 'truc-tiep' => 'streams'];

function svtd_section_page(string $section, bool $fresh = false): ?WP_Post {
    static $memo = [];
    if (!$fresh && array_key_exists($section, $memo)) {
        return $memo[$section];
    }
    $ids = (array) get_option('svtd_section_pages', []);
    $page = !empty($ids[$section]) ? get_post((int) $ids[$section]) : null;
    if ((!$page || $page->post_type === 'attachment') && isset(SVTD_SECTIONS[$section]) && ($found = svtd_post_by_path(SVTD_SECTIONS[$section]) ?: svtd_section_page_seeded($section))) {
        $page = $found;
        $ids[$section] = $found->ID;
        update_option('svtd_section_pages', $ids, true);
    }
    return $memo[$section] = $page && $page->post_type === 'page' && $page->post_status === 'publish' ? $page : null;
}

function svtd_section_page_seeded(string $section): ?WP_Post {
    $order = array_search($section, array_keys(SVTD_SECTIONS), true) + 1;
    foreach (get_posts(['post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 30, 'meta_key' => '_theme_owner', 'meta_value' => SVTD_STORE]) as $p) {
        $tag = get_post_meta($p->ID, '_svtd_section', true);
        if ($tag === $section || ($tag === '' && (int) $p->menu_order === $order)) {
            return $p;
        }
    }
    return null;
}

function svtd_base(string $section): string {
    $page = svtd_section_page($section);
    $uri = $page ? (string) get_page_uri($page) : '';
    return $uri !== '' ? $uri : SVTD_SECTIONS[$section];
}

function svtd_bases(): array {
    $out = [];
    foreach (array_keys(SVTD_SECTIONS) as $section) {
        $out[$section] = svtd_base($section);
    }
    return $out;
}

function svtd_section_label(string $section): string {
    $page = svtd_section_page($section);
    return $page ? wp_strip_all_tags(get_the_title($page)) : SVTD_SECTION_LABELS[$section];
}

function svtd_url(string $route, string $arg = ''): string {
    $path = match ($route) {
        'live', 'streams' => svtd_base('streams') . '/' . ($route === 'streams' && $arg ? "$arg/" : ''),
        'fixtures', 'results', 'odds' => svtd_base($route) . '/' . ($arg && svtd_is_day($arg) && $arg !== svtd_day() ? '?ngay=' . $arg : ''),
        'odds-live' => svtd_base('odds') . '/truc-tiep/',
        'standings', 'leagues', 'video' => svtd_base($route) . '/' . ($arg ? "$arg/" : ''),
        default => '',
    };
    return home_url('/' . $path);
}

function svtd_url_league(array $league, string $base = 'leagues'): string {
    $name = $league['name_vi'] ?? $league['name'] ?? '';
    return svtd_url($base, trim(svtd_slug($name) . '-' . (int) $league['id'], '-'));
}

function svtd_url_season(string $base, int $season, int $latest): string {
    return $season && $season !== $latest ? trailingslashit($base) . $season . '/' : $base;
}

function svtd_url_odds(string $day, string $bookmaker = ''): string {
    $url = home_url('/' . svtd_base('odds') . '/' . ($bookmaker ? sanitize_key($bookmaker) . '/' : ''));
    return $day !== svtd_day() && svtd_is_day($day) ? $url . '?ngay=' . $day : $url;
}

function svtd_req_day(): string {
    $d = sanitize_text_field(svtd_input('ngay'));
    return svtd_is_day($d) ? $d : svtd_day();
}

function svtd_url_match(array $m): string {
    $slug = svtd_slug(($m['home']['name'] ?? '') . ' vs ' . ($m['away']['name'] ?? ''));
    return home_url(sprintf('/tran-dau/%s-%d-%d/', $slug ?: 'tran', $m['lg'], $m['id']));
}

const SVTD_PARTS = [
    'match-list' => 'matches', 'league-group' => 'matches', 'match-row' => 'matches', 'match-toolbar' => 'matches',
    'day-strip' => 'matches', 'odds-group' => 'matches', 'side-widgets' => 'matches',
    'match-tabs' => 'match', 'match-odds' => 'match',
    'league-head' => 'league', 'league-nav' => 'league', 'browse-nav' => 'league', 'league-directory' => 'league',
    'season-select' => 'league', 'standings-table' => 'league',
    'video-card' => 'media', 'video-dialog' => 'media', 'stream-card' => 'media',
    'seo-box' => 'content', 'auto-day' => 'content', 'auto-match' => 'content', 'auto-standings' => 'content', 'auto-league' => 'content',
];

function svtd_part(string $name, array $vars = []): void {
    $fn = 'svtd_part_' . str_replace('-', '_', $name);
    if (!function_exists($fn) && isset(SVTD_PARTS[$name])) {
        require_once SVTD_DIR . '/parts/' . SVTD_PARTS[$name] . '.php';
    }
    if (function_exists($fn)) {
        $fn($vars);
    }
}

function svtd_attr(array $attrs): string {
    $out = '';
    foreach ($attrs as $key => $value) {
        if ($value === false || $value === null) {
            continue;
        }
        $out .= $value === true ? ' ' . esc_attr($key) : sprintf(' %s="%s"', esc_attr($key), esc_attr($value));
    }
    return $out;
}

function svtd_empty(string $text, string $icon = '⚽'): void {
    printf('<div class="m7-empty"><span class="m7-empty-icon" aria-hidden="true">%s</span><p>%s</p></div>', esc_html($icon), esc_html($text));
}

function svtd_compact_number($n): string {
    $n = (int) $n;
    return $n >= 1000 ? rtrim(rtrim(number_format($n / 1000, 1, ',', ''), '0'), ',') . 'K' : (string) $n;
}

function svtd_iso_duration(string $iso): string {
    if (!preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $iso, $m)) {
        return '';
    }
    [$h, $i, $s] = [(int) ($m[1] ?? 0), (int) ($m[2] ?? 0), (int) ($m[3] ?? 0)];
    return $h ? sprintf('%d:%02d:%02d', $h, $i, $s) : sprintf('%d:%02d', $i, $s);
}

function svtd_ago(int $ts): string {
    $diff = time() - $ts;
    return match (true) {
        $diff < HOUR_IN_SECONDS => max(1, intdiv($diff, 60)) . ' phút trước',
        $diff < DAY_IN_SECONDS => intdiv($diff, HOUR_IN_SECONDS) . ' giờ trước',
        $diff < 7 * DAY_IN_SECONDS => intdiv($diff, DAY_IN_SECONDS) . ' ngày trước',
        default => svtd_time($ts, 'd/m/Y'),
    };
}

function svtd_series_rank(int $id): int {
    $rank=array_search($id,array_keys(SVTD_TOP_LEAGUES),true);
    return $rank===false?99:$rank;
}
