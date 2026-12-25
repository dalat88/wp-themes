<?php
defined('ABSPATH') || exit;

const S288_HALL = array(39, 140, 135, 78, 61);

function s288_hall_ready(): void
{
    S288_Feed::many(array_merge(array_map(fn ($id) => "football/standings/$id.json", S288_HALL), array('football/leagues/1/2026.json', 'football/leagues/2/2025.json', s288_fb_path('fixtures', s288_day(-1)))));
}

function s288_hall_seasons(): array
{
    $out = array();
    foreach (S288_HALL as $id) {
        $now = s288_fb_table($id);
        $rows = array();
        foreach ($now['seasons'] as $year) {
            $set = s288_fb_table($id, $year)['items'][0]['rows'] ?? array();
            $need = 2 * (count($set) - 1);
            if (!$set || (int) $set[0]['pl'] !== $need) {
                continue;
            }
            foreach ($set as $r) {
                if ((int) $r['pl'] === $need) {
                    $rows[$year][] = array('league' => $now['league']['name'], 'season' => s288_fb_season_name($id, $year)) + $r;
                }
            }
        }
        ksort($rows);
        if ($rows) {
            $out[] = array('name' => $now['league']['name'], 'years' => $rows);
        }
    }
    return $out;
}

function s288_hall_rooms(array $seasons): array
{
    $all = array();
    foreach ($seasons as $set) {
        $all = array_merge($all, ...$set['years']);
    }
    if (!$all) {
        return array();
    }
    $n = fn (string $k) => fn (array $r) => (string) (int) $r[$k];
    $out = array();
    foreach (array(
        array('Nhiều điểm nhất một mùa', 'điểm', 'pts', -1, $n('pts')),
        array('Ghi nhiều bàn nhất', 'bàn thắng', 'gf', -1, $n('gf')),
        array('Hiệu số cao nhất', 'hiệu số bàn thắng', 'gd', -1, fn ($r) => '+' . (int) $r['gd']),
        array('Thủng lưới ít nhất', 'bàn thua', 'ga', 1, $n('ga')),
        array('Thua ít trận nhất', 'trận thua', 'l', 1, $n('l')),
        array('Thắng nhiều trận nhất', 'trận thắng', 'w', -1, $n('w')),
        array('Ít điểm nhất một mùa', 'điểm', 'pts', 1, $n('pts')),
    ) as [$title, $unit, $key, $way, $show]) {
        $set = $all;
        usort($set, fn ($a, $b) => array($way * (int) $a[$key], -(int) $a['pts'] * ($key === 'pts' ? 0 : 1)) <=> array($way * (int) $b[$key], -(int) $b['pts'] * ($key === 'pts' ? 0 : 1)));
        $out[] = array('title' => $title, 'unit' => $unit, 'items' => array_slice($set, 0, 5), 'show' => $show);
    }
    return $out;
}

function s288_hall_line(array $r): string
{
    return $r['team']['name'] . ', ' . $r['league'] . ' ' . $r['season'];
}

function s288_hall_columns(array $set): string
{
    $years = $set['years'];
    $wide = 1120 / count($years);
    $tops = array_map(fn ($rows) => (int) $rows[0]['pts'], $years);
    $max = max($tops);
    $svg = '';
    $i = 0;
    foreach ($years as $rows) {
        $r = $rows[0];
        $h = round((int) $r['pts'] * 1.05, 1);
        $x = round($i++ * $wide, 1);
        $w = round($wide - 12, 1);
        $mid = round($x + $w / 2, 1);
        $words = preg_split('/\s+/u', trim((string) preg_replace('/\b(AC|AS|FC|1\.)\b\s*/u', '', $r['team']['name'])));
        $code = count($words) > 1 ? implode('', array_map(fn ($s) => mb_substr($s, 0, 1), $words)) : mb_substr($words[0], 0, 4);
        $svg .= '<g' . ((int) $r['pts'] === $max ? ' class="s288-lane-top"' : '') . '><title>' . esc_html(s288_hall_line($r) . ': ' . (int) $r['pts'] . ' điểm') . '</title><path d="M' . ($x - 3) . ' ' . (130 - $h) . 'h' . ($w + 6) . 'v7h-6v' . ($h - 14) . 'h6v7h-' . ($w + 6) . 'v-7h6v-' . ($h - 14) . 'h-6z"/><text x="' . $mid . '" y="' . (122 - $h) . '">' . (int) $r['pts'] . '</text><text class="s288-lane-in" x="' . $mid . '" y="' . (134 - $h / 2) . '">' . esc_html(mb_strtoupper($code)) . '</text><text class="s288-lane-year" x="' . $mid . '" y="148">' . esc_html(substr($r['season'], 2)) . '</text></g>';
    }
    return '<svg class="s288-colonnade" viewBox="-4 0 1120 154" role="img" aria-label="Điểm của nhà vô địch ' . esc_attr($set['name']) . ' qua ' . count($years) . ' mùa">' . $svg . '</svg>';
}

