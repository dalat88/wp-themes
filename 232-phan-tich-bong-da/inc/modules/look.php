<?php
defined('ABSPATH') || exit;

function s133_magnet(array $team, int $size = 34): string
{
    return '<span class="s133-magnet">' . s133_logo($team, $size) . '</span>';
}

function s133_ui_event(array $e): string
{
    $score = s133_event_score($e, ':');
    $side = fn (array $t) => '<span class="s133-playbtn-team' . ($t['win'] ? ' s133-playbtn-won' : '') . '">' . s133_magnet($t) . '<span>' . esc_html($t['name']) . '</span></span>';
    $day = s133_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    return s133_event_open($e, 's133-playbtn')
        . $side($e['home'])
        . '<span class="s133-playbtn-mid"><b>' . esc_html($score === ':' ? s133_time('H:i', $e['ts']) : $score) . '</b><svg viewBox="0 0 80 14" aria-hidden="true"><path d="M2 7h72M67 2l8 5-8 5"/></svg><small>' . esc_html(in_array($e['state'], array('ns', 'ft'), true) ? $day : $e['label']) . '</small></span>'
        . $side($e['away'])
        . s133_event_close($e);
}

function s133_ui_post(array $p): string
{
    return '<article class="s133-step"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s133_time('c', $p['ts'])) . '">' . esc_html(s133_time('d/m', $p['ts'])) . '</time></p></a></article>';
}

function s133_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s133-document-head">' . s133_crumbs() . '<h1 class="s133-document-title">' . esc_html($title) . '</h1><svg class="s133-stroke" viewBox="0 0 360 18" preserveAspectRatio="none" aria-hidden="true"><path d="M4 11C70 4 150 6 220 8s96 4 136-2"/></svg>' . ($lead !== '' ? '<p class="s133-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s133_spots(array $teams): array
{
    $spots = array();
    foreach ($teams as $id => $t) {
        if ($t['pl'] < 3) {
            continue;
        }
        $last = array_slice($t['form'], -6);
        $gf = $ga = 0;
        foreach ($last as $f) {
            $us = $f['e']['home']['id'] === $t['team']['id'] ? 'home' : 'away';
            $gf += (int) $f['e'][$us]['score'];
            $ga += (int) $f['e'][$us === 'home' ? 'away' : 'home']['score'];
        }
        $n = count($last);
        $spots[$id] = array('team' => $t['team'], 'gf' => $t['gf'] / $t['pl'], 'ga' => $t['ga'] / $t['pl'], 'gf6' => $gf / $n, 'ga6' => $ga / $n);
    }
    return $spots;
}

function s133_place(array $spots, int $w, int $h, bool $tall): array
{
    $gf = array_column($spots, 'gf');
    $ga = array_column($spots, 'ga');
    $at = function (float $v, array $all, int $from, int $to): float {
        $low = min($all);
        $wide = max($all) - $low ?: 1;
        return $from + ($to - $from) * max(-0.06, min(1.06, ($v - $low) / $wide));
    };
    $pad = $tall ? 42 : 84;
    $point = fn (float $f, float $a) => $tall
        ? array($at($a, $ga, $w - $pad, $pad), $at($f, $gf, $h - 70, 70))
        : array($at($f, $gf, $pad, $w - $pad), $at($a, $ga, 62, $h - 62));
    foreach ($spots as $id => $s) {
        [$spots[$id]['x'], $spots[$id]['y']] = $point($s['gf'], $s['ga']);
        [$spots[$id]['tx'], $spots[$id]['ty']] = $point($s['gf6'], $s['ga6']);
        $spots[$id]['move'] = hypot($spots[$id]['tx'] - $spots[$id]['x'], $spots[$id]['ty'] - $spots[$id]['y']);
    }
    $gap = $tall ? 46 : 60;
    $ids = array_keys($spots);
    for ($turn = 0; $turn < 80; $turn++) {
        foreach ($ids as $i => $a) {
            foreach (array_slice($ids, $i + 1) as $b) {
                $dx = $spots[$b]['x'] - $spots[$a]['x'];
                $dy = $spots[$b]['y'] - $spots[$a]['y'];
                $far = hypot($dx, $dy) ?: 0.1;
                if ($far < $gap) {
                    $push = ($gap - $far) / 2 / $far;
                    $dx = $dx ?: 0.1;
                    $spots[$a]['x'] = max(34, min($w - 34, $spots[$a]['x'] - $dx * $push));
                    $spots[$a]['y'] = max(34, min($h - 34, $spots[$a]['y'] - $dy * $push));
                    $spots[$b]['x'] = max(34, min($w - 34, $spots[$b]['x'] + $dx * $push));
                    $spots[$b]['y'] = max(34, min($h - 34, $spots[$b]['y'] + $dy * $push));
                }
            }
        }
    }
    return $spots;
}

