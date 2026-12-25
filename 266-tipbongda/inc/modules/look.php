<?php
defined('ABSPATH') || exit;

function s235_ui_event(array $e): string
{
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $name = fn (array $t, string $side) => '<span class="s235-belt-' . $side . ($t['win'] ? ' s235-belt-won' : '') . '">' . s235_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $small = $e['state'] === 'ns' ? s235_weekday(s235_time('Y-m-d', $e['ts']), true) . ' ' . s235_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? s235_time('d/m/Y', $e['ts']) : $e['label']);
    return s235_event_open($e, 's235-belt') . $name($e['home'], 'home') . '<span class="s235-belt-mid"><b>' . esc_html($score ? $e['home']['score'] . ' - ' . $e['away']['score'] : ($e['state'] === 'ns' ? s235_time('H:i', $e['ts']) : '–')) . '</b><small>' . esc_html($small) . '</small></span>' . $name($e['away'], 'away') . s235_event_close($e);
}

function s235_ui_post(array $p): string
{
    return '<article class="s235-slip"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s235_time('c', $p['ts'])) . '">' . esc_html(s235_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s235_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s235-folio-head">' . s235_crumbs() . '<div class="s235-ruled"><h1 class="s235-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s235-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s235_chance(array $percent, array $names): string
{
    $cards = $keys = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $top = round(90 - 0.84 * $percent[$i], 1);
        $cards .= '<g class="s235-slot-' . $side . '"><rect x="' . (14 + 94 * $i) . '" y="' . $top . '" width="84" height="150" rx="10"/><text x="' . (56 + 94 * $i) . '" y="' . ($top + 25) . '">' . round($percent[$i]) . '%</text></g>';
        $keys .= '<li><span class="s235-sr">' . round($percent[$i]) . '% </span>' . esc_html($names[$i]) . '</li>';
    }
    return '<div class="s235-slots"><svg viewBox="0 0 300 150" aria-hidden="true">' . $cards . '<path d="M2 122h296v18a10 10 0 0 1-10 10H12a10 10 0 0 1-10-10z"/></svg><ul>' . $keys . '</ul></div>';
}

