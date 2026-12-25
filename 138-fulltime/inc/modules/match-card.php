<?php
defined('ABSPATH') || exit;

function ft_match_html(array $m, array $opts = array()): string
{
    $state = ft_state($m);
    $score = ft_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="ft-contest-eleven ft-may-%s%s">%s<span class="ft-contest-nametext">%s</span></span>',
        $side,
        $win ? ' ft-may-win' : '',
        ft_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(ft_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="ft-contest ft-may-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="ft-contest-moment">%7$s<b class="ft-contest-phase" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="ft-contest-tally" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="ft-contest-extra" data-extra>%12$s</span>'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' ft-may-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(ft_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(ft_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="ft-contest-opp">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts']
    );
}
