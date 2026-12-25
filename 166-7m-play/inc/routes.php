<?php
defined('ABSPATH') || exit;

const SVPL_RULES_VERSION = '1.6.0';

const SVPL_DAY = '(\d{4}-\d{2}-\d{2})';

function svpl_rewrite_rules(): array {
    $b = array_map(static fn ($base) => preg_quote($base, '#'), svpl_bases());
    return [
        "^{$b['fixtures']}(?:/" . SVPL_DAY . ')?/?$' => 'svpl=fixtures&svpl_a=$matches[1]',
        "^{$b['results']}(?:/" . SVPL_DAY . ')?/?$' => 'svpl=results&svpl_a=$matches[1]',
        "^{$b['odds']}/truc-tiep/?$" => 'svpl=odds-live',
        "^{$b['odds']}(?:/" . SVPL_DAY . ')?/?$' => 'svpl=odds&svpl_a=$matches[1]',
        "^{$b['odds']}(?:/" . SVPL_DAY . ')?/([a-z0-9]*[a-z][a-z0-9-]*)/?$' => 'svpl=odds&svpl_a=$matches[1]&svpl_b=$matches[2]',
        "^{$b['standings']}/?$" => 'svpl=standings-index',
        "^{$b['standings']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svpl=standings&svpl_a=$matches[1]&svpl_b=$matches[2]',
        "^{$b['leagues']}/?$" => 'svpl=leagues',
        "^{$b['leagues']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svpl=league&svpl_a=$matches[1]&svpl_b=$matches[2]',
        '^tran-dau/(?:[a-z0-9-]+-)?(\d+)-(\d+)/?$' => 'svpl=match&svpl_a=$matches[1]&svpl_b=$matches[2]',
        "^{$b['video']}/?$" => 'svpl=video',
        "^{$b['video']}/([A-Za-z0-9_-]{6,64})/?$" => 'svpl=video&svpl_a=$matches[1]',
        "^{$b['streams']}/?$" => 'svpl=streams',
        "^{$b['streams']}/([a-z0-9-]{3,120})/?$" => 'svpl=stream&svpl_a=$matches[1]',
    ];
}

add_action('init', static function () {
    foreach (svpl_rewrite_rules() as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
    $bases = svpl_bases();
    $sig = SVPL_RULES_VERSION . '|' . md5((string) wp_json_encode($bases));
    if (get_option('svpl_rules_version') !== $sig) {
        $old = (array) get_option('svpl_bases', []);
        $history = (array) get_option('svpl_base_history', []);
        foreach ($old as $section => $base) {
            if (isset($bases[$section]) && $base !== $bases[$section]) {
                $history[$base] = $section;
            }
        }
        update_option('svpl_base_history', array_diff_key($history, array_flip($bases)), false);
        update_option('svpl_bases', $bases, false);
        flush_rewrite_rules(false);
        update_option('svpl_rules_version', $sig, true);
    }
});

add_action('after_switch_theme', static fn () => delete_option('svpl_rules_version'));

add_action('save_post_page', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svpl_section_pages', [])), true)) {
        delete_option('svpl_rules_version');
    }
});
add_action('before_delete_post', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svpl_section_pages', [])), true)) {
        delete_option('svpl_rules_version');
    }
});

add_action('template_redirect', static function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path === '' || svpl_route()) {
        return;
    }
    $current = svpl_bases();
    $map = (array) get_option('svpl_base_history', []) + SVPL_LEGACY_BASES;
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
            $event = $rest ? svpl_stream_find($rest) : null;
            $rest = $event['slug'] ?? '';
        }
        $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        wp_safe_redirect(home_url('/' . $current[$section] . '/' . ($rest ? "$rest/" : '')) . ($query ? "?$query" : ''), 301);
        exit;
    }
}, 1);

add_filter('query_vars', static fn ($vars) => array_merge($vars, ['svpl', 'svpl_a', 'svpl_b']));

function svpl_route(): string {
    if (get_query_var('svpl')) {
        return (string) get_query_var('svpl');
    }
    return is_front_page() && !is_paged() ? 'home' : '';
}

add_filter('posts_pre_query', static function ($posts, $query) {
    return $query->is_main_query() && $query->get('svpl') ? [] : $posts;
}, 10, 2);

