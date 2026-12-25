<?php
defined('ABSPATH') || exit;

function s289_quake_stations(): array
{
    $ids = array_slice(array_values(array_diff(array_map('intval', S289_SITE['top_leagues']), array(2, 3, 340))), 0, 3);
    $info = s289_fb_leagues()['items'];
    $paths = array();
    foreach ($ids as $id) {
        if (!empty($info[$id]['season'])) {
            $paths[] = "football/leagues/$id/{$info[$id]['season']}.json";
        }
    }
    S289_Feed::many(array_merge($paths, array_map(fn ($id) => "football/standings/$id.json", $ids)));
    $out = array();
    foreach ($ids as $id) {
        $teams = s289_fb_teams($id);
        if ($teams['items']) {
            $out[] = array('id' => $id, 'name' => $teams['league']['name'], 'teams' => $teams['items'], 'url' => s289_url('form', array($id, $teams['league']['name'])));
        }
    }
    return $out;
}

function s289_quake_gap(array $f, int $id): array
{
    [$us, $them] = $f['e']['home']['id'] === $id ? array('home', 'away') : array('away', 'home');
    return array((int) $f['e'][$us]['score'], (int) $f['e'][$them]['score'], $f['e'][$them]['name'], $us === 'home');
}

function s289_quake_picks(array $teams): array
{
    $rows = s289_form_rows($teams);
    $shake = function (array $t): float {
        $gaps = array_map(function ($f) use ($t) {
            $g = s289_quake_gap($f, (int) $t['team']['id']);
            return abs($g[0] - $g[1]);
        }, $t['form']);
        return $gaps ? array_sum($gaps) / count($gaps) : 0;
    };
    $top = array_shift($rows);
    $low = array_pop($rows);
    if (!$top || !$low) {
        return array();
    }
    usort($rows, fn ($a, $b) => $shake($b) <=> $shake($a));
    $out = array(array('Sáu trận qua tốt nhất, ' . $top['points'] . '/' . 3 * $top['games'] . ' điểm', $top));
    if ($rows) {
        $out[] = array('Rung mạnh nhất, trung bình lệch ' . s289_number($shake($rows[0]), 1) . ' bàn', $rows[0]);
    }
    $out[] = array('Sáu trận qua kém nhất, ' . $low['points'] . '/' . 3 * $low['games'] . ' điểm', $low);
    return $out;
}

function s289_quake_trace(array $form, int $id, string $name, bool $small = false): string
{
    $step = $small ? 46 : 62;
    $unit = $small ? 7 : 15;
    $edge = $small ? 6 : 34;
    $mid = $small ? 46 : 84;
    $wide = $edge + count($form) * $step + ($small ? 20 : 40);
    $line = 'M' . $edge . ' ' . $mid;
    $tags = '';
    $x = $edge;
    foreach ($form as $f) {
        [$a, $b, $other, $home] = s289_quake_gap($f, $id);
        $x += $step;
        $at = $x - $step / 2;
        $y = $mid - $unit * max(-4, min(4, $a - $b));
        $line .= $a === $b ? 'H' . ($at + 10) : 'H' . ($at - 11) . 'l4 ' . ($y < $mid ? 4 : -4) . 'L' . $at . ' ' . $y . 'L' . ($at + 7) . ' ' . ($mid + ($y < $mid ? 4 : -4)) . 'L' . ($at + 11) . ' ' . $mid;
        $kind = $a > $b ? 'up' : ($a < $b ? 'down' : 'flat');
        $tags .= '<g class="s289-balloon-' . $kind . '"><title>' . esc_html(s289_time('d/m', $f['e']['ts']) . ', ' . ($home ? 'sân nhà' : 'sân khách') . ' gặp ' . $other . ': ' . $a . '-' . $b) . '</title><circle cx="' . $at . '" cy="' . $y . '" r="' . ($small ? 3 : 4) . '"/><text x="' . $at . '" y="' . ($y >= $mid && $a !== $b ? $y + ($small ? 15 : 18) : $y - 8) . '">' . $a . '-' . $b . '</text></g>';
    }
    $end = $wide - ($small ? 14 : 24);
    $line .= 'H' . $end;
    $axis = '';
    foreach ($small ? array() : array(4, 2, 0, -2, -4) as $v) {
        $axis .= '<line x1="' . $edge . '" x2="' . $end . '" y1="' . ($mid - $unit * $v) . '" y2="' . ($mid - $unit * $v) . '"/><text x="' . ($edge - 8) . '" y="' . ($mid - $unit * $v + 5) . '">' . ($v > 0 ? '+' . $v : $v) . '</text>';
    }
    $h = 2 * $mid;
    return '<svg class="s289-trace' . ($small ? ' s289-trace-small' : '') . '" viewBox="0 0 ' . $wide . ' ' . $h . '" width="' . $wide . '" height="' . $h . '" role="img" aria-label="' . esc_attr('Cách biệt bàn thắng ' . count($form) . ' trận của ' . $name) . '"><g class="s289-trace-axis">' . $axis . '</g><path class="s289-trace-ink" d="' . $line . '"/>' . $tags . '<path class="s289-trace-pen" d="M' . $end . ' ' . $mid . 'l' . ($small ? 14 : 24) . ' -' . ($small ? 6 : 10) . 'v' . ($small ? 12 : 20) . 'z"/></svg>';
}