function s235_match_head(array $m): string
{
    $e = $m['event'];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $half = fn (array $t, string $word) => '<div class="s235-fold-half"><small>' . $word . '</small>' . s235_logo($t, 76) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $line = array_filter(array($e['league']['name'], $e['round'], s235_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s235-fold s235-is-' . $e['state'] . '">' . $half($e['home'], 'Sân nhà') . '<p class="s235-fold-pin"><strong>' . esc_html($score ? $e['home']['score'] . ' - ' . $e['away']['score'] : s235_time('H:i', $e['ts'])) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s235_day_label(s235_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</p>' . $half($e['away'], 'Sân khách') . '<ul><li>' . implode('</li><li>', array_map('esc_html', $line)) . '</li></ul></div>';
}

function s235_lean(float $p): array
{
    return $p >= 55 ? array('yes', 'Nghiêng về có') : ($p <= 45 ? array('no', 'Nghiêng về không') : array('even', 'Gần như năm năm'));
}

function s235_ask(array $e, string $kind, array $m = array()): array
{
    $home = $e['home']['name'];
    $away = $e['away']['name'];
    $card = array('e' => $e, 'kind' => $kind, 'more' => '');
    $share = fn (float $p) => s235_number($p) . '%';
    $over = function (string $side) use ($m) {
        $form = array_slice($m['form'][$side], 0, 5);
        return count(array_filter($form, fn ($f) => array_sum(array_map('intval', explode('-', $f['score']))) > 2)) . '/' . count($form) . ' trận';
    };
    if ($kind === 'win' && $e['chance']) {
        $side = $e['chance'][2] > $e['chance'][0] ? 'away' : 'home';
        $p = $e['chance'][$side === 'home' ? 0 : 2];
        $rows = array('Khả năng hoà' => $share($e['chance'][1]), $e[$side === 'home' ? 'away' : 'home']['name'] . ' thắng' => $share($e['chance'][$side === 'home' ? 2 : 0]));
        if ($m) {
            $h = s235_h2h_count($m);
            $rows += $h['all'] ? array('Thắng khi gặp nhau' => $h[$side] . '/' . $h['all'] . ' lần') : array();
            $card['more'] = s235_dots($m['form'][$side]);
        }
        return $card + array('tag' => 'Thắng thua', 'ask' => $side === 'home' ? "$home có thắng $away không?" : "$away có thắng trên sân $home không?", 'big' => $share($p), 'lean' => s235_lean($p), 'rows' => $rows);
    }
    if ($kind === 'goals' && !empty($e['od']['ou'])) {
        [$line, $up, $down] = $e['od']['ou'];
        $p = s235_od_chance(array($up, $down));
        if (!$p) {
            return array();
        }
        $mark = str_replace('.', ',', $line);
        $rows = array("Giá trên $mark" => s235_od_price($up), "Giá dưới $mark" => s235_od_price($down)) + ($m ? array("$home từ 3 bàn" => $over('home'), "$away từ 3 bàn" => $over('away')) : array());
        return $card + array('tag' => 'Bàn thắng', 'ask' => "$home gặp $away có quá $mark bàn không?", 'big' => $share($p[0]), 'lean' => s235_lean($p[0]), 'rows' => $rows);
    }
    if ($kind === 'both' && !empty($e['od']['btts'])) {
        $p = s235_od_chance($e['od']['btts']);
        if (!$p) {
            return array();
        }
        $rows = array('Ít nhất một đội tịt ngòi' => $share($p[1]), 'Giá có' => s235_od_price($e['od']['btts'][0]), 'Giá không' => s235_od_price($e['od']['btts'][1]));
        return $card + array('tag' => 'Cùng ghi bàn', 'ask' => "$home và $away có cùng ghi bàn không?", 'big' => $share($p[0]), 'lean' => s235_lean($p[0]), 'rows' => $rows);
    }
    if ($kind === 'score' && count($e['cs']) > 7) {
        $set = s235_od_scores($e['cs'], 4);
        $first = (string) key($set);
        $rows = array();
        foreach ($set as $score => $p) {
            $rows['Tỷ số ' . $score] = s235_number($p, 1) . '%';
        }
        return $card + array('tag' => 'Tỷ số', 'ask' => "Tỷ số nào dễ gặp nhất khi $home đá với $away?", 'big' => $first, 'lean' => array('even', 'Dễ gặp, không chắc'), 'rows' => $rows);
    }
    return array();
}

function s235_dots(array $form): string
{
    $html = '';
    foreach (array_slice($form, 0, 5) as $f) {
        $html .= '<li class="s235-seal-' . strtolower($f['res']) . '">' . array('W' => 'T', 'D' => 'H', 'L' => 'B')[$f['res']] . '</li>';
    }
    return $html === '' ? '' : '<p>5 trận gần nhất</p><ul class="s235-marks">' . $html . '</ul>';
}

function s235_flip(array $c, string $class = '', bool $hidden = false): string
{
    $e = $c['e'];
    $rows = '';
    foreach ($c['rows'] as $name => $value) {
        $rows .= '<div><dt>' . esc_html((string) $name) . '</dt><dd>' . $value . '</dd></div>';
    }
    $when = s235_time('H:i', $e['ts']) . ' ' . s235_small_first(s235_weekday(s235_time('Y-m-d', $e['ts']))) . ' ' . s235_time('d/m', $e['ts']);
    return '<article class="s235-flip s235-flip-' . $c['kind'] . ($class !== '' ? ' ' . $class : '') . '" data-flip' . ($hidden ? ' hidden' : '') . '><div class="s235-flip-in">'
        . '<div class="s235-flip-face s235-flip-ask"><p class="s235-flip-tag">' . $c['tag'] . '</p><h3>' . esc_html($c['ask']) . '</h3><p class="s235-flip-who">' . s235_logo($e['home'], 30) . s235_logo($e['away'], 30) . '<span>' . esc_html($e['league']['name']) . '<br>' . esc_html($when) . '</span></p><button type="button" data-turn>Lật thẻ</button></div>'
        . '<div class="s235-flip-face s235-flip-tell" inert><p class="s235-flip-big-no"><b>' . esc_html($c['big']) . '</b><span class="s235-lean s235-lean-' . $c['lean'][0] . '">' . $c['lean'][1] . '</span></p><dl>' . $rows . '</dl>' . ($c['more'] !== '' ? '<div class="s235-flip-more">' . $c['more'] . '</div>' : '') . '<p class="s235-flip-end"><button type="button" data-turn>Lật lại</button>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">Xem trận</a>' : '') . '</p></div></div></article>';
}

function s235_piles(array $items): array
{
    $good = $bad = array();
    foreach ($items as $e) {
        if ($e['state'] !== 'ft' || !$e['chance'] || $e['home']['score'] === '') {
            continue;
        }
        $pick = $e['chance'][2] > $e['chance'][0] ? 2 : 0;
        $real = array(1 => 0, 0 => 1, -1 => 2)[(int) $e['home']['score'] <=> (int) $e['away']['score']];
        $row = array('e' => $e, 'p' => $e['chance'][$pick], 'name' => $e[$pick ? 'away' : 'home']['name']);
        $pick === $real ? $good[] = $row : $bad[] = $row;
    }
    $sort = fn ($a, $b) => $b['p'] <=> $a['p'];
    usort($good, $sort);
    usort($bad, $sort);
    return array('all' => count($good) + count($bad), 'good' => count($good), 'bad' => count($bad), 'sure' => array_slice($good, 0, 3), 'upset' => array_slice($bad, 0, 3));
}

function s235_pile(string $name, string $kind, int $count, string $label, array $rows): string
{
    $html = '';
    foreach ($rows as $r) {
        $e = $r['e'];
        $text = esc_html($e['home']['name'] . ' ' . $e['home']['score'] . ' - ' . $e['away']['score'] . ' ' . $e['away']['name']);
        $html .= '<li>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $text . '</a>' : '<b>' . $text . '</b>') . '<small>' . esc_html($r['name']) . ' được cho ' . round($r['p']) . '% thắng</small></li>';
    }
    return '<div class="s235-pile s235-pile-' . $kind . '"><p class="s235-pile-count"><b>' . $count . '</b><span>thẻ ' . s235_small_first($name) . '</span></p><div><h3>' . $label . '</h3><ul>' . $html . '</ul></div></div>';
}
