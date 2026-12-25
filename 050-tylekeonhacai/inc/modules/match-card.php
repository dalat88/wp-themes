<?php
defined('ABSPATH') || exit;

const TLN_ODDS_VIEWS = array('home', 'live', 'fixtures');

function tln_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(tln_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), tln_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = tln_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= tln_today('Ymd', TLN_ODDS_FROM) && $ymd <= tln_today('Ymd', TLN_ODDS_TO);
        $odds = $in_range ? tln_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function tln_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return tln_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . tln_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . tln_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function tln_fx_odds(array $m): string
{
    $p = tln_fx_prices($m);
    return (string) apply_filters('tln_fx_tail', $p === null ? '' : tln_fx_markets($p), $m);
}

add_filter('tln_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', TLN_ODDS_VIEWS, true) || !array_filter($matches, 'tln_fx_prices')) {
        return $html;
    }
    return $html . '<span class="tln-blocktop-oddset" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function tln_match_html(array $m, array $opts = array()): string
{
    $state = tln_state($m);
    $score = tln_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="tln-gamebox-squad tln-so-%s%s">%s<span class="tln-gamebox-moniker">%s</span></span>',
        $side,
        $win ? ' tln-so-win' : '',
        tln_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(tln_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="tln-gamebox tln-so-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="tln-gamebox-clock">%7$s<b class="tln-gamebox-stage" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="tln-gamebox-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="tln-gamebox-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' tln-so-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(tln_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(tln_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="tln-gamebox-versusbox">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', TLN_ODDS_VIEWS, true) ? tln_fx_odds($m) : ''
    );
}