function s133_chalk_field(int $w, int $h, bool $tall): string
{
    $cx = $w / 2;
    $cy = $h / 2;
    $line = '<rect x="8" y="8" width="' . ($w - 16) . '" height="' . ($h - 16) . '"/>';
    if ($tall) {
        $line .= '<path d="M8 ' . $cy . 'H' . ($w - 8) . 'M' . ($cx - 100) . ' 8v96h200V8M' . ($cx - 100) . ' ' . ($h - 8) . 'v-96h200v96M' . ($cx - 46) . ' 8v34h92V8M' . ($cx - 46) . ' ' . ($h - 8) . 'v-34h92v34"/><circle cx="' . $cx . '" cy="' . $cy . '" r="58"/>';
    } else {
        $line .= '<path d="M' . $cx . ' 8V' . ($h - 8) . 'M8 ' . ($cy - 150) . 'h150v300H8M' . ($w - 8) . ' ' . ($cy - 150) . 'h-150v300h150M8 ' . ($cy - 66) . 'h52v132H8M' . ($w - 8) . ' ' . ($cy - 66) . 'h-52v132h52"/><circle cx="' . $cx . '" cy="' . $cy . '" r="84"/>';
    }
    return '<g class="s133-inputrow-line">' . $line . '</g>';
}

function s133_field(array $teams, string $league, bool $tall): string
{
    [$w, $h] = $tall ? array(400, 720) : array(1200, 600);
    $spots = s133_spots($teams);
    if (count($spots) < 4) {
        return '';
    }
    $spots = s133_place($spots, $w, $h, $tall);
    $moves = $spots;
    uasort($moves, fn ($a, $b) => $b['move'] <=> $a['move']);
    $arrows = $magnets = '';
    $r = $tall ? 20 : 27;
    foreach (array_slice($moves, 0, $tall ? 4 : 6, true) as $s) {
        $dx = $s['tx'] - $s['x'];
        $dy = $s['ty'] - $s['y'];
        $far = hypot($dx, $dy);
        if ($far < $r + 24) {
            continue;
        }
        $x1 = $s['x'] + $dx / $far * ($r + 4);
        $y1 = $s['y'] + $dy / $far * ($r + 4);
        $bend = 0.14;
        $arrows .= '<path marker-end="url(#s133-popnote-' . ($tall ? 'tall' : 'wide') . ')" d="M' . round($x1) . ' ' . round($y1) . 'Q' . round(($x1 + $s['tx']) / 2 - $dy * $bend) . ' ' . round(($y1 + $s['ty']) / 2 + $dx * $bend) . ' ' . round($s['tx']) . ' ' . round($s['ty']) . '"/>';
    }
    foreach ($spots as $s) {
        $words = $s['team']['name'] . ': ghi ' . s133_number($s['gf'], 2) . ', thủng ' . s133_number($s['ga'], 2) . ' bàn mỗi trận';
        $x = round($s['x'], 1);
        $y = round($s['y'], 1);
        $in = $r * 1.24;
        $pin = '<title>' . esc_html($words) . '</title><circle class="s133-pin-base" cx="' . $x . '" cy="' . $y . '" r="' . $r . '"/>'
            . '<text x="' . $x . '" y="' . ($y + 5) . '">' . esc_html(s133_initials($s['team']['name'])) . '</text>'
            . ($s['team']['logo'] !== '' ? '<circle class="s133-pin-face" cx="' . $x . '" cy="' . $y . '" r="' . ($r - 2) . '"/><image data-crest href="' . esc_url($s['team']['logo']) . '" x="' . round($x - $in / 2, 1) . '" y="' . round($y - $in / 2, 1) . '" width="' . $in . '" height="' . $in . '"/>' : '');
        $magnets .= $s['team']['url'] !== '' ? '<a class="s133-pin" href="' . esc_url($s['team']['url']) . '" aria-label="' . esc_attr($words) . '">' . $pin . '</a>' : '<g class="s133-pin">' . $pin . '</g>';
    }
    $axis = $tall
        ? '<text class="s133-axis" x="200" y="30" text-anchor="middle">ghi nhiều</text><text class="s133-axis" x="200" y="704" text-anchor="middle">ghi ít, càng sang phải càng ít thủng lưới</text>'
        : '<text class="s133-axis" x="1182" y="36" text-anchor="end">ghi nhiều, thủng ít</text><text class="s133-axis" x="18" y="584">ghi ít, thủng nhiều</text>';
    return '<svg class="s133-inputrow s133-inputrow-' . ($tall ? 'tall' : 'wide') . '" viewBox="0 0 ' . $w . ' ' . $h . '" role="group" aria-label="' . esc_attr('Vị trí các đội ' . $league . ' theo số bàn ghi và bàn thủng mỗi trận') . '"><defs><marker id="s133-popnote-' . ($tall ? 'tall' : 'wide') . '" viewBox="0 0 12 12" refX="9" refY="6" markerWidth="11" markerHeight="11" markerUnits="userSpaceOnUse" orient="auto"><path class="s133-inputrow-tip" d="M2 1l8 5-8 5"/></marker></defs>' . s133_chalk_field($w, $h, $tall) . '<g class="s133-inputrow-move">' . $arrows . '</g>' . $magnets . $axis . '</svg>';
}

