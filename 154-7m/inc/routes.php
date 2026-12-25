<?php
defined('ABSPATH') || exit;

const SM_RULES_VERSION = '1.6.0';

const SM_DAY = '(\d{4}-\d{2}-\d{2})';

function sm_rewrite_rules(): array {
    $b = array_map(static fn ($base) => preg_quote($base, '#'), sm_bases());
    return [
        "^{$b['fixtures']}(?:/" . SM_DAY . ')?/?$' => 'sm=fixtures&sm_a=$matches[1]',
        "^{$b['results']}(?:/" . SM_DAY . ')?/?$' => 'sm=results&sm_a=$matches[1]',
        "^{$b['odds']}/truc-tiep/?$" => 'sm=odds-live',
        "^{$b['odds']}(?:/" . SM_DAY . ')?/?$' => 'sm=odds&sm_a=$matches[1]',
        "^{$b['odds']}(?:/" . SM_DAY . ')?/([a-z0-9]*[a-z][a-z0-9-]*)/?$' => 'sm=odds&sm_a=$matches[1]&sm_b=$matches[2]',
        "^{$b['standings']}/?$" => 'sm=standings-index',
        "^{$b['standings']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'sm=standings&sm_a=$matches[1]&sm_b=$matches[2]',
        "^{$b['leagues']}/?$" => 'sm=leagues',
        "^{$b['leagues']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'sm=league&sm_a=$matches[1]&sm_b=$matches[2]',
        '^tran-dau/(?:[a-z0-9-]+-)?(\d+)-(\d+)/?$' => 'sm=match&sm_a=$matches[1]&sm_b=$matches[2]',
        "^{$b['video']}/?$" => 'sm=video',
        "^{$b['video']}/([A-Za-z0-9_-]{6,64})/?$" => 'sm=video&sm_a=$matches[1]',
        "^{$b['streams']}/?$" => 'sm=streams',
        "^{$b['streams']}/([a-z0-9-]{3,120})/?$" => 'sm=stream&sm_a=$matches[1]',
    ];
}

add_action('init', static function () {
    foreach (sm_rewrite_rules() as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
    $bases = sm_bases();
    $sig = SM_RULES_VERSION . '|' . md5((string) wp_json_encode($bases));
    if (get_option('sm_rules_version') !== $sig) {
        $old = (array) get_option('sm_bases', []);
        $history = (array) get_option('sm_base_history', []);
        foreach ($old as $section => $base) {
            if (isset($bases[$section]) && $base !== $bases[$section]) {
                $history[$base] = $section;
            }
        }
        update_option('sm_base_history', array_diff_key($history, array_flip($bases)), false);
        update_option('sm_bases', $bases, false);
        flush_rewrite_rules(false);
        update_option('sm_rules_version', $sig, true);
    }
});

add_action('after_switch_theme', static fn () => delete_option('sm_rules_version'));

add_action('save_post_page', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('sm_section_pages', [])), true)) {
        delete_option('sm_rules_version');
    }
});
add_action('before_delete_post', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('sm_section_pages', [])), true)) {
        delete_option('sm_rules_version');
    }
});

add_action('template_redirect', static function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path === '' || sm_route()) {
        return;
    }
    $current = sm_bases();
    $map = (array) get_option('sm_base_history', []) + SM_LEGACY_BASES;
    uksort($map, static fn ($a, $b) => strlen($b) <=> strlen($a));
    foreach ($map as $old => $section) {
        $old = (string) $old;
        if (!isset($current[$section]) || in_array($old, $current, true) || ($path !== $old && !str_starts_with($path, "$old/"))) {
            continue;
        }
        $taken = get_page_by_path($old);
        if ($taken && $taken->post_status === 'publish') {
            return;
        }
        $rest = trim(substr($path, strlen($old)), '/');
        if ($old === 'xem-truc-tiep') {
            $event = $rest ? sm_stream_find($rest) : null;
            $rest = $event['slug'] ?? '';
        }
        $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        wp_safe_redirect(home_url('/' . $current[$section] . '/' . ($rest ? "$rest/" : '')) . ($query ? "?$query" : ''), 301);
        exit;
    }
}, 1);

add_filter('query_vars', static fn ($vars) => array_merge($vars, ['sm', 'sm_a', 'sm_b']));

function sm_route(): string {
    if (get_query_var('sm')) {
        return (string) get_query_var('sm');
    }
    return is_front_page() && !is_paged() ? 'home' : '';
}

add_filter('posts_pre_query', static function ($posts, $query) {
    return $query->is_main_query() && $query->get('sm') ? [] : $posts;
}, 10, 2);

add_action('parse_query', static function ($query) {
    if ($query->is_main_query() && $query->get('sm')) {
        $query->is_home = false;
        $query->is_archive = false;
        $query->is_page = false;
        $query->is_singular = false;
    }
});

add_action('wp', static function () {
    $route = sm_route();
    if (!isset(SM_SECTION_ROOTS[$route]) || sm_ctx() === null || !($page = sm_section_page(SM_SECTION_ROOTS[$route]))) {
        return;
    }
    global $wp_query;
    $wp_query->queried_object = $page;
    $wp_query->queried_object_id = $page->ID;
});

