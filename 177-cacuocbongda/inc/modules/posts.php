<?php
defined('ABSPATH') || exit;

const CCB_POST_MATCH_META = '_ccb_match';

const CCB_POST_SECTIONS = array(
    'tong-quan' => array('tong quan|thong tin tran', 'Tổng quan trận đấu'),
    'phong-do' => array('phong do|\bform\b', 'Phong độ gần đây'),
    'doi-dau' => array('doi dau|h2h|lich su', 'Lịch sử đối đầu'),
    'doi-hinh' => array('doi hinh|luc luong', 'Đội hình'),
    'thong-ke' => array('thong ke|chien thuat|so lieu', 'Thống kê'),
    'bxh' => array('bang xep hang|bxh|vi tri', 'Bảng xếp hạng'),
    'ty-le' => array('\bkeo\b|ty le|odds', 'Tỷ lệ kèo'),
    'nhan-dinh' => array('du doan|danh gia|ket luan|nhan dinh', 'Dự đoán'),
    'dien-bien' => array('dien bien|ket qua tran', 'Diễn biến'),
    'cau-thu' => array('cau thu|chi so', 'Cầu thủ'),
);

function ccb_parse_match_ref(string $in): ?array
{
    $in = trim($in);
    if (preg_match('~^(\d{1,6})\s*[-/:]\s*(\d{1,10})$~', $in, $x)
        || preg_match('~/match/(\d{1,6})/(\d{1,10})\.json$~', $in, $x)) {
        return array((int) $x[1], (int) $x[2]);
    }
    if (preg_match('~/' . preg_quote(CCB_PATHS['match'], '~') . '/(?:[a-z0-9-]*?-)?(?:(\d{1,6})-)?(\d{1,10})/?(?:[?#].*)?$~', $in, $x)
        || preg_match('~^()(\d{1,10})$~', $in, $x)) {
        $lid = CCB_API::league_of((int) $x[2]) ?: (int) $x[1];
        return $lid ? array($lid, (int) $x[2]) : null;
    }
    return null;
}

function ccb_post_match_ref(int $post_id): ?array
{
    $v = ccb_meta($post_id, 'match');
    return $v !== '' ? ccb_parse_match_ref($v) : null;
}

function ccb_post_match(int $post_id): ?array
{
    static $memo = array();
    if (!array_key_exists($post_id, $memo)) {
        $ref = ccb_post_match_ref($post_id);
        $d = $ref ? ccb_match_detail($ref[0], $ref[1]) : null;
        $memo[$post_id] = is_array($d) ? $d : ($ref ? ccb_post_match_lite($ref[0], $ref[1]) : null);
    }
    return $memo[$post_id];
}

