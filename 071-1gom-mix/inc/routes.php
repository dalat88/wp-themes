<?php
defined('ABSPATH') || exit;

define('GOMX_REWRITE_VERSION', '10-' . substr(md5(serialize(array(GOMX_SITE['paths'] ?? array(), GOMX_SITE['url_style'] ?? 'vi'))), 0, 8));

function gomx_ctx(?array $set = null): array
{
    static $ctx = array('view' => '', 'data' => null, 'title' => '', 'desc' => '', 'canonical' => '', 'noindex' => false);
    if ($set !== null) {
        $ctx = array_merge($ctx, $set);
    }
    return $ctx;
}

function gomx_view(): string
{
    return gomx_ctx()['view'] ?: (string) get_query_var('gomx_view');
}

add_filter('query_vars', fn ($vars) => array_merge($vars, array('gomx_view', 'gomx_date', 'gomx_id', 'gomx_slug', 'gomx_tab')));

add_action('init', function () {
    $date = '(\d{4}-\d{2}-\d{2})';
    $p = GOMX_PATHS;
    $slug = '([a-z0-9%-]+)';
    $rules = array(
        '^' . $p['live'] . '/?$' => 'gomx_view=live',
        '^' . $p['stream'] . '/?$' => 'gomx_view=stream',
        '^' . $p['stream'] . '/([a-z0-9-]+)-([A-Za-z0-9_]{4,40})/?$' => 'gomx_view=stream&gomx_slug=$matches[1]&gomx_id=$matches[2]',
        '^tai-khoan/?$' => 'gomx_view=account',
        '^' . $p['news'] . '/?$' => 'gomx_view=news',
        '^' . $p['news'] . '/page/(\d+)/?$' => 'gomx_view=news&paged=$matches[1]',
        '^' . $p['standings'] . '/?$' => 'gomx_view=standings',
        '^' . $p['standings'] . '/' . $slug . '/?$' => 'gomx_view=standings&gomx_slug=$matches[1]',
        '^' . $p['leagues'] . '/?$' => 'gomx_view=leagues',
        '^' . $p['leagues'] . '/' . $slug . '/?$' => 'gomx_view=league&gomx_slug=$matches[1]',
        '^' . $p['leagues'] . '/' . $slug . '/(lich-thi-dau|ket-qua|bang-xep-hang|thong-ke|vua-pha-luoi)/?$' => 'gomx_view=league&gomx_slug=$matches[1]&gomx_tab=$matches[2]',
        '^' . $p['match'] . '/' . $slug . '/?$' => 'gomx_view=match&gomx_slug=$matches[1]',
    );
    foreach (array('fixtures', 'results', 'odds') as $view) {
        $rules['^' . GOMX_PATHS[$view] . '/?$'] = 'gomx_view=' . $view;
        $rules['^' . GOMX_PATHS[$view] . '/' . $date . '/?$'] = 'gomx_view=' . $view . '&gomx_date=$matches[1]';
    }
    foreach ($rules as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
});
add_action('wp_loaded', function () {
    if (gomx_is_active() && get_option('gomx_rewrite_version') !== GOMX_REWRITE_VERSION) {
        flush_rewrite_rules(false);
        update_option('gomx_rewrite_version', GOMX_REWRITE_VERSION, true);
    }
});
add_action('after_switch_theme', fn () => delete_option('gomx_rewrite_version'));

add_filter('request', function (array $qv) {
    global $wp;
    if (isset($qv['gomx_view']) && !str_contains((string) ($wp->matched_query ?? ''), 'gomx_view=')) {
        unset($qv['gomx_view'], $qv['gomx_date'], $qv['gomx_id'], $qv['gomx_slug'], $qv['gomx_tab']);
    }
    return $qv;
});

add_action('parse_query', function (WP_Query $q) {
    if ($q->is_main_query() && $q->get('gomx_view')) {
        $q->is_home = false;
    }
});
add_filter('pre_handle_404', fn ($skip) => get_query_var('gomx_view') ? true : $skip);

add_action('template_redirect', function () {
    if (!is_404()) {
        return;
    }
    $base = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $path = $base !== '' && str_starts_with($path, $base . '/') ? substr($path, strlen($base) + 1) : $path;
    foreach (array('match', 'stream', 'live') as $view) {
        $old = GOMX_PATH_DEFAULTS[$view];
        $rest = substr($path, strlen($old));
        if ($old !== GOMX_PATHS[$view] && str_starts_with($path, $old) && ($rest === '' || ($view !== 'live' && preg_match('~^/[a-z0-9-]+-\d+$~', $rest)))) {
            wp_safe_redirect(home_url('/' . GOMX_PATHS[$view] . $rest . '/'), 301);
            exit;
        }
    }
}, 1);
add_filter('redirect_canonical', fn ($url) => get_query_var('gomx_view') ? false : $url);
add_filter('posts_pre_query', function ($posts, WP_Query $q) {
    if (!$q->is_main_query()) {
        return $posts;
    }
    $view = $q->get('gomx_view');
    $home = !$view && $q->is_home() && $q->is_front_page() && !$q->is_paged() && !$q->is_search();
    return ($view && $view !== 'news') || $home ? array() : $posts;
}, 10, 2);

add_action('template_redirect', function () {
    $view = (string) get_query_var('gomx_view');
    if ($view === '' && is_home() && is_paged() && !is_search()) {
        wp_safe_redirect(home_url('/' . GOMX_PATHS['news'] . '/page/' . max(2, (int) get_query_var('paged')) . '/'), 301);
        exit;
    }
    if ($view === '' && is_front_page() && !is_paged()) {
        $view = 'home';
    }
    if ($view === '') {
        return;
    }
    $handler = 'gomx_controller_' . $view;
    $result = function_exists($handler) ? $handler() : null;
    if ($result === null) {
        gomx_404();
        return;
    }
    if (!empty($result['unavailable'])) {
        status_header(503);
        header('Retry-After: 120');
        nocache_headers();
        gomx_ctx(array('view' => 'unavailable', 'title' => 'Tạm thời gián đoạn', 'noindex' => true));
        return;
    }
    if (isset($result['redirect'])) {
        gomx_no_cache();
        wp_safe_redirect($result['redirect'], (int) ($result['redirect_status'] ?? 301));
        exit;
    }
    if (!empty($result['status'])) {
        status_header((int) $result['status']);
        $result['noindex'] = true;
    }
    gomx_ctx(array('view' => $view) + $result);
    gomx_cache_headers($view);
}, 5);

const GOMX_PAGE_TTL = array('home' => 60, 'live' => 30, 'match' => 30, 'stream' => 60, 'fixtures' => 120, 'results' => 120, 'odds' => 120, 'news' => 300) + (GOMX_SITE['ttl'] ?? array());

function gomx_cache_headers(string $view): void
{
    if (headers_sent() || $view === 'account') {
        return;
    }
    if (is_user_logged_in() || (int) http_response_code() >= 300) {
        gomx_no_cache(is_user_logged_in());
        return;
    }
    gomx_page_cache_ttl(GOMX_PAGE_TTL[$view] ?? 600);
}

add_filter('template_include', function ($template) {
    $view = gomx_ctx()['view'];
    if ($view === '') {
        return $template;
    }
    return is_file(gomx_view_file($view)) ? GOMX_DIR . '/templates/_view.php' : $template;
}, 99);

function gomx_view_file(string $view): string
{
    return GOMX_DIR . '/templates/' . ($view === 'results' ? 'fixtures' : $view) . '.php';
}

function gomx_404(): void
{
    global $wp_query;
    gomx_ctx(array('view' => ''));
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
}

function gomx_canonical_redirect(string $canonical): ?array
{
    $path = wp_parse_url($canonical, PHP_URL_PATH);
    $request = '/' . ltrim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    return $path !== $request ? array('redirect' => $canonical . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])) : null;
}

