<?php
defined('ABSPATH') || exit;

function kngd_keo_day(string $ymd): array
{
    static $memo = array();
    if (!isset($memo[$ymd])) {
        $odds = kngd_odds($ymd);
        $memo[$ymd] = is_wp_error($odds) ? array('groups' => array(), 'total' => 0) : $odds;
    }
    return $memo[$ymd];
}

function kngd_keo_flat(string $ymd, bool $upcoming = true): array
{
    $now = time() - 15 * MINUTE_IN_SECONDS;
    $rows = array();
    foreach (kngd_keo_day($ymd)['groups'] as $g) {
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

function kngd_keo_rank(array $m): int
{
    return kngd_series_rank((int) $m['league_rec']['id']);
}

function kngd_keo_next(int $hours = 24): array
{
    $until = time() + $hours * HOUR_IN_SECONDS;
    $rows = kngd_keo_flat(kngd_today('Ymd'));
    for ($d = 1; $d <= (int) ceil($hours / 24); $d++) {
        $rows = array_merge($rows, kngd_keo_flat(kngd_today('Ymd', $d)));
    }
    return array_values(array_filter($rows, fn ($m) => (int) $m['ts'] <= $until));
}

function kngd_keo_pick(int $limit = 12): array
{
    $rows = kngd_keo_next();
    usort($rows, fn ($a, $b) => array(kngd_keo_rank($a), $a['ts']) <=> array(kngd_keo_rank($b), $b['ts']));
    return array_slice($rows, 0, $limit);
}

function kngd_keo_count(): array
{
    $day = kngd_keo_day(kngd_today('Ymd'));
    return array((int) $day['total'], count($day['groups']));
}

function kngd_keo_cell(?string $value, ?string $open, string $class = ''): string
{
    $v = $value === null || $value === '' ? '—' : $value;
    $dir = '';
    if ($value !== null && $value !== '' && $open !== null && $open !== '' && (float) $value !== (float) $open) {
        $dir = (float) $value > (float) $open ? 'up' : 'down';
    }
    return '<span class="' . esc_attr(trim('kngd-kb-v ' . $class . ($v === '—' ? ' kngd-so-void' : '') . ($dir ? ' kngd-so-' . $dir : ''))) . '"' . ($dir ? ' title="Giá đầu: ' . esc_attr((string) $open) . '"' : '') . '>'
        . esc_html($v) . ($dir ? '<i aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function kngd_keo_market(array $m, string $mk): string
{
    $v = (array) ($m['odds'][$mk] ?? array());
    $o = (array) ($m['open'][$mk] ?? array());
    $val = fn ($a, $i) => isset($a[$i]) && $a[$i] !== '' ? (string) $a[$i] : null;
    if ($mk === 'mw') {
        return kngd_keo_cell($val($v, 0), $val($o, 0)) . kngd_keo_cell($val($v, 1), $val($o, 1)) . kngd_keo_cell($val($v, 2), $val($o, 2));
    }
    $moved = $val($v, 0) !== null && $val($o, 0) !== null && (float) $v[0] !== (float) $o[0];
    return kngd_keo_cell($val($v, 0), $val($o, 0), 'kngd-so-line')
        . kngd_keo_cell($val($v, 1), $moved ? null : $val($o, 1))
        . kngd_keo_cell($val($v, 2), $moved ? null : $val($o, 2));
}

function kngd_keo_board(int $limit = 12): string
{
    $rows = kngd_keo_pick($limit);
    $head = '<header class="kngd-kb-lintel"><div><h2 id="keo-hot">Kèo hot hôm nay</h2><p>' . esc_html(kngd_date_label(kngd_today())) . ' · các trận trong 24 giờ tới</p></div></header>';
    if (!$rows) {
        return '<section class="kngd-kb" aria-labelledby="keo-hot">' . $head . kngd_empty('Chưa có tỷ lệ kèo cho các trận trong 24 giờ tới. Xem lịch thi đấu những ngày tới trên bảng tỷ lệ kèo.') . '</section>';
    }
    $cols = array(
        'ah' => array('Châu Á', array('Kèo', 'Chủ', 'Khách')),
        'ou' => array('Tài xỉu', array('Kèo', 'Tài', 'Xỉu')),
        'mw' => array('1X2', array('1', 'X', '2')),
    );
    $html = '<section class="kngd-kb" aria-labelledby="keo-hot">' . $head . '<div class="kngd-kb-gridbox" role="table" aria-label="Kèo hot hôm nay">'
        . '<div class="kngd-kb-strand kngd-so-head" role="row"><span role="columnheader">Giờ</span><span role="columnheader">Trận đấu</span>';
    foreach ($cols as [$label, $subs]) {
        $html .= '<span class="kngd-kb-trading kngd-so-head" role="columnheader"><b>' . esc_html($label) . '</b>' . implode('', array_map(fn ($l) => '<i>' . esc_html($l) . '</i>', $subs)) . '</span>';
    }
    $html .= '</div>';
    $today = kngd_today('Ymd');
    foreach ($rows as $m) {
        $html .= '<a class="kngd-kb-strand" role="row" href="' . esc_url(kngd_match_url($m)) . '">'
            . '<span class="kngd-kb-moment" role="cell"><b>' . esc_html(kngd_time((int) $m['ts'])) . (kngd_time((int) $m['ts'], 'Ymd') === $today ? '' : ' <i>' . esc_html(kngd_time((int) $m['ts'], 'd/m')) . '</i>') . '</b><small>' . esc_html(str_replace(' châu Âu', '', $m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="kngd-kb-rivals" role="cell"><span>' . kngd_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 18) . esc_html($m['home']['name']) . '</span>'
            . '<span>' . kngd_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 18) . esc_html($m['away']['name']) . '</span></span>';
        foreach ($cols as $mk => [$label]) {
            $html .= '<span class="kngd-kb-trading" data-l="' . esc_attr($label) . '" role="cell">' . kngd_keo_market($m, $mk) . '</span>';
        }
        $html .= '</a>';
    }
    return $html . '</div><footer class="kngd-kb-floor"><p class="kngd-kb-legend"><span class="kngd-so-up">▲ giá tăng</span><span class="kngd-so-down">▼ giá giảm</span> so với giá đầu tiên ghi nhận · Kèo châu Á: số âm là đội chủ chấp · Châu Á và Tài xỉu là mức kèo chung của thị trường.</p>'
        . '<a class="kngd-button" href="' . esc_url(kngd_url('odds')) . '">Bảng kèo đầy đủ 7 ngày <span aria-hidden="true">→</span></a></footer></section>';
}

function kngd_ticker(): string
{
    $rows = kngd_keo_pick(14);
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $cells = '';
    foreach ($rows as $m) {
        $line = fn (string $mk) => ($m['odds'][$mk][0] ?? '') === '' ? '' : kngd_keo_cell((string) $m['odds'][$mk][0], (string) ($m['open'][$mk][0] ?? ''), 'kngd-so-line');
        $cells .= '<a class="kngd-tick-cell" href="' . esc_url(kngd_match_url($m)) . '"><time>' . esc_html(kngd_time((int) $m['ts'])) . '</time>'
            . '<span>' . esc_html($m['home']['name'] . ' – ' . $m['away']['name']) . '</span>'
            . $line('ah') . $line('ou') . '</a>';
    }
    return '<div class="kngd-tick" role="region" aria-label="Kèo sắp diễn ra"><a class="kngd-tick-pilltag" href="' . esc_url(kngd_url('odds')) . '">Kèo sắp đá</a>'
        . '<div class="kngd-tick-view"><div class="kngd-tick-track">' . $cells . '<span class="kngd-tick-content" aria-hidden="true">' . str_replace('<a ', '<a tabindex="-1" ', $cells) . '</span></div></div></div>';
}

function kngd_notice(string $class = ''): string
{
    $page = get_page_by_path('choi-co-trach-nhiem');
    $more = $page && $page->post_status === 'publish' ? ' <a href="' . esc_url(get_permalink($page)) . '">Chơi có trách nhiệm</a>' : '';
    return '<aside class="' . esc_attr(trim('kngd-notice ' . $class)) . '" aria-label="Lưu ý"><b class="kngd-age">18+</b><p>Tỷ lệ kèo và nhận định trên ' . 'Kèo Nhà Cái Giải Đấu'
        . ' chỉ mang tính tham khảo, không khuyến khích cá cược. Hãy tuân thủ pháp luật nơi bạn sinh sống.' . $more . '</p></aside>';
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('kngd-keo', kngd_asset_url('css/keo.css'), array('kngd-app'), null);
    wp_enqueue_script('kngd-keo', kngd_asset_url('js/keo.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 21);

add_filter('body_class', fn ($classes) => array_merge($classes, array('kngd-terminal')));

