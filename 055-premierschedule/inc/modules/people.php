<?php
defined('ABSPATH') || exit;

function s216_view_teams(array $args, string $tail): ?array
{
    $pick = s216_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s216_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s216-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s216_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s216_league_tabs('teams', $pick[0]) . '<h2 class="s216-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s216-sieve"><label class="s216-sieve-find">' . s216_icon('search', 18) . '<span class="s216-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s216-club-cards" data-group>' . $cards . '</div><p class="s216-panelboard-none" data-none hidden>Không có đội nào khớp.</p></div>' : s216_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
