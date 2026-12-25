<?php
defined('ABSPATH') || exit;

function s213_ui_event(array $e): string
{
    $side = fn (array $t, string $where) => '<span class="s213-pair-' . $where . ($t['win'] ? ' s213-pair-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . s213_logo($t, 26) . '</span>';
    $open = $e['state'] === 'ns' || $e['state'] === 'off' || $e['state'] === 'unk';
    $under = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? $e['label'] : '') : $e['label'];
    return s213_event_open($e, 's213-pair') . $side($e['home'], 'home') . '<span class="s213-pair-mid"><b>' . esc_html($open ? s213_time('H:i', $e['ts']) : s213_event_score($e, '-')) . '</b>' . ($under !== '' ? '<small>' . esc_html($under) . '</small>' : '') . '</span>' . $side($e['away'], 'away') . s213_event_close($e);
}

function s213_ui_post(array $p): string
{
    return '<article class="s213-memo"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s213_time('c', $p['ts'])) . '">' . s213_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s213_group_head(array $group): string
{
    $l = $group['league'];
    return '<header class="s213-family-head"><span class="s213-family-pull" aria-hidden="true"></span>' . s213_league_mark($l) . '<h3 class="s213-family-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name'])) . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s213-family-count">' . count($group['items']) . ' trận</span></header>';
}

function s213_season_days(): array
{
    $info = s213_fb_leagues();
    $days = array();
    $want = array();
    foreach (S213_SITE['top_leagues'] as $id) {
        $want[$id] = (int) ($info['items'][$id]['season'] ?? 0);
    }
    S213_Feed::many(array_map(fn ($id, $season) => "football/leagues/$id/$season.json", array_keys($want), $want));
    $state = $info;
    foreach ($want as $id => $season) {
        if (!$season) {
            continue;
        }
        $list = s213_fb_league($id, $season);
        $state = $list['state'] === 'ok' ? $list : $state;
        foreach ($list['items'] as $e) {
            $days[s213_time('Y-m-d', $e['ts'])][$e['id']] = $e;
        }
    }
    ksort($days);
    return array('days' => $days, 'state' => $state['state'], 'at' => $state['at']);
}

function s213_drawer(string $day, array $items): string
{
    $html = '';
    foreach (s213_event_groups($items) as $g) {
        usort($g['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section><h3>' . s213_league_mark($g['league']) . esc_html($g['league']['name']) . '</h3>' . implode('', array_map('s213_ui_event', $g['items'])) . '</section>';
    }
    $open = $day >= s213_day(-1) && $day <= s213_day(7) ? s213_view_link('fixtures', $day === s213_day() ? '' : $day) : ($day < s213_day() && $day >= s213_day(-45) ? s213_view_link('results', $day) : '');
    return '<div class="s213-drawer" id="ngay-' . esc_attr($day) . '" data-drawer' . ($day === s213_day() ? '' : ' hidden') . '><header><h2>' . esc_html(s213_day_label($day)) . '</h2><p>' . ($items ? count($items) . ' trận của các giải lớn' : 'Tám giải lớn đều nghỉ') . '</p>' . ($open !== '' ? '<a href="' . esc_url($open) . '">Xem mọi giải' . s213_icon('go', 16) . '</a>' : '') . '</header><div class="s213-drawer-sets">' . $html . '</div></div>';
}

function s213_month_sheet(array $days, string $month): string
{
    $first = new DateTimeImmutable($month . '-01', s213_zone());
    $start = $first->modify('-' . ((int) $first->format('N') - 1) . ' days');
    $last = $first->modify('last day of this month');
    $html = '';
    for ($week = $start; $week <= $last; $week = $week->modify('+7 days')) {
        $cells = $drawers = '';
        for ($i = 0; $i < 7; $i++) {
            $date = $week->modify("+$i days");
            $day = $date->format('Y-m-d');
            $items = array_values($days[$day] ?? array());
            $tags = '';
            foreach (array_slice(s213_event_groups($items), 0, 4) as $g) {
                $tags .= '<small><i class="s213-cup-' . (int) $g['league']['id'] . '"></i><span>' . esc_html($g['league']['name']) . '</span><b>' . count($g['items']) . '</b></small>';
            }
            $class = ($date->format('Y-m') === $month ? '' : ' s213-cell-out') . ($items ? '' : ' s213-cell-rest') . ($day === s213_day() ? ' s213-cell-now' : '') . ($day < s213_day() ? ' s213-cell-past' : '');
            $cells .= '<li><button type="button" class="s213-cell' . $class . '" data-day="ngay-' . $day . '" aria-controls="ngay-' . $day . '" aria-expanded="' . ($day === s213_day() ? 'true' : 'false') . '"><span class="s213-cell-no">' . $date->format('j') . '<span class="s213-sr"> tháng ' . $date->format('n') . ', ' . count($items) . ' trận</span></span>' . ($items ? '<span class="s213-cell-sum" aria-hidden="true">' . count($items) . '</span>' : '') . '<span class="s213-cell-tags">' . $tags . '</span></button></li>';
            $drawers .= s213_drawer($day, $items);
        }
        $html .= '<div class="s213-sheet-week"><ol>' . $cells . '</ol>' . $drawers . '</div>';
    }
    return '<div class="s213-sheet"><ul class="s213-sheet-names" aria-hidden="true"><li>T2</li><li>T3</li><li>T4</li><li>T5</li><li>T6</li><li>T7</li><li>CN</li></ul>' . $html . '</div>';
}

function s213_month_peek(array $days, string $month): string
{
    $first = new DateTimeImmutable($month . '-01', s213_zone());
    $html = str_repeat('<li aria-hidden="true"></li>', (int) $first->format('N') - 1);
    for ($i = 1; $i <= (int) $first->format('t'); $i++) {
        $n = count($days[sprintf('%s-%02d', $month, $i)] ?? array());
        $html .= '<li class="s213-peek-' . min(4, (int) ceil($n / 4)) . '" title="' . $n . ' trận"><b>' . $i . '</b><small>' . ($n ?: '') . '</small></li>';
    }
    return '<ol class="s213-peek">' . $html . '</ol>';
}

add_action('s213_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s213_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s213_intro_added', 1);
        }
    }
});
