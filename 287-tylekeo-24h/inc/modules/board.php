<?php
defined('ABSPATH') || exit;

function tlh_hour_row(array $m): string
{
    return '<tr><td class="tlh-tariff-time">' . esc_html(tlh_time($m['ts'])) . '</td><td class="tlh-tariff-match">' . tlh_mk_teams($m) . '</td><td class="tlh-hour-championship"><a href="' . esc_url(tlh_league_url($m['league_rec'])) . '">' . tlh_img('leagues', $m['league_rec']['logo'], 'Logo ' . $m['league_rec']['name'], 18) . '<span>' . esc_html($m['league_rec']['name']) . '</span></a></td>'
        . tlh_mk_tds($m, 'ou') . tlh_mk_tds($m, 'mw') . tlh_mk_tds($m, 'ah') . '</tr>';
}

function tlh_hour(array $g): string
{
    $head = tlh_mk_head(array('Giờ', 'Trận đấu', 'Giải'), array('ou', 'mw', 'ah'));
    return '<section class="tlh-hour" id="gio-' . $g['hour'] . '"><h3><b>' . $g['hour'] . '</b><span>giờ</span><small>' . count($g['matches']) . ' trận</small></h3>'
        . '<div class="tlh-tariff-wrap"><table class="tlh-tariff"><colgroup><col class="tlh-tariff-c1"><col class="tlh-hour-pairs"><col class="tlh-hour-cup"><col span="9"></colgroup><thead>' . $head . '</thead><tbody>' . implode('', array_map('tlh_hour_row', $g['matches'])) . '</tbody></table></div></section>';
}

function tlh_by_hour(array $matches): array
{
    usort($matches, fn ($a, $b) => array($a['ts'], tlh_mk_rank($a), $a['id']) <=> array($b['ts'], tlh_mk_rank($b), $b['id']));
    $hours = array();
    foreach ($matches as $m) {
        $key = tlh_time($m['ts'], 'YmdH');
        $hours[$key] ??= array('hour' => tlh_time($m['ts'], 'H'), 'matches' => array());
        $hours[$key]['matches'][] = $m;
    }
    return $hours;
}

add_filter('tlh_odds_board', function ($html, string $date, bool $rest): string {
    $flat = fn (array $groups) => tlh_by_hour(array_merge(...array_map(fn ($g) => array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), array_values($groups))));
    return tlh_mk_board($date, $rest, 'tlh_hour', '', $flat);
}, 10, 3);

function tlh_day_clock(array $hours): string
{
    $max = max(array(1, ...array_map(fn ($g) => count($g['matches']), array_values($hours))));
    $html = '';
    for ($i = 0; $i < 24; $i++) {
        $ts = time() + $i * HOUR_IN_SECONDS;
        $hour = tlh_time($ts, 'H');
        $n = count($hours[tlh_time($ts, 'YmdH')]['matches'] ?? array());
        $body = '<i style="--tlh-v:' . round($n * 100 / $max) . '%"></i><b>' . $hour . '</b><small>' . ($n ?: '·') . '</small>';
        $html .= '<li' . ($i ? '' : ' class="tlh-as-now"') . '>' . ($n ? '<a href="#gio-' . $hour . '" aria-label="' . $hour . ' giờ, ' . $n . ' trận">' . $body . '</a>' : '<span>' . $body . '</span>') . '</li>';
    }
    return '<ol class="tlh-clock">' . $html . '</ol>';
}