add_action('parse_query', static function ($query) {
    if ($query->is_main_query() && $query->get('svpl')) {
        $query->is_home = false;
        $query->is_archive = false;
        $query->is_page = false;
        $query->is_singular = false;
    }
});

add_action('wp', static function () {
    $route = svpl_route();
    if (!isset(SVPL_SECTION_ROOTS[$route]) || svpl_ctx() === null || !($page = svpl_section_page(SVPL_SECTION_ROOTS[$route]))) {
        return;
    }
    global $wp_query;
    $wp_query->queried_object = $page;
    $wp_query->queried_object_id = $page->ID;
});

add_action('admin_bar_menu', static function (WP_Admin_Bar $bar) {
    $route = svpl_route();
    $section = SVPL_ROUTE_SECTION[$route] ?? '';
    if (is_admin() || !$section || isset(SVPL_SECTION_ROOTS[$route]) || !($page = svpl_section_page($section)) || !current_user_can('edit_post', $page->ID)) {
        return;
    }
    $bar->add_node(['id' => 'edit', 'title' => 'Sửa chuyên mục: ' . esc_html(svpl_section_label($section)), 'href' => get_edit_post_link($page->ID)]);
}, 80);

add_filter('pre_handle_404', static fn ($handled, $query) => $query->get('svpl') ? true : $handled, 10, 2);

add_action('template_redirect', static function () {
    $route = svpl_route();
    if (!$route || is_user_logged_in() && isset($_GET['preview'])) {
        return;
    }
    $dated = in_array($route, ['fixtures', 'results', 'odds'], true);
    $path_day = $dated ? (string) get_query_var('svpl_a') : '';
    $q = array_map(static fn ($v) => is_string($v) ? sanitize_text_field(wp_unslash($v)) : '', $_GET);
    if (svpl_is_refresh()) {
        unset($q['_r']);
    }
    $junk = $dated ? array_diff_key($q, ['ngay' => 1]) : $q;
    $bad_day = $dated && isset($q['ngay']) && (!svpl_is_day($q['ngay']) || $q['ngay'] === svpl_day());
    $source = $route === 'odds' ? ($q['nha-cai'] ?? '') ?: (string) get_query_var('svpl_b') : '';
    $bad_source = $source !== '' && !str_starts_with($source, 'nguon-');
    if (!$junk && !$path_day && !$bad_day && !$bad_source) {
        return;
    }
    $path = (string) wp_parse_url(add_query_arg([]), PHP_URL_PATH);
    $url = home_url($path);
    $hash = '';
    if ($dated) {
        $day = $path_day ?: (svpl_is_day($q['ngay'] ?? '') ? $q['ngay'] : svpl_day());
        $url = $route === 'odds' ? svpl_url_odds($day, $bad_source ? '' : $source) : svpl_url($route, $day);
    } elseif ($route === 'league' || $route === 'standings') {
        if (!empty($q['mua']) && preg_match('/^\d{4}$/', $q['mua'])) {
            $url = trailingslashit(preg_replace('#/\d{4}/?$#', '', untrailingslashit($url))) . $q['mua'] . '/';
        }
        if ($route === 'league' && !empty($q['vong']) && ($ctx = svpl_ctx())) {
            $i = array_search($q['vong'], $ctx['rounds'], true);
            $hash = $i === false ? '' : '#vong-' . ($i + 1);
        }
    } elseif ($route === 'video' && !empty($q['pl'])) {
        $url = svpl_url('video', preg_replace('/[^A-Za-z0-9_-]/', '', $q['pl']));
    }
    wp_safe_redirect($url . $hash, 301);
    exit;
}, 2);

add_action('template_redirect', static function () {
    if (svpl_route() !== 'stream') {
        return;
    }
    $ctx = svpl_ctx();
    if (!$ctx || !$ctx['event']['playable']) {
        nocache_headers();
        wp_safe_redirect(svpl_url('streams'), 302);
        exit;
    }
}, 3);

