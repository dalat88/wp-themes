<?php
defined('ABSPATH') || exit;

const KBO_ODDS_VIEWS = array('home', 'live', 'fixtures');

function kbo_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(kbo_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), kbo_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = kbo_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= kbo_today('Ymd', KBO_ODDS_FROM) && $ymd <= kbo_today('Ymd', KBO_ODDS_TO);
        $odds = $in_range ? kbo_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function kbo_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return kbo_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . kbo_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . kbo_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function kbo_fx_odds(array $m): string
{
    $p = kbo_fx_prices($m);
    return (string) apply_filters('kbo_fx_tail', $p === null ? '' : kbo_fx_markets($p), $m);
}

add_filter('kbo_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', KBO_ODDS_VIEWS, true) || !array_filter($matches, 'kbo_fx_prices')) {
        return $html;
    }
    return $html . '<span class="kbo-bunchtop-oddset" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function kbo_match_html(array $m, array $opts = array()): string
{
    $state = kbo_state($m);
    $score = kbo_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="kbo-gamebox-eleven kbo-at-%s%s">%s<span class="kbo-gamebox-fullname">%s</span></span>',
        $side,
        $win ? ' kbo-at-win' : '',
        kbo_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(kbo_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="kbo-gamebox kbo-at-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="kbo-gamebox-moment">%7$s<b class="kbo-gamebox-state" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="kbo-gamebox-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="kbo-gamebox-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' kbo-at-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(kbo_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(kbo_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="kbo-gamebox-opp">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', KBO_ODDS_VIEWS, true) ? kbo_fx_odds($m) : ''
    );
}
