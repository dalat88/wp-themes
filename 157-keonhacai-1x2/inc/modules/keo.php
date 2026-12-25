<?php
defined('ABSPATH') || exit;

function knmw_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = knmw_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function knmw_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (knmw_keo_day($ymd)['groups'] as $g) {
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

function knmw_keo_rank(array $m): int
{
    return knmw_series_rank((int) $m['league_rec']['id']);
}

function knmw_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = knmw_keo_flat(knmw_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, knmw_keo_flat(knmw_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function knmw_keo_pick(int $limit = 12): array
{
    $rows = knmw_keo_next();
    usort($rows, fn ($a, $b) => array(knmw_keo_rank($a), $a['ts']) <=> array(knmw_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function knmw_keo_count(): array
{
    $day = knmw_keo_day(knmw_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function knmw_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('knmw-kb-v ' . $class . ($v === '—' ? ' knmw-so-void' : '') . ($dir ? ' knmw-so-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function knmw_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return knmw_keo_cell($val($v, 0), $val($o, 0)) . knmw_keo_cell($val($v, 1), $val($o, 1)) . knmw_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return knmw_keo_cell($val($v, 0), $val($o, 0), 'knmw-so-line')
        . knmw_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . knmw_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function knmw_keo_board(int $limit = 12): string
{
    $rows = knmw_keo_pick($limit);
    $head = '<header class="knmw-kb-titlebar"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(knmw_date_label(knmw_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="knmw-kb" aria-labelledby="keo-hot">' . $head . knmw_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
    );
    $html = '<section class="knmw-kb" aria-labelledby="keo-hot">' . $head . '<div class="knmw-kb-layout" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="knmw-kb-strand knmw-so-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="knmw-kb-valuations knmw-so-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = knmw_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="knmw-kb-strand" role="row" href="' . esc_url(knmw_match_url($m)) . '">'
            . '<span class="knmw-kb-moment" role="cell"><b>' . esc_html(knmw_time((int) $m['ts'])) . (knmw_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(knmw_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knmw-kb-sides" role="cell"><span>' . knmw_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . knmw_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="knmw-kb-valuations" data-l="' . esc_attr($label) . '" role="cell">' . knmw_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="knmw-kb-ending"><p class="knmw-kb-legend"><span class="knmw-so-up">▲ giá tăng</span><span class="knmw-so-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="knmw-control" href="' . esc_url(knmw_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function knmw_ticker(): string
{
    $rows = knmw_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : knmw_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'knmw-so-line');
        $cells .= '<a class="knmw-tick-cell" href="' . esc_url(knmw_match_url($m)) . '"><time>' . esc_html(knmw_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="knmw-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="knmw-tick-pilltag" href="' . esc_url(knmw_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="knmw-tick-view"><div class="knmw-tick-track">' . $cells . '<span class="knmw-tick-prose" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function knmw_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('knmw-notice ' . $class)) . '" aria-label="Lưu ý"><b class="knmw-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'Kèo Nhà Cái 1X2'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knmw-keo', knmw_asset_url('css/keo.css'), array('knmw-app'), null);
    wp_enqueue_script('knmw-keo', knmw_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('knmw-terminal')));