function gomx_controller_home(): array
{
    $today = gomx_today('Ymd');
    GOMX_API::prefetch(array('fixtures/' . $today . '.json', 'sidebar.json'));
    $name = get_bloginfo('name');
    return array(
        'data' => gomx_match_feed('fixtures/' . $today . '.json'),
        'date' => gomx_today(),
        'title' => $name . ' — Tỷ số bóng đá trực tuyến, lịch thi đấu, kết quả hôm nay',
        'desc' => 'Tỷ số bóng đá trực tuyến nhanh nhất, lịch thi đấu, kết quả và bảng xếp hạng các giải hàng đầu, cập nhật liên tục từng phút.',
        'canonical' => home_url('/'),
        'self_title' => true,
    );
}

function gomx_controller_live(): array
{
    GOMX_API::prefetch(array('live.json', 'sidebar.json'));
    return array(
        'data' => gomx_match_feed('live.json'),
        'title' => 'Tỷ số trực tuyến — Livescore bóng đá hôm nay',
        'desc' => 'Tỷ số trực tuyến các trận bóng đá đang diễn ra, cập nhật bàn thắng, thẻ phạt và diễn biến theo thời gian thực.',
        'canonical' => gomx_url('live'),
    );
}

function gomx_controller_stream(): ?array
{
    GOMX_API::prefetch(array('video/livestream.json', 'video/all.json'));
    $live = gomx_streams_live();
    $schedule = gomx_streams_schedule();
    $live = is_wp_error($live) ? array() : $live;
    $schedule = is_wp_error($schedule) ? array() : $schedule;
    $find = static function (array $list, string $id): ?array {
        foreach ($list as $e) {
            if (strcasecmp((string) $e['id'], $id) === 0) {
                return $e;
            }
        }
        return null;
    };
    $legacy = (string) preg_replace('/[^A-Za-z0-9_]/', '', gomx_input('xem'));
    if ($legacy !== '') {
        $e = $find($live, $legacy) ?? $find($schedule, $legacy);
        return array('redirect' => $e ? gomx_stream_url($e) : gomx_url('stream'));
    }
    $id = (string) get_query_var('gomx_id');
    $current = null;
    $upcoming = false;
    if ($id !== '') {
        $current = $find($live, $id);
        if (!$current && ($current = $find($schedule, $id))) {
            $upcoming = true;
        }
        if (!$current) {
            return array('redirect' => gomx_url('stream'), 'redirect_status' => 302);
        }
        if ($redirect = gomx_canonical_redirect(gomx_stream_url($current))) {
            return $redirect;
        }
    } else {
        foreach ($live as $e) {
            if (array_filter(array_column($e['streams'], 'url'))) {
                $current = $e;
                break;
            }
        }
    }
    $data = array('live' => $live, 'schedule' => $schedule, 'current' => $current, 'upcoming' => $upcoming, 'single' => $id !== '');
    if ($id === '') {
        return array(
            'data' => $data,
            'title' => 'Xem trực tiếp bóng đá — Livestream thể thao hôm nay',
            'desc' => 'Xem trực tiếp bóng đá và thể thao chất lượng HD, bình luận tiếng Việt, lịch phát sóng cập nhật liên tục.',
            'canonical' => gomx_url('stream'),
        );
    }
    $match = $current['home']['name'] . ' vs ' . $current['away']['name'];
    $when = gomx_time($current['ts']) . ' ' . gomx_time($current['ts'], 'd/m/Y');
    return array(
        'data' => $data,
        'title' => 'Trực tiếp ' . $match . ' — ' . $current['league']['name'],
        'desc' => 'Xem trực tiếp ' . $match . ' (' . $current['league']['name'] . ') lúc ' . $when . ', bình luận tiếng Việt, chất lượng HD.',
        'canonical' => gomx_stream_url($current),
        'noindex' => true,
    );
}

