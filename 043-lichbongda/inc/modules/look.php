<?php
defined('ABSPATH') || exit;

const S211_BANDS = array('Rạng sáng và sáng' => array(0, 12), 'Chiều' => array(12, 18), 'Tối' => array(18, 22), 'Khuya' => array(22, 24));

function s211_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s211-brick-team' . ($t['win'] ? ' s211-brick-won' : '') . '">' . s211_logo($t, 18) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $time = $e['state'] === 'ns' || $e['state'] === 'ft' ? s211_time('H:i', $e['ts']) : $e['label'];
    $side_note = $e['state'] === 'ft' ? $e['label'] : ($e['state'] === 'ns' && $e['label'] === 'Chưa xếp giờ' ? $e['label'] : $e['round']);
    return s211_event_open($e, 's211-brick') . '<span class="s211-brick-top"><time datetime="' . esc_attr(s211_time('c', $e['ts'])) . '">' . esc_html($time) . '</time><small>' . esc_html($side_note) . '</small></span>' . $side($e['home']) . $side($e['away']) . s211_event_close($e);
}

function s211_ui_post(array $p): string
{
    return '<article class="s211-slip"><time datetime="' . esc_attr(s211_time('c', $p['ts'])) . '"><b>' . s211_time('d', $p['ts']) . '</b>' . s211_time('m/Y', $p['ts']) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></div></article>';
}

function s211_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s211-folio-head"><div class="s211-folio-rings" aria-hidden="true"></div>' . s211_crumbs() . '<h1 class="s211-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s211-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s211_wall_brick(array $e): string
{
    $score = fn (array $t) => $t['score'] !== '' ? ' <b>' . esc_html((string) $t['score']) . '</b>' : '';
    return '<li data-cup="' . (int) $e['league']['id'] . '">' . s211_event_open($e, 's211-tile') . '<span class="s211-tile-top"><time datetime="' . esc_attr(s211_time('c', $e['ts'])) . '">' . esc_html($e['state'] === 'live' ? $e['label'] : s211_time('H:i', $e['ts'])) . '</time><small>' . esc_html($e['league']['name']) . '</small></span><span class="s211-tile-team">' . esc_html($e['home']['name']) . $score($e['home']) . '</span><span class="s211-tile-team">' . esc_html($e['away']['name']) . $score($e['away']) . '</span>' . s211_event_close($e) . '</li>';
}

function s211_wall(array $days): string
{
    $top = array_flip(S211_SITE['top_leagues']);
    $html = '';
    foreach (range(0, 6) as $i) {
        $day = s211_day($i);
        $items = $days[$day] ?? array();
        $link = s211_view_link('fixtures', $i ? $day : '');
        $cells = '';
        foreach (S211_BANDS as $name => [$from, $to]) {
            $set = array_values(array_filter($items, fn ($e) => (int) s211_time('G', $e['ts']) >= $from && (int) s211_time('G', $e['ts']) < $to));
            usort($set, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
            $more = count($set) - 4;
            $show = $more > 1 ? array_slice($set, 0, 4) : $set;
            usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
            $cells .= '<div class="s211-wall-band' . ($set ? '' : ' s211-wall-free') . '"><h3>' . $name . '</h3>' . ($show ? '<ul>' . implode('', array_map('s211_wall_brick', $show)) . '</ul>' : '') . ($more > 1 ? '<a class="s211-wall-more" href="' . esc_url($link) . '">Còn ' . $more . ' trận</a>' : '') . '</div>';
        }
        $html .= '<article class="s211-wall-day' . ($i === 0 ? ' s211-wall-today' : '') . (s211_weekday($day, true) === 'CN' ? ' s211-wall-sunday' : '') . '"><header><a href="' . esc_url($link) . '"><span>' . esc_html(s211_weekday($day)) . '</span><b>' . s211_time('j', s211_day_ts($day)) . '</b><small>' . ($items ? count($items) . ' trận' : 'Không có trận') . '</small></a></header>' . $cells . '</article>';
    }
    return '<div class="s211-wall">' . $html . '</div>';
}

function s211_wall_cups(array $items): string
{
    $html = '<button type="button" data-cup-pick="" aria-pressed="true">Mọi giải</button>';
    foreach (s211_event_groups($items) as $g) {
        $html .= '<button type="button" data-cup-pick="' . (int) $g['league']['id'] . '" aria-pressed="false">' . esc_html($g['league']['name']) . '</button>';
    }
    return '<div class="s211-wall-cups" role="group" aria-label="Chọn giải trên lịch">' . $html . '</div>';
}

add_action('s211_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s211_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s211_intro_added', 1);
        }
    }
});
