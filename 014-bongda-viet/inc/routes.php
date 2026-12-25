<?php
defined('ABSPATH') || exit;

define('BDVN_REWRITE_VERSION', '10-' . substr(md5(serialize(array(BDVN_SITE['paths'] ?? array(), BDVN_SITE['url_style'] ?? 'vi'))), 0, 8));

function bdvn_ctx(?array $set = null): array
{
    static $ctx = array('view' => '', 'data' => null, 'title' => '', 'desc' => '', 'canonical' => '', 'noindex' => false);
    if ($set !== null) {
        $ctx = array_merge($ctx, $set);
    }
    return $ctx;
}

function bdvn_view(): string
{
    return bdvn_ctx()['view'] ?: (string) get_query_var('bdvn_view');
}

add_filter('query_vars', fn ($vars) => array_merge($vars, array('bdvn_view', 'bdvn_date', 'bdvn_id', 'bdvn_slug', 'bdvn_tab')));

add_action('init', function () {
    $date = '(\d{4}-\d{2}-\d{2})';
    $p = BDVN_PATHS;
    $slug = '([a-z0-9%-]+)';
    $rules = array(
        '^' . $p['live'] . '/?$' => 'bdvn_view=live',
        '^' . $p['stream'] . '/?$' => 'bdvn_view=stream',
        '^' . $p['stream'] . '/([a-z0-9-]+)-([A-Za-z0-9_]{4,40})/?$' => 'bdvn_view=stream&bdvn_slug=$matches[1]&bdvn_id=$matches[2]',
        '^tai-khoan/?$' => 'bdvn_view=account',
        '^' . $p['news'] . '/?$' => 'bdvn_view=news',
        '^' . $p['news'] . '/page/(\d+)/?$' => 'bdvn_view=news&paged=$matches[1]',
        '^' . $p['standings'] . '/?$' => 'bdvn_view=standings',
        '^' . $p['standings'] . '/' . $slug . '/?$' => 'bdvn_view=standings&bdvn_slug=$matches[1]',
        '^' . $p['leagues'] . '/?$' => 'bdvn_view=leagues',
        '^' . $p['leagues'] . '/' . $slug . '/?$' => 'bdvn_view=league&bdvn_slug=$matches[1]',
        '^' . $p['leagues'] . '/' . $slug . '/(lich-thi-dau|ket-qua|bang-xep-hang|thong-ke|vua-pha-luoi)/?$' => 'bdvn_view=league&bdvn_slug=$matches[1]&bdvn_tab=$matches[2]',
        '^' . $p['match'] . '/' . $slug . '/?$' => 'bdvn_view=match&bdvn_slug=$matches[1]',
    );
    foreach (array('fixtures', 'results', 'odds') as $view) {
        $rules['^' . BDVN_PATHS[$view] . '/?$'] = 'bdvn_view=' . $view;
        $rules['^' . BDVN_PATHS[$view] . '/' . $date . '/?$'] = 'bdvn_view=' . $view . '&bdvn_date=$matches[1]';
    }
    foreach ($rules as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
});
add_action('wp_loaded', function () {
    if (bdvn_is_active() && get_option('bdvn_rewrite_version') !== BDVN_REWRITE_VERSION) {
        flush_rewrite_rules(false);
        update_option('bdvn_rewrite_version', BDVN_REWRITE_VERSION, true);
    }
});
add_action('after_switch_theme', fn () => delete_option('bdvn_rewrite_version'));

add_filter('request', function (array $qv) {
    global $wp;
    if (isset($qv['bdvn_view']) && !str_contains((string) ($wp->matched_query ?? ''), 'bdvn_view=')) {
        unset($qv['bdvn_view'], $qv['bdvn_date'], $qv['bdvn_id'], $qv['bdvn_slug'], $qv['bdvn_tab']);
    }
    return $qv;
});

add_action('parse_query', function (WP_Query $q) {
    if ($q->is_main_query() && $q->get('bdvn_view')) {
        $q->is_home = false;
    }
});
add_filter('pre_handle_404', fn ($skip) => get_query_var('bdvn_view') ? true : $skip);

add_action('template_redirect', function () {
    if (!is_404()) {
        return;
    }
    $base = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $path = $base !== '' && str_starts_with($path, $base . '/') ? substr($path, strlen($base) + 1) : $path;
    foreach (array('match', 'stream', 'live') as $view) {
        $old = BDVN_PATH_DEFAULTS[$view];
        $rest = substr($path, strlen($old));
        if ($old !== BDVN_PATHS[$view] && str_starts_with($path, $old) && ($rest === '' || ($view !== 'live' && preg_match('~^/[a-z0-9-]+-\d+$~', $rest)))) {
            wp_safe_redirect(home_url('/' . BDVN_PATHS[$view] . $rest . '/'), 301);
            exit;
        }
    }
}, 1);
add_filter('redirect_canonical', fn ($url) => get_query_var('bdvn_view') ? false : $url);
add_filter('posts_pre_query', function ($posts, WP_Query $q) {
    if (!$q->is_main_query()) {
        return $posts;
    }
    $view = $q->get('bdvn_view');
    $home = !$view && $q->is_home() && $q->is_front_page() && !$q->is_paged() && !$q->is_search();
    return ($view && $view !== 'news') || $home ? array() : $posts;
}, 10, 2);

add_action('template_redirect', function () {
    $view = (string) get_query_var('bdvn_view');
    if ($view === '' && is_home() && is_paged() && !is_search()) {
        wp_safe_redirect(home_url('/' . BDVN_PATHS['news'] . '/page/' . max(2, (int) get_query_var('paged')) . '/'), 301);
        exit;
    }
    if ($view === '' && is_front_page() && !is_paged()) {
        $view = 'home';
    }
    if ($view === '') {
        return;
    }
    $handler = 'bdvn_controller_' . $view;
    $result = function_exists($handler) ? $handler() : null;
    if ($result === null) {
        bdvn_404();
        return;
    }
    if (!empty($result['unavailable'])) {
        status_header(503);
        header('Retry-After: 120');
        nocache_headers();
        bdvn_ctx(array('view' => 'unavailable', 'title' => 'Tạm thời gián đoạn', 'noindex' => true));
        return;
    }
    if (isset($result['redirect'])) {
        bdvn_no_cache();
        wp_safe_redirect($result['redirect'], (int) ($result['redirect_status'] ?? 301));
        exit;
    }
    if (!empty($result['status'])) {
        status_header((int) $result['status']);
        $result['noindex'] = true;
    }
    bdvn_ctx(array('view' => $view) + $result);
    bdvn_cache_headers($view);
}, 5);

const BDVN_PAGE_TTL = array('home' => 60, 'live' => 30, 'match' => 30, 'stream' => 60, 'fixtures' => 120, 'results' => 120, 'odds' => 120, 'news' => 300) + (BDVN_SITE['ttl'] ?? array());

function bdvn_cache_headers(string $view): void
{
    if (headers_sent() || $view === 'account') {
        return;
    }
    if (is_user_logged_in() || (int) http_response_code() >= 300) {
        bdvn_no_cache(is_user_logged_in());
        return;
    }
    bdvn_page_cache_ttl(BDVN_PAGE_TTL[$view] ?? 600);
}

add_filter('template_include', function ($template) {
    $view = bdvn_ctx()['view'];
    if ($view === '') {
        return $template;
    }
    return is_file(bdvn_view_file($view)) ? BDVN_DIR . '/templates/_view.php' : $template;
}, 99);

function bdvn_view_file(string $view): string
{
    return BDVN_DIR . '/templates/' . ($view === 'results' ? 'fixtures' : $view) . '.php';
}

function bdvn_404(): void
{
    global $wp_query;
    bdvn_ctx(array('view' => ''));
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
}

function bdvn_canonical_redirect(string $canonical): ?array
{
    $path = wp_parse_url($canonical, PHP_URL_PATH);
    $request = '/' . ltrim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    return $path !== $request ? array('redirect' => $canonical . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])) : null;
}

