<?php
defined('ABSPATH') || exit;

function s196_event(array $set): array
{
    $side = array('id' => '', 'name' => '', 'logo' => '', 'code' => '', 'url' => '', 'score' => '', 'win' => false);
    $event = $set + array(
        'sport' => 'football', 'id' => '', 'url' => '', 'ts' => 0, 'state' => 'ns', 'label' => '', 'round' => '', 'venue' => '', 'note' => '', 'parts' => array(), 'part_names' => array(), 'hot' => 0,
        'league' => array(), 'home' => array(), 'away' => array(),
    );
    $event['league'] += array('id' => '', 'name' => '', 'country' => '', 'flag' => '', 'logo' => '', 'url' => '');
    $event['home'] += $side;
    $event['away'] += $side;
    if ($event['state'] === 'ns' || $event['state'] === 'off') {
        $event['home']['score'] = $event['away']['score'] = '';
    }
    if ($event['state'] === 'ft' && !$event['home']['win'] && !$event['away']['win'] && $event['home']['score'] !== '' && $event['away']['score'] !== '') {
        $event['home']['win'] = (float) $event['home']['score'] > (float) $event['away']['score'];
        $event['away']['win'] = (float) $event['away']['score'] > (float) $event['home']['score'];
    }
    if ($event['label'] === '') {
        $event['label'] = array('ns' => s196_event_hour($event), 'live' => 'Đang đấu', 'ft' => 'Kết thúc', 'off' => 'Hoãn', 'unk' => 'Chờ nguồn')[$event['state']];
    }
    return $event;
}

function s196_event_hour(array $event): string
{
    $hour = s196_time('H:i', (int) $event['ts']);
    return $event['sport'] === 'nfl' && $hour === '00:00' ? 'Chờ giờ' : $hour;
}

function s196_event_pick(array $events, string $state): array
{
    return array_values(array_filter($events, fn ($e) => $e['state'] === $state));
}

function s196_event_counts(array $events): array
{
    $n = array('all' => count($events), 'live' => 0, 'ft' => 0, 'ns' => 0, 'off' => 0, 'unk' => 0);
    foreach ($events as $e) {
        $n[$e['state']]++;
    }
    return $n;
}

function s196_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['sport'] . ':' . $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array(), 'hot' => 0);
        $groups[$key]['items'][] = $e;
        $groups[$key]['hot'] = max($groups[$key]['hot'], (int) $e['hot']);
    }
    $order = array_flip(S196_SITE['top_leagues'] ?? array());
    uasort($groups, function ($a, $b) use ($order) {
        $x = $order[(string) $a['league']['id']] ?? 999;
        $y = $order[(string) $b['league']['id']] ?? 999;
        return array($x, -$a['hot'], -count($a['items'])) <=> array($y, -$b['hot'], -count($b['items']));
    });
    return array_values($groups);
}

function s196_event_days(array $events, bool $back = false): array
{
    $days = array();
    foreach ($events as $e) {
        $days[s196_time('Y-m-d', (int) $e['ts'])][] = $e;
    }
    $back ? krsort($days) : ksort($days);
    return $days;
}

function s196_event_score(array $e, string $empty = '–'): string
{
    $a = $e['home']['score'];
    $b = $e['away']['score'];
    return $a === '' || $b === '' ? $empty : $a . ' ' . $empty . ' ' . $b;
}

function s196_event_words(array $e): string
{
    $score = s196_event_score($e, '-');
    return $e['home']['name'] . ' gặp ' . $e['away']['name'] . ', ' . $e['league']['name'] . ', ' . ($score === '-' ? s196_time('H:i d/m', (int) $e['ts']) : 'tỷ số ' . $score . ', ' . $e['label']);
}

function s196_event_attrs(array $e): string
{
    $find = remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name'] . ' ' . $e['league']['country']));
    return ' data-state="' . esc_attr($e['state']) . '" data-event="' . esc_attr($e['sport'] . '-' . $e['id']) . '" data-find="' . esc_attr($find) . '"';
}

function s196_event_open(array $e, string $class): string
{
    return $e['url'] !== ''
        ? '<a class="' . esc_attr($class) . ' s196-is-' . esc_attr($e['state']) . '" href="' . esc_url($e['url']) . '" aria-label="' . esc_attr(s196_event_words($e)) . '"' . s196_event_attrs($e) . '>'
        : '<div class="' . esc_attr($class) . ' s196-is-' . esc_attr($e['state']) . '"' . s196_event_attrs($e) . '>';
}

function s196_event_close(array $e): string
{
    return $e['url'] !== '' ? '</a>' : '</div>';
}

function s196_league_mark(array $l): string
{
    return $l['flag'] !== '' ? s196_flag($l['flag'], $l['country']) : ($l['logo'] !== '' ? '<img class="s196-cup" src="' . esc_url($l['logo']) . '" alt="' . esc_attr('Logo ' . $l['name']) . '" width="20" height="20" loading="lazy" decoding="async">' : '');
}

function s196_group_head(array $group): string
{
    $l = $group['league'];
    $mark = s196_league_mark($l);
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s196-family-head">' . $mark . '<h3 class="s196-family-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s196-family-count">' . count($group['items']) . ' trận</span></header>';
}

function s196_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s196_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section class="s196-family" data-group>' . s196_group_head($group) . '<div class="s196-family-list">' . implode('', array_map('s196_ui_event', $group['items'])) . '</div></section>';
    }
    return $html;
}

function s196_by_day(array $events, bool $back = false): string
{
    $html = '';
    foreach (s196_event_days($events, $back) as $day => $items) {
        $html .= '<section class="s196-family" data-group><header class="s196-family-head">' . s196_icon('calendar', 18) . '<h3 class="s196-family-name">' . esc_html(s196_day_label($day)) . '</h3><span class="s196-family-count">' . count($items) . ' trận</span></header><div class="s196-family-list">' . implode('', array_map('s196_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s196_filters(array $events, string $label = 'Tìm đội hoặc giải'): string
{
    $n = s196_event_counts($events);
    $html = '';
    foreach (array('all' => 'Tất cả', 'live' => 'Đang đấu', 'ns' => 'Sắp đấu', 'ft' => 'Đã xong') as $key => $name) {
        if ($key === 'all' || $n[$key]) {
            $html .= '<button type="button" class="s196-sieve-tab" data-filter="' . $key . '" aria-pressed="' . ($key === 'all' ? 'true' : 'false') . '">' . $name . ' <b>' . $n[$key] . '</b></button>';
        }
    }
    return '<div class="s196-sieve"><div class="s196-sieve-tabs" role="group" aria-label="Lọc theo trạng thái">' . $html . '</div><label class="s196-sieve-find">' . s196_icon('search', 18) . '<span class="s196-sr">' . esc_html($label) . '</span><input type="search" data-find-input placeholder="' . esc_attr($label) . '" autocomplete="off"></label></div>';
}

function s196_board(array $list, string $empty, int $max = 0, bool $filters = true): string
{
    if (!$list['items']) {
        return s196_state($list, $empty);
    }
    return '<div class="s196-boardbox" data-board>' . ($filters ? s196_filters($list['items']) : '') . s196_state($list, '') . s196_groups($list['items'], $max) . '<p class="s196-boardbox-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>';
}
