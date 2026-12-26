<?php
defined('ABSPATH') || exit;

// The first board shows the next 24 hours. Other days stay available on demand.
add_filter('nwg_api_page_feeds', static function (array $feeds, string $page): array {
    if ($page !== '') {
        return $feeds;
    }
    return array_values(array_diff($feeds, [
        'odds/' . nwg_today('Ymd', -1) . '.json',
        'odds/' . nwg_today('Ymd', 2) . '.json',
    ]));
}, 20, 2);

add_filter('nwg_fx_tail', function (string $html, array $m): string {
    $ctx = nwg_ctx();
    if ($ctx['view'] !== 'home') {
        return $html;
    }
    $league = $ctx['data']['leagues'][$m['league']] ?? nwg_league_record(array('id' => $m['league']));
    return $html . '<span class="nwg-matchrow-division" style="--nwg-h:' . ($m['league'] * 47 % 360) . '" title="' . esc_attr($league['name']) . '">' . esc_html($league['short']) . '</span>';
}, 10, 2);

function nwg_clock_list(array $matches): string
{
    $slots = array('live' => array('Đang đá' => array()), 'next' => array(), 'done' => array());
    usort($matches, fn ($a, $b) => array($a['ts'], nwg_mk_rank($a), $a['id']) <=> array($b['ts'], nwg_mk_rank($b), $b['id']));
    foreach ($matches as $m) {
        $state = nwg_state($m);
        if (in_array($state, array('live', 'ht'), true)) {
            $slots['live']['Đang đá'][] = $m;
        } elseif ($state === 'ns') {
            $slots['next'][nwg_time($m['ts'], 'H') . ':00'][] = $m;
        } else {
            $slots['done'][nwg_time($m['ts'], 'H') . ':00, đã đá'][] = $m;
        }
    }
    usort($slots['live']['Đang đá'], fn ($a, $b) => array(nwg_mk_rank($a), $a['ts']) <=> array(nwg_mk_rank($b), $b['ts']));
    $slots['live'] = array_filter($slots['live']);
    $columns = '<span class="nwg-blocktop-ratesbox" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
    $chunks = array();
    foreach (array_merge($slots['live'], $slots['next'], array_reverse($slots['done'])) as $label => $rows) {
        $chunks[] = array(
            '<section class="nwg-batch nwg-be-hour" data-group><header class="nwg-hour"><h3>' . esc_html($label) . '</h3>' . nwg_group_count(count($rows)) . $columns . '</header>'
            . '<div class="nwg-batch-lineup">' . implode('', array_map(fn ($m) => nwg_match_html($m, array('view' => 'home')), $rows)) . '</div></section>',
            count($rows),
        );
    }
    return $chunks ? preg_replace('~(</b> trận) · \d+ giải~', '$1', nwg_list_more($chunks)) : nwg_empty('Hôm nay chưa có trận đấu nào.');
}

add_filter('nwg_odds_board', function ($html, string $date, bool $rest): string {
    $markets = array('ah', 'ou', 'mw', 'h1_ah', 'h1_ou');
    $row = fn (array $m) => '<tr><td class="nwg-rates-time">' . nwg_mk_when($m) . '</td><td class="nwg-rates-match">' . nwg_mk_teams($m) . '</td>' . implode('', array_map(fn ($mk) => nwg_mk_tds($m, $mk), $markets)) . '</tr>';
    $head = nwg_mk_table(array(), nwg_mk_head(array('Giờ', 'Trận đấu'), $markets), $row, 'nwg-be-head', 17);
    return nwg_mk_board($date, $rest, fn (array $g) => nwg_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', $row, '', 17), $head);
}, 10, 3);
