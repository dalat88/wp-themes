<?php
defined('ABSPATH') || exit;

const GOSC_ODDS_VIEWS = array('home', 'live', 'fixtures');

function gosc_fx_prices(array $m): ?array
{
    static $days = array();
    $ymd = gosc_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= gosc_today('Ymd', GOSC_ODDS_FROM) && $ymd <= gosc_today('Ymd', GOSC_ODDS_TO);
        $odds = $in_range ? gosc_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function gosc_fx_odds(array $m): string
{
    $p = gosc_fx_prices($m);
    return $p === null ? '' : gosc_odds_market('1X2', $p['odds']['mw'], $p['open']['mw'], false)
        . gosc_odds_market('Châu Á', $p['odds']['ah'], $p['open']['ah'], true)
        . gosc_odds_market('Tài xỉu', $p['odds']['ou'], $p['open']['ou'], true);
}

add_filter('gosc_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', GOSC_ODDS_VIEWS, true) || !array_filter($matches, 'gosc_fx_prices')) {
        return $html;
    }
    return $html . '<span class="gosc-settop-prices" aria-hidden="true"><i>1</i><i>X</i><i>2</i><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i></span>';
}, 10, 3);

function gosc_match_html(array $m, array $opts = array()): string
{
    $state = gosc_state($m);
    $score = gosc_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="gosc-encounter-club gosc-sta-%s%s">%s<span class="gosc-encounter-moniker">%s</span></span>',
        $side,
        $win ? ' gosc-sta-win' : '',
        gosc_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(gosc_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="gosc-encounter gosc-sta-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="gosc-encounter-clock">%7$s<b class="gosc-encounter-state" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="gosc-encounter-tally" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="gosc-encounter-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' gosc-sta-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(gosc_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(gosc_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="gosc-encounter-against">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', GOSC_ODDS_VIEWS, true) ? gosc_fx_odds($m) : ''
    );
}
