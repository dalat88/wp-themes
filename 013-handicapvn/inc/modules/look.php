<?php
defined('ABSPATH') || exit;

function s224_scale(array $e): string
{
    $line = isset($e['od']['ah'][0]) ? (float) $e['od']['ah'][0] : 0.0;
    $turn = max(-17, min(17, $line * 8));
    $rad = deg2rad($turn);
    $dx = round(112 * cos($rad), 1);
    $dy = round(112 * sin($rad), 1);
    $ends = array(array(160 - $dx, 44 - $dy), array(160 + $dx, 44 + $dy));
    $html = '<path class="s224-scale-post" d="M160 44V196M118 204h84M134 196h52"/><line class="s224-scale-beam" x1="' . $ends[0][0] . '" y1="' . $ends[0][1] . '" x2="' . $ends[1][0] . '" y2="' . $ends[1][1] . '"/><circle class="s224-scale-pin" cx="160" cy="44" r="8"/>';
    foreach ($ends as $i => [$x, $y]) {
        $pan = round($y + 74, 1);
        $html .= '<path class="s224-scale-cord" d="M' . $x . ' ' . $y . 'L' . ($x - 38) . ' ' . $pan . 'M' . $x . ' ' . $y . 'L' . ($x + 38) . ' ' . $pan . '"/><path class="s224-scale-pan" d="M' . ($x - 44) . ' ' . $pan . 'h88c-6 20-24 26-44 26s-38-6-44-26z"/>';
        if (($line > 0 && $i === 0) || ($line < 0 && $i === 1)) {
            $html .= s224_scale_weights(abs($line), $x, $pan);
        }
    }
    return '<svg class="s224-scale" viewBox="0 0 320 210" role="img" aria-label="' . esc_attr('Cán cân, ' . ($line == 0.0 ? 'hai bên ngang nhau' : ($line < 0 ? $e['home']['name'] : $e['away']['name']) . ' chấp ' . s224_od_sign((string) abs($line)) . ' bàn')) . '">' . $html . '</svg>';
}

function s224_scale_weights(float $goals, float $x, float $y): string
{
    $set = array_merge(array_fill(0, min(4, (int) floor($goals)), 9.0), fmod($goals, 1) >= .5 ? array(6.5) : array(), in_array(fmod($goals, .5), array(.25), true) ? array(4.5) : array());
    $at = $x - array_sum($set) - 1.5 * (count($set) - 1);
    $html = '';
    foreach ($set as $r) {
        $html .= '<circle class="s224-scale-ball" cx="' . round($at + $r, 1) . '" cy="' . round($y - $r - 1, 1) . '" r="' . $r . '"/>';
        $at += 2 * $r + 3;
    }
    return $html;
}

function s224_side(array $e, int $i): string
{
    $t = $e[$i ? 'away' : 'home'];
    $now = $e['od']['ah'] ?? array();
    $was = $e['open']['ah'] ?? array();
    $same = $now && ($was[0] ?? null) === $now[0];
    return '<div class="s224-edge"><span class="s224-edge-name">' . s224_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>' . ($now ? '<span class="s224-edge-line">' . esc_html(s224_od_sign((string) $now[0], $i === 1)) . '</span>' . s224_od_price((string) $now[$i + 1], $same ? (string) $was[$i + 1] : '') : '') . '</div>';
}

function s224_small_scale(array $e): string
{
    return s224_event_open($e, 's224-stand') . '<span class="s224-stand-when">' . esc_html($e['state'] === 'ns' ? s224_time('H:i d/m', $e['ts']) : $e['label']) . '<small>' . esc_html($e['league']['name']) . '</small></span>' . s224_scale($e) . '<div class="s224-sides">' . s224_side($e, 0) . s224_side($e, 1) . '</div>' . s224_event_close($e);
}

