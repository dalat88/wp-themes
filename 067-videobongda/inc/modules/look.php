<?php
defined('ABSPATH') || exit;

function s245_shelves(): array
{
    $sets = array(
        array('Highlight vừa về', 'highlights?', 'futsal|SEA GAMES|U17', s245_url('highlights')),
        array('Một người, một góc máy', 'focus cam|siêu phẩm|bàn thắng|interview', 'highlights?|bản tin|thế giới ngoại hạng', s245_url('video')),
        array('Bóng đá nữ và các lứa trẻ', 'SEA GAMES 33|U17|U23|bóng đá nữ', 'MMA|bản tin|thế giới ngoại hạng', s245_url('highlights')),
        array('Bản tin', 'bản tin|thế giới ngoại hạng', 'MMA', s245_url('video')),
    );
    $out = $seen = array();
    foreach ($sets as [$name, $match, $not, $url]) {
        $list = s245_clip_list($match, 24, $not);
        $tapes = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 11);
        $seen += array_fill_keys(array_column($tapes, 'id'), true);
        if (count($tapes) > 1) {
            $out[] = array('name' => $name, 'url' => $url, 'tapes' => $tapes);
        }
    }
    return $out;
}

function s245_shelf(array $shelf, int $no): string
{
    $html = '';
    foreach ($shelf['tapes'] as $i => $v) {
        $name = s245_tape_name($v);
        $open = $i === 0;
        $html .= '<li class="s245-tape' . ($open ? ' s245-is-out' : '') . '"><button type="button" class="s245-tape-spine" data-tape aria-expanded="' . ($open ? 'true' : 'false') . '" aria-controls="s245-tape-' . $no . '-' . $i . '"><span>' . esc_html($name) . '</span><i>' . s245_time('d/m', $v['ts']) . '</i></button><div class="s245-tape-face" id="s245-tape-' . $no . '-' . $i . '">' . s245_video_card($v, '', $open && !$no ? 'eager' : 'lazy') . '</div></li>';
    }
    return '<section class="s245-shelf"><header><h2>' . esc_html($shelf['name']) . '</h2>' . ($shelf['url'] !== '' ? '<a href="' . esc_url($shelf['url']) . '">Xem cả ngăn' . s245_icon('go', 16) . '</a>' : '') . '</header><ul class="s245-tapes">' . $html . '</ul></section>';
}

function s245_tape_name(array $v): string
{
    $first = trim((string) preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']))[0]);
    $name = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $first);
    if (preg_match('/^highlight/iu', $first) && mb_strtoupper($name) === $name) {
        $name = strtr(mb_convert_case($name, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return $name !== '' ? $name : $v['title'];
}

function s245_video_card(array $v, string $class = '', string $load = 'lazy'): string
{
    $name = s245_tape_name($v);
    return '<article class="s245-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s245-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Cho băng chạy: ' . $name) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="' . $load . '" decoding="async"><span class="s245-video-play">' . s245_icon('play', 20) . '</span></button><div class="s245-video-tag"><h3 class="s245-video-title">' . esc_html($name) . '</h3><p><time class="s245-video-day" datetime="' . esc_attr(s245_time('c', $v['ts'])) . '">' . esc_html(s245_time('d/m/Y', $v['ts'])) . '</time><span>' . esc_html($v['length']) . '</span></p></div></article>';
}

function s245_ui_event(array $e): string
{
    $line = fn (array $t) => '<span class="s245-labeltag-line' . ($t['win'] ? ' s245-labeltag-won' : '') . '"><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s245_event_open($e, 's245-labeltag') . '<span class="s245-labeltag-top"><b>' . esc_html($e['state'] === 'ns' ? s245_time('H:i', $e['ts']) : $e['label']) . '</b><span>' . esc_html($e['league']['name']) . '</span><i>' . s245_time('d/m', $e['ts']) . '</i></span>' . $line($e['home']) . $line($e['away']) . s245_event_close($e);
}

function s245_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
    return '<article class="s245-textbody' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><p class="s245-textbody-kind">' . esc_html($s['kind']) . '<time datetime="' . esc_attr(s245_time('c', $e['ts'])) . '">' . s245_time('d/m', $e['ts']) . '</time></p><h3 class="s245-textbody-title">' . $title . '</h3><p class="s245-textbody-text">' . esc_html($s['text']) . '</p></article>';
}

function s245_ui_post(array $p): string
{
    return '<article class="s245-memo"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s245_time('c', $p['ts'])) . '">' . esc_html(s245_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s245_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s245-sheetpage-head">' . s245_crumbs() . '<div class="s245-sleeve"><h1 class="s245-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s245-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s245_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s245-pool-head"><h3 class="s245-pool-name">' . $name . '</h3>' . s245_league_mark($l) . ($l['country'] !== '' ? '<small>' . esc_html($l['country']) . '</small>' : '') . '<span class="s245-pool-count">' . count($group['items']) . ' nhãn</span></header>';
}

function s245_match_head(array $m): string
{
    $e = $m['event'];
    $spool = fn (array $t) => '<div class="s245-spool">' . s245_logo($t, 72) . '</div>';
    $name = fn (array $t) => '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s245_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s245-cassette s245-is-' . esc_attr($e['state']) . '"><div class="s245-cassette-label">' . $name($e['home']) . '<span>' . esc_html($e['state'] === 'ns' ? 'gặp' : $e['label']) . '</span>' . $name($e['away']) . '</div><div class="s245-cassette-window">' . $spool($e['home']) . '<strong>' . esc_html($e['state'] === 'ns' ? s245_time('H:i', $e['ts']) : s245_event_score($e)) . '</strong>' . $spool($e['away']) . '</div><p>' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

add_action('s245_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s245_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s245_intro_added', 1);
        }
    }
});