function ccb_post_match_lite(int $league_id, int $match_id): ?array
{
    $season = ccb_season($league_id);
    if (is_wp_error($season)) {
        return null;
    }
    $m = null;
    foreach ($season['fixtures'] as $x) {
        if ($x['id'] === $match_id) {
            $m = $x;
            break;
        }
    }
    if (!$m) {
        return null;
    }
    $m['league_info'] = $season['league'];
    $m['venue_id'] = 0;
    $ids = array($m['home']['id'], $m['away']['id']);
    $done = fn ($x) => $x['ts'] < $m['ts'] && in_array($x['code'], array('FT', 'AET', 'PEN'), true) && $x['gh'] !== null;
    $plays = fn ($x, $tid) => $x['home']['id'] === $tid || $x['away']['id'] === $tid;
    $context = array();
    foreach (array('home', 'away') as $s) {
        $tid = $m[$s]['id'];
        $context[$s] = array(
            'recent' => array_values(array_filter($season['fixtures'], fn ($x) => $done($x) && $plays($x, $tid))),
            'next' => array(),
        );
    }
    $h2h = array_values(array_filter($season['fixtures'], fn ($x) => $done($x) && $plays($x, $ids[0]) && $plays($x, $ids[1])));
    usort($h2h, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    $table = array();
    foreach (ccb_season_table($season) as $g) {
        if (array_intersect($ids, array_map(fn ($r) => (int) $r['team']['id'], $g['rows']))) {
            $table = $g['rows'];
            break;
        }
    }
    return array(
        'match' => $m, 'context' => $context, 'events' => array(), 'stats' => array(), 'lineups' => array(),
        'xi' => array(), 'subs' => array(), 'players' => array(), 'prediction' => array(), 'h2h' => $h2h,
        'table' => $table, 'odds' => array(), 'books' => array(), 'form' => array('home' => '', 'away' => ''),
        'stale' => $season['stale'], 'lite' => true,
    );
}

function ccb_post_pending(string $key, array $d): string
{
    $what = array(
        'doi-dau' => 'Lịch sử đối đầu',
        'doi-hinh' => 'Đội hình dự kiến và lực lượng',
        'thong-ke' => 'Thống kê trận đấu',
        'ty-le' => 'Tỷ lệ kèo',
        'nhan-dinh' => 'Dự đoán từ dữ liệu',
        'bxh' => 'Bảng xếp hạng',
        'phong-do' => 'Phong độ gần đây',
    )[$key] ?? 'Dữ liệu trận đấu';
    return '<p class="ccb-articlebox-delaying">' . ccb_icon('calendar') . '<span><b>' . esc_html($what) . '</b> được cập nhật tự động khi trận đấu được công bố, khoảng vài ngày trước giờ bóng lăn ('
        . esc_html(ccb_time($d['match']['ts'], 'H:i d/m/Y')) . ').</span></p>';
}

add_action('init', function () {
    register_post_meta('post', CCB_POST_MATCH_META, array(
        'type' => 'string',
        'single' => true,
        'show_in_rest' => false,
        'sanitize_callback' => fn ($v) => ($r = ccb_parse_match_ref((string) $v)) ? $r[0] . ':' . $r[1] : '',
        'auth_callback' => fn ($allowed, $key, $post_id) => current_user_can('edit_post', (int) $post_id),
    ));
    if (function_exists('register_block_pattern')) {
        register_block_pattern_category('cacuocbongda', array('label' => 'Cá Cược Bóng Đá'));
        register_block_pattern('cacuocbongda/nhan-dinh', array(
            'title' => 'Bài nhận định trận đấu',
            'categories' => array('cacuocbongda'),
            'content' => ccb_post_outline(),
        ));
    }
});

function ccb_post_outline(): string
{
    $out = '<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->' . "\n";
    $add = function (string $title, int $level = 2) use (&$out) {
        $out .= '<!-- wp:heading' . ($level === 3 ? ' {"level":3}' : '') . ' --><h' . $level . ' class="wp-block-heading">' . esc_html($title) . '</h' . $level . '><!-- /wp:heading -->' . "\n"
            . '<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->' . "\n";
    };
    $add('Phong độ gần đây');
    $add('Đội chủ nhà', 3);
    $add('Đội khách', 3);
    $add('Lịch sử đối đầu');
    $add('Lực lượng và đội hình');
    $add('Thống kê và phân tích chiến thuật');
    $add('Bảng xếp hạng');
    $add('Tỷ lệ kèo');
    $add('Dự đoán tỷ số');
    return $out;
}

add_action('add_meta_boxes_post', function () {
    add_meta_box('ccb-entry-match', 'Trận đấu của bài', 'ccb_post_match_box', 'post', 'side', 'high');
});

function ccb_post_match_box(WP_Post $post): void
{
    wp_nonce_field('ccb_post_match', 'ccb_post_match_nonce');
    $ref = ccb_post_match_ref($post->ID);
    $d = $ref ? ccb_post_match($post->ID) : null;
    $value = $d ? ccb_match_url($d['match']) : ($ref ? $ref[0] . '-' . $ref[1] : '');
    echo '<p><label for="ccb-entry-match" class="screen-reader-text">Link trận đấu</label>'
        . '<input type="text" class="widefat" id="ccb-entry-match" name="ccb_post_match" value="' . esc_attr($value) . '" placeholder="' . esc_attr(home_url('/' . CCB_PATHS['match'] . '/tottenham-vs-fulham-1557496/')) . '"></p>';
    if ($d) {
        $m = $d['match'];
        printf(
            '<p><strong>%s</strong><br>%s · %s</p>',
            esc_html($m['home']['name'] . ' vs ' . $m['away']['name']),
            esc_html($m['league_info']['name']),
            esc_html(ccb_time($m['ts'], 'H:i d/m/Y'))
        );
        $have = array_keys(ccb_post_sections($d));
        echo '<p class="description">Dữ liệu sẵn có: ' . esc_html(implode(', ', array_map(fn ($k) => CCB_POST_SECTIONS[$k][1], $have))) . '</p>';
    } elseif ($ref) {
        echo '<p class="description">Chưa tải được dữ liệu trận này.</p>';
    }
    echo '<p class="description">Dán link trang trận đấu. Dữ liệu tự chèn dưới các tiêu đề H2: Tổng quan, Phong độ, Đối đầu, Đội hình, Thống kê, Bảng xếp hạng, Kèo, Dự đoán. Mẫu sẵn: Thêm khối → Mẫu → Cá Cược Bóng Đá.</p>';
}

add_action('save_post_post', function (int $post_id) {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) || ccb_input('ccb_post_match_nonce', 'POST') === ''
        || !wp_verify_nonce(sanitize_text_field(ccb_input('ccb_post_match_nonce', 'POST')), 'ccb_post_match')
        || !current_user_can('edit_post', $post_id)) {
        return;
    }
    $raw = sanitize_text_field(ccb_input('ccb_post_match', 'POST'));
    if ($raw === '') {
        delete_post_meta($post_id, CCB_POST_MATCH_META);
        return;
    }
    $ref = ccb_parse_match_ref($raw);
    if ($ref) {
        update_post_meta($post_id, CCB_POST_MATCH_META, $ref[0] . ':' . $ref[1]);
    } else {
        set_transient('ccb_post_match_err_' . get_current_user_id(), 1, 60);
    }
});

