<?php
defined('ABSPATH') || exit;

function s234_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s234-pair-won"' : '') . '>' . s234_logo($t, 20) . esc_html($t['name']) . '</span>';
    $small = $e['state'] === 'ns' ? s234_weekday(s234_time('Y-m-d', $e['ts']), true) . ' ' . s234_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s234_time('d/m/Y', $e['ts']) : $e['label']);
    return s234_event_open($e, 's234-pair') . '<span class="s234-pair-names">' . $name($e['home']) . $name($e['away']) . '</span><svg class="s234-pair-brace" viewBox="0 0 16 56" preserveAspectRatio="none" aria-hidden="true"><path d="M2 2c9 0 5 24 13 26-8 2-4 26-13 26"/></svg><span class="s234-pair-end"><b>' . esc_html($score ? $e['home']['score'] . '–' . $e['away']['score'] : ($e['state'] === 'ns' ? s234_time('H:i', $e['ts']) : '–')) . '</b><small>' . esc_html($small) . '</small></span>' . s234_event_close($e);
}

function s234_ui_post(array $p): string
{
    return '<article class="s234-sheet-post"><time datetime="' . esc_attr(s234_time('c', $p['ts'])) . '">' . esc_html(s234_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s234_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s234-canvas-head">' . s234_crumbs() . '<div class="s234-canvas-plate"><h1 class="s234-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s234-canvas-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s234_chance(array $percent, array $names): string
{
    $x = array(60, 200, 340);
    $dots = $keys = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $dots .= '<circle class="s234-cell-' . $side . '" cx="' . $x[$i] . '" cy="50" r="' . round(8 + 4.2 * sqrt($percent[$i]), 1) . '"/>';
        $keys .= '<li><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<div class="s234-cells"><svg viewBox="0 0 400 100" aria-hidden="true"><path class="s234-cells-vein" d="M4 50c30-22 60 20 96 0s70 18 100 0 66 18 100 0 66 20 96 0"/>' . $dots . '</svg><ul>' . $keys . '</ul></div>';
}

function s234_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $who = fn (array $t) => '<div>' . s234_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $rows = array(array('Giải', $e['league']['name'] . ($e['round'] !== '' ? ', ' . s234_small_first($e['round']) : '')), array('Giờ đá', s234_time('H:i d/m/Y', $e['ts'])), array('Sân', $e['venue']), array('Trọng tài', $m['referee']));
    $list = '';
    foreach ($rows as [$name, $value]) {
        $list .= $value === '' ? '' : '<div><dt>' . $name . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s234-specimen s234-is-' . $e['state'] . '"><div class="s234-specimen-row">' . $who($e['home']) . '<p><strong>' . esc_html($score ? $e['home']['score'] . '–' . $e['away']['score'] : s234_time('H:i', $e['ts'])) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s234_day_label(s234_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</p>' . $who($e['away']) . '</div><dl>' . $list . '</dl></div>';
}

function s234_beads(array $form, array $points, string $side): string
{
    $path = '';
    $html = '';
    foreach ($points as $i => [$x, $y]) {
        $path .= ($i ? ' L' : 'M') . $x . ' ' . $y;
        $res = $form[$i]['res'] ?? '';
        $html .= '<circle class="s234-bead s234-bead-' . ($res === '' ? 'none' : strtolower($res)) . '" cx="' . $x . '" cy="' . $y . '" r="9"/>';
    }
    return '<g class="s234-artery s234-artery-' . $side . '"><path d="' . $path . '"/>' . $html . '</g>';
}

function s234_recent(array $m, string $side): array
{
    $form = array_slice($m['form'][$side], 0, 5);
    $n = array_count_values(array_filter(array_column($form, 'res')));
    $goals = array_sum(array_map(fn ($f) => (int) (explode('-', $f['score'])[$f['home'] ? 0 : 1] ?? 0), $form));
    return array('games' => count($form), 'points' => 3 * ($n['W'] ?? 0) + ($n['D'] ?? 0), 'goals' => $goals);
}

function s234_anatomy(array $m): string
{
    $e = s234_od_join($m['event']);
    $c = $e['chance'] ?: array(0, 0, 0);
    $h = s234_h2h_count($m);
    $a = s234_recent($m, 'home');
    $b = s234_recent($m, 'away');
    $ou = $e['od']['ou'] ?? array();
    $over = $ou ? 100 / (float) $ou[1] / (1 / (float) $ou[1] + 1 / (float) $ou[2]) : 0;
    $score = $e['cs'] ? s234_od_scores($e['cs'], 1) : array();
    $home = $e['home']['name'];
    $away = $e['away']['name'];
    $share = fn (int $i) => $e['chance'] ? round($c[$i]) . '%' : 'chưa có';
    $left = array(
        array('Khớp đối đầu', $h['all'] ? $h['home'] . '–' . $h['draw'] . '–' . $h['away'] : 'chưa có', $h['all'] ? "$home thắng, hoà, $away thắng trong {$h['all']} lần gặp." : 'Hai đội chưa gặp nhau trong nguồn.', 206, 226),
        array('Van hoà', $share(1), 'Khả năng hai đội chia điểm.', 244, 312),
        array("Mạch phong độ $home", $a['games'] ? $a['points'] . ' điểm' : 'chưa có', $a['games'] ? "Từ {$a['games']} trận gần nhất, ghi {$a['goals']} bàn. Hạt đặc là thắng." : 'Nguồn chưa có các trận gần nhất.', 158, 424),
        array('Tim chủ nhà', $share(0), "$home thắng trận.", 252, 494),
    );
    $right = array(
        array('Tim đội khách', $share(2), "$away thắng trận.", 306, 132),
        array("Mạch phong độ $away", $b['games'] ? $b['points'] . ' điểm' : 'chưa có', $b['games'] ? "Từ {$b['games']} trận gần nhất, ghi {$b['goals']} bàn. Hạt rỗng là thua." : 'Nguồn chưa có các trận gần nhất.', 402, 212),
        array('Tỷ số dễ gặp', $score ? (string) key($score) : 'chưa có', $score ? s234_number((float) current($score), 1) . '%, cao nhất trong các tỷ số được mở giá.' : 'Nguồn chưa mở giá tỷ số.', 348, 360),
        array('Cột bàn thắng', $ou ? round($over) . '%' : 'chưa có', $ou ? 'Khả năng có trên ' . str_replace('.', ',', $ou[0]) . ' bàn.' : 'Nguồn chưa có mốc bàn thắng.', 362, 478),
    );
    $lines = $marks = $lists = '';
    foreach (array('left' => $left, 'right' => $right) as $side => $set) {
        $list = '';
        foreach ($set as $i => [$name, $value, $text, $x, $y]) {
            $no = $i + ($side === 'left' ? 1 : 5);
            $row = 78 + 155 * $i;
            $lines .= '<path d="M' . ($side === 'left' ? 0 : 560) . ' ' . $row . 'H' . ($side === 'left' ? 84 : 476) . 'L' . $x . ' ' . $y . '"/><circle cx="' . $x . '" cy="' . $y . '" r="3.5"/>';
            $marks .= '<g class="s234-plate-mark"><circle cx="' . $x . '" cy="' . $y . '" r="14"/><text x="' . $x . '" y="' . ($y + 5) . '">' . $no . '</text></g>';
            $list .= '<li><i>' . $no . '</i><h3>' . esc_html($name) . '</h3><b>' . esc_html((string) $value) . '</b><p>' . esc_html($text) . '</p></li>';
        }
        $lists .= '<ol class="s234-plate-' . $side . '" start="' . ($side === 'left' ? 1 : 5) . '">' . $list . '</ol>';
    }
    $sum = max(1, $h['all']);
    $joint = '<g class="s234-joint"><circle cx="196" cy="214" r="' . round(5 + 14 * $h['home'] / $sum, 1) . '"/><circle cx="214" cy="236" r="' . round(5 + 14 * $h['draw'] / $sum, 1) . '"/><circle cx="222" cy="206" r="' . round(5 + 14 * $h['away'] / $sum, 1) . '"/></g>';
    $bar = round(120 * $over / 100);
    $outline = 'M280 26c86 0 142 60 146 150 2 50-22 88-22 134s24 84 22 134c-4 90-60 150-146 150s-142-60-146-150c-2-50 22-88 22-134s-24-84-22-134C138 86 194 26 280 26z';
    $shell = '<path class="s234-capsule" d="' . $outline . '"/><g class="s234-contour">';
    foreach (range(1, 9) as $k) {
        $in = 1 - .045 * $k;
        $shell .= '<path d="' . $outline . '" transform="translate(' . round(280 * (1 - $in), 2) . ' ' . round(310 * (1 - $in), 2) . ') scale(' . $in . ')"/>';
    }
    $shell .= '</g>';
    $figure = '<svg class="s234-figure" viewBox="0 0 560 620" role="img" aria-label="' . esc_attr("Hình giải phẫu trận $home gặp $away, các số chỉ tới phần chú giải") . '">' . $shell . '<path class="s234-trunk" d="M280 170v280"/>'
        . '<circle class="s234-heart-away" cx="280" cy="172" r="' . round(14 + 6.2 * sqrt($c[2]), 1) . '"/><circle class="s234-heart-draw" cx="280" cy="310" r="' . round(12 + 5 * sqrt($c[1]), 1) . '"/><circle class="s234-heart-home" cx="280" cy="450" r="' . round(14 + 6.2 * sqrt($c[0]), 1) . '"/>'
        . s234_beads($m['form']['away'], array(array(378, 112), array(394, 144), array(400, 178), array(400, 212), array(392, 246)), 'away') . s234_beads($m['form']['home'], array(array(182, 508), array(166, 476), array(160, 442), array(160, 408), array(168, 374)), 'home') . $joint
        . '<g class="s234-gauge"><rect x="352" y="408" width="20" height="120" rx="10"/><rect x="352" y="' . (528 - $bar) . '" width="20" height="' . $bar . '" rx="' . min(10, $bar / 2) . '"/></g>' . ($score ? '<text class="s234-figure-score" x="348" y="344">' . esc_html((string) key($score)) . '</text>' : '')
        . '<g class="s234-leads">' . $lines . '</g>' . $marks . '</svg>';
    $title = esc_html("$home gặp $away");
    return '<figure class="s234-plate">' . $lists . $figure . '<figcaption><b>Hình 1.</b> ' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . ', ' . esc_html($e['league']['name'] . ', ' . s234_time('H:i', $e['ts']) . ' ' . mb_strtolower(s234_weekday(s234_time('Y-m-d', $e['ts']))) . ' ' . s234_time('d/m', $e['ts'])) . '. Tim và van vẽ to theo phần trăm.</figcaption></figure>';
}

function s234_slide(array $e, int $no): string
{
    $title = esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']);
    $ou = $e['od']['ou'] ?? array();
    $score = $e['cs'] ? s234_od_scores($e['cs'], 1) : array();
    $facts = array_filter(array($ou ? 'Mốc bàn thắng ' . str_replace('.', ',', $ou[0]) : '', $score ? 'Dễ gặp ' . str_replace('-', '–', (string) key($score)) . ' (' . round(current($score)) . '%)' : ''));
    return '<figure class="s234-sweep"' . s234_event_attrs($e) . '>' . s234_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) . '<figcaption><b>Hình ' . $no . '.</b> ' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '<small>' . esc_html(s234_time('H:i d/m', $e['ts']) . ', ' . $e['league']['name'] . ($facts ? '. ' . implode('. ', $facts) . '.' : '')) . '</small></figcaption></figure>';
}

function s234_spine(array $n): string
{
    $set = array_fill(0, 7, 0);
    foreach ($n['scores'] as $score => $count) {
        $set[min(6, array_sum(array_map('intval', explode('-', (string) $score))))] += $count;
    }
    $top = max($set);
    $html = '';
    foreach ($set as $goals => $count) {
        $w = round(60 + 300 * $count / $top);
        $y = 8 + 44 * $goals;
        $html .= '<rect x="' . (220 - $w / 2) . '" y="' . $y . '" width="' . $w . '" height="30" rx="12"/><text x="220" y="' . ($y + 21) . '">' . ($goals === 6 ? 'từ 6' : $goals) . ' bàn</text><text class="s234-spine-share" x="' . (232 + $w / 2) . '" y="' . ($y + 21) . '">' . round(100 * $count / $n['done']) . '%</text>';
    }
    return '<svg class="s234-spine" viewBox="0 0 460 314" role="img" aria-label="Tỷ lệ số trận theo tổng bàn thắng, từ 0 tới 6 bàn trở lên"><path d="M220 4v306"/>' . $html . '</svg>';
}
