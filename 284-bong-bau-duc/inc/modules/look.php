<?php
defined('ABSPATH') || exit;

const S179_PITCHES = array(
    array('Bóng bầu dục Mỹ', 11, '109,7 m', '48,8 m', '4 hiệp, mỗi hiệp 15 phút', 'Ném bóng về phía trước được một lần mỗi pha'),
    array('Rugby union', 15, '100 m, chưa kể in-goal', '70 m', '2 hiệp, mỗi hiệp 40 phút', 'Chỉ được chuyền ngang hoặc về sau'),
    array('Bóng đá Úc', 18, '135 đến 185 m', '110 đến 155 m', '4 hiệp, mỗi hiệp 20 phút', 'Đấm bóng hoặc đá, không được ném'),
);

const S179_POINTS = array(
    'Bóng bầu dục Mỹ' => array('Touchdown' => 6, 'Field goal' => 3, 'Chuyển đổi hai điểm' => 2, 'Safety' => 2, 'Đá thêm' => 1),
    'Rugby union' => array('Try' => 5, 'Phạt đền' => 3, 'Drop goal' => 3, 'Đá chuyển đổi' => 2),
    'Bóng đá Úc' => array('Goal' => 6, 'Behind' => 1),
);

function s179_ui_event(array $e): string
{
    $zone = fn (array $t, string $key): string => '<span class="s179-drive-zone s179-drive-' . $key . ($t['win'] ? ' s179-drive-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($t['score'] === '' ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    $turf = '';
    foreach ($e['parts'] as $i => [$a, $b]) {
        $name = (string) ($e['part_names'][$i] ?? $i + 1);
        $turf .= '<span class="s179-drive-part"><em>' . esc_html(is_numeric($name) ? 'Hiệp ' . $name : $name) . '</em><i>' . esc_html($a . ' : ' . $b) . '</i></span>';
    }
    if ($turf === '') {
        $turf = '<span class="s179-drive-kick"><b>' . esc_html($e['state'] === 'ns' ? s179_event_hour($e) : $e['label']) . '</b>' . ($e['state'] === 'ns' ? esc_html(s179_weekday(s179_time('Y-m-d', $e['ts']))) : '') . '</span>';
    }
    $note = array($e['league']['name'], s179_time('d/m', $e['ts']), $e['state'] === 'ns' ? '' : $e['label']);
    return s179_event_open($e, 's179-drive') . '<span class="s179-drive-note">' . esc_html(implode(', ', array_filter($note))) . '</span>' . $zone($e['home'], 'home') . '<span class="s179-drive-turf">' . $turf . '</span>' . $zone($e['away'], 'away') . s179_event_close($e);
}

function s179_route(int $id): string
{
    $routes = array(
        'M60 112V40h54', 'M60 112V58l-34-30', 'M60 112V30', 'M60 112V76h60', 'M60 112V50l44-34', 'M60 112V34q0-16 22-8v34',
    );
    $far = array('M250 112V62l34-34', 'M250 112V24', 'M250 112V44h-60', 'M250 112V70h38', 'M250 112V52l-46-34');
    $html = '<path class="s179-route-line" d="M0 118h310"/><path class="s179-route-run" d="' . $routes[$id % 6] . '"/><path class="s179-route-run" d="' . $far[intdiv($id, 6) % 5] . '"/><path class="s179-route-ball" d="M155 146Q' . (90 + $id * 7 % 130) . ' 120 ' . ($id % 2 ? '122 62' : '196 62') . '"/>';
    foreach (array(60, 119, 137, 155, 173, 191, 250) as $x) {
        $html .= '<circle cx="' . $x . '" cy="126" r="7"/>';
    }
    $html .= '<circle cx="155" cy="148" r="7"/>';
    foreach (array(48 + $id * 5 % 26, 112, 140, 168, 196, 240 + $id * 3 % 24) as $i => $x) {
        $y = $i % 5 === 0 ? 92 - $id * 11 % 30 : 102;
        $html .= '<path class="s179-route-foe" d="M' . ($x - 6) . ' ' . ($y - 6) . 'l12 12m0-12l-12 12"/>';
    }
    return '<svg class="s179-route" viewBox="0 0 310 166" aria-hidden="true">' . $html . '</svg>';
}

function s179_ui_post(array $p): string
{
    return '<article class="s179-sheet"><a href="' . esc_url($p['url']) . '"><span class="s179-sheet-top">' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s179_time('c', $p['ts'])) . '">' . esc_html(s179_time('d/m/Y', $p['ts'])) . '</time></span>' . s179_route((int) $p['id']) . '<h3>' . esc_html($p['title']) . '</h3></a></article>';
}