add_action('admin_bar_menu', static function (WP_Admin_Bar $bar) {
    $route = sm_route();
    $section = SM_ROUTE_SECTION[$route] ?? '';
    if (is_admin() || !$section || isset(SM_SECTION_ROOTS[$route]) || !($page = sm_section_page($section)) || !current_user_can('edit_post', $page->ID)) {
        return;
    }
    $bar->add_node(['id' => 'edit', 'title' => 'Sửa chuyên mục: ' . esc_html(sm_section_label($section)), 'href' => get_edit_post_link($page->ID)]);
}, 80);

add_filter('pre_handle_404', static fn ($handled, $query) => $query->get('sm') ? true : $handled, 10, 2);

add_action('template_redirect', static function () {
    $route = sm_route();
    if (!$route || is_user_logged_in() && isset($_GET['preview'])) {
        return;
    }
    $dated = in_array($route, ['fixtures', 'results', 'odds'], true);
    $path_day = $dated ? (string) get_query_var('sm_a') : '';
    $q = array_map(static fn ($v) => is_string($v) ? sanitize_text_field(wp_unslash($v)) : '', $_GET);
    if (sm_is_refresh()) {
        unset($q['_r']);
    }
    $junk = $dated ? array_diff_key($q, ['ngay' => 1]) : $q;
    $bad_day = $dated && isset($q['ngay']) && (!sm_is_day($q['ngay']) || $q['ngay'] === sm_day());
    $source = $route === 'odds' ? ($q['nha-cai'] ?? '') ?: (string) get_query_var('sm_b') : '';
    $bad_source = $source !== '' && !str_starts_with($source, 'nguon-');
    if (!$junk && !$path_day && !$bad_day && !$bad_source) {
        return;
    }
    $path = (string) wp_parse_url(add_query_arg([]), PHP_URL_PATH);
    $url = home_url($path);
    $hash = '';
    if ($dated) {
        $day = $path_day ?: (sm_is_day($q['ngay'] ?? '') ? $q['ngay'] : sm_day());
        $url = $route === 'odds' ? sm_url_odds($day, $bad_source ? '' : $source) : sm_url($route, $day);
    } elseif ($route === 'league' || $route === 'standings') {
        if (!empty($q['mua']) && preg_match('/^\d{4}$/', $q['mua'])) {
            $url = trailingslashit(preg_replace('#/\d{4}/?$#', '', untrailingslashit($url))) . $q['mua'] . '/';
        }
        if ($route === 'league' && !empty($q['vong']) && ($ctx = sm_ctx())) {
            $i = array_search($q['vong'], $ctx['rounds'], true);
            $hash = $i === false ? '' : '#vong-' . ($i + 1);
        }
    } elseif ($route === 'video' && !empty($q['pl'])) {
        $url = sm_url('video', preg_replace('/[^A-Za-z0-9_-]/', '', $q['pl']));
    }
    wp_safe_redirect($url . $hash, 301);
    exit;
}, 2);

add_action('template_redirect', static function () {
    if (sm_route() !== 'stream') {
        return;
    }
    $ctx = sm_ctx();
    if (!$ctx || !$ctx['event']['playable']) {
        nocache_headers();
        wp_safe_redirect(sm_url('streams'), 302);
        exit;
    }
}, 3);

add_action('template_redirect', static function () {
    $route = sm_route();
    if (!$route) {
        return;
    }
    if (sm_ctx() === null) {
        $index = ['league' => 'leagues', 'standings' => 'standings'][$route] ?? '';
        if ($index && !sm_source_down() && !get_query_var('sm_b') && isset(sm_league_catalog()[(int) get_query_var('sm_a')])) {
            nocache_headers();
            wp_safe_redirect(sm_url($index), 302);
            exit;
        }
        global $wp_query;
        $wp_query->set_404();
        if (sm_source_down()) {
            status_header(503);
            header('Retry-After: 120');
        } else {
            status_header(404);
        }
        nocache_headers();
    } elseif ($route === 'match' && untrailingslashit((string) wp_parse_url(sm_ctx()['canonical'], PHP_URL_PATH)) !== untrailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH))) {
        wp_safe_redirect(sm_ctx()['canonical'], 301);
        exit;
    }
});

const SM_VIEWS = [
    'home' => 'home',
    'fixtures' => 'days', 'results' => 'days', 'odds' => 'days', 'odds-live' => 'days',
    'leagues' => 'leagues', 'league' => 'leagues', 'standings-index' => 'leagues', 'standings' => 'leagues',
    'match' => 'match',
    'streams' => 'media', 'stream' => 'media', 'video' => 'media',
];

add_filter('template_include', static function ($template) {
    $route = sm_route();
    if (isset(SM_VIEWS[$route]) && sm_ctx() !== null) {
        return SM_DIR . '/templates/' . SM_VIEWS[$route] . '.php';
    }
    return $template;
});

function sm_view(): void {
    $fn = 'sm_view_' . str_replace('-', '_', sm_route());
    if (function_exists($fn)) {
        $fn();
    }
}

