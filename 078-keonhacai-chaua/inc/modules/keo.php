<?php
defined('ABSPATH') || exit;

function knah_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = knah_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function knah_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (knah_keo_day($ymd)['groups'] as $g) {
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

function knah_keo_rank(array $m): int
{
    return knah_series_rank((int) $m['league_rec']['id']);
}

function knah_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = knah_keo_flat(knah_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, knah_keo_flat(knah_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function knah_keo_pick(int $limit = 12): array
{
    $rows = knah_keo_next();
    usort($rows, fn ($a, $b) => array(knah_keo_rank($a), $a['ts']) <=> array(knah_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function knah_keo_count(): array
{
    $day = knah_keo_day(knah_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function knah_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('knah-kb-v ' . $class . ($v === '—' ? ' knah-st-void' : '') . ($dir ? ' knah-st-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function knah_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return knah_keo_cell($val($v, 0), $val($o, 0)) . knah_keo_cell($val($v, 1), $val($o, 1)) . knah_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return knah_keo_cell($val($v, 0), $val($o, 0), 'knah-st-line')
        . knah_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . knah_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function knah_keo_board(int $limit = 12): string
{
    $rows = knah_keo_pick($limit);
    $head = '<header class="knah-kb-frontline"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(knah_date_label(knah_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="knah-kb" aria-labelledby="keo-hot">' . $head . knah_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
    );
    $html = '<section class="knah-kb" aria-labelledby="keo-hot">' . $head . '<div class="knah-kb-matrix" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="knah-kb-rowline knah-st-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="knah-kb-pricing knah-st-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = knah_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="knah-kb-rowline" role="row" href="' . esc_url(knah_match_url($m)) . '">'
            . '<span class="knah-kb-moment" role="cell"><b>' . esc_html(knah_time((int) $m['ts'])) . (knah_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(knah_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knah-kb-rivals" role="cell"><span>' . knah_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . knah_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="knah-kb-pricing" data-l="' . esc_attr($label) . '" role="cell">' . knah_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="knah-kb-ending"><p class="knah-kb-legend"><span class="knah-st-up">▲ giá tăng</span><span class="knah-st-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="knah-control" href="' . esc_url(knah_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function knah_ticker(): string
{
    $rows = knah_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : knah_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'knah-st-line');
        $cells .= '<a class="knah-tick-cell" href="' . esc_url(knah_match_url($m)) . '"><time>' . esc_html(knah_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="knah-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="knah-tick-labeltag" href="' . esc_url(knah_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="knah-tick-view"><div class="knah-tick-track">' . $cells . '<span class="knah-tick-wording" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function knah_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('knah-notice ' . $class)) . '" aria-label="Lưu ý"><b class="knah-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'Kèo Nhà Cái Châu Á'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('knah-keo', knah_asset_url('css/keo.css'), array('knah-app'), null);
    wp_enqueue_script('knah-keo', knah_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('knah-terminal')));