function gomx_controller_fixtures(): ?array
{
    return gomx_date_view('fixtures');
}

function gomx_controller_results(): ?array
{
    return gomx_date_view('results');
}

const GOMX_DAY_WINDOWS = array('fixtures' => array(0, 6, 0), 'results' => array(-6, 0, -1), 'odds' => array(GOMX_ODDS_FROM, GOMX_ODDS_TO, 0));

function gomx_date_view(string $view): ?array
{
    $default = GOMX_DAY_WINDOWS[$view][2];
    $raw = (string) get_query_var('gomx_date');
    if ($raw !== '') {
        return array('redirect' => gomx_url($view));
    }
    $date = gomx_today('Y-m-d', $default);
    $label = gomx_date_label($date);
    return array(
        'date' => $date,
        'title' => gomx_day_title($view, $date, $date),
        'desc' => $view === 'fixtures'
            ? 'Lịch thi đấu bóng đá ' . $label . ' và 6 ngày tới: giờ bóng lăn, cặp đấu của Ngoại hạng Anh, La Liga, Serie A, V-League và các giải khác.'
            : 'Kết quả bóng đá ' . $label . ' và cả tuần: tỷ số chung cuộc, tỷ số hiệp một và loạt sút luân lưu của tất cả các giải.',
        'canonical' => gomx_url($view),
    );
}

