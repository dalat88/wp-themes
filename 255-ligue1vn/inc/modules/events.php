<?php
defined('ABSPATH') || exit;

function s267_event(array $set): array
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
        $event['label'] = array('ns' => s267_event_hour($event), 'live' => 'Đang đấu', 'ft' => 'Kết thúc', 'off' => 'Hoãn', 'unk' => 'Chờ nguồn')[$event['state']];
    }
    return $event;
}

function s267_event_hour(array $event): string
{
    $hour = s267_time('H:i', (int) $event['ts']);
    return $event['sport'] === 'nfl' && $hour === '00:00' ? 'Chờ giờ' : $hour;
}

function s267_event_pick(array $events, string $state): array
{
    return array_values(array_filter($events, fn ($e) => $e['state'] === $state));
}

function s267_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['sport'] . ':' . $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array(), 'hot' => 0);
        $groups[$key]['items'][] = $e;
        $groups[$key]['hot'] = max($groups[$key]['hot'], (int) $e['hot']);
    }
    $order = array_flip(S267_SITE['top_leagues'] ?? array());
    uasort($groups, function ($a, $b) use ($order) {
        $x = $order[(string) $a['league']['id']] ?? 999;
        $y = $order[(string) $b['league']['id']] ?? 999;
        return array($x, -$a['hot'], -count($a['items'])) <=> array($y, -$b['hot'], -count($b['items']));
    });
    return array_values($groups);
}

function s267_event_days(array $events, bool $back = false): array
{
    $days = array();
    foreach ($events as $e) {
        $days[s267_time('Y-m-d', (int) $e['ts'])][] = $e;
    }
    $back ? krsort($days) : ksort($days);
    return $days;
}

function s267_event_score(array $e, string $empty = '–'): string
{
    $a = $e['home']['score'];
    $b = $e['away']['score'];
    return $a === '' || $b === '' ? $empty : $a . ' ' . $empty . ' ' . $b;
}

function s267_event_words(array $e): string
{
    $score = s267_event_score($e, '-');
    return $e['home']['name'] . ' gặp ' . $e['away']['name'] . ', ' . $e['league']['name'] . ', ' . ($score === '-' ? s267_time('H:i d/m', (int) $e['ts']) : 'tỷ số ' . $score . ', ' . $e['label']);
}

function s267_event_attrs(array $e): string
{
    $find = remove_accents(mb_strtolower($e['home']['name'] . ' ' . $e['away']['name'] . ' ' . $e['league']['name'] . ' ' . $e['league']['country']));
    return ' data-state="' . esc_attr($e['state']) . '" data-event="' . esc_attr($e['sport'] . '-' . $e['id']) . '" data-find="' . esc_attr($find) . '"';
}

function s267_event_open(array $e, string $class): string
{
    return $e['url'] !== ''
        ? '<a class="' . esc_attr($class) . ' s267-is-' . esc_attr($e['state']) . '" href="' . esc_url($e['url']) . '" aria-label="' . esc_attr(s267_event_words($e)) . '"' . s267_event_attrs($e) . '>'
        : '<div class="' . esc_attr($class) . ' s267-is-' . esc_attr($e['state']) . '"' . s267_event_attrs($e) . '>';
}

function s267_event_close(array $e): string
{
    return $e['url'] !== '' ? '</a>' : '</div>';
}

function s267_league_mark(array $l): string
{
    return $l['flag'] !== '' ? s267_flag($l['flag'], $l['country']) : ($l['logo'] !== '' ? '<img class="s267-cup" src="' . esc_url($l['logo']) . '" alt="' . esc_attr('Logo ' . $l['name']) . '" width="20" height="20" loading="lazy" decoding="async">' : '');
}

function s267_group_head(array $group): string
{
    $l = $group['league'];
    $mark = s267_league_mark($l);
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s267-cluster-head">' . $mark . '<h3 class="s267-cluster-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s267-cluster-count">' . count($group['items']) . ' trận</span></header>';
}