add_action('template_redirect', static function () {
    $route = svpl_route();
    if (!$route) {
        return;
    }
    if (svpl_ctx() === null) {
        $index = ['league' => 'leagues', 'standings' => 'standings'][$route] ?? '';
        if ($index && !svpl_source_down() && !get_query_var('svpl_b') && isset(svpl_league_catalog()[(int) get_query_var('svpl_a')])) {
            nocache_headers();
            wp_safe_redirect(svpl_url($index), 302);
            exit;
        }
        global $wp_query;
        $wp_query->set_404();
        if (svpl_source_down()) {
            status_header(503);
            header('Retry-After: 120');
        } else {
            status_header(404);
        }
        nocache_headers();
    } elseif ($route === 'match' && untrailingslashit((string) wp_parse_url(svpl_ctx()['canonical'], PHP_URL_PATH)) !== untrailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH))) {
        wp_safe_redirect(svpl_ctx()['canonical'], 301);
        exit;
    }
});

const SVPL_VIEWS = [
    'home' => 'home',
    'fixtures' => 'days', 'results' => 'days', 'odds' => 'days', 'odds-live' => 'days',
    'leagues' => 'leagues', 'league' => 'leagues', 'standings-index' => 'leagues', 'standings' => 'leagues',
    'match' => 'match',
    'streams' => 'media', 'stream' => 'media', 'video' => 'media',
];

add_filter('template_include', static function ($template) {
    $route = svpl_route();
    if (isset(SVPL_VIEWS[$route]) && svpl_ctx() !== null) {
        return SVPL_DIR . '/templates/' . SVPL_VIEWS[$route] . '.php';
    }
    return $template;
});

function svpl_view(): void {
    $fn = 'svpl_view_' . str_replace('-', '_', svpl_route());
    if (function_exists($fn)) {
        $fn();
    }
}

add_filter('body_class', static function ($classes) {
    if (($route = svpl_route()) && svpl_ctx() !== null) {
        $classes[] = 'm7-page';
        $classes[] = 'm7-page-' . $route;
        if (in_array($route, ['home', 'fixtures', 'results'], true)) {
            $classes[] = 'm7-has-rail';
        }
    }
    return $classes;
});

function svpl_ctx(): ?array {
    static $ctx = false;
    if ($ctx === false) {
        $route = svpl_route();
        $fn = 'svpl_ctx_' . str_replace('-', '_', $route);
        $ctx = $route && function_exists($fn) ? $fn() : null;
        if (is_array($ctx)) {
            $ctx['route'] = $route;
            $ctx = apply_filters('svpl_ctx', $ctx);
        }
    }
    return $ctx;
}

function svpl_ctx_home(): array {
    $live = svpl_live();
    $hot = svpl_match_feed(svpl_feed_hot());

    $days = [svpl_day() => [], svpl_day(1) => []];
    foreach ($hot['matches'] as $m) {
        $day = svpl_time($m['ts'], 'Y-m-d');
        if (isset($days[$day])) {
            $days[$day][] = $m;
        }
    }

    $rank = array_flip(array_keys(SVPL_TOP_LEAGUES));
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
        'title' => SVPL_SITE['brand'] . ' – ' . SVPL_SITE['keyword'],
        'h1' => SVPL_SITE['headline'],
        'desc' => 'Tỷ số bóng đá trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng các giải hàng đầu, cập nhật liên tục theo thời gian thực.',
        'canonical' => home_url('/'),
        'live' => $live,
        'hot_days' => array_map(static fn ($ms) => svpl_group_by_league($ms, $hot['leagues']), $days),
        'side' => svpl_feed_sidebar(),
        'videos' => SVPL_SITE['show_clips'] ? array_slice(svpl_latest_videos(), 0, 8) : [],
    ];
}

function svpl_ctx_live(): array {
    $feed = svpl_live();
    return [
        'title' => 'Tỷ số trực tiếp – Livescore bóng đá hôm nay',
        'h1' => 'Tỷ số bóng đá trực tiếp hôm nay',
        'desc' => 'Tỷ số bóng đá trực tiếp hôm nay: diễn biến, phút thi đấu, tỷ số hiệp 1 của tất cả các trận đang diễn ra.',
        'canonical' => svpl_url('live'),
        'feed' => $feed,
        'groups' => svpl_group_by_league($feed['matches'], $feed['leagues']),
        'hot' => $feed['matches'] ? [] : svpl_hot_today(),
    ];
}

