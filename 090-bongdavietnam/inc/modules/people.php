<?php
defined('ABSPATH') || exit;

function s291_view_teams(array $args, string $tail): ?array
{
    $pick = s291_league_pick('teams', $args, $tail);
    if (!$pick || isset($pick['go'])) {
        return $pick;
    }
    $table = s291_fb_table($pick[0]);
    $cards = '';
    foreach ($table['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $cards .= '<a class="s291-club-card" href="' . esc_url($r['team']['url'] ?: home_url('/')) . '" data-find="' . esc_attr(remove_accents(mb_strtolower($r['team']['name']))) . '">' . s291_logo($r['team'], 56) . '<b>' . esc_html($r['team']['name']) . '</b><small>Hạng ' . (int) $r['rk'] . ', ' . (int) $r['pts'] . ' điểm</small></a>';
        }
    }
    $name = $table['league']['name'];
    return array(
        'html' => s291_league_tabs('teams', $pick[0]) . '<h2 class="s291-view-name">' . esc_html($name) . '</h2>' . ($cards !== '' ? '<div data-board><div class="s291-narrow"><label class="s291-narrow-find">' . s291_icon('search', 18) . '<span class="s291-sr">Tìm đội</span><input type="search" data-find-input placeholder="Tìm đội" autocomplete="off"></label></div><div class="s291-club-cards" data-group>' . $cards . '</div><p class="s291-matchboard-none" data-none hidden>Không có đội nào khớp.</p></div>' : s291_none($table, 'Nguồn chưa có danh sách đội của giải này.')),
        'index' => $cards !== '', 'ttl' => 1800,
    ) + ($pick[1] ? array('title' => 'Các đội ' . $name, 'lead' => 'Chọn đội để xem lịch, kết quả và số liệu.') : array());
}
