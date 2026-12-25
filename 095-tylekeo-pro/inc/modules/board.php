<?php
defined('ABSPATH') || exit;

const TLP_SHEET = array('ah', 'ou', 'mw', 'h1_ah', 'h1_ou', 'h1_mw');

function tlp_open_tds(array $m, string $mk): string
{
    $open = array_values((array) ($m['open'][$mk] ?? array()));
    $n = count(TLP_MK_MARKETS[$mk][1]) + (int) TLP_MK_MARKETS[$mk][2];
    $html = '';
    for ($i = 0; $i < $n; $i++) {
        $html .= '<td' . ($i ? '' : ' class="tlp-bazaar-first"') . '>' . (is_numeric($open[$i] ?? null) ? esc_html((string) (float) $open[$i]) : '') . '</td>';
    }
    return $html;
}

function tlp_sheet_row(array $m): string
{
    return '<tr class="tlp-tier-shown"><td class="tlp-bazaar-time" rowspan="2">' . tlp_mk_when($m) . '</td><td class="tlp-bazaar-match" rowspan="2">' . tlp_mk_teams($m) . '</td><th scope="row">Mở</th>'
        . implode('', array_map(fn ($mk) => tlp_open_tds($m, $mk), TLP_SHEET)) . '</tr>'
        . '<tr class="tlp-tier-now"><th scope="row">Nay</th>' . implode('', array_map(fn ($mk) => tlp_mk_tds($m, $mk), TLP_SHEET)) . '</tr>';
}

function tlp_sheet_head(): string
{
    $rows = tlp_mk_head(array('Giờ', 'Trận đấu', 'Giá'), TLP_SHEET);
    return '<tr><th colspan="3"></th><th class="tlp-bazaar-first" colspan="9">Cả trận</th><th class="tlp-bazaar-first" colspan="9">Hiệp 1</th></tr>' . str_replace(' hiệp 1</th>', '</th>', $rows);
}

add_filter('tlp_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => tlp_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'tlp_sheet_row', 'tlp-sheet', 21);
    return tlp_mk_board($date, $rest, $group, tlp_mk_table(array(), tlp_sheet_head(), 'tlp_sheet_row', 'tlp-sheet tlp-so-head', 21));
}, 10, 3);

function tlp_status_line(array $rows): string
{
    $margins = array_map(fn ($s) => $s['margin'], tlp_mk_sources($rows));
    $cells = array(
        'Trận' => (string) count($rows),
        'Giải' => (string) count(array_unique(array_column($rows, 'league'))),
        'Đổi giá' => (string) count(tlp_mk_moves($rows)),
        'Đổi mức' => (string) count(tlp_mk_line_moves($rows)),
        'Biên 1X2 trung bình' => $margins ? number_format(array_sum($margins) / count($margins), 1, ',', '') . '%' : '—',
    );
    $html = '';
    foreach ($cells as $label => $value) {
        $html .= '<div><dt>' . esc_html($label) . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<dl class="tlp-stage">' . $html . '</dl>';
}