function svpl_hot_today(): array {
    $hot = svpl_match_feed(svpl_feed_hot());
    $today = array_values(array_filter($hot['matches'], static fn ($m) => svpl_time($m['ts'], 'Y-m-d') === svpl_day()));
    usort($today, static fn ($a, $b) => [$a['state'] !== 'upcoming', $a['ts']] <=> [$b['state'] !== 'upcoming', $b['ts']]);
    return svpl_group_by_league($today, $hot['leagues']);
}

function svpl_ctx_day(string $route): ?array {
    $day = svpl_req_day();
    if (!svpl_is_day($day) || $day < '2020-01-01' || $day > svpl_day(60)) {
        return null;
    }
    $feed = svpl_match_feed(svpl_feed_fixtures($day));
    $is_results = $route === 'results';
    $label = $day === svpl_day() ? 'hôm nay' : svpl_day_long($day);
    return [
        'day' => $day,
        'title' => ($is_results ? 'Kết quả bóng đá ' : 'Lịch thi đấu bóng đá ') . $label . ($day === svpl_day() ? ' ' . svpl_dm($day, 'd/m/Y') : ''),
        'desc' => $is_results
            ? sprintf('Kết quả bóng đá %s: tỷ số chung cuộc, tỷ số hiệp 1 của %d trận đấu.', svpl_dm($day, 'd/m/Y'), count($feed['matches']))
            : sprintf('Lịch thi đấu bóng đá %s: giờ thi đấu %d trận của %d giải đấu.', svpl_dm($day, 'd/m/Y'), count($feed['matches']), count($feed['leagues'])),
        'canonical' => svpl_url($route, $day === svpl_day() ? '' : $day),
        'feed' => $feed,
        'groups' => svpl_group_by_league($feed['matches'], $feed['leagues']),
        'count' => svpl_count_states($feed['matches']),
        'noindex' => !$feed['matches'],
    ];
}

function svpl_ctx_fixtures(): ?array {
    return svpl_ctx_day('fixtures');
}

function svpl_ctx_results(): ?array {
    return svpl_ctx_day('results');
}

function svpl_day_lines(int $id, array $now, array $open, string $source): array {
    if ($source === '') {
        $m = apply_filters('svpl_odds_match', ['id' => $id, 'odds' => ['ah' => $now[1] ?? [], 'ou' => $now[2] ?? []], 'open' => ['ah' => $open[1] ?? [], 'ou' => $open[2] ?? []]]);
        [$now[1], $now[2], $open[1], $open[2]] = [$m['odds']['ah'], $m['odds']['ou'], $m['open']['ah'], $m['open']['ou']];
    } else {
        $row = svpl_lines()[$id] ?? [];
        $now[1] = $row[6][$source] ?? [];
        $open[1] = $row[7][$source] ?? [];
    }
    $h1 = (array) ($now[6] ?? []);
    if (!svpl_pair_ok($h1[1] ?? null, $h1[2] ?? null) || (float) $h1[0] !== 0.0) {
        $now[6] = $open[6] = [];
    }
    ksort($open);
    return [$now, $open];
}