function s224_reading(array $e): string
{
    $line = (float) $e['od']['ah'][0];
    if ($line === 0.0) {
        return 'Đồng banh. Không bên nào được cộng bàn. Giá hai phía vẫn có thể khác nhau.';
    }
    $up = $line < 0 ? $e['home']['name'] : $e['away']['name'];
    $goals = abs($line);
    $whole = floor($goals);
    $part = $goals - $whole;
    if ($part === 0.25) {
        return $up . ($whole ? ' phải thắng cách biệt trên ' . $whole . ' bàn. Thắng đúng ' . $whole . ' bàn thì mất nửa.' : ' phải thắng. Trận hoà thì mất nửa.');
    }
    if ($part === 0.5) {
        return $up . ' phải thắng cách biệt từ ' . ($whole + 1) . ' bàn.';
    }
    return $part === 0.75 ? $up . ' thắng đúng ' . ($whole + 1) . ' bàn thì ăn nửa, hơn nữa mới ăn đủ.' : $up . ' thắng đúng ' . $whole . ' bàn thì hoà tiền, phải hơn mới ăn đủ.';
}

function s224_grand(array $e): string
{
    $more = '';
    foreach (array('h1_ah', 'ou', 'mw') as $market) {
        $more .= empty($e['od'][$market]) ? '' : s224_balance($market, $e);
    }
    return '<article class="s224-grand"' . s224_event_attrs($e) . '><p class="s224-grand-when">' . esc_html(s224_time('H:i', $e['ts']) . ' ' . s224_small_first(s224_day_label(s224_time('Y-m-d', $e['ts'])))) . ', ' . esc_html($e['league']['name']) . '</p><div class="s224-grand-scale">' . s224_side($e, 0) . s224_scale($e) . s224_side($e, 1) . '</div><p class="s224-grand-read">' . esc_html(s224_reading($e)) . '</p><div class="s224-grand-more">' . $more . '</div>' . ($e['url'] !== '' ? '<a class="s224-section-link" href="' . esc_url($e['url']) . '">Các mốc khác của trận này' . s224_icon('go', 16) . '</a>' : '') . '</article>';
}

function s224_balance(string $market, array $e): string
{
    [$title, $names, $line] = S224_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s224-balance s224-balance-none"><span>' . esc_html($title) . '</span><small>chưa có mốc</small></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $price = fn (int $i) => s224_od_price((string) $now[$i], $same ? (string) ($was[$i] ?? '') : '');
    $three = count($names) === 3;
    $from = $line ? 1 : 0;
    $mark = $line ? '<b>' . esc_html(str_ends_with($market, 'ah') ? s224_od_sign((string) $now[0]) : (string) $now[0]) . '</b>' : ($three ? $price(1) : '');
    return '<div class="s224-balance"><span class="s224-balance-end"><i>' . esc_html($names[0]) . '</i>' . $price($from) . '</span><span class="s224-balance-mid"><small>' . esc_html($title . ($three ? ' · ' . $names[1] : '')) . '</small>' . $mark . '</span><span class="s224-balance-end">' . $price($three ? 2 : $from + 1) . '<i>' . esc_html($names[$three ? 2 : 1]) . '</i></span></div>';
}

function s224_od_row(array $e, array $markets): string
{
    $team = fn (array $t) => '<span class="s224-pair-team">' . s224_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $inner = $team($e['home']) . '<time datetime="' . esc_attr(s224_time('c', $e['ts'])) . '">' . esc_html($e['state'] === 'ns' ? s224_time('H:i', $e['ts']) : $e['label']) . '</time>' . $team($e['away']);
    return '<div class="s224-pair s224-is-' . esc_attr($e['state']) . (!empty($e['shut']) ? ' s224-prices-shut' : '') . '"' . s224_event_attrs($e) . '>' . ($e['url'] !== '' ? '<a class="s224-pair-pair" href="' . esc_url($e['url']) . '">' . $inner . '</a>' : '<div class="s224-pair-pair">' . $inner . '</div>') . '<div class="s224-pair-lines">' . implode('', array_map(fn ($m) => s224_balance($m, $e), $markets)) . '</div></div>';
}

