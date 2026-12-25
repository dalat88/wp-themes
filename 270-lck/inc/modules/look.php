<?php
defined('ABSPATH') || exit;

function s183_round_vi(array $e): string
{
    $text = $e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? '');
    return trim(strtr($text, array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Round 3-4 Legend Group' => 'Nhóm Legend', 'Round 3-4 Rise Group' => 'Nhóm Rise', 'Group Stage' => 'Vòng bảng')));
}

function s183_ui_event(array $e): string
{
    $cell = fn (array $t) => '<b' . ($t['win'] ? ' class="s183-tile-won"' : '') . '>' . esc_html((string) $t['score']) . '</b>';
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s183-tile-won"' : '') . '>' . esc_html(trim($t['name'])) . '</span>';
    return s183_event_open($e, 's183-tile')
        . '<span class="s183-tile-score">' . ($e['home']['score'] === '' ? '<b class="s183-tile-hour">' . esc_html(s183_time('H:i', $e['ts'])) . '</b>' : $cell($e['home']) . $cell($e['away'])) . '</span>'
        . '<span class="s183-tile-names">' . $name($e['home']) . $name($e['away']) . '</span>'
        . '<span class="s183-tile-note"><time datetime="' . esc_attr(s183_time('c', $e['ts'])) . '">' . esc_html(s183_time('H:i, d/m/Y', $e['ts'])) . '</time>' . esc_html(s183_round_vi($e) . ($e['state'] === 'ft' || $e['state'] === 'ns' ? '' : ', ' . $e['label'])) . '</span>'
        . s183_event_close($e);
}

function s183_ui_post(array $p): string
{
    return '<article class="s183-slab"><a href="' . esc_url($p['url']) . '"><span class="s183-slab-top"><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s183_time('c', $p['ts'])) . '">' . esc_html(s183_time('d.m.Y', $p['ts'])) . '</time></span><h3>' . esc_html($p['title']) . '</h3></a></article>';
}

function s183_pillar(array $e): string
{
    $won = $e['away']['win'] ? 'away' : 'home';
    $lost = $won === 'home' ? 'away' : 'home';
    return '<li class="s183-pillar' . ($e['round'] === 'Chung kết tổng' ? ' s183-pillar-last' : '') . '">' . s183_event_open($e, 's183-pillar-link')
        . '<time datetime="' . esc_attr(s183_time('c', $e['ts'])) . '">' . esc_html(s183_time('d/m', $e['ts'])) . '</time>'
        . '<span class="s183-pillar-names"><b>' . esc_html(trim($e[$won]['name'])) . '</b><span>' . esc_html(trim($e[$lost]['name'])) . '</span></span>'
        . '<strong>' . esc_html((string) $e[$won]['score']) . '<i>' . esc_html((string) $e[$lost]['score']) . '</i></strong>'
        . '<small>' . esc_html(s183_round_vi($e)) . '</small>' . s183_event_close($e) . '</li>';
}

function s183_ladder(array $rank): string
{
    $html = '';
    $top = max(1, $rank[0]['w'] ?? 1);
    foreach ($rank as $i => $t) {
        $html .= '<li><span class="s183-ladder-no">' . ($i + 1) . '</span><span class="s183-ladder-name">' . esc_html(trim($t['team']['name'])) . '</span><svg viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect width="' . round(100 * $t['w'] / $top) . '" height="10"/></svg><span class="s183-ladder-sum"><b>' . $t['w'] . '</b> thắng <b>' . $t['l'] . '</b> thua</span><span class="s183-ladder-form">' . s183_form_marks($t['form']) . '</span></li>';
    }
    return $html === '' ? '' : '<ol class="s183-ladder">' . $html . '</ol>';
}

/* The results archive can contain absolute links from an earlier Local site. */
add_filter('clean_url', static function ($url, $original, $context) {
    if ($context !== 'display' || !preg_match('~^https?://t270[.]localhost:8960(/tran/[0-9]{8}-[0-9]+-[a-z0-9-]+/?)$~D', $original, $path)) {
        return $url;
    }
    return esc_attr(home_url($path[1]));
}, 10, 3);