function gomx_controller_odds(): ?array
{
    if ((string) get_query_var('gomx_date') !== '') {
        return array('redirect' => gomx_url('odds'));
    }
    $date = gomx_today();
    return array(
        'date' => $date,
        'title' => gomx_day_title('odds', $date, $date),
        'desc' => 'Bảng tỷ lệ kèo bóng đá hôm nay và 7 ngày tới: kèo châu Á, tài xỉu và 1X2, mũi tên cho biết giá tăng hay giảm so với lúc mở cửa.',
        'canonical' => gomx_url('odds'),
    );
}

function gomx_controller_standings(): ?array
{
    $index = get_query_var('gomx_slug') === '';
    $id = $index ? GOMX::DEFAULT_STANDINGS : gomx_slug_league_id((string) get_query_var('gomx_slug'));
    $map = gomx_standings_map();
    $league = $map[$id] ?? ($index ? gomx_featured()[$id] : null);
    if (!$league) {
        return $map ? null : array('unavailable' => true);
    }
    if (!$index && $id === GOMX::DEFAULT_STANDINGS) {
        return array('redirect' => gomx_url('standings'));
    }
    if (!$index && ($redirect = gomx_canonical_redirect(gomx_standings_url($league)))) {
        return $redirect;
    }
    $season = absint(gomx_input('mua'));
    $data = gomx_standings($id, $season);
    if (is_wp_error($data) && !$index && ($data->get_error_data()['status'] ?? 0) === 404) {
        return null;
    }
    $season_label = is_wp_error($data) ? '' : ' mùa ' . GOMX_API::season((int) $league['id'], (int) $data['season']);
    return array(
        'data' => $data,
        'map' => $map,
        'league' => $league,
        'title' => $index ? 'Bảng xếp hạng bóng đá — BXH ' . $league['name'] . $season_label : 'Bảng xếp hạng ' . $league['name'] . $season_label,
        'desc' => 'Bảng xếp hạng ' . $league['name'] . $season_label . ' mới nhất: điểm số, hiệu số bàn thắng bại, phong độ 5 trận gần nhất và suất dự cúp, trụ hạng của từng đội.',
        'canonical' => $index ? gomx_url('standings') : gomx_standings_url($league),
        'noindex' => $season > 0,
        'status' => is_wp_error($data) ? ($data->get_error_data()['status'] ?? 503) : 0,
    );
}

function gomx_controller_leagues(): array
{
    $catalog = gomx_catalog();
    return array(
        'data' => $catalog,
        'title' => 'Giải đấu bóng đá — Danh sách giải theo quốc gia',
        'desc' => 'Danh sách ' . count($catalog) . ' giải đấu bóng đá theo quốc gia: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới.',
        'canonical' => gomx_url('leagues'),
        'status' => $catalog ? 0 : 503,
    );
}

function gomx_slug_league_id(string $slug): int
{
    if ($id = gomx_league_by_slug($slug)) {
        return $id;
    }
    if (preg_match('/-(\d{1,6})$/', $slug, $m) && gomx_league((int) $m[1])) {
        return (int) $m[1];
    }
    foreach (gomx_catalog() as $id => $l) {
        if (gomx_league_slug($l) === $slug) {
            return $id;
        }
    }
    return 0;
}