add_filter('body_class', static function ($classes) {
    if (($route = sm_route()) && sm_ctx() !== null) {
        $classes[] = 'm7-page';
        $classes[] = 'm7-page-' . $route;
        if (in_array($route, ['home', 'fixtures', 'results'], true)) {
            $classes[] = 'm7-has-rail';
        }
    }
    return $classes;
});

function sm_ctx(): ?array {
    static $ctx = false;
    if ($ctx === false) {
        $route = sm_route();
        $fn = 'sm_ctx_' . str_replace('-', '_', $route);
        $ctx = $route && function_exists($fn) ? $fn() : null;
        if (is_array($ctx)) {
            $ctx['route'] = $route;
            $ctx = apply_filters('sm_ctx', $ctx);
        }
    }
    return $ctx;
}

function sm_ctx_home(): array {
    $live = sm_live();
    $hot = sm_match_feed(sm_feed_hot());

    $days = [sm_day() => [], sm_day(1) => []];
    foreach ($hot['matches'] as $m) {
        $day = sm_time($m['ts'], 'Y-m-d');
        if (isset($days[$day])) {
            $days[$day][] = $m;
        }
    }

    $rank = array_flip(array_keys(SM_TOP_LEAGUES));
    $by_rank = static fn ($a, $b) => [$rank[$a['lg']] ?? 99, $a['ts']] <=> [$rank[$b['lg']] ?? 99, $b['ts']];
    $upcoming = array_values(array_filter($hot['matches'], static fn ($m) => $m['state'] === 'upcoming' && $m['ts'] > time()));
    usort($upcoming, static fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $live_top = array_values(array_filter($live['matches'], static fn ($m) => isset($rank[$m['lg']])));
    usort($live_top, $by_rank);
    $soon = array_values(array_filter($upcoming, static fn ($m) => isset($rank[$m['lg']]) && $m['ts'] < time() + 2 * DAY_IN_SECONDS));
    usort($soon, $by_rank);
    $spot = $live_top[0] ?? $soon[0] ?? $upcoming[0] ?? null;
    $leagues = $hot['leagues'] + $live['leagues'];

    $rest = array_filter($upcoming, static fn ($m) => !$spot || $m['id'] !== $spot['id']);
    $pick = array_filter($rest, static fn ($m) => isset($rank[$m['lg']]) && $m['ts'] < time() + 2 * DAY_IN_SECONDS);
    $next = array_slice(array_values($pick), 0, 5);
    if (count($next) < 5) {
        $next = array_merge($next, array_slice(array_values(array_diff_key($rest, $pick)), 0, 5 - count($next)));
    }
    usort($next, static fn ($a, $b) => $a['ts'] <=> $b['ts']);

    return [
        'spotlight' => $spot ? ['match' => $spot, 'league' => $leagues[$spot['lg']] ?? ['id' => $spot['lg'], 'name' => '']] : null,
        'next' => $next,
        'leagues' => $leagues,
        'title' => get_bloginfo('name') . ' – Tỷ số trực tiếp, lịch thi đấu, kết quả bóng đá hôm nay',
        'h1' => 'Tỷ số bóng đá trực tiếp hôm nay – Livescore, lịch thi đấu, kết quả',
        'desc' => 'Tỷ số bóng đá trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng các giải hàng đầu, cập nhật liên tục theo thời gian thực.',
        'canonical' => home_url('/'),
        'live' => $live,
        'hot_days' => array_map(static fn ($ms) => sm_group_by_league($ms, $hot['leagues']), $days),
        'side' => sm_feed_sidebar(),
        'videos' => array_slice(sm_latest_videos(), 0, 8),
    ];
}

function sm_ctx_live(): array {
    $feed = sm_live();
    return [
        'title' => 'Tỷ số trực tiếp – Livescore bóng đá hôm nay',
        'h1' => 'Tỷ số bóng đá trực tiếp hôm nay',
        'desc' => 'Tỷ số bóng đá trực tiếp hôm nay: diễn biến, phút thi đấu, tỷ số hiệp 1 của tất cả các trận đang diễn ra.',
        'canonical' => sm_url('live'),
        'feed' => $feed,
        'groups' => sm_group_by_league($feed['matches'], $feed['leagues']),
        'hot' => $feed['matches'] ? [] : sm_hot_today(),
    ];
}

function sm_hot_today(): array {
    $hot = sm_match_feed(sm_feed_hot());
    $today = array_values(array_filter($hot['matches'], static fn ($m) => sm_time($m['ts'], 'Y-m-d') === sm_day()));
    usort($today, static fn ($a, $b) => [$a['state'] !== 'upcoming', $a['ts']] <=> [$b['state'] !== 'upcoming', $b['ts']]);
    return sm_group_by_league($today, $hot['leagues']);
}

function sm_ctx_day(string $route): ?array {
    $day = sm_req_day();
    if (!sm_is_day($day) || $day < '2020-01-01' || $day > sm_day(60)) {
        return null;
    }
    $feed = sm_match_feed(sm_feed_fixtures($day));
    $is_results = $route === 'results';
    $label = $day === sm_day() ? 'hôm nay' : sm_day_long($day);
    return [
        'day' => $day,
        'title' => ($is_results ? 'Kết quả bóng đá ' : 'Lịch thi đấu bóng đá ') . $label . ($day === sm_day() ? ' ' . sm_dm($day, 'd/m/Y') : ''),
        'desc' => $is_results
            ? sprintf('Kết quả bóng đá %s: tỷ số chung cuộc, tỷ số hiệp 1 của %d trận đấu.', sm_dm($day, 'd/m/Y'), count($feed['matches']))
            : sprintf('Lịch thi đấu bóng đá %s: giờ thi đấu %d trận của %d giải đấu.', sm_dm($day, 'd/m/Y'), count($feed['matches']), count($feed['leagues'])),
        'canonical' => sm_url($route, $day === sm_day() ? '' : $day),
        'feed' => $feed,
        'groups' => sm_group_by_league($feed['matches'], $feed['leagues']),
        'count' => sm_count_states($feed['matches']),
        'noindex' => !$feed['matches'],
    ];
}

function sm_ctx_fixtures(): ?array {
    return sm_ctx_day('fixtures');
}

function sm_ctx_results(): ?array {
    return sm_ctx_day('results');
}

function sm_day_lines(int $id, array $now, array $open, string $source): array {
    if ($source === '') {
        $m = apply_filters('sm_odds_match', ['id' => $id, 'odds' => ['ah' => $now[1] ?? [], 'ou' => $now[2] ?? []], 'open' => ['ah' => $open[1] ?? [], 'ou' => $open[2] ?? []]]);
        [$now[1], $now[2], $open[1], $open[2]] = [$m['odds']['ah'], $m['odds']['ou'], $m['open']['ah'], $m['open']['ou']];
    } else {
        $row = sm_lines()[$id] ?? [];
        $now[1] = $row[6][$source] ?? [];
        $open[1] = $row[7][$source] ?? [];
    }
    $h1 = (array) ($now[6] ?? []);
    if (!sm_pair_ok($h1[1] ?? null, $h1[2] ?? null) || (float) $h1[0] !== 0.0) {
        $now[6] = $open[6] = [];
    }
    ksort($open);
    return [$now, $open];
}

function sm_ctx_odds(): ?array {
    $day = sm_req_day();
    if (!sm_is_day($day) || $day < '2020-01-01' || $day > sm_day(14)) {
        return null;
    }
    $odds = sm_feed_odds($day);
    $groups = [];
    $bookmakers = $odds ? sm_rows($odds['schema']['bookmaker_index'], $odds['bookmaker_index']) : [];

    $want = sanitize_key((string) get_query_var('sm_b'));
    $bk = null;
    foreach ($bookmakers as $b) {
        if ($b['slug'] === $want) {
            $bk = $b;
        }
    }

    if ($want && !$bk) {
        return null;
    }

    if ($odds) {
        $s = $odds['schema'];
        $teams = sm_teams($s['teams'], $odds['teams'] ?? []);
        $leagues = sm_dict($s['leagues'], $odds['leagues'] ?? []);
        $status = [];
        foreach (sm_match_feed(sm_feed_fixtures($day))['matches'] as $m) {
            $status[$m['id']] = $m;
        }
        $matches = [];
        foreach ((array) $odds['fixture_index'] as $row) {
            $f = sm_row($s['fixture_index'], $row);
            $o = $odds['odds'][$f['fid']] ?? [];
            $now = $bk ? ($o['b'][$bk['id']] ?? null) : ($o['v'] ?? null);
            if (!$now) {
                continue;
            }
            $open = $bk ? ($o['bo'][$bk['id']] ?? null) : ($o['o'] ?? null);
            $m = $status[(int) $f['fid']] ?? sm_match(['id' => $f['fid'], 'ts' => $f['ts'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a']], $teams);
            [$now, $open] = sm_day_lines((int) $f['fid'], $now, (array) $open, $bk['name'] ?? '');
            $m['odds'] = sm_odds_markets($now);
            $m['open'] = $open ? sm_odds_markets($open) : null;
            $matches[] = $m;
        }
        $groups = sm_group_by_league($matches, $leagues);
    }
    return [
        'day' => $day,
        'title' => 'Tỷ lệ kèo bóng đá ' . ($day === sm_day() ? 'hôm nay ' : '') . sm_dm($day, 'd/m/Y'),
        'desc' => 'Tỷ lệ kèo châu Á, tài xỉu, 1X2, chẵn lẻ cả trận và hiệp 1 ngày ' . sm_dm($day, 'd/m/Y') . ' từ nhiều nguồn giá.',
        'canonical' => sm_url_odds($day),
        'groups' => $groups,
        'bookmakers' => $bookmakers,
        'bookmaker' => $bk,
    ];
}

function sm_ctx_odds_live(): array {
    $feed = sm_feed_odds_live();
    $groups = [];
    if ($feed) {
        $s = $feed['schema'];
        $teams = sm_teams($s['teams'], $feed['teams'] ?? []);
        $leagues = sm_dict($s['leagues'], $feed['leagues'] ?? []);
        $matches = [];
        $open = (array) (sm_feed_odds(sm_day())['odds'] ?? []) + (array) (sm_feed_odds(sm_day(-1))['odds'] ?? []);
        foreach ((array) $feed['fixture_index'] as $row) {
            $f = sm_row($s['fixture_index'], $row);
            $code = match ($f['status']) {
                'First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET',
                'Penalties' => 'P', 'Match Finished' => 'FT', default => 'LIVE',
            };
            $m = sm_match(['id' => $f['fid'], 'ts' => 0, 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'],
                'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $code, 'el' => $f['elapsed']], $teams);
            $v = (array) ($feed['odds'][$f['fid']]['v'] ?? []);
            $m['odds'] = sm_odds_markets([$v[0] ?? '', $v[1] ?? '', $v[2] ?? '', '', $v[3] ?? '']);
            $m['open'] = ($was = $open[$f['fid']]['o'] ?? null) ? sm_odds_markets($was) : null;
            $m['blocked'] = !empty($f['blocked']) || !empty($f['stopped']);
            $matches[] = $m;
        }
        $groups = sm_group_by_league($matches, $leagues);
    }
    return [
        'title' => 'Tỷ lệ kèo trực tiếp – Kèo đang đá (live odds)',
        'desc' => 'Tỷ lệ kèo trực tiếp các trận đang diễn ra: kèo châu Á, tài xỉu, 1X2 biến động theo từng phút.',
        'canonical' => sm_url('odds-live'),
        'groups' => $groups,
        'updated' => (int) ($feed['meta']['updated_ts'] ?? 0),
    ];
}

function sm_standings_browse(): array {
    $catalog = sm_standings_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(sm_top_leagues())))); 
    return ['featured' => $featured, 'countries' => sm_by_country($catalog)];
}

function sm_ctx_standings_index(): array {
    $catalog = sm_standings_catalog();
    $browse = sm_standings_browse();
    $featured = $browse['featured'];
    $first = $catalog[39] ?? $featured[0] ?? null;
    $standings = $first ? sm_feed_standings((int) $first['id']) : null;
    return [
        'title' => 'Bảng xếp hạng bóng đá – BXH các giải đấu mới nhất',
        'desc' => 'Bảng xếp hạng bóng đá Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, V-League và ' . count($catalog) . ' giải đấu khác.',
        'canonical' => sm_url('standings'),
        'featured' => $featured,
        'countries' => $browse['countries'],
        'preview' => $standings ? sm_standings_view($standings) : null,
    ];
}

function sm_standings_view(array $feed, int $season = 0): ?array {
    $seasons = array_map('intval', array_keys((array) $feed['seasons']));
    rsort($seasons);
    $season = in_array($season, $seasons, true) ? $season : ($seasons[0] ?? 0);
    if (!$season) {
        return null;
    }
    $teams = sm_teams($feed['schema']['teams'] ?? ['id', 'name', 'logo'], $feed['teams'] ?? []);
    return [
        'league' => ['id' => (int) $feed['meta']['league']] + $feed['meta'],
        'season' => $season,
        'seasons' => $seasons,
        'groups' => sm_standing_groups($feed['seasons'][$season] ?? $feed['seasons'][(string) $season], $teams),
    ];
}

function sm_ctx_standings(): ?array {
    $id = (int) get_query_var('sm_a');
    $feed = $id ? sm_feed_standings($id) : null;
    $view = $feed ? sm_standings_view($feed, (int) get_query_var('sm_b')) : null;
    if (!$view) {
        return null;
    }
    $name = sm_league_name($view['league']);
    $season = SM_API::season((int) $view['league']['id'], (int) $view['season']);
    return $view + sm_standings_browse() + [
        'title' => "Bảng xếp hạng $name mùa $season",
        'desc' => "BXH $name mùa giải $season mới nhất: điểm số, hiệu số, phong độ 5 trận gần nhất của các đội.",
        'canonical' => sm_url_season(sm_url_league($view['league'], 'standings'), $view['season'], $view['seasons'][0] ?? 0),
    ];
}

function sm_ctx_leagues(): array {
    $catalog = sm_league_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(sm_top_leagues())))); 
    return [
        'title' => 'Giải đấu bóng đá – Lịch, kết quả, BXH ' . count($catalog) . ' giải',
        'desc' => 'Danh sách ' . count($catalog) . ' giải bóng đá trên thế giới: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới theo từng mùa.',
        'canonical' => sm_url('leagues'),
        'featured' => $featured,
        'countries' => sm_by_country($catalog),
    ];
}

