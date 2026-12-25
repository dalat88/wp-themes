<?php
defined('ABSPATH') || exit;

const KNC_KEO_PAGES = array(
    'keo-chau-a' => array('Kèo châu Á', 'Handicap 0, 1/4, 1/2… và cách tính thắng thua nửa tiền.', 'AH'),
    'keo-tai-xiu' => array('Kèo tài xỉu', 'Over/Under: đường kèo 2.5, 2.75 và cách trả thưởng.', 'O/U'),
    'keo-chau-au' => array('Kèo châu Âu 1X2', 'Tỷ lệ thập phân, xác suất ngầm định và biên lợi nhuận.', '1X2'),
    'cach-doc-keo-bong-da' => array('Cách đọc kèo', 'Đọc bảng kèo: giá mở cửa, giá hiện tại, mũi tên biến động.', 'HDP'),
    'nha-cai-uy-tin' => array('Tiêu chí nhà cái uy tín', 'Giấy phép, minh bạch điều khoản, bảo mật — đánh giá khách quan.', '✓'),
    'choi-co-trach-nhiem' => array('Chơi có trách nhiệm', '18+, đặt giới hạn, nhận biết dấu hiệu và nơi tìm hỗ trợ.', '18+'),
);

function knc_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = knc_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function knc_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (knc_keo_day($ymd)['groups'] as $g) {
        foreach ($g['matches'] as $m) {
            $priced = array_filter(array($m['odds']['ah'][1] ?? '', $m['odds']['ou'][1] ?? '', $m['odds']['mw'][0] ?? ''), fn ($v) => $v !== '' && $v !== null);
            if (!$priced || ($upcoming && (int) $m['ts'] < $now)) {
                continue;
            }
            $m['league_rec'] = $g['league'];
            $rows[] = $m;
        }
    }
    return $rows;
}

function knc_keo_rank(array $m): int
{
    return knc_series_rank((int) $m['league_rec']['id']);
}

