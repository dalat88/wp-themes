<?php
defined('ABSPATH') || exit;

const S238_HEALTH = array('good' => 'Khoẻ', 'watch' => 'Cần theo dõi', 'weak' => 'Yếu');

function s238_health(int $points, int $games): string
{
    $share = $games ? $points / $games : 0;
    return $share >= 1.8 ? 'good' : ($share < 1 ? 'weak' : 'watch');
}

function s238_digits(string $value): string
{
    return '<i>' . implode('</i><i>', array_map('esc_html', mb_str_split($value))) . '</i>';
}

function s238_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t, string $side) => '<span class="s238-stroke-' . $side . ($t['win'] ? ' s238-stroke-won' : '') . '">' . s238_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $score ? '<span class="s238-stroke-box"><i>' . (int) $e['home']['score'] . '</i><i>' . (int) $e['away']['score'] . '</i></span>' : '<span class="s238-stroke-hour">' . esc_html($e['state'] === 'ns' ? s238_time('H:i', $e['ts']) : '–') . '</span>';
    $small = $e['state'] === 'ns' ? s238_weekday(s238_time('Y-m-d', $e['ts']), true) . ' ' . s238_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s238_time('d/m/Y', $e['ts']) : $e['label']);
    return s238_event_open($e, 's238-stroke') . $name($e['home'], 'home') . '<span class="s238-stroke-mid">' . $mid . '<small>' . esc_html($small) . '</small></span>' . $name($e['away'], 'away') . s238_event_close($e);
}

