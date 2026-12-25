<?php
defined('ABSPATH') || exit;

const SVBX_RULES_VERSION = '1.6.0';

const SVBX_DAY = '(\d{4}-\d{2}-\d{2})';

function svbx_rewrite_rules(): array {
    $b = array_map(static fn ($base) => preg_quote($base, '#'), svbx_bases());
    return [
        "^{$b['fixtures']}(?:/" . SVBX_DAY . ')?/?$' => 'svbx=fixtures&svbx_a=$matches[1]',
        "^{$b['results']}(?:/" . SVBX_DAY . ')?/?$' => 'svbx=results&svbx_a=$matches[1]',
        "^{$b['odds']}/truc-tiep/?$" => 'svbx=odds-live',
        "^{$b['odds']}(?:/" . SVBX_DAY . ')?/?$' => 'svbx=odds&svbx_a=$matches[1]',
        "^{$b['odds']}(?:/" . SVBX_DAY . ')?/([a-z0-9]*[a-z][a-z0-9-]*)/?$' => 'svbx=odds&svbx_a=$matches[1]&svbx_b=$matches[2]',
        "^{$b['standings']}/?$" => 'svbx=standings-index',
        "^{$b['standings']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svbx=standings&svbx_a=$matches[1]&svbx_b=$matches[2]',
        "^{$b['leagues']}/?$" => 'svbx=leagues',
        "^{$b['leagues']}/(?:[a-z0-9-]+-)?(\d+)(?:/(\d{4}))?/?$" => 'svbx=league&svbx_a=$matches[1]&svbx_b=$matches[2]',
        '^tran-dau/(?:[a-z0-9-]+-)?(\d+)-(\d+)/?$' => 'svbx=match&svbx_a=$matches[1]&svbx_b=$matches[2]',
        "^{$b['video']}/?$" => 'svbx=video',
        "^{$b['video']}/([A-Za-z0-9_-]{6,64})/?$" => 'svbx=video&svbx_a=$matches[1]',
        "^{$b['streams']}/?$" => 'svbx=streams',
        "^{$b['streams']}/([a-z0-9-]{3,120})/?$" => 'svbx=stream&svbx_a=$matches[1]',
    ];
}

add_action('init', static function () {
    foreach (svbx_rewrite_rules() as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
    $bases = svbx_bases();
    $sig = SVBX_RULES_VERSION . '|' . md5((string) wp_json_encode($bases));
    if (get_option('svbx_rules_version') !== $sig) {
        $old = (array) get_option('svbx_bases', []);
        $history = (array) get_option('svbx_base_history', []);
        foreach ($old as $section => $base) {
            if (isset($bases[$section]) && $base !== $bases[$section]) {
                $history[$base] = $section;
            }
        }
        update_option('svbx_base_history', array_diff_key($history, array_flip($bases)), false);
        update_option('svbx_bases', $bases, false);
        flush_rewrite_rules(false);
        update_option('svbx_rules_version', $sig, true);
    }
});

add_action('after_switch_theme', static fn () => delete_option('svbx_rules_version'));

add_action('save_post_page', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svbx_section_pages', [])), true)) {
        delete_option('svbx_rules_version');
    }
});
add_action('before_delete_post', static function ($id) {
    if (in_array((int) $id, array_map('intval', (array) get_option('svbx_section_pages', [])), true)) {
        delete_option('svbx_rules_version');
    }
});

add_action('template_redirect', static function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path === '' || svbx_route()) {
        return;
    }
    $current = svbx_bases();
    $map = (array) get_option('svbx_base_history', []) + SVBX_LEGACY_BASES;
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
            $event = $rest ? svbx_stream_find($rest) : null;
            $rest = $event['slug'] ?? '';
        }
        $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        wp_safe_redirect(home_url('/' . $current[$section] . '/' . ($rest ? "$rest/" : '')) . ($query ? "?$query" : ''), 301);
        exit;
    }
}, 1);

add_filter('query_vars', static fn ($vars) => array_merge($vars, ['svbx', 'svbx_a', 'svbx_b']));

function svbx_route(): string {
    if (get_query_var('svbx')) {
        return (string) get_query_var('svbx');
    }
    return is_front_page() && !is_paged() ? 'home' : '';
}