function gomx_controller_league(): ?array
{
    $league = gomx_league(gomx_slug_league_id((string) get_query_var('gomx_slug')));
    if (!$league) {
        return gomx_catalog() ? null : array('unavailable' => true);
    }
    $tab = (string) get_query_var('gomx_tab');
    $canonical = gomx_league_url($league);
    if ($tab !== '') {
        return array('redirect' => $canonical . '#' . $tab);
    }
    if ($redirect = gomx_canonical_redirect($canonical)) {
        return $redirect;
    }
    $seasons = gomx_league_seasons($league);
    $year = absint(gomx_input('mua'));
    if ($year && (!isset($seasons[$year]) || $year === $league['season'])) {
        return array('redirect' => remove_query_arg('mua', $canonical . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])));
    }
    $season = gomx_season($league['id'], $year);
    if (!is_wp_error($season)) {
        $season['standings'] = gomx_season_table($season);
    }
    $label = is_wp_error($season) ? '' : ' ' . gomx_season_label($season);
    $status = is_wp_error($season) ? ($season->get_error_data()['status'] ?? 503) : 0;
    return array(
        'data' => $season,
        'league' => $league,
        'seasons' => $seasons,
        'year' => $year,
        'noindex' => $year > 0 || $status === 404,
        'title' => $league['name'] . $label . ': lịch thi đấu, kết quả, BXH',
        'desc' => $league['name'] . $label . ': lịch thi đấu, kết quả từng vòng, bảng xếp hạng, thống kê mùa giải và danh sách vua phá lưới, cập nhật liên tục sau mỗi trận.',
        'canonical' => $canonical,
        'status' => $status === 404 ? 0 : $status,
    );
}

function gomx_season_label(array $season): string
{
    return GOMX_API::season((int) $season['league']['id'], (int) $season['season']);
}

function gomx_controller_match(): ?array
{
    if (!preg_match('/^(?:.*?-)?(?:(\d{1,6})-)?(\d{1,10})$/', (string) get_query_var('gomx_slug'), $p)) {
        return null;
    }
    $mid = (int) $p[2];
    $lid = GOMX_API::league_of($mid) ?: (int) $p[1];
    if (!$lid && !is_file(gomx_search_file())) {
        gomx_search_index();
        $lid = GOMX_API::league_of($mid);
    }
    if (!$lid) {
        return null;
    }
    $detail = gomx_match_detail($lid, $mid);
    if (is_wp_error($detail)) {
        $status = $detail->get_error_data()['status'] ?? 503;
        $lite = $status === 404 ? gomx_post_match_lite($lid, $mid) : null;
        if (!$lite) {
            return $status === 404 ? null : array('data' => $detail, 'title' => 'Trận đấu', 'status' => $status);
        }
        $detail = $lite;
    }
    $m = $detail['match'];
    if ($redirect = gomx_canonical_redirect(gomx_match_url($m))) {
        return $redirect;
    }
    $teams = $m['home']['name'] . ' vs ' . $m['away']['name'];
    $when = gomx_time($m['ts'], 'H:i d/m/Y');
    $score = gomx_score($m);
    $title = gomx_state($m) === 'done' && $score
        ? 'Kết quả ' . $m['home']['name'] . ' ' . $score[0] . '-' . $score[1] . ' ' . $m['away']['name'] . ', ' . gomx_time($m['ts'], 'd/m/Y')
        : $teams . ' ' . gomx_time($m['ts'], 'H:i d/m');
    return array(
        'data' => $detail,
        'title' => $title . ' — ' . $m['league_info']['name'],
        'desc' => $teams . ' (' . $m['league_info']['name'] . ', ' . gomx_round($m['round']) . ') lúc ' . $when . ': tỷ số trực tuyến, diễn biến, thống kê, đội hình ra sân và lịch sử đối đầu.',
        'canonical' => gomx_match_url($m),
    );
}

function gomx_controller_news(): ?array
{
    global $wp_query;
    if (is_paged() && get_query_var('paged') > max(1, (int) $wp_query->max_num_pages)) {
        return null;
    }
    $page = max(1, (int) get_query_var('paged'));
    return array(
        'title' => 'Tin tức bóng đá' . ($page > 1 ? ' — Trang ' . $page : ''),
        'desc' => 'Tin tức bóng đá mới nhất: nhận định, chuyển nhượng, hậu trường các giải đấu hàng đầu.',
        'canonical' => $page > 1 ? home_url('/' . GOMX_PATHS['news'] . '/page/' . $page . '/') : gomx_url('news'),
    );
}

