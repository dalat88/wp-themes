<?php
defined('ABSPATH') || exit;

function s227_warm_home(): void
{
    $paths = array('football/odds/live.json', 'football/live.json', 'football/video/live.json');
    foreach (array(0, 1) as $i) {
        $paths[] = s227_fb_path('fixtures', s227_day($i));
        $paths[] = s227_fb_path('odds', s227_day($i));
    }
    S227_Feed::many($paths);
}

function s227_wave_path(array $points, int $w, int $h): string
{
    $step = $w / max(1, count($points) - 1);
    $y = fn (float $v) => round($h - $v * $h / 100, 1);
    $path = 'M0 ' . $y($points[0]);
    foreach (array_slice($points, 1) as $i => $v) {
        $path .= ' H' . round(($i + 1) * $step - $step / 3, 1) . ' L' . round(($i + 1) * $step, 1) . ' ' . $y($v);
    }
    return $path;
}

function s227_wave(array $e): string
{
    $steps = array_map(fn ($t) => s227_od_chance($t['p']['mw']), array_values(array_filter(($e['run'] ?? array()) ?: ($e['trail'] ?? array()), fn ($t) => !empty($t['p']['mw']))));
    $first = empty($e['run']) ? s227_od_chance($e['open']['mw'] ?? array()) : array();
    if ($first) {
        array_unshift($steps, $first);
    }
    if ($e['chance']) {
        $steps[] = $e['chance'];
    }
    if (count($steps) < 2) {
        return '<svg class="s227-wave" viewBox="0 0 600 100" preserveAspectRatio="none" aria-hidden="true"><path class="s227-wave-draw" d="M0 50H600"/></svg>';
    }
    $html = '';
    foreach (array(1 => 'draw', 2 => 'away', 0 => 'home') as $i => $side) {
        $html .= '<path class="s227-wave-' . $side . '" d="' . s227_wave_path(array_column($steps, $i), 600, 100) . '"/>';
    }
    return '<svg class="s227-wave" viewBox="0 0 600 100" preserveAspectRatio="none" role="img" aria-label="' . esc_attr('Đường xác suất: ' . $e['home']['name'] . ' ' . round($e['chance'][0] ?? 0) . '%, hoà ' . round($e['chance'][1] ?? 0) . '%, ' . $e['away']['name'] . ' ' . round($e['chance'][2] ?? 0) . '%') . '">' . $html . '</svg>';
}

function s227_vitals(array $e): string
{
    $html = '';
    foreach (array('home' => '1', 'draw' => 'X', 'away' => '2') as $side => $sign) {
        $i = array('home' => 0, 'draw' => 1, 'away' => 2)[$side];
        $html .= '<span class="s227-vital-' . $side . '"><i>' . $sign . '</i>' . s227_od_price((string) ($e['od']['mw'][$i] ?? ''), (string) ($e['open']['mw'][$i] ?? '')) . '</span>';
    }
    return '<span class="s227-vitals">' . $html . '</span>';
}

function s227_channel(array $e): string
{
    $on = $e['state'] === 'live';
    $score = fn (string $side) => $on ? '<b>' . esc_html((string) $e[$side]['score']) . '</b>' : '';
    $more = array();
    foreach (array('ah' => 'Chấp ', 'ou' => 'Tài xỉu ') as $market => $name) {
        $set = $e['od'][$market] ?? array();
        $more[] = $set ? $name . ($market === 'ah' ? s227_od_sign($set[0]) : ltrim(s227_od_sign($set[0]), '+')) . ': ' . $set[1] . ' / ' . $set[2] : '';
    }
    $more = implode(' · ', array_filter($more));
    return s227_event_open($e, 's227-channel' . ($on ? ' s227-channel-on' : '') . (!empty($e['shut']) ? ' s227-prices-shut' : ''))
        . '<span class="s227-channel-tag"><b>' . esc_html($on ? $e['label'] : s227_time('H:i', $e['ts'])) . '</b><small>' . esc_html($on ? $e['league']['name'] : s227_time('d/m', $e['ts']) . ' · ' . $e['league']['name']) . '</small></span>'
        . '<span class="s227-channel-pair"><span>' . s227_logo($e['home'], 22) . '<span>' . esc_html($e['home']['name']) . '</span>' . $score('home') . '</span><span>' . s227_logo($e['away'], 22) . '<span>' . esc_html($e['away']['name']) . '</span>' . $score('away') . '</span></span>'
        . '<span class="s227-channel-screen">' . s227_wave($e) . ($more !== '' ? '<small>' . esc_html($more) . '</small>' : '') . '</span>' . s227_vitals($e) . s227_event_close($e);
}