function svpl_ctx_odds(): ?array {
    $day = svpl_req_day();
    if (!svpl_is_day($day) || $day < '2020-01-01' || $day > svpl_day(14)) {
        return null;
    }
    $odds = svpl_feed_odds($day);
    $groups = [];
    $bookmakers = $odds ? svpl_rows($odds['schema']['bookmaker_index'], $odds['bookmaker_index']) : [];

    $want = sanitize_key((string) get_query_var('svpl_b'));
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
        $teams = svpl_teams($s['teams'], $odds['teams'] ?? []);
        $leagues = svpl_dict($s['leagues'], $odds['leagues'] ?? []);
        $status = [];
        foreach (svpl_match_feed(svpl_feed_fixtures($day))['matches'] as $m) {
            $status[$m['id']] = $m;
        }
        $matches = [];
        foreach ((array) $odds['fixture_index'] as $row) {
            $f = svpl_row($s['fixture_index'], $row);
            $o = $odds['odds'][$f['fid']] ?? [];
            $now = $bk ? ($o['b'][$bk['id']] ?? null) : ($o['v'] ?? null);
            if (!$now) {
                continue;
            }
            $open = $bk ? ($o['bo'][$bk['id']] ?? null) : ($o['o'] ?? null);
            $m = $status[(int) $f['fid']] ?? svpl_match(['id' => $f['fid'], 'ts' => $f['ts'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a']], $teams);
            [$now, $open] = svpl_day_lines((int) $f['fid'], $now, (array) $open, $bk['name'] ?? '');
            $m['odds'] = svpl_odds_markets($now);
            $m['open'] = $open ? svpl_odds_markets($open) : null;
            $matches[] = $m;
        }
        $groups = svpl_group_by_league($matches, $leagues);
    }
    return [
        'day' => $day,
        'title' => 'Tỷ lệ kèo bóng đá ' . ($day === svpl_day() ? 'hôm nay ' : '') . svpl_dm($day, 'd/m/Y'),
        'desc' => 'Tỷ lệ kèo châu Á, tài xỉu, 1X2, chẵn lẻ cả trận và hiệp 1 ngày ' . svpl_dm($day, 'd/m/Y') . ' từ nhiều nguồn giá.',
        'canonical' => svpl_url_odds($day),
        'groups' => $groups,
        'bookmakers' => $bookmakers,
        'bookmaker' => $bk,
    ];
}

function svpl_ctx_odds_live(): array {
    $feed = svpl_feed_odds_live();
    $groups = [];
    if ($feed) {
        $s = $feed['schema'];
        $teams = svpl_teams($s['teams'], $feed['teams'] ?? []);
        $leagues = svpl_dict($s['leagues'], $feed['leagues'] ?? []);
        $matches = [];
        $open = (array) (svpl_feed_odds(svpl_day())['odds'] ?? []) + (array) (svpl_feed_odds(svpl_day(-1))['odds'] ?? []);
        foreach ((array) $feed['fixture_index'] as $row) {
            $f = svpl_row($s['fixture_index'], $row);
            $code = match ($f['status']) {
                'First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET',
                'Penalties' => 'P', 'Match Finished' => 'FT', default => 'LIVE',
            };
            $m = svpl_match(['id' => $f['fid'], 'ts' => 0, 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'],
                'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $code, 'el' => $f['elapsed']], $teams);
            $v = (array) ($feed['odds'][$f['fid']]['v'] ?? []);
            $m['odds'] = svpl_odds_markets([$v[0] ?? '', $v[1] ?? '', $v[2] ?? '', '', $v[3] ?? '']);
            $m['open'] = ($was = $open[$f['fid']]['o'] ?? null) ? svpl_odds_markets($was) : null;
            $m['blocked'] = !empty($f['blocked']) || !empty($f['stopped']);
            $matches[] = $m;
        }
        $groups = svpl_group_by_league($matches, $leagues);
    }
    return [
        'title' => 'Tỷ lệ kèo trực tiếp – Kèo đang đá (live odds)',
        'desc' => 'Tỷ lệ kèo trực tiếp các trận đang diễn ra: kèo châu Á, tài xỉu, 1X2 biến động theo từng phút.',
        'canonical' => svpl_url('odds-live'),
        'groups' => $groups,
        'updated' => (int) ($feed['meta']['updated_ts'] ?? 0),
    ];
}

function svpl_standings_browse(): array {
    $catalog = svpl_standings_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svpl_top_leagues())))); 
    return ['featured' => $featured, 'countries' => svpl_by_country($catalog)];
}

function svpl_ctx_standings_index(): array {
    $catalog = svpl_standings_catalog();
    $browse = svpl_standings_browse();
    $featured = $browse['featured'];
    $first = $catalog[39] ?? $featured[0] ?? null;
    $standings = $first ? svpl_feed_standings((int) $first['id']) : null;
    return [
        'title' => 'Bảng xếp hạng bóng đá – BXH các giải đấu mới nhất',
        'desc' => 'Bảng xếp hạng bóng đá Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, V-League và ' . count($catalog) . ' giải đấu khác.',
        'canonical' => svpl_url('standings'),
        'featured' => $featured,
        'countries' => $browse['countries'],
        'preview' => $standings ? svpl_standings_view($standings) : null,
    ];
}