function bdvn_controller_home(): array
{
    $today = bdvn_today('Ymd');
    BDVN_API::prefetch(array('fixtures/' . $today . '.json', 'sidebar.json'));
    $name = get_bloginfo('name');
    return array(
        'data' => bdvn_match_feed('fixtures/' . $today . '.json'),
        'date' => bdvn_today(),
        'title' => $name . ' — Bóng đá Việt Nam • lịch đấu và bảng điểm V-League',
        'desc' => 'Tỷ số bóng đá trực tuyến nhanh nhất, lịch thi đấu, kết quả và bảng xếp hạng các giải hàng đầu, cập nhật liên tục từng phút.',
        'canonical' => home_url('/'),
        'self_title' => true,
    );
}

function bdvn_controller_live(): array
{
    BDVN_API::prefetch(array('live.json', 'sidebar.json'));
    return array(
        'data' => bdvn_match_feed('live.json'),
        'title' => 'Tỷ số trực tuyến — Livescore bóng đá hôm nay',
        'desc' => 'Tỷ số trực tuyến các trận bóng đá đang diễn ra, cập nhật bàn thắng, thẻ phạt và diễn biến theo thời gian thực.',
        'canonical' => bdvn_url('live'),
    );
}

function bdvn_controller_stream(): ?array
{
    BDVN_API::prefetch(array('video/livestream.json', 'video/all.json'));
    $live = bdvn_streams_live();
    $schedule = bdvn_streams_schedule();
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
    $legacy = (string) preg_replace('/[^A-Za-z0-9_]/', '', bdvn_input('xem'));
    if ($legacy !== '') {
        $e = $find($live, $legacy) ?? $find($schedule, $legacy);
        return array('redirect' => $e ? bdvn_stream_url($e) : bdvn_url('stream'));
    }
    $id = (string) get_query_var('bdvn_id');
    $current = null;
    $upcoming = false;
    if ($id !== '') {
        $current = $find($live, $id);
        if (!$current && ($current = $find($schedule, $id))) {
            $upcoming = true;
        }
        if (!$current) {
            return array('redirect' => bdvn_url('stream'), 'redirect_status' => 302);
        }
        if ($redirect = bdvn_canonical_redirect(bdvn_stream_url($current))) {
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
            'canonical' => bdvn_url('stream'),
        );
    }
    $match = $current['home']['name'] . ' vs ' . $current['away']['name'];
    $when = bdvn_time($current['ts']) . ' ' . bdvn_time($current['ts'], 'd/m/Y');
    return array(
        'data' => $data,
        'title' => 'Trực tiếp ' . $match . ' — ' . $current['league']['name'],
        'desc' => 'Xem trực tiếp ' . $match . ' (' . $current['league']['name'] . ') lúc ' . $when . ', bình luận tiếng Việt, chất lượng HD.',
        'canonical' => bdvn_stream_url($current),
        'noindex' => true,
    );
}