add_filter('posts_pre_query', static function ($posts, $query) {
    return $query->is_main_query() && $query->get('svbx') ? [] : $posts;
}, 10, 2);

add_action('parse_query', static function ($query) {
    if ($query->is_main_query() && $query->get('svbx')) {
        $query->is_home = false;
        $query->is_archive = false;
        $query->is_page = false;
        $query->is_singular = false;
    }
});

add_action('wp', static function () {
    $route = svbx_route();
    if (!isset(SVBX_SECTION_ROOTS[$route]) || svbx_ctx() === null || !($page = svbx_section_page(SVBX_SECTION_ROOTS[$route]))) {
        return;
    }
    global $wp_query;
    $wp_query->queried_object = $page;
    $wp_query->queried_object_id = $page->ID;
});

add_action('admin_bar_menu', static function (WP_Admin_Bar $bar) {
    $route = svbx_route();
    $section = SVBX_ROUTE_SECTION[$route] ?? '';
    if (is_admin() || !$section || isset(SVBX_SECTION_ROOTS[$route]) || !($page = svbx_section_page($section)) || !current_user_can('edit_post', $page->ID)) {
        return;
    }
    $bar->add_node(['id' => 'edit', 'title' => 'Sửa chuyên mục: ' . esc_html(svbx_section_label($section)), 'href' => get_edit_post_link($page->ID)]);
}, 80);

add_filter('pre_handle_404', static fn ($handled, $query) => $query->get('svbx') ? true : $handled, 10, 2);

add_action('template_redirect', static function () {
    $route = svbx_route();
    if (!$route || is_user_logged_in() && isset($_GET['preview'])) {
        return;
    }
    $dated = in_array($route, ['fixtures', 'results', 'odds'], true);
    $path_day = $dated ? (string) get_query_var('svbx_a') : '';
    $q = array_map(static fn ($v) => is_string($v) ? sanitize_text_field(wp_unslash($v)) : '', $_GET);
    if (svbx_is_refresh()) {
        unset($q['_r']);
    }
    $junk = $dated ? array_diff_key($q, ['ngay' => 1]) : $q;
    $bad_day = $dated && isset($q['ngay']) && (!svbx_is_day($q['ngay']) || $q['ngay'] === svbx_day());
    $source = $route === 'odds' ? ($q['nha-cai'] ?? '') ?: (string) get_query_var('svbx_b') : '';
    $bad_source = $source !== '' && !str_starts_with($source, 'nguon-');
    if (!$junk && !$path_day && !$bad_day && !$bad_source) {
        return;
    }
    $path = (string) wp_parse_url(add_query_arg([]), PHP_URL_PATH);
    $url = home_url($path);
    $hash = '';
    if ($dated) {
        $day = $path_day ?: (svbx_is_day($q['ngay'] ?? '') ? $q['ngay'] : svbx_day());
        $url = $route === 'odds' ? svbx_url_odds($day, $bad_source ? '' : $source) : svbx_url($route, $day);
    } elseif ($route === 'league' || $route === 'standings') {
        if (!empty($q['mua']) && preg_match('/^\d{4}$/', $q['mua'])) {
            $url = trailingslashit(preg_replace('#/\d{4}/?$#', '', untrailingslashit($url))) . $q['mua'] . '/';
        }
        if ($route === 'league' && !empty($q['vong']) && ($ctx = svbx_ctx())) {
            $i = array_search($q['vong'], $ctx['rounds'], true);
            $hash = $i === false ? '' : '#vong-' . ($i + 1);
        }
    } elseif ($route === 'video' && !empty($q['pl'])) {
        $url = svbx_url('video', preg_replace('/[^A-Za-z0-9_-]/', '', $q['pl']));
    }
    wp_safe_redirect($url . $hash, 301);
    exit;
}, 2);

add_action('template_redirect', static function () {
    if (svbx_route() !== 'stream') {
        return;
    }
    $ctx = svbx_ctx();
    if (!$ctx || !$ctx['event']['playable']) {
        nocache_headers();
        wp_safe_redirect(svbx_url('streams'), 302);
        exit;
    }
}, 3);

