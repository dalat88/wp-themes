<?php
defined('ABSPATH') || exit;

function s212_view_teams(array $args, string $tail): ?array
{
    $pick = s212_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s212_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s212-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s212_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s212_league_tabs('teams', $pick[0]) . '<h2 class="s212-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s212-finder"><label class="s212-finder-find">' . s212_icon('search', 18) . '<span class="s212-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s212-club-cards" data-group>' . $cards . '</div><p class="s212-matchboard-none" data-none hidden>Không có đội nào khớp.</p></div>' : s212_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
