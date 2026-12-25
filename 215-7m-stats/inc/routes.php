<?php
defined('ABSPATH') || exit;

const SVST_RULES_VERSION = '1.6.0';

const SVST_DAY = '(\d{4}-\d{2}-\d{2})';

function svst_rewrite_rules(): array {
    $b = array_map(static fn ($base) => preg_quote($base, '#'), svst_bases());
    return [
        "^{$b['fixtures']}(?:/" . SVST_DAY . ')?/?$' => 'svst=fixtures&svst_a=$matches[1]',
        "^{$b['results']}(?:/" . SVST_DAY . ')?/?$' => 'svst=results&svst_a=$matches[1]',
        "^{$b['odds']}/truc-tiep/?$" => 'svst=odds-live',
        "^{$b['odds']}(?:/" . SVST_DAY . ')?/?$' => 'svst=odds&svst_a=$matches[1]',
        "^{$b['odds']}(?:/" . SVST_DAY . ')?/([a-z0-9]*[a-z][a-z0-9-]*)/?$' => 'svst=odds&svst_a=$matches[1]&svst_b=$matches[2]',
        "^{$b['standings']}/?$" => 'svst=standings-index',
        "^{$b['standings']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svst=standings&svst_a=$matches[1]&svst_b=$matches[2]',
        "^{$b['leagues']}/?$" => 'svst=leagues',
        "^{$b['leagues']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svst=league&svst_a=$matches[1]&svst_b=$matches[2]',
        '^tran-dau/(?:[a-z0-9-]+-)?(\d+)-(\d+)/?$' => 'svst=match&svst_a=$matches[1]&svst_b=$matches[2]',
        "^{$b['video']}/?$" => 'svst=video',
        "^{$b['video']}/([A-Za-z0-9_-]{6,64})/?$" => 'svst=video&svst_a=$matches[1]',
        "^{$b['streams']}/?$" => 'svst=streams',
        "^{$b['streams']}/([a-z0-9-]{3,120})/?$" => 'svst=stream&svst_a=$matches[1]',
    ];
}

add_action('init', static function () {
    foreach (svst_rewrite_rules() as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
    $bases = svst_bases();
    $sig = SVST_RULES_VERSION . '|' . md5((string) wp_json_encode($bases));
    if (get_option('svst_rules_version') !== $sig) {
        $old = (array) get_option('svst_bases', []);
        $history = (array) get_option('svst_base_history', []);
        foreach ($old as $section => $base) {
            if (isset($bases[$section]) && $base !== $bases[$section]) {
                $history[$base] = $section;
            }
        }
        update_option('svst_base_history', array_diff_key($history, array_flip($bases)), false);
        update_option('svst_bases', $bases, false);
        flush_rewrite_rules(false);
        update_option('svst_rules_version', $sig, true);
    }
});

add_action('after_switch_theme', static fn () => delete_option('svst_rules_version'));

add_action('save_post_page', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svst_section_pages', [])), true)) {
        delete_option('svst_rules_version');
    }
});
add_action('before_delete_post', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svst_section_pages', [])), true)) {
        delete_option('svst_rules_version');
    }
});

add_action('template_redirect', static function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path === '' || svst_route()) {
        return;
    }
    $current = svst_bases();
    $map = (array) get_option('svst_base_history', []) + SVST_LEGACY_BASES;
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
            $event = $rest ? svst_stream_find($rest) : null;
            $rest = $event['slug'] ?? '';
        }
        $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        wp_safe_redirect(home_url('/' . $current[$section] . '/' . ($rest ? "$rest/" : '')) . ($query ? "?$query" : ''), 301);
        exit;
    }
}, 1);

add_filter('query_vars', static fn ($vars) => array_merge($vars, ['svst', 'svst_a', 'svst_b']));

function svst_route(): string {
    if (get_query_var('svst')) {
        return (string) get_query_var('svst');
    }
    return is_front_page() && !is_paged() ? 'home' : '';
}

add_filter('posts_pre_query', static function ($posts, $query) {
    return $query->is_main_query() && $query->get('svst') ? [] : $posts;
}, 10, 2);

