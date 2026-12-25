<?php
defined('ABSPATH') || exit;

const GML_ODDS_VIEWS = array('home', 'live', 'fixtures');

function gml_fx_prices(array $m): ?array
{
    static $days = array();
    $ymd = gml_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= gml_today('Ymd', GML_ODDS_FROM) && $ymd <= gml_today('Ymd', GML_ODDS_TO);
        $odds = $in_range ? gml_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function gml_fx_block(string $label, array $now, array $open): string
{
    if (!isset($now[0], $now[1], $now[2])) {
        return '';
    }
    $same = (string) $now[0] === (string) ($open[0] ?? '');
    return '<span class="gml-bout-figures"><i><small>' . esc_html($label) . '</small>' . esc_html((string) $now[0]) . '</i>'
        . gml_odd($now[1], $same ? ($open[1] ?? null) : null) . gml_odd($now[2], $same ? ($open[2] ?? null) : null) . '</span>';
}

function gml_fx_odds(array $m): string
{
    $p = gml_fx_prices($m);
    return $p === null ? '' : gml_fx_block('Chấp', $p['odds']['ah'], $p['open']['ah']) . gml_fx_block('T/X', $p['odds']['ou'], $p['open']['ou']);
}


function gml_match_html(array $m, array $opts = array()): string
{
    $state = gml_state($m);
    $score = gml_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="gml-bout-eleven gml-at-%s%s">%s<span class="gml-bout-nametext">%s</span></span>',
        $side,
        $win ? ' gml-at-win' : '',
        gml_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(gml_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="gml-bout gml-at-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="gml-bout-kickoff">%7$s<b class="gml-bout-phase" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="gml-bout-goals" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="gml-bout-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' gml-at-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(gml_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(gml_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="gml-bout-versus">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', GML_ODDS_VIEWS, true) ? gml_fx_odds($m) : ''
    );
}
