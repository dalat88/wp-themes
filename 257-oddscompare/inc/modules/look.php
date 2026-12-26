<?php
defined('ABSPATH') || exit;

function s229_source_sets(array $e): array
{
    return array_values(array_filter($e['src'], fn ($s) => !empty($s['mw'])));
}

function s229_side_names(array $e): array
{
    return array($e['home']['name'], 'Hoà', $e['away']['name']);
}

function s229_gap_of(array $e): array
{
    $sets = array_column(s229_source_sets($e), 'mw');
    $best = array('gap' => 0, 'side' => 0, 'prices' => array());
    foreach (array(0, 1, 2) as $i) {
        $prices = array_map('floatval', array_column($sets, $i));
        $gap = $prices && min($prices) > 1 ? 100 * (max($prices) / min($prices) - 1) : 0;
        if ($gap > $best['gap'] && max($prices) < 8) {
            $best = array('gap' => $gap, 'side' => $i, 'prices' => $prices);
        }
    }
    return $best;
}

function s229_widest(array $items, int $max): array
{
    $out = array();
    foreach ($items as $e) {
        $gap = s229_gap_of($e);
        if ($gap['gap'] > 1) {
            $out[] = array('wide' => $gap) + $e;
        }
    }
    usort($out, fn ($a, $b) => $b['wide']['gap'] <=> $a['wide']['gap']);
    return array_slice($out, 0, $max);
}

function s229_od_sources(array $e): string
{
    $sets = s229_source_sets($e);
    if (count($sets) < 2) {
        return '';
    }
    $heads = array('Cửa');
    foreach ($sets as $i => $set) {
        $heads[] = 'Nguồn ' . ($i + 1);
    }
    $heads[] = 'Lệch';
    $rows = array();
    foreach (s229_side_names($e) as $i => $name) {
        $prices = array_map('floatval', array_column(array_column($sets, 'mw'), $i));
        $cells = array('<span class="s229-person-side"><i>' . array('1', 'X', '2')[$i] . '</i>' . esc_html($name) . '</span>');
        foreach ($sets as $set) {
            $price = (string) $set['mw'][$i];
            $cells[] = '<b class="s229-value' . ((float) $price === max($prices) && max($prices) > min($prices) ? ' s229-value-best' : '') . '" data-price="' . esc_attr($price) . '">' . esc_html($price) . '</b>';
        }
        $cells[] = s229_number(100 * (max($prices) / min($prices) - 1), 1) . '%';
        $rows[] = $cells;
    }
    $lines = array('Mốc tài xỉu');
    foreach ($sets as $set) {
        $ou = $set['ou'] ?? array();
        $lines[] = $ou ? '<span class="s229-pricebox-line">' . esc_html(ltrim(s229_od_sign($ou[0]), '+')) . '<small>' . esc_html($ou[1]) . '</small><small>' . esc_html($ou[2]) . '</small></span>' : '<span class="s229-zero">–</span>';
    }
    $lines[] = '';
    $rows[] = $lines;
    return s229_table($heads, $rows, 's229-pricebox-sources');
}

function s229_pick(array $e, int $i): string
{
    $gap = s229_gap_of($e)['gap'];
    return '<li><a class="s229-picked" href="#s229-khay-' . ($i + 1) . '" data-pick="s229-khay-' . ($i + 1) . '"' . ($i ? '' : ' aria-current="true"') . '><time datetime="' . esc_attr(s229_time('c', $e['ts'])) . '">' . esc_html(s229_time('H:i', $e['ts'])) . '<small>' . esc_html(s229_time('d/m', $e['ts'])) . '</small></time><span>' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</span><b>' . s229_number($gap, 1) . '%</b></a></li>';
}

function s229_tray(array $e, int $i): string
{
    $gap = s229_gap_of($e);
    $say = $gap['prices'] ? '<p class="s229-tray-gap">Lệch nhiều nhất ở cửa <b>' . esc_html(s229_side_names($e)[$gap['side']]) . '</b>: thấp ' . number_format(min($gap['prices']), 2) . ', cao ' . number_format(max($gap['prices']), 2) . '.</p>' : '';
    $name = esc_html($e['home']['name']) . ' <i>và</i> ' . esc_html($e['away']['name']);
    return '<article class="s229-tray" id="s229-khay-' . ($i + 1) . '" data-tray' . s229_event_attrs($e) . '><header><p>' . esc_html(s229_time('H:i d/m', $e['ts']) . ' · ' . $e['league']['name']) . '</p><h2>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h2></header>' . s229_od_sources($e) . $say . s229_od_sheet($e, array('mw', 'ah', 'ou', 'h1_mw', 'btts', 'h1_ou')) . ($e['url'] !== '' ? '<a class="s229-section-link" href="' . esc_url($e['url']) . '">Mở trang trận này' . s229_icon('go', 16) . '</a>' : '') . '</article>';
}