function sm_fix_stale(array $list): array {
    static $days = [];
    $now = time();
    foreach ($list as &$m) {
        if (!$m['ts'] || $m['ts'] > $now - 2 * HOUR_IN_SECONDS || $m['state'] === 'done') {
            continue;
        }
        $day = sm_time($m['ts'], 'Y-m-d');
        if (!isset($days[$day])) {
            if (count($days) >= 4) {
                continue;
            }
            $days[$day] = array_column(sm_match_feed(sm_feed_fixtures($day))['matches'], null, 'id');
        }
        if (isset($days[$day][$m['id']])) {
            $m = $days[$day][$m['id']] + ['round' => $m['round']];
        }
    }
    unset($m);
    return $list;
}

function sm_split_rounds(array $fixtures, array $rounds): array {
    $groups = [];
    foreach ($fixtures as $i => $m) {
        $groups[$m['round']][] = $i;
    }
    $names = [];
    foreach (array_unique(array_merge($rounds, array_column($fixtures, 'round'))) as $round) {
        $ids = $groups[$round] ?? [];
        if (count($ids) <= 120) {
            $names[] = $round;
            continue;
        }
        foreach (array_chunk($ids, 60) as $n => $part) {
            $days = array_unique([wp_date('d/m', $fixtures[$part[0]]['ts']), wp_date('d/m', $fixtures[end($part)]['ts'])]);
            $name = sm_round_label($round) . ' · ' . ($n + 1) . ' (' . implode(' – ', $days) . ')';
            $names[] = $name;
            foreach ($part as $i) {
                $fixtures[$i]['round'] = $name;
            }
        }
    }
    return [$fixtures, $names];
}

