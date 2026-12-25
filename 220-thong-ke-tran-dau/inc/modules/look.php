<?php
defined('ABSPATH') || exit;

function s126_ui_event(array $e): string
{
    $score = s126_event_score($e);
    $open = $score === '–';
    $side = fn (array $t) => '<span class="s126-clip-team' . ($t['win'] ? ' s126-clip-won' : '') . '">' . s126_logo($t, 18) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mark = $e['state'] === 'live' || $e['state'] === 'off' || $e['state'] === 'unk' ? $e['label'] : s126_time('d/m', $e['ts']);
    return s126_event_open($e, 's126-clip') . '<span class="s126-clip-frame"><b>' . esc_html($open ? s126_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html($mark) . '</small></span><span class="s126-clip-names">' . $side($e['home']) . $side($e['away']) . '</span>' . s126_event_close($e);
}

function s126_ui_post(array $p): string
{
    return '<article class="s126-memo"><a href="' . esc_url($p['url']) . '"><p class="s126-memo-bar"><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s126_time('c', $p['ts'])) . '">' . esc_html(s126_time('d/m', $p['ts'])) . '</time></p><h3>' . esc_html($p['title']) . '</h3></a></article>';
}

function s126_bin(int $max): array
{
    $done = array();
    foreach (S126_SITE['top_leagues'] as $id) {
        foreach (s126_fb_league((int) $id)['items'] as $e) {
            if ($e['state'] === 'ft' && $e['home']['score'] !== '' && $e['ts'] > time() - 12 * DAY_IN_SECONDS) {
                $done[] = $e;
            }
        }
    }
    usort($done, fn ($a, $b) => array(s126_time('Y-m-d', $b['ts']), $b['hot'], $b['ts']) <=> array(s126_time('Y-m-d', $a['ts']), $a['hot'], $a['ts']));
    return array_slice($done, 0, $max);
}

function s126_reels(array $events): array
{
    $path = fn (array $e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json';
    S126_Feed::many(array_map($path, $events));
    $out = array();
    foreach ($events as $e) {
        $m = s126_fb_match((int) $e['league']['id'], (int) $e['id']);
        S126_Feed::drop($path($e));
        if ($m['event']) {
            $out[] = $m;
        }
    }
    return $out;
}

function s126_focus_events(): array
{
    $top = array_flip(S126_SITE['top_leagues']);
    $items = array_values(array_filter(s126_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && isset($top[$e['league']['id']])));
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $items;
}

function s126_minute(string $min): int
{
    $bits = array_map('intval', explode('+', rtrim($min, "'")));
    return max(0, $bits[0] >= 90 ? $bits[0] + ($bits[1] ?? 0) : $bits[0]);
}

function s126_goal_sides(array $m): array
{
    $want = array((int) $m['event']['home']['score'], (int) $m['event']['away']['score']);
    foreach (array(false, true) as $flip) {
        $n = array('home' => 0, 'away' => 0);
        $sides = array();
        foreach ($m['events'] as $i => $e) {
            if ($e['kind'] === 'goal' || $e['kind'] === 'own') {
                $sides[$i] = $e['kind'] === 'own' && $flip ? ($e['side'] === 'home' ? 'away' : 'home') : $e['side'];
                $n[$sides[$i]]++;
            }
        }
        if (array_values($n) === $want) {
            return $sides;
        }
    }
    return array();
}

function s126_reel(array $m, string $tag = 'p'): string
{
    $e = $m['event'];
    $goals = s126_goal_sides($m);
    $end = 94;
    foreach ($m['events'] as $x) {
        $end = max($end, s126_minute($x['min']) + 2);
    }
    $at = fn (int $min) => round(100 * $min / $end, 2) . '%';
    $marks = $ruler = '';
    foreach (range(0, $end, 15) as $min) {
        $ruler .= '<line x1="' . $at($min) . '" x2="' . $at($min) . '" y1="18" y2="112"/><text x="' . $at($min) . '" dx="4" y="13">' . $min . '</text>';
    }
    foreach ($m['events'] as $i => $x) {
        $min = s126_minute($x['min']);
        $x['min'] = str_starts_with($x['min'], '-') ? 'Trước giờ bóng lăn:' : $x['min'];
        $side = $goals[$i] ?? $x['side'];
        $y = $side === 'home' ? 42 : 89;
        $shape = match ($x['kind']) {
            'goal', 'own' => '<circle cx="' . $at($min) . '" cy="' . $y . '" r="10"/>',
            'sub' => '<rect x="' . $at($min) . '" y="' . ($y - 4) . '" width="3" height="8"/>',
            default => '<rect x="' . $at($min) . '" y="' . ($y - 9) . '" width="9" height="18" rx="1"/>',
        };
        $marks .= '<g class="s126-cue s126-cue-' . $x['kind'] . ' s126-cue-' . $side . '" data-at="' . $min . '" data-goal="' . (isset($goals[$i]) ? $side : '') . '" data-say="' . esc_attr($x['min'] . ' ' . $x['player'] . ', ' . mb_strtolower($x['text'])) . '"><title>' . esc_html($x['min'] . ' ' . $x['player'] . ', ' . $x['text']) . '</title>' . $shape . '</g>';
    }
    $side = fn (array $t) => '<div class="s126-carousel-team">' . s126_logo($t, 76) . '<' . $tag . ' class="s126-carousel-name">' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</' . $tag . '></div>';
    $meta = array_filter(array($e['round'], s126_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    $last = $goals ? $m['events'][array_key_last($goals)] : null;
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $screen = '<div class="s126-canvas"><svg class="s126-canvas-field" viewBox="0 0 640 360" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path d="M30 20h580v320H30zM320 20v320M30 100h80v160H30M610 100h-80v160h80M30 145h30v70H30M610 145h-30v70h30"/><circle cx="320" cy="180" r="58"/></svg><p class="s126-canvas-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p><div class="s126-canvas-row">' . $side($e['home']) . '<p class="s126-canvas-score"><strong data-reel-score>' . esc_html($open ? s126_time('H:i', $e['ts']) : s126_event_score($e)) . '</strong><span data-reel-time>' . esc_html($open ? s126_time('d/m', $e['ts']) : $e['label']) . '</span></p>' . $side($e['away']) . '</div><p class="s126-canvas-say" data-reel-say>' . esc_html($last ? $last['min'] . ' ' . $last['player'] . ', ' . mb_strtolower($last['text']) : implode(', ', array_slice($meta, 0, 1))) . '</p></div>';
    $scrub = $goals || ($m['events'] && !$open && (int) $e['home']['score'] + (int) $e['away']['score'] === 0) ? '<label class="s126-scrub"><span class="s126-sr">Chọn phút muốn xem lại</span><input type="range" min="0" max="' . $end . '" value="' . $end . '" step="1" data-reel-scrub></label>' : '';
    $line = $m['events'] ? '<div class="s126-tracks"><p><span>' . esc_html($e['home']['name']) . '</span><span>' . esc_html($e['away']['name']) . '</span></p><div class="s126-tracks-field">' . $scrub . '<svg width="100%" height="118" role="img" aria-label="Các tình huống của trận theo phút"><rect class="s126-track" x="0" y="20" width="100%" height="44"/><rect class="s126-track" x="0" y="67" width="100%" height="44"/><g class="s126-ruler">' . $ruler . '</g>' . $marks . '<line class="s126-playhead" x1="100%" x2="100%" y1="0" y2="118" data-reel-head/></svg></div></div><ul class="s126-legend"><li class="s126-legend-goal">Bàn thắng</li><li class="s126-legend-card">Thẻ</li><li class="s126-legend-sub">Thay người</li></ul>' : '';
    return '<div class="s126-carousel" data-reel="' . ($e['state'] === 'live' ? 'live' : 'done') . '" data-end="' . $end . '">' . $screen . $line . '<p class="s126-carousel-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}

function s126_match_head(array $m): string
{
    return s126_reel($m);
}

function s126_wave(array $reels): string
{
    $bins = array_fill(0, 19, 0);
    $all = 0;
    foreach ($reels as $m) {
        foreach ($m['events'] as $x) {
            if ($x['kind'] === 'goal' || $x['kind'] === 'own') {
                $bins[min(18, intdiv(max(0, s126_minute($x['min']) - 1), 5))]++;
                $all++;
            }
        }
    }
    if (!$all) {
        return '';
    }
    $html = '';
    $top = max($bins);
    foreach ($bins as $i => $n) {
        $h = 4 + 112 * $n / $top;
        $html .= '<g><title>' . ($i === 18 ? 'Sau phút 90' : 'Phút ' . ($i * 5 + 1) . ' đến ' . ($i * 5 + 5)) . ': ' . $n . ' bàn</title><rect class="' . ($n ? 's126-wave-on' : '') . '" x="' . ($i * 30 + 4) . '" y="' . round(66 - $h / 2, 1) . '" width="22" height="' . round($h, 1) . '" rx="3"/>' . ($n ? '<text x="' . ($i * 30 + 15) . '" y="71">' . $n . '</text>' : '') . '</g>';
    }
    $late = array_sum(array_slice($bins, 15));
    return '<div class="s126-wave"><svg viewBox="0 0 572 132" role="img" aria-label="Số bàn thắng theo từng năm phút">' . $html . '</svg><p class="s126-wave-scale"><span>1\'</span><span>45\'</span><span>90\'+</span></p><p>' . $all . ' bàn trong ' . count($reels) . ' trận mới nhất của ngăn bên trên. ' . ($late ? $late . ' bàn đến sau phút 75.' : 'Không có bàn nào sau phút 75.') . ' Mẫu nhỏ, chỉ để nhìn nhịp trận.</p></div>';
}

function s126_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s126-sheetpage-head">' . s126_crumbs() . '<div class="s126-sheetpage-bar"><h1 class="s126-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s126-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}