function s229_spread(array $wide): string
{
    $html = '';
    foreach ($wide as $e) {
        $w = $e['wide'];
        $low = min($w['prices']);
        $high = max($w['prices']);
        $dots = '';
        foreach ($w['prices'] as $price) {
            $x = round(12 + 276 * ($price - $low) / ($high - $low), 1);
            $dots .= '<circle cx="' . $x . '" cy="12" r="6"' . ($price === $high ? ' class="s229-blip-best"' : '') . '/>';
        }
        $html .= '<li>' . s229_event_open($e, 's229-range') . '<span class="s229-range-name"><b>' . esc_html(array('1', 'X', '2')[$w['side']] . ' · ' . s229_side_names($e)[$w['side']]) . '</b><small>' . esc_html($e['home']['name'] . ' - ' . $e['away']['name'] . ', ' . s229_time('H:i d/m', $e['ts'])) . '</small></span><span class="s229-range-low">' . number_format($low, 2) . '</span><svg viewBox="0 0 300 24" aria-hidden="true"><path d="M12 12H288"/>' . $dots . '</svg><span class="s229-range-high">' . number_format($high, 2) . '</span><strong>' . s229_number($w['gap'], 1) . '%</strong>' . s229_event_close($e) . '</li>';
    }
    return '<ol class="s229-ranges">' . $html . '</ol>';
}