function bdvn_controller_fixtures(): ?array
{
    return bdvn_date_view('fixtures');
}

function bdvn_controller_results(): ?array
{
    return bdvn_date_view('results');
}

const BDVN_DAY_WINDOWS = array('fixtures' => array(0, 6, 0), 'results' => array(-6, 0, -1), 'odds' => array(BDVN_ODDS_FROM, BDVN_ODDS_TO, 0));

function bdvn_date_view(string $view): ?array
{
    $default = BDVN_DAY_WINDOWS[$view][2];
    $raw = (string) get_query_var('bdvn_date');
    if ($raw !== '') {
        return array('redirect' => bdvn_url($view));
    }
    $date = bdvn_today('Y-m-d', $default);
    $label = bdvn_date_label($date);
    return array(
        'date' => $date,
        'title' => bdvn_day_title($view, $date, $date),
        'desc' => $view === 'fixtures'
            ? 'Lịch thi đấu bóng đá ' . $label . ' và 6 ngày tới: giờ bóng lăn, cặp đấu của Ngoại hạng Anh, La Liga, Serie A, V-League và các giải khác.'
            : 'Kết quả bóng đá ' . $label . ' và cả tuần: tỷ số chung cuộc, tỷ số hiệp một và loạt sút luân lưu của tất cả các giải.',
        'canonical' => bdvn_url($view),
    );
}

function bdvn_controller_odds(): ?array
{
    if ((string) get_query_var('bdvn_date') !== '') {
        return array('redirect' => bdvn_url('odds'));
    }
    $date = bdvn_today();
    return array(
        'date' => $date,
        'title' => bdvn_day_title('odds', $date, $date),
        'desc' => 'Bảng tỷ lệ kèo bóng đá hôm nay và 7 ngày tới: kèo châu Á, tài xỉu và 1X2, mũi tên cho biết giá tăng hay giảm so với lúc mở cửa.',
        'canonical' => bdvn_url('odds'),
    );
}