add_action('template_redirect', static function () {
    $route = svbx_route();
    if (!$route) {
        return;
    }
    if (svbx_ctx() === null) {
        $index = ['league' => 'leagues', 'standings' => 'standings'][$route] ?? '';
        if ($index && !svbx_source_down() && !get_query_var('svbx_b') && isset(svbx_league_catalog()[(int) get_query_var('svbx_a')])) {
            nocache_headers();
            wp_safe_redirect(svbx_url($index), 302);
            exit;
        }
        global $wp_query;
        $wp_query->set_404();
        if (svbx_source_down()) {
            status_header(503);
            header('Retry-After: 120');
        } else {
            status_header(404);
        }
        nocache_headers();
    } elseif ($route === 'match' && untrailingslashit((string) wp_parse_url(svbx_ctx()['canonical'], PHP_URL_PATH)) !== untrailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH))) {
        wp_safe_redirect(svbx_ctx()['canonical'], 301);
        exit;
    }
});

const SVBX_VIEWS = [
    'home' => 'home',
    'fixtures' => 'days', 'results' => 'days', 'odds' => 'days', 'odds-live' => 'days',
    'leagues' => 'leagues', 'league' => 'leagues', 'standings-index' => 'leagues', 'standings' => 'leagues',
    'match' => 'match',
    'streams' => 'media', 'stream' => 'media', 'video' => 'media',
];

add_filter('template_include', static function ($template) {
    $route = svbx_route();
    if (isset(SVBX_VIEWS[$route]) && svbx_ctx() !== null) {
        return SVBX_DIR . '/templates/' . SVBX_VIEWS[$route] . '.php';
    }
    return $template;
});

function svbx_view(): void {
    $fn = 'svbx_view_' . str_replace('-', '_', svbx_route());
    if (function_exists($fn)) {
        $fn();
    }
}

add_filter('body_class', static function ($classes) {
    if (($route = svbx_route()) && svbx_ctx() !== null) {
        $classes[] = 'm7-page';
        $classes[] = 'm7-page-' . $route;
        if (in_array($route, ['home', 'fixtures', 'results'], true)) {
            $classes[] = 'm7-has-rail';
        }
    }
    return $classes;
});

function svbx_ctx(): ?array {
    static $ctx = false;
    if ($ctx === false) {
        $route = svbx_route();
        $fn = 'svbx_ctx_' . str_replace('-', '_', $route);
        $ctx = $route && function_exists($fn) ? $fn() : null;
        if (is_array($ctx)) {
            $ctx['route'] = $route;
            $ctx = apply_filters('svbx_ctx', $ctx);
        }
    }
    return $ctx;
}

function svbx_ctx_home(): array {
    $live = svbx_live();
    $hot = svbx_match_feed(svbx_feed_hot());

    $days = [svbx_day() => [], svbx_day(1) => []];
    foreach ($hot['matches'] as $m) {
        $day = svbx_time($m['ts'], 'Y-m-d');
        if (isset($days[$day])) {
            $days[$day][] = $m;
        }
    }

    $rank = array_flip(array_keys(SVBX_TOP_LEAGUES));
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
        'title' => SVBX_SITE['brand'] . ' – ' . SVBX_SITE['keyword'],
        'h1' => SVBX_SITE['headline'],
        'desc' => 'Tỷ số bóng đá trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng các giải hàng đầu, cập nhật liên tục theo thời gian thực.',
        'canonical' => home_url('/'),
        'live' => $live,
        'hot_days' => array_map(static fn ($ms) => svbx_group_by_league($ms, $hot['leagues']), $days),
        'side' => svbx_feed_sidebar(),
        'videos' => SVBX_SITE['show_clips'] ? array_slice(svbx_latest_videos(), 0, 8) : [],
    ];
}

function svbx_ctx_live(): array {
    $feed = svbx_live();
    return [
        'title' => 'Tỷ số trực tiếp – Livescore bóng đá hôm nay',
        'h1' => 'Tỷ số bóng đá trực tiếp hôm nay',
        'desc' => 'Tỷ số bóng đá trực tiếp hôm nay: diễn biến, phút thi đấu, tỷ số hiệp 1 của tất cả các trận đang diễn ra.',
        'canonical' => svbx_url('live'),
        'feed' => $feed,
        'groups' => svbx_group_by_league($feed['matches'], $feed['leagues']),
        'hot' => $feed['matches'] ? [] : svbx_hot_today(),
    ];
}

