<?php
defined('ABSPATH') || exit;

function bdbh_match_html(array $m, array $opts = array()): string
{
    $state = bdbh_state($m);
    $score = bdbh_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="bdbh-fixture-squad bdbh-can-%s%s">%s<span class="bdbh-fixture-moniker">%s</span></span>',
        $side,
        $win ? ' bdbh-can-win' : '',
        bdbh_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
        esc_html($t['name'])
    );
    $extra = array();
    if ($m['hth'] !== null && $m['code'] !== '1H' && in_array($state, array('live', 'done'), true)) {
        $extra[] = 'HT ' . $m['hth'] . '-' . $m['hta'];
    }
    if ($m['pnh'] !== null && $m['pna'] !== null) {
        $extra[] = 'Pen ' . $m['pnh'] . '-' . $m['pna'];
    }
    $tag = $m['detail'] ? 'a' : 'div';
    $href = $m['detail'] ? ' href="' . esc_url(bdbh_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="bdbh-fixture bdbh-can-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="bdbh-fixture-timing">%7$s<b class="bdbh-fixture-standing" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="bdbh-fixture-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="bdbh-fixture-extra" data-extra>%12$s</span>'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' bdbh-can-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(bdbh_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(bdbh_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="bdbh-fixture-opp">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts']
    );
}
