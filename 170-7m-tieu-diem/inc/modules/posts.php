<?php
defined('ABSPATH') || exit;

const SVTD_POST_MATCH_META = '_svtd_match';

const SVTD_POST_SECTIONS = [
    'tong-quan' => ['tong quan|thong tin tran', 'Tổng quan trận đấu'],
    'phong-do' => ['phong do|\bform\b', 'Phong độ'],
    'doi-dau' => ['doi dau|h2h|lich su', 'Đối đầu'],
    'doi-hinh' => ['doi hinh|luc luong', 'Đội hình'],
    'thong-ke' => ['thong ke|so lieu|chien thuat', 'Thống kê'],
    'bxh' => ['bang xep hang|bxh|vi tri', 'Bảng xếp hạng'],
    'keo' => ['\bkeo\b|ty le|odds', 'Tỷ lệ kèo'],
    'nhan-dinh' => ['du doan', 'Dự đoán tỷ số'],
    'dien-bien' => ['dien bien|ket qua tran', 'Diễn biến'],
];

function svtd_parse_match_ref(string $in): ?array {
    $in = trim($in);
    if (preg_match('~^(\d{1,6})\s*[-/:]\s*(\d{1,10})$~', $in, $x)
        || preg_match('~/tran-dau/(?:[a-z0-9-]*?-)?(\d{1,6})-(\d{1,10})/?(?:[?#].*)?$~', $in, $x)
        || preg_match('~/match/(\d{1,6})/(\d{1,10})\.json$~', $in, $x)) {
        return [(int) $x[1], (int) $x[2]];
    }
    return null;
}

function svtd_post_match_ref(int $post_id): ?array {
    $v = (string) get_post_meta($post_id, SVTD_POST_MATCH_META, true);
    return $v !== '' ? svtd_parse_match_ref($v) : null;
}

function svtd_post_match(int $post_id): ?array {
    static $memo = [];
    if (!array_key_exists($post_id, $memo)) {
        $ref = svtd_post_match_ref($post_id);
        $memo[$post_id] = $ref ? svtd_match_bundle($ref[0], $ref[1]) : null;
    }
    return $memo[$post_id];
}

add_action('init', function () {
    register_post_meta('post', SVTD_POST_MATCH_META, [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => false,
        'sanitize_callback' => fn ($v) => ($r = svtd_parse_match_ref((string) $v)) ? $r[0] . ':' . $r[1] : '',
        'auth_callback' => fn ($allowed, $key, $post_id) => current_user_can('edit_post', (int) $post_id),
    ]);
    if (function_exists('register_block_pattern')) {
        register_block_pattern_category('7m-tieu-diem', ['label' => get_bloginfo('name') ?: '7m-tieu-diem']);
        register_block_pattern('7m-tieu-diem/nhan-dinh', [
            'title' => 'Bài nhận định trận đấu',
            'categories' => ['7m-tieu-diem'],
            'content' => svtd_post_outline(),
        ]);
    }
});

function svtd_post_outline(): string {
    $out = '';
    foreach (['Tổng quan trận đấu', 'Phong độ và lịch sử đối đầu', 'Lực lượng và đội hình', 'Thống kê', 'Bảng xếp hạng', 'Tỷ lệ kèo', 'Dự đoán tỷ số'] as $title) {
        $out .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html($title) . "</h2><!-- /wp:heading -->\n"
            . "<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->\n";
    }
    return $out;
}

add_action('add_meta_boxes_post', function () {
    add_meta_box('m7-post-match', 'Trận đấu của bài', 'svtd_post_match_box', 'post', 'side', 'high');
});

function svtd_post_match_box(WP_Post $post): void {
    wp_nonce_field('svtd_post_match', 'svtd_post_match_nonce');
    $ref = svtd_post_match_ref($post->ID);
    $b = $ref ? svtd_post_match($post->ID) : null;
    $value = $b ? svtd_url_match($b['match']) : ($ref ? $ref[0] . '-' . $ref[1] : '');
    echo '<p><label for="m7-post-match" class="screen-reader-text">Link trận đấu</label>'
        . '<input type="text" class="widefat" id="m7-post-match" name="svtd_post_match" value="' . esc_attr($value) . '" placeholder="' . esc_attr(home_url('/tran-dau/arsenal-vs-chelsea-39-1557496/')) . '"></p>';
    if ($b) {
        $m = $b['match'];
        printf('<p><strong>%s</strong><br>%s · %s</p>', esc_html($m['home']['name'] . ' vs ' . $m['away']['name']), esc_html(svtd_league_name($b['league'])), esc_html(svtd_time($m['ts'], 'H:i d/m/Y')));
        $have = array_map(fn ($k) => SVTD_POST_SECTIONS[$k][1], array_keys(svtd_post_sections($b)));
        echo '<p class="description">Dữ liệu sẵn có: ' . esc_html(implode(', ', $have)) . '</p>';
    } elseif ($ref) {
        echo '<p class="description">Chưa tải được dữ liệu trận này.</p>';
    }
    echo '<p class="description">Dán link trang trận đấu. Dữ liệu tự chèn dưới các tiêu đề H2: Tổng quan, Phong độ, Đối đầu, Đội hình, Thống kê, Bảng xếp hạng, Kèo, Diễn biến. Mẫu sẵn: Thêm khối → Mẫu.</p>';
}