add_action('parse_query', static function ($query) {
    if ($query->is_main_query() && $query->get('svst')) {
        $query->is_home = false;
        $query->is_archive = false;
        $query->is_page = false;
        $query->is_singular = false;
    }
});

add_action('wp', static function () {
    $route = svst_route();
    if (!isset(SVST_SECTION_ROOTS[$route]) || svst_ctx() === null || !($page = svst_section_page(SVST_SECTION_ROOTS[$route]))) {
        return;
    }
    global $wp_query;
    $wp_query->queried_object = $page;
    $wp_query->queried_object_id = $page->ID;
});

add_action('admin_bar_menu', static function (WP_Admin_Bar $bar) {
    $route = svst_route();
    $section = SVST_ROUTE_SECTION[$route] ?? '';
    if (is_admin() || !$section || isset(SVST_SECTION_ROOTS[$route]) || !($page = svst_section_page($section)) || !current_user_can('edit_post', $page->ID)) {
        return;
    }
    $bar->add_node(['id' => 'edit', 'title' => 'Sửa chuyên mục: ' . esc_html(svst_section_label($section)), 'href' => get_edit_post_link($page->ID)]);
}, 80);

add_filter('pre_handle_404', static fn ($handled, $query) => $query->get('svst') ? true : $handled, 10, 2);

add_action('template_redirect', static function () {
    $route = svst_route();
    if (!$route || is_user_logged_in() && isset($_GET['preview'])) {
        return;
    }
    $dated = in_array($route, ['fixtures', 'results', 'odds'], true);
    $path_day = $dated ? (string) get_query_var('svst_a') : '';
    $q = array_map(static fn ($v) => is_string($v) ? sanitize_text_field(wp_unslash($v)) : '', $_GET);
    if (svst_is_refresh()) {
        unset($q['_r']);
    }
    $junk = $dated ? array_diff_key($q, ['ngay' => 1]) : $q;
    $bad_day = $dated && isset($q['ngay']) && (!svst_is_day($q['ngay']) || $q['ngay'] === svst_day());
    $source = $route === 'odds' ? ($q['nha-cai'] ?? '') ?: (string) get_query_var('svst_b') : '';
    $bad_source = $source !== '' && !str_starts_with($source, 'nguon-');
    if (!$junk && !$path_day && !$bad_day && !$bad_source) {
        return;
    }
    $path = (string) wp_parse_url(add_query_arg([]), PHP_URL_PATH);
    $url = home_url($path);
    $hash = '';
    if ($dated) {
        $day = $path_day ?: (svst_is_day($q['ngay'] ?? '') ? $q['ngay'] : svst_day());
        $url = $route === 'odds' ? svst_url_odds($day, $bad_source ? '' : $source) : svst_url($route, $day);
    } elseif ($route === 'league' || $route === 'standings') {
        if (!empty($q['mua']) && preg_match('/^\d{4}$/', $q['mua'])) {
            $url = trailingslashit(preg_replace('#/\d{4}/?$#', '', untrailingslashit($url))) . $q['mua'] . '/';
        }
        if ($route === 'league' && !empty($q['vong']) && ($ctx = svst_ctx())) {
            $i = array_search($q['vong'], $ctx['rounds'], true);
            $hash = $i === false ? '' : '#vong-' . ($i + 1);
        }
    } elseif ($route === 'video' && !empty($q['pl'])) {
        $url = svst_url('video', preg_replace('/[^A-Za-z0-9_-]/', '', $q['pl']));
    }
    wp_safe_redirect($url . $hash, 301);
    exit;
}, 2);

add_action('template_redirect', static function () {
    if (svst_route() !== 'stream') {
        return;
    }
    $ctx = svst_ctx();
    if (!$ctx || !$ctx['event']['playable']) {
        nocache_headers();
        wp_safe_redirect(svst_url('streams'), 302);
        exit;
    }
}, 3);

