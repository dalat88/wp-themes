<?php
defined('ABSPATH') || exit;

const GOTV_ODDS_VIEWS = array('home', 'live', 'fixtures');

function gotv_fx_prices(array $m): ?array
{
    static $days = array();
    $ymd = gotv_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= gotv_today('Ymd', GOTV_ODDS_FROM) && $ymd <= gotv_today('Ymd', GOTV_ODDS_TO);
        $odds = $in_range ? gotv_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function gotv_fx_odds(array $m): string
{
    $p = gotv_fx_prices($m);
    return $p === null ? '' : gotv_odds_market('1X2', $p['odds']['mw'], $p['open']['mw'], false)
        . gotv_odds_market('Châu Á', $p['odds']['ah'], $p['open']['ah'], true)
        . gotv_odds_market('Tài xỉu', $p['odds']['ou'], $p['open']['ou'], true);
}

add_filter('gotv_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', GOTV_ODDS_VIEWS, true) || !array_filter($matches, 'gotv_fx_prices')) {
        return $html;
    }
    return $html . '<span class="gotv-blocktop-oddset" aria-hidden="true"><i>1</i><i>X</i><i>2</i><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i></span>';
}, 10, 3);

function gotv_match_html(array $m, array $opts = array()): string
{
    $state = gotv_state($m);
    $score = gotv_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="gotv-duelrow-club gotv-as-%s%s">%s<span class="gotv-duelrow-naming">%s</span></span>',
        $side,
        $win ? ' gotv-as-win' : '',
        gotv_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(gotv_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="gotv-duelrow gotv-as-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="gotv-duelrow-hourmark">%7$s<b class="gotv-duelrow-situation" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="gotv-duelrow-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="gotv-duelrow-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' gotv-as-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(gotv_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(gotv_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="gotv-duelrow-versus">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', GOTV_ODDS_VIEWS, true) ? gotv_fx_odds($m) : ''
    );
}