function svbx_hot_today(): array {
    $hot = svbx_match_feed(svbx_feed_hot());
    $today = array_values(array_filter($hot['matches'], static fn ($m) => svbx_time($m['ts'], 'Y-m-d') === svbx_day()));
    usort($today, static fn ($a, $b) => [$a['state'] !== 'upcoming', $a['ts']] <=> [$b['state'] !== 'upcoming', $b['ts']]);
    return svbx_group_by_league($today, $hot['leagues']);
}

function svbx_ctx_day(string $route): ?array {
    $day = svbx_req_day();
    if (!svbx_is_day($day) || $day < '2020-01-01' || $day > svbx_day(60)) {
        return null;
    }
    $feed = svbx_match_feed(svbx_feed_fixtures($day));
    $is_results = $route === 'results';
    $label = $day === svbx_day() ? 'hôm nay' : svbx_day_long($day);
    return [
        'day' => $day,
        'title' => ($is_results ? 'Kết quả bóng đá ' : 'Lịch thi đấu bóng đá ') . $label . ($day === svbx_day() ? ' ' . svbx_dm($day, 'd/m/Y') : ''),
        'desc' => $is_results
            ? sprintf('Kết quả bóng đá %s: tỷ số chung cuộc, tỷ số hiệp 1 của %d trận đấu.', svbx_dm($day, 'd/m/Y'), count($feed['matches']))
            : sprintf('Lịch thi đấu bóng đá %s: giờ thi đấu %d trận của %d giải đấu.', svbx_dm($day, 'd/m/Y'), count($feed['matches']), count($feed['leagues'])),
        'canonical' => svbx_url($route, $day === svbx_day() ? '' : $day),
        'feed' => $feed,
        'groups' => svbx_group_by_league($feed['matches'], $feed['leagues']),
        'count' => svbx_count_states($feed['matches']),
        'noindex' => !$feed['matches'],
    ];
}

function svbx_ctx_fixtures(): ?array {
    return svbx_ctx_day('fixtures');
}

function svbx_ctx_results(): ?array {
    return svbx_ctx_day('results');
}

function svbx_day_lines(int $id, array $now, array $open, string $source): array {
    if ($source === '') {
        $m = apply_filters('svbx_odds_match', ['id' => $id, 'odds' => ['ah' => $now[1] ?? [], 'ou' => $now[2] ?? []], 'open' => ['ah' => $open[1] ?? [], 'ou' => $open[2] ?? []]]);
        [$now[1], $now[2], $open[1], $open[2]] = [$m['odds']['ah'], $m['odds']['ou'], $m['open']['ah'], $m['open']['ou']];
    } else {
        $row = svbx_lines()[$id] ?? [];
        $now[1] = $row[6][$source] ?? [];
        $open[1] = $row[7][$source] ?? [];
    }
    $h1 = (array) ($now[6] ?? []);
    if (!svbx_pair_ok($h1[1] ?? null, $h1[2] ?? null) || (float) $h1[0] !== 0.0) {
        $now[6] = $open[6] = [];
    }
    ksort($open);
    return [$now, $open];
}

