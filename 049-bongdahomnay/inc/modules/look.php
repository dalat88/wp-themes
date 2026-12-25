<?php
defined('ABSPATH') || exit;

function s209_tick(string $state): string
{
    $mark = array('ft' => '<path class="s209-tick-pen" d="m6 13 5 6L23 2"/>', 'live' => '<path class="s209-tick-half" d="M6 8h12v12H6z"/>', 'off' => '<path class="s209-tick-pen" d="m7 9 10 10M17 9 7 19"/>')[$state] ?? '';
    return '<svg class="s209-tick" viewBox="0 0 26 26" width="26" height="26" aria-hidden="true"><rect x="3" y="5" width="18" height="18" rx="2"/>' . $mark . '</svg>';
}

function s209_ui_event(array $e): string
{
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    $away = s209_time('Y-m-d', $e['ts']) !== s209_day();
    $name = fn (array $t) => '<span class="s209-item-team' . ($t['win'] ? ' s209-item-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $mid = $e['home']['score'] !== '' ? '<b class="s209-item-score">' . esc_html($e['home']['score'] . '-' . $e['away']['score']) . '</b>' : '<i>gặp</i>';
    $time = $old ? s209_time('d/m/y', $e['ts']) : s209_time('H:i', $e['ts']);
    $side = match (true) {
        $e['state'] === 'live' => $e['label'],
        $e['state'] === 'off' => 'Hoãn',
        $e['state'] === 'unk' => 'Chờ nguồn',
        $away && !$old => s209_time('d/m', $e['ts']),
        default => '',
    };
    return s209_event_open($e, 's209-item') . s209_tick($e['state']) . '<span class="s209-item-time">' . esc_html($time) . ($side !== '' ? '<small>' . esc_html($side) . '</small>' : '') . '</span><span class="s209-item-text">' . $name($e['home']) . ' ' . $mid . ' ' . $name($e['away']) . '</span>' . s209_event_close($e);
}

function s209_part(string $name, string $when, array $events, int $max): string
{
    $done = count(s209_event_pick($events, 'ft'));
    usort($events, fn ($a, $b) => array($b['state'] === 'live', $b['hot']) <=> array($a['state'] === 'live', $a['hot']));
    $show = array_slice($events, 0, $max);
    usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $left = count($events) - count($show);
    return '<section class="s209-part"><header><h2>' . esc_html($name) . '</h2><p>' . esc_html($when) . '</p><meter min="0" max="' . max(1, count($events)) . '" value="' . $done . '" aria-hidden="true"></meter><span>' . ($events ? 'Đã xong ' . $done . ' trên ' . count($events) . ' trận' : 'Không có trận') . '</span></header>'
        . ($show ? implode('', array_map('s209_ui_event', $show)) : '<p class="s209-part-free">Buổi này được nghỉ.</p>') . ($left ? '<a class="s209-part-more" href="' . esc_url(s209_url($done * 2 > count($events) ? 'results' : 'fixtures')) . '">Còn ' . $left . ' trận ở trang sau</a>' : '') . '</section>';
}

function s209_note(array $e): string
{
    return s209_event_open($e, 's209-annotation') . '<time>' . esc_html(s209_time('H:i', $e['ts'])) . '</time><span class="s209-annotation-day">' . esc_html(s209_day_label(s209_time('Y-m-d', $e['ts']))) . '</span><b>' . esc_html($e['home']['name']) . '</b><b>' . esc_html($e['away']['name']) . '</b><small>' . esc_html($e['league']['name']) . '</small>' . s209_event_close($e);
}

function s209_ui_post(array $p): string
{
    return '<article class="s209-memo"><time datetime="' . esc_attr(s209_time('c', $p['ts'])) . '">' . esc_html(s209_time('d/m', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></div></article>';
}

function s209_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s209-leaf-head"><h1 class="s209-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s209-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . s209_crumbs() . '</header>';
}

function s209_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    $done = count(s209_event_pick($group['items'], 'ft'));
    return '<header class="s209-grouping-head"><h3 class="s209-grouping-name"><span>' . $name . '</span></h3>' . s209_league_mark($l) . '<span class="s209-grouping-count">' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . ($done ? $done . '/' : '') . count($group['items']) . ' trận' . ($done ? ' đã xong' : '')) . '</span></header>';
}

function s209_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s209-zone-' . $r['zone'][0] . '"' : '') . '><td class="s209-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s209_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s209-large">' . (int) $r['w'] . '</td><td class="s209-large">' . (int) $r['d'] . '</td><td class="s209-large">' . (int) $r['l'] . '</td><td class="s209-large">' . (int) $r['gf'] . '/' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s209-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s209-large">' . s209_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s209-swipe"><table class="s209-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">TT</abbr></th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s209-large">Thắng</th><th scope="col" class="s209-large">Hòa</th><th scope="col" class="s209-large">Thua</th><th scope="col" class="s209-large">Ghi/lọt</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s209-large">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

add_action('s209_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s209_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s209_intro_added', 1);
        }
    }
});
