<?php
defined('ABSPATH') || exit;

function s231_roman(int $n): string
{
    $out = '';
    foreach (array('X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1) as $sign => $value) {
        while ($n >= $value) {
            $out .= $sign;
            $n -= $value;
        }
    }
    return $out;
}

function s231_ui_event(array $e): string
{
    $goal = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t) => '<span class="s231-stripe-team' . ($t['win'] ? ' s231-stripe-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $end = $goal ? $e['home']['score'] . '–' . $e['away']['score'] : ($e['state'] === 'ns' ? s231_time('H:i', $e['ts']) : $e['label']);
    $small = $e['state'] === 'live' ? $e['label'] : ($e['state'] === 'ns' ? s231_weekday(s231_time('Y-m-d', $e['ts']), true) . ' ' . s231_time('d/m', $e['ts']) : s231_time('d/m/Y', $e['ts']));
    return s231_event_open($e, 's231-stripe')
        . '<span class="s231-stripe-pair">' . $name($e['home']) . ' <i>gặp</i> ' . $name($e['away']) . '</span><span class="s231-stripe-dots"></span>'
        . '<small>' . esc_html($small) . '</small><b>' . esc_html((string) $end) . '</b>' . s231_event_close($e);
}

function s231_ui_post(array $p): string
{
    return '<article class="s231-letter-post"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s231_time('c', $p['ts'])) . '">' . esc_html(s231_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s231_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s231-leaf-head">' . s231_crumbs() . '<h1 class="s231-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s231-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s231_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s231-assembly-head"><h3 class="s231-assembly-name">' . $name . '</h3><p>' . ($l['country'] !== '' ? esc_html($l['country']) . ', ' : '') . count($group['items']) . ' trận</p></header>';
}

function s231_chance(array $percent, array $names): string
{
    $sum = max(1, array_sum($percent));
    $x = 0;
    $bars = $keys = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $w = 600 * $percent[$i] / $sum;
        $bars .= '<rect class="s231-scale-' . $side . '" x="' . round($x, 1) . '" y="0" width="' . round(max(1, $w - 3), 1) . '" height="6"/>';
        $keys .= '<li><b>' . round($percent[$i]) . '%</b> ' . esc_html($names[$i]) . '</li>';
        $x += $w;
    }
    return '<div class="s231-scale"><svg viewBox="0 0 600 6" preserveAspectRatio="none" aria-hidden="true">' . $bars . '</svg><ul>' . $keys . '</ul></div>';
}

function s231_match_head(array $m): string
{
    $e = $m['event'];
    $who = fn (array $t) => $t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name']);
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'trọng tài ' . $m['referee'] : ''));
    return '<div class="s231-topic-page s231-is-' . $e['state'] . '"><p class="s231-topic-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s231-topic-row"><p>' . s231_logo($e['home'], 44) . '<span>' . $who($e['home']) . '</span></p><strong>' . esc_html($open ? s231_time('H:i', $e['ts']) : $e['home']['score'] . '–' . $e['away']['score']) . '</strong><p>' . s231_logo($e['away'], 44) . '<span>' . $who($e['away']) . '</span></p></div><p class="s231-topic-state">' . esc_html($open && $e['state'] === 'ns' ? s231_weekday(s231_time('Y-m-d', $e['ts'])) . ', ' . s231_time('d/m/Y', $e['ts']) : $e['label'] . ($e['note'] !== '' ? '. ' . $e['note'] : '')) . '</p><p class="s231-topic-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}

function s231_letter_form(array $m, string $side): array
{
    $n = array('games' => 0, 'points' => 0, 'for' => 0, 'against' => 0, 'win' => 0);
    foreach (array_slice($m['form'][$side], 0, 5) as $f) {
        $g = array_map('intval', explode('-', $f['score']));
        if (count($g) !== 2) {
            continue;
        }
        $n['games']++;
        $n['points'] += array('W' => 3, 'D' => 1)[$f['res']] ?? 0;
        $n['win'] += $f['res'] === 'W' ? 1 : 0;
        $n['for'] += $g[$f['home'] ? 0 : 1];
        $n['against'] += $g[$f['home'] ? 1 : 0];
    }
    return $n;
}

function s231_letter_note(int $n): string
{
    return '<sup><a href="#ghi-chu-' . $n . '" aria-label="Ghi chú ' . $n . '">' . $n . '</a></sup>';
}