add_action('template_redirect', static function () {
    $route = svst_route();
    if (!$route) {
        return;
    }
    if (svst_ctx() === null) {
        $index = ['league' => 'leagues', 'standings' => 'standings'][$route] ?? '';
        if ($index && !svst_source_down() && !get_query_var('svst_b') && isset(svst_league_catalog()[(int) get_query_var('svst_a')])) {
            nocache_headers();
            wp_safe_redirect(svst_url($index), 302);
            exit;
        }
        global $wp_query;
        $wp_query->set_404();
        if (svst_source_down()) {
            status_header(503);
            header('Retry-After: 120');
        } else {
            status_header(404);
        }
        nocache_headers();
    } elseif ($route === 'match' && untrailingslashit((string) wp_parse_url(svst_ctx()['canonical'], PHP_URL_PATH)) !== untrailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH))) {
        wp_safe_redirect(svst_ctx()['canonical'], 301);
        exit;
    }
});

const SVST_VIEWS = [
    'home' => 'home',
    'fixtures' => 'days', 'results' => 'days', 'odds' => 'days', 'odds-live' => 'days',
    'leagues' => 'leagues', 'league' => 'leagues', 'standings-index' => 'leagues', 'standings' => 'leagues',
    'match' => 'match',
    'streams' => 'media', 'stream' => 'media', 'video' => 'media',
];

add_filter('template_include', static function ($template) {
    $route = svst_route();
    if (isset(SVST_VIEWS[$route]) && svst_ctx() !== null) {
        return SVST_DIR . '/templates/' . SVST_VIEWS[$route] . '.php';
    }
    return $template;
});

function svst_view(): void {
    $fn = 'svst_view_' . str_replace('-', '_', svst_route());
    if (function_exists($fn)) {
        $fn();
    }
}

add_filter('body_class', static function ($classes) {
    if (($route = svst_route()) && svst_ctx() !== null) {
        $classes[] = 'm7-page';
        $classes[] = 'm7-page-' . $route;
        if (in_array($route, ['home', 'fixtures', 'results'], true)) {
            $classes[] = 'm7-has-rail';
        }
    }
    return $classes;
});

function svst_ctx(): ?array {
    static $ctx = false;
    if ($ctx === false) {
        $route = svst_route();
        $fn = 'svst_ctx_' . str_replace('-', '_', $route);
        $ctx = $route && function_exists($fn) ? $fn() : null;
        if (is_array($ctx)) {
            $ctx['route'] = $route;
            $ctx = apply_filters('svst_ctx', $ctx);
        }
    }
    return $ctx;
}

function svst_ctx_home(): array {
    $live = svst_live();
    $hot = svst_match_feed(svst_feed_hot());

    $days = [svst_day() => [], svst_day(1) => []];
    foreach ($hot['matches'] as $m) {
        $day = svst_time($m['ts'], 'Y-m-d');
        if (isset($days[$day])) {
            $days[$day][] = $m;
        }
    }

    $rank = array_flip(array_keys(SVST_TOP_LEAGUES));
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
        'title' => SVST_SITE['brand'] . ' – ' . SVST_SITE['keyword'],
        'h1' => SVST_SITE['headline'],
        'desc' => 'Tỷ số bóng đá trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng các giải hàng đầu, cập nhật liên tục theo thời gian thực.',
        'canonical' => home_url('/'),
        'live' => $live,
        'hot_days' => array_map(static fn ($ms) => svst_group_by_league($ms, $hot['leagues']), $days),
        'side' => svst_feed_sidebar(),
        'videos' => SVST_SITE['show_clips'] ? array_slice(svst_latest_videos(), 0, 8) : [],
    ];
}

function svst_ctx_live(): array {
    $feed = svst_live();
    return [
        'title' => 'Tỷ số trực tiếp – Livescore bóng đá hôm nay',
        'h1' => 'Tỷ số bóng đá trực tiếp hôm nay',
        'desc' => 'Tỷ số bóng đá trực tiếp hôm nay: diễn biến, phút thi đấu, tỷ số hiệp 1 của tất cả các trận đang diễn ra.',
        'canonical' => svst_url('live'),
        'feed' => $feed,
        'groups' => svst_group_by_league($feed['matches'], $feed['leagues']),
        'hot' => $feed['matches'] ? [] : svst_hot_today(),
    ];
}

