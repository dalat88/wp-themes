<?php
defined('ABSPATH') || exit;

function s159_ui_post(array $p): string
{
    return '<article class="s159-dossier"><a class="s159-dossier-tab" href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s159_time('c', $p['ts'])) . '">' . esc_html(s159_time('d/m/Y', $p['ts'])) . '</time></div></article>';
}

function s159_dots(array $count): string
{
    $low = min($count);
    $high = max($count);
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li class="s159-point-' . ($high > $low ? (int) round(6 * ($k - $low) / ($high - $low)) : 0) . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . '</span></li>';
    }
    return $html;
}

function s159_heat(array $count, string $word = 'lần'): string
{
    return '<ol class="s159-dots">' . s159_dots($count) . '</ol><p class="s159-helpline">Chấm càng to thì cặp số đã về càng nhiều, từ ' . min($count) . ' tới ' . max($count) . ' ' . esc_html($word) . '.</p>';
}

function s159_lens_field(array $count): string
{
    $plain = '';
    foreach (array_keys($count) as $n) {
        $plain .= '<li>' . esc_html((string) $n) . '</li>';
    }
    return '<div class="s159-fieldset" data-field role="img" aria-label="Kính soi trên bảng trăm cặp số"><ol class="s159-fieldset-plain">' . $plain . '</ol><i class="s159-fieldset-grip"></i><div class="s159-fieldset-lens"><ol class="s159-dots s159-fieldset-near">' . s159_dots($count) . '</ol></div></div>';
}

function s159_proof(array $draw): string
{
    $north = $draw['region'] === 'mb';
    $sizes = S159_SIZES[$north ? 'mb' : 'mn'];
    $head = $rows = '';
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col">' . s159_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    foreach ($north ? array_keys($sizes) : array_reverse(array_keys($sizes)) as $key) {
        [$many, $digits] = $sizes[$key];
        $cells = '';
        foreach ($draw['boards'] as $b) {
            $set = '';
            for ($i = 0; $i < $many; $i++) {
                $n = (string) ($b['prizes'][$key][$i] ?? '');
                $set .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s159-pending" aria-label="Chưa quay">' . str_repeat('?', $digits) . '</span>';
            }
            $cells .= '<td><div class="s159-proof-set' . ($north ? ' s159-proof-by-' . ($many === 4 ? 4 : min(3, $many)) : '') . '">' . $set . '</div></td>';
        }
        $rows .= '<tr class="s159-proof-' . $key . '"><th scope="row"><abbr title="' . esc_attr(S159_PRIZES[$key]) . '">' . ($key === 'db' ? 'ĐB' : 'G' . $key[1]) . '</abbr></th>' . $cells . '</tr>';
    }
    return '<table class="s159-proof s159-proof-x' . count($draw['boards']) . '"><thead><tr><th scope="col"><span class="s159-sr">Giải</span></th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s159_facts(array $draw): string
{
    $html = '';
    foreach ($draw['boards'] as $b) {
        $tails = array_count_values(array_map(fn ($t) => 'n' . $t[0], s159_lot_tails($b)));
        if (!$tails) {
            continue;
        }
        $twice = array_map(fn ($n) => substr((string) $n, 1), array_keys(array_filter($tails, fn ($k) => $k > 1)));
        $heads = s159_lot_heads($b);
        $quiet = fn (array $set) => implode(', ', array_keys(array_filter($set, fn ($list) => !$list))) ?: 'không có';
        $html .= '<li><b>' . esc_html($b['name']) . '</b><dl><div><dt>Cặp khác nhau</dt><dd>' . count($tails) . '/' . array_sum($tails) . '</dd></div><div><dt>Về từ hai lần</dt><dd>' . ($twice ? esc_html(implode(', ', $twice)) : 'không có') . '</dd></div><div><dt>Đầu câm</dt><dd>' . $quiet($heads['head']) . '</dd></div><div><dt>Đuôi câm</dt><dd>' . $quiet($heads['end']) . '</dd></div></dl></li>';
    }
    return $html === '' ? '' : '<div class="s159-facts"><h3>Soi lại kỳ này</h3><ul>' . $html . '</ul></div>';
}

function s159_ui_board(array $draw): string
{
    return '<div class="s159-desk">' . s159_proof($draw) . s159_facts($draw) . '</div>';
}

function s159_trials(int $many = 100): array
{
    $draws = array();
    foreach (array_reverse(s159_lot_history('mb', $many + 40)['items']) as $draw) {
        $board = $draw['boards'][0] ?? array();
        $tails = $board ? array_column(s159_lot_tails($board), 0) : array();
        if (count($tails) === 27) {
            $draws[] = array('day' => $draw['day'], 'db' => (string) $board['prizes']['db'][0], 'g1' => (string) $board['prizes']['g1'][0], 'tails' => $tails);
        }
    }
    $hits = array('roi' => 0, 'bong' => 0, 'lon' => 0, 'ghep' => 0, 'gan' => 0, 'nong' => 0);
    $seen = $hot = array();
    for ($i = 0; $i < 100; $i++) {
        $seen['n' . sprintf('%02d', $i)] = -1;
        $hot['n' . sprintf('%02d', $i)] = 0;
    }
    $tested = 0;
    $start = max(31, count($draws) - $many);
    foreach ($draws as $i => $draw) {
        if ($i >= $start) {
            $last = $draws[$i - 1];
            $tail = substr($last['db'], -2);
            $picks = array(
                'roi' => $tail,
                'bong' => (((int) $tail[0] + 5) % 10) . (((int) $tail[1] + 5) % 10),
                'lon' => strrev($tail),
                'ghep' => $last['db'][0] . substr($last['g1'], -1),
                'gan' => substr((string) array_search(min($seen), $seen, true), 1),
                'nong' => substr((string) array_search(max($hot), $hot, true), 1),
            );
            foreach ($picks as $key => $pick) {
                $hits[$key] += in_array($pick, $draw['tails'], true) ? 1 : 0;
            }
            $tested++;
        }
        foreach ($draw['tails'] as $n) {
            $seen['n' . $n] = $i;
            $hot['n' . $n]++;
        }
        foreach ($i >= 30 ? $draws[$i - 30]['tails'] : array() as $n) {
            $hot['n' . $n]--;
        }
    }
    return array('hits' => $hits, 'tested' => $tested, 'draws' => array_slice($draws, -$many));
}

function s159_gauge(float $rate, float $base, float $spread): string
{
    $x = fn (float $v) => round(20 + min(50, max(0, $v)) * 7.2, 1);
    $html = '';
    foreach (array(0, 10, 20, 30, 40, 50) as $mark) {
        $html .= '<text x="' . $x($mark) . '" y="88" text-anchor="middle">' . $mark . '%</text>';
    }
    return '<svg class="s159-gauge" viewBox="0 0 400 96" role="img" aria-label="' . esc_attr('Tỷ lệ trúng ' . number_format($rate, 0) . '%, chọn bừa ' . number_format($base, 1, ',', '') . '%') . '"><path class="s159-gauge-line" d="M20 56h360"/><rect x="' . $x($base - $spread) . '" y="42" width="' . round($spread * 14.4, 1) . '" height="28" rx="14"/><path class="s159-gauge-base" d="M' . $x($base) . ' 36v40"/><path class="s159-gauge-arm" d="M' . ($x($rate) + 14) . ' 48l16 17"/><circle cx="' . $x($rate) . '" cy="34" r="20"/><text class="s159-gauge-value" x="' . $x($rate) . '" y="40" text-anchor="middle">' . round($rate) . '</text>' . $html . '</svg>';
}
