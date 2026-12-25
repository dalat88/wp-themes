<?php
defined('ABSPATH') || exit;

function s216_note_line(array $e, array $ranks = array(), string $date = ''): string
{
    $side = fn (array $t) => '<span class="s216-stripe-team' . ($t['win'] ? ' s216-stripe-won' : '') . '">' . s216_logo($t, 22) . '<span>' . esc_html($t['name']) . (isset($ranks[$t['id']]) ? '<sup>' . $ranks[$t['id']] . '</sup>' : '') . '</span></span>';
    $end = $e['home']['score'] !== '' ? '<mark>' . esc_html(s216_event_score($e, '-')) . '</mark>' : '';
    $say = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? $e['label'] : '') : $e['label'];
    return s216_event_open($e, 's216-stripe') . '<time datetime="' . esc_attr(s216_time('c', $e['ts'])) . '">' . s216_time('H:i', $e['ts']) . $date . '</time><span class="s216-stripe-pair">' . $side($e['home']) . '<i>gặp</i>' . $side($e['away']) . '</span><span class="s216-stripe-end">' . $end . ($say !== '' ? '<small>' . esc_html($say) . '</small>' : '') . '</span>' . s216_event_close($e);
}

function s216_ui_event(array $e): string
{
    return s216_note_line($e, array(), '<small>' . s216_time('d/m/Y', $e['ts']) . '</small>');
}

function s216_ui_post(array $p): string
{
    return '<article class="s216-clip"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s216_time('c', $p['ts'])) . '">' . s216_time('d/m', $p['ts']) . '</time></p></article>';
}

function s216_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s216-canvas-head"><p class="s216-canvas-date">' . esc_html(s216_weekday(s216_day()) . ', ngày ' . s216_time('j/n/Y')) . '</p><h1 class="s216-canvas-title"><span>' . esc_html($title) . '</span></h1>' . ($lead !== '' ? '<p class="s216-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . s216_crumbs() . '</header>';
}

function s216_round_span(array $items): string
{
    $times = array_column($items, 'ts');
    sort($times);
    $mid = $times[intdiv(count($times), 2)];
    $near = array_values(array_filter($times, fn ($t) => abs($t - $mid) < 5 * DAY_IN_SECONDS));
    return implode(' – ', array_unique(array(s216_time('d/m', $near[0]), s216_time('d/m', end($near)))));
}

function s216_book_page(string $name, array $items, array $ranks, bool $open, bool $main): string
{
    $html = '';
    foreach (s216_event_days($items) as $day => $set) {
        $html .= '<section class="s216-pricer-day"><h3>' . esc_html(s216_day_label($day)) . '</h3>' . implode('', array_map(fn ($e) => s216_note_line($e, $ranks), $set)) . '</section>';
    }
    $done = count(s216_event_pick($items, 'ft'));
    $tag = $main ? 'h1' : 'h2';
    return '<article class="s216-pricer-page" data-sheet="' . esc_attr(s216_slug($name)) . '"' . ($open ? '' : ' hidden') . '><header><' . $tag . '>Lịch Ngoại hạng Anh <span>' . esc_html(s216_small_first($name)) . '</span></' . $tag . '><p>' . esc_html(s216_round_span($items)) . '. ' . ($done ? 'Đã đá ' . $done . ' trên ' . count($items) . ' trận.' : count($items) . ' trận, chưa trận nào đá.') . '</p></header>' . $html . '</article>';
}

function s216_book_tabs(array $near, string $now): string
{
    $html = '';
    foreach (array_keys($near) as $i => $name) {
        $slug = s216_slug((string) $name);
        $html .= '<a class="s216-tab-' . ($i % 5) . '" href="' . esc_url(s216_view_link('rounds', $slug)) . '" data-flip="' . esc_attr($slug) . '"' . ((string) $name === $now ? ' aria-current="true"' : '') . '><span>Vòng</span> ' . esc_html((string) preg_replace('/\D+/', '', (string) $name)) . '</a>';
    }
    return '<nav class="s216-pricer-tabs" aria-label="Lật tới vòng" data-scroll>' . $html . '</nav>';
}

add_action('s216_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s216_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s216_intro_added', 1);
        }
    }
});
