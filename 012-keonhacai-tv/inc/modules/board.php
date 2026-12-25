<?php
defined('ABSPATH') || exit;

function knt_card_prices(array $m, string $mk): string
{
    $cells = knt_mk_cells($m, $mk);
    [$label, , $line] = KNT_MK_MARKETS[$mk];
    if (!$cells) {
        return '<li><small>' . esc_html($label) . '</small><span>—</span></li>';
    }
    return '<li><small>' . esc_html($label) . ($line ? ' ' . array_shift($cells) : '') . '</small><span>' . implode('', $cells) . '</span></li>';
}

function knt_ticket(array $m): string
{
    $team = fn (array $t) => '<span class="knt-ticket-contender">' . knt_img('teams', $t['logo'], 'Logo ' . $t['name'], 44) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<article class="knt-ticket"><a href="' . esc_url(knt_match_url($m)) . '">' . $team($m['home']) . knt_mk_when($m) . $team($m['away']) . '</a>'
        . '<ul>' . knt_card_prices($m, 'ah') . knt_card_prices($m, 'ou') . knt_card_prices($m, 'mw') . '</ul></article>';
}

function knt_tickets(array $league, array $matches): string
{
    return '<section class="knt-cluster">' . knt_league_head($league, knt_group_count(count($matches))) . '<div class="knt-tickets">' . implode('', array_map('knt_ticket', $matches)) . '</div></section>';
}

add_filter('knt_odds_board', fn ($html, string $date, bool $rest): string => knt_mk_board($date, $rest, fn (array $g) => knt_tickets($g['league'], $g['matches'])), 10, 3);

function knt_big_screen(array $e, bool $live): string
{
    $team = fn (array $t) => '<span>' . knt_stream_img($t['logo'], 'Logo ' . $t['name'], 88) . '<b>' . esc_html($t['name']) . '</b></span>';
    return '<a class="knt-bigscreen" href="' . esc_url(knt_stream_url($e)) . '"><small>' . ($live ? '<i class="knt-spot"></i>Đang phát' : 'Phát lúc ' . esc_html(knt_time($e['ts'], 'H:i, d/m'))) . ' · ' . esc_html($e['sport_label'] . ' · ' . $e['league']['name']) . '</small>'
        . '<span class="knt-bigscreen-showdown">' . $team($e['home']) . '<em>vs</em>' . $team($e['away']) . '</span><strong>' . knt_icon('play') . ($live ? 'Vào phòng xem' : 'Xem trang trận') . '</strong></a>';
}

function knt_guide(array $live, array $next, int $limit): string
{
    $html = '';
    foreach (array_slice(array_merge($live, $next), 0, $limit) as $i => $e) {
        $on = $i < count($live);
        $html .= '<li' . ($on ? ' class="knt-by-on"' : '') . '><a href="' . esc_url(knt_stream_url($e)) . '"><time>' . ($on ? 'LIVE' : esc_html(knt_time($e['ts']))) . '</time><span><b>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '</b><small>' . esc_html($e['league']['name']) . '</small></span><em>' . esc_html($e['sport_label']) . '</em></a></li>';
    }
    return '<ol class="knt-progs">' . $html . '</ol>';
}
