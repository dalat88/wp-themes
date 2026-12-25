<?php
defined('ABSPATH') || exit;

const S214_CLUSTERS = array(
    array(array(-46, -24), array(-24, -42), array(-4, -30), array(12, -10), array(8, 18), array(36, 28), array(46, -4), array(30, -48), array(-28, 34)),
    array(array(-48, 8), array(-30, -30), array(-10, 4), array(10, -38), array(30, -6), array(48, -36), array(28, 34), array(-4, 44), array(-36, 40)),
    array(array(-32, -48), array(-14, -18), array(-36, 12), array(-16, 42), array(12, 36), array(6, -2), array(32, -32), array(46, 8), array(40, 46)),
);

function s214_ui_event(array $e): string
{
    $size = in_array((int) $e['league']['id'], S214_SITE['top_leagues'], true) ? 'big' : ($e['hot'] >= 60 ? 'mid' : 'small');
    $goal = fn (array $t) => $t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '';
    $note = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? $e['label'] : $e['round']) : $e['label'];
    return s214_event_open($e, 's214-star') . '<span class="s214-star-dot s214-star-' . $size . '" aria-hidden="true"></span><time datetime="' . esc_attr(s214_time('c', $e['ts'])) . '">' . s214_time('H:i', $e['ts']) . ($e['state'] === 'ns' && s214_time('Y-m-d', $e['ts']) !== s214_day() ? '<small>' . s214_time('d/m', $e['ts']) . '</small>' : '') . '</time><span class="s214-star-teams"><span' . ($e['home']['win'] ? ' class="s214-star-won"' : '') . '>' . s214_logo($e['home'], 18) . '<span>' . esc_html($e['home']['name']) . '</span>' . $goal($e['home']) . '</span><span' . ($e['away']['win'] ? ' class="s214-star-won"' : '') . '>' . s214_logo($e['away'], 18) . '<span>' . esc_html($e['away']['name']) . '</span>' . $goal($e['away']) . '</span></span><small>' . esc_html($note) . '</small>' . s214_event_close($e);
}

function s214_ui_post(array $p): string
{
    return '<article class="s214-letter"><time datetime="' . esc_attr(s214_time('c', $p['ts'])) . '">' . s214_time('d/m/Y', $p['ts']) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></article>';
}

function s214_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s214-sheetpage-head"><span class="s214-moon" aria-hidden="true"></span><h1 class="s214-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s214-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . s214_crumbs() . '</header>';
}

function s214_bright(array $a, array $b): int
{
    $top = array_flip(S214_SITE['top_leagues']);
    return array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']);
}

function s214_night_hours(array $list): array
{
    $hours = array();
    for ($i = 0; $i < 12; $i++) {
        $hours[$i] = array();
    }
    foreach ($list['items'] as $e) {
        $hours[min(11, max(0, intdiv($e['ts'] - $list['from'], HOUR_IN_SECONDS)))][] = $e;
    }
    return $hours;
}

function s214_cut(string $text, int $max): string
{
    return mb_strlen($text) > $max ? rtrim(mb_substr($text, 0, $max - 1)) . '…' : $text;
}

function s214_sky(array $list): string
{
    $lift = array(250, 150, 290, 130, 240, 120, 270, 140, 285, 150, 255, 135);
    $html = $line = '';
    foreach (s214_night_hours($list) as $i => $set) {
        $x = 62 + $i * 116;
        $y = $lift[$i];
        $line .= ($i ? ' L' : 'M') . $x . ' ' . $y;
        usort($set, 's214_bright');
        $best = $set[0] ?? null;
        $show = array_slice($set, 0, 9);
        usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $path = $stars = '';
        foreach ($show as $k => $e) {
            [$dx, $dy] = S214_CLUSTERS[$i % 3][$k];
            $path .= ($k ? ' L' : 'M') . ($x + $dx) . ' ' . ($y + $dy);
            $r = in_array((int) $e['league']['id'], S214_SITE['top_leagues'], true) ? 8 : round(2.4 + min(3.6, $e['hot'] / 24), 1);
            $dot = '<circle class="s214-sky-hit" cx="' . ($x + $dx) . '" cy="' . ($y + $dy) . '" r="13"/><circle class="s214-sky-star s214-is-' . $e['state'] . '" cx="' . ($x + $dx) . '" cy="' . ($y + $dy) . '" r="' . $r . '"/><title>' . esc_html(s214_event_words($e)) . '</title>';
            $stars .= $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '" tabindex="-1">' . $dot . '</a>' : '<g>' . $dot . '</g>';
        }
        $hour = (18 + $i) % 24;
        $html .= '<g class="s214-sky-hour' . ($set ? '' : ' s214-sky-void') . '">' . ($path !== '' ? '<path class="s214-sky-link" d="' . $path . '"/>' . $stars : '<circle class="s214-sky-none" cx="' . $x . '" cy="' . $y . '" r="2"/>')
            . '<text class="s214-sky-name" x="' . $x . '" y="' . ($y + 86) . '">' . $hour . ' giờ</text>'
            . ($best ? '<text class="s214-sky-best" x="' . $x . '" y="' . ($y + 106) . '">' . esc_html(s214_cut($best['home']['name'], 17)) . '</text><text class="s214-sky-best" x="' . $x . '" y="' . ($y + 123) . '">' . esc_html(s214_cut($best['away']['name'], 17)) . '</text>' . (count($set) > 1 ? '<text class="s214-sky-more" x="' . $x . '" y="' . ($y + 141) . '">và ' . (count($set) - 1) . ' trận</text>' : '') : '') . '</g>';
    }
    $part = max(0, min(1, (time() - $list['from']) / ($list['to'] - $list['from'])));
    $mx = round(62 + $part * 1276);
    return '<div class="s214-sky-scroll"><svg class="s214-sky" viewBox="0 0 1400 440" role="img" aria-label="Các trận từ 18 giờ tới 6 giờ sáng, mỗi chòm sao là một giờ"><path class="s214-sky-road" d="' . $line . '"/><circle class="s214-sky-moon" cx="' . $mx . '" cy="34" r="20"/><circle class="s214-sky-shade" cx="' . ($mx + 9) . '" cy="28" r="17"/>' . $html . '</svg></div>';
}

function s214_night_list(array $list): string
{
    $html = '';
    foreach (s214_night_hours($list) as $i => $set) {
        if (!$set) {
            continue;
        }
        usort($set, 's214_bright');
        $show = array_slice($set, 0, 5);
        usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section class="s214-night-hour"><h3>' . ((18 + $i) % 24) . ' giờ <small>' . count($set) . ' trận</small></h3>' . implode('', array_map('s214_ui_event', $show)) . '</section>';
    }
    return '<div class="s214-night-list">' . $html . '</div>';
}

function s214_wake(array $e): string
{
    $name = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
    return '<article class="s214-wake"><p><time datetime="' . esc_attr(s214_time('c', $e['ts'])) . '">' . s214_time('H:i', $e['ts']) . '</time><span>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s214_small_first($e['round']) : '')) . '</span></p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h3>' . ($e['chance'] ? s214_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '<p class="s214-pointer">Trận này chưa có giá để quy ra phần trăm.</p>') . '</article>';
}
