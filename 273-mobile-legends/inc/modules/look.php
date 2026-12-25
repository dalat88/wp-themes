<?php
defined('ABSPATH') || exit;

function s189_leg_vi(array $e): string
{
    return trim(strtr($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''), array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Regular Season' => 'Vòng chính', 'Group ' => 'Bảng ', 'Playoffs' => 'Playoff', 'Elimination Trận' => 'Trận loại', 'Winners Trận' => 'Trận nhánh thắng', 'Decider Trận' => 'Trận quyết định', 'Opening Trận' => 'Trận mở màn', 'Third Place Trận' => 'Tranh hạng ba')));
}

function s189_pips(array $e): string
{
    $all = min(7, max(1, (int) ($e['bo'] ?? 0)));
    $up = min($all, (int) $e['home']['score']);
    $down = min($all - $up, (int) $e['away']['score']);
    return '<span class="s189-pips" aria-hidden="true">' . str_repeat('<i class="s189-pip-up"></i>', $up) . str_repeat('<i></i>', $all - $up - $down) . str_repeat('<i class="s189-pip-down"></i>', $down) . '</span>';
}

function s189_ui_event(array $e): string
{
    $line = fn (array $t, string $class) => '<span class="' . $class . ($t['win'] ? ' s189-tall-won' : '') . '"><strong>' . esc_html(trim($t['name'])) . '</strong>' . ($e['state'] === 'ns' ? '' : '<b>' . esc_html((string) $t['score'] === '' ? '–' : (string) $t['score']) . '</b>') . '</span>';
    $time = '<time datetime="' . esc_attr(s189_time('c', $e['ts'])) . '">' . esc_html(s189_time('H:i', $e['ts'])) . ' <small>' . esc_html(s189_time('d/m', $e['ts'])) . '</small></time>';
    return s189_event_open($e, 's189-tall')
        . $time . $line($e['home'], 's189-tall-up') . s189_pips($e) . $line($e['away'], 's189-tall-down')
        . '<span class="s189-tall-note">' . esc_html($e['label'] !== '' && $e['state'] !== 'ft' && $e['state'] !== 'ns' ? $e['label'] : trim(($e['format'] ?? '') . ', ' . s189_leg_vi($e), ', ')) . '<span class="s189-tall-cup">' . esc_html($e['league']['name']) . '</span></span>'
        . s189_event_close($e);
}

function s189_ui_post(array $p): string
{
    return '<article class="s189-document-card"><a href="' . esc_url($p['url']) . '"><span class="s189-document-card-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s189_time('c', $p['ts'])) . '">' . esc_html(s189_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s189_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s189-document-head">' . s189_crumbs() . '<h1 class="s189-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s189-document-lead">' . esc_html($lead) . '</p>' : '') . $side . s189_road() . '</header>';
}

function s189_road(): string
{
    return '<svg class="s189-road" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 44C260 44 320 14 620 14s360 26 580 26"/></svg>';
}

function s189_crest(int $i): string
{
    $shapes = array('M100 18l66 40v76l-66 48-66-48V58z', 'M100 14l78 86-78 86-78-86z', 'M30 40h140l-22 96-48 48-48-48z', 'M100 20a80 80 0 1 1 0 160 80 80 0 0 1 0-160z', 'M24 60l76-40 76 40-28 112H52z');
    return '<svg class="s189-insignia" viewBox="0 0 200 200" aria-hidden="true"><path d="' . $shapes[$i % 5] . '"/><path class="s189-insignia-in" d="' . $shapes[$i % 5] . '"/></svg>';
}

function s189_five(array $rank): string
{
    $html = '';
    foreach ($rank as $i => $r) {
        $name = trim($r['team']['name']);
        $code = trim($r['team']['code']) !== '' ? trim($r['team']['code']) : mb_substr($name, 0, 3);
        $rate = round(100 * $r['w'] / max(1, $r['w'] + $r['l']));
        $html .= '<li class="s189-five-' . ($i + 1) . '">' . s189_crest($i) . '<b class="s189-five-code' . (mb_strlen($code) > 3 ? ' s189-five-wide' : '') . '">' . esc_html(mb_strtoupper(mb_substr($code, 0, 4))) . '</b><div><h3>' . esc_html($name) . '</h3><meter min="0" max="100" value="' . $rate . '">' . $rate . '%</meter><p><b>' . $r['w'] . '</b> thắng <b>' . $r['l'] . '</b> thua</p></div></li>';
    }
    return '<ol class="s189-five">' . $html . '</ol>';
}

function s189_lanes(array $past, int $max): string
{
    $groups = array();
    foreach ($past as $e) {
        if (!preg_match('/bet|1win|1x/i', $e['league']['name'])) {
            $groups[$e['league']['name']][] = $e;
        }
    }
    $html = '';
    foreach (array_slice(array_filter($groups, fn ($g) => count($g) >= 4), 0, $max, true) as $name => $items) {
        $html .= '<section class="s189-swipe"><h3>' . esc_html($name) . '<small>' . count($items) . ' trận đã lưu</small></h3><div class="s189-swipe-row" tabindex="0" role="region" aria-label="' . esc_attr('Kết quả ' . $name) . '">' . implode('', array_map('s189_ui_event', array_slice($items, 0, 9))) . '</div></section>';
    }
    return $html;
}

/* The results archive can contain absolute links from an earlier Local site. */
add_filter('clean_url', static function ($url, $original, $context) {
    if ($context !== 'display' || !preg_match('~^https?://t273[.]localhost:8960(/tran/[0-9]{8}-[0-9]+-[a-z0-9-]+/?)$~D', $original, $path)) {
        return $url;
    }
    return esc_attr(home_url($path[1]));
}, 10, 3);
