<?php
defined('ABSPATH') || exit;

function s219_show(array $e, bool $league = true): string
{
    $gold = (int) s219_time('G', $e['ts']) >= 18;
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $note = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? 'Giờ chưa chốt' : '') : $e['label'];
    $side = fn (array $t) => $t['win'] ? '<b>' . esc_html($t['name']) . '</b>' : esc_html($t['name']);
    $small = implode(', ', array_filter(array($note, $league ? $e['league']['name'] : '', s219_small_first($e['round']))));
    return s219_event_open($e, 's219-show' . ($gold ? ' s219-show-gold' : '')) . '<time datetime="' . esc_attr(s219_time('c', $e['ts'])) . '">' . s219_time('H.i', $e['ts']) . '</time><span class="s219-show-text"><span class="s219-show-name">' . $side($e['home']) . ' – ' . $side($e['away']) . '</span><small>' . esc_html($small) . '</small></span>' . ($score ? '<strong>' . esc_html(s219_event_score($e, '-')) . '</strong>' : '') . s219_event_close($e);
}

function s219_ui_event(array $e): string
{
    return s219_show($e);
}

function s219_ui_post(array $p): string
{
    return '<article class="s219-column"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s219_time('c', $p['ts'])) . '">Số ra ' . s219_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s219_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s219-sheetpage-head">' . s219_crumbs() . '<div class="s219-sheetpage-row"><h1 class="s219-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s219-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s219_worth(array $events, int $max): array
{
    $top = array_flip(S219_SITE['top_leagues']);
    $events = array_values(array_filter($events, fn ($e) => isset($top[$e['league']['id']]) || $e['hot'] >= 60));
    usort($events, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    return array_slice($events, 0, $max);
}

function s219_timed(array $events): array
{
    usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $events;
}

function s219_feature(array $e): string
{
    $facts = implode('. ', array_filter(array($e['league']['name'], $e['round'], $e['venue'] !== '' ? 'Sân ' . $e['venue'] : '')));
    $when = $e['state'] === 'live' ? $e['label'] : s219_day_label(s219_time('Y-m-d', $e['ts']));
    $team = fn (array $t) => '<span class="s219-poster-team">' . s219_logo($t, 104) . '<b>' . esc_html($t['name']) . '</b></span>';
    return s219_event_open($e, 's219-poster') . '<span class="s219-poster-flag">Trận nên khoanh bút</span><span class="s219-poster-time"><strong>' . s219_time('H.i', $e['ts']) . '</strong><small>' . esc_html($when) . '</small></span><span class="s219-poster-teams">' . $team($e['home']) . $team($e['away']) . '</span><span class="s219-poster-facts">' . esc_html($facts) . '.</span>' . s219_event_close($e);
}

function s219_day_column(string $day, array $events): string
{
    $picked = s219_timed(s219_worth($events, 7));
    $html = '';
    $last = '';
    foreach ($picked as $e) {
        $hour = (int) s219_time('G', $e['ts']);
        $part = $hour < 5 ? 'Rạng sáng' : ($hour < 11 ? 'Sáng' : ($hour < 18 ? 'Chiều' : 'Giờ vàng'));
        $html .= $part !== $last ? '<h4' . ($part === 'Giờ vàng' ? ' class="s219-slot-gold"' : '') . '>' . $part . '</h4>' : '';
        $html .= s219_show($e);
        $last = $part;
    }
    $more = count($events) - count($picked);
    return '<section class="s219-dayitem"><h3><span>' . esc_html(s219_weekday($day)) . '</span> ' . s219_time('d/m', s219_day_ts($day)) . '</h3>' . ($html !== '' ? $html : '<p>Không có trận của các giải lớn.</p>') . ($more > 0 ? '<a class="s219-dayitem-more" href="' . esc_url(s219_view_link('fixtures', $day === s219_day() ? '' : $day)) . '">Còn ' . $more . ' trận ở các giải khác</a>' : '') . '</section>';
}

function s219_view_air(array $args, string $tail): ?array
{
    $day = s219_day_tail($tail, 0, 6);
    if ($day === '') {
        return null;
    }
    $list = s219_fb_day($day);
    $items = s219_timed(s219_worth($list['items'], 200) ?: array_slice($list['items'], 0, 40));
    $parts = array();
    foreach ($items as $e) {
        $hour = (int) s219_time('G', $e['ts']);
        $parts[$hour < 5 ? 'Rạng sáng' : ($hour < 11 ? 'Buổi sáng' : ($hour < 18 ? 'Buổi chiều' : 'Khung giờ vàng'))][] = $e;
    }
    $html = '';
    foreach ($parts as $name => $set) {
        $html .= s219_section($name, '<div class="s219-assembly-list">' . implode('', array_map('s219_show', $set)) . '</div>');
    }
    return array(
        'html' => s219_day_nav(s219_view()['key'] ?: s219_view_key('air'), $day, 0, 6) . s219_live('air', s219_stamp($list) . ($html !== '' ? $html : s219_none($list, 'Nguồn chưa xếp trận nào cho ngày này.')), $day === s219_day(), $day) . s219_gap('Không có tên kênh', 'Nguồn chỉ gửi giờ bóng lăn. Muốn biết đài nào phát, hãy xem lịch của đơn vị giữ bản quyền.'),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'Lịch phát sóng bóng đá ' . s219_weekday($day) . ' ' . s219_time('d/m/Y', s219_day_ts($day))) : array());
}