function s224_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s224-pair-team' . ($t['win'] ? ' s224-pair-won' : '') . '">' . s224_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s224_event_open($e, 's224-pair s224-pair-pair') . $team($e['home']) . '<span class="s224-pair-mid"><b>' . esc_html($e['state'] === 'ns' ? s224_time('H:i', $e['ts']) : s224_event_score($e, '–')) . '</b><small>' . esc_html($e['state'] === 'ns' ? s224_time('d/m', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : s224_time('d/m', $e['ts']))) . '</small></span>' . $team($e['away']) . s224_event_close($e);
}

function s224_ui_post(array $p): string
{
    return '<article class="s224-tablet"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p><time datetime="' . esc_attr(s224_time('c', $p['ts'])) . '">' . esc_html(s224_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s224_weights(): string
{
    $html = '';
    foreach (array(
        array(0, 'Đồng banh', 'Hoà thì hoà tiền, bên nào thắng trận thì ăn.'),
        array(.25, 'Một phần tư', 'Hoà thì cửa trên mất nửa, cửa dưới ăn nửa.'),
        array(.5, 'Nửa bàn', 'Hoà là cửa dưới ăn đủ. Không có hoà tiền.'),
        array(.75, 'Ba phần tư', 'Cửa trên thắng một bàn thì chỉ ăn nửa.'),
        array(1, 'Một bàn', 'Cửa trên thắng đúng một bàn thì hoà tiền.'),
        array(1.5, 'Một bàn rưỡi', 'Cửa trên phải thắng cách biệt từ hai bàn.'),
    ) as [$goals, $name, $text]) {
        $html .= '<li><svg viewBox="0 0 80 34" aria-hidden="true"><path class="s224-scale-beam" d="M8 31h64"/>' . s224_scale_weights((float) $goals, 40, 29) . '</svg><b>' . s224_number($goals, 2) . '</b><h3>' . esc_html($name) . '</h3><p>' . esc_html($text) . '</p></li>';
    }
    return '<ol class="s224-weights-list">' . $html . '</ol>';
}

function s224_home_live(array $live): string
{
    $rows = implode('', array_map(fn ($e) => s224_od_row($e, array('ah', 'ou')), array_slice($live['items'], 0, 6)));
    return '<div class="s224-shelves">' . s224_live('swing', $rows === '' ? '<p class="s224-still">Chưa trận nào đang đá có mức chấp chạy. Khi bóng lăn, cán cân trong trận hiện ở đây.</p>' : s224_section('Đang lắc', '<div class="s224-assembly">' . $rows . '</div>', s224_url('odds-live'), 'Mọi trận đang đá')) . '</div>';
}

function s224_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s224-sheetpage-head"><h1 class="s224-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s224-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . s224_crumbs() . '</header>';
}

function s224_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s224_live_odds($e);
    $side = fn (array $t) => '<div class="s224-goals-team">' . s224_logo($t, 60) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s224_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s224-goals s224-is-' . $e['state'] . '"><p class="s224-goals-meta">' . esc_html(implode(' · ', $meta)) . '</p><div class="s224-goals-row">' . $side($e['home']) . '<div class="s224-goals-mid"><strong>' . esc_html($e['state'] === 'ns' ? s224_time('H:i', $e['ts']) : s224_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s224_day_label(s224_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div>' . $side($e['away']) . '</div>' . (empty($odds['od']['ah']) ? '' : s224_scale($odds) . '<p class="s224-grand-read">' . ($e['state'] === 'live' && empty($odds['early']) ? 'Kèo đang chạy tính từ lúc này, coi tỷ số ' . $e['home']['score'] . '-' . $e['away']['score'] . ' là 0-0: ' : 'Trước trận: ') . esc_html(s224_reading($odds)) . '</p>') . '</div>';
}
