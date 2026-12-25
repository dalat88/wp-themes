<?php
defined('ABSPATH') || exit;

const SKDC_ODDS_VIEWS = array('home', 'live', 'fixtures');

function skdc_fx_prices(array $m): ?array
{
    static $days = array();
    static $now = null;
    if (in_array(skdc_state($m), array('live', 'ht'), true)) {
        $now ??= array_column(array_map(fn ($r) => array('id' => $r['id'], 'odds' => $r['odds'], 'open' => $r['prev'], 'since' => 'Trước đó'), skdc_mk_inplay()), null, 'id');
        return $now[$m['id']] ?? null;
    }
    $ymd = skdc_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= skdc_today('Ymd', SKDC_ODDS_FROM) && $ymd <= skdc_today('Ymd', SKDC_ODDS_TO);
        $odds = $in_range ? skdc_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function skdc_fx_markets(array $p): string
{
    $since = $p['since'] ?? 'Mở cửa';
    return skdc_odds_market('Chấp', $p['odds']['ah'] ?? array(), $p['open']['ah'] ?? array(), true, $since)
        . skdc_odds_market('Tài xỉu', $p['odds']['ou'] ?? array(), $p['open']['ou'] ?? array(), true, $since)
        . skdc_odds_market('1X2', $p['odds']['mw'] ?? array(), $p['open']['mw'] ?? array(), false, $since);
}

function skdc_fx_odds(array $m): string
{
    $p = skdc_fx_prices($m);
    return (string) apply_filters('skdc_fx_tail', $p === null ? '' : skdc_fx_markets($p), $m);
}

add_filter('skdc_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', SKDC_ODDS_VIEWS, true) || !array_filter($matches, 'skdc_fx_prices')) {
        return $html;
    }
    return $html . '<span class="skdc-grouptop-chances" aria-hidden="true"><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i><i>1</i><i>X</i><i>2</i></span>';
}, 10, 3);

function skdc_match_html(array $m, array $opts = array()): string
{
    $state = skdc_state($m);
    $score = skdc_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="skdc-bout-club skdc-sta-%s%s">%s<span class="skdc-bout-called">%s</span></span>',
        $side,
        $win ? ' skdc-sta-win' : '',
        skdc_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(skdc_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="skdc-bout skdc-sta-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="skdc-bout-kickoff">%7$s<b class="skdc-bout-condition" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="skdc-bout-result" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="skdc-bout-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' skdc-sta-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(skdc_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(skdc_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="skdc-bout-against">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', SKDC_ODDS_VIEWS, true) ? skdc_fx_odds($m) : ''
    );
}
