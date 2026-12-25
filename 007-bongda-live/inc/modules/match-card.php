<?php
defined('ABSPATH') || exit;

function bdlv_match_html(array $m, array $opts = array()): string
{
    $state = bdlv_state($m);
    $score = bdlv_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="bdlv-gamebox-squad bdlv-may-%s%s">%s<span class="bdlv-gamebox-fullname">%s</span></span>',
        $side,
        $win ? ' bdlv-may-win' : '',
        bdlv_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(bdlv_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="bdlv-gamebox bdlv-may-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="bdlv-gamebox-kickoff">%7$s<b class="bdlv-gamebox-situation" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="bdlv-gamebox-tally" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="bdlv-gamebox-extra" data-extra>%12$s</span>'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' bdlv-may-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(bdlv_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(bdlv_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="bdlv-gamebox-versus">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts']
    );
}