function sm_league_round(int $id, int $season, int $index): ?array {
    $feed = sm_feed_season($id, $season);
    if (!$feed || $index < 1) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $teams[$tid] = sm_row(count((array) $row) >= count($s['teams']) ? $s['teams'] : ['id', 'name', 'logo'], $row);
    }
    $fixtures = array_map(static fn ($r) => sm_match(sm_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);
    [$fixtures, $rounds] = sm_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
    $round = $rounds[$index - 1] ?? null;
    if ($round === null) {
        return null;
    }
    return ['label' => sm_round_label($round), 'matches' => sm_fix_stale(array_values(array_filter($fixtures, static fn ($m) => $m['round'] === $round)))];
}

function sm_ctx_league(): ?array {
    $id = (int) get_query_var('sm_a');
    $league = sm_league_catalog()[$id] ?? null;
    if (!$league) {
        return null;
    }
    $want = (int) get_query_var('sm_b');
    $season = $want ?: (int) $league['season'];
    $feed = sm_feed_season($id, $season);
    for ($back = 0; !$feed && !$want && $back < 3 && !sm_source_down(); $back++) {
        $season--;
        $feed = sm_feed_season($id, $season);
    }
    if (!$feed) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $full = count((array) $row) >= count($s['teams']);
        $teams[$tid] = sm_row($full ? $s['teams'] : ['id', 'name', 'logo'], $row) + ['full' => $full];
    }
    $fixtures = array_map(static fn ($r) => sm_match(sm_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);

    [$fixtures, $rounds] = sm_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
    $current = '';
    foreach ($fixtures as $m) {
        if ($m['ts'] >= time() - 3 * HOUR_IN_SECONDS) {
            $current = $m['round'];
            break;
        }
    }
    $current = $current ?: (string) end($rounds);
    $round = $current;

    $now = time();
    $done = array_values(array_filter($fixtures, static fn ($m) => $m['state'] === 'done' && $m['has_score']));
    $recent = array_slice(array_values(array_filter($fixtures, static fn ($m) => $m['ts'] && $m['ts'] < $now - 2 * HOUR_IN_SECONDS)), -8);
    $upcoming = array_slice(array_values(array_filter($fixtures, static fn ($m) => $m['ts'] >= $now - 2 * HOUR_IN_SECONDS && $m['state'] !== 'done')), 0, 8);
    $matches = array_values(array_filter($fixtures, static fn ($m) => $m['round'] === $round));

    $matches = sm_fix_stale($matches);
    $recent = array_reverse(sm_fix_stale($recent));

    $standings = [];
    if ($sf = sm_feed_standings($id)) {
        $view = sm_standings_view($sf, $season);
        if ($view && $view['season'] === $season) {
            $standings = $view['groups'];
        }
    }
    $standings = $standings ?: sm_standing_groups($feed['standings'] ?? [], $teams);

    $played = $goals = 0;
    foreach ($standings as $g) {
        foreach ($g['rows'] ?? $g as $r) {
            $played += (int) ($r['pl'] ?? 0);
            $goals += (int) ($r['gf'] ?? 0);
        }
    }
    $played = intdiv($played, 2);
    $res = ['home' => 0, 'draw' => 0, 'away' => 0];
    foreach ($done as $m) {
        $res[((int) $m['gh'] <=> (int) $m['ga']) === 1 ? 'home' : ((int) $m['gh'] === (int) $m['ga'] ? 'draw' : 'away')]++;
    }

    $venues = sm_dict($s['venues'] ?? [], $feed['venues'] ?? []);
    $club_rows = [];
    foreach ($teams as $tid => $t) {
        if ($t['full']) {
            $t['venue'] = $venues[$t['venue_id'] ?? 0] ?? null;
            $club_rows[$tid] = $t;
        }
    }
    $rank = [];
    foreach ($standings as $g) {
        foreach ($g['rows'] ?? $g as $r) {
            $rank[(int) ($r['team']['id'] ?? $r['tid'] ?? 0)] ??= (int) ($r['rk'] ?? 99);
        }
    }
    if ($rank) {
        $club_rows = array_intersect_key($club_rows, $rank) ?: $club_rows;
    }
    uasort($club_rows, static fn ($a, $b) => [$rank[$a['id']] ?? 99, $a['name']] <=> [$rank[$b['id']] ?? 99, $b['name']]);
    $clubs_total = count($club_rows);
    if ($clubs_total > 200) {
        $club_rows = array_slice($club_rows, 0, 60, true);
    }

    $scorers = sm_rows($s['topscorers'] ?? [], $feed['topscorers'] ?? []);
    $assists = array_values(array_filter($scorers, static fn ($p) => (int) $p['assists'] > 0));
    usort($assists, static fn ($a, $b) => [(int) $b['assists'], (int) $a['mins']] <=> [(int) $a['assists'], (int) $b['mins']]);

    $meta = $feed['meta'];
    $name = sm_league_name($meta);
    $label = SM_API::season((int) $id, (int) $season);
    $seasons = sm_standings_catalog()[$id]['seasons'] ?? [$season];
    rsort($seasons);
    return [
        'league' => ['id' => $id] + $meta,
        'season' => $season,
        'seasons' => array_values(array_unique(array_merge([(int) $league['season']], $seasons))),
        'rounds' => $rounds,
        'round' => $round,
        'current_round' => $current,
        'matches' => $matches,
        'recent' => $recent,
        'upcoming' => $upcoming,
        'stats' => [
            'played' => $played ?: count($done),
            'total' => (int) ($meta['total_fixtures'] ?? count($fixtures)) ?: count($fixtures),
            'goals' => $goals,
            'teams' => $clubs_total ?: (int) ($meta['total_standings_rows'] ?? 0),
            'results' => $res,
            'sample' => count($done),
        ],
        'coverage' => (array) ($feed['coverage'] ?? []),
        'records' => array_reduce($done, static function ($acc, $m) {
            $sum = (int) $m['gh'] + (int) $m['ga'];
            $gap = abs((int) $m['gh'] - (int) $m['ga']);
            if (!$acc['goals'] || $sum > (int) $acc['goals']['gh'] + (int) $acc['goals']['ga']) {
                $acc['goals'] = $m;
            }
            if (!$acc['margin'] || $gap > abs((int) $acc['margin']['gh'] - (int) $acc['margin']['ga'])) {
                $acc['margin'] = $m;
            }
            return $acc;
        }, ['goals' => null, 'margin' => null]),
        'clubs' => array_values($club_rows),
        'standings' => $standings,
        'scorers' => $scorers,
        'assists' => array_slice($assists, 0, 10),
        'title' => "$name $label – Lịch thi đấu, kết quả, BXH",
        'h1' => "$name $label: lịch thi đấu, kết quả, bảng xếp hạng",
        'desc' => "$name mùa $label: lịch thi đấu, kết quả từng vòng, bảng xếp hạng và danh sách vua phá lưới.",
        'canonical' => sm_url_season(sm_url_league(['id' => $id] + $meta), $season, (int) $league['season']),
    ];
}

