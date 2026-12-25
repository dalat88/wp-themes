<?php
defined('ABSPATH') || exit;

function knkq_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = knkq_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function knkq_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (knkq_keo_day($ymd)['groups'] as $g) {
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

function knkq_keo_rank(array $m): int
{
    return knkq_series_rank((int) $m['league_rec']['id']);
}

function knkq_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = knkq_keo_flat(knkq_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, knkq_keo_flat(knkq_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function knkq_keo_pick(int $limit = 12): array
{
    $rows = knkq_keo_next();
    usort($rows, fn ($a, $b) => array(knkq_keo_rank($a), $a['ts']) <=> array(knkq_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function knkq_keo_count(): array
{
    $day = knkq_keo_day(knkq_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function knkq_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('knkq-kb-v ' . $class . ($v === '—' ? ' knkq-by-void' : '') . ($dir ? ' knkq-by-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function knkq_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return knkq_keo_cell($val($v, 0), $val($o, 0)) . knkq_keo_cell($val($v, 1), $val($o, 1)) . knkq_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return knkq_keo_cell($val($v, 0), $val($o, 0), 'knkq-by-line')
        . knkq_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . knkq_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function knkq_keo_board(int $limit = 12): string
{
    $rows = knkq_keo_pick($limit);
    $head = '<header class="knkq-kb-capline"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(knkq_date_label(knkq_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="knkq-kb" aria-labelledby="keo-hot">' . $head . knkq_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
    );
    $html = '<section class="knkq-kb" aria-labelledby="keo-hot">' . $head . '<div class="knkq-kb-lattice" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="knkq-kb-tier knkq-by-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="knkq-kb-market knkq-by-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = knkq_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="knkq-kb-tier" role="row" href="' . esc_url(knkq_match_url($m)) . '">'
            . '<span class="knkq-kb-hourmark" role="cell"><b>' . esc_html(knkq_time((int) $m['ts'])) . (knkq_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(knkq_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knkq-kb-squads" role="cell"><span>' . knkq_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . knkq_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="knkq-kb-market" data-l="' . esc_attr($label) . '" role="cell">' . knkq_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="knkq-kb-base"><p class="knkq-kb-legend"><span class="knkq-by-up">▲ giá tăng</span><span class="knkq-by-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="knkq-control" href="' . esc_url(knkq_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function knkq_ticker(): string
{
    $rows = knkq_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : knkq_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'knkq-by-line');
        $cells .= '<a class="knkq-tick-cell" href="' . esc_url(knkq_match_url($m)) . '"><time>' . esc_html(knkq_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="knkq-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="knkq-tick-labeltag" href="' . esc_url(knkq_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="knkq-tick-view"><div class="knkq-tick-track">' . $cells . '<span class="knkq-tick-passage" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function knkq_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('knkq-notice ' . $class)) . '" aria-label="Lưu ý"><b class="knkq-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'Kèo Nhà Cái Kết Quả'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knkq-keo', knkq_asset_url('css/keo.css'), array('knkq-app'), null);
    wp_enqueue_script('knkq-keo', knkq_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('knkq-terminal')));

