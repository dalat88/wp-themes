<?php
defined('ABSPATH') || exit;

function s104_minute(array $e): int
{
    return match (true) {
        $e['state'] === 'ft' => 90,
        $e['state'] !== 'live' => 0,
        (bool) preg_match('/^\d+/', $e['label'], $m) => min(90, (int) $m[0]),
        str_contains($e['label'], 'giữa hiệp') => 45,
        str_contains($e['label'], 'phụ') || str_contains($e['label'], 'Luân') => 90,
        default => 1,
    };
}

function s104_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s104-lane-team' . ($t['win'] ? ' s104-lane-won' : '') . '">' . s104_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span><b>' . ($t['score'] === '' ? '' : esc_html((string) $t['score'])) . '</b></span>';
    return s104_event_open($e, 's104-lane')
        . '<span class="s104-lane-when"><b>' . esc_html($e['state'] === 'ns' ? s104_time('H:i', $e['ts']) : $e['label']) . '</b><small>' . esc_html($e['note'] !== '' ? $e['note'] : $e['round']) . '</small></span>'
        . $side($e['home']) . $side($e['away'])
        . '<progress class="s104-lane-bar" max="90" value="' . s104_minute($e) . '" aria-hidden="true"></progress>' . s104_event_close($e);
}

function s104_ui_post(array $p): string
{
    return '<article class="s104-extra"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s104_time('c', $p['ts'])) . '">' . esc_html(s104_time('d/m', $p['ts'])) . '</time></p></a></article>';
}

function s104_hang(array $e, string $node): string
{
    $side = fn (array $t) => '<span class="s104-hang-team' . ($t['win'] ? ' s104-hang-won' : '') . '">' . s104_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $ns = $e['home']['score'] === '' || $e['away']['score'] === '';
    return '<li class="s104-hang"><span class="s104-hang-node">' . esc_html($node) . '</span>' . s104_event_open($e, 's104-hang-card')
        . '<span class="s104-hang-teams">' . $side($e['home']) . $side($e['away']) . '<small>' . esc_html($e['league']['name']) . '</small></span>'
        . '<span class="s104-hang-score' . ($ns ? ' s104-hang-hour' : '') . '">' . ($ns ? esc_html(s104_time('H:i', $e['ts'])) : '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>') . '</span>'
        . s104_event_close($e) . '</li>';
}

function s104_until(int $ts): string
{
    $m = max(0, (int) round(($ts - time()) / 60));
    return $m < 60 ? $m . ' phút nữa' : ($m < 1440 ? intdiv($m, 60) . ' giờ nữa' : intdiv($m, 1440) . ' ngày nữa');
}

function s104_stage(string $mark, string $name, string $items, string $class = ''): string
{
    return '<section class="s104-stage' . ($class !== '' ? ' ' . $class : '') . '"><h2><b>' . esc_html($mark) . '</b><span>' . esc_html($name) . '</span></h2>' . ($items !== '' ? '<ol>' . $items . '</ol>' : '') . '</section>';
}

function s104_axis(array $day, array $live, array $hot): string
{
    $now = $live['items'];
    usort($now, fn ($a, $b) => $b['hot'] <=> $a['hot']);
    $more = max(0, count($now) - 24);
    $slots = array_fill(0, 6, array());
    foreach (array_slice($now, 0, 24) as $e) {
        $slots[min(5, intdiv(max(0, s104_minute($e) - 1), 15))][] = $e;
    }
    $soon = array_slice(s104_event_pick($hot['items'], 'ns'), 0, $now ? 2 : 6);
    $html = s104_stage('Chờ', 'Sắp bóng lăn', implode('', array_map(fn ($e) => s104_hang($e, s104_until($e['ts'])), $soon)), 's104-stage-soon');
    $names = array('Mười lăm phút đầu', 'Giữa hiệp một', 'Cuối hiệp một', 'Đầu hiệp hai', 'Giữa hiệp hai', 'Những phút cuối');
    if ($now) {
        foreach ($slots as $i => $set) {
            usort($set, fn ($a, $b) => s104_minute($a) <=> s104_minute($b));
            $html .= s104_stage($i * 15 . '′', $names[$i], implode('', array_map(fn ($e) => s104_hang($e, $e['label']), $set)), $set ? 's104-stage-on' : 's104-stage-off');
        }
    } else {
        $html .= s104_stage('0′', 'Chưa có trận nào đang đá', '', 's104-stage-off') . s104_stage('45′', 'Trục sẽ có trận khi bóng lăn', '', 's104-stage-off');
    }
    $done = s104_event_pick($day['items'], 'ft');
    $top = array_flip(S104_SITE['top_leagues']);
    usort($done, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], -$a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], -$b['ts']));
    $html .= s104_stage('90′', 'Hết giờ', implode('', array_map(fn ($e) => s104_hang($e, s104_time('H:i', $e['ts'])), array_slice($done, 0, 8))), 's104-stage-done');
    return '<div class="s104-axis">' . $html . '</div>' . s104_state($day, 'Hôm nay nguồn chưa có trận nào.') . '<p class="s104-axis-more">' . ($more ? '<a href="' . esc_url(s104_url('live')) . '">Còn ' . $more . ' trận đang đá</a>' : '') . '<a href="' . esc_url(s104_url('results')) . '">Xem đủ ' . count($done) . ' trận đã hết giờ</a></p>';
}

function s104_ruler(): string
{
    return '<div class="s104-ruler" aria-hidden="true"><span>0</span><span>15</span><span>30</span><span>45</span><span>60</span><span>75</span><span>90</span></div>';
}

function s104_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s104-opening">' . s104_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . s104_ruler() . '</header>';
}