add_action('admin_notices', function () {
    $key = 'ccb_post_match_err_' . get_current_user_id();
    if (get_transient($key)) {
        delete_transient($key);
        echo '<div class="notice notice-error ccb-at-dismissible"><p>Link trận đấu không hợp lệ — giữ nguyên trận đã lưu.</p></div>';
    }
});

function ccb_post_sections(array $d): array
{
    $facts = ccb_article_from($d);
    $out = array('tong-quan' => array(CCB_POST_SECTIONS['tong-quan'][1], ccb_post_overview($d) . ccb_article_facts_html($facts)));
    foreach (ccb_match_sections($d) as $key => [$label, $html]) {
        if (isset(CCB_POST_SECTIONS[$key])) {
            $out[$key] = array(CCB_POST_SECTIONS[$key][1], $html);
        }
    }
    if (!isset($out['thong-ke']) && ($cmp = ccb_match_form_html($d, false))) {
        $out['thong-ke'] = array(CCB_POST_SECTIONS['thong-ke'][1], $cmp);
    }
    if ($odds = ccb_article_odds_html($facts)) {
        $out['ty-le'] = array(CCB_POST_SECTIONS['ty-le'][1], $odds);
    }
    return $out;
}

function ccb_post_overview(array $d): string
{
    $m = $d['match'];
    $state = ccb_state($m);
    $score = ccb_score($m);
    $mid = $score ? '<b>' . $score[0] . ' - ' . $score[1] . '</b><small>' . esc_html(ccb_status_label($m)) . '</small>' : '<b>' . esc_html(ccb_time($m['ts'])) . '</b><small>' . esc_html(ccb_time($m['ts'], 'd/m/Y')) . '</small>';
    $meta = array_filter(array(
        $m['round'] ? ccb_round($m['round']) : '',
        $m['venue'] ? $m['venue'] . ($m['city'] ? ', ' . $m['city'] : '') : '',
        $m['referee'] ? 'Trọng tài: ' . $m['referee'] : '',
    ));
    return '<a class="ccb-storycard ccb-at-' . esc_attr($state) . '" href="' . esc_url(ccb_match_url($m)) . '">'
        . '<span class="ccb-storycard-championship">' . ccb_img('leagues', $m['league_info']['logo'], 'Logo ' . $m['league_info']['name'], 20) . esc_html($m['league_info']['name']) . '</span>'
        . '<span class="ccb-storycard-chief"><span>' . ccb_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 48) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="ccb-storycard-middle">' . $mid . '</span>'
        . '<span>' . ccb_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 48) . '<b>' . esc_html($m['away']['name']) . '</b></span></span>'
        . ($meta ? '<span class="ccb-storycard-particulars">' . esc_html(implode(' · ', $meta)) . '</span>' : '')
        . '</a>';
}