function svst_hot_today(): array {
    $hot = svst_match_feed(svst_feed_hot());
    $today = array_values(array_filter($hot['matches'], static fn ($m) => svst_time($m['ts'], 'Y-m-d') === svst_day()));
    usort($today, static fn ($a, $b) => [$a['state'] !== 'upcoming', $a['ts']] <=> [$b['state'] !== 'upcoming', $b['ts']]);
    return svst_group_by_league($today, $hot['leagues']);
}

function svst_ctx_day(string $route): ?array {
    $day = svst_req_day();
    if (!svst_is_day($day) || $day < '2020-01-01' || $day > svst_day(60)) {
        return null;
    }
    $feed = svst_match_feed(svst_feed_fixtures($day));
    $is_results = $route === 'results';
    $label = $day === svst_day() ? 'hôm nay' : svst_day_long($day);
    return [
        'day' => $day,
        'title' => ($is_results ? 'Kết quả bóng đá ' : 'Lịch thi đấu bóng đá ') . $label . ($day === svst_day() ? ' ' . svst_dm($day, 'd/m/Y') : ''),
        'desc' => $is_results
            ? sprintf('Kết quả bóng đá %s: tỷ số chung cuộc, tỷ số hiệp 1 của %d trận đấu.', svst_dm($day, 'd/m/Y'), count($feed['matches']))
            : sprintf('Lịch thi đấu bóng đá %s: giờ thi đấu %d trận của %d giải đấu.', svst_dm($day, 'd/m/Y'), count($feed['matches']), count($feed['leagues'])),
        'canonical' => svst_url($route, $day === svst_day() ? '' : $day),
        'feed' => $feed,
        'groups' => svst_group_by_league($feed['matches'], $feed['leagues']),
        'count' => svst_count_states($feed['matches']),
        'noindex' => !$feed['matches'],
    ];
}

function svst_ctx_fixtures(): ?array {
    return svst_ctx_day('fixtures');
}

function svst_ctx_results(): ?array {
    return svst_ctx_day('results');
}

function svst_day_lines(int $id, array $now, array $open, string $source): array {
    if ($source === '') {
        $m = apply_filters('svst_odds_match', ['id' => $id, 'odds' => ['ah' => $now[1] ?? [], 'ou' => $now[2] ?? []], 'open' => ['ah' => $open[1] ?? [], 'ou' => $open[2] ?? []]]);
        [$now[1], $now[2], $open[1], $open[2]] = [$m['odds']['ah'], $m['odds']['ou'], $m['open']['ah'], $m['open']['ou']];
    } else {
        $row = svst_lines()[$id] ?? [];
        $now[1] = $row[6][$source] ?? [];
        $open[1] = $row[7][$source] ?? [];
    }
    $h1 = (array) ($now[6] ?? []);
    if (!svst_pair_ok($h1[1] ?? null, $h1[2] ?? null) || (float) $h1[0] !== 0.0) {
        $now[6] = $open[6] = [];
    }
    ksort($open);
    return [$now, $open];
}

