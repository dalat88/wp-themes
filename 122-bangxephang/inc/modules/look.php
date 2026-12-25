<?php
defined('ABSPATH') || exit;

function s286_tower_all(): array
{
    $ids = array_values(array_diff(array_map('intval', S286_SITE['top_leagues']), array(2, 3)));
    S286_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    $out = array();
    foreach ($ids as $id) {
        $table = s286_fb_table($id);
        $rows = $table['items'][0]['rows'] ?? array();
        if (!$rows) {
            continue;
        }
        $out[] = array('id' => $id, 'name' => $table['league']['name'], 'season' => s286_fb_season_name($id, $table['season']), 'rows' => $rows, 'total' => 2 * (count($rows) - 1), 'played' => max(array_map('intval', array_column($rows, 'pl'))), 'url' => s286_url('standings', array($id, $table['league']['name'])));
    }
    return $out;
}

function s286_tower_lit(array $r, int $total): string
{
    $at = 0;
    $html = '';
    foreach (array('w' => (int) $r['w'], 'd' => (int) $r['d'], 'l' => (int) $r['l'], 'n' => max(0, $total - (int) $r['pl'])) as $kind => $n) {
        $d = '';
        for ($i = 0; $i < $n; $i++) {
            $d .= 'M' . (10 * $at++ + 1) . ' 1h8v16h-8z';
        }
        $html .= $d !== '' ? '<path class="s286-lit-' . $kind . '" d="' . $d . '"/>' : '';
    }
    return '<svg class="s286-lit" viewBox="0 0 ' . 10 * max($at, 1) . ' 18" preserveAspectRatio="none" aria-hidden="true">' . $html . '</svg>';
}

function s286_tower(array $t): string
{
    $html = '';
    $under = false;
    foreach ($t['rows'] as $r) {
        $down = $r['zone'][0] === 'down';
        if ($down && !$under) {
            $html .= '<li class="s286-soil" aria-hidden="true"><span>mặt đất</span></li>';
        }
        $under = $down;
        $name = esc_html($r['team']['name']);
        $html .= '<li class="s286-storey' . ($r['zone'][0] !== '' ? ' s286-zone-' . $r['zone'][0] : '') . '"><b class="s286-storey-no">' . (int) $r['rk'] . '</b><span class="s286-storey-who">' . s286_logo($r['team'], 24) . '<span>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $name . '</a>' : $name) . '</span></span>' . s286_tower_lit($r, $t['total']) . '<span class="s286-storey-sum">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</span><strong>' . (int) $r['pts'] . '<small> điểm</small></strong></li>';
    }
    return '<ol class="s286-tower">' . $html . '</ol>' . s286_rank_keys(array('rows' => $t['rows']));
}

function s286_tower_skyline(array $t): string
{
    $up = max(array(1, ...array_map('intval', array_column($t['rows'], 'gf'))));
    $down = max(array(1, ...array_map('intval', array_column($t['rows'], 'ga'))));
    $k = 7.2;
    $ground = 30 + $k * $up;
    $wide = 1080 / count($t['rows']);
    $svg = '';
    $codes = s286_tower_codes(array_map(fn ($r) => (string) $r['team']['name'], $t['rows']));
    foreach ($t['rows'] as $i => $r) {
        $x = 50 + $i * $wide;
        $w = $wide - 8;
        $mid = round($x + $w / 2, 1);
        $h = round($k * (int) $r['gf'], 1);
        $g = round($k * (int) $r['ga'], 1);
        $svg .= '<g><title>' . esc_html($r['team']['name'] . ': ghi ' . (int) $r['gf'] . ', thủng lưới ' . (int) $r['ga']) . '</title><rect class="s286-sky-up" x="' . round($x, 1) . '" y="' . ($ground - $h) . '" width="' . round($w, 1) . '" height="' . $h . '"/><rect class="s286-sky-down" x="' . round($x, 1) . '" y="' . ($ground + 26) . '" width="' . round($w, 1) . '" height="' . $g . '"/><text class="s286-sky-n" x="' . $mid . '" y="' . ($ground - $h - 7) . '">' . (int) $r['gf'] . '</text><text class="s286-sky-n" x="' . $mid . '" y="' . ($ground + 44 + $g) . '">' . (int) $r['ga'] . '</text><text class="s286-sky-t" x="' . $mid . '" y="' . ($ground + 18) . '">' . esc_html($codes[$i]) . '</text></g>';
    }
    return '<svg class="s286-skyline" viewBox="0 0 1140 ' . round($ground + 56 + $k * $down) . '" role="img" aria-label="Bàn ghi và bàn thua của ' . count($t['rows']) . ' đội ' . esc_attr($t['name']) . '"><text x="0" y="' . ($ground - 12) . '">ghi</text><text x="0" y="' . ($ground + 48) . '">thua</text>' . $svg . '</svg>';
}