function s238_ui_post(array $p): string
{
    return '<article class="s238-memo"><time datetime="' . esc_attr(s238_time('c', $p['ts'])) . '">Ngày ' . esc_html(s238_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s238_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s238-folio-head">' . s238_crumbs() . '<div class="s238-inputrow"><h1 class="s238-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s238-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s238_chance(array $percent, array $names): string
{
    $x = 0;
    $parts = $keys = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $w = 4 * $percent[$i];
        $parts .= '<rect class="s238-tablet-' . $side . '" x="' . round($x, 1) . '" y="0" width="' . round($w, 1) . '" height="44"/>';
        $x += $w;
        $keys .= '<li class="s238-tablet-' . $side . '"><b>' . round($percent[$i]) . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    $id = 's238-tablet-' . substr(md5(implode('|', $names) . implode('|', $percent)), 0, 8);
    return '<div class="s238-tablet"><svg viewBox="0 0 400 44" aria-hidden="true"><defs><clipPath id="' . $id . '"><rect width="400" height="44" rx="22"/></clipPath></defs><g clip-path="url(#' . $id . ')">' . $parts . '<rect class="s238-tablet-shine" x="18" y="7" width="364" height="7" rx="3.5"/></g></svg><ul>' . $keys . '</ul></div>';
}

function s238_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t, string $word, string $side) => '<div class="s238-paper-team"><p>' . $word . '</p>' . s238_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($score ? '<strong>' . s238_digits((string) $e[$side]['score']) . '</strong>' : '') . '</div>';
    $rows = array('Giải đấu' => $e['league']['name'], 'Vòng' => $e['round'], 'Bóng lăn' => s238_time('H:i d/m/Y', $e['ts']), 'Tình trạng' => $e['state'] === 'ns' ? 'Chưa đá' : $e['label'], 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Ghi chú' => $e['note']);
    $list = '';
    foreach (array_filter($rows) as $name => $value) {
        $list .= '<div><dt>' . $name . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s238-paper s238-is-' . $e['state'] . '">' . $team($e['home'], 'Đội chủ nhà', 'home') . $team($e['away'], 'Đội khách', 'away') . '<dl>' . $list . '</dl></div>';
}

function s238_last(array $t): array
{
    $n = array('gf' => 0, 'ga' => 0, 'scored' => 0, 'clean' => 0, 'road' => 0, 'list' => array());
    foreach (array_slice($t['form'], -6) as $f) {
        $us = (string) $f['e']['home']['id'] === (string) $t['team']['id'] ? 'home' : 'away';
        $a = (int) $f['e'][$us]['score'];
        $b = (int) $f['e'][$us === 'home' ? 'away' : 'home']['score'];
        $n['gf'] += $a;
        $n['ga'] += $b;
        $n['scored'] += $a ? 1 : 0;
        $n['clean'] += $b ? 0 : 1;
        $n['road'] += $us === 'away' && $f['r'] !== 'L' ? 1 : 0;
        $n['list'][] = array('r' => $f['r'], 'score' => "$a-$b", 'who' => $f['e'][$us === 'home' ? 'away' : 'home'], 'home' => $us === 'home');
    }
    return $n;
}

function s238_climb(array $marks): array
{
    $sum = 0;
    $out = array(0);
    foreach ($marks as $r) {
        $sum += array('W' => 3, 'D' => 1, 'L' => 0)[$r];
        $out[] = $sum;
    }
    return $out;
}

function s238_average(array $rows): array
{
    $sums = array_fill(0, 7, 0);
    $full = array_filter($rows, fn ($t) => $t['games'] === 6);
    foreach ($full as $t) {
        foreach (s238_climb($t['marks']) as $i => $p) {
            $sums[$i] += $p;
        }
    }
    return $full ? array_map(fn ($s) => $s / count($full), $sums) : array();
}

function s238_growth(array $t, array $average): string
{
    $at = fn (int $i, float $p) => round(44 + 74 * $i, 1) . ' ' . round(268 - 13.6 * $p, 1);
    $path = fn (array $set) => 'M' . implode('L', array_map($at, array_keys($set), $set));
    $grid = $dots = '';
    foreach (range(0, 18, 3) as $p) {
        $y = round(268 - 13.6 * $p, 1);
        $grid .= '<path d="M44 ' . $y . 'h444"/><text x="34" y="' . ($y + 5) . '">' . $p . '</text>';
    }
    $me = s238_climb($t['marks']);
    $last = count($me) - 1;
    foreach ($me as $i => $p) {
        [$x, $y] = explode(' ', $at($i, $p));
        $grid .= '<path d="M' . $x . ' 23v245"/>' . ($i ? '<text class="s238-growth-day" x="' . $x . '" y="291">' . 'trận ' . $i . '</text>' : '');
        $dots .= $i ? '<circle class="s238-growth-' . strtolower($t['marks'][$i - 1]) . '" cx="' . $x . '" cy="' . $y . '" r="6"/>' : '';
    }
    [$x, $y] = explode(' ', $at($last, $me[$last]));
    return '<svg class="s238-growth" viewBox="0 0 520 300" role="img" aria-label="' . esc_attr('Điểm cộng dồn qua ' . $last . ' trận của ' . $t['team']['name'] . ': ' . implode(', ', array_slice($me, 1))) . '"><g class="s238-growth-grid">' . $grid . '</g><path class="s238-growth-max" d="' . $path(range(0, 3 * $last, 3)) . '"/>' . ($average ? '<path class="s238-growth-mean" d="' . $path($average) . '"/>' : '') . '<path class="s238-growth-me" d="' . $path($me) . '"/>' . $dots . '<text class="s238-growth-sum" x="' . $x . '" y="' . max(20, $y - 16) . '">' . $me[$last] . '</text></svg>';
}

function s238_sheet(array $t, int $rank, array $average, string $league): string
{
    $n = s238_last($t);
    $win = count(array_keys($t['marks'], 'W', true));
    $tail = array_slice($t['marks'], -3);
    $checks = array(
        array($win >= 3, 'Thắng ít nhất 3 trận', $win . ' trận'),
        array($n['scored'] >= 5, 'Ghi bàn từ 5 trận trở lên', $n['scored'] . ' trận'),
        array($n['clean'] >= 2, 'Giữ sạch lưới từ 2 trận', $n['clean'] . ' trận'),
        array($n['gf'] > $n['ga'], 'Ghi nhiều hơn thủng', $n['gf'] . '-' . $n['ga']),
        array(!in_array('L', $tail, true), 'Không thua 3 trận cuối', implode(' ', array_map(fn ($r) => array('W' => 'T', 'D' => 'H', 'L' => 'B')[$r], $tail))),
        array($n['road'] > 0, 'Có điểm trên sân khách', $n['road'] . ' trận'),
    );
    $list = '';
    foreach ($checks as [$ok, $name, $value]) {
        $list .= '<li class="s238-check-' . ($ok ? 'yes' : 'no') . '"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="2"/><path d="' . ($ok ? 'm6 12 4.500 5L19 5' : 'M7 7l10 10M17 7 7 17') . '"/></svg><span>' . $name . '<span class="s238-sr">: ' . ($ok ? 'đạt' : 'không đạt') . '</span></span><b>' . $value . '</b></li>';
    }
    $games = '';
    foreach (array_reverse($n['list']) as $g) {
        $games .= '<li class="s238-dose-' . strtolower($g['r']) . '"><b>' . esc_html($g['score']) . '</b>' . s238_logo($g['who'], 24) . '<span>' . esc_html($g['who']['name']) . '</span><small>' . ($g['home'] ? 'sân nhà' : 'sân khách') . '</small></li>';
    }
    $kind = s238_health($t['points'], $t['games']);
    $name = $t['team']['name'];
    $facts = array('Tên đội' => $t['team']['url'] !== '' ? '<a href="' . esc_url($t['team']['url']) . '">' . esc_html($name) . '</a>' : esc_html($name), 'Giải' => esc_html($league), 'Đã có kết quả' => $t['pl'] . ' trận', 'Xếp thể trạng' => 'thứ ' . $rank);
    $head = '';
    foreach ($facts as $label => $value) {
        $head .= '<div><dt>' . $label . '</dt><dd>' . $value . '</dd></div>';
    }
    return '<article class="s238-sheet" data-sheet="' . (int) $t['team']['id'] . '"' . ($rank > 1 ? ' hidden' : '') . '><dl class="s238-sheet-head">' . $head . '</dl><div class="s238-sheet-weight"><h2>Cân nặng tính bằng điểm</h2>' . s238_growth($t, $average) . '<p class="s238-sheet-key"><span>' . esc_html($name) . '</span><span>trung bình giải</span><span>thắng cả</span></p></div><div class="s238-sheet-tests"><h2>Sáu chỉ tiêu</h2><ul>' . $list . '</ul><p class="s238-seal s238-seal-' . $kind . '"><span>' . S238_HEALTH[$kind] . '</span><small>' . $t['points'] . '/' . 3 * $t['games'] . ' điểm</small></p></div><div class="s238-sheet-doses"><h2>Từng trận, mới nhất trước</h2><ol>' . $games . '</ol></div></article>';
}

function s238_ward(int $id): string
{
    $teams = s238_fb_teams($id);
    $rows = s238_form_rows($teams['items']);
    if (count($rows) < 8) {
        return '';
    }
    $line = function (array $t) {
        $kind = s238_health($t['points'], $t['games']);
        $spark = '';
        foreach (s238_climb($t['marks']) as $i => $p) {
            $spark .= ($i ? 'L' : 'M') . (3 + 14 * $i) . ' ' . round(29 - 1.45 * $p, 1);
        }
        $name = esc_html($t['team']['name']);
        return '<li class="s238-ward-' . $kind . '">' . s238_logo($t['team'], 24) . ($t['team']['url'] !== '' ? '<a href="' . esc_url($t['team']['url']) . '">' . $name . '</a>' : '<span>' . $name . '</span>') . '<svg viewBox="0 0 90 32" aria-hidden="true"><path d="' . $spark . '"/></svg><b>' . $t['points'] . '</b></li>';
    };
    $link = s238_url('form', array($id, (string) $teams['league']['name']));
    return '<article class="s238-ward"><h3>' . ($link !== '' ? '<a href="' . esc_url($link) . '">' . esc_html($teams['league']['name']) . '</a>' : esc_html($teams['league']['name'])) . '</h3><ul>' . implode('', array_map($line, array_slice($rows, 0, 3))) . '</ul><ul>' . implode('', array_map($line, array_slice($rows, -3))) . '</ul></article>';
}

function s238_visit(array $e, array $state): string
{
    $side = function (array $t) use ($state) {
        $kind = $state[$t['id']] ?? '';
        return '<span class="s238-visit-team">' . s238_logo($t, 26) . '<span><b>' . esc_html($t['name']) . '</b>' . ($kind !== '' ? '<small class="s238-tone-' . $kind . '">' . S238_HEALTH[$kind] . '</small>' : '') . '</span></span>';
    };
    $inner = '<time datetime="' . esc_attr(s238_time('c', $e['ts'])) . '">' . esc_html(s238_time('H:i', $e['ts'])) . '<small>' . esc_html(s238_weekday(s238_time('Y-m-d', $e['ts']), true) . ' ' . s238_time('d/m', $e['ts'])) . '</small></time>' . $side($e['home']) . $side($e['away']);
    return '<li>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
}