add_action('save_post_post', function (int $post_id) {
    $nonce = sanitize_text_field(svtd_input('svtd_post_match_nonce', 'POST'));
    if ($nonce === '' || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)
        || !wp_verify_nonce($nonce, 'svtd_post_match') || !current_user_can('edit_post', $post_id)) {
        return;
    }
    $raw = sanitize_text_field(svtd_input('svtd_post_match', 'POST'));
    if ($raw === '') {
        delete_post_meta($post_id, SVTD_POST_MATCH_META);
        return;
    }
    $ref = svtd_parse_match_ref($raw);
    if ($ref) {
        update_post_meta($post_id, SVTD_POST_MATCH_META, $ref[0] . ':' . $ref[1]);
    } else {
        set_transient('svtd_post_match_err_' . get_current_user_id(), 1, 60);
    }
});

add_action('admin_notices', function () {
    $key = 'svtd_post_match_err_' . get_current_user_id();
    if (get_transient($key)) {
        delete_transient($key);
        echo '<div class="notice notice-error is-dismissible"><p>Link trận đấu không hợp lệ — giữ nguyên trận đã lưu.</p></div>';
    }
});

function svtd_post_sections(array $b): array {
    static $memo = [];
    $key = $b['match']['lg'] . ':' . $b['match']['id'];
    if (isset($memo[$key])) {
        return $memo[$key];
    }
    $facts = svtd_article_from($b);
    $out = ['tong-quan' => svtd_post_overview($b) . svtd_article_facts_html($facts)];
    ob_start();
    svtd_part('match-tabs', ['m' => $b['match'], 'league' => $b['league'], 'd' => $b['detail'], 'hash' => false]);
    $tabs = (string) ob_get_clean();
    $d = $b['detail'];
    $has = [
        'dien-bien' => (bool) $d['events'],
        'thong-ke' => (bool) $d['stats'],
        'doi-hinh' => (bool) $d['lineups'],
        'doi-dau' => $d['h2h'] || $d['context']['home']['recent'] || $d['context']['away']['recent'],
        'bxh' => (bool) $d['standings'],
        'keo' => (bool) $d['odds'],
    ];
    if (preg_match_all('~<div data-panel="([a-z-]+)"~', $tabs, $mm, PREG_OFFSET_CAPTURE)) {
        $end = strrpos($tabs, '</div>');
        foreach ($mm[1] as $i => [$panel, $at]) {
            $start = $mm[0][$i][1];
            $stop = $mm[0][$i + 1][1] ?? $end;
            if (empty($has[$panel]) || !isset(SVTD_POST_SECTIONS[$panel])) {
                continue;
            }
            $html = trim(substr($tabs, $start, $stop - $start));
            $html = preg_replace('~^<div data-panel="[a-z-]+"[^>]*>~', '<div>', $html);
            if ($panel === 'doi-dau') {
                [$h2h, $form] = explode('<div class="m7-split">', $html, 2) + [1 => ''];
                if ($d['context']['home']['recent'] || $d['context']['away']['recent']) {
                    $out['phong-do'] = '<div><div class="m7-split">' . $form;
                }
                if (!$d['h2h']) {
                    continue;
                }
                $html = preg_replace('~<h2 class="m7-panel-title">.*?</h2>~s', '', $h2h, 1) . '</div>';
            }
            $out[$panel] = $html;
        }
    }
    if ($odds = svtd_article_odds_html($facts)) {
        $out['keo'] = $odds;
    }
    return $memo[$key] = $out;
}

function svtd_post_overview(array $b): string {
    $m = $b['match'];
    $mid = $m['has_score']
        ? '<b>' . (int) $m['gh'] . ' - ' . (int) $m['ga'] . '</b><small>' . esc_html($m['state'] === 'done' ? 'Kết thúc' : $m['label']) . '</small>'
        : '<b>' . esc_html(svtd_time($m['ts'])) . '</b><small>' . esc_html(svtd_time($m['ts'], 'd/m/Y')) . '</small>';
    $meta = array_filter([
        $m['round'] ? svtd_round_label($m['round']) : '',
        $m['venue'] ? $m['venue'] . ($m['city'] ? ', ' . $m['city'] : '') : '',
        $m['referee'] ? 'Trọng tài: ' . $m['referee'] : '',
    ]);
    return '<a class="m7-ecard m7-is-' . esc_attr($m['state']) . '" href="' . esc_url(svtd_url_match($m)) . '">'
        . '<span class="m7-ecard-league">' . svtd_league_logo($b['league'], 20) . esc_html(svtd_league_name($b['league'])) . '</span>'
        . '<span class="m7-ecard-main">'
        . '<span class="m7-ecard-team">' . svtd_team_logo($m['home'], 48) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="m7-ecard-mid">' . $mid . '</span>'
        . '<span class="m7-ecard-team">' . svtd_team_logo($m['away'], 48) . '<b>' . esc_html($m['away']['name']) . '</b></span>'
        . '</span>'
        . ($meta ? '<span class="m7-ecard-meta">' . esc_html(implode(' · ', $meta)) . '</span>' : '')
        . '</a>';
}

