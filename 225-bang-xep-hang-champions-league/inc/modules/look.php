<?php
defined('ABSPATH') || exit;

function s123_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s123-pole' . ($t['win'] ? ' s123-pole-won' : '') . '">' . s123_logo($t, 40) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = s123_event_score($e);
    $top = $score === '–' ? s123_time('H:i', $e['ts']) : $score;
    $low = $e['state'] === 'live' || $e['state'] === 'off' ? $e['label'] : s123_time('d/m', $e['ts']);
    return s123_event_open($e, 's123-arc') . '<svg class="s123-arc-line" viewBox="0 0 200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60C40 6 160 6 200 60"/></svg>' . $side($e['home']) . '<span class="s123-arc-mid"><b>' . esc_html($top) . '</b><small>' . esc_html($low) . '</small></span>' . $side($e['away']) . s123_event_close($e);
}

function s123_ui_post(array $p): string
{
    return '<article class="s123-probe"><a href="' . esc_url($p['url']) . '"><i></i><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s123_time('c', $p['ts'])) . '">' . esc_html(s123_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s123_point(int $i, int $of, float $r, float $c = 400): array
{
    $a = 2 * M_PI * $i / $of - M_PI / 2;
    return array(round($c + $r * cos($a), 1), round($c + $r * sin($a), 1));
}

function s123_planet(array $r, int $i, float $x, float $y, int $size): string
{
    $t = $r['team'];
    $h = $size / 2;
    $words = 'Hạng ' . (int) $r['rk'] . ': ' . $t['name'] . ', ' . (int) $r['pts'] . ' điểm';
    $inner = '<title>' . esc_html($words) . '</title><circle cx="' . $x . '" cy="' . $y . '" r="' . $h . '"/>' . ($t['logo'] !== '' ? '<image href="' . esc_url($t['logo']) . '" x="' . ($x - $h * 0.68) . '" y="' . ($y - $h * 0.68) . '" width="' . $size * 0.68 . '" height="' . $size * 0.68 . '"/>' : '') . '<text x="' . ($x + $h * 0.78) . '" y="' . ($y - $h * 0.62) . '">' . (int) $r['rk'] . '</text>';
    return $t['url'] !== '' ? '<a class="s123-planet" href="' . esc_url($t['url']) . '" data-planet="' . $i . '">' . $inner . '</a>' : '<g class="s123-planet" data-planet="' . $i . '">' . $inner . '</g>';
}

function s123_orbit(array $rows): string
{
    $html = '';
    foreach (array(array(0, 8, 148, 70), array(8, 16, 252, 58), array(24, 12, 350, 54)) as $k => [$from, $size, $radius, $big]) {
        $html .= '<circle class="s123-track s123-track-' . ($k + 1) . '" cx="400" cy="400" r="' . $radius . '"/>';
        foreach (array_slice($rows, $from, $size) as $i => $r) {
            [$x, $y] = s123_point($i, $size, $radius);
            $html .= s123_planet($r, $from + $i, $x, $y, $big);
        }
    }
    return '<svg class="s123-orbit" viewBox="0 0 800 800" role="group" aria-label="Ba vành hạng của 36 đội">' . $html . '<circle class="s123-sun" cx="400" cy="400" r="62"/><text class="s123-sun-text" x="400" y="396">Vòng</text><text class="s123-sun-text s123-sun-big" x="400" y="426">1/8</text></svg>';
}

function s123_satellite(array $r, int $i): string
{
    $gd = (int) $r['gd'];
    $inner = '<i>' . (int) $r['rk'] . '</i>' . s123_logo($r['team'], 26) . '<span class="s123-orbiter-name">' . esc_html($r['team']['name']) . '</span><span>' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</span><span>' . ($gd > 0 ? '+' : '') . $gd . '</span><b>' . (int) $r['pts'] . '</b>';
    return '<li data-orbiter="' . $i . '">' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<span>' . $inner . '</span>') . '</li>';
}

function s123_moon(array $table): string
{
    $rows = array_slice($table['items'][0]['rows'] ?? array(), 0, 8);
    if (count($rows) < 8) {
        return '';
    }
    $html = $list = '';
    foreach ($rows as $i => $r) {
        [$x, $y] = s123_point($i, 8, 108, 150);
        $html .= s123_planet($r, 100 + $i, $x, $y, 52);
        $list .= '<li><span>' . esc_html($r['team']['name']) . '</span><b>' . (int) $r['pts'] . '</b></li>';
    }
    return '<article class="s123-moon"><svg class="s123-orbit" viewBox="0 0 300 300" role="group" aria-label="' . esc_attr('Tám đội đầu ' . $table['league']['name']) . '"><circle class="s123-track s123-track-1" cx="150" cy="150" r="108"/>' . $html . '</svg><div><h2>' . esc_html($table['league']['name']) . '</h2><p>Tám đội ở vành trong, số bên phải là điểm.</p><ol>' . $list . '</ol></div></article>';
}

function s123_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s123-sheetpage-head">' . s123_crumbs() . '<h1 class="s123-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s123-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '<svg class="s123-sheetpage-arc" viewBox="0 0 1000 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 4C260 70 740 70 1000 4"/></svg></header>';
}

function s123_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $big = count($group['rows']) === 36;
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $i => $r) {
        $gd = (int) $r['gd'];
        $cell = fn ($v) => '<td class="s123-broad">' . $v . '</td>';
        $band = $big ? ' class="s123-lane-' . ($i < 8 ? 1 : ($i < 24 ? 2 : 3)) . ($i === 7 || $i === 23 ? ' s123-lane-end' : '') . '"' : ($r['zone'][0] !== '' ? ' class="s123-zone-' . $r['zone'][0] . '"' : '');
        $rows .= '<tr' . $band . '><td class="s123-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s123_who($r['team'], 26) . '</th><td class="s123-rank-points">' . (int) $r['pts'] . '</td><td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? $cell((int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l']) . $cell((int) $r['gf'] . ':' . (int) $r['ga']) . $cell(s123_form_marks($r['form'])) : '') . '</tr>';
    }
    return '<div class="s123-roll"><table class="s123-rank"><thead><tr><th scope="col"><span class="s123-sr">Hạng</span></th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Lượt</th>' . ($wide ? '<th scope="col" class="s123-broad">Thắng-hoà-thua</th><th scope="col" class="s123-broad">Bàn</th><th scope="col" class="s123-broad">Gần đây</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}
