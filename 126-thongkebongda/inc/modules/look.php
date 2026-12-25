<?php
defined('ABSPATH') || exit;

function s281_vial(string $score, string $side): string
{
    $n = $score === '' ? 0 : min(6, (int) $score);
    $fill = '';
    for ($i = 0; $i < $n; $i++) {
        $x = $side === 'home' ? 65 - $i * 11.5 : 2 + $i * 11.5;
        $fill .= '<rect x="' . round($x, 1) . '" y="3" width="9.5" height="10"/>';
    }
    return '<svg class="s281-vial s281-vial-' . $side . '" viewBox="0 0 77 16" aria-hidden="true"><path d="' . ($side === 'home' ? 'M76 1H8a7 7 0 0 0 0 14h68' : 'M1 1h68a7 7 0 0 1 0 14H1') . '" fill="none"/>' . $fill . '</svg>';
}

function s281_ui_event(array $e): string
{
    $score = fn (array $t) => $t['score'] === '' ? '·' : (string) $t['score'];
    $team = fn (string $side) => '<span class="s281-coast-team s281-coast-' . $side . ($e[$side]['win'] ? ' s281-coast-won' : '') . '">' . s281_logo($e[$side], 22) . '<span>' . esc_html($e[$side]['name']) . '</span></span>';
    $when = $e['state'] === 'ns' ? s281_time('d/m', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : ($e['state'] === 'ft' ? s281_time('d/m', $e['ts']) : $e['label']));
    return s281_event_open($e, 's281-coast')
        . '<span class="s281-coast-when"><b>' . s281_time('H:i', $e['ts']) . '</b><small>' . esc_html($when) . '</small></span>'
        . $team('home') . s281_vial((string) $e['home']['score'], 'home') . '<b class="s281-coast-a">' . esc_html($score($e['home'])) . '</b>'
        . '<b class="s281-coast-b">' . esc_html($score($e['away'])) . '</b>' . s281_vial((string) $e['away']['score'], 'away') . $team('away')
        . s281_event_close($e);
}

function s281_ui_post(array $p): string
{
    return '<article class="s281-memo"><time datetime="' . esc_attr(s281_time('c', $p['ts'])) . '">' . esc_html(s281_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s281_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s281-document-head">' . s281_crumbs() . '<div class="s281-document-flask"><svg viewBox="0 0 60 72" aria-hidden="true"><path class="s281-flask-fill" d="M15 44h30l10 18a5 5 0 0 1-4 7H9a5 5 0 0 1-4-7z"/><path d="M20 3h20M23 3v24L5 62a5 5 0 0 0 4 7h42a5 5 0 0 0 4-7L37 27V3M37 14h-6M37 21h-6" fill="none"/></svg><div><h1 class="s281-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s281-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</div></header>';
}

function s281_group_head(array $group): string
{
    $l = $group['league'];
    $n = s281_fb_totals($group['items']);
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s281-grouping-head">' . s281_league_mark($l) . '<h3 class="s281-grouping-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s281-grouping-count">' . count($group['items']) . ' trận' . ($n['done'] ? ', ' . $n['goals'] . ' bàn' : '') . '</span></header>';
}

function s281_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $pl = max(1, (int) $r['pl']);
        $share = round(100 * (int) $r['pts'] / (3 * $pl));
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s281-zone-' . $r['zone'][0] . '"' : '') . '><td class="s281-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s281_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s281-stretched">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s281-stretched">' . s281_number((int) $r['gf'] / $pl, 2) . '</td><td class="s281-stretched">' . s281_number((int) $r['ga'] / $pl, 2) . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s281-rank-points">' . (int) $r['pts'] . '</td>'
            . ($wide ? '<td class="s281-stretched s281-rank-share"><svg viewBox="0 0 120 12" aria-hidden="true"><path d="M1 1h112a5 5 0 0 1 0 10H1z" fill="none"/><rect x="2" y="2" width="' . round(1.14 * $share, 1) . '" height="8"/></svg>' . $share . '%</td>' : '') . '</tr>';
    }
    return '<div class="s281-scroller"><table class="s281-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">#</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s281-stretched">T-H-B</th><th scope="col" class="s281-stretched">Ghi/trận</th><th scope="col" class="s281-stretched">Thủng/trận</th>' : '')
        . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s281-stretched">Phần điểm lấy được</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s281_match_head(array $m): string
{
    $e = $m['event'];
    $top = max(5, (int) $e['home']['score'], (int) $e['away']['score']);
    $tube = function (array $t, string $side) use ($top): string {
        $n = (int) $t['score'];
        $marks = '';
        for ($i = 0; $i <= $top; $i++) {
            $y = 150 - $i * 130 / $top;
            $marks .= '<path d="M62 ' . round($y, 1) . 'h10"/><text x="78" y="' . round($y + 4, 1) . '">' . $i . '</text>';
        }
        $h = $n * 130 / $top;
        $name = esc_html($t['name']);
        return '<div class="s281-couple-side">' . ($t['score'] !== '' ? '<svg class="s281-couple-tube s281-couple-' . $side . '" viewBox="0 0 100 176" role="img" aria-label="' . esc_attr($t['name'] . ': ' . $n . ' bàn') . '">' . ($n ? '<path class="s281-couple-fill" d="M22 ' . round(150 - $h, 1) . 'h36V150a18 18 0 0 1-36 0z"/>' : '') . '<path class="s281-couple-glass" d="M14 8h52M22 8v142a18 18 0 0 0 36 0V8" fill="none"/><g>' . $marks . '</g></svg>' : '') . s281_logo($t, 48) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . $name . '</a>' : $name) . '</h2></div>';
    };
    $meta = array_filter(array($e['round'], s281_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s281-couple s281-is-' . $e['state'] . '">' . $tube($e['home'], 'home') . '<div class="s281-couple-mid"><p>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><strong>' . esc_html($e['home']['score'] === '' ? s281_time('H:i', $e['ts']) : $e['home']['score'] . ' : ' . $e['away']['score']) . '</strong><p>' . esc_html($e['state'] === 'ns' ? s281_day_label(s281_time('Y-m-d', $e['ts'])) : $e['label']) . ($e['note'] !== '' ? '<br>' . esc_html($e['note']) : '') . '</p></div>' . $tube($e['away'], 'away') . '<p class="s281-couple-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}
