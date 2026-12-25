<?php
defined('ABSPATH') || exit;

function tlk_ledger_cells(array $m, string $mk): array
{
    $c = tlk_mk_cells($m, $mk);
    if (!$c) {
        return array('—', '', '');
    }
    if (str_ends_with($mk, 'mw')) {
        return array($c[0], $c[2], $c[1]);
    }
    $line = (float) $m['odds'][$mk][0];
    $was = $m['open'][$mk][0] ?? null;
    $name = '<b class="tlk-lg-linebit"' . (is_numeric($was) && (float) $was !== $line ? ' title="Mở cửa: ' . esc_attr((string) (float) $was) . '"' : '') . '>' . esc_html((string) abs($line)) . '</b>';
    if (str_ends_with($mk, 'ou')) {
        return array($name . $c[1], '<small class="tlk-lg-linebit">xỉu</small>' . $c[2], '');
    }
    return $line > 0 ? array('<b class="tlk-lg-linebit"></b>' . $c[1], $name . $c[2], '') : array($name . $c[1], '<b class="tlk-lg-linebit"></b>' . $c[2], '');
}

function tlk_ledger_rows(array $m): string
{
    $cols = array_map(fn ($mk) => tlk_ledger_cells($m, $mk), array('ah', 'ou', 'mw', 'h1_ah', 'h1_ou', 'h1_mw'));
    $team = fn (array $t) => '<a href="' . esc_url(tlk_match_url($m)) . '">' . tlk_img('teams', $t['logo'], 'Logo ' . $t['name'], 16) . '<b>' . esc_html($t['name']) . '</b></a>';
    $html = '';
    foreach (array($team($m['home']), $team($m['away']), '<em>Hòa</em>') as $i => $name) {
        $html .= '<tr' . ($i ? '' : ' class="tlk-lg-firstone"') . '>' . ($i ? '' : '<td class="tlk-figures-time" rowspan="3">' . tlk_mk_when($m) . '</td>') . '<td class="tlk-lg-crew">' . $name . '</td>'
            . implode('', array_map(fn ($c, $k) => '<td class="tlk-lg-c' . ($k === 3 ? ' tlk-be-half' : '') . '">' . $c[$i] . '</td>', $cols, array_keys($cols))) . '</tr>';
    }
    return $html;
}

function tlk_ledger_head(): string
{
    $names = '<th>Chấp</th><th>Tài xỉu</th><th>1X2</th>';
    return tlk_mk_table(array(), '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu</th><th colspan="3">Cả trận</th><th class="tlk-be-half" colspan="3">Hiệp 1</th></tr><tr>' . $names . str_replace('<th>Chấp', '<th class="tlk-be-half">Chấp', $names) . '</tr>', 'tlk_ledger_rows', 'tlk-be-ledger', 8);
}

function tlk_ledger_group(array $g): string
{
    return tlk_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'tlk_ledger_rows', 'tlk-be-ledger', 8);
}

add_filter('tlk_odds_board', fn ($html, string $date, bool $rest): string => tlk_mk_board($date, $rest, 'tlk_ledger_group', tlk_ledger_head()), 10, 3);
