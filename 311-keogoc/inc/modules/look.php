<?php
defined('ABSPATH') || exit;

function s228_flag_mark(): string
{
    return '<svg class="s228-flagpole" viewBox="0 0 40 60" aria-hidden="true"><path d="M8 2v56" stroke="currentColor" stroke-width="4" stroke-linecap="round"/><path class="s228-flagpole-cloth" d="M10 4l28 11-28 11z"/></svg>';
}

function s228_plain_line(string $line): string
{
    return ltrim(s228_od_sign($line), '+');
}

function s228_was_of(array $e, string $market): array
{
    return ($e['open'][$market][0] ?? null) === $e['od'][$market][0] ? $e['open'][$market] : array('', '', '');
}

function s228_quarter(array $e): string
{
    [$line, $over, $under] = $e['od']['corner'];
    $was = s228_was_of($e, 'corner');
    return s228_event_open($e, 's228-quarter') . s228_flag_mark() . '<span class="s228-quarter-arc"><b>' . esc_html(s228_plain_line($line)) . '</b><small>quả góc</small></span><span class="s228-quarter-text"><time datetime="' . esc_attr(s228_time('c', $e['ts'])) . '">' . esc_html(s228_time('H:i d/m', $e['ts'])) . '</time><strong>' . esc_html($e['home']['name']) . '</strong><strong>' . esc_html($e['away']['name']) . '</strong><span class="s228-quarter-price"><span>Tài ' . s228_od_price($over, $was[1]) . '</span><span>Xỉu ' . s228_od_price($under, $was[2]) . '</span></span></span>' . s228_event_close($e);
}

function s228_more_corners(array $set): string
{
    $rows = array();
    foreach ($set as $e) {
        $chance = s228_od_chance($e['od']['corner_mw'] ?? array());
        if ($chance) {
            $rows[] = array('e' => $e, 'p' => $chance, 'gap' => abs($chance[0] - $chance[2]));
        }
    }
    usort($rows, fn ($a, $b) => $b['gap'] <=> $a['gap']);
    $html = '';
    foreach (array_slice($rows, 0, 6) as $r) {
        $i = $r['p'][0] >= $r['p'][2] ? 0 : 2;
        $html .= '<li>' . s228_event_open($r['e'], 's228-lean') . s228_logo($r['e'][$i ? 'away' : 'home'], 30) . '<span><b>' . esc_html($r['e'][$i ? 'away' : 'home']['name']) . '</b><small>hơn ' . esc_html($r['e'][$i ? 'home' : 'away']['name']) . '</small></span><strong>' . round($r['p'][$i]) . '%</strong><meter min="0" max="100" value="' . round($r['p'][$i]) . '"></meter>' . s228_event_close($r['e']) . '</li>';
    }
    return $html === '' ? '' : '<ol class="s228-leans">' . $html . '</ol>';
}

function s228_bookings(array $cards): string
{
    $html = '';
    foreach ($cards as $e) {
        $was = s228_was_of($e, 'card');
        $html .= '<li>' . s228_event_open($e, 's228-booking') . '<b class="s228-booking-card">' . esc_html(s228_plain_line($e['od']['card'][0])) . '</b><span>' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</span><span class="s228-booking-price"><span>Tài ' . s228_od_price($e['od']['card'][1], $was[1]) . '</span><span>Xỉu ' . s228_od_price($e['od']['card'][2], $was[2]) . '</span></span>' . s228_event_close($e) . '</li>';
    }
    return '<ul class="s228-bookings">' . $html . '</ul>';
}

function s228_home_live(array $live): string
{
    $html = '';
    foreach (array_slice($live['items'], 0, 4) as $e) {
        $line = s228_od_join($e)['od']['corner'][0] ?? '';
        $html .= s228_event_open($e, 's228-launch' . ($e['shut'] ? ' s228-prices-shut' : '')) . '<b class="s228-launch-min">' . esc_html($e['label']) . '</b><span class="s228-launch-pair"><span>' . esc_html($e['home']['name']) . ' <b>' . esc_html((string) $e['home']['score']) . '</b></span><span>' . esc_html($e['away']['name']) . ' <b>' . esc_html((string) $e['away']['score']) . '</b></span></span><small>' . ($line !== '' ? 'Mốc góc trước trận ' . esc_html(s228_plain_line($line)) : 'Trận này không có mốc góc') . (empty($e['od']['ou']) ? '' : '. Bàn thắng: tài ' . esc_html(s228_plain_line($e['od']['ou'][0])) . ' giá ' . s228_od_price($e['od']['ou'][1])) . '</small>' . s228_event_close($e);
    }
    return s228_live('corner', $html === '' ? '<p class="s228-launch-none">' . s228_flag_mark() . '<span>Chưa có trận nào đang đá được nguồn mở giá. Trận vào giờ sẽ hiện ở dải này cùng mốc góc trước trận.</span></p>' : '<h2 class="s228-launch-title">Bóng đang lăn</h2><div class="s228-plays">' . $html . '</div>');
}