function knc_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = knc_keo_flat(knc_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, knc_keo_flat(knc_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function knc_keo_pick(int $limit = 12): array
{
    $rows = knc_keo_next();
    usort($rows, fn ($a, $b) => array(knc_keo_rank($a), $a['ts']) <=> array(knc_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function knc_keo_count(): array
{
    $day = knc_keo_day(knc_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function knc_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('knc-kb-v ' . $class . ($v === '—' ? ' knc-may-void' : '') . ($dir ? ' knc-may-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function knc_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return knc_keo_cell($val($v, 0), $val($o, 0)) . knc_keo_cell($val($v, 1), $val($o, 1)) . knc_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return knc_keo_cell($val($v, 0), $val($o, 0), 'knc-may-line')
        . knc_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . knc_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function knc_keo_board(int $limit = 12): string
{
    $rows = knc_keo_pick($limit);
    $head = '<header class="knc-kb-crown"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(knc_date_label(knc_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="knc-kb" aria-labelledby="keo-hot">' . $head . knc_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
    );
    $html = '<section class="knc-kb" aria-labelledby="keo-hot">' . $head . '<div class="knc-kb-mesh" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="knc-kb-record knc-may-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="knc-kb-valuations knc-may-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = knc_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="knc-kb-record" role="row" href="' . esc_url(knc_match_url($m)) . '">'
            . '<span class="knc-kb-kickoff" role="cell"><b>' . esc_html(knc_time((int) $m['ts'])) . (knc_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(knc_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knc-kb-rivals" role="cell"><span>' . knc_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . knc_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="knc-kb-valuations" data-l="' . esc_attr($label) . '" role="cell">' . knc_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="knc-kb-closing"><p class="knc-kb-legend"><span class="knc-may-up">▲ giá tăng</span><span class="knc-may-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="knc-trigger" href="' . esc_url(knc_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function knc_ticker(): string
{
    $rows = knc_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : knc_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'knc-may-line');
        $cells .= '<a class="knc-tick-cell" href="' . esc_url(knc_match_url($m)) . '"><time>' . esc_html(knc_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="knc-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="knc-tick-token" href="' . esc_url(knc_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="knc-tick-view"><div class="knc-tick-track">' . $cells . '<span class="knc-tick-wording" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function knc_keo_hub(string $title = 'Kiến thức kèo nhà cái'): string
{
    $pages = get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'post_name__in' => array_keys(KNC_KEO_PAGES), 'numberposts' => 10, 'no_found_rows' => true));
    if (!$pages) {
        return '';
    }
    $by = array();
    foreach ($pages as $p) {
        $by[$p->post_name] = $p;
    }
    $html = '';
    foreach (KNC_KEO_PAGES as $slug => [$label, $text, $mark]) {
        if (isset($by[$slug])) {
            $html .= '<a class="knc-hub-ticketbox" href="' . esc_url(get_permalink($by[$slug])) . '"><b class="knc-hub-check" aria-hidden="true">' . esc_html($mark) . '</b>'
                . '<span class="knc-hub-caption">' . esc_html($label) . '</span><span class="knc-hub-script">' . esc_html($text) . '</span></a>';
        }
    }
    return '<section class="knc-hub" aria-labelledby="knc-hub-h"><h2 id="knc-hub-h">' . esc_html($title) . '</h2><div class="knc-hub-mesh">' . $html . '</div></section>';
}

function knc_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('knc-notice ' . $class)) . '" aria-label="Lưu ý"><b class="knc-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'KEONHACAI'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

function knc_intro_faq(string $view): string
{
    $html = knc_intro($view);
    if ($html !== '' && function_exists('knc_post_faq') && ($faq = knc_post_faq($html))) {
        knc_jsonld(array('@type' => 'FAQPage', '@id' => (is_front_page() ? home_url('/') : knc_url($view)) . '#faq', 'mainEntity' => array_map(fn ($qa) => array(
            '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa[1]),
        ), $faq)));
    }
    return $html;
}

function knc_bookmakers(): array
{
    $out = array();
    foreach (preg_split('/\R/', (string) get_option('knc_bookmakers', '')) as $line) {
        $p = array_map('trim', explode('|', $line));
        if (($p[0] ?? '') !== '' && wp_http_validate_url($p[1] ?? '')) {
            $out[] = array('name' => $p[0], 'url' => $p[1], 'note' => $p[2] ?? '');
        }
    }
    return $out;
}

function knc_bookmaker_card(): string
{
    if (!$list = knc_bookmakers()) {
        return '';
    }
    $html = '<ul class="knc-bm">';
    foreach ($list as $b) {
        $html .= '<li><a href="' . esc_url($b['url']) . '" rel="sponsored nofollow noopener" target="_blank"><b>' . esc_html($b['name']) . '</b>'
            . ($b['note'] !== '' ? '<span>' . esc_html($b['note']) . '</span>' : '') . '</a></li>';
    }
    return knc_card('Nhà cái tham khảo', $html . '</ul><p class="knc-bm-remark">Liên kết tài trợ. 18+. Kiểm tra tính hợp pháp tại nơi bạn sinh sống trước khi truy cập.</p>');
}

add_filter('knc_admin_screens', fn ($screens) => $screens + array(
    'knc-bookmakers' => array('label' => 'Nhà cái', 'lead' => 'Danh sách liên kết tài trợ, không bắt buộc. Để trống thì khối này không hiển thị.', 'icon' => 'megaphone', 'order' => 20, 'render' => 'knc_bookmakers_screen'),
));

function knc_bookmakers_screen(): void
{
    knc_admin_card(
        'Danh sách',
        'Mỗi dòng: Tên | https://địa-chỉ | ghi chú ngắn. Liên kết được gắn nhãn tài trợ và 18+.',
        '<form method="post" action="options.php">' . knc_admin_capture(fn () => settings_fields('knc_bookmakers'))
            . '<textarea name="knc_bookmakers" rows="8" class="large-text code" aria-label="Danh sách nhà cái">' . esc_textarea((string) get_option('knc_bookmakers', '')) . '</textarea>'
            . get_submit_button('Lưu thay đổi') . '</form>'
    );
}

add_action('admin_init', function () {
    register_setting('knc_bookmakers', 'knc_bookmakers', array('type' => 'string', 'sanitize_callback' => 'sanitize_textarea_field', 'default' => ''));
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knc-keo', knc_asset_url('css/keo.css'), array('knc-app'), null);
    wp_enqueue_script('knc-keo', knc_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('knc-terminal')));

add_filter('the_content', function ($content) {
    if (!is_page('tran-dau') || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $feed = knc_match_feed('fixtures/' . knc_today('Ymd') . '.json');
    if (is_wp_error($feed)) {
        return $content;
    }
    $list = '<section class="knc-compartment knc-contestbox-dir" data-live-date="' . esc_attr(knc_today('Ymd')) . '" data-filterable>'
        . knc_filters(knc_count_states($feed['matches']))
        . '<div class="knc-compartment-content knc-batches">' . knc_match_groups(knc_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')) . '</div></section>';
    return $list . $content;
}, 20);

add_filter('the_content', function ($html) {
    return knc_post_is_main() && get_post_meta((int) get_the_ID(), '_knc_slot', true) !== '' ? $html . knc_notice() : $html;
}, 41);
