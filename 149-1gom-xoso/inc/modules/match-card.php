<?php
defined('ABSPATH') || exit;

const GOXS_ODDS_VIEWS = array('home', 'live', 'fixtures');

function goxs_fx_prices(array $m): ?array
{
    static $days = array();
    $ymd = goxs_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= goxs_today('Ymd', GOXS_ODDS_FROM) && $ymd <= goxs_today('Ymd', GOXS_ODDS_TO);
        $odds = $in_range ? goxs_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function goxs_fx_odds(array $m): string
{
    $p = goxs_fx_prices($m);
    return $p === null ? '' : goxs_odds_market('1X2', $p['odds']['mw'], $p['open']['mw'], false)
        . goxs_odds_market('Châu Á', $p['odds']['ah'], $p['open']['ah'], true)
        . goxs_odds_market('Tài xỉu', $p['odds']['ou'], $p['open']['ou'], true);
}

add_filter('goxs_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', GOXS_ODDS_VIEWS, true) || !array_filter($matches, 'goxs_fx_prices')) {
        return $html;
    }
    return $html . '<span class="goxs-sectiontop-chances" aria-hidden="true"><i>1</i><i>X</i><i>2</i><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i></span>';
}, 10, 3);

function goxs_match_html(array $m, array $opts = array()): string
{
    $state = goxs_state($m);
    $score = goxs_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="goxs-tiebox-club goxs-at-%s%s">%s<span class="goxs-tiebox-called">%s</span></span>',
        $side,
        $win ? ' goxs-at-win' : '',
        goxs_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(goxs_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="goxs-tiebox goxs-at-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="goxs-tiebox-kickoff">%7$s<b class="goxs-tiebox-situation" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="goxs-tiebox-scoreline" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="goxs-tiebox-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' goxs-at-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(goxs_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(goxs_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="goxs-tiebox-facing">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', GOXS_ODDS_VIEWS, true) ? goxs_fx_odds($m) : ''
    );
}