function s227_home_live(array $live): string
{
    $set = array_slice(array_values(array_filter($live['items'], fn ($e) => !empty($e['od']['mw']))), 0, 8);
    return s227_live('pulse', $set
        ? '<p class="s227-signal s227-signal-on">' . count($live['items']) . ' kênh đang có sóng</p><div class="s227-channels s227-channels-on">' . implode('', array_map('s227_channel', $set)) . '</div>'
        : '<div class="s227-flat"><svg viewBox="0 0 1200 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60H420l14-8 12 8h18l8 10 16-62 18 78 10-26h26l20-14 22 14H1200"/></svg><p class="s227-signal">Chưa có sóng</p><p>Không trận nào đang đá có giá lúc này. Khi nguồn mở giá trong trận, kênh đầu tiên tự bật lên ở đây.</p></div>');
}

function s227_alarms(array $moves): string
{
    $html = '';
    foreach ($moves as $e) {
        $m = $e['move'];
        $i = $m['side'];
        $html .= '<li>' . s227_event_open($e, 's227-alarm s227-alarm-' . array('home', 'draw', 'away')[$i]) . '<time datetime="' . esc_attr(s227_time('c', $e['ts'])) . '">' . esc_html(s227_time('H:i d/m', $e['ts'])) . '</time><span><b>' . esc_html(array($e['home']['name'], 'Hoà', $e['away']['name'])[$i]) . '</b> ' . esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']) . '</span><span class="s227-alarm-price">' . esc_html($e['open']['mw'][$i]) . ' → ' . s227_od_price($e['od']['mw'][$i], $e['open']['mw'][$i]) . '</span><span class="s227-alarm-points">+' . s227_number($m['points'], 1) . '%</span>' . s227_event_close($e) . '</li>';
    }
    return '<ol class="s227-alarms">' . $html . '</ol>';
}

function s227_od_cell(string $market, array $e): string
{
    [$title, $names, $line] = S227_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === ($now[0] ?? null);
    $ah = str_ends_with($market, 'ah');
    $mark = $now && $line ? ' <b>' . esc_html($ah ? s227_od_sign((string) $now[0]) : ltrim(s227_od_sign((string) $now[0]), '+')) . '</b>' : '';
    $html = '';
    foreach ($now ? $names : array() as $i => $name) {
        $at = $line ? $i + 1 : $i;
        $side = count($names) === 3 ? array('home', 'draw', 'away')[$i] : array('home', 'away')[$i];
        $html .= '<span class="s227-prices-side s227-vital-' . $side . '"><i>' . esc_html($name) . '</i>' . s227_od_price((string) ($now[$at] ?? ''), $same ? (string) ($was[$at] ?? '') : '') . '</span>';
    }
    return '<div class="s227-prices-cell' . ($now ? '' : ' s227-prices-blank') . '" data-market="' . esc_attr($market) . '"><span class="s227-prices-label">' . esc_html($title) . $mark . '</span>' . ($now ? '<span class="s227-prices-pair">' . $html . '</span>' : '<span class="s227-zero">không có tín hiệu</span>') . '</div>';
}

function s227_od_live_card(array $e): string
{
    return '<article class="s227-run">' . s227_channel($e) . ($e['shut'] ? '<p class="s227-clue">Nguồn đang tạm khoá giá của trận này.</p>' : '') . s227_od_sheet($e, array('ah', 'ou', 'btts', 'h1_ou')) . '</article>';
}

function s227_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s227-stripe-team' . ($t['win'] ? ' s227-stripe-won' : '') . '">' . s227_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $e['home']['score'] !== '' ? '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>' : '<small>chờ</small>';
    return s227_event_open($e, 's227-stripe') . '<span class="s227-stripe-when">' . esc_html($e['state'] === 'ns' ? s227_time('H:i', $e['ts']) : $e['label']) . '<small>' . esc_html(s227_time('d/m', $e['ts'])) . '</small></span>' . $side($e['home']) . $side($e['away']) . '<span class="s227-stripe-score">' . $mid . '</span>' . s227_event_close($e);
}

function s227_ui_post(array $p): string
{
    return '<article class="s227-chartnote"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s227_time('c', $p['ts'])) . '">' . esc_html(s227_time('d/m/Y', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s227_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s227-document-head">' . s227_crumbs() . '<h1 class="s227-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s227-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '<svg class="s227-pathway-line" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40H860l12-6 10 6h14l6 8 12-46 14 56 8-18h20l16-10 18 10H1200"/></svg></header>';
}

function s227_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s227_live_odds($e);
    $side = fn (array $t) => '<p class="s227-scoreline-team">' . s227_logo($t, 44) . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : '<span>' . esc_html($t['name']) . '</span>') . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</p>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', !empty($odds['early']) && !empty($odds['od']['mw']) ? 'Giá trước trận' : ''));
    return '<div class="s227-scoreline s227-is-' . $e['state'] . '"><div><p class="s227-scoreline-state">' . esc_html($e['state'] === 'ns' ? s227_time('H:i', $e['ts']) . ' ' . s227_small_first(s227_day_label(s227_time('Y-m-d', $e['ts']))) : $e['label']) . '</p>' . $side($e['home']) . $side($e['away']) . '<p class="s227-scoreline-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>' . (empty($odds['od']['mw']) ? '' : '<div class="s227-scoreline-screen">' . s227_wave($odds) . '</div>' . s227_vitals($odds)) . '</div>';
}