function s229_then_now(array $moves): string
{
    $html = '';
    foreach ($moves as $e) {
        $then = $now = '';
        foreach (array(0, 1, 2) as $i) {
            $then .= '<td>' . esc_html($e['open']['mw'][$i]) . '</td>';
            $now .= '<td' . ($i === $e['move']['side'] ? ' class="s229-marked"' : '') . '>' . s229_od_price($e['od']['mw'][$i], $e['open']['mw'][$i]) . '</td>';
        }
        $name = esc_html($e['home']['name'] . ' - ' . $e['away']['name']);
        $html .= '<tr' . s229_event_attrs($e) . '><th scope="row">' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '<small>' . esc_html(s229_time('H:i d/m', $e['ts'])) . '</small></th>' . $then . $now . '</tr>';
    }
    return '<div class="s229-glide"><table class="s229-then"><thead><tr><th rowspan="2" scope="col">Trận</th><th colspan="3" scope="colgroup">Lúc mở</th><th colspan="3" scope="colgroup">Bây giờ</th></tr><tr><th scope="col">1</th><th scope="col">X</th><th scope="col">2</th><th scope="col">1</th><th scope="col">X</th><th scope="col">2</th></tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function s229_home_live(array $live): string
{
    $html = '';
    foreach (array_slice(array_values(array_filter($live['items'], fn ($e) => !empty($e['od']['mw']))), 0, 5) as $e) {
        $pre = $e['open']['mw'] ?? array();
        $html .= '<li>' . s229_event_open($e, 's229-twin' . ($e['shut'] ? ' s229-pricebox-shut' : '')) . '<span class="s229-twin-name"><b>' . esc_html($e['label']) . '</b> ' . esc_html($e['home']['name'] . ' ' . $e['home']['score'] . '-' . $e['away']['score'] . ' ' . $e['away']['name']) . '</span><span class="s229-twin-pre"><i>Trước trận</i>' . ($pre ? '<span>' . implode('</span><span>', array_map('esc_html', $pre)) . '</span>' : '<span class="s229-zero">không ghi được</span>') . '</span><span class="s229-twin-now"><i>Bây giờ</i>' . implode('', array_map(fn ($i) => '<span>' . s229_od_price($e['od']['mw'][$i], (string) ($pre[$i] ?? '')) . '</span>', array(0, 1, 2))) . '</span>' . s229_event_close($e) . '</li>';
    }
    return s229_live('twin', $html === '' ? '<p class="s229-twin-none">Khay trong trận đang trống. Khi một trận có giá lúc bóng lăn, giá đó sẽ nằm cạnh giá trước trận ở đây.</p>' : '<section class="s229-section"><h2 class="s229-section-title">Trước trận và trong trận</h2><ol class="s229-twins">' . $html . '</ol></section>');
}

function s229_od_cell(string $market, array $e): string
{
    [$title, $names, $line] = S229_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s229-pricebox-cell s229-pricebox-blank"><span class="s229-pricebox-label">' . esc_html($title) . '</span><span class="s229-zero">chưa có nguồn nào</span></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $show = fn (string $v) => str_ends_with($market, 'ah') ? s229_od_sign($v) : ltrim(s229_od_sign($v), '+');
    $html = '';
    foreach ($names as $i => $name) {
        $at = $line ? $i + 1 : $i;
        $html .= '<span class="s229-pricebox-side"><i>' . esc_html($name) . '</i><s>' . esc_html((string) ($was[$at] ?? '–')) . '</s>' . s229_od_price((string) $now[$at], $same ? (string) ($was[$at] ?? '') : '') . '</span>';
    }
    return '<div class="s229-pricebox-cell"><span class="s229-pricebox-label">' . esc_html($title) . ($line ? ' <b>' . esc_html($show((string) $now[0])) . '</b>' . (!$same && $was ? ' <small>mở ' . esc_html($show((string) $was[0])) . '</small>' : '') : '') . '</span><span class="s229-pricebox-heads" aria-hidden="true"><i>mở</i><i>nay</i></span>' . $html . '</div>';
}

function s229_ui_event(array $e): string
{
    $half = fn (array $t) => '<span class="s229-half' . ($t['win'] ? ' s229-half-won' : '') . '">' . s229_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    return s229_event_open($e, 's229-halves') . '<span class="s229-halves-when">' . esc_html($e['state'] === 'ns' ? s229_time('H:i', $e['ts']) : $e['label']) . ' <small>' . esc_html(s229_time('d/m', $e['ts'])) . '</small></span>' . $half($e['home']) . $half($e['away']) . s229_event_close($e);
}

function s229_ui_post(array $p): string
{
    return '<article class="s229-memo"><a href="' . esc_url($p['url']) . '"><h3><span>' . esc_html($p['title']) . '</span></h3><p>' . esc_html($p['cat']) . ' · <time datetime="' . esc_attr(s229_time('c', $p['ts'])) . '">' . esc_html(s229_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s229_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s229-sheetpage-head"><div class="s229-sheetpage-name">' . s229_crumbs() . '<h1 class="s229-sheetpage-title">' . esc_html($title) . '</h1></div><div class="s229-sheetpage-side">' . ($lead !== '' ? '<p class="s229-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s229_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s229_live_odds($e);
    $side = fn (array $t, int $i) => '<div class="s229-tally-half">' . s229_logo($t, 52) . '<p class="s229-tally-team">' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</p>' . (empty($odds['od']['mw']) ? '' : '<p class="s229-tally-pair"><span>Mở ' . esc_html((string) ($odds['open']['mw'][$i] ?? '–')) . '</span><span>Nay ' . s229_od_price($odds['od']['mw'][$i], (string) ($odds['open']['mw'][$i] ?? '')) . '</span></p>') . '</div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', !empty($odds['early']) && !empty($odds['od']['mw']) ? 'Giá trước trận' : ''));
    return '<div class="s229-tally s229-is-' . $e['state'] . '"><div class="s229-tally-trays">' . $side($e['home'], 0) . $side($e['away'], 2) . '<p class="s229-tally-big">' . esc_html($e['home']['score'] !== '' ? $e['home']['score'] . ':' . $e['away']['score'] : s229_time('H:i', $e['ts'])) . '</p></div><p class="s229-tally-meta">' . esc_html(($e['state'] === 'ns' ? s229_day_label(s229_time('Y-m-d', $e['ts'])) : $e['label']) . ' · ' . implode(' · ', $meta)) . '</p></div>';
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'inter-latin.woff2',
        'plus-jakarta-latin.woff2',
        'inter-vietnamese.woff2',
        'plus-jakarta-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
