<?php
defined('ABSPATH') || exit;

const XLC_ODDS_VIEWS = array('home', 'live', 'fixtures');

function xlc_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(xlc_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), xlc_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = xlc_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= xlc_today('Ymd', XLC_ODDS_FROM) && $ymd <= xlc_today('Ymd', XLC_ODDS_TO);
        $odds = $in_range ? xlc_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function xlc_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return xlc_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . xlc_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . xlc_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function xlc_fx_odds(array $m): string
{
    $p = xlc_fx_prices($m);
    return (string) apply_filters('xlc_fx_tail', $p === null ? '' : xlc_fx_markets($p), $m);
}

add_filter('xlc_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', XLC_ODDS_VIEWS, true) || !array_filter($matches, 'xlc_fx_prices')) {
        return $html;
    }
    return $html . '<span class="xlc-sectiontop-pricebox" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function xlc_match_html(array $m, array $opts = array()): string
{
    $state = xlc_state($m);
    $score = xlc_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="xlc-fixture-club xlc-so-%s%s">%s<span class="xlc-fixture-nametext">%s</span></span>',
        $side,
        $win ? ' xlc-so-win' : '',
        xlc_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(xlc_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="xlc-fixture xlc-so-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="xlc-fixture-moment">%7$s<b class="xlc-fixture-standing" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="xlc-fixture-tally" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="xlc-fixture-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' xlc-so-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(xlc_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(xlc_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="xlc-fixture-facing">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', XLC_ODDS_VIEWS, true) ? xlc_fx_odds($m) : ''
    );
}
