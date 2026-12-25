<?php
defined('ABSPATH') || exit;

const GOHU_ODDS_VIEWS = array('home', 'live', 'fixtures');

function gohu_fx_prices(array $m): ?array
{
    static $days = array();
    $ymd = gohu_time($m['ts'], 'Ymd');
    if (!isset($days[$ymd])) {
        $days[$ymd] = array();
        $in_range = $ymd >= gohu_today('Ymd', GOHU_ODDS_FROM) && $ymd <= gohu_today('Ymd', GOHU_ODDS_TO);
        $odds = $in_range ? gohu_odds($ymd) : null;
        foreach (is_array($odds) ? $odds['groups'] : array() as $group) {
            $days[$ymd] += array_column($group['matches'], null, 'id');
        }
    }
    return $days[$ymd][$m['id']] ?? null;
}

function gohu_fx_odds(array $m): string
{
    $p = gohu_fx_prices($m);
    return $p === null ? '' : gohu_odds_market('1X2', $p['odds']['mw'], $p['open']['mw'], false)
        . gohu_odds_market('Châu Á', $p['odds']['ah'], $p['open']['ah'], true)
        . gohu_odds_market('Tài xỉu', $p['odds']['ou'], $p['open']['ou'], true);
}

add_filter('gohu_group_head_after', function (string $html, array $matches, array $opts): string {
    if (!in_array($opts['view'] ?? '', GOHU_ODDS_VIEWS, true) || !array_filter($matches, 'gohu_fx_prices')) {
        return $html;
    }
    return $html . '<span class="gohu-sectiontop-prices" aria-hidden="true"><i>1</i><i>X</i><i>2</i><i>Chấp</i><i>Chủ</i><i>Khách</i><i>T/X</i><i>Tài</i><i>Xỉu</i></span>';
}, 10, 3);

function gohu_match_html(array $m, array $opts = array()): string
{
    $state = gohu_state($m);
    $score = gohu_score($m);
    $show_date = !empty($opts['date']);
    $home = $m['home'];
    $away = $m['away'];
    $winner = $score && in_array($state, array('done'), true) ? ($score[0] <=> $score[1]) : 0;
    if ($winner === 0 && $m['pnh'] !== null && $m['pna'] !== null) {
        $winner = $m['pnh'] <=> $m['pna'];
    }
    $team = fn (array $t, string $side, bool $win) => sprintf(
        '<span class="gohu-tiebox-crew gohu-has-%s%s">%s<span class="gohu-tiebox-naming">%s</span></span>',
        $side,
        $win ? ' gohu-has-win' : '',
        gohu_img('teams', $t['logo'], 'Logo ' . $t['name'], 20),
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
    $href = $m['detail'] ? ' href="' . esc_url(gohu_match_url($m)) . '"' : '';
    return sprintf(
        '<%1$s class="gohu-tiebox gohu-has-%2$s%3$s"%4$s data-mid="%5$d" data-ts="%13$d" data-state="%2$s"%6$s>'
        . '<span class="gohu-tiebox-when">%7$s<b class="gohu-tiebox-phase" data-status>%8$s</b></span>'
        . '%9$s'
        . '<span class="gohu-tiebox-goals" data-score>%10$s</span>'
        . '%11$s'
        . '<span class="gohu-tiebox-extra" data-extra>%12$s</span>%14$s'
        . '</%1$s>',
        $tag,
        esc_attr($state),
        $m['hot'] ? ' gohu-has-hot' : '',
        $href,
        $m['id'],
        $m['hot'] ? ' data-hot' : '',
        $show_date ? '<small>' . esc_html(gohu_time($m['ts'], 'd/m')) . '</small>' : '',
        esc_html(gohu_status_label($m)),
        $team($home, 'home', $winner === 1),
        $score ? '<b>' . (int) $score[0] . '</b><i>-</i><b>' . (int) $score[1] . '</b>' : '<i class="gohu-tiebox-versusbox">vs</i>',
        $team($away, 'away', $winner === -1),
        esc_html(implode(' · ', $extra)),
        $m['ts'],
        in_array($opts['view'] ?? '', GOHU_ODDS_VIEWS, true) ? gohu_fx_odds($m) : ''
    );
}