function svbx_ctx_odds(): ?array {
    $day = svbx_req_day();
    if (!svbx_is_day($day) || $day < '2020-01-01' || $day > svbx_day(14)) {
        return null;
    }
    $odds = svbx_feed_odds($day);
    $groups = [];
    $bookmakers = $odds ? svbx_rows($odds['schema']['bookmaker_index'], $odds['bookmaker_index']) : [];

    $want = sanitize_key((string) get_query_var('svbx_b'));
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
        $teams = svbx_teams($s['teams'], $odds['teams'] ?? []);
        $leagues = svbx_dict($s['leagues'], $odds['leagues'] ?? []);
        $status = [];
        foreach (svbx_match_feed(svbx_feed_fixtures($day))['matches'] as $m) {
            $status[$m['id']] = $m;
        }
        $matches = [];
        foreach ((array) $odds['fixture_index'] as $row) {
            $f = svbx_row($s['fixture_index'], $row);
            $o = $odds['odds'][$f['fid']] ?? [];
            $now = $bk ? ($o['b'][$bk['id']] ?? null) : ($o['v'] ?? null);
            if (!$now) {
                continue;
            }
            $open = $bk ? ($o['bo'][$bk['id']] ?? null) : ($o['o'] ?? null);
            $m = $status[(int) $f['fid']] ?? svbx_match(['id' => $f['fid'], 'ts' => $f['ts'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a']], $teams);
            [$now, $open] = svbx_day_lines((int) $f['fid'], $now, (array) $open, $bk['name'] ?? '');
            $m['odds'] = svbx_odds_markets($now);
            $m['open'] = $open ? svbx_odds_markets($open) : null;
            $matches[] = $m;
        }
        $groups = svbx_group_by_league($matches, $leagues);
    }
    return [
        'day' => $day,
        'title' => 'Tỷ lệ kèo bóng đá ' . ($day === svbx_day() ? 'hôm nay ' : '') . svbx_dm($day, 'd/m/Y'),
        'desc' => 'Tỷ lệ kèo châu Á, tài xỉu, 1X2, chẵn lẻ cả trận và hiệp 1 ngày ' . svbx_dm($day, 'd/m/Y') . ' từ nhiều nguồn giá.',
        'canonical' => svbx_url_odds($day),
        'groups' => $groups,
        'bookmakers' => $bookmakers,
        'bookmaker' => $bk,
    ];
}

function svbx_ctx_odds_live(): array {
    $feed = svbx_feed_odds_live();
    $groups = [];
    if ($feed) {
        $s = $feed['schema'];
        $teams = svbx_teams($s['teams'], $feed['teams'] ?? []);
        $leagues = svbx_dict($s['leagues'], $feed['leagues'] ?? []);
        $matches = [];
        $open = (array) (svbx_feed_odds(svbx_day())['odds'] ?? []) + (array) (svbx_feed_odds(svbx_day(-1))['odds'] ?? []);
        foreach ((array) $feed['fixture_index'] as $row) {
            $f = svbx_row($s['fixture_index'], $row);
            $code = match ($f['status']) {
                'First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET',
                'Penalties' => 'P', 'Match Finished' => 'FT', default => 'LIVE',
            };
            $m = svbx_match(['id' => $f['fid'], 'ts' => 0, 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'],
                'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $code, 'el' => $f['elapsed']], $teams);
            $v = (array) ($feed['odds'][$f['fid']]['v'] ?? []);
            $m['odds'] = svbx_odds_markets([$v[0] ?? '', $v[1] ?? '', $v[2] ?? '', '', $v[3] ?? '']);
            $m['open'] = ($was = $open[$f['fid']]['o'] ?? null) ? svbx_odds_markets($was) : null;
            $m['blocked'] = !empty($f['blocked']) || !empty($f['stopped']);
            $matches[] = $m;
        }
        $groups = svbx_group_by_league($matches, $leagues);
    }
    return [
        'title' => 'Tỷ lệ kèo trực tiếp – Kèo đang đá (live odds)',
        'desc' => 'Tỷ lệ kèo trực tiếp các trận đang diễn ra: kèo châu Á, tài xỉu, 1X2 biến động theo từng phút.',
        'canonical' => svbx_url('odds-live'),
        'groups' => $groups,
        'updated' => (int) ($feed['meta']['updated_ts'] ?? 0),
    ];
}

function svbx_standings_browse(): array {
    $catalog = svbx_standings_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svbx_top_leagues())))); 
    return ['featured' => $featured, 'countries' => svbx_by_country($catalog)];
}

function svbx_ctx_standings_index(): array {
    $catalog = svbx_standings_catalog();
    $browse = svbx_standings_browse();
    $featured = $browse['featured'];
    $first = $catalog[39] ?? $featured[0] ?? null;
    $standings = $first ? svbx_feed_standings((int) $first['id']) : null;
    return [
        'title' => 'Bảng xếp hạng bóng đá – BXH các giải đấu mới nhất',
        'desc' => 'Bảng xếp hạng bóng đá Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Champions League, V-League và ' . count($catalog) . ' giải đấu khác.',
        'canonical' => svbx_url('standings'),
        'featured' => $featured,
        'countries' => $browse['countries'],
        'preview' => $standings ? svbx_standings_view($standings) : null,
    ];
}

function svbx_standings_view(array $feed, int $season = 0): ?array {
    $seasons = array_map('intval', array_keys((array) $feed['seasons']));
    rsort($seasons);
    $season = in_array($season, $seasons, true) ? $season : ($seasons[0] ?? 0);
    if (!$season) {
        return null;
    }
    $teams = svbx_teams($feed['schema']['teams'] ?? ['id', 'name', 'logo'], $feed['teams'] ?? []);
    return [
        'league' => ['id' => (int) $feed['meta']['league']] + $feed['meta'],
        'season' => $season,
        'seasons' => $seasons,
        'groups' => svbx_standing_groups($feed['seasons'][$season] ?? $feed['seasons'][(string) $season], $teams),
    ];
}