function s133_team_table(array $teams, int $max = 0): string
{
    $name = $teams ? reset($teams)['team']['name'] : '';
    $map = $max || $name === '' ? '' : '<div class="s133-inputrow-box">' . s133_field($teams, 'của giải', false) . s133_field($teams, 'của giải', true) . '</div>';
    uasort($teams, fn ($a, $b) => $b['gf'] / max(1, $b['pl']) <=> $a['gf'] / max(1, $a['pl']));
    $rows = array();
    foreach ($max ? array_slice($teams, 0, $max) : $teams as $t) {
        $p = max(1, $t['pl']);
        $rows[] = array(s133_who($t['team']), (string) $t['pl'], s133_number($t['gf'] / $p, 2), s133_number($t['ga'] / $p, 2), (string) $t['clean'], round(100 * $t['over'] / $p) . '%', round(100 * $t['both'] / $p) . '%');
    }
    return $map . s133_table(array('Đội', 'Trận', 'Ghi/trận', 'Thủng/trận', 'Sạch lưới', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s133_best(array $teams, string $key, bool $high): array
{
    $teams = array_filter($teams, fn ($t) => $t['pl'] > 2);
    uasort($teams, fn ($a, $b) => ($high ? -1 : 1) * ($a[$key] / $a['pl'] <=> $b[$key] / $b['pl']));
    return array_slice($teams, 0, 5);
}

function s133_best_list(array $teams, string $key): string
{
    $html = '';
    foreach ($teams as $t) {
        $html .= '<li><span>' . esc_html($t['team']['name']) . '</span><b>' . s133_number($t[$key] / $t['pl'], 2) . '</b></li>';
    }
    return '<ol>' . $html . '</ol>';
}

function s133_clash(array $e, array $teams): string
{
    $home = $teams[$e['home']['id']] ?? null;
    $away = $teams[$e['away']['id']] ?? null;
    if (!$home || !$away) {
        return '';
    }
    $rate = fn (array $t, string $key) => $t[$key] / max(1, $t['pl']);
    $arrow = fn (float $v, string $way) => '<svg class="s133-clash-arrow s133-clash-' . $way . '" viewBox="0 0 200 24" preserveAspectRatio="none" aria-hidden="true"><path stroke-width="' . round(2 + 4 * min(3, $v), 1) . '" d="M4 12h176"/><path d="M176 3l18 9-18 9"/></svg>';
    $row = fn (array $a, array $b, string $way) => '<div class="s133-clash-row"><p><b>' . s133_number($rate($a, 'gf'), 2) . '</b> ' . esc_html($a['team']['name']) . ' ghi mỗi trận</p>' . $arrow($rate($a, 'gf'), $way) . '<p><b>' . s133_number($rate($b, 'ga'), 2) . '</b> ' . esc_html($b['team']['name']) . ' thủng mỗi trận</p></div>';
    return '<article class="s133-clash"><header>' . s133_magnet($e['home'], 44) . '<div><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($e['home']['name'] . ' và ' . $e['away']['name']) . '</a>' : esc_html($e['home']['name'] . ' và ' . $e['away']['name'])) . '</h3><time datetime="' . esc_attr(s133_time('c', $e['ts'])) . '">' . esc_html(s133_weekday(s133_time('Y-m-d', $e['ts'])) . ' ' . s133_time('d/m, H:i', $e['ts'])) . '</time></div>' . s133_magnet($e['away'], 44) . '</header>' . $row($home, $away, 'right') . $row($away, $home, 'left') . '</article>';
}
