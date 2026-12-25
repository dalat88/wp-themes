<?php
defined('ABSPATH') || exit;

function s146_ui_event(array $e): string
{
    $side = fn (array $t, string $where) => '<span class="s146-pitchline-side s146-pitchline-' . $where . ($t['win'] ? ' s146-pitchline-won' : '') . '">' . s146_logo($t, 30) . '<span>' . esc_html($t['name']) . '</span></span>';
    $num = s146_event_score($e, '-');
    $say = match ($e['state']) {
        'ns' => s146_time('d/m', $e['ts']) . ($e['round'] !== '' ? ', ' . $e['round'] : ''),
        'ft' => s146_time('d/m', $e['ts']) . ($e['note'] !== '' ? ', ' . $e['note'] : ''),
        default => $e['label'],
    };
    return s146_event_open($e, 's146-pitchline')
        . $side($e['home'], 'home')
        . '<b class="s146-pitchline-spot">' . esc_html($num === '-' ? s146_time('H:i', $e['ts']) : $num) . '</b>'
        . $side($e['away'], 'away')
        . '<small>' . esc_html($say) . '</small>'
        . s146_event_close($e);
}

function s146_ui_post(array $p): string
{
    return '<article class="s146-roll-card"><a href="' . esc_url($p['url']) . '"><span>' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s146_time('c', $p['ts'])) . '">' . esc_html(s146_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s146_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s146-gong">' . s146_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s146_section(string $title, string $body, string $link = '', string $label = 'Xem thêm', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s146-section' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s146-beam"><h2>' . esc_html($title) . '</h2>' . ($link !== '' ? '<a href="' . esc_url($link) . '">' . esc_html($label) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s146_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s146-hamlet">' . s146_league_mark($l) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html($l['country']) . '</span></header>';
}

function s146_spot(float $angle, float $r): array
{
    $rad = deg2rad($angle - 90);
    return array(round(400 + $r * cos($rad), 1), round(400 + $r * sin($rad), 1));
}

function s146_drum(array $rows, string $name): string
{
    $n = count($rows);
    if ($n < 4) {
        return '';
    }
    $top = max(1, ...array_map(fn ($r) => (int) $r['pts'], $rows));
    $step = 360 / $n;
    $rays = $marks = $teeth = $birds = $dots = '';
    foreach ($rows as $i => $r) {
        $at = $i * $step;
        $tip = s146_spot($at, 92 + 112 * (int) $r['pts'] / $top);
        $left = s146_spot($at - $step * 0.42, 66);
        $right = s146_spot($at + $step * 0.42, 66);
        $rays .= '<path d="M' . implode(' ', $left) . 'L' . implode(' ', $tip) . 'L' . implode(' ', $right) . 'z"/>';
        [$x, $y] = s146_spot($at, 342);
        [$px, $py] = s146_spot($at, 232);
        $word = (int) $r['rk'] . '. ' . $r['team']['name'] . ', ' . (int) $r['pts'] . ' điểm';
        $seal = '<circle class="s146-drum-seal" cx="' . $x . '" cy="' . $y . '" r="33"/>' . ($r['team']['logo'] !== '' ? '<image href="' . esc_url($r['team']['logo']) . '" x="' . ($x - 22) . '" y="' . ($y - 22) . '" width="44" height="44"/>' : '');
        $marks .= ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '" aria-label="' . esc_attr($word) . '"><title>' . esc_html($word) . '</title>' . $seal . '</a>' : $seal) . '<text x="' . $px . '" y="' . ($py + 8) . '">' . (int) $r['pts'] . '</text>';
    }
    for ($i = 0; $i < 72; $i++) {
        $teeth .= 'M' . implode(' ', s146_spot($i * 5 - 2.5, 381)) . 'L' . implode(' ', s146_spot($i * 5, 394)) . 'L' . implode(' ', s146_spot($i * 5 + 2.5, 381)) . 'z';
    }
    for ($i = 0; $i < 16; $i++) {
        $birds .= '<path transform="rotate(' . $i * 22.5 . ' 400 400)" d="M362 128c10-3 17-9 21-19 4 8 9 12 16 13 11-8 22-9 34-3-9 0-15 3-20 9 8 0 14 3 18 8-12-3-24-3-34 2-7 4-14 3-19-3-5-3-10-5-16-7z"/>';
    }
    for ($i = 0; $i < 56; $i++) {
        [$x, $y] = s146_spot($i * 360 / 56, 300);
        $dots .= '<circle cx="' . $x . '" cy="' . $y . '" r="3"/>';
    }
    $rings = '';
    foreach (array(212, 252, 258, 290, 310, 375, 397) as $r) {
        $rings .= '<circle cx="400" cy="400" r="' . $r . '"/>';
    }
    return '<svg class="s146-drum" viewBox="0 0 800 800" role="group" aria-label="' . esc_attr('Thứ hạng ' . $name . ' vẽ trên mặt trống đồng') . '"><circle class="s146-drum-face" cx="400" cy="400" r="400"/><g class="s146-drum-rings">' . $rings . '</g><g class="s146-drum-gold"><path d="' . $teeth . '"/>' . $birds . $dots . $rays . '</g><circle class="s146-drum-face" cx="400" cy="400" r="30"/>' . $marks . '</svg>';
}

function s146_palm(): string
{
    $ribs = '';
    for ($i = -6; $i <= 6; $i++) {
        $a = deg2rad($i * 13 - 90);
        $b = deg2rad($i * 13 - 94);
        $c = deg2rad($i * 13 - 86);
        $r = 150 - abs($i) * 6;
        $ribs .= 'M160 176L' . round(160 + 92 * cos($b)) . ' ' . round(176 + 92 * sin($b)) . 'L' . round(160 + $r * cos($a)) . ' ' . round(176 + $r * sin($a)) . 'L' . round(160 + 92 * cos($c)) . ' ' . round(176 + 92 * sin($c)) . 'z';
    }
    return '<svg class="s146-palm" viewBox="0 0 320 230" aria-hidden="true"><path d="' . $ribs . '"/><path d="M157 172h6l3 58h-12z"/></svg>';
}
