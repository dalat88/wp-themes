<?php
defined('ABSPATH') || exit;

function knts_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = knts_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function knts_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (knts_keo_day($ymd)['groups'] as $g) {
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

function knts_keo_rank(array $m): int
{
    return knts_series_rank((int) $m['league_rec']['id']);
}

function knts_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = knts_keo_flat(knts_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, knts_keo_flat(knts_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function knts_keo_pick(int $limit = 12): array
{
    $rows = knts_keo_next();
    usort($rows, fn ($a, $b) => array(knts_keo_rank($a), $a['ts']) <=> array(knts_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function knts_keo_count(): array
{
    $day = knts_keo_day(knts_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function knts_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('knts-kb-v ' . $class . ($v === '—' ? ' knts-at-void' : '') . ($dir ? ' knts-at-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function knts_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return knts_keo_cell($val($v, 0), $val($o, 0)) . knts_keo_cell($val($v, 1), $val($o, 1)) . knts_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return knts_keo_cell($val($v, 0), $val($o, 0), 'knts-at-line')
        . knts_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . knts_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function knts_keo_board(int $limit = 12): string
{
    $rows = knts_keo_pick($limit);
    $head = '<header class="knts-kb-toprow"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(knts_date_label(knts_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="knts-kb" aria-labelledby="keo-hot">' . $head . knts_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
    );
    $html = '<section class="knts-kb" aria-labelledby="keo-hot">' . $head . '<div class="knts-kb-mesh" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="knts-kb-listrow knts-at-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="knts-kb-tariff knts-at-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = knts_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="knts-kb-listrow" role="row" href="' . esc_url(knts_match_url($m)) . '">'
            . '<span class="knts-kb-when" role="cell"><b>' . esc_html(knts_time((int) $m['ts'])) . (knts_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(knts_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knts-kb-pairs" role="cell"><span>' . knts_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . knts_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="knts-kb-tariff" data-l="' . esc_attr($label) . '" role="cell">' . knts_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="knts-kb-tailend"><p class="knts-kb-legend"><span class="knts-at-up">▲ giá tăng</span><span class="knts-at-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="knts-control" href="' . esc_url(knts_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function knts_ticker(): string
{
    $rows = knts_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : knts_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'knts-at-line');
        $cells .= '<a class="knts-tick-cell" href="' . esc_url(knts_match_url($m)) . '"><time>' . esc_html(knts_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="knts-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="knts-tick-labeltag" href="' . esc_url(knts_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="knts-tick-view"><div class="knts-tick-track">' . $cells . '<span class="knts-tick-wording" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function knts_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('knts-notice ' . $class)) . '" aria-label="Lưu ý"><b class="knts-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'Kèo Nhà Cái 360'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knts-keo', knts_asset_url('css/keo.css'), array('knts-app'), null);
    wp_enqueue_script('knts-keo', knts_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('knts-terminal')));