function s286_tower_codes(array $names): array
{
    $codes = array_map(fn ($n) => mb_strtoupper(mb_substr((string) preg_replace('/[^\p{L}]/u', '', $n), 0, 3)), $names);
    $twice = array_filter(array_count_values($codes), fn ($n) => $n > 1);
    foreach ($names as $i => $name) {
        $words = preg_split('/\s+/u', trim($name));
        if (isset($twice[$codes[$i]]) && count($words) > 1) {
            $codes[$i] = mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 2));
        }
    }
    return $codes;
}

function s286_tower_gaps(array $rows): array
{
    $at = function (int $i) use ($rows): ?array {
        $a = $rows[$i - 1] ?? null;
        $b = $rows[$i] ?? null;
        return $a && $b ? array((int) $a['pts'] - (int) $b['pts'], $a['team']['name'] . ' trên ' . $b['team']['name']) : null;
    };
    $one = count(array_filter($rows, fn ($r) => $r['zone'][0] === 'one'));
    $down = count(array_filter($rows, fn ($r) => $r['zone'][0] === 'down'));
    return array($at(1), $one > 0 ? $at($one) : null, $down ? $at(count($rows) - $down) : null);
}

function s286_tower_street(): string
{
    $d = '';
    foreach (array(38, 62, 24, 80, 46, 70, 30, 56, 90, 40, 66, 28, 74, 50, 34, 84, 44, 60, 26, 72) as $i => $h) {
        $d .= 'M' . 72 * $i . ' 100v-' . $h . 'h66v' . $h . 'z';
    }
    return '<svg class="s286-street" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true"><path d="' . $d . '"/></svg>';
}

function s286_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    if (!$group['rows']) {
        return '';
    }
    $rows = $max ? array_slice($group['rows'], 0, $max) : $group['rows'];
    $top = max(array(1, ...array_map('intval', array_column($rows, 'pl'))));
    $html = '';
    foreach ($rows as $r) {
        $gd = (int) $r['gd'];
        $html .= '<tr' . ($r['zone'][0] !== '' ? ' class="s286-zone-' . $r['zone'][0] . '"' : '') . '><td class="s286-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s286_who($r['team']) . '</th>' . ($wide ? '<td class="s286-rank-lit s286-expanse">' . s286_tower_lit($r, $top) . '</td>' : '') . '<td>' . (int) $r['pl'] . '</td>' . ($wide ? '<td class="s286-expanse">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s286-expanse">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '') . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s286-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    return '<div class="s286-slider"><table class="s286-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th>' . ($wide ? '<th scope="col" class="s286-expanse">Từng trận</th>' : '') . '<th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s286-expanse">T-H-B</th><th scope="col" class="s286-expanse">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function s286_ui_event(array $e): string
{
    $show = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<span class="s286-flat-team' . ($t['win'] ? ' s286-flat-won' : '') . '">' . s286_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . ($show ? esc_html((string) $t['score']) : '') . '</b></span>';
    return s286_event_open($e, 's286-flat') . '<span class="s286-flat-bell"><b>' . s286_time('H:i', $e['ts']) . '</b><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? s286_time('d/m', $e['ts']) : $e['label']) . '</small></span><span class="s286-flat-door' . ($show ? '' : ' s286-flat-shut') . '">' . $team($e['home']) . $team($e['away']) . '</span>' . s286_event_close($e);
}

function s286_ui_post(array $p): string
{
    return '<article class="s286-notice"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '<time datetime="' . esc_attr(s286_time('c', $p['ts'])) . '">Dán ngày ' . esc_html(s286_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s286_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s286-sheetpage-head">' . s286_crumbs() . '<div class="s286-awning"><h1 class="s286-sheetpage-title">' . esc_html($title) . '</h1></div>' . ($lead !== '' ? '<p class="s286-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s286_match_head(array $m): string
{
    $e = $m['event'];
    $show = $e['home']['score'] !== '';
    $side = fn (array $t) => '<div class="s286-twin-block">' . s286_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($show ? '<strong>' . esc_html((string) $t['score']) . '</strong>' : '') . '</div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s286-twin s286-is-' . $e['state'] . '">' . $side($e['home']) . $side($e['away']) . '<p><b>' . esc_html(($e['state'] === 'ns' ? '' : $e['label'] . ', ') . s286_time('H:i d/m/Y', $e['ts'])) . '</b>' . ($e['note'] !== '' ? ' ' . esc_html($e['note']) : '') . '<br>' . esc_html(implode(', ', $meta)) . '</p></div>';
}
