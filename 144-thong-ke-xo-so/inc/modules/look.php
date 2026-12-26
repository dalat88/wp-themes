<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (!is_front_page()) {
        return;
    }
    wp_enqueue_style('s157-homeclub', s157_theme_file_url('assets/css/home.css'), array('s157-base'), null);
    wp_enqueue_script('s157-homeclub', s157_theme_file_url('assets/js/home.js'), array('s157-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
}, 119);

function s157_ui_post(array $p): string
{
    return '<article class="s157-record"><time datetime="' . esc_attr(s157_time('c', $p['ts'])) . '"><b>' . esc_html(s157_time('d', $p['ts'])) . '</b>' . esc_html(s157_time('m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><span>' . esc_html($p['cat']) . '</span></article>';
}

function s157_tone(int $value, int $low, int $high): int
{
    return $high > $low ? (int) round(9 * ($value - $low) / ($high - $low)) : 0;
}

function s157_heat(array $count, string $word = 'lần'): string
{
    $low = min($count ?: array(0));
    $high = max($count ?: array(0));
    $cells = '';
    foreach ($count as $n => $k) {
        $cells .= '<li class="s157-tone-' . s157_tone((int) $k, $low, $high) . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . '<span class="s157-sr"> ' . esc_html($word) . '</span></span></li>';
    }
    return '<ol class="s157-cell' . (count($count) <= 10 ? ' s157-cell-few' : '') . '">' . $cells . '</ol>' . s157_scale($low, $high, $word);
}

function s157_scale(int $low, int $high, string $word = 'lần'): string
{
    $steps = '';
    for ($i = 0; $i < 10; $i++) {
        $steps .= '<i class="s157-tone-' . $i . '"></i>';
    }
    return '<p class="s157-scale"><span data-low>' . $low . ' ' . esc_html($word) . '</span><span class="s157-scale-bar" aria-hidden="true">' . $steps . '</span><span data-high>' . $high . ' ' . esc_html($word) . '</span></p>';
}

function s157_ledger_number(string $n, int $digits): string
{
    return preg_match('/^\d{2,}$/', $n) ? '<span>' . esc_html(substr($n, 0, -2)) . '<b>' . esc_html(substr($n, -2)) . '</b></span>' : '<span class="s157-hold" aria-label="Chưa quay">' . str_repeat('·', $digits) . '</span>';
}

function s157_ledger(array $draw): string
{
    $north = $draw['region'] === 'mb';
    $short = array('db' => 'ĐB', 'g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $head = $rows = '';
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col">' . s157_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    foreach (S157_SIZES[$north ? 'mb' : 'mn'] as $key => [$many, $digits]) {
        $cells = '';
        foreach ($draw['boards'] as $b) {
            $set = '';
            for ($i = 0; $i < $many; $i++) {
                $set .= s157_ledger_number((string) ($b['prizes'][$key][$i] ?? ''), $digits);
            }
            $cells .= '<td><div class="s157-ledger-set' . ($north ? ' s157-ledger-by-' . ($many > 4 ? 3 : $many) : '') . '">' . $set . '</div></td>';
        }
        $rows .= '<tr class="s157-ledger-' . $key . '"><th scope="row">' . $short[$key] . '</th>' . $cells . '</tr>';
    }
    return '<table class="s157-ledger s157-ledger-x' . count($draw['boards']) . '"><thead><tr><th scope="col">Giải</th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s157_ui_board(array $draw): string
{
    $head = $rows = '';
    $sets = array();
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col">' . esc_html($b['name']) . '</th>';
        $sets[] = s157_lot_heads($b)['head'];
    }
    for ($i = 0; $i < 10; $i++) {
        $rows .= '<tr><th scope="row">' . $i . '</th>';
        foreach ($sets as $set) {
            $rows .= '<td>' . ($set[$i] ? implode(' ', array_map(fn ($t) => $t[1] ? '<b>' . $i . esc_html((string) $t[0]) . '</b>' : $i . esc_html((string) $t[0]), $set[$i])) : '<span class="s157-nil">vắng</span>') . '</td>';
        }
        $rows .= '</tr>';
    }
    return '<div class="s157-spread">' . s157_ledger($draw) . '<table class="s157-heads"><caption>Hai số cuối xếp theo chữ số đầu</caption><thead><tr><th scope="col">Đầu</th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s157_day_line(string $region, int $many = 100): string
{
    $out = array();
    foreach (s157_lot_history($region, $many)['items'] as $draw) {
        $tails = '';
        foreach ($draw['boards'] as $board) {
            foreach (s157_lot_tails($board) as [$n, $top]) {
                $tails .= $top ? '*' . $n : $n;
            }
        }
        $out[] = $draw['day'] . ':' . $tails;
    }
    return implode("\n", $out);
}

function s157_field_big(array $s): string
{
    $low = min($s['count']);
    $high = max($s['count']);
    $sum = array_fill(0, 10, 0);
    $html = '<span class="s157-cell-corner" aria-hidden="true"></span>';
    for ($j = 0; $j < 10; $j++) {
        $html .= '<span class="s157-cell-axis" aria-hidden="true">' . $j . '</span>';
    }
    $html .= '<span class="s157-cell-axis s157-cell-total" aria-hidden="true">Tổng</span>';
    for ($i = 0; $i < 10; $i++) {
        $row = 0;
        $html .= '<span class="s157-cell-axis" aria-hidden="true">' . $i . '</span>';
        for ($j = 0; $j < 10; $j++) {
            $k = $s['count'][$i . $j];
            $row += $k;
            $sum[$j] += $k;
            $html .= '<button type="button" class="s157-tone-' . s157_tone($k, $low, $high) . '" data-cell="' . $i . $j . '" aria-pressed="false"><b>' . $i . $j . '</b><span>' . $k . '</span></button>';
        }
        $html .= '<span class="s157-cell-total" data-row="' . $i . '">' . $row . '</span>';
    }
    $html .= '<span class="s157-cell-corner" aria-hidden="true"></span>';
    foreach ($sum as $j => $k) {
        $html .= '<span class="s157-cell-total" data-col="' . $j . '">' . $k . '</span>';
    }
    return '<div class="s157-cell-big">' . $html . '<span class="s157-cell-total" data-all>' . array_sum($sum) . '</span></div>';
}

function s157_top_path(array $tops): string
{
    $tops = array_reverse($tops);
    $w = 620;
    $step = ($w - 50) / max(1, count($tops) - 1);
    $html = $line = '';
    foreach (array(0, 25, 50, 75, 99) as $mark) {
        $y = 200 - $mark * 1.8;
        $html .= '<path class="s157-plot-rule" d="M36 ' . $y . 'H' . $w . '"/><text x="26" y="' . ($y + 5) . '" text-anchor="end">' . sprintf('%02d', $mark) . '</text>';
    }
    foreach ($tops as $i => $t) {
        $x = round(40 + $i * $step, 1);
        $y = round(200 - (int) $t['tail'] * 1.8, 1);
        $line .= ($i ? 'L' : 'M') . $x . ' ' . $y;
        $html .= '<circle cx="' . $x . '" cy="' . $y . '" r="' . ($i === count($tops) - 1 ? 7 : 4) . '"><title>' . esc_html(s157_time('d/m', s157_day_ts($t['day'])) . ': ' . $t['number']) . '</title></circle>';
    }
    return '<svg class="s157-plot" viewBox="0 0 628 214" role="img" aria-label="' . esc_attr('Hai số cuối giải đặc biệt của ' . count($tops) . ' kỳ, từ cũ tới mới') . '"><path class="s157-plot-line" d="' . $line . '"/>' . $html . '</svg>';
}

function s157_gap_bars(array $gap): string
{
    $bins = array_fill(0, 13, 0);
    foreach ($gap as $g) {
        $bins[min(12, $g)]++;
    }
    $miss = 0.99 ** 27;
    $html = '';
    foreach ($bins as $i => $k) {
        $want = 100 * $miss ** $i * ($i < 12 ? 1 - $miss : 1);
        $x = 10 + $i * 47;
        $tall = $k * 5.2;
        $html .= '<rect class="s157-plot-bar" x="' . $x . '" y="' . round(190 - $tall, 1) . '" width="36" height="' . round($tall, 1) . '" rx="3"/><path class="s157-plot-want" d="M' . ($x - 4) . ' ' . round(190 - $want * 5.2, 1) . 'h44"/><text x="' . ($x + 18) . '" y="' . round(184 - max($tall, $want * 5.2), 1) . '" text-anchor="middle">' . $k . '</text><text x="' . ($x + 18) . '" y="209" text-anchor="middle">' . ($i < 12 ? $i : '12+') . '</text>';
    }
    return '<svg class="s157-plot" viewBox="0 0 628 214" role="img" aria-label="Số cặp số theo từng khoảng vắng">' . $html . '</svg>';
}
