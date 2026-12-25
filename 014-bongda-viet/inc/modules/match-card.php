<?php
defined('ABSPATH') || exit;

function bdvn_match_html(array $m, array $opts = array()): string
{
    $state = bdvn_state($m);
    $score = bdvn_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="bdvn-encounter-eleven bdvn-has-%s%s">%s<span class="bdvn-encounter-called">%s</span></span>',
        $side,
        $win ? ' bdvn-has-win' : '',
        bdvn_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(bdvn_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="bdvn-encounter bdvn-has-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="bdvn-encounter-kickoff">%7$s<b class="bdvn-encounter-phase" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="bdvn-encounter-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="bdvn-encounter-extra" data-extra>%12$s</span>'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' bdvn-has-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(bdvn_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(bdvn_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="bdvn-encounter-contra">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts']
    );
}