function svst_ctx_odds(): ?array {
    $day = svst_req_day();
    if (!svst_is_day($day) || $day < '2020-01-01' || $day > svst_day(14)) {
        return null;
    }
    $odds = svst_feed_odds($day);
    $groups = [];
    $bookmakers = $odds ? svst_rows($odds['schema']['bookmaker_index'], $odds['bookmaker_index']) : [];

    $want = sanitize_key((string) get_query_var('svst_b'));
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
        $teams = svst_teams($s['teams'], $odds['teams'] ?? []);
        $leagues = svst_dict($s['leagues'], $odds['leagues'] ?? []);
        $status = [];
        foreach (svst_match_feed(svst_feed_fixtures($day))['matches'] as $m) {
            $status[$m['id']] = $m;
        }
        $matches = [];
        foreach ((array) $odds['fixture_index'] as $row) {
            $f = svst_row($s['fixture_index'], $row);
            $o = $odds['odds'][$f['fid']] ?? [];
            $now = $bk ? ($o['b'][$bk['id']] ?? null) : ($o['v'] ?? null);
            if (!$now) {
                continue;
            }
            $open = $bk ? ($o['bo'][$bk['id']] ?? null) : ($o['o'] ?? null);
            $m = $status[(int) $f['fid']] ?? svst_match(['id' => $f['fid'], 'ts' => $f['ts'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a']], $teams);
            [$now, $open] = svst_day_lines((int) $f['fid'], $now, (array) $open, $bk['name'] ?? '');
            $m['odds'] = svst_odds_markets($now);
            $m['open'] = $open ? svst_odds_markets($open) : null;
            $matches[] = $m;
        }
        $groups = svst_group_by_league($matches, $leagues);
    }
    return [
        'day' => $day,
        'title' => 'Tỷ lệ kèo bóng đá ' . ($day === svst_day() ? 'hôm nay ' : '') . svst_dm($day, 'd/m/Y'),
        'desc' => 'Tỷ lệ kèo châu Á, tài xỉu, 1X2, chẵn lẻ cả trận và hiệp 1 ngày ' . svst_dm($day, 'd/m/Y') . ' từ nhiều nguồn giá.',
        'canonical' => svst_url_odds($day),
        'groups' => $groups,
        'bookmakers' => $bookmakers,
        'bookmaker' => $bk,
    ];
}

function svst_ctx_odds_live(): array {
    $feed = svst_feed_odds_live();
    $groups = [];
    if ($feed) {
        $s = $feed['schema'];
        $teams = svst_teams($s['teams'], $feed['teams'] ?? []);
        $leagues = svst_dict($s['leagues'], $feed['leagues'] ?? []);
        $matches = [];
        $open = (array) (svst_feed_odds(svst_day())['odds'] ?? []) + (array) (svst_feed_odds(svst_day(-1))['odds'] ?? []);
        foreach ((array) $feed['fixture_index'] as $row) {
            $f = svst_row($s['fixture_index'], $row);
            $code = match ($f['status']) {
                'First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET',
                'Penalties' => 'P', 'Match Finished' => 'FT', default => 'LIVE',
            };
            $m = svst_match(['id' => $f['fid'], 'ts' => 0, 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'],
                'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $code, 'el' => $f['elapsed']], $teams);
            $v = (array) ($feed['odds'][$f['fid']]['v'] ?? []);
            $m['odds'] = svst_odds_markets([$v[0] ?? '', $v[1] ?? '', $v[2] ?? '', '', $v[3] ?? '']);
            $m['open'] = ($was = $open[$f['fid']]['o'] ?? null) ? svst_odds_markets($was) : null;
            $m['blocked'] = !empty($f['blocked']) || !empty($f['stopped']);
            $matches[] = $m;
        }
        $groups = svst_group_by_league($matches, $leagues);
    }
    return [
        'title' => 'Tỷ lệ kèo trực tiếp – Kèo đang đá (live odds)',
        'desc' => 'Tỷ lệ kèo trực tiếp các trận đang diễn ra: kèo châu Á, tài xỉu, 1X2 biến động theo từng phút.',
        'canonical' => svst_url('odds-live'),
        'groups' => $groups,
        'updated' => (int) ($feed['meta']['updated_ts'] ?? 0),
    ];
}

function svst_standings_browse(): array {
    $catalog = svst_standings_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svst_top_leagues())))); 
    return ['featured' => $featured, 'countries' => svst_by_country($catalog)];
}

function svst_ctx_standings_index(): array {
    $catalog = svst_standings_catalog();
    $browse = svst_standings_browse();
    $featured = $browse['featured'];
    $first = $catalog[39] ?? $featured[0] ?? null;
    $standings = $first ? svst_feed_standings((int) $first['id']) : null;
    return [
        'title' => 'Bảng xếp hạng bóng đá – BXH các giải đấu mới nhất',
        'desc' => 'Bảng xếp hạng bóng đá Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, V-League và ' . count($catalog) . ' giải đấu khác.',
        'canonical' => svst_url('standings'),
        'featured' => $featured,
        'countries' => $browse['countries'],
        'preview' => $standings ? svst_standings_view($standings) : null,
    ];
}