add_filter('pre_get_document_title', function ($title) {
    $ctx = gomx_ctx();
    if ($ctx['view'] === '' || $ctx['title'] === '') {
        return $title;
    }
    return gomx_doc_title($ctx);
}, PHP_INT_MAX);

function gomx_doc_title(array $ctx): string
{
    $title = (string) $ctx['title'];
    $full = $title . ' | ' . get_bloginfo('name');
    return !empty($ctx['self_title']) || mb_strlen($full) > 60 ? $title : $full;
}

add_filter('body_class', function ($classes) {
    $view = gomx_ctx()['view'];
    return $view ? array_merge(array_diff($classes, array('blog')), array('gomx-view-' . $view)) : $classes;
});

add_action('rest_api_init', function () {
    register_rest_route('gomx/v1', '/scores', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'd' => array('type' => 'string', 'pattern' => '^(\d{8}|live)$', 'required' => true),
        ),
        'callback' => function (WP_REST_Request $request) {
            $d = $request['d'];
            if ($d !== 'live' && !in_array($d, array(gomx_today('Ymd', -1), gomx_today('Ymd'), gomx_today('Ymd', 1)), true)) {
                return new WP_Error('gomx_date', 'Ngày không hợp lệ.', array('status' => 400));
            }
            $json = gomx_scores_json($d === 'live' ? 'live.json' : 'fixtures/' . $d . '.json', $d);
            $etag = '"' . md5($json) . '"';
            if (trim((string) $request->get_header('if_none_match')) === $etag) {
                $response = new WP_REST_Response(null, 304);
            } else {
                $response = rest_ensure_response(array('t' => time(), 'm' => (object) json_decode($json, true)));
            }
            $response->header('ETag', $etag);
            $response->header('Cache-Control', 'public, max-age=15');
            return $response;
        },
    ));
    register_rest_route('gomx/v1', '/day', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'v' => array('type' => 'string', 'enum' => array('fixtures', 'results', 'odds'), 'required' => true),
            'd' => array('type' => 'string', 'pattern' => '^\\d{4}-\\d{2}-\\d{2}$', 'required' => true),
            'p' => array('type' => 'string', 'enum' => array('rest')),
        ),
        'callback' => function (WP_REST_Request $request) {
            $view = $request['v'];
            [$from, $to, $default] = GOMX_DAY_WINDOWS[$view];
            $days = array();
            for ($i = $from; $i <= $to; $i++) {
                $days[] = gomx_today('Y-m-d', $i);
            }
            if (!in_array($request['d'], $days, true)) {
                return new WP_Error('gomx_date', 'Ngày không hợp lệ.', array('status' => 400));
            }
            $response = rest_ensure_response($view === 'odds' && $request['p'] === 'rest' ? array('html' => gomx_odds_card($request['d'], true)) : array(
                'h1' => gomx_day_title($view, $request['d'], gomx_today('Y-m-d', $default)),
                'html' => $view === 'odds' ? gomx_odds_card($request['d']) : gomx_day_card($view, $request['d']),
            ));
            $response->header('Cache-Control', 'public, max-age=' . ($request['d'] === gomx_today() ? 20 : 120));
            return $response;
        },
    ));
    register_rest_route('gomx/v1', '/round', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'lg' => array('type' => 'integer', 'required' => true, 'minimum' => 1),
            'mua' => array('type' => 'integer', 'required' => true, 'minimum' => 1990, 'maximum' => 2100),
            'k' => array('type' => 'string', 'enum' => array('lich-thi-dau', 'ket-qua'), 'required' => true),
            'r' => array('type' => 'integer', 'required' => true, 'minimum' => 0, 'maximum' => 500),
        ),
        'callback' => function (WP_REST_Request $request) {
            $league = gomx_league((int) $request['lg']);
            if (!$league || !isset(gomx_league_seasons($league)[(int) $request['mua']])) {
                return new WP_Error('gomx_round', 'Không tìm thấy.', array('status' => 404));
            }
            $season = gomx_season($league['id'], (int) $request['mua'] === $league['season'] ? 0 : (int) $request['mua']);
            if (is_wp_error($season)) {
                return $season;
            }
            $response = rest_ensure_response(array('html' => gomx_round_block($season, $league['id'], $request['k'], (int) $request['r'])));
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ));
    register_rest_route('gomx/v1', '/streams', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $live = gomx_streams_live();
            $live = is_wp_error($live) ? array() : $live;
            $response = rest_ensure_response(array('n' => count($live), 'html' => implode('', array_map('gomx_stream_card', $live))));
            $response->header('Cache-Control', 'public, max-age=20');
            return $response;
        },
    ));
});