function bdvn_controller_standings(): ?array
{
    $index = get_query_var('bdvn_slug') === '';
    $id = $index ? BDVN::DEFAULT_STANDINGS : bdvn_slug_league_id((string) get_query_var('bdvn_slug'));
    $map = bdvn_standings_map();
    $league = $map[$id] ?? ($index ? bdvn_featured()[$id] : null);
    if (!$league) {
        return $map ? null : array('unavailable' => true);
    }
    if (!$index && $id === BDVN::DEFAULT_STANDINGS) {
        return array('redirect' => bdvn_url('standings'));
    }
    if (!$index && ($redirect = bdvn_canonical_redirect(bdvn_standings_url($league)))) {
        return $redirect;
    }
    $season = absint(bdvn_input('mua'));
    $data = bdvn_standings($id, $season);
    if (is_wp_error($data) && !$index && ($data->get_error_data()['status'] ?? 0) === 404) {
        return null;
    }
    $season_label = is_wp_error($data) ? '' : ' mùa ' . BDVN_API::season((int) $league['id'], (int) $data['season']);
    return array(
        'data' => $data,
        'map' => $map,
        'league' => $league,
        'title' => $index ? 'Bảng xếp hạng bóng đá — BXH ' . $league['name'] . $season_label : 'Bảng xếp hạng ' . $league['name'] . $season_label,
        'desc' => 'Bảng xếp hạng ' . $league['name'] . $season_label . ' mới nhất: điểm số, hiệu số bàn thắng bại, phong độ 5 trận gần nhất và suất dự cúp, trụ hạng của từng đội.',
        'canonical' => $index ? bdvn_url('standings') : bdvn_standings_url($league),
        'noindex' => $season > 0,
        'status' => is_wp_error($data) ? ($data->get_error_data()['status'] ?? 503) : 0,
    );
}

function bdvn_controller_leagues(): array
{
    $catalog = bdvn_catalog();
    return array(
        'data' => $catalog,
        'title' => 'Giải đấu bóng đá — Danh sách giải theo quốc gia',
        'desc' => 'Danh sách ' . count($catalog) . ' giải đấu bóng đá theo quốc gia: lịch thi đấu, kết quả, bảng xếp hạng và vua phá lưới.',
        'canonical' => bdvn_url('leagues'),
        'status' => $catalog ? 0 : 503,
    );
}

function bdvn_slug_league_id(string $slug): int
{
    if ($id = bdvn_league_by_slug($slug)) {
        return $id;
    }
    if (preg_match('/-(\d{1,6})$/', $slug, $m) && bdvn_league((int) $m[1])) {
        return (int) $m[1];
    }
    foreach (bdvn_catalog() as $id => $l) {
        if (bdvn_league_slug($l) === $slug) {
            return $id;
        }
    }
    return 0;
}

function bdvn_controller_league(): ?array
{
    $league = bdvn_league(bdvn_slug_league_id((string) get_query_var('bdvn_slug')));
    if (!$league) {
        return bdvn_catalog() ? null : array('unavailable' => true);
    }
    $tab = (string) get_query_var('bdvn_tab');
    $canonical = bdvn_league_url($league);
    if ($tab !== '') {
        return array('redirect' => $canonical . '#' . $tab);
    }
    if ($redirect = bdvn_canonical_redirect($canonical)) {
        return $redirect;
    }
    $seasons = bdvn_league_seasons($league);
    $year = absint(bdvn_input('mua'));
    if ($year && (!isset($seasons[$year]) || $year === $league['season'])) {
        return array('redirect' => remove_query_arg('mua', $canonical . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])));
    }
    $season = bdvn_season($league['id'], $year);
    if (!is_wp_error($season)) {
        $season['standings'] = bdvn_season_table($season);
    }
    $label = is_wp_error($season) ? '' : ' ' . bdvn_season_label($season);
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

function bdvn_season_label(array $season): string
{
    return BDVN_API::season((int) $season['league']['id'], (int) $season['season']);
}

