<?php
defined('ABSPATH') || exit;

add_filter('bdvn_side_leagues', fn (array $leagues): array => array(340 => $leagues[340]) + $leagues);

function bdvn_viet_rounds(): string
{
    $season = bdvn_season(340);
    if (is_wp_error($season)) {
        return '';
    }
    $today = bdvn_today('Ymd');
    $other = array_filter($season['fixtures'], fn ($m) => bdvn_time($m['ts'], 'Ymd') !== $today);
    $next = array_slice(array_values(array_filter($other, fn ($m) => bdvn_state($m) === 'ns' && $m['ts'] > time())), 0, 4);
    $done = array_slice(array_reverse(array_values(array_filter($other, fn ($m) => bdvn_state($m) === 'done'))), 0, 4);
    $url = fn (string $tab): string => bdvn_league_url($season['league'], $tab);
    return '<div class="bdvn-viet-rounds">'
        . ($next ? bdvn_card('V-League sắp đá', bdvn_match_list($next, ''), $url('lich-thi-dau')) : '')
        . ($done ? bdvn_card('V-League vừa đá', bdvn_match_list($done, ''), $url('ket-qua')) : '')
        . '</div>';
}
