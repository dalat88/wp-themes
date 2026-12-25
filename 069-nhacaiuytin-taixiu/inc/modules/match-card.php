<?php
defined('ABSPATH') || exit;

const UTOU_ODDS_VIEWS = array('home', 'live', 'fixtures');

function utou_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(utou_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), utou_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = utou_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= utou_today('Ymd', UTOU_ODDS_FROM) && $ymd <= utou_today('Ymd', UTOU_ODDS_TO);
        $odds = $in_range ? utou_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function utou_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return utou_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . utou_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . utou_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function utou_fx_odds(array $m): string
{
    $p = utou_fx_prices($m);
    return (string) apply_filters('utou_fx_tail', $p === null ? '' : utou_fx_markets($p), $m);
}

add_filter('utou_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', UTOU_ODDS_VIEWS, true) || !array_filter($matches, 'utou_fx_prices')) {
        return $html;
    }
    return $html . '<span class="utou-bunchtop-ratesbox" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function utou_match_html(array $m, array $opts = array()): string
{
    $state = utou_state($m);
    $score = utou_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="utou-encounter-eleven utou-be-%s%s">%s<span class="utou-encounter-moniker">%s</span></span>',
        $side,
        $win ? ' utou-be-win' : '',
        utou_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(utou_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="utou-encounter utou-be-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="utou-encounter-when">%7$s<b class="utou-encounter-phase" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="utou-encounter-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="utou-encounter-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' utou-be-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(utou_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(utou_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="utou-encounter-opp">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', UTOU_ODDS_VIEWS, true) ? utou_fx_odds($m) : ''
    );
}
