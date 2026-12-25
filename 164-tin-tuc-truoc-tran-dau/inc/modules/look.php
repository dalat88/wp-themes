<?php
defined('ABSPATH') || exit;

function s140_tick(bool $on): string
{
    return '<svg class="s140-tick' . ($on ? ' s140-tick-on' : '') . '" viewBox="0 0 20 20" width="20" height="20" aria-hidden="true"><rect x="1" y="1" width="18" height="18"/>' . ($on ? '<path d="M5 10.500l3.500 3.500L15.500 6"/>' : '') . '</svg>';
}

function s140_ui_event(array $e): string
{
    $open = s140_event_score($e, '') === '';
    $day = s140_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $side = fn (array $t) => '<span class="s140-stroke-team' . ($t['win'] ? ' s140-stroke-won' : '') . '">' . s140_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s140_event_open($e, 's140-stroke')
        . s140_tick($e['state'] === 'ft')
        . '<span class="s140-stroke-when"><b>' . esc_html(s140_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? $day : $e['label']) . '</small></span>'
        . '<span class="s140-stroke-teams">' . $side($e['home']) . $side($e['away']) . '</span>'
        . '<span class="s140-stroke-score">' . ($open ? '<i>' . ($e['state'] === 'ns' ? 'chờ' : '') . '</i>' : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>') . '</span>'
        . s140_event_close($e);
}

function s140_ui_post(array $p): string
{
    return '<article class="s140-essay"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s140_time('c', $p['ts'])) . '">' . esc_html(s140_time('d.m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s140_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array_values($percent) as $i => $p) {
        $html .= '<li><b>' . round($p) . '</b><span>' . esc_html($names[$i]) . '</span><svg viewBox="0 0 20 1" preserveAspectRatio="none" aria-hidden="true"><rect class="s140-gauge-off" width="20" height="1"/><rect class="s140-gauge-on" width="' . round($p / 5, 2) . '" height="1"/></svg></li>';
    }
    return '<ul class="s140-gauge">' . $html . '</ul>';
}

function s140_chance_card(array $c): string
{
    $score = (string) array_key_first($c['scores']);
    $name = esc_html($c['home']['name']) . '<br>' . esc_html($c['away']['name']);
    return '<article class="s140-probe"' . s140_event_attrs($c) . '><p>' . esc_html(s140_time('H:i', $c['ts'])) . '<small>' . esc_html($c['league']['name']) . '</small></p><h3>' . ($c['url'] !== '' ? '<a href="' . esc_url($c['url']) . '">' . $name . '</a>' : $name) . '</h3>' . s140_chance($c['chance'], array('Chủ nhà', 'Hoà', 'Khách')) . '<p class="s140-probe-score">' . ($score !== '' ? esc_html($score) . '<small>hay gặp nhất, ' . s140_number($c['scores'][$score], 0) . '%</small>' : '<small>chưa có giá tỷ số</small>') . '</p></article>';
}

function s140_checks(array $m): array
{
    $e = $m['event'];
    $raw = $m['odds'] ? array_map(fn ($o) => 1 / $o, $m['odds']) : $m['percent'];
    $n = s140_h2h_count($m);
    $ready = !empty($m['lineups']['home']['xi']) && !empty($m['lineups']['away']['xi']);
    return array(
        'Giờ đá' => s140_time('H:i d/m', $e['ts']),
        'Sân' => trim(explode(',', $e['venue'])[0]),
        'Trọng tài' => trim(explode(',', $m['referee'])[0]),
        'Xác suất' => $raw ? implode('/', array_map(fn ($p) => round(100 * $p / array_sum($raw)), $raw)) : '',
        'Đối đầu' => $n['all'] ? $n['all'] . ' lần' : '',
        'Đội hình' => $ready ? trim($m['lineups']['home']['shape'] . ' gặp ' . $m['lineups']['away']['shape']) : '',
    );
}

function s140_match_form(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $rows = '';
        foreach (array_slice($m['form'][$side], 0, 5) as $f) {
            $rows .= '<li>' . s140_form_marks(array($f['res'])) . '<b>' . esc_html($f['score']) . '</b><span>' . esc_html($f['day'] !== '' ? s140_time('d/m', (int) strtotime($f['day'])) : '') . '</span><span>' . ($f['home'] ? 'sân nhà' : 'sân khách') . '</span></li>';
        }
        $html .= $rows === '' ? '' : '<div><h3>' . esc_html($m['event'][$side]['name']) . '</h3><ul class="s140-formrecent">' . $rows . '</ul></div>';
    }
    return $html === '' ? '' : '<div class="s140-blank-two">' . $html . '</div>';
}