function svbx_ctx_standings(): ?array {
    $id = (int) get_query_var('svbx_a');
    $feed = $id ? svbx_feed_standings($id) : null;
    $view = $feed ? svbx_standings_view($feed, (int) get_query_var('svbx_b')) : null;
    if (!$view) {
        return null;
    }
    $name = svbx_league_name($view['league']);
    $season = SVBX_API::season((int) $view['league']['id'], (int) $view['season']);
    return $view + svbx_standings_browse() + [
        'title' => "Bảng xếp hạng $name mùa $season",
        'desc' => "BXH $name mùa giải $season mới nhất: điểm số, hiệu số, phong độ 5 trận gần nhất của các đội.",
        'canonical' => svbx_url_season(svbx_url_league($view['league'], 'standings'), $view['season'], $view['seasons'][0] ?? 0),
    ];
}

function svbx_ctx_leagues(): array {
    $catalog = svbx_league_catalog();
    $featured = array_values(array_filter(array_map(static fn ($id) => $catalog[$id] ?? null, array_keys(svbx_top_leagues())))); 
    return [
        'title' => 'Giải đấu bóng đá – Lịch, kết quả, BXH ' . count($catalog) . ' giải',
        'desc' => 'Danh sách ' . count($catalog) . ' giải bóng đá trên thế giới: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới theo từng mùa.',
        'canonical' => svbx_url('leagues'),
        'featured' => $featured,
        'countries' => svbx_by_country($catalog),
    ];
}

function svbx_fix_stale(array $list): array {
    static $days = [];
    $now = time();
    foreach ($list as &$m) {
        if (!$m['ts'] || $m['ts'] > $now - 2 * HOUR_IN_SECONDS || $m['state'] === 'done') {
            continue;
        }
        $day = svbx_time($m['ts'], 'Y-m-d');
        if (!isset($days[$day])) {
            if (count($days) >= 4) {
                continue;
            }
            $days[$day] = array_column(svbx_match_feed(svbx_feed_fixtures($day))['matches'], null, 'id');
        }
        if (isset($days[$day][$m['id']])) {
            $m = $days[$day][$m['id']] + ['round' => $m['round']];
        }
    }
    unset($m);
    return $list;
}

function svbx_split_rounds(array $fixtures, array $rounds): array {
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
            $name = svbx_round_label($round) . ' · ' . ($n + 1) . ' (' . implode(' – ', $days) . ')';
            $names[] = $name;
            foreach ($part as $i) {
                $fixtures[$i]['round'] = $name;
            }
        }
    }
    return [$fixtures, $names];
}

function svbx_league_round(int $id, int $season, int $index): ?array {
    $feed = svbx_feed_season($id, $season);
    if (!$feed || $index < 1) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $teams[$tid] = svbx_row(count((array) $row) >= count($s['teams']) ? $s['teams'] : ['id', 'name', 'logo'], $row);
    }
    $fixtures = array_map(static fn ($r) => svbx_match(svbx_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);
    [$fixtures, $rounds] = svbx_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
    $round = $rounds[$index - 1] ?? null;
    if ($round === null) {
        return null;
    }
    return ['label' => svbx_round_label($round), 'matches' => svbx_fix_stale(array_values(array_filter($fixtures, static fn ($m) => $m['round'] === $round)))];
}