function s289_quake_count(int $league): array
{
    $out = array(0, 0, 0, 0, 0);
    foreach (s289_fb_counted(s289_event_pick(s289_fb_league($league)['items'], 'ft')) as $e) {
        if ($e['home']['score'] !== '') {
            $out[min(4, abs((int) $e['home']['score'] - (int) $e['away']['score']))]++;
        }
    }
    return $out;
}

function s289_quake_pulse(float $share): string
{
    $h = round(72 * $share, 1);
    return '<svg class="s289-pulse" viewBox="0 0 90 80" width="90" height="80" aria-hidden="true"><path d="M0 40h32l5 ' . $h / 2 . 'L45 ' . (40 - $h) . 'l8 ' . 1.5 * $h . 'l5 -' . $h / 2 . 'h32"/></svg>';
}

function s289_form_table(array $teams, int $max = 0): string
{
    $html = '';
    $set = s289_form_rows($teams);
    foreach ($max ? array_slice($set, 0, $max) : $set as $i => $t) {
        $html .= '<li><i>' . ($i + 1) . '</i><h3>' . s289_who($t['team'], 24) . '</h3>' . s289_quake_trace(array_slice($t['form'], -6), (int) $t['team']['id'], $t['team']['name'], true) . '<p><b>' . (int) $t['points'] . '</b>/' . 3 * $t['games'] . ' điểm<small>nhà ' . esc_html(implode('-', $t['home'])) . '</small><small>khách ' . esc_html(implode('-', $t['away'])) . '</small></p></li>';
    }
    return $html === '' ? '' : '<ol class="s289-station-list">' . $html . '</ol><p class="s289-notehint">Trận gần nhất ở bên phải. Kim lệch tối đa 4 bàn. Sân nhà, sân khách ghi thắng-hoà-thua cả mùa.</p>';
}

function s289_quake_needle(array $e, int $size = 1): string
{
    $gap = $e['home']['score'] === '' ? 0 : max(-4, min(4, (int) $e['away']['score'] - (int) $e['home']['score']));
    $x = 50 + $gap * 10;
    return '<svg class="s289-needle" viewBox="0 0 100 40" width="' . 100 * $size . '" height="' . 40 * $size . '" aria-hidden="true"><path class="s289-needle-scale" d="M10 4v7M20 4v4M30 4v7M40 4v4M50 4v10M60 4v4M70 4v7M80 4v4M90 4v7M10 4h80"/><path class="s289-needle-arm" d="M47 40L' . $x . ' 9L53 40z"/></svg>';
}

function s289_ui_event(array $e): string
{
    $show = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t, string $k) => '<span class="s289-reading-' . $k . ($t['win'] ? ' s289-reading-won' : '') . '">' . s289_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s289_event_open($e, 's289-reading') . $team($e['home'], 'home') . '<span class="s289-reading-mid">' . s289_quake_needle($e) . '<b>' . ($show ? esc_html($e['home']['score'] . '-' . $e['away']['score']) : s289_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? s289_time('d/m', $e['ts']) : $e['label']) . '</small></span>' . $team($e['away'], 'away') . s289_event_close($e);
}

function s289_ui_post(array $p): string
{
    return '<article class="s289-logline"><time datetime="' . esc_attr(s289_time('c', $p['ts'])) . '">' . esc_html(s289_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s289_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s289-leaf-head">' . s289_crumbs() . '<h1 class="s289-leaf-title">' . esc_html($title) . '</h1><svg class="s289-leaf-line" viewBox="0 0 1200 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 17h60l5-10 7 24 8-30 8 26 5-10h1107"/></svg>' . ($lead !== '' ? '<p class="s289-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s289_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div>' . s289_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s289_time('d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s289-meterbox s289-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s289-meterbox-dial">' . s289_quake_needle($e, 3) . '<strong>' . esc_html($e['home']['score'] === '' ? s289_time('H:i', $e['ts']) : $e['home']['score'] . '-' . $e['away']['score']) . '</strong><span>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . ($e['note'] !== '' ? ', ' . esc_html(mb_strtolower($e['note'])) : '') . '</span></div>' . $side($e['away']) . '<p>' . esc_html(implode(', ', $meta)) . '</p></div>';
}