function s228_od_cell(string $market, array $e): string
{
    [$title, $names, $line] = S228_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s228-prices-cell s228-prices-blank"><span class="s228-prices-label">' . esc_html($title) . '</span><span class="s228-blankbox">chưa mở</span></div>';
    }
    $was = $line ? s228_was_of($e, $market) : ($e['open'][$market] ?? array());
    $html = $line ? '<b class="s228-arc">' . esc_html(str_ends_with($market, 'ah') ? s228_od_sign((string) $now[0]) : s228_plain_line((string) $now[0])) . '</b>' : '';
    foreach ($names as $i => $name) {
        $at = $line ? $i + 1 : $i;
        $html .= '<span class="s228-prices-side"><i>' . esc_html($name) . '</i>' . s228_od_price((string) $now[$at], (string) ($was[$at] ?? '')) . '</span>';
    }
    return '<div class="s228-prices-cell' . (in_array($market, array('card'), true) ? ' s228-prices-card' : '') . '"><span class="s228-prices-label">' . esc_html($title) . '</span><span class="s228-prices-set">' . $html . '</span></div>';
}

function s228_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s228-kick-team' . ($t['win'] ? ' s228-kick-won' : '') . '">' . s228_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s228_event_open($e, 's228-kick') . '<span class="s228-kick-arc"><b>' . esc_html($e['state'] === 'ns' ? s228_time('H:i', $e['ts']) : ($e['state'] === 'ft' ? 'Hết' : $e['label'])) . '</b><small>' . esc_html(s228_time('d/m', $e['ts'])) . '</small></span><span class="s228-kick-pair">' . $side($e['home']) . $side($e['away']) . '</span>' . s228_event_close($e);
}

function s228_ui_post(array $p): string
{
    return '<article class="s228-deadball"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><time datetime="' . esc_attr(s228_time('c', $p['ts'])) . '">' . esc_html(s228_time('d/m/Y', $p['ts'])) . '</time> · ' . esc_html($p['cat']) . '</p></a></article>';
}

function s228_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s228-document-head"><div>' . s228_crumbs() . '<h1 class="s228-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s228-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s228_flag_mark() . '</header>';
}

function s228_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s228_od_join($e);
    $side = fn (array $t) => '<div class="s228-scoreline-corner">' . s228_logo($t, 56) . '<p class="s228-scoreline-team">' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</p></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    $took = $m['stats']['Corner Kicks'] ?? array();
    $line = $took ? '<p class="s228-scoreline-line">Đã đá <b>' . (int) $took['home'] . '</b> và <b>' . (int) $took['away'] . '</b> quả góc</p>' : '';
    if ($line === '' && !empty($odds['od']['corner'])) {
        $line = '<p class="s228-scoreline-line">Mốc góc' . ($e['state'] === 'live' ? ' trước trận' : '') . ' <b>' . esc_html(s228_plain_line($odds['od']['corner'][0])) . '</b> tài ' . s228_od_price($odds['od']['corner'][1]) . ' xỉu ' . s228_od_price($odds['od']['corner'][2]) . '</p>';
    }
    return '<div class="s228-scoreline s228-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s228-scoreline-mid"><b class="s228-scoreline-big">' . esc_html($e['home']['score'] !== '' ? $e['home']['score'] . ' - ' . $e['away']['score'] : s228_time('H:i', $e['ts'])) . '</b><p>' . esc_html($e['state'] === 'ns' ? s228_day_label(s228_time('Y-m-d', $e['ts'])) : $e['label']) . '</p>' . $line . '<p class="s228-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>' . $side($e['away']) . '</div>';
}