function ccb_post_box(string $key, string $html): string
{
    return '<div class="ccb-articlebox ccb-at-' . esc_attr($key) . '">' . $html . '</div>';
}

function ccb_post_used(?string $key = null): array
{
    static $used = array();
    if ($key !== null) {
        $used[$key] = true;
    }
    return $used;
}

function ccb_post_is_main(): bool
{
    return is_singular('post') && in_the_loop() && is_main_query() && get_the_ID() === get_queried_object_id();
}

add_shortcode('ccb_tran', function ($atts) {
    $atts = shortcode_atts(array('phan' => 'tong-quan', 'tran' => ''), (array) $atts, 'ccb_tran');
    $key = sanitize_key($atts['phan']);
    if ($atts['tran'] !== '') {
        $ref = ccb_parse_match_ref((string) $atts['tran']);
        $d = $ref ? ccb_match_detail($ref[0], $ref[1]) : null;
        $d = is_array($d) ? $d : null;
    } else {
        $d = get_the_ID() ? ccb_post_match((int) get_the_ID()) : null;
    }
    if (!$d) {
        return '';
    }
    if (in_array($key, array('home', 'away'), true)) {
        return ccb_post_box('recent-' . $key, ccb_match_team_recent_html($d, $key));
    }
    $sections = ccb_post_sections($d);
    if (!isset($sections[$key])) {
        return '';
    }
    if ($atts['tran'] === '' && ccb_post_is_main()) {
        ccb_post_used($key);
    }
    return ccb_post_box($key, $sections[$key][1]);
});