function svst_standings_view(array $feed, int $season = 0): ?array {
    $seasons = array_map('intval', array_keys((array) $feed['seasons']));
    rsort($seasons);
    $season = in_array($season, $seasons, true) ? $season : ($seasons[0] ?? 0);
    if (!$season) {
        return null;
    }
    $teams = svst_teams($feed['schema']['teams'] ?? ['id', 'name', 'logo'], $feed['teams'] ?? []);
    return [
        'league' => ['id' => (int) $feed['meta']['league']] + $feed['meta'],
        'season' => $season,
        'seasons' => $seasons,
        'groups' => svst_standing_groups($feed['seasons'][$season] ?? $feed['seasons'][(string) $season], $teams),
    ];
}

function svst_ctx_standings(): ?array {
    $id = (int) get_query_var('svst_a');
    $feed = $id ? svst_feed_standings($id) : null;
    $view = $feed ? svst_standings_view($feed, (int) get_query_var('svst_b')) : null;
    if (!$view) {
        return null;
    }
    $name = svst_league_name($view['league']);
    $season = SVST_API::season((int) $view['league']['id'], (int) $view['season']);
    return $view + svst_standings_browse() + [
        'title' => "Bảng xếp hạng $name mùa $season",
        'desc' => "BXH $name mùa giải $season mới nhất: điểm số, hiệu số, phong độ 5 trận gần nhất của các đội.",
        'canonical' => svst_url_season(svst_url_league($view['league'], 'standings'), $view['season'], $view['seasons'][0] ?? 0),
    ];
}

function svst_ctx_leagues(): array {
    $catalog = svst_league_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svst_top_leagues())))); 
    return [
        'title' => 'Giải đấu bóng đá – Lịch, kết quả, BXH ' . count($catalog) . ' giải',
        'desc' => 'Danh sách ' . count($catalog) . ' giải bóng đá trên thế giới: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới theo từng mùa.',
        'canonical' => svst_url('leagues'),
        'featured' => $featured,
        'countries' => svst_by_country($catalog),
    ];
}

function svst_fix_stale(array $list): array {
    static $days = [];
    $now = time();
    foreach ($list as &$m) {
        if (!$m['ts'] || $m['ts'] > $now - 2 * HOUR_IN_SECONDS || $m['state'] === 'done') {
            continue;
        }
        $day = svst_time($m['ts'], 'Y-m-d');
        if (!isset($days[$day])) {
            if (count($days) >= 4) {
                continue;
            }
            $days[$day] = array_column(svst_match_feed(svst_feed_fixtures($day))['matches'], null, 'id');
        }
        if (isset($days[$day][$m['id']])) {
            $m = $days[$day][$m['id']] + ['round' => $m['round']];
        }
    }
    unset($m);
    return $list;
}

function svst_split_rounds(array $fixtures, array $rounds): array {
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
            $name = svst_round_label($round) . ' · ' . ($n + 1) . ' (' . implode(' – ', $days) . ')';
            $names[] = $name;
            foreach ($part as $i) {
                $fixtures[$i]['round'] = $name;
            }
        }
    }
    return [$fixtures, $names];
}

function svst_league_round(int $id, int $season, int $index): ?array {
    $feed = svst_feed_season($id, $season);
    if (!$feed || $index < 1) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $teams[$tid] = svst_row(count((array) $row) >= count($s['teams']) ? $s['teams'] : ['id', 'name', 'logo'], $row);
    }
    $fixtures = array_map(static fn ($r) => svst_match(svst_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);
    [$fixtures, $rounds] = svst_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
    $round = $rounds[$index - 1] ?? null;
    if ($round === null) {
        return null;
    }
    return ['label' => svst_round_label($round), 'matches' => svst_fix_stale(array_values(array_filter($fixtures, static fn ($m) => $m['round'] === $round)))];
}

