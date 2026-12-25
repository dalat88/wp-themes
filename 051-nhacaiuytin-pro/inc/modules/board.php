<?php
defined('ABSPATH') || exit;

function ncp_best_prices(array $m): array
{
    $mw = array_filter(array_map(fn ($s) => $s['mw'][0] ?? array(), $m['src']));
    if (count($mw) < 2) {
        return array();
    }
    return array_map(function (int $i) use ($mw): array {
        $col = array_map(fn ($p) => (float) $p[$i], $mw);
        $top = max($col);
        return array($top, (string) array_search($top, $col, true));
    }, array(0, 1, 2));
}

function ncp_desk_row(array $m): string
{
    $best = ncp_best_prices($m);
    $cells = $best
        ? implode('', array_map(fn ($b, $i) => '<td' . ($i ? '' : ' class="ncp-pricing-first"') . '>' . ncp_odd((string) $b[0], null) . '<small>' . esc_html($b[1]) . '</small></td>', $best, array_keys($best)))
            . '<td class="ncp-pricing-margin">' . esc_html(number_format(ncp_mk_margin(array_column($best, 0)), 1, ',', '')) . '%</td>'
        : ncp_mk_tds($m, 'mw') . '<td class="ncp-pricing-none">—</td>';
    return '<tr><td class="ncp-pricing-time">' . ncp_mk_when($m) . '</td><td class="ncp-pricing-match">' . ncp_mk_teams($m) . '</td><td>' . count($m['src']) . '</td>' . $cells . ncp_mk_tds($m, 'ah') . ncp_mk_tds($m, 'ou') . '</tr>';
}

function ncp_desk_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu</th><th rowspan="2">Nguồn</th><th class="ncp-pricing-first" colspan="4">Giá 1X2 cao nhất</th><th class="ncp-pricing-first" colspan="3">Chấp</th><th class="ncp-pricing-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="ncp-pricing-first">1</th><th>X</th><th>2</th><th>Biên</th><th class="ncp-pricing-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="ncp-pricing-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('ncp_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => ncp_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'ncp_desk_row', '', 13);
    return ncp_mk_board($date, $rest, $group, ncp_mk_table(array(), ncp_desk_head(), 'ncp_desk_row', 'ncp-has-head', 13));
}, 10, 3);

function ncp_desk_figures(array $rows, array $moves): array
{
    $sources = ncp_mk_sources($rows);
    $n = array_sum(array_column($sources, 'n'));
    $mean = $n ? array_sum(array_map(fn ($s) => $s['margin'] * $s['n'], $sources)) / $n : 0;
    $best = array_filter(array_map(fn ($m) => array_column(ncp_best_prices($m), 0), $rows));
    $tight = $best ? array_sum(array_map('ncp_mk_margin', $best)) / count($best) : 0;
    $pct = fn (float $v) => number_format($v, 1, ',', '') . '%';
    return array(
        array((string) count($rows), 'trận có giá trong 48 giờ tới', 'odds'),
        array($n ? $pct($mean) : '—', 'biên 1X2 trung bình mỗi nguồn', 'compare'),
        array($best ? $pct($tight) : '—', 'biên khi chỉ lấy giá cao nhất', 'compare'),
        array((string) count(array_filter($moves, fn ($x) => abs($x[5]) >= 5)), 'trận có giá đổi từ 5% trở lên', 'moves'),
        array((string) count(ncp_mk_inplay()), 'trận đang đá có tỷ lệ', 'inplay'),
    );
}

function ncp_source_bars(array $sources): string
{
    $max = max(array_column($sources, 'margin') ?: array(1));
    $html = '';
    foreach ($sources as $book => $s) {
        $html .= '<tr><th scope="row">' . esc_html((string) $book) . '<small>' . (int) $s['n'] . ' trận</small></th>'
            . '<td><span class="ncp-meter" style="--ncp-v:' . round($s['margin'] / $max * 100) . '%"></span><b>' . esc_html(number_format($s['margin'], 1, ',', '')) . '%</b></td>'
            . '<td><span class="ncp-meter ncp-has-share" style="--ncp-v:' . round($s['best']) . '%"></span><b>' . (int) round($s['best']) . '%</b></td></tr>';
    }
    return '<table class="ncp-meters"><thead><tr><th>Nguồn</th><th>Biên 1X2, càng ngắn càng sát giá</th><th>Tỷ lệ cửa có giá cao nhất</th></tr></thead><tbody>' . $html . '</tbody></table>';
}