function svbx_ctx_league(): ?array {
    $id = (int) get_query_var('svbx_a');
    $league = svbx_league_catalog()[$id] ?? null;
    if (!$league) {
        return null;
    }
    $want = (int) get_query_var('svbx_b');
    $season = $want ?: (int) $league['season'];
    $feed = svbx_feed_season($id, $season);
    for ($back = 0; !$feed && !$want && $back < 3 && !svbx_source_down(); $back++) {
        $season--;
        $feed = svbx_feed_season($id, $season);
    }
    if (!$feed) {
        return null;
    }
    $s = $feed['schema'];
    $teams = [];
    foreach ((array) ($feed['teams'] ?? []) as $tid => $row) {
        $full = count((array) $row) >= count($s['teams']);
        $teams[$tid] = svbx_row($full ? $s['teams'] : ['id', 'name', 'logo'], $row) + ['full' => $full];
    }
    $fixtures = array_map(static fn ($r) => svbx_match(svbx_row($s['fixtures'], $r), $teams), (array) $feed['fixtures']);
    usort($fixtures, static fn ($a, $b) => [$a['ts'], $a['id']] <=> [$b['ts'], $b['id']]);

    [$fixtures, $rounds] = svbx_split_rounds($fixtures, (array) ($feed['rounds'] ?? []));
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

    $matches = svbx_fix_stale($matches);
    $recent = array_reverse(svbx_fix_stale($recent));

    $standings = [];
    if ($sf = svbx_feed_standings($id)) {
        $view = svbx_standings_view($sf, $season);
        if ($view && $view['season'] === $season) {
            $standings = $view['groups'];
        }
    }
    $standings = $standings ?: svbx_standing_groups($feed['standings'] ?? [], $teams);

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

    $venues = svbx_dict($s['venues'] ?? [], $feed['venues'] ?? []);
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

    $scorers = svbx_rows($s['topscorers'] ?? [], $feed['topscorers'] ?? []);
    $assists = array_values(array_filter($scorers, static fn ($p) => (int) $p['assists'] > 0));
    usort($assists, static fn ($a, $b) => [(int) $b['assists'], (int) $a['mins']] <=> [(int) $a['assists'], (int) $b['mins']]);

    $meta = $feed['meta'];
    $name = svbx_league_name($meta);
    $label = SVBX_API::season((int) $id, (int) $season);
    $seasons = svbx_standings_catalog()[$id]['seasons'] ?? [$season];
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
        'canonical' => svbx_url_season(svbx_url_league(['id' => $id] + $meta), $season, (int) $league['season']),
    ];
}

function svbx_match_bundle(int $lg, int $id): ?array {
    $feed = $lg && $id ? svbx_feed_match($lg, $id) : null;
    if (!$feed || (int) $feed['meta']['league'] !== $lg) {
        return null;
    }
    $s = $feed['schema'];
    $teams = svbx_teams($s['teams'], $feed['teams'] ?? []);
    $m = svbx_match(svbx_row($s['info'], $feed['info']), $teams);
    return ['match' => $m, 'league' => svbx_row($s['league'], $feed['league'] ?? []), 'detail' => svbx_match_detail($feed, $m)];
}

