<?php
defined('ABSPATH') || exit;

function s240_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t, string $side) => '<span class="s240-datum-' . $side . ($t['win'] ? ' s240-datum-won' : '') . '">' . s240_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $e['state'] === 'ns' ? s240_weekday(s240_time('Y-m-d', $e['ts']), true) . ' ' . s240_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s240_time('d/m/Y', $e['ts']) : $e['label']);
    return s240_event_open($e, 's240-datum') . '<small>' . esc_html($small) . '</small>' . $name($e['home'], 'home') . '<b>' . esc_html($score ? $e['home']['score'] . '–' . $e['away']['score'] : ($e['state'] === 'ns' ? s240_time('H:i', $e['ts']) : '–')) . '</b>' . $name($e['away'], 'away') . s240_event_close($e);
}

function s240_ui_post(array $p): string
{
    return '<article class="s240-item"><time datetime="' . esc_attr(s240_time('c', $p['ts'])) . '">' . esc_html(s240_time('d/m/Y', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s240_page_head(string $title, string $lead = '', string $side = ''): string
{
    $no = array_search(s240_view()['key'], array('stats', 'shapes', 'best', 'tips', 'records', 'form', 'standings'), true);
    return '<header class="s240-document-head">' . s240_crumbs() . '<h1 class="s240-document-title">' . ($no === false ? '' : '<span>1.' . ($no + 1) . '</span> ') . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s240-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s240_chance(array $percent, array $names): string
{
    $x = 0;
    $bars = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $w = 4 * $percent[$i];
        $bars .= '<rect class="s240-share-' . $side . '" x="' . round($x, 1) . '" y="0" width="' . round(max(0, $w - 2), 1) . '" height="22"/>';
        $x += $w;
    }
    $keys = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $keys .= '<li class="s240-share-' . $side . '"><span>' . esc_html($names[$i]) . '</span><b>' . s240_number($percent[$i], 1) . '%</b></li>';
    }
    return '<div class="s240-share"><svg viewBox="0 0 400 48" aria-hidden="true">' . $bars . '<path d="M0.500 28v6M200 28v6M399.500 28v6M0 31h400"/><text x="0" y="47">0</text><text x="200" y="47">50</text><text x="400" y="47">100%</text></svg><ul>' . $keys . '</ul></div>';
}

function s240_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<li>' . s240_logo($t, 48) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($score ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</li>';
    $rows = array_filter(array('Giải' => $e['league']['name'], 'Vòng' => $e['round'], 'Bóng lăn' => s240_time('H:i d/m/Y', $e['ts']), 'Trạng thái' => $e['state'] === 'ns' ? 'Chưa đá' : $e['label'], 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Chi tiết' => $e['note']));
    $list = '';
    foreach ($rows as $name => $value) {
        $list .= '<div><dt>' . $name . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s240-subject s240-is-' . $e['state'] . '"><ul>' . $team($e['home']) . $team($e['away']) . '</ul><dl>' . $list . '</dl></div>';
}

function s240_rates(array $teams): array
{
    $out = array();
    foreach (s240_form_rows($teams) as $t) {
        if ($t['pl'] < 3) {
            continue;
        }
        $points = 3 * ($t['home'][0] + $t['away'][0]) + $t['home'][1] + $t['away'][1];
        $out[$t['team']['id']] = array('team' => $t['team'], 'gf' => $t['gf'] / $t['pl'], 'ga' => $t['ga'] / $t['pl'], 'ppg' => $points / $t['pl'], 'late' => $t['points'] / max(1, $t['games']));
    }
    return $out;
}

function s240_shift(array $rates): array
{
    usort($rates, fn ($a, $b) => $b['late'] - $b['ppg'] <=> $a['late'] - $a['ppg']);
    return count($rates) > 8 ? array_merge(array_slice($rates, 0, 4), array_slice($rates, -4)) : $rates;
}

function s240_corner(array $rates): string
{
    usort($rates, fn ($a, $b) => $b['gf'] - $b['ga'] <=> $a['gf'] - $a['ga']);
    $top = $rates[0];
    $low = end($rates);
    return $top['team']['name'] . ' có hiệu số tốt nhất, ' . s240_number($top['gf'] - $top['ga'], 2) . ' bàn mỗi trận. ' . $low['team']['name'] . ' kém nhất, ' . str_replace('-', '−', s240_number($low['gf'] - $low['ga'], 2)) . '.';
}

function s240_plot_leagues(array $leagues): string
{
    $high = (int) ceil(max(array_column($leagues, 'mean')));
    $at = fn (float $v) => round(230 + 400 * $v / $high, 1);
    $bottom = 20 + 46 * count($leagues);
    $html = '';
    foreach (range(0, $high) as $v) {
        $html .= '<path class="s240-axis" d="M' . $at($v) . ' 12V' . $bottom . '"/><text class="s240-tick" x="' . $at($v) . '" y="' . ($bottom + 20) . '">' . $v . ($v ? '' : ' bàn') . '</text>';
    }
    foreach ($leagues as $i => $l) {
        $y = 38 + 46 * $i;
        $html .= '<g' . ($i ? '' : ' class="s240-foremost"') . '><text x="0" y="' . ($y + 6) . '">' . esc_html($l['name']) . '</text><path class="s240-stem" d="M230 ' . $y . 'H' . $at($l['mean']) . '"/><circle cx="' . $at($l['mean']) . '" cy="' . $y . '" r="8"/><text class="s240-value" x="' . ($at($l['mean']) + 16) . '" y="' . ($y + 6) . '">' . s240_number($l['mean'], 2) . '</text></g>';
    }
    return '<div class="s240-scroller"><svg class="s240-plot s240-plot-fit" viewBox="0 0 700 ' . ($bottom + 30) . '" role="img" aria-label="Số bàn trung bình mỗi trận của từng giải, số liệu có trong hình">' . $html . '</svg></div>';
}

function s240_table_leagues(array $leagues): string
{
    $rows = array();
    foreach ($leagues as $l) {
        $share = fn (string $key) => round(100 * $l[$key] / $l['done']) . '%';
        $rows[] = array(esc_html($l['name']), $l['done'], $share('home'), $share('draw'), $share('away'), $share('over'), $share('both'));
    }
    return s240_table(array('Giải', 'Trận', 'Nhà thắng', 'Hoà', 'Khách thắng', 'Trên 2,5', 'Cùng ghi'), $rows);
}

function s240_plot_teams(array $rates): string
{
    $gf = array_column($rates, 'gf');
    $ga = array_column($rates, 'ga');
    [$x0, $x1, $y0, $y1] = array(floor(min($gf) * 2) / 2, ceil(max($gf) * 2) / 2, floor(min($ga) * 2) / 2, ceil(max($ga) * 2) / 2);
    $at = fn (float $f, float $a) => array(round(56 + 620 * ($f - $x0) / ($x1 - $x0), 1), round(24 + 430 * ($a - $y0) / ($y1 - $y0), 1));
    $html = '';
    for ($v = $x0; $v <= $x1 + .001; $v += .5) {
        [$x] = $at($v, $y0);
        $html .= '<path class="s240-axis" d="M' . $x . ' 24v430"/><text class="s240-tick" x="' . $x . '" y="476">' . s240_number($v, 1) . '</text>';
    }
    for ($v = $y0; $v <= $y1 + .001; $v += .5) {
        [, $y] = $at($x0, $v);
        $html .= '<path class="s240-axis" d="M56 ' . $y . 'h620"/><text class="s240-tick s240-tick-side" x="46" y="' . ($y + 5) . '">' . s240_number($v, 1) . '</text>';
    }
    [$mx, $my] = $at(array_sum($gf) / count($gf), array_sum($ga) / count($ga));
    $html .= '<path class="s240-mean" d="M' . $mx . ' 24v430M56 ' . $my . 'h620"/><text class="s240-axis-name" x="676" y="498">Bàn ghi mỗi trận</text><text class="s240-axis-name s240-axis-top" x="56" y="14">Bàn thủng mỗi trận</text>';
    $far = $rates;
    usort($far, fn ($a, $b) => abs($at($b['gf'], $b['ga'])[0] - $mx) + abs($at($b['gf'], $b['ga'])[1] - $my) <=> abs($at($a['gf'], $a['ga'])[0] - $mx) + abs($at($a['gf'], $a['ga'])[1] - $my));
    $dots = array_map(fn ($t) => $at($t['gf'], $t['ga']), $far);
    $used = array();
    $text = '';
    foreach ($far as $i => $t) {
        [$x, $y] = $dots[$i];
        $html .= '<circle class="s240-speck' . ($x > $mx && $y < $my ? ' s240-speck-good' : ($x < $mx && $y > $my ? ' s240-speck-bad' : '')) . '" cx="' . $x . '" cy="' . $y . '" r="7"><title>' . esc_html($t['team']['name'] . ': ghi ' . s240_number($t['gf'], 2) . ', thủng ' . s240_number($t['ga'], 2)) . '</title></circle>';
        $w = 7.8 * mb_strlen($t['team']['name']);
        foreach (array(array($x + 12, $x + 12, $y), array($x - 12 - $w, $x - 12, $y), array($x - $w / 2, $x, $y + 20), array($x - $w / 2, $x, $y - 19)) as $side => [$left, $anchor, $line]) {
            $box = array($left, $line - 8, $left + $w, $line + 8);
            $clash = $box[0] < 58 || $box[2] > 698;
            foreach ($used as $u) {
                $clash = $clash || ($box[0] < $u[2] && $box[2] > $u[0] && $box[1] < $u[3] && $box[3] > $u[1]);
            }
            foreach ($dots as $k => [$dx, $dy]) {
                $clash = $clash || ($k !== $i && $dx > $box[0] - 8 && $dx < $box[2] + 8 && $dy > $box[1] - 5 && $dy < $box[3] + 5);
            }
            if (!$clash) {
                $used[] = $box;
                $text .= '<text class="s240-moniker' . array('', ' s240-moniker-left', ' s240-moniker-mid', ' s240-moniker-mid')[$side] . '" x="' . $anchor . '" y="' . ($line + 5) . '">' . esc_html($t['team']['name']) . '</text>';
                break;
            }
        }
    }
    return '<div class="s240-scroller" tabindex="0" role="region" aria-label="Hình 2, cuộn ngang được"><svg class="s240-plot" viewBox="0 0 700 504" role="img" aria-label="Biểu đồ điểm: bàn ghi và bàn thủng mỗi trận của từng đội">' . $html . $text . '</svg></div>';
}

function s240_plot_shift(array $rows): string
{
    $at = fn (float $v) => round(230 + 120 * $v, 1);
    $bottom = 20 + 40 * count($rows);
    $html = '';
    foreach (range(0, 3) as $v) {
        $html .= '<path class="s240-axis" d="M' . $at($v) . ' 10V' . $bottom . '"/><text class="s240-tick" x="' . $at($v) . '" y="' . ($bottom + 20) . '">' . $v . ' điểm</text>';
    }
    foreach ($rows as $i => $t) {
        $y = 34 + 40 * $i;
        $up = $t['late'] >= $t['ppg'];
        $gap = $t['late'] - $t['ppg'];
        $html .= '<g class="s240-turn-' . ($up ? 'up' : 'down') . '"><text x="0" y="' . ($y + 6) . '">' . esc_html($t['team']['name']) . '</text><path class="s240-stem" d="M' . $at($t['ppg']) . ' ' . $y . 'H' . $at($t['late']) . '"/><circle class="s240-hollow" cx="' . $at($t['ppg']) . '" cy="' . $y . '" r="6"/><circle cx="' . $at($t['late']) . '" cy="' . $y . '" r="7"/><text class="s240-value" x="700" y="' . ($y + 6) . '">' . ($gap >= 0 ? '+' : '−') . s240_number(abs($gap), 2) . '</text></g>';
    }
    return '<div class="s240-scroller"><svg class="s240-plot s240-plot-fit" viewBox="0 0 700 ' . ($bottom + 30) . '" role="img" aria-label="Thay đổi điểm mỗi trận của từng đội, số chênh lệch ghi ở cuối dòng">' . $html . '</svg></div>';
}

function s240_table_next(array $events, array $rates): string
{
    $rows = array();
    foreach ($events as $e) {
        $pair = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
        $cell = fn (string $side) => isset($rates[$e[$side]['id']]) ? s240_number($rates[$e[$side]['id']]['gf'], 2) . ' / ' . s240_number($rates[$e[$side]['id']]['ga'], 2) : '–';
        $rows[] = array($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $pair . '</a>' : $pair, esc_html(s240_time('H:i d/m', $e['ts'])), $cell('home'), $cell('away'));
    }
    return s240_table(array('Cặp đấu', 'Giờ', 'Chủ nhà', 'Khách'), $rows);
}