function svpl_standings_view(array $feed, int $season = 0): ?array {
    $seasons = array_map('intval', array_keys((array) $feed['seasons']));
    rsort($seasons);
    $season = in_array($season, $seasons, true) ? $season : ($seasons[0] ?? 0);
    if (!$season) {
        return null;
    }
    $teams = svpl_teams($feed['schema']['teams'] ?? ['id', 'name', 'logo'], $feed['teams'] ?? []);
    return [
        'league' => ['id' => (int) $feed['meta']['league']] + $feed['meta'],
        'season' => $season,
        'seasons' => $seasons,
        'groups' => svpl_standing_groups($feed['seasons'][$season] ?? $feed['seasons'][(string) $season], $teams),
    ];
}

function svpl_ctx_standings(): ?array {
    $id = (int) get_query_var('svpl_a');
    $feed = $id ? svpl_feed_standings($id) : null;
    $view = $feed ? svpl_standings_view($feed, (int) get_query_var('svpl_b')) : null;
    if (!$view) {
        return null;
    }
    $name = svpl_league_name($view['league']);
    $season = SVPL_API::season((int) $view['league']['id'], (int) $view['season']);
    return $view + svpl_standings_browse() + [
        'title' => "Bảng xếp hạng $name mùa $season",
        'desc' => "BXH $name mùa giải $season mới nhất: điểm số, hiệu số, phong độ 5 trận gần nhất của các đội.",
        'canonical' => svpl_url_season(svpl_url_league($view['league'], 'standings'), $view['season'], $view['seasons'][0] ?? 0),
    ];
}

function svpl_ctx_leagues(): array {
    $catalog = svpl_league_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svpl_top_leagues())))); 
    return [
        'title' => 'Giải đấu bóng đá – Lịch, kết quả, BXH ' . count($catalog) . ' giải',
        'desc' => 'Danh sách ' . count($catalog) . ' giải bóng đá trên thế giới: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới theo từng mùa.',
        'canonical' => svpl_url('leagues'),
        'featured' => $featured,
        'countries' => svpl_by_country($catalog),
    ];
}

function svpl_fix_stale(array $list): array {
    static $days = [];
    $now = time();
    foreach ($list as &$m) {
        if (!$m['ts'] || $m['ts'] > $now - 2 * HOUR_IN_SECONDS || $m['state'] === 'done') {
            continue;
        }
        $day = svpl_time($m['ts'], 'Y-m-d');
        if (!isset($days[$day])) {
            if (count($days) >= 4) {
                continue;
            }
            $days[$day] = array_column(svpl_match_feed(svpl_feed_fixtures($day))['matches'], null, 'id');
        }
        if (isset($days[$day][$m['id']])) {
            $m = $days[$day][$m['id']] + ['round' => $m['round']];
        }
    }
    unset($m);
    return $list;
}

function svpl_split_rounds(array $fixtures, array $rounds): array {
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
            $name = svpl_round_label($round) . ' · ' . ($n + 1) . ' (' . implode(' – ', $days) . ')';
            $names[] = $name;
            foreach ($part as $i) {
                $fixtures[$i]['round'] = $name;
            }
        }
    }
    return [$fixtures, $names];
}

function svpl_league_round(int $id, int $season, int $index): ?array {
    $feed = svpl_feed_season($id, $season);
    if (!$feed || $index < 1) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $teams[$tid] = svpl_row(count((array) $row) >= count($s['teams']) ? $s['teams'] : ['id', 'name', 'logo'], $row);
    }
    $fixtures = array_map(static fn ($r) => svpl_match(svpl_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);
    [$fixtures, $rounds] = svpl_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
    $round = $rounds[$index - 1] ?? null;
    if ($round === null) {
        return null;
    }
    return ['label' => svpl_round_label($round), 'matches' => svpl_fix_stale(array_values(array_filter($fixtures, static fn ($m) => $m['round'] === $round)))];
}

