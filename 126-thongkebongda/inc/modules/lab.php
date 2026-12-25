<?php
defined('ABSPATH') || exit;

function s281_lab_ready(): void
{
    $ids = array_map('intval', S281_SITE['top_leagues']);
    $year = (int) (s281_fb_leagues()['items'][$ids[0]]['season'] ?? 0);
    S281_Feed::many(array_merge(
        array_map(fn ($id) => "football/standings/$id.json", $ids),
        $year ? array("football/leagues/{$ids[0]}/$year.json") : array(),
        array(s281_fb_path('fixtures', s281_day(-1)))
    ));
}

function s281_lab_tubes(): array
{
    $items = array();
    $feed = array('state' => 'empty', 'at' => 0);
    foreach (S281_SITE['top_leagues'] as $id) {
        $table = s281_fb_table((int) $id);
        $feed = $table['at'] ? $table : ($feed['at'] ? $feed : $table);
        $goals = $games = 0;
        foreach ($table['items'] as $group) {
            $goals += array_sum(array_map('intval', array_column($group['rows'], 'gf')));
            $games += array_sum(array_map('intval', array_column($group['rows'], 'pl'))) / 2;
        }
        if ($games) {
            $items[] = array('id' => (int) $id, 'name' => $table['league']['name'], 'games' => (int) $games, 'goals' => $goals, 'value' => $goals / $games);
        }
    }
    usort($items, fn ($a, $b) => $b['value'] <=> $a['value']);
    return s281_list($items, $feed);
}

function s281_lab_tube(array $t): string
{
    $y = fn (float $v) => round(258 - $v * 58, 1);
    $ticks = '';
    foreach (array(0, 1, 2, 3, 4) as $v) {
        $ticks .= '<path d="M76 ' . $y($v) . 'h12"/><text x="93" y="' . ($y($v) + 4.5) . '">' . $v . '</text>';
        $ticks .= $v < 4 ? '<path d="M76 ' . $y($v + 0.5) . 'h7"/>' : '';
    }
    $level = $y(min(4.2, $t['value']));
    $url = s281_url('stats', array($t['id'], $t['name']));
    $body = '<svg viewBox="0 0 110 296" role="img" aria-label="' . esc_attr($t['name'] . ': ' . s281_number($t['value'], 2) . ' bàn mỗi trận') . '"><path class="s281-tube-fill" d="M30 ' . $level . 'h40V262a20 20 0 0 1-40 0z"/><path class="s281-tube-top" d="M30 ' . $level . 'h40"/><path class="s281-tube-glass" d="M20 8h60M30 8v254a20 20 0 0 0 40 0V8" fill="none"/><g class="s281-tube-scale">' . $ticks . '</g></svg><b>' . s281_number($t['value'], 2) . '</b><span>' . esc_html($t['name']) . '</span><small>' . $t['goals'] . ' bàn, ' . $t['games'] . ' trận</small>';
    return '<li>' . ($url !== '' ? '<a href="' . esc_url($url) . '">' . $body . '</a>' : '<div>' . $body . '</div>') . '</li>';
}

function s281_lab_marks(array $events): array
{
    $done = array_values(array_filter(s281_fb_counted($events), fn ($e) => $e['state'] === 'ft' && $e['home']['score'] !== ''));
    $n = count($done);
    if (!$n) {
        return array();
    }
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $gap = fn ($e) => abs((int) $e['home']['score'] - (int) $e['away']['score']);
    $t = s281_fb_totals($done);
    $part = fn (callable $test) => round(100 * count(array_filter($done, $test)) / $n) . '%';
    $back = function ($e): bool {
        $half = (int) $e['half'][0] <=> (int) $e['half'][1];
        $end = (int) $e['home']['score'] <=> (int) $e['away']['score'];
        return $half * $end < 0;
    };
    $first = $t['goals'] ? round(100 * $t['first'] / $t['goals']) : 0;
    return array(
        array('Tr', 'Trận đã chốt', 'game', $n),
        array('Bt', 'Bàn mỗi trận', 'goal', s281_number($t['goals'] / $n, 2)),
        array('Cl', 'Trận còn lại', 'game', count(s281_event_pick($events, 'ns'))),
        array('Sl', 'Có đội sạch lưới', 'game', $part(fn ($e) => !(int) $e['home']['score'] || !(int) $e['away']['score'])),
        array('T1', 'Trên 1,5 bàn', 'goal', $part(fn ($e) => $sum($e) > 1)),
        array('T2', 'Trên 2,5 bàn', 'goal', $part(fn ($e) => $sum($e) > 2)),
        array('T3', 'Trên 3,5 bàn', 'goal', $part(fn ($e) => $sum($e) > 3)),
        array('Nd', 'Ngược dòng thắng', 'game', $part($back)),
        array('Hk', 'Hơn một bàn', 'game', $part(fn ($e) => $gap($e) === 1)),
        array('Cn', 'Chủ nhà thắng', 'end', $part(fn ($e) => $e['home']['win'])),
        array('Ho', 'Hai đội hoà', 'end', $part(fn ($e) => !$gap($e))),
        array('Kt', 'Khách thắng', 'end', $part(fn ($e) => $e['away']['win'])),
        array('Cg', 'Hai đội cùng ghi', 'goal', $part(fn ($e) => (int) $e['home']['score'] && (int) $e['away']['score'])),
        array('H1', 'Bàn ở hiệp một', 'goal', $first . '%'),
        array('H2', 'Bàn ở hiệp hai', 'goal', ($t['goals'] ? 100 - $first : 0) . '%'),
        array('Kb', 'Trận không bàn', 'goal', $part(fn ($e) => !$sum($e))),
        array('Tn', 'Thắng từ ba bàn', 'game', $part(fn ($e) => $gap($e) > 2)),
    );
}

