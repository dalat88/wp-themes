<?php
defined('ABSPATH') || exit;

function s177_event(array $set): array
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
        $event['label'] = array('ns' => s177_event_hour($event), 'live' => 'Đang đấu', 'ft' => 'Kết thúc', 'off' => 'Hoãn', 'unk' => 'Chờ nguồn')[$event['state']];
    }
    return $event;
}

function s177_event_hour(array $event): string
{
    $hour = s177_time('H:i', (int) $event['ts']);
    return $event['sport'] === 'nfl' && $hour === '00:00' ? 'Chờ giờ' : $hour;
}

function s177_event_pick(array $events, string $state): array
{
    return array_values(array_filter($events, fn ($e) => $e['state'] === $state));
}

function s177_event_counts(array $events): array
{
    $n = array('all' => count($events), 'live' => 0, 'ft' => 0, 'ns' => 0, 'off' => 0, 'unk' => 0);
    foreach ($events as $e) {
        $n[$e['state']]++;
    }
    return $n;
}

function s177_event_score(array $e, string $empty = '–'): string
{
    $a = $e['home']['score'];
    $b = $e['away']['score'];
    return $a === '' || $b === '' ? $empty : $a . ' ' . $empty . ' ' . $b;
}

function s177_event_words(array $e): string
{
    $score = s177_event_score($e, '-');
    return $e['home']['name'] . ' gặp ' . $e['away']['name'] . ', ' . $e['league']['name'] . ', ' . ($score === '-' ? s177_time('H:i d/m', (int) $e['ts']) : 'tỷ số ' . $score . ', ' . $e['label']);
}

function s177_event_attrs(array $e): string
{
    $find = remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name'] . ' ' . $e['league']['country']));
    return ' data-state="' . esc_attr($e['state']) . '" data-event="' . esc_attr($e['sport'] . '-' . $e['id']) . '" data-find="' . esc_attr($find) . '"';
}

function s177_event_open(array $e, string $class): string
{
    return $e['url'] !== ''
        ? '<a class="' . esc_attr($class) . ' s177-is-' . esc_attr($e['state']) . '" href="' . esc_url($e['url']) . '" aria-label="' . esc_attr(s177_event_words($e)) . '"' . s177_event_attrs($e) . '>'
        : '<div class="' . esc_attr($class) . ' s177-is-' . esc_attr($e['state']) . '"' . s177_event_attrs($e) . '>';
}

function s177_event_close(array $e): string
{
    return $e['url'] !== '' ? '</a>' : '</div>';
}

function s177_league_mark(array $l): string
{
    return $l['flag'] !== '' ? s177_flag($l['flag'], $l['country']) : ($l['logo'] !== '' ? '<img class="s177-cup" src="' . esc_url($l['logo']) . '" alt="' . esc_attr('Logo ' . $l['name']) . '" width="20" height="20" loading="lazy" decoding="async">' : '');
}

function s177_group_head(array $group): string
{
    $l = $group['league'];
    $mark = s177_league_mark($l);
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s177-grouping-head">' . $mark . '<h3 class="s177-grouping-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s177-grouping-count">' . count($group['items']) . ' trận</span></header>';
}

function s177_filters(array $events, string $label = 'Tìm đội hoặc giải'): string
{
    $n = s177_event_counts($events);
    $html = '';
    foreach (array('all' => 'Tất cả', 'live' => 'Đang đấu', 'ns' => 'Sắp đấu', 'ft' => 'Đã xong') as $key => $name) {
        if ($key === 'all' || $n[$key]) {
            $html .= '<button type="button" class="s177-strainer-tab" data-filter="' . $key . '" aria-pressed="' . ($key === 'all' ? 'true' : 'false') . '">' . $name . ' <b>' . $n[$key] . '</b></button>';
        }
    }
    return '<div class="s177-strainer"><div class="s177-strainer-tabs" role="group" aria-label="Lọc theo trạng thái">' . $html . '</div><label class="s177-strainer-find">' . s177_icon('search', 18) . '<span class="s177-sr">' . esc_html($label) . '</span><input type="search" data-find-input placeholder="' . esc_attr($label) . '" autocomplete="off"></label></div>';
}