function gomx_sitemap_urls(string $subtype): array
{
    return match ($subtype) {
        'trang' => array_map('gomx_url', array_keys(array_diff_key(GOMX_VIEW_ICONS, array('home' => 1)))),
        'giai-dau' => array_map(fn ($l) => gomx_league_url($l), array_values(array_filter(gomx_catalog(), fn ($l) => (int) $l['season'] >= (int) gmdate('Y') - 1))),
        'bang-xep-hang' => array_map('gomx_standings_url', array_values(array_diff_key(gomx_standings_map(), array(GOMX::DEFAULT_STANDINGS => 1)))),
        default => array(),
    };
}

if (interface_exists('RankMath\\Sitemap\\Providers\\Provider')) {
    final class GOMX_RM_Sitemap implements \RankMath\Sitemap\Providers\Provider
    {
        private const TYPES = array('du-lieu' => 'trang', 'giai-dau' => 'giai-dau', 'bang-xep-hang' => 'bang-xep-hang');

        private function urls(string $type): array
        {
            $urls = gomx_sitemap_urls(self::TYPES[$type] ?? '');
            return $type === 'du-lieu' ? array_values(array_filter($urls, fn ($u) => !get_page_by_path(trim((string) wp_parse_url($u, PHP_URL_PATH), '/')))) : $urls;
        }

        public function handles_type($type)
        {
            return isset(self::TYPES[$type]);
        }

        public function get_index_links($max_entries)
        {
            $links = array();
            foreach (array_keys(self::TYPES) as $type) {
                $pages = (int) ceil(count($this->urls($type)) / max(1, (int) $max_entries));
                for ($i = 1; $i <= $pages; $i++) {
                    $links[] = array('loc' => \RankMath\Sitemap\Router::get_base_url($type . '-sitemap' . ($pages > 1 ? $i : '') . '.xml'));
                }
            }
            return $links;
        }

        public function get_sitemap_links($type, $max_entries, $current_page)
        {
            $max = max(1, (int) $max_entries);
            return array_map(fn ($loc) => array('loc' => $loc), array_slice($this->urls((string) $type), (max(1, (int) $current_page) - 1) * $max, $max));
        }
    }

    add_filter('rank_math/sitemap/providers', function ($providers) {
        $providers[] = new GOMX_RM_Sitemap();
        return $providers;
    });
}

add_action('init', function () {
    if (!class_exists('WP_Sitemaps_Provider')) {
        return;
    }
    wp_register_sitemap_provider('gomxc', new class () extends WP_Sitemaps_Provider {
        public function __construct()
        {
            $this->name = 'gomxc';
            $this->object_type = 'gomxc';
        }

        public function get_object_subtypes()
        {
            return array('trang' => (object) array('name' => 'trang'), 'giai-dau' => (object) array('name' => 'giai-dau'), 'bang-xep-hang' => (object) array('name' => 'bang-xep-hang'));
        }

        public function get_url_list($page_num, $object_subtype = '')
        {
            $urls = gomx_sitemap_urls((string) $object_subtype);
            $per = wp_sitemaps_get_max_urls($this->object_type);
            return array_map(fn ($loc) => array('loc' => $loc), array_slice($urls, ($page_num - 1) * $per, $per));
        }

        public function get_max_num_pages($object_subtype = '')
        {
            return max(1, (int) ceil(count(gomx_sitemap_urls((string) $object_subtype)) / wp_sitemaps_get_max_urls($this->object_type)));
        }
    });
});
