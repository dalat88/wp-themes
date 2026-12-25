<?php
defined('ABSPATH') || exit;

const BDS_ODDS_VIEWS = array('home', 'live', 'fixtures');

function bds_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(bds_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), bds_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = bds_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= bds_today('Ymd', BDS_ODDS_FROM) && $ymd <= bds_today('Ymd', BDS_ODDS_TO);
        $odds = $in_range ? bds_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function bds_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return bds_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . bds_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . bds_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function bds_fx_odds(array $m): string
{
    $p = bds_fx_prices($m);
    return (string) apply_filters('bds_fx_tail', $p === null ? '' : bds_fx_markets($p), $m);
}

add_filter('bds_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', BDS_ODDS_VIEWS, true) || !array_filter($matches, 'bds_fx_prices')) {
        return $html;
    }
    return $html . '<span class="bds-bunchtop-ratesbox" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function bds_match_html(array $m, array $opts = array()): string
{
    $state = bds_state($m);
    $score = bds_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="bds-bout-squad bds-be-%s%s">%s<span class="bds-bout-nametext">%s</span></span>',
        $side,
        $win ? ' bds-be-win' : '',
        bds_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(bds_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="bds-bout bds-be-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="bds-bout-hourmark">%7$s<b class="bds-bout-stage" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="bds-bout-result" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="bds-bout-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' bds-be-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(bds_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(bds_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="bds-bout-versusbox">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', BDS_ODDS_VIEWS, true) ? bds_fx_odds($m) : ''
    );
}
