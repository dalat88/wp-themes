<?php
defined('ABSPATH') || exit;

function s262_ui_event(array $e): string
{
    $who = fn (array $t) => '<span class="s262-niche-team' . ($t['win'] ? ' s262-niche-won' : '') . '">' . s262_logo($t, 38) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = s262_event_score($e, '-');
    $mid = $score === '-' ? ($e['state'] === 'ns' ? s262_time('H:i', $e['ts']) : '–') : $score;
    $say = in_array($e['state'], array('live', 'off', 'unk'), true) ? $e['label'] : ($e['ts'] < time() - 200 * DAY_IN_SECONDS ? s262_time('d/m/Y', $e['ts']) : s262_weekday(s262_time('Y-m-d', $e['ts']), true) . ' ' . s262_time('d/m', $e['ts']));
    return s262_event_open($e, 's262-niche') . $who($e['home']) . '<span class="s262-niche-mid"><b>' . esc_html($mid) . '</b><small>' . esc_html($say) . '</small></span>' . $who($e['away']) . s262_event_close($e);
}

function s262_by_day(array $events, bool $back = false): string
{
    $days = s262_event_days($events, $back);
    if (count($days) > 1 && count($days) === count($events)) {
        return '<div class="s262-grouping-list">' . implode('', array_map('s262_ui_event', array_merge(...array_values($days)))) . '</div>';
    }
    $html = '';
    foreach ($days as $day => $items) {
        $html .= '<section class="s262-grouping" data-group><header class="s262-grouping-head">' . s262_icon('calendar', 18) . '<h3 class="s262-grouping-name">' . esc_html(s262_day_label($day)) . '</h3><span class="s262-grouping-count">' . count($items) . ' trận</span></header><div class="s262-grouping-list">' . implode('', array_map('s262_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s262_ui_post(array $p): string
{
    return '<article class="s262-plaque"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p><time datetime="' . esc_attr(s262_time('c', $p['ts'])) . '">' . s262_time('d/m/Y', $p['ts']) . '</time>' . ($p['cat'] !== '' ? ', ' . esc_html($p['cat']) : '') . '</p></article>';
}

function s262_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s262-document-head s262-apse"><span class="s262-apse-ring" aria-hidden="true"></span><h1 class="s262-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s262-document-lead">' . esc_html($lead) . '</p>' : '') . $side . s262_crumbs() . '</header>';
}

function s262_stage_short(string $round): string
{
    return (string) preg_replace('/^Vòng phân hạng /u', '', $round);
}

function s262_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $floor = '';
    $cols = $wide ? 10 : 5;
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $name = $r['zone'][1] !== '' ? $r['zone'][1] : 'Dừng bước sau vòng phân hạng';
        if ($league === 2 && $name !== $floor) {
            $rows .= '<tr class="s262-landing"><th scope="colgroup" colspan="' . $cols . '">' . esc_html($name) . '</th></tr>';
            $floor = $name;
        }
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s262-zone-' . $r['zone'][0] . '"' : '') . '><td class="s262-rank-no"><b>' . (int) $r['rk'] . '</b></td><th scope="row">' . s262_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s262-stretched">' . (int) $r['w'] . '</td><td class="s262-stretched">' . (int) $r['d'] . '</td><td class="s262-stretched">' . (int) $r['l'] . '</td><td class="s262-stretched">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s262-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s262-stretched">' . s262_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s262-overflow"><table class="s262-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Hạng</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s262-stretched">Thắng</th><th scope="col" class="s262-stretched">Hoà</th><th scope="col" class="s262-stretched">Thua</th><th scope="col" class="s262-stretched">Bàn</th>' : '')
        . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s262-stretched">Gần đây</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s262_vault_doors(array $rounds, string $now): string
{
    $names = array_map('strval', array_keys($rounds));
    $here = (int) array_search($now, $names, true);
    $html = '';
    foreach ($names as $i => $name) {
        $set = $rounds[$name];
        $days = array_map(fn ($e) => s262_time('d/m', $e['ts']), $set);
        $n = s262_fb_totals($set);
        $far = min(4, abs($i - $here));
        $html .= '<li class="s262-vault-door s262-vault-far-' . $far . ($n['done'] === count($set) ? ' s262-vault-past' : '') . '"><a href="' . esc_url(s262_view_link('rounds', s262_slug($name))) . '"' . ($i === $here ? ' aria-current="true"' : '') . '><small>' . (preg_match('/\d+$/', $name) ? 'Lượt' : 'Vòng') . '</small><b>' . esc_html(preg_match('/(\d+)$/', $name, $m) ? $m[1] : $name) . '</b><span>' . esc_html(implode(' – ', array_unique(array(reset($days), end($days))))) . '</span><i>' . ($n['done'] ? $n['goals'] . ' bàn' : count($set) . ' trận') . '</i></a></li>';
    }
    return '<ol class="s262-vault">' . $html . '</ol>';
}

function s262_wing(string $title, string $say, array $rows, string $kind): string
{
    $html = '';
    foreach ($rows as $r) {
        $gd = (int) $r['gd'];
        $inner = '<b>' . (int) $r['rk'] . '</b>' . s262_logo($r['team'], 26) . '<span>' . esc_html($r['team']['name']) . '</span><i>' . ($gd > 0 ? '+' : '') . $gd . '</i><strong>' . (int) $r['pts'] . '</strong>';
        $html .= '<li>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
    }
    return $rows ? '<section class="s262-wing s262-wing-' . $kind . '"><h3>' . esc_html($title) . '</h3><p>' . esc_html($say) . '</p><ol>' . $html . '</ol></section>' : '';
}

function s262_match_head(array $m): string
{
    $e = $m['event'];
    $bay = fn (array $t) => '<div class="s262-bay">' . s262_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], s262_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s262-portal s262-is-' . esc_attr($e['state']) . '">' . $bay($e['home']) . '<div class="s262-portal-key"><small>' . esc_html($e['state'] === 'ns' ? s262_day_label(s262_time('Y-m-d', $e['ts'])) : $e['label']) . '</small><strong>' . esc_html($e['state'] === 'ns' ? s262_time('H:i', $e['ts']) : s262_event_score($e, '-')) . '</strong>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $bay($e['away']) . '<p>' . esc_html(implode(', ', $meta)) . '</p></div>';
}