function s288_hall_cups(): array
{
    $out = array();
    foreach (S288_CHAMPIONS as $name => [$league, $rows]) {
        $teams = str_replace('Tây Đức', 'Đức', array_column($rows, 0));
        $extra = $league === 1 ? array(2026, 2026) : ($league === 2 ? array(2026, 2025) : null);
        if ($extra && !isset($rows[$extra[0]])) {
            $final = s288_final_now($league, $extra[1]);
            if ($final) {
                $teams[] = array('Paris Saint Germain' => 'Paris Saint-Germain')[$final[0]] ?? $final[0];
            }
        }
        $count = array_count_values($teams);
        arsort($count);
        $out[$name] = $count;
    }
    return $out;
}

function s288_hall_fresh(int $max): array
{
    $items = array_filter(s288_event_pick(array_merge(s288_fb_day(s288_day())['items'], s288_fb_day(s288_day(-1))['items']), 'ft'), fn ($e) => $e['home']['score'] !== '' && !$e['given']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    usort($items, fn ($a, $b) => array($sum($b), $b['hot']) <=> array($sum($a), $a['hot']));
    return array_slice($items, 0, $max);
}

function s288_ui_event(array $e): string
{
    $show = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<span class="' . ($t['win'] ? 's288-piece-won' : '') . '">' . s288_logo($t, 24) . '<b>' . esc_html($t['name']) . '</b></span>';
    return s288_event_open($e, 's288-piece') . '<span class="s288-piece-score">' . ($show ? '<b>' . esc_html((string) $e['home']['score']) . '</b><b>' . esc_html((string) $e['away']['score']) . '</b>' : s288_time('H:i', $e['ts'])) . '</span><span class="s288-piece-teams">' . $team($e['home']) . $team($e['away']) . '<small>' . esc_html(($e['state'] === 'ns' ? '' : $e['label'] . ', ') . ($show ? s288_time('H:i', $e['ts']) . ' ' : '') . s288_time('d/m/Y', $e['ts'])) . '</small></span>' . s288_event_close($e);
}

function s288_ui_post(array $p): string
{
    return '<article class="s288-writing"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '<time datetime="' . esc_attr(s288_time('c', $p['ts'])) . '">' . esc_html(s288_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s288_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s288-sheetpage-head">' . s288_crumbs() . '<div class="s288-wallsign"><h1 class="s288-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s288-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s288_scorer_table(array $items, int $max = 0): string
{
    $html = '';
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $face = $p['photo'] !== '' ? '<img class="s288-face" src="' . esc_url($p['photo']) . '" alt="" width="84" height="84" loading="lazy" decoding="async">' : '<span class="s288-face s288-face-none" aria-hidden="true">' . s288_icon('user', 40) . '</span>';
        $goals = (int) $p['goals'];
        $html .= '<li><div>' . $face . '<strong>' . $goals . '<small> bàn</small></strong></div><h3>' . ($i + 1) . '. ' . esc_html($p['name']) . '</h3><p>' . esc_html($p['club']['name']) . '<br>' . (int) $p['assists'] . ' kiến tạo, ' . (int) $p['apps'] . ' trận' . ($goals ? ', ' . s288_number((int) $p['mins'] / $goals) . ' phút một bàn' : '') . '</p></li>';
    }
    return '<ol class="s288-busts">' . $html . '</ol>';
}

function s288_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div>' . s288_logo($t, 84) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s288-showcase s288-is-' . $e['state'] . '"><div class="s288-magnifier">' . $side($e['home']) . '<strong>' . esc_html($e['home']['score'] === '' ? s288_time('H:i', $e['ts']) : $e['home']['score'] . '-' . $e['away']['score']) . '</strong>' . $side($e['away']) . '</div><p class="s288-plinth">' . esc_html(($e['state'] === 'ns' ? '' : $e['label'] . ', ') . s288_time('d/m/Y', $e['ts'])) . ($e['note'] !== '' ? ', ' . esc_html(mb_strtolower($e['note'])) : '') . '<small>' . esc_html(implode(', ', $meta)) . '</small></p></div>';
}

add_action('s288_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s288_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s288_intro_added', 1);
        }
    }
});