function svst_ctx_league(): ?array {
    $id = (int) get_query_var('svst_a');
    $league = svst_league_catalog()[$id] ?? null;
    if (!$league) {
        return null;
    }
    $want = (int) get_query_var('svst_b');
    $season = $want ?: (int) $league['season'];
    $feed = svst_feed_season($id, $season);
    for ($back = 0; !$feed && !$want && $back < 3 && !svst_source_down(); $back++) {
        $season--;
        $feed = svst_feed_season($id, $season);
    }
    if (!$feed) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $full = count((array) $row) >= count($s['teams']);
        $teams[$tid] = svst_row($full ? $s['teams'] : ['id', 'name', 'logo'], $row) + ['full' => $full];
    }
    $fixtures = array_map(static fn ($r) => svst_match(svst_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);

    [$fixtures, $rounds] = svst_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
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

    $matches = svst_fix_stale($matches);
    $recent = array_reverse(svst_fix_stale($recent));

    $standings = [];
    if ($sf = svst_feed_standings($id)) {
        $view = svst_standings_view($sf, $season);
        if ($view && $view['season'] === $season) {
            $standings = $view['groups'];
        }
    }
    $standings = $standings ?: svst_standing_groups($feed['standings'] ?? [], $teams);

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

    $venues = svst_dict($s['venues'] ?? [], $feed['venues'] ?? []);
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

    $scorers = svst_rows($s['topscorers'] ?? [], $feed['topscorers'] ?? []);
    $assists = array_values(array_filter($scorers, static fn ($p) => (int) $p['assists'] > 0));
    usort($assists, static fn ($a, $b) => [(int) $b['assists'], (int) $a['mins']] <=> [(int) $a['assists'], (int) $b['mins']]);

    $meta = $feed['meta'];
    $name = svst_league_name($meta);
    $label = SVST_API::season((int) $id, (int) $season);
    $seasons = svst_standings_catalog()[$id]['seasons'] ?? [$season];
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
        'canonical' => svst_url_season(svst_url_league(['id' => $id] + $meta), $season, (int) $league['season']),
    ];
}

function svst_match_bundle(int $lg, int $id): ?array {
    $feed = $lg && $id ? svst_feed_match($lg, $id) : null;
    if (!$feed || (int) $feed['meta']['league'] !== $lg) {
        return null;
    }
    $s = $feed['schema'];
    $teams = svst_teams($s['teams'], $feed['teams'] ?? []);
    $m = svst_match(svst_row($s['info'], $feed['info']), $teams);
    return ['match' => $m, 'league' => svst_row($s['league'], $feed['league'] ?? []), 'detail' => svst_match_detail($feed, $m)];
}