function bdvn_controller_match(): ?array
{
    if (!preg_match('/^(?:.*?-)?(?:(\d{1,6})-)?(\d{1,10})$/', (string) get_query_var('bdvn_slug'), $p)) {
        return null;
    }
    $mid = (int) $p[2];
    $lid = BDVN_API::league_of($mid) ?: (int) $p[1];
    if (!$lid && !is_file(bdvn_search_file())) {
        bdvn_search_index();
        $lid = BDVN_API::league_of($mid);
    }
    if (!$lid) {
        return null;
    }
    $detail = bdvn_match_detail($lid, $mid);
    if (is_wp_error($detail)) {
        $status = $detail->get_error_data()['status'] ?? 503;
        $lite = $status === 404 ? bdvn_post_match_lite($lid, $mid) : null;
        if (!$lite) {
            return $status === 404 ? null : array('data' => $detail, 'title' => 'Trận đấu', 'status' => $status);
        }
        $detail = $lite;
    }
    $m = $detail['match'];
    if ($redirect = bdvn_canonical_redirect(bdvn_match_url($m))) {
        return $redirect;
    }
    $teams = $m['home']['name'] . ' vs ' . $m['away']['name'];
    $when = bdvn_time($m['ts'], 'H:i d/m/Y');
    $score = bdvn_score($m);
    $title = bdvn_state($m) === 'done' && $score
        ? 'Kết quả ' . $m['home']['name'] . ' ' . $score[0] . '-' . $score[1] . ' ' . $m['away']['name'] . ', ' . bdvn_time($m['ts'], 'd/m/Y')
        : $teams . ' ' . bdvn_time($m['ts'], 'H:i d/m');
    return array(
        'data' => $detail,
        'title' => $title . ' — ' . $m['league_info']['name'],
        'desc' => $teams . ' (' . $m['league_info']['name'] . ', ' . bdvn_round($m['round']) . ') lúc ' . $when . ': tỷ số trực tuyến, diễn biến, thống kê, đội hình ra sân và lịch sử đối đầu.',
        'canonical' => bdvn_match_url($m),
    );
}

function bdvn_controller_news(): ?array
{
    global $wp_query;
    if (is_paged() && get_query_var('paged') > max(1, (int) $wp_query->max_num_pages)) {
        return null;
    }
    $page = max(1, (int) get_query_var('paged'));
    return array(
        'title' => 'Tin tức bóng đá' . ($page > 1 ? ' — Trang ' . $page : ''),
        'desc' => 'Tin tức bóng đá mới nhất: nhận định, chuyển nhượng, hậu trường các giải đấu hàng đầu.',
        'canonical' => $page > 1 ? home_url('/' . BDVN_PATHS['news'] . '/page/' . $page . '/') : bdvn_url('news'),
    );
}

add_filter('pre_get_document_title', function ($title) {
    $ctx = bdvn_ctx();
    if ($ctx['view'] === '' || $ctx['title'] === '') {
        return $title;
    }
    return bdvn_doc_title($ctx);
}, PHP_INT_MAX);

function bdvn_doc_title(array $ctx): string
{
    $title = (string) $ctx['title'];
    $full = $title . ' | ' . get_bloginfo('name');
    return !empty($ctx['self_title']) || mb_strlen($full) > 60 ? $title : $full;
}

add_filter('body_class', function ($classes) {
    $view = bdvn_ctx()['view'];
    return $view ? array_merge(array_diff($classes, array('blog')), array('bdvn-view-' . $view)) : $classes;
});