function svtd_post_box(string $key, string $html): string {
    return '<div class="m7-ebox m7-is-' . esc_attr($key) . '">' . $html . '</div>';
}

function svtd_post_used(?string $key = null): array {
    static $used = [];
    if ($key !== null) {
        $used[$key] = true;
    }
    return $used;
}

function svtd_post_is_main(): bool {
    return is_singular('post') && in_the_loop() && is_main_query() && get_the_ID() === get_queried_object_id();
}

function svtd_post_norm(string $t): string {
    $t = trim(preg_replace('/\s+/', ' ', strtolower(remove_accents(wp_strip_all_tags(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'))))));
    return (string) preg_replace('/^\d+[.)\-:]?\s*/', '', $t);
}

add_shortcode('svtd_tran', function ($atts) {
    $atts = shortcode_atts(['phan' => 'tong-quan', 'tran' => ''], (array) $atts, 'svtd_tran');
    $key = sanitize_key($atts['phan']);
    if ($atts['tran'] !== '') {
        $ref = svtd_parse_match_ref((string) $atts['tran']);
        $b = $ref ? svtd_match_bundle($ref[0], $ref[1]) : null;
    } else {
        $b = get_the_ID() ? svtd_post_match((int) get_the_ID()) : null;
    }
    $sections = $b ? svtd_post_sections($b) : [];
    if (!isset($sections[$key])) {
        return '';
    }
    if ($atts['tran'] === '' && svtd_post_is_main()) {
        svtd_post_used($key);
    }
    return svtd_post_box($key, $sections[$key]);
});

add_filter('the_content', function ($html) {
    static $done = false;
    if ($done || !is_string($html) || $html === '' || !svtd_post_is_main()) {
        return $html;
    }
    $done = true;
    $b = svtd_post_match((int) get_the_ID());
    if (!$b) {
        return $html;
    }
    $sections = svtd_post_sections($b);
    $pick = get_post_meta((int) get_the_ID(), '_svtd_pick', true);
    if (is_array($pick)) {
        $sections['nhan-dinh'] = svtd_article_tip_html(svtd_article_from($b), $pick);
    }
    $html = preg_replace_callback('~<h2\b[^>]*>(.*?)</h2\s*>~is', function ($h) use ($sections) {
        $title = svtd_post_norm($h[1]);
        $used = svtd_post_used();
        foreach (SVTD_POST_SECTIONS as $key => [$pattern]) {
            if (!isset($used[$key]) && isset($sections[$key]) && preg_match('/' . $pattern . '/', $title)) {
                svtd_post_used($key);
                $box = svtd_post_box($key, $sections[$key]);
                if ($key === 'phong-do' && isset($sections['doi-dau']) && !isset($used['doi-dau']) && preg_match('/' . SVTD_POST_SECTIONS['doi-dau'][0] . '/', $title)) {
                    svtd_post_used('doi-dau');
                    $box .= svtd_post_box('doi-dau', $sections['doi-dau']);
                }
                return $h[0] . $box;
            }
        }
        return $h[0];
    }, $html);
    if (!isset(svtd_post_used()['tong-quan'])) {
        $first = preg_match('/<h2\b/i', $html, $x, PREG_OFFSET_CAPTURE) ? (int) $x[0][1] : 0;
        $html = substr($html, 0, $first) . svtd_post_box('tong-quan', $sections['tong-quan']) . substr($html, $first);
    }
    return $html;
}, 12);

add_action('template_redirect', function () {
    $id = is_singular('post') && !is_user_logged_in() && !is_preview() ? (int) get_queried_object_id() : 0;
    if (!$id || !svtd_post_match_ref($id)) {
        return;
    }
    $b = svtd_post_match($id);
    $b ? svtd_cache_for(svtd_page_ttl('match', $b)) : svtd_cache_off();
}, 20);

add_action('wp_head', function () {
    if (!is_singular('post') || !($b = svtd_post_match((int) get_queried_object_id()))) {
        return;
    }
    $m = $b['match'];
    $event = [
        '@context' => 'https://schema.org',
        '@type' => 'SportsEvent',
        'name' => $m['home']['name'] . ' vs ' . $m['away']['name'],
        'sport' => 'Soccer',
        'startDate' => wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(SVTD_TZ)),
        'url' => svtd_url_match($m),
        'homeTeam' => ['@type' => 'SportsTeam', 'name' => $m['home']['name']],
        'awayTeam' => ['@type' => 'SportsTeam', 'name' => $m['away']['name']],
        'superEvent' => ['@type' => 'SportsEvent', 'name' => svtd_league_name($b['league'])],
    ];
    if ($m['venue']) {
        $event['location'] = ['@type' => 'Place', 'name' => $m['venue'] . ($m['city'] ? ', ' . $m['city'] : '')];
    }
    echo '<script type="application/ld+json">' . wp_json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 3);