function sm_match_bundle(int $lg, int $id): ?array {
    $feed = $lg && $id ? sm_feed_match($lg, $id) : null;
    if (!$feed || (int) $feed['meta']['league'] !== $lg) {
        return null;
    }
    $s = $feed['schema'];
    $teams = sm_teams($s['teams'], $feed['teams'] ?? []);
    $m = sm_match(sm_row($s['info'], $feed['info']), $teams);
    return ['match' => $m, 'league' => sm_row($s['league'], $feed['league'] ?? []), 'detail' => sm_match_detail($feed, $m)];
}

function sm_ctx_match(): ?array {
    $bundle = sm_match_bundle((int) get_query_var('sm_a'), (int) get_query_var('sm_b'));
    if (!$bundle) {
        return null;
    }
    ['match' => $m, 'league' => $league] = $bundle;
    $title = sprintf('%s vs %s', $m['home']['name'], $m['away']['name']);
    $when = sm_time($m['ts'], 'H:i d/m/Y');

    return $bundle + [
        'title' => $m['has_score']
            ? sprintf('%s %s-%s %s – %s %s', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'], sm_league_name($league), sm_time($m['ts'], 'd/m/Y'))
            : "$title – Nhận định, đội hình, tỷ lệ kèo $when",
        'desc' => sprintf('%s, %s lúc %s%s: diễn biến, thống kê, đội hình ra sân, lịch sử đối đầu và tỷ lệ kèo.',
            $title, sm_league_name($league), $when, $m['venue'] ? ' tại ' . $m['venue'] : ''),
        'canonical' => sm_url_match($m),
    ];
}

function sm_latest_videos(): array {
    $items = array_values(array_filter((array) (sm_feed_videos()['items'] ?? []), static fn ($v) => ($v['embeddable'] ?? true)));
    usort($items, static fn ($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    $seen = [];
    return array_values(array_filter($items, static function ($v) use (&$seen) {
        $key = sm_slug((string) ($v['title'] ?? ''));
        if ($key === '' || isset($seen[$key])) {
            return $key === '';
        }
        return $seen[$key] = true;
    }));
}

function sm_ctx_video(): ?array {
    $playlists = (array) (sm_feed_playlists()['items'] ?? []);
    $current = null;
    if (get_query_var('sm_a')) {
        $want = sanitize_text_field((string) get_query_var('sm_a'));
        foreach ($playlists as $p) {
            if ($p['id'] === $want) {
                $current = $p;
            }
        }
        if (!$current) {
            return null;
        }
    }
    return [
        'title' => $current ? $current['title'] . ' – Video bóng đá' : 'Video bóng đá – Highlights, bàn thắng mới nhất',
        'desc' => 'Video highlights, bàn thắng, khoảnh khắc đáng chú ý các trận đấu bóng đá mới nhất.',
        'canonical' => sm_url('video', $current['id'] ?? ''),
        'videos' => sm_latest_videos(),
        'playlists' => $playlists,
        'playlist' => $current,
    ];
}

function sm_ctx_streams(): array {
    $events = sm_stream_list();
    $live = sm_ctx_live();
    $n = count($live['feed']['matches']);
    return [
        'title' => 'Trực tiếp bóng đá hôm nay – Tỷ số trực tiếp, lịch phát sóng',
        'h1' => 'Trực tiếp bóng đá hôm nay: tỷ số trực tiếp & lịch phát sóng',
        'desc' => sprintf('Trực tiếp bóng đá hôm nay: %s, lịch phát sóng %d trận kèm bình luận tiếng Việt, tỷ số và diễn biến cập nhật từng phút.',
            $n ? "$n trận đang diễn ra" : 'tỷ số trực tiếp các trận đang đá', count($events)),
        'canonical' => sm_url('streams'),
        'events' => $events,
    ] + array_intersect_key($live, array_flip(['feed', 'groups', 'hot']));
}

function sm_ctx_stream(): ?array {
    $event = sm_stream_find((string) get_query_var('sm_a'));
    if (!$event) {
        return null;
    }
    $title = $event['home']['name'] . ($event['away']['name'] ? ' vs ' . $event['away']['name'] : '');
    return [
        'event' => $event,
        'bundle' => $event['match'] ? sm_match_bundle((int) $event['match']['lg'], (int) $event['match']['id']) : null,
        'title' => "Trực tiếp bóng đá $title – " . $event['league']['name'],
        'h1' => "Trực tiếp $title" . ($event['league']['name'] ? ' – ' . $event['league']['name'] : ''),
        'desc' => "Xem trực tiếp $title, " . $event['league']['name'] . ' lúc ' . sm_time($event['ts'], 'H:i d/m/Y') . '.',
        'canonical' => sm_url('streams', $event['slug']),
        'noindex' => true,
    ];
}

add_action('rest_api_init', static function () {
    register_rest_route('7m/v1', '/scores', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'd' => ['type' => 'string', 'validate_callback' => static fn ($v) => $v === '' || sm_is_day($v)],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $day = (string) $request->get_param('d');
            $scores = [];
            $pack = static function (array $m) {
                return [$m['has_score'] ? (int) $m['gh'] : null, $m['has_score'] ? (int) $m['ga'] : null, $m['state'], $m['label'],
                    is_numeric($m['hth']) && $m['state'] !== 'upcoming' ? $m['hth'] . '-' . $m['hta'] : ''];
            };
            if ($day && $day >= sm_day(-1) && $day <= sm_day()) {
                foreach (sm_match_feed(sm_feed_fixtures($day))['matches'] as $m) {
                    $scores[$m['id']] = $pack($m);
                }
            }
            $live = sm_live();
            foreach ($live['matches'] as $m) {
                $scores[$m['id']] = $pack($m);
            }
            $response = new WP_REST_Response(['live' => count($live['matches']), 'updated' => $live['updated'], 'stale' => $live['stale'], 'scores' => $scores]);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ]);

    register_rest_route('7m/v1', '/round', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'lg' => ['type' => 'integer', 'required' => true],
            'season' => ['type' => 'integer', 'required' => true],
            'i' => ['type' => 'integer', 'required' => true],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $lg = (int) $request->get_param('lg');
            if (!isset(sm_league_catalog()[$lg])) {
                return new WP_Error('not_found', 'Không có giải', ['status' => 404]);
            }
            $round = sm_league_round($lg, (int) $request->get_param('season'), (int) $request->get_param('i'));
            if (!$round) {
                return new WP_Error('not_found', 'Không có vòng', ['status' => 404]);
            }
            ob_start();
            if (!$round['matches']) {
                sm_empty('Chưa có trận đấu trong vòng này.');
            }
            foreach ($round['matches'] as $m) {
                sm_part('match-row', ['m' => $m, 'show_date' => true]);
            }
            $response = new WP_REST_Response(['label' => $round['label'], 'html' => ob_get_clean()]);
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ]);
});