function svst_ctx_match(): ?array {
    $bundle = svst_match_bundle((int) get_query_var('svst_a'), (int) get_query_var('svst_b'));
    if (!$bundle) {
        return null;
    }
    ['match' => $m, 'league' => $league] = $bundle;
    $title = sprintf('%s vs %s', $m['home']['name'], $m['away']['name']);
    $when = svst_time($m['ts'], 'H:i d/m/Y');

    return $bundle + [
        'title' => $m['has_score']
            ? sprintf('%s %s-%s %s – %s %s', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'], svst_league_name($league), svst_time($m['ts'], 'd/m/Y'))
            : "$title – Nhận định, đội hình, tỷ lệ kèo $when",
        'desc' => sprintf('%s, %s lúc %s%s: diễn biến, thống kê, đội hình ra sân, lịch sử đối đầu và tỷ lệ kèo.',
            $title, svst_league_name($league), $when, $m['venue'] ? ' tại ' . $m['venue'] : ''),
        'canonical' => svst_url_match($m),
    ];
}

function svst_latest_videos(): array {
    $items = array_values(array_filter((array) (svst_feed_videos()['items'] ?? []), static fn ($v) => ($v['embeddable'] ?? true)));
    usort($items, static fn ($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    $seen = [];
    return array_values(array_filter($items, static function ($v) use (&$seen) {
        $key = svst_slug((string) ($v['title'] ?? ''));
        if ($key === '' || isset($seen[$key])) {
            return $key === '';
        }
        return $seen[$key] = true;
    }));
}

function svst_ctx_video(): ?array {
    $playlists = (array) (svst_feed_playlists()['items'] ?? []);
    $current = null;
    if (get_query_var('svst_a')) {
        $want = sanitize_text_field((string) get_query_var('svst_a'));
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
        'canonical' => svst_url('video', $current['id'] ?? ''),
        'videos' => svst_latest_videos(),
        'playlists' => $playlists,
        'playlist' => $current,
    ];
}

function svst_ctx_streams(): array {
    $events = svst_stream_list();
    $live = svst_ctx_live();
    $n = count($live['feed']['matches']);
    return [
        'title' => 'Trực tiếp bóng đá hôm nay – Tỷ số trực tiếp, lịch phát sóng',
        'h1' => 'Trực tiếp bóng đá hôm nay: tỷ số trực tiếp & lịch phát sóng',
        'desc' => sprintf('Trực tiếp bóng đá hôm nay: %s, lịch phát sóng %d trận kèm bình luận tiếng Việt, tỷ số và diễn biến cập nhật từng phút.',
            $n ? "$n trận đang diễn ra" : 'tỷ số trực tiếp các trận đang đá', count($events)),
        'canonical' => svst_url('streams'),
        'events' => $events,
    ] + array_intersect_key($live, array_flip(['feed', 'groups', 'hot']));
}

function svst_ctx_stream(): ?array {
    $event = svst_stream_find((string) get_query_var('svst_a'));
    if (!$event) {
        return null;
    }
    $title = $event['home']['name'] . ($event['away']['name'] ? ' vs ' . $event['away']['name'] : '');
    return [
        'event' => $event,
        'bundle' => $event['match'] ? svst_match_bundle((int) $event['match']['lg'], (int) $event['match']['id']) : null,
        'title' => "Trực tiếp bóng đá $title – " . $event['league']['name'],
        'h1' => "Trực tiếp $title" . ($event['league']['name'] ? ' – ' . $event['league']['name'] : ''),
        'desc' => "Xem trực tiếp $title, " . $event['league']['name'] . ' lúc ' . svst_time($event['ts'], 'H:i d/m/Y') . '.',
        'canonical' => svst_url('streams', $event['slug']),
        'noindex' => true,
    ];
}

add_action('rest_api_init', static function () {
    register_rest_route('7m-stats/v1', '/scores', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'd' => ['type' => 'string', 'validate_callback' => static fn ($v) => $v === '' || svst_is_day($v)],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $day = (string) $request->get_param('d');
            $scores = [];
            $pack = static function (array $m) {
                return [$m['has_score'] ? (int) $m['gh'] : null, $m['has_score'] ? (int) $m['ga'] : null, $m['state'], $m['label'],
                    is_numeric($m['hth']) && $m['state'] !== 'upcoming' ? $m['hth'] . '-' . $m['hta'] : ''];
            };
            if ($day && $day >= svst_day(-1) && $day <= svst_day()) {
                foreach (svst_match_feed(svst_feed_fixtures($day))['matches'] as $m) {
                    $scores[$m['id']] = $pack($m);
                }
            }
            $live = svst_live();
            foreach ($live['matches'] as $m) {
                $scores[$m['id']] = $pack($m);
            }
            $response = new WP_REST_Response(['live' => count($live['matches']), 'updated' => $live['updated'], 'stale' => $live['stale'], 'scores' => $scores]);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ]);

    register_rest_route('7m-stats/v1', '/round', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'lg' => ['type' => 'integer', 'required' => true],
            'season' => ['type' => 'integer', 'required' => true],
            'i' => ['type' => 'integer', 'required' => true],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $lg = (int) $request->get_param('lg');
            if (!isset(svst_league_catalog()[$lg])) {
                return new WP_Error('not_found', 'Không có giải', ['status' => 404]);
            }
            $round = svst_league_round($lg, (int) $request->get_param('season'), (int) $request->get_param('i'));
            if (!$round) {
                return new WP_Error('not_found', 'Không có vòng', ['status' => 404]);
            }
            ob_start();
            if (!$round['matches']) {
                svst_empty('Chưa có trận đấu trong vòng này.');
            }
            foreach ($round['matches'] as $m) {
                svst_part('match-row', ['m' => $m, 'show_date' => true]);
            }
            $response = new WP_REST_Response(['label' => $round['label'], 'html' => ob_get_clean()]);
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ]);
});