add_action('rest_api_init', function () {
    register_rest_route('bdvn/v1', '/scores', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'd' => array('type' => 'string', 'pattern' => '^(\d{8}|live)$', 'required' => true),
        ),
        'callback' => function (WP_REST_Request $request) {
            $d = $request['d'];
            if ($d !== 'live' && !in_array($d, array(bdvn_today('Ymd', -1), bdvn_today('Ymd'), bdvn_today('Ymd', 1)), true)) {
                return new WP_Error('bdvn_date', 'Ngày không hợp lệ.', array('status' => 400));
            }
            $json = bdvn_scores_json($d === 'live' ? 'live.json' : 'fixtures/' . $d . '.json', $d);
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
    register_rest_route('bdvn/v1', '/day', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'v' => array('type' => 'string', 'enum' => array('fixtures', 'results', 'odds'), 'required' => true),
            'd' => array('type' => 'string', 'pattern' => '^\\d{4}-\\d{2}-\\d{2}$', 'required' => true),
            'p' => array('type' => 'string', 'enum' => array('rest')),
        ),
        'callback' => function (WP_REST_Request $request) {
            $view = $request['v'];
            [$from, $to, $default] = BDVN_DAY_WINDOWS[$view];
            $days = array();
            for ($i = $from; $i <= $to; $i++) {
                $days[] = bdvn_today('Y-m-d', $i);
            }
            if (!in_array($request['d'], $days, true)) {
                return new WP_Error('bdvn_date', 'Ngày không hợp lệ.', array('status' => 400));
            }
            $response = rest_ensure_response($view === 'odds' && $request['p'] === 'rest' ? array('html' => bdvn_odds_card($request['d'], true)) : array(
                'h1' => bdvn_day_title($view, $request['d'], bdvn_today('Y-m-d', $default)),
                'html' => $view === 'odds' ? bdvn_odds_card($request['d']) : bdvn_day_card($view, $request['d']),
            ));
            $response->header('Cache-Control', 'public, max-age=' . ($request['d'] === bdvn_today() ? 20 : 120));
            return $response;
        },
    ));
    register_rest_route('bdvn/v1', '/round', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'lg' => array('type' => 'integer', 'required' => true, 'minimum' => 1),
            'mua' => array('type' => 'integer', 'required' => true, 'minimum' => 1990, 'maximum' => 2100),
            'k' => array('type' => 'string', 'enum' => array('lich-thi-dau', 'ket-qua'), 'required' => true),
            'r' => array('type' => 'integer', 'required' => true, 'minimum' => 0, 'maximum' => 500),
        ),
        'callback' => function (WP_REST_Request $request) {
            $league = bdvn_league((int) $request['lg']);
            if (!$league || !isset(bdvn_league_seasons($league)[(int) $request['mua']])) {
                return new WP_Error('bdvn_round', 'Không tìm thấy.', array('status' => 404));
            }
            $season = bdvn_season($league['id'], (int) $request['mua'] === $league['season'] ? 0 : (int) $request['mua']);
            if (is_wp_error($season)) {
                return $season;
            }
            $response = rest_ensure_response(array('html' => bdvn_round_block($season, $league['id'], $request['k'], (int) $request['r'])));
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ));
    register_rest_route('bdvn/v1', '/streams', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $live = bdvn_streams_live();
            $live = is_wp_error($live) ? array() : $live;
            $response = rest_ensure_response(array('n' => count($live), 'html' => implode('', array_map('bdvn_stream_card', $live))));
            $response->header('Cache-Control', 'public, max-age=20');
            return $response;
        },
    ));
});

function bdvn_sitemap_urls(string $subtype): array
{
    return match ($subtype) {
        'trang' => array_map('bdvn_url', array_keys(array_diff_key(BDVN_VIEW_ICONS, array('home' => 1)))),
        'giai-dau' => array_map(fn ($l) => bdvn_league_url($l), array_values(array_filter(bdvn_catalog(), fn ($l) => (int) $l['season'] >= (int) gmdate('Y') - 1))),
        'bang-xep-hang' => array_map('bdvn_standings_url', array_values(array_diff_key(bdvn_standings_map(), array(BDVN::DEFAULT_STANDINGS => 1)))),
        default => array(),
    };
}

if (interface_exists('RankMath\\Sitemap\\Providers\\Provider')) {
    final class BDVN_RM_Sitemap implements \RankMath\Sitemap\Providers\Provider
    {
        private const TYPES = array('du-lieu' => 'trang', 'giai-dau' => 'giai-dau', 'bang-xep-hang' => 'bang-xep-hang');

        private function urls(string $type): array
        {
            $urls = bdvn_sitemap_urls(self::TYPES[$type] ?? '');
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
        $providers[] = new BDVN_RM_Sitemap();
        return $providers;
    });
}

add_action('init', function () {
    if (!class_exists('WP_Sitemaps_Provider')) {
        return;
    }
    wp_register_sitemap_provider('bdvnc', new class () extends WP_Sitemaps_Provider {
        public function __construct()
        {
            $this->name = 'bdvnc';
            $this->object_type = 'bdvnc';
        }

        public function get_object_subtypes()
        {
            return array('trang' => (object) array('name' => 'trang'), 'giai-dau' => (object) array('name' => 'giai-dau'), 'bang-xep-hang' => (object) array('name' => 'bang-xep-hang'));
        }

        public function get_url_list($page_num, $object_subtype = '')
        {
            $urls = bdvn_sitemap_urls((string) $object_subtype);
            $per = wp_sitemaps_get_max_urls($this->object_type);
            return array_map(fn ($loc) => array('loc' => $loc), array_slice($urls, ($page_num - 1) * $per, $per));
        }

        public function get_max_num_pages($object_subtype = '')
        {
            return max(1, (int) ceil(count(bdvn_sitemap_urls((string) $object_subtype)) / wp_sitemaps_get_max_urls($this->object_type)));
        }
    });
});
