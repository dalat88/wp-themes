<?php
defined('ABSPATH') || exit;

function bzsa_match_html(array $m, array $opts = array()): string
{
    $state = bzsa_state($m);
    $score = bzsa_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="bzsa-tiebox-contender bzsa-st-%s%s">%s<span class="bzsa-tiebox-fullname">%s</span></span>',
        $side,
        $win ? ' bzsa-st-win' : '',
        bzsa_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(bzsa_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="bzsa-tiebox bzsa-st-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="bzsa-tiebox-when">%7$s<b class="bzsa-tiebox-stage" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="bzsa-tiebox-goals" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="bzsa-tiebox-extra" data-extra>%12$s</span>'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' bzsa-st-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(bzsa_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(bzsa_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="bzsa-tiebox-contra">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts']
    );
}
