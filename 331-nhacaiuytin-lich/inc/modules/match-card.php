<?php
defined('ABSPATH') || exit;

const UTLI_ODDS_VIEWS = array('home', 'live', 'fixtures');

function utli_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(utli_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), utli_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = utli_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= utli_today('Ymd', UTLI_ODDS_FROM) && $ymd <= utli_today('Ymd', UTLI_ODDS_TO);
        $odds = $in_range ? utli_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function utli_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return utli_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . utli_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . utli_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function utli_fx_odds(array $m): string
{
    $p = utli_fx_prices($m);
    return (string) apply_filters('utli_fx_tail', $p === null ? '' : utli_fx_markets($p), $m);
}

add_filter('utli_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', UTLI_ODDS_VIEWS, true) || !array_filter($matches, 'utli_fx_prices')) {
        return $html;
    }
    return $html . '<span class="utli-leaguetop-oddset" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function utli_match_html(array $m, array $opts = array()): string
{
    $state = utli_state($m);
    $score = utli_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="utli-clash-eleven utli-may-%s%s">%s<span class="utli-clash-nametext">%s</span></span>',
        $side,
        $win ? ' utli-may-win' : '',
        utli_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(utli_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="utli-clash utli-may-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="utli-clash-kickoff">%7$s<b class="utli-clash-state" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="utli-clash-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="utli-clash-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' utli-may-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(utli_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(utli_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="utli-clash-opp">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', UTLI_ODDS_VIEWS, true) ? utli_fx_odds($m) : ''
    );
}