function s179_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s179-sheetpage-head s179-kickoff">' . s179_crumbs() . '<h1 class="s179-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s179-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s179_yard(int $mark, string $title, string $body, string $lead = ''): string
{
    $digits = '<i>' . intdiv($mark, 10) . '</i><i>0</i>';
    return '<section class="s179-yard"><span class="s179-yard-mark s179-yard-west" aria-hidden="true">' . $digits . '</span><div class="s179-yard-in"><h2>' . esc_html($title) . '</h2>' . ($lead !== '' ? '<p class="s179-yard-lead">' . esc_html($lead) . '</p>' : '') . $body . '</div><span class="s179-yard-mark s179-yard-east" aria-hidden="true">' . $digits . '</span></section>';
}

function s179_pitches(): string
{
    $art = array(
        '<rect x="27.600" y="59.100" width="109.700" height="48.800"/><path d="M36.700 59.100v48.800M128.200 59.100v48.800M45.900 59.100v48.800M55 59.100v48.800M64.200 59.100v48.800M73.300 59.100v48.800M82.500 59.100v48.800M91.600 59.100v48.800M100.800 59.100v48.800M109.900 59.100v48.800M119.100 59.100v48.800"/>',
        '<rect x="22.500" y="48.500" width="120" height="70"/><path d="M32.500 48.500v70M132.500 48.500v70M54.500 48.500v70M110.500 48.500v70M82.500 48.500v70"/><path stroke-dasharray="3 3" d="M72.500 48.500v70M92.500 48.500v70"/>',
        '<ellipse cx="82.500" cy="83.500" rx="82" ry="67"/><rect x="57.500" y="58.500" width="50" height="50"/><circle cx="82.500" cy="83.500" r="5"/><path d="M41 25.500q32 58 0 116M124 25.500q-32 58 0 116"/>',
    );
    $html = '';
    foreach (S179_PITCHES as $i => [$name, $men, $long, $wide, $time, $rule]) {
        $html .= '<li><svg viewBox="-2 12 170 144" aria-hidden="true">' . $art[$i] . '</svg><h3>' . esc_html($name) . '</h3><p class="s179-pitch-men"><b>' . $men . '</b> người mỗi đội</p><dl><div><dt>Dài</dt><dd>' . esc_html($long) . '</dd></div><div><dt>Rộng</dt><dd>' . esc_html($wide) . '</dd></div><div><dt>Giờ đấu</dt><dd>' . esc_html($time) . '</dd></div></dl><p>' . esc_html($rule) . '.</p></li>';
    }
    return '<ul class="s179-pitches">' . $html . '</ul>';
}

function s179_points(): string
{
    $html = '';
    foreach (S179_POINTS as $name => $ways) {
        $rows = '';
        foreach ($ways as $way => $n) {
            $rows .= '<li><span>' . esc_html($way) . '</span><em aria-hidden="true">' . str_repeat('<i></i>', $n) . '</em><b>' . $n . '</b></li>';
        }
        $html .= '<div><h3>' . esc_html($name) . '</h3><ul>' . $rows . '</ul></div>';
    }
    return '<div class="s179-points">' . $html . '</div>';
}

function s179_downs(): string
{
    $steps = array(array(0, 3, 'Lần 1', 'chạy được 3 yard'), array(3, 4, 'Lần 2', 'bắt bóng, thêm 4 yard'), array(7, 1, 'Lần 3', 'bị chặn, chỉ thêm 1 yard'), array(8, 2, 'Lần 4', 'cần đúng 2 yard, hoặc đá bóng đi'));
    $html = '';
    foreach ($steps as $i => [$from, $gain, $name, $text]) {
        $y = 34 + $i * 62;
        $html .= '<path class="s179-downs-gain' . ($i === 3 ? ' s179-downs-need' : '') . '" d="M' . ($from * 100 + 6) . ' ' . $y . 'h' . ($gain * 100 - 34) . '"/><path class="s179-downs-tip" d="M' . (($from + $gain) * 100 - 30) . ' ' . ($y - 15) . 'l24 15-24 15z"/>';
    }
    $lines = '';
    for ($i = 1; $i < 10; $i++) {
        $lines .= 'M' . $i * 100 . ' 0v262';
    }
    $list = implode('', array_map(fn ($s) => '<li><b>' . esc_html($s[2]) . '</b>' . esc_html($s[3]) . '</li>', $steps));
    return '<div class="s179-downs"><svg viewBox="0 0 1000 262" preserveAspectRatio="none" aria-hidden="true"><path class="s179-downs-grid" d="' . $lines . '"/><path class="s179-downs-start" d="M3 0v262"/><path class="s179-downs-goal" d="M997 0v262"/>' . $html . '</svg><ol>' . $list . '</ol></div><p class="s179-clue">Ví dụ minh hoạ, không lấy từ trận nào. Đi đủ 10 yard, khoảng 9,1 mét, thì bộ đếm quay lại lần 1.</p>';
}

function s179_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s179_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s179-family-list">' . implode('', array_map('s179_ui_event', $group['items'])) . '</div>';
        $html .= $i < 6
            ? '<section class="s179-family" data-group>' . s179_group_head($group) . $list . '</section>'
            : '<details class="s179-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}
