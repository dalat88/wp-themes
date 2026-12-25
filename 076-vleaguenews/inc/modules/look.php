<?php
defined('ABSPATH') || exit;

function s294_horn(): string
{
    return '<svg class="s294-horn" width="200" height="180" viewBox="0 0 200 180" aria-hidden="true"><path fill="#5b6b5c" d="M8 74h34v32H8z"/><path fill="#8c9c8d" d="M40 66 150 18v144L40 114z"/><path fill="#a9b8a9" d="M40 66 150 18v52L40 84z"/><ellipse cx="150" cy="90" rx="26" ry="74" fill="#c9d4c8"/><ellipse cx="152" cy="90" rx="19" ry="62" fill="#3c4a3d"/><ellipse cx="146" cy="90" rx="8" ry="24" fill="#8c9c8d"/></svg>';
}

function s294_sign(array $t, string $side): string
{
    return '<span class="s294-sign s294-sign-' . $side . ($t['win'] ? ' s294-sign-won' : '') . '">' . s294_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] === '' ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
}

function s294_ui_event(array $e): string
{
    $word = $e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] : ($e['state'] === 'ft' ? 'Xong' : 'Chưa đá');
    return s294_event_open($e, 's294-call') . '<time class="s294-call-hour" datetime="' . esc_attr(s294_time('c', $e['ts'])) . '"><b>' . s294_time('H:i', $e['ts']) . '</b>' . s294_time($e['ts'] < strtotime('-9 days') ? 'd/m/Y' : 'd/m', $e['ts']) . '</time>' . s294_sign($e['home'], 'home') . s294_sign($e['away'], 'away') . '<small class="s294-call-note"><i>' . esc_html($word) . '</i> ' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s294_small_first($e['round']) : '')) . '</small>' . s294_event_close($e);
}

function s294_ui_post(array $p): string
{
    return '<article class="s294-notice"><time datetime="' . esc_attr(s294_time('c', $p['ts'])) . '"><b>' . s294_time('H:i', $p['ts']) . '</b>' . s294_time('d/m/Y', $p['ts']) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></div></article>';
}

function s294_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    return '<article class="s294-notice' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><time datetime="' . esc_attr(s294_time('c', $e['ts'])) . '"><b>' . s294_time('H:i', $e['ts']) . '</b>' . s294_time('d/m', $e['ts']) . '</time><div><p class="s294-notice-kind">' . esc_html($s['kind']) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title'])) . '</h3><p>' . esc_html($s['text']) . '</p><p class="s294-notice-signs">' . s294_sign($e['home'], 'home') . s294_sign($e['away'], 'away') . '</p></div></article>';
}

function s294_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s294-sheetpage-head">' . s294_horn() . '<div>' . s294_crumbs() . '<h1 class="s294-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s294-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s294_street(array $rows): string
{
    $n = count($rows);
    $top = max(1, (int) $rows[0]['pts']);
    $html = '';
    foreach ($rows as $i => $r) {
        $x = $i * 100;
        $h = 96 + (int) round(190 * (int) $r['pts'] / $top);
        $y = 372 - $h;
        $tone = $i % 5;
        $roof = array('M' . ($x + 4) . ' ' . $y . 'h92v-12h-92z', 'M' . ($x + 4) . ' ' . $y . 'l46-30 46 30z', 'M' . ($x + 4) . ' ' . $y . 'v-16h20v-12h52v12h20v16z', 'M' . ($x + 4) . ' ' . $y . 'q46-44 92 0z')[$i % 4];
        $panes = '';
        for ($w = $y + 62; $w < 300; $w += 36) {
            $panes .= '<path class="s294-pane" d="M' . ($x + 18) . ' ' . $w . 'h26v22h-26zM' . ($x + 56) . ' ' . $w . 'h26v22h-26z"/>';
        }
        $name = $r['team']['name'];
        $words = preg_split('/\s+/u', $name);
        $half = (int) ceil(count($words) / 2);
        $lines = mb_strlen($name) > 12 && count($words) > 1 ? array(implode(' ', array_slice($words, 0, $half)), implode(' ', array_slice($words, $half))) : array($name);
        $label = '';
        foreach ($lines as $k => $line) {
            $label .= '<tspan x="' . ($x + 50) . '" y="' . (398 + 17 * $k) . '">' . esc_html($line) . '</tspan>';
        }
        $body = '<g class="s294-house s294-house-' . $tone . '"><path class="s294-wall" d="M' . ($x + 4) . ' ' . $y . 'h92V372h-92z"/><path class="s294-roof" d="' . $roof . '"/>' . $panes . '<path class="s294-door" d="M' . ($x + 34) . ' 326h32v46h-32z"/><circle cx="' . ($x + 50) . '" cy="' . ($y + 30) . '" r="22" fill="#ffffff"/>' . ($r['team']['logo'] !== '' ? '<image href="' . esc_url($r['team']['logo']) . '" x="' . ($x + 35) . '" y="' . ($y + 15) . '" width="30" height="30"/>' : '') . '<rect x="' . ($x + 8) . '" y="336" width="24" height="18" rx="2" fill="#24479a"/><text class="s294-house-no" x="' . ($x + 20) . '" y="350">' . (int) $r['rk'] . '</text><text class="s294-house-points" x="' . ($x + 50) . '" y="' . ($y - 38) . '">' . (int) $r['pts'] . '</text><text class="s294-house-name">' . $label . '</text></g>';
        $html .= $r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '" aria-label="' . esc_attr('Hạng ' . $r['rk'] . ': ' . $name . ', ' . $r['pts'] . ' điểm') . '">' . $body . '</a>' : $body;
    }
    return '<div class="s294-street" tabindex="0" role="region" aria-label="Bảng xếp hạng vẽ thành dãy phố"><svg viewBox="0 0 ' . ($n * 100) . ' 424"><path class="s294-kerb" d="M0 372h' . ($n * 100) . 'v8H0z"/>' . $html . '</svg></div>';
}