function s231_letter_lead(array $e): string
{
    $c = $e['chance'];
    $side = array_keys($c, max($c))[0];
    $home = esc_html($e['home']['name']);
    $away = esc_html($e['away']['name']);
    $tail = ' Cửa hoà ' . round($c[1]) . '%, phần còn lại ' . round($c[$side === 2 ? 0 : 2]) . '%.';
    return match (true) {
        $side !== 1 && $c[$side] >= 55 => '<b>' . ($side ? $away : $home) . '</b> là bên được đánh giá cao hơn hẳn, ' . round($c[$side]) . '% khả năng thắng.' . s231_letter_note(1) . $tail,
        $side !== 1 && $c[$side] >= 42 => 'Cán cân nghiêng nhẹ về <b>' . ($side ? $away : $home) . '</b> với ' . round($c[$side]) . '%.' . s231_letter_note(1) . $tail,
        default => 'Trận này khó phân trên dưới: ' . $home . ' ' . round($c[0]) . '%, hoà ' . round($c[1]) . '%, ' . $away . ' ' . round($c[2]) . '%.' . s231_letter_note(1),
    };
}

function s231_letter_item(array $m, int $no): string
{
    $e = s231_od_join($m['event']);
    $home = esc_html($e['home']['name']);
    $away = esc_html($e['away']['name']);
    $a = s231_letter_form($m, 'home');
    $b = s231_letter_form($m, 'away');
    $h = s231_h2h_count($m);
    $say = array();
    if ($e['chance']) {
        $say[] = s231_letter_lead($e);
    }
    if ($a['games'] > 2 && $b['games'] > 2) {
        $text = "$home lấy {$a['points']} điểm sau {$a['games']} trận gần nhất, ghi {$a['for']} và thủng lưới {$a['against']} bàn. $away được {$b['points']} điểm, ghi {$b['for']}, thủng {$b['against']}." . s231_letter_note(2);
        $side = $e['chance'] ? array_keys($e['chance'], max($e['chance']))[0] : 1;
        $gap = $a['points'] - $b['points'];
        $say[] = $text . ($side === 0 && $gap <= -3 ? " Phong độ lại đứng về phía $away, trái với mức giá. Đó là chỗ nên dừng lại đọc kỹ." : ($side === 2 && $gap >= 3 ? " Phong độ lại đứng về phía $home, trái với mức giá. Đó là chỗ nên dừng lại đọc kỹ." : (abs($gap) < 3 && $side !== 1 ? ' Nhìn riêng phong độ thì hai bên gần như nhau.' : '')));
    }
    $last = array();
    if ($h['all'] > 1) {
        $last[] = "Trong {$h['all']} lần gặp trước, $home thắng {$h['home']}, $away thắng {$h['away']}, hoà {$h['draw']}; trung bình " . s231_number($h['goals'] / $h['all'], 1) . ' bàn một trận.' . s231_letter_note(3);
    }
    $ou = $e['od']['ou'] ?? array();
    if ($ou) {
        $over = 100 * (1 / (float) $ou[1]) / (1 / (float) $ou[1] + 1 / (float) $ou[2]);
        $last[] = 'Khả năng có trên ' . esc_html(str_replace('.', ',', $ou[0])) . ' bàn là khoảng ' . round($over) . '%.';
    }
    if ($e['cs']) {
        $top = s231_od_scores($e['cs'], 1);
        $last[] = 'Tỷ số dễ gặp nhất là ' . esc_html((string) key($top)) . ', nhưng cũng chỉ ' . round(current($top)) . '%.';
    }
    if ($last) {
        $say[] = implode(' ', $last);
    }
    $title = "$home gặp $away";
    return '<section class="s231-item"><p class="s231-item-no" aria-hidden="true">' . s231_roman($no) . '.</p><h2>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h2><p class="s231-item-when">' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s231_small_first($e['round']) : '') . '. Bóng lăn ' . s231_time('H:i', $e['ts']) . ' ' . mb_strtolower(s231_weekday(s231_time('Y-m-d', $e['ts']))) . ', ' . s231_time('j/n', $e['ts'])) . '</p>' . ($say ? '<p>' . implode('</p><p>', $say) . '</p>' : '<p>Nguồn chưa có giá và phong độ cho cặp này, nên thư chỉ ghi giờ đá.</p>') . ($e['chance'] ? s231_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . '</section>';
}

function s231_letter_short(array $e, int $no): string
{
    $title = esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']);
    $top = $e['cs'] ? s231_od_scores($e['cs'], 1) : array();
    return '<li><i aria-hidden="true">' . s231_roman($no) . '.</i><div><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . ' <small>' . esc_html(s231_time('H:i d/m', $e['ts']) . ', ' . $e['league']['name']) . '</small></h3><p>' . s231_letter_lead($e) . ($top ? ' Tỷ số dễ gặp nhất: ' . esc_html((string) key($top)) . ' (' . round(current($top)) . '%).' : '') . '</p></div></li>';
}