function svpl_ctx_league(): ?array {
    $id = (int) get_query_var('svpl_a');
    $league = svpl_league_catalog()[$id] ?? null;
    if (!$league) {
        return null;
    }
    $want = (int) get_query_var('svpl_b');
    $season = $want ?: (int) $league['season'];
    $feed = svpl_feed_season($id, $season);
    for ($back = 0; !$feed && !$want && $back < 3 && !svpl_source_down(); $back++) {
        $season--;
        $feed = svpl_feed_season($id, $season);
    }
    if (!$feed) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $full = count((array) $row) >= count($s['teams']);
        $teams[$tid] = svpl_row($full ? $s['teams'] : ['id', 'name', 'logo'], $row) + ['full' => $full];
    }
    $fixtures = array_map(static fn ($r) => svpl_match(svpl_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);

    [$fixtures, $rounds] = svpl_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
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

    $matches = svpl_fix_stale($matches);
    $recent = array_reverse(svpl_fix_stale($recent));

    $standings = [];
    if ($sf = svpl_feed_standings($id)) {
        $view = svpl_standings_view($sf, $season);
        if ($view && $view['season'] === $season) {
            $standings = $view['groups'];
        }
    }
    $standings = $standings ?: svpl_standing_groups($feed['standings'] ?? [], $teams);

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

    $venues = svpl_dict($s['venues'] ?? [], $feed['venues'] ?? []);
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

    $scorers = svpl_rows($s['topscorers'] ?? [], $feed['topscorers'] ?? []);
    $assists = array_values(array_filter($scorers, static fn ($p) => (int) $p['assists'] > 0));
    usort($assists, static fn ($a, $b) => [(int) $b['assists'], (int) $a['mins']] <=> [(int) $a['assists'], (int) $b['mins']]);

    $meta = $feed['meta'];
    $name = svpl_league_name($meta);
    $label = SVPL_API::season((int) $id, (int) $season);
    $seasons = svpl_standings_catalog()[$id]['seasons'] ?? [$season];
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
        'canonical' => svpl_url_season(svpl_url_league(['id' => $id] + $meta), $season, (int) $league['season']),
    ];
}

function svpl_match_bundle(int $lg, int $id): ?array {
    $feed = $lg && $id ? svpl_feed_match($lg, $id) : null;
    if (!$feed || (int) $feed['meta']['league'] !== $lg) {
        return null;
    }
    $s = $feed['schema'];
    $teams = svpl_teams($s['teams'], $feed['teams'] ?? []);
    $m = svpl_match(svpl_row($s['info'], $feed['info']), $teams);
    return ['match' => $m, 'league' => svpl_row($s['league'], $feed['league'] ?? []), 'detail' => svpl_match_detail($feed, $m)];
}