function s281_lab_table(array $marks): string
{
    $html = '';
    foreach ($marks as $i => [$sign, $name, $kind, $value]) {
        $html .= '<div class="s281-atom s281-atom-' . $kind . '"><i aria-hidden="true">' . ($i + 1) . '</i><b aria-hidden="true">' . $sign . '</b><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<dl class="s281-atoms">' . $html . '</dl>';
}

function s281_lab_beaker(array $events): string
{
    $n = s281_fb_totals(s281_fb_counted($events));
    $y = 250;
    $fill = $text = '';
    foreach (array('home' => 'Chủ nhà thắng', 'draw' => 'Hoà', 'away' => 'Khách thắng') as $key => $name) {
        $p = 100 * $n[$key] / $n['done'];
        $h = 2.2 * $p;
        $y -= $h;
        $fill .= '<rect class="s281-mix-' . $key . '" x="62" y="' . round($y, 1) . '" width="176" height="' . round(max(0, $h - 2), 1) . '"/>';
        $text .= '<text class="s281-mix-name" x="262" y="' . round($y + $h / 2 - 2, 1) . '">' . $name . '</text><text class="s281-mix-value" x="262" y="' . round($y + $h / 2 + 20, 1) . '">' . round($p) . '%, ' . $n[$key] . ' trận</text>';
    }
    $ticks = '';
    foreach (range(0, 100, 10) as $v) {
        $ticks .= '<path d="M62 ' . (250 - 2.2 * $v) . 'h' . ($v % 50 ? 12 : 22) . '"/>' . ($v % 50 ? '' : '<text x="50" y="' . (255 - 2.2 * $v) . '">' . $v . '%</text>');
    }
    return '<svg class="s281-mix" viewBox="0 0 420 270" role="img" aria-label="Tỷ lệ chủ nhà thắng, hoà và khách thắng">' . $fill . '<path class="s281-mix-glass" d="M48 12c10 0 14 4 14 14v212a14 14 0 0 0 14 14h148a14 14 0 0 0 14-14V14" fill="none"/><g class="s281-mix-ticks">' . $ticks . '</g>' . $text . '</svg>';
}

function s281_lab_spectrum(array $events): string
{
    $count = array_fill(0, 8, 0);
    foreach (s281_fb_counted($events) as $e) {
        if ($e['state'] === 'ft' && $e['home']['score'] !== '') {
            $count[min(7, (int) $e['home']['score'] + (int) $e['away']['score'])]++;
        }
    }
    $max = max(1, max($count));
    $bars = '';
    foreach ($count as $i => $n) {
        $h = 170 * $n / $max;
        $x = 12 + $i * 66;
        $bars .= '<rect x="' . $x . '" y="' . round(206 - $h, 1) . '" width="44" height="' . round($h, 1) . '"/><text x="' . ($x + 22) . '" y="' . round(198 - $h, 1) . '" class="s281-wave-value">' . $n . '</text><text x="' . ($x + 22) . '" y="228">' . ($i === 7 ? '7+' : $i) . '</text>';
    }
    return '<svg class="s281-wave" viewBox="0 0 540 262" role="img" aria-label="Số trận theo tổng bàn thắng">' . $bars . '<path d="M4 206.500h532"/><text x="270" y="255" class="s281-wave-axis">tổng số bàn trong trận</text></svg>';
}

function s281_lab_map(array $teams): string
{
    $teams = array_values(array_filter($teams, fn ($t) => $t['pl'] > 0));
    if (count($teams) < 4) {
        return '';
    }
    $dots = array_map(fn ($t) => array('name' => $t['team']['name'], 'a' => $t['gf'] / $t['pl'], 'b' => $t['ga'] / $t['pl']), $teams);
    $edge = fn (string $k) => array(floor(min(array_column($dots, $k)) * 4) / 4, ceil(max(array_column($dots, $k)) * 4) / 4);
    [$a0, $a1] = $edge('a');
    [$b0, $b1] = $edge('b');
    $x = fn ($v) => round(70 + 1000 * ($v - $a0) / max(0.25, $a1 - $a0), 1);
    $y = fn ($v) => round(30 + 400 * ($v - $b0) / max(0.25, $b1 - $b0), 1);
    $grid = $html = '';
    for ($v = $a0; $v <= $a1 + 0.01; $v += 0.25) {
        $grid .= '<path d="M' . $x($v) . ' 30v400"/><text x="' . $x($v) . '" y="452" text-anchor="middle">' . s281_number($v, 2) . '</text>';
    }
    for ($v = $b0; $v <= $b1 + 0.01; $v += 0.25) {
        $grid .= '<path d="M70 ' . $y($v) . 'h1000"/><text x="60" y="' . ($y($v) + 5) . '" text-anchor="end">' . s281_number($v, 2) . '</text>';
    }
    usort($dots, fn ($p, $q) => $p['b'] <=> $q['b']);
    $used = array();
    foreach ($dots as $d) {
        $cx = $x($d['a']);
        $cy = $y($d['b']);
        $w = 9 * mb_strlen($d['name']);
        $spot = array($cx + 13, $cy + 5, 'start');
        foreach (array(array($cx + 13, $cy + 5, 'start'), array($cx - 13, $cy + 5, 'end'), array($cx, $cy - 14, 'middle'), array($cx, $cy + 26, 'middle')) as $try) {
            $left = $try[2] === 'start' ? $try[0] : ($try[2] === 'end' ? $try[0] - $w : $try[0] - $w / 2);
            $clash = $left < 72 || $left + $w > 1100;
            foreach ($used as [$l, $t, $r]) {
                $clash = $clash || ($left < $r && $left + $w > $l && abs($t - $try[1]) < 17);
            }
            foreach ($dots as $o) {
                $clash = $clash || ($o !== $d && $x($o['a']) > $left - 8 && $x($o['a']) < $left + $w + 8 && abs($y($o['b']) + 5 - $try[1]) < 20);
            }
            if (!$clash) {
                $spot = $try;
                break;
            }
        }
        $left = $spot[2] === 'start' ? $spot[0] : ($spot[2] === 'end' ? $spot[0] - $w : $spot[0] - $w / 2);
        $used[] = array($left, $spot[1], $left + $w);
        $html .= '<g><title>' . esc_html($d['name'] . ': ghi ' . s281_number($d['a'], 2) . ', thủng ' . s281_number($d['b'], 2) . ' bàn mỗi trận') . '</title><circle cx="' . $cx . '" cy="' . $cy . '" r="8"/><text x="' . $spot[0] . '" y="' . $spot[1] . '" text-anchor="' . $spot[2] . '">' . esc_html($d['name']) . '</text></g>';
    }
    return '<div class="s281-scroller"><svg class="s281-plot" viewBox="0 0 1110 484" role="img" aria-label="Bàn ghi và bàn thủng mỗi trận của từng đội"><g class="s281-plot-grid">' . $grid . '</g><text class="s281-plot-axis" x="570" y="478" text-anchor="middle">bàn ghi mỗi trận, càng sang phải càng công mạnh</text><text class="s281-plot-axis" x="70" y="18">bàn thủng mỗi trận, càng lên cao càng thủ chắc</text><g class="s281-plot-dots">' . $html . '</g></svg></div>';
}

function s281_lab_fresh(int $max): array
{
    $items = array();
    $top = array_flip(S281_SITE['top_leagues']);
    $list = array('state' => 'empty', 'at' => 0);
    foreach (array(0, -1) as $shift) {
        $day = s281_fb_day(s281_day($shift));
        $list = $day['at'] ? $day : ($list['at'] ? $list : $day);
        $items = array_merge($items, s281_event_pick($day['items'], 'ft'));
    }
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], -$a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], -$b['ts']));
    $items = array_slice($items, 0, $max);
    usort($items, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return s281_list($items, $list);
}