function svbx_ctx_match(): ?array {
    $bundle = svbx_match_bundle((int) get_query_var('svbx_a'), (int) get_query_var('svbx_b'));
    if (!$bundle) {
        return null;
    }
    ['match' => $m, 'league' => $league] = $bundle;
    $title = sprintf('%s vs %s', $m['home']['name'], $m['away']['name']);
    $when = svbx_time($m['ts'], 'H:i d/m/Y');

    return $bundle + [
        'title' => $m['has_score']
            ? sprintf('%s %s-%s %s – %s %s', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'], svbx_league_name($league), svbx_time($m['ts'], 'd/m/Y'))
            : "$title – Nhận định, đội hình, tỷ lệ kèo $when",
        'desc' => sprintf('%s, %s lúc %s%s: diễn biến, thống kê, đội hình ra sân, lịch sử đối đầu và tỷ lệ kèo.',
            $title, svbx_league_name($league), $when, $m['venue'] ? ' tại ' . $m['venue'] : ''),
        'canonical' => svbx_url_match($m),
    ];
}

function svbx_latest_videos(): array {
    $items = array_values(array_filter((array) (svbx_feed_videos()['items'] ?? []), static fn ($v) => ($v['embeddable'] ?? true)));
    usort($items, static fn ($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    $seen = [];
    return array_values(array_filter($items, static function ($v) use (&$seen) {
        $key = svbx_slug((string) ($v['title'] ?? ''));
        if ($key === '' || isset($seen[$key])) {
            return $key === '';
        }
        return $seen[$key] = true;
    }));
}

function svbx_ctx_video(): ?array {
    $playlists = (array) (svbx_feed_playlists()['items'] ?? []);
    $current = null;
    if (get_query_var('svbx_a')) {
        $want = sanitize_text_field((string) get_query_var('svbx_a'));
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
        'canonical' => svbx_url('video', $current['id'] ?? ''),
        'videos' => svbx_latest_videos(),
        'playlists' => $playlists,
        'playlist' => $current,
    ];
}

function svbx_ctx_streams(): array {
    $events = svbx_stream_list();
    $live = svbx_ctx_live();
    $n = count($live['feed']['matches']);
    return [
        'title' => 'Trực tiếp bóng đá hôm nay – Tỷ số trực tiếp, lịch phát sóng',
        'h1' => 'Trực tiếp bóng đá hôm nay: tỷ số trực tiếp & lịch phát sóng',
        'desc' => sprintf('Trực tiếp bóng đá hôm nay: %s, lịch phát sóng %d trận kèm bình luận tiếng Việt, tỷ số và diễn biến cập nhật từng phút.',
            $n ? "$n trận đang diễn ra" : 'tỷ số trực tiếp các trận đang đá', count($events)),
        'canonical' => svbx_url('streams'),
        'events' => $events,
    ] + array_intersect_key($live, array_flip(['feed', 'groups', 'hot']));
}

function svbx_ctx_stream(): ?array {
    $event = svbx_stream_find((string) get_query_var('svbx_a'));
    if (!$event) {
        return null;
    }
    $title = $event['home']['name'] . ($event['away']['name'] ? ' vs ' . $event['away']['name'] : '');
    return [
        'event' => $event,
        'bundle' => $event['match'] ? svbx_match_bundle((int) $event['match']['lg'], (int) $event['match']['id']) : null,
        'title' => "Trực tiếp bóng đá $title – " . $event['league']['name'],
        'h1' => "Trực tiếp $title" . ($event['league']['name'] ? ' – ' . $event['league']['name'] : ''),
        'desc' => "Xem trực tiếp $title, " . $event['league']['name'] . ' lúc ' . svbx_time($event['ts'], 'H:i d/m/Y') . '.',
        'canonical' => svbx_url('streams', $event['slug']),
        'noindex' => true,
    ];
}

add_action('rest_api_init', static function () {
    register_rest_route('7m-bxh/v1', '/scores', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'd' => ['type' => 'string', 'validate_callback' => static fn ($v) => $v === '' || svbx_is_day($v)],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $day = (string) $request->get_param('d');
            $scores = [];
            $pack = static function (array $m) {
                return [$m['has_score'] ? (int) $m['gh'] : null, $m['has_score'] ? (int) $m['ga'] : null, $m['state'], $m['label'],
                    is_numeric($m['hth']) && $m['state'] !== 'upcoming' ? $m['hth'] . '-' . $m['hta'] : ''];
            };
            if ($day && $day >= svbx_day(-1) && $day <= svbx_day()) {
                foreach (svbx_match_feed(svbx_feed_fixtures($day))['matches'] as $m) {
                    $scores[$m['id']] = $pack($m);
                }
            }
            $live = svbx_live();
            foreach ($live['matches'] as $m) {
                $scores[$m['id']] = $pack($m);
            }
            $response = new WP_REST_Response(['live' => count($live['matches']), 'updated' => $live['updated'], 'stale' => $live['stale'], 'scores' => $scores]);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ]);

    register_rest_route('7m-bxh/v1', '/round', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => [
            'lg' => ['type' => 'integer', 'required' => true],
            'season' => ['type' => 'integer', 'required' => true],
            'i' => ['type' => 'integer', 'required' => true],
        ],
        'callback' => static function (WP_REST_Request $request) {
            $lg = (int) $request->get_param('lg');
            if (!isset(svbx_league_catalog()[$lg])) {
                return new WP_Error('not_found', 'Không có giải', ['status' => 404]);
            }
            $round = svbx_league_round($lg, (int) $request->get_param('season'), (int) $request->get_param('i'));
            if (!$round) {
                return new WP_Error('not_found', 'Không có vòng', ['status' => 404]);
            }
            ob_start();
            if (!$round['matches']) {
                svbx_empty('Chưa có trận đấu trong vòng này.');
            }
            foreach ($round['matches'] as $m) {
                svbx_part('match-row', ['m' => $m, 'show_date' => true]);
            }
            $response = new WP_REST_Response(['label' => $round['label'], 'html' => ob_get_clean()]);
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ]);
});