function svpl_ctx_match(): ?array {
    $bundle = svpl_match_bundle((int) get_query_var('svpl_a'), (int) get_query_var('svpl_b'));
    if (!$bundle) {
        return null;
    }
    ['match' => $m, 'league' => $league] = $bundle;
    $title = sprintf('%s vs %s', $m['home']['name'], $m['away']['name']);
    $when = svpl_time($m['ts'], 'H:i d/m/Y');

    return $bundle + [
        'title' => $m['has_score']
            ? sprintf('%s %s-%s %s – %s %s', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'], svpl_league_name($league), svpl_time($m['ts'], 'd/m/Y'))
            : "$title – Nhận định, đội hình, tỷ lệ kèo $when",
        'desc' => sprintf('%s, %s lúc %s%s: diễn biến, thống kê, đội hình ra sân, lịch sử đối đầu và tỷ lệ kèo.',
            $title, svpl_league_name($league), $when, $m['venue'] ? ' tại ' . $m['venue'] : ''),
        'canonical' => svpl_url_match($m),
    ];
}

function svpl_latest_videos(): array {
    $items = array_values(array_filter((array) (svpl_feed_videos()['items'] ?? []), static fn ($v) => ($v['embeddable'] ?? true)));
    usort($items, static fn ($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    $seen = [];
    return array_values(array_filter($items, static function ($v) use (&$seen) {
        $key = svpl_slug((string) ($v['title'] ?? ''));
        if ($key === '' || isset($seen[$key])) {
            return $key === '';
        }
        return $seen[$key] = true;
    }));
}

function svpl_ctx_video(): ?array {
    $playlists = (array) (svpl_feed_playlists()['items'] ?? []);
    $current = null;
    if (get_query_var('svpl_a')) {
        $want = sanitize_text_field((string) get_query_var('svpl_a'));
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
        'canonical' => svpl_url('video', $current['id'] ?? ''),
        'videos' => svpl_latest_videos(),
        'playlists' => $playlists,
        'playlist' => $current,
    ];
}

function svpl_ctx_streams(): array {
    $events = svpl_stream_list();
    $live = svpl_ctx_live();
    $n = count($live['feed']['matches']);
    return [
        'title' => 'Trực tiếp bóng đá hôm nay – Tỷ số trực tiếp, lịch phát sóng',
        'h1' => 'Trực tiếp bóng đá hôm nay: tỷ số trực tiếp & lịch phát sóng',
        'desc' => sprintf('Trực tiếp bóng đá hôm nay: %s, lịch phát sóng %d trận kèm bình luận tiếng Việt, tỷ số và diễn biến cập nhật từng phút.',
            $n ? "$n trận đang diễn ra" : 'tỷ số trực tiếp các trận đang đá', count($events)),
        'canonical' => svpl_url('streams'),
        'events' => $events,
    ] + array_intersect_key($live, array_flip(['feed', 'groups', 'hot']));
}

function svpl_ctx_stream(): ?array {
    $event = svpl_stream_find((string) get_query_var('svpl_a'));
    if (!$event) {
        return null;
    }
    $title = $event['home']['name'] . ($event['away']['name'] ? ' vs ' . $event['away']['name'] : '');
    return [
        'event' => $event,
        'bundle' => $event['match'] ? svpl_match_bundle((int) $event['match']['lg'], (int) $event['match']['id']) : null,
        'title' => "Trực tiếp bóng đá $title – " . $event['league']['name'],
        'h1' => "Trực tiếp $title" . ($event['league']['name'] ? ' – ' . $event['league']['name'] : ''),
        'desc' => "Xem trực tiếp $title, " . $event['league']['name'] . ' lúc ' . svpl_time($event['ts'], 'H:i d/m/Y') . '.',
        'canonical' => svpl_url('streams', $event['slug']),
        'noindex' => true,
    ];
}

add_action('rest_api_init', static function () {
    register_rest_route('7m-play/v1', '/scores', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'd' => ['type' => 'string', 'validate_callback' => static fn ($v) => $v === '' || svpl_is_day($v)],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $day = (string) $request->get_param('d');
            $scores = [];
            $pack = static function (array $m) {
                return [$m['has_score'] ? (int) $m['gh'] : null, $m['has_score'] ? (int) $m['ga'] : null, $m['state'], $m['label'],
                    is_numeric($m['hth']) && $m['state'] !== 'upcoming' ? $m['hth'] . '-' . $m['hta'] : ''];
            };
            if ($day && $day >= svpl_day(-1) && $day <= svpl_day()) {
                foreach (svpl_match_feed(svpl_feed_fixtures($day))['matches'] as $m) {
                    $scores[$m['id']] = $pack($m);
                }
            }
            $live = svpl_live();
            foreach ($live['matches'] as $m) {
                $scores[$m['id']] = $pack($m);
            }
            $response = new WP_REST_Response(['live' => count($live['matches']), 'updated' => $live['updated'], 'stale' => $live['stale'], 'scores' => $scores]);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ]);

    register_rest_route('7m-play/v1', '/round', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'lg' => ['type' => 'integer', 'required' => true],
            'season' => ['type' => 'integer', 'required' => true],
            'i' => ['type' => 'integer', 'required' => true],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $lg = (int) $request->get_param('lg');
            if (!isset(svpl_league_catalog()[$lg])) {
                return new WP_Error('not_found', 'Không có giải', ['status' => 404]);
            }
            $round = svpl_league_round($lg, (int) $request->get_param('season'), (int) $request->get_param('i'));
            if (!$round) {
                return new WP_Error('not_found', 'Không có vòng', ['status' => 404]);
            }
            ob_start();
            if (!$round['matches']) {
                svpl_empty('Chưa có trận đấu trong vòng này.');
            }
            foreach ($round['matches'] as $m) {
                svpl_part('match-row', ['m' => $m, 'show_date' => true]);
            }
            $response = new WP_REST_Response(['label' => $round['label'], 'html' => ob_get_clean()]);
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ]);
});