function ccb_post_norm(string $t): string
{
    $t = trim(preg_replace('/\s+/', ' ', strtolower(remove_accents(wp_strip_all_tags(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'))))));
    return (string) preg_replace('/^\d+[.)\-:]?\s*/', '', $t);
}

function ccb_post_h3_team(string $title, array $teams): string
{
    foreach ($teams as $s => $name) {
        if (($name !== '' && str_contains($title, $name)) || ($s === 'home' && str_contains($title, 'chu nha')) || ($s === 'away' && str_contains($title, 'doi khach'))) {
            return $s;
        }
    }
    return '';
}

add_filter('the_content', function ($html) {
    if (!ccb_post_is_main() || !is_string($html) || $html === '') {
        return $html;
    }
    static $done = false;
    if ($done) {
        return $html;
    }
    $done = true;
    $d = ccb_post_match((int) get_the_ID());
    $sections = $d ? ccb_post_sections($d) : array();
    $pick = $d ? get_post_meta((int) get_the_ID(), '_ccb_pick', true) : '';
    if (is_array($pick)) {
        $sections['nhan-dinh'] = array(CCB_POST_SECTIONS['nhan-dinh'][1], ccb_article_tip_html(ccb_article_from($d), $pick));
    }
    $teams = $d ? array('home' => ccb_post_norm($d['match']['home']['name']), 'away' => ccb_post_norm($d['match']['away']['name'])) : array();

    $team_h3 = array();
    if ($sections && preg_match_all('~<h([23])\b[^>]*>(.*?)</h\1\s*>~is', $html, $all, PREG_SET_ORDER)) {
        $in_form = false;
        foreach ($all as [, $level, $inner]) {
            $title = ccb_post_norm($inner);
            if ($level === '2') {
                $in_form = (bool) preg_match('/phong do|\bform\b/', $title);
            } elseif ($in_form && ($s = ccb_post_h3_team($title, $teams))) {
                $team_h3[$s] = true;
            }
        }
    }

    $in_form = false;
    $toc = array();
    $ids = array();
    $html = preg_replace_callback('~<h([23])(\b[^>]*)>(.*?)</h\1\s*>~is', function ($h) use ($d, $sections, $teams, $team_h3, &$in_form, &$toc, &$ids) {
        [$all, $level, $attrs, $inner] = $h;
        $title = ccb_post_norm($inner);
        if ($level === '2') {
            if (preg_match('/\bid=(["\'])(.*?)\1/i', $attrs, $x)) {
                $id = $x[2];
            } else {
                $base = sanitize_title($title) ?: 'muc';
                $id = $base;
                for ($i = 2; isset($ids[$id]); $i++) {
                    $id = $base . '-' . $i;
                }
                $all = '<h2' . $attrs . ' id="' . esc_attr($id) . '">' . $inner . '</h2>';
            }
            $ids[$id] = true;
            $toc[] = array($id, wp_strip_all_tags($inner));
            $in_form = (bool) preg_match('/phong do|\bform\b/', $title);
        }
        if (!$sections) {
            return $all;
        }
        $used = ccb_post_used();
        if ($level === '3') {
            $s = $in_form ? ccb_post_h3_team($title, $teams) : '';
            if ($s !== '' && !isset($used['recent-' . $s])) {
                ccb_post_used('recent-' . $s);
                return $all . ccb_post_box('recent-' . $s, ccb_match_team_recent_html($d, $s));
            }
            return $all;
        }
        foreach (CCB_POST_SECTIONS as $key => [$pattern]) {
            if (!isset($used[$key]) && isset($sections[$key]) && preg_match('/' . $pattern . '/', $title)) {
                ccb_post_used($key);
                $body = $sections[$key][1];
                if ($key === 'phong-do') {
                    $body = ccb_match_form_html($d, false);
                    $lists = '';
                    foreach (array('home', 'away') as $s) {
                        $lists .= isset($team_h3[$s]) ? '' : ccb_match_team_recent_html($d, $s);
                    }
                    $body .= $lists !== '' ? '<div class="ccb-beforeset">' . $lists . '</div>' : '';
                }
                return $all . ccb_post_box($key, $body);
            }
        }
        if (!empty($d['lite'])) {
            foreach (CCB_POST_SECTIONS as $key => [$pattern]) {
                if (!isset($used[$key]) && !isset($sections[$key]) && !in_array($key, array('dien-bien', 'cau-thu', 'tong-quan'), true) && preg_match('/' . $pattern . '/', $title)) {
                    ccb_post_used($key);
                    return $all . ccb_post_box($key, ccb_post_pending($key, $d));
                }
            }
        }
        return $all;
    }, $html);

    $top = '';
    if ($sections && !isset(ccb_post_used()['tong-quan'])) {
        $top = ccb_post_box('tong-quan', $sections['tong-quan'][1]);
    }
    $own_toc = preg_match('/wp-block-rank-math-toc-block|ez-toc|lwptoc|wp-block-yoast-seo-table-of-contents/', $html);
    if (count($toc) >= 3 && !$own_toc && apply_filters('ccb_post_toc', true)) {
        $list = '';
        foreach ($toc as [$id, $label]) {
            $list .= '<li><a href="#' . esc_attr($id) . '">' . esc_html($label) . '</a></li>';
        }
        $top .= '<nav class="ccb-toc" aria-label="Mục lục"><details><summary>Mục lục</summary><ol>' . $list . '</ol></details></nav>';
    }
    $first = preg_match('/<h2\b/i', $html, $x, PREG_OFFSET_CAPTURE) ? (int) $x[0][1] : 0;
    return substr($html, 0, $first) . $top . substr($html, $first);
}, 12);

add_action('template_redirect', function () {
    $id = is_singular('post') && !is_user_logged_in() && !is_preview() ? (int) get_queried_object_id() : 0;
    if (!$id || !ccb_post_match_ref($id)) {
        return;
    }
    $d = ccb_post_match($id);
    if (!$d) {
        ccb_no_cache();
        return;
    }
    $state = ccb_state($d['match']);
    ccb_page_cache_ttl(in_array($state, array('live', 'ht'), true) ? 60 : ($state === 'done' && $d['match']['ts'] < time() - DAY_IN_SECONDS ? DAY_IN_SECONDS : 600));
}, 20);

function ccb_post_match_strip(int $post_id): string
{
    $d = ccb_post_match($post_id);
    if (!$d) {
        return '';
    }
    $m = $d['match'];
    return '<p class="ccb-storystrip">' . ccb_img('leagues', $m['league_info']['logo'], 'Logo ' . $m['league_info']['name'], 20)
        . '<span>' . esc_html($m['league_info']['name']) . '</span>'
        . '<time datetime="' . esc_attr(wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(CCB_TZ))) . '">' . esc_html(ccb_time($m['ts'], 'H:i · d/m/Y')) . '</time>'
        . '<a href="' . esc_url(ccb_match_url($m)) . '">' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . ' →</a></p>';
}

function ccb_post_match_panel(int $post_id): string
{
    $d = ccb_post_match($post_id);
    if (!$d) {
        return '';
    }
    $m = $d['match'];
    $rows = array_filter(array(
        'Giải đấu' => $m['league_info']['name'],
        'Vòng' => $m['round'] ? ccb_round($m['round']) : '',
        'Thời gian' => ccb_time($m['ts'], 'H:i · d/m/Y'),
        'Sân' => $m['venue'] ? $m['venue'] . ($m['city'] ? ', ' . $m['city'] : '') : '',
        'Trọng tài' => $m['referee'],
    ));
    $dl = '';
    foreach ($rows as $k => $v) {
        $dl .= '<div><dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd></div>';
    }
    $next = '';
    foreach (array('home', 'away') as $s) {
        $up = array_values(array_filter($d['context'][$s]['next'] ?? array(), fn ($x) => $x['ts'] > $m['ts']));
        if ($up) {
            $next .= ccb_match_html($up[0], array('date' => true));
        }
    }
    return '<section class="ccb-pane ccb-storyside"><header class="ccb-pane-lintel"><h2>Thông tin trận đấu</h2><a href="' . esc_url(ccb_match_url($m)) . '">Chi tiết <span aria-hidden="true">→</span></a></header><div class="ccb-pane-bulk">'
        . ccb_post_overview($d) . '<dl class="ccb-storyside-infobox">' . $dl . '</dl>'
        . ($next ? '<h3 class="ccb-storyside-second">Trận tiếp theo cùng giải</h3><div class="ccb-batch-series">' . $next . '</div>' : '') . '</div></section>';
}

function ccb_match_posts(int $league_id, int $match_id, int $limit = 3): array
{
    $q = new WP_Query(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_query' => array(array('key' => CCB_POST_MATCH_META, 'value' => $league_id . ':' . $match_id)),
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
        'update_post_term_cache' => false,
    ));
    return $q->posts;
}

add_action('pre_get_posts', function (WP_Query $query) {
    if (!is_admin() && $query->is_main_query() && ($query->is_home() || $query->is_archive())) {
        $query->set('posts_per_page', 12);
    }
});
